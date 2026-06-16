@extends('layouts.app')

@section('title', 'Edit Kategori: ' . $kategori->nama_kategori)

@section('content')
<div class="max-w-4xl mx-auto space-y-6 flex flex-col items-center">
    
    <div class="w-full flex justify-between items-center mb-4">
        <h1 class="text-2xl font-bold text-slate-800 dark:text-white tracking-tight flex items-center gap-2">
            <i data-lucide="edit-3" class="w-6 h-6 text-orange-500"></i>
            Edit Kategori
        </h1>
        <a href="{{ route('kategori.index') }}" class="text-sm font-medium text-slate-500 hover:text-orange-600 dark:hover:text-orange-400 transition-colors flex items-center gap-1">
            <i data-lucide="arrow-left" class="w-4 h-4"></i> Kembali
        </a>
    </div>

    {{-- Form --}}
    <div class="w-full bg-white dark:bg-slate-800 rounded-3xl border border-slate-200 dark:border-slate-700 p-8 shadow-sm relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-br from-orange-500/5 to-transparent pointer-events-none"></div>

        @if ($errors->any())
            <div class="mb-6 p-4 rounded-xl bg-red-50 text-red-700 dark:bg-red-500/10 dark:text-red-400 border border-red-200 dark:border-red-500/20 text-sm relative z-10">
                <ul class="list-disc pl-5 space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('kategori.update', $kategori->id) }}" method="POST" class="space-y-6 relative z-10">
            @csrf
            @method('PUT')
            
            <div class="space-y-2">
                <label for="nama_kategori" class="text-sm font-semibold text-slate-700 dark:text-slate-300">Nama Kategori <span class="text-red-500">*</span></label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i data-lucide="tag" class="w-5 h-5 text-slate-400"></i>
                    </div>
                    <input type="text" id="nama_kategori" name="nama_kategori" value="{{ old('nama_kategori', $kategori->nama_kategori) }}" required 
                        class="w-full pl-10 pr-4 py-3 rounded-xl border border-slate-200 dark:border-slate-600 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 focus:outline-none focus:ring-2 focus:ring-orange-500/50 transition-all font-medium">
                </div>
            </div>

            <div class="space-y-2">
                <label for="keterangan" class="text-sm font-semibold text-slate-700 dark:text-slate-300">Keterangan (Opsional)</label>
                <textarea id="keterangan" name="keterangan" rows="4" 
                    class="w-full px-4 py-3 rounded-xl border border-slate-200 dark:border-slate-600 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 focus:outline-none focus:ring-2 focus:ring-orange-500/50 transition-all">{{ old('keterangan', $kategori->keterangan) }}</textarea>
            </div>

            <div class="pt-4 border-t border-slate-100 dark:border-slate-700 flex gap-3">
                <button type="submit" class="flex-1 flex items-center justify-center gap-2 px-6 py-3 rounded-xl text-sm font-bold bg-orange-600 hover:bg-orange-700 text-white shadow-lg shadow-orange-600/20 transition-all active:scale-[0.98]">
                    <i data-lucide="check-circle" class="w-4 h-4"></i>
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
