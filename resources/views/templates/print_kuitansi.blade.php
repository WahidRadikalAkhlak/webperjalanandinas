<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kuitansi Perjalanan Dinas</title>
    <style>
        @page { size: A4 portrait; margin: 20mm; }
        body { font-family: "Times New Roman", Times, serif; font-size: 12pt; line-height: 1.5; color: #000; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .font-bold { font-weight: bold; }
        .header-box { margin-bottom: 25px; }
        .header-box p { margin: 2px 0; }
        .table-data { width: 100%; border-collapse: collapse; margin-top: 15px; }
        .table-data td { padding: 4px 6px; vertical-align: top; }
        .w-25 { width: 25%; }
        .w-3 { width: 3%; }
        .ttd-box { margin-top: 40px; float: right; width: 45%; text-align: center; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body>
    <div class="no-print" style="background: #f1f5f9; padding: 12px; margin-bottom: 20px; border-radius: 8px;">
        <button onclick="window.print()" style="padding: 8px 16px; background: #0284c7; color: #fff; border: none; border-radius: 6px; cursor: pointer; font-weight: bold;">Cetak / Simpan PDF</button>
    </div>

    <div style="font-size: 9pt; text-align: right; margin-bottom: 20px;">
        LAMPIRAN VI<br>
        KEPUTUSAN MENTERI KEUANGAN NOMOR 07/KMK.02/2008 TENTANG PERJALANAN DINAS JABATAN
    </div>

    <div class="header-box">
        <p class="font-bold">KEMENTERIAN HUKUM R.I.</p>
        <p class="font-bold">KANTOR WILAYAH SULAWESI TENGAH</p>
        <div style="float: right; text-align: left; width: 50%;">
            <p>Beban MAK : 7121.BMA.001.052.0C.524111</p>
            <p>Nomor Bukti : -</p>
            <p>Tahun Anggaran : {{ date('Y') }}</p>
        </div>
        <div style="clear: both;"></div>
    </div>

    <h3 class="text-center font-bold" style="letter-spacing: 2px; margin: 30px 0;">KUITANSI</h3>

    <table class="table-data">
        <tr>
            <td class="w-25">Sudah Terima Dari</td>
            <td class="w-3">:</td>
            <td class="font-bold">KUASA PENGGUNA ANGGARAN KANTOR WILAYAH KEMENTERIAN HUKUM SULAWESI TENGAH</td>
        </tr>
        <tr>
            <td>Uang Sebesar</td>
            <td>:</td>
            <td class="font-bold">Rp {{ number_format($trip->budgets->sum('estimasi_biaya') > 0 ? $trip->budgets->sum('estimasi_biaya') : 2810000, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td>Untuk Pembayaran</td>
            <td>:</td>
            <td>
                Pembayaran Lunas Biaya Perjalanan Dinas Ke {{ $trip->tujuan_kota ?? 'Morowali' }} Untuk Melaksanakan {{ $trip->maksud_tujuan ?? 'Penguatan Tugas Dan Fungsi Layanan' }}, selama {{ $trip->jumlah_hari ?? 3 }} hari mulai Tanggal {{ $trip->tanggal_berangkat ?? '2026-09-09' }} s.d {{ $trip->tanggal_kembali ?? '2026-09-11' }}
            </td>
        </tr>
        <tr><td colspan="3" style="height: 15px;"></td></tr>
        <tr>
            <td>Berdasarkan SPD</td>
            <td>:</td>
            <td>Pejabat Pembuat Komitmen Kementerian Hukum Sulawesi Tengah</td>
        </tr>
        <tr>
            <td>Nomor</td>
            <td>:</td>
            <td>{{ $trip->nomor_surat ?? 'W.24-UM.01.01-2901 TAHUN 2026' }}</td>
        </tr>
        <tr>
            <td>Tanggal</td>
            <td>:</td>
            <td>{{ $trip->tanggal_berangkat ?? date('d F Y') }}</td>
        </tr>
        <tr>
            <td>Untuk Perjalanan Dari</td>
            <td>:</td>
            <td>{{ $trip->asal_kota ?? 'Palu' }} Ke {{ $trip->tujuan_kota ?? 'Morowali' }}</td>
        </tr>
        <tr><td colspan="3" style="height: 10px;"></td></tr>
        <tr>
            <td class="font-bold">TERBILANG</td>
            <td>:</td>
            <td class="font-bold" style="font-style: italic;">Dua Juta Delapan Ratus Sepuluh Ribu Rupiah</td>
        </tr>
    </table>

    <div class="ttd-box">
        <p>Palu, {{ date('d F Y') }}<br>Yang menerima</p>
        <div style="height: 70px;"></div>
        <p class="font-bold" style="text-decoration: underline;">{{ $trip->user->name ?? 'Mohammad Ali' }}</p>
        <p>NIP. {{ $trip->user->nip ?? '198601272010122001' }}</p>
    </div>
</body>
</html>
