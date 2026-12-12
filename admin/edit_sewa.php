<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/auth.php';

cek_akses(['admin']);
require_admin();

$idSewa = (int) ($_GET['id'] ?? $_POST['id_sewa'] ?? 0);
if ($idSewa <= 0) {
    set_flash('error', 'ID transaksi sewa tidak valid.');
    header('Location: sewa.php');
    exit;
}

$sewaLama = db_fetch_one('SELECT * FROM sewa WHERE id_sewa = ? LIMIT 1', [$idSewa]);
if (!$sewaLama) {
    set_flash('error', 'Data transaksi sewa tidak ditemukan.');
    header('Location: sewa.php');
    exit;
}

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    if (require_db_for_post()) {
        try {
            if (isset($_POST['update_sewa'])) {
                $idPenyewa      = (int) ($_POST['id_penyewa'] ?? 0);
                $idKamarBaru    = (int) ($_POST['id_kamar'] ?? 0);
                $hargaSewa      = (float) ($_POST['harga_sewa'] ?? 0);
                $durasiSewa     = max(1, (int) ($_POST['durasi_sewa'] ?? 1));
                $tanggalMasuk   = trim($_POST['tanggal_masuk'] ?? '');
                $tanggalKeluar  = trim($_POST['tanggal_keluar'] ?? '');
                $statusSewaBaru = trim($_POST['status_sewa'] ?? 'aktif');

                if ($hargaSewa <= 0 && $idKamarBaru > 0) {
                    $kamarRow = db_fetch_one('SELECT harga_perbulan FROM kamar WHERE id_kamar = ? LIMIT 1', [$idKamarBaru]);
                    if ($kamarRow) {
                        $hargaSewa = (float) $kamarRow['harga_perbulan'];
                    }
                }

                $allowedStatus = ['aktif', 'selesai', 'batal'];
                if (!in_array($statusSewaBaru, $allowedStatus, true)) {
                    $statusSewaBaru = 'aktif';
                }

                if ($idPenyewa <= 0 || $idKamarBaru <= 0 || $hargaSewa <= 0 || $tanggalMasuk === '' || $tanggalKeluar === '') {
                    set_flash('error', 'Lengkapi semua data sewa dengan benar.');
                } else {
                    db()->beginTransaction();

                    $stmt = db()->prepare(
                        'UPDATE sewa
                         SET id_penyewa = ?, id_kamar = ?, harga_sewa = ?, durasi_sewa = ?,
                             tanggal_masuk = ?, tanggal_keluar = ?, status_sewa = ?
                         WHERE id_sewa = ?'
                    );
                    $stmt->execute([
                        $idPenyewa,
                        $idKamarBaru,
                        $hargaSewa,
                        $durasiSewa,
                        $tanggalMasuk,
                        $tanggalKeluar,
                        $statusSewaBaru,
                        $idSewa,
                    ]);

                    $idKamarLama    = (int) $sewaLama['id_kamar'];
                    $statusSewaLama = (string) $sewaLama['status_sewa'];

                    // Jika kamar diganti dan sewa sebelumnya aktif, kembalikan kamar lama jadi 'tersedia'
                    // (kecuali status kamarnya 'perbaikan' atau masih ada sewa aktif lain)
                    if ($idKamarLama > 0 && $idKamarLama !== $idKamarBaru && $statusSewaLama === 'aktif') {
                        $kamarLama = db_fetch_one('SELECT status FROM kamar WHERE id_kamar = ? LIMIT 1', [$idKamarLama]);
                        $statusKamarLama = (string) ($kamarLama['status'] ?? '');

                        if ($statusKamarLama !== 'perbaikan') {
                            $masihAktif = db_fetch_one(
                                "SELECT COUNT(*) AS total FROM sewa WHERE id_kamar = ? AND status_sewa = 'aktif' AND id_sewa != ?",
                                [$idKamarLama, $idSewa]
                            );
                            if ((int) ($masihAktif['total'] ?? 0) === 0) {
                                $stmtTersedia = db()->prepare("UPDATE kamar SET status = 'tersedia' WHERE id_kamar = ?");
                                $stmtTersedia->execute([$idKamarLama]);
                            }
                        }
                    }

                    // Sinkronkan status kamar tujuan
                    if ($statusSewaBaru === 'aktif') {
                        $stmtTerisi = db()->prepare("UPDATE kamar SET status = 'terisi' WHERE id_kamar = ?");
                        $stmtTerisi->execute([$idKamarBaru]);
                    } elseif ($statusSewaLama === 'aktif' && in_array($statusSewaBaru, ['selesai', 'batal'], true)) {
                        $kamarBaru = db_fetch_one('SELECT status FROM kamar WHERE id_kamar = ? LIMIT 1', [$idKamarBaru]);
                        $statusKamarBaru = (string) ($kamarBaru['status'] ?? '');

                        if ($statusKamarBaru !== 'perbaikan') {
                            $masihAktif = db_fetch_one(
                                "SELECT COUNT(*) AS total FROM sewa WHERE id_kamar = ? AND status_sewa = 'aktif' AND id_sewa != ?",
                                [$idKamarBaru, $idSewa]
                            );
                            if ((int) ($masihAktif['total'] ?? 0) === 0) {
                                $stmtTersedia = db()->prepare("UPDATE kamar SET status = 'tersedia' WHERE id_kamar = ?");
                                $stmtTersedia->execute([$idKamarBaru]);
                            }
                        }
                    }

                    db()->commit();
                    set_flash('success', 'Data transaksi sewa berhasil diperbarui.');
                    header('Location: sewa.php');
                    exit;
                }
            }
        } catch (PDOException $e) {
            if (db()->inTransaction()) {
                db()->rollBack();
            }
            set_flash('error', 'Terjadi kesalahan database: ' . $e->getMessage());
        }
    }
    header('Location: edit_sewa.php?id=' . $idSewa);
    exit;
}

