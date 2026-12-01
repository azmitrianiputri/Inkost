<?php
$pageTitle = "Data Fasilitas";
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/sidebar.php';
include __DIR__ . '/../includes/topbar.php';
?>

<!-- MAIN CONTENT -->
<main>
    <!-- BAGIAN 1: FORM & TABEL MASTER JENIS FASILITAS -->
    <div class="m-5 grid grid-cols-1 gap-5 lg:grid-cols-12">
        <!-- Form Tambah Master Fasilitas -->
        <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/3 lg:col-span-5">
            <div class="px-6 py-5">
                <h3 class="text-base font-medium text-gray-800 dark:text-white/90">Form Master Fasilitas</h3>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Tambahkan jenis fasilitas untuk kamar maupun area lantai.</p>
            </div>

            <div class="border-t border-gray-100 p-4 sm:p-6 dark:border-gray-800">
                <form action="" method="POST" class="space-y-4">
                    <div>
                        <label for="nama_fasilitas" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                            Nama Fasilitas
                        </label>
                        <input type="text" id="nama_fasilitas" name="nama_fasilitas" placeholder="Contoh: AC / Kasur / Dapur Bersama" required
                            class="h-11 w-full rounded-[10px] border border-gray-300 bg-white px-4 py-2.5 text-sm font-normal text-gray-800 shadow-theme-xs outline-hidden transition-colors placeholder:text-gray-400 focus:border-brand-300 focus:ring-3 focus:ring-brand-500/20 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-gray-500 dark:focus:border-brand-500/40" />
                    </div>

                    <div>
                        <label for="kategori" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                            Kategori Fasilitas
                        </label>
                        <div class="relative">
                            <select id="kategori" name="kategori" required
                                class="h-11 w-full appearance-none rounded-[10px] border border-gray-300 bg-white px-4 py-2.5 pr-10 text-sm font-normal text-gray-800 shadow-theme-xs outline-hidden transition-colors focus:border-brand-300 focus:ring-3 focus:ring-brand-500/20 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:focus:border-brand-500/40">
                                <option value="" selected disabled>Pilih Kategori</option>
                                <option value="Kamar">Fasilitas Kamar</option>
                                <option value="Lantai">Fasilitas Umum/Lantai</option>
                            </select>
                            <span class="pointer-events-none absolute top-1/2 right-3.5 -translate-y-1/2 text-gray-500 dark:text-gray-400">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                                </svg>
                            </span>
                        </div>
                    </div>

                    <div class="flex items-center justify-end gap-3 pt-2">
                        <button type="reset"
                            class="rounded-[10px] border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 transition hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-white/5">
                            Reset
                        </button>
                        <button type="submit" name="simpan_fasilitas"
                            class="rounded-[10px] bg-blue-600 px-4 py-2 text-sm font-medium text-white transition hover:bg-blue-700">
                            Simpan Fasilitas
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Tabel Master Fasilitas -->
        <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/3 lg:col-span-7">
            <div class="px-6 py-5">
                <h3 class="text-base font-medium text-gray-800 dark:text-white/90">Tabel Master Fasilitas</h3>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Daftar jenis fasilitas yang terdaftar pada sistem.</p>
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
                                        Nama Fasilitas
                                    </th>
                                    <th class="px-5 py-3 text-start text-xs font-medium whitespace-nowrap text-gray-500 dark:text-gray-400">
                                        Kategori
                                    </th>
                                    <th class="px-5 py-3 text-start text-xs font-medium whitespace-nowrap text-gray-500 dark:text-gray-400">
                                        Aksi
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100 dark:divide-white/5">
                                <!-- Baris 1 -->
                                <tr class="transition hover:bg-gray-50/50 dark:hover:bg-white/2">
                                    <td class="px-5 py-3.5 text-start text-sm whitespace-nowrap text-gray-500 dark:text-gray-400">1</td>
                                    <td class="px-5 py-3.5 text-start text-sm font-medium whitespace-nowrap text-gray-800 dark:text-white/90">Kasur & Bantal</td>
                                    <td class="px-5 py-3.5 text-start text-sm whitespace-nowrap text-gray-500 dark:text-gray-400">
                                        <span class="inline-flex items-center rounded-lg bg-blue-50 px-2 py-0.5 text-xs font-medium text-blue-600 dark:bg-blue-500/15 dark:text-blue-400">
                                            Fasilitas Kamar
                                        </span>
                                    </td>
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

                                <!-- Baris 2 -->
                                <tr class="transition hover:bg-gray-50/50 dark:hover:bg-white/2">
                                    <td class="px-5 py-3.5 text-start text-sm whitespace-nowrap text-gray-500 dark:text-gray-400">2</td>
                                    <td class="px-5 py-3.5 text-start text-sm font-medium whitespace-nowrap text-gray-800 dark:text-white/90">AC</td>
                                    <td class="px-5 py-3.5 text-start text-sm whitespace-nowrap text-gray-500 dark:text-gray-400">
                                        <span class="inline-flex items-center rounded-lg bg-blue-50 px-2 py-0.5 text-xs font-medium text-blue-600 dark:bg-blue-500/15 dark:text-blue-400">
                                            Fasilitas Kamar
                                        </span>
                                    </td>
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

                                <!-- Baris 3 -->
                                <tr class="transition hover:bg-gray-50/50 dark:hover:bg-white/2">
                                    <td class="px-5 py-3.5 text-start text-sm whitespace-nowrap text-gray-500 dark:text-gray-400">3</td>
                                    <td class="px-5 py-3.5 text-start text-sm font-medium whitespace-nowrap text-gray-800 dark:text-white/90">Dapur Bersama</td>
                                    <td class="px-5 py-3.5 text-start text-sm whitespace-nowrap text-gray-500 dark:text-gray-400">
                                        <span class="inline-flex items-center rounded-lg bg-purple-50 px-2 py-0.5 text-xs font-medium text-purple-600 dark:bg-purple-500/15 dark:text-purple-400">
                                            Fasilitas Lantai
                                        </span>
                                    </td>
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

    <!-- BAGIAN 2: FORM & TABEL FASILITAS PER LANTAI (FASILITAS UMUM) -->
    <!-- Form Tambah Fasilitas Lantai -->
    <div class="m-5 rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/3">
        <div class="px-6 py-5">
            <h3 class="text-base font-medium text-gray-800 dark:text-white/90">Form Fasilitas Bersama (Per Lantai)</h3>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Atur penempatan fasilitas umum beserta jumlah dan kondisinya di setiap lantai.</p>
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

                    <!-- Pilih Fasilitas -->
                    <div>
                        <label for="id_fasilitas" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                            Fasilitas
                        </label>
                        <div class="relative">
                            <select id="id_fasilitas" name="id_fasilitas" required
                                class="h-11 w-full appearance-none rounded-[10px] border border-gray-300 bg-white px-4 py-2.5 pr-10 text-sm font-normal text-gray-800 shadow-theme-xs outline-hidden transition-colors focus:border-brand-300 focus:ring-3 focus:ring-brand-500/20 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:focus:border-brand-500/40">
                                <option value="" selected disabled>Pilih Fasilitas</option>
                                <option value="3">Dapur Bersama</option>
                                <option value="4">Kamar Mandi Luar</option>
                                <option value="5">Mesin Cuci</option>
                                <option value="6">WiFi Router</option>
                            </select>
                            <span class="pointer-events-none absolute top-1/2 right-3.5 -translate-y-1/2 text-gray-500 dark:text-gray-400">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                                </svg>
                            </span>
                        </div>
                    </div>

                    <!-- Jumlah -->
                    <div>
                        <label for="jumlah" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                            Jumlah Unit
                        </label>
                        <input type="number" id="jumlah" name="jumlah" min="1" value="1" required
                            class="h-11 w-full rounded-[10px] border border-gray-300 bg-white px-4 py-2.5 text-sm font-normal text-gray-800 shadow-theme-xs outline-hidden transition-colors placeholder:text-gray-400 focus:border-brand-300 focus:ring-3 focus:ring-brand-500/20 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-gray-500 dark:focus:border-brand-500/40" />
                    </div>
                </div>

                <!-- Tombol Aksi -->
                <div class="flex items-center justify-end gap-3 pt-2">
                    <button type="reset"
                        class="rounded-[10px] border border-gray-300 bg-white px-5 py-2.5 text-sm font-medium text-gray-700 transition hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-white/5">
                        Reset
                    </button>
                    <button type="submit" name="simpan_fasilitas_lantai"
                        class="rounded-[10px] bg-blue-600 px-5 py-2.5 text-sm font-medium text-white transition hover:bg-blue-700">
                        Simpan Fasilitas Lantai
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Tabel Detail Fasilitas Lantai -->
    <div class="m-5 rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/3">
        <div class="px-6 py-5">
            <h3 class="text-base font-medium text-gray-800 dark:text-white/90">Tabel Fasilitas Lantai</h3>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Daftar fasilitas bersama yang terpasang di tiap lantai.</p>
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
                                    Lantai
                                </th>
                                <th class="px-5 py-3 text-start text-xs font-medium whitespace-nowrap text-gray-500 sm:px-6 dark:text-gray-400">
                                    Nama Fasilitas
                                </th>
                                <th class="px-5 py-3 text-start text-xs font-medium whitespace-nowrap text-gray-500 sm:px-6 dark:text-gray-400">
                                    Jumlah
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
                                    Lantai 1
                                </td>
                                <td class="px-5 py-4 text-start text-sm whitespace-nowrap text-gray-500 sm:px-6 dark:text-gray-400">
                                    Dapur Bersama
                                </td>
                                <td class="px-5 py-4 text-start text-sm whitespace-nowrap text-gray-500 sm:px-6 dark:text-gray-400">
                                    1 Unit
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
                                    Lantai 2
                                </td>
                                <td class="px-5 py-4 text-start text-sm whitespace-nowrap text-gray-500 sm:px-6 dark:text-gray-400">
                                    Mesin Cuci
                                </td>
                                <td class="px-5 py-4 text-start text-sm whitespace-nowrap text-gray-500 sm:px-6 dark:text-gray-400">
                                    2 Unit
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