<?php

namespace App\Models;

class Note
{
    public int $id;
    public int $user_id;
    public string $title;
    public string $description;

    public function __construct(array $data)
    {
        $this->id = $data['id'] ?? 0;
        $this->title = $data['title'] ?? '';
        $this->description = $data['description'] ?? '';
        $this->user_id = $data['user_id'] ?? 0;
    }
}