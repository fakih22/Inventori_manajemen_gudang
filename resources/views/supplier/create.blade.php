@extends('layouts.app')

@section('title', 'Tambah Supplier Baru')

@section('content')
<div class="max-w-4xl mx-auto space-y-6 flex flex-col items-center">
    
    <div class="w-full flex justify-between items-center mb-4">
        <h1 class="text-2xl font-bold text-slate-800 dark:text-white tracking-tight flex items-center gap-2">
            <i data-lucide="user-plus" class="w-6 h-6 text-indigo-500"></i>
            Registrasi Mitra Supplier
        </h1>
        <a href="{{ route('supplier.index') }}" class="text-sm font-medium text-slate-500 hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors flex items-center gap-1">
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

        <form action="{{ route('supplier.store') }}" method="POST" class="space-y-6">
            @csrf
            
            <div class="space-y-4">
                <div class="space-y-2">
                    <label for="nama_supplier" class="text-sm font-semibold text-slate-700 dark:text-slate-300">Nama Perusahaan / Supplier <span class="text-red-500">*</span></label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i data-lucide="building-2" class="w-5 h-5 text-slate-400"></i>
                        </div>
                        <input type="text" id="nama_supplier" name="nama_supplier" value="{{ old('nama_supplier') }}" required placeholder="Contoh: PT. Nusantara Abadi"
                            class="w-full pl-10 pr-4 py-3 rounded-xl border border-slate-200 dark:border-slate-600 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 focus:outline-none focus:ring-2 focus:ring-indigo-500/50 transition-all font-medium placeholder-slate-400 dark:placeholder-slate-500">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 border-b border-slate-100 dark:border-slate-700/50 pb-6 pt-2">
                    <div class="space-y-2">
                        <label for="no_telepon" class="text-sm font-semibold text-slate-700 dark:text-slate-300">Nomor Telepon / WhatsApp <span class="text-red-500">*</span></label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i data-lucide="phone" class="w-4 h-4 text-slate-400"></i>
                            </div>
                            <input type="text" id="no_telepon" name="no_telepon" value="{{ old('no_telepon') }}" required placeholder="0812xxxxxxxx"
                                class="w-full pl-9 pr-4 py-3 rounded-xl border border-slate-200 dark:border-slate-600 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 focus:outline-none focus:ring-2 focus:ring-indigo-500/50 transition-all font-mono text-sm placeholder-slate-400 dark:placeholder-slate-500">
                        </div>
                    </div>
                    
                    <div class="space-y-2">
                        <label for="email" class="text-sm font-semibold text-slate-700 dark:text-slate-300">Alamat Email (Opsional)</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i data-lucide="mail" class="w-4 h-4 text-slate-400"></i>
                            </div>
                            <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="admin@perusahaan.com"
                                class="w-full pl-9 pr-4 py-3 rounded-xl border border-slate-200 dark:border-slate-600 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 focus:outline-none focus:ring-2 focus:ring-indigo-500/50 transition-all text-sm placeholder-slate-400 dark:placeholder-slate-500">
                        </div>
                    </div>
                </div>

                <div class="space-y-2">
                    <label for="alamat" class="text-sm font-semibold text-slate-700 dark:text-slate-300">Alamat Lengkap Kantor / Gudang <span class="text-red-500">*</span></label>
                    <textarea id="alamat" name="alamat" rows="3" required placeholder="Tuliskan alamat lengkap beserta kode pos..."
                        class="w-full px-4 py-3 rounded-xl border border-slate-200 dark:border-slate-600 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 focus:outline-none focus:ring-2 focus:ring-indigo-500/50 transition-all placeholder-slate-400 dark:placeholder-slate-500">{{ old('alamat') }}</textarea>
                </div>
            </div>

            <div class="pt-4 mt-8 border-t border-slate-100 dark:border-slate-700">
                <button type="submit" class="w-full flex items-center justify-center gap-2 px-6 py-4 rounded-xl text-base tracking-wide font-bold bg-indigo-600 hover:bg-indigo-700 text-white shadow-xl shadow-indigo-600/20 transition-all active:scale-[0.98]">
                    <i data-lucide="save" class="w-5 h-5"></i>
                    Simpan Profil Supplier
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
