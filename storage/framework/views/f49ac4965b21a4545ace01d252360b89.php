<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blanko Check List Pengajuan SPM</title>
    <style>
        @page {
            size: 215mm 330mm;
            margin: 0;
        }

        * {
            box-sizing: border-box;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 7.2pt;
            line-height: 1.25;
            color: #000;
            background: #fff;
            margin: 0;
            padding: 0;
        }

        .title-doc {
            text-align: center;
            font-weight: bold;
            font-size: 9.5pt;
            margin-bottom: 8px;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }

        .table-checklist {
            width: 100%;
            border-collapse: collapse;
            font-size: 7pt;
        }

        .table-checklist th,
        .table-checklist td {
            border: 1px solid #000;
            padding: 2px 3px;
            vertical-align: middle;
        }

        .table-checklist th {
            text-align: center;
            font-weight: bold;
            background-color: #fff;
        }

        .bg-header-spm {
            font-weight: bold;
            background-color: #f8fafc;
            text-transform: uppercase;
            padding: 3px 4px !important;
        }

        .col-check {
            width: 34px;
            text-align: center;
        }

        .table-catatan-ttd {
            width: 100%;
            border-collapse: collapse;
            border-top: none;
        }

        .table-catatan-ttd td {
            border: 1px solid #000;
            vertical-align: top;
            padding: 5px;
        }

        .catatan-box {
            width: 72%;
            min-height: 115px;
            font-size: 7.5pt;
        }

        .ttd-cell {
            width: 28%;
            padding: 0 !important;
        }

        .ttd-subtable {
            width: 100%;
            border-collapse: collapse;
            font-size: 6.8pt;
            text-align: center;
        }

        .ttd-subtable td {
            border: none;
            border-bottom: 1px solid #000;
            padding: 3px 2px;
            height: 28px;
            vertical-align: top;
        }

        .ttd-subtable tr:last-child td {
            border-bottom: none;
        }

        @media print {
        html, body {
            width: 215mm;
            height: 330mm;
            margin: 0;
            /* Beri padding sebagai pengganti margin kertas yang dinolkan */
            padding: 8mm 10mm;
            box-sizing: border-box;
        }
        table {
            /* Perkecil sedikit tinggi baris atau font jika masih terpotong ke halaman 2 */
            font-size: 9px !important;
            line-height: 1.15 !important;
        }

        td, th {
            padding-top: 2px !important;
            padding-bottom: 2px !important;
        }
}
    </style>
