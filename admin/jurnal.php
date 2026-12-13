<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/auth.php';

cek_akses(['admin']);
require_admin();

$tglMulai   = trim($_GET['tgl_mulai'] ?? '');
$tglSelesai = trim($_GET['tgl_selesai'] ?? '');
$keyword    = trim($_GET['q'] ?? '');

$where  = [];
$params = [];

if ($tglMulai !== '') {
    $where[]  = 'j.tanggal_jurnal >= ?';
    $params[] = $tglMulai;
}
if ($tglSelesai !== '') {
    $where[]  = 'j.tanggal_jurnal <= ?';
    $params[] = $tglSelesai;
}
if ($keyword !== '') {
    // Cari transaksi jurnal yang keterangan/no_jurnal/akun-nya cocok
    $where[]  = '(j.no_jurnal LIKE ? OR j.keterangan LIKE ? OR EXISTS (
        SELECT 1 FROM detail_jurnal dj2
        INNER JOIN akun a2 ON a2.id_akun = dj2.id_akun
        WHERE dj2.id_jurnal = j.id_jurnal
          AND (a2.kode_akun LIKE ? OR a2.nama_akun LIKE ?)
    ))';
    $kwLike   = '%' . $keyword . '%';
    $params[] = $kwLike;
    $params[] = $kwLike;
    $params[] = $kwLike;
    $params[] = $kwLike;
}

$whereSql = !empty($where) ? 'WHERE ' . implode(' AND ', $where) : '';

// === 1. TOTAL DEBIT & KREDIT KESELURUHAN (SESUAI FILTER) ===
$stmtTotal = db()->prepare(
    "SELECT COALESCE(SUM(dj.debit), 0) AS total_debit,
            COALESCE(SUM(dj.kredit), 0) AS total_kredit
     FROM jurnal j
     INNER JOIN detail_jurnal dj ON dj.id_jurnal = j.id_jurnal
     {$whereSql}"
);
$stmtTotal->execute($params);
$rowTotal    = $stmtTotal->fetch(PDO::FETCH_ASSOC);
$totalDebit  = (float) ($rowTotal['total_debit'] ?? 0);
$totalKredit = (float) ($rowTotal['total_kredit'] ?? 0);
$selisih     = abs($totalDebit - $totalKredit);

// === 2. PAGINATION BERDASARKAN JUMLAH TRANSAKSI JURNAL ===
$stmtCount = db()->prepare("SELECT COUNT(*) FROM jurnal j {$whereSql}");
$stmtCount->execute($params);

$limit      = 10; // Jumlah transaksi jurnal per halaman
$totalData  = (int) $stmtCount->fetchColumn();
$totalPages = max(1, (int) ceil($totalData / $limit));
$page       = isset($_GET['page']) ? max(1, min($totalPages, (int) $_GET['page'])) : 1;
$offset     = ($page - 1) * $limit;

// Ambil daftar id_jurnal untuk halaman aktif saja (agar rowspan tidak terpotong)
$stmtIds = db()->prepare(
    "SELECT j.id_jurnal
     FROM jurnal j
     {$whereSql}
     ORDER BY j.tanggal_jurnal DESC, j.id_jurnal DESC
     LIMIT {$limit} OFFSET {$offset}"
);
$stmtIds->execute($params);
$jurnalIds = $stmtIds->fetchAll(PDO::FETCH_COLUMN);

$jurnalGrouped = [];
if (!empty($jurnalIds)) {
    $placeholders = implode(',', array_fill(0, count($jurnalIds), '?'));
    $rowsJurnal   = db_fetch_all(
        "SELECT j.id_jurnal, j.no_jurnal, j.tanggal_jurnal, j.keterangan, j.status_jurnal,
                j.id_tagihan, j.id_pembayaran, j.id_pengeluaran,
                a.kode_akun, a.nama_akun, dj.debit, dj.kredit
         FROM jurnal j
         INNER JOIN detail_jurnal dj ON dj.id_jurnal = j.id_jurnal
         INNER JOIN akun a ON a.id_akun = dj.id_akun
         WHERE j.id_jurnal IN ({$placeholders})
         ORDER BY j.tanggal_jurnal DESC, j.id_jurnal DESC, dj.id_detail_jurnal ASC",
        $jurnalIds
    );

    foreach ($rowsJurnal as $r) {
        $jid = (int) $r['id_jurnal'];
        if (!isset($jurnalGrouped[$jid])) {
            $refLabel = 'Manual';
            if (!empty($r['id_pembayaran'])) {
                $refLabel = 'Bayar #' . (int) $r['id_pembayaran'];
            } elseif (!empty($r['id_tagihan'])) {
                $refLabel = 'Tagihan #' . (int) $r['id_tagihan'];
            } elseif (!empty($r['id_pengeluaran'])) {
                $refLabel = 'Keluar #' . (int) $r['id_pengeluaran'];
            }
            $jurnalGrouped[$jid] = [
                'no_jurnal'      => $r['no_jurnal'],
                'tanggal_jurnal' => $r['tanggal_jurnal'],
                'keterangan'     => $r['keterangan'],
                'ref_label'      => $refLabel,
                'details'        => [],
            ];
        }
        $jurnalGrouped[$jid]['details'][] = [
            'kode_akun' => $r['kode_akun'],
            'nama_akun' => $r['nama_akun'],
            'debit'     => (float) $r['debit'],
            'kredit'    => (float) $r['kredit'],
        ];
    }
}

