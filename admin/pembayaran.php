<?php
$pageTitle = "Verifikasi & Laporan Pembayaran";
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/sidebar.php';
include __DIR__ . '/../includes/topbar.php';
?>

<!-- MAIN CONTENT -->
<main>
    <!-- Ringkasan Status Pembayaran -->
    <div class="m-5 grid grid-cols-1 gap-4 sm:grid-cols-3">
        <!-- Menunggu Verifikasi -->
        <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/3">
            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Menunggu Verifikasi</p>
            <div class="mt-2 flex items-baseline justify-between">
                <h4 class="text-2xl font-bold text-amber-600 dark:text-orange-400">1 Transaksi</h4>
                <span class="rounded-lg bg-amber-50 px-2.5 py-0.5 text-xs font-medium text-amber-600 dark:bg-amber-500/15 dark:text-orange-400">
                    Perlu Cek
                </span>
            </div>
        </div>

        <!-- Terverifikasi Bulan Ini -->
        <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/3">
            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Total Terverifikasi</p>
            <div class="mt-2 flex items-baseline justify-between">
                <h4 class="text-2xl font-bold text-gray-800 dark:text-white/90">Rp 1.850.000</h4>
                <span class="rounded-lg bg-green-50 px-2.5 py-0.5 text-xs font-medium text-green-600 dark:bg-green-500/15 dark:text-green-400">
                    Valid
                </span>
            </div>
        </div>

        <!-- Ditolak -->
        <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/3">
            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Pembayaran Ditolak</p>
            <div class="mt-2 flex items-baseline justify-between">
                <h4 class="text-2xl font-bold text-red-600 dark:text-red-400">0 Transaksi</h4>
                <span class="rounded-lg bg-red-50 px-2.5 py-0.5 text-xs font-medium text-red-600 dark:bg-red-500/15 dark:text-red-400">
                    Batal
                </span>
            </div>
        </div>
    </div>

    <!-- Tabel Verifikasi & Laporan Pembayaran -->
    <div class="m-5 rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/3">
        <!-- Header & Filter -->
        <div class="flex flex-col gap-4 px-6 py-5 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h3 class="text-base font-medium text-gray-800 dark:text-white/90">Verifikasi & Laporan Pembayaran</h3>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Periksa bukti transfer dari penyewa dan konfirmasi status pelunasan tagihan.</p>
            </div>

            <!-- Filter Status & Pencarian -->
            <div class="flex flex-col gap-2.5 sm:flex-row sm:items-center">
                <div class="relative">
                    <select id="filterStatus"
                        class="h-10 appearance-none rounded-[10px] border border-gray-300 bg-white px-3.5 pr-9 text-sm text-gray-700 outline-hidden transition focus:border-brand-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300">
                        <option value="all">Semua Status</option>
                        <option value="Menunggu Verifikasi">Menunggu Verifikasi</option>
                        <option value="Terverifikasi">Terverifikasi</option>
                        <option value="Ditolak">Ditolak</option>
                    </select>
                    <span class="pointer-events-none absolute top-1/2 right-3 -translate-y-1/2 text-gray-500 dark:text-gray-400">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                        </svg>
                    </span>
                </div>

                <input type="text" id="searchPembayaran" placeholder="Cari penyewa / kamar..."
                    class="h-10 w-full rounded-[10px] border border-gray-300 bg-white px-3.5 text-sm text-gray-800 outline-hidden transition placeholder:text-gray-400 focus:border-brand-300 sm:w-56 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-gray-500" />
            </div>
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
                                    Penyewa & Tagihan
                                </th>
                                <th class="px-5 py-3 text-start text-xs font-medium whitespace-nowrap text-gray-500 sm:px-6 dark:text-gray-400">
                                    Tanggal Bayar
                                </th>
                                <th class="px-5 py-3 text-start text-xs font-medium whitespace-nowrap text-gray-500 sm:px-6 dark:text-gray-400">
                                    Jumlah Bayar
                                </th>
                                <th class="px-5 py-3 text-start text-xs font-medium whitespace-nowrap text-gray-500 sm:px-6 dark:text-gray-400">
                                    Metode
                                </th>
                                <th class="px-5 py-3 text-start text-xs font-medium whitespace-nowrap text-gray-500 sm:px-6 dark:text-gray-400">
                                    Bukti Bayar
                                </th>
                                <th class="px-5 py-3 text-start text-xs font-medium whitespace-nowrap text-gray-500 sm:px-6 dark:text-gray-400">
                                    Status Verifikasi
                                </th>
                                <th class="px-5 py-3 text-start text-xs font-medium whitespace-nowrap text-gray-500 sm:px-6 dark:text-gray-400">
                                    Aksi Admin
                                </th>
                            </tr>
                        </thead>
                        <tbody id="tabelPembayaranBody" class="divide-y divide-gray-100 dark:divide-white/5">
                            <!-- Baris 1: Menunggu Verifikasi -->
                            <tr data-status="Menunggu Verifikasi" class="transition hover:bg-gray-50/50 dark:hover:bg-white/2">
                                <td class="px-5 py-4 text-start text-sm whitespace-nowrap text-gray-500 sm:px-6 dark:text-gray-400">
                                    1
                                </td>
                                <td class="px-5 py-4 text-start text-sm whitespace-nowrap text-gray-500 sm:px-6 dark:text-gray-400">
                                    <div class="font-medium text-gray-800 dark:text-white/90">Budi Santoso</div>
                                    <div class="text-xs text-gray-500 dark:text-gray-400">Kamar A1 • Tagihan Des 2026</div>
                                </td>
                                <td class="px-5 py-4 text-start text-sm whitespace-nowrap text-gray-500 sm:px-6 dark:text-gray-400">
                                    01 Des 2026
                                </td>
                                <td class="px-5 py-4 text-start text-sm font-medium whitespace-nowrap text-gray-800 sm:px-6 dark:text-white/90">
                                    Rp 850.000
                                </td>
                                <td class="px-5 py-4 text-start text-sm whitespace-nowrap text-gray-500 sm:px-6 dark:text-gray-400">
                                    QRIS
                                </td>
                                <td class="px-5 py-4 text-start text-sm whitespace-nowrap text-gray-500 sm:px-6 dark:text-gray-400">
                                    <button type="button"
                                        onclick="bukaModalBukti('Budi Santoso', 'Kamar A1 - Tagihan Des 2026', 'Rp 850.000', 'QRIS', '01 Des 2026', 'Menunggu Verifikasi')"
                                        class="rounded-lg bg-blue-50 px-2.5 py-1 text-xs font-medium text-blue-600 hover:bg-blue-100 dark:bg-blue-500/15 dark:text-blue-400">
                                        Lihat Bukti
                                    </button>
                                </td>
                                <td class="px-5 py-4 text-start text-sm whitespace-nowrap text-gray-500 sm:px-6 dark:text-gray-400">
                                    <span class="inline-flex items-center rounded-lg bg-amber-50 px-2 py-0.5 text-xs font-medium text-amber-600 dark:bg-amber-500/15 dark:text-orange-400">
                                        Menunggu Verifikasi
                                    </span>
                                </td>
                                <td class="px-5 py-4 text-start text-sm whitespace-nowrap text-gray-500 sm:px-6 dark:text-gray-400">
                                    <div class="flex items-center gap-2">
                                        <button type="button"
                                            class="rounded-lg bg-green-50 px-2.5 py-1 text-xs font-medium text-green-600 hover:bg-green-100 dark:bg-green-500/15 dark:text-green-400">
                                            Terima
                                        </button>
                                        <button type="button"
                                            class="rounded-lg bg-red-50 px-2.5 py-1 text-xs font-medium text-red-600 hover:bg-red-100 dark:bg-red-500/15 dark:text-red-500">
                                            Tolak
                                        </button>
                                    </div>
                                </td>
                            </tr>

                            <!-- Baris 2: Sudah Terverifikasi -->
                            <tr data-status="Terverifikasi" class="transition hover:bg-gray-50/50 dark:hover:bg-white/2">
                                <td class="px-5 py-4 text-start text-sm whitespace-nowrap text-gray-500 sm:px-6 dark:text-gray-400">
                                    2
                                </td>
                                <td class="px-5 py-4 text-start text-sm whitespace-nowrap text-gray-500 sm:px-6 dark:text-gray-400">
                                    <div class="font-medium text-gray-800 dark:text-white/90">Siti Aminah</div>
                                    <div class="text-xs text-gray-500 dark:text-gray-400">Kamar A2 • Tagihan Nov 2026</div>
                                </td>
                                <td class="px-5 py-4 text-start text-sm whitespace-nowrap text-gray-500 sm:px-6 dark:text-gray-400">
                                    18 Nov 2026
                                </td>
                                <td class="px-5 py-4 text-start text-sm font-medium whitespace-nowrap text-gray-800 sm:px-6 dark:text-white/90">
                                    Rp 1.000.000
                                </td>
                                <td class="px-5 py-4 text-start text-sm whitespace-nowrap text-gray-500 sm:px-6 dark:text-gray-400">
                                    Transfer Bank
                                </td>
                                <td class="px-5 py-4 text-start text-sm whitespace-nowrap text-gray-500 sm:px-6 dark:text-gray-400">
                                    <button type="button"
                                        onclick="bukaModalBukti('Siti Aminah', 'Kamar A2 - Tagihan Nov 2026', 'Rp 1.000.000', 'Transfer Bank', '18 Nov 2026', 'Terverifikasi')"
                                        class="rounded-lg bg-blue-50 px-2.5 py-1 text-xs font-medium text-blue-600 hover:bg-blue-100 dark:bg-blue-500/15 dark:text-blue-400">
                                        Lihat Bukti
                                    </button>
                                </td>
                                <td class="px-5 py-4 text-start text-sm whitespace-nowrap text-gray-500 sm:px-6 dark:text-gray-400">
                                    <span class="inline-flex items-center rounded-lg bg-green-50 px-2 py-0.5 text-xs font-medium text-green-600 dark:bg-green-500/15 dark:text-green-400">
                                        Terverifikasi
                                    </span>
                                </td>
                                <td class="px-5 py-4 text-start text-sm whitespace-nowrap text-gray-500 sm:px-6 dark:text-gray-400">
                                    <span class="text-xs text-gray-400 dark:text-gray-500">Tercatat di Jurnal</span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- ========================================== -->
    <!-- MODAL CEK BUKTI PEMBAYARAN                 -->
    <!-- ========================================== -->
    <div id="modalBukti" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 p-4 backdrop-blur-xs">
        <div class="w-full max-w-md rounded-2xl border border-gray-200 bg-white p-6 shadow-xl dark:border-gray-800 dark:bg-gray-900">
            <div class="flex items-center justify-between border-b border-gray-100 pb-4 dark:border-gray-800">
                <div>
                    <h4 class="text-base font-semibold text-gray-800 dark:text-white/90">Detail & Bukti Pembayaran</h4>
                    <p id="modalSubjudul" class="text-xs text-gray-500 dark:text-gray-400"></p>
                </div>
                <button type="button" onclick="tutupModalBukti()"
                    class="rounded-lg p-1.5 text-gray-400 hover:bg-gray-100 hover:text-gray-600 dark:hover:bg-white/5 dark:hover:text-gray-300">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <!-- Info Ringkas -->
            <div class="mt-4 space-y-2 rounded-xl bg-gray-50 p-3.5 text-sm dark:bg-white/3">
                <div class="flex justify-between">
                    <span class="text-gray-500 dark:text-gray-400">Penyewa</span>
                    <span id="modalPenyewa" class="font-medium text-gray-800 dark:text-white/90"></span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-500 dark:text-gray-400">Nominal Dibayar</span>
                    <span id="modalNominal" class="font-semibold text-blue-600 dark:text-blue-400"></span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-500 dark:text-gray-400">Metode & Tanggal</span>
                    <span id="modalMetodeTanggal" class="text-gray-700 dark:text-gray-300"></span>
                </div>
            </div>

            <!-- Preview Gambar Struk (Placeholder Dummy) -->
            <div class="mt-4 flex h-52 flex-col items-center justify-center rounded-xl border border-dashed border-gray-300 bg-gray-50/70 text-center dark:border-gray-700 dark:bg-gray-800/50">
                <svg class="h-10 w-10 text-gray-400" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
                </svg>
                <p class="mt-2 text-xs font-medium text-gray-600 dark:text-gray-300">Preview Foto Struk Bukti Bayar</p>
                <p class="text-[11px] text-gray-400">(Nanti menampilkan gambar dari folder uploads/bukti/)</p>
            </div>

            <!-- Tombol Aksi di Modal -->
            <div id="modalAksiVerifikasi" class="mt-5 flex items-center justify-end gap-2.5">
                <button type="button" onclick="tutupModalBukti()"
                    class="rounded-[10px] border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300">
                    Tutup
                </button>
                <button type="button"
                    class="rounded-[10px] bg-red-600 px-4 py-2 text-sm font-medium text-white hover:bg-red-700">
                    Tolak
                </button>
                <button type="button"
                    class="rounded-[10px] bg-green-600 px-4 py-2 text-sm font-medium text-white hover:bg-green-700">
                    Terima & Verifikasi
                </button>
            </div>
        </div>
    </div>
