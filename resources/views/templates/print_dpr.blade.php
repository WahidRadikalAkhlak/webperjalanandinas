<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Pengeluaran Riil (DPR) - {{ $trip->nomor_surat }}</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 12mm 20mm 10mm 20mm;
        }

        * {
            box-sizing: border-box;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        body {
            font-family: "Times New Roman", Times, serif;
            font-size: 10pt;
            line-height: 1.3;
            color: #000;
            background: #fff;
            margin: 0;
            padding: 0;
        }

        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .font-bold { font-weight: bold; }

        .title-dpr {
            text-align: center;
            font-weight: bold;
            font-size: 12pt;
            letter-spacing: 0.5px;
            margin-bottom: 16px;
            text-decoration: underline;
        }

        .table-identitas {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 8px;
            font-size: 10pt;
        }

        .table-identitas td {
            padding: 1.5px 0;
            vertical-align: top;
        }

        .table-anggaran {
            width: 100%;
            border-collapse: collapse;
            margin: 10px 0;
            font-size: 9.5pt;
        }

        .table-anggaran th, .table-anggaran td {
            border: 1px solid #000;
            padding: 4px 6px;
            vertical-align: middle;
        }

        .table-anggaran th {
            text-align: center;
            font-weight: bold;
            background-color: #fff;
        }

        .ttd-container {
            width: 100%;
            margin-top: 20px;
            display: flex;
            justify-content: space-between;
            page-break-inside: avoid;
        }

        .ttd-box {
            width: 45%;
            text-align: center;
            font-size: 10pt;
        }

        @media print {
            .no-print { display: none !important; }
            body { background: transparent; }
        }
    </style>
</head>
<body>

    <!-- Tombol Navigasi & Cetak -->
    <div class="no-print" style="background: #f1f5f9; padding: 10px; margin-bottom: 15px; border-radius: 8px; display: flex; justify-content: space-between; align-items: center;">
        <span style="font-weight: bold; font-size: 13px;">Daftar Pengeluaran Riil (DPR SBM PMK 119/2023)</span>
        <div style="display: flex; gap: 8px;">
            <a href="{{ route('trips.dpr.create', $trip->id) }}" style="padding: 6px 14px; background: #f59e0b; color: #fff; text-decoration: none; border-radius: 6px; font-weight: bold; font-size: 11px;">
                Input / Edit Daftar Riil
            </a>
            <button onclick="window.print()" style="padding: 6px 18px; background: #0284c7; color: #fff; border: none; border-radius: 6px; cursor: pointer; font-weight: bold; font-size: 11px;">
                Cetak Dokumen DPR
            </button>
        </div>
    </div>

    <!-- Judul Dokumen -->
    <div class="title-dpr">
        DAFTAR PENGELUARAN RIIL
    </div>

    <!-- Identitas Pegawai Pelaksana -->
    <p style="margin: 0 0 4px 0;">Yang bertanda tangan di bawah ini :</p>
    <table class="table-identitas">
        <tr>
            <td style="width: 15%;">Nama</td>
            <td style="width: 3%;">:</td>
            <td class="font-bold">{{ $trip->user->name ?? 'Pegawai' }}{{ $trip->user->gelar ? ', ' . $trip->user->gelar : '' }}</td>
        </tr>
        <tr>
            <td>NIP</td>
            <td>:</td>
            <td>{{ $trip->user->nip ?? '-' }}</td>
        </tr>
        <tr>
            <td>Jabatan</td>
            <td>:</td>
            <td>{{ $trip->user->jabatan ?? '-' }}</td>
        </tr>
    </table>

    <!-- Keterangan Dasar SPD -->
    <p style="margin: 6px 0; text-align: justify;">
        Berdasarkan Surat Perjalanan Dinas (SPD) Nomor : <strong>{{ $trip->nomor_surat ?? 'W.24-UM.01.01-697 TAHUN 2026' }}</strong> tanggal {{ \Carbon\Carbon::parse($trip->tanggal_berangkat ?? now())->translatedFormat('d F Y') }}
    </p>

    <p style="margin: 6px 0 2px 0;">Dengan ini menyatakan bahwa :</p>
    <p style="margin: 0 0 6px 0; text-align: justify;">
        1. Biaya transport pegawai dan / biaya penginapan di bawah ini yang tidak dapat diperoleh bukti-bukti pengeluarannya, meliputi :
    </p>

    <!-- Tabel Data Pengeluaran Riil Hasil Inputan Mandiri -->
    <table class="table-anggaran">
        <thead>
            <tr>
                <th style="width: 6%;">No</th>
                <th style="width: 66%;">Uraian</th>
                <th style="width: 28%;">Jumlah</th>
            </tr>
        </thead>
        <tbody>
            @php $totalRiil = 0; @endphp
            @forelse($trip->expenses as $index => $exp)
                @php
                    $nominal = (float) ($exp->nominal ?? $exp->jumlah ?? $exp->biaya ?? 0);
                    $totalRiil += $nominal;
                @endphp
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $exp->uraian }}</td>
                    <td class="text-right">
                        Rp {{ number_format($nominal, 0, ',', '.') }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" class="text-center" style="font-style: italic; color: #666; padding: 12px;">
                        Belum ada rincian pengeluaran riil tanpa bukti kuitansi. <br>
                        <a href="{{ route('trips.dpr.create', $trip->id) }}" class="no-print" style="color: #0284c7; font-weight: bold; text-decoration: underline;">
                            Klik di sini untuk mengisi Formulir DPR
                        </a>
                    </td>
                </tr>
            @endforelse
            @if($trip->expenses && $trip->expenses->count() > 0)
            <tr style="background-color: #fafafa;">
                <td colspan="2" class="text-center font-bold">Jumlah</td>
                <td class="text-right font-bold">
                    Rp {{ number_format($totalRiil, 0, ',', '.') }}
                </td>
            </tr>
            @endif
        </tbody>
    </table>

    <p style="margin: 6px 0; text-align: justify;">
        2. Jumlah uang tersebut pada angka 1 diatas benar-benar dikeluarkan untuk pelaksanaan perjalanan dinas dimaksud dan apabila dikemudian hari terdapat kelebihan atas pembayaran, kami bersedia untuk menyetorkan kelebihan tersebut ke kas Negara.
    </p>

    <p style="margin: 4px 0 12px 0; text-align: justify;">
        Demikian pernyataan ini kami buat dengan sebenarnya, untuk dipergunakan sebagaimana mestinya.
    </p>

    <!-- Tanda Tangan PPK & Pegawai -->
    <div class="ttd-container">
        <!-- Sisi Kiri: PPK -->
        <div class="ttd-box">
            <p style="margin: 0;">Mengetahui / Menyetujui :</p>
            <p style="margin: 0;">Pejabat Pembuat Komitmen</p>
            <div style="height: 50px;"></div>
            <p class="font-bold" style="text-decoration: underline; margin: 0;">Abraham Hariyanto, S.H., M.H</p>
            <p style="margin: 0;">NIP. 198104052005011001</p>
        </div>

        <!-- Sisi Kanan: Pegawai Pelaksana -->
        <div class="ttd-box">
            <p style="margin: 0;">Palu, {{ \Carbon\Carbon::parse($trip->tanggal_kembali ?? now())->translatedFormat('d F Y') }}</p>
            <p style="margin: 0;">Pejabat Negara / Pegawai Negeri</p>
            <div style="height: 50px;"></div>
            <p class="font-bold" style="text-decoration: underline; margin: 0;">{{ $trip->user->name ?? 'Pegawai' }}{{ $trip->user->gelar ? ', ' . $trip->user->gelar : '' }}</p>
            <p style="margin: 0;">NIP. {{ $trip->user->nip ?? '-' }}</p>
        </div>
    </div>

</body>
</html>
