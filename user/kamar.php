<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/auth.php';

cek_akses(['penyewa']);
$idPenyewa = require_penyewa();

$sewaAktif = db_fetch_one(
    "SELECT s.*, k.no_kamar, k.harga_perbulan, k.harga_pertahun, k.status AS status_kamar, k.id_lantai,
            l.no_lantai, l.keterangan AS ket_lantai
     FROM sewa s
     INNER JOIN kamar k ON k.id_kamar = s.id_kamar
     LEFT JOIN lantai l ON l.id_lantai = k.id_lantai
     WHERE s.id_penyewa = ?
     ORDER BY (s.status_sewa = 'aktif') DESC, s.id_sewa DESC
     LIMIT 1",
    [$idPenyewa]
);

$fasilitasKamar  = [];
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

$riwayatSewa = db_fetch_all(
    'SELECT s.*, k.no_kamar, l.no_lantai
     FROM sewa s
     INNER JOIN kamar k ON k.id_kamar = s.id_kamar
     LEFT JOIN lantai l ON l.id_lantai = k.id_lantai
     WHERE s.id_penyewa = ?
     ORDER BY s.id_sewa DESC',
    [$idPenyewa]
);

$pageTitle = "Kamar & Fasilitas Saya";
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/sidebar.php';
include __DIR__ . '/../includes/topbar.php';
?>

