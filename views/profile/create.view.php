<?php require base_Path("views/Partials/head.php") ?>
<?php require base_Path("views/Partials/nav.php") ?>
<?php require base_Path("views/Partials/banner.php") ?>

<form action="/profile" method="POST" enctype="multipart/form-data">
    <div class="flex flex-col mx-auto space-y-8 max-w-lg">
        <div class="size-48 flex self-center items-center justify-center relative overflow-hidden  rounded-full">
                <label for="profile_picture" class="z-50 size-16 absolute ">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 640">
                        <path class="fill-blue-500"
                              d="M416.9 85.2L372 130.1L509.9 268L554.8 223.1C568.4 209.6 576 191.2 576 172C576 152.8 568.4 134.4 554.8 120.9L519.1 85.2C505.6 71.6 487.2 64 468 64C448.8 64 430.4 71.6 416.9 85.2zM338.1 164L122.9 379.1C112.2 389.8 104.4 403.2 100.3 417.8L64.9 545.6C62.6 553.9 64.9 562.9 71.1 569C77.3 575.1 86.2 577.5 94.5 575.2L222.3 539.7C236.9 535.6 250.2 527.9 261 517.1L476 301.9L338.1 164z"/>
                    </svg>
                </label>
                <img src="<?= $_SESSION['user']['avatar'] ?>" class="object-cover opacity-70" alt="">
            <input type="file"
                   id="profile_picture"
                   class="block border border-gray-400"
                   hidden
                   name="profile_picture"
                   required
            >
        </div>
        <div>
            <label for="email" class="block text-sm/6 font-medium text-gray-900">Email address</label>
            <div class="mt-2">
                <input id="email"
                       type="email"
                       name="email"
                       value="<?= old('email') ?>"
                       class="block w-full rounded-md bg-white px-3 py-1.5 text-base text-gray-900 outline-1 -outline-offset-1 outline-gray-300 placeholder:text-gray-400 focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-600 sm:text-sm/6"/>
            </div>
            <?php if (isset($errors['email'])): ?>
                <p class="text-red-500 font-bold text-xs mt-3 ml-3"><?= $errors['email'] ?></p>
            <?php endif; ?>
        </div>
        <div>
            <label for="email" class="block text-sm/6 font-medium text-gray-900">Email address</label>
            <div class="mt-2">
                <input id="email"
                       type="email"
                       name="email"
                       value="<?= old('email') ?>"
                       class="block w-full rounded-md bg-white px-3 py-1.5 text-base text-gray-900 outline-1 -outline-offset-1 outline-gray-300 placeholder:text-gray-400 focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-600 sm:text-sm/6"/>
            </div>
            <?php if (isset($errors['email'])): ?>
                <p class="text-red-500 font-bold text-xs mt-3 ml-3"><?= $errors['email'] ?></p>
            <?php endif; ?>
        </div>
        <button type="submit"
                class="flex w-full justify-center rounded-md bg-indigo-600 px-3 py-1.5 text-sm/6 font-semibold text-white shadow-xs hover:bg-indigo-500 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">
            submit
        </button>
    </div>
</form>
<?php require base_Path("views/Partials/foot.php") ?>
