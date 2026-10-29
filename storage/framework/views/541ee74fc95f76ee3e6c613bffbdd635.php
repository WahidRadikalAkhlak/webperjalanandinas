<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SPD Lembar 1 - <?php echo e($employee->name ?? 'Pegawai'); ?></title>
    <style>
        @page {
            size: A4 portrait;
            margin: 10mm 15mm;
        }
        * { box-sizing: border-box; }
        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 9.5pt;
            line-height: 1.3;
            color: #000;
            background: #fff;
            margin: 0;
            padding: 0;
        }
        .header-table {
            width: 100%;
            margin-bottom: 8px;
            border-bottom: 2px solid #000;
            padding-bottom: 6px;
        }
        .header-left {
            font-size: 8pt;
            font-weight: bold;
            line-height: 1.2;
        }
        .header-center {
            text-align: center;
        }
        .header-right {
            font-size: 8pt;
            text-align: right;
            vertical-align: top;
        }
        .main-title {
            text-align: center;
            font-weight: bold;
            font-size: 11pt;
            text-decoration: underline;
            margin-top: 6px;
            margin-bottom: 12px;
        }
        .spd-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 9pt;
        }
        .spd-table th, .spd-table td {
            border: 1px solid #000;
            padding: 4px 6px;
            vertical-align: top;
        }
        .col-no { width: 30px; text-align: center; }
        .col-label { width: 230px; }
        .col-val { }
        .ttd-table {
            width: 100%;
            margin-top: 15px;
            font-size: 9pt;
            page-break-inside: avoid;
        }
        @media print {
            .no-print { display: none !important; }
        }
    </style>
