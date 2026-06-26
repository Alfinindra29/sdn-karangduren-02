@extends('layouts.app')

@section('title', 'Profil Sekolah')

@section('content')
    <!-- Banner Header -->
    <section class="bg-gradient-to-r from-blue-900 to-indigo-800 text-white py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-4">
            <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight">Profil Sekolah</h1>
            <p class="text-slate-300 text-sm max-w-xl mx-auto">Kenal lebih dekat dengan SD Negeri 02 Karangduren, visi misi, struktur organisasi, dan tenaga pendidik kami.</p>
        </div>
    </section>

    <!-- Navigasi Profil -->
    <div class="bg-white border-b border-slate-100 sticky top-20 z-40 shadow-sm hidden sm:block">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex space-x-8 h-14 items-center text-sm font-medium text-slate-500">
                <a href="#sejarah" class="hover:text-blue-700 transition-colors py-4">Sejarah</a>
                <a href="#visimisi" class="hover:text-blue-700 transition-colors py-4">Visi & Misi</a>
                <a href="#struktur" class="hover:text-blue-700 transition-colors py-4">Struktur Organisasi</a>
                <a href="#guru" class="hover:text-blue-700 transition-colors py-4">Guru & Staf</a>
            </div>
        </div>
    </div>

    <!-- Sejarah Section -->
    <section id="sejarah" class="py-20 bg-white scroll-mt-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">

                <!-- Sejarah Text -->
                <div class="lg:col-span-7 space-y-6">

                    <div class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-blue-50 text-blue-700">
                        Sejarah Sekolah
                    </div>

                    <h2 class="text-3xl md:text-4xl font-bold text-slate-900 tracking-tight">
                        Perjalanan SD Negeri 02 Karangduren
                    </h2>

                    <div class="w-16 h-1 bg-blue-700 rounded"></div>

                    <div class="text-slate-600 leading-relaxed space-y-4 text-base">
                        {!! nl2br(e($profil->sejarah ?? 'SD Negeri 02 Karangduren didirikan pada tahun 1982 dengan komitmen tinggi untuk memajukan pendidikan tingkat dasar di wilayah Desa Karangduren. Berawal dari fasilitas kelas yang sangat sederhana, kini sekolah kami telah tumbuh menjadi salah satu sekolah berprestasi yang didukung sarana modern serta staf pengajar bersertifikasi.')) !!}
                    </div>

                </div>

                <!-- Gambar Sekolah -->
                <div class="lg:col-span-5">
                    <div class="relative overflow-hidden rounded-3xl shadow-2xl group">

                        <img
                            src="{{ asset('images/sekolah.jpg') }}"
                            alt="SD Negeri 02 Karangduren"
                            class="w-full h-[400px] object-cover transition duration-700 group-hover:scale-105">

                        <!-- Overlay -->
                        <div class="absolute inset-0 bg-gradient-to-t from-black/50 via-black/10 to-transparent"></div>

                    </div>
                </div>

            </div>

        </div>
    </section>

    <!-- Visi & Misi Section -->
    <section id="visimisi" class="py-20 bg-slate-50 border-t border-b border-slate-100 scroll-mt-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto space-y-4 mb-16">
                <div class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-amber-50 text-amber-800 border border-amber-200">
                    Falsafah Sekolah
                </div>
                <h2 class="text-3xl font-bold text-slate-900 tracking-tight">Visi, Misi & Tujuan</h2>
                <p class="text-sm text-slate-500">Nilai-nilai luhur yang memandu langkah pembelajaran kami sehari-hari.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Visi Card -->
                <div class="bg-white p-8 rounded-2xl border border-slate-100 shadow-sm space-y-6 flex flex-col justify-between">
                    <div class="space-y-4">
                        <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-700 flex items-center justify-center text-lg font-bold">👁️</div>
                        <h3 class="text-xl font-bold text-slate-900">Visi Kami</h3>
                        <p class="text-sm text-slate-600 leading-relaxed italic font-light">
                            "{{ $profil->visi ?? 'Terwujudnya Generasi yang Cerdas, Terampil, Berkarakter Mulia, dan Berwawasan Lingkungan Berlandaskan Iman dan Taqwa.' }}"
                        </p>
                    </div>
                </div>

                <!-- Misi Card -->
                <div class="bg-white p-8 rounded-2xl border border-slate-100 shadow-sm space-y-6 md:col-span-2">
                    <div class="space-y-4">
                        <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-700 flex items-center justify-center text-lg font-bold">🚀</div>
                        <h3 class="text-xl font-bold text-slate-900">Misi Sekolah</h3>
                        <div class="text-sm text-slate-600 leading-relaxed font-light space-y-2">
                            @if($profil && $profil->misi)
                                {!! nl2br(e($profil->misi)) !!}
                            @else
                                <ul class="list-decimal pl-5 space-y-2">
                                    <li>Menyelenggarakan proses pembelajaran yang inovatif dan efektif.</li>
                                    <li>Menanamkan karakter disiplin, jujur, toleran, dan cinta tanah air.</li>
                                    <li>Membiasakan budaya hidup bersih, sehat, dan peduli lingkungan.</li>
                                    <li>Meningkatkan keterampilan vokasional siswa melalui ekstrakurikuler.</li>
                                </ul>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tujuan Sekolah -->
            <div class="mt-8 bg-white p-8 rounded-2xl border border-slate-100 shadow-sm">
                <div class="space-y-4">
                    <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center text-lg font-bold">🎯</div>
                    <h3 class="text-xl font-bold text-slate-900">Tujuan Sekolah</h3>
                    <div class="text-sm text-slate-600 leading-relaxed font-light space-y-2">
                        @if($profil && $profil->tujuan)
                            {!! nl2br(e($profil->tujuan)) !!}
                        @else
                            <ul class="list-decimal pl-5 space-y-2">
                                <li>Mempersiapkan lulusan berkarakter mulia untuk melanjutkan pendidikan dasar tingkat menengah.</li>
                                <li>Mencapai keunggulan prestasi belajar baik akademik maupun non-akademik di tingkat regional.</li>
                                <li>Mengaplikasikan nilai-nilai karakter dasar bangsa dalam perilaku keseharian siswa.</li>
                            </ul>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Struktur Organisasi Section -->
    <section id="struktur" class="py-20 bg-white scroll-mt-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-12">
            <div class="max-w-2xl mx-auto space-y-3">
                <div class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-800 border border-emerald-200">
                    Tata Kelola
                </div>
                <h2 class="text-3xl font-bold text-slate-900 tracking-tight">Struktur Organisasi</h2>
                <p class="text-slate-500 text-sm">Bagan susunan kepengurusan dan manajemen SD Negeri 02 Karangduren.</p>
            </div>

            <div class="max-w-4xl mx-auto bg-slate-50 p-6 sm:p-10 rounded-3xl border border-slate-200 shadow-inner flex items-center justify-center">
                @if($profil && $profil->struktur_organisasi_image)
                    <img src="{{ asset('storage/' . $profil->struktur_organisasi_image) }}" alt="Struktur Organisasi" class="max-w-full h-auto rounded-xl shadow-md border border-slate-200 bg-white">
                @else
                    <!-- Beautiful modern bagan placeholder using CSS grid instead of raw image -->
                    <div class="w-full text-center space-y-8 py-6">
                        <!-- Kepala Sekolah -->
                        <div class="flex justify-center">
                            <div class="bg-blue-900 text-white px-6 py-3.5 rounded-xl shadow-md border border-blue-900 w-64">
                                <span class="block text-xs uppercase font-bold text-blue-200">Kepala Sekolah</span>
                                <span class="block text-sm font-semibold mt-1">Drs. H. Mulyono, M.Pd</span>
                            </div>
                        </div>

                        <!-- Hub Garis -->
                        <div class="w-0.5 h-8 bg-slate-300 mx-auto"></div>

                        <!-- Komite Sekolah & Tata Usaha -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 max-w-2xl mx-auto relative">
                            <div class="bg-white text-slate-800 px-6 py-3.5 rounded-xl shadow border border-slate-200 w-64 mx-auto">
                                <span class="block text-xs uppercase font-bold text-slate-400">Komite Sekolah</span>
                                <span class="block text-sm font-semibold text-slate-700 mt-1">H. Supardi</span>
                            </div>
                            <div class="bg-white text-slate-800 px-6 py-3.5 rounded-xl shadow border border-slate-200 w-64 mx-auto">
                                <span class="block text-xs uppercase font-bold text-slate-400">Kepala Tata Usaha</span>
                                <span class="block text-sm font-semibold text-slate-700 mt-1">Dewi Lestari, S.E</span>
                            </div>
                        </div>

                        <div class="w-0.5 h-8 bg-slate-300 mx-auto"></div>

                        <!-- Dewan Guru & Siswa -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 max-w-2xl mx-auto">
                            <div class="bg-emerald-700 text-white px-6 py-3.5 rounded-xl shadow border border-emerald-700 w-64 mx-auto">
                                <span class="block text-xs uppercase font-bold text-emerald-200">Dewan Pendidik</span>
                                <span class="block text-sm font-semibold mt-1">Para Guru Kelas & Mapel</span>
                            </div>
                            <div class="bg-amber-600 text-white px-6 py-3.5 rounded-xl shadow border border-amber-600 w-64 mx-auto">
                                <span class="block text-xs uppercase font-bold text-amber-200">Siswa & Siswi</span>
                                <span class="block text-sm font-semibold mt-1">Kelas I - VI</span>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </section>

    <!-- Guru & Staf Section -->
    <section id="guru" class="py-20 bg-slate-50 border-t border-slate-100 scroll-mt-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-12">
            <div class="max-w-2xl mx-auto space-y-3">
                <div class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-blue-50 text-blue-700 border border-blue-100">
                    Tenaga Pendidik
                </div>
                <h2 class="text-3xl font-bold text-slate-900 tracking-tight">Dewan Guru & Staf Sekolah</h2>
                <p class="text-slate-500 text-sm">Profil para pengajar profesional yang mendampingi proses belajar anak Anda.</p>
            </div>

            <!-- Grid Guru -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                <!-- Guru 1 (Kepala Sekolah) -->
                <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm hover:shadow-md transition-shadow text-center space-y-4">
                    <div class="w-24 h-24 rounded-full bg-slate-100 mx-auto flex items-center justify-center text-4xl">👨‍🏫</div>
                    <div>
                        <h4 class="font-bold text-slate-900 text-base">Drs. H. Mulyono, M.Pd</h4>
                        <p class="text-xs text-blue-700 font-semibold mt-1">Kepala Sekolah</p>
                    </div>
                    <p class="text-xs text-slate-400">NIP. 19680312 199303 1 004</p>
                </div>

                <!-- Guru 2 -->
                <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm hover:shadow-md transition-shadow text-center space-y-4">
                    <div class="w-24 h-24 rounded-full bg-slate-100 mx-auto flex items-center justify-center text-4xl">👩‍🏫</div>
                    <div>
                        <h4 class="font-bold text-slate-900 text-base">Sri Wahyuni, S.Pd</h4>
                        <p class="text-xs text-blue-700 font-semibold mt-1">Guru Kelas I (Wali Kelas)</p>
                    </div>
                    <p class="text-xs text-slate-400">NIP. 19741022 199903 2 001</p>
                </div>

                <!-- Guru 3 -->
                <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm hover:shadow-md transition-shadow text-center space-y-4">
                    <div class="w-24 h-24 rounded-full bg-slate-100 mx-auto flex items-center justify-center text-4xl">👨‍🏫</div>
                    <div>
                        <h4 class="font-bold text-slate-900 text-base">Ahmad Fauzi, S.Pd</h4>
                        <p class="text-xs text-blue-700 font-semibold mt-1">Guru Kelas II (Wali Kelas)</p>
                    </div>
                    <p class="text-xs text-slate-400">NIP. 19850204 201101 1 002</p>
                </div>

                <!-- Guru 4 -->
                <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm hover:shadow-md transition-shadow text-center space-y-4">
                    <div class="w-24 h-24 rounded-full bg-slate-100 mx-auto flex items-center justify-center text-4xl">👩‍🏫</div>
                    <div>
                        <h4 class="font-bold text-slate-900 text-base">Rina Kartika, S.Pd</h4>
                        <p class="text-xs text-blue-700 font-semibold mt-1">Guru Kelas III (Wali Kelas)</p>
                    </div>
                    <p class="text-xs text-slate-400">NIP. 19890615 201503 2 003</p>
                </div>

                <!-- Guru 5 -->
                <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm hover:shadow-md transition-shadow text-center space-y-4">
                    <div class="w-24 h-24 rounded-full bg-slate-100 mx-auto flex items-center justify-center text-4xl">👨‍🏫</div>
                    <div>
                        <h4 class="font-bold text-slate-900 text-base">Bambang Hermawan, S.Pd</h4>
                        <p class="text-xs text-blue-700 font-semibold mt-1">Guru Kelas IV (Wali Kelas)</p>
                    </div>
                    <p class="text-xs text-slate-400">NIP. 19781109 200501 1 003</p>
                </div>

                <!-- Guru 6 -->
                <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm hover:shadow-md transition-shadow text-center space-y-4">
                    <div class="w-24 h-24 rounded-full bg-slate-100 mx-auto flex items-center justify-center text-4xl">👩‍🏫</div>
                    <div>
                        <h4 class="font-bold text-slate-900 text-base">Dewanti Lestari, S.Pd.SD</h4>
                        <p class="text-xs text-blue-700 font-semibold mt-1">Guru Kelas V (Wali Kelas)</p>
                    </div>
                    <p class="text-xs text-slate-400">NIP. 19820512 200801 2 005</p>
                </div>

                <!-- Guru 7 -->
                <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm hover:shadow-md transition-shadow text-center space-y-4">
                    <div class="w-24 h-24 rounded-full bg-slate-100 mx-auto flex items-center justify-center text-4xl">👨‍🏫</div>
                    <div>
                        <h4 class="font-bold text-slate-900 text-base">Haryo Tejo, S.Pd</h4>
                        <p class="text-xs text-blue-700 font-semibold mt-1">Guru Kelas VI (Wali Kelas)</p>
                    </div>
                    <p class="text-xs text-slate-400">NIP. 19800728 200604 1 001</p>
                </div>

                <!-- Guru 8 -->
                <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm hover:shadow-md transition-shadow text-center space-y-4">
                    <div class="w-24 h-24 rounded-full bg-slate-100 mx-auto flex items-center justify-center text-4xl">👩‍🏫</div>
                    <div>
                        <h4 class="font-bold text-slate-900 text-base">Maria Ulfa, S.Pd.I</h4>
                        <p class="text-xs text-blue-700 font-semibold mt-1">Guru Agama Islam</p>
                    </div>
                    <p class="text-xs text-slate-400">NIP. 19870912 201402 2 002</p>
                </div>
            </div>
        </div>
    </section>
@endsection
