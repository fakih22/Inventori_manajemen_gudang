@extends('layouts.app')

@section('title', 'Aktivitas Staf: ' . $user->nama)

@section('content')
<div class="max-w-6xl mx-auto space-y-6">
    
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-800 dark:text-white tracking-tight flex items-center gap-2">
                <i data-lucide="fingerprint" class="w-7 h-7 text-indigo-500"></i>
                Catatan Jejak Digital & Profil Staff
            </h1>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('users.edit', $user->id) }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-semibold bg-orange-100 dark:bg-orange-500/20 text-orange-700 dark:text-orange-400 border border-orange-200 dark:border-orange-500/30 hover:bg-orange-200 dark:hover:bg-orange-500/30 transition-colors">
                <i data-lucide="edit-3" class="w-4 h-4"></i> Rubah Setelan
            </a>
            <a href="{{ route('users.index') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-semibold bg-slate-100 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-slate-700 transition-colors">
                <i data-lucide="arrow-left" class="w-4 h-4"></i> Kembali
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        
        {{-- Kolom Kiri: Profil & Kredensial --}}
        <div class="lg:col-span-4 border-t-8 border-indigo-500 rounded-3xl bg-slate-50 dark:bg-slate-700 shadow-sm p-6 overflow-hidden relative min-h-[400px]">
            
            {{-- Decoration pattern --}}
            <div class="absolute right-0 top-0 opacity-5 dark:opacity-10 transform translate-x-1/2 -translate-y-1/4 pointer-events-none">
                <i data-lucide="fingerprint" class="w-64 h-64 text-indigo-900"></i>
            </div>

            <div class="relative z-10 flex flex-col items-center mt-6">
                <div class="w-28 h-28 rounded-[2rem] bg-gradient-to-tr from-indigo-500 to-purple-400 text-white flex justify-center items-center text-4xl font-black mb-6 shadow-xl shadow-indigo-500/30 rotate-3 transition-transform hover:rotate-0">
                    {{ substr($user->nama, 0, 1) }}
                </div>
                
                <h2 class="text-2xl font-bold text-slate-900 dark:text-white tracking-tight capitalize text-center leading-sm mb-2">{{ $user->nama }}</h2>
                
                @if($user->role === 'admin')
                    <span class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full text-xs font-black uppercase tracking-widest bg-purple-100 text-purple-700 dark:bg-purple-500/20 dark:text-purple-400 border border-purple-200 dark:border-purple-500/30 z-10">
                        <i data-lucide="shield-alert" class="w-3.5 h-3.5"></i> Administrator Tertinggi
                    </span>
                @elseif($user->role === 'manager')
                    <span class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full text-xs font-black uppercase tracking-widest bg-blue-100 text-blue-700 dark:bg-blue-500/20 dark:text-blue-400 border border-blue-200 dark:border-blue-500/30 z-10">
                        <i data-lucide="briefcase" class="w-3.5 h-3.5"></i> Warehouse Manager
                    </span>
                @else
                    <span class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full text-xs font-black uppercase tracking-widest bg-emerald-100 text-emerald-700 dark:bg-emerald-500/20 dark:text-emerald-400 border border-emerald-200 dark:border-emerald-500/30 z-10">
                        <i data-lucide="boxes" class="w-3.5 h-3.5"></i> Staf Operasional
                    </span>
                @endif
                
                <div class="w-full mt-10 pt-6 border-t border-slate-100 dark:border-slate-700 font-medium space-y-4 relative z-10">
                    <div>
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1.5">Akses Email</p>
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-full bg-slate-50 dark:bg-slate-700 flex items-center justify-center text-slate-500 dark:text-slate-300">
                                <i data-lucide="mail" class="w-4 h-4"></i>
                            </div>
                            <p class="font-mono text-sm text-slate-800 dark:text-slate-200">{{ $user->email }}</p>
                        </div>
                    </div>
                    <div>
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1.5">Lama Masa Kerja (Akun)</p>
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-full bg-slate-50 dark:bg-slate-700 flex items-center justify-center text-slate-500 dark:text-slate-300">
                                <i data-lucide="calendar-clock" class="w-4 h-4"></i>
                            </div>
                            <p class="text-sm text-slate-800 dark:text-slate-200 capitalize">
                                Member aktif sejak {{ \Carbon\Carbon::parse($user->created_at)->diffForHumans() }}
                            </p>
                        </div>
                    </div>
                </div>

            </div>
        </div>

        {{-- Kolom Kanan: Timeline Audit Logs User --}}
        <div class="lg:col-span-8 space-y-4">
            <h3 class="font-bold text-slate-800 dark:text-white text-lg flex items-center gap-2 px-2">
                <i data-lucide="book-check" class="w-5 h-5 text-emerald-500"></i>
                Rekam Jejak Manipulasi Data Sistem Secara Real-time
            </h3>

            <div class="bg-slate-50 dark:bg-slate-700 rounded-3xl border border-slate-200 dark:border-slate-700 shadow-sm p-2 sm:p-6 min-h-[500px]">
                
                @if($user->auditLog->count() > 0)
                    {{-- Timeline CSS layout using simple borders --}}
                    <div class="relative pl-4 border-l-2 border-slate-100 dark:border-slate-700/50 space-y-8 py-4 ml-3 sm:ml-6 text-sm">
                        
                        {{-- Batasi view max 50 riwayat aktivitas agar tidak lag --}}
                        @foreach($user->auditLog->sortByDesc('created_at')->take(50) as $log)
                            <div class="relative pl-6 sm:pl-8 group">
                                {{-- Timeline Dot --}}
                                <div class="absolute -left-[5px] top-1 w-3 h-3 bg-slate-50 dark:bg-slate-700 border-2 border-indigo-400 dark:border-indigo-500 rounded-full group-hover:scale-150 transition-transform"></div>
                                
                                <div class="bg-slate-50 dark:bg-slate-700/50 p-4 rounded-2xl border border-slate-100 dark:border-slate-700/50 hover:border-indigo-200 dark:hover:border-indigo-500/20 transition-colors">
                                    <div class="flex justify-between items-start mb-2">
                                        <p class="font-bold text-slate-800 dark:text-slate-200 leading-snug break-words">
                                            {!! preg_replace('/(#\w+-\d+)/', '<span class="font-mono text-indigo-600 dark:text-indigo-400 font-black tracking-wider">$1</span>', $log->aktivitas) !!}
                                        </p>
                                    </div>
                                    <p class="text-[11px] font-mono font-medium text-slate-400 dark:text-slate-500 flex items-center gap-1 mt-3 border-t border-slate-200/50 dark:border-slate-700 pt-2">
                                        <i data-lucide="clock" class="w-3 h-3"></i> Terekam ke basis data: {{ \Carbon\Carbon::parse($log->created_at)->format('d F Y, H:i:s') }}
                                    </p>
                                </div>
                            </div>
                        @endforeach
                        
                        @if($user->auditLog->count() > 50)
                            <div class="relative pl-6 sm:pl-8">
                                <div class="absolute -left-[5px] top-1 w-3 h-3 bg-slate-200 dark:bg-slate-700 rounded-full"></div>
                                <p class="text-xs font-semibold text-slate-500 italic pb-6">Menampilkan pencatatan maksimal 50 log terbaru.</p>
                            </div>
                        @else
                            {{-- End of line --}}
                            <div class="relative pl-6 sm:pl-8 group mb-4">
                                <div class="absolute -left-[5px] top-1 w-3 h-3 bg-slate-200 dark:bg-slate-700 rounded-full"></div>
                            </div>
                        @endif

                    </div>
                @else
                    <div class="h-full flex flex-col items-center justify-center py-24 px-6 text-center">
                        <div class="w-16 h-16 rounded-full bg-slate-50 dark:bg-slate-700 flex items-center justify-center border border-slate-100 dark:border-slate-800 mb-4 shadow-sm">
                            <i data-lucide="ghost" class="w-8 h-8 text-slate-300 dark:text-slate-600"></i>
                        </div>
                        <h4 class="text-slate-800 dark:text-slate-200 font-bold mb-1">Belum Ada Aktivitas Operasi</h4>
                        <p class="text-slate-500 dark:text-slate-400 text-sm max-w-sm">Pengguna ini belum pernah menambah barang, merubah data, atau membuat laporan masuk / keluar dari server gudang.</p>
                    </div>
                @endif

            </div>
        </div>
    </div>
</div>
@endsection
