<?php $__env->startSection('title', 'Panduan Penggunaan Sistem'); ?>
<?php $__env->startSection('page_title', 'Panduan Penggunaan SIM-PERJADIN'); ?>
<?php $__env->startSection('page_subtitle', 'Alur kerja terpadu penatausahaan dan pertanggungjawaban perjalanan dinas Kanwil Kemenkum Sulawesi Tengah'); ?>

<?php $__env->startSection('content'); ?>
<div class="space-y-7 max-w-6xl mx-auto" x-data="{
    activeTab: '<?php echo e(Auth::user()->role === 'bendahara' ? 'bendahara' : 'ppk'); ?>',
    openFaq: 1
}">

    <!-- 1. BANNER HEADER PANDUAN -->
    <div class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-slate-900 via-indigo-950 to-blue-900 p-6 md:p-8 text-white shadow-xl border border-slate-700/60">
        <img src="<?php echo e(asset('images/logoperjadin.png')); ?>" alt="Watermark"
             class="absolute -right-8 -bottom-12 w-64 h-64 object-contain opacity-10 pointer-events-none transform -rotate-12">

        <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div class="space-y-2 max-w-3xl">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 backdrop-blur-md border border-white/15 text-xs text-amber-300 font-bold">
                    <i class="fa-solid fa-book-open"></i>
                    <span>Buku Saku Digital Pengguna SIM-PERJADIN</span>
                </div>
                <h3 class="text-xl md:text-2xl font-extrabold tracking-tight">
                    Petunjuk Teknis Pengajuan, Penerbitan ST/SPD & SPJ Rampung
                </h3>
                <p class="text-xs md:text-sm text-slate-300 leading-relaxed">
                    Panduan lengkap pembagian tugas antara <strong>PPK / Kepegawaian</strong> dan <strong>Bendahara Pengeluaran</strong> mulai dari pembuatan Nota Dinas hingga pencetakan SPP dan berkas SPJ rampung.
                </p>
            </div>

            <div class="shrink-0">
                <button type="button" onclick="window.print()" class="px-4 py-2.5 bg-white/15 hover:bg-white/25 border border-white/20 text-white rounded-2xl text-xs font-bold backdrop-blur-md transition flex items-center gap-2">
                    <i class="fa-solid fa-print"></i>
                    <span>Cetak Panduan</span>
                </button>
            </div>
        </div>
    </div>

    <!-- 2. RINGKASAN ALUR BESAR (3 TAHAP UTAMA) -->
    <div class="bg-white rounded-3xl border border-slate-200 p-6 shadow-xs space-y-4">
        <div class="flex items-center justify-between border-b border-slate-100 pb-3">
            <h4 class="font-extrabold text-xs uppercase tracking-wider text-slate-800 flex items-center gap-2">
                <i class="fa-solid fa-diagram-project text-sky-600"></i>
                <span>Alur Kerja Terpadu Perjalanan Dinas (End-to-End)</span>
            </h4>
            <span class="text-[11px] text-slate-400 font-semibold">3 Tahapan Utama</span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-xs">
            <!-- Tahap 1 -->
            <div class="p-4 rounded-2xl bg-indigo-50/60 border border-indigo-200/80 space-y-2">
                <div class="flex items-center justify-between">
                    <span class="px-2.5 py-0.5 rounded-full bg-indigo-600 text-white font-bold text-[10px]">TAHAP 1 &bull; PRA-PERJADIN</span>
                    <span class="text-[11px] font-bold text-indigo-700">PPK / Kepegawaian</span>
                </div>
                <h5 class="font-extrabold text-slate-900 text-sm">Pengajuan, ST & SPD</h5>
                <p class="text-slate-600 leading-relaxed">
                    Kepegawaian membuat/mengunggah <strong>Nota Dinas</strong>, memilih personil tim, menerbitkan <strong>Nomor Surat Tugas (ST)</strong>, dan mencetak <strong>ST serta SPD (Depan & Visum)</strong> untuk keberangkatan.
                </p>
            </div>

            <!-- Tahap 2 -->
            <div class="p-4 rounded-2xl bg-emerald-50/60 border border-emerald-200/80 space-y-2">
                <div class="flex items-center justify-between">
                    <span class="px-2.5 py-0.5 rounded-full bg-emerald-600 text-white font-bold text-[10px]">TAHAP 2 &bull; ANGGARAN</span>
                    <span class="text-[11px] font-bold text-emerald-700">Bendahara Pengeluaran</span>
                </div>
                <h5 class="font-extrabold text-slate-900 text-sm">Verifikasi & RAB Sementara</h5>
                <p class="text-slate-600 leading-relaxed">
                    Bendahara meninjau ajuan masuk dan dapat langsung menyetujui dengan <strong>RAB Sementara</strong> (1 klik) atau menyesuaikan estimasi biaya per orang serta memilih <strong>PPK Penanggung Jawab</strong>.
                </p>
            </div>

            <!-- Tahap 3 -->
            <div class="p-4 rounded-2xl bg-amber-50/60 border border-amber-200/80 space-y-2">
                <div class="flex items-center justify-between">
                    <span class="px-2.5 py-0.5 rounded-full bg-amber-600 text-white font-bold text-[10px]">TAHAP 3 &bull; PASCA-DINAS</span>
                    <span class="text-[11px] font-bold text-amber-700">Bendahara & Pelaksana</span>
                </div>
                <h5 class="font-extrabold text-slate-900 text-sm">Penyesuaian RAB & SPJ Rampung</h5>
                <p class="text-slate-600 leading-relaxed">
                    Setelah tugas selesai, Bendahara menyesuaikan nominal RAB riil, mengunggah arsip scan SPJ, dan mencetak paket dokumen keuangan (<strong>SPP, Nominatif, Kuitansi, Rincian, SPTJM, DPR</strong>).
                </p>
            </div>
        </div>
    </div>

    <!-- 3. TAB PANDUAN DETAIL PER PERAN (ROLE) -->
    <div class="bg-white rounded-3xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="border-b border-slate-200 bg-slate-50/80 px-6 pt-4 flex flex-wrap gap-3">
            <button type="button" @click="activeTab = 'ppk'"
                :class="activeTab === 'ppk' ? 'bg-white text-indigo-700 border-slate-200 border-b-white font-extrabold shadow-2xs' : 'text-slate-500 hover:text-slate-800 border-transparent'"
                class="px-4 py-2.5 rounded-t-xl border text-xs transition flex items-center gap-2 -mb-px">
                <i class="fa-solid fa-user-tie"></i>
                <span>Panduan PPK / Kepegawaian</span>
            </button>

            <button type="button" @click="activeTab = 'bendahara'"
                :class="activeTab === 'bendahara' ? 'bg-white text-emerald-700 border-slate-200 border-b-white font-extrabold shadow-2xs' : 'text-slate-500 hover:text-slate-800 border-transparent'"
                class="px-4 py-2.5 rounded-t-xl border text-xs transition flex items-center gap-2 -mb-px">
                <i class="fa-solid fa-coins"></i>
                <span>Panduan Bendahara Pengeluaran</span>
            </button>

            <button type="button" @click="activeTab = 'dokumen'"
                :class="activeTab === 'dokumen' ? 'bg-white text-sky-700 border-slate-200 border-b-white font-extrabold shadow-2xs' : 'text-slate-500 hover:text-slate-800 border-transparent'"
                class="px-4 py-2.5 rounded-t-xl border text-xs transition flex items-center gap-2 -mb-px">
                <i class="fa-solid fa-file-pdf"></i>
                <span>Daftar 9 Dokumen & Template</span>
            </button>
        </div>

        <div class="p-6 md:p-8 text-xs">

            <!-- TAB 1: PANDUAN PPK / KEPEGAWAIAN -->
            <div x-show="activeTab === 'ppk'" class="space-y-5">
                <div class="border-b border-slate-100 pb-3">
                    <h4 class="font-extrabold text-sm text-indigo-950">Langkah Kerja Bagian Kepegawaian / PPK</h4>
                    <p class="text-slate-500 mt-0.5">Bertanggung jawab atas administrasi penugasan, Nota Dinas, penerbitan Nomor Surat Tugas (ST), dan lembar SPD.</p>
                </div>

                <div class="space-y-4">
                    <div class="flex gap-4">
                        <span class="w-7 h-7 rounded-full bg-indigo-100 text-indigo-700 font-extrabold flex items-center justify-center shrink-0">1</span>
                        <div class="space-y-1">
                            <strong class="text-slate-900 text-sm block">Menyiapkan & Mencetak Nota Dinas (Opsional)</strong>
                            <p class="text-slate-600 leading-relaxed">
                                Buka menu <strong>Template Dokumen &rarr; Buat & Cetak Nota Dinas</strong> jika belum memiliki berkas Nota Dinas. Pilih bidang/divisi untuk memuat dasar hukum otomatis, pilih daftar pegawai, lalu cetak dan sahkan Nota Dinas.
                            </p>
                        </div>
                    </div>

                    <div class="flex gap-4">
                        <span class="w-7 h-7 rounded-full bg-indigo-100 text-indigo-700 font-extrabold flex items-center justify-center shrink-0">2</span>
                        <div class="space-y-1">
                            <strong class="text-slate-900 text-sm block">Mengajukan Perjalanan Dinas Baru</strong>
                            <p class="text-slate-600 leading-relaxed">
                                Klik menu <strong>Ajukan Perjadin</strong>. Isi kolom <strong>Nomor Nota Dinas</strong> (atau kosongkan agar sistem memberi nomor urut otomatis), lengkapi maksud tujuan, kota tujuan, tanggal berangkat & kembali, centang personil yang ditugaskan, dan unggah file Nota Dinas (PDF/JPG/PNG).
                            </p>
                        </div>
                    </div>

                    <div class="flex gap-4">
                        <span class="w-7 h-7 rounded-full bg-indigo-100 text-indigo-700 font-extrabold flex items-center justify-center shrink-0">3</span>
                        <div class="space-y-1">
                            <strong class="text-slate-900 text-sm block">Menerbitkan Nomor Surat Tugas (ST)</strong>
                            <p class="text-slate-600 leading-relaxed">
                                Pada tabel monitoring di <strong>Dashboard</strong>, klik tombol <strong>Terbitkan ST</strong> pada pengajuan terkait. Di kolom kanan halaman detail, ketik nomor Surat Tugas secara manual atau biarkan kosong untuk penomoran otomatis, lalu klik <strong>Terbitkan Nomor ST</strong>.
                            </p>
                        </div>
                    </div>

                    <div class="flex gap-4">
                        <span class="w-7 h-7 rounded-full bg-indigo-100 text-indigo-700 font-extrabold flex items-center justify-center shrink-0">4</span>
                        <div class="space-y-1">
                            <strong class="text-slate-900 text-sm block">Mencetak Surat Tugas (ST) & SPD Perorangan</strong>
                            <p class="text-slate-600 leading-relaxed">
                                Setelah Nomor ST terbit, klik <strong>Cetak Surat Tugas (ST)</strong> (otomatis 2 halaman A4 beserta lampiran daftar tim). Di bawahnya, cetak <strong>SPD Depan</strong> dan <strong>Lembar Visum</strong> masing-masing 1 rangkap untuk setiap anggota tim yang berangkat.
                            </p>
                        </div>
                    </div>

                    <div class="flex gap-4">
                        <span class="w-7 h-7 rounded-full bg-indigo-100 text-indigo-700 font-extrabold flex items-center justify-center shrink-0">5</span>
                        <div class="space-y-1">
                            <strong class="text-slate-900 text-sm block">Mengelola Akun Pejabat di Manajemen User</strong>
                            <p class="text-slate-600 leading-relaxed">
                                Gunakan menu <strong>Manajemen User</strong> di sidebar untuk menambah atau memperbarui akun PPK satker/bidang maupun Bendahara Pengeluaran.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- TAB 2: PANDUAN BENDAHARA PENGELUARAN -->
            <div x-show="activeTab === 'bendahara'" class="space-y-5" style="display: none;">
                <div class="border-b border-slate-100 pb-3">
                    <h4 class="font-extrabold text-sm text-emerald-950">Langkah Kerja Bendahara Pengeluaran</h4>
                    <p class="text-slate-500 mt-0.5">Bertanggung jawab atas verifikasi anggaran RAB, penyesuaian biaya riil pasca-perjadin, serta penerbitan SPP dan seluruh berkas SPJ keuangan.</p>
                </div>

                <div class="space-y-4">
                    <div class="flex gap-4">
                        <span class="w-7 h-7 rounded-full bg-emerald-100 text-emerald-700 font-extrabold flex items-center justify-center shrink-0">1</span>
                        <div class="space-y-1">
                            <strong class="text-slate-900 text-sm block">Persetujuan Cepat dengan RAB Sementara</strong>
                            <p class="text-slate-600 leading-relaxed">
                                Buka menu <strong>Daftar Ajuan Perjadin</strong>. Pada tab <em>Perlu Diproses / Belum Disetujui</em>, Anda dapat langsung menekan tombol <strong>Setujui Langsung</strong> agar pengajuan langsung disetujui dengan estimasi RAB sementara, atau klik <strong>Sesuaikan RAB</strong> untuk mengisi nominal awal secara manual.
                            </p>
                        </div>
                    </div>

                    <div class="flex gap-4">
                        <span class="w-7 h-7 rounded-full bg-emerald-100 text-emerald-700 font-extrabold flex items-center justify-center shrink-0">2</span>
                        <div class="space-y-1">
                            <strong class="text-slate-900 text-sm block">Memilih Pejabat Pembuat Komitmen (PPK) Penanggung Jawab</strong>
                            <p class="text-slate-600 leading-relaxed">
                                Pada halaman <strong>Verifikasi & Penetapan RAB</strong>, pilih nama pejabat pada dropdown <em>Pejabat Pembuat Komitmen (PPK) Penanggung Jawab Dokumen</em> sesuai satker/bidang pengaju. Nama dan NIP PPK tersebut otomatis terpasang di seluruh dokumen SPP, Kuitansi, Nominatif, Rincian, dan DPR.
                            </p>
                        </div>
                    </div>

                    <div class="flex gap-4">
                        <span class="w-7 h-7 rounded-full bg-emerald-100 text-emerald-700 font-extrabold flex items-center justify-center shrink-0">3</span>
                        <div class="space-y-1">
                            <strong class="text-slate-900 text-sm block">Menyesuaikan Nominal RAB Setelah Perjadin Selesai</strong>
                            <p class="text-slate-600 leading-relaxed">
                                Setelah pegawai kembali dan menyerahkan bukti riil, buka kembali ajuan pada tab <em>Sudah Disetujui / Selesai</em> &rarr; klik <strong>Sesuaikan RAB / SPP</strong>. Ubah nominal Transportasi, Penginapan per malam, Uang Harian, atau Biaya Lainnya, lalu klik <strong>Simpan Penyesuaian RAB</strong>. Sistem otomatis menghitung ulang seluruh lampiran.
                            </p>
                        </div>
                    </div>

                    <div class="flex gap-4">
                        <span class="w-7 h-7 rounded-full bg-emerald-100 text-emerald-700 font-extrabold flex items-center justify-center shrink-0">4</span>
                        <div class="space-y-1">
                            <strong class="text-slate-900 text-sm block">Mencetak Dokumen SPP & Berkas SPJ Perorangan</strong>
                            <p class="text-slate-600 leading-relaxed">
                                Di panel kanan halaman detail ajuan, cetak <strong>Lampiran SPP (2 Halaman)</strong>, <strong>Check List Pengajuan SPM</strong>, serta berkas perorangan (<strong>RAB Riil, SPTJM, dan DPR</strong>) untuk setiap pelaksana tugas.
                            </p>
                        </div>
                    </div>

                    <div class="flex gap-4">
                        <span class="w-7 h-7 rounded-full bg-emerald-100 text-emerald-700 font-extrabold flex items-center justify-center shrink-0">5</span>
                        <div class="space-y-1">
                            <strong class="text-slate-900 text-sm block">Arsip Berkas Scan SPJ & Penutupan Status Selesai</strong>
                            <p class="text-slate-600 leading-relaxed">
                                Unggah hasil scan Visum berstempel, kuitansi riil/tiket, Rincian Biaya, SPTJM bermaterai, dan Laporan Kegiatan pada formulir <em>Kelengkapan Berkas SPJ Rampung</em>, centang <strong>Tandai Perjalanan Dinas Ini Telah Selesai</strong>, lalu klik <strong>Simpan Dokumen Pasca-Dinas</strong>.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- TAB 3: DAFTAR 9 DOKUMEN & TEMPLATE -->
            <div x-show="activeTab === 'dokumen'" class="space-y-4" style="display: none;">
                <div class="border-b border-slate-100 pb-3">
                    <h4 class="font-extrabold text-sm text-sky-950">Fungsi Masing-Masing Dokumen Resmi di SIM-PERJADIN</h4>
                    <p class="text-slate-500 mt-0.5">Seluruh dokumen di bawah ini dapat diakses melalui menu <strong>Template Dokumen</strong> maupun langsung dari halaman detail masing-masing perjalanan dinas.</p>
                </div>

                <div class="overflow-x-auto border border-slate-200 rounded-2xl">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-200 text-[11px] font-bold uppercase text-slate-600">
                                <th class="py-3 px-4">Nama Dokumen</th>
                                <th class="py-3 px-4">Tahap</th>
                                <th class="py-3 px-4">Kegunaan & Keterangan Cetak</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <tr>
                                <td class="py-2.5 px-4 font-bold text-slate-800">1. Nota Dinas Permohonan ST</td>
                                <td class="py-2.5 px-4"><span class="px-2 py-0.5 rounded bg-cyan-50 text-cyan-700 font-bold text-[10px]">Pra-Perjadin</span></td>
                                <td class="py-2.5 px-4 text-slate-600">Pengajuan penerbitan Surat Tugas dilengkapi pilihan dasar hukum per divisi/bidang.</td>
                            </tr>
                            <tr>
                                <td class="py-2.5 px-4 font-bold text-slate-800">2. Surat Tugas (ST) & SPD</td>
                                <td class="py-2.5 px-4"><span class="px-2 py-0.5 rounded bg-indigo-50 text-indigo-700 font-bold text-[10px]">Pra-Perjadin</span></td>
                                <td class="py-2.5 px-4 text-slate-600">ST gabungan 2 halaman (naskah + lampiran tim) serta SPD Lembar Depan & Visum Belakang per orang.</td>
                            </tr>
                            <tr>
                                <td class="py-2.5 px-4 font-bold text-slate-800">3. Rincian Biaya & RAB Riil</td>
                                <td class="py-2.5 px-4"><span class="px-2 py-0.5 rounded bg-emerald-50 text-emerald-700 font-bold text-[10px]">SPJ Rampung</span></td>
                                <td class="py-2.5 px-4 text-slate-600">Rincian perhitungan biaya riil per pelaksana yang ditandatangani Bendahara, Pelaksana, dan PPK.</td>
                            </tr>
                            <tr>
                                <td class="py-2.5 px-4 font-bold text-slate-800">4. Daftar Pengeluaran Riil (DPR)</td>
                                <td class="py-2.5 px-4"><span class="px-2 py-0.5 rounded bg-emerald-50 text-emerald-700 font-bold text-[10px]">SPJ Rampung</span></td>
                                <td class="py-2.5 px-4 text-slate-600">Pernyataan pengeluaran sah tanpa kuitansi pihak ketiga (uang harian, transportasi lokal, dll).</td>
                            </tr>
                            <tr>
                                <td class="py-2.5 px-4 font-bold text-slate-800">5. Kuitansi Pembayaran Lunas</td>
                                <td class="py-2.5 px-4"><span class="px-2 py-0.5 rounded bg-emerald-50 text-emerald-700 font-bold text-[10px]">SPJ Rampung</span></td>
                                <td class="py-2.5 px-4 text-slate-600">Tanda terima pembayaran lengkap dengan pembebanan MAK 524111 dan kalimat terbilang otomatis.</td>
                            </tr>
                            <tr>
                                <td class="py-2.5 px-4 font-bold text-slate-800">6. Daftar Nominatif (18 Kolom)</td>
                                <td class="py-2.5 px-4"><span class="px-2 py-0.5 rounded bg-amber-50 text-amber-700 font-bold text-[10px]">A4 Landscape</span></td>
                                <td class="py-2.5 px-4 text-slate-600">Rekapitulasi biaya seluruh anggota tim beserta input manual Nama Bank dan Nomor Rekening penerima.</td>
                            </tr>
                            <tr>
                                <td class="py-2.5 px-4 font-bold text-slate-800">7. Surat Permintaan Pembayaran (SPP)</td>
                                <td class="py-2.5 px-4"><span class="px-2 py-0.5 rounded bg-blue-50 text-blue-700 font-bold text-[10px]">2 Halaman A4</span></td>
                                <td class="py-2.5 px-4 text-slate-600">Format SPP LS-Banyak Penerima beserta Halaman 2 Lampiran Rekening, NPWP, dan Nilai Rupiah per orang.</td>
                            </tr>
                            <tr>
                                <td class="py-2.5 px-4 font-bold text-slate-800">8. SPTJM Bermaterai</td>
                                <td class="py-2.5 px-4"><span class="px-2 py-0.5 rounded bg-rose-50 text-rose-700 font-bold text-[10px]">SPJ Rampung</span></td>
                                <td class="py-2.5 px-4 text-slate-600">Surat Pernyataan Tanggung Jawab Mutlak keabsahan pengeluaran riil pelaksana perjalanan dinas.</td>
                            </tr>
                            <tr>
                                <td class="py-2.5 px-4 font-bold text-slate-800">9. Laporan Hasil & Check List SPM</td>
                                <td class="py-2.5 px-4"><span class="px-2 py-0.5 rounded bg-purple-50 text-purple-700 font-bold text-[10px]">Pelaporan</span></td>
                                <td class="py-2.5 px-4 text-slate-600">Editor naskah Laporan Bab A–E + lampiran foto kegiatan serta blanko kendali verifikasi berkas SPM.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>

    <!-- 4. FAQ / PERTANYAAN YANG SERING DIAJUKAN -->
    <div class="bg-white rounded-3xl border border-slate-200 p-6 shadow-xs space-y-3">
        <h4 class="font-extrabold text-xs uppercase tracking-wider text-slate-800 flex items-center gap-2 pb-2 border-b border-slate-100">
            <i class="fa-solid fa-circle-question text-amber-500"></i>
            <span>Pertanyaan yang Sering Diajukan (FAQ)</span>
        </h4>

        <div class="divide-y divide-slate-100 text-xs">
            <!-- FAQ 1 -->
            <div class="py-3">
                <button type="button" @click="openFaq = (openFaq === 1 ? 0 : 1)" class="w-full flex items-center justify-between text-left font-bold text-slate-800 hover:text-sky-700">
                    <span>Bagaimana cara mengganti nama Pejabat Pembuat Komitmen (PPK) jika satker/bidang memiliki PPK berbeda?</span>
                    <i class="fa-solid" :class="openFaq === 1 ? 'fa-chevron-up text-sky-600' : 'fa-chevron-down text-slate-400'"></i>
                </button>
                <p x-show="openFaq === 1" class="mt-2 text-slate-600 leading-relaxed">
                    Daftarkan terlebih dahulu akun PPK baru tersebut melalui menu <strong>Manajemen User &rarr; Tambah User Baru</strong> dengan memilih role <strong>PPK / Kepegawaian</strong>. Setelah itu, saat Bendahara membuka halaman verifikasi RAB, pilih nama PPK tersebut pada dropdown <em>Pejabat Pembuat Komitmen (PPK) Penanggung Jawab Dokumen</em> dan simpan.
                </p>
            </div>

            <!-- FAQ 2 -->
            <div class="py-3">
                <button type="button" @click="openFaq = (openFaq === 2 ? 0 : 2)" class="w-full flex items-center justify-between text-left font-bold text-slate-800 hover:text-sky-700">
                    <span>Apakah nominal RAB yang sudah disetujui di awal masih bisa diubah setelah perjalanan dinas selesai?</span>
                    <i class="fa-solid" :class="openFaq === 2 ? 'fa-chevron-up text-sky-600' : 'fa-chevron-down text-slate-400'"></i>
                </button>
                <p x-show="openFaq === 2" class="mt-2 text-slate-600 leading-relaxed" style="display: none;">
                    Bisa. Nominal awal bersifat <strong>RAB Sementara</strong>. Setelah kegiatan selesai, Bendahara cukup masuk ke menu <strong>Daftar Ajuan Perjadin &rarr; Tab Sudah Disetujui / Selesai &rarr; Sesuaikan RAB / SPP</strong>, ubah nominal sesuai bukti pengeluaran riil, lalu klik <strong>Simpan Penyesuaian RAB</strong>. Seluruh dokumen cetak otomatis terbarui.
                </p>
            </div>

            <!-- FAQ 3 -->
            <div class="py-3">
                <button type="button" @click="openFaq = (openFaq === 3 ? 0 : 3)" class="w-full flex items-center justify-between text-left font-bold text-slate-800 hover:text-sky-700">
                    <span>Mengapa tombol cetak Surat Tugas (ST) belum muncul pada pengajuan yang baru dibuat?</span>
                    <i class="fa-solid" :class="openFaq === 3 ? 'fa-chevron-up text-sky-600' : 'fa-chevron-down text-slate-400'"></i>
                </button>
                <p x-show="openFaq === 3" class="mt-2 text-slate-600 leading-relaxed" style="display: none;">
                    Saat pengajuan awal dikirim, nomor yang terbentuk adalah <strong>Nomor Nota Dinas (ND)</strong>. Akun <strong>PPK / Kepegawaian</strong> perlu membuka detail pengajuan di Dashboard dan mengklik <strong>Terbitkan Nomor ST</strong> terlebih dahulu agar Surat Tugas memiliki nomor resmi sebelum dicetak.
                </p>
            </div>
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\webperjalanandinas\resources\views/panduan/index.blade.php ENDPATH**/ ?>