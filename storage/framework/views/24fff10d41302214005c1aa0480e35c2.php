<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SPTJM - <?php echo e($pelaksana->name ?? 'Pelaksana Perjadin'); ?></title>
    <style>
        @page {
            size: A4 portrait;
            margin: 15mm 20mm 15mm 20mm;
        }

        * {
            box-sizing: border-box;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 10.5pt;
            line-height: 1.45;
            color: #000;
            background: #fff;
            margin: 0;
            padding: 0;
        }

        /* Pemisah halaman jika mencetak semua peserta sekaligus */
        .page-sheet {
            page-break-after: always;
        }
        .page-sheet:last-child {
            page-break-after: auto;
        }

        /* Kop Surat Resmi dengan Logo Pengayoman */
        .kop-container {
            display: flex;
            align-items: center;
            border-bottom: 2px solid #000;
            padding-bottom: 6px;
            margin-bottom: 20px;
        }

        .kop-logo {
            width: 75px;
            flex-shrink: 0;
            text-align: center;
        }

        .kop-logo img {
            width: 65px;
            height: auto;
            display: block;
            margin: 0 auto;
        }

        .kop-text {
            flex-grow: 1;
            text-align: center;
            padding-right: 15px;
        }

        .kop-text h2 {
            font-size: 11pt;
            font-weight: bold;
            margin: 0;
            letter-spacing: 0.5px;
        }

        .kop-text h1 {
            font-size: 12.5pt;
            font-weight: bold;
            margin: 1px 0;
            letter-spacing: 0.5px;
        }

        .kop-text p {
            font-size: 8pt;
            margin: 2px 0 0 0;
            line-height: 1.25;
        }

        /* Judul Dokumen */
        .doc-title {
            text-align: center;
            font-weight: bold;
            font-size: 12pt;
            margin: 18px 0 24px 0;
            letter-spacing: 0.5px;
        }

        /* Tabel Biodata Pelaksana */
        .bio-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 16px;
            font-size: 10.5pt;
        }

        .bio-table td {
            padding: 2.5px 0;
            vertical-align: top;
        }

        .col-label {
            width: 110px;
        }

        .col-colon {
            width: 20px;
            text-align: center;
        }

        /* Isi Poin Pernyataan */
        .statement-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            font-size: 10.5pt;
        }

        .statement-table td {
            vertical-align: top;
            padding: 4px 0;
            text-align: justify;
            line-height: 1.45;
        }

        .col-num {
            width: 24px;
        }

        /* Area Tanda Tangan */
        .ttd-container {
            width: 100%;
            margin-top: 45px;
            display: flex;
            justify-content: flex-end;
            page-break-inside: avoid;
        }

        .ttd-box {
            width: 280px;
            text-align: center;
            font-size: 10.5pt;
        }

        .ttd-space {
            height: 70px;
        }

        @media print {
            .no-print { display: none !important; }
            body { background: transparent; }
        }
    </style>
