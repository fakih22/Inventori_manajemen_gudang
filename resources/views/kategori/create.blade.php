@extends('layouts.app')

@section('title', 'Tambah Kategori')

@section('content')
<div class="max-w-4xl mx-auto space-y-6 flex flex-col items-center">
    
    <div class="w-full flex justify-between items-center mb-4">
        <h1 class="text-2xl font-bold text-slate-800 dark:text-white tracking-tight flex items-center gap-2">
            <i data-lucide="tags" class="w-6 h-6 text-emerald-500"></i>
            Tambah Kategori Baru
        </h1>
        <a href="{{ route('kategori.index') }}" class="text-sm font-medium text-slate-500 hover:text-emerald-600 dark:hover:text-emerald-400 transition-colors flex items-center gap-1">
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

        <form action="{{ route('kategori.store') }}" method="POST" class="space-y-6">
            @csrf
            
            <div class="space-y-2">
                <label for="nama_kategori" class="text-sm font-semibold text-slate-700 dark:text-slate-300">Nama Kategori <span class="text-red-500">*</span></label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i data-lucide="tag" class="w-5 h-5 text-slate-400"></i>
                    </div>
                    <input type="text" id="nama_kategori" name="nama_kategori" value="{{ old('nama_kategori') }}" required placeholder="Contoh: Material Bangunan"
                        class="w-full pl-10 pr-4 py-3 rounded-xl border border-slate-200 dark:border-slate-600 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 focus:outline-none focus:ring-2 focus:ring-emerald-500/50 transition-all font-medium placeholder-slate-400 dark:placeholder-slate-500">
                </div>
            </div>

            <div class="space-y-2">
                <label for="keterangan" class="text-sm font-semibold text-slate-700 dark:text-slate-300">Keterangan (Opsional)</label>
                <textarea id="keterangan" name="keterangan" rows="4" placeholder="Tuliskan keterangan detail kategori ini..."
                    class="w-full px-4 py-3 rounded-xl border border-slate-200 dark:border-slate-600 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 focus:outline-none focus:ring-2 focus:ring-emerald-500/50 transition-all placeholder-slate-400 dark:placeholder-slate-500">{{ old('keterangan') }}</textarea>
            </div>

            <div class="pt-4 border-t border-slate-100 dark:border-slate-700">
                <button type="submit" class="w-full flex items-center justify-center gap-2 px-6 py-3 rounded-xl text-sm font-bold bg-emerald-600 hover:bg-emerald-700 text-white shadow-lg shadow-emerald-600/20 transition-all active:scale-[0.98]">
                    <i data-lucide="save" class="w-4 h-4"></i>
                    Simpan Kategori Baru
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
