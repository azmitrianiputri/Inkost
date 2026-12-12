<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/auth.php';

cek_akses(['admin']);
require_admin();

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    if (require_db_for_post()) {
        try {
            if (isset($_POST['simpan_fasilitas'])) {
                $idFasilitasEdit = (int) ($_POST['id_fasilitas_edit'] ?? 0);
                $namaFasilitas = trim($_POST['nama_fasilitas'] ?? '');
                $kategori      = trim($_POST['kategori'] ?? '');

                if ($namaFasilitas === '' || $kategori === '') {
                    set_flash('error', 'Nama fasilitas dan kategori wajib diisi.');
                } elseif ($idFasilitasEdit > 0) {
                    $stmt = db()->prepare('UPDATE fasilitas SET nama_fasilitas = ?, kategori = ? WHERE id_fasilitas = ?');
                    $stmt->execute([$namaFasilitas, $kategori, $idFasilitasEdit]);
                    set_flash('success', 'Master fasilitas berhasil diperbarui.');
                } else {
                    $stmt = db()->prepare('INSERT INTO fasilitas (nama_fasilitas, kategori) VALUES (?, ?)');
                    $stmt->execute([$namaFasilitas, $kategori]);
                    set_flash('success', 'Master fasilitas berhasil disimpan.');
                }
            } elseif (isset($_POST['hapus_fasilitas'])) {
                $idFasilitas = (int) ($_POST['id_fasilitas'] ?? 0);
                if ($idFasilitas > 0) {
                    $stmt = db()->prepare('DELETE FROM fasilitas WHERE id_fasilitas = ?');
                    $stmt->execute([$idFasilitas]);
                    set_flash('success', 'Master fasilitas berhasil dihapus.');
                }
            } elseif (isset($_POST['simpan_fasilitas_lantai'])) {
                $idFasilitasLantaiEdit = (int) ($_POST['id_fasilitas_lantai_edit'] ?? 0);
                $idLantai    = (int) ($_POST['id_lantai'] ?? 0);
                $idFasilitas = (int) ($_POST['id_fasilitas'] ?? 0);
                $jumlah      = max(1, (int) ($_POST['jumlah'] ?? 1));

                if ($idLantai <= 0 || $idFasilitas <= 0) {
                    set_flash('error', 'Pilih lantai dan fasilitas terlebih dahulu.');
                } elseif ($idFasilitasLantaiEdit > 0) {
                    $stmt = db()->prepare('UPDATE detail_fasilitas_lantai SET id_lantai = ?, id_fasilitas = ?, jumlah_fasilitas = ? WHERE id_fasilitas_lantai = ?');
                    $stmt->execute([$idLantai, $idFasilitas, $jumlah, $idFasilitasLantaiEdit]);
                    set_flash('success', 'Fasilitas lantai berhasil diperbarui.');
                } else {
                    $stmt = db()->prepare('INSERT INTO detail_fasilitas_lantai (id_lantai, id_fasilitas, jumlah_fasilitas) VALUES (?, ?, ?)');
                    $stmt->execute([$idLantai, $idFasilitas, $jumlah]);
                    set_flash('success', 'Fasilitas lantai berhasil ditambahkan.');
                }
            } elseif (isset($_POST['hapus_fasilitas_lantai'])) {
                $idFasilitasLantai = (int) ($_POST['id_fasilitas_lantai'] ?? 0);
                if ($idFasilitasLantai > 0) {
                    $stmt = db()->prepare('DELETE FROM detail_fasilitas_lantai WHERE id_fasilitas_lantai = ?');
                    $stmt->execute([$idFasilitasLantai]);
                    set_flash('success', 'Fasilitas lantai berhasil dihapus.');
                }
            }
        } catch (PDOException $e) {
            set_flash('error', 'Terjadi kesalahan database: ' . $e->getMessage());
        }
    }
    redirect_self();
}

$editFasilitasData = null;
if (!empty($_GET['edit_fasilitas'])) {
    $stmtEditFas = db()->prepare('SELECT id_fasilitas, nama_fasilitas, kategori FROM fasilitas WHERE id_fasilitas = ?');
    $stmtEditFas->execute([(int) $_GET['edit_fasilitas']]);
    $editFasilitasData = $stmtEditFas->fetch(PDO::FETCH_ASSOC) ?: null;
}