</head>
<body>

    <!-- Tombol Cetak / PDF -->
    <div class="no-print" style="background: #f1f5f9; padding: 8px 14px; margin-bottom: 12px; border-radius: 8px; display: flex; justify-content: space-between; align-items: center; border: 1px solid #cbd5e1; font-size: 11px;">
        <span><strong>Blanko Formulir Check List Pengajuan SPM (Surat Perintah Membayar)</strong></span>
        <button onclick="window.print()" style="padding: 5px 18px; background: #0284c7; color: #fff; border: none; border-radius: 6px; cursor: pointer; font-weight: bold; font-size: 11px;">
            Cetak Blanko (Print / PDF)
        </button>
    </div>

    <!-- Judul Dokumen Sesuai Format Fisik -->
    <div class="title-doc">
        CHECK LIST PENGAJUAN SPM<br>
        (SURAT PERINTAH MEMBAYAR)
    </div>

    <!-- Tabel Matriks 2 Sisi (Semua Kolom Centang Kosong) -->
    <table class="table-checklist">
        <thead>
            <tr>
                <th style="width: 38%;">JENIS SPM</th>
                <th style="width: 6%;">LENGKAP</th>
                <th style="width: 6%;">KURANG</th>
                <th style="width: 38%;">JENIS SPM</th>
                <th style="width: 6%;">LENGKAP</th>
                <th style="width: 6%;">KURANG</th>
            </tr>
        </thead>
        <tbody>
            <!-- BARIS 1: SPM UP & SPM LS PERJALANAN DINAS -->
            <tr>
                <td class="bg-header-spm">SPM UANG PERSEDIAAN (UP)</td>
                <td class="col-check"></td>
                <td class="col-check"></td>
                <td class="bg-header-spm">SPM LS PERJALANAN DINAS</td>
                <td class="col-check"></td>
                <td class="col-check"></td>
            </tr>
            <tr>
                <td>&bull; Surat Permintaan Pembayaran (SPP)</td>
                <td></td><td></td>
                <td>&bull; Surat Permintaan Pembayaran (SPP)</td>
                <td></td><td></td>
            </tr>
            <tr>
                <td>&bull; Surat Pernyataan Menyelesaikan Rekonsiliasi</td>
                <td></td><td></td>
                <td>&bull; Daftar Nominatif Perjalanan Dinas</td>
                <td></td><td></td>
            </tr>
            <tr>
                <td>&bull; Surat Pernyataan UP</td>
                <td></td><td></td>
                <td>&bull; Surat Tugas/Surat Perintah</td>
                <td></td><td></td>
            </tr>
            <tr>
                <td>&bull; Surat Permohonan Persetujuan UP KKP</td>
                <td></td><td></td>
                <td>&bull; Surat Pernyataan Tanggung Jawab Mutlak (SPTJM)</td>
                <td></td><td></td>
            </tr>
            <tr>
                <td>&bull; Surat Pernyataan UP KKP</td>
                <td></td><td></td>
                <td>&bull; SPD Lembar I</td>
                <td></td><td></td>
            </tr>
            <tr>
                <td>&bull; SK Pengelola Keuangan</td>
                <td></td><td></td>
                <td>&bull; SPD Lembar II (Tiba-Berangkat)</td>
                <td></td><td></td>
            </tr>
            <tr>
                <td>&bull; Sertifikat Bendahara</td>
                <td></td><td></td>
                <td>&bull; Rincian Biaya Perjalanan Dinas</td>
                <td></td><td></td>
            </tr>
            <tr>
                <td>&bull; Surat Persetujuan UP KKP</td>
                <td></td><td></td>
                <td>&bull; Daftar Pengeluaran Riil</td>
                <td></td><td></td>
            </tr>

            <!-- BARIS 2: SPM TUP & LANJUTAN PERJADIN -->
            <tr>
                <td class="bg-header-spm">SPM TAMBAHAN UANG PERSEDIAAN (TUP)</td>
                <td></td><td></td>
                <td>&bull; Kwitansi</td>
                <td></td><td></td>
            </tr>
            <tr>
                <td>&bull; Surat Permintaan Pembayaran (SPP)</td>
                <td></td><td></td>
                <td>&bull; Bill/Kwitansi Hotel</td>
                <td></td><td></td>
            </tr>
            <tr>
                <td>&bull; Rincian Rencana Penggunaan Tambahan Uang Persediaan</td>
                <td></td><td></td>
                <td>&bull; Tiket Angkutan Pesawat/Mobil (Sewa Mobil/Pengeluaran Transp)</td>
                <td></td><td></td>
            </tr>
            <tr>
                <td>&bull; Surat Pernyataan Penggunaan Tambahan Uang Persediaan</td>
                <td></td><td></td>
                <td>&bull; Bukti Pembayaran Taksi</td>
                <td></td><td></td>
            </tr>
            <tr>
                <td>&bull; Fotokopi Rekening Koran</td>
                <td></td><td></td>
                <td>&bull; Boarding Pass</td>
                <td></td><td></td>
            </tr>

            <!-- BARIS 3: SPM GUP, LANJUTAN PERJADIN & GAJI INDUK -->
            <tr>
                <td class="bg-header-spm">SPM GANTI UANG PERSEDIAAN (GUP)</td>
                <td></td><td></td>
                <td>&bull; Laporan Perjalanan Dinas/Undangan</td>
                <td></td><td></td>
            </tr>
            <tr>
                <td>&bull; Surat Permintaan Pembayaran (SPP)</td>
                <td></td><td></td>
                <td class="bg-header-spm">SPM GAJI INDUK, KEKURANGAN GAJI DAN GAJI SUSULAN/TERUSAN</td>
                <td></td><td></td>
            </tr>
            <tr>
                <td>&bull; DRPP (Daftar Rincian Permintaan Pembayaran)</td>
                <td></td><td></td>
                <td>&bull; Surat Permintaan Pembayaran (SPP)</td>
                <td></td><td></td>
            </tr>
            <tr>
                <td>&bull; Nota/Faktur Barang</td>
                <td></td><td></td>
                <td>&bull; Daftar Rekening Pegawai</td>
                <td></td><td></td>
            </tr>
            <tr>
                <td>&bull; Kwitansi/Kwitansi</td>
                <td></td><td></td>
                <td>&bull; SK, AKTE, AKTA NIKAH, SPMJ, SPMT, SKPP</td>
                <td></td><td></td>
            </tr>
            <tr>
                <td>&bull; SPBy (Surat Perintah Bayar)</td>
                <td></td><td></td>
                <td>&bull; Daftar Rincian Pembayaran Gaji</td>
                <td></td><td></td>
            </tr>
            <tr>
                <td>&bull; SSP (Surat Setoran Pajak)</td>
                <td></td><td></td>
                <td>&bull; Rekapitulasi & Halaman Luar Gaji</td>
                <td></td><td></td>
            </tr>
            <tr>
                <td>&bull; Surat Tugas/Perintah Untuk GU Perjalanan/Transport Lokal</td>
                <td></td><td></td>
                <td>&bull; Daftar Perubahan Pegawai</td>
                <td></td><td></td>
            </tr>
            <tr>
                <td>&bull; Laporan Kegiatan Untuk GU Perjalanan/Transport Lokal</td>
                <td></td><td></td>
                <td>&bull; SSP (Surat Setoran Pajak)</td>
                <td></td><td></td>
            </tr>

            <!-- BARIS 4: SPM LS PIHAK KE-3 & UANG LEMBUR -->
            <tr>
                <td>&bull; SK Untuk Pembayaran Honor</td>
                <td></td><td></td>
                <td class="bg-header-spm">SPM UANG LEMBUR</td>
                <td></td><td></td>
            </tr>
            <tr>
                <td>&bull; Faktur Pajak (PPn)</td>
                <td></td><td></td>
                <td>&bull; Surat Permintaan Pembayaran (SPP)</td>
                <td></td><td></td>
            </tr>
            <tr>
                <td class="bg-header-spm">SPM LS PIHAK KE-3</td>
                <td></td><td></td>
                <td>&bull; Daftar Rekening Pegawai</td>
                <td></td><td></td>
            </tr>
            <tr>
                <td>&bull; Surat Permintaan Pembayaran (SPP)</td>
                <td></td><td></td>
                <td>&bull; Surat Perintah Kerja Lembur</td>
                <td></td><td></td>
            </tr>
            <tr>
                <td>&bull; Dokumen Kontrak/SPK/Nota Pesanan</td>
                <td></td><td></td>
                <td>&bull; Daftar Rincian Pembayaran Lembur</td>
                <td></td><td></td>
            </tr>
            <tr>
                <td>&bull; Kwitansi</td>
                <td></td><td></td>
                <td>&bull; Rekapitulasi Pembayaran Lembur</td>
                <td></td><td></td>
            </tr>
            <tr>
                <td>&bull; BAST (Berita Acara Serah Terima Pekerjaan)</td>
                <td></td><td></td>
                <td>&bull; Daftar Hadir Kerja</td>
                <td></td><td></td>
            </tr>
            <tr>
                <td>&bull; BAP (Berita Acara Pembayaran)</td>
                <td></td><td></td>
                <td>&bull; Daftar Hadir Kerja Lembur</td>
                <td></td><td></td>
            </tr>
            <tr>
                <td>&bull; BAPP (Berita Acara Penyelesaian Pekerjaan)</td>
                <td></td><td></td>
                <td>&bull; SSP (Surat Setoran Pajak)</td>
                <td></td><td></td>
            </tr>

            <!-- BARIS 5: LANJUTAN PIHAK KE-3, UANG MAKAN & DAYA JASA -->
            <tr>
                <td>&bull; SSP (Surat Setoran Pajak)</td>
                <td></td><td></td>
                <td class="bg-header-spm">SPM LS UANG MAKAN</td>
                <td></td><td></td>
            </tr>
            <tr>
                <td>&bull; Laporan Termin</td>
                <td></td><td></td>
                <td>&bull; Surat Permintaan Pembayaran (SPP)</td>
                <td></td><td></td>
            </tr>
            <tr>
                <td>&bull; Undangan</td>
                <td></td><td></td>
                <td>&bull; Daftar Rekening Pegawai</td>
                <td></td><td></td>
            </tr>
            <tr>
                <td>&bull; Absensi</td>
                <td></td><td></td>
                <td>&bull; Hal Ikhwal Pegawai</td>
                <td></td><td></td>
            </tr>
            <tr>
                <td>&bull; Notula</td>
                <td></td><td></td>
                <td>&bull; Daftar Rincian Pembayaran Uang Makan</td>
                <td></td><td></td>
            </tr>
            <tr>
                <td>&bull; Faktur Pajak (PPn)</td>
                <td></td><td></td>
                <td>&bull; Rekapitulasi Pembayaran Uang Makan</td>
                <td></td><td></td>
            </tr>
            <tr>
                <td>&bull; Fotokopi Rekening Perusahaan</td>
                <td></td><td></td>
                <td>&bull; SSP (Surat Setoran Pajak)</td>
                <td></td><td></td>
            </tr>
            <tr>
                <td>&bull; Fotokopi NPWP Perusahaan</td>
                <td></td><td></td>
                <td class="bg-header-spm">SPM LS DAYA DAN JASA</td>
                <td></td><td></td>
            </tr>
            <tr>
                <td>&bull; Dokumentasi</td>
                <td></td><td></td>
                <td>&bull; Surat Permintaan Pembayaran (SPP)</td>
                <td></td><td></td>
            </tr>
            <tr>
                <td>&bull; Tanda Terima/Pendistribusian Barang</td>
                <td></td><td></td>
                <td>&bull; Surat Tagihan</td>
                <td></td><td></td>
            </tr>

            <!-- BARIS 6: HONORARIUM & JAMUAN TAMU -->
            <tr>
                <td class="bg-header-spm">SPM LS HONORARIUM</td>
                <td></td><td></td>
                <td class="bg-header-spm">SPM PEMBAYARAN JAMUAN TAMU</td>
                <td></td><td></td>
            </tr>
            <tr>
                <td>&bull; Surat Permintaan Pembayaran (SPP)</td>
                <td></td><td></td>
                <td>&bull; Kwitansi</td>
                <td></td><td></td>
            </tr>
            <tr>
                <td>&bull; Daftar Rekening Pegawai</td>
                <td></td><td></td>
                <td>&bull; Nota Pembelian</td>
                <td></td><td></td>
            </tr>
            <tr>
                <td>&bull; SK (Surat Keputusan)</td>
                <td></td><td></td>
                <td>&bull; Dokumentasi</td>
                <td></td><td></td>
            </tr>
            <tr>
                <td>&bull; Daftar Nominatif Tanda Terima Pembayaran Honor</td>
                <td></td><td></td>
                <td>&bull; Surat Tugas/Surat Perintah</td>
                <td></td><td></td>
            </tr>
            <tr>
                <td>&bull; SSP (Surat Setoran Pajak)</td>
                <td></td><td></td>
                <td>&bull; SSP (Surat Setoran Pajak)</td>
                <td></td><td></td>
            </tr>

            <!-- BARIS 7: OBH & TRANSPORT LOKAL -->
            <tr>
                <td class="bg-header-spm">SPM LS ORGANISASI BANTUAN HUKUM</td>
                <td></td><td></td>
                <td class="bg-header-spm">SPM LS TRANSPORT LOKAL</td>
                <td></td><td></td>
            </tr>
            <tr>
                <td>&bull; Surat Permintaan Pembayaran (SPP)</td>
                <td></td><td></td>
                <td>&bull; Surat Permintaan Pembayaran (SPP)</td>
                <td></td><td></td>
            </tr>
            <tr>
                <td>&bull; Berita Acara Verifikasi</td>
                <td></td><td></td>
                <td>&bull; Surat Tugas/Surat Perintah</td>
                <td></td><td></td>
            </tr>
            <tr>
                <td>&bull; Berita Acara Serah Terima</td>
                <td></td><td></td>
                <td>&bull; Daftar Tanda Terima</td>
                <td></td><td></td>
            </tr>
            <tr>
                <td>&bull; Berita Acara Pembayaran</td>
                <td></td><td></td>
                <td>&bull; Laporan</td>
                <td></td><td></td>
            </tr>
            <tr>
                <td>&bull; Kwitansi</td>
                <td></td><td></td>
                <td>&bull; Dokumentasi</td>
                <td></td><td></td>
            </tr>
            <tr>
                <td>&bull; Surat Pernyataan</td>
                <td></td><td></td>
                <td>&bull; Format Bukti Transport Lokal</td>
                <td></td><td></td>
            </tr>
            <tr>
                <td>&bull; Kontrak OBH</td>
                <td></td><td></td>
                <td></td><td></td><td></td>
            </tr>
            <tr>
                <td>&bull; Nomor Rekening OBH dan Bukti Transfer ke OBH</td>
                <td></td><td></td>
                <td></td><td></td><td></td>
            </tr>
            <tr>
                <td>&bull; Laporan Kegiatan</td>
                <td></td><td></td>
                <td></td><td></td><td></td>
            </tr>
        </tbody>
    </table>

    <!-- Bagian Catatan Kosong & 4 Tingkat Tanda Tangan Sesuai Dokumen Fisik -->
    <table class="table-catatan-ttd">
        <tr>
            <!-- Catatan Pemeriksaan Bersih Kosong (Untuk Ditulis/Dicatat Verifikator) -->
            <td class="catatan-box">
                <strong>CATATAN :</strong>
            </td>

            <!-- 4 Tingkat Tanda Tangan Verifikasi -->
            <td class="ttd-cell">
                <table class="ttd-subtable">
                    <!-- Bagian Kolom Tanda Tangan / Paraf di Kanan Bawah -->
                        <tr>
                            <td colspan="3" class="text-center font-bold py-1.5 border border-black">
                                PELAKSANA KEGIATAN
                            </td>
                        </tr>
                        <tr>
                            <td colspan="3" class="text-center font-bold py-1.5 border border-black">
                                BENDAHARA PENGELUARAN PEMBANTU
                            </td>
                        </tr>
                        <tr>
                            <td colspan="3" class="text-center font-bold py-1.5 border border-black">
                                VERIFIKATOR
                            </td>
                        </tr>
                        <tr>
                            <td colspan="3" class="text-center font-bold py-1.5 border border-black">
                                KETUA TIM
                            </td>
                        </tr>

                        <!-- TAMBAHAN BARU DI BAWAH KETUA TIM -->
                        <tr>
                            <td colspan="3" class="text-center font-bold py-1.5 border border-black">
                                PPK
                            </td>
                        </tr>
                        <tr>
                            <td colspan="3" class="text-center font-bold py-1.5 border border-black">
                                PPSM
                            </td>
                        </tr>
                </table>
            </td>
        </tr>
    </table>

</body>
</html>
<?php /**PATH D:\webperjalanandinas\resources\views/templates/print_checklist_spm.blade.php ENDPATH**/ ?>