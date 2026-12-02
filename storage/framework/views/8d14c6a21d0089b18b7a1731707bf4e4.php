<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SPD Lembar Belakang (Visum) - <?php echo e($employee->name ?? 'Pegawai'); ?></title>
    <style>
        @page {
            size: A4 portrait;
            margin: 12mm 15mm 10mm 15mm;
        }

        * {
            box-sizing: border-box;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 8.5pt;
            line-height: 1.25;
            color: #000;
            background: #fff;
            margin: 0;
            padding: 0;
        }

        .header-garuda {
            text-align: center;
            margin-bottom: 8px;
        }

        .header-garuda img {
            width: 52px;
            height: auto;
            display: block;
            margin: 0 auto 3px auto;
        }

        .header-garuda .kemenkeu-text {
            font-size: 8.5pt;
            font-weight: bold;
            line-height: 1.2;
            letter-spacing: 0.5px;
        }

        /* Tabel Matriks Visum Penuh */
        .visum-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 8pt;
        }

        .visum-table td {
            border: 1px solid #000;
            padding: 5px 6px;
            vertical-align: top;
            width: 50%;
        }

        .inner-field-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 8pt;
        }

        .inner-field-table td {
            border: none !important;
            padding: 1px 0;
            vertical-align: top;
        }

        .ttd-center {
            text-align: center;
            margin-top: 6px;
        }

        .ttd-space {
            height: 48px;
        }

        .box-perhatian {
            border: 1px solid #000;
            border-top: none;
            padding: 4px 6px;
            font-size: 7.2pt;
            line-height: 1.2;
            text-align: justify;
        }

        @media print {
            .no-print { display: none !important; }
            body { background: transparent; }
        }
    </style>
