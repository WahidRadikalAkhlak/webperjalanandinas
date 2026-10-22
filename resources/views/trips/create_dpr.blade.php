@extends('layouts.app')

@section('title', 'Isi Daftar Pengeluaran Riil')
@section('page_title', 'Form Daftar Pengeluaran Riil (DPR)')
@section('page_subtitle', 'Catat pengeluaran riil di lapangan yang tidak dapat diperoleh bukti/kuitansi resminya')

@section('content')
<div class="max-w-4xl bg-white rounded-2xl border border-slate-200 shadow-xs p-8 space-y-6">
    <div class="border-b border-slate-100 pb-4 flex justify-between items-center">
        <div>
            <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-indigo-100 text-indigo-800 uppercase">
                {{ $trip->nomor_surat }}
            </span>
            <h3 class="text-base font-bold text-slate-800 mt-1">{{ $trip->maksud_tujuan }}</h3>
            <p class="text-xs text-slate-500">{{ $trip->asal_kota }} &rarr; {{$trip->tujuan_kota }} ({{ $trip->tanggal_berangkat }} s/d {{$trip->tanggal_kembali }})</p>
        </div>
        <a href="{{ route('trips.show', $trip->id) }}" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-xl transition">
            Batal
        </a>
    </div>

    <div class="bg-amber-50 border border-amber-200 rounded-xl p-4 text-xs text-amber-800 leading-relaxed">
        <strong>Ketentuan SBM PMK No. 119/2023:</strong><br>
        Formulir ini hanya diisi untuk pengeluaran riil yang sah namun <u>tidak dapat diperoleh bukti kuitansi resminya</u> (seperti ojek pangkalan/lokal, sewa perahu nelayan, retribusi daerah tanpa karcis, porter, dll).
    </div>

    <form action="{{ route('trips.dpr.store', $trip->id) }}" method="POST" class="space-y-6">
        @csrf

        <div class="space-y-3">
            <div class="flex justify-between items-center">
                <label class="text-xs font-bold text-slate-700 uppercase">Rincian Pengeluaran Riil Tanpa Bukti :</label>
                <button type="button" onclick="tambahBaris()" class="px-3 py-1.5 bg-sky-50 text-sky-700 hover:bg-sky-100 text-xs font-bold rounded-lg border border-sky-200 transition flex items-center gap-1.5">
                    <i class="fa-solid fa-plus"></i> Tambah Baris
                </button>
            </div>

            <!-- Tabel Dinamis Pengeluaran -->
            <table class="w-full text-xs border border-slate-200 rounded-xl overflow-hidden" id="tabelDpr">
                <thead class="bg-slate-50 text-slate-600 font-semibold border-b border-slate-200">
                    <tr>
                        <th class="p-3 text-left">Uraian Pengeluaran</th>
                        <th class="p-3 text-right w-48">Jumlah Nominal (Rp)</th>
                        <th class="p-3 text-center w-16">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100" id="containerBaris">
                    <?php if (isset($expenses) && count($expenses) > 0): ?>
                        <?php foreach ($expenses as$exp): ?>
                        <tr class="item-row">
                            <td class="p-2.5">
                                <input type="text" name="uraian[]" value="<?= htmlspecialchars($exp->uraian) ?>" required placeholder="Contoh: Sewa Ojek Lokal ke Lokasi Tugas PP" class="w-full text-xs px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-sky-500 focus:outline-none">
                            </td>
                            <td class="p-2.5">
                                <input type="number" name="nominal[]" value="<?= (int)($exp->nominal ?? $exp->jumlah ?? 0) ?>" required placeholder="0" class="w-full text-xs px-3 py-2 text-right border border-slate-300 rounded-lg focus:ring-2 focus:ring-sky-500 focus:outline-none nominal-input" oninput="hitungTotal()">
                            </td>
                            <td class="p-2.5 text-center">
                                <button type="button" onclick="hapusBaris(this)" class="text-red-500 hover:text-red-700 p-1.5"><i class="fa-solid fa-trash"></i></button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr class="item-row">
                            <td class="p-2.5">
                                <input type="text" name="uraian[]" required placeholder="Contoh: Transport Ojek Pangkalan dari Penginapan ke Kantor Tujuan PP" class="w-full text-xs px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-sky-500 focus:outline-none">
                            </td>
                            <td class="p-2.5">
                                <input type="number" name="nominal[]" required placeholder="0" class="w-full text-xs px-3 py-2 text-right border border-slate-300 rounded-lg focus:ring-2 focus:ring-sky-500 focus:outline-none nominal-input" oninput="hitungTotal()">
                            </td>
                            <td class="p-2.5 text-center">
                                <button type="button" onclick="hapusBaris(this)" class="text-red-500 hover:text-red-700 p-1.5"><i class="fa-solid fa-trash"></i></button>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
                <tfoot class="bg-slate-50 border-t border-slate-200">
                    <tr>
                        <td class="p-3 font-bold text-slate-700 text-right">Total Pengeluaran Riil:</td>
                        <td class="p-3 font-bold text-emerald-700 text-right" id="displayTotal">Rp 0</td>
                        <td></td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <div class="pt-4 border-t border-slate-100 flex justify-end gap-3">
            <button type="submit" class="px-6 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold rounded-xl shadow-xs transition flex items-center gap-2">
                <i class="fa-solid fa-file-signature"></i>
                <span>Simpan & Terbitkan Dokumen DPR</span>
            </button>
        </div>
    </form>
</div>

<script>
function tambahBaris() {
    const tbody = document.getElementById('containerBaris');
    const tr = document.createElement('tr');
    tr.className = 'item-row';
    tr.innerHTML = `
        <td class="p-2.5">
            <input type="text" name="uraian[]" required placeholder="Uraian pengeluaran tanpa bukti kuitansi..." class="w-full text-xs px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-sky-500 focus:outline-none">
        </td>
        <td class="p-2.5">
            <input type="number" name="nominal[]" required placeholder="0" class="w-full text-xs px-3 py-2 text-right border border-slate-300 rounded-lg focus:ring-2 focus:ring-sky-500 focus:outline-none nominal-input" oninput="hitungTotal()">
        </td>
        <td class="p-2.5 text-center">
            <button type="button" onclick="hapusBaris(this)" class="text-red-500 hover:text-red-700 p-1.5"><i class="fa-solid fa-trash"></i></button>
        </td>
    `;
    tbody.appendChild(tr);
}

function hapusBaris(btn) {
    const rows = document.querySelectorAll('.item-row');
    if (rows.length > 1) {
        btn.closest('tr').remove();
        hitungTotal();
    } else {
        alert('Minimal harus ada satu baris pengeluaran riil.');
    }
}

function hitungTotal() {
    let total = 0;
    document.querySelectorAll('.nominal-input').forEach(input => {
        total += parseFloat(input.value) || 0;
    });
    document.getElementById('displayTotal').innerText = 'Rp ' + total.toLocaleString('id-ID');
}

hitungTotal();
</script>
@endsection
