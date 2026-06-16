@extends('layouts.app')

@section('title', 'Daftarkan Staf / User Baru')

@section('content')
<div class="max-w-4xl mx-auto space-y-6 flex flex-col items-center relative">
    
    <div class="w-full flex justify-between items-center mb-4">
        <h1 class="text-2xl font-bold text-slate-800 dark:text-white tracking-tight flex items-center gap-2">
            <i data-lucide="user-plus" class="w-6 h-6 text-pink-500"></i>
            Registrasi Anggota Operasional
        </h1>
        <a href="{{ route('users.index') }}" class="text-sm font-medium text-slate-500 hover:text-pink-600 dark:hover:text-pink-400 transition-colors flex items-center gap-1">
            <i data-lucide="arrow-left" class="w-4 h-4"></i> Kembali
        </a>
    </div>

    {{-- Form --}}
    <div class="w-full bg-white dark:bg-slate-800 rounded-3xl border border-slate-200 dark:border-slate-700 p-8 shadow-sm">
        @if ($errors->any())
            <div class="mb-6 p-4 rounded-xl bg-red-50 text-red-700 dark:bg-red-500/10 dark:text-red-400 border border-red-200 dark:border-red-500/20 text-sm">
                <ul class="list-disc pl-5 space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('users.store') }}" method="POST" class="space-y-6">
            @csrf
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pb-6 border-b border-slate-100 dark:border-slate-700/50">
                <div class="space-y-2">
                    <label for="nama" class="text-sm font-semibold text-slate-700 dark:text-slate-300">Nama Lengkap Karyawan <span class="text-red-500">*</span></label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i data-lucide="user" class="w-5 h-5 text-slate-400"></i>
                        </div>
                        <input type="text" id="nama" name="nama" value="{{ old('nama') }}" required placeholder="Contoh: Rendi Pangestu"
                            class="w-full pl-10 pr-4 py-3 rounded-xl border border-slate-200 dark:border-slate-600 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 focus:outline-none focus:ring-2 focus:ring-pink-500/50 transition-all font-medium placeholder-slate-400 dark:placeholder-slate-500">
                    </div>
                </div>

                <div class="space-y-2">
                    <label for="email" class="text-sm font-semibold text-slate-700 dark:text-slate-300">Alamat Email Akses <span class="text-red-500">*</span></label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i data-lucide="at-sign" class="w-4 h-4 text-slate-400"></i>
                        </div>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" required placeholder="rendi@warehouse.local"
                            class="w-full pl-10 pr-4 py-3 rounded-xl border border-slate-200 dark:border-slate-600 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 focus:outline-none focus:ring-2 focus:ring-pink-500/50 transition-all font-mono text-sm placeholder-slate-400 dark:placeholder-slate-500">
                    </div>
                </div>
            </div>

            <div class="space-y-4 pb-6 border-b border-slate-100 dark:border-slate-700/50">
                <label class="text-sm font-semibold text-slate-700 dark:text-slate-300 block mb-2">Pilih Role / Hak Akses Dokumen <span class="text-red-500">*</span></label>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4" x-data="{ selectedRole: 'staff' }">
                    
                    <label class="cursor-pointer relative">
                        <input type="radio" name="role" value="admin" x-model="selectedRole" class="peer sr-only" required>
                        <div class="h-full rounded-2xl border-2 border-slate-200 dark:border-slate-700 p-4 transition-all hover:bg-slate-50 dark:hover:bg-slate-800 peer-checked:border-pink-500 peer-checked:bg-pink-50 dark:peer-checked:bg-pink-500/10">
                            <div class="flex items-center gap-2 mb-2 text-slate-800 dark:text-white peer-checked:text-pink-600 dark:peer-checked:text-pink-400">
                                <i data-lucide="shield-alert" class="w-5 h-5"></i>
                                <span class="font-bold">Administrator</span>
                            </div>
                            <p class="text-[11px] text-slate-500 dark:text-slate-400 font-medium leading-relaxed">Hak akses penuh mengelola semua barang, transaksi, master, user, hingga audit.</p>
                        </div>
                    </label>

                    <label class="cursor-pointer relative">
                        <input type="radio" name="role" value="manager" x-model="selectedRole" class="peer sr-only">
                        <div class="h-full rounded-2xl border-2 border-slate-200 dark:border-slate-700 p-4 transition-all hover:bg-slate-50 dark:hover:bg-slate-800 peer-checked:border-pink-500 peer-checked:bg-pink-50 dark:peer-checked:bg-pink-500/10">
                            <div class="flex items-center gap-2 mb-2 text-slate-800 dark:text-white peer-checked:text-pink-600 dark:peer-checked:text-pink-400">
                                <i data-lucide="briefcase" class="w-5 h-5"></i>
                                <span class="font-bold">Manajer Gudang</span>
                            </div>
                            <p class="text-[11px] text-slate-500 dark:text-slate-400 font-medium leading-relaxed">Hanya mengawasi. Membuat laporan, cek arsip dan approve (Read Mostly).</p>
                        </div>
                    </label>

                    <label class="cursor-pointer relative">
                        <input type="radio" name="role" value="staff" x-model="selectedRole" class="peer sr-only">
                        <div class="h-full rounded-2xl border-2 border-slate-200 dark:border-slate-700 p-4 transition-all hover:bg-slate-50 dark:hover:bg-slate-800 peer-checked:border-pink-500 peer-checked:bg-pink-50 dark:peer-checked:bg-pink-500/10">
                            <div class="flex items-center gap-2 mb-2 text-slate-800 dark:text-white peer-checked:text-pink-600 dark:peer-checked:text-pink-400">
                                <i data-lucide="boxes" class="w-5 h-5"></i>
                                <span class="font-bold">Staf Gudang</span>
                            </div>
                            <p class="text-[11px] text-slate-500 dark:text-slate-400 font-medium leading-relaxed">Petugas lapangan. Hanya bertugas melakukan entri transaksi Barang Masuk & Keluar saja.</p>
                        </div>
                    </label>

                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-4">
                <div class="space-y-2">
                    <label for="password" class="text-sm font-semibold text-slate-700 dark:text-slate-300">Password Sistem <span class="text-red-500">*</span></label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i data-lucide="lock" class="w-4 h-4 text-slate-400"></i>
                        </div>
                        <input type="password" id="password" name="password" required placeholder="Min. 6 Karakter"
                            class="w-full pl-10 pr-4 py-3 rounded-xl border border-slate-200 dark:border-slate-600 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 focus:outline-none focus:ring-2 focus:ring-pink-500/50 transition-all font-mono text-sm placeholder-slate-400 dark:placeholder-slate-500">
                    </div>
                </div>

                <div class="space-y-2">
                    <label for="password_confirmation" class="text-sm font-semibold text-slate-700 dark:text-slate-300">Ketikan Ulang Password <span class="text-red-500">*</span></label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i data-lucide="lock" class="w-4 h-4 text-slate-400"></i>
                        </div>
                        <input type="password" id="password_confirmation" name="password_confirmation" required placeholder="••••••••"
                            class="w-full pl-10 pr-4 py-3 rounded-xl border border-slate-200 dark:border-slate-600 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 focus:outline-none focus:ring-2 focus:ring-pink-500/50 transition-all font-mono text-sm placeholder-slate-400 dark:placeholder-slate-500">
                    </div>
                </div>
            </div>

            <div class="pt-4 mt-8 border-t border-slate-100 dark:border-slate-700">
                <button type="submit" class="w-full flex items-center justify-center gap-2 px-6 py-4 rounded-xl text-base tracking-wide font-bold bg-pink-600 hover:bg-pink-700 text-white shadow-xl shadow-pink-600/20 transition-all active:scale-[0.98]">
                    <i data-lucide="shield-check" class="w-5 h-5"></i>
                    Berikan Otoritas Baru
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
