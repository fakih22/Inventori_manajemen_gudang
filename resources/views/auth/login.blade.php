<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="antialiased" x-data="{ darkMode: localStorage.getItem('darkMode') === 'true' }" :class="{ 'dark': darkMode }">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - WMS Pro (Warehouse Management System)</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Vite Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <!-- Alpine JS -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body class="font-jakarta bg-slate-50 dark:bg-slate-900 text-slate-800 dark:text-slate-100 min-h-screen flex items-center justify-center p-4 transition-colors duration-300">

    {{-- Dark Mode Toggle --}}
    <button @click="darkMode = !darkMode; localStorage.setItem('darkMode', darkMode)" 
            class="absolute top-6 right-6 p-3 rounded-2xl bg-white dark:bg-slate-800 shadow-lg border border-slate-200 dark:border-slate-700 text-slate-500 hover:text-orange-500 transition-all z-50">
        <i data-lucide="moon" class="w-5 h-5 transition-transform" x-show="!darkMode"></i>
        <i data-lucide="sun" class="w-5 h-5 transition-transform text-orange-400" x-show="darkMode" style="display: none;"></i>
    </button>

    {{-- Main Container --}}
    <div class="w-full max-w-5xl flex flex-col md:flex-row bg-white dark:bg-slate-800 rounded-[2rem] shadow-2xl overflow-hidden border border-slate-200 dark:border-slate-700 relative">
        
        {{-- Background Glow --}}
        <div class="absolute -top-32 -left-32 w-96 h-96 bg-emerald-500/20 dark:bg-emerald-500/10 rounded-full blur-[80px] pointer-events-none"></div>
        <div class="absolute -bottom-32 -right-32 w-96 h-96 bg-blue-500/20 dark:bg-blue-500/10 rounded-full blur-[80px] pointer-events-none"></div>

        {{-- Left Side: Branding / Banner --}}
        <div class="hidden md:flex flex-col justify-between w-1/2 p-12 bg-slate-900 text-white relative overflow-hidden group">
            <div class="absolute inset-0 bg-gradient-to-br from-slate-800 to-slate-900 z-0"></div>
            
            {{-- Abstract Shapes --}}
            <div class="absolute top-10 right-10 w-64 h-64 bg-emerald-500/30 rounded-full blur-[100px] z-0 group-hover:bg-emerald-500/40 transition-all duration-700"></div>
            <div class="absolute bottom-10 left-10 w-48 h-48 bg-orange-500/30 rounded-full blur-[80px] z-0 group-hover:bg-orange-500/40 transition-all duration-700"></div>

            <div class="relative z-10">
                <div class="w-16 h-16 bg-gradient-to-br from-emerald-400 to-emerald-600 rounded-2xl shadow-xl flex justify-center items-center backdrop-blur-sm mb-6 border border-emerald-300/30">
                    <i data-lucide="boxes" class="text-white w-8 h-8"></i>
                </div>
                <h1 class="text-4xl font-extrabold tracking-tight mb-4">LaporanGudang<span class="text-emerald-400 text-5xl">.</span></h1>
                <p class="text-slate-300 text-lg leading-relaxed max-w-sm">Kelola inventaris, stok masuk dan keluar, serta pembukuan laporan dengan mudah melalui satu panel terpadu.</p>
            </div>
            
            <div class="relative z-10 flex items-center gap-3 bg-slate-800/50 backdrop-blur-md border border-slate-700 p-4 rounded-2xl w-max">
                <div class="flex -space-x-3">
                    <div class="w-10 h-10 rounded-full bg-slate-700 border-2 border-slate-800 flex items-center justify-center"><i data-lucide="shield-check" class="text-emerald-400 w-5 h-5"></i></div>
                    <div class="w-10 h-10 rounded-full bg-slate-700 border-2 border-slate-800 flex items-center justify-center"><i data-lucide="lock" class="text-blue-400 w-5 h-5"></i></div>
                </div>
                <div>
                    <p class="text-sm font-bold text-white leading-tight">Secure Access</p>
                    <p class="text-[11px] text-slate-400">Enkripsi E2E</p>
                </div>
            </div>
        </div>

        {{-- Right Side: Login Form --}}
        <div class="w-full md:w-1/2 p-8 sm:p-12 lg:p-16 flex flex-col justify-center relative z-10 bg-white/50 dark:bg-slate-800/50 backdrop-blur-xl">
            <div class="md:hidden flex items-center gap-3 mb-8">
                <div class="w-10 h-10 bg-gradient-to-br from-emerald-400 to-emerald-600 rounded-xl shadow flex justify-center items-center">
                    <i data-lucide="boxes" class="text-white w-5 h-5"></i>
                </div>
                <h1 class="text-2xl font-bold tracking-tight text-slate-900 dark:text-white">LaporanGudang</h1>
            </div>

            <div class="mb-10 text-center md:text-left">
                <h2 class="text-3xl font-extrabold text-slate-900 dark:text-white tracking-tight">Selamat Datang!</h2>
                <p class="text-slate-500 dark:text-slate-400 mt-2 font-medium text-sm">Masuk ke sistem kontrol untuk memulai.</p>
            </div>

            @if ($errors->any())
                <div class="bg-red-50 dark:bg-red-500/10 border border-red-200 dark:border-red-500/20 text-red-700 dark:text-red-400 p-4 rounded-2xl mb-6 text-sm flex items-start gap-3 shadow-inner">
                    <i data-lucide="alert-circle" class="w-5 h-5 mt-0.5 flex-shrink-0"></i>
                    <div>
                        <p class="font-bold mb-1">Terjadi Kesalahan:</p>
                        <ul class="list-disc pl-4 space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="space-y-6">
                @csrf
                
                {{-- Email --}}
                <div class="space-y-2">
                    <label for="email" class="text-sm font-bold text-slate-700 dark:text-slate-300">Email</label>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <i data-lucide="mail" class="w-5 h-5 text-slate-400 group-focus-within:text-emerald-500 transition-colors"></i>
                        </div>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                            class="w-full pl-11 pr-4 py-3.5 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-2xl text-sm font-medium text-slate-900 dark:text-white placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-emerald-500/50 transition-all duration-300 shadow-sm"
                            placeholder="Masukan Email">
                    </div>
                </div>

                {{-- Password --}}
                <div class="space-y-2" x-data="{ showPassword: false }">
                    <div class="flex items-center justify-between">
                        <label for="password" class="text-sm font-bold text-slate-700 dark:text-slate-300">Password</label>
                    </div>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <i data-lucide="lock" class="w-5 h-5 text-slate-400 group-focus-within:text-emerald-500 transition-colors"></i>
                        </div>
                        <input id="password" :type="showPassword ? 'text' : 'password'" name="password" required
                            class="w-full pl-11 pr-12 py-3.5 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-2xl text-sm font-medium text-slate-900 dark:text-white placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-emerald-500/50 transition-all duration-300 shadow-sm"
                            placeholder="Masukan password">
                        <button type="button" @click="showPassword = !showPassword" class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 hover:text-emerald-500 transition-colors focus:outline-none p-1 rounded-md">
                            <i data-lucide="eye" class="w-4.5 h-4.5" x-show="!showPassword"></i>
                            <i data-lucide="eye-off" class="w-4.5 h-4.5" x-show="showPassword" style="display: none;"></i>
                        </button>
                    </div>
                </div>

                {{-- Remember Me --}}
                <div class="flex items-center">
                    <input id="remember" type="checkbox" name="remember" class="w-4 h-4 text-emerald-600 bg-slate-100 border-slate-300 rounded focus:ring-emerald-500 dark:focus:ring-emerald-600 dark:ring-offset-slate-800 focus:ring-2 dark:bg-slate-700 dark:border-slate-600 cursor-pointer">
                    <label for="remember" class="ml-2 text-sm font-medium text-slate-600 dark:text-slate-400 select-none cursor-pointer">Biarkan saya tetap masuk</label>
                </div>

                {{-- Submit Button --}}
                <button type="submit" class="w-full flex items-center justify-center gap-2 py-4 px-6 rounded-2xl bg-slate-900 dark:bg-emerald-600 hover:bg-slate-800 dark:hover:bg-emerald-700 text-white text-sm font-bold shadow-xl shadow-slate-900/20 dark:shadow-emerald-600/30 transition-all duration-300 active:scale-[0.98]">
                    Masuk<i data-lucide="arrow-right" class="w-4 h-4"></i>
                </button>
            </form>
            
            <div class="mt-8 text-center text-xs text-slate-500 dark:text-slate-400 font-medium">
                &copy; {{ date('Y') }} WMS Pro. All rights reserved. Hubungi Dept. IT untuk bantuan otorisasi.
            </div>
        </div>
    </div>

    <script>
        // Initialize Lucide Icons
        lucide.createIcons();
    </script>
</body>
</html>
