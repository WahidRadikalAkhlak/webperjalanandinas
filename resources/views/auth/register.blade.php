<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi Pegawai - SIM-PERJADIN KEMENKUM Sulteng</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-slate-50 min-h-screen flex items-center justify-center p-4">

    <div class="max-w-xl w-full bg-white rounded-2xl border border-slate-200 shadow-sm p-8 space-y-6">

        <!-- Header Registrasi -->
        <div class="text-center space-y-1">
            <h2 class="text-xl font-bold text-slate-900 tracking-wide">SIM-PERJADIN</h2>
            <p class="text-xs text-slate-500">Pendaftaran Akun Pegawai Baru Pelaksana Perjalanan Dinas</p>
            <div class="pt-2">
                <span class="px-3 py-1 bg-sky-50 text-sky-700 text-[11px] font-bold rounded-full border border-sky-100">
                    <i class="fa-solid fa-id-badge mr-1"></i> Khusus Pegawai Pelaksana (Kanwil KEMENKUM Sulteng)
                </span>
            </div>
        </div>

        <!-- Notifikasi Error Validasi -->
        @if ($errors->any())
        <div class="p-3 bg-red-50 border border-red-200 rounded-xl text-xs text-red-700">
            <ul class="list-disc list-inside space-y-0.5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <form action="{{ route('register') }}" method="POST" class="space-y-4">
            @csrf

            <!-- NIP & Nama Lengkap -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">NIP (Nomor Induk Pegawai) *</label>
                    <input type="text" name="nip" value="{{ old('nip') }}" required placeholder="Contoh: 199509272017121001" class="w-full text-xs px-3.5 py-2.5 border border-slate-300 rounded-xl focus:ring-2 focus:ring-sky-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Nama Lengkap (Tanpa Gelar) *</label>
                    <input type="text" name="name" value="{{ old('name') }}" required placeholder="Contoh: Adi Sucipto Perdana" class="w-full text-xs px-3.5 py-2.5 border border-slate-300 rounded-xl focus:ring-2 focus:ring-sky-500 focus:outline-none">
                </div>
            </div>

            <!-- Gelar & Email -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Gelar Akademik</label>
                    <input type="text" name="gelar" value="{{ old('gelar') }}" placeholder="Contoh: S.H. / S.Sos. / S.Kom." class="w-full text-xs px-3.5 py-2.5 border border-slate-300 rounded-xl focus:ring-2 focus:ring-sky-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Alamat Email Kemenkum *</label>
                    <input type="email" name="email" value="{{ old('email') }}" required placeholder="nama@kemenkum.go.id" class="w-full text-xs px-3.5 py-2.5 border border-slate-300 rounded-xl focus:ring-2 focus:ring-sky-500 focus:outline-none">
                </div>
            </div>

            <!-- Jabatan, Golongan & Unit Kerja -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <div class="sm:col-span-1">
                    <label class="block text-xs font-bold text-slate-700 mb-1">Golongan / Ruang *</label>
                    <select name="golongan" required class="w-full text-xs px-3 py-2.5 border border-slate-300 rounded-xl focus:ring-2 focus:ring-sky-500 focus:outline-none bg-white">
                        <option value="II/a">II/a - Pengatur Muda</option>
                        <option value="II/b">II/b - Pengatur Muda Tk.I</option>
                        <option value="II/c">II/c - Pengatur</option>
                        <option value="II/d">II/d - Pengatur Tk.I</option>
                        <option value="III/a" selected>III/a - Penata Muda</option>
                        <option value="III/b">III/b - Penata Muda Tk.I</option>
                        <option value="III/c">III/c - Penata</option>
                        <option value="III/d">III/d - Penata Tk.I</option>
                        <option value="IV/a">IV/a - Pembina</option>
                        <option value="IV/b">IV/b - Pembina Tk.I</option>
                    </select>
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-xs font-bold text-slate-700 mb-1">Jabatan *</label>
                    <input type="text" name="jabatan" value="{{ old('jabatan') }}" required placeholder="Contoh: Pengelola Layanan Operasional" class="w-full text-xs px-3.5 py-2.5 border border-slate-300 rounded-xl focus:ring-2 focus:ring-sky-500 focus:outline-none">
                </div>
            </div>

            <!-- Unit Kerja / Divisi Khusus Kanwil Kemenkumham Sulteng -->
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Unit Kerja / Divisi *</label>
                <select name="unit_kerja" required class="w-full text-xs px-3.5 py-2.5 border border-slate-300 rounded-xl focus:ring-2 focus:ring-sky-500 focus:outline-none bg-white">
                    <option value="" disabled selected>-- Pilih Unit Kerja Kanwil --</option>
                    <option value="Divisi Pelayanan Hukum" {{ old('unit_kerja') == 'Divisi Pelayanan Hukum' ? 'selected' : '' }}>Divisi Pelayanan Hukum</option>
                    <option value="Divisi Peraturan Perundang-undangan dan Pembinaan Hukum" {{ old('unit_kerja') == 'Divisi Peraturan Perundang-undangan dan Pembinaan Hukum' ? 'selected' : '' }}>Divisi Peraturan Perundang-undangan dan Pembinaan Hukum (Divisi P3H)</option>
                    <option value="Bagian Umum Kanwil Sulteng" {{ old('unit_kerja') == 'Bagian Umum Kanwil Sulteng' ? 'selected' : '' }}>Bagian Umum Kanwil Sulteng</option>
                    <option value="Bagian Keuangan & BMN" {{ old('unit_kerja') == 'Bagian Keuangan & BMN' ? 'selected' : '' }}>Bagian Keuangan & BMN</option>
                    <option value="Divisi Administrasi" {{ old('unit_kerja') == 'Divisi Administrasi' ? 'selected' : '' }}>Divisi Administrasi</option>
                </select>
            </div>

            <!-- Kata Sandi & Konfirmasi -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-1">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Kata Sandi *</label>
                    <input type="password" name="password" required placeholder="Minimal 6 karakter" class="w-full text-xs px-3.5 py-2.5 border border-slate-300 rounded-xl focus:ring-2 focus:ring-sky-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Ulangi Kata Sandi *</label>
                    <input type="password" name="password_confirmation" required placeholder="Ketik ulang kata sandi" class="w-full text-xs px-3.5 py-2.5 border border-slate-300 rounded-xl focus:ring-2 focus:ring-sky-500 focus:outline-none">
                </div>
            </div>

            <!-- Tombol Submit -->
            <div class="pt-3">
                <button type="submit" class="w-full py-2.5 bg-sky-600 hover:bg-sky-700 text-white font-bold rounded-xl text-xs shadow-xs transition flex items-center justify-center gap-2">
                    <i class="fa-solid fa-user-plus"></i>
                    <span>Daftarkan Akun Pegawai</span>
                </button>
            </div>

            <!-- Link Kembali ke Login -->
            <div class="text-center pt-2">
                <p class="text-xs text-slate-500">
                    Sudah punya akun?
                    <a href="{{ route('login') }}" class="font-bold text-sky-600 hover:text-sky-700 underline">Masuk di sini</a>
                </p>
            </div>
        </form>

    </div>

</body>
</html>
