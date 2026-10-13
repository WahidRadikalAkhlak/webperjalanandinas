<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem Perjalanan Dinas</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 flex items-center justify-center min-h-screen p-4">
    <div class="w-full max-w-md bg-white rounded-2xl shadow-lg border border-slate-200 p-8">
        <div class="text-center mb-6">
            <h1 class="text-2xl font-bold text-slate-800">SIM-PERJADIN</h1>
            <p class="text-sm text-slate-500 mt-1">Sistem Informasi Perjalanan Dinas</p>
        </div>

        @if($errors->any())
            <div class="mb-4 p-3 bg-red-50 border border-red-200 text-red-700 text-sm rounded-lg">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}" class="space-y-4">
            @csrf
            <div>
                <label for="nip" class="block text-sm font-medium text-slate-700 mb-1">NIP</label>
                <input
                    type="text"
                    id="nip"
                    name="nip"
                    value="{{ old('nip') }}"
                    required
                    placeholder="Masukkan NIP"
                    class="w-full px-4 py-2 border border-slate-300 rounded-lg text-sm focus:ring-2 focus:ring-sky-500 focus:outline-none"
                >
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-slate-700 mb-1">Kata Sandi</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    required
                    placeholder="••••••••"
                    class="w-full px-4 py-2 border border-slate-300 rounded-lg text-sm focus:ring-2 focus:ring-sky-500 focus:outline-none"
                >
            </div>

            <button
                type="submit"
                class="w-full py-2.5 bg-sky-600 hover:bg-sky-700 text-white font-medium text-sm rounded-lg transition duration-150 shadow"
            >
                Masuk ke Sistem
            </button>
            <div class="text-center pt-3 border-t border-slate-100 text-xs text-slate-500">
            Belum punya akun?
            <a href="{{ route('register') }}" class="font-bold text-sky-600 hover:text-sky-700 underline">
                Daftar Akun Pegawai
            </a>
        </div>
        </form>
    </div>
</body>
</html>
