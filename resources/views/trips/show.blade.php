@extends('layouts.app')

@section('title', 'Detail Pengajuan Perjadin')
@section('page_title', 'Rincian Pengajuan Perjalanan Dinas')
@section('page_subtitle', 'Tinjau rincian penugasan, personil rombongan tim, dan rincian pos anggaran RAB')

@section('content')
<div class="space-y-6 max-w-6xl">

    <!-- Header Ringkasan & Status -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <div class="flex flex-wrap items-center gap-2 mb-2">
                <!-- Badge Nomor Nota Dinas -->
                <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-slate-100 text-slate-700 border border-slate-200">
                    ND: {{ $trip->nomor_nota_dinas ?? '-' }}
                </span>

                <!-- Badge Nomor Surat Tugas -->
                <span class="px-2.5 py-0.5 rounded-full text-xs font-bold {{ $trip->nomor_surat ? 'bg-indigo-100 text-indigo-800' : 'bg-amber-100 text-amber-800' }} uppercase tracking-wider">
                    ST: {{ $trip->nomor_surat ?? 'Belum Diterbitkan' }}
                </span>

                <span class="px-2.5 py-0.5 rounded-full text-xs font-bold
                    @if($trip->dynamic_status === 'Akan Datang') bg-purple-100 text-purple-800
                    @elseif($trip->dynamic_status === 'Berlangsung' || $trip->dynamic_status === 'Sedang Berlangsung') bg-sky-100 text-sky-800
                    @elseif(str_contains($trip->dynamic_status, 'Menunggu Upload Dokumen') || $trip->dynamic_status === 'Menunggu Berkas SPJ' || $trip->dynamic_status === 'Perlu SPJ Pasca-Dinas') bg-amber-100 text-amber-800
                    @elseif($trip->dynamic_status === 'Menunggu Persetujuan Atasan') bg-blue-100 text-blue-800
                    @elseif(str_contains($trip->dynamic_status, 'Selesai')) bg-emerald-100 text-emerald-800
                    @elseif(str_contains(strtolower($trip->dynamic_status), 'revisi')) bg-rose-100 text-rose-800
                    @else bg-slate-100 text-slate-800 @endif">
                    Status: {{ $trip->dynamic_status }}
                </span>
            </div>
            <h3 class="text-base font-bold text-slate-900">{{ $trip->maksud_tujuan }}</h3>
            <p class="text-xs text-slate-500 mt-1">
                Diajukan oleh: <strong class="text-slate-700">{{ $trip->user->name }}{{ $trip->user->gelar ? ', '.$trip->user->gelar : '' }}</strong> (NIP: {{ $trip->user->nip }}) &bull; Unit: {{ $trip->user->unit_kerja ?? 'Kanwil Sulteng' }}
            </p>
        </div>

        <div class="flex items-center gap-3 shrink-0">
            <a href="{{ route('dashboard') }}" class="px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-xl transition">
                &larr; Kembali ke Dashboard
            </a>

            @if(str_contains(strtolower($trip->dynamic_status), 'revisi spj'))
                <a href="{{ route('trips.upload.spj', $trip->id) }}" class="px-4 py-2.5 bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold rounded-xl shadow-xs transition flex items-center gap-1.5">
                    <i class="fa-solid fa-cloud-arrow-up"></i>
                    <span>Unggah Ulang Berkas SPJ</span>
                </a>
            @elseif(str_contains(strtolower($trip->dynamic_status), 'revisi'))
                <a href="{{ route('trips.upload', $trip->id) }}" class="px-4 py-2.5 bg-amber-500 hover:bg-amber-600 text-white text-xs font-bold rounded-xl shadow-xs transition flex items-center gap-1.5">
                    <i class="fa-solid fa-pen-to-square"></i>
                    <span>Perbaiki Berkas Pengajuan</span>
                </a>
            @endif
        </div>
    </div>

    <!-- ========================================================
         BANNER DINAMIS BERDASARKAN STATUS PENUGASAN
         ======================================================== -->

    <!-- 1. Jadwal Selesai & Menunggu Dokumen Pertanggungjawaban (Pegawai) -->
    @if(str_contains($trip->dynamic_status, 'Menunggu Upload Dokumen') || $trip->dynamic_status === 'Menunggu Berkas SPJ')
    <div class="bg-gradient-to-r from-amber-500 to-amber-600 rounded-2xl p-6 text-white shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="space-y-1">
            <div class="flex items-center gap-2">
                <i class="fa-solid fa-clock-rotate-left text-lg"></i>
                <h4 class="font-bold text-sm">Selesai Perjadin — Waktunya Mengunggah Dokumen Pertanggungjawaban!</h4>
            </div>
            <p class="text-xs text-amber-100 leading-relaxed">
                Tanggal perjadin telah selesai. Silakan unggah Lembar Visum yang telah dicap daerah tujuan, kuitansi riil/tiket, dan laporan pelaksanaan agar penugasan ini diverifikasi dan disahkan oleh atasan.
            </p>
        </div>
        <a href="{{ route('trips.upload.spj', $trip->id) }}" class="inline-flex items-center gap-2 px-5 py-2.5 bg-white hover:bg-amber-50 text-amber-900 font-bold rounded-xl text-xs shadow-xs transition shrink-0">
            <i class="fa-solid fa-cloud-arrow-up text-amber-700"></i>
            <span>Unggah Berkas SPJ Sekarang</span>
        </a>
    </div>

    <!-- 2. Berkas SPJ Sudah Terkirim & Dibuka oleh Pejabat Penyetuju / Atasan -->
    @elseif($trip->dynamic_status === 'Menunggu Persetujuan Atasan' && in_array(auth()->user()->role, ['atasan', 'admin', 'pimpinan']))
    <div class="bg-white rounded-2xl border-2 border-blue-300 p-6 space-y-4 shadow-sm">
        <div class="flex items-center justify-between border-b border-slate-100 pb-3">
            <div class="flex items-center gap-2 text-blue-900">
                <i class="fa-solid fa-file-circle-check text-xl text-blue-600"></i>
                <div>
                    <h4 class="font-bold text-sm">Pemeriksaan & Verifikasi Berkas SPJ Rampung</h4>
                    <p class="text-xs text-slate-500">Pegawai pelaksana telah mengirim berkas SPJ. Silakan periksa dokumen sebelum disetujui tuntas.</p>
                </div>
            </div>
            <span class="px-3 py-1 bg-blue-100 text-blue-800 rounded-full font-bold text-xs">
                Perlu Persetujuan Anda
            </span>
        </div>

        <!-- Berkas SPJ yang Diunggah Pegawai -->
        <div class="space-y-2">
            <span class="text-xs font-bold text-slate-700 uppercase">Dokumen SPJ Terlampir :</span>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                @forelse($trip->documents as $doc)
                <div class="p-3 bg-slate-50 border border-slate-200 rounded-xl flex items-center justify-between">
                    <div class="truncate pr-2">
                        <span class="block font-bold text-xs text-slate-800">{{ $doc->jenis_dokumen }}</span>
                        <span class="text-[11px] text-slate-500 truncate block">{{ $doc->nomor_dokumen ?: 'Dokumen Terlampir' }}</span>
                    </div>
                    <a href="{{ asset('storage/' . $doc->file_path) }}" target="_blank" class="px-3 py-1.5 bg-white hover:bg-sky-50 text-sky-700 border border-slate-200 text-xs font-bold rounded-lg transition shrink-0 flex items-center gap-1 shadow-2xs">
                        <i class="fa-solid fa-eye"></i> Buka
                    </a>
                </div>
                @empty
                <p class="text-xs text-slate-400 col-span-3">Tidak ada berkas terunggah.</p>
                @endforelse
            </div>
        </div>

        <!-- Tombol Aksi Verifikasi Atasan -->
        <div class="pt-4 border-t border-slate-100 flex flex-wrap justify-end gap-3">
            <form action="{{ route('approvals.revisi.spj', $trip->id) }}" method="POST" class="inline" onsubmit="return confirm('Kirimkan catatan perbaikan ke pegawai pelaksana?')">
                @csrf
                <button type="submit" class="px-4 py-2 bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 text-xs font-bold rounded-xl transition flex items-center gap-1.5">
                    <i class="fa-solid fa-rotate-left"></i>
                    <span>Minta Revisi SPJ</span>
                </button>
            </form>

            <form action="{{ route('approvals.approve.spj', $trip->id) }}" method="POST" class="inline" onsubmit="return confirm('Apakah seluruh dokumen SPJ telah lengkap dan sah?')">
                @csrf
                <button type="submit" class="px-6 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold rounded-xl shadow-xs transition flex items-center gap-2">
                    <i class="fa-solid fa-check-double"></i>
                    <span>Setujui SPJ & Selesaikan Penugasan</span>
                </button>
            </form>
        </div>
    </div>

    <!-- 3. Berkas SPJ Sudah Terkirim & Dilihat oleh Pegawai -->
    @elseif($trip->dynamic_status === 'Menunggu Persetujuan Atasan')
    <div class="bg-blue-50 border border-blue-200 rounded-2xl p-4 flex items-center justify-between text-xs text-blue-800">
        <div class="flex items-center gap-2">
            <i class="fa-solid fa-hourglass-half text-blue-600 text-base"></i>
            <span><strong>Sedang Diverifikasi:</strong> Berkas SPJ Rampung telah berhasil dikirimkan dan saat ini berstatus <u>Menunggu Persetujuan Atasan</u>.</span>
        </div>
        <span class="px-3 py-1 bg-blue-100 text-blue-800 rounded-lg font-bold text-[11px]">Menunggu Persetujuan Atasan</span>
    </div>

    <!-- 4. Penugasan Telah Tuntas Selesai -->
    @elseif(str_contains($trip->dynamic_status, 'Selesai'))
    <div class="bg-emerald-50 border border-emerald-200 rounded-2xl p-4 flex items-center justify-between text-xs text-emerald-800">
        <div class="flex items-center gap-2">
            <i class="fa-solid fa-circle-check text-emerald-600 text-base"></i>
            <span><strong>SPJ Rampung Selesai:</strong> Seluruh berkas pertanggungjawaban dinas telah lengkap dan disahkan oleh Atasan / PPK.</span>
        </div>
        <span class="px-3 py-1 bg-emerald-600 text-white rounded-lg font-bold text-[11px]">Selesai</span>
    </div>
    @endif

    <!-- Catatan Revisi jika ada -->
    @if($trip->catatan_revisi)
    <div class="bg-rose-50 border border-rose-200 rounded-2xl p-4 flex items-start gap-3">
        <i class="fa-solid fa-triangle-exclamation text-rose-600 mt-0.5"></i>
        <div>
            <h5 class="text-xs font-bold text-rose-800">Catatan Koreksi dari Atasan:</h5>
            <p class="text-xs text-rose-700 mt-0.5">{{ $trip->catatan_revisi }}</p>
        </div>
    </div>
    @endif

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
                    2. Personil Tim Pelaksana ({{ count($members) }} Orang)
                </h4>
                <div class="divide-y divide-slate-100">
                    @forelse($members as $idx => $m)
                    <div class="py-2.5 flex items-center justify-between text-xs">
                        <div class="flex items-center gap-3">
                            <span class="w-6 h-6 rounded-full bg-slate-100 font-bold flex items-center justify-center text-slate-600 text-[11px]">{{ $idx + 1 }}</span>
                            <div>
                                <span class="font-bold text-slate-800">{{ $m->name }}{{ $m->gelar ? ', '.$m->gelar : '' }}</span>
                                <span class="block text-[11px] text-slate-400">NIP: {{ $m->nip ?? '-' }} &bull; Gol: {{ $m->golongan ?? '-' }} ({{ $m->pangkat ?? '-' }}) &bull; {{ $m->jabatan ?? '-' }}</span>
                            </div>
                        </div>
                        <span class="px-2 py-0.5 rounded-lg text-[10px] font-bold {{ $idx === 0 ? 'bg-sky-100 text-sky-800' : 'bg-slate-100 text-slate-700' }}">
                            {{ $idx === 0 ? 'Ketua Tim' : 'Anggota' }}
                        </span>
                    </div>
                    @empty
                    <p class="py-3 text-xs text-slate-400 text-center">Tidak ada personil yang tercatat.</p>
                    @endforelse
                </div>
            </div>

            <!-- 3. Rencana Anggaran Biaya (RAB) -->
            @php
                $mainBudgets = $trip->budgets->filter(fn($b) => !str_starts_with((string) $b->keterangan, '[DPR]'));
            @endphp
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs space-y-4">
                <div class="flex justify-between items-center border-b border-slate-100 pb-2">
                    <h4 class="font-bold text-slate-800 text-xs uppercase tracking-wider">
                        3. Rencana Anggaran Biaya (RAB Per Orang)
                    </h4>
                    <span class="text-xs font-bold text-emerald-700">Total: Rp {{ number_format($mainBudgets->sum('estimasi_biaya'), 0, ',', '.') }}</span>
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
                        @forelse($mainBudgets as $b)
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

        <!-- KOLOM KANAN: DOKUMEN LAMPIRAN & PRATINJAU CETAK (1/3) -->
        <div class="space-y-6">

            <!-- Dokumen Lampiran Pengaju -->
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs space-y-4">
                <h4 class="font-bold text-slate-800 text-xs uppercase tracking-wider border-b border-slate-100 pb-2">
                    Dokumen Lampiran Pengaju
                </h4>

                @php
                    $notaDinasDoc = $trip->documents->first(function($doc) {
                        return str_contains(strtolower($doc->nomor_dokumen ?? ''), 'nota dinas')
                            || str_contains(strtolower($doc->jenis_dokumen ?? ''), 'nota dinas');
                    }) ?? $trip->documents->first();

                    $fallbackFile = (!empty($files) && count($files) > 0) ? $files[0] : null;
                @endphp

                @if($notaDinasDoc)
                    <div class="p-3 bg-slate-50 border border-slate-200 rounded-xl flex items-center justify-between text-xs">
                        <div class="flex items-center gap-2 overflow-hidden pr-2">
                            <i class="fa-solid fa-file-pdf text-red-500 text-base shrink-0"></i>
                            <div class="truncate">
                                <span class="truncate font-bold text-slate-800 block">
                                    {{ $notaDinasDoc->nomor_dokumen ?: 'Nota Dinas Permohonan Perjadin' }}
                                </span>
                                <span class="text-[10px] text-slate-400">Lampiran Resmi PPK</span>
                            </div>
                        </div>
                        <a href="{{ asset('storage/' . $notaDinasDoc->file_path) }}" target="_blank" class="px-3 py-1.5 bg-white border border-slate-200 hover:bg-sky-50 text-sky-700 font-bold rounded-lg text-[11px] shadow-2xs shrink-0 flex items-center gap-1 transition">
                            <i class="fa-solid fa-arrow-up-right-from-square"></i> Buka
                        </a>
                    </div>
                @elseif($fallbackFile)
                    <div class="p-3 bg-slate-50 border border-slate-200 rounded-xl flex items-center justify-between text-xs">
                        <div class="flex items-center gap-2 overflow-hidden pr-2">
                            <i class="fa-solid fa-file-pdf text-red-500 text-base shrink-0"></i>
                            <div class="truncate">
                                <span class="truncate font-bold text-slate-800 block">Nota Dinas Permohonan</span>
                                <span class="text-[10px] text-slate-400">Lampiran Resmi PPK</span>
                            </div>
                        </div>
                        <a href="{{ asset('storage/' . $fallbackFile) }}" target="_blank" class="px-3 py-1.5 bg-white border border-slate-200 hover:bg-sky-50 text-sky-700 font-bold rounded-lg text-[11px] shadow-2xs shrink-0 flex items-center gap-1 transition">
                            <i class="fa-solid fa-arrow-up-right-from-square"></i> Buka
                        </a>
                    </div>
                @else
                    <div class="p-6 text-center text-slate-400 text-xs">
                        <i class="fa-solid fa-folder-open text-2xl text-slate-300 mb-2 block"></i>
                        <p>Tidak ada berkas Nota Dinas yang diunggah.</p>
                    </div>
                @endif
            </div>

            <!-- Pratinjau Dokumen Resmi Baku -->
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs space-y-4">
                <h4 class="font-bold text-slate-800 text-xs uppercase tracking-wider border-b border-slate-100 pb-2">
                    Pratinjau Dokumen Resmi
                </h4>

                <!-- 1. Penerbitan & Cetak Surat Tugas Gabungan (Kepegawaian / PPK) -->
                <div class="space-y-2.5">
                    <span class="text-[11px] font-bold text-slate-600 uppercase block">Surat Tugas Resmi:</span>

                    @if(in_array(auth()->user()->role, ['ppk', 'admin']))
                        <form method="POST" action="{{ route('approvals.terbitkan_st', $trip->id) }}" class="p-3 bg-slate-50 border border-slate-200 rounded-xl space-y-2">
                            @csrf
                            <label class="block text-[11px] font-bold text-slate-700">
                                Nomor Surat Tugas (ST)
                            </label>
                            <input type="text" name="nomor_surat" value="{{ $trip->nomor_surat }}"
                                   placeholder="Kosongkan untuk nomor ST otomatis"
                                   class="w-full text-xs px-2.5 py-2 bg-white border border-slate-300 rounded-lg focus:ring-2 focus:ring-sky-500 focus:outline-none">
                            <button type="submit" class="w-full py-2 px-3 bg-sky-600 hover:bg-sky-700 text-white font-bold text-xs rounded-lg transition flex items-center justify-center gap-1.5">
                                <i class="fa-solid fa-stamp"></i>
                                <span>{{ $trip->nomor_surat ? 'Perbarui Nomor ST' : 'Terbitkan Nomor ST' }}</span>
                            </button>
                        </form>
                    @endif

                    @if($trip->nomor_surat)
                        <a href="{{ route('templates.print.st', $trip->id) }}" target="_blank" class="w-full py-2.5 px-3 bg-emerald-50 hover:bg-emerald-100 text-emerald-800 font-bold text-xs rounded-xl transition flex items-center justify-between border border-emerald-200 shadow-2xs">
                            <span class="flex items-center gap-2"><i class="fa-solid fa-file-contract text-emerald-600"></i> Cetak Surat Tugas (ST)</span>
                            <i class="fa-solid fa-arrow-up-right-from-square text-[10px]"></i>
                        </a>
                    @else
                        <div class="p-2.5 bg-amber-50 border border-amber-200 rounded-xl text-[11px] text-amber-800 text-center">
                            Nomor Surat Tugas belum diterbitkan oleh Kepegawaian.
                        </div>
                    @endif
                </div>

                <!-- Lembar SPD Terpisah Masing-masing Pegawai (1 Orang 1 SPD) -->
                <div class="pt-2 border-t border-slate-100 space-y-2">
                    <span class="text-[11px] font-bold text-slate-600 uppercase block">
                        Lembar SPD Terpisah (1 Orang 1 SPD):
                    </span>

                    @forelse($members as $idx => $emp)
                    <div class="p-3 bg-slate-50 border border-slate-200 rounded-xl space-y-2 text-xs">
                        <div class="flex items-center justify-between">
                            <strong class="text-slate-800 font-bold">{{ $idx + 1 }}. {{ $emp->name }}{{ $emp->gelar ? ', '.$emp->gelar : '' }}</strong>
                            <span class="text-[10px] bg-slate-200 px-1.5 py-0.5 rounded text-slate-600 font-semibold">{{ $emp->golongan ?? '-' }}</span>
                        </div>
                        <div class="grid grid-cols-2 gap-1.5 pt-1">
                            <a href="{{ route('templates.print.spd.depan', ['id' => $trip->id, 'employee_id' => $emp->id]) }}" target="_blank" class="text-center py-1.5 px-2 bg-indigo-50 text-indigo-700 hover:bg-indigo-100 rounded-lg text-[11px] font-bold border border-indigo-200 transition">
                                SPD Depan
                            </a>
                            <a href="{{ route('templates.print.visum', ['id' => $trip->id, 'employee_id' => $emp->id]) }}" target="_blank" class="text-center py-1.5 px-2 bg-emerald-50 text-emerald-700 hover:bg-emerald-100 rounded-lg text-[11px] font-bold border border-emerald-200 transition">
                                Lembar Visum
                            </a>
                        </div>
                    </div>
                    @empty
                    <div class="p-3 bg-slate-50 border border-slate-200 rounded-xl text-slate-500 text-xs">
                        Belum ada personil yang tercatat.
                    </div>
                    @endforelse
                </div>

                <!-- Dokumen Pasca-Dinas / SPJ Rampung & Keuangan -->
                <div class="pt-2 border-t border-slate-100 space-y-2">
                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Dokumen SPJ & Keuangan :</span>

                    <a href="{{ route('templates.print.spp', $trip->id) }}" target="_blank" class="w-full py-2 px-3 bg-blue-50 hover:bg-blue-100 text-blue-800 font-bold text-xs rounded-xl transition flex items-center justify-between border border-blue-200">
                        <span class="flex items-center gap-2"><i class="fa-solid fa-file-invoice-dollar text-blue-600"></i> Surat Permintaan Pembayaran (SPP)</span>
                        <i class="fa-solid fa-arrow-up-right-from-square text-[10px]"></i>
                    </a>

                    <a href="{{ route('templates.print.dpr', $trip->id) }}" target="_blank" class="w-full py-2 px-3 bg-amber-50 hover:bg-amber-100 text-amber-800 font-bold text-xs rounded-xl transition flex items-center justify-between border border-amber-200">
                        <span class="flex items-center gap-2"><i class="fa-solid fa-file-invoice text-amber-600"></i> Daftar Pengeluaran Riil (DPR)</span>
                        <i class="fa-solid fa-arrow-up-right-from-square text-[10px]"></i>
                    </a>

                    <a href="{{ route('templates.print.rincian', $trip->id) }}" target="_blank" class="w-full py-2 px-3 bg-teal-50 hover:bg-teal-100 text-teal-800 font-bold text-xs rounded-xl transition flex items-center justify-between border border-teal-200">
                        <span class="flex items-center gap-2"><i class="fa-solid fa-calculator text-teal-600"></i> Rincian Biaya & SPD Rampung</span>
                        <i class="fa-solid fa-arrow-up-right-from-square text-[10px]"></i>
                    </a>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
