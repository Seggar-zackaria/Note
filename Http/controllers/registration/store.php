<?php

use App\Services\userService;
use Core\Authenticator;
use HTTP\Forms\CreateForm;

$userService = new UserService();

$form = CreateForm::validate($attribute = [
    'email' => $_POST['email'],
    'password' => $_POST['password'],
]);

$user = $userService->existingUser($attribute['email']);

if ($form->failed()) {
    $form->throw();
}

if ($user) {
    $form->error('email', 'email is already in use')
        ->throw();
}


$userService->createUser($attribute = [
    'email' => $_POST['email'],
    'password' => $_POST['password'],
]);

(new Authenticator)->login(email: $attribute['email']);
