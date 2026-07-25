@extends('layouts.admin')

@section('content')
<div class="max-w-7xl mx-auto flex flex-col gap-6">
    <!-- Breadcrumbs -->
    <div class="flex flex-wrap items-center gap-2">
        <a class="text-slate-500 hover:text-primary dark:text-slate-400 text-sm font-medium leading-normal flex items-center gap-1" href="{{ route('admin.dashboard') }}">
            <span class="material-symbols-outlined text-[18px]">dashboard</span>
            Dashboard
        </a>
        <span class="material-symbols-outlined text-slate-500 dark:text-slate-500 text-[16px]">chevron_right</span>
        <span class="text-slate-900 dark:text-white text-sm font-medium leading-normal">Program Unggulan</span>
    </div>

    <!-- Page Header -->
    <div class="flex flex-wrap justify-between items-center gap-4">
        <div class="flex flex-col gap-1">
            <h1 class="text-slate-900 dark:text-white text-3xl md:text-4xl font-bold leading-tight tracking-tight">Program Unggulan</h1>
            <p class="text-slate-500 dark:text-slate-400 text-base font-normal leading-normal">Kelola daftar program unggulan sekolah.</p>
        </div>
        <a href="{{ route('admin.featured-programs.create') }}" class="bg-primary hover:bg-primary-hover text-white px-5 py-2.5 rounded-lg text-sm font-bold flex items-center gap-2 transition-all shadow-lg shadow-primary/20">
            <span class="material-symbols-outlined">add</span>
            Tambah Program
        </a>
    </div>

    @if(session('success'))
        <div class="p-4 bg-green-50 text-green-700 rounded-lg flex items-center gap-2">
            <span class="material-symbols-outlined">check_circle</span>
            {{ session('success') }}
        </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($programs as $program)
            <div class="bg-white dark:bg-surface-dark rounded-xl border border-border-light dark:border-border-dark p-6 flex flex-col gap-4 hover:shadow-lg transition-all group">
                <div class="flex items-start justify-between">
                    <div class="size-12 rounded-lg bg-primary/10 text-primary flex items-center justify-center">
                        <span class="material-symbols-outlined text-3xl">{{ $program->icon }}</span>
                    </div>
                    <div class="flex items-center gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                        <a href="{{ route('admin.featured-programs.edit', $program->id) }}" class="p-2 text-slate-500 hover:text-primary hover:bg-slate-50 dark:hover:bg-slate-800 rounded-lg transition-colors">
                            <span class="material-symbols-outlined text-[20px]">edit</span>
                        </a>
                        <form action="{{ route('admin.featured-programs.destroy', $program->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus program ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="p-2 text-slate-500 hover:text-red-500 hover:bg-red-50 dark:hover:bg-red-900/20 rounded-lg transition-colors">
                                <span class="material-symbols-outlined text-[20px]">delete</span>
                            </button>
                        </form>
                    </div>
                </div>
                <div>
                    <h3 class="text-lg font-bold text-slate-900 dark:text-white mb-2">{{ $program->title }}</h3>
                    <p class="text-slate-500 dark:text-slate-400 text-sm leading-relaxed">{{ $program->description }}</p>
                </div>
            </div>
        @empty
            <div class="col-span-full py-12 flex flex-col items-center justify-center text-center gap-4">
                <div class="size-16 rounded-full bg-slate-100 dark:bg-slate-800 flex items-center justify-center">
                    <span class="material-symbols-outlined text-3xl text-slate-400">inventory_2</span>
                </div>
                <div class="max-w-md">
                    <h3 class="text-lg font-bold text-slate-900 dark:text-white mb-1">Belum ada program unggulan</h3>
                    <p class="text-slate-500 dark:text-slate-400 text-sm">Silakan tambahkan program unggulan baru untuk ditampilkan di halaman depan.</p>
                </div>
            </div>
        @endforelse
    </div>
</div>
@endsection
