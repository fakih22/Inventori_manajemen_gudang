@extends('layouts.app')

@section('title', 'Data Supplier')

@section('content')
<div class="space-y-6">
    {{-- Header & Actions --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 dark:text-white tracking-tight flex items-center gap-2">
                <i data-lucide="truck" class="w-6 h-6 text-indigo-500"></i>
                Mitra Supplier / Vendor
            </h1>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Kelola data seluruh mitra penyuplai barang ke gudang</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('supplier.create') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-sm font-semibold bg-indigo-600 hover:bg-indigo-700 text-white shadow-lg shadow-indigo-600/20 transition-all active:scale-95">
                <i data-lucide="user-plus" class="w-4 h-4"></i>
                Tambah Supplier Baru
            </a>
        </div>
    </div>

    @include('components.alert')

    {{-- Filter & Search --}}
    <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200 dark:border-slate-700 p-4 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <form action="{{ route('supplier.index') }}" method="GET" class="relative w-full sm:w-96">
            <i data-lucide="search" class="w-4 h-4 absolute left-3 top-1/2 -translate-y-1/2 text-slate-400"></i>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama supplier, telepon, atau kontak..." 
                   class="w-full pl-9 pr-4 py-2 text-sm rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 placeholder-slate-400 dark:placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/30 transition-all">
        </form>
    </div>

    {{-- Table --}}
    <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200 dark:border-slate-700 shadow-sm overflow-hidden border-t-4 border-t-indigo-500">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-white dark:bg-slate-800/50 text-slate-500 dark:text-slate-400 font-medium">
                    <tr>
                        <th class="px-6 py-4">Nama Perusahaan / Supplier</th>
                        <th class="px-6 py-4">Kontak Person</th>
                        <th class="px-6 py-4">Status & Pengiriman</th>
                        <th class="px-6 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-700/50">
                    @forelse ($suppliers as $item)
                        <tr class="hover:bg-slate-50 dark:hover:bg-slate-700/30 transition-colors group">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-xl bg-indigo-50 dark:bg-indigo-500/10 flex items-center justify-center text-indigo-600 dark:text-indigo-400 font-bold text-lg">
                                        {{ substr($item->nama_supplier, 0, 1) }}
                                    </div>
                                    <div>
                                        <p class="font-bold text-slate-800 dark:text-slate-200 text-base">{{ $item->nama_supplier }}</p>
                                        <p class="text-xs text-slate-500 dark:text-slate-400 truncate max-w-[200px]">{{ $item->alamat }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="space-y-1">
                                    <div class="flex items-center gap-1.5 text-slate-700 dark:text-slate-300">
                                        <i data-lucide="phone" class="w-3.5 h-3.5 text-slate-400"></i>
                                        <span class="font-mono text-xs font-semibold">{{ $item->no_telepon }}</span>
                                    </div>
                                    @if($item->email)
                                    <div class="flex items-center gap-1.5 text-slate-700 dark:text-slate-300">
                                        <i data-lucide="mail" class="w-3.5 h-3.5 text-slate-400"></i>
                                        <span class="text-xs text-blue-600 dark:text-blue-400">{{ $item->email }}</span>
                                    </div>
                                    @endif
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-2">
                                    <span class="inline-flex items-center justify-center px-2.5 py-1 rounded-full text-xs font-semibold bg-blue-50 dark:bg-blue-500/10 text-blue-700 dark:text-blue-400 border border-blue-200 dark:border-blue-500/20">
                                        {{ $item->transaksi_masuk_count }} Transaksi
                                    </span>
                                    @if($item->transaksi_masuk_count > 0)
                                        <span class="flex h-2.5 w-2.5 relative" title="Pemasok Aktif">
                                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                                            <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-emerald-500"></span>
                                        </span>
                                    @endif
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('supplier.show', $item->id) }}" class="p-2 rounded-lg text-slate-400 hover:text-indigo-600 hover:bg-indigo-50 dark:hover:bg-indigo-500/10 transition-colors" title="Lihat Profil">
                                        <i data-lucide="eye" class="w-4 h-4"></i>
                                    </a>
                                    <a href="{{ route('supplier.edit', $item->id) }}" class="p-2 rounded-lg text-slate-400 hover:text-orange-600 hover:bg-orange-50 dark:hover:bg-orange-500/10 transition-colors" title="Update Profil">
                                        <i data-lucide="edit-2" class="w-4 h-4"></i>
                                    </a>
                                    <form action="{{ route('supplier.destroy', $item->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus profil supplier ini secara permanen?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-2 rounded-lg text-slate-400 hover:text-red-600 hover:bg-red-50 dark:hover:bg-red-500/10 transition-colors" title="Hapus">
                                            <i data-lucide="trash-2" class="w-4 h-4"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-12 text-center text-slate-500 dark:text-slate-400 bg-white dark:bg-slate-800/10">
                                <i data-lucide="users" class="w-10 h-10 mx-auto mb-3 text-slate-300 dark:text-slate-600"></i>
                                <p class="text-base font-semibold">Tidak ada data supplier ditemukan.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if ($suppliers->hasPages())
            <div class="px-6 py-4 border-t border-slate-100 dark:border-slate-700/50">
                {{ $suppliers->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
