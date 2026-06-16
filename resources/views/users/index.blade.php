@extends('layouts.app')

@section('title', 'Manajemen Staff & Pengguna')

@section('content')
<div class="space-y-6">
    {{-- Header & Actions --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 dark:text-white tracking-tight flex items-center gap-2">
                <i data-lucide="users-round" class="w-6 h-6 text-pink-500"></i>
                Staf & Hak Akses
            </h1>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Kelola data pengguna, role/jabatan, dan kredensial sistem</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('users.create') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-sm font-semibold bg-pink-600 hover:bg-pink-700 text-white shadow-lg shadow-pink-600/20 transition-all active:scale-95">
                <i data-lucide="user-plus" class="w-4 h-4"></i>
                Daftarkan Anggota Baru
            </a>
        </div>
    </div>

    @include('components.alert')

    {{-- Filter & Search --}}
    <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200 dark:border-slate-700 p-4 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-t-4 border-t-pink-500">
        <form action="{{ route('users.index') }}" method="GET" class="flex flex-col sm:flex-row items-center w-full sm:w-auto gap-3">
            
            <div class="relative w-full sm:w-80">
                <i data-lucide="search" class="w-4 h-4 absolute left-3 top-1/2 -translate-y-1/2 text-slate-400"></i>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama karyawan / email..." 
                    class="w-full pl-9 pr-4 py-2 text-sm rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 placeholder-slate-400 dark:placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-pink-500/30 transition-all font-medium">
            </div>

            <select name="role" onchange="this.form.submit()" class="w-full sm:w-48 text-sm px-3 py-2 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 placeholder-slate-400 dark:placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-pink-500/30 font-medium">
                <option value="">Semua Hak Akses</option>
                <option value="admin" {{ request('role') == 'admin' ? 'selected' : '' }}>Administrator</option>
                <option value="manager" {{ request('role') == 'manager' ? 'selected' : '' }}>Manajer Gudang</option>
                <option value="staff" {{ request('role') == 'staff' ? 'selected' : '' }}>Staf Operasional</option>
            </select>
            
        </form>
    </div>

    {{-- Table / Grid List --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse ($users as $user)
            <div class="bg-white dark:bg-slate-800 rounded-3xl border border-slate-200 dark:border-slate-700 shadow-sm overflow-hidden group hover:-translate-y-1 transition-transform duration-300 text-center relative flex flex-col">
                
                {{-- Role Badge --}}
                <div class="absolute top-4 right-4 print:hidden">
                    @if($user->role === 'admin')
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg text-[10px] font-black uppercase bg-purple-100 text-purple-700 dark:bg-purple-500/20 dark:text-purple-400 border border-purple-200 dark:border-purple-500/30 shadow-sm">
                            <i data-lucide="shield-alert" class="w-3 h-3"></i> ADMIN
                        </span>
                    @elseif($user->role === 'manager')
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg text-[10px] font-black uppercase bg-blue-100 text-blue-700 dark:bg-blue-500/20 dark:text-blue-400 border border-blue-200 dark:border-blue-500/30 shadow-sm">
                            <i data-lucide="briefcase" class="w-3 h-3"></i> MANAGER
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg text-[10px] font-black uppercase bg-emerald-100 text-emerald-700 dark:bg-emerald-500/20 dark:text-emerald-400 border border-emerald-200 dark:border-emerald-500/30 shadow-sm">
                            <i data-lucide="badge-check" class="w-3 h-3"></i> STAFF
                        </span>
                    @endif
                </div>

                <div class="p-6 pb-2 mt-4 flex flex-col items-center">
                    {{-- Avatar --}}
                    <div class="w-20 h-20 rounded-[24px] bg-gradient-to-tr from-pink-500 to-rose-400 dark:from-pink-600 dark:to-rose-500 text-white flex justify-center items-center text-3xl font-black mb-4 shadow-lg shadow-pink-500/30">
                        {{ substr($user->nama, 0, 1) }}
                    </div>
                    
                    <h3 class="text-xl font-bold text-slate-800 dark:text-white capitalize leading-tight mb-1">{{ $user->nama }}</h3>
                    <div class="flex items-center gap-1.5 text-xs text-slate-500 dark:text-slate-400 mt-2 font-medium">
                        <i data-lucide="mail" class="w-3.5 h-3.5 opacity-70"></i>
                        {{ $user->email }}
                    </div>
                </div>

                <div class="mt-auto pt-6">
                    <div class="border-t border-slate-100 dark:border-slate-700/50 flex w-full p-2 bg-white dark:bg-slate-800/50">
                        <a href="{{ route('users.show', $user->id) }}" class="flex-1 py-2 text-xs font-bold text-indigo-600 dark:text-indigo-400 hover:bg-slate-200 dark:hover:bg-slate-800 rounded-lg transition-colors flex justify-center items-center gap-1">
                            <i data-lucide="fingerprint" class="w-3.5 h-3.5"></i> Profil & Log
                        </a>
                        <a href="{{ route('users.edit', $user->id) }}" class="flex-1 py-2 text-xs font-bold text-orange-600 dark:text-orange-400 hover:bg-slate-200 dark:hover:bg-slate-800 rounded-lg transition-colors flex justify-center items-center gap-1">
                            <i data-lucide="user-cog" class="w-3.5 h-3.5"></i> Setelan
                        </a>
                        @if(auth()->id() !== $user->id) {{-- Prevent deleting self in UI --}}
                        <form action="{{ route('users.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Peringatan: Mencabut akses pengguna ini secara permanen?');" class="flex-1">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="w-full py-2 text-xs font-bold text-red-600 dark:text-red-400 hover:bg-red-100 dark:hover:bg-red-500/20 rounded-lg transition-colors flex justify-center items-center gap-1 block">
                                <i data-lucide="power-off" class="w-3.5 h-3.5"></i> Terminate
                            </button>
                        </form>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full border-2 border-dashed border-slate-300 dark:border-slate-700 rounded-3xl p-12 text-center bg-white dark:bg-slate-800/20">
                <i data-lucide="users" class="w-12 h-12 mx-auto text-slate-300 dark:text-slate-600 mb-4"></i>
                <h3 class="text-lg font-bold text-slate-700 dark:text-slate-300">Tidak ada pengurus sistem lain.</h3>
                <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Daftarkan staff baru untuk membagi tugas manajemen gudang.</p>
            </div>
        @endforelse
    </div>

    @if ($users->hasPages())
        <div class="py-4 border-t border-slate-200 dark:border-slate-700 mt-6 pt-4">
            {{ $users->links() }}
        </div>
    @endif
</div>
@endsection
