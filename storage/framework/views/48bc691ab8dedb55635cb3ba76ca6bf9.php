<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nota Dinas Permohonan Surat Tugas - <?php echo e($nomorNota); ?></title>
    <style>
        @page {
            size: A4 portrait;
            margin: 15mm 22mm;
        }

        * {
            box-sizing: border-box;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 10.5pt;
            line-height: 1.35;
            color: #000;
            background: #fff;
            margin: 0;
            padding: 0;
        }

        .header-title {
            text-align: center;
            font-weight: bold;
            font-size: 11.5pt;
            line-height: 1.25;
            margin-bottom: 14px;
        }

        .nota-title {
            text-align: center;
            font-weight: bold;
            font-size: 12pt;
            margin-bottom: 2px;
        }

        .nota-nomor {
            text-align: center;
            font-weight: bold;
            font-size: 10.5pt;
            margin-bottom: 14px;
        }

        .meta-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
            font-size: 10pt;
        }

        .meta-table td {
            padding: 1.5px 0;
            vertical-align: top;
        }

        .divider {
            border-bottom: 1.5px solid #000;
            margin-bottom: 14px;
        }

        .content-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 10pt;
        }

        .content-table td {
            vertical-align: top;
            padding: 3px 0;
            text-align: justify;
        }

        .roman-col {
            width: 32px;
            font-weight: normal;
        }

        .rujukan-ol {
            margin: 2px 0 0 0;
            padding-left: 20px;
            list-style-type: lower-alpha;
        }

        .rujukan-ol li {
            margin-bottom: 2px;
            line-height: 1.3;
        }

        /* Tabel Rincian Pegawai Bertugas Rata Titik Dua (:) */
        .personil-block {
            margin-top: 10px;
            margin-bottom: 12px;
            page-break-inside: avoid;
        }

        .personil-table {
            width: 100%;
            border-collapse: collapse;
        }

        .personil-table td {
            padding: 1.5px 0;
            font-size: 9.8pt;
            vertical-align: top;
        }

        .col-num {
            width: 22px;
            text-align: left;
        }

        .col-label {
            width: 140px;
        }

        .col-separator {
            width: 15px;
            text-align: center;
        }

        .col-val {
            text-align: left;
        }

        .closing-ol {
            margin: 10px 0 0 0;
            padding-left: 20px;
            list-style-type: decimal;
        }

        .closing-ol li {
            margin-bottom: 3px;
        }

        .ttd-container {
            width: 100%;
            margin-top: 35px;
            display: flex;
            justify-content: flex-end;
            page-break-inside: avoid;
        }

        .ttd-box {
            width: 45%;
            text-align: center;
            font-size: 10pt;
        }

        @media print {
            .no-print { display: none !important; }
            body { background: transparent; }
        }
    </style>
