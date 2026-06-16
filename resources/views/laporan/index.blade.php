@extends('layouts.app')

@section('title', 'Laporan Gudang')

@section('content')
<div class="space-y-6">
    {{-- Header & Actions --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 dark:text-white tracking-tight flex items-center gap-2">
                <i data-lucide="bar-chart-2" class="w-6 h-6 text-purple-500"></i>
                Laporan & Rekapitulasi
            </h1>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Arsip laporan aktivitas perputaran stok gudang (Masuk & Keluar)</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('laporan.create') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-sm font-semibold bg-purple-600 hover:bg-purple-700 text-white shadow-lg shadow-purple-600/20 transition-all active:scale-95">
                <i data-lucide="calculator" class="w-4 h-4"></i>
                Generate Laporan Baru
            </a>
        </div>
    </div>

    @include('components.alert')

    {{-- Filter & Search --}}
    <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200 dark:border-slate-700 p-4 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-t-4 border-t-purple-500">
        <form action="{{ route('laporan.index') }}" method="GET" class="flex flex-col sm:flex-row items-center w-full sm:w-auto gap-3">
            <select name="jenis" onchange="this.form.submit()" class="w-full sm:w-48 text-sm px-3 py-2 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 placeholder-slate-400 dark:placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-purple-500/30 font-medium">
                <option value="">Semua Jenis Laporan</option>
                <option value="harian" {{ request('jenis') == 'harian' ? 'selected' : '' }}>Laporan Harian</option>
                <option value="mingguan" {{ request('jenis') == 'mingguan' ? 'selected' : '' }}>Laporan Mingguan</option>
                <option value="bulanan" {{ request('jenis') == 'bulanan' ? 'selected' : '' }}>Laporan Bulanan</option>
                <option value="tahunan" {{ request('jenis') == 'tahunan' ? 'selected' : '' }}>Laporan Tahunan</option>
            </select>
        </form>
    </div>

    {{-- Grid Kartu Laporan --}}
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
        @forelse ($laporans as $laporan)
            <div class="bg-white dark:bg-slate-800 rounded-3xl border border-slate-200 dark:border-slate-700 shadow-sm overflow-hidden group hover:border-purple-300 dark:hover:border-purple-500/50 transition-colors flex flex-col relative">
                
                {{-- ID Badge --}}
                <div class="absolute top-4 right-4 text-[10px] font-mono font-bold text-slate-400 dark:text-slate-500 border border-slate-200 dark:border-slate-700 px-2 py-0.5 rounded-md bg-white dark:bg-slate-800/50 group-hover:bg-purple-50 dark:group-hover:bg-purple-500/10 group-hover:text-purple-600 dark:group-hover:text-purple-400 group-hover:border-purple-200 dark:group-hover:border-purple-500/20 transition-colors">
                    #LAP-{{ str_pad($laporan->id, 4, '0', STR_PAD_LEFT) }}
                </div>

                <div class="p-6 pb-4">
                    <div class="flex items-start gap-4 mb-5">
                        <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-purple-50 to-indigo-50 dark:from-purple-500/10 dark:to-indigo-500/10 flex items-center justify-center text-purple-600 dark:text-purple-400 flex-shrink-0 border border-purple-100 dark:border-purple-500/20 group-hover:scale-110 transition-transform">
                            <i data-lucide="file-pie-chart" class="w-6 h-6"></i>
                        </div>
                        <div>
                            <h3 class="font-bold text-slate-800 dark:text-white capitalize text-lg leading-tight">Laporan {{ $laporan->jenis_laporan }}</h3>
                            <p class="text-[11px] font-bold text-slate-400 uppercase tracking-widest mt-1">
                                {{ \Carbon\Carbon::parse($laporan->created_at)->translatedFormat('d F Y') }}
                            </p>
                        </div>
                    </div>

                    <div class="bg-white dark:bg-slate-800/50 rounded-2xl p-4 border border-slate-100 dark:border-slate-700/50 mb-4">
                        <p class="text-xs uppercase font-bold text-slate-500 mb-2 truncate">Cakupan Periode</p>
                        <div class="flex items-center gap-2 text-sm font-semibold text-slate-700 dark:text-slate-300">
                            <span>{{ \Carbon\Carbon::parse($laporan->periode_awal)->format('d/m/Y') }}</span>
                            <i data-lucide="arrow-right" class="w-3 h-3 text-slate-400"></i>
                            <span>{{ \Carbon\Carbon::parse($laporan->periode_akhir)->format('d/m/Y') }}</span>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div class="bg-emerald-50 text-emerald-700 dark:bg-emerald-500/10 dark:text-emerald-400 rounded-xl p-3 border border-emerald-100 dark:border-emerald-500/20">
                            <div class="flex items-center gap-1.5 mb-1.5 opacity-80">
                                <i data-lucide="trending-up" class="w-3 h-3"></i>
                                <span class="text-[10px] font-bold uppercase tracking-wide">Total Masuk</span>
                            </div>
                            <p class="font-mono text-xl font-black">{{ number_format($laporan->total_barang_masuk, 0, ',', '.') }} <span class="text-xs font-semibold opacity-60">Unit</span></p>
                        </div>
                        <div class="bg-orange-50 text-orange-700 dark:bg-orange-500/10 dark:text-orange-400 rounded-xl p-3 border border-orange-100 dark:border-orange-500/20">
                            <div class="flex items-center gap-1.5 mb-1.5 opacity-80">
                                <i data-lucide="trending-down" class="w-3 h-3"></i>
                                <span class="text-[10px] font-bold uppercase tracking-wide">Total Keluar</span>
                            </div>
                            <p class="font-mono text-xl font-black">{{ number_format($laporan->total_barang_keluar, 0, ',', '.') }} <span class="text-xs font-semibold opacity-60">Unit</span></p>
                        </div>
                    </div>
                </div>

                <div class="px-6 py-4 border-t border-slate-100 dark:border-slate-700/50 bg-white dark:bg-slate-800/20 flex justify-between items-center mt-auto">
                    <div class="flex items-center gap-2 opacity-70">
                        <div class="w-6 h-6 rounded-full bg-slate-200 dark:bg-slate-700 flex items-center justify-center text-[10px] font-bold text-slate-600 dark:text-slate-300">
                            {{ substr($laporan->pembuatLaporan->nama ?? 'A', 0, 1) }}
                        </div>
                        <span class="text-[11px] font-medium text-slate-600 dark:text-slate-400">{{ $laporan->pembuatLaporan->nama ?? 'Sistem' }}</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <form action="{{ route('laporan.destroy', $laporan->id) }}" method="POST" onsubmit="return confirm('Hapus permanen dokumen laporan ini?');" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="p-2 rounded-lg text-slate-400 hover:bg-red-50 hover:text-red-500 dark:hover:bg-red-500/10 transition-colors" title="Hapus">
                                <i data-lucide="trash-2" class="w-4 h-4"></i>
                            </button>
                        </form>
                        <a href="{{ route('laporan.show', $laporan->id) }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-bold text-purple-600 bg-purple-100 hover:bg-purple-200 dark:bg-purple-500/20 dark:text-purple-400 dark:hover:bg-purple-500/30 transition-colors border border-purple-200 dark:border-purple-500/30">
                            Detail <i data-lucide="chevron-right" class="w-3 h-3"></i>
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full bg-white dark:bg-slate-800 rounded-3xl border border-slate-200 dark:border-slate-700 p-12 text-center shadow-sm">
                <div class="w-20 h-20 rounded-full bg-white dark:bg-slate-800/50 flex items-center justify-center mx-auto mb-4 border border-slate-100 dark:border-slate-700">
                    <i data-lucide="folder-open" class="w-10 h-10 text-slate-300 dark:text-slate-600"></i>
                </div>
                <h3 class="font-bold text-slate-800 dark:text-white text-lg">Arsip Kosong</h3>
                <p class="text-sm text-slate-500 dark:text-slate-400 mt-2 max-w-sm mx-auto">Anda belum pernah men-generate laporan. Klik tombol "Generate Laporan Baru" di sudut kanan atas untuk membuat laporan pertama.</p>
                <div class="mt-6">
                    <a href="{{ route('laporan.create') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-sm font-semibold bg-purple-50 dark:bg-purple-500/10 text-purple-600 dark:text-purple-400 hover:bg-purple-100 dark:hover:bg-purple-500/20 border border-purple-200 dark:border-purple-500/20 transition-colors">
                        Buat Laporan Sekarang
                    </a>
                </div>
            </div>
        @endforelse
    </div>

    @if ($laporans->hasPages())
        <div class="py-4 border-t border-slate-200 dark:border-slate-700 mt-6">
            {{ $laporans->links() }}
        </div>
    @endif
</div>
@endsection
