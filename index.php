<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/auth.php';

cek_akses(['admin']);

$role = current_role();

if ($role === 'penyewa') {
    $idPenyewa = (int) ($_SESSION['id_penyewa'] ?? 0);
    $penyewaInfo = db_fetch_one('SELECT * FROM penyewa WHERE id_penyewa = ? LIMIT 1', [$idPenyewa]);

    $sewaAktif = db_fetch_one(
        "SELECT s.*, k.no_kamar, k.harga_perbulan, k.harga_pertahun, k.id_lantai, l.no_lantai, l.keterangan AS ket_lantai
         FROM sewa s
         INNER JOIN kamar k ON k.id_kamar = s.id_kamar
         LEFT JOIN lantai l ON l.id_lantai = k.id_lantai
         WHERE s.id_penyewa = ?
         ORDER BY (s.status_sewa = 'aktif') DESC, s.id_sewa DESC
         LIMIT 1",
        [$idPenyewa]
    );

    $fasilitasKamar = [];
    $fasilitasLantai = [];
    if ($sewaAktif) {
        $fasilitasKamar = db_fetch_all(
            'SELECT f.nama_fasilitas, dfk.jumlah_fasilitas
             FROM detail_fasilitas_kamar dfk
             INNER JOIN fasilitas f ON f.id_fasilitas = dfk.id_fasilitas
             WHERE dfk.id_kamar = ?',
            [(int) $sewaAktif['id_kamar']]
        );
        $fasilitasLantai = db_fetch_all(
            'SELECT f.nama_fasilitas, dfl.jumlah_fasilitas
             FROM detail_fasilitas_lantai dfl
             INNER JOIN fasilitas f ON f.id_fasilitas = dfl.id_fasilitas
             WHERE dfl.id_lantai = ?',
            [(int) $sewaAktif['id_lantai']]
        );
    }

    $tagihanSaya = db_fetch_all(
        'SELECT t.*, k.no_kamar
         FROM tagihan t
         INNER JOIN sewa s ON s.id_sewa = t.id_sewa
         LEFT JOIN kamar k ON k.id_kamar = s.id_kamar
         WHERE s.id_penyewa = ?
         ORDER BY (t.status_tagihan != \'lunas\') DESC, t.jatuh_tempo ASC, t.id_tagihan DESC
         LIMIT 6',
        [$idPenyewa]
    );

    $pembayaranSaya = db_fetch_all(
        'SELECT pb.*, t.keterangan_tagihan, a.nama AS nama_admin
         FROM pembayaran pb
         INNER JOIN tagihan t ON t.id_tagihan = pb.id_tagihan
         INNER JOIN sewa s ON s.id_sewa = t.id_sewa
         LEFT JOIN admin a ON a.id_admin = pb.id_admin
         WHERE s.id_penyewa = ?
         ORDER BY pb.tanggal_bayar DESC, pb.id_pembayaran DESC
         LIMIT 5',
        [$idPenyewa]
    );

    $totalSisaTagihan  = 0.0;
    $jmlTagihanAktif   = 0;
    $totalSudahDibayar = 0.0;
    $jmlMenungguVerif  = 0;

    foreach ($tagihanSaya as $tg) {
        if ($tg['status_tagihan'] !== 'lunas') {
            $jmlTagihanAktif++;
            $totalSisaTagihan += max(0, (float) $tg['nominal_tagihan'] - (float) ($tg['total_bayar'] ?? 0));
        }
    }
    foreach ($pembayaranSaya as $pb) {
        if ($pb['id_admin'] === null) {
            $jmlMenungguVerif++;
        } else {
            $totalSudahDibayar += (float) $pb['jumlah_bayar'];
        }
    }

    $pageTitle = "Dashboard Penyewa";
    include __DIR__ . '/includes/header.php';
    include __DIR__ . '/includes/sidebar.php';
    include __DIR__ . '/includes/topbar.php';
?>

    <!-- MAIN CONTENT PENYEWA -->
    <main id="main-content" class="flex-1">
        <!-- Banner Sambutan Penyewa -->
        <div class="m-5 flex flex-col gap-4 rounded-2xl border border-gray-200 bg-white p-5 lg:flex-row lg:items-center lg:justify-between dark:border-gray-800 dark:bg-white/3">
            <div>
                <div class="flex flex-wrap items-center gap-2.5">
                    <h2 class="text-lg font-semibold text-gray-800 dark:text-white/90">
                        Halo, <?= e($penyewaInfo['nama'] ?? ($_SESSION['nama'] ?? 'Penyewa')) ?>
                    </h2>
                    <?php if ($sewaAktif): ?>
                        <span class="inline-flex items-center rounded-lg bg-green-50 px-2.5 py-0.5 text-xs font-medium text-green-600 dark:bg-green-500/15 dark:text-green-400">
                            Kamar <?= e($sewaAktif['no_kamar']) ?> • <?= e(ucfirst($sewaAktif['status_sewa'])) ?>
                        </span>
                    <?php else: ?>
                        <span class="inline-flex items-center rounded-lg bg-amber-50 px-2.5 py-0.5 text-xs font-medium text-amber-600 dark:bg-amber-500/15 dark:text-orange-400">
                            Belum Ada Kontrak Aktif
                        </span>
                    <?php endif; ?>
                </div>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                    Pantau informasi kamar, masa sewa, tagihan bulanan, dan status verifikasi pembayaran Anda.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                <a href="user/kamar.php"
                    class="inline-flex items-center gap-1.5 rounded-[10px] border border-gray-300 bg-white px-3.5 py-2 text-sm font-medium text-gray-700 transition hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-white/5">
                    <span>Detail Kamar</span>
                </a>
                <a href="user/tagihan.php"
                    class="inline-flex items-center gap-1.5 rounded-[10px] bg-blue-600 px-4 py-2 text-sm font-medium text-white transition hover:bg-blue-700">
                    <span>Tagihan & Bayar</span>
                </a>
            </div>
        </div>

        <!-- 4 Kartu Ringkasan Penyewa -->
        <div class="m-5 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/3">
                <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Kamar Dihuni</p>
                <h3 class="mt-2 text-2xl font-bold text-gray-800 dark:text-white/90">
                    <?= $sewaAktif ? 'Kamar ' . e($sewaAktif['no_kamar']) : '-' ?>
                </h3>
                <div class="mt-4 flex items-center justify-between text-xs">
                    <span class="text-gray-500 dark:text-gray-400"><?= e($sewaAktif['no_lantai'] ?? 'Belum ada lantai') ?></span>
                    <span class="rounded-lg bg-blue-50 px-2 py-0.5 font-medium text-blue-600 dark:bg-blue-500/15 dark:text-blue-400">
                        <?= $sewaAktif ? format_rupiah($sewaAktif['harga_sewa']) . '/bln' : '-' ?>
                    </span>
                </div>
            </div>

            <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/3">
                <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Masa Sewa</p>
                <h3 class="mt-2 text-2xl font-bold text-gray-800 dark:text-white/90">
                    <?= $sewaAktif ? (int) $sewaAktif['durasi_sewa'] . ' Bulan' : '-' ?>
                </h3>
                <div class="mt-4 flex items-center justify-between text-xs text-gray-500 dark:text-gray-400">
                    <span><?= $sewaAktif ? format_tanggal_id($sewaAktif['tanggal_masuk']) : '-' ?></span>
                    <span>s/d <?= $sewaAktif ? format_tanggal_id($sewaAktif['tanggal_keluar']) : '-' ?></span>
                </div>
            </div>

            <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/3">
                <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Sisa Tagihan Aktif</p>
                <h3 class="mt-2 text-2xl font-bold <?= $totalSisaTagihan > 0 ? 'text-amber-600 dark:text-orange-400' : 'text-green-600 dark:text-green-400' ?>">
                    <?= format_rupiah($totalSisaTagihan) ?>
                </h3>
                <div class="mt-4 flex items-center justify-between text-xs">
                    <span class="text-gray-500 dark:text-gray-400"><?= $jmlTagihanAktif ?> tagihan belum lunas</span>
                    <span class="rounded-lg <?= $totalSisaTagihan > 0 ? 'bg-amber-50 text-amber-600 dark:bg-amber-500/15 dark:text-orange-400' : 'bg-green-50 text-green-600 dark:bg-green-500/15 dark:text-green-400' ?> px-2 py-0.5 font-medium">
                        <?= $totalSisaTagihan > 0 ? 'Perlu Bayar' : 'Lunas' ?>
                    </span>
                </div>
            </div>

            <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/3">
                <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Pembayaran Terverifikasi</p>
                <h3 class="mt-2 text-2xl font-bold text-blue-600 dark:text-blue-400"><?= format_rupiah($totalSudahDibayar) ?></h3>
                <div class="mt-4 flex items-center justify-between text-xs">
                    <span class="text-gray-500 dark:text-gray-400">Total tercatat valid</span>
                    <span class="rounded-lg bg-amber-50 px-2 py-0.5 font-medium text-amber-600 dark:bg-amber-500/15 dark:text-orange-400">
                        <?= $jmlMenungguVerif ?> Menunggu Cek
                    </span>
                </div>
            </div>
        </div>

        <!-- Tabel Tagihan Saya & Fasilitas -->
        <div class="m-5 grid grid-cols-1 gap-5 lg:grid-cols-12">
            <!-- Tagihan Saya (7 Kolom) -->
            <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/3 lg:col-span-7">
                <div class="flex items-center justify-between px-6 py-5">
                    <div>
                        <h3 class="text-base font-medium text-gray-800 dark:text-white/90">Tagihan Saya</h3>
                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Daftar tagihan sewa kamar dan status pelunasannya.</p>
                    </div>
                    <a href="user/tagihan.php" class="text-xs font-medium text-blue-600 hover:text-blue-700 dark:text-blue-400">
                        Lihat Semua
                    </a>
                </div>

                <div class="border-t border-gray-100 p-4 sm:p-6 dark:border-gray-800">
                    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white dark:border-white/5 dark:bg-white/3">
                        <div class="max-w-full overflow-x-auto">
                            <table class="min-w-full">
                                <thead class="border-b border-gray-100 dark:border-white/5">
                                    <tr>
                                        <th class="px-5 py-3 text-start text-xs font-medium whitespace-nowrap text-gray-500 dark:text-gray-400">Keterangan</th>
                                        <th class="px-5 py-3 text-start text-xs font-medium whitespace-nowrap text-gray-500 dark:text-gray-400">Nominal</th>
                                        <th class="px-5 py-3 text-start text-xs font-medium whitespace-nowrap text-gray-500 dark:text-gray-400">Jatuh Tempo</th>
                                        <th class="px-5 py-3 text-start text-xs font-medium whitespace-nowrap text-gray-500 dark:text-gray-400">Status</th>
                                        <th class="px-5 py-3 text-end text-xs font-medium whitespace-nowrap text-gray-500 dark:text-gray-400">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100 dark:divide-white/5">
                                    <?php if (!empty($tagihanSaya)): ?>
                                        <?php foreach ($tagihanSaya as $tg): ?>
                                            <?php
                                            $isLunas = ($tg['status_tagihan'] === 'lunas');
                                            $isOverdue = (!$isLunas && strtotime($tg['jatuh_tempo']) < strtotime(date('Y-m-d')));
                                            if ($isLunas) {
                                                $bText = 'Lunas';
                                                $bCls  = 'bg-green-50 text-green-600 dark:bg-green-500/15 dark:text-green-400';
                                            } elseif ($isOverdue) {
                                                $bText = 'Jatuh Tempo';
                                                $bCls  = 'bg-red-50 text-red-600 dark:bg-red-500/15 dark:text-red-400';
                                            } elseif ($tg['status_tagihan'] === 'cicil') {
                                                $bText = 'Cicil';
                                                $bCls  = 'bg-blue-50 text-blue-600 dark:bg-blue-500/15 dark:text-blue-400';
                                            } else {
                                                $bText = 'Belum Lunas';
                                                $bCls  = 'bg-amber-50 text-amber-600 dark:bg-amber-500/15 dark:text-orange-400';
                                            }
                                            ?>
                                            <tr class="transition hover:bg-gray-50/50 dark:hover:bg-white/2">
                                                <td class="px-5 py-3.5 text-sm">
                                                    <div class="font-medium text-gray-800 dark:text-white/90"><?= e($tg['keterangan_tagihan']) ?></div>
                                                    <div class="text-xs text-gray-500 dark:text-gray-400">Terbayar: <?= format_rupiah($tg['total_bayar'] ?? 0) ?></div>
                                                </td>
                                                <td class="px-5 py-3.5 text-sm font-medium whitespace-nowrap text-gray-800 dark:text-white/90">
                                                    <?= format_rupiah($tg['nominal_tagihan']) ?>
                                                </td>
                                                <td class="px-5 py-3.5 text-sm whitespace-nowrap <?= $isOverdue ? 'text-red-600 dark:text-red-400' : 'text-gray-500 dark:text-gray-400' ?>">
                                                    <?= format_tanggal_id($tg['jatuh_tempo']) ?>
                                                </td>
                                                <td class="px-5 py-3.5 text-sm whitespace-nowrap">
                                                    <span class="inline-flex items-center rounded-lg px-2 py-0.5 text-xs font-medium <?= $bCls ?>">
                                                        <?= $bText ?>
                                                    </span>
                                                </td>
                                                <td class="px-5 py-3.5 text-end text-sm whitespace-nowrap">
                                                    <?php if (!$isLunas): ?>
                                                        <a href="user/tagihan.php?id_tagihan=<?= (int) $tg['id_tagihan'] ?>"
                                                            class="rounded-lg bg-blue-600 px-3 py-1 text-xs font-medium text-white hover:bg-blue-700">
                                                            Bayar
                                                        </a>
                                                    <?php else: ?>
                                                        <span class="text-xs text-gray-400">Selesai</span>
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="5" class="px-5 py-6 text-center text-sm text-gray-500 dark:text-gray-400">
                                                Belum ada tagihan untuk akun Anda.
                                            </td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Fasilitas & Riwayat Pembayaran (5 Kolom) -->
            <div class="space-y-5 lg:col-span-5">
                <!-- Fasilitas Kamar & Lantai -->
                <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/3">
                    <div class="flex items-center justify-between px-6 py-5">
                        <div>
                            <h3 class="text-base font-medium text-gray-800 dark:text-white/90">Fasilitas Kamar Anda</h3>
                            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Fasilitas kamar dan area lantai yang tersedia.</p>
                        </div>
                        <a href="user/kamar.php" class="text-xs font-medium text-blue-600 hover:text-blue-700 dark:text-blue-400">Detail</a>
                    </div>
                    <div class="border-t border-gray-100 p-4 sm:p-6 dark:border-gray-800">
                        <div class="flex flex-wrap gap-2">
                            <?php if (!empty($fasilitasKamar)): ?>
                                <?php foreach ($fasilitasKamar as $fk): ?>
                                    <span class="rounded-lg bg-blue-50 px-2.5 py-1 text-xs font-medium text-blue-600 dark:bg-blue-500/15 dark:text-blue-400">
                                        <?= e($fk['nama_fasilitas']) ?> (<?= (int) $fk['jumlah_fasilitas'] ?>)
                                    </span>
                                <?php endforeach; ?>
                            <?php endif; ?>
                            <?php if (!empty($fasilitasLantai)): ?>
                                <?php foreach ($fasilitasLantai as $fl): ?>
                                    <span class="rounded-lg bg-purple-50 px-2.5 py-1 text-xs font-medium text-purple-600 dark:bg-purple-500/15 dark:text-purple-400">
                                        <?= e($fl['nama_fasilitas']) ?> • Umum (<?= (int) $fl['jumlah_fasilitas'] ?>)
                                    </span>
                                <?php endforeach; ?>
                            <?php endif; ?>
                            <?php if (empty($fasilitasKamar) && empty($fasilitasLantai)): ?>
                                <p class="text-sm text-gray-500 dark:text-gray-400">Belum ada data fasilitas tercatat.</p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Riwayat Pembayaran Terakhir -->
                <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/3">
                    <div class="px-6 py-5">
                        <h3 class="text-base font-medium text-gray-800 dark:text-white/90">Riwayat Pembayaran Terbaru</h3>
                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Status konfirmasi pembayaran Anda.</p>
                    </div>
                    <div class="border-t border-gray-100 p-4 sm:p-6 dark:border-gray-800">
                        <div class="space-y-3">
                            <?php if (!empty($pembayaranSaya)): ?>
                                <?php foreach ($pembayaranSaya as $pb): ?>
                                    <?php $verif = ($pb['id_admin'] !== null); ?>
                                    <div class="flex items-center justify-between gap-3 rounded-xl border border-gray-100 bg-gray-50/60 p-3 dark:border-gray-800 dark:bg-white/2">
                                        <div class="min-w-0">
                                            <p class="truncate text-sm font-medium text-gray-800 dark:text-white/90"><?= e($pb['keterangan_tagihan']) ?></p>
                                            <p class="text-xs text-gray-500 dark:text-gray-400">
                                                <?= strtoupper(e($pb['metode_bayar'])) ?> • <?= format_tanggal_id($pb['tanggal_bayar']) ?>
                                            </p>
                                        </div>
                                        <div class="text-end shrink-0">
                                            <p class="text-xs font-semibold text-gray-800 dark:text-white/90"><?= format_rupiah($pb['jumlah_bayar']) ?></p>
                                            <span class="inline-block rounded-md px-2 py-0.5 text-[11px] font-medium <?= $verif ? 'bg-green-50 text-green-600 dark:bg-green-500/15 dark:text-green-400' : 'bg-amber-50 text-amber-600 dark:bg-amber-500/15 dark:text-orange-400' ?>">
                                                <?= $verif ? 'Terverifikasi' : 'Menunggu Cek' ?>
                                            </span>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <p class="py-3 text-center text-sm text-gray-500 dark:text-gray-400">Belum ada riwayat pembayaran.</p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

<?php
    include __DIR__ . '/includes/footer.php';
} else {
    // 1. Statistik Kamar & Okupansi (Admin)
    $kamarList = db_fetch_all(
        'SELECT k.id_kamar, k.no_kamar, k.status, k.harga_perbulan, l.no_lantai, l.keterangan AS ket_lantai
     FROM kamar k
     LEFT JOIN lantai l ON l.id_lantai = k.id_lantai
     ORDER BY k.no_kamar ASC'
    );

    $totalKamar    = count($kamarList);
    $kamarTerisi   = 0;
    $kamarTersedia = 0;
    $kamarPerbaikan = 0;
    $perLantai     = [];

    foreach ($kamarList as $km) {
        if ($km['status'] === 'terisi') {
            $kamarTerisi++;
        } elseif ($km['status'] === 'tersedia') {
            $kamarTersedia++;
        } else {
            $kamarPerbaikan++;
        }
        $lantaiKey = $km['no_lantai'] ?? 'Lainnya';
        if (!isset($perLantai[$lantaiKey])) {
            $perLantai[$lantaiKey] = [
                'no_lantai'  => $lantaiKey,
                'keterangan' => $km['ket_lantai'] ?? '',
                'total'      => 0,
                'terisi'     => 0,
            ];
        }
        $perLantai[$lantaiKey]['total']++;
        if ($km['status'] === 'terisi') {
            $perLantai[$lantaiKey]['terisi']++;
        }
    }

    $okupansiPct = $totalKamar > 0 ? (int) round(($kamarTerisi / $totalKamar) * 100) : 0;
    $ringCircumference = 238.76;
    $ringFill = round(($okupansiPct / 100) * $ringCircumference, 2);

    // Penyewa aktif
    $penyewaAktifRow = db_fetch_one("SELECT COUNT(*) AS cnt FROM sewa WHERE status_sewa = 'aktif'");
    $totalPenyewaAktif = (int) ($penyewaAktifRow['cnt'] ?? 0);

    // 2. Keuangan Bulan Berjalan (dari jurnal + detail_jurnal + akun)
    $bulanIni = (int) date('n');
    $tahunIni = (int) date('Y');
    $namaBulanList = [
        1 => 'Januari',
        2 => 'Februari',
        3 => 'Maret',
        4 => 'April',
        5 => 'Mei',
        6 => 'Juni',
        7 => 'Juli',
        8 => 'Agustus',
        9 => 'September',
        10 => 'Oktober',
        11 => 'November',
        12 => 'Desember',
    ];
    $labelPeriode = ($namaBulanList[$bulanIni] ?? 'Desember') . ' ' . $tahunIni;

    $keuanganBulanIni = db_fetch_one(
        "SELECT
        COALESCE(SUM(CASE WHEN a.jenis_akun = 'pendapatan' THEN (dj.kredit - dj.debit) ELSE 0 END), 0) AS pendapatan,
        COALESCE(SUM(CASE WHEN a.jenis_akun = 'beban' THEN (dj.debit - dj.kredit) ELSE 0 END), 0) AS beban
     FROM detail_jurnal dj
     INNER JOIN jurnal j ON j.id_jurnal = dj.id_jurnal
     INNER JOIN akun a ON a.id_akun = dj.id_akun
     WHERE MONTH(j.tanggal_jurnal) = ? AND YEAR(j.tanggal_jurnal) = ?",
        [$bulanIni, $tahunIni]
    );
    $pendapatanBulanIni = (float) ($keuanganBulanIni['pendapatan'] ?? 0);
    $bebanBulanIni      = (float) ($keuanganBulanIni['beban'] ?? 0);
    $labaBersihBulanIni = $pendapatanBulanIni - $bebanBulanIni;
    $marginPct          = $pendapatanBulanIni > 0 ? round(($labaBersihBulanIni / $pendapatanBulanIni) * 100, 1) : 0;

    // 3. Tagihan & Pembayaran Pending
    $piutangSummary = db_fetch_one(
        "SELECT
        COALESCE(SUM(CASE WHEN status_tagihan != 'lunas' THEN (nominal_tagihan - COALESCE(total_bayar, 0)) ELSE 0 END), 0) AS total_piutang,
        SUM(CASE WHEN status_tagihan != 'lunas' THEN 1 ELSE 0 END) AS jml_belum_lunas,
        SUM(CASE WHEN status_tagihan != 'lunas' AND jatuh_tempo < CURDATE() THEN 1 ELSE 0 END) AS jml_jatuh_tempo
     FROM tagihan"
    );
    $totalPiutang    = (float) ($piutangSummary['total_piutang'] ?? 0);
    $jmlBelumLunas   = (int) ($piutangSummary['jml_belum_lunas'] ?? 0);
    $jmlJatuhTempo   = (int) ($piutangSummary['jml_jatuh_tempo'] ?? 0);

    $pendingVerifRow = db_fetch_one("SELECT COUNT(*) AS cnt FROM pembayaran WHERE id_admin IS NULL");
    $jmlPendingVerif = (int) ($pendingVerifRow['cnt'] ?? 0);

    // 4. Data Grafik Arus Kas 12 Bulan (Tahun berjalan)
    $chartRows = db_fetch_all(
        "SELECT MONTH(j.tanggal_jurnal) AS bln,
            COALESCE(SUM(CASE WHEN a.jenis_akun = 'pendapatan' THEN (dj.kredit - dj.debit) ELSE 0 END), 0) AS income,
            COALESCE(SUM(CASE WHEN a.jenis_akun = 'beban' THEN (dj.debit - dj.kredit) ELSE 0 END), 0) AS expense
     FROM detail_jurnal dj
     INNER JOIN jurnal j ON j.id_jurnal = dj.id_jurnal
     INNER JOIN akun a ON a.id_akun = dj.id_akun
     WHERE YEAR(j.tanggal_jurnal) = ?
     GROUP BY MONTH(j.tanggal_jurnal)",
        [$tahunIni]
    );
    $byMonth = [];
    foreach ($chartRows as $cr) {
        $byMonth[(int) $cr['bln']] = [
            'income'  => (float) $cr['income'],
            'expense' => (float) $cr['expense'],
        ];
    }
    $shortBulan = [1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr', 5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Agu', 9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des'];
    $series12m = [];
    for ($m = 1; $m <= 12; $m++) {
        $series12m[] = [
            'label'   => $shortBulan[$m],
            'full'    => $shortBulan[$m] . ' ' . $tahunIni,
            'income'  => $byMonth[$m]['income'] ?? 0,
            'expense' => $byMonth[$m]['expense'] ?? 0,
        ];
    }
    $series6m = array_slice($series12m, max(0, $bulanIni - 6), 6);
    if (count($series6m) < 6) {
        $series6m = array_slice($series12m, 6, 6);
    }

    // 5. Tagihan Terbaru (untuk tabel dashboard)
    $tagihanTerbaru = db_fetch_all(
        "SELECT t.id_tagihan, t.nominal_tagihan, t.total_bayar, t.jatuh_tempo, t.keterangan_tagihan, t.status_tagihan,
            p.nama AS nama_penyewa, k.no_kamar
     FROM tagihan t
     LEFT JOIN sewa s ON s.id_sewa = t.id_sewa
     LEFT JOIN penyewa p ON p.id_penyewa = s.id_penyewa
     LEFT JOIN kamar k ON k.id_kamar = s.id_kamar
     ORDER BY (t.status_tagihan != 'lunas') DESC, t.jatuh_tempo ASC, t.id_tagihan DESC
     LIMIT 6"
    );

    // 6. Aktivitas Pembayaran & Pengeluaran Terbaru
    $aktivitasList = db_fetch_all(
        "(SELECT 'bayar' AS tipe, pb.tanggal_bayar AS tgl, pb.jumlah_bayar AS nominal,
             CONCAT(COALESCE(p.nama, 'Penyewa'), ' • ', COALESCE(k.no_kamar, '-')) AS subjudul,
             CONCAT('Pembayaran ', UPPER(pb.metode_bayar)) AS judul,
             CASE WHEN pb.id_admin IS NULL THEN 'pending' ELSE 'valid' END AS status
      FROM pembayaran pb
      LEFT JOIN tagihan t ON t.id_tagihan = pb.id_tagihan
      LEFT JOIN sewa s ON s.id_sewa = t.id_sewa
      LEFT JOIN penyewa p ON p.id_penyewa = s.id_penyewa
      LEFT JOIN kamar k ON k.id_kamar = s.id_kamar)
     UNION ALL
     (SELECT 'keluar' AS tipe, CONCAT(pg.tanggal_pengeluaran, ' 00:00:00') AS tgl, pg.nominal AS nominal,
             pg.deskripsi AS subjudul,
             pg.kategori AS judul,
             'expense' AS status
      FROM pengeluaran pg)
     ORDER BY tgl DESC
     LIMIT 5"
    );

    $pageTitle = "Dashboard Utama";
    include __DIR__ . '/includes/header.php';
    include __DIR__ . '/includes/sidebar.php';
    include __DIR__ . '/includes/topbar.php';
?>

    <!-- MAIN CONTENT -->
    <main id="main-content" class="flex-1">
        <!-- Header Sambutan & Aksi Cepat -->
        <div class="m-5 flex flex-col gap-4 rounded-2xl border border-gray-200 bg-white p-5 lg:flex-row lg:items-center lg:justify-between dark:border-gray-800 dark:bg-white/3">
            <div>
                <div class="flex flex-wrap items-center gap-2.5">
                    <h2 class="text-lg font-semibold text-gray-800 dark:text-white/90">Dashboard InKost</h2>
                    <span class="inline-flex items-center rounded-lg bg-blue-50 px-2.5 py-0.5 text-xs font-medium text-blue-600 dark:bg-blue-500/15 dark:text-blue-400">
                        Periode <?= e($labelPeriode) ?>
                    </span>
                </div>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                    Pantau okupansi kamar, status tagihan penyewa, verifikasi pembayaran, dan ringkasan keuangan kos dalam satu layar.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                <a href="admin/pembayaran.php"
                    class="inline-flex items-center gap-2 rounded-[10px] border border-amber-200 bg-amber-50 px-3.5 py-2 text-sm font-medium text-amber-700 transition hover:bg-amber-100 dark:border-amber-500/30 dark:bg-amber-500/15 dark:text-orange-400 dark:hover:bg-amber-500/25">
                    <span>Verifikasi Bayar</span>
                    <span class="inline-flex h-5 min-w-5 items-center justify-center rounded-full bg-amber-600 px-1.5 text-[11px] font-semibold text-white dark:bg-orange-500">
                        <?= $jmlPendingVerif ?>
                    </span>
                </a>
                <a href="admin/tagihan.php"
                    class="inline-flex items-center gap-1.5 rounded-[10px] border border-gray-300 bg-white px-3.5 py-2 text-sm font-medium text-gray-700 transition hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-white/5">
                    <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M12 5v14M5 12h14" />
                    </svg>
                    <span>Buat Tagihan</span>
                </a>
                <a href="admin/sewa.php"
                    class="inline-flex items-center gap-1.5 rounded-[10px] bg-blue-600 px-4 py-2 text-sm font-medium text-white transition hover:bg-blue-700">
                    <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M12 5v14M5 12h14" />
                    </svg>
                    <span>Tambah Sewa</span>
                </a>
            </div>
        </div>

        <!-- 4 Kartu Ringkasan KPI -->
        <div class="m-5 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <!-- KPI 1: Okupansi Kamar -->
            <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/3">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Okupansi Kamar</p>
                        <h3 class="mt-2 text-2xl font-bold text-gray-800 dark:text-white/90"><?= $okupansiPct ?>%</h3>
                    </div>
                    <div class="flex size-11 items-center justify-center rounded-xl bg-blue-50 text-blue-600 dark:bg-blue-500/15 dark:text-blue-400">
                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z" />
                            <polyline points="9 22 9 12 15 12 15 22" />
                        </svg>
                    </div>
                </div>
                <div class="mt-3 h-1.5 w-full overflow-hidden rounded-full bg-gray-100 dark:bg-gray-800">
                    <div class="h-full rounded-full bg-blue-600 dark:bg-blue-500" style="width: <?= $okupansiPct ?>%"></div>
                </div>
                <div class="mt-3 flex items-center justify-between text-xs">
                    <span class="text-gray-500 dark:text-gray-400"><?= $kamarTerisi ?> dari <?= $totalKamar ?> kamar terisi</span>
                    <span class="rounded-lg bg-green-50 px-2 py-0.5 font-medium text-green-600 dark:bg-green-500/15 dark:text-green-400">
                        <?= $kamarTersedia ?> Tersedia
                    </span>
                </div>
            </div>

            <!-- KPI 2: Pendapatan Bulan Ini -->
            <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/3">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Pendapatan Bulan Ini</p>
                        <h3 class="mt-2 text-2xl font-bold text-gray-800 dark:text-white/90"><?= format_rupiah($pendapatanBulanIni) ?></h3>
                    </div>
                    <div class="flex size-11 items-center justify-center rounded-xl bg-green-50 text-green-600 dark:bg-green-500/15 dark:text-green-400">
                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <polyline points="23 6 13.5 15.5 8.5 10.5 1 18" />
                            <polyline points="17 6 23 6 23 12" />
                        </svg>
                    </div>
                </div>
                <div class="mt-4 flex items-center justify-between text-xs">
                    <span class="text-gray-500 dark:text-gray-400">Akun Pendapatan (4xx)</span>
                    <span class="rounded-lg bg-green-50 px-2 py-0.5 font-medium text-green-600 dark:bg-green-500/15 dark:text-green-400">
                        <?= e($shortBulan[$bulanIni] ?? '') ?> <?= $tahunIni ?>
                    </span>
                </div>
            </div>

            <!-- KPI 3: Laba Bersih Bulan Ini -->
            <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/3">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Laba Bersih Bulan Ini</p>
                        <h3 class="mt-2 text-2xl font-bold text-blue-600 dark:text-blue-400"><?= format_rupiah($labaBersihBulanIni) ?></h3>
                    </div>
                    <div class="flex size-11 items-center justify-center rounded-xl bg-purple-50 text-purple-600 dark:bg-purple-500/15 dark:text-purple-400">
                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <rect x="2" y="5" width="20" height="14" rx="2" />
                            <line x1="2" y1="10" x2="22" y2="10" />
                        </svg>
                    </div>
                </div>
                <div class="mt-4 flex items-center justify-between text-xs">
                    <span class="text-gray-500 dark:text-gray-400">Beban: <?= format_rupiah($bebanBulanIni) ?></span>
                    <span class="rounded-lg bg-blue-50 px-2 py-0.5 font-medium text-blue-600 dark:bg-blue-500/15 dark:text-blue-400">
                        Margin <?= $marginPct ?>%
                    </span>
                </div>
            </div>

            <!-- KPI 4: Piutang & Tagihan Tertunda -->
            <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/3">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Piutang & Tagihan Aktif</p>
                        <h3 class="mt-2 text-2xl font-bold text-amber-600 dark:text-orange-400"><?= format_rupiah($totalPiutang) ?></h3>
                    </div>
                    <div class="flex size-11 items-center justify-center rounded-xl bg-amber-50 text-amber-600 dark:bg-amber-500/15 dark:text-orange-400">
                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="12" cy="12" r="10" />
                            <polyline points="12 6 12 12 16 14" />
                        </svg>
                    </div>
                </div>
                <div class="mt-4 flex items-center justify-between text-xs">
                    <span class="text-gray-500 dark:text-gray-400"><?= $jmlBelumLunas ?> tagihan belum lunas</span>
                    <span class="rounded-lg bg-red-50 px-2 py-0.5 font-medium text-red-600 dark:bg-red-500/15 dark:text-red-400">
                        <?= $jmlJatuhTempo ?> Jatuh Tempo
                    </span>
                </div>
            </div>
        </div>

        <!-- Grafik Keuangan & Ringkasan Hunian Kamar -->
        <div class="m-5 grid grid-cols-1 gap-5 lg:grid-cols-12">
            <!-- Grafik Arus Kas Bulanan (8 Kolom) -->
            <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/3 lg:col-span-8">
                <div class="flex flex-col gap-3 px-6 py-5 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h3 class="text-base font-medium text-gray-800 dark:text-white/90">Arus Kas Bulanan</h3>
                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Perbandingan pendapatan sewa dan beban operasional rumah kos (Tahun <?= $tahunIni ?>).</p>
                    </div>

                    <div class="inline-flex rounded-[10px] border border-gray-200 bg-gray-50 p-1 dark:border-gray-700 dark:bg-gray-900">
                        <button type="button" data-range="6m"
                            class="chart-range-btn rounded-lg bg-white px-3 py-1.5 text-xs font-medium text-gray-800 shadow-xs transition dark:bg-gray-800 dark:text-white/90">
                            6 Bulan
                        </button>
                        <button type="button" data-range="12m"
                            class="chart-range-btn rounded-lg px-3 py-1.5 text-xs font-medium text-gray-500 transition hover:text-gray-800 dark:text-gray-400 dark:hover:text-white">
                            12 Bulan
                        </button>
                    </div>
                </div>

                <div class="border-t border-gray-100 p-4 sm:p-6 dark:border-gray-800">
                    <!-- Legend & Tooltip Bar -->
                    <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
                        <div class="flex items-center gap-4 text-xs">
                            <div class="flex items-center gap-1.5">
                                <span class="size-2.5 rounded-full bg-blue-600 dark:bg-blue-500"></span>
                                <span class="text-gray-600 dark:text-gray-300">Pendapatan Sewa</span>
                            </div>
                            <div class="flex items-center gap-1.5">
                                <span class="size-2.5 rounded-full bg-red-500 dark:bg-red-400"></span>
                                <span class="text-gray-600 dark:text-gray-300">Beban Operasional</span>
                            </div>
                        </div>
                        <div id="chart-hover-info" class="text-xs font-medium text-gray-500 dark:text-gray-400"></div>
                    </div>

                    <!-- Area Grafik Bar Responsif -->
                    <div id="cashflow-chart" class="relative pt-2"></div>

                    <!-- Footer Ringkasan -->
                    <div class="mt-5 grid grid-cols-1 gap-3 border-t border-gray-100 pt-4 sm:grid-cols-3 dark:border-gray-800">
                        <div>
                            <p class="text-xs text-gray-500 dark:text-gray-400">Rata-rata Pendapatan</p>
                            <p id="avg-income" class="mt-0.5 text-sm font-semibold text-gray-800 dark:text-white/90">Rp 0</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500 dark:text-gray-400">Rata-rata Pengeluaran</p>
                            <p id="avg-expense" class="mt-0.5 text-sm font-semibold text-red-600 dark:text-red-400">Rp 0</p>
                        </div>
                        <div class="flex items-center sm:justify-end">
                            <a href="admin/laporan.php"
                                class="inline-flex items-center gap-1 text-xs font-medium text-blue-600 hover:text-blue-700 dark:text-blue-400">
                                <span>Buka Laporan Keuangan</span>
                                <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M5 12h14M12 5l7 7-7 7" />
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Ringkasan Okupansi & Lantai (4 Kolom) -->
            <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/3 lg:col-span-4">
                <div class="flex items-center justify-between px-6 py-5">
                    <div>
                        <h3 class="text-base font-medium text-gray-800 dark:text-white/90">Status Kamar & Lantai</h3>
                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Distribusi hunian saat ini.</p>
                    </div>
                    <a href="admin/kamar.php" class="text-xs font-medium text-blue-600 hover:text-blue-700 dark:text-blue-400">
                        Kelola
                    </a>
                </div>

                <div class="border-t border-gray-100 p-4 sm:p-6 dark:border-gray-800">
                    <!-- Donut Ring SVG -->
                    <div class="flex items-center gap-5">
                        <div class="relative flex size-28 shrink-0 items-center justify-center">
                            <svg class="size-28 -rotate-90" viewBox="0 0 100 100">
                                <circle cx="50" cy="50" r="38" fill="none" stroke-width="12"
                                    class="stroke-gray-100 dark:stroke-gray-800" />
                                <circle cx="50" cy="50" r="38" fill="none" stroke-width="12" stroke-linecap="round"
                                    stroke-dasharray="<?= $ringFill ?> <?= $ringCircumference ?>"
                                    class="stroke-blue-600 dark:stroke-blue-500" />
                            </svg>
                            <div class="absolute inset-0 flex flex-col items-center justify-center text-center">
                                <span class="text-xl font-bold text-gray-800 dark:text-white/90"><?= $kamarTerisi ?>/<?= $totalKamar ?></span>
                                <span class="text-[11px] text-gray-500 dark:text-gray-400">Terisi</span>
                            </div>
                        </div>

                        <div class="flex-1 space-y-2.5 text-sm">
                            <div class="flex items-center justify-between">
                                <span class="flex items-center gap-2 text-gray-600 dark:text-gray-300">
                                    <span class="size-2.5 rounded-full bg-blue-600 dark:bg-blue-500"></span>
                                    Terisi
                                </span>
                                <span class="font-semibold text-gray-800 dark:text-white/90"><?= $kamarTerisi ?> Kamar</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="flex items-center gap-2 text-gray-600 dark:text-gray-300">
                                    <span class="size-2.5 rounded-full bg-green-500"></span>
                                    Tersedia
                                </span>
                                <span class="font-semibold text-green-600 dark:text-green-400"><?= $kamarTersedia ?> Kamar</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="flex items-center gap-2 text-gray-600 dark:text-gray-300">
                                    <span class="size-2.5 rounded-full bg-gray-300 dark:bg-gray-600"></span>
                                    Sewa Aktif
                                </span>
                                <span class="font-semibold text-gray-800 dark:text-white/90"><?= $totalPenyewaAktif ?> Kontrak</span>
                            </div>
                        </div>
                    </div>

                    <!-- Breakdown per Lantai -->
                    <div class="mt-6 space-y-4 border-t border-gray-100 pt-4 dark:border-gray-800">
                        <?php foreach ($perLantai as $lt): ?>
                            <?php $pctLt = $lt['total'] > 0 ? round(($lt['terisi'] / $lt['total']) * 100) : 0; ?>
                            <div>
                                <div class="mb-1.5 flex items-center justify-between text-xs">
                                    <span class="font-medium text-gray-700 dark:text-gray-300">
                                        <?= e($lt['no_lantai']) ?><?= $lt['keterangan'] ? ' • ' . e($lt['keterangan']) : '' ?>
                                    </span>
                                    <span class="text-gray-500 dark:text-gray-400"><?= $lt['terisi'] ?> / <?= $lt['total'] ?> Terisi</span>
                                </div>
                                <div class="h-2 w-full overflow-hidden rounded-full bg-gray-100 dark:bg-gray-800">
                                    <div class="h-full rounded-full <?= $pctLt >= 100 ? 'bg-blue-600 dark:bg-blue-500' : 'bg-green-500' ?>" style="width: <?= $pctLt ?>%"></div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- Peta Kamar Ringkas -->
                    <div class="mt-5 border-t border-gray-100 pt-4 dark:border-gray-800">
                        <p class="mb-2.5 text-xs font-medium text-gray-500 dark:text-gray-400">Peta Ketersediaan Cepat</p>
                        <div class="grid grid-cols-5 gap-2 text-center text-xs font-medium">
                            <?php foreach ($kamarList as $km): ?>
                                <?php
                                $kmCls = match ($km['status']) {
                                    'tersedia'  => 'bg-green-50 text-green-600 ring-1 ring-green-200 dark:bg-green-500/15 dark:text-green-400 dark:ring-green-500/30',
                                    'perbaikan' => 'bg-amber-50 text-amber-600 dark:bg-amber-500/15 dark:text-orange-400',
                                    default     => 'bg-red-50 text-red-600 dark:bg-red-500/15 dark:text-red-400',
                                };
                                ?>
                                <span title="Kamar <?= e($km['no_kamar']) ?> - <?= e(ucfirst($km['status'])) ?> (<?= format_rupiah($km['harga_perbulan']) ?>/bln)"
                                    class="rounded-lg py-1.5 <?= $kmCls ?>">
                                    <?= e($km['no_kamar']) ?>
                                </span>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tagihan Perlu Tindakan & Aktivitas Terbaru -->
        <div class="m-5 grid grid-cols-1 gap-5 lg:grid-cols-12">
            <!-- Tabel Tagihan & Pembayaran Terbaru (7 Kolom) -->
            <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/3 lg:col-span-7">
                <div class="flex flex-col gap-3 px-6 py-5 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h3 class="text-base font-medium text-gray-800 dark:text-white/90">Tagihan & Status Pembayaran</h3>
                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Pantau tagihan berjalan dan yang perlu ditindaklanjuti.</p>
                    </div>

                    <!-- Filter Tab -->
                    <div class="flex flex-wrap items-center gap-1.5">
                        <button type="button" data-filter="all"
                            class="tagihan-filter-btn rounded-lg bg-blue-50 px-3 py-1.5 text-xs font-medium text-blue-600 dark:bg-blue-500/15 dark:text-blue-400">
                            Semua
                        </button>
                        <button type="button" data-filter="pending"
                            class="tagihan-filter-btn rounded-lg px-3 py-1.5 text-xs font-medium text-gray-500 hover:bg-gray-100 dark:text-gray-400 dark:hover:bg-white/5">
                            Perlu Aksi
                        </button>
                        <button type="button" data-filter="lunas"
                            class="tagihan-filter-btn rounded-lg px-3 py-1.5 text-xs font-medium text-gray-500 hover:bg-gray-100 dark:text-gray-400 dark:hover:bg-white/5">
                            Lunas
                        </button>
                    </div>
                </div>

                <div class="border-t border-gray-100 p-4 sm:p-6 dark:border-gray-800">
                    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white dark:border-white/5 dark:bg-white/3">
                        <div class="max-w-full overflow-x-auto">
                            <table class="min-w-full">
                                <thead class="border-b border-gray-100 dark:border-white/5">
                                    <tr>
                                        <th class="px-5 py-3 text-start text-xs font-medium whitespace-nowrap text-gray-500 dark:text-gray-400">
                                            Penyewa & Kamar
                                        </th>
                                        <th class="px-5 py-3 text-start text-xs font-medium whitespace-nowrap text-gray-500 dark:text-gray-400">
                                            Nominal
                                        </th>
                                        <th class="px-5 py-3 text-start text-xs font-medium whitespace-nowrap text-gray-500 dark:text-gray-400">
                                            Jatuh Tempo
                                        </th>
                                        <th class="px-5 py-3 text-start text-xs font-medium whitespace-nowrap text-gray-500 dark:text-gray-400">
                                            Status
                                        </th>
                                        <th class="px-5 py-3 text-end text-xs font-medium whitespace-nowrap text-gray-500 dark:text-gray-400">
                                            Aksi
                                        </th>
                                    </tr>
                                </thead>
                                <tbody id="dashboard-tagihan-body" class="divide-y divide-gray-100 dark:divide-white/5">
                                    <?php if (!empty($tagihanTerbaru)): ?>
                                        <?php foreach ($tagihanTerbaru as $tg): ?>
                                            <?php
                                            $isLunas   = ($tg['status_tagihan'] === 'lunas');
                                            $isOverdue = (!$isLunas && strtotime($tg['jatuh_tempo']) < strtotime(date('Y-m-d')));
                                            $cat       = $isLunas ? 'lunas' : 'pending';
                                            if ($isLunas) {
                                                $badgeText = 'Lunas';
                                                $badgeCls  = 'bg-green-50 text-green-600 dark:bg-green-500/15 dark:text-green-400';
                                            } elseif ($isOverdue) {
                                                $badgeText = 'Jatuh Tempo';
                                                $badgeCls  = 'bg-red-50 text-red-600 dark:bg-red-500/15 dark:text-red-400';
                                            } elseif ($tg['status_tagihan'] === 'cicil') {
                                                $badgeText = 'Cicil';
                                                $badgeCls  = 'bg-blue-50 text-blue-600 dark:bg-blue-500/15 dark:text-blue-400';
                                            } else {
                                                $badgeText = 'Belum Lunas';
                                                $badgeCls  = 'bg-amber-50 text-amber-600 dark:bg-amber-500/15 dark:text-orange-400';
                                            }
                                            ?>
                                            <tr data-category="<?= $cat ?>" class="transition hover:bg-gray-50/50 dark:hover:bg-white/2">
                                                <td class="px-5 py-3.5 text-sm whitespace-nowrap">
                                                    <div class="font-medium text-gray-800 dark:text-white/90"><?= e($tg['nama_penyewa'] ?? '-') ?></div>
                                                    <div class="text-xs text-gray-500 dark:text-gray-400">Kamar <?= e($tg['no_kamar'] ?? '-') ?> • <?= e($tg['keterangan_tagihan']) ?></div>
                                                </td>
                                                <td class="px-5 py-3.5 text-sm font-medium whitespace-nowrap text-gray-800 dark:text-white/90">
                                                    <?= format_rupiah($tg['nominal_tagihan']) ?>
                                                </td>
                                                <td class="px-5 py-3.5 text-sm whitespace-nowrap <?= $isOverdue ? 'text-red-600 dark:text-red-400' : 'text-gray-500 dark:text-gray-400' ?>">
                                                    <?= format_tanggal_id($tg['jatuh_tempo']) ?>
                                                </td>
                                                <td class="px-5 py-3.5 text-sm whitespace-nowrap">
                                                    <span class="inline-flex items-center rounded-lg px-2 py-0.5 text-xs font-medium <?= $badgeCls ?>">
                                                        <?= $badgeText ?>
                                                    </span>
                                                </td>
                                                <td class="px-5 py-3.5 text-end text-sm whitespace-nowrap">
                                                    <a href="<?= $isLunas ? 'admin/pembayaran.php' : 'admin/tagihan.php' ?>"
                                                        class="rounded-lg <?= $isLunas ? 'bg-gray-100 text-gray-700 dark:bg-white/10 dark:text-gray-300' : 'bg-blue-50 text-blue-600 dark:bg-blue-500/15 dark:text-blue-400' ?> px-2.5 py-1 text-xs font-medium">
                                                        <?= $isLunas ? 'Riwayat' : 'Detail' ?>
                                                    </a>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="5" class="px-5 py-6 text-center text-sm text-gray-500 dark:text-gray-400">
                                                Belum ada data tagihan di database.
                                            </td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="mt-4 flex items-center justify-between text-xs">
                        <span class="text-gray-500 dark:text-gray-400">Menampilkan maksimal 6 tagihan terkini</span>
                        <a href="admin/tagihan.php" class="font-medium text-blue-600 hover:text-blue-700 dark:text-blue-400">
                            Semua Tagihan →
                        </a>
                    </div>
                </div>
            </div>

            <!-- Aktivitas & Pengeluaran Terbaru (5 Kolom) -->
            <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/3 lg:col-span-5">
                <div class="flex items-center justify-between px-6 py-5">
                    <div>
                        <h3 class="text-base font-medium text-gray-800 dark:text-white/90">Aktivitas & Pengeluaran</h3>
                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Catatan transaksi operasional terbaru.</p>
                    </div>
                    <a href="admin/jurnal.php" class="text-xs font-medium text-blue-600 hover:text-blue-700 dark:text-blue-400">
                        Jurnal
                    </a>
                </div>

                <div class="border-t border-gray-100 p-4 sm:p-6 dark:border-gray-800">
                    <div class="space-y-3.5">
                        <?php if (!empty($aktivitasList)): ?>
                            <?php foreach ($aktivitasList as $akt): ?>
                                <?php
                                $isExpense = ($akt['tipe'] === 'keluar');
                                $isPending = ($akt['status'] === 'pending');
                                $iconCls = $isExpense
                                    ? 'bg-red-50 text-red-600 dark:bg-red-500/15 dark:text-red-400'
                                    : ($isPending
                                        ? 'bg-amber-50 text-amber-600 dark:bg-amber-500/15 dark:text-orange-400'
                                        : 'bg-green-50 text-green-600 dark:bg-green-500/15 dark:text-green-400');
                                $amtCls = $isExpense
                                    ? 'text-red-600 dark:text-red-400'
                                    : ($isPending
                                        ? 'text-amber-600 dark:text-orange-400'
                                        : 'text-green-600 dark:text-green-400');
                                $prefix = $isExpense ? '-' : '+';
                                ?>
                                <div class="flex items-start justify-between gap-3 rounded-xl border border-gray-100 bg-gray-50/60 p-3.5 dark:border-gray-800 dark:bg-white/2">
                                    <div class="flex items-start gap-3 min-w-0">
                                        <span class="mt-0.5 flex size-8 shrink-0 items-center justify-center rounded-lg <?= $iconCls ?>">
                                            <?php if ($isExpense): ?>
                                                <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                    <polyline points="22 17 13.5 8.5 8.5 13.5 2 7" />
                                                    <polyline points="16 17 22 17 22 11" />
                                                </svg>
                                            <?php else: ?>
                                                <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                    <polyline points="20 6 9 17 4 12" />
                                                </svg>
                                            <?php endif; ?>
                                        </span>
                                        <div class="min-w-0">
                                            <p class="truncate text-sm font-medium text-gray-800 dark:text-white/90"><?= e($akt['judul']) ?></p>
                                            <p class="truncate text-xs text-gray-500 dark:text-gray-400"><?= e($akt['subjudul']) ?> • <?= format_tanggal_id($akt['tgl']) ?></p>
                                        </div>
                                    </div>
                                    <span class="text-xs font-semibold whitespace-nowrap <?= $amtCls ?>">
                                        <?= $prefix . format_rupiah($akt['nominal']) ?>
                                    </span>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <p class="py-4 text-center text-sm text-gray-500 dark:text-gray-400">Belum ada aktivitas transaksi.</p>
                        <?php endif; ?>
                    </div>

                    <!-- Menu Pintasan Bawah -->
                    <div class="mt-5 grid grid-cols-2 gap-2.5 border-t border-gray-100 pt-4 dark:border-gray-800">
                        <a href="admin/pengeluaran.php"
                            class="rounded-[10px] border border-gray-200 bg-white px-3 py-2 text-center text-xs font-medium text-gray-700 transition hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-white/5">
                            Catat Pengeluaran
                        </a>
                        <a href="admin/penyewa.php"
                            class="rounded-[10px] border border-gray-200 bg-white px-3 py-2 text-center text-xs font-medium text-gray-700 transition hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-white/5">
                            Data Penyewa
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script>
        // Data Grafik Arus Kas langsung dari database sistem_kos
        const cashflowData = {
            '6m': <?= json_encode($series6m, JSON_UNESCAPED_UNICODE) ?>,
            '12m': <?= json_encode($series12m, JSON_UNESCAPED_UNICODE) ?>
        };

        const formatRupiah = (angka) => 'Rp ' + Math.round(angka).toLocaleString('id-ID');

        function renderCashflowChart(rangeKey) {
            const items = cashflowData[rangeKey] || cashflowData['6m'];
            const maxRaw = Math.max(...items.map(d => Math.max(d.income, d.expense)));
            const maxVal = (maxRaw > 0 ? maxRaw : 1000000) * 1.12;
            const chartEl = document.getElementById('cashflow-chart');
            const hoverInfo = document.getElementById('chart-hover-info');

            const avgInc = items.length ? items.reduce((acc, d) => acc + d.income, 0) / items.length : 0;
            const avgExp = items.length ? items.reduce((acc, d) => acc + d.expense, 0) / items.length : 0;
            document.getElementById('avg-income').textContent = formatRupiah(avgInc);
            document.getElementById('avg-expense').textContent = formatRupiah(avgExp);

            const last = items[items.length - 1];
            if (last) {
                hoverInfo.textContent = `${last.full}: Pendapatan ${formatRupiah(last.income)} • Beban ${formatRupiah(last.expense)}`;
            }

            chartEl.innerHTML = `
            <div class="grid h-56 items-end gap-2 sm:gap-3" style="grid-template-columns: repeat(${items.length}, minmax(0, 1fr));">
                ${items.map((item) => {
                    const incomePct = item.income > 0 ? Math.max(8, Math.round((item.income / maxVal) * 100)) : 4;
                    const expensePct = item.expense > 0 ? Math.max(6, Math.round((item.expense / maxVal) * 100)) : 4;
                    return `
                        <div class="group flex h-full cursor-pointer flex-col items-center justify-end"
                            data-full="${item.full}"
                            data-income="${item.income}"
                            data-expense="${item.expense}">
                            <div class="flex h-44 w-full items-end justify-center gap-1 rounded-lg px-0.5 py-1 transition group-hover:bg-gray-50 dark:group-hover:bg-white/3">
                                <div class="w-2.5 rounded-t-md bg-blue-600 transition-all duration-300 group-hover:bg-blue-500 sm:w-3.5 dark:bg-blue-500"
                                    style="height: ${incomePct}%"
                                    title="Pendapatan ${item.full}: ${formatRupiah(item.income)}"></div>
                                <div class="w-2.5 rounded-t-md bg-red-400 transition-all duration-300 group-hover:bg-red-500 sm:w-3.5 dark:bg-red-400/80"
                                    style="height: ${expensePct}%"
                                    title="Beban ${item.full}: ${formatRupiah(item.expense)}"></div>
                            </div>
                            <span class="mt-2 text-[11px] font-medium text-gray-500 group-hover:text-gray-800 dark:text-gray-400 dark:group-hover:text-white">
                                ${item.label}
                            </span>
                        </div>
                    `;
                }).join('')}
            </div>
        `;

            chartEl.querySelectorAll('[data-full]').forEach(col => {
                col.addEventListener('mouseenter', () => {
                    const full = col.dataset.full;
                    const inc = Number(col.dataset.income);
                    const exp = Number(col.dataset.expense);
                    hoverInfo.textContent = `${full}: Pendapatan ${formatRupiah(inc)} • Beban ${formatRupiah(exp)}`;
                });
            });
        }

        const rangeButtons = document.querySelectorAll('.chart-range-btn');
        rangeButtons.forEach(btn => {
            btn.addEventListener('click', () => {
                rangeButtons.forEach(b => {
                    b.classList.remove('bg-white', 'text-gray-800', 'shadow-xs', 'dark:bg-gray-800', 'dark:text-white/90');
                    b.classList.add('text-gray-500', 'dark:text-gray-400');
                });
                btn.classList.add('bg-white', 'text-gray-800', 'shadow-xs', 'dark:bg-gray-800', 'dark:text-white/90');
                btn.classList.remove('text-gray-500', 'dark:text-gray-400');
                renderCashflowChart(btn.dataset.range);
            });
        });

        const filterBtns = document.querySelectorAll('.tagihan-filter-btn');
        const tagihanRows = document.querySelectorAll('#dashboard-tagihan-body tr[data-category]');

        filterBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                filterBtns.forEach(b => {
                    b.classList.remove('bg-blue-50', 'text-blue-600', 'dark:bg-blue-500/15', 'dark:text-blue-400');
                    b.classList.add('text-gray-500', 'hover:bg-gray-100', 'dark:text-gray-400', 'dark:hover:bg-white/5');
                });
                btn.classList.add('bg-blue-50', 'text-blue-600', 'dark:bg-blue-500/15', 'dark:text-blue-400');
                btn.classList.remove('text-gray-500', 'hover:bg-gray-100', 'dark:text-gray-400', 'dark:hover:bg-white/5');

                const filter = btn.dataset.filter;
                tagihanRows.forEach(row => {
                    const match = filter === 'all' || row.dataset.category === filter;
                    row.style.display = match ? '' : 'none';
                });
            });
        });

        renderCashflowChart('6m');
    </script>

<?php
    include __DIR__ . '/includes/footer.php';
}
?>