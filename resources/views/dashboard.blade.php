@extends('layouts.app')

@section('title', 'Dashboard')
@section('page_title', 'Dashboard Utama')
@section('page_subtitle', 'Ringkasan tugas dinas dan statistik penugasan Anda')

@section('content')
<div class="space-y-6 max-w-7xl">
    <!-- Kartu Sambutan Profil -->
    <div class="bg-gradient-to-r from-sky-800 to-indigo-900 rounded-2xl p-6 text-white shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h3 class="text-lg font-bold">Halo, {{ Auth::user()->name }}{{ Auth::user()->gelar ? ', ' . Auth::user()->gelar : '' }}!</h3>
            <p class="text-xs text-sky-200 mt-1">
                NIP: {{ Auth::user()->nip }} &bull; Gol: {{ Auth::user()->golongan }} &bull; Unit: {{ Auth::user()->unit_kerja }}
            </p>
        </div>
        <a href="{{ route('trips.create') }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-white text-sky-900 font-bold rounded-xl text-xs hover:bg-sky-50 shadow-sm transition">
            <i class="fa-solid fa-plus"></i>
            <span>Ajukan Perjadin Baru</span>
        </a>
    </div>

    <!-- Ringkasan Statistik -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center text-lg">
                <i class="fa-solid fa-list-check"></i>
            </div>
            <div>
                <span class="text-xs text-slate-500 font-medium">Total Perjalanan</span>
                <h4 class="text-xl font-bold text-slate-800">{{ count($trips) }}</h4>
            </div>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center text-lg">
                <i class="fa-solid fa-person-walking-luggage"></i>
            </div>
            <div>
                <span class="text-xs text-slate-500 font-medium">Sedang Berlangsung</span>
                <h4 class="text-xl font-bold text-slate-800">{{ $trips->where('status', 'Berlangsung')->count() }}</h4>
            </div>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-lg">
                <i class="fa-solid fa-circle-check"></i>
            </div>
            <div>
                <span class="text-xs text-slate-500 font-medium">Selesai / SPJ Rampung</span>
                <h4 class="text-xl font-bold text-slate-800">{{ $trips->where('status', 'Selesai')->count() }}</h4>
            </div>
        </div>
    </div>

    <!-- Tabel Tugas Terbaru -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex justify-between items-center">
            <div>
                <h4 class="font-bold text-slate-800 text-sm">Aktivitas Perjalanan Dinas Terkini</h4>
                <p class="text-xs text-slate-400">Sinkron langsung dari database pusat</p>
            </div>
            @if(in_array(Auth::user()->role, ['atasan', 'admin', 'pimpinan']))
            <a href="{{ route('approvals.index') }}" class="text-xs text-sky-600 font-semibold hover:underline">Kelola di Persetujuan &rarr;</a>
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
                        <th class="px-6 py-3.5 text-center">Status</th>
                        <th class="px-6 py-3.5 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($trips as $t)
                    <tr class="hover:bg-slate-50/80 transition">
                        <td class="px-6 py-4 font-bold text-slate-800">{{ $t->nomor_surat }}</td>
                        <td class="px-6 py-4 text-slate-700 max-w-xs truncate">{{ $t->maksud_tujuan }}</td>
                        <td class="px-6 py-4 text-slate-600">{{ $t->tujuan_kota }}</td>
                        <td class="px-6 py-4 text-slate-500">{{ $t->tanggal_berangkat }} s/d {{ $t->tanggal_kembali }}</td>
                        <td class="px-6 py-4 text-center">
                            @if($t->dynamic_status === 'Selesai')
                                <span class="px-2.5 py-1 rounded-full font-bold bg-emerald-100 text-emerald-800">Selesai</span>
                            @elseif($t->dynamic_status === 'Berlangsung')
                                <span class="px-2.5 py-1 rounded-full font-bold bg-sky-100 text-sky-800">Berlangsung</span>
                            @elseif($t->dynamic_status === 'Akan Datang')
                                <span class="px-2.5 py-1 rounded-full font-bold bg-purple-100 text-purple-800">Akan Datang</span>
                            @elseif($t->dynamic_status === 'Menunggu Berkas SPJ')
                                <span class="px-2.5 py-1 rounded-full font-bold bg-amber-100 text-amber-800">Menunggu SPJ</span>
                            @elseif(str_contains(strtolower($t->status), 'revisi'))
                                <span class="px-2.5 py-1 rounded-full font-bold bg-amber-100 text-amber-800">Perlu Revisi</span>
                            @else
                                <span class="px-2.5 py-1 rounded-full font-bold bg-indigo-100 text-indigo-800">Menunggu</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-center">
                            <div class="flex items-center justify-center gap-2">
                                @if(in_array(Auth::user()->role, ['atasan', 'admin', 'pimpinan']))
                                    <!-- Aksi untuk Atasan -->
                                    <a href="{{ route('approvals.show', $t->id) }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-sky-600 hover:bg-sky-700 text-white font-bold rounded-lg text-[11px] shadow-2xs transition">
                                        <i class="fa-solid fa-magnifying-glass"></i>
                                        <span>Periksa</span>
                                    </a>
                                @else
                                    <!-- Aksi untuk Pegawai: Tombol Periksa Selalu Ada -->
                                    <a href="{{ route('trips.show', $t->id) }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-sky-600 hover:bg-sky-700 text-white font-bold rounded-lg text-[11px] shadow-2xs transition">
                                        <i class="fa-solid fa-magnifying-glass"></i>
                                        <span>Periksa</span>
                                    </a>

                                    <!-- Tombol Cetak ST HANYA MUNCUL JIKA SUDAH DI-ACC (Status bukan 'Menunggu' dan bukan 'Revisi') -->
                                    @if($t->status !== 'Menunggu' && !str_contains(strtolower($t->status), 'revisi') && $t->status !== 'Ditolak')
                                        <a href="{{ route('templates.print.st', $t->id) }}" target="_blank" class="inline-flex items-center gap-1 px-2.5 py-1.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold rounded-lg text-[11px] transition">
                                            <i class="fa-solid fa-print"></i>
                                            <span>Cetak ST</span>
                                        </a>
                                    @endif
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
