<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/auth.php';

cek_akses(['admin']);
require_admin();

$currentUserId = (int) ($_SESSION['user_id'] ?? 1);

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    if (require_db_for_post()) {
        try {
            if (isset($_POST['update_profil'])) {
                $nama     = trim($_POST['nama'] ?? '');
                $username = trim($_POST['username'] ?? '');
                $noHp     = trim($_POST['no_hp'] ?? '');
                $email    = trim($_POST['email'] ?? '');

                if ($nama === '' || $username === '' || $email === '') {
                    set_flash('error', 'Nama, username, dan email wajib diisi.');
                } else {
                    db()->beginTransaction();
                    $stmtUser = db()->prepare('UPDATE user SET username = ?, email = ? WHERE id_user = ?');
                    $stmtUser->execute([$username, $email, $currentUserId]);

                    $stmtAdmin = db()->prepare('UPDATE admin SET nama = ?, no_telp = ? WHERE id_user = ?');
                    $stmtAdmin->execute([$nama, $noHp, $currentUserId]);
                    db()->commit();

                    $_SESSION['nama']     = $nama;
                    $_SESSION['username'] = $username;
                    $_SESSION['email']    = $email;
                    set_flash('success', 'Profil admin berhasil diperbarui.');
                }
            } elseif (isset($_POST['ubah_password'])) {
                $passwordLama       = $_POST['password_lama'] ?? '';
                $passwordBaru       = $_POST['password_baru'] ?? '';
                $konfirmasiPassword = $_POST['konfirmasi_password'] ?? '';

                if (strlen($passwordBaru) < 6) {
                    set_flash('error', 'Password baru minimal 6 karakter.');
                } elseif ($passwordBaru !== $konfirmasiPassword) {
                    set_flash('error', 'Konfirmasi password baru tidak cocok.');
                } else {
                    $userRow = db_fetch_one('SELECT password FROM user WHERE id_user = ? LIMIT 1', [$currentUserId]);
                    if (!$userRow || !verify_user_password($passwordLama, $userRow['password'])) {
                        set_flash('error', 'Password saat ini tidak sesuai.');
                    } else {
                        $hash = password_hash($passwordBaru, PASSWORD_DEFAULT);
                        $stmt = db()->prepare('UPDATE user SET password = ? WHERE id_user = ?');
                        $stmt->execute([$hash, $currentUserId]);
                        set_flash('success', 'Password berhasil diperbarui.');
                    }
                }
            } elseif (isset($_POST['tambah_admin'])) {
                $idUserEdit = (int) ($_POST['id_user_edit'] ?? 0);
                $nama       = trim($_POST['nama'] ?? '');
                $username   = trim($_POST['username'] ?? '');
                $noHp       = trim($_POST['no_hp'] ?? '');
                $email      = trim($_POST['email'] ?? '');
                $password   = $_POST['password'] ?? '';
                $alamat     = trim($_POST['alamat'] ?? '');

                if ($idUserEdit > 0) {
                    if ($nama === '' || $username === '' || $email === '') {
                        set_flash('error', 'Nama, username, dan email wajib diisi.');
                    } elseif ($password !== '' && strlen($password) < 6) {
                        set_flash('error', 'Password baru minimal 6 karakter.');
                    } else {
                        db()->beginTransaction();
                        if ($password !== '') {
                            $stmtUser = db()->prepare('UPDATE user SET username = ?, email = ?, password = ? WHERE id_user = ? AND role = ?');
                            $stmtUser->execute([$username, $email, password_hash($password, PASSWORD_DEFAULT), $idUserEdit, 'admin']);
                        } else {
                            $stmtUser = db()->prepare('UPDATE user SET username = ?, email = ? WHERE id_user = ? AND role = ?');
                            $stmtUser->execute([$username, $email, $idUserEdit, 'admin']);
                        }

                        $stmtAdmin = db()->prepare('UPDATE admin SET nama = ?, no_telp = ?, alamat = ? WHERE id_user = ?');
                        $stmtAdmin->execute([$nama, $noHp, $alamat, $idUserEdit]);
                        db()->commit();

                        if ($idUserEdit === $currentUserId) {
                            $_SESSION['nama']     = $nama;
                            $_SESSION['username'] = $username;
                            $_SESSION['email']    = $email;
                        }

                        set_flash('success', 'Data akun admin berhasil diperbarui.');
                    }
                } else {
                    if ($nama === '' || $username === '' || $email === '' || strlen($password) < 6) {
                        set_flash('error', 'Lengkapi semua field dan pastikan password minimal 6 karakter.');
                    } else {
                        db()->beginTransaction();
                        $stmtUser = db()->prepare('INSERT INTO user (username, email, password, role) VALUES (?, ?, ?, ?)');
                        $stmtUser->execute([$username, $email, password_hash($password, PASSWORD_DEFAULT), 'admin']);
                        $newUserId = (int) db()->lastInsertId();

                        $stmtAdmin = db()->prepare('INSERT INTO admin (id_user, nama, no_telp, alamat) VALUES (?, ?, ?, ?)');
                        $stmtAdmin->execute([$newUserId, $nama, $noHp, $alamat]);
                        db()->commit();

                        set_flash('success', 'Akun admin baru berhasil ditambahkan.');
                    }
                }
            } elseif (isset($_POST['hapus_admin'])) {
                $hapusUserId = (int) ($_POST['id_user'] ?? 0);
                if ($hapusUserId > 0 && $hapusUserId !== $currentUserId) {
                    $stmt = db()->prepare('DELETE FROM user WHERE id_user = ? AND role = ?');
                    $stmt->execute([$hapusUserId, 'admin']);
                    set_flash('success', 'Akun admin berhasil dihapus.');
                } else {
                    set_flash('error', 'Tidak dapat menghapus akun yang sedang aktif.');
                }
            }
        } catch (PDOException $e) {
            if (db()->inTransaction()) {
                db()->rollBack();
            }
            set_flash('error', 'Terjadi kesalahan database: ' . $e->getMessage());
        }
    }
    redirect_self();
}

