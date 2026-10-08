<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Lembar Belakang Visum SPD</title>
    <style>
        @page { size: A4 portrait; margin: 15mm; }
        body { font-family: "Times New Roman", Times, serif; font-size: 9pt; line-height: 1.3; color: #000; }
        .table-visum { width: 100%; border-collapse: collapse; }
        .table-visum td { border: 1px solid #000; vertical-align: top; padding: 6px; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body>
    <div class="no-print" style="background: #f1f5f9; padding: 12px; margin-bottom: 15px; border-radius: 8px;">
        <button onclick="window.print()" style="padding: 8px 16px; background: #0284c7; color: #fff; border: none; border-radius: 6px; cursor: pointer; font-weight: bold;">Cetak Lembar Visum</button>
    </div>

    <table class="table-visum">
        <tr>
            <td style="width: 50%;"></td>
            <td style="width: 50%;">
                I. Berangkat dari : {{ $trip->asal_kota ?? 'Palu' }}<br>
                Ke : {{ $trip->tujuan_kota ?? 'Tojo Una-Una' }}<br>
                Pada tanggal : {{ $trip->tanggal_berangkat ?? '2026-03-02' }}<br>
                <div style="text-align: center; margin-top: 15px;">
                    Kepala Kantor Wilayah,<br><br><br>
                    <strong>{{ $trip->tte_signer_name ?? 'Rakhmat Renaldy' }}</strong><br>
                    NIP. {{ $trip->tte_signer_nip ?? '197310101996031001' }}
                </div>
            </td>
        </tr>
        <tr>
            <td>
                II. Tiba di : {{ $trip->tujuan_kota ?? 'Tojo Una-Una' }}<br>
                Pada tanggal : {{ $trip->tanggal_berangkat ?? '2026-03-02' }}<br>
                <div style="text-align: center; margin-top: 30px; font-style: italic;">
                    (Cap Stempel & Tanda Tangan Instansi Tujuan)
                </div>
            </td>
            <td>
                Berangkat dari : {{ $trip->tujuan_kota ?? 'Tojo Una-Una' }}<br>
                Ke : {{ $trip->asal_kota ?? 'Palu' }}<br>
                Pada tanggal : {{ $trip->tanggal_kembali ?? '2026-03-04' }}<br>
                <div style="text-align: center; margin-top: 30px; font-style: italic;">
                    (Cap Stempel & Tanda Tangan Instansi Tujuan)
                </div>
            </td>
        </tr>
        <tr>
            <td colspan="2">
                III. Tiba kembali di Palu pada tanggal {{ $trip->tanggal_kembali ?? '2026-03-04' }}<br>
                Telah diperiksa, dengan keterangan bahwa perjalanan tersebut diatas benar dilakukan atas perintahnya.<br>
                <div style="float: right; width: 45%; text-align: center; margin-top: 15px;">
                    Pejabat Pembuat Komitmen,<br><br><br>
                    <strong>Abraham Hariyanto, S.H., M.H.</strong><br>
                    NIP. 198104052005011001
                </div>
            </td>
        </tr>
    </table>
</body>
</html>
