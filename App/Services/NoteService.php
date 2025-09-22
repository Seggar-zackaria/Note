<?php

namespace App\Services;

use App\Models\Note;
use App\Repositories\NoteRepository;

class NoteService
{
    protected NoteRepository $repository;

    public function __construct()
    {
        $this->repository = new NoteRepository();
    }

    public function createNote(string $title, string $description, int $userId): void
    {
        $this->repository->create($title, $description, $userId);
    }

    public function getUserNotes(int $userId): array
    {
        return $this->repository->findAllByUserId($userId);
    }

    public function getNoteById(int $id): ?Note
    {
        return $this->repository->findById($id);
    }

    public function deleteNote(int $id): void
    {
        $this->repository->delete($id);
    }

    public function updateNote(int $id, string $title, string $description): void
    {
        $this->repository->update($id, $title, $description);
    }
}