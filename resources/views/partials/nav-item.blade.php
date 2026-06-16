@php
    $colors = [
        'emerald' => ['bg' => 'from-emerald-500/20 to-cyan-500/10', 'border' => 'border-emerald-500/20', 'icon' => 'bg-emerald-500/20', 'iconHover' => 'text-emerald-400', 'text' => 'text-emerald-300'],
        'blue'    => ['bg' => 'from-blue-500/20 to-indigo-500/10', 'border' => 'border-blue-500/20', 'icon' => 'bg-blue-500/20', 'iconHover' => 'text-blue-400', 'text' => 'text-blue-300'],
        'orange'  => ['bg' => 'from-orange-500/20 to-red-500/10', 'border' => 'border-orange-500/20', 'icon' => 'bg-orange-500/20', 'iconHover' => 'text-orange-400', 'text' => 'text-orange-300'],
        'violet'  => ['bg' => 'from-violet-500/20 to-purple-500/10', 'border' => 'border-violet-500/20', 'icon' => 'bg-violet-500/20', 'iconHover' => 'text-violet-400', 'text' => 'text-violet-300'],
        'cyan'    => ['bg' => 'from-cyan-500/20 to-teal-500/10', 'border' => 'border-cyan-500/20', 'icon' => 'bg-cyan-500/20', 'iconHover' => 'text-cyan-400', 'text' => 'text-cyan-300'],
        'pink'    => ['bg' => 'from-pink-500/20 to-rose-500/10', 'border' => 'border-pink-500/20', 'icon' => 'bg-pink-500/20', 'iconHover' => 'text-pink-400', 'text' => 'text-pink-300'],
        'amber'   => ['bg' => 'from-amber-500/20 to-yellow-500/10', 'border' => 'border-amber-500/20', 'icon' => 'bg-amber-500/20', 'iconHover' => 'text-amber-400', 'text' => 'text-amber-300'],
    ];
    $c = $colors[$color ?? 'emerald'];
@endphp

<a href="{{ route($route) }}"
   class="nav-item group flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all duration-200
   {{ $active
       ? 'text-white bg-gradient-to-r ' . $c['bg'] . ' border ' . $c['border']
       : 'text-slate-300 hover:text-white hover:bg-white/5 border border-transparent' }}">
    <div class="flex-shrink-0 w-9 h-9 rounded-lg flex items-center justify-center transition-colors
        {{ $active ? $c['icon'] : 'bg-slate-700/50 group-hover:bg-slate-700' }}">
        <i data-lucide="{{ $icon }}" class="w-[18px] h-[18px] {{ $active ? $c['iconHover'] : 'text-slate-400 group-hover:' . $c['iconHover'] }} transition-colors"></i>
    </div>
    <span x-show="sidebarOpen" class="font-medium text-sm {{ $active ? $c['text'] : '' }}">{{ $label }}</span>
</a>