$daftarPenyewa = db_fetch_all('SELECT id_penyewa, nama FROM penyewa ORDER BY nama ASC');
$daftarKamar   = db_fetch_all(
    'SELECT k.id_kamar, k.no_kamar, k.harga_perbulan, k.status, l.no_lantai
     FROM kamar k
     LEFT JOIN lantai l ON l.id_lantai = k.id_lantai
     ORDER BY k.no_kamar ASC'
);

$pageTitle = "Edit Data Sewa";
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/sidebar.php';
include __DIR__ . '/../includes/topbar.php';
?>

<!-- MAIN CONTENT -->
<main>
    <div class="m-5 rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/3">
        <div class="flex flex-wrap items-center justify-between gap-3 px-6 py-5">
            <div>
                <h3 class="text-base font-medium text-gray-800 dark:text-white/90">Edit Data Sewa</h3>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Perbarui informasi transaksi penyewaan kamar kos.</p>
            </div>
            <a href="sewa.php"
                class="rounded-lg bg-gray-100 px-3.5 py-2 text-sm font-medium text-gray-700 transition hover:bg-gray-200 dark:bg-white/10 dark:text-gray-300 dark:hover:bg-white/15">
                Kembali ke Data Sewa
            </a>
        </div>

        <div class="border-t border-gray-100 p-4 sm:p-6 dark:border-gray-800">
            <form action="edit_sewa.php?id=<?= (int) $idSewa ?>" method="POST" class="space-y-5">
                <input type="hidden" name="id_sewa" value="<?= (int) $sewaLama['id_sewa'] ?>">

                <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                    <!-- Pilih Penyewa -->
                    <div>
                        <label for="id_penyewa" class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">Penyewa</label>
                        <select id="id_penyewa" name="id_penyewa" required
                            class="h-11 w-full appearance-none rounded-[10px] border border-gray-300 bg-white px-4 py-2.5 pr-10 text-sm font-normal text-gray-800 shadow-theme-xs outline-hidden transition-colors focus:border-brand-300 focus:ring-3 focus:ring-brand-500/20 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:focus:border-brand-500/40">
                            <option value="" disabled>Pilih Penyewa</option>
                            <?php foreach ($daftarPenyewa as $p): ?>
                                <option value="<?= (int) $p['id_penyewa'] ?>" <?= (int) $p['id_penyewa'] === (int) $sewaLama['id_penyewa'] ? 'selected' : '' ?>>
                                    <?= e($p['nama']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Pilih Kamar -->
                    <div>
                        <label for="id_kamar" class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">Pilih Kamar</label>
                        <select id="id_kamar" name="id_kamar" required
                            class="h-11 w-full appearance-none rounded-[10px] border border-gray-300 bg-white px-4 py-2.5 pr-10 text-sm font-normal text-gray-800 shadow-theme-xs outline-hidden transition-colors focus:border-brand-300 focus:ring-3 focus:ring-brand-500/20 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:focus:border-brand-500/40">
                            <option value="" disabled>Pilih Kamar</option>
                            <?php foreach ($daftarKamar as $k): ?>
                                <option value="<?= (int) $k['id_kamar'] ?>"
                                    data-harga="<?= (int) $k['harga_perbulan'] ?>"
                                    <?= (int) $k['id_kamar'] === (int) $sewaLama['id_kamar'] ? 'selected' : '' ?>>
                                    <?= e($k['no_kamar']) ?> - <?= e($k['no_lantai'] ?? '-') ?> (<?= format_rupiah($k['harga_perbulan']) ?>/bln)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Harga Sewa Per Bulan (Otomatis & Readonly) -->
                    <div>
                        <label for="harga_sewa_tampil" class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">
                            Harga Sewa / Bulan
                        </label>
                        <input type="text" id="harga_sewa_tampil"
                            value="<?= e(format_rupiah($sewaLama['harga_sewa'])) ?>"
                            placeholder="Otomatis terisi saat pilih kamar" readonly
                            class="h-11 w-full appearance-none rounded-[10px] border border-gray-300 bg-gray-50 px-4 py-2.5 pr-10 text-sm font-normal text-gray-800 shadow-theme-xs outline-hidden transition-colors focus:border-brand-300 focus:ring-3 focus:ring-brand-500/20 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:focus:border-brand-500/40">
                        <input type="hidden" id="harga_sewa" name="harga_sewa" value="<?= e((string) $sewaLama['harga_sewa']) ?>">
                    </div>

                    <!-- Durasi Sewa (Bulan) -->
                    <div>
                        <label for="durasi_sewa" class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">Durasi Sewa (Bulan)</label>
                        <input type="number" id="durasi_sewa" name="durasi_sewa" min="1"
                            value="<?= (int) $sewaLama['durasi_sewa'] ?>" required
                            class="h-11 w-full appearance-none rounded-[10px] border border-gray-300 bg-white px-4 py-2.5 pr-10 text-sm font-normal text-gray-800 shadow-theme-xs outline-hidden transition-colors focus:border-brand-300 focus:ring-3 focus:ring-brand-500/20 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:focus:border-brand-500/40">
                    </div>

                    <!-- Tanggal Masuk -->
                    <div>
                        <label for="tanggal_masuk" class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">Tanggal Masuk</label>
                        <input type="date" id="tanggal_masuk" name="tanggal_masuk"
                            value="<?= e($sewaLama['tanggal_masuk']) ?>" required
                            class="h-11 w-full appearance-none rounded-[10px] border border-gray-300 bg-white px-4 py-2.5 pr-10 text-sm font-normal text-gray-800 shadow-theme-xs outline-hidden transition-colors focus:border-brand-300 focus:ring-3 focus:ring-brand-500/20 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:focus:border-brand-500/40">
                    </div>

                    <!-- Tanggal Keluar -->
                    <div>
                        <label for="tanggal_keluar" class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">Tanggal Keluar</label>
                        <input type="date" id="tanggal_keluar" name="tanggal_keluar"
                            value="<?= e($sewaLama['tanggal_keluar']) ?>" required
                            class="h-11 w-full appearance-none rounded-[10px] border border-gray-300 bg-white px-4 py-2.5 pr-10 text-sm font-normal text-gray-800 shadow-theme-xs outline-hidden transition-colors focus:border-brand-300 focus:ring-3 focus:ring-brand-500/20 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:focus:border-brand-500/40">
                    </div>

                    <!-- Status Sewa -->
                    <div class="md:col-span-2">
                        <label for="status_sewa" class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">Status Sewa</label>
                        <select id="status_sewa" name="status_sewa" required
                            class="h-11 w-full appearance-none rounded-[10px] border border-gray-300 bg-white px-4 py-2.5 pr-10 text-sm font-normal text-gray-800 shadow-theme-xs outline-hidden transition-colors focus:border-brand-300 focus:ring-3 focus:ring-brand-500/20 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:focus:border-brand-500/40">
                            <option value="aktif" <?= $sewaLama['status_sewa'] === 'aktif' ? 'selected' : '' ?>>Aktif</option>
                            <option value="selesai" <?= $sewaLama['status_sewa'] === 'selesai' ? 'selected' : '' ?>>Selesai</option>
                            <option value="batal" <?= $sewaLama['status_sewa'] === 'batal' ? 'selected' : '' ?>>Batal</option>
                        </select>
                    </div>
                </div>

                <div class="mt-6 flex items-center justify-end gap-3">
                    <a href="sewa.php"
                        class="rounded-lg bg-gray-100 px-4 py-2 text-sm font-medium text-gray-700 transition hover:bg-gray-200 dark:bg-white/10 dark:text-gray-300 dark:hover:bg-white/15">
                        Batal
                    </a>
                    <button type="submit" name="update_sewa"
                        class="cursor-pointer rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white shadow-sm transition hover:bg-blue-700">
                        Simpan Perubahan
                    </button>
                </div>
            </form>

            <script>
                const selectKamar = document.getElementById('id_kamar');
                const inputHargaTampil = document.getElementById('harga_sewa_tampil');
                const inputHargaAsli = document.getElementById('harga_sewa');

                selectKamar.addEventListener('change', function() {
                    const selectedOption = this.options[this.selectedIndex];
                    const harga = selectedOption.getAttribute('data-harga');

                    if (harga) {
                        inputHargaAsli.value = harga;
                        inputHargaTampil.value = 'Rp ' + Number(harga).toLocaleString('id-ID');
                    } else {
                        inputHargaAsli.value = '';
                        inputHargaTampil.value = '';
                    }
                });
            </script>
        </div>
    </div>
</main>

<?php include __DIR__ . '/../includes/footer.php';