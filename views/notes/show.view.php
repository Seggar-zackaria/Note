<?php require base_Path("views/Partials/head.php") ?>
<?php require base_Path("views/Partials/nav.php") ?>
<?php require base_Path("views/Partials/Banner.php") ?>

    <main class="mx-auto max-w-7xl px-2 sm:px-6 lg:px-8 text-3xl">
        <div class="my-6 border-2 p-4 rounded-lg border-gray-400 bg-gray-100 ">
            <h1 class="text-xl font-bold text-grey"><?= htmlspecialchars($notes->title) ?></h1>
            <p class="text-sm my-3 "><?= htmlspecialchars($notes->description) ?></p>
        <footer class="flex gap-x-4 justify-end">

            <a href="/note/edit?id=<?= $notes->id ?>">
                <button type="submit"
                        class="rounded-md bg-gray-600 px-3 py-2 text-sm font-semibold text-white shadow-xs hover:bg-gray-500 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">
                    Edit
                </button>
            </a>
            <form method="POST" action="/note">
                <input type="hidden" name="_methode" value="DELETE">
                <input type="hidden" name="id" value="<?= $notes->id ?>">

                <button type="submit"
                        class="rounded-md bg-orange-600 px-3 py-2 text-sm font-semibold text-white shadow-xs hover:bg-orange-500 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">
                    Delete
                </button>
            </form>
        </footer>
        </div>


    </main>
<?php require base_Path("views/Partials/foot.php"); ?>