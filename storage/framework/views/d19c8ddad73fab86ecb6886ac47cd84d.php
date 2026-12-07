<?php
    $defaultGuide = 'dashboard';
    if (request()->routeIs('trips.create')) {
        $defaultGuide = 'ajukan';
    } elseif (request()->routeIs('approvals.index')) {
        $defaultGuide = 'daftar_ajuan';
    } elseif (request()->routeIs('approvals.show') || request()->routeIs('trips.show')) {
        $defaultGuide = 'detail_perjadin';
    } elseif (request()->routeIs('templates.*')) {
        $defaultGuide = 'template';
    } elseif (request()->routeIs('users.*')) {
        $defaultGuide = 'users';
    }
?>

<!-- MODAL PETUNJUK PENGGUNAAN & LANGKAH INPUT (GAYA SAFEDOC) -->
<div id="panduanModal" data-default="<?php echo e($defaultGuide); ?>" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/65 backdrop-blur-xs p-4">
    <div class="bg-white rounded-3xl shadow-2xl w-full max-w-4xl max-h-[88vh] flex flex-col overflow-hidden border border-slate-200">

        <!-- HEADER MODAL (Dark Navy seperti SafeDoc) -->
        <div class="bg-gradient-to-r from-slate-900 via-slate-800 to-indigo-950 px-6 py-4 flex items-center justify-between text-white shrink-0">
            <div class="flex items-center gap-3.5">
                <div class="w-10 h-10 rounded-full bg-sky-500/20 border border-sky-400/40 flex items-center justify-center text-sky-300 text-lg shrink-0">
                    <i class="fa-regular fa-circle-question"></i>
                </div>
                <div>
                    <span class="text-[10px] font-extrabold uppercase tracking-widest text-amber-400 block">
                        LEMBAR PANDUAN & SOP RESMI
                    </span>
                    <h3 class="text-base font-extrabold tracking-tight text-white">
                        Petunjuk Penggunaan & Langkah Input SIM-PERJADIN
                    </h3>
                </div>
            </div>
            <button type="button" onclick="closePanduanModal()" class="w-8 h-8 rounded-full bg-white/10 hover:bg-white/20 text-slate-300 hover:text-white flex items-center justify-center transition">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <!-- BODY MODAL 2 KOLOM -->
        <div class="flex-1 flex flex-col md:flex-row overflow-hidden">

            <!-- PANEL KIRI: PILIH PANDUAN HALAMAN / MENU -->
            <div class="w-full md:w-64 bg-slate-50 border-b md:border-b-0 md:border-r border-slate-200 p-4 overflow-y-auto shrink-0">
                <span class="px-2.5 text-[10px] font-extrabold uppercase tracking-widest text-slate-400 block mb-2.5">
                    PILIH PANDUAN HALAMAN
                </span>

                <div class="space-y-1 text-xs" id="panduanNavList">
                    <button type="button" onclick="selectPanduanTab('dashboard')" data-tab="dashboard"
                        class="panduan-tab-btn w-full flex items-center gap-2.5 px-3 py-2.5 rounded-xl font-bold text-left transition">
                        <i class="fa-solid fa-house w-4 text-center"></i>
                        <span class="truncate">Dashboard Monitoring</span>
                    </button>

                    <button type="button" onclick="selectPanduanTab('ajukan')" data-tab="ajukan"
                        class="panduan-tab-btn w-full flex items-center gap-2.5 px-3 py-2.5 rounded-xl font-bold text-left transition">
                        <i class="fa-solid fa-paper-plane w-4 text-center"></i>
                        <span class="truncate">Ajukan Perjadin (PPK)</span>
                    </button>

                    <button type="button" onclick="selectPanduanTab('daftar_ajuan')" data-tab="daftar_ajuan"
                        class="panduan-tab-btn w-full flex items-center gap-2.5 px-3 py-2.5 rounded-xl font-bold text-left transition">
                        <i class="fa-solid fa-file-invoice-dollar w-4 text-center"></i>
                        <span class="truncate">Daftar Ajuan (Bendahara)</span>
                    </button>

                    <button type="button" onclick="selectPanduanTab('detail_perjadin')" data-tab="detail_perjadin"
                        class="panduan-tab-btn w-full flex items-center gap-2.5 px-3 py-2.5 rounded-xl font-bold text-left transition">
                        <i class="fa-solid fa-calculator w-4 text-center"></i>
                        <span class="truncate">RAB, ST/SPD & SPJ Rampung</span>
                    </button>

                    <button type="button" onclick="selectPanduanTab('template')" data-tab="template"
                        class="panduan-tab-btn w-full flex items-center gap-2.5 px-3 py-2.5 rounded-xl font-bold text-left transition">
                        <i class="fa-solid fa-folder-open w-4 text-center"></i>
                        <span class="truncate">Template Dokumen (9)</span>
                    </button>

                    <button type="button" onclick="selectPanduanTab('users')" data-tab="users"
                        class="panduan-tab-btn w-full flex items-center gap-2.5 px-3 py-2.5 rounded-xl font-bold text-left transition">
                        <i class="fa-solid fa-users-gear w-4 text-center"></i>
                        <span class="truncate">Manajemen User & PPK</span>
                    </button>
                </div>
            </div>

            <!-- PANEL KANAN: KONTEN PENJELASAN & LANGKAH BERURUTAN -->
            <div class="flex-1 p-6 overflow-y-auto space-y-5 bg-white text-xs">

                <!-- 1. DASHBOARD MONITORING -->
                <div id="panduan-content-dashboard" class="panduan-panel space-y-5">
                    <div class="flex items-center gap-3.5">
                        <div class="w-12 h-12 rounded-2xl bg-sky-50 text-sky-600 border border-sky-100 flex items-center justify-center text-xl shrink-0">
                            <i class="fa-solid fa-house"></i>
                        </div>
                        <div>
                            <span class="text-[10px] font-extrabold uppercase tracking-wider text-sky-600 block">
                                RINGKASAN PENATAUSAHAAN & MONITORING REAL-TIME
                            </span>
                            <h4 class="text-lg font-extrabold text-slate-900">Dashboard Monitoring</h4>
                        </div>
                    </div>

                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-1.5">
                        <span class="text-[10px] font-extrabold uppercase tracking-wider text-sky-700 flex items-center gap-1.5">
                            <i class="fa-solid fa-wand-magic-sparkles"></i> APA FUNGSI HALAMAN INI?
                        </span>
                        <p class="text-slate-600 leading-relaxed">
                            Berfungsi sebagai pusat kendali untuk memantau total pengajuan perjalanan dinas, status keberangkatan (<em>Akan Datang</em>, <em>Sedang Bertugas</em>, hingga <em>Dinas Selesai</em>), serta kelengkapan berkas SPJ rampung.
                        </p>
                    </div>

                    <div class="space-y-2.5">
                        <span class="text-[10px] font-extrabold uppercase tracking-wider text-slate-500 block">
                            LANGKAH-LANGKAH MENGGUNAKAN HALAMAN INI:
                        </span>

                        <div class="p-3.5 rounded-2xl border border-slate-200 flex items-start gap-3">
                            <i class="fa-regular fa-circle-check text-emerald-600 text-base mt-0.5 shrink-0"></i>
                            <div>
                                <strong class="text-slate-900 block">1. Pantau Kartu Statistik Atas</strong>
                                <span class="text-slate-500">Lihat jumlah pengajuan aktif, tugas yang belum terlaksana, tim yang sedang bertugas di lapangan, dan berkas SPJ yang telah tuntas.</span>
                            </div>
                        </div>

                        <div class="p-3.5 rounded-2xl border border-slate-200 flex items-start gap-3">
                            <i class="fa-regular fa-circle-check text-emerald-600 text-base mt-0.5 shrink-0"></i>
                            <div>
                                <strong class="text-slate-900 block">2. Terbitkan Nomor Surat Tugas (Khusus Kepegawaian / PPK)</strong>
                                <span class="text-slate-500">Pada tabel monitoring, klik tombol <strong>Terbitkan ST</strong> pada baris pengajuan untuk memberikan nomor Surat Tugas resmi dan mencetak ST/SPD.</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 2. AJUKAN PERJADIN (PPK / KEPEGAWAIAN) -->
                <div id="panduan-content-ajukan" class="panduan-panel hidden space-y-5">
                    <div class="flex items-center gap-3.5">
                        <div class="w-12 h-12 rounded-2xl bg-indigo-50 text-indigo-600 border border-indigo-100 flex items-center justify-center text-xl shrink-0">
                            <i class="fa-solid fa-paper-plane"></i>
                        </div>
                        <div>
                            <span class="text-[10px] font-extrabold uppercase tracking-wider text-indigo-600 block">
                                KHUSUS PETUGAS KEPEGAWAIAN / PPK
                            </span>
                            <h4 class="text-lg font-extrabold text-slate-900">Ajukan Perjalanan Dinas Baru</h4>
                        </div>
                    </div>

                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-1.5">
                        <span class="text-[10px] font-extrabold uppercase tracking-wider text-indigo-700 flex items-center gap-1.5">
                            <i class="fa-solid fa-wand-magic-sparkles"></i> APA FUNGSI HALAMAN INI?
                        </span>
                        <p class="text-slate-600 leading-relaxed">
                            Digunakan oleh bagian Kepegawaian untuk mendaftarkan rencana perjalanan dinas berdasarkan Nota Dinas permohonan, menentukan personil tim yang berangkat, dan meneruskannya ke Bendahara Pengeluaran.
                        </p>
                    </div>

                    <div class="space-y-2.5">
                        <span class="text-[10px] font-extrabold uppercase tracking-wider text-slate-500 block">
                            LANGKAH-LANGKAH MENGINPUT & MENGGUNAKAN HALAMAN INI:
                        </span>

                        <div class="p-3.5 rounded-2xl border border-slate-200 flex items-start gap-3">
                            <i class="fa-regular fa-circle-check text-emerald-600 text-base mt-0.5 shrink-0"></i>
                            <div>
                                <strong class="text-slate-900 block">1. Isi Nomor Nota Dinas & Detail Tujuan</strong>
                                <span class="text-slate-500">Masukkan Nomor Nota Dinas (atau kosongkan untuk penomoran otomatis), maksud tujuan penugasan, kota tujuan, serta tanggal berangkat dan kembali.</span>
                            </div>
                        </div>

                        <div class="p-3.5 rounded-2xl border border-slate-200 flex items-start gap-3">
                            <i class="fa-regular fa-circle-check text-emerald-600 text-base mt-0.5 shrink-0"></i>
                            <div>
                                <strong class="text-slate-900 block">2. Pilih Personil Tim & Unggah Nota Dinas</strong>
                                <span class="text-slate-500">Centang nama pegawai pelaksana (urutan pertama otomatis menjadi Ketua Tim), unggah file scan Nota Dinas (PDF/JPG/PNG), lalu klik <strong>Kirim Pengajuan Perjadin</strong>.</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 3. DAFTAR AJUAN PERJADIN (BENDAHARA) -->
                <div id="panduan-content-daftar_ajuan" class="panduan-panel hidden space-y-5">
                    <div class="flex items-center gap-3.5">
                        <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 border border-emerald-100 flex items-center justify-center text-xl shrink-0">
                            <i class="fa-solid fa-file-invoice-dollar"></i>
                        </div>
                        <div>
                            <span class="text-[10px] font-extrabold uppercase tracking-wider text-emerald-600 block">
                                KHUSUS PETUGAS BENDAHARA PENGELUARAN
                            </span>
                            <h4 class="text-lg font-extrabold text-slate-900">Daftar Ajuan Perjalanan Dinas</h4>
                        </div>
                    </div>

                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-1.5">
                        <span class="text-[10px] font-extrabold uppercase tracking-wider text-emerald-700 flex items-center gap-1.5">
                            <i class="fa-solid fa-wand-magic-sparkles"></i> APA FUNGSI HALAMAN INI?
                        </span>
                        <p class="text-slate-600 leading-relaxed">
                            Menampilkan antrean pengajuan perjadin yang masuk dari Kepegawaian untuk diverifikasi anggarannya, serta riwayat perjadin yang telah disetujui untuk penyesuaian RAB akhir.
                        </p>
                    </div>

                    <div class="space-y-2.5">
                        <span class="text-[10px] font-extrabold uppercase tracking-wider text-slate-500 block">
                            LANGKAH-LANGKAH MENGGUNAKAN HALAMAN INI:
                        </span>

                        <div class="p-3.5 rounded-2xl border border-slate-200 flex items-start gap-3">
                            <i class="fa-regular fa-circle-check text-emerald-600 text-base mt-0.5 shrink-0"></i>
                            <div>
                                <strong class="text-slate-900 block">1. Klik "Setujui Langsung" untuk Persetujuan Cepat (RAB Sementara)</strong>
                                <span class="text-slate-500">Bendahara dapat langsung menyetujui ajuan dalam 1 klik menggunakan estimasi RAB sementara yang otomatis dikalikan durasi hari perjadin.</span>
                            </div>
                        </div>

                        <div class="p-3.5 rounded-2xl border border-slate-200 flex items-start gap-3">
                            <i class="fa-regular fa-circle-check text-emerald-600 text-base mt-0.5 shrink-0"></i>
                            <div>
                                <strong class="text-slate-900 block">2. Klik "Sesuaikan RAB" atau Tab "Sudah Disetujui" Pasca-Dinas</strong>
                                <span class="text-slate-500">Gunakan tombol ini untuk mengubah nominal biaya riil setelah perjalanan dinas selesai dilaksanakan dan mencetak lampiran SPP.</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 4. DETAIL PERJADIN: RAB, ST/SPD & SPJ RAMPUNG -->
                <div id="panduan-content-detail_perjadin" class="panduan-panel hidden space-y-5">
                    <div class="flex items-center gap-3.5">
                        <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 border border-amber-100 flex items-center justify-center text-xl shrink-0">
                            <i class="fa-solid fa-calculator"></i>
                        </div>
                        <div>
                            <span class="text-[10px] font-extrabold uppercase tracking-wider text-amber-600 block">
                                PENETAPAN ANGGARAN & PENERBITAN DOKUMEN RESMI
                            </span>
                            <h4 class="text-lg font-extrabold text-slate-900">Verifikasi RAB, ST/SPD & Berkas SPJ</h4>
                        </div>
                    </div>

                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-1.5">
                        <span class="text-[10px] font-extrabold uppercase tracking-wider text-amber-700 flex items-center gap-1.5">
                            <i class="fa-solid fa-wand-magic-sparkles"></i> APA FUNGSI HALAMAN INI?
                        </span>
                        <p class="text-slate-600 leading-relaxed">
                            Halaman kerja utama untuk memilih Pejabat Pembuat Komitmen (PPK), menghitung tarif RAB per orang, mengunggah arsip scan SPJ rampung, dan mencetak seluruh dokumen pra maupun pasca-perjadin.
                        </p>
                    </div>

                    <div class="space-y-2.5">
                        <span class="text-[10px] font-extrabold uppercase tracking-wider text-slate-500 block">
                            LANGKAH-LANGKAH MENGINPUT & MENGGUNAKAN HALAMAN INI:
                        </span>

                        <div class="p-3.5 rounded-2xl border border-slate-200 flex items-start gap-3">
                            <i class="fa-regular fa-circle-check text-emerald-600 text-base mt-0.5 shrink-0"></i>
                            <div>
                                <strong class="text-slate-900 block">1. Pilih Pejabat Pembuat Komitmen (PPK) & Nominal RAB</strong>
                                <span class="text-slate-500">Pilih nama PPK penanggung jawab pada dropdown, isi biaya Transportasi, tarif Hotel per malam, dan Uang Harian per hari, lalu klik <strong>Simpan Penyesuaian RAB</strong>.</span>
                            </div>
                        </div>

                        <div class="p-3.5 rounded-2xl border border-slate-200 flex items-start gap-3">
                            <i class="fa-regular fa-circle-check text-emerald-600 text-base mt-0.5 shrink-0"></i>
                            <div>
                                <strong class="text-slate-900 block">2. Cetak Dokumen Bersama & Perorangan di Panel Kanan</strong>
                                <span class="text-slate-500">Cetak <strong>ST Gabungan</strong>, <strong>Lampiran SPP (2 Hal)</strong>, dan <strong>Check List SPM</strong> untuk tim, serta <strong>SPD Depan, Visum, RAB Riil, SPTJM, dan DPR</strong> untuk tiap personil.</span>
                            </div>
                        </div>

                        <div class="p-3.5 rounded-2xl border border-slate-200 flex items-start gap-3">
                            <i class="fa-regular fa-circle-check text-emerald-600 text-base mt-0.5 shrink-0"></i>
                            <div>
                                <strong class="text-slate-900 block">3. Unggah Scan Berkas SPJ Rampung</strong>
                                <span class="text-slate-500">Setelah kegiatan selesai, unggah hasil scan Visum, Kuitansi/Tiket, Rincian Biaya, SPTJM, dan Laporan Kegiatan, centang status <strong>Selesai</strong>, lalu simpan.</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 5. TEMPLATE DOKUMEN -->
                <div id="panduan-content-template" class="panduan-panel hidden space-y-5">
                    <div class="flex items-center gap-3.5">
                        <div class="w-12 h-12 rounded-2xl bg-cyan-50 text-cyan-600 border border-cyan-100 flex items-center justify-center text-xl shrink-0">
                            <i class="fa-solid fa-folder-open"></i>
                        </div>
                        <div>
                            <span class="text-[10px] font-extrabold uppercase tracking-wider text-cyan-600 block">
                                PUSAT 9 NASKAH BAKU ADMINISTRASI & KEUANGAN
                            </span>
                            <h4 class="text-lg font-extrabold text-slate-900">Galeri Template Dokumen</h4>
                        </div>
                    </div>

                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-1.5">
                        <span class="text-[10px] font-extrabold uppercase tracking-wider text-cyan-700 flex items-center gap-1.5">
                            <i class="fa-solid fa-wand-magic-sparkles"></i> APA FUNGSI HALAMAN INI?
                        </span>
                        <p class="text-slate-600 leading-relaxed">
                            Menyediakan 9 format cetak resmi Kanwil Kemenkum Sulteng: <strong>Nota Dinas, Rincian Biaya, DPR, Kuitansi Lunas, Daftar Nominatif (18 Kolom), Laporan Hasil Pelaksanaan, SPTJM, SPP (2 Halaman), dan Check List SPM</strong>.
                        </p>
                    </div>

                    <div class="space-y-2.5">
                        <span class="text-[10px] font-extrabold uppercase tracking-wider text-slate-500 block">
                            LANGKAH-LANGKAH MENGGUNAKAN HALAMAN INI:
                        </span>

                        <div class="p-3.5 rounded-2xl border border-slate-200 flex items-start gap-3">
                            <i class="fa-regular fa-circle-check text-emerald-600 text-base mt-0.5 shrink-0"></i>
                            <div>
                                <strong class="text-slate-900 block">1. Klik Tombol Cetak pada Kartu Dokumen yang Diinginkan</strong>
                                <span class="text-slate-500">Pilih salah satu Surat Tugas pada jendela pilihan yang muncul, lalu lengkapi kolom tambahan (seperti Nomor SPP, Rekening Bank, atau Narasi Laporan) sebelum menekan <strong>Print / Simpan PDF</strong>.</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 6. MANAJEMEN USER & PPK -->
                <div id="panduan-content-users" class="panduan-panel hidden space-y-5">
                    <div class="flex items-center gap-3.5">
                        <div class="w-12 h-12 rounded-2xl bg-purple-50 text-purple-600 border border-purple-100 flex items-center justify-center text-xl shrink-0">
                            <i class="fa-solid fa-users-gear"></i>
                        </div>
                        <div>
                            <span class="text-[10px] font-extrabold uppercase tracking-wider text-purple-600 block">
                                PENGELOLAAN AKUN PEJABAT & MULTI-PPK
                            </span>
                            <h4 class="text-lg font-extrabold text-slate-900">Manajemen User & Hak Akses</h4>
                        </div>
                    </div>

                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-1.5">
                        <span class="text-[10px] font-extrabold uppercase tracking-wider text-purple-700 flex items-center gap-1.5">
                            <i class="fa-solid fa-wand-magic-sparkles"></i> APA FUNGSI HALAMAN INI?
                        </span>
                        <p class="text-slate-600 leading-relaxed">
                            Digunakan oleh Kepegawaian maupun Bendahara untuk mendaftarkan akun login pejabat baru, khususnya menambah <strong>Pejabat Pembuat Komitmen (PPK)</strong> per satuan kerja/bidang agar namanya muncul di seluruh dokumen SPP, SPD, dan Kuitansi.
                        </p>
                    </div>

                    <div class="space-y-2.5">
                        <span class="text-[10px] font-extrabold uppercase tracking-wider text-slate-500 block">
                            LANGKAH-LANGKAH MENGINPUT & MENGGUNAKAN HALAMAN INI:
                        </span>

                        <div class="p-3.5 rounded-2xl border border-slate-200 flex items-start gap-3">
                            <i class="fa-regular fa-circle-check text-emerald-600 text-base mt-0.5 shrink-0"></i>
                            <div>
                                <strong class="text-slate-900 block">1. Klik "+ Tambah User Baru"</strong>
                                <span class="text-slate-500">Pilih nama pegawai dari dropdown <em>Isi Otomatis</em> (atau ketik NIP, Nama, Gelar, dan Unit Kerja secara manual), pilih Role <strong>PPK / Kepegawaian</strong> atau <strong>Bendahara Pengeluaran</strong>, lalu simpan.</span>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>

        <!-- FOOTER MODAL -->
        <div class="px-6 py-3.5 bg-slate-50 border-t border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3 shrink-0">
            <span class="text-[11px] text-slate-400 font-medium">
                Standar Tata Naskah Dinas &bull; Kanwil Kementerian Hukum Sulawesi Tengah
            </span>
            <button type="button" onclick="closePanduanModal()" class="px-5 py-2 bg-sky-600 hover:bg-sky-700 text-white text-xs font-bold rounded-xl shadow-xs transition">
                Saya Mengerti, Tutup Panduan
            </button>
        </div>

    </div>
