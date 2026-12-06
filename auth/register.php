<?php
require_once __DIR__ . '/../config/database.php';

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST' && isset($_POST['register'])) {
    if (require_db_for_post()) {
        $username     = trim($_POST['username'] ?? '');
        $email        = trim($_POST['email'] ?? '');
        $password     = $_POST['password'] ?? '';
        $konfirmasi   = $_POST['konfirmasi_password'] ?? '';
        $nama         = trim($_POST['nama'] ?? '');
        $nik          = trim($_POST['nik'] ?? '');
        $noTelp       = trim($_POST['no_telp'] ?? '');
        $jenisKelamin = trim($_POST['jenis_kelamin'] ?? 'L');
        $pekerjaan    = trim($_POST['pekerjaan'] ?? '');

        if ($username === '' || $email === '' || strlen($password) < 6 || $nama === '' || strlen($nik) !== 16) {
            set_flash('error', 'Pastikan username, email, nama, NIK (16 digit), dan password (min. 6 karakter) terisi benar.');
        } elseif ($password !== $konfirmasi) {
            set_flash('error', 'Konfirmasi password tidak cocok.');
        } else {
            try {
                $cek = db_fetch_one('SELECT id_user FROM user WHERE username = ? OR email = ? LIMIT 1', [$username, $email]);
                $cekNik = db_fetch_one('SELECT id_penyewa FROM penyewa WHERE nik = ? LIMIT 1', [$nik]);

                if ($cek) {
                    set_flash('error', 'Username atau email sudah terdaftar.');
                } elseif ($cekNik) {
                    set_flash('error', 'NIK sudah terdaftar di sistem.');
                } else {
                    db()->beginTransaction();
                    $stmtUser = db()->prepare('INSERT INTO user (username, email, password, role) VALUES (?, ?, ?, ?)');
                    $stmtUser->execute([$username, $email, password_hash($password, PASSWORD_DEFAULT), 'penyewa']);
                    $newUserId = (int) db()->lastInsertId();

                    $stmtPenyewa = db()->prepare(
                        'INSERT INTO penyewa (id_user, nama, nik, no_telp, jenis_kelamin, pekerjaan)
                         VALUES (?, ?, ?, ?, ?, ?)'
                    );
                    $stmtPenyewa->execute([$newUserId, $nama, $nik, $noTelp, $jenisKelamin, $pekerjaan]);
                    db()->commit();

                    set_flash('success', 'Pendaftaran berhasil! Silakan login menggunakan akun Anda.');
                    header('Location: login.php');
                    exit;
                }
            } catch (PDOException $e) {
                if (db()->inTransaction()) {
                    db()->rollBack();
                }
                set_flash('error', 'Gagal mendaftar: ' . $e->getMessage());
            }
        }
    }
    redirect_self();
}

