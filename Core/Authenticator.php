<?php

namespace Core;


use App\Services\userService;

class Authenticator
{

    protected Database $db;
    protected UserService $userService;
    public function __construct()
    {
        $this->db = Database::initializeDB();
        $this->userService = new userService();
    }

    public function attempt($email, $password)
    {
        $user = $this->db
            ->query('select * from users where email = :email',
                [
                    'email' => $email
                ])->find();


        if ($user) {
            if (password_verify($password, $user['password'])) {
                $this->login($email);
                return true;
            }
        }

        return false;
    }


    public function login(string $email): void
    {
        $id = $this->userService->userId(email: $email);
        $avatar = $this->userService->userProfile($id);
        $_SESSION['user'] = [
            'email' => $email,
            'id' => $id,
            'avatar' => $avatar
        ];

        session_regenerate_id(true);
        redirect('/');
    }

    public function logout()
    {
        return Session::destroy();
    }
}