<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kuitansi Pembayaran Lunas - {{ $pelaksana->name ?? 'Pelaksana' }}</title>
    <style>
        @page { size: A4 portrait; margin: 15mm 20mm; }
        * { box-sizing: border-box; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        body { font-family: Arial, Helvetica, sans-serif; font-size: 10pt; line-height: 1.4; color: #000; background: #fff; margin: 0; padding: 0; }

        .kop-box { display: flex; align-items: center; border-bottom: 2px solid #000; padding-bottom: 6px; margin-bottom: 14px; }
        .kop-logo { width: 70px; text-align: center; }
        .kop-logo img { width: 55px; height: auto; }
        .kop-text { flex: 1; text-align: center; }
        .kop-text h2 { font-size: 10.5pt; font-weight: bold; margin: 0; }
        .kop-text h1 { font-size: 12pt; font-weight: bold; margin: 1px 0; }
        .kop-text p { font-size: 8pt; margin: 0; }

        .meta-kanan { text-align: right; font-size: 9pt; margin-bottom: 10px; }
        .doc-title { text-align: center; font-weight: bold; font-size: 12pt; text-decoration: underline; margin-bottom: 16px; }

        .table-kuitansi { width: 100%; border-collapse: collapse; margin-bottom: 16px; font-size: 10pt; }
        .table-kuitansi td { padding: 4px 0; vertical-align: top; }

        .terbilang-box { background: #f8fafc; border: 1px solid #cbd5e1; padding: 8px 12px; font-style: italic; font-weight: bold; margin-bottom: 16px; }

        .ttd-table { width: 100%; border-collapse: collapse; margin-top: 30px; font-size: 9.5pt; }
        .ttd-table td { width: 50%; text-align: center; vertical-align: top; }
        .ttd-space { height: 60px; }

        @media print { .no-print { display: none !important; } }
    </style>
</head>
<body>

    <div class="no-print" style="background: #f1f5f9; padding: 10px 16px; margin-bottom: 15px; border-radius: 8px; display: flex; justify-content: space-between; align-items: center;">
        <strong style="font-size: 12px;">Kuitansi Pembayaran Lunas</strong>
        <button onclick="window.print()" style="padding: 6px 18px; background: #0284c7; color: #fff; border: none; border-radius: 6px; cursor: pointer; font-weight: bold; font-size: 11px;">Cetak / PDF</button>
    </div>

    <div class="kop-box">
        <div class="kop-logo"><img src="{{ asset('images/pengayoman.png') }}" alt="Logo"></div>
        <div class="kop-text">
            <h2>KEMENTERIAN HUKUM REPUBLIK INDONESIA</h2>
            <h1>KANTOR WILAYAH SULAWESI TENGAH</h1>
            <p>Jalan Dewi Sartika Nomor 23 Palu 94114 &bull; Laman: http://sulteng.kemenkumham.go.id</p>
        </div>
    </div>

    <div class="meta-kanan">
        Tahun Anggaran : {{ date('Y') }}<br>
        Beban MAK : 524111 (Belanja Perjalanan Dinas Jabatan)
    </div>

    <div class="doc-title">KUITANSI PEMBAYARAN LUNAS</div>

    <table class="table-kuitansi">
        <tr>
            <td style="width: 25%;">Sudah Terima Dari</td>
            <td style="width: 3%;">:</td>
            <td><strong>Kuasa Pengguna Anggaran / Pejabat Pembuat Komitmen Kanwil Kemenkumham Sulteng</strong></td>
        </tr>
        <tr>
            <td>Uang Sebesar</td>
            <td>:</td>
            <td><strong style="font-size: 11pt;">Rp {{ number_format($nominal, 0, ',', '.') }}</strong></td>
        </tr>
        <tr>
            <td>Terbilang</td>
            <td>:</td>
            <td><div class="terbilang-box">{{ $terbilang }}</div></td>
        </tr>
        <tr>
            <td>Untuk Pembayaran</td>
            <td>:</td>
            <td style="text-align: justify;">
                Biaya pelaksanaan {{ $trip->maksud_tujuan }} di {{ $trip->tujuan_kota }} selama {{ $trip->jumlah_hari }} hari berdasarkan Surat Tugas Nomor: <strong>{{ $trip->nomor_surat }}</strong> tanggal {{ \Carbon\Carbon::parse($trip->tanggal_berangkat ?? now())->isoFormat('D MMMM Y') }}.
            </td>
        </tr>
    </table>

    <table class="ttd-table">
        <tr>
            <td>
                Mengetahui / Menyetujui :<br>
                Pejabat Pembuat Komitmen,
                <div class="ttd-space"></div>
                <strong><u>{{ $ppk->name }}{{ $ppk->gelar ? ', '.$ppk->gelar : '' }}</u></strong><br>
                NIP. {{ $ppk->nip }}
            </td>
            <td>
                Palu, &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; {{ \Carbon\Carbon::parse($trip->tanggal_kembali ?? now())->isoFormat('MMMM Y') }}<br>
                Yang Menerima Uang,
                <div class="ttd-space"></div>
                <strong><u>{{ $pelaksana->name ?? 'Pelaksana Tugas' }}{{ !empty($pelaksana->gelar) ? ', '.$pelaksana->gelar : '' }}</u></strong><br>
                NIP. {{ $pelaksana->nip ?? '-' }}
            </td>
        </tr>
        <tr>
            <td colspan="2" style="padding-top: 25px;">
                Lunas Dibayar :<br>
                Bendahara Pengeluaran,
                <div class="ttd-space" style="height: 50px;"></div>
                <strong><u>{{ $bendahara->name }}{{ $bendahara->gelar ? ', '.$bendahara->gelar : '' }}</u></strong><br>
                NIP. {{ $bendahara->nip }}
            </td>
        </tr>
    </table>

</body>
</html>
