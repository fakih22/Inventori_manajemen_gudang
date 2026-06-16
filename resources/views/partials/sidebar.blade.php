{{-- Desktop Sidebar --}}
@php
    $currentRoute = Route::currentRouteName() ?? '';
@endphp

<aside class="fixed top-0 left-0 h-full z-50 transition-all duration-300 ease-in-out hidden lg:block"
       :class="sidebarOpen ? 'w-72' : 'w-20'">
    <div class="h-full flex flex-col bg-gradient-to-b from-slate-900 via-slate-800 to-slate-900 dark:from-slate-950 dark:via-slate-900 dark:to-slate-950 border-r border-slate-700/50 shadow-2xl">
        
        {{-- Logo --}}
        <div class="flex items-center gap-3 px-5 py-5 border-b border-slate-700/50">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
                <div class="flex-shrink-0 w-10 h-10 bg-gradient-to-br from-emerald-400 to-cyan-500 rounded-xl flex items-center justify-center shadow-lg shadow-emerald-500/20">
                    <i data-lucide="warehouse" class="w-5 h-5 text-white"></i>
                </div>
                <div x-show="sidebarOpen" x-transition class="overflow-hidden">
                    <h1 class="text-white font-bold text-lg leading-tight tracking-tight">WMS Pro</h1>
                    <p class="text-emerald-400 text-[10px] font-semibold uppercase tracking-widest">Warehouse System</p>
                </div>
            </a>
        </div>

        {{-- Navigation --}}
        <nav class="flex-1 overflow-y-auto py-4 px-3 space-y-1 scrollbar-thin">
            {{-- Dashboard --}}
            @include('partials.nav-item', [
                'route' => 'dashboard',
                'icon' => 'layout-dashboard',
                'label' => 'Dashboard',
                'active' => $currentRoute === 'dashboard',
                'color' => 'emerald',
            ])

            <div x-show="sidebarOpen" class="px-3 pt-4 pb-1">
                <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-slate-500">Manajemen</p>
            </div>

            @include('partials.nav-item', [
                'route' => 'barang.index',
                'icon' => 'package',
                'label' => 'Data Barang',
                'active' => str_starts_with($currentRoute, 'barang.'),
                'color' => 'blue',
            ])

            @include('partials.nav-item', [
                'route' => 'barang-masuk.index',
                'icon' => 'package-plus',
                'label' => 'Barang Masuk',
                'active' => str_starts_with($currentRoute, 'barang-masuk.'),
                'color' => 'emerald',
            ])

            @include('partials.nav-item', [
                'route' => 'barang-keluar.index',
                'icon' => 'package-minus',
                'label' => 'Barang Keluar',
                'active' => str_starts_with($currentRoute, 'barang-keluar.'),
                'color' => 'orange',
            ])

            @include('partials.nav-item', [
                'route' => 'kategori.index',
                'icon' => 'tags',
                'label' => 'Kategori',
                'active' => str_starts_with($currentRoute, 'kategori.'),
                'color' => 'violet',
            ])

            @include('partials.nav-item', [
                'route' => 'supplier.index',
                'icon' => 'truck',
                'label' => 'Supplier',
                'active' => str_starts_with($currentRoute, 'supplier.'),
                'color' => 'cyan',
            ])

            <div x-show="sidebarOpen" class="px-3 pt-4 pb-1">
                <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-slate-500">Laporan</p>
            </div>

            @include('partials.nav-item', [
                'route' => 'laporan.index',
                'icon' => 'bar-chart-3',
                'label' => 'Laporan',
                'active' => str_starts_with($currentRoute, 'laporan.'),
                'color' => 'cyan',
            ])

            <div x-show="sidebarOpen" class="px-3 pt-4 pb-1">
                <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-slate-500">Sistem</p>
            </div>

            @include('partials.nav-item', [
                'route' => 'users.index',
                'icon' => 'users',
                'label' => 'Manajemen User',
                'active' => str_starts_with($currentRoute, 'users.'),
                'color' => 'pink',
            ])
        </nav>

        {{-- Collapse --}}
        <div class="border-t border-slate-700/50 p-3">
            <button @click="sidebarOpen = !sidebarOpen"
                    class="w-full flex items-center justify-center gap-2 px-3 py-2 rounded-xl text-slate-400 hover:text-white hover:bg-white/5 transition-all duration-200">
                <i data-lucide="panel-left-close" class="w-[18px] h-[18px] transition-transform duration-300" :class="{ 'rotate-180': !sidebarOpen }"></i>
                <span x-show="sidebarOpen" class="text-xs font-medium">Tutup Menu</span>
            </button>
        </div>
    </div>
