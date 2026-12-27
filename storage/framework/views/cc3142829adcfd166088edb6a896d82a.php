<?php $__env->startSection('title', 'Input Personil Nota Dinas'); ?>
<?php $__env->startSection('page_title', 'Form Persiapan Nota Dinas'); ?>
<?php $__env->startSection('page_subtitle', 'Tentukan personil yang akan bertugas dan rincian kegiatan sebelum mencetak Nota Dinas'); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-5xl mx-auto space-y-6" x-data="{ openModalPegawai: false }">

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
                KEMENTERIAN HUKUM REPUBLIK INDONESIA<br>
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
                <p>I. Rujukan : <span class="px-1.5 py-0.5 rounded bg-cyan-100 border border-cyan-400 text-cyan-900 font-bold font-sans text-[9.5px]">[Rujukan Dasar Hukum & DIPA Sesuai Bidang]</span></p>
                <p>
                    II. Berdasarkan rujukan di atas, bersama ini disampaikan bahwa
                    <span class="px-2 py-0.5 rounded bg-teal-100 border border-teal-400 text-teal-900 font-bold font-sans text-[9.5px] inline-block my-0.5">
                        ④ [Bidang / Tim Kerja Pelaksana]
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
                    <input type="text" name="jabatan_pengirim" required placeholder="Contoh: Kepala Bagian Tata Usaha dan Umum" class="w-full text-xs px-3.5 py-2.5 border border-slate-300 rounded-xl focus:ring-2 focus:ring-sky-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1 flex items-center gap-1.5">
                        <span class="w-4 h-4 rounded-full bg-teal-100 text-teal-800 text-[10px] flex items-center justify-center font-bold">4</span>
                        <span>Bidang / Tim Kerja Pelaksana *</span>
                    </label>
                    <input type="text" name="bidang" required placeholder="Contoh: Tim Kerja Penyuluhan Hukum" class="w-full text-xs px-3.5 py-2.5 border border-slate-300 rounded-xl focus:ring-2 focus:ring-sky-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1 flex items-center gap-1.5">
                        <span class="w-4 h-4 rounded-full bg-indigo-100 text-indigo-800 text-[10px] flex items-center justify-center font-bold">7</span>
                        <span>Pejabat Penandatangan *</span>
                    </label>
                    <input type="text" name="pejabat_penandatangan" required placeholder="Nama Pejabat Penandatangan" class="w-full text-xs px-3.5 py-2.5 border border-slate-300 rounded-xl focus:ring-2 focus:ring-sky-500 focus:outline-none">
                </div>
            </div>

            <!-- Rujukan Nota Dinas (Bisa Pilih Template Bidang atau Edit Manual) -->
            <div class="space-y-2">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <label class="block text-xs font-bold text-slate-700 flex items-center gap-1.5">
                        <span class="w-4 h-4 rounded-full bg-cyan-100 text-cyan-800 text-[10px] flex items-center justify-center font-bold">R</span>
                        <span>I. Rujukan Dasar Hukum / Anggaran (Klik tombol untuk ganti format per bidang) *</span>
                    </label>
                    <div class="flex flex-wrap gap-1.5 text-[10px]">
                        <button type="button" onclick="setRujukan('umum')" class="px-2.5 py-1 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold rounded-lg border border-slate-300 transition">
                            Bag. TU & Umum
                        </button>
                        <button type="button" onclick="setRujukan('ki')" class="px-2.5 py-1 bg-amber-50 hover:bg-amber-100 text-amber-800 font-bold rounded-lg border border-amber-200 transition">
                            Bid. Kekayaan Intelektual
                        </button>
                        <button type="button" onclick="setRujukan('ahu')" class="px-2.5 py-1 bg-sky-50 hover:bg-sky-100 text-sky-800 font-bold rounded-lg border border-sky-200 transition">
                            Bid. AHU
                        </button>
                        <button type="button" onclick="setRujukan('p3h')" class="px-2.5 py-1 bg-emerald-50 hover:bg-emerald-100 text-emerald-800 font-bold rounded-lg border border-emerald-200 transition">
                            Divisi P3H
                        </button>
                    </div>
                </div>
                <textarea id="input_rujukan" name="rujukan" rows="5" required class="w-full text-xs px-3.5 py-2.5 border border-slate-300 rounded-xl focus:ring-2 focus:ring-sky-500 focus:outline-none leading-relaxed font-mono">a. Peraturan Pemerintah Nomor 11 Tahun 2017 tentang Manajemen Pegawai Negeri Sipil;
