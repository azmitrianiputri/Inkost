<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/auth.php';

cek_akses(['penyewa']);

$userId    = (int) ($_SESSION['user_id'] ?? 0);
$idPenyewa = (int) ($_SESSION['id_penyewa'] ?? 0);

// Nilai awal (aman kalau belum ada data)
$nama_penyewa   = $_SESSION['nama'] ?? 'Penyewa';
$nomor_kamar    = 'Belum Ditetapkan';
$info_kamar     = 'Belum ada sewa aktif';
$jatuh_tempo    = '-';
$sisa_tagihan   = 0;
$status_tagihan = 'lunas'; // 'belum_lunas' | 'cicil' | 'lunas'
$total_terbayar = 0;
$status_sewa    = '-';
$riwayat_terakhir = [];

// 1. Ambil data penyewa
if ($idPenyewa > 0) {
    $p = db_fetch_one("SELECT id_penyewa, nama FROM penyewa WHERE id_penyewa = ? LIMIT 1", [$idPenyewa]);
} else {
    $p = db_fetch_one("SELECT id_penyewa, nama FROM penyewa WHERE id_user = ? LIMIT 1", [$userId]);
}

if ($p) {
    $idPenyewa    = (int) $p['id_penyewa'];
    $nama_penyewa = $p['nama'] ?: $nama_penyewa;
}

