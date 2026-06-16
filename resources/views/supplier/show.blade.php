@extends('layouts.app')

@section('title', 'Detail Supplier: ' . $supplier->nama_supplier)

@section('content')
<div class="max-w-6xl mx-auto space-y-6">
    
    <div class="flex justify-between items-center mb-4">
        <h1 class="text-2xl font-bold text-slate-800 dark:text-white tracking-tight flex items-center gap-2">
            <i data-lucide="building-2" class="w-7 h-7 text-indigo-500"></i>
            Profil Kemitraan Supplier
        </h1>
        <div class="flex items-center gap-3">
            <a href="{{ route('supplier.edit', $supplier->id) }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-semibold bg-orange-100 dark:bg-orange-500/20 text-orange-700 dark:text-orange-400 border border-orange-200 dark:border-orange-500/30 hover:bg-orange-200 dark:hover:bg-orange-500/30 transition-colors">
                <i data-lucide="edit" class="w-4 h-4"></i> Edit Profil
            </a>
            <a href="{{ route('supplier.index') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-semibold bg-slate-100 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-slate-700 transition-colors">
                <i data-lucide="arrow-left" class="w-4 h-4"></i> Kembali
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        {{-- Kolom Kiri: Profil & Kontak --}}
        <div class="lg:col-span-1 border-t-8 border-indigo-500 rounded-3xl bg-slate-50 dark:bg-slate-700 shadow-sm p-6 overflow-hidden relative">
            
            <div class="w-20 h-20 rounded-2xl bg-gradient-to-br from-indigo-500 to-purple-600 text-white flex items-center justify-center text-3xl font-black mb-4 shadow-lg shadow-indigo-500/30">
                {{ substr($supplier->nama_supplier, 0, 1) }}
            </div>
            
            <h2 class="text-2xl font-bold text-slate-900 dark:text-white tracking-tight">{{ $supplier->nama_supplier }}</h2>
            <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[10px] uppercase font-bold bg-emerald-100 dark:bg-emerald-500/20 text-emerald-700 dark:text-emerald-400 mt-2">
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span> MITRA AKTIF
            </div>

            <div class="mt-8 space-y-5">
                <div>
                    <p class="text-[11px] font-bold text-slate-400 uppercase tracking-widest mb-1.5">Kontak Telepon / WA</p>
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-full bg-slate-100 dark:bg-slate-700 flex items-center justify-center text-slate-500 dark:text-slate-300">
                            <i data-lucide="phone" class="w-4 h-4"></i>
                        </div>
                        <p class="font-mono font-bold text-sm text-slate-800 dark:text-slate-200">{{ $supplier->no_telepon }}</p>
                    </div>
                </div>

                @if($supplier->email)
                <div>
                    <p class="text-[11px] font-bold text-slate-400 uppercase tracking-widest mb-1.5">Alamat Email</p>
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-full bg-slate-100 dark:bg-slate-700 flex items-center justify-center text-slate-500 dark:text-slate-300">
                            <i data-lucide="mail" class="w-4 h-4"></i>
                        </div>
                        <a href="mailto:{{ $supplier->email }}" class="text-sm font-medium text-blue-600 dark:text-blue-400 hover:text-blue-700 hover:underline">{{ $supplier->email }}</a>
                    </div>
                </div>
                @endif

                <div>
                    <p class="text-[11px] font-bold text-slate-400 uppercase tracking-widest mb-1.5">Alamat Lengkap</p>
                    <div class="flex items-start gap-3 bg-slate-50 dark:bg-slate-700/50 p-3 rounded-xl border border-slate-100 dark:border-slate-700/50">
                        <i data-lucide="map-pin" class="w-4 h-4 text-slate-400 mt-0.5 flex-shrink-0"></i>
                        <p class="text-sm font-medium text-slate-700 dark:text-slate-300 leading-relaxed">{{ $supplier->alamat }}</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Kolom Kanan: History Transaksi --}}
        <div class="lg:col-span-2 space-y-6">
            
            {{-- Statistik Mini --}}
            <div class="grid grid-cols-2 gap-4">
                <div class="bg-slate-50 dark:bg-slate-700 rounded-3xl border border-slate-200 dark:border-slate-700 p-5 shadow-sm flex items-center gap-4">
                    <div class="w-12 h-12 rounded-xl bg-blue-50 dark:bg-blue-500/10 text-blue-600 dark:text-blue-400 flex items-center justify-center text-xl font-black border border-blue-100 dark:border-blue-500/20">
                        {{ $supplier->transaksi_masuk_count ?? $supplier->transaksiMasuk->count() }}
                    </div>
                    <div>
                        <p class="text-[11px] uppercase font-bold tracking-wider text-slate-400">Total Transaksi</p>
                        <p class="font-bold text-slate-800 dark:text-slate-200">Surat Jalan Diterima</p>
                    </div>
                </div>
                <div class="bg-slate-50 dark:bg-slate-700 rounded-3xl border border-slate-200 dark:border-slate-700 p-5 shadow-sm flex items-center gap-4">
                    <div class="w-12 h-12 rounded-xl bg-emerald-50 dark:bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 flex items-center justify-center border border-emerald-100 dark:border-emerald-500/20">
                        <i data-lucide="calendar-check" class="w-6 h-6"></i>
                    </div>
                    <div>
                        <p class="text-[11px] uppercase font-bold tracking-wider text-slate-400">Transaksi Terakhir</p>
                        <p class="font-bold text-slate-800 dark:text-slate-200">
                            @if($supplier->transaksiMasuk->count() > 0)
                                {{ \Carbon\Carbon::parse($supplier->transaksiMasuk->sortByDesc('tanggal_masuk')->first()->tanggal_masuk)->diffForHumans() }}
                            @else
                                Belum Transaksi
                            @endif
                        </p>
                    </div>
                </div>
            </div>

            {{-- Tabel Riwayat 10 Transaksi Terakhir --}}
            <div class="bg-slate-50 dark:bg-slate-700 rounded-3xl border border-slate-200 dark:border-slate-700 overflow-hidden shadow-sm">
                <div class="px-6 py-5 border-b border-slate-100 dark:border-slate-700/50 flex justify-between items-center">
                    <h3 class="font-bold text-slate-800 dark:text-white text-base">Riwayat Transaksi Masuk (Terbaru)</h3>
                    <a href="{{ route('barang-masuk.index', ['search' => $supplier->nama_supplier]) }}" class="text-xs font-bold text-indigo-600 hover:text-indigo-700 dark:text-indigo-400 flex items-center gap-1">
                        Lihat Semua Transaksi <i data-lucide="arrow-right" class="w-3 h-3"></i>
                    </a>
                </div>
                
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="bg-slate-50 dark:bg-slate-700/50 text-slate-500 dark:text-slate-400 font-medium">
                            <tr>
                                <th class="px-6 py-3">No Transaksi & Tgl</th>
                                <th class="px-6 py-3 text-center">Item Unit</th>
                                <th class="px-6 py-3 text-center">Status</th>
                                <th class="px-6 py-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 dark:divide-slate-700/50">
                            @forelse ($supplier->transaksiMasuk->sortByDesc('tanggal_masuk')->take(8) as $trx)
                                <tr class="hover:bg-slate-50 dark:hover:bg-slate-700/30 transition-colors">
                                    <td class="px-6 py-3">
                                        <div class="font-mono text-xs font-bold text-slate-600 dark:text-slate-300">#TM-{{ str_pad($trx->id, 5, '0', STR_PAD_LEFT) }}</div>
                                        <div class="text-[12px] text-slate-500">{{ \Carbon\Carbon::parse($trx->tanggal_masuk)->translatedFormat('d M Y') }}</div>
                                    </td>
                                    <td class="px-6 py-3 text-center">
                                        <span class="font-bold text-slate-700 dark:text-slate-300">{{ $trx->detail->sum('jumlah') }} </span>
                                        <span class="text-[10px] text-slate-400 block -mt-1">Pcs/Total</span>
                                    </td>
                                    <td class="px-6 py-3 text-center">
                                        @if($trx->status === 'aktif')
                                            <span class="inline-block w-2.5 h-2.5 rounded-full bg-emerald-500 shadow shadow-emerald-500/50" title="Aktif"></span>
                                        @else
                                            <span class="inline-block w-2.5 h-2.5 rounded-full bg-red-500 shadow shadow-red-500/50" title="Dibatalkan"></span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-3 text-right">
                                        <a href="{{ route('barang-masuk.show', $trx->id) }}" class="inline-flex items-center justify-center p-1.5 rounded-lg border border-slate-200 dark:border-slate-700 hover:bg-slate-100 dark:hover:bg-slate-700 text-slate-500 transition-colors border shadow-sm">
                                            <i data-lucide="receipt" class="w-4 h-4"></i>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-8 text-center text-slate-500 dark:text-slate-400 font-medium border-t-0">
                                        Belum memiliki riwayat transaksi masuk.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
