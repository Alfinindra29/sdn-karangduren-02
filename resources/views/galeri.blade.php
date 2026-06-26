@extends('layouts.app')

@section('title', 'Galeri Kegiatan')

@section('content')
    <!-- Banner Header -->
    <section class="bg-gradient-to-r from-blue-900 to-indigo-800 text-white py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-4">
            <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight">Galeri Kegiatan</h1>
            <p class="text-slate-300 text-sm max-w-xl mx-auto">Dokumentasi visual berbagai momentum dan aktivitas di SD Negeri 02 Karangduren.</p>
        </div>
    </section>

    <!-- Filter Album -->
    <div class="bg-white border-b border-slate-100 py-6 sticky top-20 z-40 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-wrap items-center gap-3 justify-center">
                <!-- All Albums Link -->
                <a href="{{ route('galeri') }}" class="px-5 py-2 rounded-xl text-sm font-semibold transition-all duration-300 {{ !$selectedAlbum ? 'bg-blue-700 text-white shadow-md' : 'bg-slate-50 text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                    Semua Foto
                </a>
                
                <!-- Dynamic Albums Links -->
                @foreach($albums as $album)
                    <a href="{{ route('galeri', ['album' => $album]) }}" class="px-5 py-2 rounded-xl text-sm font-semibold transition-all duration-300 {{ $selectedAlbum === $album ? 'bg-blue-700 text-white shadow-md' : 'bg-slate-50 text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                        {{ $album }}
                    </a>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Gallery Grid -->
    <section class="py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @if($galeris->isEmpty())
                <div class="text-center py-20 bg-white rounded-3xl border border-slate-200 shadow-sm max-w-xl mx-auto space-y-4">
                    <span class="text-5xl block">🖼️</span>
                    <h3 class="text-xl font-bold text-slate-900">Belum ada foto</h3>
                    <p class="text-sm text-slate-500">Silakan login sebagai admin untuk menambahkan dokumentasi sekolah.</p>
                </div>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach($galeris as $galeri)
                        <div class="group bg-white rounded-2xl overflow-hidden border border-slate-100 shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex flex-col">
                            <!-- Image Container -->
                            <div class="aspect-square bg-slate-100 relative overflow-hidden flex items-center justify-center">
                                @if($galeri->image === 'default_gallery.jpg')
                                    <!-- Beautiful themed geometric pattern for default seeded photo -->
                                    <div class="absolute inset-0 bg-gradient-to-tr from-indigo-600 to-sky-400 flex items-center justify-center p-6 text-center">
                                        <span class="text-white/10 text-9xl absolute font-bold select-none">SDN</span>
                                        <div class="z-10 space-y-2">
                                            <span class="text-white text-4xl block">✨</span>
                                            <span class="text-white/80 text-xs font-bold uppercase tracking-wider block">{{ $galeri->album }}</span>
                                        </div>
                                    </div>
                                @elseif($galeri->image)
                                    <img src="{{ asset('storage/' . $galeri->image) }}" alt="{{ $galeri->caption }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                @endif
                                
                                <!-- Album Tag on Image -->
                                <span class="absolute top-4 left-4 bg-slate-900/80 backdrop-blur-sm text-white text-[10px] font-bold px-3 py-1 rounded-full uppercase tracking-wider z-20">
                                    {{ $galeri->album }}
                                </span>
                            </div>

                            <!-- Caption details -->
                            <div class="p-6 flex-grow flex flex-col justify-between">
                                <p class="text-slate-600 text-sm leading-relaxed font-light">
                                    {{ $galeri->caption ?? 'Dokumentasi SDN 02 Karangduren' }}
                                </p>
                                <span class="text-[10px] text-slate-400 mt-4 block">Diunggah pada {{ $galeri->created_at->format('d M Y') }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>
@endsection
