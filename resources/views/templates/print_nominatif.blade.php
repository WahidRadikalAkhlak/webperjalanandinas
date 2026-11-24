<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Nominatif Perjadin - {{ $trip->nomor_surat }}</title>
    <style>
        @page {
            size: A4 landscape;
            margin: 8mm 10mm;
        }

        * {
            box-sizing: border-box;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 8pt;
            line-height: 1.25;
            color: #000;
            background: #fff;
            margin: 0;
            padding: 0;
        }

        .header-meta {
            width: 100%;
            border-collapse: collapse;
            font-size: 7.5pt;
            margin-bottom: 8px;
        }

        .header-meta td {
            vertical-align: top;
            padding: 1px 0;
        }

        .title-block {
            text-align: center;
            font-weight: bold;
            font-size: 9.5pt;
            margin: 6px 0 10px 0;
            text-transform: uppercase;
        }

        .table-nominatif {
            width: 100%;
            border-collapse: collapse;
            font-size: 7.2pt;
        }

        .table-nominatif th,
        .table-nominatif td {
            border: 1px solid #000;
            padding: 3px 2px;
            vertical-align: middle;
        }

        .table-nominatif th {
            text-align: center;
            font-weight: bold;
            background-color: #fff;
        }

        .ttd-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
            font-size: 8pt;
            page-break-inside: avoid;
        }

        .ttd-table td {
            width: 40%;
            vertical-align: top;
            text-align: center;
        }

        .ttd-space {
            height: 45px;
        }

        /* Panel Form Input Manual (Hanya Tampil di Layar, Hilang Saat Print) */
        .no-print {
            background: #f8fafc;
            border: 1px solid #cbd5e1;
            padding: 12px 16px;
            margin-bottom: 16px;
            border-radius: 10px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        }

        .no-print input {
            font-size: 11px;
            padding: 4px 8px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            outline: none;
        }

        @media print {
            .no-print { display: none !important; }
            body { background: transparent; }
        }
    </style>