</aside>

{{-- Mobile Sidebar --}}
<aside x-show="mobileMenu"
       x-transition:enter="transition-transform ease-out duration-300"
       x-transition:enter-start="-translate-x-full"
       x-transition:enter-end="translate-x-0"
       x-transition:leave="transition-transform ease-in duration-200"
       x-transition:leave-start="translate-x-0"
       x-transition:leave-end="-translate-x-full"
       class="fixed top-0 left-0 h-full w-72 z-50 lg:hidden" style="display: none;">
    <div class="h-full flex flex-col bg-gradient-to-b from-slate-900 via-slate-800 to-slate-900 shadow-2xl">
        <div class="flex items-center justify-between px-5 py-5 border-b border-slate-700/50">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-gradient-to-br from-emerald-400 to-cyan-500 rounded-xl flex items-center justify-center">
                    <i data-lucide="warehouse" class="w-5 h-5 text-white"></i>
                </div>
                <div>
                    <h1 class="text-white font-bold text-lg leading-tight">WMS Pro</h1>
                    <p class="text-emerald-400 text-[10px] font-semibold uppercase tracking-widest">Warehouse System</p>
                </div>
            </div>
            <button @click="mobileMenu = false" class="text-slate-400 hover:text-white transition-colors">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>
        <nav class="flex-1 overflow-y-auto py-4 px-3 space-y-1">
            @php $mobile = true; @endphp
            @include('partials.nav-item-mobile', ['route' => 'dashboard', 'icon' => 'layout-dashboard', 'label' => 'Dashboard', 'active' => $currentRoute === 'dashboard'])
            <div class="px-3 pt-3 pb-1"><p class="text-[10px] font-bold uppercase tracking-[0.2em] text-slate-500">Manajemen</p></div>
            @include('partials.nav-item-mobile', ['route' => 'barang.index', 'icon' => 'package', 'label' => 'Data Barang', 'active' => str_starts_with($currentRoute, 'barang.')])
            @include('partials.nav-item-mobile', ['route' => 'barang-masuk.index', 'icon' => 'package-plus', 'label' => 'Barang Masuk', 'active' => str_starts_with($currentRoute, 'barang-masuk.')])
            @include('partials.nav-item-mobile', ['route' => 'barang-keluar.index', 'icon' => 'package-minus', 'label' => 'Barang Keluar', 'active' => str_starts_with($currentRoute, 'barang-keluar.')])
            @include('partials.nav-item-mobile', ['route' => 'kategori.index', 'icon' => 'tags', 'label' => 'Kategori', 'active' => str_starts_with($currentRoute, 'kategori.')])
            @include('partials.nav-item-mobile', ['route' => 'supplier.index', 'icon' => 'truck', 'label' => 'Supplier', 'active' => str_starts_with($currentRoute, 'supplier.')])
            <div class="px-3 pt-3 pb-1"><p class="text-[10px] font-bold uppercase tracking-[0.2em] text-slate-500">Laporan</p></div>
            @include('partials.nav-item-mobile', ['route' => 'laporan.index', 'icon' => 'bar-chart-3', 'label' => 'Laporan', 'active' => str_starts_with($currentRoute, 'laporan.')])
            <div class="px-3 pt-3 pb-1"><p class="text-[10px] font-bold uppercase tracking-[0.2em] text-slate-500">Sistem</p></div>
            @include('partials.nav-item-mobile', ['route' => 'users.index', 'icon' => 'users', 'label' => 'Manajemen User', 'active' => str_starts_with($currentRoute, 'users.')])
        </nav>
    </div>
</aside>
