<?php

view('profile/create.view.php', [
    'header' => 'Profile',
    'errors' => $_SESSION['_flash']['errors'] ?? [],
]);