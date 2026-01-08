<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use App\Models\Upload;
use App\Models\Image;
use Intervention\Image\Facades\Image as ImageManager;

class UploadController extends Controller
{
    // UI page
    public function index()
    {
        return view('image-upload');
    }

    // save each chunk
    public function uploadChunk(Request $request)
    {
        $request->validate([
            'uuid' => 'required',
            'chunk' => 'required|file',
            'chunk_index' => 'required|integer',
            'total_chunks' => 'required|integer',
            'filename' => 'required',
            'checksum' => 'required'
        ]);

        $upload = Upload::firstOrCreate(
            ['uuid' => $request->uuid],
            [
                'filename' => $request->filename,
                'total_chunks' => $request->total_chunks,
                'checksum' => $request->checksum,
                'uploaded_chunks' => 0,
                'completed' => false
            ]
        );

        Storage::makeDirectory("chunks/{$upload->uuid}");

        Storage::put(
            "chunks/{$upload->uuid}/{$request->chunk_index}",
            file_get_contents($request->file('chunk'))
        );

        $upload->increment('uploaded_chunks');

        return response()->json(['status' => 'chunk_received']);
    }

    // merge chunks + generate images
    public function completeUpload(Request $request)
    {
        $request->validate(['uuid' => 'required']);

        DB::transaction(function () use ($request) {

            $upload = Upload::where('uuid', $request->uuid)
                ->lockForUpdate()
                ->firstOrFail();

            if ($upload->uploaded_chunks !== $upload->total_chunks) {
                abort(400, 'Chunks missing');
            }

            Storage::makeDirectory('uploads');

            $finalPath = storage_path("app/uploads/{$upload->filename}");
            $out = fopen($finalPath, 'ab');

            for ($i = 0; $i < $upload->total_chunks; $i++) {
                fwrite($out, Storage::get("chunks/{$upload->uuid}/$i"));
            }

            fclose($out);

            // checksum validation
            if (hash_file('sha256', $finalPath) !== $upload->checksum) {
                abort(400, 'Checksum mismatch');
            }

            // generate variants
            foreach ([256, 512, 1024] as $size) {
                $variantPath = "uploads/{$size}_{$upload->filename}";

                ImageManager::make($finalPath)
                    ->resize($size, null, function ($c) {
                        $c->aspectRatio();
                    })
                    ->save(storage_path("app/$variantPath"));

                Image::create([
                    'path' => $variantPath,
                    'is_primary' => false
                ]);
            }

            $upload->update(['completed' => true]);
        });

        return response()->json(['status' => 'upload_complete']);
    }
}
