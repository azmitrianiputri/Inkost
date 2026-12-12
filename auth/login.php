<?php
require_once __DIR__ . '/../config/database.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Kalau sudah login, langsung lempar ke halaman sesuai role
if (!empty($_SESSION['user_id']) && !empty($_SESSION['role'])) {
    if ($_SESSION['role'] === 'admin') {
        header('Location: /index.php');
        exit;
    }
    header('Location: /user/dashboard.php');
    exit;
}

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST' && isset($_POST['login'])) {
    if (require_db_for_post()) {
        $loginId  = trim($_POST['login_id'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($loginId === '' || $password === '') {
            set_flash('error', 'Username/Email dan password wajib diisi.');
        } else {
            try {
                $stmt = db()->prepare('SELECT id_user, username, email, password, role FROM user WHERE username = ? OR email = ? LIMIT 1');
                $stmt->execute([$loginId, $loginId]);
                $user = $stmt->fetch();

                if ($user && verify_user_password($password, $user['password'])) {
                    session_regenerate_id(true);

                    // Bersihkan session detail lama sebelum isi ulang
                    unset($_SESSION['id_admin'], $_SESSION['id_penyewa']);

                    $nama = $user['username'];
                    if ($user['role'] === 'admin') {
                        $detail = db_fetch_one('SELECT id_admin, nama FROM admin WHERE id_user = ? LIMIT 1', [$user['id_user']]);
                        if ($detail) {
                            $nama = $detail['nama'];
                            $_SESSION['id_admin'] = $detail['id_admin'];
                        }
                        $redirectTo = '/index.php';
                    } else {
                        $detail = db_fetch_one('SELECT id_penyewa, nama FROM penyewa WHERE id_user = ? LIMIT 1', [$user['id_user']]);
                        if ($detail) {
                            $nama = $detail['nama'];
                            $_SESSION['id_penyewa'] = $detail['id_penyewa'];
                        }
                        $redirectTo = '/user/dashboard.php';
                    }

                    $_SESSION['user_id']  = $user['id_user'];
                    $_SESSION['username'] = $user['username'];
                    $_SESSION['email']    = $user['email'];
                    $_SESSION['role']     = $user['role'];
                    $_SESSION['nama']     = $nama;

                    header('Location: ' . $redirectTo);
                    exit;
                } else {
                    set_flash('error', 'Username/Email atau password salah.');
                }
            } catch (PDOException $e) {
                set_flash('error', 'Gagal memproses login: ' . $e->getMessage());
            }
        }
    }
    redirect_self();
}

$loginFlash = get_flash();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Login - InKost</title>
    <link href="/assets/css/style.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="min-h-screen bg-gray-50 flex items-center justify-center p-4 dark:bg-gray-950">
    <div class="w-full max-w-md rounded-2xl border border-gray-200 bg-white p-6 sm:p-8 shadow-sm dark:border-gray-800 dark:bg-gray-900">
        <!-- Logo & Judul -->
        <div class="mb-6 text-center">
            <h1 class="text-2xl font-bold text-gray-800 dark:text-white">In<span class="text-blue-600">Kost</span></h1>
            <p class="mt-1.5 text-sm text-gray-500 dark:text-gray-400">Masuk ke akun Admin atau Penyewa</p>
        </div>

        <?php if ($loginFlash): ?>
            <?php
            $alertClass = $loginFlash['type'] === 'success'
                ? 'border-green-200 bg-green-50 text-green-700 dark:border-green-500/30 dark:bg-green-500/15 dark:text-green-400'
                : 'border-red-200 bg-red-50 text-red-700 dark:border-red-500/30 dark:bg-red-500/15 dark:text-red-400';
            ?>
            <div class="mb-4 rounded-xl border px-4 py-3 text-sm font-medium <?= $alertClass ?>">
                <?= e($loginFlash['message']) ?>
            </div>
        <?php endif; ?>

        <form action="" method="POST" class="space-y-4">
            <!-- Username atau Email -->
            <div>
                <label for="login_id" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                    Username atau Email
                </label>
                <input type="text" id="login_id" name="login_id" placeholder="Masukkan username atau email" required
                    class="h-11 w-full rounded-[10px] border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 outline-hidden transition focus:border-blue-500 focus:ring-3 focus:ring-blue-500/20 dark:border-gray-700 dark:bg-gray-800 dark:text-white/90" />
            </div>

            <!-- Password -->
            <div>
                <div class="mb-1.5 flex items-center justify-between">
                    <label for="password" class="block text-sm font-medium text-gray-700 dark:text-gray-400">
                        Password
                    </label>
                </div>
                <div class="relative">
                    <input type="password" id="password" name="password" placeholder="Masukkan password" required
                        class="h-11 w-full rounded-[10px] border border-gray-300 bg-white px-4 py-2.5 pr-11 text-sm text-gray-800 outline-hidden transition focus:border-blue-500 focus:ring-3 focus:ring-blue-500/20 dark:border-gray-700 dark:bg-gray-800 dark:text-white/90" />
                    <button type="button" onclick="togglePassword('password')"
                        class="absolute top-1/2 right-3.5 -translate-y-1/2 text-xs font-medium text-gray-400 hover:text-gray-600 dark:hover:text-gray-300">
                        Lihat
                    </button>
                </div>
            </div>

            <!-- Tombol Login -->
            <button type="submit" name="login"
                class="mt-2 h-11 w-full rounded-[10px] bg-blue-600 px-5 text-sm font-medium text-white transition hover:bg-blue-700 cursor-pointer">
                Masuk
            </button>
        </form>

        <!-- Link ke Registrasi (Opsional: hapus bagian ini jika akun hanya dibuat Admin) -->
        <p class="mt-6 text-center text-sm text-gray-500 dark:text-gray-400">
            Belum punya akun penyewa?
            <a href="register.php" class="font-medium text-blue-600 hover:underline">Daftar di sini</a>
        </p>
    </div>

    <script>
        function togglePassword(id) {
            const input = document.getElementById(id);
            input.type = input.type === 'password' ? 'text' : 'password';
        }
    </script>
</body>
</html>