$baseUrl   = strtok($_SERVER['REQUEST_URI'], '?');
$pageTitle = "Data Jurnal Umum";
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/sidebar.php';
include __DIR__ . '/../includes/topbar.php';
?>

<!-- MAIN CONTENT -->
<main>
    <!-- Ringkasan Keseimbangan Jurnal (Debit vs Kredit) -->
    <div class="m-5 grid grid-cols-1 gap-4 sm:grid-cols-3">
        <!-- Total Debit -->
        <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/3">
            <p class="text-sm font-medium text-gray-500 dark:text-blue-400">Total Debit</p>
            <div class="mt-2 flex items-baseline justify-between">
                <h4 class="text-2xl font-bold text-gray-800 dark:text-white/90"><?= format_rupiah($totalDebit) ?></h4>
                <span class="rounded-lg bg-blue-50 px-2.5 py-0.5 text-xs font-medium text-blue-600 dark:bg-blue-500/15 dark:text-blue-400">
                    Debit
                </span>
            </div>
        </div>

        <!-- Total Kredit -->
        <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/3">
            <p class="text-sm font-medium text-gray-500 dark:text-blue-400">Total Kredit</p>
            <div class="mt-2 flex items-baseline justify-between">
                <h4 class="text-2xl font-bold text-gray-800 dark:text-white/90"><?= format_rupiah($totalKredit) ?></h4>
                <span class="rounded-lg bg-purple-50 px-2.5 py-0.5 text-xs font-medium text-purple-600 dark:bg-purple-500/15 dark:text-purple-400">
                    Kredit
                </span>
            </div>
        </div>

        <!-- Status Keseimbangan -->
        <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/3">
            <p class="text-sm font-medium text-gray-500 dark:text-blue-400">Status Neraca Jurnal</p>
            <div class="mt-2 flex items-baseline justify-between">
                <h4 class="text-2xl font-bold <?= $selisih < 0.01 ? 'text-green-600 dark:text-green-400' : 'text-red-600 dark:text-red-400' ?>">
                    <?= $selisih < 0.01 ? 'Seimbang' : 'Selisih' ?>
                </h4>
                <span class="rounded-lg <?= $selisih < 0.01 ? 'bg-green-50 text-green-600 dark:bg-green-500/15 dark:text-green-400' : 'bg-red-50 text-red-600 dark:bg-red-500/15 dark:text-red-400' ?> px-2.5 py-0.5 text-xs font-medium">
                    Balance (<?= format_rupiah($selisih) ?>)
                </span>
            </div>
        </div>
    </div>

    <!-- Tabel Jurnal Umum -->
    <div id="tabel-jurnal" class="m-5 rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/3">
        <!-- Header & Filter Periode -->
        <!-- Header & Filter Periode -->
        <div class="flex flex-col gap-4 px-6 py-5 xl:flex-row xl:items-center xl:justify-between">
            <div class="shrink-0">
                <h3 class="text-base font-medium text-gray-800 dark:text-white/90">Laporan Jurnal Umum</h3>
                <p class="mt-1 text-sm text-gray-500 dark:text-blue-400">Catatan kronologis pencatatan akuntansi otomatis dari transaksi kos.</p>
            </div>

            <!-- Filter Tanggal & Search -->
            <form action="<?= e($baseUrl) ?>#tabel-jurnal" method="GET" class="flex flex-wrap items-center gap-2 xl:flex-nowrap">
                <input type="date" name="tgl_mulai" value="<?= e($tglMulai) ?>" title="Tanggal Mulai"
                    class="h-10 w-36 rounded-[10px] border border-gray-300 bg-white px-3 text-sm text-gray-700 outline-hidden transition focus:border-brand-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300" />
                <span class="text-xs text-gray-400">s/d</span>
                <input type="date" name="tgl_selesai" value="<?= e($tglSelesai) ?>" title="Tanggal Selesai"
                    class="h-10 w-30 rounded-[10px] border border-gray-300 bg-white px-3 text-sm text-gray-700 outline-hidden transition focus:border-brand-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300" />
                <input type="text" name="q" value="<?= e($keyword) ?>" placeholder="Cari akun / keterangan..."
                    class="h-10 w-full rounded-[10px] border border-gray-300 bg-white px-3.5 text-sm text-gray-800 outline-hidden transition placeholder:text-gray-400 focus:border-brand-300 sm:w-48 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-gray-500" />
                <button type="submit"
                    class="h-10 shrink-0 rounded-[10px] bg-blue-600 px-4 text-xs font-medium text-white transition hover:bg-blue-700">
                    Filter
                </button>
                <?php if ($tglMulai !== '' || $tglSelesai !== '' || $keyword !== ''): ?>
                    <a href="<?= e($baseUrl) ?>#tabel-jurnal"
                        class="flex h-10 shrink-0 items-center rounded-[10px] border border-gray-300 bg-white px-3 text-xs font-medium text-gray-600 hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300">
                        Reset
                    </a>
                <?php endif; ?>
            </form>
        </div>

        <div class="space-y-6 border-t border-gray-100 p-4 sm:p-6 dark:border-gray-800">
            <div class="overflow-hidden rounded-xl border border-gray-200 bg-white dark:border-white/5 dark:bg-white/3">
                <div class="max-w-full overflow-x-auto">
                    <table class="min-w-full">
                        <thead class="border-t-2 border-gray-200 bg-gray-50/80 dark:border-gray-700 dark:bg-white/4">
                            <tr>
                                <th class="px-5 py-3 text-start text-xs font-medium whitespace-nowrap text-gray-700 sm:px-6 dark:text-blue-300">
                                    Tanggal
                                </th>
                                <th class="px-5 py-3 text-start text-xs font-medium whitespace-nowrap text-gray-700 sm:px-6 dark:text-blue-300">
                                    No. Bukti / Ref
                                </th>
                                <th class="px-5 py-3 text-start text-xs font-medium whitespace-nowrap text-gray-700 sm:px-6 dark:text-blue-300">
                                    Kode Akun
                                </th>
                                <th class="px-5 py-3 text-start text-xs font-medium whitespace-nowrap text-gray-700 sm:px-6 dark:text-blue-300">
                                    Nama Akun & Keterangan
                                </th>
                                <th class="px-5 py-3 text-end text-xs font-medium whitespace-nowrap text-gray-700 sm:px-6 dark:text-blue-300">
                                    Debit
                                </th>
                                <th class="px-5 py-3 text-end text-xs font-medium whitespace-nowrap text-gray-700 sm:px-6 dark:text-blue-300">
                                    Kredit
                                </th>
                            </tr>
                        </thead>
                        <tbody id="tabelJurnalBody" class="divide-y divide-gray-100 dark:divide-white/5">
                            <?php if (!empty($jurnalGrouped)): ?>
                                <?php foreach ($jurnalGrouped as $jg): ?>
                                    <?php $rowSpan = count($jg['details']); ?>
                                    <?php foreach ($jg['details'] as $idx => $det): ?>
                                        <?php $isLast = ($idx === $rowSpan - 1); ?>
                                        <tr class="<?= $isLast ? 'border-b-2 border-gray-200/80 dark:border-gray-800 ' : '' ?>transition hover:bg-gray-50/50 dark:hover:bg-white/2">
                                            <?php if ($idx === 0): ?>
                                                <td rowspan="<?= $rowSpan ?>" class="px-5 py-4 align-top text-start text-sm whitespace-nowrap text-gray-500 sm:px-6 dark:text-gray-400">
                                                    <?= format_tanggal_id($jg['tanggal_jurnal']) ?>
                                                </td>
                                                <td rowspan="<?= $rowSpan ?>" class="px-5 py-4 align-top text-start text-sm whitespace-nowrap sm:px-6">
                                                    <span class="rounded-md bg-gray-100 px-2 py-0.5 font-mono text-xs text-gray-700 dark:bg-white/10 dark:text-blue-300">
                                                        <?= e($jg['no_jurnal']) ?>
                                                    </span>
                                                    <div class="mt-1 text-xs text-gray-400"><?= e($jg['ref_label']) ?></div>
                                                </td>
                                            <?php endif; ?>
                                            <td class="px-5 py-3.5 text-start font-mono text-xs whitespace-nowrap text-gray-500 sm:px-6 dark:text-gray-400">
                                                <?= e($det['kode_akun']) ?>
                                            </td>
                                            <td class="<?= $det['kredit'] > 0 && $det['debit'] <= 0 ? 'py-3.5 pr-5 pl-10 sm:pr-6 sm:pl-12 text-gray-600 dark:text-gray-300' : 'px-5 py-3.5 sm:px-6 font-medium text-gray-800 dark:text-white/90' ?> text-start text-sm">
                                                <?= e($det['nama_akun']) ?>
                                                <?php if ($isLast && !empty($jg['keterangan'])): ?>
                                                    <p class="mt-0.5 text-xs italic text-gray-400 dark:text-gray-500">
                                                        <?= e($jg['keterangan']) ?>
                                                    </p>
                                                <?php endif; ?>
                                            </td>
                                            <td class="px-5 py-3.5 text-end text-sm whitespace-nowrap sm:px-6 <?= $det['debit'] > 0 ? 'font-medium text-gray-800 dark:text-white/90' : 'text-gray-400' ?>">
                                                <?= $det['debit'] > 0 ? format_rupiah($det['debit']) : '-' ?>
                                            </td>
                                            <td class="px-5 py-3.5 text-end text-sm whitespace-nowrap sm:px-6 <?= $det['kredit'] > 0 ? 'font-medium text-gray-800 dark:text-white/90' : 'text-gray-400' ?>">
                                                <?= $det['kredit'] > 0 ? format_rupiah($det['kredit']) : '-' ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="px-5 py-6 text-center text-sm text-gray-500 dark:text-gray-400">
                                        Belum ada data jurnal untuk periode ini.
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>

                        <!-- Footer Total Debit & Kredit -->
                        <tfoot class="border-t-2 border-gray-200 bg-gray-50/80 dark:border-gray-700 dark:bg-white/4">
                            <tr>
                                <td colspan="4" class="px-5 py-4 text-end text-sm font-semibold text-gray-700 sm:px-6 dark:text-blue-300">
                                    TOTAL JURNAL UMUM
                                </td>
                                <td class="px-5 py-4 text-end text-sm font-bold whitespace-nowrap text-blue-600 sm:px-6 dark:text-blue-400">
                                    <?= format_rupiah($totalDebit) ?>
                                </td>
                                <td class="px-5 py-4 text-end text-sm font-bold whitespace-nowrap text-blue-600 sm:px-6 dark:text-blue-400">
                                    <?= format_rupiah($totalKredit) ?>
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            <!-- PAGINATION -->
            <?php if ($totalData > 0): ?>
                <?php
                $startItem   = $offset + 1;
                $endItem     = min($offset + count($jurnalGrouped), $totalData);
                $queryPrefix = http_build_query([
                    'tgl_mulai'   => $tglMulai,
                    'tgl_selesai' => $tglSelesai,
                    'q'           => $keyword,
                ]);
                ?>
                <div class="flex flex-col items-center justify-between gap-4 sm:flex-row">
                    <p class="text-sm text-gray-500 dark:text-gray-400">
                        Menampilkan <span class="font-medium text-gray-800 dark:text-white/90"><?= $startItem ?></span> -
                        <span class="font-medium text-gray-800 dark:text-white/90"><?= $endItem ?></span> dari
                        <span class="font-medium text-gray-800 dark:text-white/90"><?= $totalData ?></span> transaksi jurnal
                    </p>

                    <div class="flex items-center gap-1.5">
                        <!-- Tombol Prev -->
                        <?php if ($page > 1): ?>
                            <a href="?<?= e($queryPrefix) ?>&page=<?= $page - 1 ?>#tabel-jurnal"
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
                            <a href="?<?= e($queryPrefix) ?>&page=<?= $pNum ?>#tabel-jurnal"
                                class="rounded-lg px-3 py-1.5 text-sm font-medium transition <?= $pNum === $page
                                    ? 'bg-blue-600 text-white'
                                    : 'border border-gray-300 bg-white text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-white/5' ?>">
                                <?= $pNum ?>
                            </a>
                        <?php endfor; ?>

                        <!-- Tombol Next -->
                        <?php if ($page < $totalPages): ?>
                            <a href="?<?= e($queryPrefix) ?>&page=<?= $page + 1 ?>#tabel-jurnal"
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
</main>

<?php include __DIR__ . '/../includes/footer.php'; ?>