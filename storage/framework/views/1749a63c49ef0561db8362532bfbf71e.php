<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kuitansi Pembayaran Lunas - <?php echo e($pelaksana->name ?? 'Pelaksana'); ?></title>
    <style>
        @page {
            size: A4 portrait;
            margin: 15mm 20mm;
        }

        * {
            box-sizing: border-box;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 10pt;
            line-height: 1.45;
            color: #000;
            background: #f1f5f9;
            margin: 0;
            padding: 20px 0;
        }

        .sheet {
            width: 210mm;
            min-height: 270mm;
            margin: 0 auto;
            background: #fff;
            padding: 15mm 18mm;
            box-shadow: 0 4px 10px rgba(0,0,0,0.08);
        }

        @media print {
            body {
                background: #fff;
                padding: 0;
            }
            .sheet {
                width: 100%;
                min-height: auto;
                margin: 0;
                padding: 0;
                box-shadow: none;
            }
            .no-print {
                display: none !important;
            }
        }

        .kop-table {
            width: 100%;
            border-bottom: 2.5px solid #000;
            padding-bottom: 8px;
            margin-bottom: 12px;
            border-collapse: collapse;
        }

        .meta-mak {
            text-align: right;
            font-size: 8.5pt;
            line-height: 1.4;
            margin-bottom: 14px;
        }

        .doc-title {
            text-align: center;
            font-size: 12pt;
            font-weight: bold;
            text-decoration: underline;
            letter-spacing: 0.5px;
            margin-bottom: 22px;
        }

        .detail-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 28px;
        }

        .detail-table td {
            padding: 6px 4px;
            vertical-align: top;
            font-size: 10pt;
        }

        .terbilang-box {
            background: #f8fafc;
            border-top: 1px solid #94a3b8;
            border-bottom: 1px solid #94a3b8;
            padding: 6px 10px;
            font-weight: bold;
            font-style: italic;
        }

        .ttd-grid {
            width: 100%;
            border-collapse: collapse;
            margin-top: 25px;
            font-size: 9.5pt;
        }

        .ttd-grid td {
            text-align: center;
            vertical-align: top;
        }

        /* Panel Kontrol (Tidak Tercetak) */
        .control-bar {
            width: 210mm;
            margin: 0 auto 14px auto;
            background: #fff;
            border: 1px solid #cbd5e1;
            border-radius: 12px;
            padding: 14px 18px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.05);
            font-size: 12px;
        }

        .control-select {
            width: 100%;
            padding: 7px 10px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 600;
            color: #0f172a;
            background: #fff;
        }
    </style>
