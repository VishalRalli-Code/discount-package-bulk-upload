<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;

class ImportController extends Controller
{
    public function index()
    {
        return view('import');
    }

    public function import(Request $request)
    {
        $request->validate([
            'csv' => 'required|file|mimes:csv,txt'
        ]);

        // store uploaded file
        $path = $request->file('csv')->storeAs('imports', 'users.csv');

        // call artisan command
        Artisan::call('import:users', [
            'file' => storage_path("app/$path")
        ]);

        return back()->with('success', 'CSV Imported Successfully!');
    }
}
