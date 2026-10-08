@extends('layouts.app')

@section('title', 'Template Dokumen')
@section('page_title', 'Template Dokumen Perjalanan Dinas')
@section('page_subtitle', 'Format baku administrasi perjalanan dinas Kanwil Kemenkum Sulawesi Tengah')

@section('content')
<div class="space-y-6 max-w-7xl">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        <!-- 1. Surat Tugas -->
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs flex flex-col justify-between">
            <div class="flex items-start gap-4">
                <div class="w-12 h-12 rounded-xl bg-sky-100 text-sky-700 flex items-center justify-center text-xl flex-shrink-0">
                    <i class="fa-solid fa-file-contract"></i>
                </div>
                <div>
                    <h4 class="font-bold text-slate-900 text-sm">Surat Tugas (ST)</h4>
                    <p class="text-xs text-slate-500 mt-1">Surat Perintah resmi kepala kantor wilayah dengan lampiran nama rombongan tim dan dasar hukum penugasan dinas.</p>
                </div>
            </div>
            <div class="mt-6 pt-4 border-t border-slate-100 flex justify-end">
                <button onclick="alert('Membuka format cetak Surat Tugas')" class="px-4 py-2 bg-sky-600 hover:bg-sky-700 text-white rounded-xl text-xs font-bold transition flex items-center gap-2">
                    <i class="fa-solid fa-print"></i>
                    <span>Cetak Template ST</span>
                </button>
            </div>
        </div>

        <!-- 2. SPD Depan -->
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs flex flex-col justify-between">
            <div class="flex items-start gap-4">
                <div class="w-12 h-12 rounded-xl bg-indigo-100 text-indigo-700 flex items-center justify-center text-xl flex-shrink-0">
                    <i class="fa-solid fa-id-card"></i>
                </div>
                <div>
                    <h4 class="font-bold text-slate-900 text-sm">Surat Perjalanan Dinas (SPD) - Lembar Depan</h4>
                    <p class="text-xs text-slate-500 mt-1">Format 10 butir isian rincian pembebanan anggaran, moda transportasi, dan tingkatan biaya perjalanan dinas.</p>
                </div>
            </div>
            <div class="mt-6 pt-4 border-t border-slate-100 flex justify-end">
                <button onclick="alert('Membuka format cetak SPD Lembar 1')" class="px-4 py-2 bg-sky-600 hover:bg-sky-700 text-white rounded-xl text-xs font-bold transition flex items-center gap-2">
                    <i class="fa-solid fa-print"></i>
                    <span>Cetak Lembar SPD</span>
                </button>
            </div>
        </div>

        <!-- 3. Visum SPD Belakang -->
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs flex flex-col justify-between">
            <div class="flex items-start gap-4">
                <div class="w-12 h-12 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center text-xl flex-shrink-0">
                    <i class="fa-solid fa-stamp"></i>
                </div>
                <div>
                    <h4 class="font-bold text-slate-900 text-sm">Lembar Visum SPD - Lembar Belakang</h4>
                    <p class="text-xs text-slate-500 mt-1">Matriks cap/stempel instansi tujuan untuk bukti kedatangan dan keberangkatan fisik di daerah penugasan.</p>
                </div>
            </div>
            <div class="mt-6 pt-4 border-t border-slate-100 flex justify-end">
                <button onclick="alert('Membuka format Lembar Visum')" class="px-4 py-2 bg-sky-600 hover:bg-sky-700 text-white rounded-xl text-xs font-bold transition flex items-center gap-2">
                    <i class="fa-solid fa-print"></i>
                    <span>Cetak Lembar Visum</span>
                </button>
            </div>
        </div>

        <!-- 4. SPTJM -->
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs flex flex-col justify-between">
            <div class="flex items-start gap-4">
                <div class="w-12 h-12 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center text-xl flex-shrink-0">
                    <i class="fa-solid fa-scale-balanced"></i>
                </div>
                <div>
                    <h4 class="font-bold text-slate-900 text-sm">Surat Pernyataan Tanggung Jawab Mutlak (SPTJM)</h4>
                    <p class="text-xs text-slate-500 mt-1">Pernyataan keabsahan bukti pengeluaran riil dan komitmen kesediaan pengembalian kas jika terdapat kelebihan bayar.</p>
                </div>
            </div>
            <div class="mt-6 pt-4 border-t border-slate-100 flex justify-end">
                <button onclick="alert('Membuka format SPTJM')" class="px-4 py-2 bg-sky-600 hover:bg-sky-700 text-white rounded-xl text-xs font-bold transition flex items-center gap-2">
                    <i class="fa-solid fa-print"></i>
                    <span>Cetak Dokumen SPTJM</span>
                </button>
            </div>
        </div>
    </div>
</div>
@endsection