// 2. Ambil sewa aktif & kamar
if ($idPenyewa > 0) {
    $sewa = db_fetch_one("
        SELECT s.id_sewa, s.status_sewa, s.durasi_sewa, k.no_kamar
        FROM sewa s
        JOIN kamar k ON k.id_kamar = s.id_kamar
        WHERE s.id_penyewa = ?
        ORDER BY s.id_sewa DESC
        LIMIT 1
    ", [$idPenyewa]);

    if ($sewa) {
        $idSewa      = (int) $sewa['id_sewa'];
        $nomor_kamar = 'Kamar ' . $sewa['no_kamar'];
        $status_sewa = ucfirst($sewa['status_sewa'] ?? 'aktif');
        $info_kamar  = 'Durasi sewa: ' . (int) ($sewa['durasi_sewa'] ?? 0) . ' bulan';

        // 3. Ambil tagihan terbaru berdasarkan id_sewa
        $tagihan = db_fetch_one("
            SELECT nominal_tagihan, total_bayar, jatuh_tempo, status_tagihan
            FROM tagihan
            WHERE id_sewa = ?
            ORDER BY id_tagihan DESC
            LIMIT 1
        ", [$idSewa]);

        if ($tagihan) {
            $nominal        = (float) ($tagihan['nominal_tagihan'] ?? 0);
            $sudahBayar     = (float) ($tagihan['total_bayar'] ?? 0);
            $sisa_tagihan   = max(0, $nominal - $sudahBayar);
            $status_tagihan = $tagihan['status_tagihan'] ?? 'belum_lunas';

            if (!empty($tagihan['jatuh_tempo'])) {
                $jatuh_tempo = date('d M Y', strtotime($tagihan['jatuh_tempo']));
            }
        }

        // 4. Total terbayar dari tabel pembayaran untuk sewa penyewa ini
        $stmtTotal = db()->prepare("
            SELECT COALESCE(SUM(pb.jumlah_bayar), 0)
            FROM pembayaran pb
            JOIN tagihan t ON t.id_tagihan = pb.id_tagihan
            WHERE t.id_sewa = ?
        ");
        $stmtTotal->execute([$idSewa]);
        $total_terbayar = (float) $stmtTotal->fetchColumn();

        // 5. 3 riwayat pembayaran terakhir
        $stmtRiwayat = db()->prepare("
            SELECT t.keterangan_tagihan, pb.tanggal_bayar, pb.jumlah_bayar, pb.metode_bayar
            FROM pembayaran pb
            JOIN tagihan t ON t.id_tagihan = pb.id_tagihan
            WHERE t.id_sewa = ?
            ORDER BY pb.id_pembayaran DESC
            LIMIT 3
        ");
        $stmtRiwayat->execute([$idSewa]);
        foreach ($stmtRiwayat->fetchAll() as $row) {
            $riwayat_terakhir[] = [
                'periode' => $row['keterangan_tagihan'] ?: 'Pembayaran Sewa',
                'tanggal' => !empty($row['tanggal_bayar']) ? date('d M Y', strtotime($row['tanggal_bayar'])) : '-',
                'nominal' => (float) ($row['jumlah_bayar'] ?? 0),
                'status'  => strtoupper($row['metode_bayar'] ?? 'LUNAS'),
            ];
        }
    }
}

$pageTitle = "Dashboard";
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/sidebar.php';
include __DIR__ . '/../includes/topbar.php';
?>

<div class="space-y-6 p-4 sm:p-6">
    <!-- Header -->
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-gray-900 dark:text-white">
                Dashboard Penyewa
            </h1>
            <p class="text-sm text-gray-500 dark:text-gray-400">
                Selamat datang kembali, <span class="font-medium text-gray-800 dark:text-gray-200"><?= htmlspecialchars($nama_penyewa) ?></span>.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5">
            <a href="/user/kamar.php"
               class="inline-flex items-center gap-2 rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-200 dark:hover:bg-gray-800">
                <span>Kamar & Fasilitas</span>
            </a>
            <a href="/user/tagihan.php"
               class="inline-flex items-center gap-2 rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">
                <span>Tagihan & Bayar</span>
            </a>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <!-- Sisa Tagihan Aktif -->
        <div class="rounded-xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-gray-900">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold uppercase tracking-wider text-gray-400">Sisa Tagihan</span>
                <?php if ($status_tagihan === 'lunas'): ?>
                    <span class="rounded-full bg-emerald-100 px-2.5 py-0.5 text-xs font-medium text-emerald-700 dark:bg-emerald-500/15 dark:text-emerald-400">
                        Lunas
                    </span>
                <?php elseif ($status_tagihan === 'cicil'): ?>
                    <span class="rounded-full bg-amber-100 px-2.5 py-0.5 text-xs font-medium text-amber-700 dark:bg-amber-500/15 dark:text-amber-400">
                        Cicil
                    </span>
                <?php else: ?>
                    <span class="rounded-full bg-rose-100 px-2.5 py-0.5 text-xs font-medium text-rose-700 dark:bg-rose-500/15 dark:text-rose-400">
                        Belum Lunas
                    </span>
                <?php endif; ?>
            </div>
            <p class="mt-3 text-2xl font-bold text-gray-900 dark:text-white">
                Rp <?= number_format($sisa_tagihan, 0, ',', '.') ?>
            </p>
            <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                Jatuh tempo: <span class="font-medium text-gray-700 dark:text-gray-300"><?= htmlspecialchars($jatuh_tempo) ?></span>
            </p>
        </div>

        <!-- Kamar Ditempati -->
        <div class="rounded-xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-gray-900">
            <span class="text-xs font-semibold uppercase tracking-wider text-gray-400">Kamar Saya</span>
            <p class="mt-3 text-xl font-bold text-gray-900 dark:text-white">
                <?= htmlspecialchars($nomor_kamar) ?>
            </p>
            <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                <?= htmlspecialchars($info_kamar) ?>
            </p>
        </div>

        <!-- Total Pembayaran -->
        <div class="rounded-xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-gray-900">
            <span class="text-xs font-semibold uppercase tracking-wider text-gray-400">Total Terbayar</span>
            <p class="mt-3 text-2xl font-bold text-gray-900 dark:text-white">
                Rp <?= number_format($total_terbayar, 0, ',', '.') ?>
            </p>
            <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                Akumulasi pembayaran tercatat
            </p>
        </div>

        <!-- Status Sewa -->
        <div class="rounded-xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-gray-900">
            <span class="text-xs font-semibold uppercase tracking-wider text-gray-400">Status Sewa</span>
            <p class="mt-3 text-2xl font-bold text-gray-900 dark:text-white">
                <?= htmlspecialchars($status_sewa) ?>
            </p>
            <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                <a href="/user/profil.php" class="text-blue-600 hover:underline dark:text-blue-400">Lihat profil saya &rarr;</a>
            </p>
        </div>
    </div>

    <!-- Konten Utama: Riwayat Tagihan & Info Singkat -->
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        <!-- Tabel Riwayat Pembayaran Terbaru -->
        <div class="rounded-xl border border-gray-200 bg-white p-5 lg:col-span-2 dark:border-gray-800 dark:bg-gray-900">
            <div class="mb-4 flex items-center justify-between">
                <h2 class="text-base font-semibold text-gray-900 dark:text-white">Riwayat Pembayaran Terakhir</h2>
                <a href="/user/tagihan.php" class="text-xs font-medium text-blue-600 hover:underline dark:text-blue-400">
                    Lihat tagihan
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-gray-200 text-xs uppercase text-gray-400 dark:border-gray-800">
                        <tr>
                            <th class="pb-3 font-semibold">Keterangan</th>
                            <th class="pb-3 font-semibold">Tanggal Bayar</th>
                            <th class="pb-3 font-semibold">Nominal</th>
                            <th class="pb-3 font-semibold">Metode</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                        <?php if (empty($riwayat_terakhir)): ?>
                            <tr>
                                <td colspan="4" class="py-6 text-center text-gray-500 dark:text-gray-400">
                                    Belum ada riwayat pembayaran.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($riwayat_terakhir as $row): ?>
                                <tr>
                                    <td class="py-3 font-medium text-gray-900 dark:text-gray-100"><?= htmlspecialchars($row['periode']) ?></td>
                                    <td class="py-3 text-gray-500 dark:text-gray-400"><?= htmlspecialchars($row['tanggal']) ?></td>
                                    <td class="py-3 font-medium text-gray-900 dark:text-gray-100">
                                        Rp <?= number_format($row['nominal'], 0, ',', '.') ?>
                                    </td>
                                    <td class="py-3">
                                        <span class="rounded-full bg-emerald-100 px-2.5 py-0.5 text-xs font-medium text-emerald-700 dark:bg-emerald-500/15 dark:text-emerald-400">
                                            <?= htmlspecialchars($row['status']) ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Panel Info / Pengingat -->
        <div class="rounded-xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-gray-900">
            <h2 class="text-base font-semibold text-gray-900 dark:text-white">Informasi Kost</h2>
            <div class="mt-4 space-y-3 text-sm text-gray-600 dark:text-gray-300">
                <div class="rounded-lg bg-blue-50 p-3.5 text-blue-900 dark:bg-blue-500/10 dark:text-blue-200">
                    <p class="font-semibold">Pengingat Pembayaran</p>
                    <p class="mt-1 text-xs leading-relaxed">
                        Pembayaran sewa rutin dilakukan sebelum tanggal jatuh tempo agar tidak terkena denda keterlambatan.
                    </p>
                </div>
                <ul class="space-y-2 text-xs text-gray-500 dark:text-gray-400">
                    <li>&bull; Jam tenang malam hari: 22.00 &ndash; 05.00 WIB</li>
                    <li>&bull; Tamu menginap wajib melapor ke pengurus/admin</li>
                    <li>&bull; Matikan AC &amp; lampu saat meninggalkan kamar</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<?php
if (file_exists(__DIR__ . '/../includes/footer.php')) {
    include __DIR__ . '/../includes/footer.php';
}
?>