<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/auth.php';

cek_akses(['admin']);
require_admin();

$currentAdminId = (int) ($_SESSION['id_admin'] ?? 1);

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    if (require_db_for_post()) {
        try {
            if (isset($_POST['verifikasi_pembayaran'])) {
                $idPembayaran = (int) ($_POST['id_pembayaran'] ?? 0);
                $aksi         = trim($_POST['aksi_status'] ?? '');

                if ($idPembayaran > 0 && in_array($aksi, ['Terverifikasi', 'Ditolak'], true)) {
                    $payRow = db_fetch_one('SELECT * FROM pembayaran WHERE id_pembayaran = ? LIMIT 1', [$idPembayaran]);
                    if ($payRow && $payRow['id_admin'] === null) {
                        db()->beginTransaction();
                        if ($aksi === 'Terverifikasi') {
                            $stmt = db()->prepare('UPDATE pembayaran SET id_admin = ? WHERE id_pembayaran = ?');
                            $stmt->execute([$currentAdminId, $idPembayaran]);

                            $idTagihan   = (int) $payRow['id_tagihan'];
                            $jumlahBayar = (float) $payRow['jumlah_bayar'];
                            $tagRow = db_fetch_one('SELECT nominal_tagihan, total_bayar, keterangan_tagihan FROM tagihan WHERE id_tagihan = ? LIMIT 1', [$idTagihan]);
                            if ($tagRow) {
                                $newTotal  = (float) $tagRow['total_bayar'] + $jumlahBayar;
                                $newStatus = $newTotal >= (float) $tagRow['nominal_tagihan'] ? 'lunas' : 'cicil';
                                $stmtTag   = db()->prepare('UPDATE tagihan SET total_bayar = ?, status_tagihan = ? WHERE id_tagihan = ?');
                                $stmtTag->execute([$newTotal, $newStatus, $idTagihan]);

                                $kodeDebit = ($payRow['metode_bayar'] === 'tunai') ? '111' : '112';
                                buat_jurnal_otomatis(
                                    substr((string) $payRow['tanggal_bayar'], 0, 10),
                                    'Verifikasi pembayaran (' . strtoupper($payRow['metode_bayar']) . ') - ' . ($tagRow['keterangan_tagihan'] ?? 'Tagihan #' . $idTagihan),
                                    [
                                        ['kode' => $kodeDebit, 'debit' => $jumlahBayar, 'kredit' => 0],
                                        ['kode' => '113', 'debit' => 0, 'kredit' => $jumlahBayar],
                                    ],
                                    $idTagihan,
                                    $idPembayaran
                                );
                            }
                            set_flash('success', 'Pembayaran berhasil diverifikasi dan dicatat ke jurnal.');
                        } else {
                            $stmtDel = db()->prepare('DELETE FROM pembayaran WHERE id_pembayaran = ? AND id_admin IS NULL');
                            $stmtDel->execute([$idPembayaran]);
                            set_flash('warning', 'Pembayaran ditolak dan dihapus dari antrean verifikasi.');
                        }
                        db()->commit();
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

// === RINGKASAN GLOBAL (DARI SELURUH DATA PEMBAYARAN) ===
$ringkasan = db_fetch_one(
    'SELECT
        SUM(CASE WHEN id_admin IS NULL THEN 1 ELSE 0 END) AS menunggu,
        SUM(CASE WHEN id_admin IS NOT NULL THEN 1 ELSE 0 END) AS valid,
        COALESCE(SUM(CASE WHEN id_admin IS NOT NULL THEN jumlah_bayar ELSE 0 END), 0) AS total_verif
     FROM pembayaran'
);
$jumlahMenunggu  = (int) ($ringkasan['menunggu'] ?? 0);
$jumlahValid     = (int) ($ringkasan['valid'] ?? 0);
$totalVerifikasi = (float) ($ringkasan['total_verif'] ?? 0);

// === FILTER & PAGINATION TABEL PEMBAYARAN ===
$filterStatus = trim($_GET['status'] ?? 'all');
$keyword      = trim($_GET['q'] ?? '');

$whereClauses = [];
$params       = [];

if ($filterStatus === 'Menunggu Verifikasi') {
    $whereClauses[] = 'pb.id_admin IS NULL';
} elseif ($filterStatus === 'Terverifikasi') {
    $whereClauses[] = 'pb.id_admin IS NOT NULL';
}

if ($keyword !== '') {
    $whereClauses[] = '(p.nama LIKE :kw OR k.no_kamar LIKE :kw OR t.keterangan_tagihan LIKE :kw)';
    $params[':kw']  = '%' . $keyword . '%';
}

$whereSql = !empty($whereClauses) ? 'WHERE ' . implode(' AND ', $whereClauses) : '';

$stmtCount = db()->prepare(
    "SELECT COUNT(*)
     FROM pembayaran pb
     LEFT JOIN tagihan t ON t.id_tagihan = pb.id_tagihan
     LEFT JOIN sewa s ON s.id_sewa = t.id_sewa
     LEFT JOIN penyewa p ON p.id_penyewa = s.id_penyewa
     LEFT JOIN kamar k ON k.id_kamar = s.id_kamar
     $whereSql"
);
foreach ($params as $key => $val) {
    $stmtCount->bindValue($key, $val);
}
$stmtCount->execute();

$limit      = 10; // Jumlah data per halaman
$totalData  = (int) $stmtCount->fetchColumn();
$totalPages = max(1, (int) ceil($totalData / $limit));
$page       = isset($_GET['page']) ? max(1, min($totalPages, (int) $_GET['page'])) : 1;
$offset     = ($page - 1) * $limit;

$stmtPembayaran = db()->prepare(
    "SELECT pb.id_pembayaran, pb.id_tagihan, pb.id_admin, pb.tanggal_bayar, pb.jumlah_bayar, pb.metode_bayar, pb.bukti_bayar,
            t.keterangan_tagihan, p.nama AS nama_penyewa, k.no_kamar, a.nama AS nama_admin
     FROM pembayaran pb
     LEFT JOIN tagihan t ON t.id_tagihan = pb.id_tagihan
     LEFT JOIN sewa s ON s.id_sewa = t.id_sewa
     LEFT JOIN penyewa p ON p.id_penyewa = s.id_penyewa
     LEFT JOIN kamar k ON k.id_kamar = s.id_kamar
     LEFT JOIN admin a ON a.id_admin = pb.id_admin
     $whereSql
     ORDER BY pb.tanggal_bayar DESC, pb.id_pembayaran DESC
     LIMIT :limit OFFSET :offset"
);
foreach ($params as $key => $val) {
    $stmtPembayaran->bindValue($key, $val);
}
$stmtPembayaran->bindValue(':limit', $limit, PDO::PARAM_INT);
$stmtPembayaran->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmtPembayaran->execute();
$daftarPembayaran = $stmtPembayaran->fetchAll(PDO::FETCH_ASSOC);

$pageTitle = "Verifikasi & Laporan Pembayaran";
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/sidebar.php';
include __DIR__ . '/../includes/topbar.php';
?>

<!-- MAIN CONTENT -->
<main>
    <!-- Ringkasan Status Pembayaran -->
    <div class="m-5 grid grid-cols-1 gap-4 sm:grid-cols-3">
        <!-- Menunggu Verifikasi -->
        <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/3">
            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Menunggu Verifikasi</p>
            <div class="mt-2 flex items-baseline justify-between">
                <h4 class="text-2xl font-bold text-amber-600 dark:text-orange-400"><?= $jumlahMenunggu ?> Transaksi</h4>
                <span class="rounded-lg bg-amber-50 px-2.5 py-0.5 text-xs font-medium text-amber-600 dark:bg-amber-500/15 dark:text-orange-400">
                    Perlu Cek
                </span>
            </div>
        </div>

        <!-- Terverifikasi Bulan Ini -->
        <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/3">
            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Total Terverifikasi</p>
            <div class="mt-2 flex items-baseline justify-between">
                <h4 class="text-2xl font-bold text-gray-800 dark:text-white/90"><?= format_rupiah($totalVerifikasi) ?></h4>
                <span class="rounded-lg bg-green-50 px-2.5 py-0.5 text-xs font-medium text-green-600 dark:bg-green-500/15 dark:text-green-400">
                    Valid
                </span>
            </div>
        </div>

        <!-- Jumlah Transaksi Valid -->
        <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/3">
            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Transaksi Terverifikasi</p>
            <div class="mt-2 flex items-baseline justify-between">
                <h4 class="text-2xl font-bold text-green-600 dark:text-green-400"><?= $jumlahValid ?> Transaksi</h4>
                <span class="rounded-lg bg-green-50 px-2.5 py-0.5 text-xs font-medium text-green-600 dark:bg-green-500/15 dark:text-green-400">
                    Tercatat
                </span>
            </div>
        </div>
    </div>

    <!-- Tabel Verifikasi & Laporan Pembayaran -->
    <div id="tabel-pembayaran" class="m-5 rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/3">
        <!-- Header & Filter -->
        <div class="flex flex-col gap-4 px-6 py-5 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h3 class="text-base font-medium text-gray-800 dark:text-white/90">Verifikasi & Laporan Pembayaran</h3>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Periksa bukti transfer dari penyewa dan konfirmasi status pelunasan tagihan.</p>
            </div>

            <!-- Filter Status & Pencarian -->
            <form method="GET" action="#tabel-pembayaran" class="flex flex-col gap-2.5 sm:flex-row sm:items-center">
                <div class="relative">
                    <select name="status" onchange="this.form.submit()"
                        class="h-10 appearance-none rounded-[10px] border border-gray-300 bg-white px-3.5 pr-9 text-sm text-gray-700 outline-hidden transition focus:border-brand-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300">
                        <option value="all" <?= $filterStatus === 'all' ? 'selected' : '' ?>>Semua Status</option>
                        <option value="Menunggu Verifikasi" <?= $filterStatus === 'Menunggu Verifikasi' ? 'selected' : '' ?>>Menunggu Verifikasi</option>
                        <option value="Terverifikasi" <?= $filterStatus === 'Terverifikasi' ? 'selected' : '' ?>>Terverifikasi</option>
                    </select>
                    <span class="pointer-events-none absolute top-1/2 right-3 -translate-y-1/2 text-gray-500 dark:text-gray-400">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                        </svg>
                    </span>
                </div>

                <div class="flex items-center gap-2">
                    <input type="text" name="q" value="<?= e($keyword) ?>" placeholder="Cari penyewa / kamar..."
                        class="h-10 w-full rounded-[10px] border border-gray-300 bg-white px-3.5 text-sm text-gray-800 outline-hidden transition placeholder:text-gray-400 focus:border-brand-300 sm:w-56 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-gray-500" />
                    <?php if ($keyword !== '' || $filterStatus !== 'all'): ?>
                        <a href="<?= e(strtok($_SERVER['REQUEST_URI'], '?')) ?>#tabel-pembayaran"
                            class="rounded-[10px] border border-gray-300 bg-white px-3 py-2 text-xs font-medium text-gray-600 hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300">
                            Reset
                        </a>
                    <?php endif; ?>
                </div>
            </form>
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
                                    Penyewa & Tagihan
                                </th>
                                <th class="px-5 py-3 text-start text-xs font-medium whitespace-nowrap text-gray-500 sm:px-6 dark:text-gray-400">
                                    Tanggal Bayar
                                </th>
                                <th class="px-5 py-3 text-start text-xs font-medium whitespace-nowrap text-gray-500 sm:px-6 dark:text-gray-400">
                                    Jumlah Bayar
                                </th>
                                <th class="px-5 py-3 text-start text-xs font-medium whitespace-nowrap text-gray-500 sm:px-6 dark:text-gray-400">
                                    Metode
                                </th>
                                <th class="px-5 py-3 text-start text-xs font-medium whitespace-nowrap text-gray-500 sm:px-6 dark:text-gray-400">
                                    Bukti Bayar
                                </th>
                                <th class="px-5 py-3 text-start text-xs font-medium whitespace-nowrap text-gray-500 sm:px-6 dark:text-gray-400">
                                    Status Verifikasi
                                </th>
                                <th class="px-5 py-3 text-start text-xs font-medium whitespace-nowrap text-gray-500 sm:px-6 dark:text-gray-400">
                                    Aksi Admin
                                </th>
                            </tr>
                        </thead>
                        <tbody id="tabelPembayaranBody" class="divide-y divide-gray-100 dark:divide-white/5">
                            <?php if (!empty($daftarPembayaran)): ?>
                                <?php foreach ($daftarPembayaran as $i => $pb): ?>
                                    <?php
                                    $isVerif     = ($pb['id_admin'] !== null);
                                    $statusText  = $isVerif ? 'Terverifikasi' : 'Menunggu Verifikasi';
                                    $statusCls   = $isVerif
                                        ? 'bg-green-50 text-green-600 dark:bg-green-500/15 dark:text-green-400'
                                        : 'bg-amber-50 text-amber-600 dark:bg-amber-500/15 dark:text-orange-400';
                                    $penyewaNama = $pb['nama_penyewa'] ?? '-';
                                    $infoTagihan = ($pb['no_kamar'] ?? '-') . ' • ' . ($pb['keterangan_tagihan'] ?? '-');
                                    $metodeLabel = strtoupper($pb['metode_bayar']);
                                    ?>
                                    <tr class="transition hover:bg-gray-50/50 dark:hover:bg-white/2">
                                        <td class="px-5 py-4 text-start text-sm whitespace-nowrap text-gray-500 sm:px-6 dark:text-gray-400">
                                            <?= $offset + $i + 1 ?>
                                        </td>
                                        <td class="px-5 py-4 text-start text-sm whitespace-nowrap text-gray-500 sm:px-6 dark:text-gray-400">
                                            <div class="font-medium text-gray-800 dark:text-white/90"><?= e($penyewaNama) ?></div>
                                            <div class="text-xs text-gray-500 dark:text-gray-400"><?= e($infoTagihan) ?></div>
                                        </td>
                                        <td class="px-5 py-4 text-start text-sm whitespace-nowrap text-gray-500 sm:px-6 dark:text-gray-400">
                                            <?= format_tanggal_id($pb['tanggal_bayar']) ?>
                                        </td>
                                        <td class="px-5 py-4 text-start text-sm font-medium whitespace-nowrap text-gray-800 sm:px-6 dark:text-white/90">
                                            <?= format_rupiah($pb['jumlah_bayar']) ?>
                                        </td>
                                        <td class="px-5 py-4 text-start text-sm whitespace-nowrap text-gray-500 sm:px-6 dark:text-gray-400">
                                            <?= e($metodeLabel) ?>
                                        </td>
                                        <td class="px-5 py-4 text-start text-sm whitespace-nowrap text-gray-500 sm:px-6 dark:text-gray-400">
                                            <?php
                                            $buktiUrl = !empty($pb['bukti_bayar']) ? '../' . $pb['bukti_bayar'] : '';
                                            ?>
                                            <button type="button"
                                                onclick="bukaModalBukti('<?= e($penyewaNama) ?>', '<?= e($infoTagihan) ?>', '<?= e(format_rupiah($pb['jumlah_bayar'])) ?>', '<?= e($metodeLabel) ?>', '<?= e(format_tanggal_id($pb['tanggal_bayar'])) ?>', '<?= e($statusText) ?>', <?= (int) $pb['id_pembayaran'] ?>, <?= (int) $pb['id_tagihan'] ?>, '<?= e($buktiUrl) ?>')"
                                                class="rounded-lg bg-blue-50 px-2.5 py-1 text-xs font-medium text-blue-600 hover:bg-blue-100 dark:bg-blue-500/15 dark:text-blue-400">
                                                Lihat Bukti
                                            </button>
                                        </td>
                                        <td class="px-5 py-4 text-start text-sm whitespace-nowrap text-gray-500 sm:px-6 dark:text-gray-400">
                                            <span class="inline-flex items-center rounded-lg px-2 py-0.5 text-xs font-medium <?= $statusCls ?>">
                                                <?= e($statusText) ?>
                                            </span>
                                        </td>
                                        <td class="px-5 py-4 text-start text-sm whitespace-nowrap text-gray-500 sm:px-6 dark:text-gray-400">
                                            <?php if (!$isVerif): ?>
                                                <div class="flex items-center gap-2">
                                                    <form action="" method="POST" class="inline">
                                                        <input type="hidden" name="id_pembayaran" value="<?= (int) $pb['id_pembayaran'] ?>">
                                                        <input type="hidden" name="aksi_status" value="Terverifikasi">
                                                        <button type="submit" name="verifikasi_pembayaran"
                                                            class="rounded-lg bg-green-50 px-2.5 py-1 text-xs font-medium text-green-600 hover:bg-green-100 dark:bg-green-500/15 dark:text-green-400">
                                                            Terima
                                                        </button>
                                                    </form>
                                                    <form action="" method="POST" onsubmit="return confirm('Tolak & hapus antrean pembayaran ini?');" class="inline">
                                                        <input type="hidden" name="id_pembayaran" value="<?= (int) $pb['id_pembayaran'] ?>">
                                                        <input type="hidden" name="aksi_status" value="Ditolak">
                                                        <button type="submit" name="verifikasi_pembayaran"
                                                            class="rounded-lg bg-red-50 px-2.5 py-1 text-xs font-medium text-red-600 hover:bg-red-100 dark:bg-red-500/15 dark:text-red-500">
                                                            Tolak
                                                        </button>
                                                    </form>
                                                </div>
                                            <?php else: ?>
                                                <span class="text-xs text-gray-400 dark:text-gray-500">Oleh <?= e($pb['nama_admin'] ?? 'Admin') ?></span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="8" class="px-5 py-6 text-center text-sm text-gray-500 dark:text-gray-400">
                                        Belum ada data pembayaran yang sesuai.
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- PAGINATION -->
            <?php if ($totalData > 0): ?>
                <?php
                $startItem   = $offset + 1;
                $endItem     = min($offset + count($daftarPembayaran), $totalData);
                $queryPrefix = http_build_query([
                    'status' => $filterStatus,
                    'q'      => $keyword,
                ]);
                ?>
                <div class="flex flex-col items-center justify-between gap-4 sm:flex-row">
                    <p class="text-sm text-gray-500 dark:text-gray-400">
                        Menampilkan <span class="font-medium text-gray-800 dark:text-white/90"><?= $startItem ?></span> -
                        <span class="font-medium text-gray-800 dark:text-white/90"><?= $endItem ?></span> dari
                        <span class="font-medium text-gray-800 dark:text-white/90"><?= $totalData ?></span> data
                    </p>

                    <div class="flex items-center gap-1.5">
                        <!-- Tombol Prev -->
                        <?php if ($page > 1): ?>
                            <a href="?<?= e($queryPrefix) ?>&page=<?= $page - 1 ?>#tabel-pembayaran"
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
                            <a href="?<?= e($queryPrefix) ?>&page=<?= $pNum ?>#tabel-pembayaran"
                                class="rounded-lg px-3 py-1.5 text-sm font-medium transition <?= $pNum === $page
                                    ? 'bg-blue-600 text-white'
                                    : 'border border-gray-300 bg-white text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-white/5' ?>">
                                <?= $pNum ?>
                            </a>
                        <?php endfor; ?>

                        <!-- Tombol Next -->
                        <?php if ($page < $totalPages): ?>
                            <a href="?<?= e($queryPrefix) ?>&page=<?= $page + 1 ?>#tabel-pembayaran"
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

    <!-- ========================================== -->
    <!-- MODAL CEK BUKTI PEMBAYARAN                 -->
    <!-- ========================================== -->
    <div id="modalBukti" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 p-4 backdrop-blur-xs">
        <div class="w-full max-w-md rounded-2xl border border-gray-200 bg-white p-6 shadow-xl dark:border-gray-800 dark:bg-gray-900">
            <div class="flex items-center justify-between border-b border-gray-100 pb-4 dark:border-gray-800">
                <div>
                    <h4 class="text-base font-semibold text-gray-800 dark:text-white/90">Detail & Bukti Pembayaran</h4>
                    <p id="modalSubjudul" class="text-xs text-gray-500 dark:text-gray-400"></p>
                </div>
                <button type="button" onclick="tutupModalBukti()"
                    class="rounded-lg p-1.5 text-gray-400 hover:bg-gray-100 hover:text-gray-600 dark:hover:bg-white/5 dark:hover:text-gray-300">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <!-- Info Ringkas -->
            <div class="mt-4 space-y-2 rounded-xl bg-gray-50 p-3.5 text-sm dark:bg-white/3">
                <div class="flex justify-between">
                    <span class="text-gray-500 dark:text-gray-400">Penyewa</span>
                    <span id="modalPenyewa" class="font-medium text-gray-800 dark:text-white/90"></span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-500 dark:text-gray-400">Nominal Dibayar</span>
                    <span id="modalNominal" class="font-semibold text-blue-600 dark:text-blue-400"></span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-500 dark:text-gray-400">Metode & Tanggal</span>
                    <span id="modalMetodeTanggal" class="text-gray-700 dark:text-gray-300"></span>
                </div>
            </div>

            <!-- Preview Bukti Bayar -->
            <div id="modalPreviewContainer" class="mt-4 flex min-h-52 flex-col items-center justify-center overflow-hidden rounded-xl border border-dashed border-gray-300 bg-gray-50/70 p-2 text-center dark:border-gray-700 dark:bg-gray-800/50">
                <!-- Jika file gambar (JPG/PNG) -->
                <img id="modalBuktiImg" src="" alt="Bukti Pembayaran" class="hidden max-h-72 w-auto rounded-lg object-contain" />

                <!-- Jika file PDF -->
                <iframe id="modalBuktiPdf" src="" class="hidden h-72 w-full rounded-lg border-0"></iframe>

                <!-- Jika belum ada bukti / file kosong -->
                <div id="modalBuktiKosong" class="flex flex-col items-center justify-center py-6">
                    <svg class="h-10 w-10 text-gray-400" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
                    </svg>
                    <p class="mt-2 text-xs font-medium text-gray-600 dark:text-gray-300">Tidak ada lampiran bukti bayar</p>
                    <p class="text-[11px] text-gray-400">(Pembayaran dicatat tanpa unggahan file)</p>
                </div>
            </div>

            <!-- Tombol Aksi di Modal -->
            <div id="modalAksiVerifikasi" class="mt-5 flex items-center justify-end gap-2.5">
                <button type="button" onclick="tutupModalBukti()"
                    class="rounded-[10px] border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300">
                    Tutup
                </button>
                <form action="" method="POST" class="inline modal-verif-form">
                    <input type="hidden" name="id_pembayaran" class="modal-id-pembayaran" value="">
                    <input type="hidden" name="id_tagihan" class="modal-id-tagihan" value="">
                    <input type="hidden" name="aksi_status" value="Ditolak">
                    <button type="submit" name="verifikasi_pembayaran"
                        class="rounded-[10px] bg-red-600 px-4 py-2 text-sm font-medium text-white hover:bg-red-700">
                        Tolak
                    </button>
                </form>
                <form action="" method="POST" class="inline modal-verif-form">
                    <input type="hidden" name="id_pembayaran" class="modal-id-pembayaran" value="">
                    <input type="hidden" name="id_tagihan" class="modal-id-tagihan" value="">
                    <input type="hidden" name="aksi_status" value="Terverifikasi">
                    <button type="submit" name="verifikasi_pembayaran"
                        class="rounded-[10px] bg-green-600 px-4 py-2 text-sm font-medium text-white hover:bg-green-700">
                        Terima & Verifikasi
                    </button>
                </form>
            </div>
        </div>
    </div>
</main>

<script>
    // Modal Preview Bukti Bayar
    const modalBukti = document.getElementById('modalBukti');
    const modalAksi = document.getElementById('modalAksiVerifikasi');

    function bukaModalBukti(penyewa, tagihan, nominal, metode, tanggal, status, idPembayaran = 0, idTagihan = 0, buktiUrl = '') {
        document.getElementById('modalPenyewa').textContent = penyewa;
        document.getElementById('modalSubjudul').textContent = tagihan;
        document.getElementById('modalNominal').textContent = nominal;
        document.getElementById('modalMetodeTanggal').textContent = metode + ' • ' + tanggal;

        // Atur preview bukti bayar
        const imgEl = document.getElementById('modalBuktiImg');
        const pdfEl = document.getElementById('modalBuktiPdf');
        const kosongEl = document.getElementById('modalBuktiKosong');

        imgEl.classList.add('hidden');
        pdfEl.classList.add('hidden');
        kosongEl.classList.add('hidden');
        imgEl.src = '';
        pdfEl.src = '';

        if (buktiUrl) {
            if (buktiUrl.toLowerCase().endsWith('.pdf')) {
                pdfEl.src = buktiUrl;
                pdfEl.classList.remove('hidden');
            } else {
                imgEl.src = buktiUrl;
                imgEl.classList.remove('hidden');
            }
        } else {
            kosongEl.classList.remove('hidden');
        }

        modalAksi.querySelectorAll('.modal-id-pembayaran').forEach(el => el.value = idPembayaran);
        modalAksi.querySelectorAll('.modal-id-tagihan').forEach(el => el.value = idTagihan);

        const formAksi = modalAksi.querySelectorAll('.modal-verif-form');
        formAksi.forEach(frm => {
            frm.style.display = (status === 'Menunggu Verifikasi') ? 'inline-block' : 'none';
        });

        modalBukti.classList.remove('hidden');
        modalBukti.classList.add('flex');
    }

    function tutupModalBukti() {
        modalBukti.classList.add('hidden');
        modalBukti.classList.remove('flex');
    }
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>