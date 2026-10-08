@extends('layouts.app')

@section('title', 'Dokumen & Syarat Perjadin')
@section('page_title', 'Persyaratan & Berkas Perjalanan Dinas')
@section('page_subtitle', 'Standar operasional dokumen resmi Kanwil Kemenkumham Sulawesi Tengah')

@section('content')
<div class="space-y-8 max-w-7xl">

    <!-- FASE 1: SEBELUM PERJALANAN (PERSYARATAN BERANGKAT) -->
    <div class="space-y-4">
        <div class="flex items-center gap-3">
            <span class="w-8 h-8 rounded-lg bg-sky-600 text-white flex items-center justify-center font-bold text-sm shadow-xs">1</span>
            <div>
                <h3 class="font-bold text-slate-900 text-base">Dokumen Sebelum Perjalanan (Persyaratan Berangkat)</h3>
                <p class="text-xs text-slate-500">Wajib diterbitkan, disetujui atasan, dan ditandatangani sebelum melaksanakan penugasan di lapangan</p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
            <!-- 1. Surat Tugas (ST) & Lampiran -->
            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs flex flex-col justify-between hover:border-sky-300 transition">
                <div>
                    <div class="w-10 h-10 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center text-lg mb-3">
                        <i class="fa-solid fa-file-contract"></i>
                    </div>
                    <h4 class="font-bold text-slate-800 text-sm">Surat Tugas (ST) & Lampiran Tim</h4>
                    <p class="text-xs text-slate-500 mt-1 leading-relaxed">
                        Surat Perintah Kakanwil memuat konsiderans menimbang, dasar regulasi, dan lampiran daftar nama pelaksana kegiatan dinas.
                    </p>
                </div>
                <div class="mt-5 pt-3 border-t border-slate-100">
                    <a href="{{ route('templates.print.st', $latestTrip->id ?? '') }}" target="_blank" class="w-full py-2 bg-sky-600 hover:bg-sky-700 text-white rounded-xl text-xs font-bold transition flex items-center justify-center gap-2 shadow-xs">
                        <i class="fa-solid fa-print"></i>
                        <span>Cetak ST & Lampiran</span>
                    </a>
                </div>
            </div>

            <!-- 2. SPD Lembar Depan -->
            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs flex flex-col justify-between hover:border-indigo-300 transition">
                <div>
                    <div class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center text-lg mb-3">
                        <i class="fa-solid fa-id-card"></i>
                    </div>
                    <h4 class="font-bold text-slate-800 text-sm">SPD Lembar Depan (10 Butir)</h4>
                    <p class="text-xs text-slate-500 mt-1 leading-relaxed">
                        Format resmi Kemenkeu yang ditandatangani PPK memuat nama pegawai, moda angkutan, pembebanan anggaran, dan mata anggaran akun (MAK).
                    </p>
                </div>
                <div class="mt-5 pt-3 border-t border-slate-100">
                    <a href="{{ route('templates.print.spd.depan', $latestTrip->id ?? '') }}" target="_blank" class="w-full py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-xs font-bold transition flex items-center justify-center gap-2 shadow-xs">
                        <i class="fa-solid fa-print"></i>
                        <span>Cetak SPD Lembar Depan</span>
                    </a>
                </div>
            </div>

            <!-- 3. Visum SPD Lembar Belakang -->
            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs flex flex-col justify-between hover:border-emerald-300 transition">
                <div>
                    <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-lg mb-3">
                        <i class="fa-solid fa-stamp"></i>
                    </div>
                    <h4 class="font-bold text-slate-800 text-sm">Lembar Visum SPD (Belakang)</h4>
                    <p class="text-xs text-slate-500 mt-1 leading-relaxed">
                        Kolom matriks stempel dan paraf kedatangan serta keberangkatan fisik instansi pemerintah di wilayah tujuan penugasan.
                    </p>
                </div>
                <div class="mt-5 pt-3 border-t border-slate-100">
                    <a href="{{ route('templates.print.visum', $latestTrip->id ?? '') }}" target="_blank" class="w-full py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-bold transition flex items-center justify-center gap-2 shadow-xs">
                        <i class="fa-solid fa-print"></i>
                        <span>Cetak Lembar Visum</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- FASE 2: SETELAH PERJALANAN (SPJ RAMPUNG & LAPORAN KEGIATAN) -->
    <div class="space-y-4 pt-4 border-t border-slate-200/80">
        <div class="flex items-center gap-3">
            <span class="w-8 h-8 rounded-lg bg-emerald-600 text-white flex items-center justify-center font-bold text-sm shadow-xs">2</span>
            <div>
                <h3 class="font-bold text-slate-900 text-base">Dokumen Setelah Perjalanan (SPJ Rampung & Pelaporan)</h3>
                <p class="text-xs text-slate-500">Wajib diinput dan diverifikasi setelah perjalanan dinas selesai untuk pertanggungjawaban anggaran</p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
            <!-- 4. Rincian Biaya & SPD Rampung -->
            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs flex flex-col justify-between hover:border-sky-300 transition">
                <div>
                    <div class="w-10 h-10 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center text-lg mb-3">
                        <i class="fa-solid fa-calculator"></i>
                    </div>
                    <h4 class="font-bold text-slate-800 text-sm">Rincian Biaya & SPD Rampung</h4>
                    <p class="text-xs text-slate-500 mt-1 leading-relaxed">
                        Format rincian riil pengeluaran transportasi, uang harian, dan hotel yang ditandatangani pelaksana, bendahara pengeluaran, dan PPK.
                    </p>
                </div>
                <div class="mt-5 pt-3 border-t border-slate-100">
                    <a href="{{ route('templates.print.rincian', $latestTrip->id ?? '') }}" target="_blank" class="w-full py-2 bg-sky-600 hover:bg-sky-700 text-white rounded-xl text-xs font-bold transition flex items-center justify-center gap-2 shadow-xs">
                        <i class="fa-solid fa-print"></i>
                        <span>Cetak Rincian Rampung</span>
                    </a>
                </div>
            </div>

            <!-- 5. Daftar Pengeluaran Riil (DPR) -->
            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs flex flex-col justify-between hover:border-indigo-300 transition">
                <div>
                    <div class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center text-lg mb-3">
                        <i class="fa-solid fa-file-invoice"></i>
                    </div>
                    <h4 class="font-bold text-slate-800 text-sm">Daftar Pengeluaran Riil (DPR)</h4>
                    <p class="text-xs text-slate-500 mt-1 leading-relaxed">
                        Surat pernyataan pelaksana atas pengeluaran yang tidak diperoleh bukti kuitansi (seperti uang harian dan transport lokal).
                    </p>
                </div>
                <div class="mt-5 pt-3 border-t border-slate-100">
                    <a href="{{ route('templates.print.dpr', $latestTrip->id ?? '') }}" target="_blank" class="w-full py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-xs font-bold transition flex items-center justify-center gap-2 shadow-xs">
                        <i class="fa-solid fa-print"></i>
                        <span>Cetak Formulir DPR</span>
                    </a>
                </div>
            </div>

            <!-- 6. Kuitansi Pembayaran Lunas -->
            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs flex flex-col justify-between hover:border-emerald-300 transition">
                <div>
                    <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-lg mb-3">
                        <i class="fa-solid fa-receipt"></i>
                    </div>
                    <h4 class="font-bold text-slate-800 text-sm">Kuitansi Pembayaran Lunas</h4>
                    <p class="text-xs text-slate-500 mt-1 leading-relaxed">
                        Bukti tanda penerimaan lunas dari Kuasa Pengguna Anggaran (KPA) lengkap dengan beban MAK dan kalimat terbilang rupiah.
                    </p>
                </div>
                <div class="mt-5 pt-3 border-t border-slate-100">
                    <a href="{{ route('templates.print.kuitansi', $latestTrip->id ?? '') }}" target="_blank" class="w-full py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-bold transition flex items-center justify-center gap-2 shadow-xs">
                        <i class="fa-solid fa-print"></i>
                        <span>Cetak Kuitansi Lunas</span>
                    </a>
                </div>
            </div>

            <!-- 7. Daftar Nominatif Tim -->
            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs flex flex-col justify-between hover:border-amber-300 transition">
                <div>
                    <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center text-lg mb-3">
                        <i class="fa-solid fa-table-list"></i>
                    </div>
                    <h4 class="font-bold text-slate-800 text-sm">Daftar Nominatif Perjadin</h4>
                    <p class="text-xs text-slate-500 mt-1 leading-relaxed">
                        Matriks transfer pembayaran per personil: nominal transport, uang saku, penginapan, nama bank, dan nomor rekening penerima.
                    </p>
                </div>
                <div class="mt-5 pt-3 border-t border-slate-100">
                    <a href="{{ route('templates.print.nominatif', $latestTrip->id ?? '') }}" target="_blank" class="w-full py-2 bg-amber-600 hover:bg-amber-700 text-white rounded-xl text-xs font-bold transition flex items-center justify-center gap-2 shadow-xs">
                        <i class="fa-solid fa-print"></i>
                        <span>Cetak Daftar Nominatif</span>
                    </a>
                </div>
            </div>

            <!-- 8. Laporan Pelaksanaan Kegiatan -->
            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs flex flex-col justify-between hover:border-cyan-300 transition">
                <div>
                    <div class="w-10 h-10 rounded-xl bg-cyan-50 text-cyan-600 flex items-center justify-center text-lg mb-3">
                        <i class="fa-solid fa-book-open"></i>
                    </div>
                    <h4 class="font-bold text-slate-800 text-sm">Laporan Hasil Pelaksanaan</h4>
                    <p class="text-xs text-slate-500 mt-1 leading-relaxed">
                        Naskah laporan komprehensif (Pendahuluan, Hasil Kegiatan Koordinasi di Daerah, dan Penutup) ditandatangani semua anggota tim.
                    </p>
                </div>
                <div class="mt-5 pt-3 border-t border-slate-100">
                    <a href="{{ route('templates.print.laporan', $latestTrip->id ?? '') }}" target="_blank" class="w-full py-2 bg-cyan-600 hover:bg-cyan-700 text-white rounded-xl text-xs font-bold transition flex items-center justify-center gap-2 shadow-xs">
                        <i class="fa-solid fa-print"></i>
                        <span>Cetak Laporan Kegiatan</span>
                    </a>
                </div>
            </div>

            <!-- 9. SPTJM -->
            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs flex flex-col justify-between hover:border-red-300 transition">
                <div>
                    <div class="w-10 h-10 rounded-xl bg-red-50 text-red-600 flex items-center justify-center text-lg mb-3">
                        <i class="fa-solid fa-scale-balanced"></i>
                    </div>
                    <h4 class="font-bold text-slate-800 text-sm">Surat Tanggung Jawab Mutlak (SPTJM)</h4>
                    <p class="text-xs text-slate-500 mt-1 leading-relaxed">
                        Surat pernyataan pelaksana atas keabsahan seluruh bukti pengeluaran dan komitmen setor kembali jika terjadi temuan kelebihan bayar.
                    </p>
                </div>
                <div class="mt-5 pt-3 border-t border-slate-100">
                    <a href="{{ route('templates.print.sptjm', $latestTrip->id ?? '') }}" target="_blank" class="w-full py-2 bg-red-600 hover:bg-red-700 text-white rounded-xl text-xs font-bold transition flex items-center justify-center gap-2 shadow-xs">
                        <i class="fa-solid fa-print"></i>
                        <span>Cetak Dokumen SPTJM</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
