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
        .header-table {
            width: 100%;
            margin-bottom: 6px;
            border-collapse: collapse;
        }
        .header-left {
            font-size: 8pt;
            font-weight: bold;
            line-height: 1.25;
            vertical-align: bottom;
            text-align: center;
        }
        .header-center {
            text-align: center;
            vertical-align: top;
        }
        .header-center img {
            width: 52px;
            height: auto;
            display: block;
            margin: 0 auto 3px auto;
        }
        .header-right {
            font-size: 8pt;
            vertical-align: middle;
        }
        .main-title {
            text-align: center;
            font-weight: bold;
            font-size: 11pt;
            margin-top: 6px;
            margin-bottom: 10px;
            letter-spacing: 0.5px;
        }
        .spd-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 8.8pt;
        }
        .spd-table th, .spd-table td {
            border: 1px solid #000;
            padding: 4px 6px;
            vertical-align: top;
        }
        .col-no { width: 28px; text-align: center; }
        .col-label { width: 230px; }
        .col-val { }

        /* Tabel Khusus Sub-Kolom Poin 8 (Pengikut) */
        .pengikut-wrapper {
            padding: 0 !important;
        }
        .pengikut-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 8.5pt;
        }
        .pengikut-table td {
            border: none;
            border-right: 1px solid #000;
            padding: 4px 6px;
            vertical-align: top;
        }
        .pengikut-table td:last-child {
            border-right: none;
        }
        .list-pengikut {
            margin: 4px 0 0 0;
            padding-left: 16px;
            line-height: 1.45;
        }

        .ttd-table {
            width: 100%;
            margin-top: 14px;
            font-size: 8.8pt;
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

    <!-- Header Garuda, Kanwil & Nomor Lembar -->
    <table class="header-table">
        <tr>
            <td style="width: 36%;" class="header-left">
                KEMENTERIAN HUKUM R.I.<br>
                KANTOR WILAYAH SULAWESI TENGAH<br>
                <span style="font-size: 6.8pt; font-weight: normal;">
                    Alamat Jln. Dewi Sartika No. 23 Palu Selatan<br>
                    No. Telp. / Faximili (0451) 482353 / 481205 Kode Pos 94114
                </span>
            </td>
            <td style="width: 28%;" class="header-center">
                <img src="<?php echo e(asset('images/garuda.png')); ?>"
                     onerror="this.onerror=null; this.src='https://upload.wikimedia.org/wikipedia/commons/thumb/8/87/Coat_of_arms_of_Indonesia.svg/240px-Coat_of_arms_of_Indonesia.svg.png';"
                     alt="Garuda Pancasila">
                <div style="font-weight: bold; font-size: 8.5pt; line-height: 1.2;">
                    MENTERI KEUANGAN<br>
                    REPUBLIK INDONESIA
                </div>
            </td>
            <td style="width: 36%;" class="header-right">
                <table style="width: 100%; font-size: 8pt; text-align: left; border-collapse: collapse;">
                    <tr>
                        <td style="width: 32%; padding: 1px 0;">Lembar ke</td>
                        <td style="width: 4%; padding: 1px 0;">:</td>
                        <td style="padding: 1px 0;">........................................</td>
                    </tr>
                    <tr>
                        <td style="padding: 1px 0;">Kode No.</td>
                        <td style="padding: 1px 0;">:</td>
                        <td style="padding: 1px 0;">........................................</td>
                    </tr>
                    <tr>
                        <td style="padding: 1px 0;">Nomor</td>
                        <td style="padding: 1px 0;">:</td>
                        <td style="padding: 1px 0;"><strong><?php echo e($trip->nomor_surat); ?></strong></td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    <div class="main-title">SURAT PERJALANAN DINAS</div>

    <!-- Tabel 10 Butir SPD Baku -->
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
                <strong><?php echo e($employee->name ?? 'Pegawai'); ?><?php echo e(!empty($employee->gelar) ? ', '.$employee->gelar : ''); ?></strong> / NIP. <?php echo e($employee->nip ?? '-'); ?>

            </td>
        </tr>
        <tr>
            <td class="col-no" rowspan="3">3.</td>
            <td class="col-label">a. Pangkat dan Golongan menurut GPNS</td>
            <td class="col-val">a. <?php echo e($employee->pangkat ?? 'Penata'); ?> ( <?php echo e($employee->golongan ?? '-'); ?> )</td>
        </tr>
        <tr>
            <td class="col-label">b. J a b a t a n</td>
            <td class="col-val">b. <?php echo e($employee->jabatan ?? '-'); ?></td>
        </tr>
        <tr>
            <td class="col-label">c. Tingkat Biaya Perjalanan Dinas</td>
            <td class="col-val">c. C</td>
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
            <td class="col-no" rowspan="2">6.</td>
            <td class="col-label">a. Tempat Berangkat</td>
            <td class="col-val">a. <?php echo e($trip->asal_kota); ?></td>
        </tr>
        <tr>
            <td class="col-label">b. Tempat Tujuan</td>
            <td class="col-val">b. <?php echo e($trip->tujuan_kota); ?></td>
        </tr>
        <tr>
            <td class="col-no" rowspan="3">7.</td>
            <td class="col-label">a. Lama Perjalanan Dinas</td>
            <td class="col-val">a. <?php echo e($trip->jumlah_hari); ?> Hari</td>
        </tr>
        <tr>
            <td class="col-label">b. Tanggal Berangkat</td>
            <td class="col-val">b. <?php echo e(\Carbon\Carbon::parse($trip->tanggal_berangkat)->isoFormat('DD MMMM Y')); ?></td>
        </tr>
        <tr>
            <td class="col-label">c. Tanggal Harus Kembali / Tiba di Tempat Baru</td>
            <td class="col-val">c. <?php echo e(\Carbon\Carbon::parse($trip->tanggal_kembali)->isoFormat('DD MMMM Y')); ?></td>
        </tr>

        <!-- POIN 8: PENGIKUT SESUAI LAMPIRAN FISIK (1-5, TANGGAL LAHIR, KETERANGAN) -->
        <tr>
            <td class="col-no">8.</td>
            <td colspan="2" class="pengikut-wrapper">
                <table class="pengikut-table">
                    <tr>
                        <td style="width: 230px;">
                            Pengikut &nbsp;&nbsp; : &nbsp;&nbsp; N a m a
                            <ol class="list-pengikut">
                                <li></li>
                                <li></li>
                                <li></li>
                                <li></li>
                                <li></li>
                            </ol>
                        </td>
                        <td style="width: 34%; text-align: center;">
                            Tanggal Lahir
                        </td>
                        <td style="text-align: center;">
                            Keterangan
                        </td>
                    </tr>
                </table>
            </td>
        </tr>

        <tr>
            <td class="col-no">9.</td>
            <td class="col-label">
                Pembebanan Anggaran :<br>
                a. Instansi<br>
                b. Mata Anggaran
            </td>
            <td class="col-val">
                <br>
                a. Kantor Wilayah Kementerian Hukum Sulawesi Tengah<br>
                b. <?php echo e($trip->sumber_anggaran); ?>

            </td>
        </tr>
        <tr>
            <td class="col-no">10.</td>
            <td class="col-label">Keterangan Lain - Lain</td>
            <td class="col-val"></td>
        </tr>
    </table>

    <!-- Tanda Tangan PPK -->
    <table class="ttd-table">
        <tr>
            <td style="width: 52%;"></td>
            <td style="width: 48%;">
                <table style="width: 100%; border-collapse: collapse;">
                    <tr>
                        <td style="width: 38%;">Dikeluarkan di</td>
                        <td style="width: 5%;">:</td>
                        <td><?php echo e($trip->asal_kota); ?></td>
                    </tr>
                    <tr>
                        <td>Pada Tanggal</td>
                        <td>:</td>
                        <td><?php echo e(strtoupper(\Carbon\Carbon::parse($trip->tanggal_berangkat)->isoFormat('D MMMM Y'))); ?></td>
                    </tr>
                </table>
                <div style="margin-top: 8px; text-align: center;">
                    PEJABAT PEMBUAT KOMITMEN
                    <div style="height: 55px;"></div>
                    <strong><u><?php echo e($ppk->name ?? 'Abraham Haryanto'); ?><?php echo e(isset($ppk->gelar) ? ', '.$ppk->gelar : ', S.H., M.H.'); ?></u></strong><br>
                    <span>NIP. <?php echo e($ppk->nip ?? '198104052005011001'); ?></span>
                </div>
            </td>
        </tr>
    </table>

</body>
</html>
<?php /**PATH D:\webperjalanandinas\resources\views/templates/print_spd_depan.blade.php ENDPATH**/ ?>