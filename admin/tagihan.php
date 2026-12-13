<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/auth.php';

cek_akses(['admin']);
require_admin();

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    if (require_db_for_post()) {
        try {
            if (isset($_POST['simpan_tagihan'])) {
                $idTagihanEdit     = (int) ($_POST['id_tagihan_edit'] ?? 0);
                $idSewa            = (int) ($_POST['id_sewa'] ?? 0);
                $nominalTagihan    = (float) ($_POST['nominal_tagihan'] ?? 0);
                $jatuhTempo        = trim($_POST['jatuh_tempo'] ?? '');
                $keteranganTagihan = trim($_POST['keterangan_tagihan'] ?? '');
                $statusTagihan     = trim($_POST['status_tagihan'] ?? 'belum_lunas');
                $totalBayar        = $statusTagihan === 'lunas' ? $nominalTagihan : 0;

                if ($idSewa <= 0 || $nominalTagihan <= 0 || $jatuhTempo === '' || $keteranganTagihan === '') {
                    set_flash('error', 'Lengkapi semua data tagihan dengan benar.');
                } elseif ($idTagihanEdit > 0) {
                    $existingTagihan = db_fetch_one('SELECT total_bayar FROM tagihan WHERE id_tagihan = ? LIMIT 1', [$idTagihanEdit]);
                    if ($existingTagihan) {
                        $totalBayar = (float) $existingTagihan['total_bayar'];
                        if ($statusTagihan === 'lunas') {
                            $totalBayar = $nominalTagihan;
                        } elseif ($statusTagihan === 'belum_lunas') {
                            $totalBayar = 0;
                        } elseif ($totalBayar > $nominalTagihan) {
                            $totalBayar = $nominalTagihan;
                        }

                        $stmt = db()->prepare(
                            'UPDATE tagihan
                             SET id_sewa = ?, nominal_tagihan = ?, total_bayar = ?, jatuh_tempo = ?, keterangan_tagihan = ?, status_tagihan = ?
                             WHERE id_tagihan = ?'
                        );
                        $stmt->execute([$idSewa, $nominalTagihan, $totalBayar, $jatuhTempo, $keteranganTagihan, $statusTagihan, $idTagihanEdit]);
                        set_flash('success', 'Data tagihan berhasil diperbarui.');
                    }
                } else {
                    $totalBayar = $statusTagihan === 'lunas' ? $nominalTagihan : 0;
                    db()->beginTransaction();
                    $stmt = db()->prepare(
                        'INSERT INTO tagihan (id_sewa, nominal_tagihan, total_bayar, jatuh_tempo, keterangan_tagihan, status_tagihan)
                         VALUES (?, ?, ?, ?, ?, ?)'
                    );
                    $stmt->execute([$idSewa, $nominalTagihan, $totalBayar, $jatuhTempo, $keteranganTagihan, $statusTagihan]);
                    $newTagihanId = (int) db()->lastInsertId();

                    buat_jurnal_otomatis(
                        date('Y-m-d'),
                        'Pengakuan tagihan: ' . $keteranganTagihan,
                        [
                            ['kode' => '113', 'debit' => $nominalTagihan, 'kredit' => 0],
                            ['kode' => '411', 'debit' => 0, 'kredit' => $nominalTagihan],
                        ],
                        $newTagihanId
                    );
                    db()->commit();
                    set_flash('success', 'Data tagihan dan jurnal akrual berhasil disimpan.');
                }
            } elseif (isset($_POST['hapus_tagihan'])) {
                $idTagihan = (int) ($_POST['id_tagihan'] ?? 0);
                if ($idTagihan > 0) {
                    $stmt = db()->prepare('DELETE FROM tagihan WHERE id_tagihan = ?');
                    $stmt->execute([$idTagihan]);
                    set_flash('success', 'Data tagihan berhasil dihapus.');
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

$editTagihanData = null;
if (!empty($_GET['edit_tagihan'])) {
    $stmtEdit = db()->prepare(
        'SELECT id_tagihan, id_sewa, nominal_tagihan, total_bayar, jatuh_tempo, keterangan_tagihan, status_tagihan
         FROM tagihan
         WHERE id_tagihan = ?'
    );
    $stmtEdit->execute([(int) $_GET['edit_tagihan']]);
    $editTagihanData = $stmtEdit->fetch(PDO::FETCH_ASSOC) ?: null;
}

$baseUrl = strtok($_SERVER['REQUEST_URI'], '?');

$daftarSewaAktif = db_fetch_all(
    "SELECT s.id_sewa, s.harga_sewa, p.nama AS nama_penyewa, k.no_kamar
     FROM sewa s
     LEFT JOIN penyewa p ON p.id_penyewa = s.id_penyewa
     LEFT JOIN kamar k ON k.id_kamar = s.id_kamar
     WHERE s.status_sewa = 'aktif'
     ORDER BY s.id_sewa DESC"
);

if ($editTagihanData) {
    $sewaAdaDiList = false;
    foreach ($daftarSewaAktif as $sa) {
        if ((int) $sa['id_sewa'] === (int) $editTagihanData['id_sewa']) {
            $sewaAdaDiList = true;
            break;
        }
    }
    if (!$sewaAdaDiList) {
        $sewaLama = db_fetch_one(
            'SELECT s.id_sewa, s.harga_sewa, p.nama AS nama_penyewa, k.no_kamar
             FROM sewa s
             LEFT JOIN penyewa p ON p.id_penyewa = s.id_penyewa
             LEFT JOIN kamar k ON k.id_kamar = s.id_kamar
             WHERE s.id_sewa = ? LIMIT 1',
            [(int) $editTagihanData['id_sewa']]
        );
        if ($sewaLama) {
            array_unshift($daftarSewaAktif, $sewaLama);
        }
    }
}

$daftarTagihan = db_fetch_all(
    'SELECT t.id_tagihan, t.nominal_tagihan, t.total_bayar, t.jatuh_tempo, t.keterangan_tagihan, t.status_tagihan,
            p.nama AS nama_penyewa, k.no_kamar
     FROM tagihan t
     LEFT JOIN sewa s ON s.id_sewa = t.id_sewa
     LEFT JOIN penyewa p ON p.id_penyewa = s.id_penyewa
     LEFT JOIN kamar k ON k.id_kamar = s.id_kamar
     ORDER BY t.id_tagihan DESC'
);

// === PAGINATION TABEL TAGIHAN ===
$limit      = 10; // Jumlah tagihan per halaman
$totalData  = (int) db()->query('SELECT COUNT(*) FROM tagihan')->fetchColumn();
$totalPages = max(1, (int) ceil($totalData / $limit));
$page       = isset($_GET['page']) ? max(1, min($totalPages, (int) $_GET['page'])) : 1;
$offset     = ($page - 1) * $limit;

$stmtTagihan = db()->prepare(
    'SELECT t.id_tagihan, t.nominal_tagihan, t.total_bayar, t.jatuh_tempo, t.keterangan_tagihan, t.status_tagihan,
            p.nama AS nama_penyewa, k.no_kamar
     FROM tagihan t
     LEFT JOIN sewa s ON s.id_sewa = t.id_sewa
     LEFT JOIN penyewa p ON p.id_penyewa = s.id_penyewa
     LEFT JOIN kamar k ON k.id_kamar = s.id_kamar
     ORDER BY t.id_tagihan DESC
     LIMIT :limit OFFSET :offset'
);
$stmtTagihan->bindValue(':limit', $limit, PDO::PARAM_INT);
$stmtTagihan->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmtTagihan->execute();
$daftarTagihan = $stmtTagihan->fetchAll(PDO::FETCH_ASSOC);

$pageTitle = "Data Tagihan";
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/sidebar.php';
include __DIR__ . '/../includes/topbar.php';
?>

<!-- MAIN CONTENT -->
<main>
    <!-- Form Tambah / Edit Tagihan -->
    <div id="form-tagihan" class="m-5 rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/3">
        <div class="px-6 py-5">
            <h3 class="text-base font-medium text-gray-800 dark:text-white/90">
                <?= $editTagihanData ? 'Edit Data Tagihan' : 'Form Data Tagihan' ?>
            </h3>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                <?= $editTagihanData ? 'Perbarui informasi tagihan sewa kamar yang dipilih.' : 'Buat tagihan sewa kamar berdasarkan kontrak sewa aktif.' ?>
            </p>
        </div>

        <div class="border-t border-gray-100 p-4 sm:p-6 dark:border-gray-800">
            <form action="<?= e($baseUrl) ?>" method="POST" class="space-y-5">
                <input type="hidden" name="id_tagihan_edit" value="<?= (int) ($editTagihanData['id_tagihan'] ?? 0) ?>">
                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    <!-- Pilih Kontrak Sewa -->
                    <div class="sm:col-span-2 lg:col-span-1">
                        <label for="id_sewa" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                            Transaksi Sewa (Penyewa - Kamar)
                        </label>
                        <div class="relative">
                            <select id="id_sewa" name="id_sewa" required
                                class="h-11 w-full appearance-none rounded-[10px] border border-gray-300 bg-white px-4 py-2.5 pr-10 text-sm font-normal text-gray-800 shadow-theme-xs outline-hidden transition-colors focus:border-brand-300 focus:ring-3 focus:ring-brand-500/20 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:focus:border-brand-500/40">
                                <option value="" <?= !$editTagihanData ? 'selected' : '' ?> disabled>Pilih Kontrak Sewa</option>
                                <?php foreach ($daftarSewaAktif as $sa): ?>
                                    <?php $selectedSewa = ((int) ($editTagihanData['id_sewa'] ?? 0) === (int) $sa['id_sewa']) ? 'selected' : ''; ?>
                                    <option value="<?= (int) $sa['id_sewa'] ?>" data-nominal="<?= (int) $sa['harga_sewa'] ?>" <?= $selectedSewa ?>>
                                        Sewa #<?= (int) $sa['id_sewa'] ?> - <?= e($sa['nama_penyewa'] ?? '-') ?> (<?= e($sa['no_kamar'] ?? '-') ?>)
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

                    <!-- Nominal Tagihan -->
                    <div>
                        <label for="nominal_tagihan" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                            Nominal Tagihan (Rp)
                        </label>
                        <input type="number" id="nominal_tagihan" name="nominal_tagihan" placeholder="Otomatis terisi / dapat diubah" required
                            value="<?= $editTagihanData ? (int) $editTagihanData['nominal_tagihan'] : '' ?>"
                            class="h-11 w-full rounded-[10px] border border-gray-300 bg-white px-4 py-2.5 text-sm font-normal text-gray-800 shadow-theme-xs outline-hidden transition-colors placeholder:text-gray-400 focus:border-brand-300 focus:ring-3 focus:ring-brand-500/20 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-gray-500 dark:focus:border-brand-500/40" />
                    </div>

                    <!-- Jatuh Tempo -->
                    <div>
                        <label for="jatuh_tempo" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                            Tanggal Jatuh Tempo
                        </label>
                        <input type="date" id="jatuh_tempo" name="jatuh_tempo" required
                            value="<?= e($editTagihanData['jatuh_tempo'] ?? '') ?>"
                            class="h-11 w-full rounded-[10px] border border-gray-300 bg-white px-4 py-2.5 text-sm font-normal text-gray-800 shadow-theme-xs outline-hidden transition-colors focus:border-brand-300 focus:ring-3 focus:ring-brand-500/20 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:focus:border-brand-500/40" />
                    </div>

                    <!-- Keterangan Tagihan -->
                    <div class="sm:col-span-2">
                        <label for="keterangan_tagihan" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                            Keterangan Tagihan
                        </label>
                        <input type="text" id="keterangan_tagihan" name="keterangan_tagihan" placeholder="Contoh: Tagihan Sewa Bulan Desember 2026" required
                            value="<?= e($editTagihanData['keterangan_tagihan'] ?? '') ?>"
                            class="h-11 w-full rounded-[10px] border border-gray-300 bg-white px-4 py-2.5 text-sm font-normal text-gray-800 shadow-theme-xs outline-hidden transition-colors placeholder:text-gray-400 focus:border-brand-300 focus:ring-3 focus:ring-brand-500/20 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-gray-500 dark:focus:border-brand-500/40" />
                    </div>

                    <!-- Status Tagihan -->
                    <div>
                        <label for="status_tagihan" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                            Status Tagihan
                        </label>
                        <?php $currentStatus = $editTagihanData['status_tagihan'] ?? ''; ?>
                        <div class="relative">
                            <select id="status_tagihan" name="status_tagihan" required
                                class="h-11 w-full appearance-none rounded-[10px] border border-gray-300 bg-white px-4 py-2.5 pr-10 text-sm font-normal text-gray-800 shadow-theme-xs outline-hidden transition-colors focus:border-brand-300 focus:ring-3 focus:ring-brand-500/20 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:focus:border-brand-500/40">
                                <option value="" <?= $currentStatus === '' ? 'selected' : '' ?> disabled>Pilih Status Tagihan</option>
                                <option value="belum_lunas" <?= $currentStatus === 'belum_lunas' ? 'selected' : '' ?>>Belum Lunas</option>
                                <option value="cicil" <?= $currentStatus === 'cicil' ? 'selected' : '' ?>>Cicil</option>
                                <option value="lunas" <?= $currentStatus === 'lunas' ? 'selected' : '' ?>>Lunas</option>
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
                    <?php if ($editTagihanData): ?>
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
                    <button type="submit" name="simpan_tagihan"
                        class="rounded-[10px] bg-blue-600 px-5 py-2.5 text-sm font-medium text-white transition hover:bg-blue-700">
                        <?= $editTagihanData ? 'Update Tagihan' : 'Simpan Tagihan' ?>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Tabel Tagihan -->
    <div class="m-5 rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/3">
        <div class="px-6 py-5">
            <h3 class="text-base font-medium text-gray-800 dark:text-white/90">Tabel Tagihan</h3>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Daftar tagihan sewa kamar dan status pembayarannya.</p>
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
                                    Penyewa & Kamar
                                </th>
                                <th class="px-5 py-3 text-start text-xs font-medium whitespace-nowrap text-gray-500 sm:px-6 dark:text-gray-400">
                                    Keterangan Tagihan
                                </th>
                                <th class="px-5 py-3 text-start text-xs font-medium whitespace-nowrap text-gray-500 sm:px-6 dark:text-gray-400">
                                    Nominal Tagihan
                                </th>
                                <th class="px-5 py-3 text-start text-xs font-medium whitespace-nowrap text-gray-500 sm:px-6 dark:text-gray-400">
                                    Jatuh Tempo
                                </th>
                                <th class="px-5 py-3 text-start text-xs font-medium whitespace-nowrap text-gray-500 sm:px-6 dark:text-gray-400">
                                    Status Tagihan
                                </th>
                                <th class="px-5 py-3 text-start text-xs font-medium whitespace-nowrap text-gray-500 sm:px-6 dark:text-gray-400">
                                    Aksi
                                </th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-white/5">
                            <?php if (!empty($daftarTagihan)): ?>
                                <?php foreach ($daftarTagihan as $i => $t): ?>
                                    <?php
                                    $nominalAwal = (float) $t['nominal_tagihan'];
                                    $sudahBayar  = (float) $t['total_bayar'];
                                    $sisaTagihan = max(0, $nominalAwal - $sudahBayar);

                                    $isOverdue = ($t['status_tagihan'] !== 'lunas' && $sisaTagihan > 0 && strtotime($t['jatuh_tempo']) < strtotime(date('Y-m-d')));

                                    if ($t['status_tagihan'] === 'lunas' || $sisaTagihan <= 0) {
                                        $statusLabel = 'Lunas';
                                        $statusCls   = 'bg-green-50 text-green-600 dark:bg-green-500/15 dark:text-green-400';
                                    } elseif ($isOverdue) {
                                        $statusLabel = 'Jatuh Tempo';
                                        $statusCls   = 'bg-red-50 text-red-600 dark:bg-red-500/15 dark:text-red-400';
                                    } elseif ($t['status_tagihan'] === 'cicil' || $sudahBayar > 0) {
                                        $statusLabel = 'Cicil';
                                        $statusCls   = 'bg-blue-50 text-blue-600 dark:bg-blue-500/15 dark:text-blue-400';
                                    } else {
                                        $statusLabel = 'Belum Lunas';
                                        $statusCls   = 'bg-amber-50 text-amber-600 dark:bg-amber-500/15 dark:text-orange-400';
                                    }
                                    ?>
                                    <tr class="transition hover:bg-gray-50/50 dark:hover:bg-white/2">
                                        <td class="px-5 py-4 text-start text-sm whitespace-nowrap text-gray-500 sm:px-6 dark:text-gray-400">
                                            <?= $offset + $i + 1 ?>
                                        </td>
                                        <td class="px-5 py-4 text-start text-sm whitespace-nowrap text-gray-500 sm:px-6 dark:text-gray-400">
                                            <div class="font-medium text-gray-800 dark:text-white/90"><?= e($t['nama_penyewa'] ?? '-') ?></div>
                                            <div class="text-xs text-gray-500 dark:text-gray-400"><?= e($t['no_kamar'] ?? '-') ?></div>
                                        </td>
                                        <td class="px-5 py-4 text-start text-sm text-gray-500 sm:px-6 dark:text-gray-400">
                                            <?= e($t['keterangan_tagihan']) ?>
                                        </td>
                                        <!-- otomatis nominal di tabel berkurang (sesuai sama sisa bayar kalo cicil) tapi di database ga akan keubah -->
                                        <td class="px-5 py-4 text-start text-sm whitespace-nowrap sm:px-6">
                                            <div class="font-medium text-gray-800 dark:text-white/90">
                                                <?= format_rupiah($sisaTagihan) ?>
                                            </div>
                                            <?php if ($sudahBayar > 0): ?>
                                                <div class="text-xs text-gray-500 dark:text-gray-400">
                                                    Total: <?= format_rupiah($nominalAwal) ?> · Dibayar: <?= format_rupiah($sudahBayar) ?>
                                                </div>
                                            <?php endif; ?>
                                        </td>
                                        <td class="px-5 py-4 text-start text-sm whitespace-nowrap text-gray-500 sm:px-6 dark:text-gray-400">
                                            <?= format_tanggal_id($t['jatuh_tempo']) ?>
                                        </td>
                                        <td class="px-5 py-4 text-start text-sm whitespace-nowrap text-gray-500 sm:px-6 dark:text-gray-400">
                                            <span class="inline-flex items-center rounded-lg px-2 py-0.5 text-xs font-medium <?= $statusCls ?>">
                                                <?= e($statusLabel) ?>
                                            </span>
                                        </td>
                                        <td class="px-5 py-4 text-start text-sm whitespace-nowrap text-gray-500 sm:px-6 dark:text-gray-400">
                                            <div class="flex items-center gap-2">
                                                <a href="<?= e($baseUrl) ?>?edit_tagihan=<?= (int) $t['id_tagihan'] ?>#form-tagihan"
                                                    class="rounded-lg bg-amber-50 px-2.5 py-1 text-xs font-medium text-amber-600 hover:bg-amber-100 dark:bg-amber-500/15 dark:text-amber-400">
                                                    Edit
                                                </a>
                                                <form action="<?= e($baseUrl) ?>" method="POST" onsubmit="return confirm('Hapus tagihan ini?');" class="inline">
                                                    <input type="hidden" name="id_tagihan" value="<?= (int) $t['id_tagihan'] ?>">
                                                    <button type="submit" name="hapus_tagihan"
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
                                    <td colspan="7" class="px-5 py-6 text-center text-sm text-gray-500 dark:text-gray-400">
                                        Belum ada data tagihan di database.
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
                    $endItem   = min($offset + count($daftarTagihan), $totalData);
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
                                <a href="?page=<?= $page - 1 ?>#tabel-tagihan"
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
                                <a href="?page=<?= $pNum ?>#tabel-tagihan"
                                    class="rounded-lg px-3 py-1.5 text-sm font-medium transition <?= $pNum === $page
                                                                                                        ? 'bg-blue-600 text-white'
                                                                                                        : 'border border-gray-300 bg-white text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-white/5' ?>">
                                    <?= $pNum ?>
                                </a>
                            <?php endfor; ?>

                            <!-- Tombol Next -->
                            <?php if ($page < $totalPages): ?>
                                <a href="?page=<?= $page + 1 ?>#tabel-tagihan"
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
    // Otomatis isi nominal tagihan dari data harga_sewa kontrak yang dipilih (tetap bisa diedit manual)
    const selectSewa = document.getElementById('id_sewa');
    const inputNominal = document.getElementById('nominal_tagihan');

    selectSewa.addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        const nominal = selectedOption.getAttribute('data-nominal');
        if (nominal) {
            inputNominal.value = nominal;
        }
    });
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>