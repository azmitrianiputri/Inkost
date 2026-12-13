<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/auth.php';

cek_akses(['admin']);
require_admin();

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    if (require_db_for_post()) {
        try {
            if (isset($_POST['simpan_lantai'])) {
                $idLantai   = (int) ($_POST['id_lantai_edit'] ?? 0);
                $noLantai   = trim($_POST['no_lantai'] ?? '');
                $keterangan = trim($_POST['keterangan'] ?? '');

                if ($noLantai === '') {
                    set_flash('error', 'Nomor / nama lantai wajib diisi.');
                } elseif ($idLantai > 0) {
                    $stmt = db()->prepare('UPDATE lantai SET no_lantai = ?, keterangan = ? WHERE id_lantai = ?');
                    $stmt->execute([$noLantai, $keterangan, $idLantai]);
                    set_flash('success', 'Data lantai berhasil diperbarui.');
                } else {
                    $stmt = db()->prepare('INSERT INTO lantai (no_lantai, keterangan) VALUES (?, ?)');
                    $stmt->execute([$noLantai, $keterangan]);
                    set_flash('success', 'Data lantai berhasil ditambahkan.');
                }
            } elseif (isset($_POST['hapus_lantai'])) {
                $idLantai = (int) ($_POST['id_lantai'] ?? 0);
                if ($idLantai > 0) {
                    $stmt = db()->prepare('DELETE FROM lantai WHERE id_lantai = ?');
                    $stmt->execute([$idLantai]);
                    set_flash('success', 'Data lantai berhasil dihapus.');
                }
            } elseif (isset($_POST['simpan_kamar'])) {
                $idKamarEdit   = (int) ($_POST['id_kamar_edit'] ?? 0);
                $idLantai      = (int) ($_POST['id_lantai'] ?? 0);
                $noKamar       = trim($_POST['no_kamar'] ?? '');
                $hargaPerbulan = (float) ($_POST['harga_perbulan'] ?? 0);
                $hargaPertahun = (float) ($_POST['harga_pertahun'] ?? 0);
                if ($hargaPertahun <= 0 && $hargaPerbulan > 0) {
                    $hargaPertahun = $hargaPerbulan * 12;
                }
                $status        = trim($_POST['status'] ?? 'tersedia');
                $fasilitasIds  = $_POST['fasilitas'] ?? [];
                $jumlahMap     = $_POST['jumlah_fasilitas'] ?? [];

                if ($idLantai <= 0 || $noKamar === '' || $hargaPerbulan <= 0) {
                    set_flash('error', 'Lengkapi semua data kamar dengan benar.');
                } else {
                    db()->beginTransaction();

                    if ($idKamarEdit > 0) {
                        $stmtKamar = db()->prepare('UPDATE kamar SET id_lantai = ?, no_kamar = ?, status = ?, harga_perbulan = ?, harga_pertahun = ? WHERE id_kamar = ?');
                        $stmtKamar->execute([$idLantai, $noKamar, $status, $hargaPerbulan, $hargaPertahun, $idKamarEdit]);

                        $stmtDelDetail = db()->prepare('DELETE FROM detail_fasilitas_kamar WHERE id_kamar = ?');
                        $stmtDelDetail->execute([$idKamarEdit]);

                        $targetKamarId = $idKamarEdit;
                        $pesanSukses   = 'Data kamar dan fasilitasnya berhasil diperbarui.';
                    } else {
                        $stmtKamar = db()->prepare('INSERT INTO kamar (id_lantai, no_kamar, status, harga_perbulan, harga_pertahun) VALUES (?, ?, ?, ?, ?)');
                        $stmtKamar->execute([$idLantai, $noKamar, $status, $hargaPerbulan, $hargaPertahun]);
                        $targetKamarId = (int) db()->lastInsertId();
                        $pesanSukses   = 'Data kamar dan fasilitasnya berhasil disimpan.';
                    }


                    if (is_array($fasilitasIds) && !empty($fasilitasIds)) {
                        $stmtDetail = db()->prepare('INSERT INTO detail_fasilitas_kamar (id_kamar, id_fasilitas, jumlah_fasilitas) VALUES (?, ?, ?)');
                        foreach ($fasilitasIds as $fid) {
                            $fidInt = (int) $fid;
                            $jml    = max(1, (int) ($jumlahMap[$fid] ?? 1));
                            if ($fidInt > 0) {
                                $stmtDetail->execute([$targetKamarId, $fidInt, $jml]);
                            }
                        }
                    }
                    db()->commit();
                    set_flash('success', $pesanSukses);
                }
            } elseif (isset($_POST['hapus_kamar'])) {
                $idKamar = (int) ($_POST['id_kamar'] ?? 0);
                if ($idKamar > 0) {
                    db()->beginTransaction();
                    $stmtDelDetail = db()->prepare('DELETE FROM detail_fasilitas_kamar WHERE id_kamar = ?');
                    $stmtDelDetail->execute([$idKamar]);
                    $stmtDelKamar = db()->prepare('DELETE FROM kamar WHERE id_kamar = ?');
                    $stmtDelKamar->execute([$idKamar]);
                    db()->commit();
                    set_flash('success', 'Data kamar berhasil dihapus.');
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

$editLantaiData = null;
if (!empty($_GET['edit_lantai'])) {
    $stmt = db()->prepare('SELECT id_lantai, no_lantai, keterangan FROM lantai WHERE id_lantai = ?');
    $stmt->execute([(int) $_GET['edit_lantai']]);
    $editLantaiData = $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
}

// Ambil data kamar & fasilitasnya jika sedang mode edit
$editKamarData      = null;
$editKamarFasilitas = [];
if (!empty($_GET['edit_kamar'])) {
    $idEdit = (int) $_GET['edit_kamar'];
    $stmt   = db()->prepare('SELECT id_kamar, id_lantai, no_kamar, status, harga_perbulan, harga_pertahun FROM kamar WHERE id_kamar = ?');
    $stmt->execute([$idEdit]);
    $editKamarData = $stmt->fetch(PDO::FETCH_ASSOC) ?: null;

    if ($editKamarData) {
        $stmtFas = db()->prepare('SELECT id_fasilitas, jumlah_fasilitas FROM detail_fasilitas_kamar WHERE id_kamar = ?');
        $stmtFas->execute([$idEdit]);
        foreach ($stmtFas->fetchAll(PDO::FETCH_ASSOC) as $ef) {
            $editKamarFasilitas[(int) $ef['id_fasilitas']] = (int) $ef['jumlah_fasilitas'];
        }
    }
}

$baseUrl = strtok($_SERVER['REQUEST_URI'], '?');

$daftarLantai         = db_fetch_all('SELECT id_lantai, no_lantai, keterangan FROM lantai ORDER BY id_lantai ASC');
$fasilitasKamarMaster = db_fetch_all("SELECT id_fasilitas, nama_fasilitas FROM fasilitas WHERE kategori = 'kamar' ORDER BY nama_fasilitas ASC");
$daftarKamar          = db_fetch_all(
    'SELECT k.id_kamar, k.id_lantai, k.no_kamar, k.status, k.harga_perbulan, k.harga_pertahun, l.no_lantai
     FROM kamar k
     LEFT JOIN lantai l ON l.id_lantai = k.id_lantai
     ORDER BY k.id_kamar DESC'
);

$fasilitasPerKamar = [];
if (!empty($daftarKamar)) {
    $rowsFas = db_fetch_all(
        'SELECT dfk.id_kamar, f.nama_fasilitas, dfk.jumlah_fasilitas
         FROM detail_fasilitas_kamar dfk
         INNER JOIN fasilitas f ON f.id_fasilitas = dfk.id_fasilitas'
    );
    foreach ($rowsFas as $rf) {
        $fasilitasPerKamar[(int) $rf['id_kamar']][] = $rf;
    }
}

// === PAGINATION TABEL KAMAR ===
$limit      = 10; // Jumlah kamar per halaman
$totalData  = (int) db()->query('SELECT COUNT(*) FROM kamar')->fetchColumn();
$totalPages = max(1, (int) ceil($totalData / $limit));
$page       = isset($_GET['page']) ? max(1, min($totalPages, (int) $_GET['page'])) : 1;
$offset     = ($page - 1) * $limit;

$stmtKamarList = db()->prepare(
    'SELECT k.id_kamar, k.id_lantai, k.no_kamar, k.status, k.harga_perbulan, k.harga_pertahun, l.no_lantai
     FROM kamar k
     LEFT JOIN lantai l ON l.id_lantai = k.id_lantai
     ORDER BY k.id_kamar DESC
     LIMIT :limit OFFSET :offset'
);
$stmtKamarList->bindValue(':limit', $limit, PDO::PARAM_INT);
$stmtKamarList->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmtKamarList->execute();
$daftarKamar = $stmtKamarList->fetchAll(PDO::FETCH_ASSOC);

$pageTitle = "Kamar & Lantai";
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/sidebar.php';
include __DIR__ . '/../includes/topbar.php';
?>

<!-- MAIN CONTENT -->
<main>
    <!-- BAGIAN 1: FORM & TABEL DATA LANTAI -->
    <div id="section-lantai" class="m-5 grid grid-cols-1 gap-5 lg:grid-cols-12">
        <!-- Form Tambah Lantai -->
        <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/3 lg:col-span-5">
            <div class="px-6 py-5">
                <h3 class="text-base font-medium text-gray-800 dark:text-white/90">
                    <?= $editLantaiData ? 'Edit Data Lantai' : 'Form Data Lantai' ?>
                </h3>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                    <?= $editLantaiData ? 'Perbarui informasi lantai yang dipilih.' : 'Tambahkan data lantai bangunan kos.' ?>
                </p>
            </div>

            <div class="border-t border-gray-100 p-4 sm:p-6 dark:border-gray-800">
                <form action="<?= e($baseUrl) ?>" method="POST" class="space-y-4">
                    <input type="hidden" name="id_lantai_edit" value="<?= (int) ($editLantaiData['id_lantai'] ?? 0) ?>">
                    <div>
                        <label for="no_lantai" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                            Nomor / Nama Lantai
                        </label>
                        <input type="text" id="no_lantai" name="no_lantai" value="<?= e($editLantaiData['no_lantai'] ?? '') ?>" placeholder="Contoh: Lantai 1" required
                            class="h-11 w-full rounded-[10px] border border-gray-300 bg-white px-4 py-2.5 text-sm font-normal text-gray-800 shadow-theme-xs outline-hidden transition-colors placeholder:text-gray-400 focus:border-brand-300 focus:ring-3 focus:ring-brand-500/20 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-gray-500 dark:focus:border-brand-500/40" />
                    </div>

                    <div>
                        <label for="keterangan" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                            Keterangan
                        </label>
                        <textarea id="keterangan" name="keterangan" rows="2" placeholder="Contoh: Area Putra & Dapur Bersama" required
                            class="w-full rounded-[10px] border border-gray-300 bg-white px-4 py-2.5 text-sm font-normal text-gray-800 shadow-theme-xs outline-hidden transition-colors placeholder:text-gray-400 focus:border-brand-300 focus:ring-3 focus:ring-brand-500/20 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-gray-500 dark:focus:border-brand-500/40"><?= e($editLantaiData['keterangan'] ?? '') ?></textarea>
                    </div>

                    <div class="flex items-center justify-end gap-3 pt-2">
                        <?php if ($editLantaiData): ?>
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
                        <button type="submit" name="simpan_lantai"
                            class="rounded-[10px] bg-blue-600 px-4 py-2 text-sm font-medium text-white transition hover:bg-blue-700">
                            <?= $editLantaiData ? 'Update Lantai' : 'Simpan Lantai' ?>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Tabel Lantai -->
        <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/3 lg:col-span-7">
            <div class="px-6 py-5">
                <h3 class="text-base font-medium text-gray-800 dark:text-white/90">Tabel Lantai</h3>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Daftar lantai yang tersedia di kos.</p>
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
                                        No. Lantai
                                    </th>
                                    <th class="px-5 py-3 text-start text-xs font-medium whitespace-nowrap text-gray-500 dark:text-gray-400">
                                        Keterangan
                                    </th>
                                    <th class="px-5 py-3 text-start text-xs font-medium whitespace-nowrap text-gray-500 dark:text-gray-400">
                                        Aksi
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100 dark:divide-white/5">
                                <?php if (!empty($daftarLantai)): ?>
                                    <?php foreach ($daftarLantai as $i => $l): ?>
                                        <tr class="transition hover:bg-gray-50/50 dark:hover:bg-white/2">
                                            <td class="px-5 py-3.5 text-start text-sm whitespace-nowrap text-gray-500 dark:text-gray-400"><?= $i + 1 ?></td>
                                            <td class="px-5 py-3.5 text-start text-sm font-medium whitespace-nowrap text-gray-800 dark:text-white/90"><?= e($l['no_lantai']) ?></td>
                                            <td class="px-5 py-3.5 text-start text-sm text-gray-500 dark:text-gray-400"><?= e($l['keterangan']) ?></td>
                                            <td class="px-5 py-3.5 text-start text-sm whitespace-nowrap text-gray-500 dark:text-gray-400">
                                                <div class="flex items-center gap-2">
                                                    <a href="<?= e($baseUrl) ?>?edit_lantai=<?= (int) $l['id_lantai'] ?>#section-lantai"
                                                        class="rounded-lg bg-amber-50 px-2.5 py-1 text-xs font-medium text-amber-600 hover:bg-amber-100 dark:bg-amber-500/15 dark:text-amber-400">
                                                        Edit
                                                    </a>
                                                    <form action="<?= e($baseUrl) ?>" method="POST" onsubmit="return confirm('Hapus data lantai ini?');" class="inline">
                                                        <input type="hidden" name="id_lantai" value="<?= (int) $l['id_lantai'] ?>">
                                                        <button type="submit" name="hapus_lantai"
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
                                            Belum ada data lantai. Silakan tambahkan melalui form di samping.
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

    <!-- BAGIAN 2: FORM & TABEL DATA KAMAR -->
    <!-- Form Tambah / Edit Kamar -->
    <div id="form-kamar" class="m-5 rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/3">
        <div class="px-6 py-5">
            <h3 class="text-base font-medium text-gray-800 dark:text-white/90">
                <?= $editKamarData ? 'Edit Data Kamar (' . e($editKamarData['no_kamar']) . ')' : 'Form Data Kamar' ?>
            </h3>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                <?= $editKamarData ? 'Perbarui detail kamar, harga sewa, status, dan fasilitas di dalamnya.' : 'Tambahkan unit kamar beserta harga bulanan dan fasilitas di dalamnya.' ?>
            </p>
        </div>

        <div class="border-t border-gray-100 p-4 sm:p-6 dark:border-gray-800">
            <form action="<?= e($baseUrl) ?>" method="POST" class="space-y-5">
                <input type="hidden" name="id_kamar_edit" value="<?= (int) ($editKamarData['id_kamar'] ?? 0) ?>">

                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    <!-- Pilih Lantai -->
                    <div>
                        <label for="id_lantai" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                            Lantai
                        </label>
                        <div class="relative">
                            <select id="id_lantai" name="id_lantai" required
                                class="h-11 w-full appearance-none rounded-[10px] border border-gray-300 bg-white px-4 py-2.5 pr-10 text-sm font-normal text-gray-800 shadow-theme-xs outline-hidden transition-colors focus:border-brand-300 focus:ring-3 focus:ring-brand-500/20 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:focus:border-brand-500/40">
                                <option value="" <?= !$editKamarData ? 'selected' : '' ?> disabled>Pilih Lantai</option>
                                <?php foreach ($daftarLantai as $l): ?>
                                    <?php $selectedLantai = ((int) ($editKamarData['id_lantai'] ?? 0) === (int) $l['id_lantai']) ? 'selected' : ''; ?>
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

                    <!-- Nomor Kamar -->
                    <div>
                        <label for="no_kamar" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                            Nomor / Nama Kamar
                        </label>
                        <input type="text" id="no_kamar" name="no_kamar" placeholder="Contoh: Kamar A1" required
                            value="<?= e($editKamarData['no_kamar'] ?? '') ?>" class="h-11 w-full rounded-[10px] border border-gray-300 bg-white px-4 py-2.5 text-sm font-normal text-gray-800 shadow-theme-xs outline-hidden transition-colors placeholder:text-gray-400 focus:border-brand-300 focus:ring-3 focus:ring-brand-500/20 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-gray-500 dark:focus:border-brand-500/40" />
                    </div>

                    <!-- Harga Per Bulan -->
                    <div>
                        <label for="harga_perbulan" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                            Harga Per Bulan (Rp)
                        </label>
                        <input type="number" id="harga_perbulan" name="harga_perbulan" placeholder="Contoh: 850000" required
                            value="<?= $editKamarData ? (int) $editKamarData['harga_perbulan'] : '' ?>" class="h-11 w-full rounded-[10px] border border-gray-300 bg-white px-4 py-2.5 text-sm font-normal text-gray-800 shadow-theme-xs outline-hidden transition-colors placeholder:text-gray-400 focus:border-brand-300 focus:ring-3 focus:ring-brand-500/20 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-gray-500 dark:focus:border-brand-500/40" />
                    </div>

                    <!-- Harga Per Tahun -->
                    <div>
                        <label for="harga_pertahun" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                            Harga Per Tahun (Rp)
                        </label>
                        <input type="number" id="harga_pertahun" name="harga_pertahun" placeholder="Contoh: 9500000" required
                            value="<?= $editKamarData ? (int) $editKamarData['harga_pertahun'] : '' ?>" class="h-11 w-full rounded-[10px] border border-gray-300 bg-white px-4 py-2.5 text-sm font-normal text-gray-800 shadow-theme-xs outline-hidden transition-colors placeholder:text-gray-400 focus:border-brand-300 focus:ring-3 focus:ring-brand-500/20 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-gray-500 dark:focus:border-brand-500/40" />
                    </div>

                    <!-- Status Kamar -->
                    <div>
                        <label for="status" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                            Status Kamar
                        </label>
                        <?php $currentStatus = $editKamarData['status'] ?? 'tersedia'; ?>
                        <div class="relative">
                            <select id="status" name="status" required
                                class="h-11 w-full appearance-none rounded-[10px] border border-gray-300 bg-white px-4 py-2.5 pr-10 text-sm font-normal text-gray-800 shadow-theme-xs outline-hidden transition-colors focus:border-brand-300 focus:ring-3 focus:ring-brand-500/20 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:focus:border-brand-500/40">
                                <option value="tersedia" <?= $currentStatus === 'tersedia' ? 'selected' : '' ?>>Tersedia</option>
                                <option value="terisi" <?= $currentStatus === 'terisi' ? 'selected' : '' ?>>Terisi</option>
                                <option value="perbaikan" <?= $currentStatus === 'perbaikan' ? 'selected' : '' ?>>Perbaikan</option>
                            </select>
                            <span class="pointer-events-none absolute top-1/2 right-3.5 -translate-y-1/2 text-gray-500 dark:text-gray-400">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                                </svg>
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Pilihan Fasilitas Kamar (Relasi Detail_Fasilitas_Kamar) -->
                <div class="pt-2">
                    <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-400">
                        Fasilitas di Dalam Kamar (Centang & isi jumlah)
                    </label>
                    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-4">
                        <?php if (!empty($fasilitasKamarMaster)): ?>
                            <?php foreach ($fasilitasKamarMaster as $fk): ?>
                                <?php
                                $fid       = (int) $fk['id_fasilitas'];
                                $isChecked = isset($editKamarFasilitas[$fid]);
                                $jmlValue  = $isChecked ? $editKamarFasilitas[$fid] : 1;
                                ?>
                                <div class="flex items-center justify-between rounded-[10px] border border-gray-200 bg-gray-50/50 px-3.5 py-2.5 dark:border-gray-700 dark:bg-gray-900/60">
                                    <label class="flex cursor-pointer items-center gap-2.5 text-sm text-gray-700 dark:text-gray-300">
                                        <input type="checkbox" name="fasilitas[]" value="<?= $fid ?>" <?= $isChecked ? 'checked' : '' ?>
                                            class="h-4 w-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-800" />
                                        <span><?= e($fk['nama_fasilitas']) ?></span>
                                    </label>
                                    <input type="number" name="jumlah_fasilitas[<?= $fid ?>]" min="1" value="<?= $jmlValue ?>" title="Jumlah"
                                        class="h-8 w-14 rounded-lg border border-gray-300 bg-white px-2 text-center text-xs text-gray-800 outline-hidden dark:border-gray-700 dark:bg-gray-800 dark:text-white/90" />
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <p class="col-span-full text-xs text-gray-500 dark:text-gray-400">
                                Belum ada master fasilitas kategori Kamar. Tambahkan terlebih dahulu di menu Data Fasilitas.
                            </p>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Tombol Aksi -->
                <div class="flex items-center justify-end gap-3 pt-2">
                    <?php if ($editKamarData): ?>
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
                    <button type="submit" name="simpan_kamar"
                        class="rounded-[10px] bg-blue-600 px-5 py-2.5 text-sm font-medium text-white transition hover:bg-blue-700">
                        <?= $editKamarData ? 'Update Data Kamar' : 'Simpan Data Kamar' ?>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Tabel Kamar -->
    <div class="m-5 rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/3">
        <div class="px-6 py-5">
            <h3 class="text-base font-medium text-gray-800 dark:text-white/90">Tabel Kamar</h3>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Daftar seluruh kamar kos beserta harga dan fasilitasnya.</p>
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
                                    No. Kamar
                                </th>
                                <th class="px-5 py-3 text-start text-xs font-medium whitespace-nowrap text-gray-500 sm:px-6 dark:text-gray-400">
                                    Lantai
                                </th>
                                <th class="px-5 py-3 text-start text-xs font-medium whitespace-nowrap text-gray-500 sm:px-6 dark:text-gray-400">
                                    Harga / Bulan
                                </th>
                                <th class="px-5 py-3 text-start text-xs font-medium whitespace-nowrap text-gray-500 sm:px-6 dark:text-gray-400">
                                    Harga / Tahun
                                </th>
                                <th class="px-5 py-3 text-start text-xs font-medium whitespace-nowrap text-gray-500 sm:px-6 dark:text-gray-400">
                                    Fasilitas Kamar
                                </th>
                                <th class="px-5 py-3 text-start text-xs font-medium whitespace-nowrap text-gray-500 sm:px-6 dark:text-gray-400">
                                    Status
                                </th>
                                <th class="px-5 py-3 text-start text-xs font-medium whitespace-nowrap text-gray-500 sm:px-6 dark:text-gray-400">
                                    Aksi
                                </th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-white/5">
                            <?php if (!empty($daftarKamar)): ?>
                                <?php foreach ($daftarKamar as $i => $k): ?>
                                    <?php
                                    $statusCls = match ($k['status']) {
                                        'tersedia'  => 'bg-green-50 text-green-600 dark:bg-green-500/15 dark:text-green-400',
                                        'perbaikan' => 'bg-amber-50 text-amber-600 dark:bg-amber-500/15 dark:text-orange-400',
                                        default     => 'bg-red-50 text-red-600 dark:bg-red-500/15 dark:text-red-400',
                                    };
                                    $fasList = $fasilitasPerKamar[(int) $k['id_kamar']] ?? [];
                                    ?>
                                    <tr class="transition hover:bg-gray-50/50 dark:hover:bg-white/2">
                                        <td class="px-5 py-4 text-start text-sm whitespace-nowrap text-gray-500 sm:px-6 dark:text-gray-400">
                                            <?= $offset + $i + 1 ?>
                                        </td>
                                        <td class="px-5 py-4 text-start text-sm font-medium whitespace-nowrap text-gray-800 sm:px-6 dark:text-white/90">
                                            <?= e($k['no_kamar']) ?>
                                        </td>
                                        <td class="px-5 py-4 text-start text-sm whitespace-nowrap text-gray-500 sm:px-6 dark:text-gray-400">
                                            <?= e($k['no_lantai'] ?? '-') ?>
                                        </td>
                                        <td class="px-5 py-4 text-start text-sm whitespace-nowrap text-gray-500 sm:px-6 dark:text-gray-400">
                                            <?= format_rupiah($k['harga_perbulan']) ?>
                                        </td>
                                        <td class="px-5 py-4 text-start text-sm whitespace-nowrap text-gray-500 sm:px-6 dark:text-gray-400">
                                            <?= format_rupiah($k['harga_pertahun']) ?>
                                        </td>
                                        <td class="px-5 py-4 text-start text-sm text-gray-500 sm:px-6 dark:text-gray-400">
                                            <div class="flex flex-wrap gap-1.5">
                                                <?php if (!empty($fasList)): ?>
                                                    <?php foreach ($fasList as $fItem): ?>
                                                        <span class="rounded-md bg-gray-100 px-2 py-0.5 text-xs font-medium text-gray-600 dark:bg-white/10 dark:text-blue-300">
                                                            <?= e($fItem['nama_fasilitas']) ?> (<?= (int) $fItem['jumlah_fasilitas'] ?>)
                                                        </span>
                                                    <?php endforeach; ?>
                                                <?php else: ?>
                                                    <span class="text-xs text-gray-400">-</span>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                        <td class="px-5 py-4 text-start text-sm whitespace-nowrap text-gray-500 sm:px-6 dark:text-gray-400">
                                            <span class="inline-flex items-center rounded-lg px-2 py-0.5 text-xs font-medium capitalize <?= $statusCls ?>">
                                                <?= e($k['status']) ?>
                                            </span>
                                        </td>
                                        <td class="px-5 py-4 text-start text-sm whitespace-nowrap text-gray-500 sm:px-6 dark:text-gray-400">
                                            <div class="flex items-center gap-2">
                                                <a href="<?= e($baseUrl) ?>?edit_kamar=<?= (int) $k['id_kamar'] ?>#form-kamar"
                                                    class="rounded-lg bg-amber-50 px-2.5 py-1 text-xs font-medium text-amber-600 hover:bg-amber-100 dark:bg-amber-500/15 dark:text-amber-400">
                                                    Edit
                                                </a>
                                                <form action="<?= e($baseUrl) ?>" method="POST" onsubmit="return confirm('Hapus data kamar ini?');" class="inline">
                                                    <input type="hidden" name="id_kamar" value="<?= (int) $k['id_kamar'] ?>">
                                                    <button type="submit" name="hapus_kamar"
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
                                        Belum ada data kamar di database.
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
                    $endItem   = min($offset + count($daftarKamar), $totalData);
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
                                <a href="?page=<?= $page - 1 ?>#tabel-kamar"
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
                                <a href="?page=<?= $pNum ?>#tabel-kamar"
                                    class="rounded-lg px-3 py-1.5 text-sm font-medium transition <?= $pNum === $page
                                                                                                        ? 'bg-blue-600 text-white'
                                                                                                        : 'border border-gray-300 bg-white text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-white/5' ?>">
                                    <?= $pNum ?>
                                </a>
                            <?php endfor; ?>

                            <!-- Tombol Next -->
                            <?php if ($page < $totalPages): ?>
                                <a href="?page=<?= $page + 1 ?>#tabel-kamar"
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

<?php include __DIR__ . '/../includes/footer.php'; ?>