@extends('layouts.app')

@section('title', $berita->title)

@section('content')
    <!-- Article Container -->
    <section class="py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Breadcrumbs / Back button -->
            <div class="mb-8">
                <a href="{{ route('berita') }}" class="text-sm font-semibold text-slate-500 hover:text-blue-700 transition-colors inline-flex items-center space-x-1">
                    <span>&larr;</span>
                    <span>Kembali ke Berita</span>
                </a>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">
                <!-- Main Content (Span 8) -->
                <main class="lg:col-span-8 space-y-8">
                    <!-- Heading -->
                    <div class="space-y-4">
                        <span class="inline-block bg-blue-50 text-blue-700 text-xs font-bold px-3.5 py-1.5 rounded-full uppercase tracking-wider">
                            {{ $berita->category }}
                        </span>
                        <h1 class="text-3xl sm:text-4xl font-extrabold text-slate-900 leading-tight">
                            {{ $berita->title }}
                        </h1>
                        <div class="flex flex-wrap gap-4 text-sm text-slate-400 border-b border-slate-100 pb-6">
                            <span class="flex items-center">📅 {{ $berita->created_at->format('d F Y') }}</span>
                            <span>•</span>
                            <span class="flex items-center">👤 Penulis: {{ $berita->author }}</span>
                        </div>
                    </div>

                    <!-- Image / Cover Banner -->
                    <div class="w-full aspect-[21/9] bg-slate-100 rounded-3xl overflow-hidden border border-slate-100 flex items-center justify-center relative shadow-sm">
                        @if($berita->thumbnail)
                            <img src="{{ asset('storage/' . $berita->thumbnail) }}" alt="{{ $berita->title }}" class="w-full h-full object-cover">
                        @else
                            <div class="absolute inset-0 bg-gradient-to-r from-blue-700 to-indigo-800 flex items-center justify-center">
                                <span class="text-white/10 text-9xl font-bold select-none">SDN 02</span>
                                <span class="absolute text-white font-bold text-xl uppercase tracking-wider">{{ $berita->category }}</span>
                            </div>
                        @endif
                    </div>

                    <!-- Article Body -->
                    <div class="prose prose-slate max-w-none text-slate-600 leading-relaxed text-sm font-light space-y-6">
                        {!! nl2br(e($berita->content)) !!}
                    </div>
                </main>

                <!-- Sidebar (Span 4) -->
                <aside class="lg:col-span-4 space-y-8">
                    <!-- Recommended Articles -->
                    <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm space-y-6">
                        <div>
                            <h3 class="text-lg font-bold text-slate-900">Rekomendasi Berita</h3>
                            <div class="w-8 h-0.5 bg-blue-700 rounded mt-1"></div>
                        </div>

                        <div class="space-y-6">
                            @forelse($rekomendasi as $rek)
                                <a href="{{ route('berita.detail', $rek->slug) }}" class="flex gap-4 group">
                                    <!-- Mini Image -->
                                    <div class="w-20 h-20 bg-slate-100 rounded-xl overflow-hidden flex-shrink-0 flex items-center justify-center relative">
                                        @if($rek->thumbnail)
                                            <img src="{{ asset('storage/' . $rek->thumbnail) }}" alt="{{ $rek->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                                        @else
                                            <div class="absolute inset-0 bg-gradient-to-br from-blue-600 to-indigo-600 flex items-center justify-center text-[10px] text-white font-bold">
                                                SDN
                                            </div>
                                        @endif
                                    </div>
                                    <!-- Mini Text -->
                                    <div class="space-y-1">
                                        <span class="text-[10px] text-blue-700 font-bold uppercase tracking-wider block">
                                            {{ $rek->category }}
                                        </span>
                                        <h4 class="text-xs font-bold text-slate-900 group-hover:text-blue-700 transition-colors line-clamp-2 leading-snug">
                                            {{ $rek->title }}
                                        </h4>
                                        <span class="text-[10px] text-slate-400 block">
                                            {{ $rek->created_at->format('d M Y') }}
                                        </span>
                                    </div>
                                </a>
                            @empty
                                <p class="text-slate-400 text-xs italic">Belum ada rekomendasi berita lain.</p>
                            @endforelse
                        </div>
                    </div>
                </aside>
            </div>
        </div>
    </section>
@endsection
