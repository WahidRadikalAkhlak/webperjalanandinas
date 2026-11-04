<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Pengeluaran Riil (DPR) - <?php echo e($trip->nomor_surat); ?></title>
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
            line-height: 1.35;
            color: #000;
            background: #fff;
            margin: 0;
            padding: 0;
        }

        .header-instansi {
            display: flex;
            align-items: center;
            border-bottom: 2px solid #000;
            padding-bottom: 6px;
            margin-bottom: 12px;
        }

        .header-logo {
            width: 60px;
            text-align: center;
        }

        .header-logo img {
            width: 48px;
            height: auto;
        }

        .header-text {
            flex: 1;
            text-align: center;
            line-height: 1.2;
        }

        .header-text h3 {
            font-size: 9.5pt;
            font-weight: bold;
            margin: 0;
        }

        .header-text h2 {
            font-size: 10.5pt;
            font-weight: bold;
            margin: 1px 0;
        }

        .header-text p {
            font-size: 7.5pt;
            margin: 0;
        }

        .doc-title {
            text-align: center;
            font-weight: bold;
            font-size: 11pt;
            text-decoration: underline;
            margin: 12px 0 10px 0;
            letter-spacing: 0.5px;
        }

        .table-meta {
            width: 100%;
            margin-bottom: 10px;
            font-size: 9pt;
        }

        .table-meta td {
            padding: 1.5px 0;
            vertical-align: top;
        }

        .table-dpr {
            width: 100%;
            border-collapse: collapse;
            font-size: 8.5pt;
            margin: 10px 0;
        }

        .table-dpr th, .table-dpr td {
            border: 1px solid #000;
            padding: 5px 8px;
            vertical-align: top;
        }

        .table-dpr th {
            text-align: center;
            font-weight: bold;
            background-color: #fafafa;
        }

        .ttd-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 25px;
            font-size: 8.5pt;
        }

        .ttd-table td {
            vertical-align: top;
            width: 50%;
            text-align: center;
        }

        .ttd-space {
            height: 55px;
        }

        /* Panel Interaktif Pilihan Anggaran (Tidak ikut tercetak) */
        .interactive-bar {
            background: #f8fafc;
            border: 1px solid #cbd5e1;
            padding: 12px 16px;
            border-radius: 10px;
            margin-bottom: 15px;
        }

        @media print {
            .no-print { display: none !important; }
            body { background: transparent; }
        }
    </style>
