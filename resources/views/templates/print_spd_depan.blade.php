<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Surat Perjalanan Dinas (SPD) - {{ $trip->nomor_surat }}</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 12mm 15mm;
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
            background-color: #fff;
            margin: 0;
            padding: 0;
        }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .font-bold { font-weight: bold; }

        /* Container Kop Atas */
        .kop-wrapper {
            position: relative;
            margin-bottom: 8px;
            min-height: 95px;
        }

        .instansi-left {
            position: absolute;
            left: 0;
            top: 0;
            width: 48%;
            font-size: 9pt;
            line-height: 1.25;
        }

        .garuda-center {
            text-align: center;
            margin: 0 auto;
            width: 100%;
        }

        .garuda-center img {
            width: 58px;
            height: auto;
            display: block;
            margin: 0 auto 3px auto;
        }

        .meta-right {
            position: absolute;
            right: 0;
            top: 0;
            width: 45%;
            font-size: 9pt;
        }
        .meta-right table { width: 100%; border-collapse: collapse; }
        .meta-right td { padding: 1px 2px; vertical-align: top; }

        .clear { clear: both; }

        .table-spd {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        .table-spd th, .table-spd td {
            border: 1px solid #000;
            padding: 4.5px 6px;
            vertical-align: top;
        }
        .sub-table {
            width: 100%;
            border-collapse: collapse;
        }
        .sub-table td {
            border: none;
            padding: 2px 0;
        }
        .ttd-box {
            margin-top: 20px;
            float: right;
            width: 48%;
            text-align: center;
            font-size: 10pt;
        }
        @media print {
            .no-print { display: none !important; }
        }
    </style>
</head>
<body>
    <div class="no-print" style="background: #f1f5f9; padding: 10px; margin-bottom: 15px; border-radius: 8px;">
        <button onclick="window.print()" style="padding: 6px 16px; background: #0284c7; color: #fff; border: none; border-radius: 6px; cursor: pointer; font-weight: bold; font-size: 12px;">Cetak Dokumen SPD (Print / PDF)</button>
    </div>

    <!-- KOP RESMI SPD LEMBAR DEPAN -->
    <div class="kop-wrapper">
        <!-- Kiri: Satker Kemenkumham Sulteng -->
        <div class="instansi-left">
            <p class="font-bold" style="margin: 0;">KEMENTERIAN HUKUM R.I.</p>
            <p class="font-bold" style="margin: 0;">KANTOR WILAYAH SULAWESI TENGAH</p>
            <p style="margin: 0; font-size: 8pt; color: #333;">Jalan Dewi Sartika No. 23 Palu Selatan</p>
        </div>

        <!-- Kanan: Nomor & Lembar SPD -->
        <div class="meta-right">
            <table>
                <tr>
                    <td style="width: 32%;">Lembar ke</td>
                    <td style="width: 5%;">:</td>
                    <td>.........................................</td>
                </tr>
                <tr>
                    <td>Kode No.</td>
                    <td>:</td>
                    <td>.........................................</td>
                </tr>
                <tr>
                    <td>Nomor</td>
                    <td>:</td>
                    <td class="font-bold">{{ $trip->nomor_surat ?? 'W.24-UM.01.01-727 TAHUN 2026' }}</td>
                </tr>
            </table>
        </div>

        <!-- Tengah: Lambang Garuda & Teks Menteri Keuangan RI -->
        <div class="garuda-center">
            <img src="{{ asset('images/garuda.png') }}" alt="Lambang Garuda Pancasila">
            <p class="font-bold" style="margin: 0; font-size: 10pt; letter-spacing: 0.5px;">MENTERI KEUANGAN</p>
            <p class="font-bold" style="margin: 0; font-size: 10pt; letter-spacing: 0.5px;">REPUBLIK INDONESIA</p>
        </div>
    </div>
    <div class="clear"></div>

    <h4 class="text-center font-bold" style="letter-spacing: 1px; margin: 12px 0 10px 0;">SURAT PERJALANAN DINAS</h4>

    <!-- 10 Butir Isian Baku SPD -->
    <table class="table-spd">
        <tr>
            <td style="width: 4%;" class="text-center">1.</td>
            <td style="width: 40%;">Pejabat Pembuat Komitmen</td>
            <td style="width: 56%;" class="font-bold">Abraham Hariyanto, S.H., M.H</td>
        </tr>
        <tr>
            <td class="text-center">2.</td>
            <td>Nama / NIP Pegawai yang melaksanakan perjalanan dinas</td>
            <td>
                <strong>{{ $trip->user->name ?? 'Pegawai Pelaksana' }}{{ $trip->user->gelar ? ', '.$trip->user->gelar : '' }}</strong><br>
                NIP. {{ $trip->user->nip ?? '-' }}
            </td>
        </tr>
        <tr>
            <td class="text-center">3.</td>
            <td>
                a. Pangkat dan Golongan menurut GPNS<br>
                b. Jabatan<br>
                c. Tingkat Biaya Perjalanan Dinas
            </td>
            <td>
                a. {{ $trip->user->golongan ?? 'Penata Muda (III/a)' }}<br>
                b. {{ $trip->user->jabatan ?? 'Pengelola Layanan Operasional' }}<br>
                c. C
            </td>
        </tr>
        <tr>
            <td class="text-center">4.</td>
            <td>Maksud Perjalanan Dinas</td>
            <td>{{ $trip->maksud_tujuan }}</td>
        </tr>
        <tr>
            <td class="text-center">5.</td>
            <td>Alat Angkut yang Dipergunakan</td>
            <td>{{ $trip->moda_transportasi ?? 'Kendaraan dinas / operasional' }}</td>
        </tr>
        <tr>
            <td class="text-center">6.</td>
            <td>
                a. Tempat Berangkat<br>
                b. Tempat Tujuan
            </td>
            <td>
                a. {{ $trip->asal_kota ?? 'Palu' }}<br>
                b. {{ $trip->tujuan_kota }}
            </td>
        </tr>
        <tr>
            <td class="text-center">7.</td>
            <td>
                a. Lama Perjalanan Dinas<br>
                b. Tanggal Berangkat<br>
                c. Tanggal Harus Kembali / Tiba di Tempat Baru
            </td>
            <td>
                a. {{ $trip->jumlah_hari ?? 3 }} Hari<br>
                b. {{ $trip->tanggal_berangkat ? \Carbon\Carbon::parse($trip->tanggal_berangkat)->translatedFormat('d F Y') : '-' }}<br>
                c. {{ $trip->tanggal_kembali ? \Carbon\Carbon::parse($trip->tanggal_kembali)->translatedFormat('d F Y') : '-' }}
            </td>
        </tr>
        <tr>
            <td class="text-center">8.</td>
            <td>
                Pengikut : Nama
            </td>
            <td>
                <table class="sub-table">
                    <tr>
                        <td style="width: 45%;"><strong>Nama</strong></td>
                        <td style="width: 25%;"><strong>Tanggal Lahir</strong></td>
                        <td style="width: 30%;"><strong>Keterangan</strong></td>
                    </tr>
                    @php
                        $members = $trip->members->where('user_id', '!=', $trip->user_id);
                    @endphp
                    @forelse($members as $m)
                    <tr>
                        <td>{{ $m->user->name ?? '-' }}</td>
                        <td>-</td>
                        <td>{{ $m->peran ?? 'Anggota' }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td>-</td>
                        <td>-</td>
                        <td>-</td>
                    </tr>
                    @endforelse
                </table>
            </td>
        </tr>
        <tr>
            <td class="text-center">9.</td>
            <td>
                Pembebanan Anggaran :<br>
                a. Instansi<br>
                b. Mata Anggaran
            </td>
            <td>
                a. Kantor Wilayah Kementerian Hukum Sulawesi Tengah<br>
                b. 7110.BAH.001.58.A.524111 Anggaran : DIPA Kantor Wilayah
            </td>
        </tr>
        <tr>
            <td class="text-center">10.</td>
            <td>Keterangan Lain - Lain</td>
            <td>-</td>
        </tr>
    </table>

    <!-- Tanda Tangan PPK -->
    <div class="ttd-box">
        <table style="width: 100%; border-collapse: collapse; text-align: left;">
            <tr>
                <td style="width: 35%;">Dikeluarkan di</td>
                <td style="width: 5%;">:</td>
                <td>{{ $trip->asal_kota ?? 'Palu' }}</td>
            </tr>
            <tr>
                <td>Pada Tanggal</td>
                <td>:</td>
                <td>{{ $trip->tanggal_berangkat ? \Carbon\Carbon::parse($trip->tanggal_berangkat)->translatedFormat('d F Y') : date('d F Y') }}</td>
            </tr>
        </table>

        <p style="margin: 15px 0 0 0; text-align: center;">PEJABAT PEMBUAT KOMITMEN,</p>
        <div style="height: 55px;"></div>
        <p class="font-bold" style="text-decoration: underline; margin: 0; text-align: center;">Abraham Hariyanto, S.H., M.H</p>
        <p style="margin: 0; text-align: center;">NIP. 198104052005011001</p>
    </div>
    <div class="clear"></div>
</body>
</html>