$editFasilitasLantaiData = null;
if (!empty($_GET['edit_fasilitas_lantai'])) {
    $stmtEditFasLantai = db()->prepare('SELECT id_fasilitas_lantai, id_lantai, id_fasilitas, jumlah_fasilitas FROM detail_fasilitas_lantai WHERE id_fasilitas_lantai = ?');
    $stmtEditFasLantai->execute([(int) $_GET['edit_fasilitas_lantai']]);
    $editFasilitasLantaiData = $stmtEditFasLantai->fetch(PDO::FETCH_ASSOC) ?: null;
}

$baseUrl = strtok($_SERVER['REQUEST_URI'], '?');

$daftarFasilitas       = db_fetch_all('SELECT id_fasilitas, nama_fasilitas, kategori FROM fasilitas ORDER BY id_fasilitas DESC');
$daftarLantai          = db_fetch_all('SELECT id_lantai, no_lantai FROM lantai ORDER BY id_lantai ASC');
$fasilitasLantaiMaster = db_fetch_all("SELECT id_fasilitas, nama_fasilitas FROM fasilitas WHERE kategori = 'umum/lantai' ORDER BY nama_fasilitas ASC");
$daftarFasilitasLantai = db_fetch_all(
    'SELECT dfl.id_fasilitas_lantai, dfl.id_lantai, dfl.id_fasilitas, dfl.jumlah_fasilitas, l.no_lantai, f.nama_fasilitas
     FROM detail_fasilitas_lantai dfl
     INNER JOIN lantai l ON l.id_lantai = dfl.id_lantai
     INNER JOIN fasilitas f ON f.id_fasilitas = dfl.id_fasilitas
     ORDER BY l.no_lantai ASC, f.nama_fasilitas ASC'
);

$pageTitle = "Data Fasilitas";
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/sidebar.php';
include __DIR__ . '/../includes/topbar.php';
?>