</head>
<body>

    <!-- PANEL FILTER ANGGARAN & TOMBOL PRINT (NO-PRINT) -->
    <div class="no-print interactive-bar">
        <form method="GET" action="<?php echo e(route('templates.print.dpr', $trip->id)); ?>">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
                <div>
                    <strong style="font-size: 12px; color: #0f172a;">Filter Pos Anggaran yang Dikeluarkan DPR:</strong>
                    <span style="font-size: 11px; color: #64748b; display: block;">Centang pos biaya yang tidak memiliki kuitansi penyedia untuk dicantumkan ke dokumen.</span>
                </div>
                <button type="button" onclick="window.print()" style="padding: 7px 18px; background: #0284c7; color: #fff; border: none; border-radius: 6px; cursor: pointer; font-weight: bold; font-size: 11px;">
                    Cetak DPR (Print / PDF)
                </button>
            </div>

            <!-- Checkbox Pos Anggaran -->
            <div style="display: flex; flex-wrap: wrap; gap: 12px; background: #fff; padding: 10px 14px; border-radius: 8px; border: 1px solid #e2e8f0;">
                <?php $__currentLoopData = $posBudgets; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pos): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <label style="display: flex; align-items: center; gap: 6px; font-size: 11px; cursor: pointer;">
                    <input type="checkbox" name="pos[]" value="<?php echo e($pos->id); ?>" <?php echo e($pos->is_checked ? 'checked' : ''); ?> onchange="this.form.submit()">
                    <span><strong><?php echo e($pos->kategori); ?></strong> (Rp <?php echo e(number_format($pos->nominal, 0, ',', '.')); ?>)</span>
                </label>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </form>
    </div>

    <!-- Kop Kementerian Hukum R.I. -->
    <div class="header-instansi">
        <div class="header-logo">
            <img src="<?php echo e(asset('images/pengayoman.png')); ?>" alt="Logo Pengayoman">
        </div>
        <div class="header-text">
            <h3>KEMENTERIAN HUKUM REPUBLIK INDONESIA</h3>
            <h2>KANTOR WILAYAH SULAWESI TENGAH</h2>
            <p>Jalan Dewi Sartika Nomor 23 Palu 94114 &bull; Telepon: (0451) 481205<br>
               Laman: http://sulteng.kemenkum.go.id &bull; Pos-el: kanwilsulteng@kemenkum.go.id</p>
        </div>
    </div>

    <div class="doc-title">
        DAFTAR PENGELUARAN RIIL
    </div>

    <p style="margin: 0 0 6px 0;">Yang bertanda tangan di bawah ini :</p>

    <!-- Data Pelaksana / Yang Menyatakan -->
    <table class="table-meta">
        <tr>
            <td style="width: 15%;">Nama</td>
            <td style="width: 2%;">:</td>
            <td><strong><?php echo e($pelaksana->name ?? 'Pelaksana Perjalanan Dinas'); ?><?php echo e(!empty($pelaksana->gelar) ? ', '.$pelaksana->gelar : ''); ?></strong></td>
        </tr>
        <tr>
            <td>NIP</td>
            <td>:</td>
            <td><?php echo e($pelaksana->nip ?? '-'); ?></td>
        </tr>
        <tr>
            <td>Jabatan</td>
            <td>:</td>
            <td><?php echo e($pelaksana->jabatan ?? 'Pegawai Negeri Sipil'); ?></td>
        </tr>
    </table>

    <p style="margin: 6px 0; text-align: justify;">
        Berdasarkan Surat Perjalanan Dinas (SPD) Nomor : <strong><?php echo e($trip->nomor_surat); ?></strong> tanggal <?php echo e(\Carbon\Carbon::parse($trip->tanggal_berangkat ?? now())->isoFormat('D MMMM Y')); ?>, dengan ini menyatakan dengan sesungguhnya bahwa :
    </p>

    <p style="margin: 6px 0 0 0; text-align: justify;">
        1. Biaya transport pegawai dan/atau biaya penginapan di bawah ini yang tidak dapat diperoleh bukti-bukti pengeluarannya, meliputi :
    </p>

    <!-- Tabel Pos Pengeluaran yang Dicentang -->
    <table class="table-dpr">
        <thead>
            <tr>
                <th style="width: 6%;">No</th>
                <th style="width: 64%;">Uraian</th>
                <th style="width: 30%;">Jumlah</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1; ?>
            <?php $__empty_1 = true; $__currentLoopData = $posBudgets; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <?php if($p->is_checked): ?>
                <tr>
                    <td style="text-align: center;"><?php echo e($no++); ?></td>
                    <td>
                        <strong><?php echo e($p->kategori); ?></strong><br>
                        <span style="font-size: 8pt; color: #333;"><?php echo e($p->keterangan); ?></span>
                    </td>
                    <td style="text-align: right;">
                        Rp <?php echo e(number_format($p->nominal, 0, ',', '.')); ?>

                    </td>
                </tr>
                <?php endif; ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr>
                <td colspan="3" style="text-align: center; color: #64748b; padding: 10px;">
                    Tidak ada pos anggaran yang dipilih.
                </td>
            </tr>
            <?php endif; ?>
            <tr>
                <td colspan="2" style="text-align: center; font-weight: bold;">Jumlah</td>
                <td style="text-align: right; font-weight: bold;">
                    Rp <?php echo e(number_format($totalDpr, 0, ',', '.')); ?>

                </td>
            </tr>
        </tbody>
    </table>

    <p style="margin: 8px 0; text-align: justify;">
        2. Jumlah uang tersebut pada angka 1 diatas benar-benar dikeluarkan untuk pelaksanaan perjalanan dinas dimaksud dan apabila dikemudian hari terdapat kelebihan atas pembayaran kami bersedia untuk menyetorkan kelebihan tersebut ke Kas Negara.
    </p>

    <p style="margin: 8px 0; text-align: justify;">
        Demikian pernyataan ini kami buat dengan sebenarnya, untuk dipergunakan sebagaimana mestinya.
    </p>

    <!-- Matriks Tanda Tangan: Kiri PPK, Kanan Pelaksana yang Menyatakan -->
    <table class="ttd-table">
        <tr>
            <td>
                Mengetahui / Menyetujui :<br>
                Pejabat Pembuat Komitmen,
                <div class="ttd-space"></div>
                <strong><u><?php echo e($ppk->name ?? 'Abraham Haryanto'); ?><?php echo e(isset($ppk->gelar) ? ', '.$ppk->gelar : ', S.H., M.H.'); ?></u></strong><br>
                NIP. <?php echo e($ppk->nip ?? '198104052005011001'); ?>

            </td>
            <td>
                Palu, &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <?php echo e(\Carbon\Carbon::parse($trip->tanggal_berangkat ?? now())->isoFormat('MMMM Y')); ?><br>
                Pejabat Negara / Pegawai Negeri,<br>
                <span style="font-size: 8pt; color: #555;">(Pelaksana yang Menyatakan)</span>
                <div class="ttd-space" style="height: 43px;"></div>
                <strong><u><?php echo e($pelaksana->name ?? 'Pelaksana Tugas'); ?><?php echo e(!empty($pelaksana->gelar) ? ', '.$pelaksana->gelar : ''); ?></u></strong><br>
                NIP. <?php echo e($pelaksana->nip ?? '-'); ?>

            </td>
        </tr>
    </table>

</body>
</html>
<?php /**PATH D:\webperjalanandinas\resources\views/templates/print_dpr.blade.php ENDPATH**/ ?>