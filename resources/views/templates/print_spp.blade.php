<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lampiran SPP - {{ $trip->nomor_surat }}</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 15mm 20mm;
        }

        * {
            box-sizing: border-box;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 9.5pt;
            line-height: 1.35;
            color: #000;
            background: #fff;
            margin: 0;
            padding: 0;
        }

        .page-sheet {
            min-height: 265mm;
            page-break-after: always;
            position: relative;
        }

        .header-spp {
            text-align: center;
            font-weight: bold;
            font-size: 10.5pt;
            line-height: 1.25;
            margin-bottom: 20px;
        }

        .top-meta {
            display: flex;
            justify-content: space-between;
            font-size: 9pt;
            margin-bottom: 8px;
        }

        .table-coa {
            width: 100%;
            border-collapse: collapse;
            font-size: 8.5pt;
        }

        .table-coa th, .table-coa td {
            border: 1px solid #000;
            padding: 5px 8px;
            vertical-align: middle;
        }

        .table-coa th {
            text-align: center;
            font-weight: bold;
        }

        .ttd-box {
            position: absolute;
            bottom: 30mm;
            right: 0;
            width: 300px;
            text-align: center;
            font-size: 9pt;
        }

        .bsre-footer {
            position: absolute;
            bottom: 5mm;
            left: 0;
            font-size: 7.5pt;
            color: #444;
            font-style: italic;
        }

        @media print {
            .no-print { display: none !important; }
        }
    </style>
