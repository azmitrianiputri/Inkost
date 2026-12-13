<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/auth.php';

cek_akses(['admin']);
require_admin();

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    if (require_db_for_post()) {
        try {
            if (isset($_POST['simpan'])) {
                $username     = trim($_POST['username'] ?? '');
                $email        = trim($_POST['email'] ?? '');
                $password     = $_POST['password'] ?? '';
                $nama         = trim($_POST['nama'] ?? '');
                $nik          = trim($_POST['nik'] ?? '');
                $noTelp       = trim($_POST['no_telp'] ?? '');
                $jenisKelamin = trim($_POST['jenis_kelamin'] ?? '');
                $pekerjaan    = trim($_POST['pekerjaan'] ?? '');
                $provinsi     = trim($_POST['provinsi'] ?? '');
                $kota         = trim($_POST['kota'] ?? '');
                $kecamatan    = trim($_POST['kecamatan'] ?? '');
                $desa         = trim($_POST['desa'] ?? '');

                if ($username === '' || $email === '' || strlen($password) < 6 || $nama === '') {
                    set_flash('error', 'Username, email, password (min. 6 karakter), dan nama lengkap wajib diisi.');
                } else {
                    db()->beginTransaction();
                    $stmtUser = db()->prepare('INSERT INTO user (username, email, password, role) VALUES (?, ?, ?, ?)');
                    $stmtUser->execute([$username, $email, password_hash($password, PASSWORD_DEFAULT), 'penyewa']);
                    $newUserId = (int) db()->lastInsertId();

                    $stmtPenyewa = db()->prepare(
                        'INSERT INTO penyewa (id_user, nama, nik, no_telp, jenis_kelamin, pekerjaan, provinsi, kota, kecamatan, desa)
                         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
                    );
                    $stmtPenyewa->execute([
                        $newUserId,
                        $nama,
                        $nik,
                        $noTelp,
                        $jenisKelamin,
                        $pekerjaan,
                        $provinsi,
                        $kota,
                        $kecamatan,
                        $desa,
                    ]);
                    db()->commit();
                    set_flash('success', 'Data akun dan biodata penyewa berhasil disimpan.');
                }
            } elseif (isset($_POST['hapus_penyewa'])) {
                $idPenyewa = (int) ($_POST['id_penyewa'] ?? 0);
                $idUser    = (int) ($_POST['id_user'] ?? 0);
                if ($idPenyewa > 0) {
                    db()->beginTransaction();
                    $stmtDelPenyewa = db()->prepare('DELETE FROM penyewa WHERE id_penyewa = ?');
                    $stmtDelPenyewa->execute([$idPenyewa]);
                    if ($idUser > 0) {
                        $stmtDelUser = db()->prepare("DELETE FROM user WHERE id_user = ? AND role = 'penyewa'");
                        $stmtDelUser->execute([$idUser]);
                    }
                    db()->commit();
                    set_flash('success', 'Data penyewa berhasil dihapus.');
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

$daftarPenyewa = db_fetch_all(
    'SELECT p.id_penyewa, p.id_user, p.nama, p.nik, p.no_telp, p.jenis_kelamin, p.pekerjaan,
            p.provinsi, p.kota, u.username, u.email
     FROM penyewa p
     LEFT JOIN user u ON u.id_user = p.id_user
     ORDER BY p.id_penyewa DESC'
);
$daftarProvinsi = db_fetch_all('SELECT id, name FROM provinsi ORDER BY name ASC');

// === LOGIKA PAGINATION ===
$limit      = 10; // Jumlah data per halaman
$totalData  = (int) db()->query('SELECT COUNT(*) FROM penyewa')->fetchColumn();
$totalPages = max(1, (int) ceil($totalData / $limit));
$page       = isset($_GET['page']) ? max(1, min($totalPages, (int) $_GET['page'])) : 1;
$offset     = ($page - 1) * $limit;

$stmtDaftar = db()->prepare(
    'SELECT p.id_penyewa, p.id_user, p.nama, p.nik, p.no_telp, p.jenis_kelamin, p.pekerjaan,
            p.provinsi, p.kota, u.username, u.email
     FROM penyewa p
     LEFT JOIN user u ON u.id_user = p.id_user
     ORDER BY p.id_penyewa DESC
     LIMIT :limit OFFSET :offset'
);
$stmtDaftar->bindValue(':limit', $limit, PDO::PARAM_INT);
$stmtDaftar->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmtDaftar->execute();
$daftarPenyewa = $stmtDaftar->fetchAll(PDO::FETCH_ASSOC);

$pageTitle = "Data Penyewa";
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/sidebar.php';
include __DIR__ . '/../includes/topbar.php';
?>

<!-- MAIN CONTENT -->
<main>
    <!-- Form Tambah Penyewa -->
    <div class="m-5 rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/3">
        <div class="px-6 py-5">
            <h3 class="text-base font-medium text-gray-800 dark:text-white/90">Form Data Penyewa</h3>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Silakan buat akun penyewa dan lengkapi data diri.</p>
        </div>

        <div class="border-t border-gray-100 p-4 sm:p-6 dark:border-gray-800">
            <form action="" method="POST" class="space-y-5">
                <!-- BAGIAN 1: AKUN LOGIN -->
                <h6 class="text-base font-bold text-blue-600 mb-4">1. Informasi Akun Login</h6>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                    <div>
                        <label for="username" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">Username</label>
                        <input type="text" id="username" name="username" placeholder="Contoh: Azmi_Triani" required
                            class="h-11 w-full rounded-[10px] border border-gray-300 bg-white px-4 py-2.5 text-sm font-normal text-gray-800 shadow-theme-xs outline-hidden transition-colors placeholder:text-gray-400 focus:border-brand-300 focus:ring-3 focus:ring-brand-500/20 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-gray-500 dark:focus:border-brand-500/40">
                    </div>
                    <div>
                        <label for="email" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">Email</label>
                        <input type="email" id="email" name="email" placeholder="azmi@email.com" required
                            class="h-11 w-full rounded-[10px] border border-gray-300 bg-white px-4 py-2.5 text-sm font-normal text-gray-800 shadow-theme-xs outline-hidden transition-colors placeholder:text-gray-400 focus:border-brand-300 focus:ring-3 focus:ring-brand-500/20 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-gray-500 dark:focus:border-brand-500/40">
                    </div>
                    <div>
                        <label for="password" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">Password</label>
                        <input type="password" id="password" name="password" minlength="6" placeholder="Minimal 6 karakter" required
                            class="h-11 w-full rounded-[10px] border border-gray-300 bg-white px-4 py-2.5 text-sm font-normal text-gray-800 shadow-theme-xs outline-hidden transition-colors placeholder:text-gray-400 focus:border-brand-300 focus:ring-3 focus:ring-brand-500/20 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-gray-500 dark:focus:border-brand-500/40">
                    </div>
                </div>

                <hr class="my-6 border-gray-200">

                <!-- BAGIAN 2: BIODATA PENYEWA -->
                <h6 class="text-base font-bold text-blue-600 mb-4">2. Biodata Penyewa</h6>
                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                    <!-- Nama Lengkap -->
                    <div>
                        <label for="nama" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                            Nama Lengkap
                        </label>
                        <input type="text" id="nama" name="nama" placeholder="Masukkan nama lengkap" required
                            class="h-11 w-full rounded-[10px] border border-gray-300 bg-white px-4 py-2.5 text-sm font-normal text-gray-800 shadow-theme-xs outline-hidden transition-colors placeholder:text-gray-400 focus:border-brand-300 focus:ring-3 focus:ring-brand-500/20 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-gray-500 dark:focus:border-brand-500/40" />
                    </div>

                    <!-- NIK -->
                    <div>
                        <label for="nik" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                            NIK
                        </label>
                        <input type="text" id="nik" name="nik" maxlength="16" inputmode="numeric" pattern="[0-9]{16}"
                            oninput="this.value = this.value.replace(/[^0-9]/g, '')" title="NIK harus terdiri dari 16 digit angka" placeholder="Masukkan 16 digit NIK" required
                            class="h-11 w-full rounded-[10px] border border-gray-300 bg-white px-4 py-2.5 text-sm font-normal text-gray-800 shadow-theme-xs outline-hidden transition-colors placeholder:text-gray-400 focus:border-brand-300 focus:ring-3 focus:ring-brand-500/20 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-gray-500 dark:focus:border-brand-500/40" />
                    </div>

                    <!-- No. Telepon -->
                    <div>
                        <label for="no_telp" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                            No. Telepon
                        </label>
                        <input type="text" id="no_telp" name="no_telp" maxlength="15" inputmode="numeric" pattern="[0-9]{10,15}"
                            oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                            title="Nomor telepon harus berupa 10 sampai 15 digit angka"
                            placeholder="Contoh: 081234567890" required
                            class="h-11 w-full rounded-[10px] border border-gray-300 bg-white px-4 py-2.5 text-sm font-normal text-gray-800 shadow-theme-xs outline-hidden transition-colors placeholder:text-gray-400 focus:border-brand-300 focus:ring-3 focus:ring-brand-500/20 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-gray-500 dark:focus:border-brand-500/40" />
                    </div>

                    <!-- Jenis Kelamin -->
                    <div>
                        <label for="jenis_kelamin" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                            Jenis Kelamin
                        </label>
                        <div class="relative">
                            <select id="jenis_kelamin" name="jenis_kelamin" required
                                class="h-11 w-full appearance-none rounded-[10px] border border-gray-300 bg-white px-4 py-2.5 pr-10 text-sm font-normal text-gray-800 shadow-theme-xs outline-hidden transition-colors focus:border-brand-300 focus:ring-3 focus:ring-brand-500/20 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:focus:border-brand-500/40">
                                <option value="" disabled selected>Pilih Jenis Kelamin</option>
                                <option value="L">Laki-laki</option>
                                <option value="P">Perempuan</option>
                            </select>
                            <span class="pointer-events-none absolute top-1/2 right-3.5 -translate-y-1/2 text-gray-500 dark:text-gray-400">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                                </svg>
                            </span>
                        </div>
                    </div>

                    <!-- Pekerjaan -->
                    <div>
                        <label for="pekerjaan" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                            Pekerjaan
                        </label>
                        <input type="text" id="pekerjaan" name="pekerjaan" placeholder="Contoh: Mahasiswa / Karyawan Swasta" required
                            class="h-11 w-full rounded-[10px] border border-gray-300 bg-white px-4 py-2.5 text-sm font-normal text-gray-800 shadow-theme-xs outline-hidden transition-colors placeholder:text-gray-400 focus:border-brand-300 focus:ring-3 focus:ring-brand-500/20 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-gray-500 dark:focus:border-brand-500/40" />
                    </div>

                    <!-- Provinsi -->
                    <div>
                        <label for="provinsi" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                            Provinsi
                        </label>
                        <div class="relative">
                            <select id="provinsi" name="provinsi" required
                                class="h-11 w-full appearance-none rounded-[10px] border border-gray-300 bg-white px-4 py-2.5 pr-10 text-sm font-normal text-gray-800 shadow-theme-xs outline-hidden transition-colors focus:border-brand-300 focus:ring-3 focus:ring-brand-500/20 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:focus:border-brand-500/40">
                                <option value="" disabled selected>Pilih Provinsi</option>
                                <?php foreach ($daftarProvinsi as $prov): ?>
                                    <option value="<?= e($prov['name']) ?>" data-id="<?= e($prov['id']) ?>">
                                        <?= e($prov['name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <span class="pointer-events-none absolute top-1/2 right-3.5 -translate-y-1/2 text-gray-500 dark:text-gray-400">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                                </svg>
                            </span>
                        </div>
                    </div>

                    <!-- Kota / Kabupaten -->
                    <div>
                        <label for="kota" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                            Kota / Kabupaten
                        </label>
                        <div class="relative">
                            <select id="kota" name="kota" required
                                class="h-11 w-full appearance-none rounded-[10px] border border-gray-300 bg-white px-4 py-2.5 pr-10 text-sm font-normal text-gray-800 shadow-theme-xs outline-hidden transition-colors focus:border-brand-300 focus:ring-3 focus:ring-brand-500/20 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:focus:border-brand-500/40">
                                <option value="" disabled selected>Pilih Kota / Kabupaten</option>
                            </select>
                            <span class="pointer-events-none absolute top-1/2 right-3.5 -translate-y-1/2 text-gray-500 dark:text-gray-400">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                                </svg>
                            </span>
                        </div>
                    </div>

                    <!-- Kecamatan -->
                    <div>
                        <label for="kecamatan" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                            Kecamatan
                        </label>
                        <div class="relative">
                            <select id="kecamatan" name="kecamatan" required
                                class="h-11 w-full appearance-none rounded-[10px] border border-gray-300 bg-white px-4 py-2.5 pr-10 text-sm font-normal text-gray-800 shadow-theme-xs outline-hidden transition-colors focus:border-brand-300 focus:ring-3 focus:ring-brand-500/20 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:focus:border-brand-500/40">
                                <option value="" disabled selected>Pilih Kecamatan</option>
                            </select>
                            <span class="pointer-events-none absolute top-1/2 right-3.5 -translate-y-1/2 text-gray-500 dark:text-gray-400">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                                </svg>
                            </span>
                        </div>
                    </div>

                    <!-- Desa / Kelurahan -->
                    <div>
                        <label for="desa" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                            Desa / Kelurahan
                        </label>
                        <div class="relative">
                            <select id="desa" name="desa" required
                                class="h-11 w-full appearance-none rounded-[10px] border border-gray-300 bg-white px-4 py-2.5 pr-10 text-sm font-normal text-gray-800 shadow-theme-xs outline-hidden transition-colors focus:border-brand-300 focus:ring-3 focus:ring-brand-500/20 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:focus:border-brand-500/40">
                                <option value="" disabled selected>Pilih Desa / Kelurahan</option>
                            </select>
                            <span class="pointer-events-none absolute top-1/2 right-3.5 -translate-y-1/2 text-gray-500 dark:text-gray-400">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                                </svg>
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Tombol Aksi -->
                <div class="flex items-center justify-end gap-3 pt-2">
                    <button type="reset"
                        class="rounded-[10px] border border-gray-300 bg-white px-5 py-2.5 text-sm font-medium text-gray-700 transition hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-white/5">
                        Reset
                    </button>
                    <button type="submit" name="simpan"
                        class="rounded-[10px] bg-blue-600 px-5 py-2.5 text-sm font-medium text-white transition hover:bg-blue-700">
                        Simpan Data
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- TABLES -->
    <!-- Tabel Penyewa -->
    <div class="m-5 rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/3">
        <div class="px-6 py-5">
            <h3 id="card-title" class="text-base font-medium text-gray-800 dark:text-white/90">Tabel Data Penyewa</h3>
            <p id="card-desc" class="mt-1 text-sm text-gray-500 dark:text-gray-400">Daftar akun dan biodata penyewa kamar kos.</p>
        </div>

        <div class="space-y-6 border-t border-gray-100 p-4 sm:p-6 dark:border-gray-800">
            <div class="overflow-hidden rounded-xl border border-gray-200 bg-white dark:border-white/5 dark:bg-white/3">
                <div class="max-w-full overflow-x-auto">
                    <table class="min-w-full">
                        <thead class="border-b border-gray-100 dark:border-white/5">
                            <tr>
                                <th class="px-5 py-3 text-start text-xs font-medium whitespace-nowrap text-gray-500 sm:px-6 dark:text-gray-400">
                                    Nomor
                                </th>
                                <th class="px-5 py-3 text-start text-xs font-medium whitespace-nowrap text-gray-500 sm:px-6 dark:text-gray-400">
                                    Nama & Akun
                                </th>
                                <th class="px-5 py-3 text-start text-xs font-medium whitespace-nowrap text-gray-500 sm:px-6 dark:text-gray-400">
                                    NIK
                                </th>
                                <th class="px-5 py-3 text-start text-xs font-medium whitespace-nowrap text-gray-500 sm:px-6 dark:text-gray-400">
                                    No. Telepon
                                </th>
                                <th class="px-5 py-3 text-start text-xs font-medium whitespace-nowrap text-gray-500 sm:px-6 dark:text-gray-400">
                                    Jenis Kelamin
                                </th>
                                <th class="px-5 py-3 text-start text-xs font-medium whitespace-nowrap text-gray-500 sm:px-6 dark:text-gray-400">
                                    Pekerjaan
                                </th>
                                <th class="px-5 py-3 text-start text-xs font-medium whitespace-nowrap text-gray-500 sm:px-6 dark:text-gray-400">
                                    Asal Daerah
                                </th>
                                <th class="px-5 py-3 text-start text-xs font-medium whitespace-nowrap text-gray-500 sm:px-6 dark:text-gray-400">
                                    Aksi
                                </th>
                            </tr>
                        </thead>
                        <tbody id="table-body" class="divide-y divide-gray-100 dark:divide-white/5">
                            <?php if (!empty($daftarPenyewa)): ?>
                                <?php foreach ($daftarPenyewa as $i => $p): ?>
                                    <tr class="transition hover:bg-gray-50/50 dark:hover:bg-white/2">
                                        <td class="px-5 py-4 text-start text-sm whitespace-nowrap text-gray-500 sm:px-6 dark:text-gray-400">
                                            <?= $offset + $i + 1 ?>
                                        </td>
                                        <td class="px-5 py-4 text-start text-sm whitespace-nowrap sm:px-6">
                                            <div class="font-medium text-gray-800 dark:text-white/90"><?= e($p['nama']) ?></div>
                                            <div class="text-xs text-gray-500 dark:text-gray-400">@<?= e($p['username'] ?? '-') ?> • <?= e($p['email'] ?? '-') ?></div>
                                        </td>
                                        <td class="px-5 py-4 text-start text-sm whitespace-nowrap text-gray-500 sm:px-6 dark:text-gray-400">
                                            <?= e($p['nik'] ?: '-') ?>
                                        </td>
                                        <td class="px-5 py-4 text-start text-sm whitespace-nowrap text-gray-500 sm:px-6 dark:text-gray-400">
                                            <?= e($p['no_telp'] ?: '-') ?>
                                        </td>
                                        <td class="px-5 py-4 text-start text-sm whitespace-nowrap text-gray-500 sm:px-6 dark:text-gray-400">
                                            <?= $p['jenis_kelamin'] === 'L' ? 'Laki-laki' : ($p['jenis_kelamin'] === 'P' ? 'Perempuan' : '-') ?>
                                        </td>
                                        <td class="px-5 py-4 text-start text-sm whitespace-nowrap text-gray-500 sm:px-6 dark:text-gray-400">
                                            <?= e($p['pekerjaan'] ?: '-') ?>
                                        </td>
                                        <td class="px-5 py-4 text-start text-sm whitespace-nowrap text-gray-500 sm:px-6 dark:text-gray-400">
                                            <?= e(trim(($p['kota'] ?? '') . ($p['provinsi'] ? ', ' . $p['provinsi'] : ''), ', ') ?: '-') ?>
                                        </td>
                                        <td class="px-5 py-4 text-start text-sm whitespace-nowrap text-gray-500 sm:px-6 dark:text-gray-400">
                                            <div class="flex items-center gap-2">
                                                <a href="edit_penyewa.php?id=<?= (int) $p['id_penyewa'] ?>"
                                                    class="rounded-lg bg-amber-50 px-2.5 py-1 text-xs font-medium text-amber-600 hover:bg-amber-100 dark:bg-amber-500/15 dark:text-orange-400">
                                                    Edit
                                                </a>

                                                <form action="" method="POST" onsubmit="return confirm('Hapus data penyewa ini?');" class="inline">
                                                    <input type="hidden" name="id_penyewa" value="<?= (int) $p['id_penyewa'] ?>">
                                                    <input type="hidden" name="id_user" value="<?= (int) ($p['id_user'] ?? 0) ?>">
                                                    <button type="submit" name="hapus_penyewa"
                                                        class="rounded-lg bg-red-50 px-2.5 py-1 text-xs font-medium text-red-600 hover:bg-red-100 dark:bg-red-500/15 dark:text-red-500">
                                                        Hapus
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="8" class="px-5 py-6 text-center text-sm text-gray-500 dark:text-gray-400">
                                        Belum ada data penyewa di database.
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                <!-- PAGINATION -->
                <?php if ($totalData > 0): ?>
                    <?php
                    $startItem = $offset + 1;
                    $endItem   = min($offset + count($daftarPenyewa), $totalData);
                    ?>
                    <div class="flex flex-col items-center justify-between gap-4 sm:flex-row">
                        <p class="text-sm text-gray-500 dark:text-gray-400 m-5">
                            Menampilkan <span class="font-medium text-gray-800 dark:text-white/90"><?= $startItem ?></span> -
                            <span class="font-medium text-gray-800 dark:text-white/90"><?= $endItem ?></span> dari
                            <span class="font-medium text-gray-800 dark:text-white/90"><?= $totalData ?></span> data
                        </p>

                        <div class="flex items-center gap-1.5 m-5">
                            <!-- Tombol Prev -->
                            <?php if ($page > 1): ?>
                                <a href="?page=<?= $page - 1 ?>"
                                    class="rounded-lg border border-gray-300 bg-white px-3 py-1.5 text-sm font-medium text-gray-700 transition hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-white/5">
                                    Prev
                                </a>
                            <?php else: ?>
                                <span class="cursor-not-allowed rounded-lg border border-gray-200 bg-gray-50 px-3 py-1.5 text-sm font-medium text-gray-400 dark:border-gray-800 dark:bg-gray-900 dark:text-gray-600">
                                    Prev
                                </span>
                            <?php endif; ?>

                            <!-- Nomor Halaman -->
                            <?php for ($pNum = 1; $pNum <= $totalPages; $pNum++): ?>
                                <a href="?page=<?= $pNum ?>"
                                    class="rounded-lg px-3 py-1.5 text-sm font-medium transition <?= $pNum === $page
                                                                                                        ? 'bg-blue-600 text-white'
                                                                                                        : 'border border-gray-300 bg-white text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-white/5' ?>">
                                    <?= $pNum ?>
                                </a>
                            <?php endfor; ?>

                            <!-- Tombol Next -->
                            <?php if ($page < $totalPages): ?>
                                <a href="?page=<?= $page + 1 ?>"
                                    class="rounded-lg border border-gray-300 bg-white px-3 py-1.5 text-sm font-medium text-gray-700 transition hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-white/5">
                                    Next
                                </a>
                            <?php else: ?>
                                <span class="cursor-not-allowed rounded-lg border border-gray-200 bg-gray-50 px-3 py-1.5 text-sm font-medium text-gray-400 dark:border-gray-800 dark:bg-gray-900 dark:text-gray-600">
                                    Next
                                </span>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</main>

<script>
    const selProv = document.getElementById('provinsi');
    const selKota = document.getElementById('kota');
    const selKec = document.getElementById('kecamatan');
    const selDesa = document.getElementById('desa');

    function resetSelect(el, placeholder) {
        el.innerHTML = `<option value="" disabled selected>${placeholder}</option>`;
    }

    async function loadWilayah(type, id, targetEl, placeholder) {
        resetSelect(targetEl, 'Memuat...');
        try {
            const res = await fetch(`wilayah_api.php?type=${encodeURIComponent(type)}&id=${encodeURIComponent(id)}`);
            const rows = await res.json();
            resetSelect(targetEl, placeholder);
            rows.forEach(item => {
                const opt = document.createElement('option');
                opt.value = item.name;
                opt.textContent = item.name;
                opt.dataset.id = item.id;
                targetEl.appendChild(opt);
            });
        } catch (err) {
            resetSelect(targetEl, placeholder);
        }
    }

    selProv.addEventListener('change', function() {
        const id = this.options[this.selectedIndex]?.dataset.id || '';
        resetSelect(selKec, 'Pilih Kecamatan');
        resetSelect(selDesa, 'Pilih Desa / Kelurahan');
        if (id) loadWilayah('kota', id, selKota, 'Pilih Kota / Kabupaten');
    });

    selKota.addEventListener('change', function() {
        const id = this.options[this.selectedIndex]?.dataset.id || '';
        resetSelect(selDesa, 'Pilih Desa / Kelurahan');
        if (id) loadWilayah('kecamatan', id, selKec, 'Pilih Kecamatan');
    });

    selKec.addEventListener('change', function() {
        const id = this.options[this.selectedIndex]?.dataset.id || '';
        if (id) loadWilayah('desa', id, selDesa, 'Pilih Desa / Kelurahan');
    });
</script>

<?php include __DIR__ . '/../includes/footer.php';
