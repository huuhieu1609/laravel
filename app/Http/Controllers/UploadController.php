<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\GoogleDriveService;

class UploadController extends Controller
{
    public function upload(Request $request, GoogleDriveService $googleDrive)
    {
        $request->validate([
            'file' => 'required|file|max:10240'
        ]);

        try {
            $file = $request->file('file');
            $fileId = $googleDrive->uploadFile($file->getPathname(), $file->getClientOriginalName());

            $link = "https://drive.google.com/uc?export=view&id={$fileId}";

            return back()->with([
                'success' => 'Upload thành công!',
                'link' => $link
            ]);
        } catch (\Exception $e) {
            return back()->withErrors(['upload' => 'Upload thất bại: ' . $e->getMessage()]);
        }
    }
}

