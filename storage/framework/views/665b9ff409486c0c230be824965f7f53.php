<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Surat Tugas - <?php echo e($trip->nomor_surat); ?></title>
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
            font-size: 11pt;
            line-height: 1.35;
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
            padding: 20mm 20mm 15mm 20mm;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -2px rgba(0, 0, 0, 0.1);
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

        /* Kop Surat */
        .kop-container {
            display: flex;
            align-items: center;
            border-bottom: 2.5px solid #000;
            padding-bottom: 6px;
            margin-bottom: 14px;
        }

        .kop-logo {
            width: 80px;
            flex-shrink: 0;
            text-align: center;
        }

        .kop-logo img {
            width: 70px;
            height: auto;
            display: block;
            margin: 0 auto;
        }

        .kop-text {
            flex-grow: 1;
            text-align: center;
            padding-right: 15px;
        }

        .kop-text h2 {
            font-size: 11.5pt;
            font-weight: bold;
            margin: 0;
            letter-spacing: 0.2px;
        }

        .kop-text h1 {
            font-size: 12.5pt;
            font-weight: bold;
            margin: 1px 0;
            letter-spacing: 0.3px;
        }

        .kop-text p {
            font-size: 8.5pt;
            margin: 1px 0;
            line-height: 1.25;
        }

        /* Judul Dokumen */
        .doc-title {
            text-align: center;
            margin: 16px 0 16px 0;
        }

        .doc-title h3 {
            font-size: 12pt;
            font-weight: bold;
            letter-spacing: 1px;
            margin: 0;
        }

        .doc-title p {
            font-size: 10.5pt;
            margin: 2px 0 0 0;
        }

        .kakanwil-title {
            text-align: center;
            font-weight: bold;
            font-size: 10.5pt;
            margin-bottom: 14px;
        }

        /* Tabel Konsiderans */
        .table-konsiderans {
            width: 100%;
            border-collapse: collapse;
            font-size: 10pt;
        }

        .table-konsiderans td {
            vertical-align: top;
            padding: 2.5px 0;
            line-height: 1.35;
            text-align: justify;
        }

        .col-label {
            width: 95px;
            font-weight: normal;
        }

        .col-colon {
            width: 15px;
            text-align: center;
        }

        .menugaskan-row {
            text-align: center;
            font-weight: bold;
            font-size: 11pt;
            letter-spacing: 1px;
            padding: 10px 0 !important;
        }

        /* Bagian Tanda Tangan */
        .ttd-section {
            width: 100%;
            margin-top: 20px;
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
        }

        .ttd-qr {
            width: 110px;
            text-align: center;
        }

        .ttd-qr img {
            width: 95px;
            height: 95px;
        }

        .ttd-kakanwil {
            width: 250px;
            text-align: center;
            font-size: 10pt;
        }

        .signer-name {
            font-weight: bold;
            margin: 4px 0 0 0;
            font-size: 10.5pt;
        }

        /* Footnote */
        .bsre-footer {
            position: absolute;
            bottom: 10mm;
            left: 20mm;
            right: 20mm;
            font-size: 7.5pt;
            color: #555;
            font-style: italic;
            border-top: 0.5px solid #ccc;
            padding-top: 4px;
        }

        /* Halaman 2: Lampiran */
        .lampiran-header {
            text-align: right;
            font-size: 9.5pt;
            line-height: 1.3;
            margin-bottom: 18px;
        }

        .lampiran-header table {
            margin-left: auto;
            border-collapse: collapse;
        }

        .lampiran-header td {
            padding: 1px 4px;
            text-align: left;
        }

        .lampiran-title {
            text-align: center;
            font-size: 11pt;
            font-weight: bold;
            margin-bottom: 16px;
        }

        .table-tim {
            width: 100%;
            border-collapse: collapse;
            font-size: 9.5pt;
        }

        .table-tim th, .table-tim td {
            border: 1px solid #000;
            padding: 6px 8px;
            vertical-align: middle;
        }

        .table-tim th {
            text-align: center;
            font-weight: bold;
            background-color: #fff;
        }

        .text-center { text-align: center; }
        .font-bold { font-weight: bold; }
    </style>