</head>
<body>

    <!-- Tombol Cetak -->
    <div class="no-print" style="background: #f1f5f9; padding: 10px 16px; margin-bottom: 14px; border-radius: 8px; display: flex; justify-content: space-between; align-items: center; border: 1px solid #cbd5e1;">
        <span style="font-size: 12px; font-weight: bold;">Lampiran Surat Permintaan Pembayaran (SPP) Perjadin</span>
        <button onclick="window.print()" style="padding: 6px 18px; background: #0284c7; color: #fff; border: none; border-radius: 6px; cursor: pointer; font-weight: bold; font-size: 11px;">
            Cetak Dokumen SPP (2 Halaman)
        </button>
    </div>

    <!-- ========================================================
         HALAMAN 1 : DETAIL COA ANGGARAN (Fisik Lampiran SPP Hal 1)
         ======================================================== -->
    <div class="page-sheet">
        <div style="text-align: right; font-size: 8pt; color: #555; margin-bottom: 4px;">[Kode : PEM001]</div>
        <div class="header-spp">
            KEMENTERIAN HUKUM<br>
            KANTOR WILAYAH KEMENTERIAN HUKUM SULAWESI TENGAH<br>
            LAMPIRAN SURAT PERMINTAAN PEMBAYARAN
        </div>

        <div class="top-meta">
            <div>
                Nomor SPP : 00028T<br>
                Tanggal : {{ \Carbon\Carbon::parse($trip->tanggal_berangkat ?? now())->isoFormat('D-MMMM-Y') }}
            </div>
            <div>
                Halaman : 1 dari 2
            </div>
        </div>

        <table class="table-coa">
            <thead>
                <tr>
                    <th style="width: 6%;">No</th>
                    <th style="width: 68%;">Detail Coa<br><span style="font-weight: normal; font-size: 7.5pt;">Ro.Komp.Subkomp.Item - Uraian</span></th>
                    <th style="width: 26%;">Nilai</th>
                </tr>
            </thead>
            <tbody>
                <tr style="background: #fafafa; font-weight: bold;">
                    <td colspan="3">692068.051.524111.13504BF.7110BAH.D000000001.00000.2.1851.2.000000.000000</td>
                </tr>
                @php $no = 1; @endphp
                @foreach($trip->budgets as $b)
                <tr>
                    <td style="text-align: center;">{{ $no++ }}</td>
                    <td>001.058.0A.00035{{ $no }} - {{ $b->kategori }} ({{ $totalPersonil }} Orang x Rp {{ number_format($b->estimasi_biaya, 0, ',', '.') }})</td>
                    <td style="text-align: right;">{{ number_format($b->estimasi_biaya * $totalPersonil, 2, ',', '.') }}</td>
                </tr>
                @endforeach
                <tr style="font-weight: bold;">
                    <td colspan="2" style="text-align: center;">Jumlah</td>
                    <td style="text-align: right;">{{ number_format($grandTotalTrip, 2, ',', '.') }}</td>
                </tr>
                <tr style="font-weight: bold; background: #fafafa;">
                    <td colspan="2">Jumlah</td>
                    <td style="text-align: right;">{{ number_format($grandTotalTrip, 2, ',', '.') }}</td>
                </tr>
            </tbody>
        </table>

        <div class="ttd-box">
            KOTA PALU<br>
            a.n. Kuasa Pengguna Anggaran<br>
            Pejabat Pembuat Komitmen
            <div style="margin: 12px auto; width: 80px; height: 80px;">
                <img src="https://api.qrserver.com/v1/create-qr-code/?size=90x90&data={{ urlencode(url('/trips/'.$trip->id)) }}" alt="QR TTE BSrE" style="width: 80px; height: 80px;">
            </div>
            <strong><u>{{ $ppk->name }}{{ $ppk->gelar ? ', '.$ppk->gelar : '' }}</u></strong><br>
            NIP. {{ $ppk->nip }}
        </div>

        <div class="bsre-footer">
            Dokumen ini telah ditandatangani menggunakan sertifikat elektronik yang diterbitkan oleh Balai Sertifikasi Elektronik (BSrE), BSSN.
        </div>
    </div>

    <!-- ========================================================
         HALAMAN 2 : LAMPIRAN DAFTAR REKENING BANK PELAKSANA (Fisik Hal 2)
         ======================================================== -->
    <div class="page-sheet" style="page-break-after: auto;">
        <div class="header-spp">
            KEMENTERIAN HUKUM<br>
            KANTOR WILAYAH KEMENTERIAN HUKUM SULAWESI TENGAH<br>
            LAMPIRAN SURAT PERMINTAAN PEMBAYARAN
        </div>

        <div class="top-meta">
            <div>
                Nomor : 00028T<br>
                Tanggal : {{ \Carbon\Carbon::parse($trip->tanggal_berangkat ?? now())->isoFormat('D-MMMM-Y') }}
            </div>
            <div>
                Halaman : 2 dari 2
            </div>
        </div>

        <table class="table-coa">
            <thead>
                <tr>
                    <th style="width: 5%;">No</th>
                    <th style="width: 30%;">Nama Penerima<br>Nomor Rekening<br>NPWP</th>
                    <th style="width: 25%;">Nilai Rupiah</th>
                    <th style="width: 40%;">Nama Bank<br>Nama Rekening Penerima</th>
                </tr>
            </thead>
            <tbody>
                @forelse($personilList as $idx => $p)
                <tr>
                    <td style="text-align: center;">{{ $idx + 1 }}</td>
                    <td>
                        <strong>{{ $p->name }}{{ $p->gelar ? ', '.$p->gelar : '' }}</strong><br>
                        {{ $p->no_rekening ?? '7128204819' }}<br>
                        <span style="font-size: 7.5pt; color: #555;">{{ $p->nip }}</span>
                    </td>
                    <td style="text-align: right; font-weight: bold;">
                        {{ number_format($biayaPerOrang, 2, ',', '.') }}
                    </td>
                    <td>
                        {{ $p->bank ?? 'BANK SYARIAH INDONESIA' }}<br>
                        <strong>{{ $p->name }}</strong>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" style="text-align: center; color: #666;">Data personil belum tercatat.</td>
                </tr>
                @endforelse
                <tr style="font-weight: bold; background: #fafafa;">
                    <td colspan="2" style="text-align: center;">JUMLAH</td>
                    <td style="text-align: right;">{{ number_format($grandTotalTrip, 2, ',', '.') }}</td>
                    <td></td>
                </tr>
            </tbody>
        </table>

        <div class="ttd-box">
            KOTA PALU, {{ \Carbon\Carbon::parse($trip->tanggal_berangkat ?? now())->isoFormat('D MMMM Y') }}<br>
            a.n Kuasa Pengguna Anggaran<br>
            Pejabat Pembuat Komitmen
            <div style="margin: 12px auto; width: 80px; height: 80px;">
                <img src="https://api.qrserver.com/v1/create-qr-code/?size=90x90&data={{ urlencode(url('/trips/'.$trip->id)) }}" alt="QR TTE BSrE" style="width: 80px; height: 80px;">
            </div>
            <strong><u>{{ $ppk->name }}{{ $ppk->gelar ? ', '.$ppk->gelar : '' }}</u></strong><br>
            NIP. {{ $ppk->nip }}
        </div>
    </div>

</body>
</html>
