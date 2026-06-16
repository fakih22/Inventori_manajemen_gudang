@extends('layouts.app')

@section('title', 'Tambah Barang')

@section('content')
<div class="max-w-4xl mx-auto space-y-6 flex flex-col items-center">
    
    <div class="w-full flex justify-between items-center mb-4">
        <h1 class="text-2xl font-bold text-slate-800 dark:text-white tracking-tight flex items-center gap-2">
            <i data-lucide="package-plus" class="w-6 h-6 text-emerald-500"></i>
            Registrasi Barang Baru
        </h1>
        <a href="{{ route('barang.index') }}" class="text-sm font-medium text-slate-500 hover:text-emerald-600 dark:hover:text-emerald-400 transition-colors flex items-center gap-1">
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

        <form action="{{ route('barang.store') }}" method="POST" class="space-y-6">
            @csrf
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                {{-- Kiri --}}
                <div class="space-y-6">
                    <div class="space-y-2">
                        <label for="kode_barang" class="text-sm font-semibold text-slate-700 dark:text-slate-300">Kode Barang <span class="text-red-500">*</span></label>
                        <input type="text" id="kode_barang" name="kode_barang" value="{{ old('kode_barang') }}" required placeholder="Contoh: BRG-1025"
                            class="w-full px-4 py-3 font-mono rounded-xl border border-slate-200 dark:border-slate-600 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 focus:outline-none focus:ring-2 focus:ring-emerald-500/50 transition-all uppercase placeholder:normal-case shadow-inner placeholder-slate-400 dark:placeholder-slate-500">
                        <p class="text-[11px] text-slate-500">Digunakan untuk barcode scanner. Harus unik.</p>
                    </div>

                    <div class="space-y-2">
                        <label for="nama_barang" class="text-sm font-semibold text-slate-700 dark:text-slate-300">Nama Barang Lengkap <span class="text-red-500">*</span></label>
                        <input type="text" id="nama_barang" name="nama_barang" value="{{ old('nama_barang') }}" required placeholder="Contoh: Semen Portland 50kg"
                            class="w-full px-4 py-3 rounded-xl border border-slate-200 dark:border-slate-600 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 focus:outline-none focus:ring-2 focus:ring-emerald-500/50 transition-all font-medium placeholder-slate-400 dark:placeholder-slate-500">
                    </div>

                    <div class="space-y-2">
                        <label for="kategori_id" class="text-sm font-semibold text-slate-700 dark:text-slate-300">Kategori <span class="text-red-500">*</span></label>
                        <select id="kategori_id" name="kategori_id" required class="w-full px-4 py-3 rounded-xl border border-slate-200 dark:border-slate-600 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 focus:outline-none focus:ring-2 focus:ring-emerald-500/50 transition-all">
                            <option value="" disabled selected>Pilih Kategori Barang</option>
                            @foreach ($kategoris as $kategori)
                                <option value="{{ $kategori->id }}" {{ old('kategori_id') == $kategori->id ? 'selected' : '' }}>{{ $kategori->nama_kategori }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                {{-- Kanan --}}
                <div class="space-y-6">
                    <div class="grid grid-cols-2 gap-4">
                        <div class="space-y-2">
                            <label for="satuan" class="text-sm font-semibold text-slate-700 dark:text-slate-300">Unit Satuan <span class="text-red-500">*</span></label>
                            <input type="text" id="satuan" name="satuan" value="{{ old('satuan') }}" required placeholder="pcs, sak, dus..."
                                class="w-full px-4 py-3 rounded-xl border border-slate-200 dark:border-slate-600 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 focus:outline-none focus:ring-2 focus:ring-emerald-500/50 transition-all placeholder-slate-400 dark:placeholder-slate-500">
                        </div>
                        <div class="space-y-2">
                            <label for="stok_minimum" class="text-sm font-semibold text-slate-700 dark:text-slate-300">Stok Min (Warning) <span class="text-red-500">*</span></label>
                            <input type="number" id="stok_minimum" name="stok_minimum" value="{{ old('stok_minimum', 10) }}" required min="0"
                                class="w-full px-4 py-3 rounded-xl border border-slate-200 dark:border-slate-600 bg-white dark:bg-slate-900 text-slate-800 dark:text-orange-400 focus:outline-none focus:ring-2 focus:ring-emerald-500/50 transition-all font-mono shadow-inner font-bold text-orange-600">
                        </div>
                    </div>

                    <div class="space-y-2">
                        <label for="harga_beli" class="text-sm font-semibold text-slate-700 dark:text-slate-300">Harga Beli Satuan (Rp) <span class="text-red-500">*</span></label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <span class="font-bold text-slate-400">Rp</span>
                            </div>
                            <input type="number" id="harga_beli" name="harga_beli" value="{{ old('harga_beli') }}" required min="0" step="100" placeholder="50000"
                                class="w-full pl-12 pr-4 py-3 rounded-xl border border-slate-200 dark:border-slate-600 bg-white dark:bg-slate-900 text-slate-800 dark:text-emerald-400 focus:outline-none focus:ring-2 focus:ring-emerald-500/50 transition-all font-mono font-bold text-lg text-emerald-600 placeholder-slate-400 dark:placeholder-slate-500">
                        </div>
                    </div>

                    {{-- Informasi Stok Awal (Sekali input saat create) --}}
                    <div class="p-5 rounded-2xl bg-blue-50 dark:bg-blue-500/10 border border-blue-100 dark:border-blue-500/20 space-y-4 shadow-inner">
                        <div class="flex items-center gap-2">
                            <i data-lucide="info" class="w-5 h-5 text-blue-500"></i>
                            <h3 class="font-bold text-blue-800 dark:text-blue-300 text-sm">Informasi Stok Awal</h3>
                        </div>
                        
                        <div class="grid grid-cols-2 gap-4">
                            <div class="space-y-2">
                                <label for="gudang_id" class="text-xs font-bold uppercase tracking-wider text-blue-700 dark:text-blue-400">Penempatan Gudang <span class="text-red-500">*</span></label>
                                <select id="gudang_id" name="gudang_id" required class="w-full px-3 py-2 text-sm rounded-lg border border-blue-200 dark:border-blue-500/30 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 focus:outline-none focus:ring-2 focus:ring-blue-500/50 transition-all">
                                    <option value="" disabled selected>Pilih Gudang</option>
                                    @foreach ($gudangs as $gudang)
                                        <option value="{{ $gudang->id }}" {{ old('gudang_id') == $gudang->id ? 'selected' : '' }}>{{ $gudang->nama_gudang }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="space-y-2">
                                <label for="stok_awal" class="text-xs font-bold uppercase tracking-wider text-blue-700 dark:text-blue-400">Jumlah Stok <span class="text-red-500">*</span></label>
                                <input type="number" id="stok_awal" name="stok_awal" value="{{ old('stok_awal', 0) }}" required min="0"
                                    class="w-full px-3 py-2 text-sm rounded-lg border border-blue-200 dark:border-blue-500/30 bg-white dark:bg-slate-900 text-slate-800 dark:text-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-500/50 transition-all font-mono font-bold text-lg text-blue-600 text-right">
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            <div class="pt-6 border-t border-slate-100 dark:border-slate-700">
                <button type="submit" class="w-full flex items-center justify-center gap-2 px-6 py-4 rounded-xl text-base font-bold tracking-wide bg-emerald-600 hover:bg-emerald-700 text-white shadow-xl shadow-emerald-600/20 transition-all active:scale-[0.98]">
                    <i data-lucide="check-square" class="w-5 h-5"></i>
                    Daftarkan Barang
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
