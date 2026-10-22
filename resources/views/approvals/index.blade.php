@extends('layouts.app')

@section('title', 'Daftar Ajuan Perjadin')
@section('page_title', 'Daftar Ajuan Perjalanan Dinas')
@section('page_subtitle', 'Kelola ajuan perjadin dari Kepegawaian (PPK), tetapkan RAB, dan terbitkan Surat Tugas serta SPD')

@section('content')
<div class="space-y-6 max-w-6xl" x-data="{ tab: 'belum' }">

    <!-- Tab Pilihan Filter -->
    <div class="flex border-b border-slate-200 gap-4">
        <button type="button" @click="tab = 'belum'" :class="tab === 'belum' ? 'border-sky-600 text-sky-600 font-bold' : 'border-transparent text-slate-500 hover:text-slate-700'" class="py-3 px-2 border-b-2 text-xs transition flex items-center gap-2">
            <i class="fa-solid fa-clock-rotate-left"></i>
            <span>Perlu Diproses / Belum Disetujui</span>
            <span class="px-2 py-0.5 rounded-full text-[10px] bg-amber-100 text-amber-800 font-bold">{{ $belumDisetujui->count() }}</span>
        </button>

        <button type="button" @click="tab = 'sudah'" :class="tab === 'sudah' ? 'border-sky-600 text-sky-600 font-bold' : 'border-transparent text-slate-500 hover:text-slate-700'" class="py-3 px-2 border-b-2 text-xs transition flex items-center gap-2">
            <i class="fa-solid fa-circle-check"></i>
            <span>Sudah Disetujui / Selesai</span>
            <span class="px-2 py-0.5 rounded-full text-[10px] bg-emerald-100 text-emerald-800 font-bold">{{ $sudahDisetujui->count() }}</span>
        </button>
    </div>

    <!-- 1. Daftar Ajuan Belum Disetujui (Menunggu Penetapan RAB) -->
    <div x-show="tab === 'belum'" class="space-y-4">
        <div class="flex justify-between items-center">
            <div>
                <h4 class="font-bold text-xs uppercase tracking-wider text-slate-800">
                    Ajuan Menunggu Verifikasi & Penetapan Anggaran
                </h4>
                <p class="text-[11px] text-slate-500">Periksa dokumen Nota Dinas dan tentukan anggaran biaya perjalanan dinas.</p>
            </div>
            <span class="px-3 py-1 bg-amber-100 text-amber-800 text-xs font-bold rounded-full">
                {{ $belumDisetujui->count() }} Menunggu
            </span>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs">
            <table class="w-full text-xs text-left">
                <thead class="bg-slate-50 border-b border-slate-100 text-slate-500 font-semibold">
                    <tr>
                        <th class="py-3.5 px-4">Nomor Surat & Maksud</th>
                        <th class="py-3.5 px-4">Tujuan & Jadwal</th>
                        <th class="py-3.5 px-4">Pengaju (PPK)</th>
                        <th class="py-3.5 px-4 text-center">Status</th>
                        <th class="py-3.5 px-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($belumDisetujui as $t)
                    <tr class="hover:bg-slate-50/50 transition">
                        <td class="py-3.5 px-4">
                            <strong class="text-slate-900 block font-bold">{{ $t->nomor_surat }}</strong>
                            <span class="text-slate-500 line-clamp-1">{{ $t->maksud_tujuan }}</span>
                        </td>
                        <td class="py-3.5 px-4">
                            <span class="font-bold text-slate-700 block">{{ $t->tujuan_kota }}</span>
                            <span class="text-slate-400 text-[11px]">{{ $t->tanggal_berangkat }} s/d {{ $t->tanggal_kembali }} ({{ $t->jumlah_hari }} Hari)</span>
                        </td>
                        <td class="py-3.5 px-4">
                            <span class="font-bold text-slate-700 block">{{ $t->user->name ?? 'PPK' }}</span>
                            <span class="text-[11px] text-slate-400">Kepegawaian</span>
                        </td>
                        <td class="py-3.5 px-4 text-center">
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-amber-100 text-amber-800">
                                {{ $t->status }}
                            </span>
                        </td>
                        <td class="py-3.5 px-4 text-center">
                            <a href="{{ route('approvals.show', $t->id) }}" class="px-3.5 py-1.5 bg-sky-600 hover:bg-sky-700 text-white font-bold rounded-xl text-xs transition inline-flex items-center gap-1.5 shadow-2xs">
                                <i class="fa-solid fa-calculator"></i>
                                <span>Input RAB & Terbitkan ST/SPD</span>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="py-8 text-center text-slate-400">
                            Tidak ada ajuan perjadin yang menunggu verifikasi saat ini.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- 2. Daftar Ajuan Sudah Disetujui / Selesai -->
    <div x-show="tab === 'sudah'" class="space-y-4" style="display: none;">
        <div class="flex justify-between items-center">
            <div>
                <h4 class="font-bold text-xs uppercase tracking-wider text-slate-800">
                    Riwayat Ajuan yang Telah Disetujui Bendahara
                </h4>
                <p class="text-[11px] text-slate-500">Daftar perjalanan dinas dengan RAB yang telah ditetapkan dan ST/SPD siap cetak.</p>
            </div>
            <span class="px-3 py-1 bg-emerald-100 text-emerald-800 text-xs font-bold rounded-full">
                {{ $sudahDisetujui->count() }} Disetujui
            </span>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs">
            <table class="w-full text-xs text-left">
                <thead class="bg-slate-50 border-b border-slate-100 text-slate-500 font-semibold">
                    <tr>
                        <th class="py-3.5 px-4">Nomor Surat & Maksud</th>
                        <th class="py-3.5 px-4">Tujuan & Jadwal</th>
                        <th class="py-3.5 px-4">Total RAB</th>
                        <th class="py-3.5 px-4 text-center">Status</th>
                        <th class="py-3.5 px-4 text-center">Cetak Dokumen</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($sudahDisetujui as $t)
                    <tr class="hover:bg-slate-50/50 transition">
                        <td class="py-3.5 px-4">
                            <strong class="text-slate-900 block font-bold">{{ $t->nomor_surat }}</strong>
                            <span class="text-slate-500 line-clamp-1">{{ $t->maksud_tujuan }}</span>
                        </td>
                        <td class="py-3.5 px-4">
                            <span class="font-bold text-slate-700 block">{{ $t->tujuan_kota }}</span>
                            <span class="text-slate-400 text-[11px]">{{ $t->tanggal_berangkat }} s/d {{ $t->tanggal_kembali }}</span>
                        </td>
                        <td class="py-3.5 px-4 font-bold text-emerald-700">
                            Rp {{ number_format($t->budgets->sum('estimasi_biaya'), 0, ',', '.') }}
                        </td>
                        <td class="py-3.5 px-4 text-center">
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800">
                                {{ $t->status }}
                            </span>
                        </td>
                        <td class="py-3.5 px-4 text-center space-x-1.5 whitespace-nowrap">
                            <a href="{{ route('templates.print.st', $t->id) }}" target="_blank" class="px-2.5 py-1 bg-sky-50 text-sky-700 hover:bg-sky-100 font-bold rounded-lg text-[11px] border border-sky-200">
                                <i class="fa-solid fa-print mr-1"></i>ST Gabungan
                            </a>
                            <a href="{{ route('approvals.show', $t->id) }}" class="px-2.5 py-1 bg-slate-100 text-slate-700 hover:bg-slate-200 font-bold rounded-lg text-[11px]">
                                <i class="fa-solid fa-folder-open mr-1"></i>SPD Personil
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="py-8 text-center text-slate-400">
                            Belum ada riwayat ajuan yang disetujui.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

<!-- AlpineJS CDN untuk transisi Tab -->
<script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
@endsection
