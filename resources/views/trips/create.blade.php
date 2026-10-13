@extends('layouts.app')

@section('title', 'Ajukan Perjadin')
@section('page_title', 'Form Pengajuan Perjalanan Dinas & Anggaran (Langkah 1/2)')
@section('page_subtitle', 'Isi rincian pokok penugasan, pilih personil rombongan tim, dan tentukan estimasi pos RAB')

@section('content')
<div class="max-w-5xl bg-white rounded-2xl border border-slate-200 shadow-xs p-8">
    <form action="{{ route('trips.store') }}" method="POST" class="space-y-8">
        @csrf

        <!-- 1. INFORMASI PENUGASAN -->
        <div class="space-y-4">
            <div class="border-b border-slate-100 pb-3 flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <span class="w-7 h-7 rounded-lg bg-sky-100 text-sky-700 font-bold flex items-center justify-center text-xs">1</span>
                    <h3 class="text-sm font-bold text-slate-800 uppercase tracking-wide">Informasi Pokok Penugasan</h3>
                </div>
                <span class="text-xs font-semibold px-2.5 py-1 bg-sky-50 text-sky-700 rounded-lg">Langkah 1 dari 2</span>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase mb-2">Tujuan Pengajuan (Atasan Penyetuju) *</label>
                <select name="bidang_tujuan" required class="w-full text-xs px-4 py-2.5 border border-slate-300 rounded-xl focus:ring-2 focus:ring-sky-500 focus:outline-none">
                    <option value="" disabled selected>-- Pilih Pejabat Penyetuju --</option>
                    <option value="Kepala Kantor Wilayah (Kakanwil)">Kepala Kantor Wilayah (Kakanwil) - Hendrik Pagiling, S.H., M.H.</option>
                    <option value="Kepala Divisi Pelayanan Hukum (Kadiv Yankum)">Kepala Divisi Pelayanan Hukum (Kadiv Yankum) - Herman Prasetyo, S.H., M.H.</option>
                    <option value="Kepala Divisi P3H (Kadiv P3H)">Kepala Divisi P3H (Kadiv P3H) - Rina Wulandari, S.H., M.H.</option>
                    <option value="Kepala Bagian Umum (KABAG)">Kepala Bagian Umum (KABAG) - Ahmad Faisal, S.Sos., M.M.</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase mb-2">Maksud / Tujuan Perjalanan Dinas *</label>
                <textarea name="maksud_tujuan" rows="3" required placeholder="Contoh: Koordinasi Penguatan Layanan Kekayaan Intelektual..." class="w-full text-xs px-4 py-2.5 border border-slate-300 rounded-xl focus:ring-2 focus:ring-sky-500 focus:outline-none"></textarea>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-2">Kota Asal *</label>
                    <input type="text" name="asal_kota" value="Palu" required class="w-full text-xs px-4 py-2.5 border border-slate-300 rounded-xl focus:ring-2 focus:ring-sky-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-2">Provinsi Tujuan *</label>
                    <input type="text" name="provinsi_tujuan" value="Sulawesi Tengah" required class="w-full text-xs px-4 py-2.5 border border-slate-300 rounded-xl focus:ring-2 focus:ring-sky-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-2">Kabupaten / Kota Tujuan *</label>
                    <input type="text" name="tujuan_kota" placeholder="Contoh: Kab. Morowali" required class="w-full text-xs px-4 py-2.5 border border-slate-300 rounded-xl focus:ring-2 focus:ring-sky-500 focus:outline-none">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-2">Tanggal Berangkat *</label>
                    <input type="date" name="tanggal_berangkat" required class="w-full text-xs px-4 py-2.5 border border-slate-300 rounded-xl focus:ring-2 focus:ring-sky-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-2">Tanggal Kembali *</label>
                    <input type="date" name="tanggal_kembali" required class="w-full text-xs px-4 py-2.5 border border-slate-300 rounded-xl focus:ring-2 focus:ring-sky-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-2">Moda Transportasi *</label>
                    <select name="moda_transportasi" class="w-full text-xs px-4 py-2.5 border border-slate-300 rounded-xl focus:ring-2 focus:ring-sky-500 focus:outline-none">
                        <option value="Kendaraan dinas / operasional">Kendaraan dinas / operasional</option>
                        <option value="Transportasi Darat Umum">Transportasi Darat Umum</option>
                        <option value="Pesawat Udara">Pesawat Udara</option>
                        <option value="Transportasi Laut / Kapal">Transportasi Laut / Kapal</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- 2. ROMBONGAN TIM PELAKSANA (PENGAJUAN BANYAK ORANG DALAM 1 SURAT) -->
        <div class="space-y-3 pt-2">
            <div class="border-b border-slate-100 pb-3 flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <span class="w-7 h-7 rounded-lg bg-indigo-100 text-indigo-700 font-bold flex items-center justify-center text-xs">2</span>
                    <h3 class="text-sm font-bold text-slate-800 uppercase tracking-wide">Rombongan Tim Pelaksana</h3>
                </div>
                <span class="text-xs text-slate-500">Anda otomatis terdaftar sebagai <strong>Ketua Tim</strong></span>
            </div>

            <p class="text-xs text-slate-500">Pilih rekan pegawai yang ikut dalam penugasan ini (lampiran Surat Tugas otomatis memuat nama-nama ini):</p>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-3 max-h-48 overflow-y-auto p-3 border border-slate-200 rounded-xl bg-slate-50/50">
                @forelse($pegawai as $p)
                <label class="flex items-center gap-3 p-2 bg-white rounded-lg border border-slate-200 text-xs hover:border-sky-300 cursor-pointer">
                    <input type="checkbox" name="members[]" value="{{ $p->id }}" class="rounded text-sky-600 focus:ring-sky-500">
                    <div>
                        <span class="font-bold text-slate-800">{{ $p->name }}{{ $p->gelar ? ', '.$p->gelar : '' }}</span>
                        <span class="block text-[11px] text-slate-500">NIP: {{ $p->nip }} &bull; {{ $p->jabatan }}</span>
                    </div>
                </label>
                @empty
                <p class="text-xs text-slate-400 col-span-2 py-2">Tidak ada data pegawai lain di database.</p>
                @endforelse
            </div>
        </div>

        <!-- 3. ESTIMASI ANGGARAN PERJADIN (RAB) -->
        <div class="space-y-4 pt-2">
            <div class="border-b border-slate-100 pb-3 flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <span class="w-7 h-7 rounded-lg bg-emerald-100 text-emerald-700 font-bold flex items-center justify-center text-xs">3</span>
                    <h3 class="text-sm font-bold text-slate-800 uppercase tracking-wide">Rencana Anggaran Biaya (RAB Diajukan)</h3>
                </div>
                <span class="text-xs text-slate-500">Standar Biaya Masukan PMK No. 119/2023</span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="p-4 bg-slate-50 border border-slate-200 rounded-xl space-y-2">
                    <label class="block text-xs font-bold text-slate-800">1. Biaya Transportasi (BBM, Tol, Tiket)</label>
                    <input type="number" name="budget_transport" placeholder="Nominal Rp" value="0" class="w-full text-xs px-3 py-2 bg-white border border-slate-300 rounded-lg focus:ring-2 focus:ring-sky-500 focus:outline-none">
                    <input type="text" name="desc_transport" value="BBM, Tol, dan Tiket Transport" class="w-full text-[11px] px-3 py-1.5 bg-white border border-slate-200 rounded-lg text-slate-600">
                </div>

                <div class="p-4 bg-slate-50 border border-slate-200 rounded-xl space-y-2">
                    <label class="block text-xs font-bold text-slate-800">2. Biaya Penginapan / Hotel</label>
                    <input type="number" name="budget_hotel" placeholder="Nominal Rp" value="0" class="w-full text-xs px-3 py-2 bg-white border border-slate-300 rounded-lg focus:ring-2 focus:ring-sky-500 focus:outline-none">
                    <input type="text" name="desc_hotel" value="Hotel / Penginapan Tempat Tugas" class="w-full text-[11px] px-3 py-1.5 bg-white border border-slate-200 rounded-lg text-slate-600">
                </div>

                <div class="p-4 bg-slate-50 border border-slate-200 rounded-xl space-y-2">
                    <label class="block text-xs font-bold text-slate-800">3. Uang Harian (Uang Saku & Konsumsi)</label>
                    <input type="number" name="budget_uang_harian" placeholder="Nominal Rp" value="0" class="w-full text-xs px-3 py-2 bg-white border border-slate-300 rounded-lg focus:ring-2 focus:ring-sky-500 focus:outline-none">
                    <input type="text" name="desc_uang_harian" value="Uang saku & konsumsi selama dinas" class="w-full text-[11px] px-3 py-1.5 bg-white border border-slate-200 rounded-lg text-slate-600">
                </div>

                <div class="p-4 bg-slate-50 border border-slate-200 rounded-xl space-y-2">
                    <label class="block text-xs font-bold text-slate-800">4. Biaya Lainnya / Biaya Riil Tak Terduga</label>
                    <input type="number" name="budget_lainnya" placeholder="Nominal Rp" value="0" class="w-full text-xs px-3 py-2 bg-white border border-slate-300 rounded-lg focus:ring-2 focus:ring-sky-500 focus:outline-none">
                    <input type="text" name="desc_lainnya" value="Biaya representasi / tak terduga" class="w-full text-[11px] px-3 py-1.5 bg-white border border-slate-200 rounded-lg text-slate-600">
                </div>
            </div>
        </div>

        <!-- Tombol Lanjut ke Langkah 2 -->
        <div class="pt-6 border-t border-slate-100 flex justify-end gap-3">
            <a href="{{ route('dashboard') }}" class="px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-xl transition">Batal</a>
            <button type="submit" class="px-6 py-2.5 bg-sky-600 hover:bg-sky-700 text-white text-xs font-bold rounded-xl shadow-xs transition flex items-center gap-2">
                <span>Lanjut ke Pratinjau Dokumen & Lampiran</span>
                <i class="fa-solid fa-arrow-right"></i>
            </button>
        </div>
    </form>
</div>
@endsection
