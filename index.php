<?php
$pageTitle = "Dashboard Utama";
include __DIR__ . '/includes/header.php';   // 1. Buka <html>, <head>, <body>, dan <div class="flex min-h-screen w-full">
include __DIR__ . '/includes/sidebar.php';  // 2. Tampilkan <aside id="app-sidebar">, lalu buka <div class="flex min-w-0 flex-1 flex-col"> + <header>
include __DIR__ . '/includes/topbar.php';  // 2. Tampilkan <aside id="app-sidebar">, lalu buka <div class="flex min-w-0 flex-1 flex-col"> + <header>
?>

<!-- 3. <main> berada SETELAH <header> (di dalam Right Content) -->
<main id="main-content" class="flex-1 p-4 sm:p-6">
    <div class="rounded-xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-gray-800">
        <h2 class="text-lg font-semibold">Selamat Datang</h2>
        <p class="mt-2 text-sm text-gray-600 dark:text-gray-300">
            Konten halaman utama di sini.
        </p>
    </div>
</main>

<?php include __DIR__ . '/includes/footer.php'; // 4. Tutup Right Content, wrapper utama, <script>, dan </body></html> ?>