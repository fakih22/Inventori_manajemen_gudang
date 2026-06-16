@extends('layouts.app')

@section('title', 'Detail Kategori: ' . $kategori->nama_kategori)

@section('content')
<div class="max-w-6xl mx-auto space-y-6">
    
    <div class="flex justify-between items-center mb-4">
        <h1 class="text-2xl font-bold text-slate-800 dark:text-white tracking-tight flex items-center gap-2">
            <i data-lucide="box" class="w-6 h-6 text-blue-500"></i>
            Informasi Kategori
        </h1>
        <div class="flex items-center gap-3">
            <a href="{{ route('kategori.edit', $kategori->id) }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-semibold bg-orange-100 dark:bg-orange-500/20 text-orange-700 dark:text-orange-400 border border-orange-200 dark:border-orange-500/30 hover:bg-orange-200 dark:hover:bg-orange-500/30 transition-colors">
                <i data-lucide="edit" class="w-4 h-4"></i> Edit
            </a>
            <a href="{{ route('kategori.index') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-semibold bg-slate-100 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-slate-700 transition-colors">
                <i data-lucide="arrow-left" class="w-4 h-4"></i> Kembali
            </a>
        </div>
    </div>

    {{-- Detail Card --}}
    <div class="w-full bg-slate-50 dark:bg-slate-700 rounded-3xl border border-slate-200 dark:border-slate-700 p-8 shadow-sm">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <div class="space-y-1">
                <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Nama Kategori</p>
                <p class="text-lg font-bold text-slate-800 dark:text-white">{{ $kategori->nama_kategori }}</p>
            </div>
            
            <div class="space-y-1">
                <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Total Barang</p>
                <p class="text-lg font-bold text-slate-800 dark:text-white">
                    <span class="inline-flex items-center justify-center px-3 py-1 rounded-full text-sm bg-blue-50 dark:bg-blue-500/10 text-blue-700 dark:text-blue-400 border border-blue-200 dark:border-blue-500/20">
                        {{ $kategori->barang->count() }} Jenis Barang
                    </span>
                </p>
            </div>

            <div class="space-y-1 md:col-span-2">
                <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Keterangan</p>
                <div class="bg-slate-50 dark:bg-slate-700/50 rounded-xl p-4 border border-slate-100 dark:border-slate-700 mt-2 text-slate-600 dark:text-slate-300">
                    {{ $kategori->keterangan ?: 'Tidak ada keterangan tambahan.' }}
                </div>
            </div>
        </div>
    </div>

    {{-- Related Barang --}}
    <h2 class="text-xl font-bold text-slate-800 dark:text-white pt-4">Daftar Barang dalam Kategori Ini</h2>
    <div class="bg-slate-50 dark:bg-slate-700 rounded-2xl border border-slate-200 dark:border-slate-700 shadow-sm overflow-hidden mt-4">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 dark:bg-slate-700/50 text-slate-500 dark:text-slate-400 font-medium">
                    <tr>
                        <th class="px-6 py-4">Kode Barang</th>
                        <th class="px-6 py-4">Nama Barang</th>
                        <th class="px-6 py-4 text-center">Stok Minimum</th>
                        <th class="px-6 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-700/50">
                    @forelse ($kategori->barang as $item)
                        <tr class="hover:bg-slate-50 dark:hover:bg-slate-700/30 transition-colors">
                            <td class="px-6 py-4">
                                <span class="font-mono text-xs font-semibold text-slate-600 dark:text-slate-300 bg-slate-100 dark:bg-slate-700 px-2 py-1 rounded-md">{{ $item->kode_barang }}</span>
                            </td>
                            <td class="px-6 py-4 font-semibold text-slate-800 dark:text-slate-200">
                                {{ $item->nama_barang }}
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span class="text-slate-500 dark:text-slate-400 font-medium">{{ $item->stok_minimum }} {{ $item->satuan }}</span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <a href="{{ route('barang.show', $item->id) }}" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg text-xs font-semibold bg-emerald-50 dark:bg-emerald-500/10 text-emerald-700 dark:text-emerald-400 border border-emerald-200 dark:border-emerald-500/20 hover:bg-emerald-100 dark:hover:bg-emerald-500/20 transition-all">
                                    <i data-lucide="eye" class="w-3 h-3"></i> Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-8 text-center text-slate-500 dark:text-slate-400 font-medium">
                                Belum ada barang di dalam kategori ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
