@extends('layouts.app')

@section('title', 'Ajukan Perjadin')
@section('page_title', 'Form Pengajuan Perjalanan Dinas')
@section('page_subtitle', 'Isi rincian maksud perjalanan, pejabat tujuan, dan tujuan tugas')

@section('content')
<div class="max-w-4xl bg-white rounded-2xl border border-slate-200 shadow-xs p-8">
    <form action="{{ route('trips.store') }}" method="POST" class="space-y-6">
        @csrf

        <!-- Tujuan Atasan -->
        <div>
            <label class="block text-xs font-bold text-slate-700 uppercase mb-2">Tujuan Pengajuan (Atasan Penyetuju) *</label>
            <select name="bidang_tujuan" required class="w-full text-xs px-4 py-2.5 border border-slate-300 rounded-xl focus:ring-2 focus:ring-sky-500 focus:outline-none">
                <option value="Divisi Pelayanan Hukum (Kadiv Yankum)">Divisi Pelayanan Hukum (Kadiv Yankum)</option>
                <option value="Divisi P3H (Kadiv P3H)">Divisi P3H (Kadiv P3H)</option>
                <option value="Bagian Umum (KABAG)">Bagian Umum (KABAG)</option>
                <option value="Pimpinan Kantor Wilayah (Kakanwil)">Pimpinan Kantor Wilayah (Kakanwil)</option>
            </select>
        </div>

        <!-- Maksud dan Tujuan -->
        <div>
            <label class="block text-xs font-bold text-slate-700 uppercase mb-2">Maksud / Tujuan Perjalanan *</label>
            <textarea name="maksud_tujuan" rows="3" required placeholder="Tuliskan maksud penugasan perjalanan dinas..." class="w-full text-xs px-4 py-2.5 border border-slate-300 rounded-xl focus:ring-2 focus:ring-sky-500 focus:outline-none"></textarea>
        </div>

        <!-- Kota Asal & Tujuan -->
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
                <input type="text" name="tujuan_kota" placeholder="Contoh: Kab. Poso" required class="w-full text-xs px-4 py-2.5 border border-slate-300 rounded-xl focus:ring-2 focus:ring-sky-500 focus:outline-none">
            </div>
        </div>

        <!-- Jadwal Tanggal -->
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

        <div class="pt-4 flex justify-end gap-3 border-t border-slate-100">
            <a href="{{ route('dashboard') }}" class="px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-xl transition">Batal</a>
            <button type="submit" class="px-5 py-2.5 bg-sky-600 hover:bg-sky-700 text-white text-xs font-bold rounded-xl shadow-xs transition">Kirim Pengajuan</button>
        </div>
    </form>
</div>
@endsection
