@extends('layouts.app')

@section('title', 'Detail Pengajuan Perjadin')
@section('page_title', 'Tinjau Rincian Pengajuan Perjadin')
@section('page_subtitle', 'Verifikasi berkas persyaratan, rincian anggaran RAB, dan terbitkan TTE resmi')

@section('content')
<div class="space-y-6 max-w-6xl">

    <!-- Header Ringkasan & Status -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 mb-2">
                <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-indigo-100 text-indigo-800 uppercase tracking-wider">
                    {{ $trip->nomor_surat }}
                </span>
                <span class="px-2.5 py-0.5 rounded-full text-xs font-bold
                    @if($trip->dynamic_status === 'Akan Datang') bg-purple-100 text-purple-800
                    @elseif($trip->dynamic_status === 'Berlangsung') bg-sky-100 text-sky-800
                    @elseif($trip->dynamic_status === 'Menunggu Berkas SPJ') bg-amber-100 text-amber-800
                    @elseif($trip->dynamic_status === 'Selesai') bg-emerald-100 text-emerald-800
                    @else bg-slate-100 text-slate-800 @endif">
                    Status: {{ $trip->dynamic_status }}
                </span>
            </div>
            <h3 class="text-base font-bold text-slate-900">{{ $trip->maksud_tujuan }}</h3>
            <p class="text-xs text-slate-500 mt-1">
                Diajukan oleh: <strong class="text-slate-700">{{ $trip->user->name }}{{ $trip->user->gelar ? ', '.$trip->user->gelar : '' }}</strong> (NIP: {{ $trip->user->nip }}) &bull; Unit: {{ $trip->user->unit_kerja ?? 'Kanwil Sulteng' }}
            </p>
        </div>

        <div class="flex items-center gap-3">
            <a href="{{ route('approvals.index') }}" class="px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-xl transition">
                &larr; Kembali
            </a>

            @if($trip->status === 'Menunggu')
            <button onclick="bukaModalRevisi()" class="px-4 py-2.5 bg-amber-50 hover:bg-amber-100 text-amber-700 border border-amber-200 text-xs font-bold rounded-xl transition flex items-center gap-1.5">
                <i class="fa-solid fa-pen-to-square"></i>
                <span>Minta Revisi</span>
            </button>

            <form action="{{ route('approvals.approve', $trip->id) }}" method="POST" onsubmit="return confirm('Apakah Anda menyetujui penugasan ini dan menandatangani secara elektronik (TTE)?')">
                @csrf
                <button type="submit" class="px-5 py-2.5 bg-sky-600 hover:bg-sky-700 text-white text-xs font-bold rounded-xl shadow-xs transition flex items-center gap-2">
                    <i class="fa-solid fa-signature"></i>
                    <span>Setujui & TTE</span>
                </button>
            </form>
            @endif
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- KOLOM KIRI: DETAIL PENUGASAN, TIM & RAB (2/3) -->
        <div class="lg:col-span-2 space-y-6">

            <!-- 1. Informasi Pokok & Jadwal -->
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs space-y-4">
                <h4 class="font-bold text-slate-800 text-xs uppercase tracking-wider border-b border-slate-100 pb-2">
                    1. Rincian Pelaksanaan Penugasan
                </h4>
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-4 text-xs">
                    <div>
                        <span class="text-slate-400 block">Rute Perjalanan</span>
                        <strong class="text-slate-800 text-sm">{{ $trip->asal_kota }} &rarr; {{ $trip->tujuan_kota }}</strong>
                    </div>
                    <div>
                        <span class="text-slate-400 block">Jadwal Penugasan</span>
                        <strong class="text-slate-800">{{ $trip->tanggal_berangkat }} s/d {{ $trip->tanggal_kembali }}</strong>
                    </div>
                    <div>
                        <span class="text-slate-400 block">Durasi</span>
                        <strong class="text-slate-800">{{ $trip->jumlah_hari }} Hari Kalender</strong>
                    </div>
                    <div>
                        <span class="text-slate-400 block">Moda Transportasi</span>
                        <strong class="text-slate-800">{{ $trip->moda_transportasi }}</strong>
                    </div>
                    <div>
                        <span class="text-slate-400 block">Tujuan Pengajuan</span>
                        <strong class="text-slate-800">{{ $trip->bidang_tujuan }}</strong>
                    </div>
                    <div>
                        <span class="text-slate-400 block">Beban Anggaran</span>
                        <strong class="text-slate-800">{{ $trip->sumber_anggaran }}</strong>
                    </div>
                </div>
            </div>

            <!-- 2. Rombongan Pelaksana (Tim) -->
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs space-y-4">
                <h4 class="font-bold text-slate-800 text-xs uppercase tracking-wider border-b border-slate-100 pb-2">
                    2. Personil Tim Pelaksana ({{ $trip->members->count() }} Orang)
                </h4>
                <div class="divide-y divide-slate-100">
                    @foreach($trip->members as $idx => $m)
                    <div class="py-2.5 flex items-center justify-between text-xs">
                        <div class="flex items-center gap-3">
                            <span class="w-6 h-6 rounded-full bg-slate-100 font-bold flex items-center justify-center text-slate-600 text-[11px]">{{ $idx + 1 }}</span>
                            <div>
                                <span class="font-bold text-slate-800">{{ $m->user->name ?? 'Pegawai' }}{{ $m->user->gelar ? ', '.$m->user->gelar : '' }}</span>
                                <span class="block text-[11px] text-slate-400">NIP: {{ $m->user->nip ?? '-' }} &bull; Gol: {{ $m->user->golongan ?? '-' }} &bull; {{ $m->user->jabatan ?? '-' }}</span>
                            </div>
                        </div>
                        <span class="px-2 py-0.5 rounded-lg text-[10px] font-bold {{ $m->peran === 'Ketua' ? 'bg-sky-100 text-sky-800' : 'bg-slate-100 text-slate-700' }}">
                            {{ $m->peran }}
                        </span>
                    </div>
                    @endforeach
                </div>
            </div>

            <!-- 3. Rencana Anggaran Biaya (RAB) -->
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs space-y-4">
                <div class="flex justify-between items-center border-b border-slate-100 pb-2">
                    <h4 class="font-bold text-slate-800 text-xs uppercase tracking-wider">
                        3. Usulan Rencana Anggaran Biaya (RAB)
                    </h4>
                    <span class="text-xs font-bold text-emerald-700">Total: Rp {{ number_format($trip->budgets->sum('estimasi_biaya'), 0, ',', '.') }}</span>
                </div>
                <table class="w-full text-xs text-left">
                    <thead>
                        <tr class="text-slate-400 border-b border-slate-100 font-semibold">
                            <th class="py-2">Pos Anggaran</th>
                            <th class="py-2">Uraian / Keterangan</th>
                            <th class="py-2 text-right">Estimasi (Rp)</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @forelse($trip->budgets as $b)
                        <tr>
                            <td class="py-2.5 font-bold text-slate-700">{{ $b->kategori }}</td>
                            <td class="py-2.5 text-slate-500">{{ $b->keterangan }}</td>
                            <td class="py-2.5 text-right font-semibold text-slate-800">Rp {{ number_format($b->estimasi_biaya, 0, ',', '.') }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" class="py-3 text-center text-slate-400">Belum ada rincian pos anggaran.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>

        <!-- KOLOM KANAN: DOKUMEN LAMPIRAN & PRATINJAU DOKUMEN (1/3) -->
        <div class="space-y-6">

            <!-- Dokumen yang Dikirim oleh Pengaju -->
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs space-y-4">
                <h4 class="font-bold text-slate-800 text-xs uppercase tracking-wider border-b border-slate-100 pb-2">
                    Dokumen Lampiran Pengaju
                </h4>

                @if(count($files) > 0 || $trip->documents->count() > 0)
                <div class="space-y-2">
                    @foreach($files as $index => $filePath)
                    <div class="p-3 bg-slate-50 border border-slate-200 rounded-xl flex items-center justify-between text-xs">
                        <div class="flex items-center gap-2 overflow-hidden">
                            <i class="fa-solid fa-file-pdf text-red-500 text-base"></i>
                            <span class="truncate font-semibold text-slate-700">Berkas Lampiran {{ $index + 1 }}</span>
                        </div>
                        <a href="{{ asset('storage/' . $filePath) }}" target="_blank" class="px-2.5 py-1 bg-white border border-slate-200 hover:bg-sky-50 text-sky-700 font-bold rounded-lg text-[11px] shadow-2xs">
                            <i class="fa-solid fa-arrow-up-right-from-square"></i> Buka
                        </a>
                    </div>
                    @endforeach

                    @foreach($trip->documents as $doc)
                    <div class="p-3 bg-slate-50 border border-slate-200 rounded-xl flex items-center justify-between text-xs">
                        <div class="flex items-center gap-2 overflow-hidden">
                            <i class="fa-solid fa-file text-sky-500 text-base"></i>
                            <span class="truncate font-semibold text-slate-700">{{ $doc->nomor_dokumen ?? $doc->jenis_dokumen }}</span>
                        </div>
                        <a href="{{ asset('storage/' . $doc->file_path) }}" target="_blank" class="px-2.5 py-1 bg-white border border-slate-200 hover:bg-sky-50 text-sky-700 font-bold rounded-lg text-[11px] shadow-2xs">
                            <i class="fa-solid fa-arrow-up-right-from-square"></i> Buka
                        </a>
                    </div>
                    @endforeach
                </div>
                @else
                <div class="p-6 text-center text-slate-400 text-xs">
                    <i class="fa-solid fa-folder-open text-2xl text-slate-300 mb-2"></i>
                    <p>Tidak ada berkas lampiran pendukung yang diunggah.</p>
                </div>
                @endif
            </div>

            <!-- Pratinjau Dokumen Usulan -->
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs space-y-3">
                <h4 class="font-bold text-slate-800 text-xs uppercase tracking-wider border-b border-slate-100 pb-2">
                    Pratinjau Usulan SPD
                </h4>
                <a href="{{ route('templates.print.spd.depan', $trip->id) }}" target="_blank" class="w-full py-2.5 px-3 bg-indigo-50 hover:bg-indigo-100 text-indigo-800 font-bold text-xs rounded-xl transition flex items-center justify-between">
                    <span class="flex items-center gap-2"><i class="fa-solid fa-id-card text-indigo-600"></i> Lembar Usulan SPD (10 Butir)</span>
                    <i class="fa-solid fa-arrow-up-right-from-square text-[10px]"></i>
                </a>
                <a href="{{ route('templates.print.visum', $trip->id) }}" target="_blank" class="w-full py-2.5 px-3 bg-emerald-50 hover:bg-emerald-100 text-emerald-800 font-bold text-xs rounded-xl transition flex items-center justify-between">
                    <span class="flex items-center gap-2"><i class="fa-solid fa-stamp text-emerald-600"></i> Lembar Visum SPD</span>
                    <i class="fa-solid fa-arrow-up-right-from-square text-[10px]"></i>
                </a>

                <!-- ST hanya tampil jika SUDAH DISETUJUI / DI-ACC -->
                @if($trip->status !== 'Menunggu' && !str_contains(strtolower($trip->status), 'revisi') && $trip->status !== 'Ditolak')
                <div class="pt-2 border-t border-slate-100">
                    <a href="{{ route('templates.print.st', $trip->id) }}" target="_blank" class="w-full py-2.5 px-3 bg-sky-50 hover:bg-sky-100 text-sky-800 font-bold text-xs rounded-xl transition flex items-center justify-between">
                        <span class="flex items-center gap-2"><i class="fa-solid fa-file-contract text-sky-600"></i> Surat Tugas Terbit (TTE)</span>
                        <i class="fa-solid fa-arrow-up-right-from-square text-[10px]"></i>
                    </a>
                </div>
                @endif
            </div>

        </div>
    </div>
</div>

<!-- Modal Dialog Revisi -->
<div id="modalRevisi" class="fixed inset-0 bg-slate-900/50 backdrop-blur-xs hidden z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-xl">
        <h4 class="font-bold text-slate-800 text-base mb-1">Catatan Koreksi / Revisi</h4>
        <p class="text-xs text-slate-500 mb-4">{{ $trip->nomor_surat }} &bull; {{ $trip->maksud_tujuan }}</p>
        <form action="{{ route('approvals.revisi', $trip->id) }}" method="POST">
            @csrf
            <textarea name="catatan_revisi" rows="3" required placeholder="Tuliskan catatan perbaikan anggaran atau jadwal dinas..." class="w-full text-xs p-3 border border-slate-300 rounded-xl focus:ring-2 focus:ring-amber-500 focus:outline-none"></textarea>
            <div class="mt-4 flex justify-end gap-2">
                <button type="button" onclick="tutupModalRevisi()" class="px-4 py-2 bg-slate-100 text-slate-700 text-xs font-bold rounded-xl">Batal</button>
                <button type="submit" class="px-4 py-2 bg-amber-600 text-white text-xs font-bold rounded-xl">Kirim Catatan</button>
            </div>
        </form>
    </div>
</div>

<script>
function bukaModalRevisi() {
    document.getElementById('modalRevisi').classList.remove('hidden');
}
function tutupModalRevisi() {
    document.getElementById('modalRevisi').classList.add('hidden');
}
</script>
@endsection