</head>
<body>

    <?php
        // Bersihkan duplikasi kata "Rupiah" jika fungsi lama di controller masih menempelkannya di tiap rekursi
        $terbilangBersih = preg_replace('/\s+Rupiah/i', '', $terbilang);
        $terbilangBersih = trim(preg_replace('/([a-z])([A-Z])/', '$1 $2', $terbilangBersih)) . ' Rupiah';
        $tanggalCetak    = request('tanggal_cetak', \Carbon\Carbon::parse($trip->tanggal_kembali ?? $trip->tanggal_berangkat ?? now())->isoFormat('D MMMM Y'));
    ?>

    <!-- PANEL PILIH PERSONIL PENERIMA & PPK (TIDAK IKUT TERCETAK) -->
    <div class="no-print control-bar">
        <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #e2e8f0; padding-bottom: 10px; margin-bottom: 10px;">
            <div>
                <strong style="font-size: 13px; color: #0f172a;">Pengaturan Cetak Kuitansi Pembayaran Lunas (KPL)</strong>
                <span style="display: block; font-size: 11px; color: #64748b;">
                    ST: <?php echo e($trip->nomor_surat ?? $trip->nomor_nota_dinas); ?> &bull; <?php echo e($trip->tujuan_kota); ?>

                </span>
            </div>
            <button type="button" onclick="window.print()" style="padding: 8px 18px; background: #0284c7; color: #fff; border: none; border-radius: 8px; cursor: pointer; font-weight: bold; font-size: 12px;">
                Cetak / Simpan PDF
            </button>
        </div>

        <form method="GET" action="<?php echo e(url()->current()); ?>" style="display: grid; grid-template-columns: 1fr 1fr 0.8fr; gap: 10px; align-items: end;">
            <div>
                <label style="display: block; font-size: 10px; font-weight: bold; color: #475569; margin-bottom: 4px;">
                    Pilih Personil Penerima Uang (Peserta Perjadin):
                </label>
                <select name="employee_id" onchange="this.form.submit()" class="control-select">
                    <?php $__currentLoopData = $personilList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $idx => $emp): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($emp->id); ?>" <?php echo e(($pelaksana && $pelaksana->id == $emp->id) ? 'selected' : ''); ?>>
                            <?php echo e($idx + 1); ?>. <?php echo e($emp->name); ?><?php echo e($emp->gelar ? ', '.$emp->gelar : ''); ?> (NIP. <?php echo e($emp->nip ?? '-'); ?>)
                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>

            <div>
                <label style="display: block; font-size: 10px; font-weight: bold; color: #475569; margin-bottom: 4px;">
                    Pilih Pejabat Pembuat Komitmen (PPK):
                </label>
                <select name="ppk_id" onchange="this.form.submit()" class="control-select">
                    <?php $__currentLoopData = $ppkList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $itemPpk): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($itemPpk->id); ?>" <?php echo e(($ppk && ($ppk->id ?? '') == $itemPpk->id) ? 'selected' : ''); ?>>
                            <?php echo e($itemPpk->name); ?><?php echo e($itemPpk->gelar ? ', '.$itemPpk->gelar : ''); ?> (NIP. <?php echo e($itemPpk->nip ?? '-'); ?>)
                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>

            <div>
                <label style="display: block; font-size: 10px; font-weight: bold; color: #475569; margin-bottom: 4px;">
                    Tanggal Kuitansi:
                </label>
                <input type="text" name="tanggal_cetak" value="<?php echo e($tanggalCetak); ?>" onchange="this.form.submit()" class="control-select">
            </div>
        </form>
    </div>

    <!-- LEMBAR KUITANSI PEMBAYARAN LUNAS (A4 PORTRAIT) -->
    <div class="sheet">
        <!-- KOP SURAT -->
        <table class="kop-table">
            <tr>
                <td style="width: 75px; vertical-align: middle;">
                    <img src="<?php echo e(asset('images/logoperjadin.png')); ?>" alt="Logo Kemenkum" style="width: 65px; height: auto;">
                </td>
                <td style="text-align: center; vertical-align: middle;">
                    <div style="font-size: 11.5pt; font-weight: bold; letter-spacing: 0.3px;">
                        KEMENTERIAN HUKUM REPUBLIK INDONESIA
                    </div>
                    <div style="font-size: 11pt; font-weight: bold; margin-top: 2px;">
                        KANTOR WILAYAH SULAWESI TENGAH
                    </div>
                    <div style="font-size: 8.5pt; margin-top: 2px;">
                        Jalan Dewi Sartika Nomor 23 Palu 94114 &bull; Laman: http://sulteng.kemenkumham.go.id
                    </div>
                </td>
                <td style="width: 75px;"></td>
            </tr>
        </table>

        <!-- TAHUN ANGGARAN & BEBAN MAK -->
        <div class="meta-mak">
            Tahun Anggaran : <?php echo e(\Carbon\Carbon::parse($trip->tanggal_berangkat ?? now())->format('Y')); ?><br>
            Beban MAK : 524111 (Belanja Perjalanan Dinas Jabatan)
        </div>

        <!-- JUDUL DOKUMEN -->
        <div class="doc-title">
            KUITANSI PEMBAYARAN LUNAS
        </div>

        <!-- RINCIAN KUITANSI -->
        <table class="detail-table">
            <tr>
                <td style="width: 190px;">Sudah Terima Dari</td>
                <td style="width: 15px;">:</td>
                <td><strong>Kuasa Pengguna Anggaran / Pejabat Pembuat Komitmen Kanwil Kemenkum Sulteng</strong></td>
            </tr>
            <tr>
                <td>Uang Sebesar</td>
                <td>:</td>
                <td><strong style="font-size: 11pt;">Rp <?php echo e(number_format($nominal, 0, ',', '.')); ?></strong></td>
            </tr>
            <tr>
                <td style="vertical-align: middle;">Terbilang</td>
                <td style="vertical-align: middle;">:</td>
                <td>
                    <div class="terbilang-box">
                        <?php echo e($terbilangBersih); ?>

                    </div>
                </td>
            </tr>
            <tr>
                <td style="padding-top: 12px;">Untuk Pembayaran</td>
                <td style="padding-top: 12px;">:</td>
                <td style="padding-top: 12px; text-align: justify;">
                    Biaya pelaksanaan <?php echo e($trip->maksud_tujuan); ?> di <?php echo e($trip->tujuan_kota); ?> selama <?php echo e($trip->jumlah_hari); ?> hari berdasarkan Surat Tugas Nomor: <strong><?php echo e($trip->nomor_surat ?? $trip->nomor_nota_dinas); ?></strong> tanggal <?php echo e(\Carbon\Carbon::parse($trip->tanggal_berangkat ?? now())->isoFormat('D MMMM Y')); ?>.
                </td>
            </tr>
        </table>

        <!-- BLOK TANDA TANGAN 3 PEJABAT / PELAKSANA -->
        <table class="ttd-grid">
            <tr>
                <td style="width: 45%;">
                    Mengetahui / Menyetujui,<br>
                    Pejabat Pembuat Komitmen,<br><br><br><br><br>
                    <strong><u><?php echo e($ppk->name); ?><?php echo e(!empty($ppk->gelar) ? ', '.$ppk->gelar : ''); ?></u></strong><br>
                    NIP. <?php echo e($ppk->nip ?? '-'); ?>

                </td>
                <td style="width: 10%;"></td>
                <td style="width: 45%;">
                    Palu, <?php echo e($tanggalCetak); ?><br>
                    Yang Menerima Uang,<br><br><br><br><br>
                    <strong><u><?php echo e($pelaksana->name ?? '-'); ?><?php echo e(!empty($pelaksana->gelar) ? ', '.$pelaksana->gelar : ''); ?></u></strong><br>
                    NIP. <?php echo e($pelaksana->nip ?? '-'); ?>

                </td>
            </tr>
            <tr>
                <td colspan="3" style="padding-top: 28px;">
                    Lunas Dibayar :<br>
                    Bendahara Pengeluaran,<br><br><br><br><br>
                    <strong><u><?php echo e($bendahara->name); ?><?php echo e(!empty($bendahara->gelar) ? ', '.$bendahara->gelar : ''); ?></u></strong><br>
                    NIP. <?php echo e($bendahara->nip); ?>

                </td>
            </tr>
        </table>
    </div>

</body>
</html>
<?php /**PATH D:\webperjalanandinas\resources\views/templates/print_kuitansi.blade.php ENDPATH**/ ?>