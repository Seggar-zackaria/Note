<?php


view('notes/create.view.php', [
    "header" => 'Create a note',
    'errors' => $_SESSION['_flash']['errors'] ?? []
]);


