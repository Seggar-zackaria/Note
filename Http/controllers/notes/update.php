<?php


use App\Services\NoteService;
use HTTP\Forms\CreateNoteForm;

$noteService = new NoteService();

$note = $noteService->getNoteById($_POST['id']);


$form = CreateNoteForm::validate($attribute = [
    'title' => $_POST['title'],
    'description' => $_POST['description'],
]);


if ($form->failed()) {
    $form->throw();
}

authorise($note->user_id !== $_SESSION['user']['id']);

$noteService->updateNote(
    $_POST['id'],
    $attribute['title'],
    $attribute['description']
);

redirect("/notes");