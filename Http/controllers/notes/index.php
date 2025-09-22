<?php

use App\Services\NoteService;

$noteService = new NoteService();

$notes = $noteService->getUserNotes($_SESSION['user']['id']);


view('/notes/index.view.php', [
    'header' => 'My notes',
    'notes' => $notes,
]);