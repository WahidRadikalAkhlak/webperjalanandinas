@extends('layouts.app')

@section('title', 'Ajukan Perjalanan Dinas')
@section('page_title', 'Form Pengajuan Perjalanan Dinas')
@section('page_subtitle', 'Pengajuan penugasan dinas oleh Kepegawaian (PPK) untuk diteruskan ke Bendahara Pengeluaran')

@section('content')
<div class="max-w-4xl bg-white rounded-2xl border border-slate-200 shadow-xs p-8 space-y-6">

    <div class="border-b border-slate-100 pb-4 flex justify-between items-center">
        <div>
            <h3 class="text-base font-bold text-slate-800">Informasi Pokok Penugasan</h3>
            <p class="text-xs text-slate-500">Rincian penugasan dan berkas Nota Dinas akan dikirim langsung ke Bendahara untuk penetapan pos RAB dan penerbitan ST/SPD.</p>
        </div>
        <span class="px-3 py-1 bg-sky-50 text-sky-700 text-xs font-bold rounded-full border border-sky-100">
            Kepegawaian / PPK
        </span>
    </div>

    @if ($errors->any())
    <div class="p-3.5 bg-rose-50 border border-rose-200 rounded-xl text-xs text-rose-700 space-y-1">
        <strong class="block font-bold">Terjadi kesalahan pada formulir:</strong>
        <ul class="list-disc list-inside space-y-0.5">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <form action="{{ route('trips.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf

        <!-- Nomor Nota Dinas (Manual / Otomatis) -->
        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Nomor Nota Dinas (Opsional)</label>
            <input type="text" name="nomor_nota_dinas" value="{{ old('nomor_nota_dinas') }}"
                   placeholder="Kosongkan untuk nomor urut otomatis (Contoh: W.24-UM.01.01-001 TAHUN 2026)"
                   class="w-full text-xs px-3.5 py-2.5 border border-slate-300 rounded-xl focus:ring-2 focus:ring-sky-500 focus:outline-none">
            <span class="text-[11px] text-slate-400 mt-1 block">Jika dikosongkan, sistem akan otomatis membuat nomor urut berurutan berdasarkan tahun pengajuan.</span>
        </div>

        <!-- Bidang / Divisi Pelaksana -->
        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Bidang / Subbidang Pemohon *</label>
            <input type="text" name="bidang_tujuan" value="{{ old('bidang_tujuan') }}" required placeholder="Contoh: Divisi Pelayanan Hukum / Bidang Kekayaan Intelektual" class="w-full text-xs px-3.5 py-2.5 border border-slate-300 rounded-xl focus:ring-2 focus:ring-sky-500 focus:outline-none">
        </div>

        <!-- Maksud & Tujuan -->
        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Maksud / Tujuan Perjalanan Dinas *</label>
            <textarea name="maksud_tujuan" rows="3" required placeholder="Contoh: Penguatan Tugas dan Fungsi Layanan Kekayaan Intelektual melalui Kegiatan Sosialisasi dan Pencegahan Pelanggaran KI" class="w-full text-xs px-3.5 py-2.5 border border-slate-300 rounded-xl focus:ring-2 focus:ring-sky-500 focus:outline-none leading-relaxed">{{ old('maksud_tujuan') }}</textarea>
        </div>

        <!-- Kota Asal, Provinsi & Kota Tujuan -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Kota Asal *</label>
                <input type="text" name="asal_kota" value="{{ old('asal_kota', 'Palu') }}" required class="w-full text-xs px-3.5 py-2.5 border border-slate-300 rounded-xl focus:ring-2 focus:ring-sky-500 focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Provinsi Tujuan *</label>
                <input type="text" name="provinsi_tujuan" value="{{ old('provinsi_tujuan', 'Sulawesi Tengah') }}" required class="w-full text-xs px-3.5 py-2.5 border border-slate-300 rounded-xl focus:ring-2 focus:ring-sky-500 focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Kabupaten / Kota Tujuan *</label>
                <input type="text" name="tujuan_kota" value="{{ old('tujuan_kota') }}" required placeholder="Contoh: Kab. Poso / Kab. Banggai" class="w-full text-xs px-3.5 py-2.5 border border-slate-300 rounded-xl focus:ring-2 focus:ring-sky-500 focus:outline-none">
            </div>
        </div>

        <!-- Jadwal & Moda Transportasi -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Tanggal Berangkat *</label>
                <input type="date" name="tanggal_berangkat" value="{{ old('tanggal_berangkat') }}" required class="w-full text-xs px-3.5 py-2.5 border border-slate-300 rounded-xl focus:ring-2 focus:ring-sky-500 focus:outline-none bg-white">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Tanggal Kembali *</label>
                <input type="date" name="tanggal_kembali" value="{{ old('tanggal_kembali') }}" required class="w-full text-xs px-3.5 py-2.5 border border-slate-300 rounded-xl focus:ring-2 focus:ring-sky-500 focus:outline-none bg-white">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Moda Transportasi *</label>
                <select name="moda_transportasi" class="w-full text-xs px-3 py-2.5 border border-slate-300 rounded-xl focus:ring-2 focus:ring-sky-500 focus:outline-none bg-white">
                    <option value="Kendaraan dinas / operasional">Kendaraan dinas / operasional</option>
                    <option value="Transportasi Darat (Rental/Umum)">Transportasi Darat (Rental/Umum)</option>
                    <option value="Pesawat Udara">Pesawat Udara</option>
                    <option value="Transportasi Laut / Kapal">Transportasi Laut / Kapal</option>
                </select>
            </div>
        </div>

        <!-- Pilihan Personil yang Ditugaskan (Sesuai Nota Dinas) -->
        <div class="space-y-3">
            <div class="flex items-center justify-between border-b border-slate-100 pb-2">
                <div>
                    <label class="block text-xs font-bold text-slate-800 uppercase tracking-wider">
                        Personil yang Ditugaskan dalam Nota Dinas *
                    </label>
                    <span class="text-[11px] text-slate-500">Centang pegawai yang tercantum dalam Nota Dinas untuk diterbitkan ST & SPD</span>
                </div>
            </div>

            <!-- Kotak Pencarian Pegawai (Live Search) -->
            <div class="relative">
                <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                <input
                    type="text"
                    id="searchPersonilTrip"
                    oninput="filterPegawai('searchPersonilTrip', 'listPersonilTrip')"
                    placeholder="Cari nama pegawai, NIP, golongan, atau jabatan..."
                    class="w-full pl-9 pr-4 py-2.5 text-xs rounded-xl border border-slate-200 bg-slate-50 focus:bg-white focus:border-sky-500 focus:ring-2 focus:ring-sky-500/20 outline-none transition"
                >
            </div>

            <div id="listPersonilTrip" class="max-h-52 overflow-y-auto border border-slate-200 rounded-xl divide-y divide-slate-100 p-2 bg-slate-50/50">
                @foreach($pegawai as $p)
                <label class="personil-item flex items-center gap-3 p-2 hover:bg-white rounded-lg cursor-pointer text-xs transition">
                    <input type="checkbox" name="personil_ids[]" value="{{ $p->id }}"
                        {{ (is_array(old('personil_ids')) && in_array($p->id, old('personil_ids'))) ? 'checked' : '' }}
                        class="w-4 h-4 text-sky-600 rounded border-slate-300 focus:ring-sky-500">
                    <div class="flex-1">
                        <strong class="text-slate-800">{{ $p->name }}{{ $p->gelar ? ', '.$p->gelar : '' }}</strong>
                        <span class="block text-[11px] text-slate-400">
                            NIP: {{ $p->nip ?? '-' }} &bull; Gol: {{ $p->golongan ?? '-' }} ({{ $p->pangkat ?? '-' }}) &bull; {{ $p->jabatan ?? '-' }}
                        </span>
                    </div>
                </label>
                @endforeach

                <div id="empty-listPersonilTrip" class="hidden p-4 text-center text-slate-400 text-xs">
                    Pegawai dengan kata kunci tersebut tidak ditemukan.
                </div>
            </div>
        </div>

        <!-- Unggah Dokumen Nota Dinas Permohonan -->
        <div class="p-4 bg-slate-50 border border-slate-200 rounded-xl space-y-2">
            <div class="flex items-center justify-between">
                <label class="block text-xs font-bold text-slate-800">
                    Dokumen Nota Dinas Permohonan Surat Tugas *
                </label>
                <a href="{{ route('templates.nota_dinas.create') }}" target="_blank" class="text-[11px] font-bold text-sky-600 hover:text-sky-700 underline">
                    Buat template Nota Dinas &rarr;
                </a>
            </div>
            <p class="text-[11px] text-slate-500 leading-relaxed">
                Lampirkan berkas Nota Dinas yang sudah memuat daftar personil yang ditugaskan.
            </p>
            <input type="file" name="dokumen_nota_dinas" required accept=".pdf,.jpg,.jpeg,.png" class="w-full text-xs p-2 bg-white border border-slate-300 rounded-lg focus:outline-none">
            <p class="text-[10px] text-slate-400">Format yang diterima: PDF, JPG, PNG (Maksimal 10MB)</p>
        </div>

        <!-- Tombol Aksi -->
        <div class="pt-4 border-t border-slate-100 flex justify-end gap-3">
            <a href="{{ route('dashboard') }}" class="px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs rounded-xl transition">
                Batal
            </a>
            <button type="submit" class="px-6 py-2.5 bg-sky-600 hover:bg-sky-700 text-white font-bold text-xs rounded-xl shadow-xs transition flex items-center gap-2">
                <i class="fa-solid fa-paper-plane"></i>
                <span>Kirim Pengajuan ke Bendahara</span>
            </button>
        </div>
    </form>
</div>

<!-- Script Live Search Pegawai -->
<script>
function filterPegawai(inputId, listId) {
    const keyword = document.getElementById(inputId).value.toLowerCase().trim();
    const container = document.getElementById(listId);
    const items = container.querySelectorAll('.personil-item');
    const emptyState = document.getElementById('empty-' + listId);
    let visibleCount = 0;

    items.forEach(function(item) {
        const text = item.innerText.toLowerCase();
        if (text.includes(keyword)) {
            item.classList.remove('hidden');
            visibleCount++;
        } else {
            item.classList.add('hidden');
        }
    });

    if (emptyState) {
        emptyState.classList.toggle('hidden', visibleCount > 0);
    }
}
</script>
@endsection
