<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rincian Biaya Perjalanan Dinas - <?php echo e($trip->nomor_surat); ?></title>
    <style>
        @page {
            size: A4 portrait;
            margin: 12mm 18mm 12mm 18mm;
        }

        * {
            box-sizing: border-box;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 9pt;
            line-height: 1.3;
            color: #000;
            background: #fff;
            margin: 0;
            padding: 0;
        }

        .header-instansi {
            font-size: 8.5pt;
            font-weight: bold;
            line-height: 1.2;
            margin-bottom: 12px;
        }

        .doc-title {
            text-align: center;
            font-weight: bold;
            font-size: 11pt;
            text-transform: uppercase;
            margin-bottom: 14px;
            letter-spacing: 0.5px;
        }

        .meta-table {
            width: 100%;
            margin-bottom: 10px;
            font-size: 8.5pt;
        }

        .meta-table td {
            padding: 1.5px 0;
            vertical-align: top;
        }

        /* Tabel Rincian RAB */
        .rab-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 8.5pt;
            margin-bottom: 8px;
        }

        .rab-table th, .rab-table td {
            border: 1px solid #000;
            padding: 5px 6px;
            vertical-align: top;
        }

        .rab-table th {
            text-align: center;
            font-weight: bold;
            background-color: #fafafa;
        }

        .terbilang-box {
            font-size: 8.5pt;
            font-style: italic;
            margin-bottom: 15px;
            padding: 2px 0;
        }

        /* Matriks Tanda Tangan */
        .ttd-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 8.5pt;
            margin-top: 10px;
        }

        .ttd-table td {
            vertical-align: top;
            width: 50%;
        }

        .ttd-space {
            height: 52px;
        }

        .perhitungan-rampung {
            border-top: 1px dashed #000;
            margin-top: 14px;
            padding-top: 8px;
            width: 100%;
        }

        @media print {
            .no-print { display: none !important; }
            body { background: transparent; }
        }
    </style>
