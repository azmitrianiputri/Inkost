<?php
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
                            <!-- Baris 1 -->
                            <tr class="transition hover:bg-gray-50/50 dark:hover:bg-white/2">
                                <td class="px-5 py-4 text-start text-sm whitespace-nowrap text-gray-500 sm:px-6 dark:text-gray-400">
                                    1
                                </td>
                                <td class="px-5 py-4 text-start text-sm whitespace-nowrap text-gray-500 sm:px-6 dark:text-gray-400">
                                    01 Des 2026
                                </td>
                                <td class="px-5 py-4 text-start text-sm whitespace-nowrap text-gray-500 sm:px-6 dark:text-gray-400">
                                    <span class="inline-flex items-center rounded-lg bg-blue-50 px-2 py-0.5 text-xs font-medium text-blue-600 dark:bg-blue-500/15 dark:text-blue-400">
                                        Listrik & Air
                                    </span>
                                </td>
                                <td class="px-5 py-4 text-start text-sm text-gray-800 sm:px-6 dark:text-white/90">
                                    Pembayaran Token Listrik Utama & PDAM Desember
                                </td>
                                <td class="px-5 py-4 text-start text-sm font-medium whitespace-nowrap text-red-600 sm:px-6 dark:text-red-400">
                                    Rp 650.000
                                </td>
                                <td class="px-5 py-4 text-start text-sm whitespace-nowrap text-gray-500 sm:px-6 dark:text-gray-400">
                                    <button type="button" class="rounded-lg bg-gray-100 px-2.5 py-1 text-xs font-medium text-gray-700 hover:bg-gray-200 dark:bg-white/10 dark:text-blue-300 dark:hover:bg-white/15">
                                        Lihat Nota
                                    </button>
                                </td>
                                <td class="px-5 py-4 text-start text-sm whitespace-nowrap text-gray-500 sm:px-6 dark:text-gray-400">
                                    <div class="flex items-center gap-2">
                                        <button type="button" class="rounded-lg bg-amber-50 px-2.5 py-1 text-xs font-medium text-amber-600 hover:bg-amber-100 dark:bg-amber-500/15 dark:text-orange-400">
                                            Edit
                                        </button>
                                        <button type="button" class="rounded-lg bg-red-50 px-2.5 py-1 text-xs font-medium text-red-600 hover:bg-red-100 dark:bg-red-500/15 dark:text-red-500">
                                            Hapus
                                        </button>
                                    </div>
                                </td>
                            </tr>

                            <!-- Baris 2 -->
                            <tr class="transition hover:bg-gray-50/50 dark:hover:bg-white/2">
                                <td class="px-5 py-4 text-start text-sm whitespace-nowrap text-gray-500 sm:px-6 dark:text-gray-400">
                                    2
                                </td>
                                <td class="px-5 py-4 text-start text-sm whitespace-nowrap text-gray-500 sm:px-6 dark:text-gray-400">
                                    28 Nov 2026
                                </td>
                                <td class="px-5 py-4 text-start text-sm whitespace-nowrap text-gray-500 sm:px-6 dark:text-gray-400">
                                    <span class="inline-flex items-center rounded-lg bg-amber-50 px-2 py-0.5 text-xs font-medium text-amber-600 dark:bg-amber-500/15 dark:text-orange-400">
                                        Perawatan & Perbaikan
                                    </span>
                                </td>
                                <td class="px-5 py-4 text-start text-sm text-gray-800 sm:px-6 dark:text-white/90">
                                    Service AC Kamar B1 & Ganti Kran Kamar Mandi Lantai 2
                                </td>
                                <td class="px-5 py-4 text-start text-sm font-medium whitespace-nowrap text-red-600 sm:px-6 dark:text-red-400">
                                    Rp 300.000
                                </td>
                                <td class="px-5 py-4 text-start text-sm whitespace-nowrap text-gray-500 sm:px-6 dark:text-gray-400">
                                    <button type="button" class="rounded-lg bg-gray-100 px-2.5 py-1 text-xs font-medium text-gray-700 hover:bg-gray-200 dark:bg-white/10 dark:text-blue-300 dark:hover:bg-white/15">
                                        Lihat Nota
                                    </button>
                                </td>
                                <td class="px-5 py-4 text-start text-sm whitespace-nowrap text-gray-500 sm:px-6 dark:text-gray-400">
                                    <div class="flex items-center gap-2">
                                        <button type="button" class="rounded-lg bg-amber-50 px-2.5 py-1 text-xs font-medium text-amber-600 hover:bg-amber-100 dark:bg-amber-500/15 dark:text-orange-400">
                                            Edit
                                        </button>
                                        <button type="button" class="rounded-lg bg-red-50 px-2.5 py-1 text-xs font-medium text-red-600 hover:bg-red-100 dark:bg-red-500/15 dark:text-red-500">
                                            Hapus
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</main>

<?php include __DIR__ . '/../includes/footer.php'; ?>