b. Peraturan Menteri Keuangan tentang Standar Biaya Masukan Tahun Anggaran <?php echo e(date('Y')); ?>;
c. Peraturan Menteri Hukum Republik Indonesia Nomor 1 Tahun 2024 Tentang Organisasi dan Tata Kerja Kementerian Hukum;
d. Peraturan Menteri Hukum Republik Indonesia Nomor 2 Tahun 2024 Tentang Organisasi dan Tata Kerja Kantor Wilayah Kementerian Hukum;
e. Daftar Isian Pelaksanaan Anggaran (DIPA) Kantor Wilayah Kementerian Hukum Sulawesi Tengah Tahun Anggaran <?php echo e(date('Y')); ?>.</textarea>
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
                    <button type="button" @click="openModalPegawai = true" class="px-3 py-1.5 bg-sky-50 hover:bg-sky-100 text-sky-700 border border-sky-200 text-xs font-bold rounded-lg transition flex items-center gap-1.5">
                        <i class="fa-solid fa-user-plus text-[11px]"></i>
                        <span>+ Tambah Pegawai Baru</span>
                    </button>
                </div>

                <!-- Kotak Pencarian Pegawai (Live Search) -->
                <div class="relative">
                    <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                    <input
                        type="text"
                        id="searchPersonilNota"
                        oninput="filterPegawai('searchPersonilNota', 'listPersonilNota')"
                        placeholder="Cari nama pegawai, NIP, golongan, atau jabatan..."
                        class="w-full pl-9 pr-4 py-2.5 text-xs rounded-xl border border-slate-200 bg-slate-50 focus:bg-white focus:border-sky-500 focus:ring-2 focus:ring-sky-500/20 outline-none transition"
                    >
                </div>

                <!-- List Pegawai -->
                <div id="listPersonilNota" class="max-h-64 overflow-y-auto border border-slate-200 rounded-xl divide-y divide-slate-100 p-2 bg-white">
                    <?php $__empty_1 = true; $__currentLoopData = $pegawai; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <label class="personil-item flex items-center gap-3 p-2.5 hover:bg-slate-50 rounded-lg cursor-pointer text-xs transition">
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

                    <div id="empty-listPersonilNota" class="hidden p-4 text-center text-slate-400 text-xs">
                        Pegawai dengan kata kunci tersebut tidak ditemukan.
                    </div>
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

    <!-- Modal Tambah Pegawai Cepat -->
    <div x-show="openModalPegawai" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 p-4" x-cloak>
        <div class="bg-white rounded-2xl max-w-lg w-full p-6 space-y-4 shadow-2xl max-h-[90vh] overflow-y-auto" @click.away="openModalPegawai = false">
            <div class="flex justify-between items-center border-b border-slate-100 pb-3">
                <h4 class="font-bold text-sm text-slate-900">Tambah Data Pegawai Kanwil</h4>
                <button type="button" @click="openModalPegawai = false" class="text-slate-400 hover:text-slate-600">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <form action="<?php echo e(route('employees.quick_store')); ?>" method="POST" class="space-y-3">
                <?php echo csrf_field(); ?>

                <!-- NIP & Nama -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">NIP *</label>
                    <input type="text" name="nip" required placeholder="Contoh: 198701102006041001" class="w-full text-xs px-3 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-1 focus:ring-sky-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Nama Lengkap (Tanpa Gelar) *</label>
                    <input type="text" name="name" required placeholder="Contoh: Herry Kresnawan" class="w-full text-xs px-3 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-1 focus:ring-sky-500">
                </div>

                <div class="grid grid-cols-3 gap-2">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Gelar</label>
                        <input type="text" name="gelar" placeholder="S.H. / M.H." class="w-full text-xs px-3 py-2 border border-slate-300 rounded-lg focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Pangkat</label>
                        <input type="text" name="pangkat" placeholder="Penata Tk.I" class="w-full text-xs px-3 py-2 border border-slate-300 rounded-lg focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Golongan</label>
                        <input type="text" name="golongan" placeholder="III/d atau IX" class="w-full text-xs px-3 py-2 border border-slate-300 rounded-lg focus:outline-none">
                    </div>
                </div>

                <!-- Divisi / Bagian (Unit Utama) -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Divisi / Bagian *</label>
                    <select id="select_bidang" name="bidang" onchange="updateSubbidangOptions()" required class="w-full text-xs px-3 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-1 focus:ring-sky-500 bg-white">
                        <option value="Bagian Tata Usaha dan Umum">Bagian Tata Usaha dan Umum</option>
                        <option value="Divisi Pelayanan Hukum">Divisi Pelayanan Hukum</option>
                        <option value="Divisi Peraturan Perundang-undangan dan Pembinaan Hukum (P3H)">Divisi Peraturan Perundang-undangan dan Pembinaan Hukum (P3H)</option>
                        <option value="Pimpinan Kantor Wilayah">Pimpinan Kantor Wilayah</option>
                    </select>
                </div>

                <!-- Bidang / Tim Kerja (Dinamis sesuai Divisi / Bagian) -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Bidang / Tim Kerja *</label>
                    <select id="select_subbidang" name="subbidang" required class="w-full text-xs px-3 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-1 focus:ring-sky-500 bg-white">
                        <!-- Diisi otomatis oleh JavaScript -->
                    </select>
                </div>

                <!-- Pilihan Jabatan (Sesuai Struktur Kanwil Kemenkum) -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Jabatan *</label>
                    <select name="jabatan" required class="w-full text-xs px-3 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-1 focus:ring-sky-500 bg-white">
                        <optgroup label="Jabatan Struktural (Pimpinan Tinggi Pratama & Administrator)">
                            <option value="Kepala Kantor Wilayah">Kepala Kantor Wilayah (Kakanwil)</option>
                            <option value="Kepala Divisi Pelayanan Hukum">Kepala Divisi Pelayanan Hukum</option>
                            <option value="Kepala Divisi Peraturan Perundang-undangan dan Pembinaan Hukum">Kepala Divisi Peraturan Perundang-undangan dan Pembinaan Hukum (P3H)</option>
                            <option value="Kepala Bagian Tata Usaha dan Umum">Kepala Bagian Tata Usaha dan Umum</option>
                            <option value="Kepala Bidang Kekayaan Intelektual">Kepala Bidang Kekayaan Intelektual</option>
                            <option value="Kepala Bidang Administrasi Hukum Umum">Kepala Bidang Administrasi Hukum Umum</option>
                        </optgroup>
                        <optgroup label="JFT — Divisi P3H (Perancangan, Penyuluhan, BSK)">
                            <option value="Perancang Peraturan Perundang-undangan">Perancang Peraturan Perundang-undangan</option>
                            <option value="Penyuluh Hukum">Penyuluh Hukum</option>
                            <option value="Analis Hukum">Analis Hukum</option>
                            <option value="Analis Kebijakan">Analis Kebijakan (BSK Hukum)</option>
                            <option value="Pembina Bantuan Hukum">Pembina Bantuan Hukum</option>
                            <option value="Pustakawan">Pustakawan (Pengelola JDIH)</option>
                        </optgroup>
                        <optgroup label="JFT — Divisi Pelayanan Hukum (KI & AHU)">
                            <option value="Analis Kekayaan Intelektual">Analis Kekayaan Intelektual</option>
                            <option value="Pemeriksa Kekayaan Intelektual">Pemeriksa Kekayaan Intelektual</option>
                            <option value="Analis Hukum (KI / AHU)">Analis Hukum (KI / AHU)</option>
                        </optgroup>
                        <optgroup label="JFT — Bagian Tata Usaha dan Umum">
                            <option value="Pranata Komputer">Pranata Komputer</option>
                            <option value="Pranata Humas">Pranata Humas</option>
                            <option value="Analis SDM Aparatur">Analis SDM Aparatur (Kepegawaian)</option>
                            <option value="Analis Pengelolaan Keuangan APBN">Analis Pengelolaan Keuangan APBN</option>
                            <option value="Perencana / Pengawas Program">Perencana / Pengawas Program</option>
                            <option value="Pengelola Pengadaan Barang/Jasa">Pengelola Pengadaan Barang/Jasa</option>
                            <option value="Arsiparis">Arsiparis</option>
                            <option value="Bendahara">Bendahara</option>
                            <option value="Auditor">Auditor / Analis Ortala</option>
                        </optgroup>
                        <optgroup label="Jabatan Pelaksana / Administrasi Umum">
                            <option value="Pengadministrasi Umum">Pengadministrasi Umum / Perkantoran</option>
                            <option value="Petugas Layanan / Front Office">Petugas Layanan / Front Office</option>
                            <option value="Pengolah Data dan Informasi">Pengolah Data dan Informasi</option>
                            <option value="Operator Layanan Operasional">Operator Layanan Operasional</option>
                        </optgroup>
                    </select>
                </div>

                <!-- Footer Modal -->
                <div class="pt-3 border-t border-slate-100 flex justify-end gap-2">
                    <button type="button" @click="openModalPegawai = false" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-bold rounded-xl">
                        Batal
                    </button>
                    <button type="submit" class="px-5 py-2 bg-sky-600 hover:bg-sky-700 text-white text-xs font-bold rounded-xl shadow-xs transition">
                        Simpan Pegawai
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>

