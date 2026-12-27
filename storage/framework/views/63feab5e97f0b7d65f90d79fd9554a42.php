<?php $__env->startSection('title', 'Verifikasi & Input RAB Perjadin'); ?>
<?php $__env->startSection('page_title', 'Verifikasi & Penetapan RAB Perjadin'); ?>
<?php $__env->startSection('page_subtitle', 'Tinjau Nota Dinas, tetapkan atau sesuaikan nominal RAB, dan kelola dokumen lampiran SPP/SPJ'); ?>

<?php $__env->startSection('content'); ?>
<div class="space-y-6 max-w-6xl">

    <?php if(session('success')): ?>
    <div class="p-3.5 bg-emerald-50 border border-emerald-200 rounded-xl text-xs text-emerald-800 font-semibold flex items-center gap-2">
        <i class="fa-solid fa-circle-check text-emerald-600 text-base"></i>
        <span><?php echo e(session('success')); ?></span>
    </div>
    <?php endif; ?>

    <?php if(session('error')): ?>
    <div class="p-3.5 bg-rose-50 border border-rose-200 rounded-xl text-xs text-rose-800 font-semibold flex items-center gap-2">
        <i class="fa-solid fa-circle-exclamation text-rose-600 text-base"></i>
        <span><?php echo e(session('error')); ?></span>
    </div>
    <?php endif; ?>

    <?php if($errors->any()): ?>
    <div class="p-3.5 bg-rose-50 border border-rose-200 rounded-xl text-xs text-rose-800 space-y-1">
        <div class="font-bold flex items-center gap-2">
            <i class="fa-solid fa-triangle-exclamation text-rose-600"></i>
            <span>Gagal menyimpan data, periksa kembali isian atau ukuran file berikut:</span>
        </div>
        <ul class="list-disc list-inside space-y-0.5 text-rose-700 ml-1">
            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <li><?php echo e($error); ?></li>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </ul>
    </div>
    <?php endif; ?>

    <!-- Header Ringkasan & Status Perjalanan -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <div class="flex flex-wrap items-center gap-2 mb-2">
                <?php if($trip->nomor_nota_dinas): ?>
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-slate-100 text-slate-700 border border-slate-200">
                        ND: <?php echo e($trip->nomor_nota_dinas); ?>

                    </span>
                <?php endif; ?>

                <span class="px-2.5 py-0.5 rounded-full text-xs font-bold <?php echo e($trip->nomor_surat ? 'bg-indigo-100 text-indigo-800' : 'bg-amber-100 text-amber-800'); ?> uppercase tracking-wider">
                    ST: <?php echo e($trip->nomor_surat ?? 'Belum Diterbitkan Kepegawaian'); ?>

                </span>

                <?php if($trip->dynamic_status === 'Akan Datang'): ?>
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-purple-100 text-purple-800">
                        <i class="fa-solid fa-calendar-day mr-1"></i>Akan Datang
                    </span>
                <?php elseif($trip->dynamic_status === 'Sedang Berlangsung'): ?>
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-sky-100 text-sky-800">
                        <i class="fa-solid fa-person-walking-luggage mr-1"></i>Sedang Berlangsung
                    </span>
                <?php elseif($trip->dynamic_status === 'Perlu SPJ Pasca-Dinas'): ?>
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-amber-100 text-amber-800">
                        <i class="fa-solid fa-file-circle-exclamation mr-1"></i>Perlu SPJ Rampung
                    </span>
                <?php elseif(str_contains($trip->dynamic_status, 'Selesai')): ?>
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800">
                        <i class="fa-solid fa-circle-check mr-1"></i>Selesai (SPJ Rampung)
                    </span>
                <?php else: ?>
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-slate-100 text-slate-700">
                        <?php echo e($trip->status); ?>

                    </span>
                <?php endif; ?>
            </div>
            <h3 class="text-base font-bold text-slate-900"><?php echo e($trip->maksud_tujuan); ?></h3>
            <p class="text-xs text-slate-500 mt-1">
                Tujuan: <strong><?php echo e($trip->tujuan_kota); ?></strong> &bull; Jadwal: <?php echo e($trip->tanggal_berangkat); ?> s/d <?php echo e($trip->tanggal_kembali); ?> (<?php echo e($trip->jumlah_hari); ?> Hari)
            </p>
        </div>

        <a href="<?php echo e(route('approvals.index')); ?>" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-xl transition self-start md:self-center">
            &larr; Kembali ke Daftar
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- KOLOM KIRI: FORM RAB & FORM SPJ PASCA-DINAS (2/3) -->
        <div class="lg:col-span-2 space-y-6">

            <!-- 1. FORM PENETAPAN ANGGARAN (RAB) OLEH BENDAHARA -->
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs space-y-5">
                <div class="border-b border-slate-100 pb-3 flex justify-between items-center">
                    <div>
                        <h4 class="font-bold text-slate-800 text-xs uppercase tracking-wider">
                            Penetapan & Penyesuaian RAB Perjalanan Dinas
                        </h4>
                        <p class="text-[11px] text-slate-500">
                            Durasi Perjadin: <strong class="text-sky-700"><?php echo e($trip->jumlah_hari); ?> Hari</strong> (<?php echo e($trip->tanggal_berangkat); ?> s/d <?php echo e($trip->tanggal_kembali); ?>) &bull; Berlaku sama per 1 orang pelaksana
                        </p>
                    </div>
                    <div class="text-right">
                        <span class="text-[10px] text-slate-400 block uppercase font-bold">Estimasi RAB (Per Orang)</span>
                        <span class="text-sm font-bold text-emerald-700" id="grandTotalDisplay">
                            Rp <?php echo e(number_format($trip->budgets->filter(fn($b) => !str_starts_with((string) $b->keterangan, '[DPR]'))->sum('estimasi_biaya'), 0, ',', '.')); ?>

                        </span>
                    </div>
                </div>

                <?php if(in_array($trip->status, ['Menunggu Verifikasi Bendahara', 'Menunggu', 'Draft'])): ?>
                <div class="p-3 bg-amber-50 border border-amber-200 rounded-xl flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs text-amber-900">
                    <div>
                        <strong>Mode RAB Sementara:</strong> Anda dapat langsung menyetujui perjadin ini dengan nominal RAB sementara di bawah, lalu menyesuaikannya kembali setelah kegiatan selesai.
                    </div>
                    <form action="<?php echo e(route('approvals.quick_approve', $trip->id)); ?>" method="POST" class="shrink-0">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-lg text-xs shadow-2xs transition">
                            <i class="fa-solid fa-check mr-1"></i> Setujui Langsung (RAB Sementara)
                        </button>
                    </form>
                </div>
                <?php else: ?>
                <div class="p-2.5 bg-sky-50 border border-sky-200 rounded-xl text-[11px] text-sky-800">
                    <i class="fa-solid fa-circle-info mr-1"></i>
                    Status ajuan telah <strong>Disetujui</strong>. Jika ada perubahan biaya riil setelah perjadin dilaksanakan, ubah nominal di bawah dan klik <strong>Simpan Penyesuaian RAB</strong> agar otomatis memperbarui seluruh lampiran SPP.
                </div>
                <?php endif; ?>

                <?php
                    $mainBudgets   = $trip->budgets->filter(fn($b) => !str_starts_with((string) $b->keterangan, '[DPR]'));
                    $isBelumAdaRab = $mainBudgets->isEmpty();

                    $transportBudget = $mainBudgets->first(fn($b) => strtolower(trim($b->kategori)) === 'transportasi');
                    $valTransport    = $isBelumAdaRab ? 350000 : ($transportBudget->estimasi_biaya ?? 0);

                    $hotelBudget     = $mainBudgets->first(fn($b) => strtolower(trim($b->kategori)) === 'penginapan');
                    $hotelPerDay     = $isBelumAdaRab
                        ? 300000
                        : (($hotelBudget && $trip->jumlah_hari > 0) ? round($hotelBudget->estimasi_biaya / $trip->jumlah_hari) : 0);

                    $harianBudget    = $mainBudgets->first(fn($b) => in_array(strtolower(trim($b->kategori)), ['uang harian', 'uang_harian', 'harian']));
                    $harianPerDay    = $isBelumAdaRab
                        ? 250000
                        : (($harianBudget && $trip->jumlah_hari > 0) ? round($harianBudget->estimasi_biaya / $trip->jumlah_hari) : 0);

                    $lainnyaBudget   = $mainBudgets->first(fn($b) => strtolower(trim($b->kategori)) === 'lainnya');
                    $valLainnya      = $isBelumAdaRab ? 0 : ($lainnyaBudget->estimasi_biaya ?? 0);
                ?>

                <form action="<?php echo e(route('approvals.store.rab', $trip->id)); ?>" method="POST" class="space-y-4" id="formRab">
                    <?php echo csrf_field(); ?>

                    <!-- PILIH PPK PENANGGUNG JAWAB -->
                    <div class="p-3.5 bg-indigo-50/60 border border-indigo-200 rounded-xl space-y-1.5">
                        <label class="block text-xs font-bold text-indigo-950">
                            Pejabat Pembuat Komitmen (PPK) Penanggung Jawab Dokumen
                        </label>
                        <?php
                            $daftarPpk = $ppkList ?? \App\Models\User::where('role', 'ppk')->orderBy('name', 'asc')->get();
                        ?>
                        <select name="ppk_id" class="w-full text-xs px-3 py-2 border border-indigo-300 rounded-lg bg-white font-semibold text-slate-800 focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                            <?php $__currentLoopData = $daftarPpk; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $itemPpk): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($itemPpk->id); ?>" <?php echo e(($trip->ppk_id ?? '') == $itemPpk->id ? 'selected' : ''); ?>>
                                    <?php echo e($itemPpk->name); ?><?php echo e($itemPpk->gelar ? ', '.$itemPpk->gelar : ''); ?> — NIP. <?php echo e($itemPpk->nip ?? '-'); ?> (<?php echo e($itemPpk->unit_kerja ?? 'Satker'); ?>)
                                </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                        <span class="text-[10px] text-indigo-700 block">
                            Nama PPK yang dipilih akan otomatis tercantum di SPD Depan, Lembar Visum, Kuitansi, Daftar Nominatif, Rincian Rampung, DPR, dan Lampiran SPP.
                        </span>
                    </div>

                    <!-- 1. Biaya Transportasi -->
                    <div class="p-3.5 bg-slate-50 border border-slate-200 rounded-xl space-y-1.5">
                        <div class="flex justify-between items-center">
                            <label class="block text-xs font-bold text-slate-700">1. Biaya Transportasi (Tiket / Sewa / BBM)</label>
                            <span class="text-xs font-bold text-slate-600" id="totalTransportDisplay">Rp 0</span>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                            <input type="number" name="budget_transport" id="inputTransport" value="<?php echo e($valTransport); ?>" placeholder="Nominal Total Rp" class="text-xs px-3 py-2 border border-slate-300 rounded-lg focus:outline-none bg-white font-semibold text-slate-800" oninput="hitungSemua()">
                            <input type="text" name="desc_transport" value="<?php echo e($transportBudget->keterangan ?? 'BBM, Tol, dan Tiket Transport'); ?>" placeholder="Keterangan rincian" class="text-xs px-3 py-2 border border-slate-300 rounded-lg focus:outline-none bg-white">
                        </div>
                    </div>

                    <!-- 2. Biaya Penginapan -->
                    <div class="p-3.5 bg-slate-50 border border-slate-200 rounded-xl space-y-1.5">
                        <div class="flex justify-between items-center">
                            <label class="block text-xs font-bold text-slate-700">2. Biaya Penginapan / Hotel (Per Malam)</label>
                            <span class="text-xs font-bold text-indigo-700" id="totalHotelDisplay">Rp 0</span>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-2 items-center">
                            <div>
                                <label class="text-[10px] text-slate-400 font-bold block mb-0.5">Tarif per Malam (Rp):</label>
                                <input type="number" name="hotel_per_hari" id="inputHotelPerHari" value="<?php echo e($hotelPerDay); ?>" placeholder="Contoh: 300000" class="w-full text-xs px-3 py-2 border border-slate-300 rounded-lg focus:outline-none bg-white font-semibold text-slate-800" oninput="hitungSemua()">
                            </div>
                            <div>
                                <label class="text-[10px] text-slate-400 font-bold block mb-0.5">Durasi (Hari/Malam):</label>
                                <input type="text" readonly value="<?php echo e($trip->jumlah_hari); ?> Hari" class="w-full text-xs px-3 py-2 border border-slate-200 bg-slate-100 rounded-lg text-slate-600 font-bold">
                            </div>
                            <div>
                                <label class="text-[10px] text-slate-400 font-bold block mb-0.5">Total Penginapan:</label>
                                <input type="hidden" name="budget_hotel" id="inputTotalHotel" value="<?php echo e($hotelPerDay * $trip->jumlah_hari); ?>">
                                <input type="text" id="displayTotalHotelInput" readonly value="Rp <?php echo e(number_format($hotelPerDay * $trip->jumlah_hari, 0, ',', '.')); ?>" class="w-full text-xs px-3 py-2 border border-indigo-200 bg-indigo-50/70 rounded-lg text-indigo-900 font-bold">
                            </div>
                        </div>
                        <input type="text" name="desc_hotel" value="<?php echo e($hotelBudget->keterangan ?? 'Hotel / Penginapan Tempat Tugas'); ?>" placeholder="Keterangan rincian (nama hotel / tipe kamar)" class="w-full text-xs px-3 py-2 border border-slate-300 rounded-lg focus:outline-none bg-white mt-1">
                    </div>

                    <!-- 3. Uang Harian -->
                    <div class="p-3.5 bg-slate-50 border border-slate-200 rounded-xl space-y-1.5">
                        <div class="flex justify-between items-center">
                            <label class="block text-xs font-bold text-slate-700">3. Uang Harian / Uang Saku & Makan (Per Hari)</label>
                            <span class="text-xs font-bold text-sky-700" id="totalUangHarianDisplay">Rp 0</span>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-2 items-center">
                            <div>
                                <label class="text-[10px] text-slate-400 font-bold block mb-0.5">Tarif Uang Harian/Hari (Rp):</label>
                                <input type="number" name="uang_harian_per_hari" id="inputHarianPerHari" value="<?php echo e($harianPerDay); ?>" placeholder="Contoh: 250000" class="w-full text-xs px-3 py-2 border border-slate-300 rounded-lg focus:outline-none bg-white font-semibold text-slate-800" oninput="hitungSemua()">
                            </div>
                            <div>
                                <label class="text-[10px] text-slate-400 font-bold block mb-0.5">Durasi Penugasan:</label>
                                <input type="text" readonly value="<?php echo e($trip->jumlah_hari); ?> Hari" class="w-full text-xs px-3 py-2 border border-slate-200 bg-slate-100 rounded-lg text-slate-600 font-bold">
                            </div>
                            <div>
                                <label class="text-[10px] text-slate-400 font-bold block mb-0.5">Total Uang Harian:</label>
                                <input type="hidden" name="budget_uang_harian" id="inputTotalHarian" value="<?php echo e($harianPerDay * $trip->jumlah_hari); ?>">
                                <input type="text" id="displayTotalHarianInput" readonly value="Rp <?php echo e(number_format($harianPerDay * $trip->jumlah_hari, 0, ',', '.')); ?>" class="w-full text-xs px-3 py-2 border border-sky-200 bg-sky-50/70 rounded-lg text-sky-900 font-bold">
                            </div>
                        </div>
                        <input type="text" name="desc_uang_harian" value="<?php echo e($harianBudget->keterangan ?? 'Uang saku dan konsumsi harian sesuai SBM'); ?>" placeholder="Keterangan rincian" class="w-full text-xs px-3 py-2 border border-slate-300 rounded-lg focus:outline-none bg-white mt-1">
                    </div>

                    <!-- 4. Biaya Lainnya -->
                    <div class="p-3.5 bg-slate-50 border border-slate-200 rounded-xl space-y-1.5">
                        <div class="flex justify-between items-center">
                            <label class="block text-xs font-bold text-slate-700">4. Biaya Lainnya / Representasi</label>
                            <span class="text-xs font-bold text-slate-600" id="totalLainnyaDisplay">Rp 0</span>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                            <input type="number" name="budget_lainnya" id="inputLainnya" value="<?php echo e($valLainnya); ?>" placeholder="Nominal Rp" class="text-xs px-3 py-2 border border-slate-300 rounded-lg focus:outline-none bg-white font-semibold text-slate-800" oninput="hitungSemua()">
                            <input type="text" name="desc_lainnya" value="<?php echo e($lainnyaBudget->keterangan ?? 'Biaya representasi / tak terduga'); ?>" placeholder="Keterangan rincian" class="text-xs px-3 py-2 border border-slate-300 rounded-lg focus:outline-none bg-white">
                        </div>
                    </div>

                    <div class="pt-4 border-t border-slate-100 flex justify-end gap-3">
                        <button type="submit" class="px-6 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs rounded-xl shadow-xs transition flex items-center gap-2">
                            <i class="fa-solid fa-check-double"></i>
                            <span><?php echo e(in_array($trip->status, ['Menunggu Verifikasi Bendahara', 'Menunggu', 'Draft']) ? 'Setujui & Simpan RAB' : 'Simpan Penyesuaian RAB'); ?></span>
                        </button>
                    </div>
                </form>
            </div>

            <!-- 2. FORM UNGGAH KELENGKAPAN BERKAS SPJ RAMPUNG (PASCA-PERJADIN) -->
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs space-y-4">
                <div class="border-b border-slate-100 pb-3 flex justify-between items-center">
                    <div>
                        <h4 class="font-bold text-slate-800 text-xs uppercase tracking-wider">
                            Kelengkapan Berkas SPJ Rampung (Pasca-Perjalanan Dinas)
                        </h4>
                        <p class="text-[11px] text-slate-500">Unggah berkas pertanggungjawaban riil. Setiap input mendukung pemilihan beberapa berkas (multiple files).</p>
                    </div>
                    <span class="text-xs font-bold text-slate-500">
                        Pertanggungjawaban Keuangan
                    </span>
                </div>

                <form action="<?php echo e(route('approvals.store.spj', $trip->id)); ?>" method="POST" enctype="multipart/form-data" class="space-y-4">
                    <?php echo csrf_field(); ?>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                        <!-- 1. Lembar Visum SPD (Maks 2 MB) -->
                        <div class="p-3.5 bg-slate-50 border border-slate-200 rounded-xl space-y-1.5">
                            <div class="flex items-center justify-between gap-2">
                                <label class="block text-xs font-bold text-slate-800">1. Lembar Visum SPD (Scan Cap & TTD Daerah Tujuan)</label>
                                <span class="px-2 py-0.5 bg-amber-100 text-amber-800 rounded text-[10px] font-bold shrink-0">Maks. 2 MB / file</span>
                            </div>
                            <input type="file" name="file_visum[]" multiple accept=".pdf,.jpg,.jpeg,.png"
                                   data-max-mb="2" onchange="cekUkuranFile(this)"
                                   class="spj-file-input w-full text-xs p-1.5 bg-white border border-slate-300 rounded-lg focus:outline-none">
                            <p class="text-[10px] text-slate-500">Dapat memilih lebih dari 1 file visum pelaksana (PDF/JPG/PNG, <strong>maks. 2 MB per file</strong>).</p>
                            <p class="file-warning hidden text-[11px] font-bold text-rose-600 mt-1"></p>
                        </div>

                        <!-- 2. Kuitansi Riil, Tiket Transport & Bill Hotel (Maks 2 MB) -->
                        <div class="p-3.5 bg-slate-50 border border-slate-200 rounded-xl space-y-1.5">
                            <div class="flex items-center justify-between gap-2">
                                <label class="block text-xs font-bold text-slate-800">2. Kuitansi Riil, Tiket Transport & Bill Hotel</label>
                                <span class="px-2 py-0.5 bg-amber-100 text-amber-800 rounded text-[10px] font-bold shrink-0">Maks. 2 MB / file</span>
                            </div>
                            <input type="file" name="file_kuitansi[]" multiple accept=".pdf,.jpg,.jpeg,.png"
                                   data-max-mb="2" onchange="cekUkuranFile(this)"
                                   class="spj-file-input w-full text-xs p-1.5 bg-white border border-slate-300 rounded-lg focus:outline-none">
                            <p class="text-[10px] text-slate-500">Kuitansi riil, boarding pass, tiket, bill hotel, dll (PDF/JPG/PNG, <strong>maks. 2 MB per file</strong>).</p>
                            <p class="file-warning hidden text-[11px] font-bold text-rose-600 mt-1"></p>
                        </div>

                        <!-- 3. Rincian Biaya Perjalanan Dinas / RAB Riil (Maks 2 MB) -->
                        <div class="p-3.5 bg-slate-50 border border-slate-200 rounded-xl space-y-1.5">
                            <div class="flex items-center justify-between gap-2">
                                <label class="block text-xs font-bold text-slate-800">3. Rincian Biaya Perjalanan Dinas / RAB Riil (Scan/PDF)</label>
                                <span class="px-2 py-0.5 bg-amber-100 text-amber-800 rounded text-[10px] font-bold shrink-0">Maks. 2 MB / file</span>
                            </div>
                            <input type="file" name="file_rincian[]" multiple accept=".pdf,.jpg,.jpeg,.png"
                                   data-max-mb="2" onchange="cekUkuranFile(this)"
                                   class="spj-file-input w-full text-xs p-1.5 bg-white border border-slate-300 rounded-lg focus:outline-none">
                            <p class="text-[10px] text-slate-500">Lembar rincian riil yang ditandatangani Bendahara & PPK (<strong>maks. 2 MB per file</strong>).</p>
                            <p class="file-warning hidden text-[11px] font-bold text-rose-600 mt-1"></p>
                        </div>

                        <!-- 4. SPTJM Bermaterai (Maks 2 MB) -->
                        <div class="p-3.5 bg-slate-50 border border-slate-200 rounded-xl space-y-1.5">
                            <div class="flex items-center justify-between gap-2">
                                <label class="block text-xs font-bold text-slate-800">4. SPTJM Bermaterai (Scan/PDF)</label>
                                <span class="px-2 py-0.5 bg-amber-100 text-amber-800 rounded text-[10px] font-bold shrink-0">Maks. 2 MB / file</span>
                            </div>
                            <input type="file" name="file_sptjm[]" multiple accept=".pdf,.jpg,.jpeg,.png"
                                   data-max-mb="2" onchange="cekUkuranFile(this)"
                                   class="spj-file-input w-full text-xs p-1.5 bg-white border border-slate-300 rounded-lg focus:outline-none">
                            <p class="text-[10px] text-slate-500">Surat pernyataan mutlak bertandatangan pelaksana (<strong>maks. 2 MB per file</strong>).</p>
                            <p class="file-warning hidden text-[11px] font-bold text-rose-600 mt-1"></p>
                        </div>

                        <!-- 5. Laporan Hasil Kegiatan & Dokumentasi Foto (Maks 5 MB) -->
                        <div class="p-3.5 bg-slate-50 border border-slate-200 rounded-xl space-y-1.5 md:col-span-2">
                            <div class="flex items-center justify-between gap-2">
                                <label class="block text-xs font-bold text-slate-800">5. Laporan Hasil Kegiatan & Dokumentasi Foto (PDF/Docx)</label>
                                <span class="px-2 py-0.5 bg-sky-100 text-sky-800 rounded text-[10px] font-bold shrink-0">Maks. 5 MB / file</span>
                            </div>
                            <input type="file" name="file_laporan[]" multiple accept=".pdf,.doc,.docx,.jpg,.jpeg,.png"
                                   data-max-mb="5" onchange="cekUkuranFile(this)"
                                   class="spj-file-input w-full text-xs p-1.5 bg-white border border-slate-300 rounded-lg focus:outline-none">
                            <p class="text-[10px] text-slate-500">Naskah laporan resmi beserta lampiran dokumentasi kegiatan (boleh 1 file PDF gabungan atau beberapa file terpisah, <strong>maks. 5 MB per file</strong>).</p>
                            <p class="file-warning hidden text-[11px] font-bold text-rose-600 mt-1"></p>
                        </div>

                    </div>

                    <div class="pt-3 flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-t border-slate-100">
                        <label class="flex items-center gap-2 cursor-pointer text-xs font-semibold text-slate-700">
                            <input type="checkbox" name="mark_as_completed" value="1" <?php echo e($trip->status === 'Selesai' ? 'checked' : ''); ?> class="w-4 h-4 text-emerald-600 rounded border-slate-300 focus:ring-emerald-500">
                            <span>Tandai Perjalanan Dinas Ini Telah <strong>Selesai (SPJ Rampung)</strong></span>
                        </label>

                        <button type="submit" class="px-5 py-2.5 bg-sky-600 hover:bg-sky-700 text-white font-bold text-xs rounded-xl shadow-xs transition flex items-center justify-center gap-2">
                            <i class="fa-solid fa-cloud-arrow-up"></i>
                            <span>Simpan Dokumen Pasca-Dinas</span>
                        </button>
                    </div>
                </form>
            </div>

        </div> <!-- /KOLOM KIRI -->

        <!-- KOLOM KANAN: ARSIP DOKUMEN & TERBITAN RESMI ST/SPD (1/3) -->
        <div class="space-y-6">

            <!-- Berkas Terlampir (Nota Dinas Awal & Berkas SPJ Rampung) -->
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs space-y-3">
                <div class="flex items-center justify-between border-b border-slate-100 pb-2">
                    <h4 class="font-bold text-slate-800 text-xs uppercase tracking-wider">
                        Berkas Terlampir & SPJ
                    </h4>
                    <span class="text-[10px] text-slate-400 font-bold"><?php echo e($trip->documents->count()); ?> Dokumen</span>
                </div>

                <?php $__empty_1 = true; $__currentLoopData = $trip->documents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $doc): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="p-2.5 bg-slate-50 border border-slate-200 rounded-xl flex items-center justify-between text-xs">
                    <div class="truncate pr-2">
                        <span class="block font-bold text-slate-800 truncate"><?php echo e($doc->nomor_dokumen ?: $doc->jenis_dokumen); ?></span>
                        <span class="text-[10px] text-slate-400">
                            <?php echo e(str_contains((string) $doc->nomor_dokumen, 'Nota Dinas') || $doc->jenis_dokumen === 'Nota Dinas' ? 'Lampiran Awal Pengajuan' : 'Berkas SPJ Pasca-Dinas'); ?>

                        </span>
                    </div>
                    <a href="<?php echo e(asset('storage/' . $doc->file_path)); ?>" target="_blank" class="px-3 py-1 bg-white hover:bg-sky-50 text-sky-700 border border-slate-200 text-xs font-bold rounded-lg transition shrink-0 shadow-2xs">
                        Buka
                    </a>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <p class="text-xs text-slate-400">Belum ada berkas yang diunggah.</p>
                <?php endif; ?>
            </div>

            <!-- Terbitan Dokumen Resmi & SPJ Rampung Per Orang -->
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs space-y-4">
                <h4 class="font-bold text-slate-800 text-xs uppercase tracking-wider border-b border-slate-100 pb-2">
                    Dokumen Resmi yang Diterbitkan
                </h4>

                <!-- 1 Surat Tugas Gabungan & SPP Rekapitulasi Tim -->
                <div class="space-y-1.5">
                    <span class="text-[11px] font-bold text-slate-600 uppercase block">Dokumen Bersama (Seluruh Tim):</span>
                    <a href="<?php echo e(route('templates.print.st', $trip->id)); ?>" target="_blank" class="w-full py-2 px-3 bg-sky-50 hover:bg-sky-100 text-sky-800 font-bold text-xs rounded-xl transition flex items-center justify-between border border-sky-200 shadow-2xs">
                        <span class="flex items-center gap-2"><i class="fa-solid fa-file-contract text-sky-600"></i> Surat Tugas Gabungan (ST)</span>
                        <i class="fa-solid fa-arrow-up-right-from-square text-[10px]"></i>
                    </a>
                    <a href="<?php echo e(route('templates.print.spp', $trip->id)); ?>" target="_blank" class="w-full py-2 px-3 bg-slate-100 hover:bg-slate-200 text-slate-800 font-bold text-xs rounded-xl transition flex items-center justify-between border border-slate-300 shadow-2xs">
                        <span class="flex items-center gap-2"><i class="fa-solid fa-file-invoice-dollar text-slate-700"></i> Lampiran SPP (Detail Coa & Rekening)</span>
                        <i class="fa-solid fa-arrow-up-right-from-square text-[10px]"></i>
                    </a>
                    <a href="<?php echo e(route('templates.print.checklist_spm', $trip->id)); ?>" target="_blank" class="w-full py-2 px-3 bg-purple-50 hover:bg-purple-100 text-purple-800 font-bold text-xs rounded-xl transition flex items-center justify-between border border-purple-200 shadow-2xs">
                        <span class="flex items-center gap-2"><i class="fa-solid fa-list-check text-purple-600"></i> Check List Pengajuan SPM</span>
                        <i class="fa-solid fa-arrow-up-right-from-square text-[10px]"></i>
                    </a>
                </div>

                <!-- Dokumen SPJ Terpisah Per Orang (SPD, RAB, SPTJM, DPR) -->
                <div class="pt-2 border-t border-slate-100 space-y-2.5">
                    <span class="text-[11px] font-bold text-slate-600 uppercase block">
                        Dokumen Perorangan Pelaksana (1 Orang 1 Berkas):
                    </span>

                    <?php
                        $assignedIds = $trip->member_ids ? (is_array($trip->member_ids) ? $trip->member_ids : json_decode($trip->member_ids, true)) : [];
                        $assignedEmployees = !empty($assignedIds)
                            ? \App\Models\Employee::whereIn('id', $assignedIds)->get()
                            : collect();
                    ?>

                    <?php $__empty_1 = true; $__currentLoopData = $assignedEmployees; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $idx => $emp): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="p-3 bg-slate-50 border border-slate-200 rounded-xl space-y-2 text-xs">
                        <div class="flex items-center justify-between border-b border-slate-200 pb-1.5">
                            <strong class="text-slate-800 font-bold"><?php echo e($idx + 1); ?>. <?php echo e($emp->name); ?><?php echo e($emp->gelar ? ', '.$emp->gelar : ''); ?></strong>
                            <span class="text-[10px] bg-slate-200 px-1.5 py-0.5 rounded text-slate-600 font-semibold"><?php echo e($emp->golongan ?? '-'); ?></span>
                        </div>

                        <!-- Tombol Pra-Dinas -->
                        <div class="grid grid-cols-2 gap-1.5">
                            <a href="<?php echo e(route('templates.print.spd.depan', ['id' => $trip->id, 'employee_id' => $emp->id])); ?>" target="_blank" class="text-center py-1.5 px-2 bg-indigo-50 text-indigo-700 hover:bg-indigo-100 rounded-lg text-[11px] font-bold border border-indigo-200 transition">
                                SPD Depan
                            </a>
                            <a href="<?php echo e(route('templates.print.visum', ['id' => $trip->id, 'employee_id' => $emp->id])); ?>" target="_blank" class="text-center py-1.5 px-2 bg-emerald-50 text-emerald-700 hover:bg-emerald-100 rounded-lg text-[11px] font-bold border border-emerald-200 transition">
                                Lembar Visum
                            </a>
                        </div>

                        <!-- Tombol Pasca-Dinas / SPJ Rampung Per Orang -->
                        <div class="grid grid-cols-3 gap-1 pt-1 border-t border-slate-200/60">
                            <a href="<?php echo e(route('templates.print.rincian', ['id' => $trip->id, 'employee_id' => $emp->id])); ?>" target="_blank" class="text-center py-1 px-1 bg-teal-50 text-teal-800 hover:bg-teal-100 rounded-lg text-[10px] font-bold border border-teal-200">
                                RAB Riil
                            </a>
                            <a href="<?php echo e(route('templates.print.sptjm', ['id' => $trip->id, 'employee_id' => $emp->id])); ?>" target="_blank" class="text-center py-1 px-1 bg-rose-50 text-rose-800 hover:bg-rose-100 rounded-lg text-[10px] font-bold border border-rose-200">
                                SPTJM
                            </a>
                            <a href="<?php echo e(route('templates.print.dpr', ['id' => $trip->id, 'employee_id' => $emp->id])); ?>" target="_blank" class="text-center py-1 px-1 bg-amber-50 text-amber-800 hover:bg-amber-100 rounded-lg text-[10px] font-bold border border-amber-200">
                                DPR
                            </a>
                        </div>
                    </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="p-3 bg-slate-50 border border-slate-200 rounded-xl text-slate-500 text-xs">
                        Daftar personil tidak ditemukan.
                    </div>
                    <?php endif; ?>
                </div>
            </div>

        </div> <!-- /KOLOM KANAN -->
    </div>
