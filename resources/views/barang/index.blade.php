@extends('layouts.app')

@section('title', 'Data Barang')

@section('content')
<div class="space-y-6">
    {{-- Header & Actions --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 dark:text-white tracking-tight">Data Master Barang</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Kelola data seluruh barang dan inventaris gudang</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('barang.create') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-sm font-semibold bg-emerald-600 hover:bg-emerald-700 text-white shadow-lg shadow-emerald-600/20 transition-all active:scale-95">
                <i data-lucide="plus" class="w-4 h-4"></i>
                Tambah Barang Baru
            </a>
        </div>
    </div>

    @include('components.alert')

    {{-- Filter & Search --}}
    <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200 dark:border-slate-700 p-4 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <form action="{{ route('barang.index') }}" method="GET" class="flex flex-col sm:flex-row items-center w-full gap-3">
            {{-- Search Bar --}}
            <div class="relative w-full sm:w-80">
                <i data-lucide="search" class="w-4 h-4 absolute left-3 top-1/2 -translate-y-1/2 text-slate-400"></i>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama atau kode barang..." 
                       class="w-full pl-9 pr-4 py-2 text-sm rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 placeholder-slate-400 dark:placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-500 transition-all">
            </div>
            
            {{-- Category Filter --}}
            <select name="kategori" onchange="this.form.submit()" class="w-full sm:w-48 text-sm px-3 py-2 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 placeholder-slate-400 dark:placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-500 transition-all cursor-pointer">
                <option value="">Semua Kategori</option>
                @foreach ($kategoris as $kat)
                    <option value="{{ $kat->id }}" {{ request('kategori') == $kat->id ? 'selected' : '' }}>{{ $kat->nama_kategori }}</option>
                @endforeach
            </select>
        </form>
        <div class="flex items-center gap-2">
            <span class="text-sm font-semibold text-slate-500 bg-slate-100 dark:bg-slate-800 dark:text-slate-400 px-3 py-1.5 rounded-lg border border-slate-200 dark:border-slate-700 shadow-inner">
                Total: {{ $barang->total() }} Item
            </span>
        </div>
    </div>

    {{-- Table --}}
    <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200 dark:border-slate-700 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-white dark:bg-slate-800/50 text-slate-500 dark:text-slate-400 font-medium">
                    <tr>
                        <th class="px-6 py-4">Kode Barang</th>
                        <th class="px-6 py-4">Nama & Kategori</th>
                        <th class="px-6 py-4">Harga Beli</th>
                        <th class="px-6 py-4 text-center">Total Stok</th>
                        <th class="px-6 py-4 text-center">Stok Min</th>
                        <th class="px-6 py-4 text-center">Status</th>
                        <th class="px-6 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-700/50">
                    @forelse ($barang as $item)
                        <tr class="hover:bg-slate-50 dark:hover:bg-slate-700/30 transition-colors group">
                            <td class="px-6 py-4">
                                <span class="font-mono text-xs font-bold text-slate-600 dark:text-slate-300 bg-slate-100 dark:bg-slate-700 px-2.5 py-1.5 rounded-md shadow-sm border border-slate-200 dark:border-slate-600">
                                    {{ $item->kode_barang }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex flex-col gap-1">
                                    <p class="font-bold text-slate-800 dark:text-slate-100">{{ $item->nama_barang }}</p>
                                    <div class="flex items-center gap-1">
                                        <i data-lucide="tag" class="w-3 h-3 text-slate-400"></i>
                                        <p class="text-[11px] font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wide">{{ $item->kategori->nama_kategori }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 font-mono text-xs font-semibold text-slate-600 dark:text-slate-300">
                                Rp {{ number_format($item->harga_beli, 0, ',', '.') }}
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span class="font-bold text-lg {{ $item->is_hampir_habis ? 'text-orange-600 dark:text-orange-400' : 'text-slate-800 dark:text-slate-200' }}">
                                    {{ number_format($item->total_stok, 0, ',', '.') }}
                                </span>
                                <span class="text-xs text-slate-400 ml-1 font-medium">{{ $item->satuan }}</span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span class="text-sm font-semibold text-slate-500 dark:text-slate-400">{{ $item->stok_minimum }}</span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                @if ($item->is_hampir_habis)
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-bold bg-orange-100 dark:bg-orange-500/20 text-orange-700 dark:text-orange-400 shadow-sm border border-orange-200 dark:border-orange-500/30">
                                        <span class="w-2 h-2 rounded-full bg-orange-500 animate-pulse"></span>
                                        WARNING
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-[11px] font-bold bg-emerald-50 dark:bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 border border-emerald-200 dark:border-emerald-500/20">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                        Aman
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center justify-end gap-2 opacity-0 sm:opacity-100 group-hover:opacity-100 transition-opacity">
                                    <a href="{{ route('barang.show', $item->id) }}" class="p-2 rounded-lg text-slate-400 hover:text-blue-600 hover:bg-blue-50 dark:hover:bg-blue-500/10 transition-colors" title="Detail Info">
                                        <i data-lucide="info" class="w-4.5 h-4.5"></i>
                                    </a>
                                    <a href="{{ route('barang.edit', $item->id) }}" class="p-2 rounded-lg text-slate-400 hover:text-orange-600 hover:bg-orange-50 dark:hover:bg-orange-500/10 transition-colors" title="Edit Barang">
                                        <i data-lucide="edit-3" class="w-4.5 h-4.5"></i>
                                    </a>
                                    <form action="{{ route('barang.destroy', $item->id) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus daftar barang ini? Semua riwayat transaksi barang ini juga akan terpengaruh jika tidak hati-hati!');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-2 rounded-lg text-slate-400 hover:text-red-600 hover:bg-red-50 dark:hover:bg-red-500/10 transition-colors" title="Hapus Barang">
                                            <i data-lucide="trash-2" class="w-4.5 h-4.5"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center text-slate-500 dark:text-slate-400 bg-white dark:bg-slate-800/10">
                                <i data-lucide="package-search" class="w-12 h-12 mx-auto mb-3 text-slate-300 dark:text-slate-600"></i>
                                <p class="text-base font-semibold">Tidak ada data barang ditemukan.</p>
                                <p class="text-sm mt-1">Coba sesuaikan pencarian atau filter kategori Anda.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        {{-- Pagination --}}
        @if ($barang->hasPages())
            <div class="px-6 py-4 border-t border-slate-100 dark:border-slate-700/50">
                {{ $barang->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
