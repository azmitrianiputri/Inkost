<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/auth.php';

cek_akses(['penyewa']);
$idPenyewa = require_penyewa();

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST' && isset($_POST['kirim_pembayaran'])) {
    if (require_db_for_post()) {
        try {
            $idTagihan    = (int) ($_POST['id_tagihan'] ?? 0);
            $tanggalBayar = trim($_POST['tanggal_bayar'] ?? '');
            $jumlahBayar  = (float) ($_POST['jumlah_bayar'] ?? 0);
            $metodeBayar  = trim($_POST['metode_bayar'] ?? 'transfer');
            $buktiPath    = null;

            // Pastikan tagihan benar milik penyewa yang sedang login
            $milikSendiri = db_fetch_one(
                'SELECT t.id_tagihan FROM tagihan t INNER JOIN sewa s ON s.id_sewa = t.id_sewa WHERE t.id_tagihan = ? AND s.id_penyewa = ? LIMIT 1',
                [$idTagihan, $idPenyewa]
            );

            if (!$milikSendiri) {
                set_flash('error', 'Tagihan tidak valid.');
                redirect_self();
            }

            if (!empty($_FILES['bukti_bayar']['name']) && $_FILES['bukti_bayar']['error'] === UPLOAD_ERR_OK) {
                $ext = strtolower(pathinfo($_FILES['bukti_bayar']['name'], PATHINFO_EXTENSION));
                if (!in_array($ext, ['jpg', 'jpeg', 'png', 'pdf'], true)) {
                    set_flash('error', 'Format file bukti harus JPG, PNG, atau PDF.');
                    redirect_self();
                }
                $uploadDir = __DIR__ . '/../uploads/bukti';
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0755, true);
                }
                $fileName = 'bukti_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
                if (move_uploaded_file($_FILES['bukti_bayar']['tmp_name'], $uploadDir . '/' . $fileName)) {
                    $buktiPath = 'uploads/bukti/' . $fileName;
                }
            }

            if ($idTagihan <= 0 || $tanggalBayar === '' || $jumlahBayar <= 0) {
                set_flash('error', 'Pilih tagihan, tanggal bayar, dan jumlah bayar dengan benar.');
            } else {
                $tanggalFull = strlen($tanggalBayar) === 10 ? $tanggalBayar . ' ' . date('H:i:s') : $tanggalBayar;
                $stmt = db()->prepare(
                    'INSERT INTO pembayaran (id_tagihan, id_admin, tanggal_bayar, jumlah_bayar, metode_bayar, bukti_bayar)
                     VALUES (?, NULL, ?, ?, ?, ?)'
                );
                $stmt->execute([$idTagihan, $tanggalFull, $jumlahBayar, $metodeBayar, $buktiPath]);
                set_flash('success', 'Konfirmasi pembayaran berhasil dikirim. Menunggu verifikasi Admin.');
            }
        } catch (PDOException $e) {
            set_flash('error', 'Gagal mengirim pembayaran: ' . $e->getMessage());
        }
    }
    redirect_self();
}

$selectedTagihan = (int) ($_GET['id_tagihan'] ?? 0);

$tagihanBelumLunas = db_fetch_all(
    "SELECT t.id_tagihan, t.keterangan_tagihan, t.nominal_tagihan, COALESCE(t.total_bayar, 0) AS total_bayar,
            (t.nominal_tagihan - COALESCE(t.total_bayar, 0)) AS sisa_tagihan, k.no_kamar
     FROM tagihan t
     INNER JOIN sewa s ON s.id_sewa = t.id_sewa
     LEFT JOIN kamar k ON k.id_kamar = s.id_kamar
     WHERE s.id_penyewa = ? AND t.status_tagihan != 'lunas'
     ORDER BY t.jatuh_tempo ASC",
    [$idPenyewa]
);

$semuaTagihan = db_fetch_all(
    'SELECT t.*, k.no_kamar
     FROM tagihan t
     INNER JOIN sewa s ON s.id_sewa = t.id_sewa
     LEFT JOIN kamar k ON k.id_kamar = s.id_kamar
     WHERE s.id_penyewa = ?
     ORDER BY t.jatuh_tempo DESC, t.id_tagihan DESC',
    [$idPenyewa]
);

