<?php $__env->startSection('title', 'Dashboard Monitoring'); ?>
<?php $__env->startSection('page_title', 'Dashboard Monitoring & Penatausahaan'); ?>
<?php $__env->startSection('page_subtitle', 'Ringkasan operasional perjalanan dinas Kanwil Kementerian Hukum Sulawesi Tengah'); ?>

<?php $__env->startSection('content'); ?>
<div class="space-y-6 max-w-7xl mx-auto">

    <!-- 1. BANNER SAMBUTAN UTAMA DENGAN AKSEN LOGO KANWIL -->
    <div class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-slate-900 via-indigo-950 to-blue-900 p-7 text-white shadow-xl border border-slate-700/50">
        <!-- Logo Dekoratif Transparan -->
        <img src="<?php echo e(asset('images/logoperjadin.png')); ?>" alt="Logo Background"
             class="absolute -right-6 -bottom-10 w-64 h-64 object-contain opacity-15 pointer-events-none transform -rotate-12">

        <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div class="space-y-2 max-w-2xl">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 backdrop-blur-md border border-white/15 text-xs text-amber-300 font-semibold">
                    <i class="fa-solid fa-shield-halved"></i>
                    <span>Sistem Informasi Manajemen Perjalanan Dinas TA <?php echo e($trips->first() ? \Carbon\Carbon::parse($trips->first()->tanggal_berangkat)->format('Y') : date('Y')); ?></span>
                </div>
                <h2 class="text-2xl md:text-3xl font-extrabold tracking-tight">
                    Selamat Datang, <?php echo e(Auth::user()->name); ?><?php echo e(Auth::user()->gelar ? ', '.Auth::user()->gelar : ''); ?>!
                </h2>
                <p class="text-xs md:text-sm text-slate-300 leading-relaxed">
                    NIP. <?php echo e(Auth::user()->nip ?? '-'); ?> &bull;
                    <span class="text-amber-400 font-bold uppercase"><?php echo e(Auth::user()->role === 'ppk' ? 'PPK / Kepegawaian' : 'Bendahara Pengeluaran'); ?></span> &bull;
                    Kantor Wilayah Kementerian Hukum Sulawesi Tengah
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <?php if(Auth::user()->role === 'ppk'): ?>
                <a href="<?php echo e(route('trips.create')); ?>" class="px-5 py-2.5 bg-gradient-to-r from-sky-500 to-blue-600 hover:from-sky-600 hover:to-blue-700 text-white font-bold text-xs rounded-xl shadow-lg transition flex items-center gap-2">
                    <i class="fa-solid fa-paper-plane"></i>
                    <span>Ajukan Perjadin Baru</span>
                </a>
                <?php endif; ?>
                <a href="<?php echo e(route('templates.index')); ?>" class="px-5 py-2.5 bg-white/10 hover:bg-white/20 backdrop-blur-md border border-white/20 text-white font-bold text-xs rounded-xl shadow-md transition flex items-center gap-2">
                    <i class="fa-solid fa-folder-open"></i>
                    <span>Template Dokumen</span>
                </a>
                <a href="<?php echo e(route('panduan.index')); ?>" class="px-5 py-2.5 bg-amber-500/20 hover:bg-amber-500/30 backdrop-blur-md border border-amber-300/30 text-amber-200 font-bold text-xs rounded-xl shadow-md transition flex items-center gap-2">
                <i class="fa-solid fa-circle-question"></i>
                <span>Panduan Sistem</span>
            </a>
            </div>
        </div>
    </div>

    <!-- 2. KARTU STATISTIK PEMANTAUAN PROGRES PERJADIN -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <!-- Total Ajuan -->
        <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-xs flex items-center justify-between hover:shadow-md transition">
            <div class="space-y-1">
                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Total Pengajuan</span>
                <span class="text-2xl font-black text-slate-800"><?php echo e($trips->count()); ?></span>
                <span class="text-[10px] text-slate-500 block">Seluruh riwayat penugasan</span>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-sky-50 text-sky-600 border border-sky-100 flex items-center justify-center text-lg shadow-inner">
                <i class="fa-solid fa-folder-open"></i>
            </div>
        </div>

        <!-- Belum Terlaksana / Baru Diajukan -->
        <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-xs flex items-center justify-between hover:shadow-md transition">
            <div class="space-y-1">
                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Belum Terlaksana</span>
                <span class="text-2xl font-black text-purple-700"><?php echo e($trips->filter(fn($t) => $t->dynamic_status === 'Akan Datang' || $t->status === 'Menunggu Verifikasi Bendahara')->count()); ?></span>
                <span class="text-[10px] text-purple-600/80 block">Menunggu jadwal / verifikasi</span>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-purple-50 text-purple-600 border border-purple-100 flex items-center justify-center text-lg shadow-inner">
                <i class="fa-solid fa-calendar-day"></i>
            </div>
        </div>

        <!-- Sedang Bertugas -->
        <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-xs flex items-center justify-between hover:shadow-md transition">
            <div class="space-y-1">
                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Sedang Bertugas</span>
                <span class="text-2xl font-black text-amber-600"><?php echo e($trips->filter(fn($t) => $t->dynamic_status === 'Sedang Berlangsung')->count()); ?></span>
                <div class="flex items-center gap-1.5 text-[10px] text-amber-600 font-semibold">
                    <span class="w-2 h-2 rounded-full bg-amber-500 animate-ping"></span>
                    <span>Aktif di Lapangan</span>
                </div>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 border border-amber-100 flex items-center justify-center text-lg shadow-inner">
                <i class="fa-solid fa-person-walking-luggage"></i>
            </div>
        </div>

        <!-- Berkas Lengkap / SPJ Selesai -->
        <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-xs flex items-center justify-between hover:shadow-md transition">
            <div class="space-y-1">
                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Berkas Lengkap (Selesai)</span>
                <span class="text-2xl font-black text-emerald-600"><?php echo e($trips->filter(fn($t) => $t->status === 'Selesai')->count()); ?></span>
                <span class="text-[10px] text-emerald-600/90 block">SPJ Rampung tuntas</span>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 border border-emerald-100 flex items-center justify-center text-lg shadow-inner">
                <i class="fa-solid fa-circle-check"></i>
            </div>
        </div>
    </div>

    <?php if(Auth::user()->role === 'bendahara'): ?>
    <!-- 3. AKSES CEPAT TEMPLATE & DOKUMEN PERTANGGUNGJAWABAN -->
    <div class="bg-gradient-to-b from-white to-slate-50 rounded-2xl border border-slate-200 p-5 shadow-xs">
        <div class="flex items-center justify-between mb-3 border-b border-slate-100 pb-2">
            <h4 class="font-bold text-xs uppercase tracking-wider text-slate-800 flex items-center gap-2">
                <i class="fa-solid fa-bolt text-amber-500"></i> Akses Cepat Naskah & Dokumen Perjadin
            </h4>
            <a href="<?php echo e(route('templates.index')); ?>" class="text-[11px] font-bold text-sky-600 hover:text-sky-700">Lihat Semua Dokumen &rarr;</a>
        </div>
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 text-xs">
            <a href="<?php echo e(route('templates.index')); ?>" class="p-3 bg-white rounded-xl border border-slate-200 hover:border-amber-300 hover:shadow-xs transition flex items-center gap-2.5">
                <i class="fa-solid fa-table-list text-amber-600 text-sm"></i>
                <div>
                    <strong class="block text-slate-800 font-bold">Daftar Nominatif</strong>
                    <span class="text-[10px] text-slate-400">18 Kolom Rekening</span>
                </div>
            </a>
            <a href="<?php echo e(route('templates.print.checklist_spm')); ?>" target="_blank" class="p-3 bg-white rounded-xl border border-slate-200 hover:border-purple-300 hover:shadow-xs transition flex items-center gap-2.5">
                <i class="fa-solid fa-list-check text-purple-600 text-sm"></i>
                <div>
                    <strong class="block text-slate-800 font-bold">Check List SPM</strong>
                    <span class="text-[10px] text-slate-400">Lembar kendali verifikasi</span>
                </div>
            </a>
            <a href="<?php echo e(route('templates.index')); ?>" class="p-3 bg-white rounded-xl border border-slate-200 hover:border-emerald-300 hover:shadow-xs transition flex items-center gap-2.5">
                <i class="fa-solid fa-money-check-dollar text-emerald-600 text-sm"></i>
                <div>
                    <strong class="block text-slate-800 font-bold">Kuitansi Lunas</strong>
                    <span class="text-[10px] text-slate-400">MAK & Terbilang</span>
                </div>
            </a>
            <a href="<?php echo e(route('templates.index')); ?>" class="p-3 bg-white rounded-xl border border-slate-200 hover:border-teal-300 hover:shadow-xs transition flex items-center gap-2.5">
                <i class="fa-solid fa-square-poll-horizontal text-teal-600 text-sm"></i>
                <div>
                    <strong class="block text-slate-800 font-bold">Laporan Bab A–E</strong>
                    <span class="text-[10px] text-slate-400">Naskah dinas & foto GPS</span>
                </div>
            </a>
        </div>
    </div>
    <?php endif; ?>

    <!-- 4. TABEL MONITORING STATUS PERJALANAN DINAS & KELENGKAPAN BERKAS -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="p-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h3 class="font-bold text-sm text-slate-800">Monitoring Pelaksanaan & Kelengkapan Berkas SPJ</h3>
                <p class="text-xs text-slate-500">Pantau progres keberangkatan, status penugasan, dan kelengkapan dokumen SPJ rampung</p>
            </div>

            <!-- TAUTAN KHUSUS BENDAHARA PENGELUARAN -->
            <?php if(Auth::user()->role === 'bendahara'): ?>
            <a href="<?php echo e(route('approvals.index')); ?>" class="text-xs font-bold text-sky-600 hover:text-sky-700 transition">
                Kelola Seluruh Ajuan di Menu Keuangan &rarr;
            </a>
            <?php endif; ?>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-slate-600 font-bold uppercase text-[10px] tracking-wider">
                        <th class="py-3 px-4">Nomor Surat</th>
                        <th class="py-3 px-4">Maksud / Agenda Penugasan</th>
                        <th class="py-3 px-4">Kota Tujuan</th>
                        <th class="py-3 px-4">Jadwal Dinas</th>
                        <th class="py-3 px-4 text-center">Status Pelaksanaan</th>
                        <th class="py-3 px-4 text-center">Kelengkapan SPJ</th>
                        <th class="py-3 px-4 text-center">Aksi / Dokumen</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <?php $__empty_1 = true; $__currentLoopData = $trips; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr class="hover:bg-slate-50/80 transition">
                        <!-- Nomor Surat -->
                        <!-- Ganti bagian <td> Nomor Surat (sekitar baris 158-163) -->
                        <td class="py-3 px-4 font-bold text-slate-800 whitespace-nowrap">
                            <?php if($t->nomor_surat): ?>
                                <span class="px-2 py-0.5 bg-indigo-50 text-indigo-700 rounded-md border border-indigo-200 font-mono text-[11px] block">
                                    ST: <?php echo e($t->nomor_surat); ?>

                                </span>
                            <?php else: ?>
                                <span class="px-2 py-0.5 bg-amber-50 text-amber-800 rounded-md border border-amber-200 text-[10.5px] block">
                                    ST Belum Terbit
                                </span>
                            <?php endif; ?>
                            <span class="text-[10px] text-slate-400 font-normal mt-0.5 block">
                                ND: <?php echo e($t->nomor_nota_dinas ?? '-'); ?>

                            </span>
                        </td>

                        <!-- Maksud / Agenda -->
                        <td class="py-3 px-4 font-medium text-slate-800 max-w-xs truncate" title="<?php echo e($t->maksud_tujuan); ?>">
                            <?php echo e($t->maksud_tujuan); ?>

                        </td>

                        <!-- Kota Tujuan -->
                        <td class="py-3 px-4 text-slate-600 whitespace-nowrap">
                            <i class="fa-solid fa-location-dot text-rose-500 mr-1"></i>
                            <strong><?php echo e($t->tujuan_kota); ?></strong>
                        </td>

                        <!-- Jadwal Dinas -->
                        <td class="py-3 px-4 text-slate-500 whitespace-nowrap">
                            <?php echo e($t->tanggal_berangkat); ?> s/d <?php echo e($t->tanggal_kembali); ?>

                            <span class="block text-[10px] text-slate-400 font-semibold">(<?php echo e($t->jumlah_hari); ?> Hari)</span>
                        </td>

                        <!-- Status Pelaksanaan Jadwal -->
                        <td class="py-3 px-4 text-center whitespace-nowrap">
                            <?php if($t->status === 'Menunggu Verifikasi Bendahara'): ?>
                                <span class="px-2.5 py-1 rounded-full text-[10.5px] font-bold bg-slate-100 text-slate-700 border border-slate-200">
                                    <i class="fa-solid fa-clock-rotate-left mr-1"></i>Baru Diajukan
                                </span>
                            <?php elseif($t->dynamic_status === 'Sedang Berlangsung'): ?>
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10.5px] font-bold bg-amber-50 text-amber-700 border border-amber-200">
                                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-ping"></span>
                                    Sedang Bertugas
                                </span>
                            <?php elseif($t->dynamic_status === 'Akan Datang'): ?>
                                <span class="px-2.5 py-1 rounded-full text-[10.5px] font-bold bg-purple-50 text-purple-700 border border-purple-200">
                                    <i class="fa-solid fa-calendar-day mr-1"></i>Belum Terlaksana
                                </span>
                            <?php else: ?>
                                <span class="px-2.5 py-1 rounded-full text-[10.5px] font-bold bg-sky-50 text-sky-700 border border-sky-200">
                                    <i class="fa-solid fa-check mr-1"></i>Dinas Selesai
                                </span>
                            <?php endif; ?>
                        </td>

                        <!-- Status Kelengkapan Berkas SPJ -->
                        <td class="py-3 px-4 text-center whitespace-nowrap">
                            <?php if($t->status === 'Selesai'): ?>
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10.5px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                    <i class="fa-solid fa-circle-check text-emerald-600"></i>
                                    Berkas Lengkap
                                </span>
                            <?php elseif($t->dynamic_status === 'Perlu SPJ Pasca-Dinas' || $t->status === 'Berlangsung'): ?>
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10.5px] font-bold bg-rose-50 text-rose-700 border border-rose-200">
                                    <i class="fa-solid fa-triangle-exclamation text-rose-600"></i>
                                    Perlu Berkas SPJ
                                </span>
                            <?php else: ?>
                                <span class="text-slate-400 text-[11px] font-semibold italic">
                                    Pra-Perjadin
                                </span>
                            <?php endif; ?>
                        </td>

                        <!-- Aksi Sesuai Hak Akses Role -->
                        <td class="py-3 px-4 text-center whitespace-nowrap">
                            <div class="inline-flex items-center gap-1.5">
                                <?php if(Auth::user()->role === 'bendahara'): ?>
                                    <!-- Aksi Khusus Bendahara: Kelola Anggaran & SPJ -->
                                    <a href="<?php echo e(route('approvals.show', $t->id)); ?>" class="px-3 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg font-bold text-[11px] transition shadow-2xs flex items-center gap-1">
                                        <i class="fa-solid fa-sliders"></i>
                                        <span>Kelola & SPJ</span>
                                    </a>
                                <?php else: ?>
                                    <!-- Aksi Khusus PPK / Kepegawaian: Terbitkan ST & Cetak SPD -->
                                    <a href="<?php echo e(route('trips.show', $t->id)); ?>" class="px-3 py-1.5 <?php echo e($t->nomor_surat ? 'bg-sky-600 hover:bg-sky-700' : 'bg-amber-600 hover:bg-amber-700'); ?> text-white rounded-lg font-bold text-[11px] transition shadow-2xs flex items-center gap-1">
                                        <i class="fa-solid <?php echo e($t->nomor_surat ? 'fa-eye' : 'fa-stamp'); ?>"></i>
                                        <span><?php echo e($t->nomor_surat ? 'Detail & SPD' : 'Terbitkan ST'); ?></span>
                                    </a>
                                <?php endif; ?>

                                <!-- Tombol Cetak Surat Tugas (Hanya aktif jika Nomor ST sudah diterbitkan) -->
                                <?php if($t->nomor_surat): ?>
                                    <a href="<?php echo e(route('templates.print.st', $t->id)); ?>" target="_blank" class="px-2 py-1.5 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-lg font-bold text-[11px] transition border border-slate-300" title="Cetak Surat Tugas">
                                        <i class="fa-solid fa-print"></i> ST
                                    </a>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="7" class="py-8 text-center text-slate-400">
                            <i class="fa-solid fa-plane-slash text-3xl mb-2 text-slate-300 block"></i>
                            Belum ada agenda perjalanan dinas yang tercatat.
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\webperjalanandinas\resources\views/dashboard.blade.php ENDPATH**/ ?>