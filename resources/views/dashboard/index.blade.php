@extends('layouts.app')

@section('title', 'Dashboard')
@section('breadcrumb', 'Dashboard')

@section('content')
<div x-data="dashboardApp()" x-init="init()" class="space-y-6">

    {{-- Page Title + Actions --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl lg:text-3xl font-extrabold text-slate-900 dark:text-white tracking-tight">
                Dashboard Manajemen Gudang
            </h1>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Overview stok, transaksi, dan performa gudang secara real-time</p>
        </div>
        <div class="flex items-center gap-2 flex-wrap">
            {{-- Filter Gudang --}}
            <select id="filter-gudang" class="text-sm px-3 py-2 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 placeholder-slate-400 dark:placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-500 transition-all">
                <option>Semua Gudang</option>
                <option>Gudang Utama</option>
                <option>Gudang Cabang 1</option>
                <option>Gudang Cabang 2</option>
            </select>
            {{-- Filter Kategori --}}
            <select id="filter-kategori" class="text-sm px-3 py-2 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 placeholder-slate-400 dark:placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-500 transition-all">
                <option>Semua Kategori</option>
                <option>Material Bangunan</option>
                <option>Alat Listrik</option>
                <option>Cat & Finishing</option>
                <option>Pipa & Sanitasi</option>
            </select>
            {{-- Export Buttons --}}
            <button id="btn-export-excel" class="hidden sm:flex items-center gap-1.5 px-3 py-2 rounded-xl text-sm font-medium bg-emerald-600 hover:bg-emerald-700 text-white shadow-lg shadow-emerald-600/20 hover:shadow-emerald-600/40 transition-all duration-200 active:scale-95">
                <i data-lucide="file-spreadsheet" class="w-4 h-4"></i>
                <span>Excel</span>
            </button>
            <button id="btn-export-pdf" class="hidden sm:flex items-center gap-1.5 px-3 py-2 rounded-xl text-sm font-medium bg-red-500 hover:bg-red-600 text-white shadow-lg shadow-red-500/20 hover:shadow-red-500/40 transition-all duration-200 active:scale-95">
                <i data-lucide="file-text" class="w-4 h-4"></i>
                <span>PDF</span>
            </button>
        </div>
    </div>

    {{-- Summary Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 lg:gap-5">
        {{-- Card: Total Jenis Barang --}}
        <div class="group relative bg-white dark:bg-slate-800/80 rounded-2xl p-5 border border-slate-200/80 dark:border-slate-700/50 shadow-sm hover:shadow-xl hover:shadow-blue-500/5 dark:hover:shadow-blue-500/10 transition-all duration-300 hover:-translate-y-1 overflow-hidden">
            <div class="absolute inset-0 bg-gradient-to-br from-blue-500/5 to-indigo-500/5 dark:from-blue-500/10 dark:to-indigo-500/10 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
            <div class="relative flex items-start justify-between">
                <div class="space-y-3">
                    <p class="text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Total Jenis Barang</p>
                    <template x-if="loading">
                        <div class="space-y-2">
                            <div class="h-8 w-20 bg-slate-200 dark:bg-slate-700 rounded-lg animate-pulse"></div>
                            <div class="h-3 w-28 bg-slate-200 dark:bg-slate-700 rounded animate-pulse"></div>
                        </div>
                    </template>
                    <template x-if="!loading">
                        <div>
                            <p class="text-3xl font-extrabold text-slate-900 dark:text-white" x-text="stats.totalJenis">0</p>
                            <div class="flex items-center gap-1 mt-1">
                                <i data-lucide="trending-up" class="w-3.5 h-3.5 text-emerald-500"></i>
                                <span class="text-xs font-semibold text-emerald-500">+12</span>
                                <span class="text-xs text-slate-400">dari bulan lalu</span>
                            </div>
                        </div>
                    </template>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-blue-500 to-indigo-600 flex items-center justify-center shadow-lg shadow-blue-500/25 group-hover:scale-110 transition-transform duration-300">
                    <i data-lucide="boxes" class="w-6 h-6 text-white"></i>
                </div>
            </div>
        </div>

        {{-- Card: Total Stok Barang --}}
        <div class="group relative bg-white dark:bg-slate-800/80 rounded-2xl p-5 border border-slate-200/80 dark:border-slate-700/50 shadow-sm hover:shadow-xl hover:shadow-emerald-500/5 dark:hover:shadow-emerald-500/10 transition-all duration-300 hover:-translate-y-1 overflow-hidden">
            <div class="absolute inset-0 bg-gradient-to-br from-emerald-500/5 to-cyan-500/5 dark:from-emerald-500/10 dark:to-cyan-500/10 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
            <div class="relative flex items-start justify-between">
                <div class="space-y-3">
                    <p class="text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Total Stok Barang</p>
                    <template x-if="loading">
                        <div class="space-y-2">
                            <div class="h-8 w-24 bg-slate-200 dark:bg-slate-700 rounded-lg animate-pulse"></div>
                            <div class="h-3 w-28 bg-slate-200 dark:bg-slate-700 rounded animate-pulse"></div>
                        </div>
                    </template>
                    <template x-if="!loading">
                        <div>
                            <p class="text-3xl font-extrabold text-slate-900 dark:text-white" x-text="stats.totalStok.toLocaleString('id-ID')">0</p>
                            <div class="flex items-center gap-1 mt-1">
                                <i data-lucide="trending-up" class="w-3.5 h-3.5 text-emerald-500"></i>
                                <span class="text-xs font-semibold text-emerald-500">+2.450</span>
                                <span class="text-xs text-slate-400">unit masuk</span>
                            </div>
                        </div>
                    </template>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-emerald-500 to-cyan-600 flex items-center justify-center shadow-lg shadow-emerald-500/25 group-hover:scale-110 transition-transform duration-300">
                    <i data-lucide="package-check" class="w-6 h-6 text-white"></i>
                </div>
            </div>
        </div>

        {{-- Card: Barang Hampir Habis --}}
        <div class="group relative bg-white dark:bg-slate-800/80 rounded-2xl p-5 border border-slate-200/80 dark:border-slate-700/50 shadow-sm hover:shadow-xl hover:shadow-orange-500/5 dark:hover:shadow-orange-500/10 transition-all duration-300 hover:-translate-y-1 overflow-hidden">
            <div class="absolute inset-0 bg-gradient-to-br from-orange-500/5 to-red-500/5 dark:from-orange-500/10 dark:to-red-500/10 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
            <div class="relative flex items-start justify-between">
                <div class="space-y-3">
                    <p class="text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Barang Hampir Habis</p>
                    <template x-if="loading">
                        <div class="space-y-2">
                            <div class="h-8 w-12 bg-slate-200 dark:bg-slate-700 rounded-lg animate-pulse"></div>
                            <div class="h-3 w-28 bg-slate-200 dark:bg-slate-700 rounded animate-pulse"></div>
                        </div>
                    </template>
                    <template x-if="!loading">
                        <div>
                            <p class="text-3xl font-extrabold text-orange-600 dark:text-orange-400" x-text="stats.hampirHabis">0</p>
                            <div class="flex items-center gap-1 mt-1">
                                <i data-lucide="alert-triangle" class="w-3.5 h-3.5 text-orange-500"></i>
                                <span class="text-xs font-semibold text-orange-500">Perlu restock</span>
                            </div>
                        </div>
                    </template>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-orange-500 to-red-600 flex items-center justify-center shadow-lg shadow-orange-500/25 group-hover:scale-110 transition-transform duration-300 animate-pulse">
                    <i data-lucide="alert-circle" class="w-6 h-6 text-white"></i>
                </div>
            </div>
        </div>

        {{-- Card: Total Transaksi --}}
        <div class="group relative bg-white dark:bg-slate-800/80 rounded-2xl p-5 border border-slate-200/80 dark:border-slate-700/50 shadow-sm hover:shadow-xl hover:shadow-violet-500/5 dark:hover:shadow-violet-500/10 transition-all duration-300 hover:-translate-y-1 overflow-hidden">
            <div class="absolute inset-0 bg-gradient-to-br from-violet-500/5 to-purple-500/5 dark:from-violet-500/10 dark:to-purple-500/10 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
            <div class="relative flex items-start justify-between">
                <div class="space-y-3">
                    <p class="text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Transaksi Bulan Ini</p>
                    <template x-if="loading">
                        <div class="space-y-2">
                            <div class="h-8 w-16 bg-slate-200 dark:bg-slate-700 rounded-lg animate-pulse"></div>
                            <div class="h-3 w-28 bg-slate-200 dark:bg-slate-700 rounded animate-pulse"></div>
                        </div>
                    </template>
                    <template x-if="!loading">
                        <div>
                            <p class="text-3xl font-extrabold text-slate-900 dark:text-white" x-text="stats.totalTransaksi">0</p>
                            <div class="flex items-center gap-1 mt-1">
                                <i data-lucide="activity" class="w-3.5 h-3.5 text-violet-500"></i>
                                <span class="text-xs font-semibold text-violet-500">86 masuk</span>
                                <span class="text-xs text-slate-400">/ 62 keluar</span>
                            </div>
                        </div>
                    </template>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-violet-500 to-purple-600 flex items-center justify-center shadow-lg shadow-violet-500/25 group-hover:scale-110 transition-transform duration-300">
                    <i data-lucide="repeat" class="w-6 h-6 text-white"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- Charts Section --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 lg:gap-5">
        {{-- Bar Chart: Barang Masuk per Bulan --}}
        <div class="lg:col-span-2 bg-white dark:bg-slate-800/80 rounded-2xl border border-slate-200/80 dark:border-slate-700/50 shadow-sm overflow-hidden">
            <div class="flex items-center justify-between px-5 py-4 border-b border-slate-100 dark:border-slate-700/50">
                <div>
                    <h3 class="font-bold text-slate-800 dark:text-white text-sm">Barang Masuk & Keluar</h3>
                    <p class="text-xs text-slate-400 dark:text-slate-500 mt-0.5">Perbandingan per bulan (2025-2026)</p>
                </div>
                <div class="flex items-center gap-3">
                    <div class="flex items-center gap-1.5">
                        <div class="w-3 h-3 rounded-full bg-gradient-to-r from-emerald-400 to-cyan-500"></div>
                        <span class="text-[11px] text-slate-500 dark:text-slate-400">Masuk</span>
                    </div>
                    <div class="flex items-center gap-1.5">
                        <div class="w-3 h-3 rounded-full bg-gradient-to-r from-red-400 to-orange-500"></div>
                        <span class="text-[11px] text-slate-500 dark:text-slate-400">Keluar</span>
                    </div>
                </div>
            </div>
            <div class="p-5">
                <template x-if="loading">
                    <div class="h-72 bg-slate-100 dark:bg-slate-700/50 rounded-xl animate-pulse flex items-center justify-center">
                        <i data-lucide="loader-2" class="w-8 h-8 text-slate-300 dark:text-slate-600 animate-spin"></i>
                    </div>
                </template>
                <template x-if="!loading">
                    <div class="h-72">
                        <canvas id="chartBarangMasukKeluar"></canvas>
                    </div>
                </template>
            </div>
        </div>

        {{-- Donut Chart: Komposisi Stok --}}
        <div class="bg-white dark:bg-slate-800/80 rounded-2xl border border-slate-200/80 dark:border-slate-700/50 shadow-sm overflow-hidden">
            <div class="flex items-center justify-between px-5 py-4 border-b border-slate-100 dark:border-slate-700/50">
                <div>
                    <h3 class="font-bold text-slate-800 dark:text-white text-sm">Komposisi Stok</h3>
                    <p class="text-xs text-slate-400 dark:text-slate-500 mt-0.5">Per kategori barang</p>
                </div>
            </div>
            <div class="p-5">
                <template x-if="loading">
                    <div class="h-72 bg-slate-100 dark:bg-slate-700/50 rounded-xl animate-pulse flex items-center justify-center">
                        <i data-lucide="loader-2" class="w-8 h-8 text-slate-300 dark:text-slate-600 animate-spin"></i>
                    </div>
                </template>
                <template x-if="!loading">
                    <div class="h-72 flex items-center justify-center">
                        <canvas id="chartKomposisiStok"></canvas>
                    </div>
                </template>
            </div>
        </div>
    </div>

    {{-- Second Row Charts --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 lg:gap-5">
        {{-- Line Chart: Trend Barang Keluar --}}
        <div class="lg:col-span-2 bg-white dark:bg-slate-800/80 rounded-2xl border border-slate-200/80 dark:border-slate-700/50 shadow-sm overflow-hidden">
            <div class="flex items-center justify-between px-5 py-4 border-b border-slate-100 dark:border-slate-700/50">
                <div>
                    <h3 class="font-bold text-slate-800 dark:text-white text-sm">Trend Transaksi Harian</h3>
                    <p class="text-xs text-slate-400 dark:text-slate-500 mt-0.5">30 hari terakhir</p>
                </div>
                <div class="flex items-center gap-1 bg-emerald-50 dark:bg-emerald-500/10 px-2.5 py-1 rounded-lg">
                    <i data-lucide="trending-up" class="w-3.5 h-3.5 text-emerald-600 dark:text-emerald-400"></i>
                    <span class="text-xs font-bold text-emerald-600 dark:text-emerald-400">+18.5%</span>
                </div>
            </div>
            <div class="p-5">
                <template x-if="loading">
                    <div class="h-64 bg-slate-100 dark:bg-slate-700/50 rounded-xl animate-pulse flex items-center justify-center">
                        <i data-lucide="loader-2" class="w-8 h-8 text-slate-300 dark:text-slate-600 animate-spin"></i>
                    </div>
                </template>
                <template x-if="!loading">
                    <div class="h-64">
                        <canvas id="chartTrendHarian"></canvas>
                    </div>
                </template>
            </div>
        </div>

        {{-- Quick Stats --}}
        <div class="space-y-4 lg:space-y-5">
            {{-- Performa Gudang --}}
            <div class="bg-white dark:bg-slate-800/80 rounded-2xl border border-slate-200/80 dark:border-slate-700/50 shadow-sm p-5 space-y-4">
                <h3 class="font-bold text-slate-800 dark:text-white text-sm">Performa Gudang</h3>
                
                <div class="space-y-3">
                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <span class="text-xs font-medium text-slate-600 dark:text-slate-400">Kapasitas Terpakai</span>
                            <span class="text-xs font-bold text-emerald-600 dark:text-emerald-400">72%</span>
                        </div>
                        <div class="h-2 bg-slate-100 dark:bg-slate-700 rounded-full overflow-hidden">
                            <div class="h-full bg-gradient-to-r from-emerald-400 to-cyan-500 rounded-full transition-all duration-1000 ease-out" style="width: 72%"></div>
                        </div>
                    </div>
                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <span class="text-xs font-medium text-slate-600 dark:text-slate-400">Akurasi Stok</span>
                            <span class="text-xs font-bold text-blue-600 dark:text-blue-400">96.8%</span>
                        </div>
                        <div class="h-2 bg-slate-100 dark:bg-slate-700 rounded-full overflow-hidden">
                            <div class="h-full bg-gradient-to-r from-blue-400 to-indigo-500 rounded-full transition-all duration-1000 ease-out" style="width: 96.8%"></div>
                        </div>
                    </div>
                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <span class="text-xs font-medium text-slate-600 dark:text-slate-400">Fulfillment Rate</span>
                            <span class="text-xs font-bold text-violet-600 dark:text-violet-400">89.2%</span>
                        </div>
                        <div class="h-2 bg-slate-100 dark:bg-slate-700 rounded-full overflow-hidden">
                            <div class="h-full bg-gradient-to-r from-violet-400 to-purple-500 rounded-full transition-all duration-1000 ease-out" style="width: 89.2%"></div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Aktivitas Terkini --}}
            <div class="bg-white dark:bg-slate-800/80 rounded-2xl border border-slate-200/80 dark:border-slate-700/50 shadow-sm p-5 space-y-3">
                <h3 class="font-bold text-slate-800 dark:text-white text-sm">Aktivitas Terkini</h3>
                <div class="space-y-2.5">
                    <div class="flex items-start gap-3">
                        <div class="w-7 h-7 rounded-lg bg-emerald-100 dark:bg-emerald-500/20 flex items-center justify-center flex-shrink-0 mt-0.5">
                            <i data-lucide="arrow-down-left" class="w-3.5 h-3.5 text-emerald-600 dark:text-emerald-400"></i>
                        </div>
                        <div>
                            <p class="text-xs font-semibold text-slate-700 dark:text-slate-200">Semen Tiga Roda masuk</p>
                            <p class="text-[11px] text-slate-400">200 sak • 5 menit lalu</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <div class="w-7 h-7 rounded-lg bg-red-100 dark:bg-red-500/20 flex items-center justify-center flex-shrink-0 mt-0.5">
                            <i data-lucide="arrow-up-right" class="w-3.5 h-3.5 text-red-600 dark:text-red-400"></i>
                        </div>
                        <div>
                            <p class="text-xs font-semibold text-slate-700 dark:text-slate-200">Pipa PVC 2" keluar</p>
                            <p class="text-[11px] text-slate-400">50 batang • 12 menit lalu</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <div class="w-7 h-7 rounded-lg bg-blue-100 dark:bg-blue-500/20 flex items-center justify-center flex-shrink-0 mt-0.5">
                            <i data-lucide="edit" class="w-3.5 h-3.5 text-blue-600 dark:text-blue-400"></i>
                        </div>
                        <div>
                            <p class="text-xs font-semibold text-slate-700 dark:text-slate-200">Update stok Kabel NYM</p>
                            <p class="text-[11px] text-slate-400">Koreksi +15 roll • 24 menit lalu</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Table: Barang Hampir Habis --}}
    <div class="bg-white dark:bg-slate-800/80 rounded-2xl border border-slate-200/80 dark:border-slate-700/50 shadow-sm overflow-hidden">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between px-5 py-4 border-b border-slate-100 dark:border-slate-700/50 gap-3">
            <div>
                <h3 class="font-bold text-slate-800 dark:text-white text-sm flex items-center gap-2">
                    <i data-lucide="alert-triangle" class="w-4 h-4 text-orange-500"></i>
                    Barang Hampir Habis
                </h3>
                <p class="text-xs text-slate-400 dark:text-slate-500 mt-0.5">Daftar barang yang memerlukan restok segera</p>
            </div>
            <div class="flex items-center gap-2">
                <div class="relative">
                    <i data-lucide="search" class="w-4 h-4 absolute left-3 top-1/2 -translate-y-1/2 text-slate-400"></i>
                    <input type="text" placeholder="Cari barang..." id="search-barang"
                           class="pl-9 pr-3 py-2 text-sm rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800/50 text-slate-700 dark:text-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-500 transition-all w-48">
                </div>
                <button id="btn-export-table-excel" class="flex items-center gap-1 px-3 py-2 text-xs font-medium rounded-xl bg-emerald-50 dark:bg-emerald-500/10 text-emerald-700 dark:text-emerald-400 border border-emerald-200 dark:border-emerald-500/20 hover:bg-emerald-100 dark:hover:bg-emerald-500/20 transition-all">
                    <i data-lucide="download" class="w-3.5 h-3.5"></i>
                    Export
                </button>
            </div>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-white dark:bg-slate-800/50">
                        <th class="text-left py-3 px-5 font-semibold text-xs uppercase tracking-wider text-slate-500 dark:text-slate-400">Kode Barang</th>
                        <th class="text-left py-3 px-5 font-semibold text-xs uppercase tracking-wider text-slate-500 dark:text-slate-400">Nama Barang</th>
                        <th class="text-left py-3 px-5 font-semibold text-xs uppercase tracking-wider text-slate-500 dark:text-slate-400">Kategori</th>
                        <th class="text-center py-3 px-5 font-semibold text-xs uppercase tracking-wider text-slate-500 dark:text-slate-400">Stok Saat Ini</th>
                        <th class="text-center py-3 px-5 font-semibold text-xs uppercase tracking-wider text-slate-500 dark:text-slate-400">Stok Minimum</th>
                        <th class="text-center py-3 px-5 font-semibold text-xs uppercase tracking-wider text-slate-500 dark:text-slate-400">Status</th>
                        <th class="text-center py-3 px-5 font-semibold text-xs uppercase tracking-wider text-slate-500 dark:text-slate-400">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-700/50">
                    <template x-if="loading">
                        <tr>
                            <td colspan="7" class="py-8">
                                <div class="space-y-3 px-5">
                                    <template x-for="i in 5" :key="i">
                                        <div class="flex items-center gap-4">
                                            <div class="h-4 w-20 bg-slate-200 dark:bg-slate-700 rounded animate-pulse"></div>
                                            <div class="h-4 w-40 bg-slate-200 dark:bg-slate-700 rounded animate-pulse"></div>
                                            <div class="h-4 w-24 bg-slate-200 dark:bg-slate-700 rounded animate-pulse"></div>
                                            <div class="h-4 w-16 bg-slate-200 dark:bg-slate-700 rounded animate-pulse"></div>
                                            <div class="h-4 w-16 bg-slate-200 dark:bg-slate-700 rounded animate-pulse"></div>
                                            <div class="h-6 w-20 bg-slate-200 dark:bg-slate-700 rounded-full animate-pulse"></div>
                                            <div class="h-8 w-20 bg-slate-200 dark:bg-slate-700 rounded-lg animate-pulse"></div>
                                        </div>
                                    </template>
                                </div>
                            </td>
                        </tr>
                    </template>
                    <template x-if="!loading">
                        <template x-for="(item, index) in barangHampirHabis" :key="index">
                            <tr class="hover:bg-slate-50 dark:hover:bg-slate-700/30 transition-colors duration-150 group">
                                <td class="py-3 px-5">
                                    <span class="font-mono text-xs font-semibold text-slate-600 dark:text-slate-300 bg-slate-100 dark:bg-slate-700 px-2 py-1 rounded-md" x-text="item.kode"></span>
                                </td>
                                <td class="py-3 px-5">
                                    <div class="flex items-center gap-3">
                                        <div class="w-8 h-8 rounded-lg bg-slate-100 dark:bg-slate-700 flex items-center justify-center flex-shrink-0">
                                            <i data-lucide="package" class="w-4 h-4 text-slate-400"></i>
                                        </div>
                                        <div>
                                            <p class="font-semibold text-slate-700 dark:text-white text-sm" x-text="item.nama"></p>
                                            <p class="text-[11px] text-slate-400" x-text="item.gudang"></p>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-3 px-5">
                                    <span class="text-xs font-medium text-slate-500 dark:text-slate-400" x-text="item.kategori"></span>
                                </td>
                                <td class="py-3 px-5 text-center">
                                    <span class="font-bold text-lg" :class="item.stok <= item.stokMin * 0.3 ? 'text-red-600 dark:text-red-400' : 'text-orange-600 dark:text-orange-400'" x-text="item.stok"></span>
                                    <span class="text-xs text-slate-400 ml-1" x-text="item.satuan"></span>
                                </td>
                                <td class="py-3 px-5 text-center">
                                    <span class="text-sm text-slate-500 dark:text-slate-400" x-text="item.stokMin"></span>
                                    <span class="text-xs text-slate-400 ml-1" x-text="item.satuan"></span>
                                </td>
                                <td class="py-3 px-5 text-center">
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-semibold"
                                          :class="item.stok <= item.stokMin * 0.3 
                                              ? 'bg-red-100 dark:bg-red-500/20 text-red-700 dark:text-red-400' 
                                              : 'bg-orange-100 dark:bg-orange-500/20 text-orange-700 dark:text-orange-400'">
                                        <span class="w-1.5 h-1.5 rounded-full" :class="item.stok <= item.stokMin * 0.3 ? 'bg-red-500 animate-pulse' : 'bg-orange-500'"></span>
                                        <span x-text="item.stok <= item.stokMin * 0.3 ? 'Kritis!' : 'Warning'"></span>
                                    </span>
                                </td>
                                <td class="py-3 px-5 text-center">
                                    <button class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg text-xs font-semibold bg-emerald-50 dark:bg-emerald-500/10 text-emerald-700 dark:text-emerald-400 border border-emerald-200 dark:border-emerald-500/20 hover:bg-emerald-100 dark:hover:bg-emerald-500/20 transition-all opacity-0 group-hover:opacity-100">
                                        <i data-lucide="plus" class="w-3 h-3"></i>
                                        Restok
                                    </button>
                                </td>
                            </tr>
                        </template>
                    </template>
                </tbody>
            </table>
        </div>
        
        {{-- Table Footer --}}
        <div class="flex flex-col sm:flex-row items-center justify-between px-5 py-3 bg-white dark:bg-slate-800/50 border-t border-slate-100 dark:border-slate-700/50 gap-2">
            <p class="text-xs text-slate-500 dark:text-slate-400">Menampilkan <span class="font-semibold" x-text="barangHampirHabis.length"></span> barang dengan stok menipis</p>
            <div class="flex items-center gap-1">
                <button class="px-3 py-1.5 text-xs font-medium rounded-lg bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-500 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors">Prev</button>
                <button class="px-3 py-1.5 text-xs font-medium rounded-lg bg-emerald-600 text-white shadow-sm">1</button>
                <button class="px-3 py-1.5 text-xs font-medium rounded-lg bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-500 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors">2</button>
                <button class="px-3 py-1.5 text-xs font-medium rounded-lg bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-500 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors">Next</button>
            </div>
        </div>
    </div>

    {{-- Footer Info --}}
    <div class="flex flex-col sm:flex-row items-center justify-between text-xs text-slate-400 dark:text-slate-600 py-2">
        <p>&copy; 2026 WMS Pro — Warehouse Management System v2.1.0</p>
        <p>Data terakhir diperbarui: <span class="font-semibold text-slate-500 dark:text-slate-400">25 Feb 2026, 12:00 WIB</span></p>
    </div>
</div>
@endsection

@push('scripts')
<script>
function dashboardApp() {
    return {
        loading: true,
        stats: {
            totalJenis: 0,
            totalStok: 0,
            hampirHabis: 0,
            totalTransaksi: 0
        },
        barangHampirHabis: [],
        barChart: null,
        donutChart: null,
        lineChart: null,

        init() {
            // Simulate loading
            setTimeout(() => {
                this.loading = false;
                this.stats = {
                    totalJenis: 248,
                    totalStok: 45820,
                    hampirHabis: 18,
                    totalTransaksi: 148
                };
                this.barangHampirHabis = [
                    { kode: 'BRG-001', nama: 'Semen Portland 50kg', kategori: 'Material Bangunan', stok: 5, stokMin: 50, satuan: 'sak', gudang: 'Gudang Utama' },
                    { kode: 'BRG-014', nama: 'Besi Beton 10mm', kategori: 'Material Bangunan', stok: 12, stokMin: 30, satuan: 'batang', gudang: 'Gudang Utama' },
                    { kode: 'BRG-023', nama: 'Cat Tembok Putih 5kg', kategori: 'Cat & Finishing', stok: 8, stokMin: 25, satuan: 'kaleng', gudang: 'Gudang Cabang 1' },
                    { kode: 'BRG-037', nama: 'Kabel NYM 2x2.5mm 50m', kategori: 'Alat Listrik', stok: 3, stokMin: 20, satuan: 'roll', gudang: 'Gudang Utama' },
                    { kode: 'BRG-045', nama: 'Pipa PVC 4 inch', kategori: 'Pipa & Sanitasi', stok: 15, stokMin: 40, satuan: 'batang', gudang: 'Gudang Cabang 2' },
                    { kode: 'BRG-052', nama: 'Keramik 40x40 Putih', kategori: 'Material Bangunan', stok: 20, stokMin: 100, satuan: 'dus', gudang: 'Gudang Utama' },
                    { kode: 'BRG-061', nama: 'Triplek 12mm', kategori: 'Material Bangunan', stok: 8, stokMin: 30, satuan: 'lembar', gudang: 'Gudang Cabang 1' },
                    { kode: 'BRG-078', nama: 'MCB 16A Schneider', kategori: 'Alat Listrik', stok: 4, stokMin: 15, satuan: 'pcs', gudang: 'Gudang Utama' },
                ];

                // Initialize charts after data loads
                this.$nextTick(() => {
                    lucide.createIcons();
                    this.initBarChart();
                    this.initDonutChart();
                    this.initLineChart();
                });
            }, 1500);
        },

        initBarChart() {
            const ctx = document.getElementById('chartBarangMasukKeluar');
            if (!ctx) return;

            const isDark = document.documentElement.classList.contains('dark');
            const gridColor = isDark ? 'rgba(148,163,184,0.08)' : 'rgba(148,163,184,0.15)';
            const textColor = isDark ? '#94a3b8' : '#64748b';

            this.barChart = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: ['Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des', 'Jan', 'Feb'],
                    datasets: [
                        {
                            label: 'Barang Masuk',
                            data: [320, 480, 390, 520, 610, 450, 580, 720],
                            backgroundColor: (context) => {
                                const chart = context.chart;
                                const { ctx: c, chartArea } = chart;
                                if (!chartArea) return 'rgba(52,211,153,0.8)';
                                const gradient = c.createLinearGradient(0, chartArea.bottom, 0, chartArea.top);
                                gradient.addColorStop(0, 'rgba(52,211,153,0.6)');
                                gradient.addColorStop(1, 'rgba(6,182,212,0.8)');
                                return gradient;
                            },
                            borderRadius: 8,
                            borderSkipped: false,
                            barPercentage: 0.6,
                            categoryPercentage: 0.7,
                        },
                        {
                            label: 'Barang Keluar',
                            data: [250, 380, 310, 420, 490, 380, 460, 550],
                            backgroundColor: (context) => {
                                const chart = context.chart;
                                const { ctx: c, chartArea } = chart;
                                if (!chartArea) return 'rgba(251,146,60,0.8)';
                                const gradient = c.createLinearGradient(0, chartArea.bottom, 0, chartArea.top);
                                gradient.addColorStop(0, 'rgba(248,113,113,0.6)');
                                gradient.addColorStop(1, 'rgba(251,146,60,0.8)');
                                return gradient;
                            },
                            borderRadius: 8,
                            borderSkipped: false,
                            barPercentage: 0.6,
                            categoryPercentage: 0.7,
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    animation: {
                        duration: 1200,
                        easing: 'easeOutQuart'
                    },
                    interaction: {
                        intersect: false,
                        mode: 'index'
                    },
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: isDark ? '#1e293b' : '#ffffff',
                            titleColor: isDark ? '#f1f5f9' : '#1e293b',
                            bodyColor: isDark ? '#94a3b8' : '#64748b',
                            borderColor: isDark ? '#334155' : '#e2e8f0',
                            borderWidth: 1,
                            padding: 12,
                            cornerRadius: 12,
                            displayColors: true,
                            boxPadding: 4,
                            titleFont: { weight: 'bold', size: 13 },
                            bodyFont: { size: 12 },
                            callbacks: {
                                label: function(context) {
                                    return context.dataset.label + ': ' + context.parsed.y.toLocaleString('id-ID') + ' unit';
                                }
                            }
                        }
                    },
                    scales: {
                        x: {
                            grid: { display: false },
                            ticks: { color: textColor, font: { size: 11, weight: '500' } }
                        },
                        y: {
                            grid: { color: gridColor, drawBorder: false },
                            ticks: { color: textColor, font: { size: 11 }, callback: v => v.toLocaleString('id-ID') },
                            border: { display: false }
                        }
                    }
                }
            });
        },

        initDonutChart() {
            const ctx = document.getElementById('chartKomposisiStok');
            if (!ctx) return;

            const isDark = document.documentElement.classList.contains('dark');

            this.donutChart = new Chart(ctx, {
                type: 'doughnut',
                data: {
                    labels: ['Material Bangunan', 'Alat Listrik', 'Cat & Finishing', 'Pipa & Sanitasi', 'Peralatan'],
                    datasets: [{
                        data: [35, 22, 18, 15, 10],
                        backgroundColor: [
                            'rgba(52,211,153,0.85)',
                            'rgba(96,165,250,0.85)',
                            'rgba(251,146,60,0.85)',
                            'rgba(167,139,250,0.85)',
                            'rgba(244,114,182,0.85)',
                        ],
                        borderWidth: 0,
                        hoverOffset: 12,
                        spacing: 3,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '65%',
                    animation: {
                        animateRotate: true,
                        duration: 1500,
                        easing: 'easeOutQuart'
                    },
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                color: isDark ? '#94a3b8' : '#64748b',
                                font: { size: 11, weight: '500' },
                                padding: 12,
                                usePointStyle: true,
                                pointStyleWidth: 8,
                            }
                        },
                        tooltip: {
                            backgroundColor: isDark ? '#1e293b' : '#ffffff',
                            titleColor: isDark ? '#f1f5f9' : '#1e293b',
                            bodyColor: isDark ? '#94a3b8' : '#64748b',
                            borderColor: isDark ? '#334155' : '#e2e8f0',
                            borderWidth: 1,
                            padding: 12,
                            cornerRadius: 12,
                            callbacks: {
                                label: function(context) {
                                    return context.label + ': ' + context.parsed + '%';
                                }
                            }
                        }
                    }
                }
            });
        },

        initLineChart() {
            const ctx = document.getElementById('chartTrendHarian');
            if (!ctx) return;

            const isDark = document.documentElement.classList.contains('dark');
            const gridColor = isDark ? 'rgba(148,163,184,0.08)' : 'rgba(148,163,184,0.15)';
            const textColor = isDark ? '#94a3b8' : '#64748b';

            // Generate 30 days of data
            const labels = [];
            const dataMasuk = [];
            const dataKeluar = [];
            for (let i = 1; i <= 25; i++) {
                labels.push(i + ' Feb');
                dataMasuk.push(Math.floor(Math.random() * 40) + 15);
                dataKeluar.push(Math.floor(Math.random() * 30) + 10);
            }

            this.lineChart = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: [
                        {
                            label: 'Barang Masuk',
                            data: dataMasuk,
                            borderColor: 'rgba(52,211,153,1)',
                            backgroundColor: (context) => {
                                const chart = context.chart;
                                const { ctx: c, chartArea } = chart;
                                if (!chartArea) return 'rgba(52,211,153,0.1)';
                                const gradient = c.createLinearGradient(0, chartArea.top, 0, chartArea.bottom);
                                gradient.addColorStop(0, 'rgba(52,211,153,0.25)');
                                gradient.addColorStop(1, 'rgba(52,211,153,0.0)');
                                return gradient;
                            },
                            borderWidth: 2.5,
                            fill: true,
                            tension: 0.4,
                            pointRadius: 0,
                            pointHitRadius: 20,
                            pointHoverRadius: 6,
                            pointHoverBackgroundColor: '#34d399',
                            pointHoverBorderColor: '#fff',
                            pointHoverBorderWidth: 2,
                        },
                        {
                            label: 'Barang Keluar',
                            data: dataKeluar,
                            borderColor: 'rgba(251,146,60,1)',
                            backgroundColor: (context) => {
                                const chart = context.chart;
                                const { ctx: c, chartArea } = chart;
                                if (!chartArea) return 'rgba(251,146,60,0.1)';
                                const gradient = c.createLinearGradient(0, chartArea.top, 0, chartArea.bottom);
                                gradient.addColorStop(0, 'rgba(251,146,60,0.2)');
                                gradient.addColorStop(1, 'rgba(251,146,60,0.0)');
                                return gradient;
                            },
                            borderWidth: 2.5,
                            fill: true,
                            tension: 0.4,
                            pointRadius: 0,
                            pointHitRadius: 20,
                            pointHoverRadius: 6,
                            pointHoverBackgroundColor: '#fb923c',
                            pointHoverBorderColor: '#fff',
                            pointHoverBorderWidth: 2,
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    animation: {
                        duration: 1500,
                        easing: 'easeOutQuart'
                    },
                    interaction: {
                        intersect: false,
                        mode: 'index'
                    },
                    plugins: {
                        legend: {
                            display: true,
                            position: 'top',
                            align: 'end',
                            labels: {
                                color: textColor,
                                font: { size: 11, weight: '500' },
                                usePointStyle: true,
                                pointStyleWidth: 8,
                                padding: 15,
                            }
                        },
                        tooltip: {
                            backgroundColor: isDark ? '#1e293b' : '#ffffff',
                            titleColor: isDark ? '#f1f5f9' : '#1e293b',
                            bodyColor: isDark ? '#94a3b8' : '#64748b',
                            borderColor: isDark ? '#334155' : '#e2e8f0',
                            borderWidth: 1,
                            padding: 12,
                            cornerRadius: 12,
                            callbacks: {
                                label: function(context) {
                                    return context.dataset.label + ': ' + context.parsed.y + ' unit';
                                }
                            }
                        }
                    },
                    scales: {
                        x: {
                            grid: { display: false },
                            ticks: { 
                                color: textColor, 
                                font: { size: 10 },
                                maxTicksLimit: 10,
                            }
                        },
                        y: {
                            grid: { color: gridColor, drawBorder: false },
                            ticks: { color: textColor, font: { size: 11 } },
                            border: { display: false }
                        }
                    }
                }
            });
        }
    };
}
</script>
@endpush
