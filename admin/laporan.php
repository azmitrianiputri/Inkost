<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/auth.php';

cek_akses(['admin']);
require_admin();

$bulan = (int) ($_GET['bulan'] ?? date('n'));
$tahun = (int) ($_GET['tahun'] ?? date('Y'));
if ($bulan < 1 || $bulan > 12) {
    $bulan = (int) date('n');
}
if ($tahun < 2000 || $tahun > 2100) {
    $tahun = (int) date('Y');
}

$namaBulanList = [
    1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
    5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
    9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
];
$namaBulan = $namaBulanList[$bulan] ?? 'Desember';

$akunRows = db_fetch_all(
    "SELECT a.kode_akun, a.nama_akun, a.jenis_akun, a.posisi_normal,
            COALESCE(SUM(CASE WHEN MONTH(j.tanggal_jurnal) = ? AND YEAR(j.tanggal_jurnal) = ? THEN dj.debit ELSE 0 END), 0) AS total_debit,
            COALESCE(SUM(CASE WHEN MONTH(j.tanggal_jurnal) = ? AND YEAR(j.tanggal_jurnal) = ? THEN dj.kredit ELSE 0 END), 0) AS total_kredit
     FROM akun a
     LEFT JOIN detail_jurnal dj ON dj.id_akun = a.id_akun
     LEFT JOIN jurnal j ON j.id_jurnal = dj.id_jurnal
     GROUP BY a.id_akun, a.kode_akun, a.nama_akun, a.jenis_akun, a.posisi_normal
     ORDER BY a.kode_akun ASC",
    [$bulan, $tahun, $bulan, $tahun]
);

$pendapatanRows  = [];
$bebanRows       = [];
$totalPendapatan = 0.0;
$totalBeban      = 0.0;
$neracaDebit     = 0.0;
$neracaKredit    = 0.0;

foreach ($akunRows as &$ar) {
    $d = (float) $ar['total_debit'];
    $k = (float) $ar['total_kredit'];
    $saldo = $ar['posisi_normal'] === 'debit' ? ($d - $k) : ($k - $d);
    $ar['saldo'] = $saldo;

    if ($ar['jenis_akun'] === 'pendapatan') {
        $pendapatanRows[] = $ar;
        $totalPendapatan += $saldo;
    } elseif ($ar['jenis_akun'] === 'beban') {
        $bebanRows[] = $ar;
        $totalBeban += $saldo;
    }

    if ($ar['posisi_normal'] === 'debit') {
        $neracaDebit += max(0, $saldo);
        $neracaKredit += $saldo < 0 ? abs($saldo) : 0;
    } else {
        $neracaKredit += max(0, $saldo);
        $neracaDebit += $saldo < 0 ? abs($saldo) : 0;
    }
}
unset($ar);

$labaBersih = $totalPendapatan - $totalBeban;
$piutangRow = db_fetch_one("SELECT COALESCE(SUM(nominal_tagihan - COALESCE(total_bayar, 0)), 0) AS piutang FROM tagihan WHERE status_tagihan != 'lunas'");
$saldoPiutang = (float) ($piutangRow['piutang'] ?? 0);

$pageTitle = "Laporan Keuangan";
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/sidebar.php';
include __DIR__ . '/../includes/topbar.php';
?>

