<?php $__env->startSection('title', 'Galeri Template Dokumen SPJ'); ?>
<?php $__env->startSection('page_title', 'Pusat Naskah & Template Pertanggungjawaban'); ?>
<?php $__env->startSection('page_subtitle', 'Format cetak resmi administrasi & pertanggungjawaban (SPJ Rampung) Kanwil Kementerian Hukum Sulawesi Tengah'); ?>

<?php $__env->startSection('content'); ?>
<div class="space-y-7 max-w-7xl mx-auto" x-data="{
    openRabModal: false,
    openDprModal: false,
    openSptjmModal: false,
    openNominatifModal: false,
    openSppModal: false,
    openKuitansiModal: false,
    selectedTripId: '<?php echo e($approvedTrips->first()->id ?? ''); ?>'
}">

    <!-- 1. BANNER PANDUAN DENGAN AKSEN VISUAL KANWIL -->
    <div class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-slate-900 via-indigo-950 to-blue-900 p-6 md:p-8 text-white shadow-xl border border-slate-700/60">
        <!-- Logo Dekoratif Transparan di Latar Belakang -->
        <img src="<?php echo e(asset('images/logoperjadin.png')); ?>" alt="Watermark Logo"
             class="absolute -right-8 -bottom-12 w-64 h-64 object-contain opacity-10 pointer-events-none transform -rotate-12">

        <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-5">
            <div class="space-y-2 max-w-3xl">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 backdrop-blur-md border border-white/15 text-xs text-amber-300 font-bold">
                    <i class="fa-solid fa-stamp"></i>
                    <span>Standar Dokumen Administrasi & Keuangan Perjalanan Dinas</span>
                </div>
                <h3 class="text-xl md:text-2xl font-extrabold tracking-tight">
                    Template Dokumen Resmi Penatausahaan & SPJ Rampung
                </h3>
                <p class="text-xs md:text-sm text-slate-300 leading-relaxed">
                    Siapkan Nota Dinas permohonan penugasan atau cetak langsung seluruh naskah pertanggungjawaban anggaran riil yang telah disesuaikan dengan tata naskah dinas Kanwil Kemenkum Sulawesi Tengah.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2.5 shrink-0">
                <span class="px-4 py-2.5 rounded-2xl bg-white/10 border border-white/15 text-xs text-slate-200 font-semibold backdrop-blur-md flex items-center gap-2">
                    <i class="fa-solid fa-layer-group text-amber-400 text-sm"></i>
                    <span><strong>9</strong> Naskah Baku</span>
                </span>
                <span class="px-4 py-2.5 rounded-2xl bg-white/10 border border-white/15 text-xs text-slate-200 font-semibold backdrop-blur-md flex items-center gap-2">
                    <i class="fa-solid fa-file-circle-check text-emerald-400 text-sm"></i>
                    <span><strong><?php echo e($approvedTrips->count()); ?></strong> Ajuan Aktif</span>
                </span>
            </div>
        </div>
    </div>

    <!-- 2. GRID KARTU TEMPLATE DOKUMEN (9 NASKAH BAKU - 3 KOLOM SERAGAM) -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

        <!-- 0. NOTA DINAS PERMOHONAN SURAT TUGAS -->
        <div class="group bg-white rounded-3xl border border-slate-200/90 hover:border-cyan-400 p-6 shadow-xs hover:shadow-xl transition-all duration-300 flex flex-col justify-between space-y-5 hover:-translate-y-1">
            <div class="space-y-3.5">
                <div class="flex items-center justify-between">
                    <div class="w-12 h-12 rounded-2xl bg-cyan-50 text-cyan-600 border border-cyan-100 flex items-center justify-center text-lg shadow-inner group-hover:scale-110 transition-transform">
                        <i class="fa-solid fa-file-signature"></i>
                    </div>
                    <span class="px-2.5 py-1 bg-cyan-100/70 text-cyan-800 rounded-lg text-[10px] font-bold border border-cyan-200 uppercase tracking-wider">
                        Pra-Perjadin
                    </span>
                </div>
                <div>
                    <h4 class="font-extrabold text-base text-slate-900 group-hover:text-cyan-700 transition-colors">
                        Nota Dinas Permohonan ST
                    </h4>
                    <p class="text-xs text-slate-500 leading-relaxed mt-1.5">
                        Naskah pengajuan penerbitan Surat Tugas kepada Kakanwil dilengkapi pilihan rujukan dasar hukum per bidang/divisi dan daftar personil.
                    </p>
                </div>
            </div>
            <a href="<?php echo e(route('templates.nota_dinas.create', $approvedTrips->first()->id ?? null)); ?>" class="w-full py-3 bg-gradient-to-r from-cyan-600 to-cyan-700 hover:from-cyan-700 hover:to-cyan-800 text-white font-bold text-xs rounded-2xl shadow-sm hover:shadow-md transition flex items-center justify-center gap-2">
                <i class="fa-solid fa-pen-to-square"></i>
                <span>Buat & Cetak Nota Dinas</span>
            </a>
        </div>

        <!-- 1. Rincian Biaya & SPD Rampung (RAB) -->
        <div class="group bg-white rounded-3xl border border-slate-200/90 hover:border-sky-300 p-6 shadow-xs hover:shadow-xl transition-all duration-300 flex flex-col justify-between space-y-5 hover:-translate-y-1">
            <div class="space-y-3.5">
                <div class="flex items-center justify-between">
                    <div class="w-12 h-12 rounded-2xl bg-sky-50 text-sky-600 border border-sky-100 flex items-center justify-center text-lg shadow-inner group-hover:scale-110 transition-transform">
                        <i class="fa-solid fa-receipt"></i>
                    </div>
                    <span class="px-2.5 py-1 bg-slate-100 text-slate-600 rounded-lg text-[10px] font-bold border border-slate-200 uppercase tracking-wider">
                        A4 Portrait
                    </span>
                </div>
                <div>
                    <h4 class="font-extrabold text-base text-slate-900 group-hover:text-sky-700 transition-colors">
                        Rincian Biaya & RAB Riil
                    </h4>
                    <p class="text-xs text-slate-500 leading-relaxed mt-1.5">
                        Rincian pos pengeluaran anggaran perorangan yang ditandatangani oleh Bendahara Pengeluaran, Pelaksana Tugas, dan PPK.
                    </p>
                </div>
            </div>
            <button type="button" @click="openRabModal = true" class="w-full py-3 bg-gradient-to-r from-sky-600 to-sky-700 hover:from-sky-700 hover:to-sky-800 text-white font-bold text-xs rounded-2xl shadow-sm hover:shadow-md transition flex items-center justify-center gap-2">
                <i class="fa-solid fa-print"></i>
                <span>Cetak Rincian Rampung</span>
            </button>
        </div>

        <!-- 2. Daftar Pengeluaran Riil (DPR) -->
        <div class="group bg-white rounded-3xl border border-slate-200/90 hover:border-indigo-300 p-6 shadow-xs hover:shadow-xl transition-all duration-300 flex flex-col justify-between space-y-5 hover:-translate-y-1">
            <div class="space-y-3.5">
                <div class="flex items-center justify-between">
                    <div class="w-12 h-12 rounded-2xl bg-indigo-50 text-indigo-600 border border-indigo-100 flex items-center justify-center text-lg shadow-inner group-hover:scale-110 transition-transform">
                        <i class="fa-solid fa-file-lines"></i>
                    </div>
                    <span class="px-2.5 py-1 bg-slate-100 text-slate-600 rounded-lg text-[10px] font-bold border border-slate-200 uppercase tracking-wider">
                        A4 Portrait
                    </span>
                </div>
                <div>
                    <h4 class="font-extrabold text-base text-slate-900 group-hover:text-indigo-700 transition-colors">
                        Daftar Pengeluaran Riil (DPR)
                    </h4>
                    <p class="text-xs text-slate-500 leading-relaxed mt-1.5">
                        Pernyataan pengeluaran sah tanpa bukti kuitansi pihak ketiga (seperti uang harian riil dan transportasi lokal).
                    </p>
                </div>
            </div>
            <button type="button" @click="openDprModal = true" class="w-full py-3 bg-gradient-to-r from-indigo-600 to-indigo-700 hover:from-indigo-700 hover:to-indigo-800 text-white font-bold text-xs rounded-2xl shadow-sm hover:shadow-md transition flex items-center justify-center gap-2">
                <i class="fa-solid fa-print"></i>
                <span>Cetak Formulir DPR</span>
            </button>
        </div>

        <!-- 3. Kuitansi Pembayaran Lunas -->
        <div class="group bg-white rounded-3xl border border-slate-200/90 hover:border-emerald-300 p-6 shadow-xs hover:shadow-xl transition-all duration-300 flex flex-col justify-between space-y-5 hover:-translate-y-1">
            <div class="space-y-3.5">
                <div class="flex items-center justify-between">
                    <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 border border-emerald-100 flex items-center justify-center text-lg shadow-inner group-hover:scale-110 transition-transform">
                        <i class="fa-solid fa-money-check-dollar"></i>
                    </div>
                    <span class="px-2.5 py-1 bg-slate-100 text-slate-600 rounded-lg text-[10px] font-bold border border-slate-200 uppercase tracking-wider">
                        A4 Portrait
                    </span>
                </div>
                <div>
                    <h4 class="font-extrabold text-base text-slate-900 group-hover:text-emerald-700 transition-colors">
                        Kuitansi Pembayaran Lunas
                    </h4>
                    <p class="text-xs text-slate-500 leading-relaxed mt-1.5">
                        Kuitansi tanda terima dari KPA/PPK lengkap dengan pilihan personil penerima uang, pilihan pejabat PPK, pembebanan MAK 524111, dan terbilang rupiah baku.
                    </p>
                </div>
            </div>
            <button type="button" @click="openKuitansiModal = true" class="w-full py-3 bg-gradient-to-r from-emerald-600 to-emerald-700 hover:from-emerald-700 hover:to-emerald-800 text-white font-bold text-xs rounded-2xl shadow-sm hover:shadow-md transition flex items-center justify-center gap-2">
                <i class="fa-solid fa-print"></i>
                <span>Cetak Kuitansi Lunas</span>
            </button>
        </div>

        <!-- 4. Daftar Nominatif Perjadin (Landscape 18 Kolom) -->
        <div class="group bg-white rounded-3xl border border-slate-200/90 hover:border-amber-300 p-6 shadow-xs hover:shadow-xl transition-all duration-300 flex flex-col justify-between space-y-5 hover:-translate-y-1">
            <div class="space-y-3.5">
                <div class="flex items-center justify-between">
                    <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 border border-amber-100 flex items-center justify-center text-lg shadow-inner group-hover:scale-110 transition-transform">
                        <i class="fa-solid fa-table-list"></i>
                    </div>
                    <span class="px-2.5 py-1 bg-amber-100/70 text-amber-800 rounded-lg text-[10px] font-bold border border-amber-200 uppercase tracking-wider">
                        A4 Landscape
                    </span>
                </div>
                <div>
                    <h4 class="font-extrabold text-base text-slate-900 group-hover:text-amber-700 transition-colors">
                        Daftar Nominatif Perjadin
                    </h4>
                    <p class="text-xs text-slate-500 leading-relaxed mt-1.5">
                        Matriks 18 kolom penerimaan biaya, nama bank, dan nomor rekening tiap personil yang dapat disunting manual sebelum dicetak.
                    </p>
                </div>
            </div>
            <button type="button" @click="openNominatifModal = true" class="w-full py-3 bg-gradient-to-r from-amber-600 to-amber-700 hover:from-amber-700 hover:to-amber-800 text-white font-bold text-xs rounded-2xl shadow-sm hover:shadow-md transition flex items-center justify-center gap-2">
                <i class="fa-solid fa-print"></i>
                <span>Cetak Daftar Nominatif</span>
            </button>
        </div>

        <!-- 5. Laporan Hasil Pelaksanaan (Bab A-E & Foto GPS) -->
        <div class="group bg-white rounded-3xl border border-slate-200/90 hover:border-teal-300 p-6 shadow-xs hover:shadow-xl transition-all duration-300 flex flex-col justify-between space-y-5 hover:-translate-y-1">
            <div class="space-y-3.5">
                <div class="flex items-center justify-between">
                    <div class="w-12 h-12 rounded-2xl bg-teal-50 text-teal-600 border border-teal-100 flex items-center justify-center text-lg shadow-inner group-hover:scale-110 transition-transform">
                        <i class="fa-solid fa-square-poll-horizontal"></i>
                    </div>
                    <span class="px-2.5 py-1 bg-teal-100/70 text-teal-800 rounded-lg text-[10px] font-bold border border-teal-200 uppercase tracking-wider">
                        Editor & Foto
                    </span>
                </div>
                <div>
                    <h4 class="font-extrabold text-base text-slate-900 group-hover:text-teal-700 transition-colors">
                        Laporan Hasil Pelaksanaan
                    </h4>
                    <p class="text-xs text-slate-500 leading-relaxed mt-1.5">
                        Naskah resmi Bab A s/d E dengan indentasi paragraf dinas baku, form editor mandiri, dan lampiran foto dokumentasi 1 kolom besar.
                    </p>
                </div>
            </div>
            <a href="<?php echo e(route('templates.print.laporan', $approvedTrips->first()->id ?? null)); ?>" target="_blank" class="w-full py-3 bg-gradient-to-r from-teal-600 to-teal-700 hover:from-teal-700 hover:to-teal-800 text-white font-bold text-xs rounded-2xl shadow-sm hover:shadow-md transition flex items-center justify-center gap-2">
                <i class="fa-solid fa-print"></i>
                <span>Buka Editor & Cetak Laporan</span>
            </a>
        </div>

        <!-- 6. Surat Tanggung Jawab Mutlak (SPTJM) -->
        <div class="group bg-white rounded-3xl border border-slate-200/90 hover:border-rose-300 p-6 shadow-xs hover:shadow-xl transition-all duration-300 flex flex-col justify-between space-y-5 hover:-translate-y-1">
            <div class="space-y-3.5">
                <div class="flex items-center justify-between">
                    <div class="w-12 h-12 rounded-2xl bg-rose-50 text-rose-600 border border-rose-100 flex items-center justify-center text-lg shadow-inner group-hover:scale-110 transition-transform">
                        <i class="fa-solid fa-scale-balanced"></i>
                    </div>
                    <span class="px-2.5 py-1 bg-slate-100 text-slate-600 rounded-lg text-[10px] font-bold border border-slate-200 uppercase tracking-wider">
                        Bermaterai
                    </span>
                </div>
                <div>
                    <h4 class="font-extrabold text-base text-slate-900 group-hover:text-rose-700 transition-colors">
                        Surat Tanggung Jawab Mutlak
                    </h4>
                    <p class="text-xs text-slate-500 leading-relaxed mt-1.5">
                        Pernyataan keabsahan bukti pengeluaran riil dan kesediaan pengembalian ke kas negara apabila terdapat kelebihan perhitungan.
                    </p>
                </div>
            </div>
            <button type="button" @click="openSptjmModal = true" class="w-full py-3 bg-gradient-to-r from-rose-600 to-rose-700 hover:from-rose-700 hover:to-rose-800 text-white font-bold text-xs rounded-2xl shadow-sm hover:shadow-md transition flex items-center justify-center gap-2">
                <i class="fa-solid fa-print"></i>
                <span>Cetak Dokumen SPTJM</span>
            </button>
        </div>

        <!-- 7. Surat Permintaan Pembayaran (SPP) - 2 Halaman -->
        <div class="group bg-white rounded-3xl border border-slate-200/90 hover:border-blue-400 p-6 shadow-xs hover:shadow-xl transition-all duration-300 flex flex-col justify-between space-y-5 hover:-translate-y-1">
            <div class="space-y-3.5">
                <div class="flex items-center justify-between">
                    <div class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-600 border border-blue-100 flex items-center justify-center text-lg shadow-inner group-hover:scale-110 transition-transform">
                        <i class="fa-solid fa-file-invoice-dollar"></i>
                    </div>
                    <span class="px-2.5 py-1 bg-blue-100/70 text-blue-800 rounded-lg text-[10px] font-bold border border-blue-200 uppercase tracking-wider">
                        A4 Portrait (2 Hal)
                    </span>
                </div>
                <div>
                    <h4 class="font-extrabold text-base text-slate-900 group-hover:text-blue-700 transition-colors">
                        Surat Permintaan Pembayaran (SPP)
                    </h4>
                    <p class="text-xs text-slate-500 leading-relaxed mt-1.5">
                        Format resmi SPP LS-Banyak Penerima (2 halaman) lengkap dengan detail COA/MAK pengeluaran, uraian Surat Tugas, serta lampiran rekening dan NPWP pelaksana.
                    </p>
                </div>
            </div>
            <button type="button" @click="openSppModal = true" class="w-full py-3 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white font-bold text-xs rounded-2xl shadow-sm hover:shadow-md transition flex items-center justify-center gap-2">
                <i class="fa-solid fa-print"></i>
                <span>Cetak Dokumen SPP</span>
            </button>
        </div>

        <!-- 8. Check List Pengajuan SPM (Blanko Verifikasi) -->
        <div class="group bg-white rounded-3xl border border-slate-200/90 hover:border-purple-300 p-6 shadow-xs hover:shadow-xl transition-all duration-300 flex flex-col justify-between space-y-5 hover:-translate-y-1">
            <div class="space-y-3.5">
                <div class="flex items-center justify-between">
                    <div class="w-12 h-12 rounded-2xl bg-purple-50 text-purple-600 border border-purple-100 flex items-center justify-center text-lg shadow-inner group-hover:scale-110 transition-transform">
                        <i class="fa-solid fa-list-check"></i>
                    </div>
                    <span class="px-2.5 py-1 bg-purple-100 text-purple-800 rounded-lg text-[10px] font-bold border border-purple-200 uppercase tracking-wider">
                        Lembar Kendali Baku
                    </span>
                </div>
                <div>
                    <h4 class="font-extrabold text-base text-slate-900 group-hover:text-purple-700 transition-colors">
                        Check List Pengajuan SPM
                    </h4>
                    <p class="text-xs text-slate-500 leading-relaxed mt-1.5">
                        Blanko pengujian fisik kelengkapan berkas SPM LS Perjalanan Dinas, lengkap dengan kolom catatan verifikator dan kotak tanda tangan pemeriksa.
                    </p>
                </div>
            </div>
            <a href="<?php echo e(route('templates.print.checklist_spm')); ?>" target="_blank" class="w-full py-3 bg-gradient-to-r from-purple-600 to-purple-700 hover:from-purple-700 hover:to-purple-800 text-white font-bold text-xs rounded-2xl shadow-sm hover:shadow-md transition flex items-center justify-center gap-2">
                <i class="fa-solid fa-print"></i>
                <span>Cetak Blanko Check List SPM</span>
            </a>
        </div>

    </div>

    <!-- =================================================================
         MODAL-MODAL PILIH SURAT TUGAS PERJADIN
         ================================================================= -->

    <!-- 1. MODAL PILIH PERJADIN UNTUK CETAK RINCIAN BIAYA (RAB) -->
    <div x-show="openRabModal" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-xs p-4" x-cloak>
        <div class="bg-white rounded-3xl max-w-md w-full p-6 space-y-4 shadow-2xl border border-slate-100" @click.away="openRabModal = false">
            <div class="flex justify-between items-center border-b border-slate-100 pb-3">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center text-xs">
                        <i class="fa-solid fa-receipt"></i>
                    </div>
                    <h4 class="font-bold text-sm text-slate-900">Pilih Surat Tugas (RAB Riil)</h4>
                </div>
                <button type="button" @click="openRabModal = false" class="text-slate-400 hover:text-slate-600 p-1">
                    <i class="fa-solid fa-xmark text-sm"></i>
                </button>
            </div>

            <p class="text-xs text-slate-500">
                Pilih tugas dinas yang telah disetujui Bendahara untuk mencetak lembar Rincian Biaya resmi:
            </p>

            <div class="space-y-2 max-h-60 overflow-y-auto divide-y divide-slate-100 border border-slate-200 rounded-2xl p-2 bg-slate-50/70">
                <?php $__empty_1 = true; $__currentLoopData = $approvedTrips; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <label class="flex items-start gap-3 p-3 hover:bg-white rounded-xl cursor-pointer text-xs transition border border-transparent hover:border-slate-200">
                    <input type="radio" name="trip_select_rab" value="<?php echo e($t->id); ?>" x-model="selectedTripId" class="mt-0.5 text-sky-600 focus:ring-sky-500">
                    <div class="flex-1">
                        <strong class="text-slate-800 block font-mono text-[11px]"><?php echo e($t->nomor_surat ?? $t->nomor_nota_dinas); ?></strong>
                        <span class="text-slate-600 line-clamp-1 mt-0.5"><?php echo e($t->maksud_tujuan); ?></span>
                        <div class="flex items-center justify-between text-[11px] text-slate-400 mt-1.5">
                            <span><i class="fa-solid fa-location-dot text-rose-500 mr-1"></i><?php echo e($t->tujuan_kota); ?></span>
                            <span class="font-bold text-emerald-700">Rp <?php echo e(number_format($t->budgets->sum('estimasi_biaya'), 0, ',', '.')); ?></span>
                        </div>
                    </div>
                </label>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="p-4 text-center text-slate-400 text-xs">
                    Belum ada pengajuan perjadin yang disetujui.
                </div>
                <?php endif; ?>
            </div>

            <div class="pt-3 border-t border-slate-100 flex justify-end gap-2.5">
                <button type="button" @click="openRabModal = false" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-bold rounded-xl transition">
                    Batal
                </button>
                <button type="button" @click="if(selectedTripId) { window.open('<?php echo e(url('/templates/print-rincian')); ?>/' + selectedTripId, '_blank'); openRabModal = false; }" class="px-5 py-2.5 bg-sky-600 hover:bg-sky-700 text-white text-xs font-bold rounded-xl shadow-xs transition flex items-center gap-1.5">
                    <i class="fa-solid fa-print"></i>
                    <span>Buka Lembar RAB</span>
                </button>
            </div>
        </div>
    </div>

    <!-- 2. MODAL PILIH PERJADIN & POS ANGGARAN UNTUK CETAK FORMULIR DPR -->
    <div x-show="openDprModal" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-xs p-4" x-cloak>
        <div class="bg-white rounded-3xl max-w-lg w-full p-6 space-y-4 shadow-2xl border border-slate-100" @click.away="openDprModal = false">
            <div class="flex justify-between items-center border-b border-slate-100 pb-3">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center text-xs">
                        <i class="fa-solid fa-file-lines"></i>
                    </div>
                    <h4 class="font-bold text-sm text-slate-900">Pilih Perjalanan Dinas & Pos DPR</h4>
                </div>
                <button type="button" @click="openDprModal = false" class="text-slate-400 hover:text-slate-600 p-1">
                    <i class="fa-solid fa-xmark text-sm"></i>
                </button>
            </div>

            <!-- Tahap 1: Pilih Perjadin -->
            <div class="space-y-2">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">
                    1. Pilih Surat Tugas Perjadin:
                </label>
                <div class="space-y-2 max-h-40 overflow-y-auto divide-y divide-slate-100 border border-slate-200 rounded-2xl p-2 bg-slate-50/70">
                    <?php $__empty_1 = true; $__currentLoopData = $approvedTrips; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <label class="flex items-start gap-3 p-2.5 hover:bg-white rounded-xl cursor-pointer text-xs transition border border-transparent hover:border-slate-200">
                        <input type="radio" name="trip_select_dpr" value="<?php echo e($t->id); ?>" x-model="selectedTripId" class="mt-0.5 text-indigo-600 focus:ring-indigo-500">
                        <div class="flex-1">
                            <strong class="text-slate-800 block font-mono text-[11px]"><?php echo e($t->nomor_surat ?? $t->nomor_nota_dinas); ?></strong>
                            <span class="text-slate-600 line-clamp-1 mt-0.5"><?php echo e($t->maksud_tujuan); ?></span>
                            <div class="flex items-center justify-between text-[11px] text-slate-400 mt-1">
                                <span><i class="fa-solid fa-location-dot text-rose-500 mr-1"></i><?php echo e($t->tujuan_kota); ?></span>
                                <span class="font-bold text-indigo-700">Total: Rp <?php echo e(number_format($t->budgets->sum('estimasi_biaya'), 0, ',', '.')); ?></span>
                            </div>
                        </div>
                    </label>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="p-3 text-center text-slate-400 text-xs">
                        Belum ada pengajuan perjadin yang disetujui.
                    </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Tahap 2: Pilih Pos Anggaran -->
            <div class="space-y-2 pt-1 border-t border-slate-100">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">
                    2. Pilih Pos Anggaran Pengeluaran Riil:
                </label>
                <p class="text-[11px] text-slate-500">Komponen biaya yang tidak memiliki bukti kuitansi penyedia:</p>

                <?php $__currentLoopData = $approvedTrips; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div x-show="selectedTripId == '<?php echo e($t->id); ?>'" class="space-y-1.5 border border-indigo-100 bg-indigo-50/40 rounded-2xl p-3">
                    <?php $__empty_1 = true; $__currentLoopData = $t->budgets; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $b): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <label class="flex items-center justify-between p-2.5 bg-white rounded-xl border border-slate-200 cursor-pointer text-xs hover:border-indigo-300 transition">
                        <div class="flex items-center gap-2.5">
                            <input type="checkbox"
                                   class="dpr-pos-check dpr-pos-<?php echo e($t->id); ?> w-4 h-4 text-indigo-600 rounded border-slate-300 focus:ring-indigo-500"
                                   value="<?php echo e($b->id); ?>"
                                   <?php echo e(in_array(strtolower($b->kategori), ['uang harian', 'lainnya']) ? 'checked' : ''); ?>>
                            <div>
                                <strong class="text-slate-800 block"><?php echo e($b->kategori); ?></strong>
                                <span class="text-[10px] text-slate-500"><?php echo e($b->keterangan); ?></span>
                            </div>
                        </div>
                        <span class="font-bold text-slate-700">Rp <?php echo e(number_format($b->estimasi_biaya, 0, ',', '.')); ?></span>
                    </label>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <p class="text-xs text-slate-400 italic p-1">Belum ada rincian pos anggaran pada penugasan ini.</p>
                    <?php endif; ?>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>

            <!-- Tombol Aksi -->
            <div class="pt-3 border-t border-slate-100 flex justify-end gap-2.5">
                <button type="button" @click="openDprModal = false" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-bold rounded-xl transition">
                    Batal
                </button>
                <button type="button" @click="
                    let checkedPos = [];
                    document.querySelectorAll('.dpr-pos-' + selectedTripId + ':checked').forEach(el => checkedPos.push('pos[]=' + el.value));
                    let queryStr = checkedPos.length > 0 ? '?' + checkedPos.join('&') : '';
                    if (selectedTripId) {
                        window.open('<?php echo e(url('/templates/print-dpr')); ?>/' + selectedTripId + queryStr, '_blank');
                        openDprModal = false;
                    } else {
                        alert('Silakan pilih salah satu surat tugas perjalanan dinas.');
                    }
                " class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold rounded-xl shadow-xs flex items-center gap-1.5 transition">
                    <i class="fa-solid fa-print"></i>
                    <span>Buka & Cetak DPR</span>
                </button>
            </div>
        </div>
    </div>

    <!-- 3. MODAL PILIH PERJADIN UNTUK CETAK DAFTAR NOMINATIF -->
    <div x-show="openNominatifModal" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-xs p-4" x-cloak>
        <div class="bg-white rounded-3xl max-w-md w-full p-6 space-y-4 shadow-2xl border border-slate-100" @click.away="openNominatifModal = false">
            <div class="flex justify-between items-center border-b border-slate-100 pb-3">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center text-xs">
                        <i class="fa-solid fa-table-list"></i>
                    </div>
                    <h4 class="font-bold text-sm text-slate-900">Pilih Tugas Dinas (Daftar Nominatif)</h4>
                </div>
                <button type="button" @click="openNominatifModal = false" class="text-slate-400 hover:text-slate-600 p-1">
                    <i class="fa-solid fa-xmark text-sm"></i>
                </button>
            </div>

            <p class="text-xs text-slate-500">
                Pilih surat tugas yang ingin dicetak matriks Daftar Nominatif Perjadin-nya (18 Kolom):
            </p>

            <div class="space-y-2 max-h-60 overflow-y-auto divide-y divide-slate-100 border border-slate-200 rounded-2xl p-2 bg-slate-50/70">
                <?php $__empty_1 = true; $__currentLoopData = $approvedTrips; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <label class="flex items-start gap-3 p-3 hover:bg-white rounded-xl cursor-pointer text-xs transition border border-transparent hover:border-slate-200">
                    <input type="radio" name="trip_select_nominatif" value="<?php echo e($t->id); ?>" x-model="selectedTripId" class="mt-0.5 text-amber-600 focus:ring-amber-500">
                    <div class="flex-1">
                        <strong class="text-slate-800 block font-mono text-[11px]"><?php echo e($t->nomor_surat ?? $t->nomor_nota_dinas); ?></strong>
                        <span class="text-slate-600 line-clamp-1 mt-0.5"><?php echo e($t->maksud_tujuan); ?></span>
                        <div class="flex items-center justify-between text-[11px] text-slate-400 mt-1.5">
                            <span><i class="fa-solid fa-location-dot text-rose-500 mr-1"></i><?php echo e($t->tujuan_kota); ?></span>
                            <span class="font-bold text-amber-700">Rp <?php echo e(number_format($t->budgets->sum('estimasi_biaya'), 0, ',', '.')); ?> / orang</span>
                        </div>
                    </div>
                </label>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="p-4 text-center text-slate-400 text-xs">
                    Belum ada pengajuan perjadin yang disetujui.
                </div>
                <?php endif; ?>
            </div>

            <div class="pt-3 border-t border-slate-100 flex justify-end gap-2.5">
                <button type="button" @click="openNominatifModal = false" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-bold rounded-xl transition">
                    Batal
                </button>
                <button type="button" @click="if(selectedTripId) { window.open('<?php echo e(url('/templates/print-nominatif')); ?>/' + selectedTripId, '_blank'); openNominatifModal = false; }" class="px-5 py-2.5 bg-amber-600 hover:bg-amber-700 text-white text-xs font-bold rounded-xl shadow-xs transition flex items-center gap-1.5">
                    <i class="fa-solid fa-print"></i>
                    <span>Buka Editor & Cetak</span>
                </button>
            </div>
        </div>
    </div>

    <!-- 4. MODAL PILIH PERJADIN UNTUK CETAK SPTJM -->
    <div x-show="openSptjmModal" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-xs p-4" x-cloak>
        <div class="bg-white rounded-3xl max-w-md w-full p-6 space-y-4 shadow-2xl border border-slate-100" @click.away="openSptjmModal = false">
            <div class="flex justify-between items-center border-b border-slate-100 pb-3">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center text-xs">
                        <i class="fa-solid fa-scale-balanced"></i>
                    </div>
                    <h4 class="font-bold text-sm text-slate-900">Pilih Surat Tugas (SPTJM)</h4>
                </div>
                <button type="button" @click="openSptjmModal = false" class="text-slate-400 hover:text-slate-600 p-1">
                    <i class="fa-solid fa-xmark text-sm"></i>
                </button>
            </div>

            <p class="text-xs text-slate-500">
                Pilih tugas dinas yang ingin dicetak naskah Surat Pernyataan Tanggung Jawab Mutlak (SPTJM)-nya:
            </p>

            <div class="space-y-2 max-h-60 overflow-y-auto divide-y divide-slate-100 border border-slate-200 rounded-2xl p-2 bg-slate-50/70">
                <?php $__empty_1 = true; $__currentLoopData = $approvedTrips; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <label class="flex items-start gap-3 p-3 hover:bg-white rounded-xl cursor-pointer text-xs transition border border-transparent hover:border-slate-200">
                    <input type="radio" name="trip_select_sptjm" value="<?php echo e($t->id); ?>" x-model="selectedTripId" class="mt-0.5 text-rose-600 focus:ring-rose-500">
                    <div class="flex-1">
                        <strong class="text-slate-800 block font-mono text-[11px]"><?php echo e($t->nomor_surat ?? $t->nomor_nota_dinas); ?></strong>
                        <span class="text-slate-600 line-clamp-1 mt-0.5"><?php echo e($t->maksud_tujuan); ?></span>
                        <div class="flex items-center justify-between text-[11px] text-slate-400 mt-1.5">
                            <span><i class="fa-solid fa-location-dot text-rose-500 mr-1"></i><?php echo e($t->tujuan_kota); ?></span>
                            <span class="font-bold text-rose-700">Rp <?php echo e(number_format($t->budgets->sum('estimasi_biaya'), 0, ',', '.')); ?></span>
                        </div>
                    </div>
                </label>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="p-4 text-center text-slate-400 text-xs">
                    Belum ada pengajuan perjadin yang disetujui.
                </div>
                <?php endif; ?>
            </div>

            <div class="pt-3 border-t border-slate-100 flex justify-end gap-2.5">
                <button type="button" @click="openSptjmModal = false" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-bold rounded-xl transition">
                    Batal
                </button>
                <button type="button" @click="if(selectedTripId) { window.open('<?php echo e(url('/templates/print-sptjm')); ?>/' + selectedTripId, '_blank'); openSptjmModal = false; }" class="px-5 py-2.5 bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold rounded-xl shadow-xs transition flex items-center gap-1.5">
                    <i class="fa-solid fa-print"></i>
                    <span>Buka Lembar SPTJM</span>
                </button>
            </div>
        </div>
    </div>

    <!-- 5. MODAL PILIH PERJADIN UNTUK CETAK SPP -->
    <div x-show="openSppModal" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-xs p-4" x-cloak>
        <div class="bg-white rounded-3xl max-w-md w-full p-6 space-y-4 shadow-2xl border border-slate-100" @click.away="openSppModal = false">
            <div class="flex justify-between items-center border-b border-slate-100 pb-3">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center text-xs">
                        <i class="fa-solid fa-file-invoice-dollar"></i>
                    </div>
                    <h4 class="font-bold text-sm text-slate-900">Pilih Surat Tugas (Dokumen SPP)</h4>
                </div>
                <button type="button" @click="openSppModal = false" class="text-slate-400 hover:text-slate-600 p-1">
                    <i class="fa-solid fa-xmark text-sm"></i>
                </button>
            </div>

            <p class="text-xs text-slate-500">
                Pilih perjalanan dinas untuk mencetak Surat Permintaan Pembayaran (SPP) 2 halaman beserta lampiran rekening penerima:
            </p>

            <div class="space-y-2 max-h-60 overflow-y-auto divide-y divide-slate-100 border border-slate-200 rounded-2xl p-2 bg-slate-50/70">
                <?php $__empty_1 = true; $__currentLoopData = $approvedTrips; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <label class="flex items-start gap-3 p-3 hover:bg-white rounded-xl cursor-pointer text-xs transition border border-transparent hover:border-slate-200">
                    <input type="radio" name="trip_select_spp" value="<?php echo e($t->id); ?>" x-model="selectedTripId" class="mt-0.5 text-blue-600 focus:ring-blue-500">
                    <div class="flex-1">
                        <strong class="text-slate-800 block font-mono text-[11px]"><?php echo e($t->nomor_surat ?? $t->nomor_nota_dinas); ?></strong>
                        <span class="text-slate-600 line-clamp-1 mt-0.5"><?php echo e($t->maksud_tujuan); ?></span>
                        <div class="flex items-center justify-between text-[11px] text-slate-400 mt-1.5">
                            <span><i class="fa-solid fa-location-dot text-rose-500 mr-1"></i><?php echo e($t->tujuan_kota); ?></span>
                            <span class="font-bold text-blue-700">Rp <?php echo e(number_format($t->budgets->sum('estimasi_biaya'), 0, ',', '.')); ?> / org</span>
                        </div>
                    </div>
                </label>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="p-4 text-center text-slate-400 text-xs">
                    Belum ada pengajuan perjadin yang disetujui.
                </div>
                <?php endif; ?>
            </div>

            <div class="pt-3 border-t border-slate-100 flex justify-end gap-2.5">
                <button type="button" @click="openSppModal = false" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-bold rounded-xl transition">
                    Batal
                </button>
                <button type="button" @click="if(selectedTripId) { window.open('<?php echo e(url('/templates/print-spp')); ?>/' + selectedTripId, '_blank'); openSppModal = false; }" class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold rounded-xl shadow-xs transition flex items-center gap-1.5">
                    <i class="fa-solid fa-print"></i>
                    <span>Buka & Cetak SPP</span>
                </button>
            </div>
        </div>
    </div>

    <!-- 6. MODAL PILIH PERJADIN UNTUK CETAK KUITANSI PEMBAYARAN LUNAS (KPL) -->
    <div x-show="openKuitansiModal" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-xs p-4" x-cloak>
        <div class="bg-white rounded-3xl max-w-md w-full p-6 space-y-4 shadow-2xl border border-slate-100" @click.away="openKuitansiModal = false">
            <div class="flex justify-between items-center border-b border-slate-100 pb-3">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xs">
                        <i class="fa-solid fa-money-check-dollar"></i>
                    </div>
                    <h4 class="font-bold text-sm text-slate-900">Pilih Surat Tugas (Kuitansi Lunas)</h4>
                </div>
                <button type="button" @click="openKuitansiModal = false" class="text-slate-400 hover:text-slate-600 p-1">
                    <i class="fa-solid fa-xmark text-sm"></i>
                </button>
            </div>

            <p class="text-xs text-slate-500">
                Pilih perjalanan dinas untuk mencetak Kuitansi Pembayaran Lunas (KPL). Di halaman cetak, Anda dapat memilih nama masing-masing penerima uang dan PPK:
            </p>

            <div class="space-y-2 max-h-60 overflow-y-auto divide-y divide-slate-100 border border-slate-200 rounded-2xl p-2 bg-slate-50/70">
                <?php $__empty_1 = true; $__currentLoopData = $approvedTrips; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <label class="flex items-start gap-3 p-3 hover:bg-white rounded-xl cursor-pointer text-xs transition border border-transparent hover:border-slate-200">
                    <input type="radio" name="trip_select_kuitansi" value="<?php echo e($t->id); ?>" x-model="selectedTripId" class="mt-0.5 text-emerald-600 focus:ring-emerald-500">
                    <div class="flex-1">
                        <strong class="text-slate-800 block font-mono text-[11px]"><?php echo e($t->nomor_surat ?? $t->nomor_nota_dinas); ?></strong>
                        <span class="text-slate-600 line-clamp-1 mt-0.5"><?php echo e($t->maksud_tujuan); ?></span>
                        <div class="flex items-center justify-between text-[11px] text-slate-400 mt-1.5">
                            <span><i class="fa-solid fa-location-dot text-rose-500 mr-1"></i><?php echo e($t->tujuan_kota); ?></span>
                            <span class="font-bold text-emerald-700">Rp <?php echo e(number_format($t->budgets->sum('estimasi_biaya'), 0, ',', '.')); ?> / org</span>
                        </div>
                    </div>
                </label>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="p-4 text-center text-slate-400 text-xs">
                    Belum ada pengajuan perjadin yang disetujui.
                </div>
                <?php endif; ?>
            </div>

            <div class="pt-3 border-t border-slate-100 flex justify-end gap-2.5">
                <button type="button" @click="openKuitansiModal = false" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-bold rounded-xl transition">
                    Batal
                </button>
                <button type="button" @click="if(selectedTripId) { window.open('<?php echo e(url('/templates/print-kuitansi')); ?>/' + selectedTripId, '_blank'); openKuitansiModal = false; }" class="px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold rounded-xl shadow-xs transition flex items-center gap-1.5">
                    <i class="fa-solid fa-print"></i>
                    <span>Buka Kuitansi Lunas</span>
                </button>
            </div>
        </div>
    </div>

</div>

<!-- AlpineJS CDN -->
<script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\webperjalanandinas\resources\views/templates/index.blade.php ENDPATH**/ ?>