<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lembar Belakang Visum SPD - {{ $trip->nomor_surat }}</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 10mm 15mm 8mm 15mm;
        }

        * {
            box-sizing: border-box;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        body {
            font-family: "Times New Roman", Times, serif;
            font-size: 8.5pt;
            line-height: 1.25;
            color: #000;
            background: #fff;
            margin: 0;
            padding: 0;
        }

        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .font-bold { font-weight: bold; }

        /* Garuda Kop Atas */
        .header-garuda {
            text-align: center;
            margin-bottom: 8px;
        }

        .header-garuda img {
            width: 48px;
            height: auto;
            display: block;
            margin: 0 auto 2px auto;
        }

        .header-garuda p {
            margin: 0;
            font-size: 8.5pt;
            font-weight: bold;
            letter-spacing: 0.5px;
        }

        /* Matriks Tabel Visum */
        .table-visum {
            width: 100%;
            border-collapse: collapse;
            border: 1.5px solid #000;
        }

        .table-visum td {
            border: 1px solid #000;
            vertical-align: top;
            padding: 4px 6px;
            height: 80px; /* Menjaga proporsi penuh 1 lembar A4 */
        }

        .table-field {
            width: 100%;
            border-collapse: collapse;
        }

        .table-field td {
            border: none;
            padding: 1px 0;
            height: auto;
            vertical-align: top;
        }

        .ttd-box-visum {
            text-align: center;
            margin-top: 15px;
            font-size: 8.5pt;
        }

        /* Kotak Catatan & Perhatian Bawah */
        .catatan-box {
            width: 100%;
            border-collapse: collapse;
            border: 1px solid #000;
            border-top: none;
            font-size: 7.5pt;
            line-height: 1.2;
        }

        .catatan-box td {
            border: 1px solid #000;
            padding: 3px 6px;
            vertical-align: top;
        }

        @media print {
            .no-print { display: none !important; }
            body { background: transparent; }
        }
    </style>
</head>
<body>

    <!-- Tombol Cetak -->
    <div class="no-print" style="background: #f1f5f9; padding: 10px; margin-bottom: 12px; border-radius: 8px; display: flex; justify-content: space-between; align-items: center;">
        <div>
            <span style="font-weight: bold; font-size: 13px;">Lembar Visum SPD Belakang (Format Fisik Baku)</span>
            <p style="font-size: 11px; color: #64748b; margin: 1px 0 0 0;">Matriks stempel verifikasi kedatangan dan keberangkatan instansi tujuan</p>
        </div>
        <button onclick="window.print()" style="padding: 7px 18px; background: #0284c7; color: #fff; border: none; border-radius: 6px; cursor: pointer; font-weight: bold; font-size: 11px;">
            Cetak Lembar Visum
        </button>
    </div>

    <!-- Garuda & Kop Kementerian Keuangan RI -->
    <div class="header-garuda">
        <img src="{{ asset('images/garuda.png') }}" alt="Lambang Garuda">
        <p>MENTERI KEUANGAN</p>
        <p>REPUBLIK INDONESIA</p>
    </div>

    <!-- Matriks Kotak Visum Lembar Belakang -->
    <table class="table-visum">
        <!-- BARIS 1: Keberangkatan Awal dari Tempat Kedudukan -->
        <tr>
            <td style="width: 50%;">
                <!-- Sisi Kiri Baris 1 Sengaja Kosong sesuai format baku -->
            </td>
            <td style="width: 50%;">
                <table class="table-field">
                    <tr>
                        <td style="width: 48%;">Berangkat dari<br>(Tempat kedudukan)</td>
                        <td style="width: 4%;">:</td>
                        <td>{{ $trip->asal_kota ?? 'Palu' }}</td>
                    </tr>
                    <tr>
                        <td>Ke</td>
                        <td>:</td>
                        <td>.......................................................</td>
                    </tr>
                    <tr>
                        <td>Pada tanggal</td>
                        <td>:</td>
                        <td>.......................................................</td>
                    </tr>
                </table>
                <div class="ttd-box-visum">
                    <span>Kepala Kantor Wilayah,</span>
                    <div style="height: 35px;"></div>
                    <span class="font-bold">Hendrik Pagiling, S.H., M.H.</span><br>
                    <span>NIP. 197501011999031001</span>
                </div>
            </td>
        </tr>

        <!-- BARIS 2: Kotak Transit / Tujuan 1 -->
        <tr>
            <td>
                <table class="table-field">
                    <tr>
                        <td style="width: 32%;">Tiba di</td>
                        <td style="width: 4%;">:</td>
                        <td>.........................................</td>
                    </tr>
                    <tr>
                        <td>Pada tanggal</td>
                        <td>:</td>
                        <td>.........................................</td>
                    </tr>
                </table>
                <div class="ttd-box-visum" style="margin-top: 30px; font-style: italic; color: #555;">
                    ( .................................................... )
                </div>
            </td>
            <td>
                <table class="table-field">
                    <tr>
                        <td style="width: 32%;">Berangkat dari</td>
                        <td style="width: 4%;">:</td>
                        <td>.........................................</td>
                    </tr>
                    <tr>
                        <td>Ke</td>
                        <td>:</td>
                        <td>.........................................</td>
                    </tr>
                    <tr>
                        <td>Pada tanggal</td>
                        <td>:</td>
                        <td>.........................................</td>
                    </tr>
                </table>
                <div class="ttd-box-visum" style="margin-top: 18px; font-style: italic; color: #555;">
                    ( .................................................... )
                </div>
            </td>
        </tr>

        <!-- BARIS 3: Kotak Transit / Tujuan 2 -->
        <tr>
            <td>
                <table class="table-field">
                    <tr>
                        <td style="width: 32%;">Tiba di</td>
                        <td style="width: 4%;">:</td>
                        <td>.........................................</td>
                    </tr>
                    <tr>
                        <td>Pada tanggal</td>
                        <td>:</td>
                        <td>.........................................</td>
                    </tr>
                </table>
                <div class="ttd-box-visum" style="margin-top: 30px; font-style: italic; color: #555;">
                    ( .................................................... )
                </div>
            </td>
            <td>
                <table class="table-field">
                    <tr>
                        <td style="width: 32%;">Berangkat dari</td>
                        <td style="width: 4%;">:</td>
                        <td>.........................................</td>
                    </tr>
                    <tr>
                        <td>Ke</td>
                        <td>:</td>
                        <td>.........................................</td>
                    </tr>
                    <tr>
                        <td>Pada tanggal</td>
                        <td>:</td>
                        <td>.........................................</td>
                    </tr>
                </table>
                <div class="ttd-box-visum" style="margin-top: 18px; font-style: italic; color: #555;">
                    ( .................................................... )
                </div>
            </td>
        </tr>

        <!-- BARIS 4: Kotak Transit / Tujuan 3 -->
        <tr>
            <td>
                <table class="table-field">
                    <tr>
                        <td style="width: 32%;">Tiba di</td>
                        <td style="width: 4%;">:</td>
                        <td>.........................................</td>
                    </tr>
                    <tr>
                        <td>Pada tanggal</td>
                        <td>:</td>
                        <td>.........................................</td>
                    </tr>
                </table>
                <div class="ttd-box-visum" style="margin-top: 30px; font-style: italic; color: #555;">
                    ( .................................................... )
                </div>
            </td>
            <td>
                <table class="table-field">
                    <tr>
                        <td style="width: 32%;">Berangkat dari</td>
                        <td style="width: 4%;">:</td>
                        <td>.........................................</td>
                    </tr>
                    <tr>
                        <td>Ke</td>
                        <td>:</td>
                        <td>.........................................</td>
                    </tr>
                    <tr>
                        <td>Pada tanggal</td>
                        <td>:</td>
                        <td>.........................................</td>
                    </tr>
                </table>
                <div class="ttd-box-visum" style="margin-top: 18px; font-style: italic; color: #555;">
                    ( .................................................... )
                </div>
            </td>
        </tr>

        <!-- BARIS 5: Kotak Transit / Tujuan 4 -->
        <tr>
            <td>
                <table class="table-field">
                    <tr>
                        <td style="width: 32%;">Tiba di</td>
                        <td style="width: 4%;">:</td>
                        <td>.........................................</td>
                    </tr>
                    <tr>
                        <td>Pada tanggal</td>
                        <td>:</td>
                        <td>.........................................</td>
                    </tr>
                </table>
                <div class="ttd-box-visum" style="margin-top: 30px; font-style: italic; color: #555;">
                    ( .................................................... )
                </div>
            </td>
            <td>
                <table class="table-field">
                    <tr>
                        <td style="width: 32%;">Berangkat dari</td>
                        <td style="width: 4%;">:</td>
                        <td>.........................................</td>
                    </tr>
                    <tr>
                        <td>Ke</td>
                        <td>:</td>
                        <td>.........................................</td>
                    </tr>
                    <tr>
                        <td>Pada tanggal</td>
                        <td>:</td>
                        <td>.........................................</td>
                    </tr>
                </table>
                <div class="ttd-box-visum" style="margin-top: 18px; font-style: italic; color: #555;">
                    ( .................................................... )
                </div>
            </td>
        </tr>

        <!-- BARIS 6: Kepulangan & Pengesahan PPK -->
        <tr>
            <td>
                <table class="table-field">
                    <tr>
                        <td style="width: 45%;">Tiba Kembali<br>(Tempat kedudukan)</td>
                        <td style="width: 4%;">:</td>
                        <td>{{ $trip->asal_kota ?? 'Palu' }}</td>
                    </tr>
                    <tr>
                        <td>Pada Tanggal</td>
                        <td>:</td>
                        <td>.........................................</td>
                    </tr>
                </table>
                <div class="ttd-box-visum" style="margin-top: 10px;">
                    <span>Pejabat Pembuat Komitmen</span>
                    <div style="height: 35px;"></div>
                    <span class="font-bold">Abraham Hariyanto, S.H., M.H.</span><br>
                    <span>NIP. 198104052005011001</span>
                </div>
            </td>
            <td>
                <p style="margin: 0; text-align: justify; font-size: 8pt; line-height: 1.25;">
                    Telah diperiksa, dengan keterangan bahwa perjalanan tersebut, diatas benar dilakukan atas perintahnya dan semata-mata untuk kepentingan jabatan dalam waktu yang sesingkat-singkatnya.
                </p>
                <div class="ttd-box-visum" style="margin-top: 10px;">
                    <span>Pejabat Pembuat Komitmen</span>
                    <div style="height: 35px;"></div>
                    <span class="font-bold">Abraham Hariyanto, S.H., M.H.</span><br>
                    <span>NIP. 198104052005011001</span>
                </div>
            </td>
        </tr>
    </table>

    <!-- Bagian Catatan & Perhatian Bawah -->
    <table class="catatan-box">
        <tr>
            <td style="font-weight: bold; text-decoration: underline; padding-bottom: 2px;">
                CATATAN LAIN-LAIN
            </td>
        </tr>
        <tr>
            <td style="line-height: 1.35; padding-top: 2px;">
                <strong>PERHATIAN :</strong><br>
                PPK yang menerbitkan SPD, Pegawai yang melakukan perjalanan dinas, para pejabat yang mengesahkan tanggal berangkat/tiba, serta bendahara pengeluaran bertanggung jawab berdasarkan peraturan-peraturan Keuangan Negara apabila negara menderita rugi akibat kesalahan, kelalaian dan kealpaannya.
            </td>
        </tr>
    </table>

</body>
</html>
