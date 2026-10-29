<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SIM-PERJADIN Kementerian Hukum Sulteng</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-slate-100 min-h-screen flex items-center justify-center p-4">

    <div class="max-w-md w-full bg-white rounded-2xl border border-slate-200 shadow-sm p-8 space-y-6">

        <!-- Logo & Header Instansi -->
        <div class="text-center space-y-1">
            <h2 class="text-2xl font-bold text-slate-900 tracking-wide">SIM-PERJADIN</h2>
            <p class="text-xs text-slate-500 font-medium">Sistem Informasi Pertanggungjawaban Perjalanan Dinas</p>
            <p class="text-[11px] text-slate-400">Kantor Wilayah Kementerian Hukum Sulawesi Tengah</p>

            <div class="pt-2">
                <span class="inline-block px-3 py-1 bg-sky-50 text-sky-700 text-[11px] font-bold rounded-full border border-sky-100">
                    <i class="fa-solid fa-lock mr-1"></i> Khusus PPK & Bendahara Pengeluaran
                </span>
            </div>
        </div>

        <!-- Notifikasi Error Login -->
        <?php if($errors->any()): ?>
        <div class="p-3.5 bg-rose-50 border border-rose-200 rounded-xl text-xs text-rose-700">
            <div class="flex items-center gap-2 font-bold mb-1">
                <i class="fa-solid fa-circle-exclamation"></i>
                <span>Gagal Masuk:</span>
            </div>
            <ul class="list-disc list-inside space-y-0.5">
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($error); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
        <?php endif; ?>

        <?php if(session('success')): ?>
        <div class="p-3 bg-emerald-50 border border-emerald-200 rounded-xl text-xs text-emerald-700 flex items-center gap-2">
            <i class="fa-solid fa-circle-check"></i>
            <span><?php echo e(session('success')); ?></span>
        </div>
        <?php endif; ?>

        <form action="<?php echo e(route('login')); ?>" method="POST" class="space-y-4">
            <?php echo csrf_field(); ?>

            <!-- NIP -->
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">NIP (Nomor Induk Pegawai)</label>
                <div class="relative">
                    <input type="text" name="nip" value="<?php echo e(old('nip')); ?>" required autofocus placeholder="Masukkan NIP Anda" class="w-full text-xs px-3.5 py-2.5 pl-9 border border-slate-300 rounded-xl focus:ring-2 focus:ring-sky-500 focus:outline-none">
                    <i class="fa-solid fa-id-card absolute left-3 top-3 text-slate-400 text-xs"></i>
                </div>
            </div>

            <!-- Kata Sandi -->
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Kata Sandi</label>
                <div class="relative">
                    <input type="password" name="password" required placeholder="Masukkan kata sandi" class="w-full text-xs px-3.5 py-2.5 pl-9 border border-slate-300 rounded-xl focus:ring-2 focus:ring-sky-500 focus:outline-none">
                    <i class="fa-solid fa-key absolute left-3 top-3 text-slate-400 text-xs"></i>
                </div>
            </div>

            <!-- Tombol Masuk -->
            <div class="pt-2">
                <button type="submit" class="w-full py-2.5 bg-sky-600 hover:bg-sky-700 text-white font-bold rounded-xl text-xs shadow-xs transition flex items-center justify-center gap-2">
                    <i class="fa-solid fa-right-to-bracket"></i>
                    <span>Masuk ke Sistem</span>
                </button>
            </div>
        </form>

        <!-- Keterangan Akses Tertutup -->
        <div class="text-center pt-2 border-t border-slate-100">
            <p class="text-[11px] text-slate-400">
                Akses terbatas hanya untuk Pejabat Pembuat Komitmen dan Bendahara Pengeluaran.
            </p>
        </div>

    </div>

</body>
</html>
<?php /**PATH D:\webperjalanandinas\resources\views/auth/login.blade.php ENDPATH**/ ?>