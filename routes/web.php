<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UploadController;

Route::get('/', [UploadController::class, 'uploadImageForm']);


Route::get('google/login', [UploadController::class, 'redirectToGoogle'])->name('google.login');
Route::get('google/callback', [UploadController::class, 'handleGoogleCallback']);
Route::get('upload-image', [UploadController::class, 'uploadImageForm'])->name('upload-image');
Route::post('upload-image', [UploadController::class, 'uploadImage']);
