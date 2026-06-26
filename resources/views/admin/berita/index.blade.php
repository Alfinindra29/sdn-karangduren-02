@extends('layouts.admin')

@section('page_title', 'Kelola Berita Sekolah')
@section('page_subtitle', 'Tulis, perbarui, dan hapus artikel atau berita kegiatan sekolah.')

@section('admin_content')
    <!-- Actions and Messages -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 flex-wrap">
        <a href="{{ route('admin.berita.create') }}" class="inline-flex items-center justify-center px-5 py-2.5 bg-blue-700 hover:bg-blue-800 text-white font-semibold rounded-xl text-sm transition-colors shadow">
            ➕ Tambah Berita Baru
        </a>
    </div>

    <!-- Alert Success -->
    @if(session('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 p-4 rounded-xl text-sm font-semibold flex items-center space-x-2 shadow-sm">
            <span>✅</span>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <!-- News Table -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 text-[10px] uppercase font-bold text-slate-500 border-b border-slate-200">
                        <th class="p-5">Foto</th>
                        <th class="p-5">Judul</th>
                        <th class="p-5">Kategori</th>
                        <th class="p-5">Penulis</th>
                        <th class="p-5">Tanggal</th>
                        <th class="p-5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs font-medium text-slate-700">
                    @forelse($beritas as $berita)
                        <tr class="hover:bg-slate-50/50 transition-colors">
                            <td class="p-5">
                                <div class="w-16 h-12 rounded-lg bg-slate-100 border border-slate-200/60 overflow-hidden flex items-center justify-center relative">
                                    @if($berita->thumbnail)
                                        <img src="{{ asset('storage/' . $berita->thumbnail) }}" alt="{{ $berita->title }}" class="w-full h-full object-cover">
                                    @else
                                        <span class="text-[10px] text-slate-400 font-bold uppercase">{{ substr($berita->category, 0, 3) }}</span>
                                    @endif
                                </div>
                            </td>
                            <td class="p-5 max-w-xs font-bold text-slate-900 truncate">
                                {{ $berita->title }}
                            </td>
                            <td class="p-5">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-blue-50 text-blue-700 uppercase tracking-wider">
                                    {{ $berita->category }}
                                </span>
                            </td>
                            <td class="p-5">
                                {{ $berita->author }}
                            </td>
                            <td class="p-5 text-slate-500 font-normal">
                                {{ $berita->created_at->format('d M Y') }}
                            </td>
                            <td class="p-5">
                                <div class="flex items-center justify-end space-x-2">
                                    <a href="{{ route('berita.detail', $berita->slug) }}" target="_blank" class="px-3 py-1.5 border border-slate-200 text-slate-600 hover:bg-slate-50 rounded-lg transition-colors font-semibold">
                                        Lihat
                                    </a>
                                    <a href="{{ route('admin.berita.edit', $berita->id) }}" class="px-3 py-1.5 bg-blue-50 text-blue-700 hover:bg-blue-100 rounded-lg transition-colors font-semibold">
                                        Edit
                                    </a>
                                    <form action="{{ route('admin.berita.destroy', $berita->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus berita ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-3 py-1.5 bg-rose-50 text-rose-700 hover:bg-rose-100 rounded-lg transition-colors font-semibold">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="p-10 text-center text-slate-400 italic">
                                Belum ada berita yang diterbitkan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($beritas->hasPages())
            <div class="p-5 border-t border-slate-100 flex justify-center bg-slate-50/50">
                {{ $beritas->links() }}
            </div>
        @endif
    </div>
@endsection
