<?php

namespace App\Services;

use Google_Client;
use Google_Service_Drive;
use Google_Service_Drive_DriveFile;

class GoogleDriveService
{
    protected $client;
    protected $service;

    public function __construct()
    {
        $this->client = new Google_Client();
        $this->client->setAuthConfig(storage_path('app/client_secret_176587132821-m0f1arh1m79m5plaqqqip7b87ioakjl7.apps.googleusercontent.com.json'));
        $this->client->addScope(Google_Service_Drive::DRIVE);
        $this->client->setAccessType('offline');
        $this->service = new Google_Service_Drive($this->client);
    }

    public function uploadFile($filePath, $fileName)
    {
        $file = new Google_Service_Drive_DriveFile();
        $file->setName($fileName);
        $file->setParents([config('filesystems.disks.google.folder_id')]); // Sửa lại nếu cần

        $result = $this->service->files->create($file, [
            'data' => file_get_contents($filePath),
            'mimeType' => mime_content_type($filePath),
            'uploadType' => 'multipart',
            'fields' => 'id',
        ]);

        return $result->id;
    }
}
