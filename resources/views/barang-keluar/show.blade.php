@extends('layouts.app')

@section('title', 'Detail Barang Keluar #TK-' . str_pad($transaksiKeluar->id, 5, '0', STR_PAD_LEFT))

@section('content')
<div class="max-w-5xl mx-auto space-y-6">
    
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-800 dark:text-white tracking-tight flex items-center gap-2">
                <i data-lucide="file-output" class="w-6 h-6 text-orange-500"></i>
                Surat Jalan Pengeluaran / Delivery Order
            </h1>
            <p class="text-sm font-mono text-slate-500 dark:text-slate-400 mt-1 pl-8">No. Ref: TK-{{ str_pad($transaksiKeluar->id, 5, '0', STR_PAD_LEFT) }}</p>
        </div>
        <div class="flex items-center gap-3">
            <button onclick="window.print()" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-semibold bg-blue-600 hover:bg-blue-700 text-white shadow-lg shadow-blue-600/20 transition-all">
                <i data-lucide="printer" class="w-4 h-4"></i> Cetak Dokumen
            </button>
            <a href="{{ route('barang-keluar.index') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-semibold bg-slate-100 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-slate-700 transition-colors">
                <i data-lucide="arrow-left" class="w-4 h-4"></i> Kembali
            </a>
        </div>
    </div>

    @if($transaksiKeluar->status === 'dibatalkan')
        <div class="bg-red-50 dark:bg-red-500/10 border border-red-200 dark:border-red-500/20 rounded-2xl p-5 flex items-start gap-4">
            <div class="w-10 h-10 rounded-full bg-red-100 dark:bg-red-500/20 flex items-center justify-center flex-shrink-0">
                <i data-lucide="x-octagon" class="w-5 h-5 text-red-600 dark:text-red-400"></i>
            </div>
            <div>
                <h3 class="font-bold text-red-800 dark:text-red-400 text-lg">Transaksi Pengiriman Dibatalkan</h3>
                <p class="text-red-600 dark:text-red-300 text-sm mt-1 mb-2">Stok barang pada transaksi ini telah dikembalikan secara otomatis ke dalam kapasitas gudang.</p>
                <div class="bg-white dark:bg-red-950/50 p-3 rounded-lg border border-red-100 dark:border-red-900/50 text-sm overflow-hidden">
                    <span class="font-semibold text-red-800 dark:text-red-300 block mb-1">Alasan Pembatalan:</span>
                    <span class="text-slate-700 dark:text-slate-300 italic">"{{ $transaksiKeluar->keterangan_batal }}"</span>
                </div>
            </div>
        </div>
    @endif

    <div class="relative bg-slate-50 dark:bg-slate-800/90 rounded-3xl border border-slate-200 dark:border-slate-600 p-8 shadow-sm print:shadow-none print:border-none print:p-0">
        
        {{-- Watermark if Cancelled --}}
        @if($transaksiKeluar->status === 'dibatalkan')
            <div class="absolute inset-0 flex items-center justify-center pointer-events-none opacity-10 z-0">
                <h2 class="text-8xl font-black text-red-600 -rotate-12 uppercase tracking-widest print:text-5xl">BATAL</h2>
            </div>
        @endif

        {{-- Header Dokumen --}}
        <div class="relative z-10 flex justify-between items-start border-b-2 border-slate-100 dark:border-slate-600 pb-6 mb-6">
            <div>
                <h2 class="text-3xl font-black tracking-tighter text-slate-900 dark:text-white uppercase mb-2">SURAT JALAN</h2>
                <div class="text-sm font-medium text-slate-500 dark:text-slate-300 space-y-1">
                    <p>Tanggal Keluar: <span class="text-slate-800 dark:text-white font-bold">{{ \Carbon\Carbon::parse($transaksiKeluar->tanggal_keluar)->translatedFormat('d F Y') }}</span></p>
                    <p>Petugas Gudang: <span class="text-slate-800 dark:text-white font-bold">{{ $transaksiKeluar->user->nama ?? 'Sistem / Anonim' }}</span></p>
                </div>
            </div>
            <div class="text-right max-w-sm">
                <p class="text-xs uppercase tracking-widest font-bold text-slate-400 dark:text-slate-300 mb-2 border-b border-slate-200 dark:border-slate-600 pb-1">Tujuan / Identitas Proyek</p>
                <h3 class="text-lg font-bold text-orange-600 dark:text-orange-300 pt-1 leading-snug">{{ $transaksiKeluar->tujuan }}</h3>
            </div>
        </div>

        {{-- Tabel Item --}}
        <div class="relative z-10 overflow-x-auto min-h-[300px]">
            <table class="w-full text-sm text-left border-collapse">
                <thead class="bg-slate-100 dark:bg-emerald-900/30 text-slate-600 dark:text-emerald-300 font-bold border-y border-slate-200 dark:border-emerald-800/40 print:bg-slate-100">
                    <tr>
                        <th class="px-4 py-3 w-12 text-center">No</th>
                        <th class="px-4 py-3">Kode / Deskripsi Barang</th>
                        <th class="px-4 py-3 text-center">Qty Dikirim</th>
                        <th class="px-4 py-3">Satuan</th>
                        <th class="px-4 py-3 text-right">Harga @</th>
                        <th class="px-4 py-3 text-right">Subtotal</th>
                        <th class="px-4 py-3 text-center print:table-cell hidden">Checklist</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-700">
                    @php $totalQty = 0; $grandTotal = 0; @endphp
                    @foreach ($transaksiKeluar->detail as $index => $item)
                        @php 
                            $totalQty += $item->jumlah; 
                            $grandTotal += ($item->jumlah * $item->harga);
                        @endphp
                        <tr class="hover:bg-slate-50 dark:hover:bg-slate-700/60">
                            <td class="px-4 py-4 text-center text-slate-500 dark:text-slate-300 font-semibold">{{ $index + 1 }}</td>
                            <td class="px-4 py-4">
                                <p class="font-bold text-slate-800 dark:text-white text-base mb-0.5">{{ $item->barang->nama_barang }}</p>
                                <p class="font-mono text-xs text-slate-500 dark:text-emerald-400/80">{{ $item->barang->kode_barang }}</p>
                            </td>
                            <td class="px-4 py-4 text-center font-mono font-black text-xl text-slate-800 dark:text-white">
                                {{ $item->jumlah }}
                            </td>
                            <td class="px-4 py-4 text-slate-600 dark:text-slate-200 font-medium">
                                {{ $item->barang->satuan }}
                            </td>
                            <td class="px-4 py-4 text-right font-mono text-slate-600 dark:text-slate-200">
                                Rp {{ number_format($item->harga, 0, ',', '.') }}
                            </td>
                            <td class="px-4 py-4 text-right font-mono font-bold text-orange-600 dark:text-orange-300 tracking-tight">
                                Rp {{ number_format($item->jumlah * $item->harga, 0, ',', '.') }}
                            </td>
                            <td class="px-4 py-4 text-center print:table-cell hidden">
                                <div class="w-6 h-6 border-2 border-slate-300 mx-auto rounded"></div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot class="border-t-2 border-slate-200 dark:border-emerald-700/50">
                    <tr class="bg-orange-50 dark:bg-emerald-900/20 print:bg-slate-100">
                        <td colspan="2" class="px-4 py-4 font-black text-right text-orange-800 dark:text-emerald-300 uppercase tracking-widest text-sm">Total Tally Kuantitas</td>
                        <td class="px-4 py-4 text-center font-mono font-black text-2xl text-orange-600 dark:text-white">
                            {{ number_format($totalQty, 0, ',', '.') }}
                        </td>
                        <td colspan="1"></td>
                        <td class="px-4 py-4 font-black text-right text-orange-800 dark:text-emerald-300 uppercase tracking-widest text-sm">Total Biaya</td>
                        <td class="px-4 py-4 text-right font-mono font-black text-xl text-orange-600 dark:text-orange-300 tracking-tight">
                           Rp {{ number_format($grandTotal, 0, ',', '.') }}
                        </td>
                        <td class="print:table-cell hidden"></td>
                    </tr>
                </tfoot>
            </table>
        </div>

        {{-- Footer area & Cancel Form --}}
        <div class="relative z-10 flex flex-col items-center mt-12 border-t border-slate-100 dark:border-slate-600 pt-8 mt-20 pb-4">
            
            <div class="w-full flex justify-between px-10">
                <div class="text-center">
                    <p class="text-[10px] uppercase tracking-widest font-bold text-slate-400 dark:text-slate-300 mb-16">Penerima Barang / Ekspedisi</p>
                    <div class="border-b border-slate-300 dark:border-slate-500 w-48 mb-2"></div>
                    <p class="text-xs text-slate-500 dark:text-slate-400">(Nama Terang & Tanda Tangan)</p>
                </div>
                <div class="text-center">
                    <p class="text-[10px] uppercase tracking-widest font-bold text-slate-400 dark:text-slate-300 mb-16">Petugas Gudang / Checker</p>
                    <div class="border-b border-slate-300 dark:border-slate-500 w-48 font-bold text-slate-800 dark:text-white pb-2 flex justify-center">
                        {{ $transaksiKeluar->user->nama ?? 'Administrator' }}
                    </div>
                </div>
            </div>

            @if($transaksiKeluar->status === 'aktif')
                <div class="w-full mt-16 text-center print:hidden border-t border-slate-100 dark:border-slate-700/50 pt-8" x-data="{ open: false }">
                    <button @click="open = !open" type="button" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-semibold text-red-600 bg-red-50 hover:bg-red-100 border border-red-200 transition-colors mx-auto dark:bg-red-500/10 dark:text-red-400 dark:border-red-500/20 dark:hover:bg-red-500/20">
                        <i data-lucide="alert-triangle" class="w-4 h-4"></i> Batalkan & Retur Stok
                    </button>

                    <div x-show="open" style="display: none;" class="mt-4 mx-auto w-full max-w-lg bg-slate-50 dark:bg-slate-700 border border-red-200 dark:border-red-900 shadow-2xl rounded-2xl p-6 text-left" x-transition.opacity>
                        <h4 class="font-bold text-red-600 dark:text-red-400 mb-2">Konfirmasi Pembatalan Surat Jalan</h4>
                        <p class="text-xs text-slate-600 dark:text-slate-400 mb-4 leading-relaxed">Membatalkan transaksi ini akan secara otomatis <strong>mengembalikan kuantitas barang ke stok gudang</strong>. Mohon pastikan barang fisik sudah dikembalikan ke dalam gudang.</p>
                        
                        <form action="{{ route('barang-keluar.cancel', $transaksiKeluar->id) }}" method="POST" class="space-y-3">
                            @csrf
                            <textarea name="keterangan_batal" required placeholder="Contoh: Pengiriman dibatalkan oleh pihak klien, barang diretur utuh..." rows="3" class="w-full px-3 py-2 text-sm border border-slate-300 dark:border-slate-600 rounded-lg dark:bg-slate-900 focus:outline-none focus:border-red-500 focus:ring-1 focus:ring-red-500"></textarea>
                            <div class="flex gap-2 justify-end">
                                <button type="button" @click="open = false" class="px-4 py-2 text-xs font-semibold rounded-lg bg-slate-100 dark:bg-slate-700 text-slate-600 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-slate-600">Batal Menyimpan</button>
                                <button type="submit" class="px-4 py-2 text-xs font-semibold rounded-lg bg-red-600 text-white hover:bg-red-700 shadow flex items-center gap-1.5"><i data-lucide="check" class="w-3.5 h-3.5"></i> Proses Retur Stok Gudang</button>
                            </div>
                        </form>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
