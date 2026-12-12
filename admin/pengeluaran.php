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
                $idPengeluaranEdit = (int) ($_POST['id_pengeluaran_edit'] ?? 0);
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
                } elseif ($idPengeluaranEdit > 0) {
                    $existingPengeluaran = db_fetch_one('SELECT bukti_pengeluaran FROM pengeluaran WHERE id_pengeluaran = ? LIMIT 1', [$idPengeluaranEdit]);
                    if ($existingPengeluaran) {
                        $finalBuktiPath = $existingPengeluaran['bukti_pengeluaran'];
                        if ($buktiPath !== null) {
                            if (!empty($finalBuktiPath) && is_file(__DIR__ . '/../' . $finalBuktiPath)) {
                                @unlink(__DIR__ . '/../' . $finalBuktiPath);
                            }
                            $finalBuktiPath = $buktiPath;
                        }

                        $stmt = db()->prepare(
                            'UPDATE pengeluaran
                             SET tanggal_pengeluaran = ?, kategori = ?, deskripsi = ?, nominal = ?, bukti_pengeluaran = ?
                             WHERE id_pengeluaran = ?'
                        );
                        $stmt->execute([$tanggal, $kategori, $deskripsi, $nominal, $finalBuktiPath, $idPengeluaranEdit]);
                        set_flash('success', 'Data pengeluaran berhasil diperbarui.');
                    }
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

$editPengeluaranData = null;
if (!empty($_GET['edit_pengeluaran'])) {
    $stmtEdit = db()->prepare(
        'SELECT id_pengeluaran, tanggal_pengeluaran, kategori, nominal, deskripsi, bukti_pengeluaran
         FROM pengeluaran
         WHERE id_pengeluaran = ?'
    );
    $stmtEdit->execute([(int) $_GET['edit_pengeluaran']]);
    $editPengeluaranData = $stmtEdit->fetch(PDO::FETCH_ASSOC) ?: null;
}

$baseUrl = strtok($_SERVER['REQUEST_URI'], '?');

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
            <h3 class="text-base font-medium text-gray-800 dark:text-white/90">
                <?= $editPengeluaranData ? 'Edit Data Pengeluaran' : 'Form Data Pengeluaran' ?>
            </h3>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                <?= $editPengeluaranData ? 'Perbarui catatan biaya operasional atau bukti nota pengeluaran yang dipilih.' : 'Catat biaya operasional, tagihan utilitas, maupun perbaikan fasilitas kos.' ?>
            </p>
        </div>

        <div class="border-t border-gray-100 p-4 sm:p-6 dark:border-gray-800">
            <form action="<?= e($baseUrl) ?>" method="POST" enctype="multipart/form-data" class="space-y-5">
                <input type="hidden" name="id_pengeluaran_edit" value="<?= (int) ($editPengeluaranData['id_pengeluaran'] ?? 0) ?>">
                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    <!-- Tanggal Pengeluaran -->
                    <div>
                        <label for="tanggal_pengeluaran" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                            Tanggal Pengeluaran
                        </label>
                        <input type="date" id="tanggal_pengeluaran" name="tanggal_pengeluaran" required
                            value="<?= e($editPengeluaranData['tanggal_pengeluaran'] ?? '') ?>" class="h-11 w-full rounded-[10px] border border-gray-300 bg-white px-4 py-2.5 text-sm font-normal text-gray-800 shadow-theme-xs outline-hidden transition-colors focus:border-brand-300 focus:ring-3 focus:ring-brand-500/20 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:focus:border-brand-500/40" />
                    </div>

                    <!-- Kategori Pengeluaran -->
                    <div>
                        <label for="kategori" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                            Kategori Pengeluaran
                        </label>
                        <?php $currentKategori = $editPengeluaranData['kategori'] ?? ''; ?>
                        <div class="relative">
                            <select id="kategori" name="kategori" required
                                class="h-11 w-full appearance-none rounded-[10px] border border-gray-300 bg-white px-4 py-2.5 pr-10 text-sm font-normal text-gray-800 shadow-theme-xs outline-hidden transition-colors focus:border-brand-300 focus:ring-3 focus:ring-brand-500/20 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:focus:border-brand-500/40">
                                <option value="" <?= $currentKategori === '' ? 'selected' : '' ?> disabled>Pilih Kategori</option>
                                <option value="Listrik & Air" <?= $currentKategori === 'Listrik & Air' ? 'selected' : '' ?>>Listrik & Air (PDAM)</option>
                                <option value="Internet & WiFi" <?= $currentKategori === 'Internet & WiFi' ? 'selected' : '' ?>>Internet & WiFi</option>
                                <option value="Perawatan & Perbaikan" <?= $currentKategori === 'Perawatan & Perbaikan' ? 'selected' : '' ?>>Perawatan & Perbaikan Fasilitas</option>
                                <option value="Kebersihan & Keamanan" <?= $currentKategori === 'Kebersihan & Keamanan' ? 'selected' : '' ?>>Kebersihan & Keamanan</option>
                                <option value="Perlengkapan Kos" <?= $currentKategori === 'Perlengkapan Kos' ? 'selected' : '' ?>>Perlengkapan & Inventaris Kos</option>
                                <option value="Lain-lain" <?= $currentKategori === 'Lain-lain' ? 'selected' : '' ?>>Lain-lain</option>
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
                            value="<?= $editPengeluaranData ? (int) $editPengeluaranData['nominal'] : '' ?>" class="h-11 w-full rounded-[10px] border border-gray-300 bg-white px-4 py-2.5 text-sm font-normal text-gray-800 shadow-theme-xs outline-hidden transition-colors placeholder:text-gray-400 focus:border-brand-300 focus:ring-3 focus:ring-brand-500/20 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-gray-500 dark:focus:border-brand-500/40" />
                    </div>

                    <!-- Keterangan -->
                    <div class="sm:col-span-2">
                        <label for="keterangan" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                            Keterangan Pengeluaran
                        </label>
                        <input type="text" id="keterangan" name="keterangan" placeholder="Contoh: Pembayaran Token Listrik Utama & Tagihan WiFi Bulan Desember" required
                            value="<?= e($editPengeluaranData['deskripsi'] ?? '') ?>" class="h-11 w-full rounded-[10px] border border-gray-300 bg-white px-4 py-2.5 text-sm font-normal text-gray-800 shadow-theme-xs outline-hidden transition-colors placeholder:text-gray-400 focus:border-brand-300 focus:ring-3 focus:ring-brand-500/20 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-gray-500 dark:focus:border-brand-500/40" />
                    </div>

                    <!-- Bukti Pengeluaran -->
                    <div>
                        <label for="bukti_pengeluaran" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                            Bukti / Nota (JPG / PNG / PDF)
                        </label>
                        <input type="file" id="bukti_pengeluaran" name="bukti_pengeluaran" accept=".jpg,.jpeg,.png,.pdf"
                            class="block h-11 w-full cursor-pointer rounded-[10px] border border-gray-300 bg-white px-3 py-2 text-sm font-normal text-gray-800 shadow-theme-xs outline-hidden transition-colors file:mr-3 file:rounded-lg file:border-0 file:bg-blue-50 file:px-3 file:py-1 file:text-xs file:font-medium file:text-blue-600 hover:file:bg-blue-100 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:file:bg-blue-500/15 dark:file:text-blue-400" />
                        <?php if ($editPengeluaranData && !empty($editPengeluaranData['bukti_pengeluaran'])): ?>
                            <p class="mt-1.5 text-xs text-gray-500 dark:text-gray-400">
                                Nota saat ini:
                                <button type="button"
                                    onclick="bukaModalNota('<?= e($editPengeluaranData['kategori']) ?>', '<?= e($editPengeluaranData['deskripsi']) ?>', '<?= e(format_rupiah($editPengeluaranData['nominal'])) ?>', '<?= e(format_tanggal_id($editPengeluaranData['tanggal_pengeluaran'])) ?>', '../<?= e($editPengeluaranData['bukti_pengeluaran']) ?>')"
                                    class="font-medium text-blue-600 underline dark:text-blue-400">
                                    Lihat File
                                </button>
                                (pilih file baru di atas jika ingin mengganti)
                            </p>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Tombol Aksi -->
                <div class="flex items-center justify-end gap-3 pt-2">
                    <?php if ($editPengeluaranData): ?>
                        <a href="<?= e($baseUrl) ?>"
                            class="rounded-[10px] border border-gray-300 bg-white px-5 py-2.5 text-sm font-medium text-gray-700 transition hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-white/5">
                            Batal
                        </a>
                    <?php else: ?>
                        <button type="reset"
                            class="rounded-[10px] border border-gray-300 bg-white px-5 py-2.5 text-sm font-medium text-gray-700 transition hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-white/5">
                            Reset
                        </button>
                    <?php endif; ?>
                    <button type="submit" name="simpan_pengeluaran"
                        class="rounded-[10px] bg-blue-600 px-5 py-2.5 text-sm font-medium text-white transition hover:bg-blue-700">
                        <?= $editPengeluaranData ? 'Update Pengeluaran' : 'Simpan Pengeluaran' ?>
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
                                            <?php
                                            $notaUrl = !empty($pg['bukti_pengeluaran']) ? '../' . $pg['bukti_pengeluaran'] : '';
                                            ?>
                                            <button type="button"
                                                onclick="bukaModalNota('<?= e($pg['kategori']) ?>', '<?= e($pg['deskripsi']) ?>', '<?= e(format_rupiah($pg['nominal'])) ?>', '<?= e(format_tanggal_id($pg['tanggal_pengeluaran'])) ?>', '<?= e($notaUrl) ?>')"
                                                class="rounded-lg bg-blue-50 px-2.5 py-1 text-xs font-medium text-blue-600 hover:bg-blue-100 dark:bg-blue-500/15 dark:text-blue-400">
                                                Lihat Nota
                                            </button>
                                        </td>
                                        <td class="px-5 py-4 text-start text-sm whitespace-nowrap text-gray-500 sm:px-6 dark:text-gray-400">
                                            <div class="flex items-center gap-2">
                                                <a href="<?= e($baseUrl) ?>?edit_pengeluaran=<?= (int) $pg['id_pengeluaran'] ?>#form-pengeluaran"
                                                    class="rounded-lg bg-amber-50 px-2.5 py-1 text-xs font-medium text-amber-600 hover:bg-amber-100 dark:bg-amber-500/15 dark:text-amber-400">
                                                    Edit
                                                </a>
                                                <form action="<?= e($baseUrl) ?>" method="POST" onsubmit="return confirm('Hapus data pengeluaran ini?');" class="inline">
                                                    <input type="hidden" name="id_pengeluaran" value="<?= (int) $pg['id_pengeluaran'] ?>">
                                                    <button type="submit" name="hapus_pengeluaran"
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

    <!-- ========================================== -->
    <!-- MODAL CEK BUKTI / NOTA PENGELUARAN         -->
    <!-- ========================================== -->
    <div id="modalNota" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 p-4 backdrop-blur-xs">
        <div class="w-full max-w-md rounded-2xl border border-gray-200 bg-white p-6 shadow-xl dark:border-gray-800 dark:bg-gray-900">
            <div class="flex items-center justify-between border-b border-gray-100 pb-4 dark:border-gray-800">
                <div>
                    <h4 class="text-base font-semibold text-gray-800 dark:text-white/90">Detail & Bukti Nota Pengeluaran</h4>
                    <p id="modalNotaSubjudul" class="text-xs text-gray-500 dark:text-gray-400"></p>
                </div>
                <button type="button" onclick="tutupModalNota()"
                    class="rounded-lg p-1.5 text-gray-400 hover:bg-gray-100 hover:text-gray-600 dark:hover:bg-white/5 dark:hover:text-gray-300">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <!-- Info Ringkas -->
            <div class="mt-4 space-y-2 rounded-xl bg-gray-50 p-3.5 text-sm dark:bg-white/3">
                <div class="flex justify-between">
                    <span class="text-gray-500 dark:text-gray-400">Kategori</span>
                    <span id="modalNotaKategori" class="font-medium text-gray-800 dark:text-white/90"></span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-500 dark:text-gray-400">Nominal Pengeluaran</span>
                    <span id="modalNotaNominal" class="font-semibold text-red-600 dark:text-red-400"></span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-500 dark:text-gray-400">Tanggal Transaksi</span>
                    <span id="modalNotaTanggal" class="text-gray-700 dark:text-gray-300"></span>
                </div>
            </div>

            <!-- Preview Bukti Nota -->
            <div id="modalNotaPreviewContainer" class="mt-4 flex min-h-52 flex-col items-center justify-center overflow-hidden rounded-xl border border-dashed border-gray-300 bg-gray-50/70 p-2 text-center dark:border-gray-700 dark:bg-gray-800/50">
                <!-- Jika file gambar (JPG/PNG) -->
                <img id="modalNotaImg" src="" alt="Bukti Nota Pengeluaran" class="hidden max-h-72 w-auto rounded-lg object-contain" />

                <!-- Jika file PDF -->
                <iframe id="modalNotaPdf" src="" class="hidden h-72 w-full rounded-lg border-0"></iframe>

                <!-- Jika belum ada bukti / file kosong -->
                <div id="modalNotaKosong" class="flex flex-col items-center justify-center py-6">
                    <svg class="h-10 w-10 text-gray-400" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
                    </svg>
                    <p class="mt-2 text-xs font-medium text-gray-600 dark:text-gray-300">Tidak ada lampiran bukti nota</p>
                    <p class="text-[11px] text-gray-400">(Pengeluaran dicatat tanpa unggahan file)</p>
                </div>
            </div>

            <!-- Tombol Tutup di Modal -->
            <div class="mt-5 flex items-center justify-end gap-2.5">
                <button type="button" onclick="tutupModalNota()"
                    class="rounded-[10px] border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300">
                    Tutup
                </button>
            </div>
        </div>
    </div>
</main>

<script>
    const modalNota = document.getElementById('modalNota');

    function bukaModalNota(kategori, deskripsi, nominal, tanggal, notaUrl = '') {
        document.getElementById('modalNotaKategori').textContent = kategori;
        document.getElementById('modalNotaSubjudul').textContent = deskripsi;
        document.getElementById('modalNotaNominal').textContent = nominal;
        document.getElementById('modalNotaTanggal').textContent = tanggal;

        const imgEl = document.getElementById('modalNotaImg');
        const pdfEl = document.getElementById('modalNotaPdf');
        const kosongEl = document.getElementById('modalNotaKosong');

        imgEl.classList.add('hidden');
        pdfEl.classList.add('hidden');
        kosongEl.classList.add('hidden');
        imgEl.src = '';
        pdfEl.src = '';

        if (notaUrl) {
            if (notaUrl.toLowerCase().endsWith('.pdf')) {
                pdfEl.src = notaUrl;
                pdfEl.classList.remove('hidden');
            } else {
                imgEl.src = notaUrl;
                imgEl.classList.remove('hidden');
            }
        } else {
            kosongEl.classList.remove('hidden');
        }

        modalNota.classList.remove('hidden');
        modalNota.classList.add('flex');
    }

    function tutupModalNota() {
        modalNota.classList.add('hidden');
        modalNota.classList.remove('flex');
    }
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>