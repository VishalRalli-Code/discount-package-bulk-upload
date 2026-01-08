<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ImportController;
use App\Http\Controllers\UploadController;


Route::get('/', [ImportController::class, 'index']);
Route::post('/import', [ImportController::class, 'import']);

Route::get('/image-upload', [UploadController::class, 'index']);
Route::post('/upload/chunk', [UploadController::class, 'uploadChunk']);
Route::post('/upload/complete', [UploadController::class, 'completeUpload']);
