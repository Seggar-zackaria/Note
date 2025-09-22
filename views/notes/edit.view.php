<?php require base_Path("views/Partials/head.php") ?>
<?php require base_Path("views/Partials/nav.php") ?>
<?php require base_Path("views/Partials/Banner.php") ?>


<form method="POST" action="/note" class=" mx-auto max-w-7xl px-2 sm:px-6 lg:px-8">
    <input type="hidden" name="_methode" value="PATCH">
    <input type="hidden" name="id" value="<?= $note->id ?>">
    <div class="space-y-12">
        <div class="border-b border-gray-900/10 pb-12">
            <div class="mt-10 grid grid-cols-1 gap-x-6 gap-y-8 sm:grid-cols-6">
                <div class="sm:col-span-4">
                    <label for="title" class="block text-sm/6 font-medium text-gray-900">title</label>
                    <div class="mt-2">
                        <div class="flex items-center rounded-md bg-white pl-3 outline-1 -outline-offset-1 outline-gray-300 focus-within:outline-2 focus-within:-outline-offset-2 focus-within:outline-indigo-600">
                            <input id="title" type="text" value="<?= $note->title ?>" name="title"
                                   placeholder="place your title"
                                   class="block min-w-0 grow py-1.5 pr-3 pl-1 text-base text-gray-900 placeholder:text-gray-400 focus:outline-none sm:text-sm/6"/>
                        </div>
                        <?php if (isset($errors['title'])): ?>
                            <p class="text-red-500 font-bold text-xs mt-3 ml-3"><?= $errors['title'] ?></p>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="col-span-full">
                    <label for="description" class="block text-sm/6 font-medium text-gray-900">description</label>
                    <div class="mt-2">
                        <textarea
                                id="description"
                                name="description"
                                rows="3"
                                class="block w-full rounded-md bg-white px-3 py-1.5 text-base text-gray-900 outline-1 -outline-offset-1 outline-gray-300 placeholder:text-gray-400 focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-600 sm:text-sm/6"
                        ><?= $note->description ?></textarea>
                        <?php if (isset($errors['description'])): ?>
                            <p class="text-red-500 font-bold text-xs mt-3 ml-3"><?= $errors['description'] ?></p>
                        <?php endif; ?>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <div class="mt-6 flex items-center justify-end gap-x-6">
        <button type="submit"
                class="rounded-md bg-orange-600 inline-flex px-3 py-2 text-sm font-semibold text-white shadow-xs hover:bg-orange-500 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">
            <a href="/notes">Cancel</a>
        </button>
        <button type="submit"
                class="rounded-md bg-indigo-600 inline-flex px-3 py-2 text-sm font-semibold text-white shadow-xs hover:bg-indigo-500 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">
            Update
        </button>
    </div>
</form>
<?php require base_Path("views/Partials/foot.php"); ?>
