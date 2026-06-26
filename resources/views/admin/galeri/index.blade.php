@extends('layouts.admin')

@section('page_title', 'Kelola Galeri Sekolah')
@section('page_subtitle', 'Unggah foto kegiatan baru dan hapus dokumentasi yang sudah usang.')

@section('admin_content')
    <!-- Alert Success -->
    @if(session('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 p-4 rounded-xl text-sm font-semibold flex items-center space-x-2 shadow-sm">
            <span>✅</span>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        
        <!-- Upload Form Card (Span 4) -->
        <div class="lg:col-span-4 bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm space-y-6">
            <div>
                <h3 class="text-base font-bold text-slate-900">Unggah Foto Baru</h3>
                <p class="text-[10px] text-slate-400 mt-1">Isi formulir untuk menambahkan foto ke galeri publik.</p>
            </div>

            <form action="{{ route('admin.galeri.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                
                <!-- Image File Input -->
                <div class="space-y-1.5">
                    <label for="image" class="block text-xs font-bold uppercase tracking-wider text-slate-500">Pilih Berkas Foto</label>
                    <input type="file" name="image" id="image" required class="block w-full text-xs text-slate-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 cursor-pointer">
                    <span class="block text-[9px] text-slate-400">JPG, JPEG, PNG, GIF. Maks: 4MB.</span>
                    @error('image')
                        <span class="text-xs font-semibold text-rose-600 block">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Album -->
                <div class="space-y-1.5">
                    <label for="album" class="block text-xs font-bold uppercase tracking-wider text-slate-500">Nama Album</label>
                    <input type="text" name="album" id="album" value="{{ old('album') }}" placeholder="Contoh: Kegiatan Belajar, Pramuka, dll" class="block w-full px-3.5 py-2.5 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-600 focus:border-blue-600 outline-none text-xs bg-slate-50 focus:bg-white transition-colors">
                    @error('album')
                        <span class="text-xs font-semibold text-rose-600 block">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Caption -->
                <div class="space-y-1.5">
                    <label for="caption" class="block text-xs font-bold uppercase tracking-wider text-slate-500">Keterangan / Caption</label>
                    <textarea name="caption" id="caption" rows="3" placeholder="Tuliskan keterangan singkat tentang foto ini..." class="block w-full px-3.5 py-2.5 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-600 focus:border-blue-600 outline-none text-xs bg-slate-50 focus:bg-white transition-colors">{{ old('caption') }}</textarea>
                    @error('caption')
                        <span class="text-xs font-semibold text-rose-600 block">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Submit Button -->
                <div>
                    <button type="submit" class="w-full py-2.5 bg-blue-700 hover:bg-blue-800 text-white font-semibold rounded-xl text-xs transition-colors shadow">
                        Unggah Foto
                    </button>
                </div>
            </form>
        </div>

        <!-- Gallery List (Span 8) -->
        <div class="lg:col-span-8 space-y-6">
            <div class="flex items-center justify-between border-b border-slate-200 pb-3">
                <h3 class="text-base font-bold text-slate-900">Daftar Foto Galeri</h3>
                <span class="text-xs font-semibold text-slate-400">Total: {{ $galeris->total() }} Foto</span>
            </div>

            @if($galeris->isEmpty())
                <div class="text-center py-20 bg-white rounded-2xl border border-slate-200/80 shadow-sm text-slate-400 italic">
                    Belum ada foto yang diunggah ke galeri.
                </div>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
                    @foreach($galeris as $galeri)
                        <div class="bg-white border border-slate-200/80 rounded-2xl shadow-sm overflow-hidden flex flex-col justify-between group relative">
                            <!-- Image Container -->
                            <div class="aspect-square bg-slate-100 flex items-center justify-center relative overflow-hidden">
                                @if($galeri->image === 'default_gallery.jpg')
                                    <div class="absolute inset-0 bg-gradient-to-tr from-indigo-700 to-sky-400 flex items-center justify-center p-4 text-center">
                                        <span class="text-white/80 text-[10px] font-bold uppercase tracking-wider">{{ $galeri->album }}</span>
                                    </div>
                                @elseif($galeri->image)
                                    <img src="{{ asset('storage/' . $galeri->image) }}" alt="{{ $galeri->caption }}" class="w-full h-full object-cover">
                                @endif
                                <span class="absolute top-2.5 left-2.5 bg-slate-900/80 backdrop-blur-sm text-white text-[8px] font-bold px-2 py-0.5 rounded-full uppercase tracking-wider">
                                    {{ $galeri->album }}
                                </span>
                            </div>

                            <!-- Caption details & Actions -->
                            <div class="p-4 space-y-3 flex-grow flex flex-col justify-between">
                                <p class="text-[11px] text-slate-500 font-light line-clamp-2 leading-relaxed">
                                    {{ $galeri->caption ?? 'Dokumentasi SDN 02 Karangduren' }}
                                </p>

                                <div class="pt-2 border-t border-slate-100 flex justify-between items-center text-[9px] text-slate-400">
                                    <span>📅 {{ $galeri->created_at->format('d/m/Y') }}</span>
                                    <div class="flex items-center space-x-2">
                                        <button type="button" onclick="toggleModal('edit-modal-{{ $galeri->id }}')" class="text-blue-600 hover:text-blue-800 font-semibold uppercase tracking-wider">
                                            Edit
                                        </button>
                                        <span>•</span>
                                        <form action="{{ route('admin.galeri.destroy', $galeri->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus foto ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-rose-600 hover:text-rose-800 font-semibold uppercase tracking-wider">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Edit Modal for this gallery item -->
                        <div id="edit-modal-{{ $galeri->id }}" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4">
                            <div class="bg-white rounded-3xl border border-slate-200 shadow-2xl w-full max-w-lg p-6 sm:p-8 space-y-6 relative text-left">
                                <div class="flex justify-between items-center border-b border-slate-100 pb-3">
                                    <h3 class="font-bold text-slate-900 text-base">Edit Foto Galeri</h3>
                                    <button onclick="toggleModal('edit-modal-{{ $galeri->id }}')" class="text-slate-400 hover:text-slate-600 font-bold text-lg">×</button>
                                </div>

                                <form action="{{ route('admin.galeri.update', $galeri->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                                    @csrf
                                    @method('PUT')
                                    
                                    <!-- Current Image Preview -->
                                    <div class="space-y-1.5">
                                        <span class="block text-xs font-bold uppercase tracking-wider text-slate-500">Foto Saat Ini</span>
                                        <div class="w-full aspect-video bg-slate-100 rounded-xl overflow-hidden flex items-center justify-center border border-slate-200">
                                            @if($galeri->image === 'default_gallery.jpg')
                                                <div class="bg-gradient-to-tr from-indigo-700 to-sky-400 w-full h-full flex items-center justify-center p-4">
                                                    <span class="text-white text-xs font-bold uppercase">{{ $galeri->album }}</span>
                                                </div>
                                            @else
                                                <img src="{{ asset('storage/' . $galeri->image) }}" alt="Preview" class="w-full h-full object-cover">
                                            @endif
                                        </div>
                                    </div>

                                    <!-- Image File Input (Optional) -->
                                    <div class="space-y-1.5">
                                        <label for="edit_image_{{ $galeri->id }}" class="block text-xs font-bold uppercase tracking-wider text-slate-500">Ganti Foto (Opsional)</label>
                                        <input type="file" name="image" id="edit_image_{{ $galeri->id }}" class="block w-full text-sm text-slate-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 cursor-pointer">
                                        <span class="block text-[9px] text-slate-400">Pilih berkas baru untuk mengganti foto. Maks: 4MB.</span>
                                    </div>

                                    <!-- Album -->
                                    <div class="space-y-1.5">
                                        <label for="edit_album_{{ $galeri->id }}" class="block text-xs font-bold uppercase tracking-wider text-slate-500">Nama Album</label>
                                        <input type="text" name="album" id="edit_album_{{ $galeri->id }}" value="{{ old('album', $galeri->album) }}" required class="block w-full px-3.5 py-2.5 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-600 focus:border-blue-600 outline-none text-xs bg-slate-50 focus:bg-white transition-colors">
                                    </div>

                                    <!-- Caption -->
                                    <div class="space-y-1.5">
                                        <label for="edit_caption_{{ $galeri->id }}" class="block text-xs font-bold uppercase tracking-wider text-slate-500">Keterangan / Caption</label>
                                        <textarea name="caption" id="edit_caption_{{ $galeri->id }}" rows="3" required class="block w-full px-3.5 py-2.5 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-600 focus:border-blue-600 outline-none text-xs bg-slate-50 focus:bg-white transition-colors">{{ old('caption', $galeri->caption) }}</textarea>
                                    </div>

                                    <div class="pt-4 border-t border-slate-100 flex justify-end space-x-2 text-xs font-semibold">
                                        <button type="button" onclick="toggleModal('edit-modal-{{ $galeri->id }}')" class="px-5 py-2.5 border border-slate-200 hover:bg-slate-50 rounded-xl text-slate-700 transition-colors">Batal</button>
                                        <button type="submit" class="px-5 py-2.5 bg-blue-700 hover:bg-blue-800 text-white rounded-xl transition-colors shadow">Simpan Perubahan</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Pagination -->
                @if($galeris->hasPages())
                    <div class="pt-6 flex justify-center">
                        {{ $galeris->links() }}
                    </div>
                @endif
            @endif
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
