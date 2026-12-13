<?php
$current_page = basename($_SERVER['PHP_SELF']);
$current_dir  = basename(dirname($_SERVER['PHP_SELF']));
$role         = function_exists('current_role') ? current_role() : 'admin';
$loggedIn     = function_exists('is_logged_in') ? is_logged_in() : false;

$active_class   = 'bg-blue-50 font-medium text-blue-600 dark:bg-blue-500/15 dark:text-blue-400';
$inactive_class = 'text-gray-600 hover:bg-gray-100 dark:text-gray-400 dark:hover:bg-gray-800 dark:hover:text-white';
?>

<!-- Backdrop untuk menutup sidebar saat klik di luar (layar < lg) -->
<div
    id="app-sidebar-backdrop"
    style="display: none;"
    class="fixed inset-0 z-40 bg-black/50 transition-opacity lg:hidden"
    aria-hidden="true"></div>

<!-- ===== Sidebar ===== -->
<aside
    id="app-sidebar"
    style="height: 100dvh; max-height: 100dvh;"
    class="fixed inset-y-0 left-0 z-50 hidden w-64 shrink-0 flex-col overflow-hidden border-r border-gray-200 bg-white px-4 py-5 transition-all duration-200 lg:sticky lg:top-0 lg:flex dark:border-gray-800 dark:bg-black"
    aria-label="sidebar navigation">

    <!-- Logo -->
    <div class="mb-7 flex h-10 shrink-0 items-center justify-between px-2">
        <a href="/index.php" class="flex items-center gap-2">
            <span class="text-lg font-bold tracking-tight text-gray-900 dark:text-white">
                In<span class="text-blue-600">Kost</span>
            </span>
            <span class="rounded-md bg-gray-100 px-2 py-0.5 text-[10px] font-semibold uppercase text-gray-500 dark:bg-gray-800 dark:text-gray-400">
                <?= $role === 'penyewa' ? 'Penyewa' : 'Admin' ?>
            </span>
        </a>
    </div>

    <!-- Menu -->
    <nav
        id="app-sidebar-nav"
        style="flex: 1 1 0%; min-height: 0; overflow-y: auto; overscroll-behavior: contain; -webkit-overflow-scrolling: touch;"
        class="flex flex-col gap-6 pr-1"
        aria-label="sidebar navigation">
        <?php if ($role === 'penyewa'): ?>
            <!-- MENU PENYEWA -->
            <div>
                <p class="mb-2 px-3 text-xs font-semibold text-gray-400 uppercase">MENU PENYEWA</p>
                <ul class="space-y-1">
                    <li>
                        <a href="/user/dashboard.php" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm <?= ($current_page == 'dashboard.php' || $current_page == 'index.php') ? $active_class : $inactive_class ?>">
                            <svg class="size-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <rect x="3" y="3" width="7" height="7" rx="1" />
                                <rect x="14" y="3" width="7" height="7" rx="1" />
                                <rect x="14" y="14" width="7" height="7" rx="1" />
                                <rect x="3" y="14" width="7" height="7" rx="1" />
                            </svg>
                            <span>Dashboard</span>
                        </a>
                    </li>
                    <li>
                        <a href="/user/kamar.php" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm <?= ($current_dir == 'user' && $current_page == 'kamar.php') ? $active_class : $inactive_class ?>">
                            <svg class="size-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z" />
                                <polyline points="9 22 9 12 15 12 15 22" />
                            </svg>
                            <span>Kamar & Fasilitas</span>
                        </a>
                    </li>
                </ul>
            </div>

            <!-- TRANSAKSI PENYEWA -->
            <div>
                <p class="mb-2 px-3 text-xs font-semibold text-gray-400 uppercase">PEMBAYARAN</p>
                <ul class="space-y-1">
                    <li>
                        <a href="/user/tagihan.php" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm <?= ($current_dir == 'user' && $current_page == 'tagihan.php') ? $active_class : $inactive_class ?>">
                            <svg class="size-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <rect x="2" y="5" width="20" height="14" rx="2" />
                                <line x1="2" y1="10" x2="22" y2="10" />
                            </svg>
                            <span>Tagihan & Bayar</span>
                        </a>
                    </li>
                </ul>
            </div>

            <!-- PROFIL PENYEWA -->
            <div>
                <p class="mb-2 px-3 text-xs font-semibold text-gray-400 uppercase">AKUN</p>
                <ul class="space-y-1">
                    <li>
                        <a href="/user/profil.php" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm <?= ($current_dir == 'user' && $current_page == 'profil.php') ? $active_class : $inactive_class ?>">
                            <svg class="size-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
                                <circle cx="12" cy="7" r="4" />
                            </svg>
                            <span>Profil Saya</span>
                        </a>
                    </li>
                    <li>
                        <a href="/auth/logout.php" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm text-red-600 hover:bg-red-50 dark:text-red-400 dark:hover:bg-red-500/10">
                            <svg class="size-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                                <polyline points="16 17 21 12 16 7" />
                                <line x1="21" y1="12" x2="9" y2="12" />
                            </svg>
                            <span>Keluar</span>
                        </a>
                    </li>
                </ul>
            </div>
        <?php else: ?>

            <!-- MENU ADMIN -->
            <div>
                <p class="mb-2 px-3 text-xs font-semibold text-gray-400 uppercase">MENU</p>
                <ul class="space-y-1">
                    <li>
                        <a href="/index.php" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm <?= ($current_page == 'index.php') ? $active_class : $inactive_class ?>">
                            <svg class="size-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <rect x="3" y="3" width="7" height="7" rx="1" />
                                <rect x="14" y="3" width="7" height="7" rx="1" />
                                <rect x="14" y="14" width="7" height="7" rx="1" />
                                <rect x="3" y="14" width="7" height="7" rx="1" />
                            </svg>
                            <span>Dashboard</span>
                        </a>
                    </li>
                    <li>
                        <a href="../admin/penyewa.php" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm <?= ($current_page == 'penyewa.php') ? $active_class : $inactive_class ?>">
                            <svg class="size-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                                <circle cx="9" cy="7" r="4" />
                                <path d="M22 21v-2a4 4 0 0 0-3-3.87" />
                                <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                            </svg>
                            <span>Data Penyewa</span>
                        </a>
                    </li>
                    <li>
                        <a href="../admin/sewa.php" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm <?= ($current_page == 'sewa.php') ? $active_class : $inactive_class ?>">
                            <svg class="size-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                                <path d="M14 2v6h6" />
                            </svg>
                            <span>Data Sewa</span>
                        </a>
                    </li>
                    <li>
                        <a href="../admin/kamar.php" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm <?= ($current_dir == 'admin' && $current_page == 'kamar.php') ? $active_class : $inactive_class ?>">
                            <svg class="size-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z" />
                                <polyline points="9 22 9 12 15 12 15 22" />
                            </svg>
                            <span>Kamar & Lantai</span>
                        </a>
                    </li>
                    <li>
                        <a href="../admin/fasilitas.php" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm <?= ($current_page == 'fasilitas.php') ? $active_class : $inactive_class ?>">
                            <svg class="size-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <circle cx="12" cy="12" r="3" />
                                <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z" />
                            </svg>
                            <span>Data Fasilitas</span>
                        </a>
                    </li>
                </ul>
            </div>

            <!-- TRANSACTION -->
            <div>
                <p class="mb-2 px-3 text-xs font-semibold text-gray-400 uppercase">TRANSACTION</p>
                <ul class="space-y-1">
                    <li>
                        <a href="../admin/tagihan.php" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm <?= ($current_dir == 'admin' && $current_page == 'tagihan.php') ? $active_class : $inactive_class ?>">
                            <svg class="size-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M4 4h16v16H4z" />
                                <path d="M8 10h8M8 14h5" />
                            </svg>
                            <span>Tagihan</span>
                        </a>
                    </li>
                    <li>
                        <a href="../admin/pembayaran.php" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm <?= ($current_page == 'pembayaran.php') ? $active_class : $inactive_class ?>">
                            <svg class="size-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <rect x="2" y="5" width="20" height="14" rx="2" />
                                <line x1="2" y1="10" x2="22" y2="10" />
                            </svg>
                            <span>Pembayaran</span>
                        </a>
                    </li>
                    <li>
                        <a href="../admin/pengeluaran.php" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm <?= ($current_page == 'pengeluaran.php') ? $active_class : $inactive_class ?>">
                            <svg class="size-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <polyline points="22 17 13.5 8.5 8.5 13.5 2 7" />
                                <polyline points="16 17 22 17 22 11" />
                            </svg>
                            <span>Pengeluaran</span>
                        </a>
                    </li>
                </ul>
            </div>

            <!-- JURNAL -->
            <div>
                <p class="mb-2 px-3 text-xs font-semibold text-gray-400 uppercase">JURNAL</p>
                <ul class="space-y-1">
                    <li>
                        <a href="../admin/jurnal.php" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm <?= ($current_page == 'jurnal.php') ? $active_class : $inactive_class ?>">
                            <svg class="size-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z" />
                                <path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z" />
                            </svg>
                            <span>Data Jurnal</span>
                        </a>
                    </li>
                    <li>
                        <a href="../admin/laporan.php" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm <?= ($current_page == 'laporan.php') ? $active_class : $inactive_class ?>">
                            <svg class="size-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <line x1="18" y1="20" x2="18" y2="10" />
                                <line x1="12" y1="20" x2="12" y2="4" />
                                <line x1="6" y1="20" x2="6" y2="14" />
                            </svg>
                            <span>Laporan Keuangan</span>
                        </a>
                    </li>
                </ul>
            </div>

            <!-- PROFIL -->
            <div>
                <p class="mb-2 px-3 text-xs font-semibold text-gray-400 uppercase">PROFIL</p>
                <ul class="space-y-1">
                    <li>
                        <a href="../admin/profil.php" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm <?= ($current_dir == 'admin' && $current_page == 'profil.php') ? $active_class : $inactive_class ?>">
                            <svg class="size-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
                                <circle cx="12" cy="7" r="4" />
                            </svg>
                            <span>User Profile</span>
                        </a>
                    </li>
                    <li>
                        <?php if ($loggedIn): ?>
                            <a href="/auth/logout.php" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm text-red-600 hover:bg-red-50 dark:text-red-400 dark:hover:bg-red-500/10">
                                <svg class="size-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                                    <polyline points="16 17 21 12 16 7" />
                                    <line x1="21" y1="12" x2="9" y2="12" />
                                </svg>
                                <span>Keluar</span>
                            </a>
                        <?php else: ?>
                            <a href="/auth/login.php" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm <?= $inactive_class ?>">
                                <svg class="size-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4" />
                                    <polyline points="10 17 15 12 10 7" />
                                    <line x1="15" y1="12" x2="3" y2="12" />
                                </svg>
                                <span>Login Akun</span>
                            </a>
                        <?php endif; ?>
                    </li>
                </ul>
            </div>
        <?php endif; ?>
    </nav>
