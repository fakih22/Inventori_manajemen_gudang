<header class="bg-white/80 dark:bg-slate-900/80 backdrop-blur-xl border-b border-slate-200 dark:border-slate-800 sticky top-0 z-30">
    <div class="flex items-center justify-between px-4 lg:px-6 py-3">
        {{-- Left: Mobile menu + Breadcrumb --}}
        <div class="flex items-center gap-3">
            {{-- Mobile Menu Toggle --}}
            <button @click="mobileMenu = !mobileMenu" id="btn-mobile-menu" class="lg:hidden p-2 rounded-xl text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors">
                <i data-lucide="menu" class="w-5 h-5"></i>
            </button>

            {{-- Breadcrumb --}}
            <nav class="hidden sm:flex items-center gap-2 text-sm" aria-label="Breadcrumb">
                <a href="/" class="text-slate-400 dark:text-slate-500 hover:text-emerald-600 dark:hover:text-emerald-400 transition-colors flex items-center gap-1">
                    <i data-lucide="home" class="w-3.5 h-3.5"></i>
                    <span>Home</span>
                </a>
                <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-slate-300 dark:text-slate-600"></i>
                <span class="text-slate-700 dark:text-slate-200 font-semibold">@yield('breadcrumb', 'Dashboard')</span>
            </nav>

            {{-- Page Title (Mobile) --}}
            <h1 class="sm:hidden text-lg font-bold text-slate-800 dark:text-white">Dashboard</h1>
        </div>

        {{-- Right: Actions --}}
        <div class="flex items-center gap-2">
            {{-- Filter Period --}}
            <div x-data="{ filterOpen: false }" class="relative hidden lg:block">
                <button @click="filterOpen = !filterOpen" id="btn-filter-period"
                        class="flex items-center gap-2 px-3 py-2 rounded-xl text-sm font-medium text-slate-600 dark:text-slate-300 bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 transition-all duration-200">
                    <i data-lucide="calendar-days" class="w-4 h-4"></i>
                    <span>Februari 2026</span>
                    <i data-lucide="chevron-down" class="w-3.5 h-3.5 transition-transform" :class="{ 'rotate-180': filterOpen }"></i>
                </button>
                <div x-show="filterOpen" @click.away="filterOpen = false"
                     x-transition:enter="transition ease-out duration-200"
                     x-transition:enter-start="opacity-0 translate-y-1"
                     x-transition:enter-end="opacity-100 translate-y-0"
                     x-transition:leave="transition ease-in duration-150"
                     x-transition:leave-start="opacity-100 translate-y-0"
                     x-transition:leave-end="opacity-0 translate-y-1"
                     class="absolute right-0 mt-2 w-48 bg-slate-50 dark:bg-slate-700 rounded-xl shadow-xl shadow-black/10 border border-slate-200 dark:border-slate-700 py-2 z-50"
                     style="display: none;">
                    <button class="w-full text-left px-4 py-2 text-sm text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors">Harian</button>
                    <button class="w-full text-left px-4 py-2 text-sm text-emerald-600 dark:text-emerald-400 font-semibold bg-emerald-50 dark:bg-emerald-500/10">Bulanan</button>
                    <button class="w-full text-left px-4 py-2 text-sm text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors">Tahunan</button>
                </div>
            </div>

            {{-- Refresh --}}
            <button id="btn-refresh" onclick="location.reload()" 
                    class="p-2 rounded-xl text-slate-500 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 hover:text-emerald-600 dark:hover:text-emerald-400 transition-all duration-200" 
                    title="Refresh Data">
                <i data-lucide="refresh-cw" class="w-[18px] h-[18px]"></i>
            </button>

            {{-- Notifications --}}
            <div x-data="{ notifOpen: false }" class="relative">
                <button @click="notifOpen = !notifOpen" id="btn-notification"
                        class="relative p-2 rounded-xl text-slate-500 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 hover:text-orange-500 transition-all duration-200">
                    <i data-lucide="bell" class="w-[18px] h-[18px]"></i>
                    <span class="absolute -top-0.5 -right-0.5 w-5 h-5 bg-gradient-to-r from-red-500 to-orange-500 text-white text-[10px] font-bold rounded-full flex items-center justify-center animate-pulse shadow-lg shadow-red-500/30">5</span>
                </button>
                <div x-show="notifOpen" @click.away="notifOpen = false"
                     x-transition:enter="transition ease-out duration-200"
                     x-transition:enter-start="opacity-0 translate-y-1 scale-95"
                     x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                     x-transition:leave="transition ease-in duration-150"
                     class="absolute right-0 mt-2 w-80 bg-slate-50 dark:bg-slate-700 rounded-2xl shadow-2xl shadow-black/15 border border-slate-200 dark:border-slate-700 z-50 overflow-hidden"
                     style="display: none;">
                    <div class="px-4 py-3 bg-gradient-to-r from-orange-500/10 to-red-500/10 border-b border-slate-200 dark:border-slate-700">
                        <h3 class="font-bold text-sm text-slate-800 dark:text-white">Notifikasi Stok</h3>
                        <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">5 barang menipis</p>
                    </div>
                    <div class="divide-y divide-slate-100 dark:divide-slate-700 max-h-64 overflow-y-auto">
                        <div class="px-4 py-3 hover:bg-slate-50 dark:hover:bg-slate-700/50 transition-colors flex items-start gap-3">
                            <div class="w-8 h-8 rounded-lg bg-red-100 dark:bg-red-500/20 flex items-center justify-center flex-shrink-0 mt-0.5">
                                <i data-lucide="alert-triangle" class="w-4 h-4 text-red-500"></i>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-slate-700 dark:text-slate-200">Semen Portland</p>
                                <p class="text-xs text-red-500 font-semibold">Stok: 5 sak (Min: 50)</p>
                            </div>
                        </div>
                        <div class="px-4 py-3 hover:bg-slate-50 dark:hover:bg-slate-700/50 transition-colors flex items-start gap-3">
                            <div class="w-8 h-8 rounded-lg bg-orange-100 dark:bg-orange-500/20 flex items-center justify-center flex-shrink-0 mt-0.5">
                                <i data-lucide="alert-triangle" class="w-4 h-4 text-orange-500"></i>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-slate-700 dark:text-slate-200">Besi Beton 10mm</p>
                                <p class="text-xs text-orange-500 font-semibold">Stok: 12 batang (Min: 30)</p>
                            </div>
                        </div>
                        <div class="px-4 py-3 hover:bg-slate-50 dark:hover:bg-slate-700/50 transition-colors flex items-start gap-3">
                            <div class="w-8 h-8 rounded-lg bg-orange-100 dark:bg-orange-500/20 flex items-center justify-center flex-shrink-0 mt-0.5">
                                <i data-lucide="alert-triangle" class="w-4 h-4 text-orange-500"></i>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-slate-700 dark:text-slate-200">Cat Tembok Putih 5kg</p>
                                <p class="text-xs text-orange-500 font-semibold">Stok: 8 kaleng (Min: 25)</p>
                            </div>
                        </div>
                    </div>
                    <div class="px-4 py-2.5 bg-slate-50 dark:bg-slate-700/50 border-t border-slate-200 dark:border-slate-700">
                        <button class="text-xs text-emerald-600 dark:text-emerald-400 font-semibold hover:underline w-full text-center">Lihat Semua Notifikasi</button>
                    </div>
                </div>
            </div>

            {{-- Dark Mode Toggle --}}
            <button @click="darkMode = !darkMode; localStorage.setItem('darkMode', darkMode)" id="btn-dark-mode"
                    class="p-2 rounded-xl text-slate-500 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 transition-all duration-200">
                <i data-lucide="moon" class="w-[18px] h-[18px]" x-show="!darkMode"></i>
                <i data-lucide="sun" class="w-[18px] h-[18px]" x-show="darkMode" style="display: none;"></i>
            </button>

            {{-- Separator --}}
            <div class="hidden sm:block w-px h-8 bg-slate-200 dark:bg-slate-700 mx-1"></div>

            {{-- User Profile --}}
            <div x-data="{ profileOpen: false }" class="relative">
                <button @click="profileOpen = !profileOpen" id="btn-profile"
                        class="flex items-center gap-2.5 pl-2 pr-3 py-1.5 rounded-xl hover:bg-slate-100 dark:hover:bg-slate-800 transition-all duration-200">
                    <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-emerald-400 to-cyan-500 flex items-center justify-center text-white font-bold text-sm shadow-lg shadow-emerald-500/20">
                        {{ substr(Auth::user()->nama, 0, 1) }}
                    </div>
                    <div class="hidden sm:block text-left">
                        <p class="text-sm font-semibold text-slate-700 dark:text-white leading-tight focus:outline-none truncate max-w-[120px]">{{ Auth::user()->nama }}</p>
                        <p class="text-[10px] text-emerald-600 dark:text-emerald-400 font-semibold uppercase tracking-wider">{{ Auth::user()->role }}</p>
                    </div>
                    <i data-lucide="chevron-down" class="w-3.5 h-3.5 text-slate-400 hidden sm:block transition-transform" :class="{ 'rotate-180': profileOpen }"></i>
                </button>
                <div x-show="profileOpen" @click.away="profileOpen = false"
                     x-transition:enter="transition ease-out duration-200"
                     x-transition:enter-start="opacity-0 translate-y-1 scale-95"
                     x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                     class="absolute right-0 mt-2 w-56 bg-slate-50 dark:bg-slate-700 rounded-2xl shadow-2xl shadow-black/15 border border-slate-200 dark:border-slate-700 py-2 z-50"
                     style="display: none;">
                    <div class="px-4 py-3 border-b border-slate-100 dark:border-slate-700">
                        <p class="text-sm font-bold text-slate-700 dark:text-white">{{ Auth::user()->nama }}</p>
                        <p class="text-xs text-slate-500 dark:text-slate-400">{{ Auth::user()->email }}</p>
                        <span class="inline-block mt-1.5 text-[10px] font-bold uppercase tracking-wider text-emerald-600 dark:text-emerald-400 bg-emerald-50 dark:bg-emerald-500/10 px-2 py-0.5 rounded-md">{{ Auth::user()->role }}</span>
                    </div>
                    <div class="py-1">
                        <a href="{{ route('profile.index') }}" class="flex items-center gap-2 px-4 py-2 text-sm text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors">
                            <i data-lucide="user" class="w-4 h-4"></i> Profil Saya
                        </a>
                    </div>
                    <div class="border-t border-slate-100 dark:border-slate-700 pt-1">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="w-full flex items-center gap-2 px-4 py-2 text-sm text-red-500 hover:bg-red-50 dark:hover:bg-red-500/10 transition-colors">
                                <i data-lucide="log-out" class="w-4 h-4"></i> Keluar
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>
