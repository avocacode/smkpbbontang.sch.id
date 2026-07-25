@extends('layouts.admin')

@section('content')
<div class="max-w-2xl mx-auto flex flex-col gap-6">
    <!-- Breadcrumbs -->
    <div class="flex flex-wrap items-center gap-2">
        <a class="text-slate-500 hover:text-primary dark:text-slate-400 text-sm font-medium leading-normal flex items-center gap-1" href="{{ route('admin.dashboard') }}">
            <span class="material-symbols-outlined text-[18px]">dashboard</span>
            Dashboard
        </a>
        <span class="material-symbols-outlined text-slate-500 dark:text-slate-500 text-[16px]">chevron_right</span>
        <a class="text-slate-500 hover:text-primary dark:text-slate-400 text-sm font-medium leading-normal" href="{{ route('admin.featured-programs.index') }}">
            Program Unggulan
        </a>
        <span class="material-symbols-outlined text-slate-500 dark:text-slate-500 text-[16px]">chevron_right</span>
        <span class="text-slate-900 dark:text-white text-sm font-medium leading-normal">{{ isset($featuredProgram) ? 'Edit Program' : 'Tambah Program' }}</span>
    </div>

    <div class="bg-white dark:bg-surface-dark rounded-xl border border-border-light dark:border-border-dark shadow-sm overflow-hidden">
        <div class="p-6 border-b border-border-light dark:border-border-dark">
            <h1 class="text-xl font-bold text-slate-900 dark:text-white">{{ isset($featuredProgram) ? 'Edit Program Unggulan' : 'Tambah Program Unggulan' }}</h1>
        </div>
        
        <form action="{{ isset($featuredProgram) ? route('admin.featured-programs.update', $featuredProgram->id) : route('admin.featured-programs.store') }}" method="POST" class="p-6 flex flex-col gap-6">
            @csrf
            @if(isset($featuredProgram))
                @method('PUT')
            @endif

            <div>
                <label class="block text-sm font-semibold text-slate-900 dark:text-white mb-2">Nama Program</label>
                <input type="text" name="title" value="{{ old('title', $featuredProgram->title ?? '') }}" class="w-full rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white focus:ring-primary focus:border-primary" placeholder="Contoh: Kurikulum Internasional" required>
                @error('title')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-900 dark:text-white mb-2">Deskripsi Singkat</label>
                <textarea name="description" rows="4" class="w-full rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white focus:ring-primary focus:border-primary" placeholder="Deskripsikan program ini..." required>{{ old('description', $featuredProgram->description ?? '') }}</textarea>
                @error('description')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-900 dark:text-white mb-2">Icon (Material Symbols)</label>
                <div class="flex gap-4 items-center">
                    <input type="text" name="icon" id="iconInput" value="{{ old('icon', $featuredProgram->icon ?? 'school') }}" class="flex-1 rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white focus:ring-primary focus:border-primary" placeholder="Contoh: school, language, trophy" required>
                    <div class="size-10 flex items-center justify-center rounded-lg bg-primary/10 text-primary border border-primary/20">
                        <span class="material-symbols-outlined" id="iconPreview">{{ old('icon', $featuredProgram->icon ?? 'school') }}</span>
                    </div>
                </div>
                <p class="text-xs text-slate-500 mt-2">Gunakan nama icon dari <a href="https://fonts.google.com/icons" target="_blank" class="text-primary hover:underline">Google Material Symbols</a>.</p>
                @error('icon')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex gap-3 pt-4">
                <a href="{{ route('admin.featured-programs.index') }}" class="flex-1 py-2.5 px-4 border border-slate-300 dark:border-slate-700 rounded-lg text-center text-slate-700 dark:text-slate-300 font-medium hover:bg-slate-50 dark:hover:bg-slate-800 transition-colors">Batal</a>
                <button type="submit" class="flex-1 py-2.5 px-4 bg-primary text-white rounded-lg font-medium hover:bg-primary-hover transition-colors shadow-sm">Simpan</button>
            </div>
        </form>
    </div>
</div>

<script>
    const iconInput = document.getElementById('iconInput');
    const iconPreview = document.getElementById('iconPreview');

    iconInput.addEventListener('input', (e) => {
        iconPreview.textContent = e.target.value;
    });
</script>
@endsection
