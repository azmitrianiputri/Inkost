<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/auth.php';

cek_akses(['admin']);
require_admin();

$idPenyewa = (int) ($_GET['id'] ?? 0);
if ($idPenyewa <= 0) {
    set_flash('error', 'ID penyewa tidak valid.');
    header('Location: penyewa.php');
    exit;
}

$penyewa = db_fetch_one(
    'SELECT p.*, u.username, u.email
     FROM penyewa p
     LEFT JOIN user u ON u.id_user = p.id_user
     WHERE p.id_penyewa = ? LIMIT 1',
    [$idPenyewa]
);

if (!$penyewa) {
    set_flash('error', 'Data penyewa tidak ditemukan.');
    header('Location: penyewa.php');
    exit;
}

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    if (require_db_for_post()) {
        try {
            $idUser       = (int) ($penyewa['id_user'] ?? 0);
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

            if ($username === '' || $email === '' || $nama === '') {
                set_flash('error', 'Username, email, dan nama lengkap wajib diisi.');
            } elseif ($password !== '' && strlen($password) < 6) {
                set_flash('error', 'Password baru minimal 6 karakter.');
            } elseif ($nik !== '' && !preg_match('/^[0-9]{16}$/', $nik)) {
                set_flash('error', 'NIK harus berupa 16 digit angka.');
            } elseif ($noTelp !== '' && !preg_match('/^[0-9]{10,15}$/', $noTelp)) {
                set_flash('error', 'No. Telepon harus berupa angka (10–15 digit).');
            } else {
                db()->beginTransaction();

                if ($idUser > 0) {
                    if ($password !== '') {
                        $stmtUser = db()->prepare('UPDATE user SET username = ?, email = ?, password = ? WHERE id_user = ?');
                        $stmtUser->execute([$username, $email, password_hash($password, PASSWORD_DEFAULT), $idUser]);
                    } else {
                        $stmtUser = db()->prepare('UPDATE user SET username = ?, email = ? WHERE id_user = ?');
                        $stmtUser->execute([$username, $email, $idUser]);
                    }
                }

                $stmtPenyewa = db()->prepare(
                    'UPDATE penyewa
                     SET nama = ?, nik = ?, no_telp = ?, jenis_kelamin = ?, pekerjaan = ?,
                         provinsi = ?, kota = ?, kecamatan = ?, desa = ?
                     WHERE id_penyewa = ?'
                );
                $stmtPenyewa->execute([
                    $nama,
                    $nik,
                    $noTelp,
                    $jenisKelamin,
                    $pekerjaan,
                    $provinsi,
                    $kota,
                    $kecamatan,
                    $desa,
                    $idPenyewa,
                ]);

                db()->commit();
                set_flash('success', 'Data penyewa berhasil diperbarui.');
                header('Location: penyewa.php');
                exit;
            }
        } catch (PDOException $e) {
            if (db()->inTransaction()) {
                db()->rollBack();
            }
            set_flash('error', 'Terjadi kesalahan database: ' . $e->getMessage());
        }
    }
    header('Location: edit_penyewa.php?id=' . $idPenyewa);
    exit;
}

$daftarProvinsi = db_fetch_all('SELECT id, name FROM provinsi ORDER BY name ASC');

$pageTitle = "Edit Data Penyewa";
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/sidebar.php';
include __DIR__ . '/../includes/topbar.php';
?>

