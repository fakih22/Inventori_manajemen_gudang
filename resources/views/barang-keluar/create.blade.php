@extends('layouts.app')

@section('title', 'Buat Pengeluaran Barang')

@section('content')
<div class="max-w-6xl mx-auto space-y-6" x-data="transaksiKeluarForm()">
    
    <div class="flex justify-between items-center mb-4">
        <h1 class="text-2xl font-bold text-slate-800 dark:text-white tracking-tight flex items-center gap-2">
            <i data-lucide="package-minus" class="w-6 h-6 text-orange-500"></i>
            Form Pengeluaran Inventaris
        </h1>
        <a href="{{ route('barang-keluar.index') }}" class="text-sm font-medium text-slate-500 hover:text-orange-600 dark:hover:text-orange-400 transition-colors flex items-center gap-1">
            <i data-lucide="arrow-left" class="w-4 h-4"></i> Kembali
        </a>
    </div>

    @if ($errors->any())
        <div class="mb-6 p-4 rounded-xl bg-red-50 text-red-700 dark:bg-red-500/10 dark:text-red-400 border border-red-200 dark:border-red-500/20 text-sm">
            <ul class="list-disc pl-5 space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="mb-6 p-4 bg-blue-50 dark:bg-blue-500/10 border border-blue-200 dark:border-blue-500/20 rounded-xl flex items-start gap-3 shadow-inner">
        <i data-lucide="info" class="w-5 h-5 text-blue-500 flex-shrink-0 mt-0.5"></i>
        <div>
            <p class="text-sm font-bold text-blue-800 dark:text-blue-400">Pastikan ketersediaan stok fisik sesuai</p>
            <p class="text-xs text-blue-600 dark:text-blue-300 mt-1">Sistem akan otomatis mengurangi jumlah stok dari kalkulasi gudang saat transaksi ini disimpan.</p>
        </div>
    </div>

    <form action="{{ route('barang-keluar.store') }}" method="POST" class="space-y-6">
        @csrf
        
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            {{-- Kolom Kiri: Info Umum Transaksi --}}
            <div class="lg:col-span-1 space-y-6">
                <div class="bg-white dark:bg-slate-800 rounded-3xl border border-slate-200 dark:border-slate-700 p-6 shadow-sm space-y-5">
                    <h3 class="font-bold text-slate-800 dark:text-white pb-3 border-b border-slate-100 dark:border-slate-700/50">Info Tujuan</h3>
                    
                    <div class="space-y-2">
                        <label for="tanggal_keluar" class="text-sm font-semibold text-slate-700 dark:text-slate-300">Tanggal Pengeluaran <span class="text-red-500">*</span></label>
                        <input type="date" id="tanggal_keluar" name="tanggal_keluar" value="{{ old('tanggal_keluar', date('Y-m-d')) }}" required 
                            class="w-full px-4 py-3 rounded-xl border border-slate-200 dark:border-slate-600 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 focus:outline-none focus:ring-2 focus:ring-orange-500/50 transition-all">
                    </div>

                    <div class="space-y-2">
                        <label for="tujuan" class="text-sm font-semibold text-slate-700 dark:text-slate-300">Tujuan / Identitas Proyek <span class="text-red-500">*</span></label>
                        <textarea id="tujuan" name="tujuan" required rows="3" placeholder="Contoh: Pengiriman ke Cabang Bekasi, Proyek Gedung A..." 
                            class="w-full px-4 py-3 rounded-xl border border-slate-200 dark:border-slate-600 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 focus:outline-none focus:ring-2 focus:ring-orange-500/50 transition-all placeholder-slate-400 dark:placeholder-slate-500">{{ old('tujuan') }}</textarea>
                    </div>
                </div>

                {{-- Action Panel --}}
                <div class="bg-orange-50 dark:bg-orange-500/10 rounded-3xl border border-orange-200 dark:border-orange-500/20 p-6 shadow-inner space-y-4">
                    <div class="flex justify-between items-center text-orange-800 dark:text-orange-400 pb-2 border-b border-orange-200/50 dark:border-orange-500/30">
                        <span class="font-semibold text-sm">Item Terpilih</span>
                        <span class="text-lg font-bold font-mono" x-text="items.length">0</span>
                    </div>
                    <div class="flex justify-between items-center text-orange-900 dark:text-orange-300">
                        <span class="font-bold text-sm">Estimasi Nilai Keluar</span>
                        <span class="text-2xl font-black font-mono tracking-tight" x-text="formatRupiah(grandTotal())">0</span>
                    </div>
                    <button type="submit" :disabled="items.length === 0" class="w-full mt-4 flex items-center justify-center gap-2 px-6 py-4 rounded-xl text-base font-bold bg-orange-600 hover:bg-orange-700 disabled:opacity-50 disabled:cursor-not-allowed text-white shadow-lg shadow-orange-600/20 transition-all active:scale-[0.98]">
                        <i data-lucide="send" class="w-5 h-5"></i>
                        Proses Pengeluaran
                    </button>
                </div>
            </div>

            {{-- Kolom Kanan: Multiple Line Items --}}
            <div class="lg:col-span-2">
                <div class="bg-white dark:bg-slate-800 rounded-3xl border border-slate-200 dark:border-slate-700 shadow-sm overflow-hidden">
                    <div class="px-6 py-4 border-b border-slate-100 dark:border-slate-700/50 flex justify-between items-center bg-slate-50 dark:bg-slate-800/50">
                        <h3 class="font-bold text-slate-800 dark:text-white">Daftar Barang Keluar</h3>
                        <button type="button" @click="addItem()" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-bold bg-blue-100 dark:bg-blue-500/20 text-blue-700 dark:text-blue-400 hover:bg-blue-200 dark:hover:bg-blue-500/30 transition-colors border border-blue-200 dark:border-blue-500/30">
                            <i data-lucide="plus" class="w-3 h-3"></i> Baris Baru
                        </button>
                    </div>

                    <div class="divide-y divide-slate-100 dark:divide-slate-700/50">
                        <template x-for="(item, index) in items" :key="index">
                            <div class="p-6 grid grid-cols-1 md:grid-cols-12 gap-4 items-end relative group hover:bg-slate-50 dark:hover:bg-slate-700/20 transition-colors">
                                
                                {{-- Hidden identifier for array index --}}
                                <input type="hidden" :name="'items['+index+'][id]'" :value="item.id">

                                <div class="md:col-span-1 text-center font-mono text-xs font-bold text-slate-400 dark:text-slate-500 pb-3" x-text="index + 1"></div>

                                <div class="md:col-span-4 space-y-1.5">
                                    <label class="flex justify-between text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">
                                        <span>Item Barang <span class="text-red-500">*</span></span>
                                        <span class="text-[10px] text-blue-500 ml-1" x-show="item.current_stock !== null" x-text="'Stok: ' + item.current_stock"></span>
                                    </label>
                                    <select :name="'items['+index+'][barang_id]'" x-model="item.barang_id" @change="updateStock(index)" required class="w-full text-sm px-3 py-2.5 rounded-lg border border-slate-200 dark:border-slate-600 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 focus:outline-none focus:ring-2 focus:ring-orange-500/50 shadow-sm cursor-pointer">
                                        <option value="" disabled>Pilih Barang Dari Gudang...</option>
                                        @foreach ($barangs as $b)
                                            <option value="{{ $b->id }}" data-price="{{ $b->harga_beli }}" data-stok="{{ $b->total_stok }}">{{ $b->kode_barang }} - {{ $b->nama_barang }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="md:col-span-2 space-y-1.5">
                                    <label class="text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Jumlah (Qty) <span class="text-red-500">*</span></label>
                                    <div class="relative">
                                        <input type="number" :name="'items['+index+'][jumlah]'" x-model.number="item.jumlah" min="1" :max="item.current_stock || ''" required placeholder="0"
                                            class="w-full text-center font-mono text-sm px-3 py-2.5 rounded-lg border border-slate-200 dark:border-slate-600 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 focus:outline-none focus:ring-2 focus:ring-orange-500/50 shadow-sm text-center">
                                    </div>
                                    <p class="text-[10px] text-red-500 mt-1 absolute" x-show="item.current_stock !== null && item.jumlah > item.current_stock">Lebih dari stok!</p>
                                </div>

                                <div class="md:col-span-2 space-y-1.5">
                                    <label class="text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Harga @ <span class="text-red-500">*</span></label>
                                    <input type="number" :name="'items['+index+'][harga]'" x-model.number="item.harga" min="0" step="1" required 
                                        class="w-full text-right font-mono text-sm px-3 py-2.5 rounded-lg border border-slate-200 dark:border-slate-600 bg-orange-50 dark:bg-slate-900 text-orange-700 dark:text-orange-400 focus:outline-none focus:ring-2 focus:ring-orange-500/50 shadow-sm font-semibold border-b-2 border-b-orange-400/50">
                                </div>

                                <div class="md:col-span-2 space-y-1.5">
                                    <label class="text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Subtotal</label>
                                    <input type="text" :value="formatRupiah(item.jumlah * item.harga)" readonly tabindex="-1"
                                        class="w-full text-right font-mono text-sm px-3 py-2.5 rounded-lg border border-slate-200 dark:border-slate-700 bg-slate-100 dark:bg-slate-800/80 text-slate-500 dark:text-slate-400 shadow-inner cursor-not-allowed outline-none">
                                </div>

                                <div class="md:col-span-1 text-center pb-1">
                                    <button type="button" @click="removeItem(index)" class="p-2 rounded-lg text-slate-400 hover:text-red-500 hover:bg-red-50 dark:hover:bg-red-500/10 transition-colors" title="Batal Hapus Baris" x-show="items.length > 1">
                                        <i data-lucide="trash-2" class="w-5 h-5"></i>
                                    </button>
                                </div>

                            </div>
                        </template>
                    </div>

                    <div x-show="items.length === 0" class="p-12 text-center">
                        <i data-lucide="boxes" class="w-12 h-12 mx-auto text-slate-300 dark:text-slate-600 mb-4"></i>
                        <p class="text-slate-500 dark:text-slate-400 font-medium">Boks pengeluaran kosong.</p>
                        <button type="button" @click="addItem()" class="mt-4 px-4 py-2 text-sm font-bold bg-orange-100 text-orange-600 rounded-lg hover:bg-orange-200 transition-colors">Tambah Barang Pertama</button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    function transaksiKeluarForm() {
        return {
            items: [
                { id: Date.now(), barang_id: '', jumlah: 1, current_stock: null, harga: 0 }
            ],
            
            addItem() {
                this.items.push({
                    id: Date.now(),
                    barang_id: '',
                    jumlah: 1,
                    current_stock: null,
                    harga: 0
                });
                this.$nextTick(() => { lucide.createIcons(); });
            },
            
            removeItem(index) {
                if(this.items.length > 1) {
                    this.items.splice(index, 1);
                }
            },

            updateStock(index) {
                this.$nextTick(() => {
                    const select = document.querySelector(`select[name="items[${index}][barang_id]"]`);
                    const option = select.options[select.selectedIndex];
                    if(option && option.dataset.stok) {
                        this.items[index].current_stock = parseInt(option.dataset.stok);
                        if (this.items[index].jumlah > this.items[index].current_stock) {
                            this.items[index].jumlah = this.items[index].current_stock;
                        }
                        if (option.dataset.price) {
                            this.items[index].harga = parseFloat(option.dataset.price);
                        }
                    } else {
                        this.items[index].current_stock = null;
                        this.items[index].harga = 0;
                    }
                });
            },

            grandTotal() {
                return this.items.reduce((total, item) => total + ((item.jumlah || 0) * (item.harga || 0)), 0);
            },

            formatRupiah(number) {
                return new Intl.NumberFormat('id-ID', {
                    style: 'currency',
                    currency: 'IDR',
                    minimumFractionDigits: 0,
                    maximumFractionDigits: 0
                }).format(number || 0);
            }
        }
    }
</script>
@endpush
