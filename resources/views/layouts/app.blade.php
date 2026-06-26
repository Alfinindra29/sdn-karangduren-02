<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title') - SD Negeri 02 Karangduren</title>
    
    <!-- Meta Descriptions for SEO -->
    <meta name="description" content="Website Resmi SD Negeri 02 Karangduren - Sarana informasi sekolah untuk guru, siswa, orang tua, dan masyarakat. Visi kami membentuk generasi yang cerdas, terampil, dan berkarakter mulia.">
    <meta name="keywords" content="SDN 02 Karangduren, SD Negeri 02 Karangduren, Karangduren, Sekolah Dasar Karangduren, SD Karangduren">
    <meta name="author" content="SD Negeri 02 Karangduren">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Tailwind & Vite Assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Styling overrides and custom styles -->
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
        h1, h2, h3, h4, h5, h6 {
            font-family: 'Poppins', sans-serif;
        }
        .text-primary-blue {
            color: #0D47A1;
        }
        .bg-primary-blue {
            background-color: #0D47A1;
        }
        .border-primary-blue {
            border-color: #0D47A1;
        }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen flex flex-col">

    <!-- Navbar -->
    <header class="bg-white/95 backdrop-blur-md sticky top-0 z-50 border-b border-slate-100 shadow-sm transition-all duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-20">
                <!-- Logo & School Name -->
                <a href="{{ route('home') }}" class="flex items-center space-x-3 group">
                    <div class="w-12 h-12 rounded-xl bg-gradient-to-tr from-blue-700 to-sky-500 flex items-center justify-center text-white font-bold text-lg shadow-md group-hover:scale-105 transition-transform duration-300">
                        SDN
                    </div>
                    <div>
                        <span class="block text-lg font-bold text-slate-900 group-hover:text-blue-700 transition-colors">SDN KARANGDUREN 02</span>
                        <span class="block text-xs text-slate-500 tracking-wider">Cerdas • Terampil • Berkarakter</span>
                    </div>
                </a>

                <!-- Desktop Nav Navigation -->
                <nav class="hidden md:flex items-center space-x-8">
                    <a href="{{ route('home') }}" class="text-sm font-semibold transition-colors {{ Route::is('home') ? 'text-blue-700' : 'text-slate-600 hover:text-blue-600' }}">Beranda</a>
                    <a href="{{ route('profil') }}" class="text-sm font-semibold transition-colors {{ Route::is('profil') ? 'text-blue-700' : 'text-slate-600 hover:text-blue-600' }}">Profil</a>
                    <a href="{{ route('galeri') }}" class="text-sm font-semibold transition-colors {{ Route::is('galeri') ? 'text-blue-700' : 'text-slate-600 hover:text-blue-600' }}">Galeri</a>
                    <a href="{{ route('berita') }}" class="text-sm font-semibold transition-colors {{ Route::is('berita') ? 'text-blue-700' : 'text-slate-600 hover:text-blue-600' }}">Berita</a>
                    <a href="{{ route('pengumuman') }}" class="text-sm font-semibold transition-colors {{ Route::is('pengumuman') ? 'text-blue-700' : 'text-slate-600 hover:text-blue-600' }}">Pengumuman</a>
                    <a href="{{ route('kontak') }}" class="text-sm font-semibold transition-colors {{ Route::is('kontak') ? 'text-blue-700' : 'text-slate-600 hover:text-blue-600' }}">Kontak</a>
                </nav>

                <!-- Desktop CTA and Admin -->
                <div class="hidden md:flex items-center space-x-4">
                    @auth
                        <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center justify-center px-5 py-2.5 rounded-xl text-sm font-semibold bg-blue-50 text-blue-700 hover:bg-blue-100 transition-colors">
                            Dashboard Admin
                        </a>
                    @else
                        <a href="{{ route('admin.login') }}" class="inline-flex items-center justify-center px-5 py-2.5 rounded-xl text-sm font-semibold border border-slate-200 text-slate-700 hover:bg-slate-50 transition-colors">
                            Login Admin
                        </a>
                    @endauth
                </div>

                <!-- Mobile Menu Button -->
                <div class="md:hidden">
                    <button id="mobile-menu-button" class="p-2 rounded-lg text-slate-600 hover:bg-slate-100 focus:outline-none transition-colors" aria-label="Toggle Menu">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path id="menu-icon" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Menu Panel -->
        <div id="mobile-menu" class="hidden md:hidden bg-white border-b border-slate-100 shadow-inner">
            <div class="px-2 pt-2 pb-4 space-y-1 sm:px-3">
                <a href="{{ route('home') }}" class="block px-3 py-2.5 rounded-lg text-base font-semibold {{ Route::is('home') ? 'bg-blue-50 text-blue-700' : 'text-slate-600 hover:bg-slate-50' }}">Beranda</a>
                <a href="{{ route('profil') }}" class="block px-3 py-2.5 rounded-lg text-base font-semibold {{ Route::is('profil') ? 'bg-blue-50 text-blue-700' : 'text-slate-600 hover:bg-slate-50' }}">Profil</a>
                <a href="{{ route('galeri') }}" class="block px-3 py-2.5 rounded-lg text-base font-semibold {{ Route::is('galeri') ? 'bg-blue-50 text-blue-700' : 'text-slate-600 hover:bg-slate-50' }}">Galeri</a>
                <a href="{{ route('berita') }}" class="block px-3 py-2.5 rounded-lg text-base font-semibold {{ Route::is('berita') ? 'bg-blue-50 text-blue-700' : 'text-slate-600 hover:bg-slate-50' }}">Berita</a>
                <a href="{{ route('pengumuman') }}" class="block px-3 py-2.5 rounded-lg text-base font-semibold {{ Route::is('pengumuman') ? 'bg-blue-50 text-blue-700' : 'text-slate-600 hover:bg-slate-50' }}">Pengumuman</a>
                <a href="{{ route('kontak') }}" class="block px-3 py-2.5 rounded-lg text-base font-semibold {{ Route::is('kontak') ? 'bg-blue-50 text-blue-700' : 'text-slate-600 hover:bg-slate-50' }}">Kontak</a>
                
                <div class="pt-4 pb-2 border-t border-slate-100 mt-2">
                    @auth
                        <a href="{{ route('admin.dashboard') }}" class="block w-full text-center px-4 py-2.5 rounded-lg text-base font-semibold bg-blue-700 text-white hover:bg-blue-800 transition-colors shadow">
                            Dashboard Admin
                        </a>
                    @else
                        <a href="{{ route('admin.login') }}" class="block w-full text-center px-4 py-2.5 rounded-lg text-base font-semibold border border-slate-200 text-slate-700 hover:bg-slate-50 transition-colors">
                            Login Admin
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="flex-grow">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-slate-900 text-slate-300 border-t border-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-12">
                <!-- Profile / About School -->
                <div>
                    <div class="flex items-center space-x-3 mb-6">
                        <div class="w-10 h-10 rounded-lg bg-blue-600 flex items-center justify-center text-white font-bold text-sm">
                            SDN
                        </div>
                        <span class="text-xl font-bold text-white tracking-tight">SDN Karangduren 02</span>
                    </div>
                    <p class="text-sm text-slate-400 leading-relaxed mb-6">
                        Sekolah dasar negeri berkomitmen untuk menyelenggarakan pendidikan dasar berkualitas yang membentuk siswa cerdas, kreatif, mandiri, dan berakhlak mulia.
                    </p>
                    <div class="flex items-center space-x-4">
                        <a href="#" class="w-8 h-8 rounded-full bg-slate-800 flex items-center justify-center hover:bg-blue-600 hover:text-white transition-colors text-slate-400" aria-label="Facebook">
                            F
                        </a>
                        <a href="#" class="w-8 h-8 rounded-full bg-slate-800 flex items-center justify-center hover:bg-sky-500 hover:text-white transition-colors text-slate-400" aria-label="Twitter">
                            T
                        </a>
                        <a href="#" class="w-8 h-8 rounded-full bg-slate-800 flex items-center justify-center hover:bg-pink-600 hover:text-white transition-colors text-slate-400" aria-label="Instagram">
                            I
                        </a>
                        <a href="#" class="w-8 h-8 rounded-full bg-slate-800 flex items-center justify-center hover:bg-red-600 hover:text-white transition-colors text-slate-400" aria-label="YouTube">
                            Y
                        </a>
                    </div>
                </div>

                <!-- Quick Links -->
                <div>
                    <h3 class="text-white font-bold text-lg mb-6">Navigasi</h3>
                    <ul class="space-y-3 text-sm">
                        <li><a href="{{ route('home') }}" class="hover:text-white transition-colors">Beranda</a></li>
                        <li><a href="{{ route('profil') }}" class="hover:text-white transition-colors">Profil Sekolah</a></li>
                        <li><a href="{{ route('galeri') }}" class="hover:text-white transition-colors">Galeri Kegiatan</a></li>
                        <li><a href="{{ route('berita') }}" class="hover:text-white transition-colors">Berita Sekolah</a></li>
                        <li><a href="{{ route('pengumuman') }}" class="hover:text-white transition-colors">Pengumuman</a></li>
                        <li><a href="{{ route('kontak') }}" class="hover:text-white transition-colors">Hubungi Kami</a></li>
                    </ul>
                </div>

                <!-- School Address & Contacts -->
                <div>
                    <h3 class="text-white font-bold text-lg mb-6">Hubungi Kami</h3>
                    <ul class="space-y-4 text-sm text-slate-400">
                        <li class="flex items-start">
                            <span class="mr-3 text-blue-500 mt-1">📍</span>
                            <span>Jl. Raya kuncen, Karangduren, Kec. Tengaran, Kabupaten Semarang, Jawa Tengah 65162</span>
                        </li>
                        <li class="flex items-center">
                            <span class="mr-3 text-blue-500">📞</span>
                            <span>(0341) 123456</span>
                        </li>
                        <li class="flex items-center">
                            <span class="mr-3 text-blue-500">✉️</span>
                            <span>info@sdn02karangduren.sch.id</span>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Footer Bottom -->
            <div class="mt-16 pt-8 border-t border-slate-800 text-center text-xs text-slate-500 flex flex-col sm:flex-row justify-between items-center gap-4">
                <p>&copy; 2026 SD Negeri 02 Karangduren. All Rights Reserved.</p>
                <div class="flex space-x-6">
                    <a href="#" class="hover:text-slate-300">Kebijakan Privasi</a>
                    <a href="#" class="hover:text-slate-300">Syarat Ketentuan</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Floating WhatsApp Button -->
    <a href="https://wa.me/6281234567890?text=Halo%20Admin%20SDN%2002%20Karangduren" target="_blank" class="fixed bottom-6 right-6 bg-emerald-500 text-white p-4 rounded-full shadow-2xl hover:bg-emerald-600 hover:scale-110 transition-all duration-300 z-50 flex items-center justify-center" aria-label="Hubungi kami di WhatsApp">
        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
            <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946C.06 5.348 5.397.01 12.008.01c3.202.001 6.212 1.246 8.477 3.514 2.266 2.268 3.507 5.28 3.505 8.484-.004 6.657-5.34 11.997-11.953 11.997-2.005-.001-3.973-.502-5.724-1.455L0 24zm6.59-4.846c1.665.988 3.311 1.488 4.98 1.49 5.461 0 9.903-4.433 9.906-9.877.002-2.636-1.026-5.112-2.897-6.988C16.765 1.903 14.29 .875 11.66.875 6.2 1.875 1.758 6.307 1.755 11.75c-.001 1.776.47 3.513 1.365 5.034l-.988 3.606 3.692-.968zM16.9 14.73c-.27-.135-1.597-.788-1.845-.878-.248-.09-.43-.135-.61.135-.18.27-.698.878-.855 1.058-.158.18-.315.202-.585.067-.27-.135-1.14-.42-2.17-1.34-.8-.713-1.34-1.595-1.5-1.86-.158-.27-.018-.415.117-.55.12-.122.27-.315.405-.472.135-.158.18-.27.27-.45.09-.18.045-.337-.022-.472-.068-.135-.61-1.467-.835-2.008-.22-.527-.462-.455-.61-.462-.158-.007-.338-.008-.518-.008-.18 0-.472.068-.72.338-.247.27-.945.922-.945 2.25s.968 2.61 1.103 2.79c.135.18 1.905 2.91 4.613 4.078.644.278 1.148.444 1.54.568.646.206 1.233.177 1.697.108.518-.078 1.598-.652 1.823-1.282.225-.63.225-1.17.158-1.282-.068-.112-.248-.18-.518-.315z"/>
        </svg>
    </a>

    <!-- Mobile Menu Toggle Script -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const btn = document.getElementById('mobile-menu-button');
            const menu = document.getElementById('mobile-menu');
            const icon = document.getElementById('menu-icon');

            btn.addEventListener('click', function() {
                menu.classList.toggle('hidden');
                
                // Toggle icon between hamburger and close
                if (menu.classList.contains('hidden')) {
                    icon.setAttribute('d', 'M4 6h16M4 12h16M4 18h16');
                } else {
                    icon.setAttribute('d', 'M6 18L18 6M6 6l12 12');
                }
            });
        });
    </script>
</body>
</html>
