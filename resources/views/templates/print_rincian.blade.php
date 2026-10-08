<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rincian Biaya Perjalanan Dinas - {{ $trip->nomor_surat }}</title>
    <style>
        @page { size: A4 portrait; margin: 15mm 20mm; }
        body { font-family: "Times New Roman", Times, serif; font-size: 11pt; line-height: 1.35; color: #000; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .font-bold { font-weight: bold; }
        .table-data { width: 100%; border-collapse: collapse; margin-top: 10px; }
        .table-data th, .table-data td { border: 1px solid #000; padding: 5px 8px; font-size: 10pt; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body>
    <div class="no-print" style="background: #f1f5f9; padding: 12px; margin-bottom: 20px; border-radius: 8px;">
        <button onclick="window.print()" style="padding: 8px 16px; background: #0284c7; color: #fff; border: none; border-radius: 6px; cursor: pointer; font-weight: bold;">Cetak Dokumen (Print/PDF)</button>
    </div>

    <div>
        <p class="font-bold" style="margin: 0;">KEMENTERIAN HUKUM R.I.</p>
        <p class="font-bold" style="margin: 0;">KANTOR WILAYAH SULAWESI TENGAH</p>
    </div>

    <h4 class="text-center font-bold" style="letter-spacing: 1px; margin: 18px 0 12px 0;">RINCIAN BIAYA PERJALANAN DINAS</h4>

    <table style="width: 100%; margin-bottom: 10px; font-size: 10pt;">
        <tr>
            <td style="width: 25%;">Lampiran SPD Nomor</td>
            <td style="width: 2%;">:</td>
            <td>{{ $trip->nomor_surat ?? '-' }}</td>
        </tr>
        <tr>
            <td>Tanggal</td>
            <td>:</td>
            <td>{{ $trip->tanggal_berangkat ? \Carbon\Carbon::parse($trip->tanggal_berangkat)->translatedFormat('d F Y') : date('d F Y') }}</td>
        </tr>
    </table>

    <table class="table-data">
        <thead>
            <tr style="background: #f8fafc;">
                <th style="width: 6%;">No.</th>
                <th style="width: 44%;">Perincian Biaya</th>
                <th style="width: 25%;">Jumlah (Rp.)</th>
                <th style="width: 25%;">Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @forelse($trip->budgets as $index => $budget)
                @php
                    $biaya = ($budget->realisasi_biaya && $budget->realisasi_biaya > 0) ? $budget->realisasi_biaya : $budget->estimasi_biaya;
                @endphp
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>
                        <strong>{{ $budget->kategori }}</strong>
                        @if($budget->keterangan)
                            <br><span style="font-size: 9pt; color: #333;">{{ $budget->keterangan }}</span>
                        @endif
                    </td>
                    <td class="text-right">
                        Rp {{ number_format($biaya, 0, ',', '.') }}
                    </td>
                    <td></td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center" style="font-style: italic; color: #666;">
                        Rincian anggaran belum diinput pada perjalanan dinas ini.
                    </td>
                </tr>
            @endforelse
            <tr class="font-bold">
                <td colspan="2" class="text-center">Jumlah</td>
                <td class="text-right">
                    Rp {{ number_format($totalBiaya ?? 0, 0, ',', '.') }}
                </td>
                <td></td>
            </tr>
        </tbody>
    </table>

    <p style="margin: 10px 0 20px 0; font-size: 10pt;">
        <strong>Terbilang :</strong> <em>{{ $terbilang ?? '-' }}</em>
    </p>

    <!-- Tanda Tangan Bendahara & Penerima -->
    <div style="width: 100%; margin-bottom: 25px;">
        <div style="float: left; width: 45%; text-align: center;">
            <p style="margin: 0;">Telah dibayarkan sejumlah</p>
            <p class="font-bold" style="margin: 3px 0 10px 0;">Rp {{ number_format($totalBiaya ?? 0, 0, ',', '.') }}</p>
            <p style="margin: 0;">Bendahara Pengeluaran</p>
            <div style="height: 50px;"></div>
            <p class="font-bold" style="text-decoration: underline; margin: 0;">Aprianto B., S.H.</p>
            <p style="margin: 0;">NIP. 199304052012121001</p>
        </div>
        <div style="float: right; width: 45%; text-align: center;">
            <p style="margin: 0;">Palu, &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;{{ date('F Y') }}</p>
            <p style="margin: 0;">Telah menerima jumlah uang sebesar</p>
            <p class="font-bold" style="margin: 3px 0 10px 0;">Rp {{ number_format($totalBiaya ?? 0, 0, ',', '.') }}</p>
            <p style="margin: 0;">Yang menerima</p>
            <div style="height: 50px;"></div>
            <p class="font-bold" style="text-decoration: underline; margin: 0;">{{ $trip->user->name ?? 'Pegawai Pelaksana' }}</p>
            <p style="margin: 0;">NIP. {{ $trip->user->nip ?? '-' }}</p>
        </div>
        <div style="clear: both;"></div>
    </div>

    <!-- Perhitungan SPD Rampung -->
    <div style="border-top: 1px dashed #000; padding-top: 12px;">
        <h5 class="text-center font-bold" style="margin: 0 0 8px 0;">PERHITUNGAN SPD RAMPUNG</h5>
        <table style="width: 50%; float: left; font-size: 10pt;">
            <tr>
                <td>Ditetapkan sejumlah</td>
                <td>: Rp</td>
                <td class="text-right">{{ number_format($totalBiaya ?? 0, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td>Yang telah dibayarkan</td>
                <td>: Rp</td>
                <td class="text-right">{{ number_format($totalBiaya ?? 0, 0, ',', '.') }}</td>
            </tr>
            <tr class="font-bold">
                <td>Sisa Kurang/ Lebih</td>
                <td>: Rp</td>
                <td class="text-right">-</td>
            </tr>
        </table>
        <div style="float: right; width: 45%; text-align: center;">
            <p style="margin: 0;">Pejabat Pembuat Komitmen</p>
            <div style="height: 50px;"></div>
            <p class="font-bold" style="text-decoration: underline; margin: 0;">Abraham Hariyanto, S.H., M.H</p>
            <p style="margin: 0;">NIP. 198104052005011001</p>
        </div>
        <div style="clear: both;"></div>
    </div>
</body>
</html>
