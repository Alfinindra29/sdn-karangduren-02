<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Login Admin - SDN 02 Karangduren</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@600;700&display=swap" rel="stylesheet">

    <!-- Tailwind & Vite Assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
        h1, h2 {
            font-family: 'Poppins', sans-serif;
        }
    </style>
</head>
<body class="bg-slate-900 min-h-screen flex items-center justify-center p-4 relative overflow-hidden">
    <!-- Decorative background blobs -->
    <div class="absolute -top-40 -left-40 w-96 h-96 bg-blue-600 rounded-full filter blur-3xl opacity-20"></div>
    <div class="absolute -bottom-40 -right-40 w-96 h-96 bg-sky-500 rounded-full filter blur-3xl opacity-20"></div>

    <div class="w-full max-w-md bg-slate-800 border border-slate-700/50 rounded-3xl p-8 sm:p-10 shadow-2xl relative z-10 space-y-8">
        <!-- Logo Header -->
        <div class="text-center space-y-3">
            <div class="w-14 h-14 bg-gradient-to-tr from-blue-600 to-sky-400 text-white font-bold text-xl rounded-2xl flex items-center justify-center mx-auto shadow-lg shadow-blue-500/20">
                SDN
            </div>
            <h1 class="text-2xl font-bold text-white tracking-tight">Login Portal Admin</h1>
            <p class="text-xs text-slate-400 max-w-xs mx-auto">Silakan masuk menggunakan kredensial email sekolah yang telah terdaftar.</p>
        </div>

        <!-- Validation errors -->
        @if ($errors->any())
            <div class="bg-rose-950/50 border border-rose-800 text-rose-200 p-4 rounded-xl text-xs font-semibold space-y-1">
                <span class="block font-bold text-rose-300">Login gagal:</span>
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Form -->
        <form action="{{ route('admin.login') }}" method="POST" class="space-y-6">
            @csrf
            <!-- Email -->
            <div class="space-y-2">
                <label for="email" class="block text-xs font-bold uppercase tracking-wider text-slate-400">Alamat Email</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-500 text-sm">✉️</span>
                    <input type="email" name="email" id="email" value="{{ old('email') }}" required placeholder="nama@gmail.com" class="block w-full pl-10 pr-4 py-3 bg-slate-900 border border-slate-700 rounded-xl focus:ring-2 focus:ring-blue-600 focus:border-blue-600 outline-none text-white text-sm transition-all placeholder-slate-600">
                </div>
            </div>

            <!-- Password -->
            <div class="space-y-2">
                <label for="password" class="block text-xs font-bold uppercase tracking-wider text-slate-400">Kata Sandi</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-500 text-sm">🔒</span>
                    <input type="password" name="password" id="password" required placeholder="••••••••" class="block w-full pl-10 pr-4 py-3 bg-slate-900 border border-slate-700 rounded-xl focus:ring-2 focus:ring-blue-600 focus:border-blue-600 outline-none text-white text-sm transition-all placeholder-slate-600">
                </div>
            </div>

            <!-- Remember Me & Back to Web -->
            <div class="flex items-center justify-between text-xs">
                <label class="flex items-center text-slate-400 font-medium cursor-pointer">
                    <input type="checkbox" name="remember" class="w-4 h-4 bg-slate-900 border border-slate-700 rounded text-blue-600 focus:ring-blue-600 focus:ring-offset-slate-800 mr-2 cursor-pointer">
                    Ingat Saya
                </label>
                <a href="{{ route('home') }}" class="text-blue-400 hover:text-blue-300 font-semibold transition-colors">
                    &larr; Kembali ke Website
                </a>
            </div>

            <!-- Login Button -->
            <div>
                <button type="submit" class="w-full py-3.5 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white font-semibold rounded-xl text-sm transition-all shadow-lg shadow-blue-500/10 active:scale-[0.98]">
                    Masuk Sekarang
                </button>
            </div>
        </form>
    </div>
</body>
</html>
