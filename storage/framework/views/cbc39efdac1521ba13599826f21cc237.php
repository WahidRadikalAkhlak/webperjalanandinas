<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Surat Permintaan Pembayaran (SPP) - <?php echo e($trip->nomor_surat ?? 'Perjadin'); ?></title>
    <style>
        @page {
            size: A4 portrait;
            margin: 0;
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
            background-color: #f1f5f9;
            margin: 0;
            padding: 20px 0;
        }

        .page-sheet {
            background: #fff;
            width: 210mm;
            min-height: 297mm;
            margin: 0 auto 20px auto;
            padding: 15mm 15mm 15mm 15mm;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            position: relative;
        }

        @media print {
            body {
                background: transparent;
                padding: 0;
            }
            .page-sheet {
                margin: 0;
                box-shadow: none;
                page-break-after: always;
                min-height: 297mm;
                height: 297mm;
            }
            .no-print {
                display: none !important;
            }
        }

        .spp-box {
            width: 100%;
            border-collapse: collapse;
            border: 1.2px solid #000;
        }

        .spp-box td, .spp-box th {
            border: 1px solid #000;
            padding: 5px 7px;
            vertical-align: top;
        }

        .header-title {
            text-align: center;
            font-weight: bold;
            font-size: 9.5pt;
            line-height: 1.35;
        }

        .sub-table {
            width: 100%;
            border-collapse: collapse;
        }

        .sub-table td {
            border: none !important;
            padding: 1.5px 2px;
            vertical-align: top;
            font-size: 8.5pt;
        }

        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .font-bold { font-weight: bold; }

        .terbilang-row {
            text-align: center;
            font-weight: bold;
            font-size: 9pt;
            padding: 6px !important;
            letter-spacing: 0.3px;
        }

        .control-panel {
            max-width: 210mm;
            margin: 0 auto 15px auto;
            background: #fff;
            padding: 16px 20px;
            border-radius: 12px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            font-size: 12px;
        }

        .control-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 10px;
            margin-top: 10px;
        }

        .control-input {
            width: 100%;
            padding: 6px 8px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            font-size: 11px;
        }
    </style>
