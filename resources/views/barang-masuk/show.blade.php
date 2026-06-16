@extends('layouts.app')

@section('title', 'Detail Transaksi Masuk #TM-' . str_pad($transaksiMasuk->id, 5, '0', STR_PAD_LEFT))

@section('content')
<div class="max-w-5xl mx-auto space-y-6">
    
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-800 dark:text-white tracking-tight flex items-center gap-2">
                <i data-lucide="clipboard-list" class="w-6 h-6 text-emerald-500"></i>
                Bukti Penerimaan Barang
            </h1>
            <p class="text-sm font-mono text-slate-500 dark:text-slate-300 mt-1 pl-8">No. Ref: TM-{{ str_pad($transaksiMasuk->id, 5, '0', STR_PAD_LEFT) }}</p>
        </div>
        <div class="flex items-center gap-3">
            <button onclick="window.print()" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-semibold bg-blue-600 hover:bg-blue-700 text-white shadow-lg shadow-blue-600/20 transition-all">
                <i data-lucide="printer" class="w-4 h-4"></i> Cetak / PDF
            </button>
            <a href="{{ route('barang-masuk.index') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-semibold bg-slate-100 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-slate-700 transition-colors">
                <i data-lucide="arrow-left" class="w-4 h-4"></i> Kembali
            </a>
        </div>
    </div>

    @if($transaksiMasuk->status === 'dibatalkan')
        <div class="bg-red-50 dark:bg-red-500/10 border border-red-200 dark:border-red-500/20 rounded-2xl p-5 flex items-start gap-4">
            <div class="w-10 h-10 rounded-full bg-red-100 dark:bg-red-500/20 flex items-center justify-center flex-shrink-0">
                <i data-lucide="x-octagon" class="w-5 h-5 text-red-600 dark:text-red-400"></i>
            </div>
            <div>
                <h3 class="font-bold text-red-800 dark:text-red-400 text-lg">Transaksi Dibatalkan</h3>
                <p class="text-red-600 dark:text-red-300 text-sm mt-1 mb-2">Stok barang pada transaksi ini telah ditarik ulang (di-reverse) dari gudang secara otomatis.</p>
                <div class="bg-white dark:bg-red-950/50 p-3 rounded-lg border border-red-100 dark:border-red-900/50 text-sm overflow-hidden">
                    <span class="font-semibold text-red-800 dark:text-red-300 block mb-1">Alasan Pembatalan:</span>
                    <span class="text-slate-700 dark:text-slate-300 italic">"{{ $transaksiMasuk->keterangan_batal }}"</span>
                </div>
            </div>
        </div>
    @endif

    <div class="bg-slate-50 dark:bg-slate-800/90 rounded-3xl border border-slate-200 dark:border-slate-600 p-8 shadow-sm print:shadow-none print:border-none">
        
        {{-- Header Dokumen --}}
        <div class="flex justify-between items-start border-b-2 border-slate-100 dark:border-slate-600 pb-6 mb-6">
            <div>
                <h2 class="text-3xl font-black tracking-tighter text-slate-900 dark:text-white uppercase mb-2">INVOICE MASUK</h2>
                <div class="text-sm font-medium text-slate-500 dark:text-slate-300 space-y-1">
                    <p>Tanggal Diterima: <span class="text-slate-800 dark:text-white font-bold">{{ \Carbon\Carbon::parse($transaksiMasuk->tanggal_masuk)->translatedFormat('d F Y') }}</span></p>
                    <p>Diproses Oleh: <span class="text-slate-800 dark:text-white font-bold">{{ $transaksiMasuk->user->nama ?? 'Sistem' }}</span></p>
                </div>
            </div>
            <div class="text-right">
                <p class="text-xs uppercase tracking-widest font-bold text-slate-400 dark:text-slate-300 mb-1">Supplier Pengirim</p>
                <h3 class="text-lg font-bold text-emerald-600 dark:text-emerald-300 mb-1">{{ $transaksiMasuk->supplier->nama_supplier }}</h3>
                <p class="text-sm text-slate-600 dark:text-slate-200">{{ $transaksiMasuk->supplier->no_telepon }}</p>
                <p class="text-sm text-slate-600 dark:text-slate-200 max-w-xs ml-auto">{{ $transaksiMasuk->supplier->alamat }}</p>
            </div>
        </div>

        {{-- Tabel Item --}}
        <div class="overflow-x-auto min-h-[300px]">
            <table class="w-full text-sm text-left border-collapse">
                <thead class="bg-slate-100 dark:bg-emerald-900/30 text-slate-600 dark:text-emerald-300 font-bold border-y border-slate-200 dark:border-emerald-800/40 print:bg-slate-100">
                    <tr>
                        <th class="px-4 py-3 w-12 text-center">No</th>
                        <th class="px-4 py-3">Deskripsi Barang</th>
                        <th class="px-4 py-3 text-center">Qty / Satuan</th>
                        <th class="px-4 py-3 text-right">Harga Satuan (Rp)</th>
                        <th class="px-4 py-3 text-right">Subtotal (Rp)</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-700">
                    @php $grandTotal = 0; @endphp
                    @foreach ($transaksiMasuk->detail as $index => $item)
                        @php 
                            $subtotal = $item->jumlah * $item->harga;
                            $grandTotal += $subtotal;
                        @endphp
                        <tr class="hover:bg-slate-50 dark:hover:bg-slate-700/60">
                            <td class="px-4 py-4 text-center text-slate-500 dark:text-slate-300 font-semibold">{{ $index + 1 }}</td>
                            <td class="px-4 py-4">
                                <p class="font-bold text-slate-800 dark:text-white">{{ $item->barang->nama_barang }}</p>
                                <p class="font-mono text-xs text-slate-500 dark:text-emerald-400/80">{{ $item->barang->kode_barang }}</p>
                            </td>
                            <td class="px-4 py-4 text-center">
                                <span class="font-bold text-base px-2 py-1 bg-slate-100 dark:bg-slate-700 rounded-md text-slate-800 dark:text-white">{{ $item->jumlah }}</span>
                                <span class="text-xs text-slate-500 dark:text-slate-300 ml-1">{{ $item->barang->satuan }}</span>
                            </td>
                            <td class="px-4 py-4 text-right font-mono text-slate-600 dark:text-slate-200">
                                {{ number_format($item->harga, 0, ',', '.') }}
                            </td>
                            <td class="px-4 py-4 text-right font-mono font-bold text-slate-800 dark:text-emerald-300">
                                {{ number_format($subtotal, 0, ',', '.') }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot class="border-t-2 border-slate-200 dark:border-emerald-700/50">
                    <tr class="bg-emerald-50 dark:bg-emerald-900/20 print:bg-slate-100">
                        <td colspan="4" class="px-4 py-5 font-black text-right text-emerald-800 dark:text-emerald-300 uppercase tracking-widest text-sm">Grand Total</td>
                        <td class="px-4 py-5 text-right font-mono font-black text-xl text-emerald-600 dark:text-emerald-300">
                            Rp {{ number_format($grandTotal, 0, ',', '.') }}
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>

        {{-- Footer area & Cancel Form --}}
        <div class="mt-12 flex flex-col md:flex-row justify-between items-end border-t border-slate-100 dark:border-slate-600 pt-6 print:hidden">
            <div class="w-full md:w-1/2">
                @if($transaksiMasuk->status === 'aktif')
                    <div x-data="{ open: false }" class="relative">
                        <button @click="open = !open" type="button" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-semibold text-red-600 bg-red-50 hover:bg-red-100 border border-red-200 transition-colors dark:bg-red-500/10 dark:text-red-400 dark:border-red-500/20 dark:hover:bg-red-500/20">
                            <i data-lucide="alert-triangle" class="w-4 h-4"></i> Batalkan Transaksi Ini
                        </button>

                        {{-- Modal Cancel Alert --}}
                        <div x-show="open" style="display: none;" class="absolute bottom-full left-0 mb-3 w-[400px] z-10 bg-slate-50 dark:bg-slate-700 border border-red-200 dark:border-red-900 shadow-2xl rounded-2xl p-5" x-transition.opacity>
                            <h4 class="font-bold text-red-600 dark:text-red-400 mb-2">Konfirmasi Pembatalan</h4>
                            <p class="text-xs text-slate-600 dark:text-slate-400 mb-4 leading-relaxed">Membatalkan transaksi akan secara otomatis <strong>mengurangi ulang stok barang</strong> di gudang. Masukkan alasan pembatalan untuk riwayat audit log.</p>
                            
                            <form action="{{ route('barang-masuk.cancel', $transaksiMasuk->id) }}" method="POST" class="space-y-3">
                                @csrf
                                <textarea name="keterangan_batal" required placeholder="Contoh: Barang diretur karena rusak..." rows="2" class="w-full px-3 py-2 text-sm border border-slate-300 dark:border-slate-600 rounded-lg dark:bg-slate-900 focus:outline-none focus:border-red-500 focus:ring-1 focus:ring-red-500"></textarea>
                                <div class="flex gap-2 justify-end">
                                    <button type="button" @click="open = false" class="px-3 py-1.5 text-xs font-semibold rounded-lg bg-slate-100 dark:bg-slate-700 text-slate-600 dark:text-slate-300 hover:bg-slate-200">Kembali</button>
                                    <button type="submit" class="px-3 py-1.5 text-xs font-semibold rounded-lg bg-red-600 text-white hover:bg-red-700 shadow flex items-center gap-1"><i data-lucide="check" class="w-3 h-3"></i> Ya, Batalkan</button>
                                </div>
                            </form>
                        </div>
                    </div>
                @endif
            </div>
            
            <div class="text-center mt-6 md:mt-0">
                <p class="text-xs uppercase tracking-widest font-bold text-slate-400 dark:text-slate-300 mb-12">Disetujui Oleh</p>
                <div class="h-10"></div>
                <p class="font-bold text-slate-800 dark:text-white underline underline-offset-4 decoration-slate-300 dark:decoration-slate-500">{{ $transaksiMasuk->user->nama ?? 'Administrator' }}</p>
                <p class="text-[11px] text-slate-500 dark:text-slate-400 mt-1">Sistem Manajemen Gudang</p>
            </div>
        </div>
    </div>
</div>
@endsection
