<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/auth.php';

cek_akses(['admin']);
require_admin();

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    if (require_db_for_post()) {
        try {
            if (isset($_POST['simpan_sewa'])) {
                $idPenyewa    = (int) ($_POST['id_penyewa'] ?? 0);
                $idKamar      = (int) ($_POST['id_kamar'] ?? 0);
                $hargaSewa    = (float) ($_POST['harga_sewa'] ?? 0);
                $durasiSewa   = max(1, (int) ($_POST['durasi_sewa'] ?? 1));
                $tanggalMasuk = trim($_POST['tanggal_masuk'] ?? '');
                $tanggalKeluar = trim($_POST['tanggal_keluar'] ?? '');
                $statusSewa   = trim($_POST['status_sewa'] ?? 'aktif');

                if ($hargaSewa <= 0 && $idKamar > 0) {
                    $kamarRow = db_fetch_one('SELECT harga_perbulan FROM kamar WHERE id_kamar = ? LIMIT 1', [$idKamar]);
                    if ($kamarRow) {
                        $hargaSewa = (float) $kamarRow['harga_perbulan'];
                    }
                }

                if ($idPenyewa <= 0 || $idKamar <= 0 || $hargaSewa <= 0 || $tanggalMasuk === '' || $tanggalKeluar === '') {
                    set_flash('error', 'Lengkapi semua data sewa dengan benar.');
                } else {
                    db()->beginTransaction();
                    $stmt = db()->prepare(
                        'INSERT INTO sewa (id_penyewa, id_kamar, harga_sewa, durasi_sewa, tanggal_masuk, tanggal_keluar, status_sewa)
                         VALUES (?, ?, ?, ?, ?, ?, ?)'
                    );
                    $stmt->execute([$idPenyewa, $idKamar, $hargaSewa, $durasiSewa, $tanggalMasuk, $tanggalKeluar, $statusSewa]);

                    if ($statusSewa === 'aktif') {
                        $stmtUpd = db()->prepare("UPDATE kamar SET status = 'terisi' WHERE id_kamar = ?");
                        $stmtUpd->execute([$idKamar]);
                    }
                    db()->commit();
                    set_flash('success', 'Data transaksi sewa berhasil disimpan.');
                }
            } elseif (isset($_POST['hapus_sewa'])) {
                $idSewa = (int) ($_POST['id_sewa'] ?? 0);
                if ($idSewa > 0) {
                    $stmt = db()->prepare('DELETE FROM sewa WHERE id_sewa = ?');
                    $stmt->execute([$idSewa]);
                    set_flash('success', 'Data sewa berhasil dihapus.');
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

$daftarPenyewa = db_fetch_all('SELECT id_penyewa, nama FROM penyewa ORDER BY nama ASC');
$daftarKamar   = db_fetch_all(
    'SELECT k.id_kamar, k.no_kamar, k.harga_perbulan, k.status, l.no_lantai
     FROM kamar k
     LEFT JOIN lantai l ON l.id_lantai = k.id_lantai
     ORDER BY k.no_kamar ASC'
);
$daftarSewa = db_fetch_all(
    'SELECT s.id_sewa, s.harga_sewa, s.durasi_sewa, s.tanggal_masuk, s.tanggal_keluar, s.status_sewa,
            p.nama AS nama_penyewa, k.no_kamar
     FROM sewa s
     LEFT JOIN penyewa p ON p.id_penyewa = s.id_penyewa
     LEFT JOIN kamar k ON k.id_kamar = s.id_kamar
     ORDER BY s.id_sewa DESC'
);

// === LOGIKA PAGINATION ===
$limit      = 10; // Jumlah data per halaman
$totalData  = (int) db()->query('SELECT COUNT(*) FROM sewa')->fetchColumn();
$totalPages = max(1, (int) ceil($totalData / $limit));
$page       = isset($_GET['page']) ? max(1, min($totalPages, (int) $_GET['page'])) : 1;
$offset     = ($page - 1) * $limit;

$stmtSewa = db()->prepare(
    'SELECT s.id_sewa, s.harga_sewa, s.durasi_sewa, s.tanggal_masuk, s.tanggal_keluar, s.status_sewa,
            p.nama AS nama_penyewa, k.no_kamar
     FROM sewa s
     LEFT JOIN penyewa p ON p.id_penyewa = s.id_penyewa
     LEFT JOIN kamar k ON k.id_kamar = s.id_kamar
     ORDER BY s.id_sewa DESC
     LIMIT :limit OFFSET :offset'
);
$stmtSewa->bindValue(':limit', $limit, PDO::PARAM_INT);
$stmtSewa->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmtSewa->execute();
$daftarSewa = $stmtSewa->fetchAll(PDO::FETCH_ASSOC);

$pageTitle = "Data Sewa";
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/sidebar.php';
include __DIR__ . '/../includes/topbar.php';
?>

<!-- MAIN CONTENT -->
<main>
    <!-- Form Tambah Sewa -->
    <div class="m-5 rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/3">
        <div class="px-6 py-5">
            <h3 class="text-base font-medium text-gray-800 dark:text-white/90">Form Data Sewa</h3>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Silakan buat data sewa</p>
        </div>

        <div class="border-t border-gray-100 p-4 sm:p-6 dark:border-gray-800">
            <form action="" method="POST" class="space-y-5">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <!-- Pilih Penyewa -->
                    <div>
                        <label for="id_penyewa" class="block text-sm font-medium text-gray-700 mb-1">Penyewa</label>
                        <select id="id_penyewa" name="id_penyewa" required
                            class="h-11 w-full appearance-none rounded-[10px] border border-gray-300 bg-white px-4 py-2.5 pr-10 text-sm font-normal text-gray-800 shadow-theme-xs outline-hidden transition-colors focus:border-brand-300 focus:ring-3 focus:ring-brand-500/20 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:focus:border-brand-500/40">
                            <option value="" selected disabled>Pilih Penyewa</option>
                            <?php foreach ($daftarPenyewa as $p): ?>
                                <option value="<?= (int) $p['id_penyewa'] ?>"><?= e($p['nama']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Pilih Kamar -->
                    <div>
                        <label for="id_kamar" class="block text-sm font-medium text-gray-700 mb-1">Pilih Kamar</label>
                        <select id="id_kamar" name="id_kamar" required
                            class="h-11 w-full appearance-none rounded-[10px] border border-gray-300 bg-white px-4 py-2.5 pr-10 text-sm font-normal text-gray-800 shadow-theme-xs outline-hidden transition-colors focus:border-brand-300 focus:ring-3 focus:ring-brand-500/20 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:focus:border-brand-500/40">
                            <option value="" selected disabled>Pilih Kamar</option>
                            <?php foreach ($daftarKamar as $k): ?>
                                <option value="<?= (int) $k['id_kamar'] ?>" data-harga="<?= (int) $k['harga_perbulan'] ?>">
                                    <?= e($k['no_kamar']) ?> - <?= e($k['no_lantai'] ?? '-') ?> (<?= format_rupiah($k['harga_perbulan']) ?>/bln)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Harga Sewa Per Bulan (Otomatis & Readonly) -->
                    <div>
                        <label for="harga_sewa_tampil" class="block text-sm font-medium text-gray-700 mb-1">
                            Harga Sewa / Bulan
                        </label>
                        <!-- Input tampilan berformat Rupiah -->
                        <input type="text" id="harga_sewa_tampil" placeholder="Otomatis terisi saat pilih kamar" readonly
                            class="h-11 w-full appearance-none rounded-[10px] border border-gray-300 bg-white px-4 py-2.5 pr-10 text-sm font-normal text-gray-800 shadow-theme-xs outline-hidden transition-colors focus:border-brand-300 focus:ring-3 focus:ring-brand-500/20 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:focus:border-brand-500/40">
                        <!-- Input hidden untuk menyimpan angka murni (misal: 850000) yang nanti masuk ke database -->
                        <input type="hidden" id="harga_sewa" name="harga_sewa">
                    </div>

                    <!-- Durasi Sewa (Bulan) -->
                    <div>
                        <label for="durasi_sewa" class="block text-sm font-medium text-gray-700 mb-1">Durasi Sewa (Bulan)</label>
                        <input type="number" id="durasi_sewa" name="durasi_sewa" min="1" value="1" required
                            class="h-11 w-full appearance-none rounded-[10px] border border-gray-300 bg-white px-4 py-2.5 pr-10 text-sm font-normal text-gray-800 shadow-theme-xs outline-hidden transition-colors focus:border-brand-300 focus:ring-3 focus:ring-brand-500/20 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:focus:border-brand-500/40">
                    </div>

                    <!-- Tanggal Masuk -->
                    <div>
                        <label for="tanggal_masuk" class="block text-sm font-medium text-gray-700 mb-1">Tanggal Masuk</label>
                        <input type="date" id="tanggal_masuk" name="tanggal_masuk" required
                            class="h-11 w-full appearance-none rounded-[10px] border border-gray-300 bg-white px-4 py-2.5 pr-10 text-sm font-normal text-gray-800 shadow-theme-xs outline-hidden transition-colors focus:border-brand-300 focus:ring-3 focus:ring-brand-500/20 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:focus:border-brand-500/40">
                    </div>

                    <!-- Tanggal Keluar -->
                    <div>
                        <label for="tanggal_keluar" class="block text-sm font-medium text-gray-700 mb-1">Tanggal Keluar</label>
                        <input type="date" id="tanggal_keluar" name="tanggal_keluar" required
                            class="h-11 w-full appearance-none rounded-[10px] border border-gray-300 bg-white px-4 py-2.5 pr-10 text-sm font-normal text-gray-800 shadow-theme-xs outline-hidden transition-colors focus:border-brand-300 focus:ring-3 focus:ring-brand-500/20 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:focus:border-brand-500/40">
                    </div>

                    <!-- Status Sewa -->
                    <div class="md:col-span-2">
                        <label for="status_sewa" class="block text-sm font-medium text-gray-700 mb-1">Status Sewa</label>
                        <select id="status_sewa" name="status_sewa" required
                            class="h-11 w-full appearance-none rounded-[10px] border border-gray-300 bg-white px-4 py-2.5 pr-10 text-sm font-normal text-gray-800 shadow-theme-xs outline-hidden transition-colors focus:border-brand-300 focus:ring-3 focus:ring-brand-500/20 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:focus:border-brand-500/40">
                            <option value="aktif" selected>Aktif</option>
                            <option value="selesai">Selesai</option>
                            <option value="batal">Batal</option>
                        </select>
                    </div>
                </div>

                <div class="mt-6 flex items-center justify-end gap-3">
                    <button type="reset"
                        class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-lg transition cursor-pointer">
                        Reset
                    </button>
                    <button type="submit" name="simpan_sewa"
                        class="px-4 py-2 text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 rounded-lg shadow-sm transition cursor-pointer">
                        Simpan Data Sewa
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

    <!-- TABLES -->
    <!-- Tabel Sewa -->
    <div class="m-5 rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/3">
        <div class="px-6 py-5">
            <h3 id="card-title" class="text-base font-medium text-gray-800 dark:text-white/90">Tabel Sewa</h3>
            <p id="card-desc" class="mt-1 text-sm text-gray-500 dark:text-gray-400">Daftar transaksi penyewaan kamar kos.</p>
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
                                    Nama Penyewa
                                </th>
                                <th class="px-5 py-3 text-start text-xs font-medium whitespace-nowrap text-gray-500 sm:px-6 dark:text-gray-400">
                                    Kamar
                                </th>
                                <th class="px-5 py-3 text-start text-xs font-medium whitespace-nowrap text-gray-500 sm:px-6 dark:text-gray-400">
                                    Harga Sewa
                                </th>
                                <th class="px-5 py-3 text-start text-xs font-medium whitespace-nowrap text-gray-500 sm:px-6 dark:text-gray-400">
                                    Durasi Sewa
                                </th>
                                <th class="px-5 py-3 text-start text-xs font-medium whitespace-nowrap text-gray-500 sm:px-6 dark:text-gray-400">
                                    Tanggal Masuk
                                </th>
                                <th class="px-5 py-3 text-start text-xs font-medium whitespace-nowrap text-gray-500 sm:px-6 dark:text-gray-400">
                                    Tanggal Keluar
                                </th>
                                <th class="px-5 py-3 text-start text-xs font-medium whitespace-nowrap text-gray-500 sm:px-6 dark:text-gray-400">
                                    Status Sewa
                                </th>
                                <th class="px-5 py-3 text-start text-xs font-medium whitespace-nowrap text-gray-500 sm:px-6 dark:text-gray-400">
                                    Aksi
                                </th>
                            </tr>
                        </thead>
                        <tbody id="table-body" class="divide-y divide-gray-100 dark:divide-white/5">
                            <?php if (!empty($daftarSewa)): ?>
                                <?php foreach ($daftarSewa as $i => $s): ?>
                                    <?php
                                    $statusCls = match ($s['status_sewa']) {
                                        'aktif' => 'bg-green-50 text-green-600 dark:bg-green-500/15 dark:text-green-400',
                                        'batal' => 'bg-red-50 text-red-600 dark:bg-red-500/15 dark:text-red-400',
                                        default => 'bg-gray-100 text-gray-600 dark:bg-white/10 dark:text-gray-300',
                                    };
                                    ?>
                                    <tr class="transition hover:bg-gray-50/50 dark:hover:bg-white/2">
                                        <td class="px-5 py-4 text-start text-sm whitespace-nowrap text-gray-500 sm:px-6 dark:text-gray-400">
                                            <?= $offset + $i + 1 ?>
                                        </td>
                                        <td class="px-5 py-4 text-start text-sm font-medium whitespace-nowrap text-gray-800 sm:px-6 dark:text-white/90">
                                            <?= e($s['nama_penyewa'] ?? '-') ?>
                                        </td>
                                        <td class="px-5 py-4 text-start text-sm whitespace-nowrap text-gray-500 sm:px-6 dark:text-gray-400">
                                            <?= e($s['no_kamar'] ?? '-') ?>
                                        </td>
                                        <td class="px-5 py-4 text-start text-sm whitespace-nowrap text-gray-500 sm:px-6 dark:text-gray-400">
                                            <?= format_rupiah($s['harga_sewa']) ?>
                                        </td>
                                        <td class="px-5 py-4 text-start text-sm whitespace-nowrap text-gray-500 sm:px-6 dark:text-gray-400">
                                            <?= (int) $s['durasi_sewa'] ?> Bulan
                                        </td>
                                        <td class="px-5 py-4 text-start text-sm whitespace-nowrap text-gray-500 sm:px-6 dark:text-gray-400">
                                            <?= format_tanggal_id($s['tanggal_masuk']) ?>
                                        </td>
                                        <td class="px-5 py-4 text-start text-sm whitespace-nowrap text-gray-500 sm:px-6 dark:text-gray-400">
                                            <?= format_tanggal_id($s['tanggal_keluar']) ?>
                                        </td>
                                        <td class="px-5 py-4 text-start text-sm whitespace-nowrap text-gray-500 sm:px-6 dark:text-gray-400">
                                            <span class="inline-flex items-center rounded-lg px-2 py-0.5 text-xs font-medium capitalize <?= $statusCls ?>">
                                                <?= e($s['status_sewa']) ?>
                                            </span>
                                        </td>
                                        <td class="px-5 py-4 text-start text-sm whitespace-nowrap text-gray-500 sm:px-6 dark:text-gray-400">
                                            <div class="flex items-center gap-2">
                                                <a href="edit_sewa.php?id=<?= (int) $s['id_sewa'] ?>"
                                                    class="rounded-lg bg-amber-50 px-2.5 py-1 text-xs font-medium text-amber-700 hover:bg-amber-100 dark:bg-amber-500/15 dark:text-amber-400">
                                                    Edit
                                                </a>
                                                <form action="" method="POST" onsubmit="return confirm('Hapus data sewa ini?');" class="inline">
                                                    <input type="hidden" name="id_sewa" value="<?= (int) $s['id_sewa'] ?>">
                                                    <button type="submit" name="hapus_sewa"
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
                                    <td colspan="9" class="px-5 py-6 text-center text-sm text-gray-500 dark:text-gray-400">
                                        Belum ada data transaksi sewa di database.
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
                    $endItem   = min($offset + count($daftarSewa), $totalData);
                    ?>
                    <div class="flex flex-col items-center justify-between gap-4 sm:flex-row m-5">
                        <p class="text-sm text-gray-500 dark:text-gray-400">
                            Menampilkan <span class="font-medium text-gray-800 dark:text-white/90"><?= $startItem ?></span> -
                            <span class="font-medium text-gray-800 dark:text-white/90"><?= $endItem ?></span> dari
                            <span class="font-medium text-gray-800 dark:text-white/90"><?= $totalData ?></span> data
                        </p>

                        <div class="flex items-center gap-1.5">
                            <!-- Tombol Prev -->
                            <?php if ($page > 1): ?>
                                <a href="?page=<?= $page - 1 ?>"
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
                                <a href="?page=<?= $pNum ?>"
                                    class="rounded-lg px-3 py-1.5 text-sm font-medium transition <?= $pNum === $page
                                                                                                        ? 'bg-blue-600 text-white'
                                                                                                        : 'border border-gray-300 bg-white text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-white/5' ?>">
                                    <?= $pNum ?>
                                </a>
                            <?php endfor; ?>

                            <!-- Tombol Next -->
                            <?php if ($page < $totalPages): ?>
                                <a href="?page=<?= $page + 1 ?>"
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

<?php include __DIR__ . '/../includes/footer.php';
