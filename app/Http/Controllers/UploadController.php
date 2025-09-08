<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

// Thêm các import Google cần thiết
use Google_Client;
use Google_Service_Drive;
use Google_Service_Drive_DriveFile;

class UploadController extends Controller
{
    // Folder ID mặc định để upload file
    private $defaultFolderId = '1bP-Xrt-pwefOkdekx20kKYmKG8RGh_7Z';

    // Danh sách folder preset
    private $presetFolders = [
        '1bP-Xrt-pwefOkdekx20kKYmKG8RGh_7Z' => 'Up Drive (Mặc định)'
    ];

    // Bước 1: Chuyển hướng sang Google OAuth
    public function redirectToGoogle()
    {
    $client = new Google_Client();
    $client->setClientId(env('GOOGLE_DRIVE_CLIENT_ID'));
    $client->setClientSecret(env('GOOGLE_DRIVE_CLIENT_SECRET'));
    $client->setRedirectUri(env('GOOGLE_DRIVE_REDIRECT_URI'));
    $client->addScope(Google_Service_Drive::DRIVE_FILE);

    return redirect()->to($client->createAuthUrl());
    }

    // Bước 2: Nhận callback từ Google OAuth
    public function handleGoogleCallback(Request $request)
    {

    $client = new Google_Client();
    $client->setClientId(env('GOOGLE_DRIVE_CLIENT_ID'));
    $client->setClientSecret(env('GOOGLE_DRIVE_CLIENT_SECRET'));
    $client->setRedirectUri(env('GOOGLE_DRIVE_REDIRECT_URI'));

        $code = $request->get('code');
        if (!$code) {
            return redirect()->route('google.login')->with('error', 'Không nhận được mã xác thực từ Google!');
        }

        $accessToken = $client->fetchAccessTokenWithAuthCode($code);

        // Kiểm tra lỗi khi lấy access token
        if (isset($accessToken['error'])) {
            return redirect()->route('google.login')->with('error', 'Lỗi xác thực Google: ' . ($accessToken['error_description'] ?? ''));
        }

        // Lưu access token vào session
        Session::put('google_access_token', $accessToken);

        return redirect()->route('upload-image');
    }

    // Bước 3: Hiển thị form upload ảnh
    public function uploadImageForm()
    {
        return view('up_drive', [
            'presetFolders' => $this->presetFolders,
            'defaultFolderId' => $this->defaultFolderId
        ]);
    }

    // Hàm trích xuất folder ID từ Google Drive URL
    private function extractFolderIdFromUrl($url)
    {
        // Xử lý các format URL khác nhau
        if (preg_match('/\/folders\/([a-zA-Z0-9_-]+)/', $url, $matches)) {
            return $matches[1];
        }

        // Nếu chỉ là folder ID
        if (preg_match('/^[a-zA-Z0-9_-]+$/', $url)) {
            return $url;
        }

        return null;
    }

    // Hàm kiểm tra loại file được phép
    private function isAllowedFileType($file)
    {
        $allowedMimes = [
            // Images
            'image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/bmp', 'image/webp', 'image/svg+xml',

            // Documents
            'application/pdf',
            'application/msword', // .doc
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document', // .docx
            'text/plain',
            'application/vnd.ms-excel', // .xls
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', // .xlsx
            'application/vnd.ms-powerpoint', // .ppt
            'application/vnd.openxmlformats-officedocument.presentationml.presentation', // .pptx

            // Videos
            'video/mp4', 'video/avi', 'video/mov', 'video/wmv', 'video/flv', 'video/webm',
            'video/mkv', 'video/3gp', 'video/quicktime', 'video/x-msvideo',

            // Archives
            'application/zip',
            'application/x-zip-compressed',
            'application/vnd.rar',
            'application/x-rar-compressed',
            'application/x-7z-compressed', // 7z
            'application/gzip', // .gz
            'application/x-tar', // .tar

            // Audio (bonus)
            'audio/mpeg', 'audio/mp3', 'audio/wav', 'audio/ogg'
        ];

        $fileMime = $file->getMimeType();
        $fileExtension = strtolower($file->getClientOriginalExtension());

        // Kiểm tra theo MIME type
        if (in_array($fileMime, $allowedMimes)) {
            return true;
        }

        // Kiểm tra theo extension (backup cho trường hợp MIME type không chính xác)
        $allowedExtensions = [
            'jpg', 'jpeg', 'png', 'gif', 'bmp', 'webp', 'svg',
            'pdf', 'doc', 'docx', 'txt', 'xls', 'xlsx', 'ppt', 'pptx',
            'mp4', 'avi', 'mov', 'wmv', 'flv', 'webm', 'mkv', '3gp',
            'zip', 'rar', '7z', 'gz', 'tar',
            'mp3', 'wav', 'ogg'
        ];

        return in_array($fileExtension, $allowedExtensions);
    }

