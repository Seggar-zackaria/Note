<?php

namespace App\Repositories;

use Core\App;
use Core\Database;

class UserRepository
{
    protected Database $db;

    public function __construct()
    {
        $this->db = Database::initializeDB();

    }

    public function store(array $attributes)
    {
        return $this->db->query('INSERT INTO users (email, password ) VALUES (:email, :password)',
            [
                'email' => $attributes['email'],
                'password' => password_hash($attributes['password'], PASSWORD_BCRYPT)
            ]);
    }

    public function find(string $email)
    {
        return $this->db->query("SELECT * FROM users WHERE email = :email",
            [
                'email' => $email
            ])->find();
    }


    public function getUserId(string $email)
    {

        $getId = $this->db->query('select id from users where email = :email', [
            'email' => $email
        ])->find();

        return $getId['id'];
    }

    public function getUserImage(string $userId): ?string
    {
         return $this->db->query('select profile from users where id = :id', [
             'id' => $userId
         ])->find()['profile'];
    }

    public function update(int $userId, string $filePath)
    {
        return $this->db->query('UPDATE users SET profile = :path WHERE id = :id', [
            'path' => $filePath,
            'id' => $userId
        ]);
    }
}


