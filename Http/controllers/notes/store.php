<?php

use App\Services\NoteService;
use HTTP\Forms\CreateNoteForm;

$form = CreateNoteForm::validate($attributes = [
    'title' => $_POST['title'],
    'description' => $_POST['description'],
]);

$noteService = new NoteService();

if ($form->failed()) {

    $form->throw();
}

$noteService->createNote(
    $attributes['title'],
    $attributes['description'],
    $_SESSION['user']['id']
);

redirect('/notes');