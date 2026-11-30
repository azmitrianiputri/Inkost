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
                <?= isset($pageTitle) ? htmlspecialchars($pageTitle) : 'InKost Dashboard'; ?>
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
            <span class="me-1 block text-sm font-medium dark:text-white">Admin</span>
        </div>
    </header>