<!-- Script Preset Rujukan, Dependent Dropdown & Live Search Pegawai -->
<script>
const subbidangMap = {
    'Bagian Tata Usaha dan Umum': [
        'Kepegawaian, Tata Usaha, dan Rumah Tangga',
        'Keuangan dan Barang Milik Negara (BMN)',
        'Program dan Anggaran (Pengawas Program & Evaluasi)',
        'Hubungan Masyarakat, Kerja Sama, dan RB',
        'Teknologi Informasi dan Pengolahan Data (TI / Prakom)'
    ],
    'Divisi Pelayanan Hukum': [
        'Bidang Kekayaan Intelektual (KI)',
        'Bidang Administrasi Hukum Umum (AHU)'
    ],
    'Divisi Peraturan Perundang-undangan dan Pembinaan Hukum (P3H)': [
        'Tim Kerja Perancangan Peraturan Perundang-undangan',
        'Tim Kerja Penyuluhan Hukum, Bantuan Hukum, dan JDIH',
        'Tim Kerja Badan Strategi Kebijakan (BSK) Hukum'
    ],
    'Pimpinan Kantor Wilayah': [
        'Kantor Wilayah (Pimpinan)'
    ]
};

function updateSubbidangOptions() {
    const bidangSelect = document.getElementById('select_bidang');
    const subbidangSelect = document.getElementById('select_subbidang');
    if (!bidangSelect || !subbidangSelect) return;

    const options = subbidangMap[bidangSelect.value] || [];
    subbidangSelect.innerHTML = '';

    options.forEach(function(label) {
        const opt = document.createElement('option');
        opt.value = label;
        opt.textContent = label;
        subbidangSelect.appendChild(opt);
    });
}

