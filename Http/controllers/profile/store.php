<?php


use App\Services\ImageService;

$imageService = new ImageService();
$imageService->storeImage($_SESSION['user']['id'], $_FILES['profile_picture']);
redirect('/profile');