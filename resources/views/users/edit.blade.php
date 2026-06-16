@extends('layouts.app')

@section('title', 'Setelan Kredensial: ' . $user->nama)

@section('content')
<div class="max-w-4xl mx-auto space-y-6 flex flex-col items-center relative">
    
    <div class="w-full flex justify-between items-center mb-4">
        <h1 class="text-2xl font-bold text-slate-800 dark:text-white tracking-tight flex items-center gap-2">
            <i data-lucide="user-cog" class="w-6 h-6 text-orange-500"></i>
            Konfigurasi Akun Pengguna
        </h1>
        <a href="{{ route('users.index') }}" class="text-sm font-medium text-slate-500 hover:text-orange-600 dark:hover:text-orange-400 transition-colors flex items-center gap-1">
            <i data-lucide="arrow-left" class="w-4 h-4"></i> Batal Mengubah
        </a>
    </div>

    {{-- Info Card --}}
    <div class="w-full mb-2 p-4 bg-orange-50 dark:bg-orange-950/30 border border-orange-200 dark:border-orange-900/50 rounded-2xl flex flex-col sm:flex-row items-center sm:items-start gap-4 shadow-sm">
        <div class="w-14 h-14 rounded-[16px] bg-gradient-to-tr from-orange-400 to-amber-500 text-white flex justify-center items-center text-2xl font-black shadow-lg shadow-orange-500/20 flex-shrink-0">
            {{ substr($user->nama, 0, 1) }}
        </div>
        <div class="text-center sm:text-left">
            <h3 class="font-bold text-orange-900 dark:text-orange-100 text-lg">{{ $user->nama }}</h3>
            <p class="text-xs font-semibold text-orange-700 dark:text-orange-300 capitalize">Account Type: <span class="bg-orange-200 dark:bg-orange-800 px-2 py-0.5 rounded text-[10px] ml-1 uppercase">{{ $user->role }}</span></p>
            <p class="text-[10px] text-orange-600 dark:text-orange-400/80 mt-1">Registrasi: {{ \Carbon\Carbon::parse($user->created_at)->translatedFormat('d F Y, H:i') }}</p>
        </div>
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

        <form action="{{ route('users.update', $user->id) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pb-6 border-b border-slate-100 dark:border-slate-700/50">
                <div class="space-y-2">
                    <label for="nama" class="text-sm font-semibold text-slate-700 dark:text-slate-300">Nama Lengkap Karyawan <span class="text-red-500">*</span></label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i data-lucide="user" class="w-5 h-5 text-slate-400"></i>
                        </div>
                        <input type="text" id="nama" name="nama" value="{{ old('nama', $user->nama) }}" required
                            class="w-full pl-10 pr-4 py-3 rounded-xl border border-slate-200 dark:border-slate-600 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 focus:outline-none focus:ring-2 focus:ring-orange-500/50 transition-all font-medium">
                    </div>
                </div>

                <div class="space-y-2">
                    <label for="email" class="text-sm font-semibold text-slate-700 dark:text-slate-300">Alamat Email Akses Login <span class="text-red-500">*</span></label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i data-lucide="at-sign" class="w-4 h-4 text-slate-400"></i>
                        </div>
                        <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required
                            class="w-full pl-10 pr-4 py-3 rounded-xl border border-slate-200 dark:border-slate-600 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 focus:outline-none focus:ring-2 focus:ring-orange-500/50 transition-all font-mono text-sm">
                    </div>
                </div>
            </div>

            <div class="space-y-4 pb-6 border-b border-slate-100 dark:border-slate-700/50">
                <label class="text-sm font-semibold text-slate-700 dark:text-slate-300 block mb-2">Penyesuaian Role Sistem <span class="text-red-500">*</span></label>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4" x-data="{ selectedRole: '{{ $user->role }}' }">
                    
                    <label class="cursor-pointer relative">
                        <input type="radio" name="role" value="admin" x-model="selectedRole" class="peer sr-only" required>
                        <div class="h-full rounded-2xl border-2 border-slate-200 dark:border-slate-700 p-4 transition-all hover:bg-slate-50 dark:hover:bg-slate-800 peer-checked:border-orange-500 peer-checked:bg-orange-50 dark:peer-checked:bg-orange-500/10">
                            <div class="flex items-center gap-2 mb-2 text-slate-800 dark:text-white peer-checked:text-orange-600 dark:peer-checked:text-orange-400">
                                <i data-lucide="shield-alert" class="w-5 h-5"></i>
                                <span class="font-bold">Administrator</span>
                            </div>
                            <p class="text-[11px] text-slate-500 dark:text-slate-400 leading-relaxed font-medium">Punya otoritas merubah master/konfigurasi sistem ini kapan saja.</p>
                        </div>
                    </label>

                    <label class="cursor-pointer relative">
                        <input type="radio" name="role" value="manager" x-model="selectedRole" class="peer sr-only">
                        <div class="h-full rounded-2xl border-2 border-slate-200 dark:border-slate-700 p-4 transition-all hover:bg-slate-50 dark:hover:bg-slate-800 peer-checked:border-orange-500 peer-checked:bg-orange-50 dark:peer-checked:bg-orange-500/10">
                            <div class="flex items-center gap-2 mb-2 text-slate-800 dark:text-white peer-checked:text-orange-600 dark:peer-checked:text-orange-400">
                                <i data-lucide="briefcase" class="w-5 h-5"></i>
                                <span class="font-bold">Manajer Gudang</span>
                            </div>
                            <p class="text-[11px] text-slate-500 dark:text-slate-400 leading-relaxed font-medium">Hak pantau report / cetak resi dan analisis dashboard performa.</p>
                        </div>
                    </label>

                    <label class="cursor-pointer relative">
                        <input type="radio" name="role" value="staff" x-model="selectedRole" class="peer sr-only">
                        <div class="h-full rounded-2xl border-2 border-slate-200 dark:border-slate-700 p-4 transition-all hover:bg-slate-50 dark:hover:bg-slate-800 peer-checked:border-orange-500 peer-checked:bg-orange-50 dark:peer-checked:bg-orange-500/10">
                            <div class="flex items-center gap-2 mb-2 text-slate-800 dark:text-white peer-checked:text-orange-600 dark:peer-checked:text-orange-400">
                                <i data-lucide="boxes" class="w-5 h-5"></i>
                                <span class="font-bold">Staf Gudang</span>
                            </div>
                            <p class="text-[11px] text-slate-500 dark:text-slate-400 leading-relaxed font-medium">Karyawan harian. Mengerjakan mutasi fisik barang masuk & keluar.</p>
                        </div>
                    </label>

                </div>
            </div>

            <div class="bg-slate-50 dark:bg-slate-700/50 rounded-2xl p-5 border border-slate-200 dark:border-slate-700">
                <h4 class="font-bold text-sm text-slate-800 dark:text-white mb-4 flex items-center gap-2">
                    <i data-lucide="key" class="w-4 h-4 text-slate-400"></i> Konfigurasi Password (Abaikan bila tak ingin mereset/mengganti password)
                </h4>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="space-y-2">
                        <label for="password" class="text-xs font-semibold text-slate-500 dark:text-slate-400">Set Password Baru (*Opsional)</label>
                        <input type="password" id="password" name="password" placeholder="Min. 6 Karakter (Abaikan jika tidak ingin merubah)"
                            class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-600 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 focus:outline-none focus:ring-2 focus:ring-orange-500/50 transition-all font-mono text-sm placeholder-slate-400 dark:placeholder-slate-500">
                    </div>

                    <div class="space-y-2">
                        <label for="password_confirmation" class="text-xs font-semibold text-slate-500 dark:text-slate-400">Konfirmasi Password Baru</label>
                        <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Ulangi isi sandi baru di sini"
                            class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-600 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 focus:outline-none focus:ring-2 focus:ring-orange-500/50 transition-all font-mono text-sm placeholder-slate-400 dark:placeholder-slate-500">
                    </div>
                </div>
            </div>

            <div class="pt-4 mt-8 border-t border-slate-100 dark:border-slate-700">
                <button type="submit" class="w-full flex items-center justify-center gap-2 px-6 py-4 rounded-xl text-base tracking-wide font-bold bg-orange-600 hover:bg-orange-700 text-white shadow-xl shadow-orange-600/20 transition-all active:scale-[0.98]">
                    <i data-lucide="save" class="w-5 h-5"></i>
                    Simpan Perubahan Setelan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