document.addEventListener('DOMContentLoaded', function() {
    updateSubbidangOptions();
});

function setRujukan(tipe) {
    const tahun = "<?php echo e(date('Y')); ?>";
    const box = document.getElementById('input_rujukan');

    const templates = {
        umum: `a. Peraturan Pemerintah Nomor 11 Tahun 2017 tentang Manajemen Pegawai Negeri Sipil;\nb. Peraturan Menteri Keuangan tentang Standar Biaya Masukan Tahun Anggaran ${tahun};\nc. Peraturan Menteri Hukum Republik Indonesia Nomor 1 Tahun 2024 Tentang Organisasi dan Tata Kerja Kementerian Hukum;\nd. Peraturan Menteri Hukum Republik Indonesia Nomor 2 Tahun 2024 Tentang Organisasi dan Tata Kerja Kantor Wilayah Kementerian Hukum;\ne. Daftar Isian Pelaksanaan Anggaran (DIPA) Kantor Wilayah Kementerian Hukum Sulawesi Tengah Tahun Anggaran ${tahun}.`,
        ki: `a. Undang-Undang Nomor 31 Tahun 2000 Tentang Desain Industri;\nb. Undang-Undang Nomor 28 Tahun 2014 Tentang Hak Cipta;\nc. Undang-Undang Nomor 20 Tahun 2016 Tentang Merek dan Indikasi Geografis;\nd. Undang-Undang Nomor 13 Tahun 2016 Tentang Paten;\ne. Peraturan Menteri Hukum Republik Indonesia Nomor 1 Tahun 2024 Tentang Organisasi dan Tata Kerja Kementerian Hukum;\nf. Peraturan Menteri Hukum Republik Indonesia Nomor 2 Tahun 2024 Tentang Organisasi dan Tata Kerja Kantor Wilayah Kementerian Hukum;\ng. Daftar Isian Pelaksanaan Anggaran (DIPA) Kantor Wilayah Kementerian Hukum Sulawesi Tengah Tahun Anggaran ${tahun}.`,
        ahu: `a. Undang-Undang Nomor 40 Tahun 2007 Tentang Perseroan Terbatas;\nb. Undang-Undang Nomor 2 Tahun 2014 Tentang Jabatan Notaris;\nc. Undang-Undang Nomor 12 Tahun 2006 Tentang Kewarganegaraan Republik Indonesia;\nd. Peraturan Menteri Hukum Republik Indonesia Nomor 1 Tahun 2024 Tentang Organisasi dan Tata Kerja Kementerian Hukum;\ne. Peraturan Menteri Hukum Republik Indonesia Nomor 2 Tahun 2024 Tentang Organisasi dan Tata Kerja Kantor Wilayah Kementerian Hukum;\nf. Daftar Isian Pelaksanaan Anggaran (DIPA) Kantor Wilayah Kementerian Hukum Sulawesi Tengah Tahun Anggaran ${tahun}.`,
        p3h: `a. Undang-Undang Nomor 12 Tahun 2011 Tentang Pembentukan Peraturan Perundang-undangan;\nb. Undang-Undang Nomor 16 Tahun 2011 Tentang Bantuan Hukum;\nc. Peraturan Menteri Hukum Republik Indonesia Nomor 1 Tahun 2024 Tentang Organisasi dan Tata Kerja Kementerian Hukum;\nd. Peraturan Menteri Hukum Republik Indonesia Nomor 2 Tahun 2024 Tentang Organisasi dan Tata Kerja Kantor Wilayah Kementerian Hukum;\ne. Daftar Isian Pelaksanaan Anggaran (DIPA) Kantor Wilayah Kementerian Hukum Sulawesi Tengah Tahun Anggaran ${tahun}.`
    };

    if (templates[tipe]) {
        box.value = templates[tipe];
    }
}

function filterPegawai(inputId, listId) {
    const keyword = document.getElementById(inputId).value.toLowerCase().trim();
    const container = document.getElementById(listId);
    const items = container.querySelectorAll('.personil-item');
    const emptyState = document.getElementById('empty-' + listId);
    let visibleCount = 0;

    items.forEach(function(item) {
        const text = item.innerText.toLowerCase();
        if (text.includes(keyword)) {
            item.classList.remove('hidden');
            visibleCount++;
        } else {
            item.classList.add('hidden');
        }
    });

    if (emptyState) {
        emptyState.classList.toggle('hidden', visibleCount > 0);
    }
}
</script>

<!-- AlpineJS CDN untuk Modal -->
<script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\webperjalanandinas\resources\views/templates/create_nota_dinas.blade.php ENDPATH**/ ?>