@extends('layouts.app')

@section('title', 'Hubungi Kami')

@section('content')
    <!-- Banner Header -->
    <section class="bg-gradient-to-r from-blue-900 to-indigo-800 text-white py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-4">
            <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight">Hubungi Kami</h1>
            <p class="text-slate-300 text-sm max-w-xl mx-auto">Ada pertanyaan atau butuh bantuan informasi? Silakan hubungi kami melalui formulir atau kontak di bawah ini.</p>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">
                
                <!-- Contact Info & Map (Span 5) -->
                <div class="lg:col-span-5 space-y-8">
                    <!-- Info Cards -->
                    <div class="bg-white p-8 rounded-3xl border border-slate-100 shadow-sm space-y-6">
                        <h2 class="text-xl font-bold text-slate-900">Kontak Sekolah</h2>
                        
                        <ul class="space-y-6 text-sm">
                            <li class="flex items-start">
                                <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-700 flex items-center justify-center mr-4 flex-shrink-0 text-lg">
                                    📍
                                </div>
                                <div class="space-y-1">
                                    <span class="font-bold text-slate-900 block">Alamat Lengkap</span>
                                    <span class="text-slate-500 leading-relaxed block font-light">Jl. Raya Kuncen, Karangduren, Kec. Tengaran, Kabupaten Semarang, Jawa Tengah 65162</span>
                                </div>
                            </li>

                            <li class="flex items-start">
                                <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-700 flex items-center justify-center mr-4 flex-shrink-0 text-lg">
                                    📞
                                </div>
                                <div class="space-y-1">
                                    <span class="font-bold text-slate-900 block">Telepon Kantor</span>
                                    <span class="text-slate-500 leading-relaxed block font-light">(0341) 123456</span>
                                </div>
                            </li>

                            <li class="flex items-start">
                                <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center mr-4 flex-shrink-0 text-lg">
                                    ✉️
                                </div>
                                <div class="space-y-1">
                                    <span class="font-bold text-slate-900 block">Email Resmi</span>
                                    <span class="text-slate-500 leading-relaxed block font-light">info@sdn02karangduren.sch.id</span>
                                </div>
                            </li>
                        </ul>
                    </div>

                    <!-- Google Map Mock / Iframe -->
                    <div class="w-full aspect-[4/3] rounded-3xl overflow-hidden shadow-sm border border-slate-100 bg-slate-100 relative">
                        <!-- Real standard Google Map Iframe -->
                        <iframe 
                            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3956.643595911878!2d110.51790217028241!3d-7.393773056448247!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e7a70a0b3d743a9%3A0xb87c17cafb8bb22c!2s2nd%20State%20Elementary%20School%2C%20Karangduren!5e0!3m2!1sen!2sid!4v1782240999270!5m2!1sen!2sid" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                            width="100%"
                            height="100%"
                            style="border:0;"
                            allowfullscreen=""
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"
                            title="Peta Lokasi SDN 02 Karangduren">
                        ></iframe>
                    </div>
                </div>

                <!-- Contact Message Form (Span 7) -->
                <div class="lg:col-span-7 bg-white p-8 sm:p-10 rounded-3xl border border-slate-100 shadow-sm space-y-6">
                    <h2 class="text-xl font-bold text-slate-900">Kirim Pesan</h2>
                    <p class="text-sm text-slate-500">Kirimkan pesan Anda langsung ke pengelola/admin sekolah. Kami akan membalas via email atau kontak yang dicantumkan.</p>

                    <!-- Alert Success -->
                    @if(session('success'))
                        <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 p-4 rounded-xl text-sm font-semibold flex items-center space-x-2">
                            <span>✅</span>
                            <span>{{ session('success') }}</span>
                        </div>
                    @endif

                    <!-- Alert Errors -->
                    @if($errors->any())
                        <div class="bg-rose-50 border border-rose-200 text-rose-800 p-4 rounded-xl text-sm font-semibold space-y-1">
                            <span class="block font-bold">Terjadi kesalahan:</span>
                            <ul class="list-disc pl-5 text-xs font-medium">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <!-- Form -->
                    <form action="{{ route('kontak.store') }}" method="POST" class="space-y-6">
                        @csrf
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                            <!-- Nama -->
                            <div class="space-y-2">
                                <label for="nama" class="block text-xs font-bold uppercase tracking-wider text-slate-500">Nama Lengkap</label>
                                <input type="text" name="nama" id="nama" value="{{ old('nama') }}" required class="block w-full px-4 py-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-600 focus:border-blue-600 outline-none text-sm bg-slate-50 focus:bg-white transition-colors">
                            </div>
                            
                            <!-- Email -->
                            <div class="space-y-2">
                                <label for="email" class="block text-xs font-bold uppercase tracking-wider text-slate-500">Alamat Email</label>
                                <input type="email" name="email" id="email" value="{{ old('email') }}" required class="block w-full px-4 py-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-600 focus:border-blue-600 outline-none text-sm bg-slate-50 focus:bg-white transition-colors">
                            </div>
                        </div>

                        <!-- Pesan -->
                        <div class="space-y-2">
                            <label for="pesan" class="block text-xs font-bold uppercase tracking-wider text-slate-500">Isi Pesan</label>
                            <textarea name="pesan" id="pesan" rows="6" required placeholder="Tuliskan pertanyaan atau aspirasi Anda di sini..." class="block w-full px-4 py-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-600 focus:border-blue-600 outline-none text-sm bg-slate-50 focus:bg-white transition-colors">{{ old('pesan') }}</textarea>
                        </div>

                        <!-- Submit Button -->
                        <div>
                            <button type="submit" class="w-full sm:w-auto inline-flex items-center justify-center px-8 py-3.5 bg-blue-700 hover:bg-blue-800 text-white font-semibold rounded-xl text-sm transition-colors shadow">
                                Kirim Pesan
                            </button>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </section>
@endsection
