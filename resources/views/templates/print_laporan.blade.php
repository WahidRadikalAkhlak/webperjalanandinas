<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Pelaksanaan Perjalanan Dinas</title>
    <style>
        @page { size: A4 portrait; margin: 20mm; }
        body { font-family: "Times New Roman", Times, serif; font-size: 11pt; line-height: 1.5; color: #000; text-align: justify; }
        .text-center { text-align: center; }
        .font-bold { font-weight: bold; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body>
    <div class="no-print" style="background: #f1f5f9; padding: 12px; margin-bottom: 20px; border-radius: 8px;">
        <button onclick="window.print()" style="padding: 8px 16px; background: #0284c7; color: #fff; border: none; border-radius: 6px; cursor: pointer; font-weight: bold;">Cetak Laporan Lengkap</button>
    </div>

    <!-- Kop Surat -->
    <div class="text-center" style="border-bottom: 2px solid #000; padding-bottom: 8px; margin-bottom: 20px;">
        <p class="font-bold" style="font-size: 12pt; margin: 0;">KEMENTERIAN HUKUM REPUBLIK INDONESIA</p>
        <p class="font-bold" style="font-size: 13pt; margin: 0;">KANTOR WILAYAH SULAWESI TENGAH</p>
        <p style="font-size: 9pt; margin: 0;">Jalan Dewi Sartika No. 23 Kota Palu 94114 &bull; Telepon 0451 481205</p>
        <p style="font-size: 9pt; margin: 0;">Laman: http://sulteng.kemenkumham.go.id, Pos-el: kanwilsulteng@kemenkumham.go.id</p>
    </div>

    <h4 class="text-center font-bold" style="margin: 0; text-decoration: underline;">LAPORAN</h4>
    <p class="text-center font-bold" style="margin: 5px 0 20px 0; text-transform: uppercase;">
        KEGIATAN {{ $trip->maksud_tujuan ?? 'KOORDINASI PENGEMBANGAN LAYANAN AHU' }}<br>
        DI {{ $trip->tujuan_kota ?? 'KABUPATEN TOJO UNA-UNA' }}<br>
        TAHUN ANGGARAN {{ date('Y') }}
    </p>

    <h5 class="font-bold" style="margin-bottom: 5px;">A. PENDAHULUAN</h5>
    <p style="margin-top: 0;">
        <strong>1. Umum</strong><br>
        Pelayanan publik yang prima merupakan amanat konstitusi yang wajib diselenggarakan oleh negara untuk memenuhi kebutuhan dasar dan hak sipil setiap warga negara. Dalam sistem ketatanegaraan Indonesia, Kementerian Hukum memegang peranan vital dalam memberikan kepastian hukum melalui berbagai layanan administrasi yang terintegrasi di seluruh wilayah kerja Kantor Wilayah Sulawesi Tengah.
    </p>

    <h5 class="font-bold" style="margin-bottom: 5px;">B. MAKSUD DAN TUJUAN</h5>
    <p style="margin-top: 0;">
        Maksud dilaksanakannya penugasan ini adalah untuk mengoordinasikan secara langsung tata kelola layanan administrasi hukum umum bersama pemerintah daerah setempat serta memverifikasi kesiapan operasional sarana pendukung di instansi terkait.
    </p>

    <h5 class="font-bold" style="margin-bottom: 5px;">C. PENUTUP</h5>
    <p style="margin-top: 0;">
        Demikian Laporan Pelaksanaan Kegiatan ini dibuat dengan sebenar-benarnya untuk dapat dipergunakan sebagaimana mestinya sebagai bukti pertanggungjawaban penugasan perjalanan dinas.
    </p>

    <!-- Tanda Tangan Seluruh Tim Pelaksana -->
    <div style="margin-top: 35px; width: 100%;">
        <div style="float: right; width: 65%;">
            <p style="margin: 0;">Palu, &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;{{ date('F Y') }}</p>
            <p style="margin: 0 0 15px 0;">Pelaksana,</p>

            <table style="width: 100%; font-size: 10pt;">
                <tr>
                    <td style="width: 50%;">1. Indra DS. Gommo<br>&nbsp;&nbsp;&nbsp;NIP. 198401272005011002</td>
                    <td>1. ........................................</td>
                </tr>
                <tr><td colspan="2" style="height: 10px;"></td></tr>
                <tr>
                    <td>2. Rhendy<br>&nbsp;&nbsp;&nbsp;NIP. 198703142007031001</td>
                    <td>2. ........................................</td>
                </tr>
                <tr><td colspan="2" style="height: 10px;"></td></tr>
                <tr>
                    <td>3. Adi Sucipto Perdana<br>&nbsp;&nbsp;&nbsp;NIP. 199509272017121001</td>
                    <td>3. ........................................</td>
                </tr>
                <tr><td colspan="2" style="height: 10px;"></td></tr>
                <tr>
                    <td>4. Kevin Aditya Sadewo<br>&nbsp;&nbsp;&nbsp;NIP. 199706042025061007</td>
                    <td>4. ........................................</td>
                </tr>
            </table>
        </div>
        <div style="clear: both;"></div>
    </div>
</body>
</html>