    // Hàm format kích thước file
    private function formatFileSize($bytes)
    {
        if ($bytes >= 1073741824) {
            return number_format($bytes / 1073741824, 2) . ' GB';
        } elseif ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2) . ' MB';
        } elseif ($bytes >= 1024) {
            return number_format($bytes / 1024, 2) . ' KB';
        } else {
            return $bytes . ' bytes';
        }
    }

    // Bước 4: Xử lý upload nhiều file lên Google Drive
    public function uploadImage(Request $request)
    {
        $accessToken = Session::get('google_access_token');
        if (!$accessToken || !isset($accessToken['access_token'])) {
            return redirect()->route('google.login')->with('error', 'Chưa xác thực Google hoặc token không hợp lệ!');
        }

        $client = new Google_Client();
        $client->setAccessToken($accessToken);

        if ($client->isAccessTokenExpired()) {
            return redirect()->route('google.login')->with('error', 'Token đã hết hạn, vui lòng đăng nhập lại Google!');
        }

        $driveService = new Google_Service_Drive($client);

        // Kiểm tra có file được upload không
        if (!$request->hasFile('files')) {
            return back()->with('error', 'Không có file nào được chọn!');
        }

        // Lấy folder ID từ input
        $folderInput = $request->input('folder_id', $this->defaultFolderId);
        $folderId = $this->extractFolderIdFromUrl($folderInput);

        if (!$folderId) {
            return back()->with('error', 'Folder ID không hợp lệ! Vui lòng kiểm tra lại đường link hoặc ID folder.');
        }

        $files = $request->file('files');
        $uploadedFiles = [];
        $successCount = 0;
        $errorCount = 0;
        $maxFileSize = 50 * 1024 * 1024; // 50MB limit

        // Xử lý từng file
        foreach ($files as $file) {
            try {
                // Kiểm tra file hợp lệ
                if (!$file->isValid()) {
                    $uploadedFiles[] = [
                        'name' => $file->getClientOriginalName(),
                        'size' => $this->formatFileSize($file->getSize()),
                        'type' => $file->getClientOriginalExtension(),
                        'status' => 'error',
                        'message' => 'File không hợp lệ'
                    ];
                    $errorCount++;
                    continue;
                }

                // Kiểm tra kích thước file
                if ($file->getSize() > $maxFileSize) {
                    $uploadedFiles[] = [
                        'name' => $file->getClientOriginalName(),
                        'size' => $this->formatFileSize($file->getSize()),
                        'type' => $file->getClientOriginalExtension(),
                        'status' => 'error',
                        'message' => 'File quá lớn (tối đa 50MB)'
                    ];
                    $errorCount++;
                    continue;
                }

                // Kiểm tra loại file được phép
                if (!$this->isAllowedFileType($file)) {
                    $uploadedFiles[] = [
                        'name' => $file->getClientOriginalName(),
                        'size' => $this->formatFileSize($file->getSize()),
                        'type' => $file->getClientOriginalExtension(),
                        'status' => 'error',
                        'message' => 'Loại file không được hỗ trợ'
                    ];
                    $errorCount++;
                    continue;
                }

                // Tạo metadata cho file với parent folder
                $fileMetadata = new Google_Service_Drive_DriveFile([
                    'name' => $file->getClientOriginalName(),
                    'description' => 'Uploaded from Laravel App - ' . date('Y-m-d H:i:s'),
                    'parents' => [$folderId], // Upload vào folder được chọn
                ]);

                // Đọc nội dung file
                $content = file_get_contents($file->getRealPath());

                // Upload file lên Google Drive với resumable upload cho file lớn
                $uploadParams = [
                    'data' => $content,
                    'mimeType' => $file->getMimeType(),
                    'uploadType' => $file->getSize() > 5242880 ? 'resumable' : 'multipart', // 5MB threshold
                    'fields' => 'id,name,webViewLink,size,mimeType',
                ];

                $uploadedFile = $driveService->files->create($fileMetadata, $uploadParams);

                $uploadedFiles[] = [
                    'name' => $file->getClientOriginalName(),
                    'size' => $this->formatFileSize($file->getSize()),
                    'type' => $file->getClientOriginalExtension(),
                    'status' => 'success',
                    'file_id' => $uploadedFile->getId(),
                    'web_link' => $uploadedFile->getWebViewLink(),
                    'message' => 'Upload thành công vào folder'
                ];
                $successCount++;

            } catch (\Exception $e) {
                $uploadedFiles[] = [
                    'name' => $file->getClientOriginalName(),
                    'size' => isset($file) ? $this->formatFileSize($file->getSize()) : 'N/A',
                    'type' => isset($file) ? $file->getClientOriginalExtension() : 'N/A',
                    'status' => 'error',
                    'message' => 'Lỗi: ' . $e->getMessage()
                ];
                $errorCount++;
            }
        }

        // Tạo thông báo kết quả
        $message = "Đã upload {$successCount} file thành công vào folder Google Drive";
        if ($errorCount > 0) {
            $message .= ", {$errorCount} file bị lỗi";
        }

        return back()->with([
            'success' => $message,
            'uploaded_files' => $uploadedFiles,
            'total_success' => $successCount,
            'total_error' => $errorCount,
            'selected_folder_id' => $folderId
        ]);
    }
}
