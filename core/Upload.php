<?php
namespace Core;

class Upload
{
    protected $errors = [];
    protected $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp'];
    protected $maxSize = 5242880; // 5MB
    protected $uploadPath;

    public function __construct($uploadPath = null)
    {
        $this->uploadPath = $uploadPath ?: UPLOADS_PATH;
    }

    public function upload($file, $subDir = '')
    {
        $this->errors = [];

        if (!isset($file['error']) || $file['error'] !== UPLOAD_ERR_OK) {
            $this->errors[] = 'Upload failed: ' . $file['error'];
            return false;
        }

        // Validate extension
        $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($extension, $this->allowedExtensions)) {
            $this->errors[] = 'Invalid file extension. Allowed: ' . implode(', ', $this->allowedExtensions);
            return false;
        }

        // Validate size
        if ($file['size'] > $this->maxSize) {
            $this->errors[] = 'File too large. Max: 5MB';
            return false;
        }

        // Generate unique filename
        $filename = uniqid() . '.' . $extension;
        $targetPath = $this->uploadPath . '/' . trim($subDir, '/');

        if (!is_dir($targetPath)) {
            mkdir($targetPath, 0777, true);
        }

        $targetFile = $targetPath . '/' . $filename;

        if (move_uploaded_file($file['tmp_name'], $targetFile)) {
            return [
                'filename' => $filename,
                'path' => trim($subDir . '/' . $filename, '/'),
                'size' => $file['size'],
                'type' => $file['type']
            ];
        }

        $this->errors[] = 'Failed to move uploaded file';
        return false;
    }

    public function uploadMultiple($files, $subDir = '')
    {
        $results = [];
        foreach ($files as $file) {
            $result = $this->upload($file, $subDir);
            if ($result) {
                $results[] = $result;
            }
        }
        return $results;
    }

    public function errors()
    {
        return $this->errors;
    }
}