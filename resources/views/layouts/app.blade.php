<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SIM-PERJADIN') - Kanwil Kementerian Hukum Sulteng</title>

    <!-- Favicon Logo Resmi -->
    <link rel="icon" type="image/png" href="{{ asset('images/logoperjadin.png') }}">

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
<body class="bg-slate-100 text-slate-800 antialiased flex h-screen overflow-hidden">

    <!-- SIDEBAR UTAMA -->
    <aside class="w-64 bg-slate-900 text-slate-300 flex flex-col flex-shrink-0 border-r border-slate-800 select-none">

        <!-- Header Branding & Logo Resmi -->
        <div class="flex items-center gap-3 px-4 py-4 border-b border-slate-800/80 bg-slate-950/40">
            <div class="w-11 h-11 rounded-xl bg-white/10 p-1 flex items-center justify-center border border-white/10 shadow-sm shrink-0">
                <img src="{{ asset('images/logoperjadin.png') }}" alt="Logo SIM-PERJADIN" class="w-full h-full object-contain drop-shadow">
            </div>
            <div class="overflow-hidden">
                <h1 class="text-sm font-black tracking-wider text-white leading-tight">SIM-PERJADIN</h1>
                <p class="text-[9.5px] font-bold text-amber-400 tracking-tight uppercase truncate">Kanwil Kemenkum Sulteng</p>
            </div>
        </div>

        <!-- Profil Singkat Pengguna (Admin / PPK / Bendahara) -->
        <div class="p-4 border-b border-slate-800/80 bg-slate-900/50 flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-slate-800 to-slate-700 border border-slate-600/50 flex items-center justify-center font-bold text-sky-400 text-sm shrink-0 shadow-inner">
                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
            </div>
            <div class="overflow-hidden">
                <div class="text-xs font-bold text-white truncate">{{ Auth::user()->name }}{{ Auth::user()->gelar ? ', '.Auth::user()->gelar : '' }}</div>
                <div class="text-[11px] text-slate-400 truncate mt-0.5">{{ Auth::user()->jabatan ?? 'Pejabat Penugasan' }}</div>
            </div>
        </div>

        <!-- Navigasi Menu Sidebar Terstruktur -->
        <div class="flex-1 overflow-y-auto px-3 py-4 space-y-5">

            <!-- Grup Menu: Utama -->
            <div class="space-y-1">
                <span class="px-3 text-[10px] font-bold text-slate-500 uppercase tracking-widest block mb-2">Utama</span>
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-semibold {{ request()->routeIs('dashboard') ? 'bg-sky-600 text-white shadow-sm shadow-sky-600/30' : 'text-slate-400 hover:text-white hover:bg-slate-800/70' }} transition">
                    <i class="fa-solid fa-house w-4 text-center {{ request()->routeIs('dashboard') ? 'text-white' : 'text-slate-400' }}"></i>
                    <span>Dashboard</span>
                </a>
            </div>

            <!-- Grup Menu: Pelaksanaan Perjadin -->
            <div class="space-y-1">
                <span class="px-3 text-[10px] font-bold text-slate-500 uppercase tracking-widest block mb-2">Pelaksanaan Perjadin</span>

                <!-- Khusus PPK / Kepegawaian -->
                @if(Auth::user()->role === 'ppk')
                <a href="{{ route('trips.create') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-semibold {{ request()->routeIs('trips.create') ? 'bg-sky-600 text-white shadow-sm shadow-sky-600/30' : 'text-slate-400 hover:text-white hover:bg-slate-800/70' }} transition">
                    <i class="fa-solid fa-paper-plane w-4 text-center {{ request()->routeIs('trips.create') ? 'text-white' : 'text-slate-400' }}"></i>
                    <span>Ajukan Perjadin</span>
                </a>
                @endif

                <!-- Khusus Bendahara Pengeluaran -->
                @if(Auth::user()->role === 'bendahara')
                <a href="{{ route('approvals.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-semibold {{ request()->routeIs('approvals.*') ? 'bg-sky-600 text-white shadow-sm shadow-sky-600/30' : 'text-slate-400 hover:text-white hover:bg-slate-800/70' }} transition">
                    <i class="fa-solid fa-file-invoice-dollar w-4 text-center {{ request()->routeIs('approvals.*') ? 'text-white' : 'text-slate-400' }}"></i>
                    <span>Daftar Ajuan Perjadin</span>
                </a>
                @endif
            </div>

            <!-- Grup Menu: Dokumentasi & Template -->
            <div class="space-y-1">
                <span class="px-3 text-[10px] font-bold text-slate-500 uppercase tracking-widest block mb-2">Dokumentasi</span>
                <a href="{{ route('templates.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-semibold {{ request()->routeIs('templates.*') ? 'bg-sky-600 text-white shadow-sm shadow-sky-600/30' : 'text-slate-400 hover:text-white hover:bg-slate-800/70' }} transition">
                    <i class="fa-solid fa-folder-open w-4 text-center {{ request()->routeIs('templates.*') ? 'text-white' : 'text-slate-400' }}"></i>
                    <span>Template Dokumen</span>
                </a>
            </div>

            <!-- Grup Menu: Administrasi Sistem -->
            @if(in_array(Auth::user()->role, ['admin', 'ppk', 'bendahara']))
            <div class="space-y-1">
                <span class="px-3 text-[10px] font-bold text-slate-500 uppercase tracking-widest block mb-2">Administrasi</span>
                <a href="{{ route('users.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-semibold {{ request()->routeIs('users.*') ? 'bg-sky-600 text-white shadow-sm shadow-sky-600/30' : 'text-slate-400 hover:text-white hover:bg-slate-800/70' }} transition">
                    <i class="fa-solid fa-users-gear w-4 text-center {{ request()->routeIs('users.*') ? 'text-white' : 'text-slate-400' }}"></i>
                    <span>Manajemen User</span>
                </a>
            </div>
            @endif

        </div>

        <!-- Tombol Petunjuk Pemakaian & Keluar Akun (Seperti SafeDoc) -->
        <div class="p-4 border-t border-slate-800 bg-slate-950 space-y-2.5">
            <button type="button" onclick="openPanduanModal()" class="w-full flex items-center justify-center gap-2 px-3 py-2.5 rounded-xl text-xs font-bold bg-sky-500/15 hover:bg-sky-500/25 text-sky-300 border border-sky-500/30 transition">
                <i class="fa-regular fa-circle-question"></i>
                <span>Petunjuk Pemakaian Halaman</span>
            </button>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full flex items-center justify-center gap-2 px-3 py-2.5 rounded-xl text-xs font-bold bg-rose-950/40 hover:bg-rose-900/60 text-rose-300 border border-rose-800/40 transition">
                    <i class="fa-solid fa-arrow-right-from-bracket"></i>
                    <span>Keluar Akun</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- KONTEN WRAPPER -->
    <div class="flex-1 flex flex-col h-screen overflow-hidden">

        <!-- Topbar Header -->
        <header class="h-16 bg-white border-b border-slate-200 px-8 flex justify-between items-center flex-shrink-0 z-10 shadow-xs">
            <div class="flex items-center gap-3">
                <div class="sm:hidden w-8 h-8 rounded-lg bg-slate-900 p-1 flex items-center justify-center">
                    <img src="{{ asset('images/logoperjadin.png') }}" alt="Logo" class="w-full h-full object-contain">
                </div>
                <div>
                    <h2 class="text-base font-bold text-slate-900 leading-tight">@yield('page_title', 'Dashboard')</h2>
                    <p class="text-xs text-slate-500">@yield('page_subtitle', 'Sistem Administrasi Perjalanan Dinas Terpadu')</p>
                </div>
            </div>

            <div class="flex items-center gap-2.5">
                <!-- Tombol Panduan Modul di Topbar (Seperti SafeDoc) -->
                <button type="button" onclick="openPanduanModal()" class="px-3 py-1.5 rounded-full text-[11px] font-bold bg-sky-50 hover:bg-sky-100 text-sky-700 border border-sky-200 transition flex items-center gap-1.5">
                    <i class="fa-regular fa-circle-question"></i>
                    <span>Panduan Modul</span>
                </button>

                @php
                    $roleBadge = match(Auth::user()->role) {
                        'admin'     => ['class' => 'bg-amber-100 text-amber-800 border border-amber-200', 'icon' => 'fa-shield-halved', 'label' => 'Administrator'],
                        'ppk'       => ['class' => 'bg-indigo-100 text-indigo-800 border border-indigo-200', 'icon' => 'fa-user-tie', 'label' => 'PPK / Kepegawaian'],
                        'bendahara' => ['class' => 'bg-emerald-100 text-emerald-800 border border-emerald-200', 'icon' => 'fa-coins', 'label' => 'Bendahara Pengeluaran'],
                        default     => ['class' => 'bg-slate-100 text-slate-700 border border-slate-200', 'icon' => 'fa-user', 'label' => strtoupper(Auth::user()->role)],
                    };
                @endphp
                <span class="text-[11px] px-3 py-1.5 rounded-full font-bold uppercase tracking-wider {{ $roleBadge['class'] }}">
                    <i class="fa-solid {{ $roleBadge['icon'] }} mr-1"></i>
                    {{ $roleBadge['label'] }}
                </span>

                <span class="text-xs text-slate-400 font-medium hidden md:inline">&bull; Kanwil Sulawesi Tengah</span>
            </div>
        </header>

        <!-- Area Konten Utama -->
        <main class="flex-1 overflow-y-auto p-8 bg-slate-50 space-y-6">

            <!-- Banner Panduan Cepat Halaman (Seperti SafeDoc) -->
            <div class="max-w-7xl mx-auto px-4 py-3 rounded-2xl bg-sky-50/90 border border-sky-200/80 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs">
                <div class="flex items-center gap-2.5 text-slate-700">
                    <i class="fa-solid fa-wand-magic-sparkles text-sky-600 shrink-0"></i>
                    <span>Bingung fungsi halaman ini atau cara menginput datanya? Buka lembar panduan langkah demi langkah.</span>
                </div>
                <button type="button" onclick="openPanduanModal()" class="px-3.5 py-1.5 bg-white hover:bg-sky-100 text-sky-700 border border-sky-200 rounded-xl font-bold text-[11px] transition inline-flex items-center gap-1.5 shrink-0 self-start sm:self-center shadow-2xs">
                    <i class="fa-regular fa-circle-question"></i>
                    <span>Panduan & Cara Input Halaman Ini</span>
                </button>
            </div>

            @if(session('success'))
            <div class="max-w-7xl mx-auto p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-medium flex items-center gap-2.5 shadow-xs">
                <i class="fa-solid fa-circle-check text-emerald-600 text-sm shrink-0"></i>
                <span>{{ session('success') }}</span>
            </div>
            @endif

            @if(session('error'))
            <div class="max-w-7xl mx-auto p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-medium flex items-center gap-2.5 shadow-xs">
                <i class="fa-solid fa-circle-exclamation text-rose-600 text-sm shrink-0"></i>
                <span>{{ session('error') }}</span>
            </div>
            @endif

            @yield('content')
        </main>
    </div>

    <!-- Modal Panduan SOP Interaktif -->
    @include('components.panduan-modal')

    @stack('scripts')
</body>
</html>
