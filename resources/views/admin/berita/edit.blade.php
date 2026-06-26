@extends('layouts.admin')

@section('page_title', 'Edit Berita')
@section('page_subtitle', 'Perbarui konten berita sekolah.')

@section('admin_content')
    <!-- Back Button -->
    <div class="mb-4">
        <a href="{{ route('admin.berita.index') }}" class="text-xs font-bold text-slate-500 hover:text-blue-700 transition-colors inline-flex items-center space-x-1">
            <span>&larr;</span>
            <span>Kembali ke Daftar Berita</span>
        </a>
    </div>

    <!-- Form Container -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 sm:p-8">
        <form action="{{ route('admin.berita.update', $berita->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- Title -->
            <div class="space-y-2">
                <label for="title" class="block text-xs font-bold uppercase tracking-wider text-slate-500">Judul Berita</label>
                <input type="text" name="title" id="title" value="{{ old('title', $berita->title) }}" required class="block w-full px-4 py-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-600 focus:border-blue-600 outline-none text-sm bg-slate-50 focus:bg-white transition-colors">
                @error('title')
                    <span class="text-xs font-semibold text-rose-600 block">{{ $message }}</span>
                @enderror
            </div>

            <!-- Category & Author Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <!-- Category -->
                <div class="space-y-2">
                    <label for="category" class="block text-xs font-bold uppercase tracking-wider text-slate-500">Kategori</label>
                    <input type="text" name="category" id="category" value="{{ old('category', $berita->category) }}" required class="block w-full px-4 py-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-600 focus:border-blue-600 outline-none text-sm bg-slate-50 focus:bg-white transition-colors">
                    @error('category')
                        <span class="text-xs font-semibold text-rose-600 block">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Author -->
                <div class="space-y-2">
                    <label for="author" class="block text-xs font-bold uppercase tracking-wider text-slate-500">Penulis</label>
                    <input type="text" name="author" id="author" value="{{ old('author', $berita->author) }}" required class="block w-full px-4 py-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-600 focus:border-blue-600 outline-none text-sm bg-slate-50 focus:bg-white transition-colors">
                    @error('author')
                        <span class="text-xs font-semibold text-rose-600 block">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <!-- Thumbnail Upload & Preview -->
            <div class="space-y-4">
                <div class="space-y-2">
                    <label for="thumbnail" class="block text-xs font-bold uppercase tracking-wider text-slate-500">Foto Sampul (Thumbnail)</label>
                    <input type="file" name="thumbnail" id="thumbnail" class="block w-full text-sm text-slate-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 cursor-pointer">
                    <span class="block text-[10px] text-slate-400">Pilih berkas baru jika ingin mengganti sampul. Format: JPG, JPEG, PNG, GIF. Maksimal: 2MB.</span>
                    @error('thumbnail')
                        <span class="text-xs font-semibold text-rose-600 block">{{ $message }}</span>
                    @enderror
                </div>

                @if($berita->thumbnail)
                    <div class="space-y-2">
                        <span class="block text-xs font-bold text-slate-400">Sampul Saat Ini:</span>
                        <div class="w-40 h-28 border border-slate-200 rounded-xl overflow-hidden bg-slate-50">
                            <img src="{{ asset('storage/' . $berita->thumbnail) }}" alt="Thumbnail Berita" class="w-full h-full object-cover">
                        </div>
                    </div>
                @endif
            </div>

            <!-- Content -->
            <div class="space-y-2">
                <label for="content" class="block text-xs font-bold uppercase tracking-wider text-slate-500">Isi Berita</label>
                <textarea name="content" id="content" rows="12" required class="block w-full px-4 py-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-600 focus:border-blue-600 outline-none text-sm bg-slate-50 focus:bg-white transition-colors">{{ old('content', $berita->content) }}</textarea>
                @error('content')
                    <span class="text-xs font-semibold text-rose-600 block">{{ $message }}</span>
                @enderror
            </div>

            <!-- Actions -->
            <div class="pt-6 border-t border-slate-100 flex justify-end space-x-2">
                <a href="{{ route('admin.berita.index') }}" class="px-6 py-3 border border-slate-200 hover:bg-slate-50 font-semibold rounded-xl text-sm transition-colors flex items-center justify-center text-slate-700">
                    Batal
                </a>
                <button type="submit" class="px-6 py-3 bg-blue-700 hover:bg-blue-800 text-white font-semibold rounded-xl text-sm transition-colors shadow">
                    Perbarui Berita
                </button>
            </div>
        </form>
    </div>
@endsection
