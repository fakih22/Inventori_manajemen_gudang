@extends('layouts.app')

@section('title', 'Transaksi Barang Masuk')

@section('content')
<div class="space-y-6">
    {{-- Header & Actions --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 dark:text-white tracking-tight flex items-center gap-2">
                <i data-lucide="package-plus" class="w-6 h-6 text-emerald-500"></i>
                Transaksi Barang Masuk
            </h1>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Kelola riwayat penerimaan barang dari supplier</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('barang-masuk.create') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-sm font-semibold bg-emerald-600 hover:bg-emerald-700 text-white shadow-lg shadow-emerald-600/20 transition-all active:scale-95">
                <i data-lucide="plus" class="w-4 h-4"></i>
                Buat Transaksi Baru
            </a>
        </div>
    </div>

    @include('components.alert')

    {{-- Filter & Search --}}
    <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200 dark:border-slate-700 p-4 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <form action="{{ route('barang-masuk.index') }}" method="GET" class="flex flex-col sm:flex-row items-center w-full gap-3">
            <div class="relative w-full sm:w-80">
                <i data-lucide="search" class="w-4 h-4 absolute left-3 top-1/2 -translate-y-1/2 text-slate-400"></i>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama supplier..." 
                       class="w-full pl-9 pr-4 py-2 text-sm rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 placeholder-slate-400 dark:placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/30 transition-all">
            </div>
            
            <select name="status" onchange="this.form.submit()" class="w-full sm:w-48 text-sm px-3 py-2 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 placeholder-slate-400 dark:placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/30">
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
                        <th class="px-6 py-4">Supplier Pengirim</th>
                        <th class="px-6 py-4 text-center">Total Item</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-700">
                    @forelse ($transaksi as $trx)
                        <tr class="hover:bg-slate-50 dark:hover:bg-slate-700/30 transition-colors">
                            <td class="px-6 py-4">
                                <div class="font-mono text-xs font-bold text-slate-600 dark:text-slate-300 bg-slate-100 dark:bg-slate-700 px-2 py-1 rounded inline-block mb-1">
                                    #TM-{{ str_pad($trx->id, 5, '0', STR_PAD_LEFT) }}
                                </div>
                                <div class="text-[13px] font-semibold text-slate-700 dark:text-slate-200">
                                    {{ \Carbon\Carbon::parse($trx->tanggal_masuk)->translatedFormat('d F Y') }}
                                </div>
                            </td>
                            <td class="px-6 py-4 font-semibold text-slate-800 dark:text-white">
                                {{ $trx->supplier->nama_supplier ?? '-' }}
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span class="bg-blue-50 dark:bg-blue-500/10 text-blue-700 dark:text-blue-400 px-3 py-1 rounded-full text-xs font-bold border border-blue-200 dark:border-blue-500/20">
                                    {{ $trx->detail_count }} Varian
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                @if($trx->status === 'aktif')
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-bold bg-emerald-50 dark:bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 border border-emerald-200 dark:border-emerald-500/20">
                                        <i data-lucide="check-circle" class="w-3 h-3"></i> Aktif
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-bold bg-red-50 dark:bg-red-500/10 text-red-600 dark:text-red-400 border border-red-200 dark:border-red-500/20">
                                        <i data-lucide="x-circle" class="w-3 h-3"></i> Dibatalkan
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('barang-masuk.show', $trx->id) }}" class="p-2 rounded-lg text-slate-400 hover:text-blue-600 hover:bg-blue-50 dark:hover:bg-blue-500/10 transition-colors" title="Lihat Detail & Bukti Penerimaan">
                                        <i data-lucide="file-text" class="w-4.5 h-4.5"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center text-slate-500 dark:text-slate-400 bg-white dark:bg-slate-800/10">
                                Belum ada riwayat transaksi barang masuk.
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
