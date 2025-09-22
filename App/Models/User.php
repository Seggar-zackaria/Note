<?php

namespace App\Models;

class User
{
    public string $email;
    public string $password;

    public function __construct(array $attributes)
    {
        $this->email = $attributes['email'] ?? '';
        $this->password = $attributes['password'] ?? '';
    }
}