<main>
    <div class="m-5 rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/3">
        <div class="flex items-center justify-between px-6 py-5">
            <div>
                <h3 class="text-base font-medium text-gray-800 dark:text-white/90">Edit Data Penyewa</h3>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Perbarui akun login dan biodata penyewa.</p>
            </div>
            <a href="penyewa.php"
                class="rounded-[10px] border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300">
                Kembali
            </a>
        </div>

        <div class="border-t border-gray-100 p-4 sm:p-6 dark:border-gray-800">
            <form action="" method="POST" class="space-y-5">
                <h6 class="text-base font-bold text-blue-600">1. Informasi Akun Login</h6>
                <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                    <div>
                        <label for="username" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">Username</label>
                        <input type="text" id="username" name="username" value="<?= e($penyewa['username'] ?? '') ?>" required
                            class="h-11 w-full rounded-[10px] border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                    </div>
                    <div>
                        <label for="email" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">Email</label>
                        <input type="email" id="email" name="email" value="<?= e($penyewa['email'] ?? '') ?>" required
                            class="h-11 w-full rounded-[10px] border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                    </div>
                    <div>
                        <label for="password" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">Password Baru</label>
                        <input type="password" id="password" name="password" placeholder="Kosongkan jika tidak diubah"
                            class="h-11 w-full rounded-[10px] border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                    </div>
                </div>

                <hr class="my-6 border-gray-200 dark:border-gray-800">

                <h6 class="text-base font-bold text-blue-600">2. Biodata Penyewa</h6>
                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                    <div>
                        <label for="nama" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">Nama Lengkap</label>
                        <input type="text" id="nama" name="nama" value="<?= e($penyewa['nama'] ?? '') ?>" required
                            class="h-11 w-full rounded-[10px] border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                    </div>
                    <div>
                        <label for="nik" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">NIK</label>
                        <input type="text" id="nik" name="nik" maxlength="16" inputmode="numeric" pattern="[0-9]{16}"
                            oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                            value="<?= e($penyewa['nik'] ?? '') ?>"
                            class="h-11 w-full rounded-[10px] border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                    </div>
                    <div>
                        <label for="no_telp" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">No. Telepon</label>
                        <input type="text" id="no_telp" name="no_telp" maxlength="15" inputmode="numeric" pattern="[0-9]{10,15}"
                            oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                            value="<?= e($penyewa['no_telp'] ?? '') ?>"
                            class="h-11 w-full rounded-[10px] border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                    </div>
                    <div>
                        <label for="jenis_kelamin" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">Jenis Kelamin</label>
                        <select id="jenis_kelamin" name="jenis_kelamin"
                            class="h-11 w-full rounded-[10px] border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                            <option value="" disabled <?= empty($penyewa['jenis_kelamin']) ? 'selected' : '' ?>>Pilih Jenis Kelamin</option>
                            <option value="L" <?= ($penyewa['jenis_kelamin'] ?? '') === 'L' ? 'selected' : '' ?>>Laki-laki</option>
                            <option value="P" <?= ($penyewa['jenis_kelamin'] ?? '') === 'P' ? 'selected' : '' ?>>Perempuan</option>
                        </select>
                    </div>
                    <div>
                        <label for="pekerjaan" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">Pekerjaan</label>
                        <input type="text" id="pekerjaan" name="pekerjaan" value="<?= e($penyewa['pekerjaan'] ?? '') ?>"
                            class="h-11 w-full rounded-[10px] border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                    </div>
                    <div>
                        <label for="provinsi" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">Provinsi</label>
                        <select id="provinsi" name="provinsi"
                            class="h-11 w-full rounded-[10px] border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                            <option value="" disabled <?= empty($penyewa['provinsi']) ? 'selected' : '' ?>>Pilih Provinsi</option>
                            <?php foreach ($daftarProvinsi as $prov): ?>
                                <option value="<?= e($prov['name']) ?>" data-id="<?= e($prov['id']) ?>"
                                    <?= ($penyewa['provinsi'] ?? '') === $prov['name'] ? 'selected' : '' ?>>
                                    <?= e($prov['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <label for="kota" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">Kota / Kabupaten</label>
                        <select id="kota" name="kota"
                            class="h-11 w-full rounded-[10px] border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                            <option value="" disabled selected>Pilih Kota / Kabupaten</option>
                        </select>
                    </div>
                    <div>
                        <label for="kecamatan" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">Kecamatan</label>
                        <select id="kecamatan" name="kecamatan"
                            class="h-11 w-full rounded-[10px] border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                            <option value="" disabled selected>Pilih Kecamatan</option>
                        </select>
                    </div>
                    <div class="sm:col-span-2">
                        <label for="desa" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">Desa / Kelurahan</label>
                        <select id="desa" name="desa"
                            class="h-11 w-full rounded-[10px] border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                            <option value="" disabled selected>Pilih Desa / Kelurahan</option>
                        </select>
                    </div>
                </div>

                <div class="flex items-center justify-end gap-3 pt-2">
                    <a href="penyewa.php"
                        class="rounded-[10px] border border-gray-300 bg-white px-5 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300">
                        Batal
                    </a>
                    <button type="submit"
                        class="rounded-[10px] bg-blue-600 px-5 py-2.5 text-sm font-medium text-white hover:bg-blue-700">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</main>

<script>
    const selProv = document.getElementById('provinsi');
    const selKota = document.getElementById('kota');
    const selKec  = document.getElementById('kecamatan');
    const selDesa = document.getElementById('desa');

    const nilaiAwal = {
        kota: <?= json_encode($penyewa['kota'] ?? '') ?>,
        kecamatan: <?= json_encode($penyewa['kecamatan'] ?? '') ?>,
        desa: <?= json_encode($penyewa['desa'] ?? '') ?>
    };

    function resetSelect(el, placeholder) {
        el.innerHTML = `<option value="" disabled selected>${placeholder}</option>`;
    }

    async function muatWilayah(type, parentId, targetEl, placeholder, terpilih = '') {
        resetSelect(targetEl, 'Memuat...');
        if (!parentId) {
            resetSelect(targetEl, placeholder);
            return '';
        }
        try {
            const res = await fetch(`wilayah_api.php?type=${encodeURIComponent(type)}&id=${encodeURIComponent(parentId)}`);
            const rows = await res.json();
            resetSelect(targetEl, placeholder);
            let idTerpilih = '';
            rows.forEach(item => {
                const opt = document.createElement('option');
                opt.value = item.name;
                opt.textContent = item.name;
                opt.dataset.id = item.id;
                if (terpilih && item.name === terpilih) {
                    opt.selected = true;
                    idTerpilih = item.id;
                }
                targetEl.appendChild(opt);
            });
            return idTerpilih;
        } catch (e) {
            resetSelect(targetEl, placeholder);
            return '';
        }
    }

    selProv.addEventListener('change', async function() {
        const provId = this.options[this.selectedIndex]?.dataset.id || '';
        resetSelect(selKec, 'Pilih Kecamatan');
        resetSelect(selDesa, 'Pilih Desa / Kelurahan');
        await muatWilayah('kota', provId, selKota, 'Pilih Kota / Kabupaten');
    });

    selKota.addEventListener('change', async function() {
        const kotaId = this.options[this.selectedIndex]?.dataset.id || '';
        resetSelect(selDesa, 'Pilih Desa / Kelurahan');
        await muatWilayah('kecamatan', kotaId, selKec, 'Pilih Kecamatan');
    });

    selKec.addEventListener('change', async function() {
        const kecId = this.options[this.selectedIndex]?.dataset.id || '';
        await muatWilayah('desa', kecId, selDesa, 'Pilih Desa / Kelurahan');
    });

    // Saat halaman edit pertama kali dibuka, otomatis muat wilayah tersimpan
    (async function initWilayahEdit() {
        const provId = selProv.options[selProv.selectedIndex]?.dataset.id || '';
        if (!provId) return;
        const kotaId = await muatWilayah('kota', provId, selKota, 'Pilih Kota / Kabupaten', nilaiAwal.kota);
        if (!kotaId) return;
        const kecId = await muatWilayah('kecamatan', kotaId, selKec, 'Pilih Kecamatan', nilaiAwal.kecamatan);
        if (!kecId) return;
        await muatWilayah('desa', kecId, selDesa, 'Pilih Desa / Kelurahan', nilaiAwal.desa);
    })();
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>