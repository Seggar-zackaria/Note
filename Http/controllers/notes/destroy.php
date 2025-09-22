<?php

use App\Services\NoteService;

$noteService = new NoteService();

$notes = $noteService->getNoteById(id: $_POST['id'] ?? null);

authorise($notes->user_id !== $_SESSION['user']['id']);

$noteService->deleteNote($notes->id);

redirect('/notes');