</div>

<!-- SCRIPT KALKULASI RAB & VALIDASI UKURAN FILE -->
<script>
const jumlahHari = <?php echo e((int) ($trip->jumlah_hari ?: 1)); ?>;

function formatRupiah(num) {
    return 'Rp ' + Math.round(num).toLocaleString('id-ID');
}

function hitungSemua() {
    // 1. Transport
    const transport = parseFloat(document.getElementById('inputTransport').value) || 0;
    document.getElementById('totalTransportDisplay').innerText = formatRupiah(transport);

    // 2. Hotel (Per Hari * Jumlah Hari)
    const hotelPerHari = parseFloat(document.getElementById('inputHotelPerHari').value) || 0;
    const totalHotel = hotelPerHari * jumlahHari;
    document.getElementById('inputTotalHotel').value = totalHotel;
    document.getElementById('displayTotalHotelInput').value = formatRupiah(totalHotel);
    document.getElementById('totalHotelDisplay').innerText = formatRupiah(totalHotel);

    // 3. Uang Harian (Per Hari * Jumlah Hari)
    const harianPerHari = parseFloat(document.getElementById('inputHarianPerHari').value) || 0;
    const totalHarian = harianPerHari * jumlahHari;
    document.getElementById('inputTotalHarian').value = totalHarian;
    document.getElementById('displayTotalHarianInput').value = formatRupiah(totalHarian);
    document.getElementById('totalUangHarianDisplay').innerText = formatRupiah(totalHarian);

    // 4. Lainnya
    const lainnya = parseFloat(document.getElementById('inputLainnya').value) || 0;
    document.getElementById('totalLainnyaDisplay').innerText = formatRupiah(lainnya);

    // Total Keseluruhan (Grand Total)
    const grandTotal = transport + totalHotel + totalHarian + lainnya;
    document.getElementById('grandTotalDisplay').innerText = formatRupiah(grandTotal);
}

