<?php require base_Path("views/Partials/head.php") ?>
<?php require base_Path("views/Partials/nav.php") ?>
<?php require base_Path("views/Partials/Banner.php") ?>

<?php
$email = $_SESSION['user']['email'] ?? false;
$id = $_SESSION['user']['id'] ?? false;

if ($email && $id ?? false) : ?>
    <h1 class="text-2xl font-bold">
        <?= "welcome {$email} Of {$id}" ?>
    </h1>
<?php else : ?>
    <h1 class="text-2xl font-bold">
        <?= "welcome Guest" ?>
    </h1>
<?php endif; ?>

<?php require base_Path("views/Partials/foot.php") ?>


