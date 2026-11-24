<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Hasil Pelaksanaan - <?php echo e($trip->nomor_surat); ?></title>
    <style>
        @page { size: A4 portrait; margin: 18mm 20mm; }
        * { box-sizing: border-box; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        body { font-family: Arial, Helvetica, sans-serif; font-size: 10pt; line-height: 1.5; color: #000; background: #fff; margin: 0; padding: 0; }

        .kop-box { display: flex; align-items: center; border-bottom: 2px solid #000; padding-bottom: 6px; margin-bottom: 16px; }
        .kop-logo { width: 70px; text-align: center; }
        .kop-logo img { width: 55px; height: auto; }
        .kop-text { flex: 1; text-align: center; }
        .kop-text h2 { font-size: 10pt; font-weight: bold; margin: 0; }
        .kop-text h1 { font-size: 11.5pt; font-weight: bold; margin: 1px 0; }
        .kop-text p { font-size: 8pt; margin: 0; }

        .doc-header { text-align: center; font-weight: bold; margin-bottom: 20px; }
        .doc-header h3 { font-size: 11pt; margin: 0; text-decoration: underline; }
        .doc-header h4 { font-size: 10pt; margin: 3px 0; }

        .section-title { font-weight: bold; margin-top: 14px; margin-bottom: 4px; }
        .sub-section-title { font-weight: bold; margin-left: 18px; margin-top: 8px; margin-bottom: 4px; }

        /* Indentasi paragraf awal menjorok ke dalam sesuai format fisik asli */
        .isi-teks {
            margin-left: 18px;
            margin-bottom: 8px;
        }

        .isi-teks p {
            text-align: justify;
            text-indent: 12mm; /* Space awal menjorok ke dalam untuk setiap paragraf */
            line-height: 1.5;
            margin: 0 0 6px 0;
        }

        .isi-teks-list {
            text-align: justify;
            margin-left: 18px;
            margin-bottom: 8px;
            line-height: 1.5;
            white-space: pre-line;
        }

        .table-pelaksana { width: 95%; margin-left: 18px; border-collapse: collapse; font-size: 9pt; margin-bottom: 12px; }
        .table-pelaksana th, .table-pelaksana td { border: 1px solid #000; padding: 4px 6px; vertical-align: top; }
        .table-pelaksana th { background: #f8fafc; text-align: center; font-weight: bold; }

        .ttd-pelaksana { margin-top: 25px; width: 100%; border-collapse: collapse; page-break-inside: avoid; }
        .ttd-pelaksana td { text-align: center; width: 50%; vertical-align: top; padding: 8px; font-size: 9.5pt; }
        .ttd-space { height: 50px; }

        /* Halaman Pemisah Khusus Dokumentasi */
        .page-break { page-break-before: always; }

        /* 1 Baris 1 Foto Besar Tanpa Keterangan */
        .grid-dokumentasi-single {
            display: flex;
            flex-direction: column;
            gap: 20px;
            margin-top: 15px;
        }

        .card-foto-single {
            border: 1px solid #000;
            padding: 6px;
            background: #fff;
            text-align: center;
            page-break-inside: avoid;
        }

        .card-foto-single img {
            width: 100%;
            max-height: 380px;
            object-fit: contain;
            display: block;
            margin: 0 auto;
        }

        /* PANEL EDITOR MANUAL (HANYA DITAMPILKAN DI BROWSER) */
        .no-print {
            background: #f8fafc;
            border: 1px solid #cbd5e1;
            padding: 14px 18px;
            margin-bottom: 20px;
            border-radius: 12px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.06);
        }

        .editor-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
            margin-top: 10px;
        }

        .editor-group {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .editor-group label {
            font-size: 11px;
            font-weight: bold;
            color: #1e293b;
        }

        .editor-group textarea, .editor-group input {
            font-size: 11px;
            padding: 6px 10px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            background: #fff;
            outline: none;
            font-family: inherit;
        }

        .editor-group textarea {
            resize: vertical;
        }

        /* Thumbnail Kelola Hapus Foto */
        .thumb-item {
            position: relative;
            display: inline-block;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            padding: 3px;
            background: #fff;
        }

        .thumb-item img {
            width: 80px;
            height: 60px;
            object-fit: cover;
            border-radius: 4px;
            display: block;
        }

        .btn-del-foto {
            position: absolute;
            top: -6px;
            right: -6px;
            background: #ef4444;
            color: #fff;
            border: none;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            font-size: 11px;
            font-weight: bold;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 1px 2px rgba(0,0,0,0.2);
        }

        @media print {
            .no-print { display: none !important; }
            body { background: transparent; }
        }
    </style>
</head>
<body>

    <!-- ========================================================
         PANEL EDITOR INPUT MANUAL & KELOLA FOTO (TIDAK TERCETAK)
         ======================================================== -->
    <div class="no-print">
        <form method="POST" action="<?php echo e(route('templates.print.laporan', $trip->id)); ?>" enctype="multipart/form-data">
            <?php echo csrf_field(); ?>
            <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #e2e8f0; padding-bottom: 10px;">
                <div>
                    <strong style="font-size: 13px; color: #0f172a;">Form Editor Naskah Laporan Pelaksanaan Tugas</strong>
                    <p style="margin: 2px 0 0 0; font-size: 11px; color: #64748b;">Sesuaikan isi Bab A–E dan kelola dokumentasi foto. Awal paragraf otomatis berindentasi sesuai tata naskah dinas.</p>
                </div>
                <div style="display: flex; gap: 8px;">
                    <button type="submit" style="padding: 7px 16px; background: #059669; color: #fff; border: none; border-radius: 8px; cursor: pointer; font-size: 11px; font-weight: bold;">
                        Update Naskah Laporan
                    </button>
                    <button type="button" onclick="window.print()" style="padding: 7px 20px; background: #0284c7; color: #fff; border: none; border-radius: 8px; cursor: pointer; font-size: 11px; font-weight: bold;">
                        Cetak Laporan (Print / PDF)
                    </button>
                </div>
            </div>

            <div class="editor-grid">
                <!-- Kolom Kiri -->
                <div style="display: flex; flex-direction: column; gap: 10px;">
                    <div class="editor-group">
                        <label>A.1 Umum:</label>
                        <textarea name="umum" rows="3"><?php echo e($umum); ?></textarea>
                    </div>
                    <div class="editor-group">
                        <label>A.2 Maksud dan Tujuan:</label>
                        <textarea name="maksud_tujuan" rows="3"><?php echo e($maksudTujuan); ?></textarea>
                    </div>
                    <div class="editor-group">
                        <label>A.3 Dasar Hukum:</label>
                        <textarea name="dasar_hukum" rows="3"><?php echo e($dasarHukum); ?></textarea>
                    </div>
                    <div class="editor-group">
                        <label>B.1 Kegiatan Yang Dilaksanakan:</label>
                        <textarea name="kegiatan" rows="3"><?php echo e($kegiatan); ?></textarea>
                    </div>
                </div>

                <!-- Kolom Kanan -->
                <div style="display: flex; flex-direction: column; gap: 10px;">
                    <div class="editor-group">
                        <label>C. Hasil Yang Dicapai:</label>
                        <textarea name="hasil" rows="3"><?php echo e($hasil); ?></textarea>
                    </div>
                    <div class="editor-group">
                        <label>D. Simpulan:</label>
                        <textarea name="simpulan" rows="2"><?php echo e($simpulan); ?></textarea>
                    </div>
                    <div class="editor-group">
                        <label>D. Saran:</label>
                        <textarea name="saran" rows="2"><?php echo e($saran); ?></textarea>
                    </div>
                    <div class="editor-group">
                        <label>E. Penutup:</label>
                        <textarea name="penutup" rows="2"><?php echo e($penutup); ?></textarea>
                    </div>

                    <!-- Input Tambah Foto Dokumentasi -->
                    <div class="editor-group" style="background: #eff6ff; padding: 10px; border-radius: 8px; border: 1px dashed #3b82f6;">
                        <label style="color: #1d4ed8;">+ Tambah Foto Dokumentasi Baru (Pilih 1 atau beberapa):</label>
                        <input type="file" name="foto_baru[]" multiple accept=".jpg,.jpeg,.png">
                        <span style="font-size: 10px; color: #64748b;">Format JPG/PNG. Foto akan tersusun 1 baris 1 foto besar.</span>
                    </div>
                </div>
            </div>
        </form>

        <!-- Bagian Pengelolaan & Penghapusan Foto yang Sudah Ada -->
        <?php if($fotoDocs->count() > 0): ?>
        <div style="margin-top: 14px; padding-top: 10px; border-top: 1px solid #e2e8f0;">
            <label style="font-size: 11px; font-weight: bold; color: #334155; display: block; margin-bottom: 6px;">
                Daftar Foto Dokumentasi Saat Ini (Klik tanda silang merah &times; untuk menghapus):
            </label>
            <div style="display: flex; flex-wrap: wrap; gap: 12px; align-items: center;">
                <?php $__currentLoopData = $fotoDocs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $f): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="thumb-item">
                    <img src="<?php echo e(asset('storage/' . $f->file_path)); ?>" alt="Foto">
                    <form action="<?php echo e(route('templates.document.delete', $f->id)); ?>" method="POST" onsubmit="return confirm('Hapus foto ini dari laporan?')">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('DELETE'); ?>
                        <button type="submit" class="btn-del-foto" title="Hapus foto ini">&times;</button>
                    </form>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <!-- ========================================================
         DOKUMEN FISIK LAPORAN RESMI KANWIL
         ======================================================== -->

    <!-- Kop Naskah Resmi -->
    <div class="kop-box">
        <div class="kop-logo"><img src="<?php echo e(asset('images/pengayoman.png')); ?>" alt="Logo"></div>
        <div class="kop-text">
            <h2>KEMENTERIAN HUKUM REPUBLIK INDONESIA</h2>
            <h1>KANTOR WILAYAH SULAWESI TENGAH</h1>
            <p>Jalan Dewi Sartika Nomor 23 Palu 94114 &bull; Pos-el: kanwilsulteng@kemenkumham.go.id</p>
        </div>
    </div>

    <div class="doc-header">
        <h3>LAPORAN HASIL PELAKSANAAN TUGAS</h3>
        <h4><?php echo e(strtoupper($trip->maksud_tujuan)); ?> DI <?php echo e(strtoupper($trip->tujuan_kota)); ?></h4>
        <div style="font-size: 9pt; font-weight: normal; margin-top: 2px;">TAHUN ANGGARAN <?php echo e(date('Y')); ?></div>
    </div>

    <!-- A. PENDAHULUAN -->
    <div class="section-title">A. PENDAHULUAN</div>

    <div class="sub-section-title">1. Umum</div>
    <div class="isi-teks">
        <?php $__currentLoopData = preg_split('/\r\n|\r|\n/', $umum); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $paragraf): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php if(trim($paragraf) !== ''): ?>
                <p><?php echo e(trim($paragraf)); ?></p>
            <?php endif; ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

    <div class="sub-section-title">2. Maksud dan Tujuan</div>
    <div class="isi-teks-list"><?php echo e($maksudTujuan); ?></div>

    <div class="sub-section-title">3. Dasar Hukum</div>
    <div class="isi-teks-list"><?php echo e($dasarHukum); ?></div>

    <!-- B. KEGIATAN YANG DILAKSANAKAN -->
    <div class="section-title">B. KEGIATAN YANG DILAKSANAKAN</div>

    <div class="sub-section-title">1. Kegiatan</div>
    <div class="isi-teks">
        <?php $__currentLoopData = preg_split('/\r\n|\r|\n/', $kegiatan); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $paragraf): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php if(trim($paragraf) !== ''): ?>
                <p><?php echo e(trim($paragraf)); ?></p>
            <?php endif; ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

    <div class="sub-section-title">2. Pelaksana Kegiatan</div>
    <table class="table-pelaksana">
        <thead>
            <tr>
                <th style="width: 5%;">No</th>
                <th style="width: 35%;">Nama / NIP</th>
                <th style="width: 25%;">Pangkat / Golongan</th>
                <th style="width: 35%;">Jabatan</th>
            </tr>
        </thead>
        <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $personilList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $idx => $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr>
                <td style="text-align: center;"><?php echo e($idx + 1); ?></td>
                <td><strong><?php echo e($p->name); ?><?php echo e($p->gelar ? ', '.$p->gelar : ''); ?></strong><br><span style="font-size: 8pt; color: #444;">NIP. <?php echo e($p->nip ?? '-'); ?></span></td>
                <td><?php echo e($p->pangkat ?? 'Penata'); ?> (<?php echo e($p->golongan ?? '-'); ?>)</td>
                <td><?php echo e($p->jabatan ?? '-'); ?></td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr><td colspan="4" style="text-align: center;">Belum ada personil pelaksana.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>

    <!-- C. HASIL YANG DICAPAI -->
    <div class="section-title">C. HASIL YANG DICAPAI</div>
    <div class="isi-teks-list"><?php echo e($hasil); ?></div>

    <!-- D. SIMPULAN DAN SARAN -->
    <div class="section-title">D. SIMPULAN DAN SARAN</div>
    <div class="sub-section-title" style="margin-left: 18px; font-weight: bold;">1. Simpulan</div>
    <div class="isi-teks">
        <?php $__currentLoopData = preg_split('/\r\n|\r|\n/', $simpulan); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $paragraf): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php if(trim($paragraf) !== ''): ?>
                <p><?php echo e(trim($paragraf)); ?></p>
            <?php endif; ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

    <div class="sub-section-title" style="margin-left: 18px; font-weight: bold; margin-top: 6px;">2. Saran</div>
    <div class="isi-teks">
        <?php $__currentLoopData = preg_split('/\r\n|\r|\n/', $saran); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $paragraf): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php if(trim($paragraf) !== ''): ?>
                <p><?php echo e(trim($paragraf)); ?></p>
            <?php endif; ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

    <!-- E. PENUTUP -->
    <div class="section-title">E. PENUTUP</div>
    <div class="isi-teks">
        <?php $__currentLoopData = preg_split('/\r\n|\r|\n/', $penutup); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $paragraf): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php if(trim($paragraf) !== ''): ?>
                <p><?php echo e(trim($paragraf)); ?></p>
            <?php endif; ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

    <!-- Tanda Tangan Seluruh Tim Pelaksana -->
    <table class="ttd-pelaksana">
        <tr>
            <td colspan="2" style="text-align: right; padding-right: 35px;">
                Palu, <?php echo e(\Carbon\Carbon::parse($trip->tanggal_kembali ?? now())->isoFormat('D MMMM Y')); ?>

            </td>
        </tr>
        <tr>
            <td colspan="2" style="font-weight: bold; text-align: center; padding-bottom: 14px;">
                TIM PELAKSANA TUGAS
            </td>
        </tr>
        <?php
            $chunks = $personilList->chunk(2);
        ?>
        <?php $__currentLoopData = $chunks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $chunk): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <tr>
            <?php $__currentLoopData = $chunk; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <td>
                Pelaksana,<br>
                <div class="ttd-space"></div>
                <strong><u><?php echo e($p->name); ?><?php echo e($p->gelar ? ', '.$p->gelar : ''); ?></u></strong><br>
                NIP. <?php echo e($p->nip ?? '-'); ?>

            </td>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php if($chunk->count() == 1): ?>
            <td></td>
            <?php endif; ?>
        </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </table>

    <!-- ========================================================
         HALAMAN LAMPIRAN DOKUMENTASI (1 BARIS 1 FOTO BESAR TANPA TEKS)
         ======================================================== -->
    <div class="page-break"></div>

    <div style="text-align: center; font-size: 11pt; font-weight: bold; margin-bottom: 2px;">
        KANTOR WILAYAH KEMENTERIAN HUKUM SULAWESI TENGAH
    </div>
    <div style="text-align: center; font-size: 11.5pt; font-weight: bold; text-decoration: underline; margin-bottom: 4px;">
        DOKUMENTASI FOTO KEGIATAN
    </div>
    <div style="text-align: center; font-size: 8.5pt; margin-bottom: 16px;">
        Lampiran Laporan Penugasan Nomor : <strong><?php echo e($trip->nomor_surat); ?></strong>
    </div>

    <div class="grid-dokumentasi-single">
        <?php $__empty_1 = true; $__currentLoopData = $fotoDocs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $f): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div class="card-foto-single">
            <img src="<?php echo e(asset('storage/' . $f->file_path)); ?>" alt="Foto Dokumentasi">
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <div class="card-foto-single" style="border: 1px dashed #94a3b8; padding: 40px; color: #64748b; font-size: 9pt;">
            Belum ada dokumentasi foto kegiatan yang diunggah. Silakan unggah melalui form editor di atas.
        </div>
        <?php endif; ?>
    </div>

</body>
</html>
<?php /**PATH D:\webperjalanandinas\resources\views/templates/print_laporan.blade.php ENDPATH**/ ?>