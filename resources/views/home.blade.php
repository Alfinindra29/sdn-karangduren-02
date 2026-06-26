@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
    <!-- Hero Section -->
    <section class="relative bg-gradient-to-br from-blue-900 via-blue-800 to-indigo-900 text-white overflow-hidden py-24 lg:py-32">
        <!-- Background Elements -->
        <div class="absolute inset-0 overflow-hidden">

            <!-- Gambar 1 -->
            <img
                src="{{ asset('images/hero.jpg') }}"
                class="banner-slide active absolute inset-0 w-full h-full object-cover"
                alt="Sekolah 1">

            <!-- Gambar 2 -->
            <img
                src="{{ asset('images/hero1.jpg') }}"
                class="banner-slide absolute inset-0 w-full h-full object-cover"
                alt="Sekolah 2">

            <!-- Overlay Gelap -->
            <div class="absolute inset-0 bg-black/40"></div>

        </div>

        <style>
        .banner-slide{
            opacity:0;
            transition:opacity 1.5s ease-in-out;
            filter:blur(2px);
            transform:scale(1.05);
        }

        .banner-slide.active{
            opacity:1;
        }
        </style>

        <script>
        document.addEventListener('DOMContentLoaded', function () {

            const slides = document.querySelectorAll('.banner-slide');
            let current = 0;

            setInterval(() => {

                slides[current].classList.remove('active');

                current = (current + 1) % slides.length;

                slides[current].classList.add('active');

            }, 5000);

        });
        </script>

        <div class="absolute inset-0 bg-gradient-to-r from-blue-900/70 to-sky-700/50"></div>
    </div>
        
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="flex flex-col items-center justify-center text-center min-h-[70vh]">

                <!-- Text Content -->
                <div class="space-y-6 max-w-4xl">

                    <span class="inline-flex items-center px-4 py-1.5 rounded-full text-xs font-semibold bg-blue-500/30 text-white border border-white/30 backdrop-blur-sm shadow-lg">
                        Website Resmi Sekolah
                    </span>

                    <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight leading-none text-white drop-shadow-[0_4px_10px_rgba(0,0,0,0.9)]">
                        Selamat Datang di <br>
                        <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-600 to-yellow-400">
                            SD Negeri Karangduren 02
                        </span>
                        </span>
                    </h1>

                    <p class="text-lg text-white max-w-2xl mx-auto leading-relaxed font-medium drop-shadow-[0_2px_8px_rgba(0,0,0,0.9)]">
                        Membimbing tunas bangsa berlandaskan iman, taqwa, dan ilmu pengetahuan untuk mewujudkan generasi yang cerdas, terampil, dan berkarakter mulia.
                    </p>

                    <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                        <a href="{{ route('profil') }}"
                            class="w-full sm:w-auto inline-flex items-center justify-center px-8 py-3.5 border border-transparent text-base font-semibold rounded-xl text-blue-900 bg-gradient-to-r from-amber-300 to-yellow-400 hover:from-amber-400 hover:to-yellow-500 transition-all duration-300 shadow-lg shadow-yellow-500/20 hover:scale-[1.02]">
                            Selengkapnya tentang Kami
                        </a>

                        <a href="{{ route('kontak') }}"
                            class="w-full sm:w-auto inline-flex items-center justify-center px-8 py-3.5 border border-white/40 text-base font-semibold rounded-xl text-white bg-white/10 backdrop-blur-sm hover:bg-white/20 transition-all duration-300">
                            Hubungi Kami
                        </a>
                    </div>

                </div>

            </div>
        </div>
    </section>

    <!-- Sambutan Kepala Sekolah -->
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                <!-- Kepala Sekolah Image -->
                <div class="lg:col-span-4 flex justify-center">
                    <div class="relative">
                        <div class="absolute inset-0 bg-blue-600 rounded-3xl rotate-3 scale-[1.02] -z-10 opacity-10"></div>
                        <div class="w-72 h-80 rounded-2xl overflow-hidden bg-slate-200 border-4 border-white shadow-xl flex items-center justify-center relative">
                            <!-- Styled SVG placeholder of Kepala Sekolah -->
                            <div class="absolute inset-0 bg-gradient-to-t from-slate-900/60 to-transparent z-10"></div>
                            <svg class="w-32 h-32 text-slate-400 mt-8" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z" />
                            </svg>
                            <div class="absolute bottom-4 left-4 right-4 z-20 text-white text-center">
                                <h4 class="font-bold text-base leading-tight">Drs. H. Mulyono, M.Pd</h4>
                                <p class="text-xs text-slate-300 mt-1">Kepala Sekolah</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Sambutan Text -->
                <div class="lg:col-span-8 space-y-6">
                    <h2 class="text-3xl font-bold text-slate-900 tracking-tight">
                        Sambutan Kepala Sekolah
                    </h2>
                    <div class="w-16 h-1 bg-blue-600 rounded"></div>
                    <blockquote class="text-lg text-slate-600 italic leading-relaxed font-light">
                        "Assalamu'alaikum Warahmatullahi Wabarakatuh. Selamat datang di portal informasi resmi SD Negeri 02 Karangduren. Kami sangat bangga dapat mempersembahkan website ini sebagai jembatan komunikasi digital bagi segenap warga sekolah, wali murid, alumni, dan masyarakat luas. Di era globalisasi ini, keterbukaan informasi dan pemanfaatan teknologi adalah kunci kemajuan. Bersama komite sekolah dan seluruh elemen pengajar, kami berkomitmen untuk membina anak didik agar tidak hanya unggul dalam kecerdasan intelektual, namun juga berakar kuat pada nilai-nilai keimanan, ketaqwaan, dan kepribadian yang luhur. Terima kasih atas kepercayaan Bapak/Ibu sekalian."
                    </blockquote>
                    <p class="text-sm font-semibold text-slate-900">
                        — Drs. H. Mulyono, M.Pd, <span class="text-slate-500 font-normal">Kepala Sekolah SDN 02 Karangduren</span>
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Pengumuman dan Berita Grid -->
    <section class="py-20 bg-slate-50 border-t border-slate-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">
                
                <!-- Berita Terbaru (Left Column, Span 8) -->
                <div class="lg:col-span-8 space-y-8">
                    <div class="flex items-center justify-between">
                        <div>
                            <h2 class="text-2xl font-bold text-slate-900">Berita Sekolah</h2>
                            <p class="text-sm text-slate-500 mt-1">Ikuti kegiatan terbaru dan prestasi siswa kami.</p>
                        </div>
                        <a href="{{ route('berita') }}" class="text-sm font-semibold text-blue-700 hover:text-blue-800 transition-colors flex items-center space-x-1">
                            <span>Lihat Semua</span>
                            <span>&rarr;</span>
                        </a>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        @forelse($beritas as $berita)
                            <article class="bg-white rounded-2xl overflow-hidden border border-slate-100 shadow-sm hover:shadow-md hover:border-slate-200 transition-all duration-300 flex flex-col group">
                                <!-- Thumbnail -->
                                <div class="aspect-[16/10] bg-slate-100 relative overflow-hidden flex items-center justify-center">
                                    @if($berita->thumbnail)
                                        <img src="{{ asset('storage/' . $berita->thumbnail) }}" alt="{{ $berita->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                    @else
                                        <!-- Placeholder Pattern -->
                                        <div class="absolute inset-0 bg-gradient-to-br from-blue-500 to-indigo-600 flex items-center justify-center p-4">
                                            <span class="text-white/20 text-7xl font-bold">SDN</span>
                                            <span class="absolute text-white font-bold text-lg text-center leading-tight">{{ $berita->category }}</span>
                                        </div>
                                    @endif
                                    <span class="absolute top-4 left-4 bg-white/90 backdrop-blur-sm text-blue-700 text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wider">
                                        {{ $berita->category }}
                                    </span>
                                </div>

                                <!-- Body -->
                                <div class="p-6 flex-grow flex flex-col justify-between">
                                    <div class="space-y-3">
                                        <div class="text-xs text-slate-400 flex items-center space-x-2">
                                            <span>📅 {{ $berita->created_at->format('d M Y') }}</span>
                                            <span>•</span>
                                            <span>👤 {{ $berita->author }}</span>
                                        </div>
                                        <h3 class="font-bold text-slate-900 group-hover:text-blue-700 transition-colors line-clamp-2">
                                            <a href="{{ route('berita.detail', $berita->slug) }}">{{ $berita->title }}</a>
                                        </h3>
                                        <p class="text-sm text-slate-500 line-clamp-3">
                                            {{ strip_tags($berita->content) }}
                                        </p>
                                    </div>
                                    <div class="pt-6">
                                        <a href="{{ route('berita.detail', $berita->slug) }}" class="text-sm font-semibold text-blue-700 hover:text-blue-800 transition-colors inline-flex items-center space-x-1 group">
                                            <span>Baca Selengkapnya</span>
                                            <span class="transform group-hover:translate-x-1 transition-transform">&rarr;</span>
                                        </a>
                                    </div>
                                </div>
                            </article>
                        @empty
                            <div class="col-span-2 text-center py-12 bg-white rounded-2xl border border-slate-100 text-slate-500">
                                Belum ada berita yang diterbitkan.
                            </div>
                        @endforelse
                    </div>
                </div>

                <!-- Pengumuman Terbaru (Right Column, Span 4) -->
                <div class="lg:col-span-4 space-y-8">
                    <div class="flex items-center justify-between">
                        <div>
                            <h2 class="text-2xl font-bold text-slate-900">Pengumuman</h2>
                            <p class="text-sm text-slate-500 mt-1">Info penting dari pihak sekolah.</p>
                        </div>
                        <a href="{{ route('pengumuman') }}" class="text-sm font-semibold text-blue-700 hover:text-blue-800 transition-colors flex items-center space-x-1">
                            <span>Lihat Semua</span>
                            <span>&rarr;</span>
                        </a>
                    </div>

                    <div class="space-y-4">
                        @forelse($pengumumans as $pengumuman)
                            <div class="bg-white p-5 rounded-2xl border border-slate-100 shadow-sm hover:border-slate-200 transition-all duration-300 space-y-2">
                                <div class="text-[10px] uppercase font-bold text-amber-600 tracking-wider flex items-center space-x-2">
                                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                    <span>PENGUMUMAN • {{ $pengumuman->created_at->format('d M Y') }}</span>
                                </div>
                                <h3 class="font-bold text-slate-900 text-sm hover:text-blue-700 transition-colors">
                                    {{ $pengumuman->title }}
                                </h3>
                                <p class="text-xs text-slate-500 line-clamp-3 leading-relaxed">
                                    {{ $pengumuman->content }}
                                </p>
                            </div>
                        @empty
                            <div class="text-center py-12 bg-white rounded-2xl border border-slate-100 text-slate-500">
                                Belum ada pengumuman baru.
                            </div>
                        @endforelse
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- Keunggulan Sekolah -->
    <section class="py-20 bg-white border-t border-slate-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-12">
            <div class="max-w-2xl mx-auto space-y-3">
                <h2 class="text-3xl font-bold text-slate-900 tracking-tight">Mengapa Memilih Kami?</h2>
                <p class="text-slate-500 text-sm">Fasilitas dan program unggulan untuk mendukung tumbuh kembang anak didik.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Card 1 -->
                <div class="p-8 rounded-2xl border border-slate-100 bg-slate-50/50 hover:bg-white hover:shadow-xl hover:border-slate-200 transition-all duration-300 text-center space-y-4">
                    <div class="w-12 h-12 rounded-xl bg-blue-100 text-blue-700 flex items-center justify-center mx-auto text-xl font-bold">
                        📖
                    </div>
                    <h3 class="font-bold text-lg text-slate-900">Kurikulum Unggulan</h3>
                    <p class="text-sm text-slate-500 leading-relaxed">
                        Kami menerapkan kurikulum terbaru dikombinasikan dengan pembentukan karakter akhlakul karimah.
                    </p>
                </div>

                <!-- Card 2 -->
                <div class="p-8 rounded-2xl border border-slate-100 bg-slate-50/50 hover:bg-white hover:shadow-xl hover:border-slate-200 transition-all duration-300 text-center space-y-4">
                    <div class="w-12 h-12 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center mx-auto text-xl font-bold">
                        🏆
                    </div>
                    <h3 class="font-bold text-lg text-slate-900">Prestasi Teruji</h3>
                    <p class="text-sm text-slate-500 leading-relaxed">
                        Mendukung bakat minat siswa di bidang akademik maupun ekstrakurikuler hingga tingkat kabupaten.
                    </p>
                </div>

                <!-- Card 3 -->
                <div class="p-8 rounded-2xl border border-slate-100 bg-slate-50/50 hover:bg-white hover:shadow-xl hover:border-slate-200 transition-all duration-300 text-center space-y-4">
                    <div class="w-12 h-12 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center mx-auto text-xl font-bold">
                        🏫
                    </div>
                    <h3 class="font-bold text-lg text-slate-900">Fasilitas Lengkap</h3>
                    <p class="text-sm text-slate-500 leading-relaxed">
                        Ruang kelas yang nyaman, lab komputer interaktif, perpustakaan lengkap, dan area olahraga yang aman.
                    </p>
                </div>
            </div>
        </div>
    </section>
@endsection
