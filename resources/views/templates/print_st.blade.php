<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Surat Tugas Resmi Kemenkumham</title>
    <style>
        @page { size: A4 portrait; margin: 20mm; }
        body { font-family: "Times New Roman", Times, serif; font-size: 11pt; line-height: 1.4; color: #000; }
        .text-center { text-align: center; }
        .font-bold { font-weight: bold; }
        .table-st { width: 100%; border-collapse: collapse; margin-top: 10px; }
        .table-st td { vertical-align: top; padding: 2px 4px; }
        .table-border { width: 100%; border-collapse: collapse; margin-top: 10px; }
        .table-border th, .table-border td { border: 1px solid #000; padding: 5px; font-size: 10pt; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body>
    <div class="no-print" style="background: #f1f5f9; padding: 12px; margin-bottom: 20px; border-radius: 8px;">
        <button onclick="window.print()" style="padding: 8px 16px; background: #0284c7; color: #fff; border: none; border-radius: 6px; cursor: pointer; font-weight: bold;">Cetak / Simpan PDF</button>
    </div>

    <!-- Kop Surat Resmi -->
    <div class="text-center" style="border-bottom: 2px solid #000; padding-bottom: 8px; margin-bottom: 15px;">
        <p class="font-bold" style="font-size: 12pt; margin: 0;">KEMENTERIAN HUKUM REPUBLIK INDONESIA</p>
        <p class="font-bold" style="font-size: 13pt; margin: 0;">KANTOR WILAYAH SULAWESI TENGAH</p>
        <p style="font-size: 9pt; margin: 0;">Jalan Dewi Sartika Nomor 23 Palu 94114 &bull; Telepon 0451 481205</p>
        <p style="font-size: 9pt; margin: 0;">Laman: sulteng.kemenkum.go.id, Pos-el: kanwilsulteng@kemenkum.go.id</p>
    </div>

    <h4 class="text-center font-bold" style="margin: 0; text-decoration: underline;">SURAT TUGAS</h4>
    <p class="text-center" style="margin: 2px 0 15px 0;">Nomor : {{ $trip->nomor_surat ?? 'W.24-UM.01.01-727' }}</p>

    <p class="text-center font-bold" style="margin-bottom: 15px;">KEPALA KANTOR WILAYAH KEMENTERIAN HUKUM SULAWESI TENGAH,</p>

    <table class="table-st">
        <tr>
            <td style="width: 15%;">Menimbang</td>
            <td style="width: 3%;">:</td>
            <td>
                a. Bahwa dalam rangka {{ $trip->maksud_tujuan ?? 'Kegiatan Koordinasi Layanan Hukum' }} di {{ $trip->tujuan_kota ?? 'Tojo Una-Una' }}, dipandang perlu mengeluarkan surat tugas;<br>
                b. bahwa Pejabat/Pegawai yang namanya tercantum dalam surat tugas ini dipandang cakap dan mampu untuk melaksanakan kegiatan tersebut.
            </td>
        </tr>
        <tr>
            <td>Dasar</td>
            <td>:</td>
            <td>
                1. Undang-Undang Nomor 20 Tahun 2023 tentang Aparatur Sipil Negara;<br>
                2. Peraturan Menteri Hukum Republik Indonesia Nomor 2 Tahun 2024 tentang Organisasi dan Tata Kerja Kantor Wilayah Kementerian Hukum;<br>
                3. Daftar Isian Pelaksanaan Anggaran (DIPA) Kantor Wilayah Tahun {{ date('Y') }}.
            </td>
        </tr>
        <tr><td colspan="3" class="text-center font-bold" style="padding: 10px 0;">MENUGASKAN :</td></tr>
        <tr>
            <td>Kepada</td>
            <td>:</td>
            <td class="font-bold">(daftar nama terlampir)</td>
        </tr>
        <tr>
            <td>Untuk</td>
            <td>:</td>
            <td>
                1. Melaksanakan {{ $trip->maksud_tujuan ?? 'Kegiatan Penugasan Kedinasan' }} di {{ $trip->tujuan_kota ?? 'Kabupaten Tojo Una-Una' }} pada tanggal {{ $trip->tanggal_berangkat ?? '2026-03-02' }} s.d. {{ $trip->tanggal_kembali ?? '2026-03-04' }};<br>
                2. Segala biaya yang timbul dibebankan pada DIPA Kantor Wilayah Kementerian Hukum Sulawesi Tengah;<br>
                3. Membuat laporan hasil pelaksanaan kegiatan setelah selesai melaksanakan tugas.
            </td>
        </tr>
    </table>

    <div style="float: right; width: 45%; text-align: center; margin-top: 25px;">
        <p>Palu, {{ date('d F Y') }}<br>Kepala Kantor Wilayah,</p>
        <div style="margin: 10px 0;">
            <img src="https://api.qrserver.com/v1/create-qr-code/?size=90x90&data=TTE-Sah-Kemenkumham-Sulteng" style="width: 80px; height: 80px;" alt="QR TTE">
        </div>
        <p class="font-bold" style="margin: 0;">{{ $trip->tte_signer_name ?? 'Rakhmat Renaldy' }}</p>
    </div>

    <!-- HALAMAN 2: LAMPIRAN ROMBONGAN -->
    <div style="page-break-before: always; padding-top: 20px;">
        <div style="text-align: right; font-size: 10pt;">
            Lampiran Surat Tugas<br>
            Nomor : {{ $trip->nomor_surat ?? 'W.24-UM.01.01-727' }}<br>
            Tanggal : {{ $trip->tanggal_berangkat ?? date('d F Y') }}
        </div>

        <h4 class="text-center font-bold" style="margin: 20px 0 10px 0;">Daftar Nama Yang Melaksanakan Kegiatan Koordinasi</h4>

        <table class="table-border">
            <thead>
                <tr style="background: #f8fafc;">
                    <th style="width: 5%;">NO.</th>
                    <th style="width: 40%;">NAMA / NIP</th>
                    <th style="width: 25%;">PANGKAT / GOL.</th>
                    <th style="width: 30%;">JABATAN</th>
                </tr>
            </thead>
            <tbody>
                @if(isset($trip->members) && count($trip->members) > 0)
                    @foreach($trip->members as $idx => $m)
                    <tr>
                        <td class="text-center">{{ $idx + 1 }}.</td>
                        <td>
                            <strong>{{ $m->user->name ?? 'Pegawai' }}{{ $m->user->gelar ? ', '.$m->user->gelar : '' }}</strong><br>
                            NIP. {{ $m->user->nip ?? '-' }}
                        </td>
                        <td class="text-center">{{ $m->user->golongan ?? 'III/a' }}</td>
                        <td>{{ $m->user->jabatan ?? 'Pegawai Pelaksana' }} ({{ $m->peran }})</td>
                    </tr>
                    @endforeach
                @else
                    <tr>
                        <td class="text-center">1.</td>
                        <td><strong>{{ $trip->user->name ?? 'Indra DS. Gommo' }}</strong><br>NIP. {{ $trip->user->nip ?? '198401272005011002' }}</td>
                        <td class="text-center">Penata Tk.I (III/d)</td>
                        <td>Analis Hukum Muda (Ketua Tim)</td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>
</body>
</html>
