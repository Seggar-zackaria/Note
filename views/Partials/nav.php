<?php
$avatar = $_SESSION['user']['avatar'] ?? '';
?>
<nav class="bg-gray-800">
    <div class="mx-auto max-w-7xl px-2 sm:px-6 lg:px-8">
        <div class="relative flex h-16 items-center justify-between">
            <div class="absolute inset-y-0 left-0 flex items-center sm:hidden">
                <!-- Mobile menu button-->
                <button type="button" aria-controls="mobile-menu" aria-expanded="false"
                        class="relative inline-flex items-center justify-center rounded-md p-2 text-gray-400 hover:bg-gray-700 hover:text-white focus:ring-2 focus:ring-white focus:outline-hidden focus:ring-inset">
                    <span class="absolute -inset-0.5"></span>
                    <span class="sr-only">Open main menu</span>
                    <!--
                      Icon when menu is closed.

                      Menu open: "hidden", Menu closed: "block"
                    -->
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" data-slot="icon"
                         aria-hidden="true" class="block size-6">
                        <path d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" stroke-linecap="round"
                              stroke-linejoin="round"/>
                    </svg>
                    <!--
                      Icon when menu is open.

                      Menu open: "block", Menu closed: "hidden"
                    -->
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" data-slot="icon"
                         aria-hidden="true" class="hidden size-6">
                        <path d="M6 18 18 6M6 6l12 12" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </button>
            </div>
            <div class="flex flex-1 items-center justify-center sm:items-stretch sm:justify-start">
                <div class="flex shrink-0 items-center">
                    <img src="https://tailwindcss.com/plus-assets/img/logos/mark.svg?color=indigo&shade=500"
                         alt="Your Company" class="h-8 w-auto"/>
                </div>
                <div class="hidden sm:ml-6 sm:block">
                    <div class="flex space-x-4">
                        <!-- Current: "bg-gray-900 text-white", Default: "text-gray-300 hover:bg-gray-700 hover:text-white" -->
                        <a href="/" aria-current="page"
                           class="<?= urlis("/") ? "bg-gray-900 text-white" : "text-blue" ?> block rounded-md px-3 py-2 text-base hover:bg-gray-700 hover:text-white font-medium text-white">Home</a>
                        <a href="/about"
                           class=" <?= urlis("/about") ? "bg-gray-900 text-white" : "text-grey" ?> block rounded-md px-3 py-2 text-base font-medium text-gray-300 hover:bg-gray-700 hover:text-white">About
                            Us</a>

                        <a href="/contact"
                           class=" <?= urlis("/contact") ? "bg-gray-900 text-white" : "text-grey" ?> block rounded-md px-3 py-2  text-base font-medium text-gray-300 hover:bg-gray-700 hover:text-white">Contact
                            Us</a>
                        <?php if ($_SESSION['user']['email'] ?? false): ?>
                            <a href="/notes"
                               class=" <?= urlis("/notes") ? "bg-gray-900 text-white" : "text-grey" ?> block rounded-md px-3 py-2  text-base font-medium text-gray-300 hover:bg-gray-700 hover:text-white">
                                Notes</a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <div class="absolute inset-y-0 right-0 flex items-center pr-2 sm:static sm:inset-auto sm:ml-6 sm:pr-0">
                <button type="button"
                        class="relative rounded-full bg-gray-800 p-1 text-gray-400 hover:text-white focus:ring-2 focus:ring-white focus:ring-offset-2 focus:ring-offset-gray-800 focus:outline-hidden">
                    <span class="absolute -inset-1.5"></span>
                    <span class="sr-only">View notifications</span>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" data-slot="icon"
                         aria-hidden="true" class="size-6">
                        <path d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0"
                              stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </button>

                <!-- Profile dropdown -->
                <div class="relative ml-3">
                    <div>
                        <button id="user-menu-button" type="button" aria-expanded="false" aria-haspopup="true"
                                class="relative flex rounded-full bg-gray-800 text-sm focus:outline-hidden focus-visible:ring-2 focus-visible:ring-white focus-visible:ring-offset-2 focus-visible:ring-offset-gray-800">
                            <span class="absolute -inset-1.5"></span>
                            <span class="sr-only">Open user menu</span>
                            <?php if ($_SESSION['user'] ?? false) : ?>
                                <img src="<?= $avatar ?>?v=<?= time() ?>"
                                     alt="" class="size-8 rounded-full object-cover object-center"/>
                            <?php else : ?>
                                <button>
                                    <a href="/register"
                                       class=" <?= urlis("/register") ? "bg-gray-900 text-white" : "text-grey" ?> block rounded-md px-3 py-2  text-base font-medium text-gray-300 hover:bg-gray-700 hover:text-white">
                                        Register</a>
                                </button>

                                <button type="submit">
                                    <a href="/login"
                                       class=" <?= urlis("/login") ? "bg-gray-900 text-white" : "text-grey" ?> block rounded-md px-3 py-2  text-base font-medium text-gray-300 hover:bg-gray-700 hover:text-white">
                                        Login</a>
                                </button>

                            <?php endif; ?>

                        </button>

                    </div>

                    <!--
                      Dropdown menu, show/hide based on menu state.

                      Entering: "transition ease-out duration-100"
                        From: "transform opacity-0 scale-95"
                        To: "transform opacity-100 scale-100"
                      Leaving: "transition ease-in duration-75"
                        From: "transform opacity-100 scale-100"
                        To: "transform opacity-0 scale-95"
                    -->
                    <?php if ($_SESSION['user'] ?? false): ?>
                        <div role="menu" tabindex="-1" aria-labelledby="user-menu-button" aria-orientation="vertical"
                             class="absolute right-0 z-10 mt-2 w-48 origin-top-right rounded-md bg-white py-1 shadow-lg ring-1 ring-black/5 focus:outline-hidden">
                            <!-- Active: "bg-gray-100 outline-hidden", Not Active: "" -->
                            <a id="user-menu-item-0" role="menuitem" href="/profile" tabindex="-1"
                               class="<?= urlis("/profile") ? "bg-gray-900 text-white" : "text-grey" ?> block px-4 py-2 text-sm text-gray-700">Your
                                Profile</a>
                            <a id="user-menu-item-1" role="menuitem" href="#" tabindex="-1"
                               class="block px-4 py-2 text-sm text-gray-700">Settings</a>

                            <form METHOD="POST" action="/login">
                                <input type="hidden" name="_methode" value="DELETE">
                                <button id="user-menu-item-2"
                                        role="menuitem"
                                        tabindex="-1"
                                        class="cursor-pointer block px-4 py-2 text-sm text-gray-700">
                                    Log Out
                                </button>
                            </form>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Mobile menu, show/hide based on menu state. -->
    <div id="mobile-menu" class="sm:hidden">
        <div class="space-y-1 px-2 pt-2 pb-3">
            <!-- Current: "bg-gray-900 text-white", Default: "text-gray-300 hover:bg-gray-700 hover:text-white" -->
            <a href="#" aria-current="page"
               class="block rounded-md bg-gray-900 px-3 py-2 text-base font-medium text-white">Home</a>
            <a href="#"
               class="block rounded-md px-3 py-2 text-base font-medium text-gray-300 hover:bg-gray-700 hover:text-white">About
                Us</a>
            <a href="#"
               class="block rounded-md px-3 py-2 text-base font-medium text-gray-300 hover:bg-gray-700 hover:text-white">Contact
                Us</a>
            <a href="#"
               class="block rounded-md px-3 py-2 text-base font-medium text-gray-300 hover:bg-gray-700 hover:text-white">Laracast</a>
        </div>
    </div>
</nav>
