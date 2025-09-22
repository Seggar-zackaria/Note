<?php

namespace App\Services;

use App\Repositories\UserRepository;

class UserService
{
    protected userRepository $repository;
    protected ImageService $imageService;

    public function __construct()
    {
        $this->repository = new UserRepository();
        $this->imageService = new ImageService();
    }

    public function createUser(array $attributes)
    {
        return $this->repository->store($attributes);
    }

    public function existingUser(string $email)
    {
        return $this->repository->find($email);
    }

    public function userId(string $email): ?string
    {
        return $this->repository->getUserId($email);
    }

    public function userProfile($userId): ?string
    {
        return $this->repository->getUserImage($userId);
    }

    public function updateUserProfile(int $userId, array $file): bool
    {
        $filePath = $this->imageService->uploadImage($file);

        if ($filePath) {
            $this->repository->update($userId, $filePath);
            return true;
        }

        return false;
    }

}