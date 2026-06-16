@extends('layouts.app')

@section('title', 'Buat Laporan Baru')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    
    <div class="flex justify-between items-center mb-4">
        <h1 class="text-2xl font-bold text-slate-800 dark:text-white tracking-tight flex items-center gap-2">
            <i data-lucide="calculator" class="w-6 h-6 text-purple-500"></i>
            Kalkulator Laporan Mutasi Stok
        </h1>
        <a href="{{ route('laporan.index') }}" class="text-sm font-medium text-slate-500 hover:text-purple-600 dark:hover:text-purple-400 transition-colors flex items-center gap-1">
            <i data-lucide="arrow-left" class="w-4 h-4"></i> Batal
        </a>
    </div>

    <div class="bg-blue-50 dark:bg-blue-500/10 border border-blue-200 dark:border-blue-500/20 rounded-2xl p-5 flex items-start gap-4 mb-6 shadow-sm">
        <div class="w-10 h-10 rounded-full bg-blue-100 dark:bg-blue-500/20 flex items-center justify-center flex-shrink-0">
            <i data-lucide="info" class="w-5 h-5 text-blue-600 dark:text-blue-400"></i>
        </div>
        <div>
            <h3 class="font-bold text-blue-800 dark:text-blue-400 text-sm">Informasi Generation</h3>
            <p class="text-blue-600 dark:text-blue-300 text-xs mt-1 leading-relaxed">Proses ini akan mengumpulkan dan merekapitulasi seluruh transaksi "Masuk" dan "Keluar" yang <strong>berstatus AKTIF</strong> pada rentang tanggal yang dipilih. Transaksi yang dibatalkan tidak akan disertakan dalam perhitungan akhir audit.</p>
        </div>
    </div>

    {{-- Form --}}
    <div class="bg-white dark:bg-slate-800 rounded-3xl border border-slate-200 dark:border-slate-700 p-8 shadow-sm">
        @if ($errors->any())
            <div class="mb-6 p-4 rounded-xl bg-red-50 text-red-700 dark:bg-red-500/10 dark:text-red-400 border border-red-200 dark:border-red-500/20 text-sm">
                <p class="font-bold mb-1">Gagal memproses laporan:</p>
                <ul class="list-disc pl-5 space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('laporan.store') }}" method="POST" class="space-y-8" x-data="{ jenis: 'harian' }">
            @csrf
            
            <div class="space-y-4">
                <div class="space-y-3">
                    <label class="text-sm font-black uppercase tracking-widest text-slate-500 dark:text-slate-400">Kategori Laporan <span class="text-red-500">*</span></label>
                    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3">
                        @php
                            $jenisList = [
                                'harian'   => ['icon' => 'sun', 'label' => 'Harian'],
                                'mingguan' => ['icon' => 'calendar', 'label' => 'Mingguan'],
                                'bulanan'  => ['icon' => 'moon', 'label' => 'Bulanan'],
                                'tahunan'  => ['icon' => 'globe', 'label' => 'Tahunan'],
                            ];
                        @endphp
                        @foreach ($jenisList as $val => $data)
                            <label class="cursor-pointer relative">
                                <input type="radio" name="jenis_laporan" value="{{ $val }}" x-model="jenis" class="peer sr-only" required>
                                <div class="rounded-2xl border-2 border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 p-4 text-slate-500 transition-all hover:bg-slate-50 dark:hover:bg-slate-800 peer-checked:border-purple-500 peer-checked:bg-purple-50 dark:peer-checked:bg-purple-500/10 peer-checked:text-purple-600 dark:peer-checked:text-purple-400 shadow-sm text-center flex flex-col items-center gap-2">
                                    <i data-lucide="{{ $data['icon'] }}" class="w-6 h-6"></i>
                                    <span class="font-bold text-sm">{{ $data['label'] }}</span>
                                </div>
                                <div class="absolute top-2 right-2 hidden peer-checked:block text-purple-600 dark:text-purple-400">
                                    <i data-lucide="check-circle-2" class="w-4 h-4"></i>
                                </div>
                            </label>
                        @endforeach
                    </div>
                </div>

                <div class="space-y-3 pt-4 border-t border-slate-100 dark:border-slate-700/50">
                    <label class="text-sm font-black uppercase tracking-widest text-slate-500 dark:text-slate-400">Rentang Waktu (Periode) <span class="text-red-500">*</span></label>
                    
                    <div class="grid grid-cols-1 md:grid-cols-5 gap-4 items-center bg-white dark:bg-slate-900 p-5 rounded-2xl border border-slate-200 dark:border-slate-700 shadow-inner">
                        <div class="md:col-span-2 space-y-1.5">
                            <label for="periode_awal" class="text-xs font-bold text-slate-600 dark:text-slate-400">Dari Tanggal (Start)</label>
                            <input type="date" id="periode_awal" name="periode_awal" value="{{ old('periode_awal', date('Y-m-d')) }}" required 
                                class="w-full px-4 py-3 rounded-xl border-2 border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-800 dark:text-white focus:outline-none focus:ring-0 focus:border-purple-500 dark:focus:border-purple-400 transition-all font-medium">
                        </div>
                        
                        <div class="md:col-span-1 flex justify-center py-2 md:py-0 text-slate-300 dark:text-slate-600 mt-4">
                            <i data-lucide="arrow-right-left" class="w-6 h-6 rotate-90 md:rotate-0"></i>
                        </div>

                        <div class="md:col-span-2 space-y-1.5">
                            <label for="periode_akhir" class="text-xs font-bold text-slate-600 dark:text-slate-400">Sampai Tanggal (End)</label>
                            <input type="date" id="periode_akhir" name="periode_akhir" value="{{ old('periode_akhir', date('Y-m-d')) }}" required 
                                class="w-full px-4 py-3 rounded-xl border-2 border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-800 dark:text-white focus:outline-none focus:ring-0 focus:border-purple-500 dark:focus:border-purple-400 transition-all font-medium">
                        </div>
                    </div>
                </div>
            </div>

            <div class="pt-6 border-t border-slate-200 dark:border-slate-700 flex justify-end">
                <button type="submit" class="w-full md:w-auto flex items-center justify-center gap-2 px-8 py-4 rounded-xl text-base tracking-wide font-bold bg-slate-900 hover:bg-slate-800 dark:bg-purple-600 dark:hover:bg-purple-700 text-white shadow-xl shadow-slate-900/20 dark:shadow-purple-600/20 transition-all active:scale-[0.98]">
                    <i data-lucide="zap" class="w-5 h-5 text-yellow-500"></i>
                    Generate Dokumen Laporan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
