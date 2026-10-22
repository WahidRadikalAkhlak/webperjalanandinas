@extends('layouts.app')

@section('title', 'Input Personil Nota Dinas')
@section('page_title', 'Form Persiapan Nota Dinas')
@section('page_subtitle', 'Tentukan personil yang akan bertugas dan rincian kegiatan sebelum mencetak Nota Dinas')

@section('content')
<div class="max-w-4xl bg-white rounded-2xl border border-slate-200 shadow-xs p-8 space-y-6" x-data="{ openModal: false }">

    <div class="border-b border-slate-100 pb-4 flex justify-between items-center">
        <div>
            <h3 class="text-base font-bold text-slate-800">Formulir Nota Dinas Permohonan Surat Tugas</h3>
            <p class="text-xs text-slate-500">Isi rincian pengirim, bidang pelaksana, dan pilih personil yang bertugas</p>
        </div>
        <a href="{{ route('templates.index') }}" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-xl transition">
            Kembali
        </a>
    </div>

    <form action="{{ route('templates.print.nota_dinas', $trip->id ?? null) }}" method="POST" target="_blank" class="space-y-6">
        @csrf

        <!-- Nomor & Tanggal Nota Dinas -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Nomor Nota Dinas *</label>
                <input type="text" name="nomor_nota" value="W.24-UM.01.01-" required class="w-full text-xs px-3.5 py-2.5 border border-slate-300 rounded-xl focus:ring-2 focus:ring-sky-500 focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Tanggal Nota Dinas *</label>
                <input type="text" name="tanggal_nota" value="" placeholder="Contoh: 23 Oktober 2026" required class="w-full text-xs px-3.5 py-2.5 border border-slate-300 rounded-xl focus:ring-2 focus:ring-sky-500 focus:outline-none">
            </div>
        </div>

        <!-- Jabatan Pengirim, Bidang Pelaksana & Penandatangan -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Dari (Jabatan Pengirim) *</label>
                <input type="text" name="jabatan_pengirim" value="" required placeholder="Contoh: Kepala Divisi Pelayanan Hukum" class="w-full text-xs px-3.5 py-2.5 border border-slate-300 rounded-xl focus:ring-2 focus:ring-sky-500 focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Bidang / Subbidang Pelaksana *</label>
                <input type="text" name="bidang" value="" required placeholder="Contoh: Bidang Pelayanan Hukum" class="w-full text-xs px-3.5 py-2.5 border border-slate-300 rounded-xl focus:ring-2 focus:ring-sky-500 focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Pejabat Penandatangan *</label>
                <input type="text" name="pejabat_penandatangan" value="" required placeholder="Nama Pejabat Penandatangan" class="w-full text-xs px-3.5 py-2.5 border border-slate-300 rounded-xl focus:ring-2 focus:ring-sky-500 focus:outline-none">
            </div>
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Uraian Pelaksanaan Kegiatan *</label>
            <textarea name="kegiatan" rows="3" required placeholder="Tuliskan maksud atau uraian penugasan yang akan dilaksanakan..." class="w-full text-xs px-3.5 py-2.5 border border-slate-300 rounded-xl focus:ring-2 focus:ring-sky-500 focus:outline-none leading-relaxed"></textarea>
        </div>

        <!-- Pemilihan Personil yang Bertugas -->
        <div class="space-y-3">
            <div class="flex items-center justify-between border-b border-slate-100 pb-2">
                <div>
                    <label class="text-xs font-bold text-slate-800 uppercase tracking-wider block">
                        Pilih Personil yang Akan Bertugas
                    </label>
                    <span class="text-[11px] text-slate-400">Centang pegawai yang ditugaskan dalam Nota Dinas</span>
                </div>
                <!-- Tombol Buka Pop-up Tambah Pegawai -->
                <button type="button" @click="openModal = true" class="px-3 py-1.5 bg-sky-50 hover:bg-sky-100 text-sky-700 border border-sky-200 text-xs font-bold rounded-lg transition flex items-center gap-1.5">
                    <i class="fa-solid fa-user-plus text-[11px]"></i>
                    <span>+ Tambah Pegawai Baru</span>
                </button>
            </div>

            <!-- List Pegawai -->
            <div class="max-h-64 overflow-y-auto border border-slate-200 rounded-xl divide-y divide-slate-100 p-2">
                @forelse($pegawai as $p)
                <label class="flex items-center gap-3 p-2.5 hover:bg-slate-50 rounded-lg cursor-pointer text-xs">
                    <input type="checkbox" name="personil_ids[]" value="{{ $p->id }}" class="w-4 h-4 text-sky-600 rounded border-slate-300 focus:ring-sky-500">
                    <div class="flex-1">
                        <strong class="text-slate-800">{{ $p->name }}{{ $p->gelar ? ', '.$p->gelar : '' }}</strong>
                        <span class="block text-[11px] text-slate-400">
                            NIP: {{ $p->nip ?? '-' }} &bull; Gol: {{ $p->golongan ?? '-' }} ({{ $p->pangkat ?? '-' }}) &bull; {{ $p->jabatan ?? '-' }}
                        </span>
                    </div>
                </label>
                @empty
                <div class="p-4 text-center text-slate-400 text-xs">
                    Belum ada data pegawai. Silakan klik tombol <strong>+ Tambah Pegawai Baru</strong> di atas.
                </div>
                @endforelse
            </div>
        </div>

        <div class="pt-4 border-t border-slate-100 flex justify-end gap-3">
            <button type="submit" class="px-6 py-2.5 bg-sky-600 hover:bg-sky-700 text-white text-xs font-bold rounded-xl shadow-xs transition flex items-center gap-2">
                <i class="fa-solid fa-print"></i>
                <span>Pratinjau & Cetak Nota Dinas</span>
            </button>
        </div>
    </form>

    <!-- Modal Pop-up Tambah Pegawai Baru -->
    <div x-show="openModal" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4" x-cloak>
        <div class="bg-white rounded-2xl max-w-md w-full p-6 space-y-4 shadow-xl" @click.away="openModal = false">
            <div class="flex justify-between items-center border-b border-slate-100 pb-3">
                <h4 class="font-bold text-sm text-slate-800">Tambah Data Pegawai Kanwil</h4>
                <button type="button" @click="openModal = false" class="text-slate-400 hover:text-slate-600">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <form action="{{ route('employees.quick_store') }}" method="POST" class="space-y-3">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">NIP *</label>
                    <input type="text" name="nip" required placeholder="Contoh: 198701102006041001" class="w-full text-xs px-3 py-2 border border-slate-300 rounded-lg focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Nama Lengkap (Tanpa Gelar) *</label>
                    <input type="text" name="name" required placeholder="Contoh: Herry Kresnawan" class="w-full text-xs px-3 py-2 border border-slate-300 rounded-lg focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Gelar Akademik</label>
                    <input type="text" name="gelar" placeholder="Contoh: S.H. / S.E / M.H." class="w-full text-xs px-3 py-2 border border-slate-300 rounded-lg focus:outline-none">
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Pangkat</label>
                        <input type="text" name="pangkat" placeholder="Contoh: Penata Tk.I" class="w-full text-xs px-3 py-2 border border-slate-300 rounded-lg focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Golongan</label>
                        <input type="text" name="golongan" placeholder="Contoh: III/d atau IX" class="w-full text-xs px-3 py-2 border border-slate-300 rounded-lg focus:outline-none">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Jabatan *</label>
                    <input type="text" name="jabatan" required placeholder="Contoh: Analis Kekayaan Intelektual Ahli Muda" class="w-full text-xs px-3 py-2 border border-slate-300 rounded-lg focus:outline-none">
                </div>

                <div class="pt-3 border-t border-slate-100 flex justify-end gap-2">
                    <button type="button" @click="openModal = false" class="px-4 py-2 bg-slate-100 text-slate-600 text-xs font-bold rounded-lg">Batal</button>
                    <button type="submit" class="px-4 py-2 bg-sky-600 hover:bg-sky-700 text-white text-xs font-bold rounded-lg">Simpan Pegawai</button>
                </div>
            </form>
        </div>
    </div>

</div>

<!-- AlpineJS CDN untuk Modal -->
<script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
@endsection
