<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIM-PERJADIN | Kanwil Kementerian Hukum Sulawesi Tengah</title>

    <!-- Favicon Logo Resmi -->
    <link rel="icon" type="image/png" href="<?php echo e(asset('images/logoperjadin.png')); ?>">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased selection:bg-sky-500 selection:text-white">

    <!-- 1. NAVBAR NAVIGASI ATAS -->
    <nav class="sticky top-0 z-50 bg-slate-900/95 backdrop-blur-md border-b border-slate-800 text-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <!-- Identitas & Logo -->
                <div class="flex items-center gap-3.5">
                    <div class="w-11 h-11 rounded-xl bg-white/10 p-1.5 flex items-center justify-center border border-white/15 shadow-inner">
                        <img src="<?php echo e(asset('images/logoperjadin.png')); ?>" alt="Logo SIM-PERJADIN" class="w-full h-full object-contain">
                    </div>
                    <div>
                        <span class="font-black text-base tracking-wider block leading-none text-white">SIM-PERJADIN</span>
                        <span class="text-[10px] font-bold text-amber-400 tracking-wide uppercase mt-1 block">
                            Kanwil Kementerian Hukum Sulawesi Tengah
                        </span>
                    </div>
                </div>

                <!-- Menu Tautan -->
                <div class="hidden md:flex items-center gap-8 text-xs font-semibold text-slate-300">
                    <a href="#tentang" class="hover:text-amber-400 transition">Tentang Sistem</a>
                    <a href="#fitur" class="hover:text-amber-400 transition">Fitur Utama</a>
                    <a href="#alur" class="hover:text-amber-400 transition">Alur Penatausahaan</a>
                </div>

                <!-- Tombol Masuk / Login -->
                <div class="flex items-center gap-3">
                    <?php if(auth()->guard()->check()): ?>
                        <a href="<?php echo e(route('dashboard')); ?>" class="px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold rounded-xl shadow-md transition flex items-center gap-2">
                            <i class="fa-solid fa-gauge-high"></i>
                            <span>Buka Dashboard</span>
                        </a>
                    <?php else: ?>
                        <a href="<?php echo e(route('login')); ?>" class="px-5 py-2.5 bg-gradient-to-r from-sky-500 to-blue-600 hover:from-sky-600 hover:to-blue-700 text-white text-xs font-bold rounded-xl shadow-lg shadow-sky-600/25 transition flex items-center gap-2">
                            <i class="fa-solid fa-right-to-bracket"></i>
                            <span>Masuk ke Sistem</span>
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <!-- 2. HERO SECTION (FOTO GEDUNG KANWIL & PENJELASAN UTAMA) -->
    <section id="tentang" class="relative overflow-hidden bg-gradient-to-br from-slate-950 via-slate-900 to-indigo-950 text-white py-16 lg:py-24">
        <!-- Dekorasi Cahaya Latar -->
        <div class="absolute top-0 left-1/4 w-96 h-96 bg-sky-500/10 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute bottom-0 right-1/4 w-96 h-96 bg-amber-500/10 rounded-full blur-3xl pointer-events-none"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">

                <!-- Kolom Kiri: Penjelasan Aplikasi -->
                <div class="lg:col-span-6 space-y-6">
                    <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/10 border border-white/15 text-xs font-bold text-amber-300 backdrop-blur-xs">
                        <i class="fa-solid fa-building-columns"></i>
                        <span>Kantor Wilayah Kementerian Hukum Sulawesi Tengah</span>
                    </div>

                    <h1 class="text-3xl sm:text-4xl lg:text-5xl font-black tracking-tight leading-[1.15]">
                        Digitalisasi Tata Kelola & <span class="text-transparent bg-clip-text bg-gradient-to-r from-sky-400 to-amber-300">Pertanggungjawaban Perjalanan Dinas</span>
                    </h1>

                    <p class="text-sm sm:text-base text-slate-300 leading-relaxed">
                        <strong>SIM-PERJADIN</strong> adalah platform terpadu yang dirancang khusus untuk memodernisasi proses pengajuan penugasan, perhitungan RAB riil, penerbitan dokumen administrasi (ST, SPD, Kuitansi, Nominatif, SPTJM), hingga pelaporan dokumentasi kegiatan di lingkungan Kanwil Kemenkum Sulawesi Tengah.
                    </p>

                    <div class="pt-2 flex flex-wrap items-center gap-4">
                        <a href="<?php echo e(route('login')); ?>" class="px-7 py-3.5 bg-gradient-to-r from-amber-500 to-amber-600 hover:from-amber-600 hover:to-amber-700 text-slate-950 font-extrabold text-xs sm:text-sm rounded-2xl shadow-xl shadow-amber-500/20 transition flex items-center gap-2.5">
                            <i class="fa-solid fa-lock-open"></i>
                            <span>Akses Portal Pegawai (PPK & Bendahara)</span>
                        </a>
                        <a href="#alur" class="px-6 py-3.5 bg-white/10 hover:bg-white/15 border border-white/20 text-white font-bold text-xs sm:text-sm rounded-2xl transition">
                            Pelajari Alur Kerja
                        </a>
                    </div>

                    <!-- Highlight Keunggulan Singkat -->
                    <div class="pt-4 grid grid-cols-3 gap-4 border-t border-slate-800">
                        <div>
                            <span class="text-xl sm:text-2xl font-black text-sky-400 block">100%</span>
                            <span class="text-[11px] text-slate-400 font-medium">Format Naskah Baku Kanwil</span>
                        </div>
                        <div>
                            <span class="text-xl sm:text-2xl font-black text-amber-400 block">18 Kolom</span>
                            <span class="text-[11px] text-slate-400 font-medium">Matriks Daftar Nominatif</span>
                        </div>
                        <div>
                            <span class="text-xl sm:text-2xl font-black text-emerald-400 block">Real-Time</span>
                            <span class="text-[11px] text-slate-400 font-medium">Pemantauan Berkas SPJ</span>
                        </div>
                    </div>
                </div>

                <!-- Kolom Kanan: Bingkai Foto Gedung Kantor Kanwil Kemenkum Sulteng -->
                <div class="lg:col-span-6">
                    <div class="relative rounded-3xl p-2.5 bg-gradient-to-tr from-amber-500/40 via-sky-500/30 to-white/20 shadow-2xl">
                        <div class="relative rounded-2xl overflow-hidden bg-slate-800 aspect-[16/10]">
                            <img src="<?php echo e(asset('images/kantor-kemenkum.jpg')); ?>"
                                 alt="Gedung Kantor Wilayah Kementerian Hukum Sulawesi Tengah"
                                 class="w-full h-full object-cover transform hover:scale-105 transition duration-700">

                            <!-- Overlay Keterangan Gedung -->
                            <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-slate-950/90 via-slate-950/50 to-transparent p-5">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-xl bg-amber-500 text-slate-950 flex items-center justify-center font-bold text-sm shrink-0">
                                        <i class="fa-solid fa-location-dot"></i>
                                    </div>
                                    <div>
                                        <p class="text-xs font-bold text-white">Kantor Wilayah Kementerian Hukum Sulawesi Tengah</p>
                                        <p class="text-[11px] text-slate-300">Jl. Dewi Sartika No. 23, Kota Palu, Sulawesi Tengah</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- 3. SEKSI FITUR UTAMA APLIKASI -->
    <section id="fitur" class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
            <div class="text-center max-w-2xl mx-auto space-y-3">
                <span class="text-xs font-extrabold text-sky-600 uppercase tracking-widest">Keunggulan Sistem</span>
                <h2 class="text-2xl sm:text-3xl font-black text-slate-900">Mendukung Akuntabilitas & Ketertiban Administrasi</h2>
                <p class="text-xs sm:text-sm text-slate-500 leading-relaxed">
                    Seluruh proses penatausahaan disusun menyesuaikan standar pelaporan keuangan negara dan tata naskah dinas Kementerian Hukum.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-7">
                <!-- Fitur 1 -->
                <div class="p-7 rounded-3xl bg-slate-50 border border-slate-200/80 hover:border-sky-300 hover:shadow-lg transition space-y-4">
                    <div class="w-12 h-12 rounded-2xl bg-sky-100 text-sky-600 flex items-center justify-center text-xl">
                        <i class="fa-solid fa-user-shield"></i>
                    </div>
                    <h3 class="text-base font-extrabold text-slate-900">Pemisahan Peran PPK & Bendahara</h3>
                    <p class="text-xs text-slate-600 leading-relaxed">
                        Kepegawaian (PPK) fokus pada pengajuan penugasan, nota dinas, dan pemantauan jadwal, sementara Bendahara Pengeluaran mengelola rincian biaya (RAB) dan verifikasi SPJ.
                    </p>
                </div>

                <!-- Fitur 2 -->
                <div class="p-7 rounded-3xl bg-slate-50 border border-slate-200/80 hover:border-amber-300 hover:shadow-lg transition space-y-4">
                    <div class="w-12 h-12 rounded-2xl bg-amber-100 text-amber-600 flex items-center justify-center text-xl">
                        <i class="fa-solid fa-print"></i>
                    </div>
                    <h3 class="text-base font-extrabold text-slate-900">Otomatisasi 9 Dokumen Resmi</h3>
                    <p class="text-xs text-slate-600 leading-relaxed">
                        Cetak langsung Surat Tugas, SPD Depan/Visum, Rincian Rampung, DPR, Kuitansi MAK, Daftar Nominatif 18 Kolom, SPTJM, Check List SPM, hingga Laporan Bab A–E.
                    </p>
                </div>

                <!-- Fitur 3 -->
                <div class="p-7 rounded-3xl bg-slate-50 border border-slate-200/80 hover:border-emerald-300 hover:shadow-lg transition space-y-4">
                    <div class="w-12 h-12 rounded-2xl bg-emerald-100 text-emerald-600 flex items-center justify-center text-xl">
                        <i class="fa-solid fa-camera-retro"></i>
                    </div>
                    <h3 class="text-base font-extrabold text-slate-900">Editor Laporan & Dokumentasi Foto</h3>
                    <p class="text-xs text-slate-600 leading-relaxed">
                        Personil dapat menyunting narasi laporan kegiatan secara mandiri dengan tata letak paragraf baku dan melampirkan dokumentasi foto lapangan beresolusi besar.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- 4. SEKSI ALUR KERJA SINGKAT -->
    <section id="alur" class="py-16 bg-slate-100 border-t border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
            <div class="text-center max-w-2xl mx-auto space-y-2">
                <span class="text-xs font-extrabold text-indigo-600 uppercase tracking-widest">Alur Penatausahaan</span>
                <h2 class="text-2xl font-black text-slate-900">4 Langkah Mudah Pengelolaan Perjadin</h2>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-xs space-y-2">
                    <span class="w-8 h-8 rounded-full bg-indigo-600 text-white font-black text-xs flex items-center justify-center">1</span>
                    <h4 class="font-bold text-sm text-slate-900 pt-1">Pengajuan & Nota Dinas</h4>
                    <p class="text-xs text-slate-500 leading-relaxed">PPK menginput tujuan, jadwal, daftar personil tim, dan melampirkan Nota Dinas permohonan.</p>
                </div>

                <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-xs space-y-2">
                    <span class="w-8 h-8 rounded-full bg-amber-500 text-slate-950 font-black text-xs flex items-center justify-center">2</span>
                    <h4 class="font-bold text-sm text-slate-900 pt-1">Verifikasi & Penetapan RAB</h4>
                    <p class="text-xs text-slate-500 leading-relaxed">Bendahara memverifikasi ajuan dan menetapkan komponen biaya transport, penginapan, serta uang harian.</p>
                </div>

                <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-xs space-y-2">
                    <span class="w-8 h-8 rounded-full bg-sky-600 text-white font-black text-xs flex items-center justify-center">3</span>
                    <h4 class="font-bold text-sm text-slate-900 pt-1">Pelaksanaan & Visum</h4>
                    <p class="text-xs text-slate-500 leading-relaxed">Tim mencetak ST dan SPD Visum untuk ditandatangani serta distempel oleh instansi daerah tujuan.</p>
                </div>

                <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-xs space-y-2">
                    <span class="w-8 h-8 rounded-full bg-emerald-600 text-white font-black text-xs flex items-center justify-center">4</span>
                    <h4 class="font-bold text-sm text-slate-900 pt-1">Pertanggungjawaban (SPJ)</h4>
                    <p class="text-xs text-slate-500 leading-relaxed">Unggah bukti riil dan cetak Kuitansi, Nominatif, SPTJM, serta Laporan Kegiatan lengkap dengan foto.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- 5. FOOTER RESMI INSTANSI -->
    <footer class="bg-slate-950 text-slate-400 py-10 border-t border-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row justify-between items-center gap-4 text-xs">
            <div class="flex items-center gap-3">
                <img src="<?php echo e(asset('images/logoperjadin.png')); ?>" alt="Logo" class="w-8 h-8 object-contain">
                <div>
                    <strong class="text-white block">SIM-PERJADIN &bull; Kanwil Kementerian Hukum Sulawesi Tengah</strong>
                    <span class="text-[11px] text-slate-500">Jalan Dewi Sartika Nomor 23 Palu 94114 &bull; Sulawesi Tengah</span>
                </div>
            </div>
            <div class="text-[11px] text-slate-500">
                &copy; <?php echo e(date('Y')); ?> Kantor Wilayah Kementerian Hukum Sulawesi Tengah. Hak Cipta Dilindungi.
            </div>
        </div>
    </footer>

</body>
</html>
<?php /**PATH D:\PROJECT\Website\Laravel\Laravel 12\webperjalanandinas\resources\views/welcome.blade.php ENDPATH**/ ?>