<!-- MAIN CONTENT -->
<main>
    <div class="m-5 grid grid-cols-1 gap-5 lg:grid-cols-12">
        <!-- Detail Kamar Aktif -->
        <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/3 lg:col-span-6">
            <div class="px-6 py-5">
                <h3 class="text-base font-medium text-gray-800 dark:text-white/90">Informasi Kamar Saat Ini</h3>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Detail unit kamar dan kontrak sewa Anda.</p>
            </div>
            <div class="border-t border-gray-100 p-4 sm:p-6 dark:border-gray-800">
                <?php if ($sewaAktif): ?>
                    <div class="space-y-3 text-sm">
                        <div class="flex justify-between border-b border-gray-100 pb-2.5 dark:border-gray-800">
                            <span class="text-gray-500 dark:text-gray-400">Nomor Kamar</span>
                            <span class="font-semibold text-gray-800 dark:text-white/90">Kamar <?= e($sewaAktif['no_kamar']) ?></span>
                        </div>
                        <div class="flex justify-between border-b border-gray-100 pb-2.5 dark:border-gray-800">
                            <span class="text-gray-500 dark:text-gray-400">Lokasi Lantai</span>
                            <span class="font-medium text-gray-800 dark:text-white/90"><?= e($sewaAktif['no_lantai'] ?? '-') ?> (<?= e($sewaAktif['ket_lantai'] ?? '-') ?>)</span>
                        </div>
                        <div class="flex justify-between border-b border-gray-100 pb-2.5 dark:border-gray-800">
                            <span class="text-gray-500 dark:text-gray-400">Tarif Sewa</span>
                            <span class="font-semibold text-blue-600 dark:text-blue-400"><?= format_rupiah($sewaAktif['harga_sewa']) ?> / bulan</span>
                        </div>
                        <div class="flex justify-between border-b border-gray-100 pb-2.5 dark:border-gray-800">
                            <span class="text-gray-500 dark:text-gray-400">Periode Kontrak</span>
                            <span class="text-gray-800 dark:text-white/90"><?= format_tanggal_id($sewaAktif['tanggal_masuk']) ?> – <?= format_tanggal_id($sewaAktif['tanggal_keluar']) ?> (<?= (int) $sewaAktif['durasi_sewa'] ?> Bln)</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500 dark:text-gray-400">Status Kontrak</span>
                            <span class="rounded-lg bg-green-50 px-2.5 py-0.5 text-xs font-medium capitalize text-green-600 dark:bg-green-500/15 dark:text-green-400">
                                <?= e($sewaAktif['status_sewa']) ?>
                            </span>
                        </div>
                    </div>
                <?php else: ?>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Anda belum memiliki kontrak sewa aktif. Hubungi admin untuk penempatan kamar.</p>
                <?php endif; ?>
            </div>
        </div>

        <!-- Fasilitas Kamar & Lantai -->
        <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/3 lg:col-span-6">
            <div class="px-6 py-5">
                <h3 class="text-base font-medium text-gray-800 dark:text-white/90">Fasilitas Kamar & Bersama</h3>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Daftar inventaris kamar dan fasilitas umum di lantai Anda.</p>
            </div>
            <div class="space-y-5 border-t border-gray-100 p-4 sm:p-6 dark:border-gray-800">
                <div>
                    <p class="mb-2 text-xs font-semibold uppercase text-gray-400">Fasilitas Dalam Kamar</p>
                    <div class="flex flex-wrap gap-2">
                        <?php if (!empty($fasilitasKamar)): ?>
                            <?php foreach ($fasilitasKamar as $fk): ?>
                                <span class="rounded-lg bg-blue-50 px-3 py-1.5 text-xs font-medium text-blue-600 dark:bg-blue-500/15 dark:text-blue-400">
                                    <?= e($fk['nama_fasilitas']) ?> (<?= (int) $fk['jumlah_fasilitas'] ?> Unit)
                                </span>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <span class="text-sm text-gray-500 dark:text-gray-400">-</span>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="border-t border-gray-100 pt-4 dark:border-gray-800">
                    <p class="mb-2 text-xs font-semibold uppercase text-gray-400">Fasilitas Umum Lantai</p>
                    <div class="flex flex-wrap gap-2">
                        <?php if (!empty($fasilitasLantai)): ?>
                            <?php foreach ($fasilitasLantai as $fl): ?>
                                <span class="rounded-lg bg-purple-50 px-3 py-1.5 text-xs font-medium text-purple-600 dark:bg-purple-500/15 dark:text-purple-400">
                                    <?= e($fl['nama_fasilitas']) ?> (<?= (int) $fl['jumlah_fasilitas'] ?> Unit)
                                </span>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <span class="text-sm text-gray-500 dark:text-gray-400">-</span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Riwayat Kontrak Sewa -->
    <div class="m-5 rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/3">
        <div class="px-6 py-5">
            <h3 class="text-base font-medium text-gray-800 dark:text-white/90">Riwayat Kontrak Sewa</h3>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Daftar kontrak sewa yang pernah Anda miliki.</p>
        </div>
        <div class="border-t border-gray-100 p-4 sm:p-6 dark:border-gray-800">
            <div class="overflow-hidden rounded-xl border border-gray-200 bg-white dark:border-white/5 dark:bg-white/3">
                <div class="max-w-full overflow-x-auto">
                    <table class="min-w-full">
                        <thead class="border-b border-gray-100 dark:border-white/5">
                            <tr>
                                <th class="px-5 py-3 text-start text-xs font-medium text-gray-500 dark:text-gray-400">No</th>
                                <th class="px-5 py-3 text-start text-xs font-medium text-gray-500 dark:text-gray-400">Kamar & Lantai</th>
                                <th class="px-5 py-3 text-start text-xs font-medium text-gray-500 dark:text-gray-400">Tarif / Bulan</th>
                                <th class="px-5 py-3 text-start text-xs font-medium text-gray-500 dark:text-gray-400">Durasi</th>
                                <th class="px-5 py-3 text-start text-xs font-medium text-gray-500 dark:text-gray-400">Masuk</th>
                                <th class="px-5 py-3 text-start text-xs font-medium text-gray-500 dark:text-gray-400">Keluar</th>
                                <th class="px-5 py-3 text-start text-xs font-medium text-gray-500 dark:text-gray-400">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-white/5">
                            <?php if (!empty($riwayatSewa)): ?>
                                <?php foreach ($riwayatSewa as $i => $rs): ?>
                                    <tr>
                                        <td class="px-5 py-3.5 text-sm text-gray-500 dark:text-gray-400"><?= $i + 1 ?></td>
                                        <td class="px-5 py-3.5 text-sm font-medium text-gray-800 dark:text-white/90">Kamar <?= e($rs['no_kamar']) ?> (<?= e($rs['no_lantai'] ?? '-') ?>)</td>
                                        <td class="px-5 py-3.5 text-sm text-gray-500 dark:text-gray-400"><?= format_rupiah($rs['harga_sewa']) ?></td>
                                        <td class="px-5 py-3.5 text-sm text-gray-500 dark:text-gray-400"><?= (int) $rs['durasi_sewa'] ?> Bulan</td>
                                        <td class="px-5 py-3.5 text-sm text-gray-500 dark:text-gray-400"><?= format_tanggal_id($rs['tanggal_masuk']) ?></td>
                                        <td class="px-5 py-3.5 text-sm text-gray-500 dark:text-gray-400"><?= format_tanggal_id($rs['tanggal_keluar']) ?></td>
                                        <td class="px-5 py-3.5 text-sm capitalize">
                                            <span class="rounded-lg bg-blue-50 px-2 py-0.5 text-xs font-medium text-blue-600 dark:bg-blue-500/15 dark:text-blue-400"><?= e($rs['status_sewa']) ?></span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="7" class="px-5 py-6 text-center text-sm text-gray-500 dark:text-gray-400">Belum ada kontrak sewa.</td>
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
