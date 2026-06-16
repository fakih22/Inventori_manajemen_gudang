@extends('layouts.app')

@section('title', 'Transaksi Barang Keluar')

@section('content')
<div class="space-y-6">
    {{-- Header & Actions --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 dark:text-white tracking-tight flex items-center gap-2">
                <i data-lucide="package-minus" class="w-6 h-6 text-orange-500"></i>
                Transaksi Barang Keluar
            </h1>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Kelola distribusi dan pengeluaran barang dari gudang</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('barang-keluar.create') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-sm font-semibold bg-orange-600 hover:bg-orange-700 text-white shadow-lg shadow-orange-600/20 transition-all active:scale-95">
                <i data-lucide="minus" class="w-4 h-4"></i>
                Buat Pengeluaran Baru
            </a>
        </div>
    </div>

    @include('components.alert')

    {{-- Filter & Search --}}
    <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200 dark:border-slate-700 p-4 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <form action="{{ route('barang-keluar.index') }}" method="GET" class="flex flex-col sm:flex-row items-center w-full gap-3">
            <div class="relative w-full sm:w-80">
                <i data-lucide="search" class="w-4 h-4 absolute left-3 top-1/2 -translate-y-1/2 text-slate-400"></i>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari tujuan pengeluaran..." 
                       class="w-full pl-9 pr-4 py-2 text-sm rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 placeholder-slate-400 dark:placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-orange-500/30 transition-all">
            </div>
            
            <select name="status" onchange="this.form.submit()" class="w-full sm:w-48 text-sm px-3 py-2 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 placeholder-slate-400 dark:placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-orange-500/30">
                <option value="">Semua Status</option>
                <option value="aktif" {{ request('status') == 'aktif' ? 'selected' : '' }}>Aktif (Selesai)</option>
                <option value="dibatalkan" {{ request('status') == 'dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
            </select>
        </form>
    </div>

    {{-- Table --}}
    <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200 dark:border-slate-700 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-white dark:bg-slate-800/50 text-slate-500 dark:text-slate-300 font-medium">
                    <tr>
                        <th class="px-6 py-4">No Transaksi & Tanggal</th>
                        <th class="px-6 py-4">Tujuan Pengiriman / Proyek</th>
                        <th class="px-6 py-4 text-center">Petugas</th>
                        <th class="px-6 py-4 text-center">Status</th>
                        <th class="px-6 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-700">
                    @forelse ($transaksi as $trx)
                        <tr class="hover:bg-slate-50 dark:hover:bg-slate-700/30 transition-colors">
                            <td class="px-6 py-4">
                                <div class="font-mono text-xs font-bold text-slate-600 dark:text-slate-300 bg-slate-100 dark:bg-slate-700 px-2 py-1 rounded inline-block mb-1">
                                    #TK-{{ str_pad($trx->id, 5, '0', STR_PAD_LEFT) }}
                                </div>
                                <div class="text-[13px] font-semibold text-slate-700 dark:text-slate-200">
                                    {{ \Carbon\Carbon::parse($trx->tanggal_keluar)->translatedFormat('d F Y') }}
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="font-bold text-slate-800 dark:text-white">
                                    {{ Str::limit($trx->tujuan, 50) }}
                                </div>
                                <div class="text-[11px] font-semibold text-orange-600 dark:text-orange-400 mt-1 uppercase tracking-wider">
                                    {{ $trx->detail_count }} Varian Item
                                </div>
                            </td>
                            <td class="px-6 py-4 text-center text-slate-600 dark:text-slate-300">
                                {{ $trx->user->nama ?? '-' }}
                            </td>
                            <td class="px-6 py-4 text-center">
                                @if($trx->status === 'aktif')
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-bold bg-emerald-50 dark:bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 border border-emerald-200 dark:border-emerald-500/20">
                                        <i data-lucide="check-circle" class="w-3 h-3"></i> Terdistribusi
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-bold bg-red-50 dark:bg-red-500/10 text-red-600 dark:text-red-400 border border-red-200 dark:border-red-500/20">
                                        <i data-lucide="x-circle" class="w-3 h-3"></i> Dibatalkan
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('barang-keluar.show', $trx->id) }}" class="p-2 rounded-lg text-slate-400 hover:text-blue-600 hover:bg-blue-50 dark:hover:bg-blue-500/10 transition-colors" title="Lihat Surat Jalan">
                                        <i data-lucide="file-output" class="w-4.5 h-4.5"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center text-slate-500 dark:text-slate-400 bg-white dark:bg-slate-800/10">
                                Belum ada riwayat transaksi barang keluar.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if ($transaksi->hasPages())
            <div class="px-6 py-4 border-t border-slate-100 dark:border-slate-700">
                {{ $transaksi->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
