@extends('layouts.app')

@section('title', 'Berita & Artikel')

@section('content')
    <!-- Banner Header -->
    <section class="bg-gradient-to-r from-blue-900 to-indigo-800 text-white py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-4">
            <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight">Berita & Artikel</h1>
            <p class="text-slate-300 text-sm max-w-xl mx-auto">Kabar terupdate seputar prestasi, pengumuman, dan rangkaian kegiatan di sekolah kami.</p>
        </div>
    </section>

    <!-- Search Bar & Filters -->
    <section class="py-10 bg-white border-b border-slate-100 sticky top-20 z-40 shadow-sm">
        <div class="max-w-3xl mx-auto px-4 sm:px-6">
            <form action="{{ route('berita') }}" method="GET" class="flex gap-2">
                <div class="relative flex-grow">
                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-slate-400">
                        🔍
                    </span>
                    <input type="text" name="search" value="{{ $search }}" placeholder="Cari berita atau kategori..." class="block w-full pl-10 pr-4 py-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-600 focus:border-blue-600 outline-none text-sm transition-all bg-slate-50 focus:bg-white">
                </div>
                <button type="submit" class="px-6 py-3 bg-blue-700 hover:bg-blue-800 text-white font-semibold rounded-xl text-sm transition-colors shadow">
                    Cari
                </button>
                @if($search)
                    <a href="{{ route('berita') }}" class="px-4 py-3 border border-slate-200 text-slate-600 hover:bg-slate-50 font-semibold rounded-xl text-sm transition-colors flex items-center justify-center">
                        Reset
                    </a>
                @endif
            </form>
        </div>
    </section>

    <!-- News Grid -->
    <section class="py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
            @if($beritas->isEmpty())
                <div class="text-center py-20 bg-white rounded-3xl border border-slate-200 shadow-sm max-w-xl mx-auto space-y-4">
                    <span class="text-5xl block">📰</span>
                    <h3 class="text-xl font-bold text-slate-900">Berita tidak ditemukan</h3>
                    <p class="text-sm text-slate-500">Cobalah kata kunci pencarian lain atau kembali ke daftar berita semula.</p>
                </div>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach($beritas as $item)
                        <article class="bg-white rounded-2xl overflow-hidden border border-slate-100 shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex flex-col group">
                            <!-- Thumbnail -->
                            <div class="aspect-[16/10] bg-slate-100 relative overflow-hidden flex items-center justify-center">
                                @if($item->thumbnail)
                                    <img src="{{ asset('storage/' . $item->thumbnail) }}" alt="{{ $item->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                @else
                                    <div class="absolute inset-0 bg-gradient-to-br from-blue-600 to-indigo-600 flex items-center justify-center p-4">
                                        <span class="text-white/20 text-8xl font-bold">SDN</span>
                                        <span class="absolute text-white font-bold text-lg text-center leading-tight uppercase">{{ $item->category }}</span>
                                    </div>
                                @endif
                                <span class="absolute top-4 left-4 bg-white/95 backdrop-blur-sm text-blue-700 text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wider z-20 shadow-sm">
                                    {{ $item->category }}
                                </span>
                            </div>

                            <!-- Content Body -->
                            <div class="p-6 flex-grow flex flex-col justify-between">
                                <div class="space-y-3">
                                    <div class="text-xs text-slate-400 flex items-center space-x-2">
                                        <span>📅 {{ $item->created_at->format('d M Y') }}</span>
                                        <span>•</span>
                                        <span>👤 {{ $item->author }}</span>
                                    </div>
                                    <h3 class="font-bold text-slate-900 group-hover:text-blue-700 transition-colors line-clamp-2 text-base">
                                        <a href="{{ route('berita.detail', $item->slug) }}">{{ $item->title }}</a>
                                    </h3>
                                    <p class="text-sm text-slate-500 line-clamp-3 leading-relaxed font-light">
                                        {{ strip_tags($item->content) }}
                                    </p>
                                </div>
                                <div class="pt-6">
                                    <a href="{{ route('berita.detail', $item->slug) }}" class="text-sm font-semibold text-blue-700 hover:text-blue-800 transition-colors inline-flex items-center space-x-1 group">
                                        <span>Baca Selengkapnya</span>
                                        <span class="transform group-hover:translate-x-1 transition-transform">&rarr;</span>
                                    </a>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>

                <!-- Pagination Links -->
                <div class="pt-12 flex justify-center">
                    {{ $beritas->links() }}
                </div>
            @endif
        </div>
    </section>
@endsection
