@extends('layouts.app')

@section('title', 'Persetujuan & TTE')
@section('page_title', 'Persetujuan Penugasan & Verifikasi Anggaran')
@section('page_subtitle', 'Panel Pejabat Penyetuju untuk memverifikasi berkas, usulan RAB, dan tanda tangan elektronik')

@section('content')
<div class="space-y-6 max-w-7xl">
    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex justify-between items-center bg-slate-50/50">
            <div>
                <h4 class="font-bold text-slate-800 text-sm">Daftar Pengajuan Menunggu Persetujuan</h4>
                <p class="text-xs text-slate-500">Pilih berkas pengajuan untuk memeriksa rincian penugasan dan dokumen lampiran</p>
            </div>
            <span class="px-3 py-1 bg-amber-100 text-amber-800 text-xs font-bold rounded-full">
                {{ $trips->count() }} Menunggu
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse">
                <thead>
                    <tr class="bg-slate-50 text-slate-500 uppercase tracking-wider font-semibold border-b border-slate-100">
                        <th class="px-6 py-3.5">Nomor Surat</th>
                        <th class="px-6 py-3.5">Pemohon</th>
                        <th class="px-6 py-3.5">Maksud / Agenda</th>
                        <th class="px-6 py-3.5">Tujuan & Jadwal</th>
                        <th class="px-6 py-3.5 text-right">Estimasi RAB</th>
                        <th class="px-6 py-3.5 text-center">Tindakan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($trips as $t)
                    <tr class="hover:bg-slate-50/80 transition">
                        <td class="px-6 py-4 font-bold text-slate-800">
                            {{ $t->nomor_surat }}
                            <span class="block text-[10px] text-indigo-600 font-semibold mt-0.5">{{ $t->bidang_tujuan }}</span>
                        </td>
                        <td class="px-6 py-4">
                            <span class="font-bold text-slate-800">{{ $t->user->name ?? 'Pegawai' }}</span>
                            <span class="block text-[10px] text-slate-400">NIP: {{ $t->user->nip ?? '-' }}</span>
                        </td>
                        <td class="px-6 py-4 text-slate-700 max-w-xs truncate font-medium">
                            {{ $t->maksud_tujuan }}
                        </td>
                        <td class="px-6 py-4 text-slate-600">
                            <strong>{{ $t->tujuan_kota }}</strong>
                            <span class="block text-[11px] text-slate-400 mt-0.5">{{ $t->tanggal_berangkat }} s/d {{ $t->tanggal_kembali }} ({{ $t->jumlah_hari }} hari)</span>
                        </td>
                        <td class="px-6 py-4 text-right font-bold text-emerald-700">
                            Rp {{ number_format($t->budgets->sum('estimasi_biaya'), 0, ',', '.') }}
                        </td>
                        <td class="px-6 py-4 text-center">
                            <!-- Tombol yang menghubungkan langsung ke Halaman Detail -->
                            <a href="{{ route('approvals.show', $t->id) }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-sky-600 hover:bg-sky-700 text-white font-bold rounded-xl text-xs shadow-xs transition">
                                <i class="fa-solid fa-magnifying-glass"></i>
                                <span>Periksa & Setujui</span>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center text-slate-400">
                            <i class="fa-solid fa-circle-check text-4xl text-slate-200 mb-2 block"></i>
                            Tidak ada pengajuan perjalanan dinas yang sedang menunggu persetujuan.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
