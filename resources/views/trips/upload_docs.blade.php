@extends('layouts.app')

@section('title', 'Dokumen Pengajuan')
@section('page_title', 'Pratinjau Dokumen & Unggah Lampiran Persyaratan (Langkah 2/2)')
@section('page_subtitle', 'Tinjau draft dokumen resmi sebelum dinas dan lampirkan surat undangan / nota permohonan')

@section('content')
<div class="space-y-8 max-w-5xl">
    <!-- Ringkasan Usulan yang Baru Dibuat -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-indigo-100 text-indigo-800 uppercase">{{ $trip->nomor_surat }}</span>
            <h3 class="text-base font-bold text-slate-900 mt-2">{{ $trip->maksud_tujuan }}</h3>
            <p class="text-xs text-slate-500 mt-1">
                Tujuan: <strong>{{ $trip->tujuan_kota }}</strong> &bull; Jadwal: <strong>{{ $trip->tanggal_berangkat }} s/d {{ $trip->tanggal_kembali }}</strong> ({{ $trip->jumlah_hari }} hari)
            </p>
        </div>
        <div class="text-right">
            <span class="text-xs text-slate-500 block">Total Estimasi RAB</span>
            <span class="text-lg font-bold text-emerald-700">Rp {{ number_format($trip->budgets->sum('estimasi_biaya'), 0, ',', '.') }}</span>
        </div>
    </div>

    <!-- TEMPLATE DOKUMEN PRA-PERJALANAN (OTOMATIS MUNCUL DI SINI) -->
    <div class="space-y-4">
        <div class="border-b border-slate-200 pb-2 flex items-center justify-between">
            <h4 class="font-bold text-slate-900 text-sm">Draft Dokumen Sebelum Perjalanan (Otomatis Terbentuk dari Input Anda)</h4>
            <span class="text-xs text-slate-500">Siap dipratinjau & dicetak</span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
            <!-- 1. Surat Tugas (ST) & Lampiran -->
            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs flex flex-col justify-between">
                <div>
                    <div class="w-10 h-10 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center text-lg mb-3">
                        <i class="fa-solid fa-file-contract"></i>
                    </div>
                    <h5 class="font-bold text-slate-800 text-xs">Surat Tugas (ST) & Lampiran Tim</h5>
                    <p class="text-[11px] text-slate-500 mt-1">Daftar {{ $trip->members->count() }} orang pelaksana otomatis termuat di tabel lampiran.</p>
                </div>
                <div class="mt-4 pt-3 border-t border-slate-100">
                    <a href="{{ route('templates.print.st', $trip->id) }}" target="_blank" class="w-full py-2 bg-sky-600 hover:bg-sky-700 text-white rounded-xl text-xs font-bold transition flex items-center justify-center gap-1.5 shadow-xs">
                        <i class="fa-solid fa-print"></i>
                        <span>Pratinjau / Cetak ST</span>
                    </a>
                </div>
            </div>

            <!-- 2. SPD Lembar Depan -->
            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs flex flex-col justify-between">
                <div>
                    <div class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center text-lg mb-3">
                        <i class="fa-solid fa-id-card"></i>
                    </div>
                    <h5 class="font-bold text-slate-800 text-xs">SPD Lembar Depan (10 Butir)</h5>
                    <p class="text-[11px] text-slate-500 mt-1">Surat Perjalanan Dinas format Kemenkeu yang diajukan ke PPK.</p>
                </div>
                <div class="mt-4 pt-3 border-t border-slate-100">
                    <a href="{{ route('templates.print.spd.depan', $trip->id) }}" target="_blank" class="w-full py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-xs font-bold transition flex items-center justify-center gap-1.5 shadow-xs">
                        <i class="fa-solid fa-print"></i>
                        <span>Pratinjau Lembar SPD</span>
                    </a>
                </div>
            </div>

            <!-- 3. Visum SPD Lembar Belakang -->
            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs flex flex-col justify-between">
                <div>
                    <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-lg mb-3">
                        <i class="fa-solid fa-stamp"></i>
                    </div>
                    <h5 class="font-bold text-slate-800 text-xs">Lembar Visum SPD Belakang</h5>
                    <p class="text-[11px] text-slate-500 mt-1">Matriks stempel fisik keberangkatan dan kedatangan daerah tujuan.</p>
                </div>
                <div class="mt-4 pt-3 border-t border-slate-100">
                    <a href="{{ route('templates.print.visum', $trip->id) }}" target="_blank" class="w-full py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-bold transition flex items-center justify-center gap-1.5 shadow-xs">
                        <i class="fa-solid fa-print"></i>
                        <span>Pratinjau Lembar Visum</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- FORM UNGGAH DOKUMEN PENDUKUNG (MULTI-FILE) -->
    <div class="bg-white rounded-2xl border border-slate-200 p-8 shadow-xs">
        <form action="{{ route('trips.upload.store', $trip->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <div>
                <h4 class="font-bold text-slate-900 text-sm">Unggah Dokumen Syarat Permohonan (Bisa Lebih dari 1 Berkas)</h4>
                <p class="text-xs text-slate-500 mt-0.5">Lampirkan Nota Dinas, Surat Undangan, Kerangka Acuan Kerja (KAK), atau berkas pendukung lainnya</p>
            </div>

            <div class="p-6 border-2 border-dashed border-slate-300 rounded-2xl bg-slate-50/50 hover:bg-slate-50 transition text-center">
                <i class="fa-solid fa-cloud-arrow-up text-3xl text-slate-400 mb-2"></i>
                <p class="text-xs font-bold text-slate-700">Pilih satu atau beberapa berkas sekaligus (PDF, JPG, PNG)</p>
                <p class="text-[11px] text-slate-400 mt-0.5">Tahan tombol <strong>Ctrl</strong> (atau blok beberapa file) saat memilih dokumen &bull; Maksimal 5MB per file</p>

                <!-- Input multi-upload: perhatikan atribut name="dokumen_pendukung[]" dan multiple -->
                <input type="file"
                       name="dokumen_pendukung[]"
                       id="dokumen_pendukung"
                       multiple
                       required
                       onchange="updateFileList(this)"
                       class="mt-4 text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-sky-50 file:text-sky-700 hover:file:bg-sky-100 cursor-pointer">

                <!-- Daftar nama file yang dipilih secara realtime -->
                <div id="fileListContainer" class="mt-4 hidden text-left max-w-md mx-auto p-3 bg-white border border-slate-200 rounded-xl space-y-1.5">
                    <p class="text-[11px] font-bold text-slate-700 border-b border-slate-100 pb-1">Daftar Dokumen Terpilih:</p>
                    <ul id="fileListNames" class="text-xs text-slate-600 list-disc list-inside space-y-1"></ul>
                </div>
            </div>

            <div class="flex justify-end gap-3 pt-4 border-t border-slate-100">
                <a href="{{ route('dashboard') }}" class="px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-xl transition">Simpan Sebagai Draft</a>
                <button type="submit" class="px-6 py-2.5 bg-sky-600 hover:bg-sky-700 text-white text-xs font-bold rounded-xl shadow-xs transition flex items-center gap-2">
                    <i class="fa-solid fa-paper-plane"></i>
                    <span>Kirim Lengkap ke Atasan Penyetuju</span>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

<script>
function updateFileList(input) {
    const container = document.getElementById('fileListContainer');
    const list = document.getElementById('fileListNames');
    list.innerHTML = '';

    if (input.files && input.files.length > 0) {
        container.classList.remove('hidden');
        Array.from(input.files).forEach((file, index) => {
            const li = document.createElement('li');
            li.innerHTML = `<strong>${file.name}</strong> <span class="text-slate-400 text-[10px]">(${(file.size/1024/1024).toFixed(2)} MB)</span>`;
            list.appendChild(li);
        });
    } else {
        container.classList.add('hidden');
    }
}
</script>
