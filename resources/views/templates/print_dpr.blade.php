<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Pengeluaran Riil (DPR)</title>
    <style>
        @page { size: A4 portrait; margin: 20mm; }
        body { font-family: "Times New Roman", Times, serif; font-size: 11pt; line-height: 1.4; color: #000; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .font-bold { font-weight: bold; }
        .table-data { width: 100%; border-collapse: collapse; margin-top: 15px; }
        .table-data th, .table-data td { border: 1px solid #000; padding: 6px; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body>
    <div class="no-print" style="background: #f1f5f9; padding: 12px; margin-bottom: 20px; border-radius: 8px;">
        <button onclick="window.print()" style="padding: 8px 16px; background: #0284c7; color: #fff; border: none; border-radius: 6px; cursor: pointer; font-weight: bold;">Cetak Formulir DPR</button>
    </div>

    <!-- Kop Surat -->
    <div class="text-center" style="border-bottom: 2px solid #000; padding-bottom: 8px; margin-bottom: 15px;">
        <p class="font-bold" style="font-size: 12pt; margin: 0;">KEMENTERIAN HUKUM RI</p>
        <p class="font-bold" style="font-size: 13pt; margin: 0;">KANTOR WILAYAH SULAWESI TENGAH</p>
        <p style="font-size: 9pt; margin: 0;">Telepon : (0451) 482353, Faksimili : (0451) 481205</p>
        <p style="font-size: 9pt; margin: 0;">Laman : http://sulteng.kemenkumham.go.id/, Email: kupikurnhamsulteng@gmail.com</p>
    </div>

    <h4 class="text-center font-bold" style="letter-spacing: 1px; margin: 20px 0 15px 0;">DAFTAR PENGELUARAN RIIL</h4>

    <p style="margin-bottom: 5px;">Yang bertanda tangan di bawah ini :</p>
    <table style="width: 100%; margin-bottom: 15px;">
        <tr><td style="width: 15%;">Nama</td><td style="width: 3%;">:</td><td class="font-bold">{{ $trip->user->name ?? 'Indra Ds Gommo' }}</td></tr>
        <tr><td>NIP</td><td>:</td><td>{{ $trip->user->nip ?? '198401272005011002' }}</td></tr>
        <tr><td>Jabatan</td><td>:</td><td>{{ $trip->user->jabatan ?? 'Analis Hukum Muda' }}</td></tr>
    </table>

    <p style="margin-bottom: 10px;">
        Berdasarkan Surat Perjalanan Dinas (SPD) Nomor : {{ $trip->nomor_surat ?? 'W.24-UM.01.01-727 TAHUN 2026' }} tanggal: {{ $trip->tanggal_berangkat ?? '3 MARET 2026' }}
    </p>

    <p style="margin-bottom: 8px;">Dengan ini menyatakan bahwa :</p>
    <ol style="margin-top: 0; padding-left: 20px;">
        <li>Biaya transport pegawai dan / biaya penginapan di bawah ini yang tidak dapat diperoleh bukti-bukti pengeluarannya, meliputi :</li>
    </ol>

    <table class="table-data">
        <thead>
            <tr style="background: #f8fafc;">
                <th style="width: 8%;">No</th>
                <th style="width: 62%;">Uraian</th>
                <th style="width: 30%;">Jumlah</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td class="text-center">1</td>
                <td>Uang harian {{ $trip->jumlah_hari ?? 3 }} Hari @ Rp. 370.000</td>
                <td>Rp &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; 1.110.000</td>
            </tr>
            <tr>
                <td class="text-center">2</td>
                <td>Uang Transport</td>
                <td>Rp &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;-</td>
            </tr>
            <tr>
                <td class="text-center">3</td>
                <td>Uang Representatif</td>
                <td>Rp &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;-</td>
            </tr>
            <tr class="font-bold">
                <td colspan="2" class="text-center">Jumlah</td>
                <td>Rp &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; 1.110.000</td>
            </tr>
        </tbody>
    </table>

    <ol start="2" style="margin-top: 15px; padding-left: 20px;">
        <li>Jumlah uang tersebut pada angka 1 diatas benar-benar dikeluarkan untuk pelaksanaan perjalanan dinas dimaksud dan apabila dikemudian hari terdapat kelebihan atas pembayaran, kami bersedia untuk menyetorkan kelebihan tersebut ke kas Negara.</li>
    </ol>

    <p style="margin-top: 15px;">Demikian pernyataan ini kami buat dengan sebenarnya, untuk dipergunakan sebagaimana mestinya.</p>

    <div style="margin-top: 30px; width: 100%;">
        <div style="float: left; width: 45%; text-align: center;">
            <p>Mengetahui / Menyetujui :<br>Pejabat Pembuat Komitmen</p>
            <div style="height: 60px;"></div>
            <p class="font-bold" style="text-decoration: underline;">Abraham Hariyanto, S.H., M.H</p>
            <p>NIP. 198104052005011001</p>
        </div>
        <div style="float: right; width: 45%; text-align: center;">
            <p>Palu, &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;{{ date('F Y') }}<br>Pejabat Negara/ Pegawai Negeri</p>
            <div style="height: 60px;"></div>
            <p class="font-bold" style="text-decoration: underline;">{{ $trip->user->name ?? 'Indra Ds Gommo' }}</p>
            <p>NIP. {{ $trip->user->nip ?? '198401272005011002' }}</p>
        </div>
        <div style="clear: both;"></div>
    </div>
</body>
</html>
