<?php
$pageTitle = "Laporan Keuangan";
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/sidebar.php';
include __DIR__ . '/../includes/topbar.php';
?>

<!-- MAIN CONTENT -->
<main>
    <!-- Header & Filter Periode Laporan -->
    <div class="m-5 flex flex-col gap-4 rounded-2xl border border-gray-200 bg-white p-5 sm:flex-row sm:items-center sm:justify-between dark:border-gray-800 dark:bg-white/3">
        <div>
            <h3 class="text-base font-medium text-gray-800 dark:text-white/90">Laporan Keuangan Rumah Kos</h3>
            <p class="mt-0.5 text-sm text-gray-500 dark:text-gray-400">Rekapitulasi laba rugi dan saldo akun otomatis dari jurnal umum.</p>
        </div>

        <form action="" method="GET" class="flex flex-wrap items-center gap-2.5">
            <select name="bulan"
                class="h-10 rounded-[10px] border border-gray-300 bg-white px-7 text-sm text-gray-700 outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300">
                <option value="12" selected>Desember</option>
                <option value="11">November</option>
                <option value="10">Oktober</option>
            </select>
            <select name="tahun"
                class="h-10 rounded-[10px] border border-gray-300 bg-white px-6 pr-7 text-sm text-gray-700 outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300">
                <option value="2026" selected>2026</option>
                <option value="2025">2025</option>
            </select>
            <button type="submit"
                class="h-10 rounded-[10px] bg-blue-600 px-4 text-sm font-medium text-white transition hover:bg-blue-700">
                Tampilkan
            </button>
            <button type="button" onclick="window.print()"
                class="h-10 rounded-[10px] border border-gray-300 bg-white px-4 text-sm font-medium text-gray-700 transition hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-white/5">
                Cetak / PDF
            </button>
        </form>
    </div>

    <!-- Ringkasan Kinerja Keuangan (KPI) -->
    <div class="m-5 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <!-- Total Pendapatan -->
        <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/3">
            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Total Pendapatan</p>
            <h4 class="mt-2 text-2xl font-bold text-gray-800 dark:text-white/90">Rp 3.100.000</h4>
            <span class="mt-2 inline-block rounded-lg bg-green-50 px-2 py-0.5 text-xs font-medium text-green-600 dark:bg-green-500/15 dark:text-green-400">
                Akun Pendapatan (4-xxx)
            </span>
        </div>

        <!-- Total Beban / Pengeluaran -->
        <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/3">
            <p class="text-sm font-medium text-gray-500 dark:text-blue-400">Total Beban Operasional</p>
            <h4 class="mt-2 text-2xl font-bold text-red-600 dark:text-red-400">Rp 950.000</h4>
            <span class="mt-2 inline-block rounded-lg bg-red-50 px-2 py-0.5 text-xs font-medium text-red-600 dark:bg-red-500/15 dark:text-red-400">
                Akun Beban (5-xxx)
            </span>
        </div>

        <!-- Laba Bersih -->
        <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/3">
            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Laba Bersih Bulan Ini</p>
            <h4 class="mt-2 text-2xl font-bold text-blue-600 dark:text-blue-400">Rp 2.150.000</h4>
            <span class="mt-2 inline-block rounded-lg bg-blue-50 px-2 py-0.5 text-xs font-medium text-blue-600 dark:bg-blue-500/15 dark:text-blue-400">
                Pendapatan - Beban
            </span>
        </div>

        <!-- Piutang Belum Tertagih -->
        <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/3">
            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Saldo Piutang Sewa</p>
            <h4 class="mt-2 text-2xl font-bold text-amber-600 dark:text-orange-400">Rp 1.250.000</h4>
            <span class="mt-2 inline-block rounded-lg bg-amber-50 px-2 py-0.5 text-xs font-medium text-amber-600 dark:bg-amber-500/15 dark:text-orange-400">
                Tagihan Belum Lunas
            </span>
        </div>
    </div>

    <!-- LAPORAN LABA RUGI -->
    <div class="m-5 rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/3">
        <div class="px-6 py-5">
            <h3 class="text-base font-medium text-gray-800 dark:text-white/90">Laporan Laba Rugi</h3>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Periode Desember 2026</p>
        </div>

        <div class="border-t border-gray-100 p-4 sm:p-6 dark:border-gray-800">
            <div class="overflow-hidden rounded-xl border border-gray-200 bg-white dark:border-white/5 dark:bg-white/3">
                <table class="min-w-full">
                    <tbody class="divide-y divide-gray-100 text-sm dark:divide-white/5">
                        <!-- Seksi Pendapatan -->
                        <tr class="bg-gray-50/70 dark:bg-white/4">
                            <td colspan="3" class="px-6 py-3 font-semibold text-gray-800 dark:text-white/90">
                                PENDAPATAN
                            </td>
                        </tr>
                        <tr>
                            <td class="px-6 py-3.5 font-mono text-xs text-gray-500 dark:text-gray-400">4-101</td>
                            <td class="px-6 py-3.5 text-gray-700 dark:text-gray-300">Pendapatan Sewa Kamar Kos</td>
                            <td class="px-6 py-3.5 text-end font-medium text-gray-800 dark:text-white/90">Rp 3.100.000</td>
                        </tr>
                        <tr class="bg-gray-50/40 dark:bg-white/2">
                            <td colspan="2" class="px-6 py-3 font-medium text-gray-700 dark:text-gray-300">Total Pendapatan</td>
                            <td class="px-6 py-3 text-end font-semibold text-green-600 dark:text-green-400">Rp 3.100.000</td>
                        </tr>

                        <!-- Seksi Beban -->
                        <tr class="bg-gray-50/70 dark:bg-white/4">
                            <td colspan="3" class="px-6 py-3 font-semibold text-gray-800 dark:text-white/90">
                                BEBAN OPERASIONAL
                            </td>
                        </tr>
                        <tr>
                            <td class="px-6 py-3.5 font-mono text-xs text-gray-500 dark:text-gray-400">5-101</td>
                            <td class="px-6 py-3.5 text-gray-700 dark:text-gray-300">Beban Listrik & Air (PDAM)</td>
                            <td class="px-6 py-3.5 text-end font-medium text-gray-800 dark:text-white/90">Rp 650.000</td>
                        </tr>
                        <tr>
                            <td class="px-6 py-3.5 font-mono text-xs text-gray-500 dark:text-gray-400">5-102</td>
                            <td class="px-6 py-3.5 text-gray-700 dark:text-gray-300">Beban Perawatan & Perbaikan Fasilitas</td>
                            <td class="px-6 py-3.5 text-end font-medium text-gray-800 dark:text-white/90">Rp 300.000</td>
                        </tr>
                        <tr class="bg-gray-50/40 dark:bg-white/2">
                            <td colspan="2" class="px-6 py-3 font-medium text-gray-700 dark:text-gray-300">Total Beban Operasional</td>
                            <td class="px-6 py-3 text-end font-semibold text-red-600 dark:text-red-400">(Rp 950.000)</td>
                        </tr>
                    </tbody>

                    <!-- Laba Bersih -->
                    <tfoot class="border-t-2 border-gray-200 bg-gray-50 dark:border-white/10 dark:bg-white/4">
                        <tr>
                            <td colspan="2" class="px-6 py-4 text-base font-bold text-gray-800 dark:text-blue-700">
                                LABA BERSIH
                            </td>
                            <td class="px-6 py-4 text-end text-base font-bold text-blue-600 dark:text-blue-400">
                                Rp 2.150.000
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>

    <!-- NERACA SALDO (RINGKASAN SALDO PER AKUN)     -->
    <div class="m-5 rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/3">
        <div class="px-6 py-5">
            <h3 class="text-base font-medium text-gray-800 dark:text-white/90">Neraca Saldo</h3>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Posisi saldo akhir setiap akun pada periode berjalan.</p>
        </div>

        <div class="border-t border-gray-100 p-4 sm:p-6 dark:border-gray-800">
            <div class="overflow-hidden rounded-xl border border-gray-200 bg-white dark:border-white/5 dark:bg-white/3">
                <div class="max-w-full overflow-x-auto">
                    <table class="min-w-full">
                        <thead class="border-b border-gray-100 dark:border-white/5">
                            <tr>
                                <th class="px-6 py-3 text-start text-xs font-medium whitespace-nowrap text-gray-500 dark:text-gray-400">
                                    Kode Akun
                                </th>
                                <th class="px-6 py-3 text-start text-xs font-medium whitespace-nowrap text-gray-500 dark:text-gray-400">
                                    Nama Akun
                                </th>
                                <th class="px-6 py-3 text-start text-xs font-medium whitespace-nowrap text-gray-500 dark:text-gray-400">
                                    Tipe Akun
                                </th>
                                <th class="px-6 py-3 text-end text-xs font-medium whitespace-nowrap text-gray-500 dark:text-gray-400">
                                    Debit
                                </th>
                                <th class="px-6 py-3 text-end text-xs font-medium whitespace-nowrap text-gray-500 dark:text-gray-400">
                                    Kredit
                                </th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 text-sm dark:divide-white/5">
                            <tr>
                                <td class="px-6 py-3.5 font-mono text-xs text-gray-500 dark:text-gray-400">1-101</td>
                                <td class="px-6 py-3.5 font-medium text-gray-800 dark:text-white/90">Kas / Bank</td>
                                <td class="px-6 py-3.5 text-gray-500 dark:text-gray-400">Aset</td>
                                <td class="px-6 py-3.5 text-end font-medium text-gray-800 dark:text-white/90">Rp 900.000</td>
                                <td class="px-6 py-3.5 text-end text-gray-400">-</td>
                            </tr>
                            <tr>
                                <td class="px-6 py-3.5 font-mono text-xs text-gray-500 dark:text-gray-400">1-102</td>
                                <td class="px-6 py-3.5 font-medium text-gray-800 dark:text-white/90">Piutang Sewa Kamar</td>
                                <td class="px-6 py-3.5 text-gray-500 dark:text-gray-400">Aset</td>
                                <td class="px-6 py-3.5 text-end font-medium text-gray-800 dark:text-white/90">Rp 1.250.000</td>
                                <td class="px-6 py-3.5 text-end text-gray-400">-</td>
                            </tr>
                            <tr>
                                <td class="px-6 py-3.5 font-mono text-xs text-gray-500 dark:text-gray-400">4-101</td>
                                <td class="px-6 py-3.5 font-medium text-gray-800 dark:text-white/90">Pendapatan Sewa Kos</td>
                                <td class="px-6 py-3.5 text-gray-500 dark:text-gray-400">Pendapatan</td>
                                <td class="px-6 py-3.5 text-end text-gray-400">-</td>
                                <td class="px-6 py-3.5 text-end font-medium text-gray-800 dark:text-white/90">Rp 3.100.000</td>
                            </tr>
                            <tr>
                                <td class="px-6 py-3.5 font-mono text-xs text-gray-500 dark:text-gray-400">5-101</td>
                                <td class="px-6 py-3.5 font-medium text-gray-800 dark:text-white/90">Beban Listrik & Air</td>
                                <td class="px-6 py-3.5 text-gray-500 dark:text-gray-400">Beban</td>
                                <td class="px-6 py-3.5 text-end font-medium text-gray-800 dark:text-white/90">Rp 650.000</td>
                                <td class="px-6 py-3.5 text-end text-gray-400">-</td>
                            </tr>
                            <tr>
                                <td class="px-6 py-3.5 font-mono text-xs text-gray-500 dark:text-gray-400">5-102</td>
                                <td class="px-6 py-3.5 font-medium text-gray-800 dark:text-white/90">Beban Perawatan & Perbaikan</td>
                                <td class="px-6 py-3.5 text-gray-500 dark:text-gray-400">Beban</td>
                                <td class="px-6 py-3.5 text-end font-medium text-gray-800 dark:text-white/90">Rp 300.000</td>
                                <td class="px-6 py-3.5 text-end text-gray-400">-</td>
                            </tr>
                        </tbody>
                        <tfoot class="border-t-2 border-gray-200 bg-gray-50 dark:border-white/10 dark:bg-white/4">
                            <tr>
                                <td colspan="3" class="px-6 py-4 text-end text-sm font-semibold text-gray-700 dark:text-blue-700">
                                    TOTAL NERACA SALDO
                                </td>
                                <td class="px-6 py-4 text-end text-sm font-bold text-blue-600 dark:text-blue-400">
                                    Rp 3.100.000
                                </td>
                                <td class="px-6 py-4 text-end text-sm font-bold text-blue-600 dark:text-blue-400">
                                    Rp 3.100.000
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
</main>

<?php include __DIR__ . '/../includes/footer.php'; ?>