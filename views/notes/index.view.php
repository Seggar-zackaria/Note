<?php require base_Path("views/Partials/head.php") ?>
<?php require base_Path("views/Partials/nav.php") ?>
<?php require base_Path("views/Partials/Banner.php") ?>


    <main class="mx-auto max-w-7xl px-2 sm:px-6 lg:px-8 ">

            <button class="bg-blue-50 text-blue-600 p-4 transition ease-out duration-100 hover:bg-blue-100 rounded-lg">
                <a href="/note/create" class="">
                    + create a note
                </a>
            </button>
        <?php foreach ($notes as $note): ?>
            <div class="my-6 border-2 p-4 text-3xl rounded-lg border-grey-400 bg-grey-100 cursor-pointer">
                <a href="/note?id=<?= $note->id ?>">
                    <h1 class="text-xl font-bold text-grey"><?= htmlspecialchars($note->title); ?></h1>
                    <p class="text-sm my-3 "><?= htmlspecialchars($note->description) ?></p>
                </a>
            </div>
        <?php endforeach ?>
    </main>

<?php require base_Path("views/Partials/foot.php"); ?>