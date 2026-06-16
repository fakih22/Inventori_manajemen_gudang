@extends('layouts.app')

@section('title', 'Detail Barang: ' . $barang->kode_barang)

@section('content')
<div class="max-w-6xl mx-auto space-y-6">
    
    <div class="flex justify-between items-center mb-4">
        <h1 class="text-2xl font-bold text-slate-800 dark:text-white tracking-tight flex items-center gap-2">
            <i data-lucide="package" class="w-7 h-7 text-blue-500"></i>
            Detail Informasi Barang
        </h1>
        <div class="flex items-center gap-3">
            <a href="{{ route('barang.edit', $barang->id) }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-semibold bg-orange-100 dark:bg-orange-500/20 text-orange-700 dark:text-orange-400 border border-orange-200 dark:border-orange-500/30 hover:bg-orange-200 dark:hover:bg-orange-500/30 transition-colors">
                <i data-lucide="edit" class="w-4 h-4"></i> Edit Status
            </a>
            <a href="{{ route('barang.index') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-semibold bg-slate-100 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-slate-700 transition-colors">
                <i data-lucide="arrow-left" class="w-4 h-4"></i> Kembali
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        {{-- Kolom Kiri: Profil & Status --}}
        <div class="lg:col-span-1 space-y-6">
            {{-- Kartu Profil Utama --}}
            <div class="bg-slate-50 dark:bg-slate-700 rounded-3xl border border-slate-200 dark:border-slate-700 p-6 flex flex-col items-center text-center relative overflow-hidden shadow-sm">
                <div class="absolute top-0 w-full h-24 bg-gradient-to-br from-blue-500/20 to-indigo-500/10"></div>
                
                <div class="relative w-24 h-24 mt-4 bg-slate-50 dark:bg-slate-700 rounded-2xl shadow-xl border-4 border-white dark:border-slate-800 flex items-center justify-center p-4">
                    {{-- Simulasi Barcode/QR Placeholder --}}
                    <i data-lucide="qr-code" class="w-full h-full text-slate-300 dark:text-slate-600"></i>
                </div>
                
                <h2 class="mt-4 text-xl font-bold text-slate-800 dark:text-white">{{ $barang->nama_barang }}</h2>
                <div class="mt-1 font-mono text-sm font-bold bg-slate-100 dark:bg-slate-700/80 px-3 py-1 rounded-md text-slate-600 dark:text-slate-300 border border-slate-200 dark:border-slate-600 shadow-inner">
                    {{ $barang->kode_barang }}
                </div>
                
                <div class="w-full mt-6 pt-6 border-t border-slate-100 dark:border-slate-700/50 flex justify-between px-4">
                    <div class="text-center">
                        <p class="text-[10px] uppercase tracking-wider font-bold text-slate-400">Harga Beli</p>
                        <p class="mt-1 font-mono font-bold text-emerald-600 dark:text-emerald-400">Rp {{ number_format($barang->harga_beli, 0, ',', '.') }}</p>
                    </div>
                    <div class="text-center">
                        <p class="text-[10px] uppercase tracking-wider font-bold text-slate-400">Kategori</p>
                        <p class="mt-1 text-sm font-semibold text-blue-600 dark:text-blue-400">{{ $barang->kategori->nama_kategori }}</p>
                    </div>
                </div>
            </div>

            {{-- Kartu Status Total Stok --}}
            <div class="bg-slate-50 dark:bg-slate-700 rounded-3xl border border-slate-200 dark:border-slate-700 p-6 relative shadow-sm overflow-hidden">
                <div class="absolute inset-x-0 bottom-0 h-1 bg-gradient-to-r {{ $barang->is_hampir_habis ? 'from-orange-400 to-red-500' : 'from-emerald-400 to-cyan-500' }}"></div>
                <div class="flex items-center justify-between mb-4">
                    <h3 class="font-bold text-sm text-slate-500 dark:text-slate-400 uppercase tracking-wider">Total Stok Tersedia</h3>
                    <div class="w-8 h-8 rounded-full flex items-center justify-center {{ $barang->is_hampir_habis ? 'bg-orange-100 text-orange-600 dark:bg-orange-500/20 dark:text-orange-400' : 'bg-emerald-100 text-emerald-600 dark:bg-emerald-500/20 dark:text-emerald-400' }}">
                        <i data-lucide="{{ $barang->is_hampir_habis ? 'alert-triangle' : 'check' }}" class="w-4 h-4"></i>
                    </div>
                </div>
                
                <div class="flex items-baseline gap-2">
                    <span class="text-4xl font-extrabold tracking-tight {{ $barang->is_hampir_habis ? 'text-orange-600 dark:text-orange-400' : 'text-slate-900 dark:text-white' }}">{{ number_format($barang->total_stok, 0, ',', '.') }}</span>
                    <span class="text-slate-500 font-medium">/ {{ $barang->satuan }}</span>
                </div>
                
                <div class="mt-4 flex items-center gap-2 text-sm bg-slate-50 dark:bg-slate-700/50 p-3 rounded-xl border border-slate-100 dark:border-slate-700/50">
                    <i data-lucide="bell-ring" class="w-4 h-4 text-slate-400"></i>
                    <span class="text-slate-600 dark:text-slate-300">Minimum aman: <span class="font-bold text-slate-800 dark:text-white">{{ $barang->stok_minimum }}</span> {{ $barang->satuan }}</span>
                </div>
            </div>
        </div>

        {{-- Kolom Kanan: Rincian Stok & History Tab --}}
        <div class="lg:col-span-2 space-y-6">
            
            {{-- Distribusi Gudang --}}
            <div class="bg-slate-50 dark:bg-slate-700 rounded-3xl border border-slate-200 dark:border-slate-700 overflow-hidden shadow-sm">
                <div class="px-6 py-5 border-b border-slate-100 dark:border-slate-700/50 flex items-center justify-between">
                    <h3 class="font-bold text-slate-800 dark:text-white text-base">Lokasi Penyimpanan</h3>
                    <span class="text-xs font-semibold px-2 py-1 bg-blue-50 dark:bg-blue-500/10 text-blue-600 dark:text-blue-400 rounded-lg">Tersebar di {{ $barang->stok->count() }} Gudang</span>
                </div>
                <div class="p-6 grid grid-cols-1 sm:grid-cols-2 gap-4">
                    @forelse($barang->stok as $stokLoc)
                        <div class="border border-slate-200 dark:border-slate-700 rounded-2xl p-4 flex justify-between items-center bg-slate-50 hover:bg-emerald-50/50 dark:bg-slate-900/30 dark:hover:bg-emerald-500/5 transition-colors group cursor-pointer relative overflow-hidden">
                            <div class="absolute left-0 top-0 bottom-0 w-1 bg-transparent group-hover:bg-emerald-500 transition-colors"></div>
                            <div>
                                <h4 class="font-bold text-sm text-slate-700 dark:text-slate-200">{{ $stokLoc->gudang->nama_gudang }}</h4>
                                <div class="flex items-center gap-1 mt-1 text-slate-400 group-hover:text-emerald-500 transition-colors">
                                    <i data-lucide="map-pin" class="w-3 h-3"></i>
                                    <p class="text-[10px] uppercase font-semibold">Tersimpan Harian</p>
                                </div>
                            </div>
                            <div class="text-right">
                                <span class="block text-2xl font-bold font-mono text-slate-800 dark:text-white group-hover:text-emerald-600 dark:group-hover:text-emerald-400">{{ number_format($stokLoc->stok_akhir, 0, ',', '.') }}</span>
                                <span class="text-xs font-medium text-slate-400">{{ $barang->satuan }}</span>
                            </div>
                        </div>
                    @empty
                        <div class="col-span-2 p-6 text-center text-slate-500 dark:text-slate-400 bg-slate-100 dark:bg-slate-800/50 rounded-xl border border-dashed border-slate-300 dark:border-slate-600">
                            Barang ini belum ditempatkan di gudang manapun.
                        </div>
                    @endforelse
                </div>
            </div>

            {{-- Info Tambahan atau Placeholder History (Karena query history butuh tabel detail spesifik) --}}
            <div class="bg-slate-50 dark:bg-slate-700 rounded-3xl border border-slate-200 dark:border-slate-700 overflow-hidden shadow-sm">
                <div class="px-6 py-5 border-b border-slate-100 dark:border-slate-700/50">
                    <h3 class="font-bold text-slate-800 dark:text-white text-base">Ikhtisar Riwayat Transaksi</h3>
                </div>
                <div class="divide-y divide-slate-100 dark:divide-slate-700/50">
                    <div class="p-4 px-6 flex items-center justify-between hover:bg-slate-50 dark:hover:bg-slate-700/30 transition-colors">
                        <div class="flex items-center gap-4">
                            <div class="w-10 h-10 rounded-xl bg-emerald-50 dark:bg-emerald-500/10 flex items-center justify-center text-emerald-600 dark:text-emerald-400 shadow-sm border border-emerald-100 dark:border-emerald-500/20">
                                <i data-lucide="arrow-down-left" class="w-5 h-5"></i>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-slate-800 dark:text-slate-200">Total Pernah Masuk</p>
                                <p class="text-xs text-slate-500 dark:text-slate-400">Sepanjang riwayat database</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <span class="text-lg font-bold font-mono text-emerald-600 dark:text-emerald-400">+{{ number_format($barang->detailTransaksiMasuk->where('transaksiMasuk.status', 'aktif')->sum('jumlah'), 0, ',', '.') }}</span>
                        </div>
                    </div>

                    <div class="p-4 px-6 flex items-center justify-between hover:bg-slate-50 dark:hover:bg-slate-700/30 transition-colors">
                        <div class="flex items-center gap-4">
                            <div class="w-10 h-10 rounded-xl bg-orange-50 dark:bg-orange-500/10 flex items-center justify-center text-orange-600 dark:text-orange-400 shadow-sm border border-orange-100 dark:border-orange-500/20">
                                <i data-lucide="arrow-up-right" class="w-5 h-5"></i>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-slate-800 dark:text-slate-200">Total Pernah Keluar</p>
                                <p class="text-xs text-slate-500 dark:text-slate-400">Sepanjang riwayat database</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <span class="text-lg font-bold font-mono text-orange-600 dark:text-orange-400">-{{ number_format($barang->detailTransaksiKeluar->where('transaksiKeluar.status', 'aktif')->sum('jumlah'), 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>
                <div class="bg-slate-50 dark:bg-slate-700/50 p-4 px-6 flex justify-between items-center">
                    <p class="text-xs text-slate-500 dark:text-slate-400">Untuk rincian harian, gunakan menu <strong class="font-bold border-b border-slate-300 dark:border-slate-600">Laporan</strong>.</p>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
