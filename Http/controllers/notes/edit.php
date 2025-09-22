<?php


use App\Repositories\NoteRepository;
use App\Services\NoteService;


$noteService = new NoteService(new NoteRepository());

$note = $noteService->getNoteById($_GET['id']);

authorise($note->user_id !== $_SESSION['user']['id']);

view("notes/edit.view.php", [
    'header' => 'Edit Note',
    'errors' => [],
    'note' => $note
]);




