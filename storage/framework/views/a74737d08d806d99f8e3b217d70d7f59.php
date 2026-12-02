<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SIM-PERJADIN Kemenkum Sulteng</title>

    <!-- Favicon Logo Resmi -->
    <link rel="icon" type="image/png" href="<?php echo e(asset('images/logoperjadin.png')); ?>">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-slate-100 text-slate-800 antialiased min-h-screen flex items-center justify-center p-4">

    <div class="w-full max-w-md bg-white rounded-3xl shadow-xl border border-slate-200/80 p-8 space-y-6">

        <!-- Header & Logo -->
        <div class="text-center space-y-2">
            <img src="<?php echo e(asset('images/logoperjadin.png')); ?>" alt="Logo SIM-PERJADIN" class="w-16 h-16 mx-auto object-contain drop-shadow-sm">
            <h1 class="text-2xl font-extrabold tracking-tight text-slate-900">SIM-PERJADIN</h1>
            <p class="text-xs text-slate-500">
                Sistem Informasi Pertanggungjawaban Perjalanan Dinas<br>
                <span class="font-semibold text-slate-600">Kantor Wilayah Kementerian Hukum Sulawesi Tengah</span>
            </p>
            <div class="pt-1">
                <span class="inline-flex items-center gap-1.5 px-3.5 py-1 rounded-full bg-sky-50 border border-sky-200 text-sky-700 text-[11px] font-bold">
                    <i class="fa-solid fa-lock"></i>
                    <span>Khusus PPK & Bendahara Pengeluaran</span>
                </span>
            </div>
        </div>

        <!-- Notifikasi Status (Berhasil Logout / Error Login) -->
        <?php if(session('status') || session('success')): ?>
        <div class="p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-medium flex items-center gap-2">
            <i class="fa-solid fa-circle-check text-emerald-600 shrink-0"></i>
            <span><?php echo e(session('status') ?? session('success')); ?></span>
        </div>
        <?php endif; ?>

        <?php if($errors->any()): ?>
        <div class="p-3.5 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-medium flex items-center gap-2">
            <i class="fa-solid fa-circle-exclamation text-rose-600 shrink-0"></i>
            <span><?php echo e($errors->first()); ?></span>
        </div>
        <?php endif; ?>

        <!-- Form Login -->
        <form method="POST" action="<?php echo e(route('login')); ?>" class="space-y-4">
            <?php echo csrf_field(); ?>

            <!-- Input NIP -->
            <div>
                <label for="nip" class="block text-xs font-bold text-slate-700 mb-1.5">NIP (Nomor Induk Pegawai)</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400 text-xs">
                        <i class="fa-solid fa-id-card"></i>
                    </span>
                    <input id="nip" type="text" name="nip" value="<?php echo e(old('nip')); ?>" required autofocus
                           placeholder="Masukkan NIP Anda"
                           class="w-full pl-10 pr-4 py-2.5 text-xs border border-slate-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-sky-500 focus:border-sky-500 transition">
                </div>
            </div>

            <!-- Input Password -->
            <div>
                <label for="password" class="block text-xs font-bold text-slate-700 mb-1.5">Kata Sandi</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400 text-xs">
                        <i class="fa-solid fa-key"></i>
                    </span>
                    <input id="password" type="password" name="password" required
                           placeholder="Masukkan kata sandi"
                           class="w-full pl-10 pr-4 py-2.5 text-xs border border-slate-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-sky-500 focus:border-sky-500 transition">
                </div>
            </div>

            <!-- Tombol Submit -->
            <div class="pt-1 space-y-2.5">
                <button type="submit" class="w-full py-3 bg-sky-600 hover:bg-sky-700 text-white font-bold text-xs rounded-xl shadow-md shadow-sky-600/20 transition flex items-center justify-center gap-2">
                    <i class="fa-solid fa-arrow-right-to-bracket"></i>
                    <span>Masuk ke Sistem</span>
                </button>

                <!-- Tombol Kembali ke Halaman Utama -->
                <a href="<?php echo e(url('/')); ?>" class="w-full py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs rounded-xl transition flex items-center justify-center gap-2 border border-slate-200">
                    <i class="fa-solid fa-arrow-left text-[11px]"></i>
                    <span>Kembali ke Halaman Utama</span>
                </a>
            </div>
        </form>

        <!-- Footer Keterangan -->
        <div class="pt-4 border-t border-slate-100 text-center">
            <p class="text-[11px] text-slate-400 leading-relaxed">
                Akses terbatas hanya untuk Pejabat Pembuat Komitmen dan Bendahara Pengeluaran.
            </p>
        </div>

    </div>

</body>
</html>
<?php /**PATH D:\PROJECT\Website\Laravel\Laravel 12\webperjalanandinas\resources\views/auth/login.blade.php ENDPATH**/ ?>