</head>
<body>

    <!-- Tombol Cetak -->
    <div class="no-print" style="background: #f1f5f9; padding: 10px 16px; margin-bottom: 15px; border-radius: 8px; display: flex; justify-content: space-between; align-items: center; font-size: 12px;">
        <span><strong>Nota Dinas Permohonan Surat Tugas</strong></span>
        <button onclick="window.print()" style="padding: 6px 18px; background: #0284c7; color: #fff; border: none; border-radius: 6px; cursor: pointer; font-weight: bold;">
            Cetak / Simpan PDF
        </button>
    </div>

    <!-- Header Kanwil -->
    <div class="header-title">
        KANTOR WILAYAH KEMENTERIAN HUKUM<br>
        SULAWESI TENGAH
    </div>

    <!-- Judul & Nomor Nota Dinas -->
    <div class="nota-title">NOTA DINAS</div>
    <div class="nota-nomor">NOMOR : <?php echo e($nomorNota); ?></div>

    <!-- Metadata Yth, Dari, Hal, Tanggal -->
    <table class="meta-table">
        <tr>
            <td style="width: 12%;">Yth</td>
            <td style="width: 3%;">:</td>
            <td>Kepala Kantor Wilayah</td>
        </tr>
        <tr>
            <td>Dari</td>
            <td>:</td>
            <td><?php echo e($jabatanPengirim); ?></td>
        </tr>
        <tr>
            <td>Hal</td>
            <td>:</td>
            <td>Permohonan Surat Tugas</td>
        </tr>
        <tr>
            <td>Lampiran</td>
            <td>:</td>
            <td>-</td>
        </tr>
        <tr>
            <td>Tanggal</td>
            <td>:</td>
            <td><?php echo e(!empty($tanggalNota) ? \Carbon\Carbon::parse($tanggalNota)->isoFormat('D MMMM Y') : \Carbon\Carbon::now()->isoFormat('D MMMM Y')); ?></td>
        </tr>
    </table>

    <div class="divider"></div>

    <!-- Isi Dokumen Bagian I (Rujukan) & Bagian II (Penugasan) -->
    <table class="content-table">
        <tr>
            <td class="roman-col">I.</td>
            <td>
                Rujukan
                <ol class="rujukan-ol">
                    <li>Undang-Undang Nomor 31 Tahun 2000 Tentang Desain Industri;</li>
                    <li>Undang-Undang Nomor 28 Tahun 2014 Tentang Hak Cipta;</li>
                    <li>Undang-Undang Nomor 20 Tahun 2016 Tentang Merek;</li>
                    <li>Undang-Undang Nomor 13 Tahun 2016 Tentang Paten;</li>
                    <li>Peraturan Menteri Hukum Republik Indonesia Nomor 1 Tahun 2024 Tentang Organisasi dan Tata Kerja Kementerian Hukum;</li>
                    <li>Peraturan Menteri Hukum Republik Indonesia Nomor 2 Tahun 2024 Tentang Organisasi dan Tata Kerja Kantor Wilayah Kementerian Hukum;</li>
                    <li>Daftar Isian Pelaksanaan Anggaran (DIPA) Tahun Anggaran <?php echo e(date('Y')); ?>.</li>
                </ol>
            </td>
        </tr>
        <tr>
            <td class="roman-col" style="padding-top: 10px;">II.</td>
            <td style="padding-top: 10px;">
                <?php
                    // Otomatis hapus kata "Kepala " dari awal jabatan pengirim
                    $divisiTanpaKepala = preg_replace('/^kepala\s+/i', '', trim($jabatanPengirim));
                ?>

                Berdasarkan rujukan di atas, bersama ini disampaikan bahwa <?php echo e($divisiTanpaKepala); ?><?php if(!empty($bidang)): ?>, <?php echo e($bidang); ?><?php endif; ?> akan melaksanakan <?php echo e($kegiatan); ?> pada tanggal <strong><?php echo e(!empty($tanggalNota) ? \Carbon\Carbon::parse($tanggalNota)->isoFormat('D MMMM Y') : \Carbon\Carbon::now()->isoFormat('D MMMM Y')); ?></strong>. Adapun Pegawai yang akan bertugas atas nama :

                <!-- Loop Personil (Titik Dua Rata Sempurna) -->
                <?php $__empty_1 = true; $__currentLoopData = $selectedPersonil; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $idx => $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="personil-block">
                    <table class="personil-table">
                        <tr>
                            <td class="col-num"><?php echo e($idx + 1); ?>.</td>
                            <td class="col-label">Nama</td>
                            <td class="col-separator">:</td>
                            <td class="col-val"><strong><?php echo e($p->name); ?></strong></td>
                        </tr>
                        <tr>
                            <td></td>
                            <td class="col-label">NIP</td>
                            <td class="col-separator">:</td>
                            <td class="col-val"><?php echo e($p->nip); ?></td>
                        </tr>
                        <tr>
                            <td></td>
                            <td class="col-label">Pangkat/Gol.Ruang</td>
                            <td class="col-separator">:</td>
                            <td class="col-val"><?php echo e($p->pangkat); ?></td>
                        </tr>
                        <tr>
                            <td></td>
                            <td class="col-label">Jabatan</td>
                            <td class="col-separator">:</td>
                            <td class="col-val"><?php echo e($p->jabatan); ?></td>
                        </tr>
                    </table>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <p style="font-style: italic; color: #555; margin-left: 20px;">(Belum ada personil yang dipilih)</p>
                <?php endif; ?>
            </td>
        </tr>
    </table>

    <!-- Penutup Poin 1 & 2 -->
    <ol class="closing-ol">
        <li>Sehubungan dengan hal tersebut dimohon perkenan Bapak dapat menerbitkan Surat Tugas bagi Pejabat/Pegawai untuk kegiatan dimaksud</li>
        <li>Demikian kami sampaikan. Atas perkenan Bapak, kami ucapkan terimakasih.</li>
    </ol>

    <!-- Tanda Tangan Pengirim -->
    <div class="ttd-container">
        <div class="ttd-box">
            <div style="height: 60px;"></div>
            <p style="margin: 0; font-weight: normal;"><?php echo e($pejabatPenandatangan); ?></p>
        </div>
    </div>

</body>
</html>
<?php /**PATH D:\webperjalanandinas\resources\views/templates/print_nota_dinas.blade.php ENDPATH**/ ?>