</head>
<body>

    <?php
        $daftarPelaksana = isset($personilList) && count($personilList) > 0
            ? $personilList
            : collect([$pelaksana]);

        $selectedId = request('employee_id', $pelaksana->id ?? ($daftarPelaksana->first()->id ?? 'all'));
        $tampilkanSemua = ($selectedId === 'all');
    ?>

    <!-- Panel Kontrol & Pemilih Nama Pelaksana (Tidak Ikut Tercetak) -->
    <div class="no-print" style="background: #f1f5f9; padding: 12px 16px; margin-bottom: 20px; border-radius: 8px; display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 12px; border: 1px solid #cbd5e1; font-size: 12px;">
        <div>
            <strong style="font-size: 13px; color: #0f172a;">Pratinjau Surat Pernyataan Tanggung Jawab Mutlak (SPTJM)</strong>
            <div style="color: #64748b; font-size: 11px; margin-top: 2px;">
                Nomor Surat: <strong><?php echo e($trip->nomor_surat ?? '-'); ?></strong> (<?php echo e($daftarPelaksana->count()); ?> Pelaksana)
            </div>
        </div>

        <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
            <label for="pilihPelaksana" style="font-weight: bold; color: #334155;">Pilih Pelaksana:</label>
            <select id="pilihPelaksana" onchange="gantiPelaksana(this.value)" style="padding: 6px 10px; border: 1px solid #94a3b8; border-radius: 6px; font-size: 12px; background: #fff; min-width: 240px;">
                <?php $__currentLoopData = $daftarPelaksana; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $idx => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($item->id); ?>" <?php echo e((string)$selectedId === (string)$item->id ? 'selected' : ''); ?>>
                        <?php echo e($idx + 1); ?>. <?php echo e($item->name); ?><?php echo e(!empty($item->gelar) ? ', '.$item->gelar : ''); ?>

                    </option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <?php if($daftarPelaksana->count() > 1): ?>
                    <option value="all" <?php echo e($tampilkanSemua ? 'selected' : ''); ?>>
                        -- Semua Pelaksana (<?php echo e($daftarPelaksana->count()); ?> Lembar) --
                    </option>
                <?php endif; ?>
            </select>

            <button type="button" onclick="window.print()" style="padding: 7px 18px; background: #0284c7; color: #fff; border: none; border-radius: 6px; cursor: pointer; font-weight: bold;">
                Cetak / Simpan PDF
            </button>
        </div>
    </div>

    <!-- Loop Lembar SPTJM Sesuai Pilihan -->
    <?php $__currentLoopData = $daftarPelaksana; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php if($tampilkanSemua || (string)$item->id === (string)$selectedId): ?>
            <?php
                // Ambil biaya masing-masing pelaksana jika tersimpan per personil, fallback ke $totalBiaya umum
                $biayaIndividu = $item->total_biaya
                    ?? ($item->pivot->total_biaya ?? ($biayaPerOrang[$item->id] ?? ($totalBiaya ?? 0)));
            ?>

            <div class="page-sheet">
                <!-- Kop Surat Resmi Logo Pengayoman -->
                <div class="kop-container">
                    <div class="kop-logo">
                        <img src="<?php echo e(asset('images/pengayoman.png')); ?>" alt="Logo Pengayoman">
                    </div>
                    <div class="kop-text">
                        <h2>KEMENTERIAN HUKUM RI</h2>
                        <h1>KANTOR WILAYAH SULAWESI TENGAH</h1>
                        <p>Jalan Dewi Sartika Nomor 23 Palu 94114<br>
                           Telepon : (0451) 482353, Faksimili : (0451) 481205<br>
                           Laman: http://sulteng.kemenkumham.go.id/, Email: kumpulansulteng@gmail.com</p>
                    </div>
                </div>

                <!-- Judul Dokumen Sesuai Format Fisik -->
                <div class="doc-title">
                    SURAT PERNYATAAN TANGGUNG JAWAB MUTLAK
                </div>

                <p style="margin: 0 0 8px 0;">Yang bertanda tangan di bawah ini :</p>

                <!-- Data Diri Pegawai Pelaksana -->
                <table class="bio-table">
                    <tr>
                        <td class="col-label">Nama</td>
                        <td class="col-colon">:</td>
                        <td><strong><?php echo e($item->name ?? 'Pelaksana Perjalanan Dinas'); ?><?php echo e(!empty($item->gelar) ? ', '.$item->gelar : ''); ?></strong></td>
                    </tr>
                    <tr>
                        <td class="col-label">NIP</td>
                        <td class="col-colon">:</td>
                        <td><?php echo e($item->nip ?? '-'); ?></td>
                    </tr>
                    <tr>
                        <td class="col-label">Jabatan</td>
                        <td class="col-colon">:</td>
                        <td><?php echo e($item->jabatan ?? 'Pegawai Negeri Sipil'); ?></td>
                    </tr>
                </table>

                <p style="margin: 12px 0 6px 0;">Menyatakan dengan sesungguhnya :</p>

                <!-- Poin Pernyataan Persis Sesuai Naskah Fisik Asli -->
                <table class="statement-table">
                    <tr>
                        <td class="col-num">1.</td>
                        <td>
                            Bahwa Biaya <?php echo e($trip->maksud_tujuan ?? 'Kegiatan Perjalanan Dinas'); ?> di <?php echo e($trip->tujuan_kota ?? 'Daerah Tujuan'); ?>, selama <?php echo e($trip->jumlah_hari ?? 3); ?> (<?php echo e($terbilangHari ?? 'Tiga'); ?>) hari mulai tgl <?php echo e(\Carbon\Carbon::parse($trip->tanggal_berangkat ?? now())->isoFormat('D MMMM')); ?> s.d <?php echo e(\Carbon\Carbon::parse($trip->tanggal_kembali ?? now())->isoFormat('D MMMM Y')); ?> dengan jumlah sebesar Rp. <?php echo e(number_format($biayaIndividu, 0, ',', '.')); ?>

                        </td>
                    </tr>
                    <tr>
                        <td class="col-num">2.</td>
                        <td>
                            Dari jumlah tersebut, apabila di kemudian hari terdapat kelebihan atau terdapat hal-hal yang tidak benar atas perjalanan dinas tersebut diatas, saya bersedia untuk mengganti kelebihan atau kerugian negara tersebut untuk menyetorkan ke Kas Negara.
                        </td>
                    </tr>
                </table>

                <p style="margin: 18px 0 0 0; text-align: justify;">
                    Demikian pernyataan ini saya buat dengan sebenar-benarnya.
                </p>

                <!-- Tanda Tangan Pojok Kanan Bawah Sesuai Fisik Asli -->
                <div class="ttd-container">
                    <div class="ttd-box">
                        Palu, &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <?php echo e(\Carbon\Carbon::parse($trip->tanggal_kembali ?? now())->isoFormat('MMMM Y')); ?><br>
                        Yang melakukan perjalanan dinas

                        <div class="ttd-space"></div>

                        <strong><u><?php echo e($item->name ?? 'Pelaksana Tugas'); ?><?php echo e(!empty($item->gelar) ? ', '.$item->gelar : ''); ?></u></strong><br>
                        NIP <?php echo e($item->nip ?? '-'); ?>

                    </div>
                </div>
            </div>
        <?php endif; ?>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

    <script>
        function gantiPelaksana(employeeId) {
            const url = new URL(window.location.href);
            url.searchParams.set('employee_id', employeeId);
            window.location.href = url.toString();
        }
    </script>

</body>
</html>
<?php /**PATH D:\webperjalanandinas\resources\views/templates/print_sptjm.blade.php ENDPATH**/ ?>