</head>
<body>

    <!-- Tombol Cetak / Simpan PDF -->
    <div class="no-print" style="max-width: 210mm; margin: 0 auto 15px auto; display: flex; justify-content: space-between; align-items: center; background: #fff; padding: 12px 20px; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
        <div>
            <span style="font-weight: bold; font-size: 14px; color: #1e293b;">Pratinjau Cetak Surat Tugas Resmi (2 Halaman A4)</span>
            <p style="font-size: 11px; color: #64748b; margin: 2px 0 0 0;">Format presisi sesuai dokumen fisik resmi Kantor Wilayah Kementerian Hukum Sulawesi Tengah</p>
        </div>
        <button onclick="window.print()" style="padding: 9px 20px; background: #0284c7; color: #fff; border: none; border-radius: 8px; cursor: pointer; font-weight: bold; font-size: 12px; display: flex; align-items: center; gap: 8px;">
            <svg style="width: 16px; height: 16px; fill: currentColor;" viewBox="0 0 24 24"><path d="M19 8H5c-1.66 0-3 1.34-3 3v6h4v4h12v-4h4v-6c0-1.66-1.34-3-3-3zm-3 11H8v-5h8v5zm3-7c-.55 0-1-.45-1-1s.45-1 1-1 1 .45 1 1-.45 1-1 1zm-1-9H6v4h12V3z"/></svg>
            <span>Cetak / Simpan PDF</span>
        </button>
    </div>

    <!-- ==========================================
         HALAMAN 1 : NASKAH SURAT TUGAS
         ========================================== -->
    <div class="page-sheet">
        <!-- Kop Surat -->
        <div class="kop-container">
            <div class="kop-logo">
                <img src="<?php echo e(asset('images/pengayoman.png')); ?>" alt="Logo Pengayoman">
            </div>
            <div class="kop-text">
                <h2>KEMENTERIAN HUKUM REPUBLIK INDONESIA</h2>
                <h1>KANTOR WILAYAH SULAWESI TENGAH</h1>
                <p>Jalan Dewi Sartika Nomor 23 Palu 94114<br>
                   Telepon 0451 481205<br>
                   Laman: http://sulteng.kemenkum.go.id, Pos-el: kanwilsulteng@kemenkum.go.id</p>
            </div>
        </div>

        <!-- Judul & Nomor -->
        <div class="doc-title">
            <h3>SURAT TUGAS</h3>
            <p>Nomor : <?php echo e($trip->nomor_surat ?? '........................................ (Belum Diterbitkan Kepegawaian)'); ?></p>
        </div>

        <div class="kakanwil-title">
            KEPALA KANTOR WILAYAH KEMENTERIAN HUKUM SULAWESI TENGAH,
        </div>

        <!-- Matriks Konsiderans -->
        <table class="table-konsiderans">
            <tr>
                <td class="col-label">Menimbang</td>
                <td class="col-colon">:</td>
                <td style="width: 20px;">a.</td>
                <td>
                    Bahwa dalam rangka <?php echo e($trip->maksud_tujuan ?? 'Kegiatan Kordinasi Layanan Hukum'); ?> Di <?php echo e($trip->tujuan_kota ?? 'Kabupaten Poso'); ?>, dipandang perlu mengeluarkan surat tugas;
                </td>
            </tr>
            <tr>
                <td class="col-label"></td>
                <td class="col-colon"></td>
                <td>b.</td>
                <td>
                    bahwa Pejabat/Pegawai yang namanya tercantum dalam surat tugas ini dipandang cakap dan mampu untuk melaksanakan kegiatan tersebut.
                </td>
            </tr>
            <tr>
                <td class="col-label" style="padding-top: 6px;">Dasar</td>
                <td class="col-colon" style="padding-top: 6px;">:</td>
                <td style="padding-top: 6px;">1.</td>
                <td style="padding-top: 6px;">
                    Undang-Undang Nomor : 20 Tahun 2023 tentang Aparatur Sipil Negara;
                </td>
            </tr>
            <tr>
                <td class="col-label"></td>
                <td class="col-colon"></td>
                <td>2.</td>
                <td>
                    Peraturan Menteri Hukum Republik Indonesia Nomor : 2 Tahun 2024 tentang Organisasi dan Tata Kerja Kantor Wilayah Kementerian Hukum (Berita Negara Republik Indonesia Tahun 2024 Nomor 912);
                </td>
            </tr>
                <tr>
                    <td class="col-label"></td>
                    <td class="col-colon"></td>
                    <td>3.</td>
                    <td>
                        Nota Dinas <?php echo e($trip->bidang_tujuan ?? 'Divisi Pelayanan Hukum'); ?> Nomor <?php echo e($trip->nomor_nota_dinas ?? '-'); ?> tanggal <?php echo e(\Carbon\Carbon::parse($trip->created_at ?? now())->isoFormat('D MMMM Y')); ?> hal Permohonan Surat Tugas.
                    </td>
                </tr>
            <tr>
                <td colspan="4" class="menugaskan-row">MENUGASKAN :</td>
            </tr>
            <tr>
                <td class="col-label">Kepada</td>
                <td class="col-colon">:</td>
                <td colspan="2"><strong>(daftar nama terlampir)</strong></td>
            </tr>
            <tr>
                <td class="col-label" style="padding-top: 6px;">Untuk</td>
                <td class="col-colon" style="padding-top: 6px;">:</td>
                <td style="padding-top: 6px;">1.</td>
                <td style="padding-top: 6px;">
                    Melaksanakan <?php echo e($trip->maksud_tujuan ?? 'Kegiatan Dinas'); ?> Di <?php echo e($trip->tujuan_kota ?? 'Kabupaten Poso'); ?> pada tanggal <?php echo e(\Carbon\Carbon::parse($trip->tanggal_berangkat ?? now())->isoFormat('D')); ?> s.d. <?php echo e(\Carbon\Carbon::parse($trip->tanggal_kembali ?? now())->isoFormat('D MMMM Y')); ?>;
                </td>
            </tr>
            <tr>
                <td class="col-label"></td>
                <td class="col-colon"></td>
                <td>2.</td>
                <td>
                    Segala biaya yang timbul akibat dikeluarkannya surat tugas ini dibebankan pada Daftar Isian Pelaksanaan Anggaran (DIPA) Tahun Anggaran <?php echo e(\Carbon\Carbon::parse($trip->tanggal_berangkat ?? now())->format('Y')); ?>;
                </td>
            </tr>
            <tr>
                <td class="col-label"></td>
                <td class="col-colon"></td>
                <td>3.</td>
                <td>
                    Selama melaksanakan kegiatan tersebut dibebaskan dari tugas-tugas kedinasan pada Kantor Wilayah Kementerian Hukum Sulawesi Tengah;
                </td>
            </tr>
            <tr>
                <td class="col-label"></td>
                <td class="col-colon"></td>
                <td>4.</td>
                <td>
                    Surat tugas ini disampaikan kepada Pejabat/Pegawai yang bersangkutan untuk dilaksanakan sebagaimana mestinya dan membuat laporan hasil pelaksanaan kegiatan kepada Kepala Kantor Wilayah Kementerian Hukum Sulawesi Tengah setelah selesai melaksanakan tugas.
                </td>
            </tr>
        </table>

        <!-- Penandatanganan (TTE) -->
        <div class="ttd-section">
            <div class="ttd-qr">
                <img src="https://api.qrserver.com/v1/create-qr-code/?size=110x110&data=<?php echo e(urlencode(url('/trips/'.$trip->id))); ?>" alt="QR TTE BSrE">
            </div>

            <div class="ttd-kakanwil">
                <p style="margin: 0;">Palu, <?php echo e(\Carbon\Carbon::parse($trip->tanggal_berangkat ?? now())->isoFormat('D MMMM Y')); ?></p>
                <p style="margin: 2px 0 0 0;">Kepala Kantor Wilayah,</p>

                <!-- Segel Gembok TTE Resmi BSrE Kemenkumham -->
                <div style="position: relative; width: 56px; height: 56px; margin: 4px auto;">
                    <svg viewBox="0 0 100 100" style="width: 54px; height: 54px;" xmlns="http://www.w3.org/2000/svg">
                        <path d="M30 46 V30 C30 18, 70 18, 70 30 V46" fill="none" stroke="#64748b" stroke-width="8" stroke-linecap="round"/>
                        <rect x="18" y="44" width="64" height="50" rx="10" fill="#94a3b8" stroke="#475569" stroke-width="2.5"/>
                        <circle cx="50" cy="69" r="19" fill="#f8fafc" stroke="#334155" stroke-width="1.8"/>
                        <g fill="#1e204d">
                            <path d="M42 62 C42 56, 58 56, 58 62 L54 62 L54 75 L46 75 L46 62 Z" />
                            <circle cx="50" cy="69" r="2.5" fill="#eab308"/>
                        </g>
                    </svg>
                </div>

                <p class="signer-name">
                    <?php echo e($kakanwil ? $kakanwil->name . (!empty($kakanwil->gelar) ? ', ' . $kakanwil->gelar : '') : 'Hendrik Pagiling, S.H., M.H.'); ?>

                </p>
                <p style="margin: 0; font-size: 9pt; color: #333;">
                    NIP. <?php echo e($kakanwil->nip ?? '197501011999031001'); ?>

                </p>
            </div>
        </div>

        <!-- Footnote BSrE -->
        <div class="bsre-footer">
            Dokumen ini telah ditandatangani secara elektronik menggunakan sertifikat elektronik yang diterbitkan oleh Balai Sertifikasi Elektronik (BSrE), BSSN.
        </div>
    </div>


    <!-- ==========================================
         HALAMAN 2 : LAMPIRAN SURAT TUGAS
         ========================================== -->
    <div class="page-sheet">
        <!-- Header Lampiran -->
        <div class="lampiran-header">
            <table>
                <tr>
                    <td>Lampiran Surat Tugas</td>
                    <td></td>
                </tr>
                <tr>
                    <td>Nomor</td>
                    <td>: <?php echo e($trip->nomor_surat ?? 'W.24-UM.01.01-727'); ?></td>
                </tr>
                <tr>
                    <td>Tanggal</td>
                    <td>: <?php echo e(\Carbon\Carbon::parse($trip->tanggal_berangkat ?? now())->isoFormat('D MMMM Y')); ?></td>
                </tr>
            </table>
        </div>

        <!-- Judul Lampiran -->
        <div class="lampiran-title">
            Daftar Nama Yang Melaksanakan Kegiatan <?php echo e($trip->maksud_tujuan ?? 'Koordinasi'); ?>

        </div>

        <?php
            // Ambil personil murni dari tabel employees berdasarkan member_ids yang dicentang Bendahara
            $memberIds = $trip->member_ids ? json_decode($trip->member_ids, true) : [];
            $assignedPersonnel = !empty($memberIds) ? \App\Models\Employee::whereIn('id', $memberIds)->get() : ($personilList ?? collect());
        ?>

        <!-- Tabel Rombongan Pelaksana (HANYA PEGAWAI PILIHAN BENDAHARA) -->
        <table class="table-tim">
            <thead>
                <tr>
                    <th style="width: 6%;">NO.</th>
                    <th style="width: 38%;">NAMA/NIP</th>
                    <th style="width: 24%;">PANGKAT/<br>GOL. RUANG</th>
                    <th style="width: 32%;">JABATAN</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $assignedPersonnel; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $idx => $emp): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td class="text-center"><?php echo e($idx + 1); ?>.</td>
                    <td>
                        <strong><?php echo e($emp->name); ?><?php echo e(!empty($emp->gelar) ? ', '.$emp->gelar : ''); ?></strong><br>
                        <span style="font-size: 8.5pt; color: #333;">NIP. <?php echo e($emp->nip ?? '-'); ?></span>
                    </td>
                    <td class="text-center">
                        <?php echo e($emp->pangkat ?? 'Penata'); ?> (<?php echo e($emp->golongan ?? '-'); ?>)
                    </td>
                    <td>
                        <?php echo e($emp->jabatan ?? '-'); ?>

                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="4" class="text-center" style="padding: 16px; color: #64748b; font-style: italic;">
                        Belum ada personil yang dipilih oleh Bendahara.
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <!-- Penandatanganan Lampiran Halaman 2 -->
        <div class="ttd-section" style="margin-top: 35px;">
            <div class="ttd-qr">
                <img src="https://api.qrserver.com/v1/create-qr-code/?size=110x110&data=<?php echo e(urlencode(url('/trips/'.$trip->id))); ?>" alt="QR TTE BSrE">
            </div>

            <div class="ttd-kakanwil">
                <p style="margin: 0 0 2px 0;">Kepala Kantor Wilayah,</p>

                <!-- Segel Gembok TTE Resmi BSrE Kemenkumham -->
                <div style="position: relative; width: 56px; height: 56px; margin: 4px auto;">
                    <svg viewBox="0 0 100 100" style="width: 54px; height: 54px;" xmlns="http://www.w3.org/2000/svg">
                        <path d="M30 46 V30 C30 18, 70 18, 70 30 V46" fill="none" stroke="#64748b" stroke-width="8" stroke-linecap="round"/>
                        <rect x="18" y="44" width="64" height="50" rx="10" fill="#94a3b8" stroke="#475569" stroke-width="2.5"/>
                        <circle cx="50" cy="69" r="19" fill="#f8fafc" stroke="#334155" stroke-width="1.8"/>
                        <g fill="#1e204d">
                            <path d="M42 62 C42 56, 58 56, 58 62 L54 62 L54 75 L46 75 L46 62 Z" />
                            <circle cx="50" cy="69" r="2.5" fill="#eab308"/>
                        </g>
                    </svg>
                </div>

               <p class="signer-name">
                    <?php echo e($kakanwil ? $kakanwil->name . (!empty($kakanwil->gelar) ? ', ' . $kakanwil->gelar : '') : 'Hendrik Pagiling, S.H., M.H.'); ?>

                </p>
                <p style="margin: 0; font-size: 9pt; color: #333;">
                    NIP. <?php echo e($kakanwil->nip ?? '197501011999031001'); ?>

                </p>
            </div>
        </div>

        <!-- Footnote BSrE -->
        <div class="bsre-footer">
            Dokumen ini telah ditandatangani secara elektronik menggunakan sertifikat elektronik yang diterbitkan oleh Balai Sertifikasi Elektronik (BSrE), BSSN.
        </div>
    </div>

</body>
</html>
<?php /**PATH D:\webperjalanandinas\resources\views/templates/print_st.blade.php ENDPATH**/ ?>