</div>

<script>
    function openPanduanModal(tabName = null) {
        const modal = document.getElementById('panduanModal');
        const targetTab = tabName || modal.dataset.default || 'dashboard';
        selectPanduanTab(targetTab);
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closePanduanModal() {
        const modal = document.getElementById('panduanModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    function selectPanduanTab(tabName) {
        // Sembunyikan semua panel kanan
        document.querySelectorAll('.panduan-panel').forEach(el => el.classList.add('hidden'));
        const activePanel = document.getElementById('panduan-content-' + tabName);
        if (activePanel) activePanel.classList.remove('hidden');

        // Reset & aktifkan tombol menu kiri
        document.querySelectorAll('.panduan-tab-btn').forEach(btn => {
            if (btn.dataset.tab === tabName) {
                btn.classList.add('bg-sky-600', 'text-white', 'shadow-sm');
                btn.classList.remove('text-slate-600', 'hover:bg-slate-200/70');
            } else {
                btn.classList.remove('bg-sky-600', 'text-white', 'shadow-sm');
                btn.classList.add('text-slate-600', 'hover:bg-slate-200/70');
            }
        });
    }

    // Tutup jika klik area luar modal atau tekan ESC
    document.getElementById('panduanModal')?.addEventListener('click', function(e) {
        if (e.target === this) closePanduanModal();
    });
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') closePanduanModal();
    });
</script>
<?php /**PATH D:\webperjalanandinas\resources\views/components/panduan-modal.blade.php ENDPATH**/ ?>