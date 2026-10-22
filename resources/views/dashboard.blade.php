@extends('layouts.app')

@section('title', 'Dashboard')
@section('page_title', 'Dashboard Utama')
@section('page_subtitle', 'Ringkasan tugas dinas dan statistik penugasan penatausahaan')

@section('content')
<div class="space-y-6 max-w-7xl">

    <!-- Banner Profil -->
    <div class="bg-gradient-to-r from-sky-800 to-indigo-900 rounded-2xl p-6 text-white shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h3 class="text-lg font-bold">Halo, {{ Auth::user()->name }}{{ Auth::user()->gelar ? ', ' . Auth::user()->gelar : '' }}!</h3>
            <p class="text-xs text-sky-200 mt-1">
                NIP: {{ Auth::user()->nip }} &bull; Gol: {{ Auth::user()->golongan ?? '-' }} &bull; Jabatan: {{ Auth::user()->jabatan ?? '-' }}
            </p>
        </div>

        <div>
            @if(Auth::user()->role === 'ppk')
            <a href="{{ route('trips.create') }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-white text-sky-900 font-bold rounded-xl text-xs hover:bg-sky-50 shadow-sm transition">
                <i class="fa-solid fa-plus"></i>
                <span>Ajukan Perjadin Baru</span>
            </a>
            @elseif(Auth::user()->role === 'bendahara')
            <a href="{{ route('approvals.index') }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-emerald-500 hover:bg-emerald-600 text-white font-bold rounded-xl text-xs shadow-sm transition">
                <i class="fa-solid fa-file-invoice-dollar"></i>
                <span>Buka Daftar Ajuan Perjadin</span>
            </a>
            @endif
        </div>
    </div>

    <!-- Statistik Dinamis -->
    <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs flex items-center gap-3.5">
            <div class="w-11 h-11 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center text-base">
                <i class="fa-solid fa-list-check"></i>
            </div>
            <div>
                <span class="text-[11px] text-slate-500 font-medium block">Total Pengajuan</span>
                <h4 class="text-lg font-bold text-slate-800">{{ count($trips) }}</h4>
            </div>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs flex items-center gap-3.5">
            <div class="w-11 h-11 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center text-base">
                <i class="fa-solid fa-calendar-check"></i>
            </div>
            <div>
                <span class="text-[11px] text-slate-500 font-medium block">Akan Datang</span>
                <h4 class="text-lg font-bold text-slate-800">{{ $trips->filter(fn($x) => $x->dynamic_status === 'Akan Datang')->count() }}</h4>
            </div>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs flex items-center gap-3.5">
            <div class="w-11 h-11 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center text-base">
                <i class="fa-solid fa-person-walking-luggage"></i>
            </div>
            <div>
                <span class="text-[11px] text-slate-500 font-medium block">Sedang Berlangsung</span>
                <h4 class="text-lg font-bold text-slate-800">{{ $trips->filter(fn($x) => $x->dynamic_status === 'Sedang Berlangsung')->count() }}</h4>
            </div>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs flex items-center gap-3.5">
            <div class="w-11 h-11 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-base">
                <i class="fa-solid fa-circle-check"></i>
            </div>
            <div>
                <span class="text-[11px] text-slate-500 font-medium block">Selesai / Perlu SPJ</span>
                <h4 class="text-lg font-bold text-slate-800">{{ $trips->filter(fn($x) => str_contains($x->dynamic_status, 'Selesai') || $x->dynamic_status === 'Perlu SPJ Pasca-Dinas')->count() }}</h4>
            </div>
        </div>
    </div>

    <!-- Tabel Aktivitas Perjalanan Dinas -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex justify-between items-center">
            <div>
                <h4 class="font-bold text-slate-800 text-sm">Aktivitas Perjalanan Dinas Terkini</h4>
                <p class="text-xs text-slate-400">Sinkron langsung dari database SIM-PERJADIN</p>
            </div>
            @if(Auth::user()->role === 'bendahara')
            <a href="{{ route('approvals.index') }}" class="text-xs text-sky-600 font-semibold hover:underline">
                Kelola Seluruh Ajuan di Menu Keuangan &rarr;
            </a>
            @endif
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse">
                <thead>
                    <tr class="bg-slate-50 text-slate-500 uppercase tracking-wider font-semibold border-b border-slate-100">
                        <th class="px-6 py-3.5">Nomor Surat</th>
                        <th class="px-6 py-3.5">Maksud / Agenda</th>
                        <th class="px-6 py-3.5">Tujuan</th>
                        <th class="px-6 py-3.5">Tanggal</th>
                        <th class="px-6 py-3.5 text-center">Status Jadwal</th>
                        <th class="px-6 py-3.5 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($trips as $t)
                    <tr class="hover:bg-slate-50/80 transition">
                        <td class="px-6 py-4 font-bold text-slate-800 whitespace-nowrap">{{ $t->nomor_surat }}</td>
                        <td class="px-6 py-4 text-slate-700 max-w-xs truncate">{{ $t->maksud_tujuan }}</td>
                        <td class="px-6 py-4 text-slate-600">{{ $t->tujuan_kota }}</td>
                        <td class="px-6 py-4 text-slate-500 whitespace-nowrap">{{ $t->tanggal_berangkat }} s/d {{ $t->tanggal_kembali }}</td>
                        <td class="px-6 py-4 text-center whitespace-nowrap">
                            @if($t->dynamic_status === 'Akan Datang')
                                <span class="px-2.5 py-1 rounded-full font-bold bg-purple-100 text-purple-800">
                                    <i class="fa-solid fa-calendar-day mr-1"></i>Akan Datang
                                </span>
                            @elseif($t->dynamic_status === 'Sedang Berlangsung')
                                <span class="px-2.5 py-1 rounded-full font-bold bg-sky-100 text-sky-800">
                                    <i class="fa-solid fa-person-walking-luggage mr-1"></i>Sedang Berlangsung
                                </span>
                            @elseif($t->dynamic_status === 'Perlu SPJ Pasca-Dinas')
                                <span class="px-2.5 py-1 rounded-full font-bold bg-amber-100 text-amber-800">
                                    <i class="fa-solid fa-file-circle-exclamation mr-1"></i>Perlu SPJ Rampung
                                </span>
                            @elseif(str_contains($t->dynamic_status, 'Selesai'))
                                <span class="px-2.5 py-1 rounded-full font-bold bg-emerald-100 text-emerald-800">
                                    <i class="fa-solid fa-circle-check mr-1"></i>Selesai (Rampung)
                                </span>
                            @else
                                <span class="px-2.5 py-1 rounded-full font-bold bg-slate-100 text-slate-700">
                                    Menunggu Verifikasi
                                </span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-center whitespace-nowrap">
                            <div class="flex items-center justify-center gap-1.5">
                                @if(Auth::user()->role === 'bendahara')
                                    <a href="{{ route('approvals.show', $t->id) }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-lg text-[11px] shadow-2xs transition">
                                        <i class="fa-solid fa-folder-open"></i>
                                        <span>Kelola & SPJ</span>
                                    </a>
                                @else
                                    <a href="{{ route('trips.show', $t->id) }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-sky-600 hover:bg-sky-700 text-white font-bold rounded-lg text-[11px] shadow-2xs transition">
                                        <i class="fa-solid fa-eye"></i>
                                        <span>Rincian</span>
                                    </a>
                                @endif

                                @if(!in_array($t->status, ['Menunggu Verifikasi Bendahara', 'Menunggu', 'Draft']))
                                <a href="{{ route('templates.print.st', $t->id) }}" target="_blank" class="inline-flex items-center gap-1 px-2.5 py-1.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold rounded-lg text-[11px] transition">
                                    <i class="fa-solid fa-print"></i>
                                    <span>ST</span>
                                </a>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-8 text-center text-slate-400">Belum ada riwayat tugas dinas.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
