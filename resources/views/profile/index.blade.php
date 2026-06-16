@extends('layouts.app')

@section('title', 'Profil & Pengaturan')

@section('breadcrumb', 'Pengaturan Profil')

@section('content')
<div class="max-w-4xl mx-auto space-y-6 flex flex-col items-center relative">
    
    <div class="w-full flex justify-between items-center mb-4">
        <h1 class="text-2xl font-bold text-slate-800 dark:text-white tracking-tight flex items-center gap-2">
            <i data-lucide="user" class="w-6 h-6 text-emerald-500"></i>
            Profil Saya & Pengaturan
        </h1>
    </div>

    @if (session('success'))
        <div class="w-full bg-emerald-50 dark:bg-emerald-500/10 border border-emerald-200 dark:border-emerald-500/20 text-emerald-700 dark:text-emerald-400 p-4 rounded-2xl mb-2 text-sm flex items-start gap-3 shadow-inner">
            <i data-lucide="check-circle" class="w-5 h-5 mt-0.5 flex-shrink-0"></i>
            <div>
                <p class="font-bold mb-1">Berhasil</p>
                <p>{{ session('success') }}</p>
            </div>
        </div>
    @endif

    {{-- Info Card --}}
    <div class="w-full mb-2 p-6 bg-slate-900 border border-slate-800 rounded-3xl flex flex-col sm:flex-row items-center sm:items-start gap-6 shadow-xl shadow-slate-900/10 relative overflow-hidden group">
        <div class="absolute inset-0 bg-gradient-to-br from-slate-800 to-slate-900 z-0"></div>
        <div class="absolute -top-10 -right-10 w-48 h-48 bg-emerald-500/20 rounded-full blur-[80px] z-0 transition-all duration-700 group-hover:bg-emerald-500/30"></div>

        <div class="z-10 w-20 h-20 rounded-[24px] bg-gradient-to-tr from-emerald-400 to-cyan-500 text-white flex justify-center items-center text-3xl font-black shadow-lg shadow-emerald-500/30 flex-shrink-0 border-2 border-slate-700">
            {{ substr($user->nama, 0, 1) }}
        </div>
        <div class="z-10 text-center sm:text-left mt-2">
            <h3 class="font-bold text-white text-xl">{{ $user->nama }}</h3>
            <p class="text-emerald-400 font-semibold uppercase tracking-widest text-xs mt-1">{{ $user->role }}</p>
            <p class="text-[11px] text-slate-400 mt-2 font-mono"><i data-lucide="clock" class="w-3 h-3 inline-block mr-1"></i>Bergabung Sejak: {{ \Carbon\Carbon::parse($user->created_at)->translatedFormat('d F Y') }}</p>
        </div>
    </div>

    {{-- Form --}}
    <div class="w-full bg-white dark:bg-slate-800 rounded-3xl border border-slate-200 dark:border-slate-700 p-8 shadow-sm">
        @if ($errors->any())
            <div class="mb-6 p-4 rounded-xl bg-red-50 text-red-700 dark:bg-red-500/10 dark:text-red-400 border border-red-200 dark:border-red-500/20 text-sm shadow-inner">
                <div class="flex items-start gap-2">
                    <i data-lucide="alert-circle" class="w-5 h-5 flex-shrink-0 mt-0.5"></i>
                    <div>
                        <p class="font-bold mb-1">Gagal memperbarui profil:</p>
                        <ul class="list-disc pl-5 space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        @endif

        <form action="{{ route('profile.update') }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pb-6 border-b border-slate-100 dark:border-slate-700/50">
                <div class="space-y-2">
                    <label for="nama" class="text-sm font-semibold text-slate-700 dark:text-slate-300">Nama Lengkap <span class="text-red-500">*</span></label>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i data-lucide="user" class="w-5 h-5 text-slate-400 group-focus-within:text-emerald-500 transition-colors"></i>
                        </div>
                        <input type="text" id="nama" name="nama" value="{{ old('nama', $user->nama) }}" required
                            class="w-full pl-10 pr-4 py-3 rounded-xl border border-slate-200 dark:border-slate-600 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 focus:outline-none focus:ring-2 focus:ring-emerald-500/50 transition-all font-medium placeholder-slate-400 dark:placeholder-slate-500">
                    </div>
                </div>

                <div class="space-y-2">
                    <label for="email" class="text-sm font-semibold text-slate-700 dark:text-slate-300">Alamat Email <span class="text-red-500">*</span></label>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i data-lucide="at-sign" class="w-4 h-4 text-slate-400 group-focus-within:text-emerald-500 transition-colors"></i>
                        </div>
                        <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required
                            class="w-full pl-10 pr-4 py-3 rounded-xl border border-slate-200 dark:border-slate-600 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 focus:outline-none focus:ring-2 focus:ring-emerald-500/50 transition-all font-mono text-sm placeholder-slate-400 dark:placeholder-slate-500">
                    </div>
                </div>
            </div>

            <div class="bg-slate-50 dark:bg-slate-700/30 rounded-2xl p-6 border border-slate-200 dark:border-slate-700">
                <h4 class="font-bold text-sm text-slate-800 dark:text-white mb-4 flex items-center gap-2 border-b border-slate-200 dark:border-slate-700/50 pb-3">
                    <i data-lucide="key" class="w-4 h-4 text-slate-400"></i> Ganti Password Akses (Abaikan jika tidak ingin mengganti)
                </h4>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-4">
                    <div class="space-y-2 md:col-span-2">
                        <label for="current_password" class="text-xs font-semibold text-slate-500 dark:text-slate-400">Password Sistem Sat Ini</label>
                        <div class="relative group" x-data="{ showPassword: false }">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i data-lucide="lock" class="w-4 h-4 text-slate-400 group-focus-within:text-emerald-500 transition-colors"></i>
                            </div>
                            <input :type="showPassword ? 'text' : 'password'" id="current_password" name="current_password" placeholder="Diperlukan hanya jika ganti password"
                                class="w-full pl-9 pr-10 py-2.5 rounded-xl border border-slate-200 dark:border-slate-600 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 focus:outline-none focus:ring-2 focus:ring-emerald-500/50 transition-all font-mono text-sm placeholder-slate-400 dark:placeholder-slate-500">
                            <button type="button" @click="showPassword = !showPassword" class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-emerald-500 transition-colors focus:outline-none">
                                <i data-lucide="eye" class="w-4 h-4" x-show="!showPassword"></i>
                                <i data-lucide="eye-off" class="w-4 h-4" x-show="showPassword" style="display: none;"></i>
                            </button>
                        </div>
                    </div>

                    <div class="space-y-2">
                        <label for="password" class="text-xs font-semibold text-slate-500 dark:text-slate-400">Sandi Baru</label>
                        <div class="relative group" x-data="{ showPassword: false }">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i data-lucide="shield" class="w-4 h-4 text-slate-400 group-focus-within:text-emerald-500 transition-colors"></i>
                            </div>
                            <input :type="showPassword ? 'text' : 'password'" id="password" name="password" placeholder="Min. 6 Karakter"
                                class="w-full pl-9 pr-10 py-2.5 rounded-xl border border-slate-200 dark:border-slate-600 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 focus:outline-none focus:ring-2 focus:ring-emerald-500/50 transition-all font-mono text-sm placeholder-slate-400 dark:placeholder-slate-500">
                            <button type="button" @click="showPassword = !showPassword" class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-emerald-500 transition-colors focus:outline-none">
                                <i data-lucide="eye" class="w-4 h-4" x-show="!showPassword"></i>
                                <i data-lucide="eye-off" class="w-4 h-4" x-show="showPassword" style="display: none;"></i>
                            </button>
                        </div>
                    </div>

                    <div class="space-y-2">
                        <label for="password_confirmation" class="text-xs font-semibold text-slate-500 dark:text-slate-400">Konfirmasi Sandi Baru</label>
                        <div class="relative group" x-data="{ showPassword: false }">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i data-lucide="shield-check" class="w-4 h-4 text-slate-400 group-focus-within:text-emerald-500 transition-colors"></i>
                            </div>
                            <input :type="showPassword ? 'text' : 'password'" id="password_confirmation" name="password_confirmation" placeholder="Ketik ulang sandi baru"
                                class="w-full pl-9 pr-10 py-2.5 rounded-xl border border-slate-200 dark:border-slate-600 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 focus:outline-none focus:ring-2 focus:ring-emerald-500/50 transition-all font-mono text-sm placeholder-slate-400 dark:placeholder-slate-500">
                            <button type="button" @click="showPassword = !showPassword" class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-emerald-500 transition-colors focus:outline-none">
                                <i data-lucide="eye" class="w-4 h-4" x-show="!showPassword"></i>
                                <i data-lucide="eye-off" class="w-4 h-4" x-show="showPassword" style="display: none;"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="pt-4 mt-8 border-t border-slate-100 dark:border-slate-700">
                <button type="submit" class="w-full flex items-center justify-center gap-2 px-6 py-4 rounded-xl text-base tracking-wide font-bold bg-emerald-600 hover:bg-emerald-700 text-white shadow-xl shadow-emerald-500/20 transition-all active:scale-[0.98]">
                    <i data-lucide="save" class="w-5 h-5"></i>
                    Terapkan Perubahan Profil
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
