<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/auth.php';

cek_akses(['penyewa']);
$idPenyewa = require_penyewa();
$currentUserId = (int) ($_SESSION['user_id'] ?? 0);

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    if (require_db_for_post()) {
        try {
            if (isset($_POST['update_profil_penyewa'])) {
                $nama      = trim($_POST['nama'] ?? '');
                $username  = trim($_POST['username'] ?? '');
                $email     = trim($_POST['email'] ?? '');
                $noTelp    = trim($_POST['no_telp'] ?? '');
                $pekerjaan = trim($_POST['pekerjaan'] ?? '');
                $provinsi  = trim($_POST['provinsi'] ?? '');
                $kota      = trim($_POST['kota'] ?? '');
                $kecamatan = trim($_POST['kecamatan'] ?? '');
                $desa      = trim($_POST['desa'] ?? '');

                if ($nama === '' || $username === '' || $email === '') {
                    set_flash('error', 'Nama, username, dan email wajib diisi.');
                } else {
                    db()->beginTransaction();
                    $stmtU = db()->prepare('UPDATE user SET username = ?, email = ? WHERE id_user = ?');
                    $stmtU->execute([$username, $email, $currentUserId]);

                    $stmtP = db()->prepare(
                        'UPDATE penyewa SET nama = ?, no_telp = ?, pekerjaan = ?, provinsi = ?, kota = ?, kecamatan = ?, desa = ?
                         WHERE id_penyewa = ?'
                    );
                    $stmtP->execute([$nama, $noTelp, $pekerjaan, $provinsi, $kota, $kecamatan, $desa, $idPenyewa]);
                    db()->commit();

                    $_SESSION['nama']     = $nama;
                    $_SESSION['username'] = $username;
                    $_SESSION['email']    = $email;
                    set_flash('success', 'Profil Anda berhasil diperbarui.');
                }
            } elseif (isset($_POST['ubah_password_penyewa'])) {
                $lama = $_POST['password_lama'] ?? '';
                $baru = $_POST['password_baru'] ?? '';
                $konf = $_POST['konfirmasi_password'] ?? '';

                if (strlen($baru) < 6) {
                    set_flash('error', 'Password baru minimal 6 karakter.');
                } elseif ($baru !== $konf) {
                    set_flash('error', 'Konfirmasi password tidak cocok.');
                } else {
                    $uRow = db_fetch_one('SELECT password FROM user WHERE id_user = ? LIMIT 1', [$currentUserId]);
                    if (!$uRow || !verify_user_password($lama, $uRow['password'])) {
                        set_flash('error', 'Password saat ini salah.');
                    } else {
                        $stmt = db()->prepare('UPDATE user SET password = ? WHERE id_user = ?');
                        $stmt->execute([password_hash($baru, PASSWORD_DEFAULT), $currentUserId]);
                        set_flash('success', 'Password berhasil diperbarui.');
                    }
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

$profil = db_fetch_one(
    'SELECT p.*, u.username, u.email
     FROM penyewa p
     INNER JOIN user u ON u.id_user = p.id_user
     WHERE p.id_penyewa = ? LIMIT 1',
    [$idPenyewa]
);
$daftarProvinsi = db_fetch_all('SELECT id, name FROM provinsi ORDER BY name ASC');
$inisial = strtoupper(substr(preg_replace('/\s+/', '', $profil['nama'] ?? 'PY'), 0, 2) ?: 'PY');

$pageTitle = "Profil Saya";
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/sidebar.php';
include __DIR__ . '/../includes/topbar.php';
?>

<!-- MAIN CONTENT -->
<main>
    <div class="m-5 rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/3">
        <div class="flex flex-col items-center gap-4 text-center sm:flex-row sm:text-left">
            <div class="flex h-16 w-16 items-center justify-center rounded-full bg-blue-600 text-xl font-bold text-white">
                <?= e($inisial) ?>
            </div>
            <div>
                <div class="flex flex-wrap items-center justify-center gap-2 sm:justify-start">
                    <h3 class="text-lg font-semibold text-gray-800 dark:text-white/90"><?= e($profil['nama'] ?? '-') ?></h3>
                    <span class="rounded-lg bg-green-50 px-2.5 py-0.5 text-xs font-medium text-green-600 dark:bg-green-500/15 dark:text-green-400">
                        Penyewa
                    </span>
                </div>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                    <?= e($profil['email'] ?? '-') ?> • <?= e($profil['no_telp'] ?? '-') ?> • NIK <?= e($profil['nik'] ?? '-') ?>
                </p>
            </div>
        </div>
    </div>

    <div class="m-5 grid grid-cols-1 gap-5 lg:grid-cols-12">
        <!-- Edit Biodata -->
        <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/3 lg:col-span-7">
            <div class="px-6 py-5">
                <h3 class="text-base font-medium text-gray-800 dark:text-white/90">Biodata & Alamat Asal</h3>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Perbarui informasi kontak dan data akun Anda.</p>
            </div>
            <div class="border-t border-gray-100 p-4 sm:p-6 dark:border-gray-800">
                <form action="" method="POST" class="space-y-4">
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div class="sm:col-span-2">
                            <label for="nama" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">Nama Lengkap</label>
                            <input type="text" id="nama" name="nama" value="<?= e($profil['nama'] ?? '') ?>" required
                                class="h-11 w-full rounded-[10px] border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" />
                        </div>
                        <div>
                            <label for="username" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">Username</label>
                            <input type="text" id="username" name="username" value="<?= e($profil['username'] ?? '') ?>" required
                                class="h-11 w-full rounded-[10px] border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" />
                        </div>
                        <div>
                            <label for="email" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">Email</label>
                            <input type="email" id="email" name="email" value="<?= e($profil['email'] ?? '') ?>" required
                                class="h-11 w-full rounded-[10px] border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" />
                        </div>
                        <div>
                            <label for="no_telp" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">No. Telepon</label>
                            <input type="text" id="no_telp" name="no_telp" value="<?= e($profil['no_telp'] ?? '') ?>"
                                class="h-11 w-full rounded-[10px] border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" />
                        </div>
                        <div>
                            <label for="pekerjaan" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">Pekerjaan</label>
                            <input type="text" id="pekerjaan" name="pekerjaan" value="<?= e($profil['pekerjaan'] ?? '') ?>"
                                class="h-11 w-full rounded-[10px] border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" />
                        </div>
                        <div>
                            <label for="provinsi" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">Provinsi</label>
                            <select id="provinsi" name="provinsi"
                                class="h-11 w-full rounded-[10px] border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                                <option value="<?= e($profil['provinsi'] ?? '') ?>" selected><?= e($profil['provinsi'] ?: 'Pilih Provinsi') ?></option>
                                <?php foreach ($daftarProvinsi as $pr): ?>
                                    <option value="<?= e($pr['name']) ?>" data-id="<?= e($pr['id']) ?>"><?= e($pr['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div>
                            <label for="kota" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">Kota / Kabupaten</label>
                            <select id="kota" name="kota"
                                class="h-11 w-full rounded-[10px] border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                                <option value="<?= e($profil['kota'] ?? '') ?>" selected><?= e($profil['kota'] ?: 'Pilih Kota') ?></option>
                            </select>
                        </div>
                        <div>
                            <label for="kecamatan" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">Kecamatan</label>
                            <select id="kecamatan" name="kecamatan"
                                class="h-11 w-full rounded-[10px] border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                                <option value="<?= e($profil['kecamatan'] ?? '') ?>" selected><?= e($profil['kecamatan'] ?: 'Pilih Kecamatan') ?></option>
                            </select>
                        </div>
                        <div>
                            <label for="desa" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">Desa / Kelurahan</label>
                            <select id="desa" name="desa"
                                class="h-11 w-full rounded-[10px] border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                                <option value="<?= e($profil['desa'] ?? '') ?>" selected><?= e($profil['desa'] ?: 'Pilih Desa') ?></option>
                            </select>
                        </div>
                    </div>

                    <div class="flex justify-end pt-2">
                        <button type="submit" name="update_profil_penyewa"
                            class="rounded-[10px] bg-blue-600 px-5 py-2.5 text-sm font-medium text-white transition hover:bg-blue-700">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Ganti Password -->
        <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/3 lg:col-span-5">
            <div class="px-6 py-5">
                <h3 class="text-base font-medium text-gray-800 dark:text-white/90">Keamanan & Password</h3>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Ganti password akun Anda secara berkala.</p>
            </div>
            <div class="border-t border-gray-100 p-4 sm:p-6 dark:border-gray-800">
                <form action="" method="POST" class="space-y-4">
                    <div>
                        <label for="password_lama" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">Password Saat Ini</label>
                        <input type="password" id="password_lama" name="password_lama" required
                            class="h-11 w-full rounded-[10px] border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" />
                    </div>
                    <div>
                        <label for="password_baru" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">Password Baru</label>
                        <input type="password" id="password_baru" name="password_baru" minlength="6" required
                            class="h-11 w-full rounded-[10px] border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" />
                    </div>
                    <div>
                        <label for="konfirmasi_password" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">Konfirmasi Password Baru</label>
                        <input type="password" id="konfirmasi_password" name="konfirmasi_password" minlength="6" required
                            class="h-11 w-full rounded-[10px] border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" />
                    </div>
                    <div class="flex justify-end pt-2">
                        <button type="submit" name="ubah_password_penyewa"
                            class="rounded-[10px] bg-gray-800 px-5 py-2.5 text-sm font-medium text-white transition hover:bg-gray-900 dark:bg-blue-600 dark:hover:bg-blue-700">
                            Update Password
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</main>

<script>
    const selProv = document.getElementById('provinsi');
    const selKota = document.getElementById('kota');
    const selKec  = document.getElementById('kecamatan');
    const selDesa = document.getElementById('desa');

    function resetSelect(el, placeholder) {
        el.innerHTML = `<option value="" disabled selected>${placeholder}</option>`;
    }

    async function loadWilayah(type, id, targetEl, placeholder) {
        resetSelect(targetEl, 'Memuat...');
        try {
            const res = await fetch(`../admin/wilayah_api.php?type=${encodeURIComponent(type)}&id=${encodeURIComponent(id)}`);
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
        resetSelect(selDesa, 'Pilih Desa');
        if (id) loadWilayah('kota', id, selKota, 'Pilih Kota / Kabupaten');
    });

    selKota.addEventListener('change', function() {
        const id = this.options[this.selectedIndex]?.dataset.id || '';
        resetSelect(selDesa, 'Pilih Desa');
        if (id) loadWilayah('kecamatan', id, selKec, 'Pilih Kecamatan');
    });

    selKec.addEventListener('change', function() {
        const id = this.options[this.selectedIndex]?.dataset.id || '';
        if (id) loadWilayah('desa', id, selDesa, 'Pilih Desa / Kelurahan');
    });
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>