</head>
<body>

    <div class="no-print" style="background: #f1f5f9; padding: 10px; margin-bottom: 12px; border-radius: 6px; display: flex; justify-content: space-between; align-items: center;">
        <span style="font-size: 11px;"><strong>Cetak Lembar SPD Depan:</strong> <?php echo e($employee->name ?? '-'); ?></span>
        <button onclick="window.print()" style="padding: 6px 14px; background: #0284c7; color: #fff; border: none; border-radius: 6px; cursor: pointer; font-weight: bold; font-size: 11px;">
            Cetak Dokumen SPD (Print / PDF)
        </button>
    </div>

    <!-- Header Kanwil & Kementerian Keuangan -->
    <table class="header-table">
        <tr>
            <td style="width: 35%;" class="header-left">
                KEMENTERIAN HUKUM R.I.<br>
                KANTOR WILAYAH SULAWESI TENGAH<br>
                <span style="font-size: 7pt; font-weight: normal;">Jalan Dewi Sartika No. 23 Palu Selatan</span>
            </td>
            <td style="width: 30%;" class="header-center">
                <div style="font-weight: bold; font-size: 9pt;">MENTERI KEUANGAN<br>REPUBLIK INDONESIA</div>
            </td>
            <td style="width: 35%;" class="header-right">
                <table style="width: 100%; font-size: 8pt; text-align: left;">
                    <tr>
                        <td style="width: 45%;">Lembar ke</td>
                        <td style="width: 5%;">:</td>
                        <td>..............</td>
                    </tr>
                    <tr>
                        <td>Kode No.</td>
                        <td>:</td>
                        <td>..............</td>
                    </tr>
                    <tr>
                        <td>Nomor</td>
                        <td>:</td>
                        <td><strong><?php echo e($trip->nomor_surat); ?></strong></td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    <div class="main-title">SURAT PERJALANAN DINAS</div>

    <!-- Tabel 10 Butir SPD Baku PMK No. 119/2023 -->
    <table class="spd-table">
        <tr>
            <td class="col-no">1.</td>
            <td class="col-label">Pejabat Pembuat Komitmen</td>
            <td class="col-val">
                <strong><?php echo e($ppk->name ?? 'Abraham Haryanto'); ?><?php echo e(isset($ppk->gelar) ? ', '.$ppk->gelar : ', S.H., M.H.'); ?></strong>
            </td>
        </tr>
        <tr>
            <td class="col-no">2.</td>
            <td class="col-label">Nama / NIP Pegawai yang melaksanakan perjalanan dinas</td>
            <td class="col-val">
                <strong><?php echo e($employee->name ?? 'Pegawai'); ?><?php echo e(!empty($employee->gelar) ? ', '.$employee->gelar : ''); ?></strong><br>
                <span>NIP. <?php echo e($employee->nip ?? '-'); ?></span>
            </td>
        </tr>
        <tr>
            <td class="col-no">3.</td>
            <td class="col-label">
                a. Pangkat dan Golongan menurut GPNS<br>
                b. Jabatan<br>
                c. Tingkat Biaya Perjalanan Dinas
            </td>
            <td class="col-val">
                a. <?php echo e($employee->pangkat ?? 'Penata'); ?> (<?php echo e($employee->golongan ?? '-'); ?>)<br>
                b. <?php echo e($employee->jabatan ?? '-'); ?><br>
                c. C
            </td>
        </tr>
        <tr>
            <td class="col-no">4.</td>
            <td class="col-label">Maksud Perjalanan Dinas</td>
            <td class="col-val"><?php echo e($trip->maksud_tujuan); ?></td>
        </tr>
        <tr>
            <td class="col-no">5.</td>
            <td class="col-label">Alat Angkut yang Dipergunakan</td>
            <td class="col-val"><?php echo e($trip->moda_transportasi); ?></td>
        </tr>
        <tr>
            <td class="col-no">6.</td>
            <td class="col-label">
                a. Tempat Berangkat<br>
                b. Tempat Tujuan
            </td>
            <td class="col-val">
                a. <?php echo e($trip->asal_kota); ?><br>
                b. <?php echo e($trip->tujuan_kota); ?>

            </td>
        </tr>
        <tr>
            <td class="col-no">7.</td>
            <td class="col-label">
                a. Lama Perjalanan Dinas<br>
                b. Tanggal Berangkat<br>
                c. Tanggal Harus Kembali / Tiba di Tempat Baru
            </td>
            <td class="col-val">
                a. <?php echo e($trip->jumlah_hari); ?> Hari<br>
                b. <?php echo e($trip->tanggal_berangkat); ?><br>
                c. <?php echo e($trip->tanggal_kembali); ?>

            </td>
        </tr>
        <tr>
            <td class="col-no">8.</td>
            <td class="col-label">Pengikut : Nama</td>
            <td class="col-val">-</td>
        </tr>
        <tr>
            <td class="col-no">9.</td>
            <td class="col-label">
                Pembebanan Anggaran :<br>
                a. Instansi<br>
                b. Mata Anggaran
            </td>
            <td class="col-val">
                a. Kantor Wilayah Kementerian Hukum Sulawesi Tengah<br>
                b. <?php echo e($trip->sumber_anggaran); ?>

            </td>
        </tr>
        <tr>
            <td class="col-no">10.</td>
            <td class="col-label">Keterangan Lain - Lain</td>
            <td class="col-val">-</td>
        </tr>
    </table>

    <!-- Tanda Tangan PPK -->
    <table class="ttd-table">
        <tr>
            <td style="width: 55%;"></td>
            <td style="width: 45%;">
                <table style="width: 100%;">
                    <tr>
                        <td style="width: 40%;">Dikeluarkan di</td>
                        <td style="width: 5%;">:</td>
                        <td><?php echo e($trip->asal_kota); ?></td>
                    </tr>
                    <tr>
                        <td>Pada Tanggal</td>
                        <td>:</td>
                        <td><?php echo e($trip->tanggal_berangkat); ?></td>
                    </tr>
                </table>
                <div style="margin-top: 10px; font-weight: bold; text-align: center;">
                    PEJABAT PEMBUAT KOMITMEN
                    <div style="height: 55px;"></div>
                    <u><?php echo e($ppk->name ?? 'Abraham Haryanto'); ?><?php echo e(isset($ppk->gelar) ? ', '.$ppk->gelar : ', S.H., M.H.'); ?></u><br>
                    <span style="font-weight: normal;">NIP. <?php echo e($ppk->nip ?? '198104052005011001'); ?></span>
                </div>
            </td>
        </tr>
    </table>

</body>
</html>
<?php /**PATH D:\webperjalanandinas\resources\views/templates/print_spd_depan.blade.php ENDPATH**/ ?>