</head>
<body>

    <!-- Tombol Cetak Dokumen -->
    <div class="no-print" style="background: #f1f5f9; padding: 10px 14px; margin-bottom: 14px; border-radius: 8px; display: flex; justify-content: space-between; align-items: center; border: 1px solid #cbd5e1;">
        <span style="font-size: 11px;">
            <strong>Rincian Biaya Perjalanan Dinas (RAB):</strong> <?php echo e($trip->nomor_surat); ?>

        </span>
        <button onclick="window.print()" style="padding: 6px 16px; background: #0284c7; color: #fff; border: none; border-radius: 6px; cursor: pointer; font-weight: bold; font-size: 11px;">
            Cetak Dokumen (Print / PDF)
        </button>
    </div>

    <!-- Header Kanwil -->
    <div class="header-instansi">
        KEMENTERIAN HUKUM R.I.<br>
        KANTOR WILAYAH SULAWESI TENGAH
    </div>

    <div class="doc-title">
        RINCIAN BIAYA PERJALANAN DINAS
    </div>

    <!-- Metadata Dokumen -->
    <table class="meta-table">
        <tr>
            <td style="width: 25%;">Lampiran SPD Nomor</td>
            <td style="width: 2%;">:</td>
            <td><strong><?php echo e($trip->nomor_surat); ?></strong></td>
        </tr>
        <tr>
            <td>Tanggal</td>
            <td>:</td>
            <td><?php echo e(\Carbon\Carbon::parse($trip->tanggal_berangkat ?? now())->isoFormat('D MMMM Y')); ?></td>
        </tr>
    </table>

    <!-- Tabel Pos Biaya Riil (Hasil Input Bendahara) -->
    <table class="rab-table">
        <thead>
            <tr>
                <th style="width: 5%;">No.</th>
                <th style="width: 45%;">Perincian Biaya</th>
                <th style="width: 25%;">Jumlah (Rp.)</th>
                <th style="width: 25%;">Keterangan</th>
            </tr>
        </thead>
        <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $budgets; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $idx => $b): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr>
                <td style="text-align: center;"><?php echo e($idx + 1); ?></td>
                <td>
                    <strong><?php echo e($b->kategori); ?></strong><br>
                    <span style="font-size: 7.8pt; color: #333;"><?php echo e($b->keterangan); ?></span>
                </td>
                <td style="text-align: right;">
                    Rp <?php echo e(number_format($b->estimasi_biaya, 0, ',', '.')); ?>

                </td>
                <td></td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr>
                <td colspan="4" style="text-align: center; color: #666; padding: 10px;">
                    Belum ada pos anggaran yang dimasukkan oleh Bendahara.
                </td>
            </tr>
            <?php endif; ?>
            <tr>
                <td colspan="2" style="text-align: center; font-weight: bold;">Jumlah</td>
                <td style="text-align: right; font-weight: bold;">
                    Rp <?php echo e(number_format($totalBiaya, 0, ',', '.')); ?>

                </td>
                <td></td>
            </tr>
        </tbody>
    </table>

    <!-- Kalimat Terbilang Bahasa Indonesia Baku -->
    <div class="terbilang-box">
        <strong>Terbilang : </strong> <?php echo e($terbilang); ?>

    </div>

    <!-- Tanda Tangan Bendahara & Yang Menerima -->
    <table class="ttd-table">
        <tr>
            <td>
                Telah dibayarkan sejumlah<br>
                <strong>Rp <?php echo e(number_format($totalBiaya, 0, ',', '.')); ?></strong><br><br>
                Bendahara Pengeluaran,
                <div class="ttd-space"></div>
                <strong><u><?php echo e($bendahara->name); ?><?php echo e($bendahara->gelar ? ', '.$bendahara->gelar : ''); ?></u></strong><br>
                NIP. <?php echo e($bendahara->nip); ?>

            </td>
            <td style="padding-left: 30px;">
                Palu, &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <?php echo e(\Carbon\Carbon::parse($trip->tanggal_berangkat ?? now())->isoFormat('MMMM Y')); ?><br>
                Telah menerima jumlah uang sebesar<br>
                <strong>Rp <?php echo e(number_format($totalBiaya, 0, ',', '.')); ?></strong><br><br>
                Yang menerima,
                <div class="ttd-space"></div>
                <strong><u><?php echo e($penerima->name ?? 'Pelaksana Perjalanan Dinas'); ?><?php echo e(!empty($penerima->gelar) ? ', '.$penerima->gelar : ''); ?></u></strong><br>
                NIP. <?php echo e($penerima->nip ?? '-'); ?>

            </td>
        </tr>
    </table>

    <!-- Bagian Bawah: Perhitungan SPD Rampung & Persetujuan PPK -->
    <div class="perhitungan-rampung">
        <div style="text-align: center; font-weight: bold; font-size: 8.5pt; margin-bottom: 8px;">
            PERHITUNGAN SPD RAMPUNG
        </div>

        <table style="width: 100%; font-size: 8.5pt;">
            <tr>
                <td style="width: 50%; vertical-align: top;">
                    <table style="width: 100%;">
                        <tr>
                            <td style="width: 45%;">Ditetapkan sejumlah</td>
                            <td style="width: 5%;">: Rp</td>
                            <td style="text-align: right; padding-right: 35px;"><?php echo e(number_format($totalBiaya, 0, ',', '.')); ?></td>
                        </tr>
                        <tr>
                            <td>Yang telah dibayarkan</td>
                            <td>: Rp</td>
                            <td style="text-align: right; padding-right: 35px;"><?php echo e(number_format($totalBiaya, 0, ',', '.')); ?></td>
                        </tr>
                        <tr>
                            <td><strong>Sisa Kurang/ Lebih</strong></td>
                            <td>: Rp</td>
                            <td style="text-align: right; padding-right: 35px;">-</td>
                        </tr>
                    </table>
                </td>
                <td style="width: 50%; text-align: center; vertical-align: top;">
                    Pejabat Pembuat Komitmen,
                    <div class="ttd-space"></div>
                    <strong><u><?php echo e($ppk->name); ?><?php echo e($ppk->gelar ? ', '.$ppk->gelar : ''); ?></u></strong><br>
                    NIP. <?php echo e($ppk->nip); ?>

                </td>
            </tr>
        </table>
    </div>

</body>
</html>
<?php /**PATH D:\webperjalanandinas\resources\views/templates/print_rincian.blade.php ENDPATH**/ ?>