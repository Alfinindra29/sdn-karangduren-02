@extends('layouts.admin')

@section('page_title', 'Hubungi Kami - Pesan Masuk')
@section('page_subtitle', 'Membaca dan mengelola pesan masuk dari formulir kontak website.')

@section('admin_content')
    <!-- Alert Success -->
    @if(session('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 p-4 rounded-xl text-sm font-semibold flex items-center space-x-2 shadow-sm">
            <span>✅</span>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <!-- Messages Container -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 text-[10px] uppercase font-bold text-slate-500 border-b border-slate-200">
                        <th class="p-5">Pengirim</th>
                        <th class="p-5">Kontak</th>
                        <th class="p-5">Isi Pesan</th>
                        <th class="p-5">Tanggal Masuk</th>
                        <th class="p-5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs font-medium text-slate-700">
                    @forelse($kontaks as $k)
                        <tr class="hover:bg-slate-50/50 transition-colors">
                            <td class="p-5 font-bold text-slate-900">
                                {{ $k->nama }}
                            </td>
                            <td class="p-5 text-slate-500 font-normal">
                                {{ $k->email }}
                            </td>
                            <td class="p-5 text-slate-600 max-w-md font-light leading-relaxed whitespace-pre-line">
                                {{ $k->pesan }}
                            </td>
                            <td class="p-5 text-slate-400 font-normal">
                                {{ $k->created_at->format('d M Y H:i') }}
                            </td>
                            <td class="p-5 text-right">
                                <form action="{{ route('admin.kontak.destroy', $k->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus pesan ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-3 py-1.5 bg-rose-50 text-rose-700 hover:bg-rose-100 rounded-lg transition-colors font-semibold">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="p-10 text-center text-slate-400 italic">
                                Belum ada pesan masuk dari pengunjung website.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($kontaks->hasPages())
            <div class="p-5 border-t border-slate-100 flex justify-center bg-slate-50/50">
                {{ $kontaks->links() }}
            </div>
        @endif
    </div>
@endsection
