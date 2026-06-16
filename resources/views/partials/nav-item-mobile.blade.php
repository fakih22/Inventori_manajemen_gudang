<a href="{{ route($route) }}" @click="mobileMenu = false"
   class="nav-item group flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all duration-200
   {{ $active
       ? 'text-white bg-gradient-to-r from-emerald-500/20 to-cyan-500/10 border border-emerald-500/20'
       : 'text-slate-300 hover:text-white hover:bg-white/5' }}">
    <div class="flex-shrink-0 w-9 h-9 rounded-lg flex items-center justify-center {{ $active ? 'bg-emerald-500/20' : 'bg-slate-700/50' }}">
        <i data-lucide="{{ $icon }}" class="w-[18px] h-[18px] {{ $active ? 'text-emerald-400' : 'text-slate-400' }}"></i>
    </div>
    <span class="font-medium text-sm {{ $active ? 'text-emerald-300' : '' }}">{{ $label }}</span>
</a>
