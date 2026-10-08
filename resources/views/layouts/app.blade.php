<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SIM-PERJADIN') - Kanwil KEMENKUM Sulteng</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-slate-100 text-slate-800 antialiased flex h-screen overflow-hidden">

    <!-- SIDEBAR -->
    <aside class="w-64 bg-slate-900 text-slate-300 flex flex-col flex-shrink-0 border-r border-slate-800">
        <!-- Logo Branding -->
        <div class="h-16 flex items-center px-6 gap-3 border-b border-slate-800/80 bg-slate-950">
            <div class="w-9 h-9 rounded-lg bg-sky-600 flex items-center justify-center text-white font-bold text-lg shadow-md shadow-sky-600/30">
                <i class="fa-solid fa-plane-departure text-sm"></i>
            </div>
            <div>
                <span class="font-bold text-white tracking-wide text-sm block">SIM-PERJADIN</span>
                <span class="text-[10px] text-slate-400 block tracking-wider uppercase font-semibold">KEMENKUM Sulteng</span>
            </div>
        </div>

        <!-- Profil Singkat Sidebar -->
        <div class="p-4 border-b border-slate-800/60 bg-slate-900/60 flex items-center gap-3">
            <div class="w-9 h-9 rounded-full bg-slate-800 border border-slate-700 flex items-center justify-center font-bold text-sky-400 text-sm">
                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
            </div>
            <div class="overflow-hidden">
                <div class="text-xs font-semibold text-white truncate">{{ Auth::user()->name }}</div>
                <div class="text-[10px] text-slate-400 truncate">{{ Auth::user()->jabatan ?? 'Pegawai' }}</div>
            </div>
        </div>

        <!-- Menu Navigasi -->
        <nav class="flex-1 overflow-y-auto p-4 space-y-1.5 text-xs font-medium">
            <div class="text-[10px] uppercase font-bold text-slate-500 px-3 py-1 tracking-wider">Utama</div>

            <!-- 1. Dashboard -->
            <a href="{{ route('dashboard') }}"
               class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('dashboard') ? 'bg-sky-600 text-white font-semibold shadow-sm' : 'hover:bg-slate-800/80 text-slate-300' }}">
                <i class="fa-solid fa-house w-4 text-center"></i>
                <span>Dashboard</span>
            </a>

            <div class="text-[10px] uppercase font-bold text-slate-500 px-3 pt-3 pb-1 tracking-wider">Perjalanan Dinas</div>

            <!-- 2. Ajukan Perjadin -->
            <a href="{{ route('trips.create') }}"
               class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('trips.create') ? 'bg-sky-600 text-white font-semibold shadow-sm' : 'hover:bg-slate-800/80 text-slate-300' }}">
                <i class="fa-solid fa-paper-plane w-4 text-center"></i>
                <span>Ajukan Perjadin</span>
            </a>

            @if(in_array(Auth::user()->role, ['atasan', 'admin', 'pimpinan']))
            <!-- 3. Persetujuan Khusus Atasan -->
            <div class="text-[10px] uppercase font-bold text-slate-500 px-3 pt-3 pb-1 tracking-wider">Pimpinan / Atasan</div>

            <a href="{{ route('approvals.index') }}"
               class="flex items-center justify-between px-3 py-2.5 rounded-xl transition {{ request()->routeIs('approvals.*') ? 'bg-sky-600 text-white font-semibold shadow-sm' : 'hover:bg-slate-800/80 text-slate-300' }}">
                <div class="flex items-center gap-3">
                    <i class="fa-solid fa-signature w-4 text-center"></i>
                    <span>Persetujuan & TTE</span>
                </div>
            </a>
            @endif

            <div class="text-[10px] uppercase font-bold text-slate-500 px-3 pt-3 pb-1 tracking-wider">Dokumentasi & Berkas</div>

            <!-- 4. Template Dokumen -->
            <a href="{{ route('templates.index') }}"
               class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('templates.*') ? 'bg-sky-600 text-white font-semibold shadow-sm' : 'hover:bg-slate-800/80 text-slate-300' }}">
                <i class="fa-solid fa-folder-open w-4 text-center"></i>
                <span>Template Dokumen</span>
            </a>
        </nav>

        <!-- Tombol Keluar di Bawah Sidebar -->
        <div class="p-4 border-t border-slate-800 bg-slate-950">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full flex items-center justify-center gap-2 px-3 py-2 rounded-xl text-xs font-semibold bg-red-950/60 hover:bg-red-900/80 text-red-300 border border-red-800/50 transition">
                    <i class="fa-solid fa-arrow-right-from-bracket"></i>
                    <span>Keluar Akun</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- CONTENT WRAPPER -->
    <div class="flex-1 flex flex-col h-screen overflow-hidden">
        <!-- Topbar Header -->
        <header class="h-16 bg-white border-b border-slate-200 px-8 flex justify-between items-center flex-shrink-0 z-10 shadow-xs">
            <div>
                <h2 class="text-base font-bold text-slate-900 leading-tight">@yield('page_title', 'Dashboard')</h2>
                <p class="text-xs text-slate-500">@yield('page_subtitle', 'Sistem Administrasi Perjalanan Dinas Terpadu')</p>
            </div>
            <div class="flex items-center gap-3">
                <span class="text-xs px-2.5 py-1 rounded-full font-bold uppercase tracking-wider {{ Auth::user()->role === 'atasan' ? 'bg-amber-100 text-amber-800' : 'bg-sky-100 text-sky-800' }}">
                    {{ Auth::user()->role }}
                </span>
                <span class="text-xs text-slate-400 font-medium hidden sm:inline">&bull; Kanwil Sulawesi Tengah</span>
            </div>
        </header>

        <!-- Isi Konten Halaman (Scrollable) -->
        <main class="flex-1 overflow-y-auto p-8 bg-slate-50">
            @if(session('success'))
            <div class="mb-6 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-medium flex items-center gap-2 shadow-xs">
                <i class="fa-solid fa-circle-check text-emerald-600 text-sm"></i>
                <span>{{ session('success') }}</span>
            </div>
            @endif

            @if(session('error'))
            <div class="mb-6 p-4 rounded-xl bg-red-50 border border-red-200 text-red-800 text-xs font-medium flex items-center gap-2 shadow-xs">
                <i class="fa-solid fa-circle-exclamation text-red-600 text-sm"></i>
                <span>{{ session('error') }}</span>
            </div>
            @endif

            @yield('content')
        </main>
    </div>

</body>
</html>