</head>
<body>

    <?php
        $nomorSpp       = request('nomor_spp', '00028T');
        $tanggalSpp     = request('tanggal_spp', \Carbon\Carbon::parse($trip->tanggal_berangkat ?? now())->format('d-M-Y'));
        $tanggalPanjang = request('tanggal_panjang', \Carbon\Carbon::parse($trip->tanggal_berangkat ?? now())->isoFormat('D MMMM Y'));
        $nomorDipa      = request('nomor_dipa', 'DIPA-135.04.2.692068/' . date('Y'));
        $tanggalDipa    = request('tanggal_dipa', '01-Dec-' . (date('Y') - 1));
        $kodeCoa        = request('kode_coa', '692068.051.524111.13504BF.7110BAH.D000000001.00000.2.1851.2.000000.000000');
        $kodeSupplier   = request('kode_supplier', '1228260');
        $npwpSatker     = request('npwp_satker', '1091031211247016');

        $inputBank      = request('bank', []);
        $inputRekening  = request('rekening', []);
        $inputNpwp      = request('npwp', []);

        $jumlahOrang    = $totalPersonil > 0 ? $totalPersonil : 1;
        $angkaKata      = ['', 'Satu', 'Dua', 'Tiga', 'Empat', 'Lima', 'Enam', 'Tujuh', 'Delapan', 'Sembilan', 'Sepuluh'];
        $terbilangOrg   = $angkaKata[$jumlahOrang] ?? (string)$jumlahOrang;

        $angkaTotal = abs((float)$grandTotalTrip);
        if (!function_exists('terbilangSpp')) {
            function terbilangSpp($angka) {
                $angka = abs((float)$angka);
                $baca = ["", "Satu", "Dua", "Tiga", "Empat", "Lima", "Enam", "Tujuh", "Delapan", "Sembilan", "Sepuluh", "Sebelas"];
                $res = "";
                if ($angka < 12) $res = " " . $baca[(int)$angka];
                elseif ($angka < 20) $res = terbilangSpp($angka - 10) . " Belas";
                elseif ($angka < 100) $res = terbilangSpp((int)($angka / 10)) . " Puluh" . terbilangSpp($angka % 10);
                elseif ($angka < 200) $res = " Seratus" . terbilangSpp($angka - 100);
                elseif ($angka < 1000) $res = terbilangSpp((int)($angka / 100)) . " Ratus" . terbilangSpp($angka % 100);
                elseif ($angka < 2000) $res = " Seribu" . terbilangSpp($angka - 1000);
                elseif ($angka < 1000000) $res = terbilangSpp((int)($angka / 1000)) . " Ribu" . terbilangSpp($angka % 1000);
                elseif ($angka < 1000000000) $res = terbilangSpp((int)($angka / 1000000)) . " Juta" . terbilangSpp($angka % 1000000);
                elseif ($angka < 1000000000000) $res = terbilangSpp((int)($angka / 1000000000)) . " Miliar" . terbilangSpp(fmod($angka, 1000000000));
                return trim(str_replace('  ', ' ', $res));
            }
        }
        $terbilangGrandTotal = strtoupper(terbilangSpp($angkaTotal) . ' RUPIAH');
    ?>

    <!-- PANEL PENGATURAN DATA SPP (TIDAK IKUT TERCETAK) -->
    <div class="no-print control-panel">
        <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #e2e8f0; padding-bottom: 10px;">
            <div>
                <strong style="font-size: 14px; color: #0f172a;">Pengaturan & Pratinjau Cetak SPP (2 Halaman A4)</strong>
                <p style="margin: 2px 0 0 0; font-size: 11px; color: #64748b;">Sesuaikan Nomor SPP, Kode COA/MAK, serta Rekening & NPWP pelaksana sebelum mencetak.</p>
            </div>
            <div style="display: flex; gap: 8px;">
                <button type="submit" form="formUpdateSpp" style="padding: 8px 16px; background: #0f172a; color: #fff; border: none; border-radius: 8px; cursor: pointer; font-weight: bold; font-size: 12px;">
                    Terapkan Perubahan
                </button>
                <button type="button" onclick="window.print()" style="padding: 8px 18px; background: #0284c7; color: #fff; border: none; border-radius: 8px; cursor: pointer; font-weight: bold; font-size: 12px;">
                    Cetak / Simpan PDF
                </button>
            </div>
        </div>

        <form id="formUpdateSpp" method="GET" action="<?php echo e(url()->current()); ?>">
            <div class="control-grid">
                <div>
                    <label style="font-weight: bold; font-size: 10px; color: #475569;">Nomor SPP:</label>
                    <input type="text" name="nomor_spp" value="<?php echo e($nomorSpp); ?>" class="control-input">
                </div>
                <div>
                    <label style="font-weight: bold; font-size: 10px; color: #475569;">Tanggal SPP (Header):</label>
                    <input type="text" name="tanggal_spp" value="<?php echo e($tanggalSpp); ?>" class="control-input">
                </div>
                <div>
                    <label style="font-weight: bold; font-size: 10px; color: #475569;">Tanggal Tanda Tangan:</label>
                    <input type="text" name="tanggal_panjang" value="<?php echo e($tanggalPanjang); ?>" class="control-input">
                </div>
                <div>
                    <label style="font-weight: bold; font-size: 10px; color: #475569;">Nomor DIPA:</label>
                    <input type="text" name="nomor_dipa" value="<?php echo e($nomorDipa); ?>" class="control-input">
                </div>
                <div style="grid-column: span 2;">
                    <label style="font-weight: bold; font-size: 10px; color: #475569;">Kode COA / MAK Pengeluaran:</label>
                    <input type="text" name="kode_coa" value="<?php echo e($kodeCoa); ?>" class="control-input">
                </div>
            </div>

            <?php if($personilList->isNotEmpty()): ?>
            <div style="margin-top: 12px; border-top: 1px dashed #cbd5e1; padding-top: 10px;">
                <strong style="font-size: 11px; color: #334155; display: block; margin-bottom: 6px;">Data Rekening & NPWP Pelaksana (Untuk Lampiran Halaman 2):</strong>
                <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 8px;">
                    <?php $__currentLoopData = $personilList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $idx => $emp): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div style="background: #f8fafc; padding: 8px; border: 1px solid #e2e8f0; border-radius: 8px;">
                        <div style="font-weight: bold; font-size: 11px; margin-bottom: 4px;"><?php echo e($idx + 1); ?>. <?php echo e($emp->name); ?><?php echo e($emp->gelar ? ', '.$emp->gelar : ''); ?></div>
                        <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 4px;">
                            <input type="text" name="bank[<?php echo e($emp->id); ?>]" value="<?php echo e($inputBank[$emp->id] ?? ($emp->bank ?? 'BANK SYARIAH INDONESIA')); ?>" placeholder="Nama Bank" class="control-input">
                            <input type="text" name="rekening[<?php echo e($emp->id); ?>]" value="<?php echo e($inputRekening[$emp->id] ?? ($emp->no_rekening ?? '')); ?>" placeholder="No. Rekening" class="control-input">
                            <input type="text" name="npwp[<?php echo e($emp->id); ?>]" value="<?php echo e($inputNpwp[$emp->id] ?? ($emp->npwp ?? '')); ?>" placeholder="NPWP" class="control-input">
                        </div>
                    </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
            <?php endif; ?>
        </form>
    </div>

    <!-- =================================================================
         HALAMAN 1 : SURAT PERMINTAAN PEMBAYARAN (SPP)
         ================================================================= -->
    <div class="page-sheet">
        <table class="spp-box">
            <!-- HEADER KOP SPP -->
            <tr>
                <td colspan="2" style="padding: 8px 10px;">
                    <div class="header-title">
                        KEMENTERIAN HUKUM<br>
                        KANTOR WILAYAH KEMENTERIAN HUKUM SULAWESI TENGAH<br>
                        SURAT PERMINTAAN PEMBAYARAN
                    </div>
                    <table style="width: 100%; border-collapse: collapse; margin-top: 6px; font-size: 8.5pt;">
                        <tr>
                            <td style="border: none; padding: 0; width: 35%;">Nomor &nbsp; <strong><?php echo e($nomorSpp); ?></strong></td>
                            <td style="border: none; padding: 0; width: 35%; text-align: center;">Tanggal &nbsp; <?php echo e($tanggalSpp); ?></td>
                            <td style="border: none; padding: 0; width: 30%; text-align: right;">Halaman &nbsp; 1 &nbsp;&nbsp;&nbsp; dari &nbsp;&nbsp;&nbsp; 2</td>
                        </tr>
                    </table>
                </td>
            </tr>

            <!-- KUASA BENDAHARA UMUM & JUMLAH TAGIHAN -->
            <tr>
                <td colspan="2" style="padding: 6px 10px;">
                    <table class="sub-table">
                        <tr>
                            <td style="width: 230px;">Kuasa Bendahara Umum</td>
                            <td>KPPN Palu (051)</td>
                        </tr>
                        <tr>
                            <td>Agar melakukan pembayaran tagihan sejumlah</td>
                            <td><strong>Rp <?php echo e(number_format($grandTotalTrip, 2, ',', '.')); ?></strong></td>
                        </tr>
                    </table>
                </td>
            </tr>

            <!-- TERBILANG -->
            <tr>
                <td colspan="2" class="terbilang-row">
                    **** <?php echo e($terbilangGrandTotal); ?> ****
                </td>
            </tr>

            <!-- DASAR PEMBAYARAN & JENIS TAGIHAN -->
            <tr>
                <td style="width: 55%; padding: 6px 10px;">
                    <table class="sub-table">
                        <tr>
                            <td style="width: 110px;">Tahun Anggaran</td>
                            <td>: <?php echo e(\Carbon\Carbon::parse($trip->tanggal_berangkat ?? now())->format('Y')); ?></td>
                        </tr>
                        <tr>
                            <td colspan="2">Dasar Pembayaran</td>
                        </tr>
                        <tr>
                            <td>DIPA</td>
                            <td></td>
                        </tr>
                        <tr>
                            <td>Nomor</td>
                            <td>: <?php echo e($nomorDipa); ?></td>
                        </tr>
                        <tr>
                            <td>Tanggal</td>
                            <td>: <?php echo e($tanggalDipa); ?></td>
                        </tr>
                        <tr>
                            <td colspan="2" style="padding-top: 2px;">
                                UU 17/2025 TENTANG APBN TAHUN ANGGARAN <?php echo e(\Carbon\Carbon::parse($trip->tanggal_berangkat ?? now())->format('Y')); ?>

                            </td>
                        </tr>
                    </table>
                </td>
                <td style="width: 45%; padding: 6px 10px;">
                    <table class="sub-table">
                        <tr>
                            <td style="width: 95px;">Jenis Tagihan</td>
                            <td>: LS-BANYAK PENERIMA</td>
                        </tr>
                        <tr>
                            <td>Jatuh Tempo</td>
                            <td>: 5 Hari</td>
                        </tr>
                        <tr>
                            <td>Cara Bayar</td>
                            <td>: SP2D</td>
                        </tr>
                    </table>
                </td>
            </tr>

            <!-- TABEL PENGELUARAN & POTONGAN -->
            <tr>
                <th style="width: 72%; text-align: center; font-size: 8.5pt;">PENGELUARAN</th>
                <th style="width: 28%; text-align: center; font-size: 8.5pt;">JUMLAH UANG</th>
            </tr>
            <tr>
                <td style="font-size: 8pt; font-family: monospace;"><?php echo e($kodeCoa); ?></td>
                <td class="text-right font-bold"><?php echo e(number_format($grandTotalTrip, 2, ',', '.')); ?></td>
            </tr>
            <tr>
                <td class="text-right font-bold">Jumlah Pengeluaran</td>
                <td class="text-right font-bold"><?php echo e(number_format($grandTotalTrip, 2, ',', '.')); ?></td>
            </tr>
            <tr>
                <th style="text-align: center; font-size: 8.5pt;">POTONGAN</th>
                <th style="text-align: center; font-size: 8.5pt;">JUMLAH UANG</th>
            </tr>
            <tr>
                <td>&nbsp;</td>
                <td class="text-right">0,00</td>
            </tr>
            <tr>
                <td class="text-right font-bold">Jumlah Potongan</td>
                <td class="text-right font-bold">0,00</td>
            </tr>
            <tr>
                <td class="text-center font-bold">TOTAL PEMBAYARAN</td>
                <td class="text-right font-bold"><?php echo e(number_format($grandTotalTrip, 2, ',', '.')); ?></td>
            </tr>

            <!-- SPASI KOSONG TENGAH SESUAI BLANKO SAKTI -->
            <tr>
                <td colspan="2" style="height: 120px;">&nbsp;</td>
            </tr>

            <!-- BLOK KEPADA / SUPPLIER / URAIAN -->
            <tr>
                <td colspan="2" style="padding: 6px 10px;">
                    <table style="width: 100%; border-collapse: collapse;">
                        <tr>
                            <td style="border: none; padding: 0; width: 48%; vertical-align: top;">
                                <table class="sub-table">
                                    <tr>
                                        <td colspan="2">Kepada:</td>
                                    </tr>
                                    <tr>
                                        <td style="width: 90px;">Nomor</td>
                                        <td>: <?php echo e($kodeSupplier); ?></td>
                                    </tr>
                                    <tr>
                                        <td>Nama Supplier</td>
                                        <td>: KANTOR WILAYAH KEMENTERIAN HUKUM<br>&nbsp; SULAWESI TENGAH</td>
                                    </tr>
                                    <tr>
                                        <td>NPWP1</td>
                                        <td>: <?php echo e($npwpSatker); ?></td>
                                    </tr>
                                    <tr>
                                        <td>NPWP2</td>
                                        <td>:</td>
                                    </tr>
                                    <tr>
                                        <td>NOP</td>
                                        <td>:</td>
                                    </tr>
                                    <tr>
                                        <td>ALAMAT</td>
                                        <td>: Jalan Dewi Sartika No. 23</td>
                                    </tr>
                                </table>
                            </td>
                            <td style="border: none; padding: 0; width: 52%; vertical-align: top;">
                                <table class="sub-table">
                                    <tr>
                                        <td colspan="2">&nbsp;</td>
                                    </tr>
                                    <tr>
                                        <td style="width: 85px;">Bank / Pos</td>
                                        <td>: Terlampir</td>
                                    </tr>
                                    <tr>
                                        <td>Rekening</td>
                                        <td>: Terlampir</td>
                                    </tr>
                                    <tr>
                                        <td>Nama Pemilik</td>
                                        <td>: Terlampir</td>
                                    </tr>
                                    <tr>
                                        <td>Uraian</td>
                                        <td style="text-align: justify;">
                                            : Pembayaran Belanja Barang berupa Perjalanan Dinas untuk <?php echo e($terbilangOrg); ?> Orang sesuai dengan Surat Tugas No. <?php echo e($trip->nomor_surat ?? '-'); ?> Tanggal <?php echo e(\Carbon\Carbon::parse($trip->tanggal_berangkat ?? now())->isoFormat('D MMMM Y')); ?>

                                        </td>
                                    </tr>
                                </table>
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>

            <!-- BLOK PERNYATAAN & TANDA TANGAN ELEKTRONIK PPK -->
            <tr>
                <td colspan="2" style="padding: 8px 10px;">
                    <table style="width: 100%; border-collapse: collapse;">
                        <tr>
                            <td style="border: none; padding: 0; width: 58%; vertical-align: top; font-size: 8pt; line-height: 1.3; text-align: justify; padding-right: 15px;">
                                Semua bukti-bukti pengeluaran yang disahkan Pejabat Pembuat Komitmen telah diuji dan dinyatakan memenuhi persyaratan untuk dilakukan pembayaran atas beban APBN, selanjutnya bukti-bukti pengeluaran dimaksud disimpan dan ditatausahakan oleh Pejabat Pembuat Komitmen<br>
                                Kebenaran perhitungan dan isi yang tertuang dalam SPP ini menjadi tanggung jawab Pejabat Pembuat Komitmen<br><br>
                                <span style="color: #333;">Dokumen ini telah ditandatangani menggunakan sertifikat elektronik yang diterbitkan oleh Balai Sertifikasi Elektronik (BSrE), BSSN.</span>
                            </td>
                            <td style="border: none; padding: 0; width: 42%; vertical-align: top; text-align: left; padding-left: 20px; font-size: 8.5pt;">
                                KOTA PALU, <?php echo e($tanggalPanjang); ?><br>
                                a.n Kuasa Pengguna Anggaran<br>
                                Pejabat Pembuat Komitmen<br>
                                <div style="margin: 6px 0 6px 15px;">
                                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=75x75&data=<?php echo e(urlencode(url('/templates/print-spp/'.$trip->id))); ?>" alt="QR TTE PPK" style="width: 68px; height: 68px;">
                                </div>
                                <strong><?php echo e(strtoupper($ppk->name ?? 'ABRAHAM HARYANTO')); ?><?php echo e(!empty($ppk->gelar) ? ', ' . $ppk->gelar : ''); ?></strong><br>
                                NIP. <?php echo e($ppk->nip ?? '198104052005011001'); ?>

                            </td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>
    </div>

    <!-- =================================================================
         HALAMAN 2 : LAMPIRAN SURAT PERMINTAAN PEMBAYARAN
         ================================================================= -->
    <div class="page-sheet" style="page-break-after: auto;">
        <div class="header-title" style="margin-bottom: 8px;">
            KEMENTERIAN HUKUM<br>
            KANTOR WILAYAH KEMENTERIAN HUKUM SULAWESI TENGAH<br>
            LAMPIRAN SURAT PERMINTAAN PEMBAYARAN
        </div>

        <table style="width: 100%; border-collapse: collapse; margin-bottom: 6px; font-size: 8.5pt;">
            <tr>
                <td style="width: 33%;">Nomor : <?php echo e($nomorSpp); ?></td>
                <td style="width: 34%; text-align: center;">Tanggal : <?php echo e($tanggalSpp); ?></td>
                <td style="width: 33%; text-align: right;">Halaman &nbsp; 2 &nbsp;&nbsp;&nbsp; dari &nbsp;&nbsp;&nbsp; 2</td>
            </tr>
        </table>

        <table class="spp-box">
            <thead>
                <tr>
                    <th style="width: 7%; text-align: center; vertical-align: middle;">No</th>
                    <th style="width: 38%; text-align: left; vertical-align: middle;">
                        Nama Penerima<br>
                        Nomor Rekening<br>
                        NPWP
                    </th>
                    <th style="width: 20%; text-align: center; vertical-align: middle;">Nilai Rupiah</th>
                    <th style="width: 35%; text-align: left; vertical-align: middle;">
                        Nama Bank<br>
                        Nama Rekening Penerima
                    </th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $personilList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $idx => $emp): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <?php
                    $namaLengkap = strtoupper($emp->name) . (!empty($emp->gelar) ? ', ' . $emp->gelar : '');
                    $bankEmp     = $inputBank[$emp->id] ?? ($emp->bank ?? 'BANK SYARIAH INDONESIA');
                    $rekEmp      = $inputRekening[$emp->id] ?? ($emp->no_rekening ?? '-');
                    $npwpEmp     = $inputNpwp[$emp->id] ?? ($emp->npwp ?? '-');
                ?>
                <tr>
                    <td class="text-center" style="vertical-align: middle;"><?php echo e($idx + 1); ?></td>
                    <td>
                        <?php echo e($namaLengkap); ?><br>
                        <?php echo e($rekEmp); ?><br>
                        <?php echo e($npwpEmp); ?>

                    </td>
                    <td class="text-right" style="vertical-align: middle;">
                        <?php echo e(number_format($biayaPerOrang, 2, ',', '.')); ?>

                    </td>
                    <td>
                        <?php echo e(strtoupper($bankEmp)); ?><br>
                        <?php echo e(strtoupper($emp->name)); ?>

                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td class="text-center">1</td>
                    <td>Pelaksana Perjalanan Dinas</td>
                    <td class="text-right"><?php echo e(number_format($grandTotalTrip, 2, ',', '.')); ?></td>
                    <td>BANK SYARIAH INDONESIA</td>
                </tr>
                <?php endif; ?>
                <tr>
                    <td>&nbsp;</td>
                    <td class="font-bold">JUMLAH</td>
                    <td class="text-right font-bold"><?php echo e(number_format($grandTotalTrip, 2, ',', '.')); ?></td>
                    <td>&nbsp;</td>
                </tr>
            </tbody>
        </table>

        <!-- TANDA TANGAN PPK HALAMAN 2 -->
        <div style="margin-top: 18px; display: flex; justify-content: flex-end;">
            <div style="width: 240px; font-size: 8.5pt; line-height: 1.35;">
                KOTA PALU, <?php echo e($tanggalPanjang); ?><br>
                a.n Kuasa Pengguna Anggaran<br>
                Pejabat Pembuat Komitmen<br>
                <div style="margin: 6px 0 6px 15px;">
                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=75x75&data=<?php echo e(urlencode(url('/templates/print-spp/'.$trip->id))); ?>" alt="QR TTE PPK" style="width: 68px; height: 68px;">
                </div>
                <strong><?php echo e(strtoupper($ppk->name ?? 'ABRAHAM HARYANTO')); ?><?php echo e(!empty($ppk->gelar) ? ', ' . $ppk->gelar : ''); ?></strong><br>
                NIP. <?php echo e($ppk->nip ?? '198104052005011001'); ?>

            </div>
        </div>
    </div>

</body>
</html>
<?php /**PATH D:\webperjalanandinas\resources\views/templates/print_spp.blade.php ENDPATH**/ ?>