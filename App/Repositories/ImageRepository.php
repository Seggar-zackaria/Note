<?php

namespace App\Repositories;

class ImageRepository
{

    protected $uploadDir = 'uploads/images';


    public function handleUpload(array $file): string|false
    {
        if ($file['error'] !== UPLOAD_ERR_OK) {
            return false;
        }

        $fileType = exif_imagetype($file['tmp_name']);
        $allowedTypes = [IMAGETYPE_JPEG, IMAGETYPE_PNG];
        $imageSize = getimagesize($file['tmp_name']);

        if (!in_array($fileType, $allowedTypes)) {
            return false;
        }

        if ($imageSize < 1024) {
            return false;
        }

        $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
        $fileName = uniqid() . '-' . time() . '.' . $extension;
        $destinationPath = $this->uploadDir . '/' . $fileName;

        if (move_uploaded_file($file['tmp_name'], $destinationPath)) {
            return $destinationPath;
        }

        return false;

    }
}