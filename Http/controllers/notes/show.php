<?php

use App\Services\NoteService;

$noteService = new NoteService();

$notes = $noteService->getNoteById(id: $_GET['id'] ?? null);

authorise(condition: $notes->user_id !== $_SESSION['user']['id']);

view('notes/show.view.php', [
    "header" => 'Note',
    "notes" => $notes
]);