</aside>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const sidebar = document.getElementById('app-sidebar');
        const backdrop = document.getElementById('app-sidebar-backdrop');
        if (!sidebar) return;

        // Cari kemungkinan overlay/backdrop bawaan template di luar sidebar
        const hideOtherBackdrops = () => {
            document.querySelectorAll('[id*="backdrop"], [id*="overlay"], [class*="backdrop"], [class*="overlay"]').forEach((el) => {
                if (el !== backdrop && el !== sidebar && !sidebar.contains(el)) {
                    el.classList.add('hidden');
                    el.style.display = 'none';
                }
            });
        };

        const closeSidebar = () => {
            sidebar.classList.add('hidden');
            sidebar.classList.remove('flex', 'block');
            sidebar.style.display = '';
            sidebar.style.flexDirection = '';

            if (backdrop) backdrop.style.display = 'none';
            hideOtherBackdrops();

            document.documentElement.style.overflow = '';
            document.body.style.overflow = '';
        };

        const syncSidebarState = () => {
            const isMobile = window.innerWidth < 1024;
            const isVisible = !sidebar.classList.contains('hidden');

            if (isVisible && isMobile) {
                sidebar.style.display = 'flex';
                sidebar.style.flexDirection = 'column';
                // Sembunyikan backdrop bawaan agar tidak dobel gelap/abu-abu
                hideOtherBackdrops();
                if (backdrop) backdrop.style.display = 'block';
                document.documentElement.style.overflow = 'hidden';
                document.body.style.overflow = 'hidden';
            } else {
                sidebar.style.display = '';
                sidebar.style.flexDirection = '';
                if (backdrop) backdrop.style.display = 'none';
                hideOtherBackdrops();
                document.documentElement.style.overflow = '';
                document.body.style.overflow = '';
            }
        };

        if (backdrop) {
            backdrop.addEventListener('click', closeSidebar);
        }

        document.addEventListener('click', (e) => {
            if (window.innerWidth >= 1024) return;
            if (sidebar.classList.contains('hidden')) return;

            const clickedInsideSidebar = sidebar.contains(e.target);
            const clickedToggleBtn = e.target.closest('button, [data-sidebar-toggle], [aria-controls="app-sidebar"]');

            if (!clickedInsideSidebar && !clickedToggleBtn) {
                closeSidebar();
            }
        });

        const observer = new MutationObserver(syncSidebarState);
        observer.observe(sidebar, {
            attributes: true,
            attributeFilter: ['class']
        });
        window.addEventListener('resize', syncSidebarState);
    });
</script>