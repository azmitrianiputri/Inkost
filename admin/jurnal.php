<?php
$pageTitle = "Data Jurnal Umum";
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/sidebar.php';
include __DIR__ . '/../includes/topbar.php';
?>

<!-- MAIN CONTENT -->
<main>
    <!-- Ringkasan Keseimbangan Jurnal (Debit vs Kredit) -->
    <div class="m-5 grid grid-cols-1 gap-4 sm:grid-cols-3">
        <!-- Total Debit -->
        <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/3">
            <p class="text-sm font-medium text-gray-500 dark:text-blue-400">Total Debit</p>
            <div class="mt-2 flex items-baseline justify-between">
                <h4 class="text-2xl font-bold text-gray-800 dark:text-white/90">Rp 3.350.000</h4>
                <span class="rounded-lg bg-blue-50 px-2.5 py-0.5 text-xs font-medium text-blue-600 dark:bg-blue-500/15 dark:text-blue-400">
                    Debit
                </span>
            </div>
        </div>

        <!-- Total Kredit -->
        <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/3">
            <p class="text-sm font-medium text-gray-500 dark:text-blue-400">Total Kredit</p>
            <div class="mt-2 flex items-baseline justify-between">
                <h4 class="text-2xl font-bold text-gray-800 dark:text-white/90">Rp 3.350.000</h4>
                <span class="rounded-lg bg-purple-50 px-2.5 py-0.5 text-xs font-medium text-purple-600 dark:bg-purple-500/15 dark:text-purple-400">
                    Kredit
                </span>
            </div>
        </div>

        <!-- Status Keseimbangan -->
        <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/3">
            <p class="text-sm font-medium text-gray-500 dark:text-blue-400">Status Neraca Jurnal</p>
            <div class="mt-2 flex items-baseline justify-between">
                <h4 class="text-2xl font-bold text-green-600 dark:text-green-400">Seimbang</h4>
                <span class="rounded-lg bg-green-50 px-2.5 py-0.5 text-xs font-medium text-green-600 dark:bg-green-500/15 dark:text-green-400">
                    Balance (Rp 0)
                </span>
            </div>
        </div>
    </div>

    <!-- Tabel Jurnal Umum -->
    <div class="m-5 rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/3">
        <!-- Header & Filter Periode -->
        <div class="flex flex-col gap-4 px-6 py-5 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <h3 class="text-base font-medium text-gray-800 dark:text-white/90">Laporan Jurnal Umum</h3>
                <p class="mt-1 text-sm text-gray-500 dark:text-blue-400">Catatan kronologis pencatatan akuntansi otomatis dari transaksi kos.</p>
            </div>

            <!-- Filter Tanggal & Search -->
            <div class="flex flex-wrap items-center gap-2.5">
                <div class="flex items-center gap-2">
                    <input type="date" id="tglMulai" title="Tanggal Mulai"
                        class="h-10 rounded-[10px] border border-gray-300 bg-white px-3 text-sm text-gray-700 outline-hidden transition focus:border-brand-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300" />
                    <span class="text-xs text-gray-400">s/d</span>
                    <input type="date" id="tglSelesai" title="Tanggal Selesai"
                        class="h-10 rounded-[10px] border border-gray-300 bg-white px-3 text-sm text-gray-700 outline-hidden transition focus:border-brand-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300" />
                </div>

                <input type="text" id="searchJurnal" placeholder="Cari akun / keterangan..."
                    class="h-10 w-full rounded-[10px] border border-gray-300 bg-white px-3.5 text-sm text-gray-800 outline-hidden transition placeholder:text-gray-400 focus:border-brand-300 sm:w-56 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-gray-500" />
            </div>
        </div>

        <div class="space-y-6 border-t border-gray-100 p-4 sm:p-6 dark:border-gray-800">
            <div class="overflow-hidden rounded-xl border border-gray-200 bg-white dark:border-white/5 dark:bg-white/3">
                <div class="max-w-full overflow-x-auto">
                    <table class="min-w-full">
                        <thead class="border-t-2 border-gray-200 bg-gray-50/80 dark:border-gray-700 dark:bg-white/4">
                            <tr>
                                <th class="px-5 py-3 text-start text-xs font-medium whitespace-nowrap text-gray-700 sm:px-6 dark:text-blue-300">
                                    Tanggal
                                </th>
                                <th class="px-5 py-3 text-start text-xs font-medium whitespace-nowrap text-gray-700 sm:px-6 dark:text-blue-300">
                                    No. Bukti / Ref
                                </th>
                                <th class="px-5 py-3 text-start text-xs font-medium whitespace-nowrap text-gray-700 sm:px-6 dark:text-blue-300">
                                    Kode Akun
                                </th>
                                <th class="px-5 py-3 text-start text-xs font-medium whitespace-nowrap text-gray-700 sm:px-6 dark:text-blue-300">
                                    Nama Akun & Keterangan
                                </th>
                                <th class="px-5 py-3 text-end text-xs font-medium whitespace-nowrap text-gray-700 sm:px-6 dark:text-blue-300">
                                    Debit
                                </th>
                                <th class="px-5 py-3 text-end text-xs font-medium whitespace-nowrap text-gray-700 sm:px-6 dark:text-blue-300">
                                    Kredit
                                </th>
                            </tr>
                        </thead>
                        <tbody id="tabelJurnalBody" class="divide-y divide-gray-100 dark:divide-white/5">
                            <!-- TRANSAKSI 1: PENERBITAN TAGIHAN SEWA       -->
                            <tr class="transition hover:bg-gray-50/50 dark:hover:bg-white/2">
                                <td rowspan="2" class="px-5 py-4 align-top text-start text-sm whitespace-nowrap text-gray-500 sm:px-6 dark:text-gray-400">
                                    01 Des 2026
                                </td>
                                <td rowspan="2" class="px-5 py-4 align-top text-start text-sm whitespace-nowrap sm:px-6">
                                    <span class="rounded-md bg-gray-100 px-2 py-0.5 font-mono text-xs text-gray-700 dark:bg-white/10 dark:text-blue-300">
                                        JRN-001
                                    </span>
                                    <div class="mt-1 text-xs text-gray-400">Tagihan #1</div>
                                </td>
                                <td class="px-5 py-3.5 text-start font-mono text-xs whitespace-nowrap text-gray-500 sm:px-6 dark:text-gray-400">
                                    1-102
                                </td>
                                <td class="px-5 py-3.5 text-start text-sm font-medium text-gray-800 sm:px-6 dark:text-white/90">
                                    Piutang Sewa Kamar
                                </td>
                                <td class="px-5 py-3.5 text-end text-sm font-medium whitespace-nowrap text-gray-800 sm:px-6 dark:text-white/90">
                                    Rp 850.000
                                </td>
                                <td class="px-5 py-3.5 text-end text-sm whitespace-nowrap text-gray-400 sm:px-6">
                                    -
                                </td>
                            </tr>
                            <tr class="border-b-2 border-gray-200/80 transition hover:bg-gray-50/50 dark:border-gray-800 dark:hover:bg-white/2">
                                <td class="px-5 py-3.5 text-start font-mono text-xs whitespace-nowrap text-gray-500 sm:px-6 dark:text-gray-400">
                                    4-101
                                </td>
                                <td class="py-3.5 pr-5 pl-10 text-start text-sm text-gray-600 sm:pr-6 sm:pl-12 dark:text-gray-300">
                                    Pendapatan Sewa Kos
                                    <p class="mt-0.5 text-xs italic text-gray-400 dark:text-gray-500">
                                        Tagihan sewa Kamar A1 (Budi Santoso) - Des 2026
                                    </p>
                                </td>
                                <td class="px-5 py-3.5 text-end text-sm whitespace-nowrap text-gray-400 sm:px-6">
                                    -
                                </td>
                                <td class="px-5 py-3.5 text-end text-sm font-medium whitespace-nowrap text-gray-800 sm:px-6 dark:text-white/90">
                                    Rp 850.000
                                </td>
                            </tr>

                            <!-- TRANSAKSI 2: VERIFIKASI PEMBAYARAN PENYEWA -->
                            <tr class="transition hover:bg-gray-50/50 dark:hover:bg-white/2">
                                <td rowspan="2" class="px-5 py-4 align-top text-start text-sm whitespace-nowrap text-gray-500 sm:px-6 dark:text-gray-400">
                                    01 Des 2026
                                </td>
                                <td rowspan="2" class="px-5 py-4 align-top text-start text-sm whitespace-nowrap sm:px-6">
                                    <span class="rounded-md bg-gray-100 px-2 py-0.5 font-mono text-xs text-gray-700 dark:bg-white/10 dark:text-blue-300">
                                        JRN-002
                                    </span>
                                    <div class="mt-1 text-xs text-gray-400">Bayar #2</div>
                                </td>
                                <td class="px-5 py-3.5 text-start font-mono text-xs whitespace-nowrap text-gray-500 sm:px-6 dark:text-gray-400">
                                    1-101
                                </td>
                                <td class="px-5 py-3.5 text-start text-sm font-medium text-gray-800 sm:px-6 dark:text-white/90">
                                    Kas / Bank
                                </td>
                                <td class="px-5 py-3.5 text-end text-sm font-medium whitespace-nowrap text-gray-800 sm:px-6 dark:text-white/90">
                                    Rp 1.850.000
                                </td>
                                <td class="px-5 py-3.5 text-end text-sm whitespace-nowrap text-gray-400 sm:px-6">
                                    -
                                </td>
                            </tr>
                            <tr class="border-b-2 border-gray-200/80 transition hover:bg-gray-50/50 dark:border-gray-800 dark:hover:bg-white/2">
                                <td class="px-5 py-3.5 text-start font-mono text-xs whitespace-nowrap text-gray-500 sm:px-6 dark:text-gray-400">
                                    1-102
                                </td>
                                <td class="py-3.5 pr-5 pl-10 text-start text-sm text-gray-600 sm:pr-6 sm:pl-12 dark:text-gray-300">
                                    Piutang Sewa Kamar
                                    <p class="mt-0.5 text-xs italic text-gray-400 dark:text-gray-500">
                                        Pelunasan sewa kamar (Budi Santoso & Siti Aminah)
                                    </p>
                                </td>
                                <td class="px-5 py-3.5 text-end text-sm whitespace-nowrap text-gray-400 sm:px-6">
                                    -
                                </td>
                                <td class="px-5 py-3.5 text-end text-sm font-medium whitespace-nowrap text-gray-800 sm:px-6 dark:text-white/90">
                                    Rp 1.850.000
                                </td>
                            </tr>

                            <!-- TRANSAKSI 3: PENGELUARAN OPERASIONAL KOS   -->
                            <tr class="transition hover:bg-gray-50/50 dark:hover:bg-white/2">
                                <td rowspan="2" class="px-5 py-4 align-top text-start text-sm whitespace-nowrap text-gray-500 sm:px-6 dark:text-gray-400">
                                    01 Des 2026
                                </td>
                                <td rowspan="2" class="px-5 py-4 align-top text-start text-sm whitespace-nowrap sm:px-6">
                                    <span class="rounded-md bg-gray-100 px-2 py-0.5 font-mono text-xs text-gray-700 dark:bg-white/10 dark:text-blue-300">
                                        JRN-003
                                    </span>
                                    <div class="mt-1 text-xs text-gray-400">Keluar #1</div>
                                </td>
                                <td class="px-5 py-3.5 text-start font-mono text-xs whitespace-nowrap text-gray-500 sm:px-6 dark:text-gray-400">
                                    5-101
                                </td>
                                <td class="px-5 py-3.5 text-start text-sm font-medium text-gray-800 sm:px-6 dark:text-white/90">
                                    Beban Listrik & Air
                                </td>
                                <td class="px-5 py-3.5 text-end text-sm font-medium whitespace-nowrap text-gray-800 sm:px-6 dark:text-white/90">
                                    Rp 650.000
                                </td>
                                <td class="px-5 py-3.5 text-end text-sm whitespace-nowrap text-gray-400 sm:px-6">
                                    -
                                </td>
                            </tr>
                            <tr class="transition hover:bg-gray-50/50 dark:hover:bg-white/2">
                                <td class="px-5 py-3.5 text-start font-mono text-xs whitespace-nowrap text-gray-500 sm:px-6 dark:text-gray-400">
                                    1-101
                                </td>
                                <td class="py-3.5 pr-5 pl-10 text-start text-sm text-gray-600 sm:pr-6 sm:pl-12 dark:text-gray-300">
                                    Kas / Bank
                                    <p class="mt-0.5 text-xs italic text-gray-400 dark:text-gray-500">
                                        Pembayaran Token Listrik Utama & PDAM Desember
                                    </p>
                                </td>
                                <td class="px-5 py-3.5 text-end text-sm whitespace-nowrap text-gray-400 sm:px-6">
                                    -
                                </td>
                                <td class="px-5 py-3.5 text-end text-sm font-medium whitespace-nowrap text-gray-800 sm:px-6 dark:text-white/90">
                                    Rp 650.000
                                </td>
                            </tr>
                        </tbody>

                        <!-- Footer Total Debit & Kredit -->
                        <tfoot class="border-t-2 border-gray-200 bg-gray-50/80 dark:border-gray-700 dark:bg-white/4">
                            <tr>
                                <td colspan="4" class="px-5 py-4 text-end text-sm font-semibold text-gray-700 sm:px-6 dark:text-blue-300">
                                    TOTAL JURNAL UMUM
                                </td>
                                <td class="px-5 py-4 text-end text-sm font-bold whitespace-nowrap text-blue-600 sm:px-6 dark:text-blue-400">
                                    Rp 3.350.000
                                </td>
                                <td class="px-5 py-4 text-end text-sm font-bold whitespace-nowrap text-blue-600 sm:px-6 dark:text-blue-400">
                                    Rp 3.350.000
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
</main>

<script>
    // Pencarian teks pada baris jurnal
    const searchJurnal = document.getElementById('searchJurnal');
    searchJurnal.addEventListener('keyup', function() {
        const keyword = this.value.toLowerCase();
        const rows = document.querySelectorAll('#tabelJurnalBody tr');

        rows.forEach(row => {
            const text = row.textContent.toLowerCase();
            row.style.display = text.includes(keyword) ? '' : 'none';
        });
    });
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>