<!-- MAIN CONTENT -->
<main>
    <!-- BAGIAN 1: FORM & TABEL MASTER JENIS FASILITAS -->
    <div id="section-master-fasilitas" class="m-5 grid grid-cols-1 gap-5 lg:grid-cols-12">
        <!-- Form Tambah Master Fasilitas -->
        <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/3 lg:col-span-5">
            <div class="px-6 py-5">
                <h3 class="text-base font-medium text-gray-800 dark:text-white/90">
                    <?= $editFasilitasData ? 'Edit Master Fasilitas' : 'Form Master Fasilitas' ?>
                </h3>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                    <?= $editFasilitasData ? 'Perbarui nama dan kategori fasilitas yang dipilih.' : 'Tambahkan jenis fasilitas untuk kamar maupun area lantai.' ?>
                </p>
            </div>

            <div class="border-t border-gray-100 p-4 sm:p-6 dark:border-gray-800">
                <form action="<?= e($baseUrl) ?>" method="POST" class="space-y-4">
                    <input type="hidden" name="id_fasilitas_edit" value="<?= (int) ($editFasilitasData['id_fasilitas'] ?? 0) ?>">
                    <div>
                        <label for="nama_fasilitas" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                            Nama Fasilitas
                        </label>
                        <input type="text" id="nama_fasilitas" name="nama_fasilitas" placeholder="Contoh: AC / Kasur / Dapur Bersama" required
                            value="<?= e($editFasilitasData['nama_fasilitas'] ?? '') ?>" class="h-11 w-full rounded-[10px] border border-gray-300 bg-white px-4 py-2.5 text-sm font-normal text-gray-800 shadow-theme-xs outline-hidden transition-colors placeholder:text-gray-400 focus:border-brand-300 focus:ring-3 focus:ring-brand-500/20 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-gray-500 dark:focus:border-brand-500/40" />
                    </div>

                    <div>
                        <label for="kategori" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                            Kategori Fasilitas
                        </label>
                        <?php $currentKategori = $editFasilitasData['kategori'] ?? ''; ?>
                        <div class="relative">
                            <select id="kategori" name="kategori" required
                                class="h-11 w-full appearance-none rounded-[10px] border border-gray-300 bg-white px-4 py-2.5 pr-10 text-sm font-normal text-gray-800 shadow-theme-xs outline-hidden transition-colors focus:border-brand-300 focus:ring-3 focus:ring-brand-500/20 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:focus:border-brand-500/40">
                                <option value="" <?= $currentKategori === '' ? 'selected' : '' ?> selected disabled>Pilih Kategori</option>
                                <option value="kamar">Fasilitas Kamar</option>
                                <option value="umum/lantai">Fasilitas Umum/Lantai</option>
                            </select>
                            <span class="pointer-events-none absolute top-1/2 right-3.5 -translate-y-1/2 text-gray-500 dark:text-gray-400">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                                </svg>
                            </span>
                        </div>
                    </div>

                    <div class="flex items-center justify-end gap-3 pt-2">
                        <?php if ($editFasilitasData): ?>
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
                        <button type="submit" name="simpan_fasilitas"
                            class="rounded-[10px] bg-blue-600 px-4 py-2 text-sm font-medium text-white transition hover:bg-blue-700">
                            <?= $editFasilitasData ? 'Update Fasilitas' : 'Simpan Fasilitas' ?>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Tabel Master Fasilitas -->
        <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/3 lg:col-span-7">
            <div class="px-6 py-5">
                <h3 class="text-base font-medium text-gray-800 dark:text-white/90">Tabel Master Fasilitas</h3>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Daftar jenis fasilitas yang terdaftar pada sistem.</p>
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
                                        Nama Fasilitas
                                    </th>
                                    <th class="px-5 py-3 text-start text-xs font-medium whitespace-nowrap text-gray-500 dark:text-gray-400">
                                        Kategori
                                    </th>
                                    <th class="px-5 py-3 text-start text-xs font-medium whitespace-nowrap text-gray-500 dark:text-gray-400">
                                        Aksi
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100 dark:divide-white/5">
                                <?php if (!empty($daftarFasilitas)): ?>
                                    <?php foreach ($daftarFasilitas as $i => $f): ?>
                                        <tr class="transition hover:bg-gray-50/50 dark:hover:bg-white/2">
                                            <td class="px-5 py-3.5 text-start text-sm whitespace-nowrap text-gray-500 dark:text-gray-400"><?= $i + 1 ?></td>
                                            <td class="px-5 py-3.5 text-start text-sm font-medium whitespace-nowrap text-gray-800 dark:text-white/90"><?= e($f['nama_fasilitas']) ?></td>
                                            <td class="px-5 py-3.5 text-start text-sm whitespace-nowrap text-gray-500 dark:text-gray-400">
                                                <?php if ($f['kategori'] === 'kamar'): ?>
                                                    <span class="inline-flex items-center rounded-lg bg-blue-50 px-2 py-0.5 text-xs font-medium text-blue-600 dark:bg-blue-500/15 dark:text-blue-400">
                                                        Fasilitas Kamar
                                                    </span>
                                                <?php else: ?>
                                                    <span class="inline-flex items-center rounded-lg bg-purple-50 px-2 py-0.5 text-xs font-medium text-purple-600 dark:bg-purple-500/15 dark:text-purple-400">
                                                        Fasilitas Umum/Lantai
                                                    </span>
                                                <?php endif; ?>
                                            </td>
                                            <td class="px-5 py-3.5 text-start text-sm whitespace-nowrap text-gray-500 dark:text-gray-400">
                                                <div class="flex items-center gap-2">
                                                    <a href="<?= e($baseUrl) ?>?edit_fasilitas=<?= (int) $f['id_fasilitas'] ?>#section-master-fasilitas"
                                                        class="rounded-lg bg-amber-50 px-2.5 py-1 text-xs font-medium text-amber-600 hover:bg-amber-100 dark:bg-amber-500/15 dark:text-amber-400">
                                                        Edit
                                                    </a>
                                                    <form action="<?= e($baseUrl) ?>" method="POST" onsubmit="return confirm('Hapus fasilitas ini?');" class="inline">
                                                        <input type="hidden" name="id_fasilitas" value="<?= (int) $f['id_fasilitas'] ?>">
                                                        <button type="submit" name="hapus_fasilitas"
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
                                        <td colspan="4" class="px-5 py-6 text-center text-sm text-gray-500 dark:text-gray-400">
                                            Belum ada data master fasilitas di database.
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

    <!-- BAGIAN 2: FORM & TABEL FASILITAS PER LANTAI (FASILITAS UMUM) -->
    <!-- Form Tambah Fasilitas Lantai -->
    <div id="form-fasilitas-lantai" class="m-5 rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/3">
        <div class="px-6 py-5">
            <h3 class="text-base font-medium text-gray-800 dark:text-white/90">
                <?= $editFasilitasLantaiData ? 'Edit Fasilitas Bersama (Per Lantai)' : 'Form Fasilitas Bersama (Per Lantai)' ?>
            </h3>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                <?= $editFasilitasLantaiData ? 'Perbarui penempatan atau jumlah unit fasilitas bersama di lantai.' : 'Atur penempatan fasilitas umum beserta jumlah dan kondisinya di setiap lantai.' ?>
            </p>
        </div>

        <div class="border-t border-gray-100 p-4 sm:p-6 dark:border-gray-800">
            <form action="<?= e($baseUrl) ?>" method="POST" class="space-y-5">
                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    <!-- Pilih Lantai -->
                    <div>
                        <label for="id_lantai" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                            Lantai
                        </label>
                        <div class="relative">
                            <select id="id_lantai" name="id_lantai" required
                                class="h-11 w-full appearance-none rounded-[10px] border border-gray-300 bg-white px-4 py-2.5 pr-10 text-sm font-normal text-gray-800 shadow-theme-xs outline-hidden transition-colors focus:border-brand-300 focus:ring-3 focus:ring-brand-500/20 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:focus:border-brand-500/40">
                                <option value="" <?= !$editFasilitasLantaiData ? 'selected' : '' ?> disabled>Pilih Lantai</option>
                                <?php foreach ($daftarLantai as $l): ?>
                                    <?php $selectedLantai = ((int) ($editFasilitasLantaiData['id_lantai'] ?? 0) === (int) $l['id_lantai']) ? 'selected' : ''; ?>
                                    <option value="<?= (int) $l['id_lantai'] ?>" <?= $selectedLantai ?>><?= e($l['no_lantai']) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <span class="pointer-events-none absolute top-1/2 right-3.5 -translate-y-1/2 text-gray-500 dark:text-gray-400">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                                </svg>
                            </span>
                        </div>
                    </div>

                    <!-- Pilih Fasilitas -->
                    <div>
                        <label for="id_fasilitas" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                            Fasilitas
                        </label>
                        <div class="relative">
                            <select id="id_fasilitas" name="id_fasilitas" required
                                class="h-11 w-full appearance-none rounded-[10px] border border-gray-300 bg-white px-4 py-2.5 pr-10 text-sm font-normal text-gray-800 shadow-theme-xs outline-hidden transition-colors focus:border-brand-300 focus:ring-3 focus:ring-brand-500/20 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:focus:border-brand-500/40">
                                <option value="" <?= !$editFasilitasLantaiData ? 'selected' : '' ?> disabled>Pilih Fasilitas</option>
                                <?php foreach ($fasilitasLantaiMaster as $fl): ?>
                                    <?php $selectedFasilitas = ((int) ($editFasilitasLantaiData['id_fasilitas'] ?? 0) === (int) $fl['id_fasilitas']) ? 'selected' : ''; ?>
                                    <option value="<?= (int) $fl['id_fasilitas'] ?>" <?= $selectedFasilitas ?>><?= e($fl['nama_fasilitas']) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <span class="pointer-events-none absolute top-1/2 right-3.5 -translate-y-1/2 text-gray-500 dark:text-gray-400">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                                </svg>
                            </span>
                        </div>
                    </div>

                    <!-- Jumlah -->
                    <div>
                        <label for="jumlah" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                            Jumlah Unit
                        </label>
                        <input type="number" id="jumlah" name="jumlah" min="1" value="1" required
                            value="<?= $editFasilitasLantaiData ? (int) $editFasilitasLantaiData['jumlah_fasilitas'] : 1 ?>" class="h-11 w-full rounded-[10px] border border-gray-300 bg-white px-4 py-2.5 text-sm font-normal text-gray-800 shadow-theme-xs outline-hidden transition-colors placeholder:text-gray-400 focus:border-brand-300 focus:ring-3 focus:ring-brand-500/20 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-gray-500 dark:focus:border-brand-500/40" />
                    </div>
                </div>

                <!-- Tombol Aksi -->
                <div class="flex items-center justify-end gap-3 pt-2">
                    <?php if ($editFasilitasLantaiData): ?>
                        <a href="<?= e($baseUrl) ?>"
                            class="rounded-[10px] border border-gray-300 bg-white px-5 py-2.5 text-sm font-medium text-gray-700 transition hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-white/5">
                            Batal
                        </a>
                    <?php else: ?>
                        <button type="reset"
                            class="rounded-[10px] border border-gray-300 bg-white px-5 py-2.5 text-sm font-medium text-gray-700 transition hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-white/5">
                            Reset
                        </button>
                    <?php endif; ?>
                    <button type="submit" name="simpan_fasilitas_lantai"
                        class="rounded-[10px] bg-blue-600 px-5 py-2.5 text-sm font-medium text-white transition hover:bg-blue-700">
                        <?= $editFasilitasLantaiData ? 'Update Fasilitas Lantai' : 'Simpan Fasilitas Lantai' ?>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Tabel Detail Fasilitas Lantai -->
    <div class="m-5 rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/3">
        <div class="px-6 py-5">
            <h3 class="text-base font-medium text-gray-800 dark:text-white/90">Tabel Fasilitas Lantai</h3>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Daftar fasilitas bersama yang terpasang di tiap lantai.</p>
        </div>

        <div class="space-y-6 border-t border-gray-100 p-4 sm:p-6 dark:border-gray-800">
            <div class="overflow-hidden rounded-xl border border-gray-200 bg-white dark:border-white/5 dark:bg-white/3">
                <div class="max-w-full overflow-x-auto">
                    <table class="min-w-full">
                        <thead class="border-b border-gray-100 dark:border-white/5">
                            <tr>
                                <th class="px-5 py-3 text-start text-xs font-medium whitespace-nowrap text-gray-500 sm:px-6 dark:text-gray-400">
                                    No
                                </th>
                                <th class="px-5 py-3 text-start text-xs font-medium whitespace-nowrap text-gray-500 sm:px-6 dark:text-gray-400">
                                    Lantai
                                </th>
                                <th class="px-5 py-3 text-start text-xs font-medium whitespace-nowrap text-gray-500 sm:px-6 dark:text-gray-400">
                                    Nama Fasilitas
                                </th>
                                <th class="px-5 py-3 text-start text-xs font-medium whitespace-nowrap text-gray-500 sm:px-6 dark:text-gray-400">
                                    Jumlah
                                </th>
                                <th class="px-5 py-3 text-start text-xs font-medium whitespace-nowrap text-gray-500 sm:px-6 dark:text-gray-400">
                                    Aksi
                                </th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-white/5">
                            <?php if (!empty($daftarFasilitasLantai)): ?>
                                <?php foreach ($daftarFasilitasLantai as $i => $dfl): ?>
                                    <tr class="transition hover:bg-gray-50/50 dark:hover:bg-white/2">
                                        <td class="px-5 py-4 text-start text-sm whitespace-nowrap text-gray-500 sm:px-6 dark:text-gray-400">
                                            <?= $i + 1 ?>
                                        </td>
                                        <td class="px-5 py-4 text-start text-sm font-medium whitespace-nowrap text-gray-800 sm:px-6 dark:text-white/90">
                                            <?= e($dfl['no_lantai']) ?>
                                        </td>
                                        <td class="px-5 py-4 text-start text-sm whitespace-nowrap text-gray-500 sm:px-6 dark:text-gray-400">
                                            <?= e($dfl['nama_fasilitas']) ?>
                                        </td>
                                        <td class="px-5 py-4 text-start text-sm whitespace-nowrap text-gray-500 sm:px-6 dark:text-gray-400">
                                            <?= (int) $dfl['jumlah_fasilitas'] ?> Unit
                                        </td>
                                        <td class="px-5 py-4 text-start text-sm whitespace-nowrap text-gray-500 sm:px-6 dark:text-gray-400">
                                            <div class="flex items-center gap-2">
                                                <a href="<?= e($baseUrl) ?>?edit_fasilitas_lantai=<?= (int) $dfl['id_fasilitas_lantai'] ?>#form-fasilitas-lantai"
                                                    class="rounded-lg bg-amber-50 px-2.5 py-1 text-xs font-medium text-amber-600 hover:bg-amber-100 dark:bg-amber-500/15 dark:text-amber-400">
                                                    Edit
                                                </a>
                                                <form action="<?= e($baseUrl) ?>" method="POST" onsubmit="return confirm('Hapus fasilitas lantai ini?');" class="inline">
                                                    <input type="hidden" name="id_fasilitas_lantai" value="<?= (int) $dfl['id_fasilitas_lantai'] ?>">
                                                    <button type="submit" name="hapus_fasilitas_lantai"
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
                                    <td colspan="5" class="px-5 py-6 text-center text-sm text-gray-500 dark:text-gray-400">
                                        Belum ada data fasilitas lantai di database.
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</main>

<?php include __DIR__ . '/../includes/footer.php'; ?>