</head>
<body>

    <!-- Tombol Cetak Dokumen -->
    <div class="no-print" style="background: #f1f5f9; padding: 10px 14px; margin-bottom: 12px; border-radius: 8px; display: flex; justify-content: space-between; align-items: center; border: 1px solid #cbd5e1;">
        <span style="font-size: 11px;">
            <strong>Cetak Lembar Belakang SPD (Visum):</strong> <?php echo e($employee->name ?? '-'); ?> (NIP. <?php echo e($employee->nip ?? '-'); ?>)
        </span>
        <button onclick="window.print()" style="padding: 6px 16px; background: #0284c7; color: #fff; border: none; border-radius: 6px; cursor: pointer; font-weight: bold; font-size: 11px;">
            Cetak / Simpan PDF
        </button>
    </div>

    <!-- Kop Garuda Kementerian Keuangan -->
    <div class="header-garuda">
        <img src="<?php echo e(asset('images/garuda.png')); ?>"
             onerror="this.onerror=null; this.src='https://upload.wikimedia.org/wikipedia/commons/thumb/8/87/Coat_of_arms_of_Indonesia.svg/240px-Coat_of_arms_of_Indonesia.svg.png';"
             alt="Garuda Pancasila">
        <div class="kemenkeu-text">
            MENTERI KEUANGAN<br>
            REPUBLIK INDONESIA
        </div>
    </div>

    <!-- Tabel Matriks Visum 1 Lembar Penuh Sesuai Format Fisik -->
    <table class="visum-table">
        <!-- BARIS 1: Berangkat Perdana dari Tempat Kedudukan -->
        <tr>
            <td style="background-color: #fafafa;"></td>
            <td>
                <table class="inner-field-table">
                    <tr>
                        <td style="width: 48%;">Berangkat dari<br>(Tempat kedudukan)</td>
                        <td style="width: 4%;">:</td>
                        <td><?php echo e($trip->asal_kota ?? 'Palu'); ?></td>
                    </tr>
                    <tr>
                        <td>Ke</td>
                        <td>:</td>
                        <td><?php echo e($trip->tujuan_kota ?? 'Kabupaten Tujuan'); ?></td>
                    </tr>
                    <tr>
                        <td>Pada tanggal</td>
                        <td>:</td>
                        <td><?php echo e(\Carbon\Carbon::parse($trip->tanggal_berangkat ?? now())->isoFormat('D MMMM Y')); ?></td>
                    </tr>
                </table>

                <div class="ttd-center">
                    Kepala Kantor Wilayah
                    <div class="ttd-space"></div>
                    <strong><u><?php echo e($kakanwil->name ?? 'Hendrik Pagiling, S.H., M.H.'); ?></u></strong><br>
                    NIP. <?php echo e($kakanwil->nip ?? '197501011999031001'); ?>

                </div>
            </td>
        </tr>

        <!-- BARIS 2: Tiba di Tempat Tujuan & Berangkat Kembali -->
        <tr>
            <td>
                <table class="inner-field-table">
                    <tr>
                        <td style="width: 32%;">Tiba di</td>
                        <td style="width: 4%;">:</td>
                        <td><?php echo e($trip->tujuan_kota ?? '-'); ?></td>
                    </tr>
                    <tr>
                        <td>Pada Tanggal</td>
                        <td>:</td>
                        <td><?php echo e(\Carbon\Carbon::parse($trip->tanggal_berangkat ?? now())->isoFormat('D MMMM Y')); ?></td>
                    </tr>
                </table>
                <div class="ttd-center" style="margin-top: 4px;">
                    Kepala :
                    <div class="ttd-space"></div>
                    (......................................................)<br>
                    NIP.
                </div>
            </td>
            <td>
                <table class="inner-field-table">
                    <tr>
                        <td style="width: 35%;">Berangkat dari</td>
                        <td style="width: 4%;">:</td>
                        <td><?php echo e($trip->tujuan_kota ?? '-'); ?></td>
                    </tr>
                    <tr>
                        <td>Ke</td>
                        <td>:</td>
                        <td><?php echo e($trip->asal_kota ?? 'Palu'); ?></td>
                    </tr>
                    <tr>
                        <td>Pada tanggal</td>
                        <td>:</td>
                        <td><?php echo e(\Carbon\Carbon::parse($trip->tanggal_kembali ?? now())->isoFormat('D MMMM Y')); ?></td>
                    </tr>
                </table>
                <div class="ttd-center" style="margin-top: 4px;">
                    Kepala :
                    <div class="ttd-space"></div>
                    (......................................................)<br>
                    NIP.
                </div>
            </td>
        </tr>

        <!-- BARIS 3: Cadangan Transit / Tujuan Lanjutan -->
        <tr>
            <td>
                <table class="inner-field-table">
                    <tr>
                        <td style="width: 32%;">Tiba di</td>
                        <td style="width: 4%;">:</td>
                        <td></td>
                    </tr>
                    <tr>
                        <td>Pada Tanggal</td>
                        <td>:</td>
                        <td></td>
                    </tr>
                </table>
                <div class="ttd-center" style="margin-top: 15px;">
                    <div class="ttd-space" style="height: 38px;"></div>
                    (......................................................)<br>
                    NIP.
                </div>
            </td>
            <td>
                <table class="inner-field-table">
                    <tr>
                        <td style="width: 35%;">Berangkat dari</td>
                        <td style="width: 4%;">:</td>
                        <td></td>
                    </tr>
                    <tr>
                        <td>Ke</td>
                        <td>:</td>
                        <td></td>
                    </tr>
                    <tr>
                        <td>Pada tanggal</td>
                        <td>:</td>
                        <td></td>
                    </tr>
                </table>
                <div class="ttd-center" style="margin-top: 5px;">
                    <div class="ttd-space" style="height: 38px;"></div>
                    (......................................................)<br>
                    NIP.
                </div>
            </td>
        </tr>

        <!-- BARIS 4: Cadangan Transit Tambahan -->
        <tr>
            <td>
                <table class="inner-field-table">
                    <tr>
                        <td style="width: 32%;">Tiba di</td>
                        <td style="width: 4%;">:</td>
                        <td></td>
                    </tr>
                    <tr>
                        <td>Pada Tanggal</td>
                        <td>:</td>
                        <td></td>
                    </tr>
                </table>
                <div class="ttd-center" style="margin-top: 15px;">
                    <div class="ttd-space" style="height: 38px;"></div>
                    (......................................................)<br>
                    NIP.
                </div>
            </td>
            <td>
                <table class="inner-field-table">
                    <tr>
                        <td style="width: 35%;">Berangkat dari</td>
                        <td style="width: 4%;">:</td>
                        <td></td>
                    </tr>
                    <tr>
                        <td>Ke</td>
                        <td>:</td>
                        <td></td>
                    </tr>
                    <tr>
                        <td>Pada tanggal</td>
                        <td>:</td>
                        <td></td>
                    </tr>
                </table>
                <div class="ttd-center" style="margin-top: 5px;">
                    <div class="ttd-space" style="height: 38px;"></div>
                    (......................................................)<br>
                    NIP.
                </div>
            </td>
        </tr>

        <!-- BARIS 5: Tiba Kembali di Tempat Kedudukan & Verifikasi PPK -->
        <tr>
            <td>
                <table class="inner-field-table">
                    <tr>
                        <td style="width: 48%;">Tiba Kembali<br>(Tempat kedudukan)</td>
                        <td style="width: 4%;">:</td>
                        <td><?php echo e($trip->asal_kota ?? 'Palu'); ?></td>
                    </tr>
                    <tr>
                        <td>Pada Tanggal</td>
                        <td>:</td>
                        <td><?php echo e(\Carbon\Carbon::parse($trip->tanggal_kembali ?? now())->isoFormat('D MMMM Y')); ?></td>
                    </tr>
                </table>

                <div class="ttd-center" style="margin-top: 12px;">
                    Pejabat Pembuat Komitmen
                    <div class="ttd-space"></div>
                    <strong><u><?php echo e($ppk->name ?? 'Abraham Haryanto'); ?><?php echo e(isset($ppk->gelar) ? ', '.$ppk->gelar : ', S.H., M.H.'); ?></u></strong><br>
                    NIP. <?php echo e($ppk->nip ?? '198104052005011001'); ?>

                </div>
            </td>
            <td>
                <p style="margin: 0; font-size: 7.8pt; text-align: justify; line-height: 1.25;">
                    Telah diperiksa, dengan keterangan bahwa perjalanan tersebut diatas benar dilakukan atas perintahnya dan semata-mata untuk kepentingan jabatan dalam waktu yang sesingkat-singkatnya.
                </p>

                <div class="ttd-center" style="margin-top: 18px;">
                    Pejabat Pembuat Komitmen
                    <div class="ttd-space"></div>
                    <strong><u><?php echo e($ppk->name ?? 'Abraham Haryanto'); ?><?php echo e(isset($ppk->gelar) ? ', '.$ppk->gelar : ', S.H., M.H.'); ?></u></strong><br>
                    NIP. <?php echo e($ppk->nip ?? '198104052005011001'); ?>

                </div>
            </td>
        </tr>

        <!-- BARIS 6: Catatan Lain-Lain -->
        <tr>
            <td colspan="2" style="padding: 3px 6px;">
                <strong>CATATAN LAIN-LAIN :</strong>
            </td>
        </tr>
    </table>

    <!-- Kotak Klausul Perhatian -->
    <div class="box-perhatian">
        <strong>PERHATIAN :</strong><br>
        PPK yang menerbitkan SPD, Pegawai yang melakukan perjalanan dinas, para pejabat yang mengesahkan tanggal berangkat/tiba, serta bendahara pengeluaran bertanggung jawab berdasarkan peraturan-peraturan Keuangan Negara apabila negara menderita rugi akibat kesalahan, kelalaian dan kealpaannya.
    </div>

</body>
</html>
<?php /**PATH D:\webperjalanandinas\resources\views/templates/print_visum.blade.php ENDPATH**/ ?>