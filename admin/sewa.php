<?php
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
                            <option value="1">1 - Budi Santoso</option>
                            <option value="2">2 - Siti Aminah</option>
                            <option value="3">3 - Andi Pratama</option>
                        </select>
                    </div>

                    <!-- Pilih Kamar -->
                    <div>
                        <label for="id_kamar" class="block text-sm font-medium text-gray-700 mb-1">Pilih Kamar</label>
                        <select id="id_kamar" name="id_kamar" required
                            class="h-11 w-full appearance-none rounded-[10px] border border-gray-300 bg-white px-4 py-2.5 pr-10 text-sm font-normal text-gray-800 shadow-theme-xs outline-hidden transition-colors focus:border-brand-300 focus:ring-3 focus:ring-brand-500/20 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:focus:border-brand-500/40">
                            <option value="" selected disabled>Pilih Kamar</option>
                            <option value="1" data-harga="850000">Kamar A1 - Lantai 1 (Rp 850.000/bln)</option>
                            <option value="2" data-harga="1000000">Kamar A2 - Lantai 1 (Rp 1.000.000/bln)</option>
                            <option value="3" data-harga="1250000">Kamar B1 - Lantai 2 (Rp 1.250.000/bln)</option>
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
                            <option value="Aktif" selected>Aktif</option>
                            <option value="Selesai">Selesai</option>
                            <option value="Batal">Batal</option>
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

            <!-- <script>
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
            </script> -->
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
                            <!-- Contoh Baris Data (Nanti diganti loop PHP) -->
                            <tr class="transition hover:bg-gray-50/50 dark:hover:bg-white/2">
                                <td class="px-5 py-4 text-start text-sm whitespace-nowrap text-gray-500 sm:px-6 dark:text-gray-400">
                                    1
                                </td>
                                <td class="px-5 py-4 text-start text-sm font-medium whitespace-nowrap text-gray-800 sm:px-6 dark:text-white/90">
                                    Budi Santoso
                                </td>
                                <td class="px-5 py-4 text-start text-sm whitespace-nowrap text-gray-500 sm:px-6 dark:text-gray-400">
                                    Kamar A1
                                </td>
                                <td class="px-5 py-4 text-start text-sm whitespace-nowrap text-gray-500 sm:px-6 dark:text-gray-400">
                                    Rp 850.000
                                </td>
                                <td class="px-5 py-4 text-start text-sm whitespace-nowrap text-gray-500 sm:px-6 dark:text-gray-400">
                                    6 Bulan
                                </td>
                                <td class="px-5 py-4 text-start text-sm whitespace-nowrap text-gray-500 sm:px-6 dark:text-gray-400">
                                    01 Des 2026
                                </td>
                                <td class="px-5 py-4 text-start text-sm whitespace-nowrap text-gray-500 sm:px-6 dark:text-gray-400">
                                    01 Jun 2027
                                </td>
                                <td class="px-5 py-4 text-start text-sm whitespace-nowrap text-gray-500 sm:px-6 dark:text-gray-400">
                                    <span class="inline-flex items-center rounded-lg bg-green-50 px-2 py-0.5 text-xs font-medium text-green-600 dark:bg-green-500/15 dark:text-green-400">
                                        Aktif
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

<?php include __DIR__ . '/../includes/footer.php';
