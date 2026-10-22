<?php $__env->startSection('title', 'Input Personil Nota Dinas'); ?>
<?php $__env->startSection('page_title', 'Form Persiapan Nota Dinas'); ?>
<?php $__env->startSection('page_subtitle', 'Tentukan personil yang akan bertugas dan rincian kegiatan sebelum mencetak Nota Dinas'); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-5xl mx-auto space-y-6" x-data="{ openModal: false }">

    <!-- KARTU PANDUAN VISUAL TATA LETAK NOTA DINAS BERDASARKAN FIELD FORMULIR -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs space-y-4">
        <div class="border-b border-slate-100 pb-3 flex items-center justify-between">
            <div>
                <h4 class="font-bold text-slate-800 text-xs uppercase tracking-wider flex items-center gap-2">
                    <i class="fa-solid fa-circle-question text-sky-600 text-sm"></i>
                    Panduan Penempatan Field Formulir pada Naskah Nota Dinas Fisik
                </h4>
                <p class="text-[11px] text-slate-500">Perhatikan nomor penempatan setiap kolom input pada miniatur dokumen berikut sebelum mencetak.</p>
            </div>
            <span class="px-2.5 py-1 bg-sky-50 text-sky-700 rounded-lg text-[10px] font-bold border border-sky-200">
                Format Standar Nota Dinas Kanwil
            </span>
        </div>

        <!-- Miniatur Dokumen Fisik Nota Dinas Teranotasi -->
        <div class="border-2 border-slate-300 rounded-xl bg-slate-50 p-6 font-serif text-[10.5px] text-slate-900 space-y-3 shadow-inner">
            <!-- Kop Instansi -->
            <div class="text-center font-bold uppercase text-[10px] border-b-2 border-slate-800 pb-2 leading-tight">
                KEMENTERIAN HUKUM DAN HAK ASASI MANUSIA R.I.<br>
                KANTOR WILAYAH SULAWESI TENGAH
            </div>

            <div class="text-center font-bold tracking-widest underline text-xs pt-1">
                NOTA DINAS
            </div>

            <!-- Header Nota Dinas (Nomor, Tanggal, Pengirim) -->
            <div class="grid grid-cols-2 gap-3 border-b border-slate-200 pb-3">
                <div class="space-y-1">
                    <div class="flex items-center gap-1.5">
                        <span class="w-16 shrink-0">Nomor</span>:
                        <span class="px-2 py-0.5 rounded bg-blue-100 border border-blue-400 text-blue-900 font-bold font-sans text-[9.5px]">
                            ① [Nomor Nota Dinas]
                        </span>
                    </div>
                    <div><span class="w-16 inline-block">Sifat</span>: Biasa</div>
                    <div><span class="w-16 inline-block">Lampiran</span>: -</div>
                    <div><span class="w-16 inline-block">Hal</span>: Permohonan Penerbitan Surat Tugas</div>
                </div>

                <div class="space-y-1 text-right">
                    <div class="flex items-center justify-end gap-1.5">
                        <span>Palu, </span>
                        <span class="px-2 py-0.5 rounded bg-amber-100 border border-amber-400 text-amber-900 font-bold font-sans text-[9.5px]">
                            ② [Tanggal Nota Dinas]
                        </span>
                    </div>
                    <div class="text-left pt-1.5 leading-snug">
                        <span class="font-bold">Yth. Kepala Kantor Wilayah</span><br>
                        <div class="flex items-center gap-1.5 mt-0.5">
                            <span>Dari :</span>
                            <span class="px-2 py-0.5 rounded bg-purple-100 border border-purple-400 text-purple-900 font-bold font-sans text-[9.5px]">
                                ③ [Dari (Jabatan Pengirim)]
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Narasi Isi Paragraf I & II -->
            <div class="space-y-2 leading-relaxed text-justify pt-1">
                <p>I. Rujukan : DIPA Kantor Wilayah Kementerian Hukum Sulawesi Tengah TA 2026.</p>
                <p>
                    II. Berdasarkan rujukan di atas, bersama ini disampaikan bahwa
                    <span class="px-2 py-0.5 rounded bg-teal-100 border border-teal-400 text-teal-900 font-bold font-sans text-[9.5px] inline-block my-0.5">
                        ④ [Bidang / Subbidang Pelaksana]
                    </span>
                    akan melaksanakan kegiatan
                    <span class="px-2 py-0.5 rounded bg-rose-100 border border-rose-400 text-rose-900 font-bold font-sans text-[9.5px] inline-block my-0.5">
                        ⑤ [Uraian Pelaksanaan Kegiatan]
                    </span>.
                    Adapun pegawai yang akan bertugas adalah sebagai berikut:
                </p>
            </div>

            <!-- Daftar Personil Tim -->
            <div class="p-3 border-2 border-dashed border-emerald-400 bg-emerald-50/70 rounded-xl font-sans text-emerald-950 space-y-1">
                <span class="font-bold text-[10px] text-emerald-900 block uppercase tracking-wider">
                    ⑥ [Daftar Personil Yang Dicentang pada Form] :
                </span>
                <div class="pl-2 space-y-1 text-[10px]">
                    <div>1. <strong>Nama Pegawai Pertama</strong> &bull; NIP. 1987... &bull; Penata Tk.I (III/d) &bull; Jabatan Pegawai</div>
                    <div>2. <strong>Nama Pegawai Kedua</strong> &bull; NIP. 1992... &bull; Penata (III/c) &bull; Jabatan Pegawai</div>
                </div>
            </div>

            <!-- Tanda Tangan Pojok Kanan Bawah -->
            <div class="pt-3 flex justify-end font-sans">
                <div class="w-56 text-center space-y-8">
                    <span class="block text-[11px] font-medium text-slate-700">Pengirim Nota Dinas,</span>
                    <span class="px-2.5 py-1 rounded bg-indigo-100 border border-indigo-400 text-indigo-900 font-bold text-[10px] block shadow-2xs">
                        ⑦ [Pejabat Penandatangan]
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- KARTU FORMULIR PENGISIAN NOTA DINAS -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs p-8 space-y-6">
        <div class="border-b border-slate-100 pb-4 flex justify-between items-center">
            <div>
                <h3 class="text-base font-bold text-slate-800">Formulir Nota Dinas Permohonan Surat Tugas</h3>
                <p class="text-xs text-slate-500">Lengkapi data berikut sesuai panduan nomor ① sampai ⑦ di atas.</p>
            </div>
            <a href="<?php echo e(route('templates.index')); ?>" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-xl transition">
                Kembali
            </a>
        </div>

        <form action="<?php echo e(route('templates.print.nota_dinas', $trip->id ?? null)); ?>" method="POST" target="_blank" class="space-y-6">
            <?php echo csrf_field(); ?>

            <!-- 1 & 2: Nomor & Tanggal Nota Dinas -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1 flex items-center gap-1.5">
                        <span class="w-4 h-4 rounded-full bg-blue-100 text-blue-800 text-[10px] flex items-center justify-center font-bold">1</span>
                        <span>Nomor Nota Dinas *</span>
                    </label>
                    <input type="text" name="nomor_nota" value="W.24-UM.01.01-" required class="w-full text-xs px-3.5 py-2.5 border border-slate-300 rounded-xl focus:ring-2 focus:ring-sky-500 focus:outline-none font-semibold text-slate-800">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1 flex items-center gap-1.5">
                        <span class="w-4 h-4 rounded-full bg-amber-100 text-amber-800 text-[10px] flex items-center justify-center font-bold">2</span>
                        <span>Tanggal Nota Dinas *</span>
                    </label>
                    <input type="date"
                           name="tanggal_nota"
                           value="<?php echo e(old('tanggal_nota', date('Y-m-d'))); ?>"
                           required
                           class="w-full text-xs px-3 py-2 border border-slate-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-sky-500 bg-white font-semibold text-slate-800">
                </div>
            </div>

            <!-- 3, 4, 7: Jabatan Pengirim, Bidang Pelaksana & Penandatangan -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1 flex items-center gap-1.5">
                        <span class="w-4 h-4 rounded-full bg-purple-100 text-purple-800 text-[10px] flex items-center justify-center font-bold">3</span>
                        <span>Dari (Jabatan Pengirim) *</span>
                    </label>
                    <input type="text" name="jabatan_pengirim" required placeholder="Contoh: Kepala Divisi Pelayanan Hukum" class="w-full text-xs px-3.5 py-2.5 border border-slate-300 rounded-xl focus:ring-2 focus:ring-sky-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1 flex items-center gap-1.5">
                        <span class="w-4 h-4 rounded-full bg-teal-100 text-teal-800 text-[10px] flex items-center justify-center font-bold">4</span>
                        <span>Bidang / Subbidang Pelaksana *</span>
                    </label>
                    <input type="text" name="bidang" required placeholder="Contoh: Bidang Pelayanan Hukum" class="w-full text-xs px-3.5 py-2.5 border border-slate-300 rounded-xl focus:ring-2 focus:ring-sky-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1 flex items-center gap-1.5">
                        <span class="w-4 h-4 rounded-full bg-indigo-100 text-indigo-800 text-[10px] flex items-center justify-center font-bold">7</span>
                        <span>Pejabat Penandatangan *</span>
                    </label>
                    <input type="text" name="pejabat_penandatangan" required placeholder="Nama Pejabat Penandatangan" class="w-full text-xs px-3.5 py-2.5 border border-slate-300 rounded-xl focus:ring-2 focus:ring-sky-500 focus:outline-none">
                </div>
            </div>

            <!-- 5: Uraian Kegiatan -->
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1 flex items-center gap-1.5">
                    <span class="w-4 h-4 rounded-full bg-rose-100 text-rose-800 text-[10px] flex items-center justify-center font-bold">5</span>
                    <span>Uraian Pelaksanaan Kegiatan *</span>
                </label>
                <textarea name="kegiatan" rows="3" required placeholder="Tuliskan maksud atau uraian penugasan yang akan dilaksanakan..." class="w-full text-xs px-3.5 py-2.5 border border-slate-300 rounded-xl focus:ring-2 focus:ring-sky-500 focus:outline-none leading-relaxed"></textarea>
            </div>

            <!-- 6: Pemilihan Personil yang Bertugas -->
            <div class="space-y-3">
                <div class="flex items-center justify-between border-b border-slate-100 pb-2">
                    <div>
                        <label class="text-xs font-bold text-slate-800 uppercase tracking-wider block flex items-center gap-1.5">
                            <span class="w-4 h-4 rounded-full bg-emerald-100 text-emerald-800 text-[10px] flex items-center justify-center font-bold">6</span>
                            <span>Pilih Personil yang Akan Bertugas</span>
                        </label>
                        <span class="text-[11px] text-slate-400">Centang pegawai yang ditugaskan dalam Nota Dinas</span>
                    </div>
                    <!-- Tombol Buka Pop-up Tambah Pegawai -->
                    <button type="button" @click="openModal = true" class="px-3 py-1.5 bg-sky-50 hover:bg-sky-100 text-sky-700 border border-sky-200 text-xs font-bold rounded-lg transition flex items-center gap-1.5">
                        <i class="fa-solid fa-user-plus text-[11px]"></i>
                        <span>+ Tambah Pegawai Baru</span>
                    </button>
                </div>

                <!-- List Pegawai -->
                <div class="max-h-64 overflow-y-auto border border-slate-200 rounded-xl divide-y divide-slate-100 p-2">
                    <?php $__empty_1 = true; $__currentLoopData = $pegawai; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <label class="flex items-center gap-3 p-2.5 hover:bg-slate-50 rounded-lg cursor-pointer text-xs">
                        <input type="checkbox" name="personil_ids[]" value="<?php echo e($p->id); ?>" class="w-4 h-4 text-sky-600 rounded border-slate-300 focus:ring-sky-500">
                        <div class="flex-1">
                            <strong class="text-slate-800"><?php echo e($p->name); ?><?php echo e($p->gelar ? ', '.$p->gelar : ''); ?></strong>
                            <span class="block text-[11px] text-slate-400">
                                NIP: <?php echo e($p->nip ?? '-'); ?> &bull; Gol: <?php echo e($p->golongan ?? '-'); ?> (<?php echo e($p->pangkat ?? '-'); ?>) &bull; <?php echo e($p->jabatan ?? '-'); ?>

                            </span>
                        </div>
                    </label>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="p-4 text-center text-slate-400 text-xs">
                        Belum ada data pegawai. Silakan klik tombol <strong>+ Tambah Pegawai Baru</strong> di atas.
                    </div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="pt-4 border-t border-slate-100 flex justify-end gap-3">
                <button type="submit" class="px-6 py-2.5 bg-sky-600 hover:bg-sky-700 text-white text-xs font-bold rounded-xl shadow-xs transition flex items-center gap-2">
                    <i class="fa-solid fa-print"></i>
                    <span>Pratinjau & Cetak Nota Dinas</span>
                </button>
            </div>
        </form>
    </div>

    <!-- Modal Pop-up Tambah Pegawai Baru -->
    <div x-show="openModal" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4" x-cloak>
        <div class="bg-white rounded-2xl max-w-md w-full p-6 space-y-4 shadow-xl" @click.away="openModal = false">
            <div class="flex justify-between items-center border-b border-slate-100 pb-3">
                <h4 class="font-bold text-sm text-slate-800">Tambah Data Pegawai Kanwil</h4>
                <button type="button" @click="openModal = false" class="text-slate-400 hover:text-slate-600">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <form action="<?php echo e(route('employees.quick_store')); ?>" method="POST" class="space-y-3">
                <?php echo csrf_field(); ?>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">NIP *</label>
                    <input type="text" name="nip" required placeholder="Contoh: 198701102006041001" class="w-full text-xs px-3 py-2 border border-slate-300 rounded-lg focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Nama Lengkap (Tanpa Gelar) *</label>
                    <input type="text" name="name" required placeholder="Contoh: Herry Kresnawan" class="w-full text-xs px-3 py-2 border border-slate-300 rounded-lg focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Gelar Akademik</label>
                    <input type="text" name="gelar" placeholder="Contoh: S.H. / S.E / M.H." class="w-full text-xs px-3 py-2 border border-slate-300 rounded-lg focus:outline-none">
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Pangkat</label>
                        <input type="text" name="pangkat" placeholder="Contoh: Penata Tk.I" class="w-full text-xs px-3 py-2 border border-slate-300 rounded-lg focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Golongan</label>
                        <input type="text" name="golongan" placeholder="Contoh: III/d atau IX" class="w-full text-xs px-3 py-2 border border-slate-300 rounded-lg focus:outline-none">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Jabatan *</label>
                    <input type="text" name="jabatan" required placeholder="Contoh: Analis Kekayaan Intelektual Ahli Muda" class="w-full text-xs px-3 py-2 border border-slate-300 rounded-lg focus:outline-none">
                </div>

                <div class="pt-3 border-t border-slate-100 flex justify-end gap-2">
                    <button type="button" @click="openModal = false" class="px-4 py-2 bg-slate-100 text-slate-600 text-xs font-bold rounded-lg">Batal</button>
                    <button type="submit" class="px-4 py-2 bg-sky-600 hover:bg-sky-700 text-white text-xs font-bold rounded-lg">Simpan Pegawai</button>
                </div>
            </form>
        </div>
    </div>

</div>

<!-- AlpineJS CDN untuk Modal -->
<script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\webperjalanandinas\resources\views/templates/create_nota_dinas.blade.php ENDPATH**/ ?>