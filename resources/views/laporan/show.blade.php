@extends('layouts.app')

@section('title', 'Dokumen Laporan #LAP-' . str_pad($laporan->id, 4, '0', STR_PAD_LEFT))

@section('content')
<div class="max-w-6xl mx-auto space-y-6">
    
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-4 print:hidden">
        <div>
            <h1 class="text-2xl font-bold text-slate-800 dark:text-white tracking-tight flex items-center gap-2">
                <i data-lucide="file-check-2" class="w-6 h-6 text-purple-500"></i>
                Review Dokumen Laporan
            </h1>
        </div>
        <div class="flex items-center gap-3">
            <button onclick="window.print()" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-sm font-semibold bg-purple-600 hover:bg-purple-700 text-white shadow-lg shadow-purple-600/20 transition-all active:scale-95">
                <i data-lucide="printer" class="w-4 h-4"></i> Cetak PDF Laporan
            </button>
            <a href="{{ route('laporan.index') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-sm font-semibold bg-slate-100 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-slate-700 transition-colors">
                <i data-lucide="arrow-left" class="w-4 h-4"></i> Kembali
            </a>
        </div>
    </div>

    {{-- Kertas Dokumen Laporan Start --}}
    <div class="bg-slate-50 dark:bg-slate-700 rounded-3xl border border-slate-200 dark:border-slate-800 shadow-sm print:shadow-none print:border-none p-10 print:p-0 overflow-hidden relative">
        
        {{-- KOP Surat Perusahaan Template (Print Header) --}}
        <div class="flex items-center justify-between border-b-[3px] border-slate-800 dark:border-slate-600 pb-6 mb-8 text-slate-900 dark:text-white print:border-black print:text-black">
            <div class="flex items-center gap-4">
                <div class="w-16 h-16 bg-slate-900 dark:bg-white text-white dark:text-slate-900 rounded-2xl flex items-center justify-center font-black text-2xl print:bg-black print:text-white print:rounded-none">
                    LG
                </div>
                <div>
                    <h1 class="text-3xl font-black uppercase tracking-tighter">PT. NUSANTARA ABADI</h1>
                    <p class="text-sm font-semibold text-slate-600 dark:text-slate-400 print:text-gray-700 mt-1">Sistem Laporan Pergudangan Terpusat (WMS)</p>
                </div>
            </div>
            <div class="text-right border-l-2 border-slate-200 dark:border-slate-700 print:border-gray-300 pl-6 py-2">
                <p class="text-xs font-bold text-slate-400 dark:text-slate-500 uppercase tracking-widest print:text-gray-500">ID Laporan</p>
                <p class="font-mono text-xl font-bold">#LAP-{{ str_pad($laporan->id, 4, '0', STR_PAD_LEFT) }}</p>
                <div class="mt-2 text-xs text-slate-500 dark:text-slate-400 font-medium space-y-0.5 print:text-gray-600">
                    <p>Dicetak pada: {{ date('d/m/Y H:i') }}</p>
                    <p>Oleh: {{ auth()->user()->nama ?? 'Sistem' }}</p>
                </div>
            </div>
        </div>

        {{-- Judul Laporan & Periode --}}
        <div class="text-center mb-10 text-slate-900 dark:text-white print:text-black">
            <h2 class="text-2xl font-black uppercase underline underline-offset-8 decoration-2 mb-3">LAPORAN REKAPITULASI {{ $laporan->jenis_laporan }}</h2>
            <div class="inline-block bg-slate-100 dark:bg-slate-800 px-4 py-2 rounded-lg print:bg-gray-100 print:rounded-none border border-slate-200 dark:border-slate-700 print:border-gray-300">
                <p class="text-sm font-bold font-mono">
                    PERIODE: {{ \Carbon\Carbon::parse($laporan->periode_awal)->format('d/m/Y') }} S.D {{ \Carbon\Carbon::parse($laporan->periode_akhir)->format('d/m/Y') }}
                </p>
            </div>
        </div>

        {{-- Ringkasan Eksekutif (Summary Boxes) --}}
        <div class="grid grid-cols-2 gap-6 mb-10 print:break-inside-avoid">
            <div class="border-2 border-emerald-500 bg-emerald-50 text-emerald-900 p-6 rounded-2xl dark:bg-emerald-950/30 dark:text-emerald-100 print:border-gray-400 print:bg-white print:text-black print:rounded-none relative overflow-hidden">
                <div class="absolute right-0 bottom-0 opacity-10 transform translate-x-1/4 translate-y-1/4">
                    <i data-lucide="arrow-down-left" class="w-32 h-32"></i>
                </div>
                <p class="text-[11px] font-black uppercase tracking-widest text-emerald-600 dark:text-emerald-400 print:text-gray-500 mb-2">Total Kuantitas Masuk</p>
                <h3 class="text-4xl font-mono font-black">{{ number_format($laporan->total_barang_masuk, 0, ',', '.') }} <span class="text-base font-semibold opacity-70">UNIT</span></h3>
                <p class="text-xs font-semibold opacity-70 mt-2 border-t border-emerald-500/20 pt-2 print:border-gray-300">Dari {{ $transaksiMasuk->count() }} Transaksi Aktif</p>
            </div>
            <div class="border-2 border-orange-500 bg-orange-50 text-orange-900 p-6 rounded-2xl dark:bg-orange-950/30 dark:text-orange-100 print:border-gray-400 print:bg-white print:text-black print:rounded-none relative overflow-hidden">
                <div class="absolute right-0 bottom-0 opacity-10 transform translate-x-1/4 translate-y-1/4">
                    <i data-lucide="arrow-up-right" class="w-32 h-32"></i>
                </div>
                <p class="text-[11px] font-black uppercase tracking-widest text-orange-600 dark:text-orange-400 print:text-gray-500 mb-2">Total Kuantitas Keluar</p>
                <h3 class="text-4xl font-mono font-black">{{ number_format($laporan->total_barang_keluar, 0, ',', '.') }} <span class="text-base font-semibold opacity-70">UNIT</span></h3>
                <p class="text-xs font-semibold opacity-70 mt-2 border-t border-orange-500/20 pt-2 print:border-gray-300">Dari {{ $transaksiKeluar->count() }} Pengiriman / Distribusi</p>
            </div>
        </div>

        {{-- Tabel 1: Rincian Barang Masuk --}}
        <div class="mb-12 print:break-inside-avoid">
            <h4 class="font-bold text-slate-800 dark:text-white print:text-black text-lg mb-4 flex items-center border-l-4 border-emerald-500 pl-3">
                Rincian Riwayat Barang Masuk
            </h4>
            
            <div class="border border-slate-300 dark:border-slate-700 print:border-gray-400 rounded-xl overflow-hidden print:rounded-none">
                <table class="w-full text-sm text-left border-collapse print:text-[12px]">
                    <thead class="bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300 font-bold print:bg-gray-200 print:text-black">
                        <tr>
                            <th class="px-4 py-3 border-b border-slate-300 dark:border-slate-700 print:border-gray-400 w-12 text-center">No</th>
                            <th class="px-4 py-3 border-b border-slate-300 dark:border-slate-700 print:border-gray-400">Tanggal</th>
                            <th class="px-4 py-3 border-b border-slate-300 dark:border-slate-700 print:border-gray-400">Supplier Asal</th>
                            <th class="px-4 py-3 border-b border-slate-300 dark:border-slate-700 print:border-gray-400 w-1/3">Item Barang Terlibat</th>
                            <th class="px-4 py-3 border-b border-slate-300 dark:border-slate-700 print:border-gray-400 text-right">Total Qty</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 dark:divide-slate-700/50 print:divide-gray-300 text-slate-700 dark:text-slate-300 print:text-black">
                        @forelse ($transaksiMasuk as $index => $masuk)
                            <tr>
                                <td class="px-4 py-3 text-center">{{ $index + 1 }}</td>
                                <td class="px-4 py-3 font-mono text-xs">{{ \Carbon\Carbon::parse($masuk->tanggal_masuk)->format('d/m/Y') }} <br><span class="text-[10px] text-slate-500 print:text-gray-500">TM-{{ $masuk->id }}</span></td>
                                <td class="px-4 py-3 font-semibold">{{ $masuk->supplier->nama_supplier ?? '-' }}</td>
                                <td class="px-4 py-3">
                                    <ul class="list-disc pl-4 text-xs space-y-1">
                                        @foreach($masuk->detail->take(3) as $d)
                                            <li>{{ $d->barang->nama_barang }} ({{ $d->jumlah }} {{ $d->barang->satuan }})</li>
                                        @endforeach
                                        @if($masuk->detail->count() > 3)
                                            <li class="italic text-slate-500 print:text-gray-500">... dan {{ $masuk->detail->count() - 3 }} item lainnya</li>
                                        @endif
                                    </ul>
                                </td>
                                <td class="px-4 py-3 text-right font-mono font-bold">{{ $masuk->detail->sum('jumlah') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-6 text-center italic text-slate-500 print:text-gray-500">Tidak ada transaksi masuk pada periode ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Tabel 2: Rincian Barang Keluar --}}
        <div class="mb-12 print:break-inside-avoid">
            <h4 class="font-bold text-slate-800 dark:text-white print:text-black text-lg mb-4 flex items-center border-l-4 border-orange-500 pl-3">
                Rincian Riwayat Pengeluaran / Distribusi
            </h4>
            
            <div class="border border-slate-300 dark:border-slate-700 print:border-gray-400 rounded-xl overflow-hidden print:rounded-none">
                <table class="w-full text-sm text-left border-collapse print:text-[12px]">
                    <thead class="bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300 font-bold print:bg-gray-200 print:text-black">
                        <tr>
                            <th class="px-4 py-3 border-b border-slate-300 dark:border-slate-700 print:border-gray-400 w-12 text-center">No</th>
                            <th class="px-4 py-3 border-b border-slate-300 dark:border-slate-700 print:border-gray-400">Tanggal</th>
                            <th class="px-4 py-3 border-b border-slate-300 dark:border-slate-700 print:border-gray-400">Tujuan Klien / Proyek</th>
                            <th class="px-4 py-3 border-b border-slate-300 dark:border-slate-700 print:border-gray-400 w-1/3">Item Barang Terlibat</th>
                            <th class="px-4 py-3 border-b border-slate-300 dark:border-slate-700 print:border-gray-400 text-right">Total Qty</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 dark:divide-slate-700/50 print:divide-gray-300 text-slate-700 dark:text-slate-300 print:text-black">
                        @forelse ($transaksiKeluar as $index => $keluar)
                            <tr>
                                <td class="px-4 py-3 text-center">{{ $index + 1 }}</td>
                                <td class="px-4 py-3 font-mono text-xs">{{ \Carbon\Carbon::parse($keluar->tanggal_keluar)->format('d/m/Y') }} <br><span class="text-[10px] text-slate-500 print:text-gray-500">TK-{{ $keluar->id }}</span></td>
                                <td class="px-4 py-3 font-semibold">{{ Str::limit($keluar->tujuan, 40) }}</td>
                                <td class="px-4 py-3">
                                    <ul class="list-disc pl-4 text-xs space-y-1">
                                        @foreach($keluar->detail->take(3) as $d)
                                            <li>{{ $d->barang->nama_barang }} ({{ $d->jumlah }} {{ $d->barang->satuan }})</li>
                                        @endforeach
                                        @if($keluar->detail->count() > 3)
                                            <li class="italic text-slate-500 print:text-gray-500">... dan {{ $keluar->detail->count() - 3 }} item lainnya</li>
                                        @endif
                                    </ul>
                                </td>
                                <td class="px-4 py-3 text-right font-mono font-bold">{{ $keluar->detail->sum('jumlah') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-6 text-center italic text-slate-500 print:text-gray-500">Tidak ada transaksi keluar pada periode ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Signatures Footer (Tanda Tangan) --}}
        <div class="mt-20 pt-8 flex justify-end gap-20 mr-12 print:break-inside-avoid">
            <div class="text-center w-64 text-slate-900 dark:text-white print:text-black">
                <p class="text-sm font-semibold mb-2">Diketahui & Disetujui Oleh,</p>
                <p class="text-xs font-bold text-slate-500 uppercase tracking-widest print:text-gray-500">Kepala Gudang / Manajer</p>
                
                <div class="h-24"></div> {{-- Spasi TTD --}}
                
                <p class="font-bold underline underline-offset-4 decoration-2">___________________________</p>
                <p class="text-[11px] font-bold mt-1 text-slate-500 print:text-gray-500">NIP / NIK:</p>
            </div>
        </div>

    </div>
</div>
@endsection
