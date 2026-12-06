<!-- ===== Right Content (Header + Main bertumpuk ke bawah) ===== -->
<div class="flex min-w-0 flex-1 flex-col">
    <!-- Header -->
    <header class="sticky top-0 z-20 flex items-center justify-between border-b border-gray-200 bg-white px-4 py-3 sm:px-6 dark:border-gray-800 dark:bg-gray-900">
        <div class="flex items-center gap-3">
            <!-- Tombol Toggle Sidebar (selalu ada di header) -->
            <button
                id="sidebar-toggle-btn"
                type="button"
                aria-label="Toggle Sidebar"
                class="inline-flex size-10 items-center justify-center rounded-lg border border-gray-200 text-gray-600 hover:bg-gray-100 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-gray-800">
                <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <line x1="3" y1="6" x2="21" y2="6" />
                    <line x1="3" y1="12" x2="21" y2="12" />
                    <line x1="3" y1="18" x2="21" y2="18" />
                </svg>
            </button>

            <h1 class="text-base font-semibold text-gray-800 sm:text-lg dark:text-white">
                InKost
            </h1>
        </div>

        <!-- Dark / Light Mode Toggle Button -->
        <div class="flex items-center gap-3">
            <button
                id="theme-toggle"
                type="button"
                aria-label="Toggle Dark and Light Mode"
                class="inline-flex size-10 items-center justify-center rounded-full border border-gray-200 bg-white text-gray-600 transition-colors hover:bg-gray-100 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700">
                <svg class="hidden size-5 dark:block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="12" cy="12" r="4" />
                    <path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41" />
                </svg>
                <svg class="block size-5 dark:hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z" />
                </svg>
            </button>
            <div class="flex items-center gap-2">
                <span class="me-1 block text-sm font-medium dark:text-white"><?= function_exists('e') ? e($_SESSION['nama'] ?? 'Admin') : 'Admin' ?></span>
                <?php if (function_exists('is_logged_in') && is_logged_in()): ?>
                    <span class="hidden rounded-md bg-blue-50 px-2 py-0.5 text-[11px] font-medium capitalize text-blue-600 sm:inline-block dark:bg-blue-500/15 dark:text-blue-400">
                        <?= e($_SESSION['role'] ?? 'admin') ?>
                    </span>
                    <a href="/auth/logout.php"
                        class="rounded-lg border border-gray-200 px-2.5 py-1 text-xs font-medium text-gray-600 transition hover:bg-gray-100 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-gray-800">
                        Keluar
                    </a>
                <?php else: ?>
                    <a href="/auth/login.php"
                        class="rounded-lg bg-blue-600 px-2.5 py-1 text-xs font-medium text-white transition hover:bg-blue-700">
                        Login
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </header>
    <?php if (function_exists('render_flash')) render_flash(); ?>