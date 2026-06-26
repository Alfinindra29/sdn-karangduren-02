@extends('layouts.app')

@section('title', 'Daftar Pengumuman')

@section('content')
    <!-- Banner Header -->
    <section class="bg-gradient-to-r from-blue-900 to-indigo-800 text-white py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-4">
            <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight">Pengumuman Sekolah</h1>
            <p class="text-slate-300 text-sm max-w-xl mx-auto">Informasi resmi, kebijakan, dan agenda kegiatan dari SD Negeri 02 Karangduren.</p>
        </div>
    </section>

    <!-- Announcements List -->
    <section class="py-16">
        <div class="max-w-4xl mx-auto px-4 sm:px-6">
            @if($pengumumans->isEmpty())
                <div class="text-center py-20 bg-white rounded-3xl border border-slate-200 shadow-sm max-w-xl mx-auto space-y-4">
                    <span class="text-5xl block">📢</span>
                    <h3 class="text-xl font-bold text-slate-900">Belum ada pengumuman</h3>
                    <p class="text-sm text-slate-500">Pihak sekolah belum menerbitkan pengumuman terbaru saat ini.</p>
                </div>
            @else
                <div class="space-y-6">
                    @foreach($pengumumans as $pengumuman)
                        <div class="bg-white p-6 sm:p-8 rounded-2xl border border-slate-100 shadow-sm hover:shadow-md transition-shadow space-y-4">
                            <div class="flex items-center justify-between flex-wrap gap-2">
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-amber-50 text-amber-800 border border-amber-200 uppercase tracking-wider">
                                    Pengumuman Resmi
                                </span>
                                <span class="text-xs text-slate-400">📅 Diterbitkan pada {{ $pengumuman->created_at->format('d F Y') }}</span>
                            </div>
                            
                            <h2 class="text-xl font-bold text-slate-900 leading-tight">
                                {{ $pengumuman->title }}
                            </h2>
                            
                            <div class="text-slate-600 leading-relaxed text-sm font-light space-y-4 border-t border-slate-50 pt-4">
                                {!! nl2br(e($pengumuman->content)) !!}
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Pagination -->
                <div class="pt-12 flex justify-center">
                    {{ $pengumumans->links() }}
                </div>
            @endif
        </div>
    </section>
@endsection