<!-- MAIN CONTENT -->
<main>
    <!-- Header & Filter Periode Laporan -->
    <div class="m-5 flex flex-col gap-4 rounded-2xl border border-gray-200 bg-white p-5 sm:flex-row sm:items-center sm:justify-between dark:border-gray-800 dark:bg-white/3">
        <div>
            <h3 class="text-base font-medium text-gray-800 dark:text-white/90">Laporan Keuangan Rumah Kos</h3>
            <p class="mt-0.5 text-sm text-gray-500 dark:text-gray-400">Rekapitulasi laba rugi dan saldo akun otomatis dari jurnal umum.</p>
        </div>

        <form action="" method="GET" class="flex flex-wrap items-center gap-2.5">
            <select name="bulan"
                class="h-10 rounded-[10px] border border-gray-300 bg-white px-7 text-sm text-gray-700 outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300">
                <?php foreach ($namaBulanList as $numBln => $nmBln): ?>
                    <option value="<?= $numBln ?>" <?= $bulan === $numBln ? 'selected' : '' ?>><?= $nmBln ?></option>
                <?php endforeach; ?>
            </select>
            <select name="tahun"
                class="h-10 rounded-[10px] border border-gray-300 bg-white px-6 pr-7 text-sm text-gray-700 outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300">
                <?php for ($th = 2027; $th >= 2024; $th--): ?>
                    <option value="<?= $th ?>" <?= $tahun === $th ? 'selected' : '' ?>><?= $th ?></option>
                <?php endfor; ?>
            </select>
            <button type="submit"
                class="h-10 rounded-[10px] bg-blue-600 px-4 text-sm font-medium text-white transition hover:bg-blue-700">
                Tampilkan
            </button>
            <button type="button" onclick="window.print()"
                class="h-10 rounded-[10px] border border-gray-300 bg-white px-4 text-sm font-medium text-gray-700 transition hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-white/5">
                Cetak / PDF
            </button>
        </form>
    </div>

    <!-- Ringkasan Kinerja Keuangan (KPI) -->
    <div class="m-5 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <!-- Total Pendapatan -->
        <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/3">
            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Total Pendapatan</p>
            <h4 class="mt-2 text-2xl font-bold text-gray-800 dark:text-white/90"><?= format_rupiah($totalPendapatan) ?></h4>
            <span class="mt-2 inline-block rounded-lg bg-green-50 px-2 py-0.5 text-xs font-medium text-green-600 dark:bg-green-500/15 dark:text-green-400">
                Akun Pendapatan (4xx)
            </span>
        </div>

        <!-- Total Beban / Pengeluaran -->
        <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/3">
            <p class="text-sm font-medium text-gray-500 dark:text-blue-400">Total Beban Operasional</p>
            <h4 class="mt-2 text-2xl font-bold text-red-600 dark:text-red-400"><?= format_rupiah($totalBeban) ?></h4>
            <span class="mt-2 inline-block rounded-lg bg-red-50 px-2 py-0.5 text-xs font-medium text-red-600 dark:bg-red-500/15 dark:text-red-400">
                Akun Beban (5xx)
            </span>
        </div>

        <!-- Laba Bersih -->
        <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/3">
            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Laba Bersih Bulan Ini</p>
            <h4 class="mt-2 text-2xl font-bold text-blue-600 dark:text-blue-400"><?= format_rupiah($labaBersih) ?></h4>
            <span class="mt-2 inline-block rounded-lg bg-blue-50 px-2 py-0.5 text-xs font-medium text-blue-600 dark:bg-blue-500/15 dark:text-blue-400">
                Pendapatan - Beban
            </span>
        </div>

        <!-- Piutang Belum Tertagih -->
        <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/3">
            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Saldo Piutang Sewa</p>
            <h4 class="mt-2 text-2xl font-bold text-amber-600 dark:text-orange-400"><?= format_rupiah($saldoPiutang) ?></h4>
            <span class="mt-2 inline-block rounded-lg bg-amber-50 px-2 py-0.5 text-xs font-medium text-amber-600 dark:bg-amber-500/15 dark:text-orange-400">
                Tagihan Belum Lunas
            </span>
        </div>
    </div>

    <!-- LAPORAN LABA RUGI -->
    <div class="m-5 rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/3">
        <div class="px-6 py-5">
            <h3 class="text-base font-medium text-gray-800 dark:text-white/90">Laporan Laba Rugi</h3>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Periode <?= e($namaBulan) ?> <?= $tahun ?></p>
        </div>

        <div class="border-t border-gray-100 p-4 sm:p-6 dark:border-gray-800">
            <div class="overflow-hidden rounded-xl border border-gray-200 bg-white dark:border-white/5 dark:bg-white/3">
                <table class="min-w-full">
                    <tbody class="divide-y divide-gray-100 text-sm dark:divide-white/5">
                        <!-- Seksi Pendapatan -->
                        <tr class="bg-gray-50/70 dark:bg-white/4">
                            <td colspan="3" class="px-6 py-3 font-semibold text-gray-800 dark:text-white/90">
                                PENDAPATAN
                            </td>
                        </tr>
                        <?php foreach ($pendapatanRows as $pr): ?>
                            <tr>
                                <td class="px-6 py-3.5 font-mono text-xs text-gray-500 dark:text-gray-400"><?= e($pr['kode_akun']) ?></td>
                                <td class="px-6 py-3.5 text-gray-700 dark:text-gray-300"><?= e($pr['nama_akun']) ?></td>
                                <td class="px-6 py-3.5 text-end font-medium text-gray-800 dark:text-white/90"><?= format_rupiah($pr['saldo']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                        <tr class="bg-gray-50/40 dark:bg-white/2">
                            <td colspan="2" class="px-6 py-3 font-medium text-gray-700 dark:text-gray-300">Total Pendapatan</td>
                            <td class="px-6 py-3 text-end font-semibold text-green-600 dark:text-green-400"><?= format_rupiah($totalPendapatan) ?></td>
                        </tr>

                        <!-- Seksi Beban -->
                        <tr class="bg-gray-50/70 dark:bg-white/4">
                            <td colspan="3" class="px-6 py-3 font-semibold text-gray-800 dark:text-white/90">
                                BEBAN OPERASIONAL
                            </td>
                        </tr>
                        <?php foreach ($bebanRows as $br): ?>
                            <tr>
                                <td class="px-6 py-3.5 font-mono text-xs text-gray-500 dark:text-gray-400"><?= e($br['kode_akun']) ?></td>
                                <td class="px-6 py-3.5 text-gray-700 dark:text-gray-300"><?= e($br['nama_akun']) ?></td>
                                <td class="px-6 py-3.5 text-end font-medium text-gray-800 dark:text-white/90"><?= format_rupiah($br['saldo']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                        <tr class="bg-gray-50/40 dark:bg-white/2">
                            <td colspan="2" class="px-6 py-3 font-medium text-gray-700 dark:text-gray-300">Total Beban Operasional</td>
                            <td class="px-6 py-3 text-end font-semibold text-red-600 dark:text-red-400">(<?= format_rupiah($totalBeban) ?>)</td>
                        </tr>
                    </tbody>

                    <!-- Laba Bersih -->
                    <tfoot class="border-t-2 border-gray-200 bg-gray-50 dark:border-white/10 dark:bg-white/4">
                        <tr>
                            <td colspan="2" class="px-6 py-4 text-base font-bold text-gray-800 dark:text-blue-700">
                                LABA BERSIH
                            </td>
                            <td class="px-6 py-4 text-end text-base font-bold text-blue-600 dark:text-blue-400">
                                <?= format_rupiah($labaBersih) ?>
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>

    <!-- NERACA SALDO (RINGKASAN SALDO PER AKUN)     -->
    <div class="m-5 rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/3">
        <div class="px-6 py-5">
            <h3 class="text-base font-medium text-gray-800 dark:text-white/90">Neraca Saldo</h3>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Posisi saldo akhir setiap akun pada periode berjalan.</p>
        </div>

        <div class="border-t border-gray-100 p-4 sm:p-6 dark:border-gray-800">
            <div class="overflow-hidden rounded-xl border border-gray-200 bg-white dark:border-white/5 dark:bg-white/3">
                <div class="max-w-full overflow-x-auto">
                    <table class="min-w-full">
                        <thead class="border-b border-gray-100 dark:border-white/5">
                            <tr>
                                <th class="px-6 py-3 text-start text-xs font-medium whitespace-nowrap text-gray-500 dark:text-gray-400">
                                    Kode Akun
                                </th>
                                <th class="px-6 py-3 text-start text-xs font-medium whitespace-nowrap text-gray-500 dark:text-gray-400">
                                    Nama Akun
                                </th>
                                <th class="px-6 py-3 text-start text-xs font-medium whitespace-nowrap text-gray-500 dark:text-gray-400">
                                    Tipe Akun
                                </th>
                                <th class="px-6 py-3 text-end text-xs font-medium whitespace-nowrap text-gray-500 dark:text-gray-400">
                                    Debit
                                </th>
                                <th class="px-6 py-3 text-end text-xs font-medium whitespace-nowrap text-gray-500 dark:text-gray-400">
                                    Kredit
                                </th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 text-sm dark:divide-white/5">
                            <?php foreach ($akunRows as $ar): ?>
                                <?php
                                $s = (float) $ar['saldo'];
                                $kolDebit  = ($ar['posisi_normal'] === 'debit' && $s >= 0) ? $s : ($ar['posisi_normal'] === 'kredit' && $s < 0 ? abs($s) : 0);
                                $kolKredit = ($ar['posisi_normal'] === 'kredit' && $s >= 0) ? $s : ($ar['posisi_normal'] === 'debit' && $s < 0 ? abs($s) : 0);
                                ?>
                                <tr>
                                    <td class="px-6 py-3.5 font-mono text-xs text-gray-500 dark:text-gray-400"><?= e($ar['kode_akun']) ?></td>
                                    <td class="px-6 py-3.5 font-medium text-gray-800 dark:text-white/90"><?= e($ar['nama_akun']) ?></td>
                                    <td class="px-6 py-3.5 capitalize text-gray-500 dark:text-gray-400"><?= e($ar['jenis_akun']) ?></td>
                                    <td class="px-6 py-3.5 text-end font-medium <?= $kolDebit > 0 ? 'text-gray-800 dark:text-white/90' : 'text-gray-400' ?>">
                                        <?= $kolDebit > 0 ? format_rupiah($kolDebit) : '-' ?>
                                    </td>
                                    <td class="px-6 py-3.5 text-end font-medium <?= $kolKredit > 0 ? 'text-gray-800 dark:text-white/90' : 'text-gray-400' ?>">
                                        <?= $kolKredit > 0 ? format_rupiah($kolKredit) : '-' ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot class="border-t-2 border-gray-200 bg-gray-50 dark:border-white/10 dark:bg-white/4">
                            <tr>
                                <td colspan="3" class="px-6 py-4 text-end text-sm font-semibold text-gray-700 dark:text-blue-700">
                                    TOTAL NERACA SALDO
                                </td>
                                <td class="px-6 py-4 text-end text-sm font-bold text-blue-600 dark:text-blue-400">
                                    <?= format_rupiah($neracaDebit) ?>
                                </td>
                                <td class="px-6 py-4 text-end text-sm font-bold text-blue-600 dark:text-blue-400">
                                    <?= format_rupiah($neracaKredit) ?>
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
</main>

<?php include __DIR__ . '/../includes/footer.php'; ?>