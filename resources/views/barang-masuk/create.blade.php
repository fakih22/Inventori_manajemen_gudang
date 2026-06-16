@extends('layouts.app')

@section('title', 'Buat Transaksi Masuk')

@section('content')
<div class="max-w-6xl mx-auto space-y-6" x-data="transaksiForm()">
    
    <div class="flex justify-between items-center mb-4">
        <h1 class="text-2xl font-bold text-slate-800 dark:text-white tracking-tight flex items-center gap-2">
            <i data-lucide="package-plus" class="w-6 h-6 text-emerald-500"></i>
            Penerimaan Barang Baru
        </h1>
        <a href="{{ route('barang-masuk.index') }}" class="text-sm font-medium text-slate-500 hover:text-emerald-600 dark:hover:text-emerald-400 transition-colors flex items-center gap-1">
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

    <form action="{{ route('barang-masuk.store') }}" method="POST" class="space-y-6">
        @csrf
        
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            {{-- Kolom Kiri: Info Umum Transaksi --}}
            <div class="lg:col-span-1 space-y-6">
                <div class="bg-white dark:bg-slate-800 rounded-3xl border border-slate-200 dark:border-slate-700 p-6 shadow-sm space-y-5">
                    <h3 class="font-bold text-slate-800 dark:text-white pb-3 border-b border-slate-100 dark:border-slate-700/50">Informasi Pengiriman</h3>
                    
                    <div class="space-y-2">
                        <label for="tanggal_masuk" class="text-sm font-semibold text-slate-700 dark:text-slate-300">Tanggal Terima <span class="text-red-500">*</span></label>
                        <input type="date" id="tanggal_masuk" name="tanggal_masuk" value="{{ old('tanggal_masuk', date('Y-m-d')) }}" required 
                            class="w-full px-4 py-3 rounded-xl border border-slate-200 dark:border-slate-600 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 focus:outline-none focus:ring-2 focus:ring-emerald-500/50 transition-all">
                    </div>

                    <div class="space-y-2">
                        <label for="supplier_id" class="text-sm font-semibold text-slate-700 dark:text-slate-300">Supplier / Vendor <span class="text-red-500">*</span></label>
                        <select id="supplier_id" name="supplier_id" required class="w-full px-4 py-3 rounded-xl border border-slate-200 dark:border-slate-600 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 focus:outline-none focus:ring-2 focus:ring-emerald-500/50 transition-all cursor-pointer">
                            <option value="" disabled selected>Pilih Supplier...</option>
                            @foreach ($suppliers as $supplier)
                                <option value="{{ $supplier->id }}" {{ old('supplier_id') == $supplier->id ? 'selected' : '' }}>{{ $supplier->nama_supplier }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                {{-- Action Panel --}}
                <div class="bg-emerald-50 dark:bg-emerald-500/10 rounded-3xl border border-emerald-200 dark:border-emerald-500/20 p-6 shadow-inner space-y-4">
                    <div class="flex justify-between items-center text-emerald-800 dark:text-emerald-400 pb-2 border-b border-emerald-200/50 dark:border-emerald-500/30">
                        <span class="font-semibold text-sm">Total Varian Barang</span>
                        <span class="text-lg font-bold font-mono" x-text="items.length">0</span>
                    </div>
                    <div class="flex justify-between items-center text-emerald-900 dark:text-emerald-300">
                        <span class="font-bold text-sm">Estimasi Biaya</span>
                        <span class="text-2xl font-black font-mono tracking-tight" x-text="formatRupiah(grandTotal())">0</span>
                    </div>
                    <button type="submit" :disabled="items.length === 0" class="w-full mt-4 flex items-center justify-center gap-2 px-6 py-4 rounded-xl text-base font-bold bg-emerald-600 hover:bg-emerald-700 disabled:opacity-50 disabled:cursor-not-allowed text-white shadow-lg shadow-emerald-600/20 transition-all active:scale-[0.98]">
                        <i data-lucide="save" class="w-5 h-5"></i>
                        Simpan Transaksi
                    </button>
                </div>
            </div>

            {{-- Kolom Kanan: Multiple Line Items --}}
            <div class="lg:col-span-2">
                <div class="bg-white dark:bg-slate-800 rounded-3xl border border-slate-200 dark:border-slate-700 shadow-sm overflow-hidden">
                    <div class="px-6 py-4 border-b border-slate-100 dark:border-slate-700/50 flex justify-between items-center bg-slate-50 dark:bg-slate-800/50">
                        <h3 class="font-bold text-slate-800 dark:text-white">Rincian Barang Diterima</h3>
                        <button type="button" @click="addItem()" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-bold bg-blue-100 dark:bg-blue-500/20 text-blue-700 dark:text-blue-400 hover:bg-blue-200 dark:hover:bg-blue-500/30 transition-colors border border-blue-200 dark:border-blue-500/30">
                            <i data-lucide="plus" class="w-3 h-3"></i> Tambah Baris
                        </button>
                    </div>

                    <div class="divide-y divide-slate-100 dark:divide-slate-700">
                        <template x-for="(item, index) in items" :key="index">
                            <div class="p-6 grid grid-cols-1 md:grid-cols-12 gap-4 items-end relative group hover:bg-slate-50 dark:hover:bg-slate-700/20 transition-colors">
                                
                                {{-- Hidden identifier for array index --}}
                                <input type="hidden" :name="'items['+index+'][id]'" :value="item.id">

                                <div class="md:col-span-1 text-center font-mono text-xs font-bold text-slate-400 dark:text-slate-300 pb-3" x-text="index + 1"></div>

                                <div class="md:col-span-4 space-y-1.5 object-wrapper">
                                    <label class="text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Item Barang <span class="text-red-500">*</span></label>
                                    <select :name="'items['+index+'][barang_id]'" x-model="item.barang_id" @change="updatePrice(index)" required class="w-full text-sm px-3 py-2.5 rounded-lg border border-slate-200 dark:border-slate-600 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 focus:outline-none focus:ring-2 focus:ring-emerald-500/50 shadow-sm cursor-pointer">
                                        <option value="" disabled>Pilih Barang...</option>
                                        @foreach ($barangs as $b)
                                            <option value="{{ $b->id }}" data-price="{{ $b->harga_beli }}">{{ $b->kode_barang }} - {{ $b->nama_barang }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="md:col-span-2 space-y-1.5">
                                    <label class="text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Qty <span class="text-red-500">*</span></label>
                                    <input type="number" :name="'items['+index+'][jumlah]'" x-model.number="item.jumlah" min="1" required placeholder="0"
                                        class="w-full text-center font-mono font-bold text-sm px-3 py-2.5 rounded-lg border border-slate-200 dark:border-slate-600 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 focus:outline-none focus:ring-2 focus:ring-emerald-500/50 shadow-sm">
                                </div>

                                <div class="md:col-span-2 space-y-1.5">
                                    <label class="text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Harga @ <span class="text-red-500">*</span></label>
                                    <input type="number" :name="'items['+index+'][harga]'" x-model.number="item.harga" min="0" step="1" required 
                                        class="w-full text-right font-mono text-sm px-3 py-2.5 rounded-lg border border-slate-200 dark:border-slate-600 bg-emerald-50 dark:bg-slate-900 text-emerald-700 dark:text-emerald-400 focus:outline-none focus:ring-2 focus:ring-emerald-500/50 shadow-sm font-semibold border-b-2 border-b-emerald-400/50">
                                </div>

                                <div class="md:col-span-2 space-y-1.5">
                                    <label class="text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Subtotal</label>
                                    <input type="text" :value="formatRupiah(item.jumlah * item.harga)" readonly tabindex="-1"
                                        class="w-full text-right font-mono text-sm px-3 py-2.5 rounded-lg border border-slate-200 dark:border-slate-700 bg-slate-100 dark:bg-slate-800/80 text-slate-600 dark:text-slate-200 shadow-inner cursor-not-allowed outline-none">
                                </div>

                                <div class="md:col-span-1 text-center pb-2">
                                    <button type="button" @click="removeItem(index)" class="p-2 rounded-lg text-slate-400 hover:text-red-500 hover:bg-red-50 dark:hover:bg-red-500/10 transition-colors" title="Batal Hapus Baris" x-show="items.length > 1">
                                        <i data-lucide="trash-2" class="w-5 h-5"></i>
                                    </button>
                                </div>

                            </div>
                        </template>
                    </div>

                    {{-- Empty State jika tidak ada item (Fallback, secara logis di-init 1 via Alpine) --}}
                    <div x-show="items.length === 0" class="p-12 text-center">
                        <i data-lucide="shopping-cart" class="w-12 h-12 mx-auto text-slate-300 dark:text-slate-600 mb-4"></i>
                        <p class="text-slate-500 dark:text-slate-400 font-medium">Boks pesanan kosong.</p>
                        <button type="button" @click="addItem()" class="mt-4 px-4 py-2 text-sm font-bold bg-blue-100 text-blue-600 rounded-lg hover:bg-blue-200 transition-colors">Tambah Barang Pertama</button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    function transaksiForm() {
        return {
            items: [
                { id: Date.now(), barang_id: '', jumlah: 1, harga: 0 }
            ],
            
            addItem() {
                this.items.push({
                    id: Date.now(),
                    barang_id: '',
                    jumlah: 1,
                    harga: 0
                });
                this.$nextTick(() => { lucide.createIcons(); });
            },
            
            removeItem(index) {
                if(this.items.length > 1) {
                    this.items.splice(index, 1);
                }
            },

            updatePrice(index) {
                // Wait for DOM update
                this.$nextTick(() => {
                    const select = document.querySelector(`select[name="items[${index}][barang_id]"]`);
                    const option = select.options[select.selectedIndex];
                    if(option && option.dataset.price) {
                        this.items[index].harga = parseFloat(option.dataset.price);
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
