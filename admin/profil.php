<?php
$pageTitle = "User Profile";
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/sidebar.php';
include __DIR__ . '/../includes/topbar.php';
?>

<!-- MAIN CONTENT -->
<main>
    <!-- Header Kartu Profil -->
    <div class="m-5 rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/3">
        <div class="flex flex-col items-center gap-5 sm:flex-row sm:justify-between">
            <div class="flex flex-col items-center gap-4 text-center sm:flex-row sm:text-left">
                <!-- Avatar Inisial -->
                <div class="flex h-16 w-16 items-center justify-center rounded-full bg-blue-600 text-xl font-bold text-white shadow-sm">
                    AD
                </div>
                <div>
                    <div class="flex flex-wrap items-center justify-center gap-2 sm:justify-start">
                        <h3 class="text-lg font-semibold text-gray-800 dark:text-white/90">Admin InKost</h3>
                        <span class="rounded-lg bg-blue-50 px-2.5 py-0.5 text-xs font-medium text-blue-600 dark:bg-blue-500/15 dark:text-blue-400">
                            Administrator
                        </span>
                    </div>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">admin@inkost.id • 081234567890</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Grid 2 Kolom: Informasi Akun & Ganti Password -->
    <div class="m-5 grid grid-cols-1 gap-5 lg:grid-cols-12">
        <!-- ========================================== -->
        <!-- BAGIAN 1: EDIT PROFIL & BIODATA ADMIN      -->
        <!-- ========================================== -->
        <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/3 lg:col-span-7">
            <div class="px-6 py-5">
                <h3 class="text-base font-medium text-gray-800 dark:text-white/90">Informasi Profil & Akun</h3>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Perbarui data diri admin, kontak, dan alamat pengelola kos.</p>
            </div>

            <div class="border-t border-gray-100 p-4 sm:p-6 dark:border-gray-800">
                <form action="" method="POST" class="space-y-4">
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <!-- Nama Lengkap (Tabel Admin) -->
                        <div class="sm:col-span-2">
                            <label for="nama" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                                Nama Lengkap Admin
                            </label>
                            <input type="text" id="nama" name="nama" value="Admin InKost" required
                                class="h-11 w-full rounded-[10px] border border-gray-300 bg-white px-4 py-2.5 text-sm font-normal text-gray-800 shadow-theme-xs outline-hidden transition-colors focus:border-brand-300 focus:ring-3 focus:ring-brand-500/20 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:focus:border-brand-500/40" />
                        </div>

                        <!-- Username (Tabel User) -->
                        <div>
                            <label for="username" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                                Username
                            </label>
                            <input type="text" id="username" name="username" value="admin_inkost" required
                                class="h-11 w-full rounded-[10px] border border-gray-300 bg-white px-4 py-2.5 text-sm font-normal text-gray-800 shadow-theme-xs outline-hidden transition-colors focus:border-brand-300 focus:ring-3 focus:ring-brand-500/20 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:focus:border-brand-500/40" />
                        </div>

                        <!-- No. HP / WhatsApp (Tabel Admin) -->
                        <div>
                            <label for="no_hp" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                                No. HP / WhatsApp
                            </label>
                            <input type="text" id="no_hp" name="no_hp" value="081234567890" required
                                class="h-11 w-full rounded-[10px] border border-gray-300 bg-white px-4 py-2.5 text-sm font-normal text-gray-800 shadow-theme-xs outline-hidden transition-colors focus:border-brand-300 focus:ring-3 focus:ring-brand-500/20 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:focus:border-brand-500/40" />
                        </div>

                        <!-- Email (Tabel User) -->
                        <div class="sm:col-span-2">
                            <label for="email" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                                Email
                            </label>
                            <input type="email" id="email" name="email" value="admin@inkost.id" required
                                class="h-11 w-full rounded-[10px] border border-gray-300 bg-white px-4 py-2.5 text-sm font-normal text-gray-800 shadow-theme-xs outline-hidden transition-colors focus:border-brand-300 focus:ring-3 focus:ring-brand-500/20 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:focus:border-brand-500/40" />
                        </div>
                    </div>

                    <div class="flex items-center justify-end gap-3 pt-2">
                        <button type="submit" name="update_profil"
                            class="rounded-[10px] bg-blue-600 px-5 py-2.5 text-sm font-medium text-white transition hover:bg-blue-700">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- BAGIAN 2: UBAH PASSWORD -->
        <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/3 lg:col-span-5">
            <div class="px-6 py-5">
                <h3 class="text-base font-medium text-gray-800 dark:text-white/90">Keamanan & Password</h3>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Ubah password akun secara berkala untuk keamanan data keuangan.</p>
            </div>

            <div class="border-t border-gray-100 p-4 sm:p-6 dark:border-gray-800">
                <form action="" method="POST" class="space-y-4">
                    <!-- Password Lama -->
                    <div>
                        <label for="password_lama" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                            Password Saat Ini
                        </label>
                        <input type="password" id="password_lama" name="password_lama" placeholder="Masukkan password saat ini" required
                            class="h-11 w-full rounded-[10px] border border-gray-300 bg-white px-4 py-2.5 text-sm font-normal text-gray-800 shadow-theme-xs outline-hidden transition-colors placeholder:text-gray-400 focus:border-brand-300 focus:ring-3 focus:ring-brand-500/20 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-gray-500 dark:focus:border-brand-500/40" />
                    </div>

                    <!-- Password Baru -->
                    <div>
                        <label for="password_baru" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                            Password Baru
                        </label>
                        <input type="password" id="password_baru" name="password_baru" placeholder="Minimal 6 karakter" required
                            class="h-11 w-full rounded-[10px] border border-gray-300 bg-white px-4 py-2.5 text-sm font-normal text-gray-800 shadow-theme-xs outline-hidden transition-colors placeholder:text-gray-400 focus:border-brand-300 focus:ring-3 focus:ring-brand-500/20 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-gray-500 dark:focus:border-brand-500/40" />
                    </div>

                    <!-- Konfirmasi Password Baru -->
                    <div>
                        <label for="konfirmasi_password" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                            Konfirmasi Password Baru
                        </label>
                        <input type="password" id="konfirmasi_password" name="konfirmasi_password" placeholder="Ulangi password baru" required
                            class="h-11 w-full rounded-[10px] border border-gray-300 bg-white px-4 py-2.5 text-sm font-normal text-gray-800 shadow-theme-xs outline-hidden transition-colors placeholder:text-gray-400 focus:border-brand-300 focus:ring-3 focus:ring-brand-500/20 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-gray-500 dark:focus:border-brand-500/40" />
                    </div>

                    <div class="flex items-center justify-end gap-3 pt-2">
                        <button type="submit" name="ubah_password"
                            class="rounded-[10px] bg-gray-800 px-5 py-2.5 text-sm font-medium text-white transition hover:bg-gray-900 dark:bg-blue-600 dark:hover:bg-blue-700">
                            Update Password
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- ========================================== -->
    <!-- BAGIAN 3: KELOLA AKUN ADMIN (TAMBAH ADMIN) -->
    <!-- ========================================== -->
    <div class="m-5 grid grid-cols-1 gap-5 lg:grid-cols-12">
        <!-- Form Tambah Admin Baru (5 Kolom) -->
        <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/3 lg:col-span-5">
            <div class="px-6 py-5">
                <h3 class="text-base font-medium text-gray-800 dark:text-white/90">Tambah Admin Baru</h3>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Buat akun pengelola tambahan untuk membantu administrasi kos.</p>
            </div>

            <div class="border-t border-gray-100 p-4 sm:p-6 dark:border-gray-800">
                <form action="" method="POST" class="space-y-4">
                    <!-- Nama Admin -->
                    <div>
                        <label for="nama_admin_baru" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                            Nama Lengkap
                        </label>
                        <input type="text" id="nama_admin_baru" name="nama" placeholder="Contoh: Rina Marlina" required
                            class="h-11 w-full rounded-[10px] border border-gray-300 bg-white px-4 py-2.5 text-sm font-normal text-gray-800 shadow-theme-xs outline-hidden transition-colors placeholder:text-gray-400 focus:border-brand-300 focus:ring-3 focus:ring-brand-500/20 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-gray-500 dark:focus:border-brand-500/40" />
                    </div>

                    <!-- Username & No HP -->
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label for="username_admin_baru" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                                Username
                            </label>
                            <input type="text" id="username_admin_baru" name="username" placeholder="rina_admin" required
                                class="h-11 w-full rounded-[10px] border border-gray-300 bg-white px-4 py-2.5 text-sm font-normal text-gray-800 shadow-theme-xs outline-hidden transition-colors placeholder:text-gray-400 focus:border-brand-300 focus:ring-3 focus:ring-brand-500/20 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-gray-500 dark:focus:border-brand-500/40" />
                        </div>

                        <div>
                            <label for="no_hp_admin_baru" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                                No. HP / WhatsApp
                            </label>
                            <input type="text" id="no_hp_admin_baru" name="no_hp" placeholder="0812..." required
                                class="h-11 w-full rounded-[10px] border border-gray-300 bg-white px-4 py-2.5 text-sm font-normal text-gray-800 shadow-theme-xs outline-hidden transition-colors placeholder:text-gray-400 focus:border-brand-300 focus:ring-3 focus:ring-brand-500/20 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-gray-500 dark:focus:border-brand-500/40" />
                        </div>
                    </div>

                    <!-- Email -->
                    <div>
                        <label for="email_admin_baru" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                            Email
                        </label>
                        <input type="email" id="email_admin_baru" name="email" placeholder="rina@inkost.id" required
                            class="h-11 w-full rounded-[10px] border border-gray-300 bg-white px-4 py-2.5 text-sm font-normal text-gray-800 shadow-theme-xs outline-hidden transition-colors placeholder:text-gray-400 focus:border-brand-300 focus:ring-3 focus:ring-brand-500/20 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-gray-500 dark:focus:border-brand-500/40" />
                    </div>

                    <!-- Password -->
                    <div>
                        <label for="password_admin_baru" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                            Password
                        </label>
                        <input type="password" id="password_admin_baru" name="password" placeholder="Minimal 6 karakter" required
                            class="h-11 w-full rounded-[10px] border border-gray-300 bg-white px-4 py-2.5 text-sm font-normal text-gray-800 shadow-theme-xs outline-hidden transition-colors placeholder:text-gray-400 focus:border-brand-300 focus:ring-3 focus:ring-brand-500/20 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-gray-500 dark:focus:border-brand-500/40" />
                    </div>

                    <!-- Alamat -->
                    <div>
                        <label for="alamat_admin_baru" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                            Alamat
                        </label>
                        <textarea id="alamat_admin_baru" name="alamat" rows="2" placeholder="Alamat lengkap admin" required
                            class="w-full rounded-[10px] border border-gray-300 bg-white px-4 py-2.5 text-sm font-normal text-gray-800 shadow-theme-xs outline-hidden transition-colors placeholder:text-gray-400 focus:border-brand-300 focus:ring-3 focus:ring-brand-500/20 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-gray-500 dark:focus:border-brand-500/40"></textarea>
                    </div>

                    <div class="flex items-center justify-end gap-3 pt-2">
                        <button type="reset"
                            class="rounded-[10px] border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 transition hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-white/5">
                            Reset
                        </button>
                        <button type="submit" name="tambah_admin"
                            class="rounded-[10px] bg-blue-600 px-4 py-2 text-sm font-medium text-white transition hover:bg-blue-700">
                            Tambah Admin
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Tabel Daftar Admin Aktif (7 Kolom) -->
        <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/3 lg:col-span-7">
            <div class="px-6 py-5">
                <h3 class="text-base font-medium text-gray-800 dark:text-white/90">Daftar Akun Admin</h3>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Pengelola yang memiliki akses ke panel admin InKost.</p>
            </div>

            <div class="border-t border-gray-100 p-4 sm:p-6 dark:border-gray-800">
                <div class="overflow-hidden rounded-xl border border-gray-200 bg-white dark:border-white/5 dark:bg-white/3">
                    <div class="max-w-full overflow-x-auto">
                        <table class="min-w-full">
                            <thead class="border-b border-gray-100 dark:border-white/5">
                                <tr>
                                    <th class="px-5 py-3 text-start text-xs font-medium whitespace-nowrap text-gray-500 dark:text-gray-400">
                                        No
                                    </th>
                                    <th class="px-5 py-3 text-start text-xs font-medium whitespace-nowrap text-gray-500 dark:text-gray-400">
                                        Nama & Username
                                    </th>
                                    <th class="px-5 py-3 text-start text-xs font-medium whitespace-nowrap text-gray-500 dark:text-gray-400">
                                        Kontak
                                    </th>
                                    <th class="px-5 py-3 text-start text-xs font-medium whitespace-nowrap text-gray-500 dark:text-gray-400">
                                        Aksi
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100 dark:divide-white/5">
                                <!-- Baris 1 (Akun yang sedang login) -->
                                <tr class="transition hover:bg-gray-50/50 dark:hover:bg-white/2">
                                    <td class="px-5 py-4 text-start text-sm whitespace-nowrap text-gray-500 dark:text-gray-400">
                                        1
                                    </td>
                                    <td class="px-5 py-4 text-start text-sm whitespace-nowrap">
                                        <div class="flex items-center gap-2">
                                            <span class="font-medium text-gray-800 dark:text-white/90">Admin InKost</span>
                                            <span class="rounded-md bg-blue-50 px-2 py-0.5 text-[11px] font-medium text-blue-600 dark:bg-blue-500/15 dark:text-blue-400">
                                                Anda
                                            </span>
                                        </div>
                                        <div class="text-xs text-gray-500 dark:text-gray-400">@admin_inkost</div>
                                    </td>
                                    <td class="px-5 py-4 text-start text-sm whitespace-nowrap text-gray-500 dark:text-gray-400">
                                        <div>admin@inkost.id</div>
                                        <div class="text-xs text-gray-400">081234567890</div>
                                    </td>
                                    <td class="px-5 py-4 text-start text-sm whitespace-nowrap text-gray-400 dark:text-gray-500">
                                        <span class="text-xs italic">Sedang Aktif</span>
                                    </td>
                                </tr>

                                <!-- Baris 2 (Admin Tambahan) -->
                                <tr class="transition hover:bg-gray-50/50 dark:hover:bg-white/2">
                                    <td class="px-5 py-4 text-start text-sm whitespace-nowrap text-gray-500 dark:text-gray-400">
                                        2
                                    </td>
                                    <td class="px-5 py-4 text-start text-sm whitespace-nowrap">
                                        <div class="font-medium text-gray-800 dark:text-white/90">Rina Marlina</div>
                                        <div class="text-xs text-gray-500 dark:text-gray-400">@rina_admin</div>
                                    </td>
                                    <td class="px-5 py-4 text-start text-sm whitespace-nowrap text-gray-500 dark:text-gray-400">
                                        <div>rina@inkost.id</div>
                                        <div class="text-xs text-gray-400">085798765432</div>
                                    </td>
                                    <td class="px-5 py-4 text-start text-sm whitespace-nowrap">
                                        <button type="button"
                                            class="rounded-lg bg-red-50 px-2.5 py-1 text-xs font-medium text-red-600 hover:bg-red-100 dark:bg-red-500/15 dark:text-red-500">
                                            Hapus
                                        </button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<?php include __DIR__ . '/../includes/footer.php'; ?>