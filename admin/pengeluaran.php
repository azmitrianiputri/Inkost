<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/auth.php';

cek_akses(['admin']);
require_admin();

$currentAdminId = (int) ($_SESSION['id_admin'] ?? 1);

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    if (require_db_for_post()) {
        try {
            if (isset($_POST['simpan_pengeluaran'])) {
                $tanggal   = trim($_POST['tanggal_pengeluaran'] ?? '');
                $kategori  = trim($_POST['kategori'] ?? '');
                $nominal   = (float) ($_POST['nominal'] ?? 0);
                $deskripsi = trim($_POST['keterangan'] ?? '');
                $buktiPath = null;

                if (!empty($_FILES['bukti_pengeluaran']['name']) && $_FILES['bukti_pengeluaran']['error'] === UPLOAD_ERR_OK) {
                    $ext = strtolower(pathinfo($_FILES['bukti_pengeluaran']['name'], PATHINFO_EXTENSION));
                    if (!in_array($ext, ['jpg', 'jpeg', 'png', 'pdf'], true)) {
                        set_flash('error', 'Format file bukti harus JPG, PNG, atau PDF.');
                        redirect_self();
                    }
                    $uploadDir = __DIR__ . '/../uploads/pengeluaran';
                    if (!is_dir($uploadDir)) {
                        mkdir($uploadDir, 0755, true);
                    }
                    $fileName = 'nota_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
                    if (move_uploaded_file($_FILES['bukti_pengeluaran']['tmp_name'], $uploadDir . '/' . $fileName)) {
                        $buktiPath = 'uploads/pengeluaran/' . $fileName;
                    }
                }

                if ($tanggal === '' || $kategori === '' || $nominal <= 0 || $deskripsi === '') {
                    set_flash('error', 'Lengkapi semua data pengeluaran dengan benar.');
                } else {
                    db()->beginTransaction();
                    $stmt = db()->prepare(
                        'INSERT INTO pengeluaran (id_admin, tanggal_pengeluaran, kategori, deskripsi, nominal, bukti_pengeluaran)
                         VALUES (?, ?, ?, ?, ?, ?)'
                    );
                    $stmt->execute([$currentAdminId, $tanggal, $kategori, $deskripsi, $nominal, $buktiPath]);
                    $newPengeluaranId = (int) db()->lastInsertId();

                    $kodeBeban = '513';
                    if (stripos($kategori, 'Listrik') !== false || stripos($kategori, 'Utilitas') !== false) {
                        $kodeBeban = '511';
                    } elseif (stripos($kategori, 'Internet') !== false || stripos($kategori, 'WiFi') !== false) {
                        $kodeBeban = '512';
                    }

                    buat_jurnal_otomatis(
                        $tanggal,
                        $kategori . ': ' . $deskripsi,
                        [
                            ['kode' => $kodeBeban, 'debit' => $nominal, 'kredit' => 0],
                            ['kode' => '111', 'debit' => 0, 'kredit' => $nominal],
                        ],
                        null,
                        null,
                        $newPengeluaranId
                    );
                    db()->commit();
                    set_flash('success', 'Data pengeluaran dan jurnal beban berhasil disimpan.');
                }
            } elseif (isset($_POST['hapus_pengeluaran'])) {
                $idPengeluaran = (int) ($_POST['id_pengeluaran'] ?? 0);
                if ($idPengeluaran > 0) {
                    $stmt = db()->prepare('DELETE FROM pengeluaran WHERE id_pengeluaran = ?');
                    $stmt->execute([$idPengeluaran]);
                    set_flash('success', 'Data pengeluaran berhasil dihapus.');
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

$daftarPengeluaran = db_fetch_all(
    'SELECT id_pengeluaran, tanggal_pengeluaran, kategori, nominal, deskripsi, bukti_pengeluaran
     FROM pengeluaran
     ORDER BY tanggal_pengeluaran DESC, id_pengeluaran DESC'
);

$pageTitle = "Data Pengeluaran";
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/sidebar.php';
include __DIR__ . '/../includes/topbar.php';
?>

<!-- MAIN CONTENT -->
<main>
    <!-- Form Tambah Pengeluaran -->
    <div class="m-5 rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/3">
        <div class="px-6 py-5">
            <h3 class="text-base font-medium text-gray-800 dark:text-white/90">Form Data Pengeluaran</h3>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Catat biaya operasional, tagihan utilitas, maupun perbaikan fasilitas kos.</p>
        </div>

        <div class="border-t border-gray-100 p-4 sm:p-6 dark:border-gray-800">
            <form action="" method="POST" enctype="multipart/form-data" class="space-y-5">
                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    <!-- Tanggal Pengeluaran -->
                    <div>
                        <label for="tanggal_pengeluaran" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                            Tanggal Pengeluaran
                        </label>
                        <input type="date" id="tanggal_pengeluaran" name="tanggal_pengeluaran" required
                            class="h-11 w-full rounded-[10px] border border-gray-300 bg-white px-4 py-2.5 text-sm font-normal text-gray-800 shadow-theme-xs outline-hidden transition-colors focus:border-brand-300 focus:ring-3 focus:ring-brand-500/20 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:focus:border-brand-500/40" />
                    </div>

                    <!-- Kategori Pengeluaran -->
                    <div>
                        <label for="kategori" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                            Kategori Pengeluaran
                        </label>
                        <div class="relative">
                            <select id="kategori" name="kategori" required
                                class="h-11 w-full appearance-none rounded-[10px] border border-gray-300 bg-white px-4 py-2.5 pr-10 text-sm font-normal text-gray-800 shadow-theme-xs outline-hidden transition-colors focus:border-brand-300 focus:ring-3 focus:ring-brand-500/20 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:focus:border-brand-500/40">
                                <option value="" selected disabled>Pilih Kategori</option>
                                <option value="Listrik & Air">Listrik & Air (PDAM)</option>
                                <option value="Internet & WiFi">Internet & WiFi</option>
                                <option value="Perawatan & Perbaikan">Perawatan & Perbaikan Fasilitas</option>
                                <option value="Kebersihan & Keamanan">Kebersihan & Keamanan</option>
                                <option value="Perlengkapan Kos">Perlengkapan & Inventaris Kos</option>
                                <option value="Lain-lain">Lain-lain</option>
                            </select>
                            <span class="pointer-events-none absolute top-1/2 right-3.5 -translate-y-1/2 text-gray-500 dark:text-gray-400">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                                </svg>
                            </span>
                        </div>
                    </div>

                    <!-- Nominal Pengeluaran -->
                    <div>
                        <label for="nominal" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                            Nominal (Rp)
                        </label>
                        <input type="number" id="nominal" name="nominal" min="1" placeholder="Contoh: 450000" required
                            class="h-11 w-full rounded-[10px] border border-gray-300 bg-white px-4 py-2.5 text-sm font-normal text-gray-800 shadow-theme-xs outline-hidden transition-colors placeholder:text-gray-400 focus:border-brand-300 focus:ring-3 focus:ring-brand-500/20 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-gray-500 dark:focus:border-brand-500/40" />
                    </div>

                    <!-- Keterangan -->
                    <div class="sm:col-span-2">
                        <label for="keterangan" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                            Keterangan Pengeluaran
                        </label>
                        <input type="text" id="keterangan" name="keterangan" placeholder="Contoh: Pembayaran Token Listrik Utama & Tagihan WiFi Bulan Desember" required
                            class="h-11 w-full rounded-[10px] border border-gray-300 bg-white px-4 py-2.5 text-sm font-normal text-gray-800 shadow-theme-xs outline-hidden transition-colors placeholder:text-gray-400 focus:border-brand-300 focus:ring-3 focus:ring-brand-500/20 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-gray-500 dark:focus:border-brand-500/40" />
                    </div>

                    <!-- Bukti Pengeluaran -->
                    <div>
                        <label for="bukti_pengeluaran" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                            Bukti / Nota (JPG / PNG / PDF)
                        </label>
                        <input type="file" id="bukti_pengeluaran" name="bukti_pengeluaran" accept=".jpg,.jpeg,.png,.pdf"
                            class="h-11 w-full rounded-[10px] border border-gray-300 bg-white px-3 py-2 text-sm font-normal text-gray-800 shadow-theme-xs outline-hidden transition-colors file:mr-3 file:rounded-lg file:border-0 file:bg-blue-50 file:px-3 file:py-1 file:text-xs file:font-medium file:text-blue-600 hover:file:bg-blue-100 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:file:bg-blue-500/15 dark:file:text-blue-400" />
                    </div>
                </div>

                <!-- Tombol Aksi -->
                <div class="flex items-center justify-end gap-3 pt-2">
                    <button type="reset"
                        class="rounded-[10px] border border-gray-300 bg-white px-5 py-2.5 text-sm font-medium text-gray-700 transition hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-white/5">
                        Reset
                    </button>
                    <button type="submit" name="simpan_pengeluaran"
                        class="rounded-[10px] bg-blue-600 px-5 py-2.5 text-sm font-medium text-white transition hover:bg-blue-700">
                        Simpan Pengeluaran
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Tabel Pengeluaran -->
    <div class="m-5 rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/3">
        <div class="px-6 py-5">
            <h3 class="text-base font-medium text-gray-800 dark:text-white/90">Tabel Pengeluaran</h3>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Riwayat pengeluaran operasional rumah kos.</p>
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
                                    Tanggal
                                </th>
                                <th class="px-5 py-3 text-start text-xs font-medium whitespace-nowrap text-gray-500 sm:px-6 dark:text-gray-400">
                                    Kategori
                                </th>
                                <th class="px-5 py-3 text-start text-xs font-medium whitespace-nowrap text-gray-500 sm:px-6 dark:text-gray-400">
                                    Keterangan
                                </th>
                                <th class="px-5 py-3 text-start text-xs font-medium whitespace-nowrap text-gray-500 sm:px-6 dark:text-gray-400">
                                    Nominal
                                </th>
                                <th class="px-5 py-3 text-start text-xs font-medium whitespace-nowrap text-gray-500 sm:px-6 dark:text-gray-400">
                                    Bukti
                                </th>
                                <th class="px-5 py-3 text-start text-xs font-medium whitespace-nowrap text-gray-500 sm:px-6 dark:text-gray-400">
                                    Aksi
                                </th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-white/5">
                            <?php if (!empty($daftarPengeluaran)): ?>
                                <?php foreach ($daftarPengeluaran as $i => $pg): ?>
                                    <tr class="transition hover:bg-gray-50/50 dark:hover:bg-white/2">
                                        <td class="px-5 py-4 text-start text-sm whitespace-nowrap text-gray-500 sm:px-6 dark:text-gray-400">
                                            <?= $i + 1 ?>
                                        </td>
                                        <td class="px-5 py-4 text-start text-sm whitespace-nowrap text-gray-500 sm:px-6 dark:text-gray-400">
                                            <?= format_tanggal_id($pg['tanggal_pengeluaran']) ?>
                                        </td>
                                        <td class="px-5 py-4 text-start text-sm whitespace-nowrap text-gray-500 sm:px-6 dark:text-gray-400">
                                            <span class="inline-flex items-center rounded-lg bg-blue-50 px-2 py-0.5 text-xs font-medium text-blue-600 dark:bg-blue-500/15 dark:text-blue-400">
                                                <?= e($pg['kategori']) ?>
                                            </span>
                                        </td>
                                        <td class="px-5 py-4 text-start text-sm text-gray-800 sm:px-6 dark:text-white/90">
                                            <?= e($pg['deskripsi']) ?>
                                        </td>
                                        <td class="px-5 py-4 text-start text-sm font-medium whitespace-nowrap text-red-600 sm:px-6 dark:text-red-400">
                                            <?= format_rupiah($pg['nominal']) ?>
                                        </td>
                                        <td class="px-5 py-4 text-start text-sm whitespace-nowrap text-gray-500 sm:px-6 dark:text-gray-400">
                                            <?php if (!empty($pg['bukti_pengeluaran'])): ?>
                                                <a href="../<?= e($pg['bukti_pengeluaran']) ?>" target="_blank"
                                                    class="rounded-lg bg-gray-100 px-2.5 py-1 text-xs font-medium text-gray-700 hover:bg-gray-200 dark:bg-white/10 dark:text-blue-300 dark:hover:bg-white/15">
                                                    Lihat Nota
                                                </a>
                                            <?php else: ?>
                                                <span class="text-xs text-gray-400">-</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="px-5 py-4 text-start text-sm whitespace-nowrap text-gray-500 sm:px-6 dark:text-gray-400">
                                            <form action="" method="POST" onsubmit="return confirm('Hapus data pengeluaran ini?');" class="inline">
                                                <input type="hidden" name="id_pengeluaran" value="<?= (int) $pg['id_pengeluaran'] ?>">
                                                <button type="submit" name="hapus_pengeluaran"
                                                    class="rounded-lg bg-red-50 px-2.5 py-1 text-xs font-medium text-red-600 hover:bg-red-100 dark:bg-red-500/15 dark:text-red-500">
                                                    Hapus
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="7" class="px-5 py-6 text-center text-sm text-gray-500 dark:text-gray-400">
                                        Belum ada data pengeluaran di database.
                                    </td>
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