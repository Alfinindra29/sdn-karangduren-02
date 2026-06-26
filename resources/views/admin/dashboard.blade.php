@extends('layouts.admin')

@section('page_title', 'Dashboard Admin')
@section('page_subtitle', 'Tinjauan singkat aktivitas dan manajemen konten sekolah.')

@section('admin_content')
    <!-- Statistics Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Berita Stat Card -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm flex items-center justify-between hover:shadow-md transition-shadow">
            <div class="space-y-2">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Total Berita</span>
                <span class="block text-3xl font-extrabold text-slate-900 leading-none">{{ $stats['berita'] }}</span>
                <a href="{{ route('admin.berita.index') }}" class="block text-xs font-semibold text-blue-700 hover:text-blue-800 transition-colors">Kelola Berita &rarr;</a>
            </div>
            <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-700 flex items-center justify-center text-xl">
                📰
            </div>
        </div>

        <!-- Galeri Stat Card -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm flex items-center justify-between hover:shadow-md transition-shadow">
            <div class="space-y-2">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Total Galeri</span>
                <span class="block text-3xl font-extrabold text-slate-900 leading-none">{{ $stats['galeri'] }}</span>
                <a href="{{ route('admin.galeri.index') }}" class="block text-xs font-semibold text-blue-700 hover:text-blue-800 transition-colors">Kelola Galeri &rarr;</a>
            </div>
            <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center text-xl">
                🖼️
            </div>
        </div>

        <!-- Pengumuman Stat Card -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm flex items-center justify-between hover:shadow-md transition-shadow">
            <div class="space-y-2">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Total Pengumuman</span>
                <span class="block text-3xl font-extrabold text-slate-900 leading-none">{{ $stats['pengumuman'] }}</span>
                <a href="{{ route('admin.pengumuman.index') }}" class="block text-xs font-semibold text-blue-700 hover:text-blue-800 transition-colors">Kelola Pengumuman &rarr;</a>
            </div>
            <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-700 flex items-center justify-center text-xl">
                📢
            </div>
        </div>

        <!-- Pesan Stat Card -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm flex items-center justify-between hover:shadow-md transition-shadow">
            <div class="space-y-2">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Pesan Masuk</span>
                <span class="block text-3xl font-extrabold text-slate-900 leading-none">{{ $stats['kontak'] }}</span>
                <a href="{{ route('admin.kontak.index') }}" class="block text-xs font-semibold text-blue-700 hover:text-blue-800 transition-colors">Lihat Pesan &rarr;</a>
            </div>
            <div class="w-12 h-12 rounded-xl bg-purple-50 text-purple-700 flex items-center justify-center text-xl">
                ✉️
            </div>
        </div>
    </div>

    <!-- Recent Content Split Layout -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Recent Messages (Inbox) -->
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden flex flex-col justify-between">
            <div class="p-6 border-b border-slate-100 flex items-center justify-between">
                <h3 class="font-bold text-slate-950 text-base">Pesan Masuk Terbaru</h3>
                <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-purple-50 text-purple-700 uppercase tracking-wider">Inbox</span>
            </div>

            <div class="p-6 flex-grow">
                @if($recent_messages->isEmpty())
                    <p class="text-slate-400 text-sm text-center py-10 italic">Tidak ada pesan masuk terbaru.</p>
                @else
                    <div class="space-y-4">
                        @foreach($recent_messages as $msg)
                            <div class="p-4 rounded-xl border border-slate-100 bg-slate-50/50 space-y-1.5 text-xs">
                                <div class="flex justify-between items-center text-slate-400">
                                    <span class="font-bold text-slate-700">{{ $msg->nama }} ({{ $msg->email }})</span>
                                    <span>{{ $msg->created_at->diffForHumans() }}</span>
                                </div>
                                <p class="text-slate-500 font-light line-clamp-2 leading-relaxed">
                                    {{ $msg->pesan }}
                                </p>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="p-4 border-t border-slate-100 bg-slate-50/50 text-center">
                <a href="{{ route('admin.kontak.index') }}" class="text-xs font-bold text-blue-700 hover:text-blue-800 transition-colors">Buka Semua Pesan &rarr;</a>
            </div>
        </div>

        <!-- Recent News -->
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden flex flex-col justify-between">
            <div class="p-6 border-b border-slate-100 flex items-center justify-between">
                <h3 class="font-bold text-slate-950 text-base">Berita Terbaru</h3>
                <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-blue-50 text-blue-700 uppercase tracking-wider">News</span>
            </div>

            <div class="p-6 flex-grow">
                @if($recent_news->isEmpty())
                    <p class="text-slate-400 text-sm text-center py-10 italic">Belum ada berita yang ditulis.</p>
                @else
                    <div class="space-y-3">
                        @foreach($recent_news as $news)
                            <div class="flex items-center justify-between gap-4 border-b border-slate-100 pb-3 last:border-0 last:pb-0">
                                <div class="min-w-0">
                                    <h4 class="font-bold text-slate-800 text-xs truncate leading-snug">{{ $news->title }}</h4>
                                    <div class="text-[10px] text-slate-400 flex items-center space-x-2 mt-1">
                                        <span>📅 {{ $news->created_at->format('d M Y') }}</span>
                                        <span>•</span>
                                        <span class="text-blue-700 uppercase font-semibold">{{ $news->category }}</span>
                                    </div>
                                </div>
                                <a href="{{ route('berita.detail', $news->slug) }}" target="_blank" class="flex-shrink-0 text-xs font-semibold text-slate-500 hover:text-blue-700 transition-colors">Lihat &rarr;</a>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="p-4 border-t border-slate-100 bg-slate-50/50 text-center">
                <a href="{{ route('admin.berita.index') }}" class="text-xs font-bold text-blue-700 hover:text-blue-800 transition-colors">Kelola Semua Berita &rarr;</a>
            </div>
        </div>
    </div>
@endsection
