<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UploadController;

Route::get('/test-upload', function () {
    return view('upload');
});

Route::get('/upload', function () {
    return view('testupload');
});
Route::post('/test-upload', [UploadController::class, 'upload'])->name('upload.file');