$editAdminData = null;
if (!empty($_GET['edit_admin'])) {
    $stmtEditAdmin = db()->prepare(
        "SELECT u.id_user, u.username, u.email, a.nama, a.no_telp, a.alamat
         FROM user u
         INNER JOIN admin a ON a.id_user = u.id_user
         WHERE u.id_user = ? AND u.role = 'admin' LIMIT 1"
    );
    $stmtEditAdmin->execute([(int) $_GET['edit_admin']]);
    $editAdminData = $stmtEditAdmin->fetch(PDO::FETCH_ASSOC) ?: null;
}

$baseUrl = strtok($_SERVER['REQUEST_URI'], '?');

$profilAktif = db_fetch_one(
    'SELECT u.id_user, u.username, u.email, a.nama, a.no_telp, a.alamat
     FROM user u
     LEFT JOIN admin a ON a.id_user = u.id_user
     WHERE u.id_user = ? LIMIT 1',
    [$currentUserId]
);

$daftarAdmin = db_fetch_all(
    "SELECT u.id_user, u.username, u.email, a.nama, a.no_telp
     FROM user u
     INNER JOIN admin a ON a.id_user = u.id_user
     WHERE u.role = 'admin'
     ORDER BY a.id_admin ASC"
);

$namaAktif     = $profilAktif['nama'] ?? 'Admin InKost';
$usernameAktif = $profilAktif['username'] ?? 'admin_inkost';
$noHpAktif     = $profilAktif['no_telp'] ?? '081234567890';
$emailAktif    = $profilAktif['email'] ?? 'admin@inkost.id';
$inisialAktif  = strtoupper(substr(preg_replace('/\s+/', '', $namaAktif), 0, 2) ?: 'AD');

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
                    <?= e($inisialAktif) ?>
                </div>
                <div>
                    <div class="flex flex-wrap items-center justify-center gap-2 sm:justify-start">
                        <h3 class="text-lg font-semibold text-gray-800 dark:text-white/90"><?= e($namaAktif) ?></h3>
                        <span class="rounded-lg bg-blue-50 px-2.5 py-0.5 text-xs font-medium text-blue-600 dark:bg-blue-500/15 dark:text-blue-400">
                            Administrator
                        </span>
                    </div>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400"><?= e($emailAktif) ?> • <?= e($noHpAktif) ?></p>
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
                <form action="<?= e($baseUrl) ?>" method="POST" class="space-y-4">
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <!-- Nama Lengkap (Tabel Admin) -->
                        <div class="sm:col-span-2">
                            <label for="nama" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                                Nama Lengkap Admin
                            </label>
                            <input type="text" id="nama" name="nama" value="<?= e($namaAktif) ?>" required
                                class="h-11 w-full rounded-[10px] border border-gray-300 bg-white px-4 py-2.5 text-sm font-normal text-gray-800 shadow-theme-xs outline-hidden transition-colors focus:border-brand-300 focus:ring-3 focus:ring-brand-500/20 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:focus:border-brand-500/40" />
                        </div>

                        <!-- Username (Tabel User) -->
                        <div>
                            <label for="username" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                                Username
                            </label>
                            <input type="text" id="username" name="username" value="<?= e($usernameAktif) ?>" required
                                class="h-11 w-full rounded-[10px] border border-gray-300 bg-white px-4 py-2.5 text-sm font-normal text-gray-800 shadow-theme-xs outline-hidden transition-colors focus:border-brand-300 focus:ring-3 focus:ring-brand-500/20 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:focus:border-brand-500/40" />
                        </div>

                        <!-- No. HP / WhatsApp (Tabel Admin) -->
                        <div>
                            <label for="no_hp" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                                No. HP / WhatsApp
                            </label>
                            <input type="text" id="no_hp" name="no_hp" value="<?= e($noHpAktif) ?>" required
                                class="h-11 w-full rounded-[10px] border border-gray-300 bg-white px-4 py-2.5 text-sm font-normal text-gray-800 shadow-theme-xs outline-hidden transition-colors focus:border-brand-300 focus:ring-3 focus:ring-brand-500/20 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:focus:border-brand-500/40" />
                        </div>

                        <!-- Email (Tabel User) -->
                        <div class="sm:col-span-2">
                            <label for="email" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                                Email
                            </label>
                            <input type="email" id="email" name="email" value="<?= e($emailAktif) ?>" required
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
                <form action="<?= e($baseUrl) ?>" method="POST" class="space-y-4">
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
    <div id="section-kelola-admin" class="m-5 grid grid-cols-1 gap-5 lg:grid-cols-12">
        <!-- Form Tambah / Edit Admin Baru (5 Kolom) -->
        <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/3 lg:col-span-5">
            <div class="px-6 py-5">
                <h3 class="text-base font-medium text-gray-800 dark:text-white/90">
                    <?= $editAdminData ? 'Edit Akun Admin' : 'Tambah Admin Baru' ?>
                </h3>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                    <?= $editAdminData ? 'Perbarui data biodata, kontak, atau password pengelola kos.' : 'Buat akun pengelola tambahan untuk membantu administrasi kos.' ?>
                </p>
            </div>

            <div class="border-t border-gray-100 p-4 sm:p-6 dark:border-gray-800">
                <form action="<?= e($baseUrl) ?>" method="POST" class="space-y-4">
                    <input type="hidden" name="id_user_edit" value="<?= (int) ($editAdminData['id_user'] ?? 0) ?>">

                    <!-- Nama Admin -->
                    <div>
                        <label for="nama_admin_baru" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                            Nama Lengkap
                        </label>
                        <input type="text" id="nama_admin_baru" name="nama" placeholder="Contoh: Rina Marlina" required
                            value="<?= e($editAdminData['nama'] ?? '') ?>"
                            class="h-11 w-full rounded-[10px] border border-gray-300 bg-white px-4 py-2.5 text-sm font-normal text-gray-800 shadow-theme-xs outline-hidden transition-colors placeholder:text-gray-400 focus:border-brand-300 focus:ring-3 focus:ring-brand-500/20 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-gray-500 dark:focus:border-brand-500/40" />
                    </div>

                    <!-- Username & No HP -->
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label for="username_admin_baru" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                                Username
                            </label>
                            <input type="text" id="username_admin_baru" name="username" placeholder="rina_admin" required
                                value="<?= e($editAdminData['username'] ?? '') ?>"
                                class="h-11 w-full rounded-[10px] border border-gray-300 bg-white px-4 py-2.5 text-sm font-normal text-gray-800 shadow-theme-xs outline-hidden transition-colors placeholder:text-gray-400 focus:border-brand-300 focus:ring-3 focus:ring-brand-500/20 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-gray-500 dark:focus:border-brand-500/40" />
                        </div>

                        <div>
                            <label for="no_hp_admin_baru" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                                No. HP / WhatsApp
                            </label>
                            <input type="text" id="no_hp_admin_baru" name="no_hp" placeholder="0812..." required
                                value="<?= e($editAdminData['no_telp'] ?? '') ?>"
                                class="h-11 w-full rounded-[10px] border border-gray-300 bg-white px-4 py-2.5 text-sm font-normal text-gray-800 shadow-theme-xs outline-hidden transition-colors placeholder:text-gray-400 focus:border-brand-300 focus:ring-3 focus:ring-brand-500/20 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-gray-500 dark:focus:border-brand-500/40" />
                        </div>
                    </div>

                    <!-- Email -->
                    <div>
                        <label for="email_admin_baru" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                            Email
                        </label>
                        <input type="email" id="email_admin_baru" name="email" placeholder="rina@inkost.id" required
                            value="<?= e($editAdminData['email'] ?? '') ?>"
                            class="h-11 w-full rounded-[10px] border border-gray-300 bg-white px-4 py-2.5 text-sm font-normal text-gray-800 shadow-theme-xs outline-hidden transition-colors placeholder:text-gray-400 focus:border-brand-300 focus:ring-3 focus:ring-brand-500/20 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-gray-500 dark:focus:border-brand-500/40" />
                    </div>

                    <!-- Password -->
                    <div>
                        <label for="password_admin_baru" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                            <?= $editAdminData ? 'Password Baru (Opsional)' : 'Password' ?>
                        </label>
                        <input type="password" id="password_admin_baru" name="password"
                            placeholder="<?= $editAdminData ? 'Kosongkan jika tidak ingin mengubah password' : 'Minimal 6 karakter' ?>"
                            <?= $editAdminData ? '' : 'required' ?>
                            class="h-11 w-full rounded-[10px] border border-gray-300 bg-white px-4 py-2.5 text-sm font-normal text-gray-800 shadow-theme-xs outline-hidden transition-colors placeholder:text-gray-400 focus:border-brand-300 focus:ring-3 focus:ring-brand-500/20 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-gray-500 dark:focus:border-brand-500/40" />
                    </div>

                    <!-- Alamat -->
                    <div>
                        <label for="alamat_admin_baru" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                            Alamat
                        </label>
                        <textarea id="alamat_admin_baru" name="alamat" rows="2" placeholder="Alamat lengkap admin" required
                            class="w-full rounded-[10px] border border-gray-300 bg-white px-4 py-2.5 text-sm font-normal text-gray-800 shadow-theme-xs outline-hidden transition-colors placeholder:text-gray-400 focus:border-brand-300 focus:ring-3 focus:ring-brand-500/20 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-gray-500 dark:focus:border-brand-500/40"><?= e($editAdminData['alamat'] ?? '') ?></textarea>
                    </div>

                    <div class="flex items-center justify-end gap-3 pt-2">
                        <?php if ($editAdminData): ?>
                            <a href="<?= e($baseUrl) ?>"
                                class="rounded-[10px] border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 transition hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-white/5">
                                Batal
                            </a>
                        <?php else: ?>
                            <button type="reset"
                                class="rounded-[10px] border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 transition hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-white/5">
                                Reset
                            </button>
                        <?php endif; ?>
                        <button type="submit" name="tambah_admin"
                            class="rounded-[10px] bg-blue-600 px-4 py-2 text-sm font-medium text-white transition hover:bg-blue-700">
                            <?= $editAdminData ? 'Update Admin' : 'Tambah Admin' ?>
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
                                <?php if (!empty($daftarAdmin)): ?>
                                    <?php foreach ($daftarAdmin as $i => $adm): ?>
                                        <tr class="transition hover:bg-gray-50/50 dark:hover:bg-white/2">
                                            <td class="px-5 py-4 text-start text-sm whitespace-nowrap text-gray-500 dark:text-gray-400">
                                                <?= $i + 1 ?>
                                            </td>
                                            <td class="px-5 py-4 text-start text-sm whitespace-nowrap">
                                                <div class="flex items-center gap-2">
                                                    <span class="font-medium text-gray-800 dark:text-white/90"><?= e($adm['nama']) ?></span>
                                                    <?php if ((int) $adm['id_user'] === $currentUserId): ?>
                                                        <span class="rounded-md bg-blue-50 px-2 py-0.5 text-[11px] font-medium text-blue-600 dark:bg-blue-500/15 dark:text-blue-400">
                                                            Anda
                                                        </span>
                                                    <?php endif; ?>
                                                </div>
                                                <div class="text-xs text-gray-500 dark:text-gray-400">@<?= e($adm['username']) ?></div>
                                            </td>
                                            <td class="px-5 py-4 text-start text-sm whitespace-nowrap text-gray-500 dark:text-gray-400">
                                                <div><?= e($adm['email']) ?></div>
                                                <div class="text-xs text-gray-400"><?= e($adm['no_telp']) ?></div>
                                            </td>
                                            <td class="px-5 py-4 text-start text-sm whitespace-nowrap">
                                                <div class="flex items-center gap-2">
                                                    <a href="<?= e($baseUrl) ?>?edit_admin=<?= (int) $adm['id_user'] ?>#section-kelola-admin"
                                                        class="rounded-lg bg-amber-50 px-2.5 py-1 text-xs font-medium text-amber-600 hover:bg-amber-100 dark:bg-amber-500/15 dark:text-amber-400">
                                                        Edit
                                                    </a>
                                                    <?php if ((int) $adm['id_user'] === $currentUserId): ?>
                                                        <span class="text-xs italic text-gray-400 dark:text-gray-500">Sedang Aktif</span>
                                                    <?php else: ?>
                                                        <form action="<?= e($baseUrl) ?>" method="POST" onsubmit="return confirm('Hapus akun admin ini?');" class="inline">
                                                            <input type="hidden" name="id_user" value="<?= (int) $adm['id_user'] ?>">
                                                            <button type="submit" name="hapus_admin"
                                                                class="rounded-lg bg-red-50 px-2.5 py-1 text-xs font-medium text-red-600 hover:bg-red-100 dark:bg-red-500/15 dark:text-red-500">
                                                                Hapus
                                                            </button>
                                                        </form>
                                                    <?php endif; ?>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="4" class="px-5 py-6 text-center text-sm text-gray-500 dark:text-gray-400">
                                            Belum ada data admin di database.
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<?php include __DIR__ . '/../includes/footer.php'; ?>