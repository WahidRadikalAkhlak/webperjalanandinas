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

<!-- MODAL PETUNJUK PENGGUNAAN & LANGKAH INPUT LENGKAP (GAYA SAFEDOC) -->
<div id="panduanModal" data-default="<?php echo e($defaultGuide); ?>" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/65 backdrop-blur-xs p-4">
    <div class="bg-white rounded-3xl shadow-2xl w-full max-w-5xl max-h-[90vh] flex flex-col overflow-hidden border border-slate-200">

        <!-- HEADER MODAL -->
        <div class="bg-gradient-to-r from-slate-900 via-slate-800 to-indigo-950 px-6 py-4 flex items-center justify-between text-white shrink-0">
            <div class="flex items-center gap-3.5">
                <div class="w-10 h-10 rounded-full bg-sky-500/20 border border-sky-400/40 flex items-center justify-center text-sky-300 text-lg shrink-0">
                    <i class="fa-regular fa-circle-question"></i>
                </div>
                <div>
                    <span class="text-[10px] font-extrabold uppercase tracking-widest text-amber-400 block">
                        LEMBAR PANDUAN & SOP LENGKAP
                    </span>
                    <h3 class="text-base font-extrabold tracking-tight text-white">
                        Petunjuk Penggunaan & Langkah Input SIM-PERJADIN (Dari Awal Hingga Cetak)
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
                        <span class="truncate">1. Dashboard Monitoring</span>
                    </button>

                    <button type="button" onclick="selectPanduanTab('ajukan')" data-tab="ajukan"
                        class="panduan-tab-btn w-full flex items-center gap-2.5 px-3 py-2.5 rounded-xl font-bold text-left transition">
                        <i class="fa-solid fa-paper-plane w-4 text-center"></i>
                        <span class="truncate">2. Ajukan Perjadin (PPK)</span>
                    </button>

                    <button type="button" onclick="selectPanduanTab('daftar_ajuan')" data-tab="daftar_ajuan"
                        class="panduan-tab-btn w-full flex items-center gap-2.5 px-3 py-2.5 rounded-xl font-bold text-left transition">
                        <i class="fa-solid fa-file-invoice-dollar w-4 text-center"></i>
                        <span class="truncate">3. Daftar Ajuan (Bendahara)</span>
                    </button>

                    <button type="button" onclick="selectPanduanTab('detail_perjadin')" data-tab="detail_perjadin"
                        class="panduan-tab-btn w-full flex items-center gap-2.5 px-3 py-2.5 rounded-xl font-bold text-left transition">
                        <i class="fa-solid fa-calculator w-4 text-center"></i>
                        <span class="truncate">4. RAB, ST/SPD & SPJ Rampung</span>
                    </button>

                    <button type="button" onclick="selectPanduanTab('template')" data-tab="template"
                        class="panduan-tab-btn w-full flex items-center gap-2.5 px-3 py-2.5 rounded-xl font-bold text-left transition">
                        <i class="fa-solid fa-folder-open w-4 text-center"></i>
                        <span class="truncate">5. Template Dokumen (9)</span>
                    </button>

                    <button type="button" onclick="selectPanduanTab('users')" data-tab="users"
                        class="panduan-tab-btn w-full flex items-center gap-2.5 px-3 py-2.5 rounded-xl font-bold text-left transition">
                        <i class="fa-solid fa-users-gear w-4 text-center"></i>
                        <span class="truncate">6. Manajemen User & PPK</span>
                    </button>
                </div>
            </div>

            <!-- PANEL KANAN: KONTEN PENJELASAN & LANGKAH BERURUTAN HINGGA STEP LANJUTAN -->
            <div class="flex-1 p-6 overflow-y-auto space-y-5 bg-white text-xs">

                <!-- =========================================================
                     1. DASHBOARD MONITORING
                     ========================================================= -->
                <div id="panduan-content-dashboard" class="panduan-panel space-y-4">
                    <div class="flex items-center gap-3.5">
                        <div class="w-12 h-12 rounded-2xl bg-sky-50 text-sky-600 border border-sky-100 flex items-center justify-center text-xl shrink-0">
                            <i class="fa-solid fa-house"></i>
                        </div>
                        <div>
                            <span class="text-[10px] font-extrabold uppercase tracking-wider text-sky-600 block">
                                RINGKASAN PENATAUSAHAAN & MONITORING REAL-TIME
                            </span>
                            <h4 class="text-lg font-extrabold text-slate-900">Dashboard Monitoring & Penatausahaan</h4>
                        </div>
                    </div>

                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-1.5">
                        <span class="text-[10px] font-extrabold uppercase tracking-wider text-sky-700 flex items-center gap-1.5">
                            <i class="fa-solid fa-wand-magic-sparkles"></i> APA FUNGSI HALAMAN INI?
                        </span>
                        <p class="text-slate-600 leading-relaxed">
                            Berfungsi sebagai pusat pemantauan seluruh riwayat perjalanan dinas, status pelaksanaan di lapangan, kelengkapan berkas SPJ rampung, serta pintu masuk penerbitan Surat Tugas (ST) dan SPD perorangan.
                        </p>
                    </div>

                    <div class="space-y-2.5">
                        <span class="text-[10px] font-extrabold uppercase tracking-wider text-slate-500 block">
                            LANGKAH-LANGKAH LENGKAP MENGGUNAKAN HALAMAN INI:
                        </span>

                        <div class="p-3.5 rounded-2xl border border-slate-200 flex items-start gap-3">
                            <i class="fa-regular fa-circle-check text-emerald-600 text-base mt-0.5 shrink-0"></i>
                            <div class="space-y-1">
                                <strong class="text-slate-900 block">1. Pantau Kartu Ringkasan Atas & Tabel Monitoring</strong>
                                <p class="text-slate-600 leading-relaxed">
                                    Lihat jumlah <strong>Total Pengajuan</strong>, <strong>Belum Terlaksana</strong>, <strong>Sedang Bertugas</strong>, dan <strong>Berkas Lengkap (Selesai)</strong>. Pada tabel di bawahnya, periksa kolom <em>Nomor Surat</em> (menampilkan Nomor ST dan Nomor Nota Dinas), <em>Status Pelaksanaan</em>, serta badge <em>Kelengkapan SPJ</em>.
                                </p>
                            </div>
                        </div>

                        <div class="p-3.5 rounded-2xl border border-slate-200 flex items-start gap-3">
                            <i class="fa-regular fa-circle-check text-emerald-600 text-base mt-0.5 shrink-0"></i>
                            <div class="space-y-1">
                                <strong class="text-slate-900 block">2. Langkah Selanjutnya: Klik "Detail & SPD" atau "ST" pada Baris Pengajuan</strong>
                                <p class="text-slate-600 leading-relaxed">
                                    Setelah diklik, Anda akan masuk ke halaman <strong>Rincian Pengajuan Perjalanan Dinas</strong>. Di panel kanan halaman tersebut:
                                    <br>&bull; <strong>Jika Nomor ST belum terbit (Khusus Kepegawaian/PPK):</strong> Isi kolom <em>Nomor Surat Tugas (ST)</em> (atau kosongkan agar diisi otomatis oleh sistem) lalu klik <strong>Terbitkan Nomor ST</strong>.
                                    <br>&bull; <strong>Setelah Nomor ST terbit:</strong> Klik <strong>Cetak Surat Tugas (ST)</strong> untuk mencetak ST gabungan 2 halaman, serta klik <strong>SPD Depan</strong> dan <strong>Lembar Visum</strong> pada masing-masing nama anggota tim yang terdaftar.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- =========================================================
                     2. AJUKAN PERJADIN (PPK / KEPEGAWAIAN)
                     ========================================================= -->
                <div id="panduan-content-ajukan" class="panduan-panel hidden space-y-4">
                    <div class="flex items-center gap-3.5">
                        <div class="w-12 h-12 rounded-2xl bg-indigo-50 text-indigo-600 border border-indigo-100 flex items-center justify-center text-xl shrink-0">
                            <i class="fa-solid fa-paper-plane"></i>
                        </div>
                        <div>
                            <span class="text-[10px] font-extrabold uppercase tracking-wider text-indigo-600 block">
                                KHUSUS PETUGAS KEPEGAWAIAN / PPK
                            </span>
                            <h4 class="text-lg font-extrabold text-slate-900">Form Pengajuan Perjalanan Dinas Baru</h4>
                        </div>
                    </div>

                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-1.5">
                        <span class="text-[10px] font-extrabold uppercase tracking-wider text-indigo-700 flex items-center gap-1.5">
                            <i class="fa-solid fa-wand-magic-sparkles"></i> APA FUNGSI HALAMAN INI?
                        </span>
                        <p class="text-slate-600 leading-relaxed">
                            Digunakan oleh bagian Kepegawaian untuk mendaftarkan penugasan perjalanan dinas baru berdasarkan Nota Dinas permohonan, menetapkan anggota tim yang berangkat, dan meneruskannya ke antrean Bendahara Pengeluaran.
                        </p>
                    </div>

                    <div class="space-y-2.5">
                        <span class="text-[10px] font-extrabold uppercase tracking-wider text-slate-500 block">
                            LANGKAH-LANGKAH MENGINPUT HINGGA TERKIRIM KE BENDAHARA:
                        </span>

                        <div class="p-3.5 rounded-2xl border border-slate-200 flex items-start gap-3">
                            <i class="fa-regular fa-circle-check text-emerald-600 text-base mt-0.5 shrink-0"></i>
                            <div class="space-y-1">
                                <strong class="text-slate-900 block">1. Lengkapi Kolom Informasi Pokok Penugasan</strong>
                                <p class="text-slate-600 leading-relaxed">
                                    &bull; <strong>Nomor Nota Dinas (Opsional):</strong> Ketik nomor Nota Dinas resmi, atau biarkan kosong agar sistem membuat nomor urut otomatis.
                                    <br>&bull; <strong>Bidang / Subbidang Pemohon & Maksud Tujuan *:</strong> Isi unit pemohon dan uraian kegiatan secara jelas (teks ini akan otomatis tercetak di ST, SPD, Kuitansi, dan SPP).
                                    <br>&bull; <strong>Kota Asal, Provinsi, Kota Tujuan *, Tanggal Berangkat & Kembali *, serta Moda Transportasi *:</strong> Wajib diisi agar durasi hari perjadin terhitung otomatis.
                                </p>
                            </div>
                        </div>

                        <div class="p-3.5 rounded-2xl border border-slate-200 flex items-start gap-3">
                            <i class="fa-regular fa-circle-check text-emerald-600 text-base mt-0.5 shrink-0"></i>
                            <div class="space-y-1">
                                <strong class="text-slate-900 block">2. Centang Personil yang Ditugaskan dalam Nota Dinas *</strong>
                                <p class="text-slate-600 leading-relaxed">
                                    Centang kotak di sebelah kiri nama pegawai yang berangkat. Pegawai pada urutan pertama yang dicentang otomatis tercatat sebagai <strong>Ketua Tim</strong>, dan setiap pegawai yang dicentang otomatis dibuatkan lembar SPD dan rincian biayanya.
                                </p>
                            </div>
                        </div>

                        <div class="p-3.5 rounded-2xl border border-slate-200 flex items-start gap-3">
                            <i class="fa-regular fa-circle-check text-emerald-600 text-base mt-0.5 shrink-0"></i>
                            <div class="space-y-1">
                                <strong class="text-slate-900 block">3. Unggah Berkas Nota Dinas * & Klik "Kirim Pengajuan ke Bendahara"</strong>
                                <p class="text-slate-600 leading-relaxed">
                                    Klik <strong>Browse</strong> untuk memilih file scan Nota Dinas (format PDF/JPG/PNG maksimal 10MB). Jika belum memiliki file Nota Dinas, klik tautan biru <strong>Buat template Nota Dinas &rarr;</strong> di pojok kanan kotak unggah untuk menyusun dan mencetaknya terlebih dahulu. Setelah diunggah, klik <strong>Kirim Pengajuan ke Bendahara</strong>.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- =========================================================
                     3. DAFTAR AJUAN PERJADIN (BENDAHARA)
                     ========================================================= -->
                <div id="panduan-content-daftar_ajuan" class="panduan-panel hidden space-y-4">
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
                            Menampung seluruh pengajuan perjalanan dinas yang dikirimkan oleh Kepegawaian untuk diverifikasi anggarannya (Tab <em>Perlu Diproses</em>) serta menyimpan daftar perjalanan dinas yang telah disetujui untuk penyesuaian biaya riil pasca-kegiatan (Tab <em>Sudah Disetujui / Selesai</em>).
                        </p>
                    </div>

                    <div class="space-y-2.5">
                        <span class="text-[10px] font-extrabold uppercase tracking-wider text-slate-500 block">
                            LANGKAH-LANGKAH LENGKAP MENGGUNAKAN HALAMAN INI:
                        </span>

                        <div class="p-3.5 rounded-2xl border border-slate-200 flex items-start gap-3">
                            <i class="fa-regular fa-circle-check text-emerald-600 text-base mt-0.5 shrink-0"></i>
                            <div class="space-y-1">
                                <strong class="text-slate-900 block">1. Tab "Perlu Diproses": Pilih "Setujui Langsung" atau "Sesuaikan RAB"</strong>
                                <p class="text-slate-600 leading-relaxed">
                                    &bull; <strong>Setujui Langsung (Tombol Hijau):</strong> Langsung menyetujui ajuan dalam 1 klik dengan nominal <em>RAB Sementara</em> (otomatis terhitung sesuai jumlah hari penugasan) dan membuka halaman detail ajuan.
                                    <br>&bull; <strong>Sesuaikan RAB (Tombol Biru):</strong> Membuka halaman detail agar Anda dapat memilih PPK penanggung jawab dan mengatur rincian tarif RAB terlebih dahulu sebelum menyetujui.
                                </p>
                            </div>
                        </div>

                        <div class="p-3.5 rounded-2xl border border-slate-200 flex items-start gap-3">
                            <i class="fa-regular fa-circle-check text-emerald-600 text-base mt-0.5 shrink-0"></i>
                            <div class="space-y-1">
                                <strong class="text-slate-900 block">2. Tab "Sudah Disetujui / Selesai": Langkah Selanjutnya Pasca-Perjadin</strong>
                                <p class="text-slate-600 leading-relaxed">
                                    Setelah perjalanan dinas selesai dilaksanakan, buka tab <strong>Sudah Disetujui / Selesai</strong> lalu klik tombol <strong>Sesuaikan RAB / SPP</strong> pada baris kegiatan untuk mengubah estimasi RAB sementara menjadi nominal riil sesuai kuitansi/bukti lapangan.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- =========================================================
                     4. DETAIL PERJADIN: RAB, ST/SPD & SPJ RAMPUNG
                     ========================================================= -->
                <div id="panduan-content-detail_perjadin" class="panduan-panel hidden space-y-4">
                    <div class="flex items-center gap-3.5">
                        <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 border border-amber-100 flex items-center justify-center text-xl shrink-0">
                            <i class="fa-solid fa-calculator"></i>
                        </div>
                        <div>
                            <span class="text-[10px] font-extrabold uppercase tracking-wider text-amber-600 block">
                                PENETAPAN ANGGARAN, PPK & PENERBITAN DOKUMEN RESMI
                            </span>
                            <h4 class="text-lg font-extrabold text-slate-900">Verifikasi RAB, ST/SPD & Berkas SPJ Rampung</h4>
                        </div>
                    </div>

                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-1.5">
                        <span class="text-[10px] font-extrabold uppercase tracking-wider text-amber-700 flex items-center gap-1.5">
                            <i class="fa-solid fa-wand-magic-sparkles"></i> APA FUNGSI HALAMAN INI?
                        </span>
                        <p class="text-slate-600 leading-relaxed">
                            Merupakan halaman kerja inti untuk menetapkan/menyesuaikan nominal RAB per orang, memilih pejabat PPK penanggung jawab dokumen, mencetak paket dokumen SPP & SPJ perorangan, serta mengarsipkan hasil scan berkas SPJ rampung.
                        </p>
                    </div>

                    <div class="space-y-2.5">
                        <span class="text-[10px] font-extrabold uppercase tracking-wider text-slate-500 block">
                            LANGKAH-LANGKAH LENGKAP DARI AWAL HINGGA SELESAI:
                        </span>

                        <div class="p-3.5 rounded-2xl border border-slate-200 flex items-start gap-3">
                            <i class="fa-regular fa-circle-check text-emerald-600 text-base mt-0.5 shrink-0"></i>
                            <div class="space-y-1">
                                <strong class="text-slate-900 block">1. Kolom Kiri Atas: Pilih Pejabat PPK & Isi Nominal RAB (Per Orang)</strong>
                                <p class="text-slate-600 leading-relaxed">
                                    &bull; Pilih nama <strong>Pejabat Pembuat Komitmen (PPK)</strong> pada kotak dropdown biru (nama ini otomatis tampil di SPP, SPD, Kuitansi, Nominatif, Rincian, dan DPR).
                                    <br>&bull; Isi <strong>1. Biaya Transportasi</strong> (total per orang), <strong>2. Tarif Penginapan per Malam</strong> (otomatis dikali jumlah hari), <strong>3. Tarif Uang Harian per Hari</strong> (otomatis dikali jumlah hari), dan <strong>4. Biaya Lainnya</strong>, lalu klik <strong>Simpan Penyesuaian RAB</strong>.
                                </p>
                            </div>
                        </div>

                        <div class="p-3.5 rounded-2xl border border-slate-200 flex items-start gap-3">
                            <i class="fa-regular fa-circle-check text-emerald-600 text-base mt-0.5 shrink-0"></i>
                            <div class="space-y-1">
                                <strong class="text-slate-900 block">2. Kolom Kanan: Cetak Dokumen Bersama & Dokumen Perorangan</strong>
                                <p class="text-slate-600 leading-relaxed">
                                    &bull; <strong>Dokumen Bersama:</strong> Klik <em>Surat Tugas Gabungan (ST)</em>, <em>Lampiran SPP (2 Halaman)</em>, atau <em>Check List Pengajuan SPM</em>.
                                    <br>&bull; <strong>Dokumen Perorangan (1 Orang 1 Berkas):</strong> Di bawah nama masing-masing pelaksana, klik <em>SPD Depan</em> & <em>Lembar Visum</em> (sebelum berangkat), atau <em>RAB Riil</em>, <em>SPTJM</em>, & <em>DPR</em> (setelah selesai).
                                </p>
                            </div>
                        </div>

                        <div class="p-3.5 rounded-2xl border border-slate-200 flex items-start gap-3">
                            <i class="fa-regular fa-circle-check text-emerald-600 text-base mt-0.5 shrink-0"></i>
                            <div class="space-y-1">
                                <strong class="text-slate-900 block">3. Kolom Kiri Bawah: Unggah Scan Berkas SPJ & Tandai Selesai</strong>
                                <p class="text-slate-600 leading-relaxed">
                                    Unggah file scan <em>1. Lembar Visum berstempel</em>, <em>2. Kuitansi Riil/Tiket/Bill Hotel</em>, <em>3. Rincian Biaya Riil</em>, <em>4. SPTJM Bermaterai</em>, dan <em>5. Laporan Kegiatan & Foto</em> (mendukung banyak file sekaligus). Centang <strong>Tandai Perjalanan Dinas Ini Telah Selesai</strong>, lalu klik <strong>Simpan Dokumen Pasca-Dinas</strong>.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- =========================================================
                     5. TEMPLATE DOKUMEN (9 NASKAH BAKU & STEP LANJUTAN)
                     ========================================================= -->
                <div id="panduan-content-template" class="panduan-panel hidden space-y-4">
                    <div class="flex items-center gap-3.5">
                        <div class="w-12 h-12 rounded-2xl bg-cyan-50 text-cyan-600 border border-cyan-100 flex items-center justify-center text-xl shrink-0">
                            <i class="fa-solid fa-folder-open"></i>
                        </div>
                        <div>
                            <span class="text-[10px] font-extrabold uppercase tracking-wider text-cyan-600 block">
                                PUSAT 9 NASKAH BAKU & PENGATURAN CETAK LANJUTAN
                            </span>
                            <h4 class="text-lg font-extrabold text-slate-900">Galeri Template Dokumen (Langkah Klik & Cetak)</h4>
                        </div>
                    </div>

                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-1.5">
                        <span class="text-[10px] font-extrabold uppercase tracking-wider text-cyan-700 flex items-center gap-1.5">
                            <i class="fa-solid fa-wand-magic-sparkles"></i> APA FUNGSI HALAMAN INI?
                        </span>
                        <p class="text-slate-600 leading-relaxed">
                            Menyediakan 9 template dokumen resmi standar Kanwil Kemenkum Sulteng. Setelah Anda mengklik tombol cetak pada salah satu kartu dokumen, sistem akan membuka <strong>Jendela Pilih Surat Tugas</strong> lalu mengarahkan ke <strong>Halaman Editor / Pengaturan Cetak</strong> sebelum disimpan ke PDF.
                        </p>
                    </div>

                    <div class="space-y-2.5">
                        <span class="text-[10px] font-extrabold uppercase tracking-wider text-slate-500 block">
                            STEP SELANJUTNYA SETELAH MENGKLIK MASING-MASING KARTU DOKUMEN:
                        </span>

                        <div class="p-3.5 rounded-2xl border border-slate-200 flex items-start gap-3">
                            <i class="fa-regular fa-circle-check text-emerald-600 text-base mt-0.5 shrink-0"></i>
                            <div class="space-y-1">
                                <strong class="text-slate-900 block">1. Tahap Awal: Pilih Surat Tugas Perjadin pada Jendela Pop-up</strong>
                                <p class="text-slate-600 leading-relaxed">
                                    Saat Anda mengklik tombol cetak pada kartu (<strong>Rincian Rampung, DPR, Kuitansi Lunas, Daftar Nominatif, SPTJM, atau SPP</strong>), pilih salah satu perjalanan dinas yang diinginkan lalu klik tombol <strong>Buka & Cetak</strong>. Tab baru akan terbuka berisi pratinjau dokumen siap cetak.
                                </p>
                            </div>
                        </div>

                        <div class="p-3.5 rounded-2xl border border-slate-200 flex items-start gap-3">
                            <i class="fa-regular fa-circle-check text-emerald-600 text-base mt-0.5 shrink-0"></i>
                            <div class="space-y-1">
                                <strong class="text-slate-900 block">2. Pengaturan Lanjutan di Halaman Pratinjau (Panel Atas Tidak Ikut Tercetak)</strong>
                                <p class="text-slate-600 leading-relaxed">
                                    &bull; <strong>Nota Dinas Permohonan ST:</strong> Isi Nomor Nota Dinas, pilih Bidang/Divisi untuk memuat rujukan dasar hukum otomatis, centang daftar personil, lalu klik <strong>Generate & Cetak Nota Dinas</strong>.
                                    <br>&bull; <strong>Kuitansi Pembayaran Lunas (KPL):</strong> Pada panel atas, pilih <em>Personil Penerima Uang</em> (ganti tiap nama peserta untuk mencetak KPL masing-masing) dan pilih <em>Pejabat Pembuat Komitmen (PPK)</em>.
                                    <br>&bull; <strong>Daftar Pengeluaran Riil (DPR):</strong> Pada pop-up awal maupun panel atas cetak, centang komponen biaya tanpa kuitansi pihak ketiga (misal <em>Uang Harian</em> atau transportasi lokal) dan pilih nama pelaksana.
                                    <br>&bull; <strong>Daftar Nominatif Perjadin (18 Kolom):</strong> Ketik <em>Nama Bank</em>, <em>Nama Rekening</em>, dan <em>Nomor Rekening</em> masing-masing pegawai pada kotak input atas, lalu klik <strong>Update Data Tabel</strong> sebelum mencetak Landscape.
                                    <br>&bull; <strong>Surat Permintaan Pembayaran (SPP - 2 Halaman):</strong> Sesuaikan <em>Nomor SPP</em>, <em>Nomor DIPA</em>, <em>Kode COA/MAK</em>, serta <em>Bank, No. Rekening, dan NPWP</em> tiap penerima pada panel atas, klik <strong>Terapkan Perubahan</strong>, lalu cetak 2 halaman A4.
                                    <br>&bull; <strong>Laporan Hasil Pelaksanaan:</strong> Sunting teks narasi Bab A s/d E pada form editor di bagian atas, unggah foto dokumentasi kegiatan jika ada, lalu klik <strong>Terapkan & Cetak Laporan</strong>.
                                </p>
                            </div>
                        </div>

                        <div class="p-3.5 rounded-2xl border border-slate-200 flex items-start gap-3">
                            <i class="fa-regular fa-circle-check text-emerald-600 text-base mt-0.5 shrink-0"></i>
                            <div class="space-y-1">
                                <strong class="text-slate-900 block">3. Langkah Akhir: Klik "Cetak / Simpan PDF"</strong>
                                <p class="text-slate-600 leading-relaxed">
                                    Tekan tombol biru <strong>Cetak / Simpan PDF</strong> di pojok kanan atas halaman pratinjau. Semua panel pengaturan otomatis tersembunyi sehingga hasil cetakan bersih sesuai standar tata naskah dinas.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- =========================================================
                     6. MANAJEMEN USER & PPK (DETAIL FORM TAMBAH USER BARU)
                     ========================================================= -->
                <div id="panduan-content-users" class="panduan-panel hidden space-y-4">
                    <div class="flex items-center gap-3.5">
                        <div class="w-12 h-12 rounded-2xl bg-purple-50 text-purple-600 border border-purple-100 flex items-center justify-center text-xl shrink-0">
                            <i class="fa-solid fa-users-gear"></i>
                        </div>
                        <div>
                            <span class="text-[10px] font-extrabold uppercase tracking-wider text-purple-600 block">
                                PENGELOLAAN AKUN PEJABAT, BENDAHARA & MULTI-PPK
                            </span>
                            <h4 class="text-lg font-extrabold text-slate-900">Manajemen User & Hak Akses</h4>
                        </div>
                    </div>

                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-1.5">
                        <span class="text-[10px] font-extrabold uppercase tracking-wider text-purple-700 flex items-center gap-1.5">
                            <i class="fa-solid fa-wand-magic-sparkles"></i> APA FUNGSI HALAMAN INI?
                        </span>
                        <p class="text-slate-600 leading-relaxed">
                            Digunakan oleh Kepegawaian maupun Bendahara untuk mendaftarkan akun login baru, mengelola data pejabat, serta menambahkan <strong>Pejabat Pembuat Komitmen (PPK)</strong> masing-masing satuan kerja/bidang agar namanya muncul di seluruh dokumen SPP, SPD, Kuitansi, Nominatif, dan Rincian Biaya.
                        </p>
                    </div>

                    <div class="space-y-2.5">
                        <span class="text-[10px] font-extrabold uppercase tracking-wider text-slate-500 block">
                            LANGKAH-LANGKAH LENGKAP MENAMBAH & MENGELOLA USER BARU:
                        </span>

                        <div class="p-3.5 rounded-2xl border border-slate-200 flex items-start gap-3">
                            <i class="fa-regular fa-circle-check text-emerald-600 text-base mt-0.5 shrink-0"></i>
                            <div class="space-y-1">
                                <strong class="text-slate-900 block">1. Klik Tombol Biru "+ Tambah User Baru" di Kanan Atas Tabel</strong>
                                <p class="text-slate-600 leading-relaxed">
                                    Setelah diklik, akan muncul jendela formulir <strong>Tambah Akun Pengguna Baru</strong>.
                                </p>
                            </div>
                        </div>

                        <div class="p-3.5 rounded-2xl border border-slate-200 flex items-start gap-3">
                            <i class="fa-regular fa-circle-check text-emerald-600 text-base mt-0.5 shrink-0"></i>
                            <div class="space-y-1">
                                <strong class="text-slate-900 block">2. Gunakan Fitur "Isi Otomatis dari Data Pegawai" (Opsional)</strong>
                                <p class="text-slate-600 leading-relaxed">
                                    Pada kotak biru paling atas di dalam modal, pilih nama pegawai dari daftar dropdown. Sistem akan otomatis mengisi <strong>NIP, Nama Lengkap, Gelar, Golongan, Jabatan, dan Unit Kerja</strong>. Jika nama pejabat belum ada di daftar pegawai, langsung ketik manual pada kolom di bawahnya.
                                </p>
                            </div>
                        </div>

                        <div class="p-3.5 rounded-2xl border border-slate-200 flex items-start gap-3">
                            <i class="fa-regular fa-circle-check text-emerald-600 text-base mt-0.5 shrink-0"></i>
                            <div class="space-y-1">
                                <strong class="text-slate-900 block">3. Lengkapi Seluruh Kolom Wajib & Opsional di Form Tambah User</strong>
                                <p class="text-slate-600 leading-relaxed">
                                    &bull; <strong>NIP (ID Login) *:</strong> Wajib diisi (18 digit NIP tanpa spasi; digunakan sebagai ID saat login ke sistem).
                                    <br>&bull; <strong>Role Hak Akses *:</strong> Pilih <strong>PPK / Kepegawaian</strong> (untuk pejabat PPK satker/kepegawaian yang namanya akan muncul di dokumen), <strong>Bendahara Pengeluaran</strong> (untuk verifikasi RAB & SPP), atau <strong>Administrator</strong>.
                                    <br>&bull; <strong>Nama Lengkap * & Gelar:</strong> Isi nama tanpa gelar pada kolom <em>Nama Lengkap</em> (misal: <code>Abraham Haryanto</code>) dan isi gelar pada kolom <em>Gelar</em> (misal: <code>S.H., M.H.</code>) agar penulisan koma dan gelar di dokumen rapi.
                                    <br>&bull; <strong>Email *:</strong> Wajib diisi dengan alamat email aktif yang unik (belum dipakai akun lain).
                                    <br>&bull; <strong>Golongan, Jabatan & Unit Kerja:</strong> Isi pangkat/golongan (misal: <code>IV/a</code>), jabatan (misal: <code>Pejabat Pembuat Komitmen</code>), dan nama satker/unit kerja.
                                    <br>&bull; <strong>Kata Sandi * & Konfirmasi Kata Sandi *:</strong> Wajib diisi minimal <strong>6 karakter</strong> dan diketik ulang sama persis pada kolom konfirmasi.
                                </p>
                            </div>
                        </div>

                        <div class="p-3.5 rounded-2xl border border-slate-200 flex items-start gap-3">
                            <i class="fa-regular fa-circle-check text-emerald-600 text-base mt-0.5 shrink-0"></i>
                            <div class="space-y-1">
                                <strong class="text-slate-900 block">4. Klik "Simpan User" & Gunakan Akun / Nama PPK di Dokumen</strong>
                                <p class="text-slate-600 leading-relaxed">
                                    Setelah klik <strong>Simpan User</strong>, akun baru langsung aktif untuk login menggunakan <strong>NIP</strong> dan <strong>Kata Sandi</strong> tersebut. Jika role yang dipilih adalah <strong>PPK / Kepegawaian</strong>, namanya otomatis tersedia di pilihan dropdown PPK saat verifikasi perjadin maupun cetak Kuitansi. Untuk mengubah data atau mereset kata sandi di kemudian hari, klik tombol <strong>Edit</strong> di baris pengguna pada tabel.
                                </p>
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
        document.querySelectorAll('.panduan-panel').forEach(el => el.classList.add('hidden'));
        const activePanel = document.getElementById('panduan-content-' + tabName);
        if (activePanel) activePanel.classList.remove('hidden');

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

    document.getElementById('panduanModal')?.addEventListener('click', function(e) {
        if (e.target === this) closePanduanModal();
    });
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') closePanduanModal();
    });
</script>
<?php /**PATH D:\webperjalanandinas\resources\views/components/panduan-modal.blade.php ENDPATH**/ ?>