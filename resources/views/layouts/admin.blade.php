<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Admin Dashboard - SDN 02 Karangduren</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Tailwind & Vite Assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
        h1, h2, h3, h4, h5, h6 {
            font-family: 'Poppins', sans-serif;
        }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen flex flex-col md:flex-row">

    <!-- Sidebar (Desktop) -->
    <aside class="hidden md:flex flex-col w-64 bg-slate-900 text-slate-300 border-r border-slate-800 flex-shrink-0">
        <!-- Sidebar Header -->
        <div class="h-20 flex items-center px-6 border-b border-slate-800 space-x-3">
            <div class="w-10 h-10 rounded-lg bg-blue-600 flex items-center justify-center text-white font-bold text-sm">
                ADM
            </div>
            <div>
                <span class="block text-sm font-bold text-white leading-tight">Admin SDN 02</span>
                <span class="block text-[10px] text-slate-500 tracking-wider">Panel Kontrol</span>
            </div>
        </div>

        <!-- Sidebar Navigation -->
        <nav class="flex-grow p-4 space-y-1 text-sm font-semibold">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center px-4 py-3 rounded-xl transition-colors {{ Route::is('admin.dashboard') ? 'bg-blue-600 text-white' : 'hover:bg-slate-800 hover:text-white' }}">
                <span class="mr-3">📊</span>
                <span>Dashboard</span>
            </a>
            <a href="{{ route('admin.profil') }}" class="flex items-center px-4 py-3 rounded-xl transition-colors {{ Route::is('admin.profil') ? 'bg-blue-600 text-white' : 'hover:bg-slate-800 hover:text-white' }}">
                <span class="mr-3">🏫</span>
                <span>Kelola Profil</span>
            </a>
            <a href="{{ route('admin.berita.index') }}" class="flex items-center px-4 py-3 rounded-xl transition-colors {{ Route::is('admin.berita.*') ? 'bg-blue-600 text-white' : 'hover:bg-slate-800 hover:text-white' }}">
                <span class="mr-3">📰</span>
                <span>Kelola Berita</span>
            </a>
            <a href="{{ route('admin.galeri.index') }}" class="flex items-center px-4 py-3 rounded-xl transition-colors {{ Route::is('admin.galeri.index') ? 'bg-blue-600 text-white' : 'hover:bg-slate-800 hover:text-white' }}">
                <span class="mr-3">🖼️</span>
                <span>Kelola Galeri</span>
            </a>
            <a href="{{ route('admin.pengumuman.index') }}" class="flex items-center px-4 py-3 rounded-xl transition-colors {{ Route::is('admin.pengumuman.index') ? 'bg-blue-600 text-white' : 'hover:bg-slate-800 hover:text-white' }}">
                <span class="mr-3">📢</span>
                <span>Kelola Pengumuman</span>
            </a>
            <a href="{{ route('admin.kontak.index') }}" class="flex items-center px-4 py-3 rounded-xl transition-colors {{ Route::is('admin.kontak.index') ? 'bg-blue-600 text-white' : 'hover:bg-slate-800 hover:text-white' }}">
                <span class="mr-3">✉️</span>
                <span>Pesan Masuk</span>
            </a>
            
            @if(auth()->user()->role === 'super_admin')
                <a href="{{ route('admin.users.index') }}" class="flex items-center px-4 py-3 rounded-xl transition-colors {{ Route::is('admin.users.index') ? 'bg-blue-600 text-white' : 'hover:bg-slate-800 hover:text-white' }}">
                    <span class="mr-3">👤</span>
                    <span>Kelola User</span>
                </a>
            @endif
        </nav>

        <!-- Sidebar Footer -->
        <div class="p-4 border-t border-slate-800 space-y-3">
            <div class="flex items-center px-4 py-2 space-x-3">
                <div class="w-8 h-8 rounded-full bg-slate-800 flex items-center justify-center font-bold text-xs text-white">
                    {{ substr(auth()->user()->name, 0, 2) }}
                </div>
                <div class="min-w-0 flex-grow">
                    <span class="block text-xs font-bold text-white truncate">{{ auth()->user()->name }}</span>
                    <span class="block text-[10px] text-slate-500 truncate uppercase">{{ auth()->user()->role === 'super_admin' ? 'Super Admin' : 'Admin Sekolah' }}</span>
                </div>
            </div>
            
            <!-- Logout Form -->
            <form action="{{ route('admin.logout') }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin logout?')">
                @csrf
                <button type="submit" class="w-full flex items-center justify-center px-4 py-2.5 rounded-xl bg-slate-800 hover:bg-rose-950 hover:text-rose-400 text-slate-400 text-sm font-semibold transition-colors">
                    Logout
                </button>
            </form>
        </div>
    </aside>

    <!-- Mobile Header -->
    <header class="md:hidden bg-slate-900 text-slate-300 h-16 flex items-center justify-between px-4 border-b border-slate-800">
        <div class="flex items-center space-x-3">
            <div class="w-8 h-8 rounded bg-blue-600 flex items-center justify-center text-white font-bold text-xs">
                ADM
            </div>
            <span class="font-bold text-white text-sm">Admin SDN 02</span>
        </div>
        
        <button id="mobile-sidebar-toggle" class="p-2 rounded-lg text-slate-400 hover:bg-slate-800 focus:outline-none" aria-label="Toggle Navigation">
            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path id="mobile-sidebar-icon" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
        </button>
    </header>

    <!-- Mobile Sidebar Panel -->
    <div id="mobile-sidebar" class="hidden md:hidden bg-slate-900 border-b border-slate-800 text-slate-300 p-4 space-y-4">
        <nav class="space-y-1 text-sm font-semibold">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center px-4 py-3 rounded-xl {{ Route::is('admin.dashboard') ? 'bg-blue-600 text-white' : 'hover:bg-slate-800 hover:text-white' }}">Dashboard</a>
            <a href="{{ route('admin.profil') }}" class="flex items-center px-4 py-3 rounded-xl {{ Route::is('admin.profil') ? 'bg-blue-600 text-white' : 'hover:bg-slate-800 hover:text-white' }}">Kelola Profil</a>
            <a href="{{ route('admin.berita.index') }}" class="flex items-center px-4 py-3 rounded-xl {{ Route::is('admin.berita.*') ? 'bg-blue-600 text-white' : 'hover:bg-slate-800 hover:text-white' }}">Kelola Berita</a>
            <a href="{{ route('admin.galeri.index') }}" class="flex items-center px-4 py-3 rounded-xl {{ Route::is('admin.galeri.index') ? 'bg-blue-600 text-white' : 'hover:bg-slate-800 hover:text-white' }}">Kelola Galeri</a>
            <a href="{{ route('admin.pengumuman.index') }}" class="flex items-center px-4 py-3 rounded-xl {{ Route::is('admin.pengumuman.index') ? 'bg-blue-600 text-white' : 'hover:bg-slate-800 hover:text-white' }}">Kelola Pengumuman</a>
            <a href="{{ route('admin.kontak.index') }}" class="flex items-center px-4 py-3 rounded-xl {{ Route::is('admin.kontak.index') ? 'bg-blue-600 text-white' : 'hover:bg-slate-800 hover:text-white' }}">Pesan Masuk</a>
            @if(auth()->user()->role === 'super_admin')
                <a href="{{ route('admin.users.index') }}" class="flex items-center px-4 py-3 rounded-xl {{ Route::is('admin.users.index') ? 'bg-blue-600 text-white' : 'hover:bg-slate-800 hover:text-white' }}">Kelola User</a>
            @endif
        </nav>
        
        <div class="pt-4 border-t border-slate-800 flex items-center justify-between">
            <div class="flex items-center space-x-2">
                <div class="w-8 h-8 rounded-full bg-slate-800 flex items-center justify-center font-bold text-xs text-white">
                    {{ substr(auth()->user()->name, 0, 2) }}
                </div>
                <div class="min-w-0">
                    <span class="block text-xs font-bold text-white truncate">{{ auth()->user()->name }}</span>
                    <span class="block text-[10px] text-slate-500 uppercase truncate">{{ auth()->user()->role === 'super_admin' ? 'Super Admin' : 'Admin Sekolah' }}</span>
                </div>
            </div>
            
            <form action="{{ route('admin.logout') }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin logout?')">
                @csrf
                <button type="submit" class="px-3 py-1.5 rounded-lg bg-slate-800 text-xs font-semibold text-slate-400 hover:bg-rose-950 hover:text-rose-400 transition-colors">
                    Logout
                </button>
            </form>
        </div>
    </div>

    <!-- Main Content Panel -->
    <main class="flex-grow p-6 sm:p-10 overflow-y-auto max-w-full">
        <!-- Breadcrumb / Welcome Header -->
        <header class="flex justify-between items-center pb-6 border-b border-slate-200 mb-8 flex-wrap gap-4">
            <div>
                <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">@yield('page_title', 'Dashboard')</h1>
                <p class="text-xs text-slate-500 mt-1">@yield('page_subtitle', 'Selamat datang di panel kelola konten.')</p>
            </div>
            <div>
                <a href="{{ route('home') }}" target="_blank" class="inline-flex items-center px-4 py-2 border border-slate-200 text-xs font-semibold rounded-lg text-slate-700 bg-white hover:bg-slate-50 transition-colors">
                    🌐 Buka Website Publik
                </a>
            </div>
        </header>

        <!-- Dynamic Content Body -->
        <div class="space-y-8">
            @yield('admin_content')
        </div>
    </main>

    <!-- Mobile Sidebar Script -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const btn = document.getElementById('mobile-sidebar-toggle');
            const sidebar = document.getElementById('mobile-sidebar');
            const icon = document.getElementById('mobile-sidebar-icon');

            btn.addEventListener('click', function() {
                sidebar.classList.toggle('hidden');
                if (sidebar.classList.contains('hidden')) {
                    icon.setAttribute('d', 'M4 6h16M4 12h16M4 18h16');
                } else {
                    icon.setAttribute('d', 'M6 18L18 6M6 6l12 12');
                }
            });
        });
    </script>
</body>
</html>