</main>

<script>
    // Filter Status & Search Tabel
    const filterStatus = document.getElementById('filterStatus');
    const searchPembayaran = document.getElementById('searchPembayaran');
    const rows = document.querySelectorAll('#tabelPembayaranBody tr');

    function filterTabel() {
        const statusDipilih = filterStatus.value;
        const keyword = searchPembayaran.value.toLowerCase();

        rows.forEach(row => {
            const rowStatus = row.getAttribute('data-status');
            const rowText = row.textContent.toLowerCase();

            const cocokStatus = (statusDipilih === 'all' || rowStatus === statusDipilih);
            const cocokSearch = rowText.includes(keyword);

            row.style.display = (cocokStatus && cocokSearch) ? '' : 'none';
        });
    }

    filterStatus.addEventListener('change', filterTabel);
    searchPembayaran.addEventListener('keyup', filterTabel);

    // Modal Preview Bukti Bayar
    const modalBukti = document.getElementById('modalBukti');
    const modalAksi = document.getElementById('modalAksiVerifikasi');

    function bukaModalBukti(penyewa, tagihan, nominal, metode, tanggal, status) {
        document.getElementById('modalPenyewa').textContent = penyewa;
        document.getElementById('modalSubjudul').textContent = tagihan;
        document.getElementById('modalNominal').textContent = nominal;
        document.getElementById('modalMetodeTanggal').textContent = metode + ' • ' + tanggal;

        // Sembunyikan tombol Terima/Tolak jika sudah terverifikasi
        const tombolAksi = modalAksi.querySelectorAll('button:not(:first-child)');
        tombolAksi.forEach(btn => {
            btn.style.display = (status === 'Menunggu Verifikasi') ? 'inline-flex' : 'none';
        });

        modalBukti.classList.remove('hidden');
        modalBukti.classList.add('flex');
    }

    function tutupModalBukti() {
        modalBukti.classList.add('hidden');
        modalBukti.classList.remove('flex');
    }
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>