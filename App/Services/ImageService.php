<?php

namespace App\Services;

use App\Repositories\ImageRepository;

class ImageService
{
    protected ImageRepository $imageRepository;

    public function __construct()
    {
        $this->imageRepository = new ImageRepository();
    }

    public function uploadImage($imagePath)
    {
        return $this->imageRepository->handleUpload($imagePath);
    }

    public function storeImage(int $userId, array $filePath)
    {
        if ($filePath) {
            $userService = new UserService();
            $success = $userService->updateUserProfile(
                $userId,
                $filePath,
            );

            if ($success) {
                redirect('/profile');
            }
        }

        return false;
    }
}