$riwayatPembayaran = db_fetch_all(
    'SELECT pb.*, t.keterangan_tagihan, a.nama AS nama_admin
     FROM pembayaran pb
     INNER JOIN tagihan t ON t.id_tagihan = pb.id_tagihan
     INNER JOIN sewa s ON s.id_sewa = t.id_sewa
     LEFT JOIN admin a ON a.id_admin = pb.id_admin
     WHERE s.id_penyewa = ?
     ORDER BY pb.tanggal_bayar DESC, pb.id_pembayaran DESC',
    [$idPenyewa]
);

$pembayaranPerTagihan = [];
foreach ($riwayatPembayaran as $pbRow) {
    $tid = (int) ($pbRow['id_tagihan'] ?? 0);
    if ($tid > 0) {
        $pembayaranPerTagihan[$tid][] = $pbRow;
    }
}

$pageTitle = "Tagihan & Pembayaran Saya";
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/sidebar.php';
include __DIR__ . '/../includes/topbar.php';
?>

<!-- MAIN CONTENT -->
<main>
    <!-- Form Upload Pembayaran -->
    <div class="m-5 rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/3">
        <div class="px-6 py-5">
            <h3 class="text-base font-medium text-gray-800 dark:text-white/90">Konfirmasi Pembayaran Tagihan</h3>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Pilih tagihan yang ingin dibayar dan unggah bukti transfer agar diverifikasi Admin.</p>
        </div>

        <div class="border-t border-gray-100 p-4 sm:p-6 dark:border-gray-800">
            <?php if (!empty($tagihanBelumLunas)): ?>
                <form action="" method="POST" enctype="multipart/form-data" class="space-y-5">
                    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">
                        <div class="sm:col-span-2 lg:col-span-1">
                            <label for="id_tagihan" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                                Pilih Tagihan
                            </label>
                            <select id="id_tagihan" name="id_tagihan" required
                                class="h-11 w-full rounded-[10px] border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 outline-hidden focus:border-blue-500 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                                <option value="" disabled <?= $selectedTagihan === 0 ? 'selected' : '' ?>>Pilih Tagihan</option>
                                <?php foreach ($tagihanBelumLunas as $tb): ?>
                                    <?php $sisa = max(0, (float) $tb['sisa_tagihan']); ?>
                                    <option value="<?= (int) $tb['id_tagihan'] ?>" data-nominal="<?= (int) $sisa ?>"
                                        <?= $selectedTagihan === (int) $tb['id_tagihan'] ? 'selected' : '' ?>>
                                        Kamar <?= e($tb['no_kamar'] ?? '-') ?> • <?= e($tb['keterangan_tagihan']) ?> (Sisa <?= format_rupiah($sisa) ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div>
                            <label for="tanggal_bayar" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                                Tanggal Bayar
                            </label>
                            <input type="date" id="tanggal_bayar" name="tanggal_bayar" value="<?= date('Y-m-d') ?>" required
                                class="h-11 w-full rounded-[10px] border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 outline-hidden focus:border-blue-500 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" />
                        </div>

                        <div>
                            <label for="jumlah_bayar" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                                Jumlah Bayar (Rp)
                            </label>
                            <input type="number" id="jumlah_bayar" name="jumlah_bayar" min="1" placeholder="Masukkan nominal transfer" required
                                class="h-11 w-full rounded-[10px] border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 outline-hidden focus:border-blue-500 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" />
                        </div>

                        <div>
                            <label for="metode_bayar" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                                Metode Pembayaran
                            </label>
                            <select id="metode_bayar" name="metode_bayar" required
                                class="h-11 w-full rounded-[10px] border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 outline-hidden focus:border-blue-500 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                                <option value="transfer">Transfer Bank</option>
                                <option value="qris">QRIS</option>
                                <option value="tunai">Tunai</option>
                            </select>
                        </div>

                        <div class="sm:col-span-2">
                            <label for="bukti_bayar" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                                Upload Bukti Transfer / Struk (JPG / PNG / PDF)
                            </label>
                            <input type="file" id="bukti_bayar" name="bukti_bayar" accept=".jpg,.jpeg,.png,.pdf" required
                                class="h-11 w-full rounded-[10px] border border-gray-300 bg-white px-3 py-2 text-sm text-gray-800 file:mr-3 file:rounded-lg file:border-0 file:bg-blue-50 file:px-3 file:py-1 file:text-xs file:font-medium file:text-blue-600 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:file:bg-blue-500/15 dark:file:text-blue-400" />
                        </div>
                    </div>

                    <div class="flex items-center justify-end gap-3 pt-2">
                        <button type="submit" name="kirim_pembayaran"
                            class="rounded-[10px] bg-blue-600 px-5 py-2.5 text-sm font-medium text-white transition hover:bg-blue-700">
                            Kirim Bukti Pembayaran
                        </button>
                    </div>
                </form>
            <?php else: ?>
                <div class="rounded-xl border border-green-200 bg-green-50/70 px-4 py-3 text-sm text-green-700 dark:border-green-500/30 dark:bg-green-500/10 dark:text-green-400">
                    Semua tagihan Anda saat ini sudah lunas. Tidak ada tagihan tertunda.
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Tabel Daftar Tagihan Saya -->
    <div class="m-5 rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/3">
        <div class="px-6 py-5">
            <h3 class="text-base font-medium text-gray-800 dark:text-white/90">Daftar Tagihan Saya</h3>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Rincian tagihan sewa kamar Anda.</p>
        </div>
        <div class="border-t border-gray-100 p-4 sm:p-6 dark:border-gray-800">
            <div class="overflow-hidden rounded-xl border border-gray-200 bg-white dark:border-white/5 dark:bg-white/3">
                <div class="max-w-full overflow-x-auto">
                    <table class="min-w-full">
                        <thead class="border-b border-gray-100 dark:border-white/5">
                            <tr>
                                <th class="px-4 py-2.5 text-start text-[11px] font-medium whitespace-nowrap text-gray-500 dark:text-gray-400">No</th>
                                <th class="px-4 py-2.5 text-start text-[11px] font-medium text-gray-500 dark:text-gray-400">Keterangan</th>
                                <th class="px-4 py-2.5 text-start text-[11px] font-medium whitespace-nowrap text-gray-500 dark:text-gray-400">Nominal</th>
                                <th class="px-4 py-2.5 text-start text-[11px] font-medium whitespace-nowrap text-gray-500 dark:text-gray-400">Terbayar</th>
                                <th class="px-4 py-2.5 text-start text-[11px] font-medium whitespace-nowrap text-gray-500 dark:text-gray-400">Sisa Bayar</th>
                                <th class="px-4 py-2.5 text-start text-[11px] font-medium whitespace-nowrap text-gray-500 dark:text-gray-400">Jatuh Tempo</th>
                                <th class="px-4 py-2.5 text-start text-[11px] font-medium whitespace-nowrap text-gray-500 dark:text-gray-400">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-white/5">
                            <?php if (!empty($semuaTagihan)): ?>
                                <?php foreach ($semuaTagihan as $i => $t): ?>
                                    <?php
                                    $tid       = (int) $t['id_tagihan'];
                                    $nominal   = (float) ($t['nominal_tagihan'] ?? 0);
                                    $terbayar  = (float) ($t['total_bayar'] ?? 0);
                                    $sisaBayar = max(0, $nominal - $terbayar);

                                    $isLunas   = ($t['status_tagihan'] === 'lunas' || $sisaBayar <= 0);
                                    $isOverdue = (!$isLunas && strtotime($t['jatuh_tempo']) < strtotime(date('Y-m-d')));

                                    if ($isLunas) {
                                        $sText = 'Lunas';
                                        $sCls  = 'bg-green-50 text-green-600 dark:bg-green-500/15 dark:text-green-400';
                                    } elseif ($isOverdue) {
                                        $sText = 'Jatuh Tempo';
                                        $sCls  = 'bg-red-50 text-red-600 dark:bg-red-500/15 dark:text-red-400';
                                    } elseif ($t['status_tagihan'] === 'cicil') {
                                        $sText = 'Cicil';
                                        $sCls  = 'bg-blue-50 text-blue-600 dark:bg-blue-500/15 dark:text-blue-400';
                                    } else {
                                        $sText = 'Belum Lunas';
                                        $sCls  = 'bg-amber-50 text-amber-600 dark:bg-amber-500/15 dark:text-orange-400';
                                    }

                                    $listBayar = $pembayaranPerTagihan[$tid] ?? [];
                                    $noKamarLabel = !empty($t['no_kamar']) ? 'Kamar ' . trim((string) $t['no_kamar']) : '-';
                                    $ketBersih = preg_replace('/\s*-\s*Kamar\s+' . preg_quote((string) ($t['no_kamar'] ?? ''), '/') . '$/i', '', (string) $t['keterangan_tagihan']);
                                    ?>
                                    <tr class="align-top">
                                        <td class="px-4 py-3 text-xs whitespace-nowrap text-gray-500 dark:text-gray-400"><?= $i + 1 ?></td>
                                        <td class="px-4 py-3 text-xs text-gray-800 dark:text-white/90">
                                            <div class="font-semibold">
                                                <?= e($noKamarLabel) ?> &bull; <?= e($ketBersih) ?>
                                            </div>

                                            <?php if (!empty($listBayar)): ?>
                                                <div class="mt-2 space-y-1.5">
                                                    <?php foreach ($listBayar as $itemBayar): ?>
                                                        <?php $isVerif = ($itemBayar['id_admin'] !== null); ?>
                                                        <div class="flex flex-wrap items-center justify-between gap-2 rounded-lg border border-gray-100 bg-gray-50/80 px-2.5 py-1.5 text-[11px] dark:border-white/5 dark:bg-white/[0.02]">
                                                            <div class="flex flex-wrap items-center gap-1.5">
                                                                <span class="text-gray-500 dark:text-gray-400"><?= format_tanggal_id($itemBayar['tanggal_bayar']) ?></span>
                                                                <span class="text-gray-300 dark:text-gray-600">&bull;</span>
                                                                <span class="font-semibold text-gray-800 dark:text-white/90"><?= format_rupiah($itemBayar['jumlah_bayar']) ?></span>
                                                                <span class="rounded bg-gray-200/70 px-1.5 py-0.5 text-[10px] font-medium uppercase text-gray-600 dark:bg-white/10 dark:text-gray-300">
                                                                    <?= e($itemBayar['metode_bayar']) ?>
                                                                </span>
                                                            </div>
                                                            <span class="whitespace-nowrap font-medium <?= $isVerif ? 'text-green-600 dark:text-green-400' : 'text-amber-600 dark:text-orange-400' ?>">
                                                                <?= $isVerif ? 'Terverifikasi' : 'Menunggu Verifikasi' ?>
                                                            </span>
                                                        </div>
                                                    <?php endforeach; ?>
                                                </div>
                                            <?php endif; ?>
                                        </td>
                                        <td class="px-4 py-3 text-xs whitespace-nowrap text-gray-800 dark:text-white/90"><?= format_rupiah($nominal) ?></td>
                                        <td class="px-4 py-3 text-xs whitespace-nowrap text-gray-500 dark:text-gray-400"><?= format_rupiah($terbayar) ?></td>
                                        <td class="px-4 py-3 text-xs whitespace-nowrap font-semibold <?= $sisaBayar > 0 ? 'text-amber-600 dark:text-orange-400' : 'text-green-600 dark:text-green-400' ?>">
                                            <?= format_rupiah($sisaBayar) ?>
                                        </td>
                                        <td class="px-4 py-3 text-xs whitespace-nowrap text-gray-500 dark:text-gray-400"><?= format_tanggal_id($t['jatuh_tempo']) ?></td>
                                        <td class="px-4 py-3 text-xs whitespace-nowrap">
                                            <span class="inline-flex items-center rounded-lg px-2.5 py-1 text-[11px] font-medium <?= $sCls ?>"><?= $sText ?></span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="7" class="px-4 py-6 text-center text-xs text-gray-500 dark:text-gray-400">Belum ada tagihan.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabel Riwayat Pembayaran Saya -->
    <div class="m-5 rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/3">
        <div class="px-6 py-5">
            <h3 class="text-base font-medium text-gray-800 dark:text-white/90">Riwayat Pembayaran</h3>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Pembayaran yang sudah Anda kirim dan status verifikasinya.</p>
        </div>
        <div class="border-t border-gray-100 p-4 sm:p-6 dark:border-gray-800">
            <div class="overflow-hidden rounded-xl border border-gray-200 bg-white dark:border-white/5 dark:bg-white/3">
                <div class="max-w-full overflow-x-auto">
                    <table class="min-w-full">
                        <thead class="border-b border-gray-100 dark:border-white/5">
                            <tr>
                                <th class="px-5 py-3 text-start text-xs font-medium text-gray-500 dark:text-gray-400">No</th>
                                <th class="px-5 py-3 text-start text-xs font-medium text-gray-500 dark:text-gray-400">Tanggal</th>
                                <th class="px-5 py-3 text-start text-xs font-medium text-gray-500 dark:text-gray-400">Tagihan</th>
                                <th class="px-5 py-3 text-start text-xs font-medium text-gray-500 dark:text-gray-400">Metode</th>
                                <th class="px-5 py-3 text-start text-xs font-medium text-gray-500 dark:text-gray-400">Jumlah</th>
                                <th class="px-5 py-3 text-start text-xs font-medium text-gray-500 dark:text-gray-400">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-white/5">
                            <?php if (!empty($riwayatPembayaran)): ?>
                                <?php foreach ($riwayatPembayaran as $i => $pb): ?>
                                    <?php $verif = ($pb['id_admin'] !== null); ?>
                                    <tr>
                                        <td class="px-5 py-3.5 text-sm text-gray-500 dark:text-gray-400"><?= $i + 1 ?></td>
                                        <td class="px-5 py-3.5 text-sm text-gray-500 dark:text-gray-400"><?= format_tanggal_id($pb['tanggal_bayar']) ?></td>
                                        <td class="px-5 py-3.5 text-sm font-medium text-gray-800 dark:text-white/90"><?= e($pb['keterangan_tagihan']) ?></td>
                                        <td class="px-5 py-3.5 text-sm text-gray-500 dark:text-gray-400"><?= strtoupper(e($pb['metode_bayar'])) ?></td>
                                        <td class="px-5 py-3.5 text-sm font-medium text-gray-800 dark:text-white/90"><?= format_rupiah($pb['jumlah_bayar']) ?></td>
                                        <td class="px-5 py-3.5 text-sm">
                                            <span class="inline-flex items-center rounded-lg px-2 py-0.5 text-xs font-medium <?= $verif ? 'bg-green-50 text-green-600 dark:bg-green-500/15 dark:text-green-400' : 'bg-amber-50 text-amber-600 dark:bg-amber-500/15 dark:text-orange-400' ?>">
                                                <?= $verif ? 'Terverifikasi (' . e($pb['nama_admin'] ?? 'Admin') . ')' : 'Menunggu Verifikasi' ?>
                                            </span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="px-5 py-6 text-center text-sm text-gray-500 dark:text-gray-400">Belum ada riwayat pembayaran.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</main>

<script>
    const selTag = document.getElementById('id_tagihan');
    const inpJml = document.getElementById('jumlah_bayar');
    if (selTag && inpJml) {
        const fillNominal = () => {
            const opt = selTag.options[selTag.selectedIndex];
            const nom = opt?.getAttribute('data-nominal');
            if (nom) inpJml.value = nom;
        };
        selTag.addEventListener('change', fillNominal);
        fillNominal();
    }
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>