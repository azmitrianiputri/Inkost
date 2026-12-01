<?php
$pageTitle = "Kamar & Lantai";
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/sidebar.php';
include __DIR__ . '/../includes/topbar.php';
?>

<!-- MAIN CONTENT -->
<main>
    <!-- BAGIAN 1: FORM & TABEL DATA LANTAI -->
    <div class="m-5 grid grid-cols-1 gap-5 lg:grid-cols-12">
        <!-- Form Tambah Lantai -->
        <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/3 lg:col-span-5">
            <div class="px-6 py-5">
                <h3 class="text-base font-medium text-gray-800 dark:text-white/90">Form Data Lantai</h3>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Tambahkan data lantai bangunan kos.</p>
            </div>

            <div class="border-t border-gray-100 p-4 sm:p-6 dark:border-gray-800">
                <form action="" method="POST" class="space-y-4">
                    <div>
                        <label for="no_lantai" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                            Nomor / Nama Lantai
                        </label>
                        <input type="text" id="no_lantai" name="no_lantai" placeholder="Contoh: Lantai 1" required
                            class="h-11 w-full rounded-[10px] border border-gray-300 bg-white px-4 py-2.5 text-sm font-normal text-gray-800 shadow-theme-xs outline-hidden transition-colors placeholder:text-gray-400 focus:border-brand-300 focus:ring-3 focus:ring-brand-500/20 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-gray-500 dark:focus:border-brand-500/40" />
                    </div>

                    <div>
                        <label for="keterangan" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                            Keterangan
                        </label>
                        <textarea id="keterangan" name="keterangan" rows="2" placeholder="Contoh: Area Putra & Dapur Bersama"
                            class="w-full rounded-[10px] border border-gray-300 bg-white px-4 py-2.5 text-sm font-normal text-gray-800 shadow-theme-xs outline-hidden transition-colors placeholder:text-gray-400 focus:border-brand-300 focus:ring-3 focus:ring-brand-500/20 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-gray-500 dark:focus:border-brand-500/40"></textarea>
                    </div>

                    <div class="flex items-center justify-end gap-3 pt-2">
                        <button type="reset"
                            class="rounded-[10px] border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 transition hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-white/5">
                            Reset
                        </button>
                        <button type="submit" name="simpan_lantai"
                            class="rounded-[10px] bg-blue-600 px-4 py-2 text-sm font-medium text-white transition hover:bg-blue-700">
                            Simpan Lantai
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Tabel Lantai -->
        <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/3 lg:col-span-7">
            <div class="px-6 py-5">
                <h3 class="text-base font-medium text-gray-800 dark:text-white/90">Tabel Lantai</h3>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Daftar lantai yang tersedia di kos.</p>
            </div>

            <div class="border-t border-gray-100 p-4 sm:p-6 dark:border-gray-800">
                <div class="overflow-hidden rounded-xl border border-gray-200 bg-white dark:border-white/5 dark:bg-white/3">
                    <div class="max-w-full overflow-x-auto">
                        <table class="min-w-full">
                            <thead class="border-b border-gray-100 dark:border-white/5">
                                <tr>
                                    <th class="px-5 py-3 text-start text-xs font-medium whitespace-nowrap text-gray-500 dark:text-gray-400">
                                        No
                                    </th>
                                    <th class="px-5 py-3 text-start text-xs font-medium whitespace-nowrap text-gray-500 dark:text-gray-400">
                                        No. Lantai
                                    </th>
                                    <th class="px-5 py-3 text-start text-xs font-medium whitespace-nowrap text-gray-500 dark:text-gray-400">
                                        Keterangan
                                    </th>
                                    <th class="px-5 py-3 text-start text-xs font-medium whitespace-nowrap text-gray-500 dark:text-gray-400">
                                        Aksi
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100 dark:divide-white/5">
                                <tr class="transition hover:bg-gray-50/50 dark:hover:bg-white/2">
                                    <td class="px-5 py-3.5 text-start text-sm whitespace-nowrap text-gray-500 dark:text-gray-400">1</td>
                                    <td class="px-5 py-3.5 text-start text-sm font-medium whitespace-nowrap text-gray-800 dark:text-white/90">Lantai 1</td>
                                    <td class="px-5 py-3.5 text-start text-sm text-gray-500 dark:text-gray-400">Area Putra & Dapur Bersama</td>
                                    <td class="px-5 py-3.5 text-start text-sm whitespace-nowrap text-gray-500 dark:text-gray-400">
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
                                <tr class="transition hover:bg-gray-50/50 dark:hover:bg-white/2">
                                    <td class="px-5 py-3.5 text-start text-sm whitespace-nowrap text-gray-500 dark:text-gray-400">2</td>
                                    <td class="px-5 py-3.5 text-start text-sm font-medium whitespace-nowrap text-gray-800 dark:text-white/90">Lantai 2</td>
                                    <td class="px-5 py-3.5 text-start text-sm text-gray-500 dark:text-gray-400">Area Putri & Balkon Jemuran</td>
                                    <td class="px-5 py-3.5 text-start text-sm whitespace-nowrap text-gray-500 dark:text-gray-400">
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
    </div>

    <!-- BAGIAN 2: FORM & TABEL DATA KAMAR -->
    <!-- Form Tambah Kamar -->
    <div class="m-5 rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/3">
        <div class="px-6 py-5">
            <h3 class="text-base font-medium text-gray-800 dark:text-white/90">Form Data Kamar</h3>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Tambahkan unit kamar beserta harga bulanan dan fasilitas di dalamnya.</p>
        </div>

        <div class="border-t border-gray-100 p-4 sm:p-6 dark:border-gray-800">
            <form action="" method="POST" class="space-y-5">
                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    <!-- Pilih Lantai -->
                    <div>
                        <label for="id_lantai" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                            Lantai
                        </label>
                        <div class="relative">
                            <select id="id_lantai" name="id_lantai" required
                                class="h-11 w-full appearance-none rounded-[10px] border border-gray-300 bg-white px-4 py-2.5 pr-10 text-sm font-normal text-gray-800 shadow-theme-xs outline-hidden transition-colors focus:border-brand-300 focus:ring-3 focus:ring-brand-500/20 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:focus:border-brand-500/40">
                                <option value="" selected disabled>Pilih Lantai</option>
                                <option value="1">Lantai 1</option>
                                <option value="2">Lantai 2</option>
                            </select>
                            <span class="pointer-events-none absolute top-1/2 right-3.5 -translate-y-1/2 text-gray-500 dark:text-gray-400">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                                </svg>
                            </span>
                        </div>
                    </div>

                    <!-- Nomor Kamar -->
                    <div>
                        <label for="no_kamar" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                            Nomor / Nama Kamar
                        </label>
                        <input type="text" id="no_kamar" name="no_kamar" placeholder="Contoh: Kamar A1" required
                            class="h-11 w-full rounded-[10px] border border-gray-300 bg-white px-4 py-2.5 text-sm font-normal text-gray-800 shadow-theme-xs outline-hidden transition-colors placeholder:text-gray-400 focus:border-brand-300 focus:ring-3 focus:ring-brand-500/20 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-gray-500 dark:focus:border-brand-500/40" />
                    </div>

                    <!-- Tipe Kamar -->
                    <div>
                        <label for="tipe" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                            Tipe Kamar
                        </label>
                        <input type="text" id="tipe" name="tipe" placeholder="Contoh: Standar / VIP / AC" required
                            class="h-11 w-full rounded-[10px] border border-gray-300 bg-white px-4 py-2.5 text-sm font-normal text-gray-800 shadow-theme-xs outline-hidden transition-colors placeholder:text-gray-400 focus:border-brand-300 focus:ring-3 focus:ring-brand-500/20 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-gray-500 dark:focus:border-brand-500/40" />
                    </div>

                    <!-- Harga Per Bulan -->
                    <div>
                        <label for="harga_perbulan" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                            Harga Per Bulan (Rp)
                        </label>
                        <input type="number" id="harga_perbulan" name="harga_perbulan" placeholder="Contoh: 850000" required
                            class="h-11 w-full rounded-[10px] border border-gray-300 bg-white px-4 py-2.5 text-sm font-normal text-gray-800 shadow-theme-xs outline-hidden transition-colors placeholder:text-gray-400 focus:border-brand-300 focus:ring-3 focus:ring-brand-500/20 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-gray-500 dark:focus:border-brand-500/40" />
                    </div>

                    <!-- Status Kamar -->
                    <div>
                        <label for="status" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                            Status Kamar
                        </label>
                        <div class="relative">
                            <select id="status" name="status" required
                                class="h-11 w-full appearance-none rounded-[10px] border border-gray-300 bg-white px-4 py-2.5 pr-10 text-sm font-normal text-gray-800 shadow-theme-xs outline-hidden transition-colors focus:border-brand-300 focus:ring-3 focus:ring-brand-500/20 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:focus:border-brand-500/40">
                                <option value="Tersedia" selected>Tersedia</option>
                                <option value="Terisi">Terisi</option>
                                <option value="Perbaikan">Perbaikan</option>
                            </select>
                            <span class="pointer-events-none absolute top-1/2 right-3.5 -translate-y-1/2 text-gray-500 dark:text-gray-400">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                                </svg>
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Pilihan Fasilitas Kamar (Relasi Detail_Fasilitas_Kamar) -->
                <div class="pt-2">
                    <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-400">
                        Fasilitas di Dalam Kamar (Centang & isi jumlah)
                    </label>
                    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-4">
                        <!-- Item Fasilitas 1 -->
                        <div class="flex items-center justify-between rounded-[10px] border border-gray-200 bg-gray-50/50 px-3.5 py-2.5 dark:border-gray-700 dark:bg-gray-900/60">
                            <label class="flex cursor-pointer items-center gap-2.5 text-sm text-gray-700 dark:text-gray-300">
                                <input type="checkbox" name="fasilitas[]" value="1"
                                    class="h-4 w-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-800" />
                                <span>Kasur & Bantal</span>
                            </label>
                            <input type="number" name="jumlah_fasilitas[1]" min="1" value="1" title="Jumlah"
                                class="h-8 w-14 rounded-lg border border-gray-300 bg-white px-2 text-center text-xs text-gray-800 outline-hidden dark:border-gray-700 dark:bg-gray-800 dark:text-white/90" />
                        </div>

                        <!-- Item Fasilitas 2 -->
                        <div class="flex items-center justify-between rounded-[10px] border border-gray-200 bg-gray-50/50 px-3.5 py-2.5 dark:border-gray-700 dark:bg-gray-900/60">
                            <label class="flex cursor-pointer items-center gap-2.5 text-sm text-gray-700 dark:text-gray-300">
                                <input type="checkbox" name="fasilitas[]" value="2"
                                    class="h-4 w-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-800" />
                                <span>Lemari Pakaian</span>
                            </label>
                            <input type="number" name="jumlah_fasilitas[2]" min="1" value="1" title="Jumlah"
                                class="h-8 w-14 rounded-lg border border-gray-300 bg-white px-2 text-center text-xs text-gray-800 outline-hidden dark:border-gray-700 dark:bg-gray-800 dark:text-white/90" />
                        </div>

                        <!-- Item Fasilitas 3 -->
                        <div class="flex items-center justify-between rounded-[10px] border border-gray-200 bg-gray-50/50 px-3.5 py-2.5 dark:border-gray-700 dark:bg-gray-900/60">
                            <label class="flex cursor-pointer items-center gap-2.5 text-sm text-gray-700 dark:text-gray-300">
                                <input type="checkbox" name="fasilitas[]" value="3"
                                    class="h-4 w-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-800" />
                                <span>Meja & Kursi</span>
                            </label>
                            <input type="number" name="jumlah_fasilitas[3]" min="1" value="1" title="Jumlah"
                                class="h-8 w-14 rounded-lg border border-gray-300 bg-white px-2 text-center text-xs text-gray-800 outline-hidden dark:border-gray-700 dark:bg-gray-800 dark:text-white/90" />
                        </div>

                        <!-- Item Fasilitas 4 -->
                        <div class="flex items-center justify-between rounded-[10px] border border-gray-200 bg-gray-50/50 px-3.5 py-2.5 dark:border-gray-700 dark:bg-gray-900/60">
                            <label class="flex cursor-pointer items-center gap-2.5 text-sm text-gray-700 dark:text-gray-300">
                                <input type="checkbox" name="fasilitas[]" value="4"
                                    class="h-4 w-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-800" />
                                <span>AC</span>
                            </label>
                            <input type="number" name="jumlah_fasilitas[4]" min="1" value="1" title="Jumlah"
                                class="h-8 w-14 rounded-lg border border-gray-300 bg-white px-2 text-center text-xs text-gray-800 outline-hidden dark:border-gray-700 dark:bg-gray-800 dark:text-white/90" />
                        </div>
                    </div>
                </div>

                <!-- Tombol Aksi -->
                <div class="flex items-center justify-end gap-3 pt-2">
                    <button type="reset"
                        class="rounded-[10px] border border-gray-300 bg-white px-5 py-2.5 text-sm font-medium text-gray-700 transition hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-white/5">
                        Reset
                    </button>
                    <button type="submit" name="simpan_kamar"
                        class="rounded-[10px] bg-blue-600 px-5 py-2.5 text-sm font-medium text-white transition hover:bg-blue-700">
                        Simpan Data Kamar
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Tabel Kamar -->
    <div class="m-5 rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/3">
        <div class="px-6 py-5">
            <h3 class="text-base font-medium text-gray-800 dark:text-white/90">Tabel Kamar</h3>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Daftar seluruh kamar kos beserta harga dan fasilitasnya.</p>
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
                                    No. Kamar
                                </th>
                                <th class="px-5 py-3 text-start text-xs font-medium whitespace-nowrap text-gray-500 sm:px-6 dark:text-gray-400">
                                    Lantai
                                </th>
                                <th class="px-5 py-3 text-start text-xs font-medium whitespace-nowrap text-gray-500 sm:px-6 dark:text-gray-400">
                                    Tipe
                                </th>
                                <th class="px-5 py-3 text-start text-xs font-medium whitespace-nowrap text-gray-500 sm:px-6 dark:text-gray-400">
                                    Harga / Bulan
                                </th>
                                <th class="px-5 py-3 text-start text-xs font-medium whitespace-nowrap text-gray-500 sm:px-6 dark:text-gray-400">
                                    Fasilitas Kamar
                                </th>
                                <th class="px-5 py-3 text-start text-xs font-medium whitespace-nowrap text-gray-500 sm:px-6 dark:text-gray-400">
                                    Status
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
                                <td class="px-5 py-4 text-start text-sm font-medium whitespace-nowrap text-gray-800 sm:px-6 dark:text-white/90">
                                    Kamar A1
                                </td>
                                <td class="px-5 py-4 text-start text-sm whitespace-nowrap text-gray-500 sm:px-6 dark:text-gray-400">
                                    Lantai 1
                                </td>
                                <td class="px-5 py-4 text-start text-sm whitespace-nowrap text-gray-500 sm:px-6 dark:text-gray-400">
                                    Standar
                                </td>
                                <td class="px-5 py-4 text-start text-sm whitespace-nowrap text-gray-500 sm:px-6 dark:text-gray-400">
                                    Rp 850.000
                                </td>
                                <td class="px-5 py-4 text-start text-sm text-gray-500 sm:px-6 dark:text-gray-400">
                                    <div class="flex flex-wrap gap-1.5">
                                        <span class="rounded-md bg-gray-100 px-2 py-0.5 text-xs font-medium text-gray-600 dark:bg-white/10 dark:text-blue-300">Kasur (1)</span>
                                        <span class="rounded-md bg-gray-100 px-2 py-0.5 text-xs font-medium text-gray-600 dark:bg-white/10 dark:text-blue-300">Lemari (1)</span>
                                    </div>
                                </td>
                                <td class="px-5 py-4 text-start text-sm whitespace-nowrap text-gray-500 sm:px-6 dark:text-gray-400">
                                    <span class="inline-flex items-center rounded-lg bg-red-50 px-2 py-0.5 text-xs font-medium text-red-600 dark:bg-red-500/15 dark:text-red-400">
                                        Terisi
                                    </span>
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
                                <td class="px-5 py-4 text-start text-sm font-medium whitespace-nowrap text-gray-800 sm:px-6 dark:text-white/90">
                                    Kamar B1
                                </td>
                                <td class="px-5 py-4 text-start text-sm whitespace-nowrap text-gray-500 sm:px-6 dark:text-gray-400">
                                    Lantai 2
                                </td>
                                <td class="px-5 py-4 text-start text-sm whitespace-nowrap text-gray-500 sm:px-6 dark:text-gray-400">
                                    VIP AC
                                </td>
                                <td class="px-5 py-4 text-start text-sm whitespace-nowrap text-gray-500 sm:px-6 dark:text-gray-400">
                                    Rp 1.250.000
                                </td>
                                <td class="px-5 py-4 text-start text-sm text-gray-500 sm:px-6 dark:text-gray-400">
                                    <div class="flex flex-wrap gap-1.5">
                                        <span class="rounded-md bg-gray-100 px-2 py-0.5 text-xs font-medium text-gray-600 dark:bg-white/10 dark:text-blue-300">Kasur (1)</span>
                                        <span class="rounded-md bg-gray-100 px-2 py-0.5 text-xs font-medium text-gray-600 dark:bg-white/10 dark:text-blue-300">Lemari (1)</span>
                                        <span class="rounded-md bg-gray-100 px-2 py-0.5 text-xs font-medium text-gray-600 dark:bg-white/10 dark:text-blue-300">AC (1)</span>
                                    </div>
                                </td>
                                <td class="px-5 py-4 text-start text-sm whitespace-nowrap text-gray-500 sm:px-6 dark:text-gray-400">
                                    <span class="inline-flex items-center rounded-lg bg-green-50 px-2 py-0.5 text-xs font-medium text-green-600 dark:bg-green-500/15 dark:text-green-400">
                                        Tersedia
                                    </span>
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