@if (session('success'))
<div x-data="{ show: true }" x-show="show" x-transition.duration.500ms
     class="flex items-center justify-between p-4 mb-6 rounded-xl bg-emerald-50 dark:bg-emerald-500/10 border border-emerald-200 dark:border-emerald-500/20 text-emerald-800 dark:text-emerald-400">
    <div class="flex items-center gap-3">
        <div class="w-8 h-8 rounded-lg bg-emerald-100 dark:bg-emerald-500/20 flex items-center justify-center flex-shrink-0">
            <i data-lucide="check-circle" class="w-4 h-4"></i>
        </div>
        <p class="text-sm font-semibold">{{ session('success') }}</p>
    </div>
    <button @click="show = false" class="p-1 hover:bg-emerald-100 dark:hover:bg-emerald-500/20 rounded-lg transition-colors">
        <i data-lucide="x" class="w-4 h-4"></i>
    </button>
</div>
@endif

@if (session('error'))
<div x-data="{ show: true }" x-show="show" x-transition.duration.500ms
     class="flex items-center justify-between p-4 mb-6 rounded-xl bg-red-50 dark:bg-red-500/10 border border-red-200 dark:border-red-500/20 text-red-800 dark:text-red-400">
    <div class="flex items-center gap-3">
        <div class="w-8 h-8 rounded-lg bg-red-100 dark:bg-red-500/20 flex items-center justify-center flex-shrink-0">
            <i data-lucide="alert-circle" class="w-4 h-4"></i>
        </div>
        <p class="text-sm font-semibold">{{ session('error') }}</p>
    </div>
    <button @click="show = false" class="p-1 hover:bg-red-100 dark:hover:bg-red-500/20 rounded-lg transition-colors">
        <i data-lucide="x" class="w-4 h-4"></i>
    </button>
</div>
@endif
