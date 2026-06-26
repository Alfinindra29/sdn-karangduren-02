@extends('layouts.admin')

@section('page_title', 'Kelola Pengumuman Sekolah')
@section('page_subtitle', 'Terbitkan informasi resmi, jadwal libur, agenda rapat, dll.')

@section('admin_content')
    <!-- Actions and Messages -->
    <div class="flex justify-between items-center gap-4">
        <button onclick="toggleModal('create-modal')" class="px-5 py-2.5 bg-blue-700 hover:bg-blue-800 text-white font-semibold rounded-xl text-sm transition-colors shadow">
            ➕ Tambah Pengumuman Baru
        </button>
    </div>

    <!-- Alert Success -->
    @if(session('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 p-4 rounded-xl text-sm font-semibold flex items-center space-x-2 shadow-sm">
            <span>✅</span>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <!-- Table List -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 text-[10px] uppercase font-bold text-slate-500 border-b border-slate-200">
                        <th class="p-5">Judul</th>
                        <th class="p-5">Konten Ringkas</th>
                        <th class="p-5">Tanggal</th>
                        <th class="p-5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs font-medium text-slate-700">
                    @forelse($pengumumans as $p)
                        <tr class="hover:bg-slate-50/50 transition-colors">
                            <td class="p-5 font-bold text-slate-900 max-w-xs truncate">
                                {{ $p->title }}
                            </td>
                            <td class="p-5 text-slate-500 max-w-sm truncate font-normal">
                                {{ strip_tags($p->content) }}
                            </td>
                            <td class="p-5 text-slate-400 font-normal">
                                {{ $p->created_at->format('d M Y H:i') }}
                            </td>
                            <td class="p-5">
                                <div class="flex items-center justify-end space-x-2">
                                    <button onclick="toggleModal('edit-modal-{{ $p->id }}')" class="px-3 py-1.5 bg-blue-50 text-blue-700 hover:bg-blue-100 rounded-lg transition-colors font-semibold">
                                        Edit
                                    </button>
                                    <form action="{{ route('admin.pengumuman.destroy', $p->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus pengumuman ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-3 py-1.5 bg-rose-50 text-rose-700 hover:bg-rose-100 rounded-lg transition-colors font-semibold">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>

                        <!-- Edit Modal for this announcement -->
                        <div id="edit-modal-{{ $p->id }}" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4">
                            <div class="bg-white rounded-3xl border border-slate-200 shadow-2xl w-full max-w-lg p-6 sm:p-8 space-y-6 relative">
                                <div class="flex justify-between items-center border-b border-slate-100 pb-3">
                                    <h3 class="font-bold text-slate-900 text-base">Edit Pengumuman</h3>
                                    <button onclick="toggleModal('edit-modal-{{ $p->id }}')" class="text-slate-400 hover:text-slate-600 font-bold text-lg">×</button>
                                </div>

                                <form action="{{ route('admin.pengumuman.update', $p->id) }}" method="POST" class="space-y-4">
                                    @csrf
                                    @method('PUT')
                                    <div class="space-y-1.5">
                                        <label for="edit_title_{{ $p->id }}" class="block text-xs font-bold uppercase tracking-wider text-slate-500">Judul Pengumuman</label>
                                        <input type="text" name="title" id="edit_title_{{ $p->id }}" value="{{ old('title', $p->title) }}" required class="block w-full px-3.5 py-2.5 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-600 focus:border-blue-600 outline-none text-xs bg-slate-50 focus:bg-white transition-colors">
                                    </div>
                                    <div class="space-y-1.5">
                                        <label for="edit_content_{{ $p->id }}" class="block text-xs font-bold uppercase tracking-wider text-slate-500">Isi Pengumuman</label>
                                        <textarea name="content" id="edit_content_{{ $p->id }}" rows="6" required class="block w-full px-3.5 py-2.5 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-600 focus:border-blue-600 outline-none text-xs bg-slate-50 focus:bg-white transition-colors">{{ old('content', $p->content) }}</textarea>
                                    </div>

                                    <div class="pt-4 border-t border-slate-100 flex justify-end space-x-2 text-xs font-semibold">
                                        <button type="button" onclick="toggleModal('edit-modal-{{ $p->id }}')" class="px-5 py-2.5 border border-slate-200 hover:bg-slate-50 rounded-xl text-slate-700 transition-colors">Batal</button>
                                        <button type="submit" class="px-5 py-2.5 bg-blue-700 hover:bg-blue-800 text-white rounded-xl transition-colors shadow">Simpan</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    @empty
                        <tr>
                            <td colspan="4" class="p-10 text-center text-slate-400 italic">
                                Belum ada pengumuman yang diterbitkan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($pengumumans->hasPages())
            <div class="p-5 border-t border-slate-100 flex justify-center bg-slate-50/50">
                {{ $pengumumans->links() }}
            </div>
        @endif
    </div>

    <!-- Create Modal -->
    <div id="create-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4">
        <div class="bg-white rounded-3xl border border-slate-200 shadow-2xl w-full max-w-lg p-6 sm:p-8 space-y-6 relative">
            <div class="flex justify-between items-center border-b border-slate-100 pb-3">
                <h3 class="font-bold text-slate-900 text-base">Buat Pengumuman Baru</h3>
                <button onclick="toggleModal('create-modal')" class="text-slate-400 hover:text-slate-600 font-bold text-lg">×</button>
            </div>

            <form action="{{ route('admin.pengumuman.store') }}" method="POST" class="space-y-4">
                @csrf
                <div class="space-y-1.5">
                    <label for="title" class="block text-xs font-bold uppercase tracking-wider text-slate-500">Judul Pengumuman</label>
                    <input type="text" name="title" id="title" value="{{ old('title') }}" required placeholder="Masukkan judul pengumuman baru..." class="block w-full px-3.5 py-2.5 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-600 focus:border-blue-600 outline-none text-xs bg-slate-50 focus:bg-white transition-colors">
                </div>
                <div class="space-y-1.5">
                    <label for="content" class="block text-xs font-bold uppercase tracking-wider text-slate-500">Isi Pengumuman</label>
                    <textarea name="content" id="content" rows="6" required placeholder="Tuliskan isi pengumuman detail di sini..." class="block w-full px-3.5 py-2.5 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-600 focus:border-blue-600 outline-none text-xs bg-slate-50 focus:bg-white transition-colors">{{ old('content') }}</textarea>
                </div>

                <div class="pt-4 border-t border-slate-100 flex justify-end space-x-2 text-xs font-semibold">
                    <button type="button" onclick="toggleModal('create-modal')" class="px-5 py-2.5 border border-slate-200 hover:bg-slate-50 rounded-xl text-slate-700 transition-colors">Batal</button>
                    <button type="submit" class="px-5 py-2.5 bg-blue-700 hover:bg-blue-800 text-white rounded-xl transition-colors shadow">Terbitkan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Toggle Script -->
    <script>
        function toggleModal(id) {
            const modal = document.getElementById(id);
            if (modal) {
                modal.classList.toggle('hidden');
            }
        }
    </script>
@endsection
