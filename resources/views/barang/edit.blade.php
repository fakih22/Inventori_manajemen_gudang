@extends('layouts.app')

@section('title', 'Edit Barang: ' . $barang->kode_barang)

@section('content')
<div class="max-w-4xl mx-auto space-y-6 flex flex-col items-center">
    
    <div class="w-full flex justify-between items-center mb-4">
        <h1 class="text-2xl font-bold text-slate-800 dark:text-white tracking-tight flex items-center gap-2">
            <i data-lucide="edit" class="w-6 h-6 text-orange-500"></i>
            Edit Informasi Barang
        </h1>
        <a href="{{ route('barang.index') }}" class="text-sm font-medium text-slate-500 hover:text-orange-600 dark:hover:text-orange-400 transition-colors flex items-center gap-1">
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

        {{-- Note Warning Box --}}
        <div class="mb-8 p-4 bg-orange-50 dark:bg-orange-500/10 border border-orange-200 dark:border-orange-500/20 rounded-xl flex items-start gap-3 shadow-inner">
            <i data-lucide="alert-triangle" class="w-5 h-5 text-orange-500 flex-shrink-0 mt-0.5"></i>
            <div>
                <p class="text-sm font-bold text-orange-800 dark:text-orange-400">Peringatan Mode Edit Master</p>
                <p class="text-xs text-orange-600 dark:text-orange-300 mt-1">Mengubah harga beli hanya akan berdampak pada transaksi masa depan. Perubahan nilai inventaris tidak akan memengaruhi laporan masa lalu agar audit tetap presisi.</p>
            </div>
        </div>

        <form action="{{ route('barang.update', $barang->id) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                {{-- Kiri --}}
                <div class="space-y-6">
                    <div class="space-y-2">
                        <label for="kode_barang" class="text-sm font-semibold text-slate-700 dark:text-slate-300">Kode Barang <span class="text-red-500">*</span></label>
                        <input type="text" id="kode_barang" name="kode_barang" value="{{ old('kode_barang', $barang->kode_barang) }}" required 
                            class="w-full px-4 py-3 font-mono rounded-xl border border-slate-200 dark:border-slate-600 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 focus:outline-none focus:ring-2 focus:ring-orange-500/50 transition-all uppercase placeholder:normal-case shadow-inner">
                    </div>

                    <div class="space-y-2">
                        <label for="nama_barang" class="text-sm font-semibold text-slate-700 dark:text-slate-300">Nama Barang Lengkap <span class="text-red-500">*</span></label>
                        <input type="text" id="nama_barang" name="nama_barang" value="{{ old('nama_barang', $barang->nama_barang) }}" required 
                            class="w-full px-4 py-3 rounded-xl border border-slate-200 dark:border-slate-600 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 focus:outline-none focus:ring-2 focus:ring-orange-500/50 transition-all font-medium">
                    </div>

                    <div class="space-y-2">
                        <label for="kategori_id" class="text-sm font-semibold text-slate-700 dark:text-slate-300">Kategori <span class="text-red-500">*</span></label>
                        <select id="kategori_id" name="kategori_id" required class="w-full px-4 py-3 rounded-xl border border-slate-200 dark:border-slate-600 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 focus:outline-none focus:ring-2 focus:ring-orange-500/50 transition-all">
                            @foreach ($kategoris as $kategori)
                                <option value="{{ $kategori->id }}" {{ old('kategori_id', $barang->kategori_id) == $kategori->id ? 'selected' : '' }}>{{ $kategori->nama_kategori }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                {{-- Kanan --}}
                <div class="space-y-6">
                    <div class="grid grid-cols-2 gap-4">
                        <div class="space-y-2">
                            <label for="satuan" class="text-sm font-semibold text-slate-700 dark:text-slate-300">Unit Satuan <span class="text-red-500">*</span></label>
                            <input type="text" id="satuan" name="satuan" value="{{ old('satuan', $barang->satuan) }}" required 
                                class="w-full px-4 py-3 rounded-xl border border-slate-200 dark:border-slate-600 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 focus:outline-none focus:ring-2 focus:ring-orange-500/50 transition-all">
                        </div>
                        <div class="space-y-2">
                            <label for="stok_minimum" class="text-sm font-semibold text-slate-700 dark:text-slate-300">Stok Min <span class="text-red-500">*</span></label>
                            <input type="number" id="stok_minimum" name="stok_minimum" value="{{ old('stok_minimum', $barang->stok_minimum) }}" required min="0" 
                                class="w-full px-4 py-3 rounded-xl border border-slate-200 dark:border-slate-600 bg-white dark:bg-slate-900 text-slate-800 dark:text-orange-400 focus:outline-none focus:ring-2 focus:ring-orange-500/50 transition-all font-mono font-bold text-orange-600">
                        </div>
                    </div>

                    <div class="space-y-2">
                        <label for="harga_beli" class="text-sm font-semibold text-slate-700 dark:text-slate-300">Harga Beli Satuan (Rp) <span class="text-red-500">*</span></label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <span class="font-bold text-slate-400">Rp</span>
                            </div>
                            <input type="number" id="harga_beli" name="harga_beli" value="{{ old('harga_beli', explode('.', $barang->harga_beli)[0]) }}" required min="0" step="1" 
                                class="w-full pl-12 pr-4 py-3 rounded-xl border border-slate-200 dark:border-slate-600 bg-white dark:bg-slate-900 text-slate-800 dark:text-emerald-400 focus:outline-none focus:ring-2 focus:ring-orange-500/50 transition-all font-mono font-bold text-lg text-emerald-600">
                        </div>
                    </div>
                </div>
            </div>

            <div class="pt-6 mt-6 border-t border-slate-100 dark:border-slate-700">
                <button type="submit" class="w-full flex items-center justify-center gap-2 px-6 py-4 rounded-xl text-base font-bold tracking-wide bg-orange-600 hover:bg-orange-700 text-white shadow-xl shadow-orange-600/20 transition-all active:scale-[0.98]">
                    <i data-lucide="check-circle" class="w-5 h-5"></i>
                    Simpan Pembaruan Master
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