$regFlash = get_flash();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Daftar Akun Penyewa - InKost</title>
    <link href="/assets/css/style.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="min-h-screen bg-gray-50 flex items-center justify-center p-4 dark:bg-gray-950">
    <div class="w-full max-w-lg rounded-2xl border border-gray-200 bg-white p-6 sm:p-8 shadow-sm dark:border-gray-800 dark:bg-gray-900">
        <!-- Logo & Judul -->
        <div class="mb-6 text-center">
            <h1 class="text-2xl font-bold text-gray-800 dark:text-white">In<span class="text-blue-600">Kost</span></h1>
            <p class="mt-1.5 text-sm text-gray-500 dark:text-gray-400">Buat akun penyewa baru untuk memantau kamar & tagihan</p>
        </div>

        <?php if ($regFlash): ?>
            <?php
            $alertClass = $regFlash['type'] === 'success'
                ? 'border-green-200 bg-green-50 text-green-700 dark:border-green-500/30 dark:bg-green-500/15 dark:text-green-400'
                : 'border-red-200 bg-red-50 text-red-700 dark:border-red-500/30 dark:bg-red-500/15 dark:text-red-400';
            ?>
            <div class="mb-4 rounded-xl border px-4 py-3 text-sm font-medium <?= $alertClass ?>">
                <?= e($regFlash['message']) ?>
            </div>
        <?php endif; ?>

        <form action="" method="POST" class="space-y-4">
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div class="sm:col-span-2">
                    <label for="nama" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">Nama Lengkap</label>
                    <input type="text" id="nama" name="nama" placeholder="Contoh: Rizky Pratama" required
                        class="h-11 w-full rounded-[10px] border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 outline-hidden transition focus:border-blue-500 focus:ring-3 focus:ring-blue-500/20 dark:border-gray-700 dark:bg-gray-800 dark:text-white/90" />
                </div>

                <div>
                    <label for="nik" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">NIK (16 Digit)</label>
                    <input type="text" id="nik" name="nik" maxlength="16" minlength="16" placeholder="3273xxxxxxxxxxxx" required
                        class="h-11 w-full rounded-[10px] border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 outline-hidden transition focus:border-blue-500 focus:ring-3 focus:ring-blue-500/20 dark:border-gray-700 dark:bg-gray-800 dark:text-white/90" />
                </div>

                <div>
                    <label for="no_telp" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">No. HP / WhatsApp</label>
                    <input type="text" id="no_telp" name="no_telp" placeholder="0812xxxxxxxx" required
                        class="h-11 w-full rounded-[10px] border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 outline-hidden transition focus:border-blue-500 focus:ring-3 focus:ring-blue-500/20 dark:border-gray-700 dark:bg-gray-800 dark:text-white/90" />
                </div>

                <div>
                    <label for="jenis_kelamin" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">Jenis Kelamin</label>
                    <select id="jenis_kelamin" name="jenis_kelamin" required
                        class="h-11 w-full rounded-[10px] border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 outline-hidden transition focus:border-blue-500 focus:ring-3 focus:ring-blue-500/20 dark:border-gray-700 dark:bg-gray-800 dark:text-white/90">
                        <option value="L">Laki-laki</option>
                        <option value="P">Perempuan</option>
                    </select>
                </div>

                <div>
                    <label for="pekerjaan" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">Pekerjaan</label>
                    <input type="text" id="pekerjaan" name="pekerjaan" placeholder="Mahasiswa / Karyawan"
                        class="h-11 w-full rounded-[10px] border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 outline-hidden transition focus:border-blue-500 focus:ring-3 focus:ring-blue-500/20 dark:border-gray-700 dark:bg-gray-800 dark:text-white/90" />
                </div>

                <div>
                    <label for="username" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">Username</label>
                    <input type="text" id="username" name="username" placeholder="rizky_p" required
                        class="h-11 w-full rounded-[10px] border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 outline-hidden transition focus:border-blue-500 focus:ring-3 focus:ring-blue-500/20 dark:border-gray-700 dark:bg-gray-800 dark:text-white/90" />
                </div>

                <div>
                    <label for="email" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">Email</label>
                    <input type="email" id="email" name="email" placeholder="rizky@email.com" required
                        class="h-11 w-full rounded-[10px] border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 outline-hidden transition focus:border-blue-500 focus:ring-3 focus:ring-blue-500/20 dark:border-gray-700 dark:bg-gray-800 dark:text-white/90" />
                </div>

                <div>
                    <label for="password" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">Password</label>
                    <input type="password" id="password" name="password" minlength="6" placeholder="Min. 6 karakter" required
                        class="h-11 w-full rounded-[10px] border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 outline-hidden transition focus:border-blue-500 focus:ring-3 focus:ring-blue-500/20 dark:border-gray-700 dark:bg-gray-800 dark:text-white/90" />
                </div>

                <div>
                    <label for="konfirmasi_password" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">Konfirmasi Password</label>
                    <input type="password" id="konfirmasi_password" name="konfirmasi_password" minlength="6" placeholder="Ulangi password" required
                        class="h-11 w-full rounded-[10px] border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 outline-hidden transition focus:border-blue-500 focus:ring-3 focus:ring-blue-500/20 dark:border-gray-700 dark:bg-gray-800 dark:text-white/90" />
                </div>
            </div>

            <button type="submit" name="register"
                class="mt-2 h-11 w-full rounded-[10px] bg-blue-600 px-5 text-sm font-medium text-white transition hover:bg-blue-700 cursor-pointer">
                Daftar Akun Penyewa
            </button>
        </form>

        <p class="mt-6 text-center text-sm text-gray-500 dark:text-gray-400">
            Sudah punya akun?
            <a href="login.php" class="font-medium text-blue-600 hover:underline">Masuk di sini</a>
        </p>
    </div>
</body>
</html>