function cekUkuranFile(input) {
    const maxMB = parseFloat(input.dataset.maxMb) || 2;
    const maxBytes = maxMB * 1024 * 1024;
    const warningEl = input.parentElement.querySelector('.file-warning');
    const oversizedFiles = [];

    Array.from(input.files).forEach(file => {
        if (file.size > maxBytes) {
            const sizeMB = (file.size / (1024 * 1024)).toFixed(2);
            oversizedFiles.push(`"${file.name}" (${sizeMB} MB)`);
        }
    });

    if (oversizedFiles.length > 0) {
        const pesan = `Peringatan: Ukuran file melebihi batas maksimal ${maxMB} MB: ${oversizedFiles.join(', ')}. Silakan kompres atau pilih file lain.`;
        warningEl.textContent = pesan;
        warningEl.classList.remove('hidden');
        input.classList.add('border-rose-500', 'bg-rose-50');
        alert(pesan);
        input.value = ''; // Kosongkan otomatis agar tidak terkirim
    } else {
        warningEl.textContent = '';
        warningEl.classList.add('hidden');
        input.classList.remove('border-rose-500', 'bg-rose-50');
    }
}

// Jalankan kalkulasi saat halaman dibuka pertama kali
document.addEventListener('DOMContentLoaded', hitungSemua);
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\webperjalanandinas\resources\views/approvals/show.blade.php ENDPATH**/ ?>