</head>
<body>

    <!-- ========================================================
         PANEL INPUT MANUAL REKENING (TIDAK IKUT TERCETAK)
         ======================================================== -->
    <div class="no-print">
        <form method="POST" action="{{ route('templates.print.nominatif', $trip->id) }}" id="formBank">
            @csrf
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px; border-bottom: 1px solid #e2e8f0; padding-bottom: 6px;">
                <div>
                    <strong style="font-size: 13px; color: #1e293b;">Input Manual Rekening Bank Pelaksana Perjadin</strong>
                    <p style="margin: 2px 0 0 0; font-size: 11px; color: #64748b;">Ketik nama bank, nama pemilik rekening, dan no rekening masing-masing pegawai di bawah ini, lalu klik Update.</p>
                </div>
                <div style="display: flex; gap: 8px;">
                    <button type="submit" style="padding: 6px 14px; background: #059669; color: #fff; border: none; border-radius: 6px; cursor: pointer; font-size: 11px; font-weight: bold;">
                        Update Data Tabel
                    </button>
                    <button type="button" onclick="window.print()" style="padding: 6px 16px; background: #0284c7; color: #fff; border: none; border-radius: 6px; cursor: pointer; font-size: 11px; font-weight: bold;">
                        Cetak Dokumen (Print / PDF)
                    </button>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 10px;">
                @foreach($personilList as $idx => $p)
                <div style="background: #fff; border: 1px solid #e2e8f0; border-radius: 8px; padding: 8px; font-size: 11px;">
                    <strong style="color: #0f172a; display: block; margin-bottom: 4px;">{{ $idx + 1 }}. {{ $p->name }}</strong>
                    <div style="display: flex; flex-direction: column; gap: 4px;">
                        <input type="text" name="bank[{{ $p->id }}]"
                               value="{{ $inputBank[$p->id] ?? '' }}"
                               placeholder="Nama Bank (Contoh: Bank Syariah Indonesia)">
                        <input type="text" name="nama_rekening[{{ $p->id }}]"
                               value="{{ $inputNamaRek[$p->id] ?? '' }}"
                               placeholder="Nama Rekening Penerima">
                        <input type="text" name="no_rekening[{{ $p->id }}]"
                               value="{{ $inputNoRek[$p->id] ?? '' }}"
                               placeholder="Nomor Rekening">
                    </div>
                </div>
                @endforeach
            </div>
        </form>
    </div>

    <!-- ========================================================
         FORMAT NASKAH FISIK BAKU SESUAI LAMPIRAN RESMI KANWIL
         ======================================================== -->

    <!-- Header Instansi Kiri & Kode Rekening Kanan -->
    <table class="header-meta">
        <tr>
            <td style="width: 14%;">Kementerian / Lembaga</td>
            <td style="width: 1%;">:</td>
            <td style="width: 45%;">Hukum (013)</td>
            <td style="width: 16%;">No. Bukti</td>
            <td style="width: 1%;">:</td>
            <td>-</td>
        </tr>
        <tr>
            <td>Unit Organisasi</td>
            <td>:</td>
            <td>Direktorat Jenderal Administrasi Hukum Umum (04)</td>
            <td>Tahun Anggaran</td>
            <td>:</td>
            <td>{{ date('Y') }}</td>
        </tr>
        <tr>
            <td>Kantor / Satuan Kerja</td>
            <td>:</td>
            <td>Kantor Wilayah Kementerian Hukum Palu (692068)</td>
            <td>MAK</td>
            <td>:</td>
            <td>524111</td>
        </tr>
    </table>

    <!-- Judul Dokumen -->
    <div class="title-block">
        DAFTAR NOMINATIF PERJALANAN DINAS<br>
        KEGIATAN {{ strtoupper($trip->maksud_tujuan) }}<br>
        SESUAI SURAT PERINTAH NOMOR: {{ $trip->nomor_surat }} TANGGAL {{ \Carbon\Carbon::parse($trip->tanggal_berangkat ?? now())->isoFormat('D MMMM Y') }}
    </div>

    <!-- Tabel Matriks 18 Kolom Sesuai Fisik Asli -->
    <table class="table-nominatif">
        <thead>
            <tr>
                <th rowspan="2" style="width: 2%;">No</th>
                <th rowspan="2" style="width: 13%;">Nama Pegawai / NIP</th>
                <th rowspan="2" style="width: 3%;">Gol.<br>Ruang</th>
                <th rowspan="2" style="width: 8%;">Jabatan</th>
                <th rowspan="2" style="width: 6%;">Tujuan</th>
                <th rowspan="2" style="width: 5%;">Tanggal<br>Berangkat</th>
                <th rowspan="2" style="width: 5%;">Tanggal<br>Kembali</th>
                <th colspan="2" style="width: 6%;">Lama</th>
                <th colspan="7" style="width: 36%;">Jumlah Uang</th>
                <th rowspan="2" style="width: 16%;">Nama Bank, Nama dan Nomor Rekening</th>
            </tr>
            <tr>
                <!-- Sub Kolom Lama -->
                <th style="width: 3%;">Perjalanan<br>Dinas</th>
                <th style="width: 3%;">Lama<br>Menginap</th>
                <!-- Sub Kolom Jumlah Uang -->
                <th style="width: 5%;">Tiket PP</th>
                <th style="width: 5%;">Taksi</th>
                <th style="width: 5%;">Taksi Daerah</th>
                <th style="width: 5%;">Transport<br>Darat</th>
                <th style="width: 5%;">Uang Harian</th>
                <th style="width: 5%;">Biaya<br>Penginapan</th>
                <th style="width: 5%;">Uang<br>Representasi</th>
                <th style="width: 6%;">Jumlah</th>
            </tr>
            <tr style="background-color: #f1f5f9; font-size: 6.5pt;">
                <th>1</th>
                <th>2</th>
                <th>3</th>
                <th>4</th>
                <th>5</th>
                <th>6</th>
                <th>7</th>
                <th>8</th>
                <th>9</th>
                <th>10</th>
                <th>11</th>
                <th>12</th>
                <th>13</th>
                <th>14</th>
                <th>15</th>
                <th>16</th>
                <th>17</th>
                <th>18</th>
            </tr>
        </thead>
        <tbody>
            @php
                $lamaDinas = (int) ($trip->jumlah_hari ?: 1);
                $lamaInap = max(0, $lamaDinas - 1);
                $sumTransport = 0;
                $sumHarian = 0;
                $sumHotel = 0;
                $sumLainnya = 0;
                $sumTotal = 0;
            @endphp

            @forelse($personilList as $idx => $p)
                @php
                    $sumTransport += $transport;
                    $sumHarian += $harian;
                    $sumHotel += $hotel;
                    $sumLainnya += $lainnya;
                    $sumTotal += $totalPerOrang;

                    // Awalnya kosong, hanya terisi setelah form disubmit ($inputBank, $inputNamaRek, $inputNoRek)
                    $bankVal = $inputBank[$p->id] ?? '';
                    $namaRekVal = $inputNamaRek[$p->id] ?? '';
                    $noRekVal = $inputNoRek[$p->id] ?? '';
                @endphp
            <tr>
                <td style="text-align: center;">{{ $idx + 1 }}</td>
                <td>
                    <strong>{{ $p->name }}{{ $p->gelar ? ', '.$p->gelar : '' }}</strong><br>
                    <span style="font-size: 6.5pt; color: #333;">NIP. {{ $p->nip ?? '-' }}</span>
                </td>
                <td style="text-align: center;">{{ $p->golongan ?? '-' }}</td>
                <td>{{ $p->jabatan ?? '-' }}</td>
                <td style="text-align: center;">{{ $trip->tujuan_kota }}</td>
                <td style="text-align: center;">{{ \Carbon\Carbon::parse($trip->tanggal_berangkat ?? now())->format('d/m/Y') }}</td>
                <td style="text-align: center;">{{ \Carbon\Carbon::parse($trip->tanggal_kembali ?? now())->format('d/m/Y') }}</td>
                <td style="text-align: center;">{{ $lamaDinas }} Hari</td>
                <td style="text-align: center;">{{ $lamaInap }} Malam</td>
                <!-- Biaya Riil -->
                <td style="text-align: right;">-</td>
                <td style="text-align: right;">-</td>
                <td style="text-align: right;">-</td>
                <td style="text-align: right;">{{ $transport > 0 ? number_format($transport, 0, ',', '.') : '-' }}</td>
                <td style="text-align: right;">{{ $harian > 0 ? number_format($harian, 0, ',', '.') : '-' }}</td>
                <td style="text-align: right;">{{ $hotel > 0 ? number_format($hotel, 0, ',', '.') : '-' }}</td>
                <td style="text-align: right;">{{ $lainnya > 0 ? number_format($lainnya, 0, ',', '.') : '-' }}</td>
                <td style="text-align: right; font-weight: bold;">{{ number_format($totalPerOrang, 0, ',', '.') }}</td>
                <!-- Kolom 18 Rekening Bank Manual -->
                <td style="line-height: 1.2;">
                    @if($bankVal !== '' || $namaRekVal !== '' || $noRekVal !== '')
                        <strong>{{ $bankVal }}</strong><br>
                        {{ $namaRekVal }}<br>
                        <span style="font-family: monospace; font-size: 7pt;">{{ $noRekVal }}</span>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="18" style="text-align: center; color: #666; padding: 10px;">Belum ada personil pelaksana yang terdaftar.</td>
            </tr>
            @endforelse

            <!-- Baris Jumlah / Total Keseluruhan -->
            <tr style="font-weight: bold; background-color: #fafafa;">
                <td colspan="9" style="text-align: center;">J U M L A H</td>
                <td style="text-align: right;">-</td>
                <td style="text-align: right;">-</td>
                <td style="text-align: right;">-</td>
                <td style="text-align: right;">{{ number_format($sumTransport, 0, ',', '.') }}</td>
                <td style="text-align: right;">{{ number_format($sumHarian, 0, ',', '.') }}</td>
                <td style="text-align: right;">{{ number_format($sumHotel, 0, ',', '.') }}</td>
                <td style="text-align: right;">{{ number_format($sumLainnya, 0, ',', '.') }}</td>
                <td style="text-align: right;">{{ number_format($sumTotal, 0, ',', '.') }}</td>
                <td></td>
            </tr>
        </tbody>
    </table>

    <!-- Tanda Tangan Sesuai Dokumen Fisik Asli -->
    <table class="ttd-table">
        <tr>
            <td>
                Setuju dan Lunas Dibayar :<br>
                Bendahara Pengeluaran
                <div class="ttd-space"></div>
                <strong><u>{{ $bendahara->name }}{{ $bendahara->gelar ? ', '.$bendahara->gelar : '' }}</u></strong><br>
                NIP. {{ $bendahara->nip }}
            </td>
            <td style="width: 20%;"></td>
            <td>
                Palu, &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; {{ \Carbon\Carbon::parse($trip->tanggal_berangkat ?? now())->isoFormat('MMMM Y') }}<br>
                Mengetahui / Menyetujui :<br>
                Pejabat Pembuat Komitmen
                <div class="ttd-space"></div>
                <strong><u>{{ $ppk->name }}{{ $ppk->gelar ? ', '.$ppk->gelar : '' }}</u></strong><br>
                NIP. {{ $ppk->nip }}
            </td>
        </tr>
    </table>

</body>
</html>
