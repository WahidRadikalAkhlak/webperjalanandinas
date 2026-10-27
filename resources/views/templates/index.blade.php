@extends('layouts.app')

@section('title', 'Template Dokumen')
@section('page_title', 'Template Dokumen Pertanggungjawaban (SPJ Rampung)')
@section('page_subtitle', 'Format baku pasca-perjalanan dinas Kanwil Kementerian Hukum Sulawesi Tengah')

@section('content')
<div class="space-y-6 max-w-6xl" x-data="{
    openRabModal: false,
    openDprModal: false,
    openSptjmModal: false,
    openNominatifModal: false,
    selectedTripId: '{{ $approvedTrips->first()->id ?? '' }}'
}">

    <!-- Notifikasi Keterangan -->
    <div class="p-4 bg-sky-50 border border-sky-200 rounded-2xl flex items-start gap-3 text-xs text-sky-800 leading-relaxed">
        <i class="fa-solid fa-circle-info text-sky-600 text-sm mt-0.5 shrink-0"></i>
        <span>Dokumen pra-perjalanan (Surat Tugas, SPD Depan & Belakang/Visum) diterbitkan otomatis melalui menu <strong>Daftar Ajuan Perjadin</strong>. Halaman ini khusus untuk mencetak naskah dokumen SPJ pertanggungjawaban anggaran.</span>
    </div>

    <!-- Grid Kartu Dokumen -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

        <!-- 1. Rincian Biaya & SPD Rampung (RAB) -->
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs flex flex-col justify-between space-y-4">
            <div class="space-y-2">
                <div class="w-10 h-10 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center text-base">
                    <i class="fa-solid fa-receipt"></i>
                </div>
                <h4 class="font-bold text-sm text-slate-900">Rincian Biaya & SPD Rampung (RAB)</h4>
                <p class="text-xs text-slate-500 leading-relaxed">
                    Perhitungan riil seluruh pos pengeluaran anggaran yang diinput Bendahara, ditandatangani Bendahara, Pelaksana, dan PPK.
                </p>
            </div>
            <button type="button" @click="openRabModal = true" class="w-full py-2.5 bg-sky-600 hover:bg-sky-700 text-white font-bold text-xs rounded-xl shadow-xs transition flex items-center justify-center gap-2">
                <i class="fa-solid fa-print"></i>
                <span>Cetak Rincian Rampung</span>
            </button>
        </div>

        <!-- 2. Daftar Pengeluaran Riil (DPR) -->
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs flex flex-col justify-between space-y-4">
            <div class="space-y-2">
                <div class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center text-base">
                    <i class="fa-solid fa-file-lines"></i>
                </div>
                <h4 class="font-bold text-sm text-slate-900">Daftar Pengeluaran Riil (DPR)</h4>
                <p class="text-xs text-slate-500 leading-relaxed">
                    Pernyataan pengeluaran tanpa bukti kuitansi penyedia (seperti uang harian riil dan transportasi lokal).
                </p>
            </div>
            <button type="button" @click="openDprModal = true" class="w-full py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-xs rounded-xl shadow-xs transition flex items-center justify-center gap-2">
                <i class="fa-solid fa-print"></i>
                <span>Cetak Formulir DPR</span>
            </button>
        </div>

        <!-- 3. Kuitansi Pembayaran Lunas -->
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs flex flex-col justify-between space-y-4">
            <div class="space-y-2">
                <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-base">
                    <i class="fa-solid fa-money-check-dollar"></i>
                </div>
                <h4 class="font-bold text-sm text-slate-900">Kuitansi Pembayaran Lunas</h4>
                <p class="text-xs text-slate-500 leading-relaxed">
                    Kuitansi tanda terima dari Kuasa Pengguna Anggaran (KPA) lengkap dengan beban MAK dan kalimat terbilang rupiah.
                </p>
            </div>
            <a href="{{ route('templates.print.kuitansi', $approvedTrips->first()->id ?? null) }}" target="_blank" class="w-full py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs rounded-xl shadow-xs transition flex items-center justify-center gap-2">
                <i class="fa-solid fa-print"></i>
                <span>Cetak Kuitansi Lunas</span>
            </a>
        </div>

        <!-- 4. Daftar Nominatif Perjadin (Memakai Modal Pemilihan) -->
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs flex flex-col justify-between space-y-4">
            <div class="space-y-2">
                <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center text-base">
                    <i class="fa-solid fa-table-list"></i>
                </div>
                <h4 class="font-bold text-sm text-slate-900">Daftar Nominatif Perjadin</h4>
                <p class="text-xs text-slate-500 leading-relaxed">
                    Daftar transfer per pelaksana rincian nominal, nama bank, dan nomor rekening penerima (18 Kolom).
                </p>
            </div>
            <button type="button" @click="openNominatifModal = true" class="w-full py-2.5 bg-amber-600 hover:bg-amber-700 text-white font-bold text-xs rounded-xl shadow-xs transition flex items-center justify-center gap-2">
                <i class="fa-solid fa-print"></i>
                <span>Cetak Daftar Nominatif</span>
            </button>
        </div>

        <!-- 5. Laporan Hasil Pelaksanaan -->
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs flex flex-col justify-between space-y-4">
            <div class="space-y-2">
                <div class="w-10 h-10 rounded-xl bg-teal-50 text-teal-600 flex items-center justify-center text-base">
                    <i class="fa-solid fa-square-poll-horizontal"></i>
                </div>
                <h4 class="font-bold text-sm text-slate-900">Laporan Hasil Pelaksanaan</h4>
                <p class="text-xs text-slate-500 leading-relaxed">
                    Naskah laporan penugasan Bab A–E yang ditandatangani oleh seluruh personil tim dan dokumentasi foto.
                </p>
            </div>
            <a href="{{ route('templates.print.laporan', $approvedTrips->first()->id ?? null) }}" target="_blank" class="w-full py-2.5 bg-teal-600 hover:bg-teal-700 text-white font-bold text-xs rounded-xl shadow-xs transition flex items-center justify-center gap-2">
                <i class="fa-solid fa-print"></i>
                <span>Cetak Laporan Kegiatan</span>
            </a>
        </div>

        <!-- 6. Surat Tanggung Jawab Mutlak (SPTJM) -->
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs flex flex-col justify-between space-y-4">
            <div class="space-y-2">
                <div class="w-10 h-10 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center text-base">
                    <i class="fa-solid fa-scale-balanced"></i>
                </div>
                <h4 class="font-bold text-sm text-slate-900">Surat Tanggung Jawab Mutlak (SPTJM)</h4>
                <p class="text-xs text-slate-500 leading-relaxed">
                    Pernyataan keabsahan bukti pengeluaran riil dan komitmen kesediaan pengembalian jika ada kelebihan bayar.
                </p>
            </div>
            <button type="button" @click="openSptjmModal = true" class="w-full py-2.5 bg-rose-600 hover:bg-rose-700 text-white font-bold text-xs rounded-xl shadow-xs transition flex items-center justify-center gap-2">
                <i class="fa-solid fa-print"></i>
                <span>Cetak Dokumen SPTJM</span>
            </button>
        </div>

        <!-- 7. Check List Pengajuan SPM (Blanko) -->
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs flex flex-col justify-between space-y-4">
            <div class="space-y-2">
                <div class="w-10 h-10 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center text-base">
                    <i class="fa-solid fa-list-check"></i>
                </div>
                <h4 class="font-bold text-sm text-slate-900">Check List Pengajuan SPM</h4>
                <p class="text-xs text-slate-500 leading-relaxed">
                    Blanko lembar kendali verifikasi kelengkapan berkas Surat Perintah Membayar (SPM) untuk pengujian fisik berkas keuangan.
                </p>
            </div>
            <a href="{{ route('templates.print.checklist_spm') }}" target="_blank" class="w-full py-2.5 bg-purple-600 hover:bg-purple-700 text-white font-bold text-xs rounded-xl shadow-xs transition flex items-center justify-center gap-2">
                <i class="fa-solid fa-print"></i>
                <span>Cetak Blanko Check List SPM</span>
            </a>
        </div>

    </div>

    <!-- 1. MODAL PILIH PERJADIN UNTUK CETAK RINCIAN BIAYA (RAB) -->
    <div x-show="openRabModal" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 p-4" x-cloak>
        <div class="bg-white rounded-2xl max-w-md w-full p-6 space-y-4 shadow-2xl" @click.away="openRabModal = false">
            <div class="flex justify-between items-center border-b border-slate-100 pb-3">
                <div class="flex items-center gap-2">
                    <i class="fa-solid fa-receipt text-sky-600"></i>
                    <h4 class="font-bold text-sm text-slate-900">Pilih Perjalanan Dinas (RAB)</h4>
                </div>
                <button type="button" @click="openRabModal = false" class="text-slate-400 hover:text-slate-600">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <p class="text-xs text-slate-500">
                Pilih tugas dinas yang telah disetujui untuk mencetak lembar Rincian Biaya (RAB) resmi:
            </p>

            <div class="space-y-2 max-h-60 overflow-y-auto divide-y divide-slate-100 border border-slate-200 rounded-xl p-2 bg-slate-50">
                @forelse($approvedTrips as $t)
                <label class="flex items-start gap-3 p-2.5 hover:bg-white rounded-lg cursor-pointer text-xs">
                    <input type="radio" name="trip_select_rab" value="{{ $t->id }}" x-model="selectedTripId" class="mt-0.5 text-sky-600 focus:ring-sky-500">
                    <div class="flex-1">
                        <strong class="text-slate-800 block">{{ $t->nomor_surat }}</strong>
                        <span class="text-slate-600 line-clamp-1">{{ $t->maksud_tujuan }}</span>
                        <div class="flex items-center justify-between text-[11px] text-slate-400 mt-1">
                            <span>Tujuan: {{ $t->tujuan_kota }}</span>
                            <span class="font-bold text-emerald-700">Rp {{ number_format($t->budgets->sum('estimasi_biaya'), 0, ',', '.') }}</span>
                        </div>
                    </div>
                </label>
                @empty
                <div class="p-4 text-center text-slate-400 text-xs">
                    Belum ada pengajuan perjadin yang disetujui.
                </div>
                @endforelse
            </div>

            <div class="pt-3 border-t border-slate-100 flex justify-end gap-2">
                <button type="button" @click="openRabModal = false" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-bold rounded-xl">
                    Batal
                </button>
                <button type="button" @click="if(selectedTripId) { window.open('{{ url('/templates/print-rincian') }}/' + selectedTripId, '_blank'); openRabModal = false; }" class="px-5 py-2 bg-sky-600 hover:bg-sky-700 text-white text-xs font-bold rounded-xl shadow-xs flex items-center gap-1.5">
                    <i class="fa-solid fa-print"></i>
                    <span>Buka & Cetak RAB</span>
                </button>
            </div>
        </div>
    </div>

    <!-- 2. MODAL PILIH PERJADIN & POS ANGGARAN UNTUK CETAK FORMULIR DPR -->
    <div x-show="openDprModal" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 p-4" x-cloak>
        <div class="bg-white rounded-2xl max-w-lg w-full p-6 space-y-4 shadow-2xl" @click.away="openDprModal = false">
            <div class="flex justify-between items-center border-b border-slate-100 pb-3">
                <div class="flex items-center gap-2">
                    <i class="fa-solid fa-file-lines text-indigo-600"></i>
                    <h4 class="font-bold text-sm text-slate-900">Pilih Perjalanan Dinas & Pos DPR</h4>
                </div>
                <button type="button" @click="openDprModal = false" class="text-slate-400 hover:text-slate-600">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <!-- Tahap 1: Pilih Perjadin -->
            <div class="space-y-2">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">
                    1. Pilih Surat Tugas Perjadin:
                </label>
                <div class="space-y-2 max-h-40 overflow-y-auto divide-y divide-slate-100 border border-slate-200 rounded-xl p-2 bg-slate-50">
                    @forelse($approvedTrips as $t)
                    <label class="flex items-start gap-3 p-2 hover:bg-white rounded-lg cursor-pointer text-xs transition">
                        <input type="radio" name="trip_select_dpr" value="{{ $t->id }}" x-model="selectedTripId" class="mt-0.5 text-indigo-600 focus:ring-indigo-500">
                        <div class="flex-1">
                            <strong class="text-slate-800 block">{{ $t->nomor_surat }}</strong>
                            <span class="text-slate-600 line-clamp-1">{{ $t->maksud_tujuan }}</span>
                            <div class="flex items-center justify-between text-[11px] text-slate-400 mt-0.5">
                                <span>Tujuan: {{ $t->tujuan_kota }}</span>
                                <span class="font-bold text-indigo-700">Total RAB: Rp {{ number_format($t->budgets->sum('estimasi_biaya'), 0, ',', '.') }}</span>
                            </div>
                        </div>
                    </label>
                    @empty
                    <div class="p-3 text-center text-slate-400 text-xs">
                        Belum ada pengajuan perjadin yang disetujui.
                    </div>
                    @endforelse
                </div>
            </div>

            <!-- Tahap 2: Pilih Pos Anggaran -->
            <div class="space-y-2 pt-1 border-t border-slate-100">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">
                    2. Pilih Pos Anggaran untuk Lembar DPR:
                </label>
                <p class="text-[11px] text-slate-500">Centang komponen biaya yang tidak memiliki bukti kuitansi resmi:</p>

                @foreach($approvedTrips as $t)
                <div x-show="selectedTripId == '{{ $t->id }}'" class="space-y-1.5 border border-indigo-100 bg-indigo-50/40 rounded-xl p-3">
                    @forelse($t->budgets as $b)
                    <label class="flex items-center justify-between p-2 bg-white rounded-lg border border-slate-200 cursor-pointer text-xs hover:border-indigo-300 transition">
                        <div class="flex items-center gap-2.5">
                            <input type="checkbox"
                                   class="dpr-pos-check dpr-pos-{{ $t->id }} w-4 h-4 text-indigo-600 rounded border-slate-300 focus:ring-indigo-500"
                                   value="{{ $b->id }}"
                                   {{ in_array(strtolower($b->kategori), ['uang harian', 'lainnya']) ? 'checked' : '' }}>
                            <div>
                                <strong class="text-slate-800 block">{{ $b->kategori }}</strong>
                                <span class="text-[10px] text-slate-500">{{ $b->keterangan }}</span>
                            </div>
                        </div>
                        <span class="font-bold text-slate-700">Rp {{ number_format($b->estimasi_biaya, 0, ',', '.') }}</span>
                    </label>
                    @empty
                    <p class="text-xs text-slate-400 italic p-1">Belum ada rincian pos anggaran pada penugasan ini.</p>
                    @endforelse
                </div>
                @endforeach
            </div>

            <div class="pt-3 border-t border-slate-100 flex justify-end gap-2">
                <button type="button" @click="openDprModal = false" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-bold rounded-xl">
                    Batal
                </button>
                <button type="button" @click="
                    let checkedPos = [];
                    document.querySelectorAll('.dpr-pos-' + selectedTripId + ':checked').forEach(el => checkedPos.push('pos[]=' + el.value));
                    let queryStr = checkedPos.length > 0 ? '?' + checkedPos.join('&') : '';
                    if (selectedTripId) {
                        window.open('{{ url('/templates/print-dpr') }}/' + selectedTripId + queryStr, '_blank');
                        openDprModal = false;
                    } else {
                        alert('Silakan pilih salah satu surat tugas perjalanan dinas.');
                    }
                " class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold rounded-xl shadow-xs flex items-center gap-1.5 transition">
                    <i class="fa-solid fa-print"></i>
                    <span>Buka & Cetak DPR</span>
                </button>
            </div>
        </div>
    </div>

    <!-- 3. MODAL PILIH PERJADIN UNTUK CETAK DAFTAR NOMINATIF (MODAL BARU) -->
    <div x-show="openNominatifModal" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 p-4" x-cloak>
        <div class="bg-white rounded-2xl max-w-md w-full p-6 space-y-4 shadow-2xl" @click.away="openNominatifModal = false">
            <div class="flex justify-between items-center border-b border-slate-100 pb-3">
                <div class="flex items-center gap-2">
                    <i class="fa-solid fa-table-list text-amber-600"></i>
                    <h4 class="font-bold text-sm text-slate-900">Pilih Perjalanan Dinas (Nominatif)</h4>
                </div>
                <button type="button" @click="openNominatifModal = false" class="text-slate-400 hover:text-slate-600">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <p class="text-xs text-slate-500">
                Pilih surat tugas yang ingin dicetak lembar Daftar Nominatif Perjadin-nya (18 Kolom):
            </p>

            <div class="space-y-2 max-h-60 overflow-y-auto divide-y divide-slate-100 border border-slate-200 rounded-xl p-2 bg-slate-50">
                @forelse($approvedTrips as $t)
                <label class="flex items-start gap-3 p-2.5 hover:bg-white rounded-lg cursor-pointer text-xs">
                    <input type="radio" name="trip_select_nominatif" value="{{ $t->id }}" x-model="selectedTripId" class="mt-0.5 text-amber-600 focus:ring-amber-500">
                    <div class="flex-1">
                        <strong class="text-slate-800 block">{{ $t->nomor_surat }}</strong>
                        <span class="text-slate-600 line-clamp-1">{{ $t->maksud_tujuan }}</span>
                        <div class="flex items-center justify-between text-[11px] text-slate-400 mt-1">
                            <span>Tujuan: {{ $t->tujuan_kota }}</span>
                            <span class="font-bold text-amber-700">Rp {{ number_format($t->budgets->sum('estimasi_biaya'), 0, ',', '.') }} / orang</span>
                        </div>
                    </div>
                </label>
                @empty
                <div class="p-4 text-center text-slate-400 text-xs">
                    Belum ada pengajuan perjadin yang disetujui.
                </div>
                @endforelse
            </div>

            <div class="pt-3 border-t border-slate-100 flex justify-end gap-2">
                <button type="button" @click="openNominatifModal = false" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-bold rounded-xl">
                    Batal
                </button>
                <button type="button" @click="if(selectedTripId) { window.open('{{ url('/templates/print-nominatif') }}/' + selectedTripId, '_blank'); openNominatifModal = false; }" class="px-5 py-2 bg-amber-600 hover:bg-amber-700 text-white text-xs font-bold rounded-xl shadow-xs flex items-center gap-1.5 transition">
                    <i class="fa-solid fa-print"></i>
                    <span>Buka & Cetak Nominatif</span>
                </button>
            </div>
        </div>
    </div>

    <!-- 4. MODAL PILIH PERJADIN UNTUK CETAK SPTJM -->
    <div x-show="openSptjmModal" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 p-4" x-cloak>
        <div class="bg-white rounded-2xl max-w-md w-full p-6 space-y-4 shadow-2xl" @click.away="openSptjmModal = false">
            <div class="flex justify-between items-center border-b border-slate-100 pb-3">
                <div class="flex items-center gap-2">
                    <i class="fa-solid fa-scale-balanced text-rose-600"></i>
                    <h4 class="font-bold text-sm text-slate-900">Pilih Perjalanan Dinas (SPTJM)</h4>
                </div>
                <button type="button" @click="openSptjmModal = false" class="text-slate-400 hover:text-slate-600">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <p class="text-xs text-slate-500">
                Pilih tugas dinas yang ingin dicetak lembar Surat Pernyataan Tanggung Jawab Mutlak (SPTJM)-nya:
            </p>

            <div class="space-y-2 max-h-60 overflow-y-auto divide-y divide-slate-100 border border-slate-200 rounded-xl p-2 bg-slate-50">
                @forelse($approvedTrips as $t)
                <label class="flex items-start gap-3 p-2.5 hover:bg-white rounded-lg cursor-pointer text-xs">
                    <input type="radio" name="trip_select_sptjm" value="{{ $t->id }}" x-model="selectedTripId" class="mt-0.5 text-rose-600 focus:ring-rose-500">
                    <div class="flex-1">
                        <strong class="text-slate-800 block">{{ $t->nomor_surat }}</strong>
                        <span class="text-slate-600 line-clamp-1">{{ $t->maksud_tujuan }}</span>
                        <div class="flex items-center justify-between text-[11px] text-slate-400 mt-1">
                            <span>Tujuan: {{ $t->tujuan_kota }}</span>
                            <span class="font-bold text-rose-700">Rp {{ number_format($t->budgets->sum('estimasi_biaya'), 0, ',', '.') }}</span>
                        </div>
                    </div>
                </label>
                @empty
                <div class="p-4 text-center text-slate-400 text-xs">
                    Belum ada pengajuan perjadin yang disetujui.
                </div>
                @endforelse
            </div>

            <div class="pt-3 border-t border-slate-100 flex justify-end gap-2">
                <button type="button" @click="openSptjmModal = false" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-bold rounded-xl">
                    Batal
                </button>
                <button type="button" @click="if(selectedTripId) { window.open('{{ url('/templates/print-sptjm') }}/' + selectedTripId, '_blank'); openSptjmModal = false; }" class="px-5 py-2 bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold rounded-xl shadow-xs flex items-center gap-1.5 transition">
                    <i class="fa-solid fa-print"></i>
                    <span>Buka & Cetak SPTJM</span>
                </button>
            </div>
        </div>
    </div>

</div>

<!-- AlpineJS CDN -->
<script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
@endsection
