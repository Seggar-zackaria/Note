<?php


use Core\Authenticator;
use HTTP\Forms\LoginForm;


$form = LoginForm::validate($attribute = [
    'email' => $_POST['email'],
    'password' => $_POST['password'],
]);

$signedIn = (new Authenticator)->attempt($attribute['email'], $attribute['password']);

if ($form->failed()) {
    $form->throw();
}

if (!$signedIn) {
    $form->error('password', 'no matching account found ')
        ->throw();
}

redirect("/");




