@extends('layouts.app')

@section('title', 'Unggah Berkas SPJ')
@section('page_title', 'Form Pengunggahan Berkas SPJ Rampung')
@section('page_subtitle', 'Lengkapi bukti pertanggungjawaban pasca-perjalanan dinas sesuai PMK No. 119/2023')

@section('content')
<div class="max-w-4xl bg-white rounded-2xl border border-slate-200 shadow-xs p-8 space-y-6">

    <!-- Info Header -->
    <div class="border-b border-slate-100 pb-4 flex justify-between items-center">
        <div>
            <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-amber-100 text-amber-800 uppercase">
                {{ $trip->nomor_surat }}
            </span>
            <h3 class="text-base font-bold text-slate-800 mt-1">{{ $trip->maksud_tujuan }}</h3>
            <p class="text-xs text-slate-500">Tujuan: {{ $trip->tujuan_kota }} &bull; Jadwal: {{ $trip->tanggal_berangkat }} s/d {{ $trip->tanggal_kembali }}</p>
        </div>
        <a href="{{ route('trips.show', $trip->id) }}" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-xl transition">
            Batal
        </a>
    </div>

    <!-- Banner Tautan Cetak DPR -->
    <div class="bg-sky-50 border border-sky-200 rounded-xl p-4 flex items-center justify-between text-xs text-sky-800">
        <div>
            <strong>Ada belanja perjalanan dinas yang tidak memiliki bukti nota/kuitansi?</strong>
            <p class="text-sky-600 text-[11px] mt-0.5">DPR otomatis memuat Uang Harian dan pos RAB yang diajukan di awal tanpa perlu input ulang.</p>
        </div>
        <a href="{{ route('templates.print.dpr', $trip->id) }}" target="_blank" class="px-3.5 py-1.5 bg-sky-600 hover:bg-sky-700 text-white font-bold rounded-lg text-xs transition flex items-center gap-1.5 shrink-0">
            <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24"><path d="M19 8H5c-1.66 0-3 1.34-3 3v6h4v4h12v-4h4v-6c0-1.66-1.34-3-3-3zm-3 11H8v-5h8v5zm3-7c-.55 0-1-.45-1-1s.45-1 1-1 1 .45 1 1-.45 1-1 1zm-1-9H6v4h12V3z"/></svg>
            <span>Buka & Cetak DPR &rarr;</span>
        </a>
    </div>

    <!-- Notifikasi Error Validasi Jika Berkas Gagal Diunggah -->
    @if ($errors->any())
    <div class="p-4 bg-rose-50 border border-rose-200 rounded-xl text-rose-800 text-xs space-y-1">
        <div class="flex items-center gap-2 font-bold">
            <i class="fa-solid fa-circle-exclamation text-rose-600 text-sm"></i>
            <span>Pengiriman berkas gagal diperoses:</span>
        </div>
        <ul class="list-disc list-inside space-y-0.5 mt-1">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <!-- Form Unggah Berkas Fisik -->
    <form action="{{ route('trips.store.spj', $trip->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf

        <div class="space-y-4">
            <h4 class="font-bold text-slate-800 text-xs uppercase tracking-wider border-b border-slate-100 pb-2">
                Dokumen Pertanggungjawaban SPJ Rampung
            </h4>

            <!-- 1. Lembar Visum Bertanda Tangan / Cap -->
            <div class="p-4 bg-slate-50 border border-slate-200 rounded-xl space-y-2">
                <label class="block text-xs font-bold text-slate-800">
                    1. Scan Lembar Visum SPD (Sudah Dicap & Ditandatangani Daerah Tujuan) *
                </label>
                <input type="file" name="file_visum[]" multiple required accept=".pdf,.jpg,.jpeg,.png" class="w-full text-xs p-2 bg-white border border-slate-300 rounded-lg focus:outline-none">
                <p class="text-[11px] text-slate-500">Bisa memilih 1 atau lebih file format PDF, JPG, PNG (Maks 10MB per file)</p>
            </div>

            <!-- 2. Kuitansi, Tiket, & Scan DPR Fisik -->
            <div class="p-4 bg-slate-50 border border-slate-200 rounded-xl space-y-2">
                <label class="block text-xs font-bold text-slate-800">
                    2. Bukti Kuitansi, Tiket/Boarding Pass, Bill Hotel, & Scan Dokumen DPR
                </label>
                <input type="file" name="file_kuitansi[]" multiple accept=".pdf,.jpg,.jpeg,.png" class="w-full text-xs p-2 bg-white border border-slate-300 rounded-lg focus:outline-none">
                <p class="text-[11px] text-slate-500">Bisa memilih banyak foto/file bukti pengeluaran sekaligus format PDF, JPG, PNG (Maks 10MB per file)</p>
            </div>

            <!-- 3. Laporan Pelaksanaan Tugas & Foto Dokumentasi -->
            <div class="p-4 bg-slate-50 border border-slate-200 rounded-xl space-y-2">
                <label class="block text-xs font-bold text-slate-800">
                    3. Berkas Laporan Hasil Pelaksanaan Tugas & Foto Kegiatan
                </label>
                <input type="file" name="file_laporan[]" multiple accept=".pdf,.doc,.docx,.jpg,.jpeg,.png" class="w-full text-xs p-2 bg-white border border-slate-300 rounded-lg focus:outline-none">
                <p class="text-[11px] text-slate-500">Format Word (.docx), PDF, atau foto kegiatan (Maks 10MB per file)</p>
            </div>
        </div>

        <div class="pt-4 border-t border-slate-100 flex justify-end gap-3">
            <button type="submit" class="px-6 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold rounded-xl shadow-xs transition flex items-center gap-2">
                <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
                <span>Simpan Berkas & Kirim ke Atasan</span>
            </button>
        </div>
    </form>

</div>
@endsection
