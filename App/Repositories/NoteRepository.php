<?php

namespace App\Repositories;

use App\Models\Note;
use Core\Database;

class NoteRepository
{
    protected Database $db;

    public function __construct()
    {
        $this->db = Database::initializeDB();
    }

    public function create(string $title, string $description, int $userId): void
    {
        $this->db
            ->query('INSERT INTO notes (title, description, user_id) VALUES (:title, :description, :user_id)',
                [
                    'title' => $title,
                    'description' => $description,
                    'user_id' => $userId
                ]);
    }

    public function findAllByUserId(int $userId): array
    {
        $notes = $this->db->query('SELECT * FROM public.notes WHERE user_id = :userId',
            [
                'userId' => $userId
            ])->fetchAll();
        return array_map(fn($note) => new Note($note), $notes);
    }

    public function findById(int $id): ?Note
    {
        $note = $this->db->query('SELECT * FROM public.notes WHERE id = :id',
            [
                'id' => $id
            ])->find();

        if ($note) {
            return new Note($note);
        }

        return $this->db->findOrFail();
    }

    public function delete(int $id): void
    {
        $this->db->query('DELETE FROM public.notes WHERE id = :id',
            ['id' => $id]
        );

    }

    public function update(int $id, string $title, string $description): void
    {
        $this->db->query('UPDATE public.notes SET title = :title, description = :description WHERE id = :id',[
            'id' => $id,
            'title' => $title,
            'description' => $description
        ]);
    }


}