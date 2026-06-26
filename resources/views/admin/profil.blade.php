@extends('layouts.admin')

@section('page_title', 'Kelola Profil Sekolah')
@section('page_subtitle', 'Edit informasi sejarah, visi misi, tujuan, dan struktur organisasi sekolah.')

@section('admin_content')
    <!-- Alert Success -->
    @if(session('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 p-4 rounded-xl text-sm font-semibold flex items-center space-x-2 shadow-sm">
            <span>✅</span>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <!-- Form Container -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 sm:p-8">
        <form action="{{ route('admin.profil.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            
            <!-- Sejarah -->
            <div class="space-y-2">
                <label for="sejarah" class="block text-xs font-bold uppercase tracking-wider text-slate-500">Sejarah Sekolah</label>
                <textarea name="sejarah" id="sejarah" rows="6" required class="block w-full px-4 py-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-600 focus:border-blue-600 outline-none text-sm bg-slate-50 focus:bg-white transition-colors" placeholder="Masukkan sejarah lengkap sekolah...">{{ old('sejarah', $profil->sejarah) }}</textarea>
                @error('sejarah')
                    <span class="text-xs font-semibold text-rose-600 block">{{ $message }}</span>
                @enderror
            </div>

            <!-- Visi & Misi Grid -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Visi -->
                <div class="space-y-2">
                    <label for="visi" class="block text-xs font-bold uppercase tracking-wider text-slate-500">Visi Sekolah</label>
                    <textarea name="visi" id="visi" rows="5" required class="block w-full px-4 py-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-600 focus:border-blue-600 outline-none text-sm bg-slate-50 focus:bg-white transition-colors" placeholder="Tuliskan visi sekolah...">{{ old('visi', $profil->visi) }}</textarea>
                    @error('visi')
                        <span class="text-xs font-semibold text-rose-600 block">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Misi -->
                <div class="space-y-2">
                    <label for="misi" class="block text-xs font-bold uppercase tracking-wider text-slate-500">Misi Sekolah</label>
                    <textarea name="misi" id="misi" rows="5" required class="block w-full px-4 py-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-600 focus:border-blue-600 outline-none text-sm bg-slate-50 focus:bg-white transition-colors" placeholder="Tuliskan poin-poin misi sekolah (pisahkan dengan baris baru)...">{{ old('misi', $profil->misi) }}</textarea>
                    @error('misi')
                        <span class="text-xs font-semibold text-rose-600 block">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <!-- Tujuan -->
            <div class="space-y-2">
                <label for="tujuan" class="block text-xs font-bold uppercase tracking-wider text-slate-500">Tujuan Sekolah</label>
                <textarea name="tujuan" id="tujuan" rows="5" required class="block w-full px-4 py-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-600 focus:border-blue-600 outline-none text-sm bg-slate-50 focus:bg-white transition-colors" placeholder="Tuliskan poin-poin tujuan sekolah (pisahkan dengan baris baru)...">{{ old('tujuan', $profil->tujuan) }}</textarea>
                @error('tujuan')
                    <span class="text-xs font-semibold text-rose-600 block">{{ $message }}</span>
                @enderror
            </div>

<!-- Struktur Organisasi Gambar -->
<div class="space-y-4 pt-4 border-t border-slate-100">
    <div class="space-y-2">
        <label for="struktur_organisasi_image" class="block text-xs font-bold uppercase tracking-wider text-slate-500">
            Gambar Bagan Struktur Organisasi
        </label>

        <input type="file"
               name="struktur_organisasi_image"
               id="struktur_organisasi_image"
               class="block w-full text-sm text-slate-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 cursor-pointer">

        <span class="block text-[10px] text-slate-400">
            Format yang didukung: JPG, JPEG, PNG, GIF. Ukuran file maksimal: 2MB.
        </span>

        @error('struktur_organisasi_image')
            <span class="text-xs font-semibold text-rose-600 block">
                {{ $message }}
            </span>
        @enderror
    </div>

        @if($profil->struktur_organisasi_image)
            <div class="space-y-3">
                <span class="block text-xs font-bold text-slate-400">
                    Gambar Saat Ini:
                </span>

                <div class="p-4 border border-slate-200 rounded-xl max-w-md bg-slate-50">
                    <img src="{{ asset('storage/' . $profil->struktur_organisasi_image) }}"
                        alt="Struktur Organisasi"
                        class="max-w-full h-auto rounded-lg shadow-sm border border-slate-200 bg-white">
                </div>

                <button type="submit"
                        name="hapus_struktur"
                        value="1"
                        class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg text-sm">
                    Hapus Gambar
                </button>
            </div>
        @endif
    </div>

            <!-- Submit Button -->
            <div class="pt-6 border-t border-slate-100 flex justify-end">
                <button type="submit" class="px-6 py-3 bg-blue-700 hover:bg-blue-800 text-white font-semibold rounded-xl text-sm transition-colors shadow">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
@endsection
