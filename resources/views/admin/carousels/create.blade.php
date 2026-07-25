@extends('layouts.admin')

@section('content')
    <div class="flex flex-col gap-6">

        <!-- Breadcrumbs -->
        <div class="flex flex-wrap items-center gap-2">
            <a class="text-slate-500 hover:text-primary dark:text-slate-400 text-sm font-medium leading-normal flex items-center gap-1" href="{{ route('admin.dashboard') }}">
                <span class="material-symbols-outlined text-[18px]">dashboard</span>
                Dashboard
            </a>
            <span class="material-symbols-outlined text-slate-500 dark:text-slate-500 text-[16px]">chevron_right</span>
            <span class="text-slate-900 dark:text-white text-sm font-medium leading-normal">Carousel</span>
        </div>
    
        <div class="flex items-center gap-4">
            <a href="{{ route('admin.carousels.index') }}"
                class="p-2 text-slate-500 hover:text-slate-900 dark:hover:text-white transition-colors">
                <span class="material-symbols-outlined">arrow_back</span>
            </a>
            <div>
                <h2 class="text-2xl font-bold text-slate-900 dark:text-white">Tambah Carousel</h2>
                <p class="text-sm text-slate-500 dark:text-slate-400">Tambahkan gambar slide baru.</p>
            </div>
        </div>

        <div class="bg-white dark:bg-surface-dark rounded-xl border border-border-light dark:border-border-dark p-6">
            <form action="{{ route('admin.carousels.store') }}" method="POST" enctype="multipart/form-data"
                class="flex flex-col gap-6">
                @csrf

                <!-- Image Upload -->
                <div class="flex flex-col gap-2">
                    <label class="text-sm font-bold text-slate-700 dark:text-slate-300">Gambar Banner <span
                            class="text-red-500">*</span></label>
                    <input type="file" name="image" accept="image/*" class="block w-full text-sm text-slate-500 dark:text-slate-400
                        file:mr-4 file:py-2.5 file:px-4
                        file:rounded-lg file:border-0
                        file:text-sm file:font-semibold
                        file:bg-primary file:text-white
                        hover:file:bg-primary-hover
                        cursor-pointer" required>
                    @error('image')
                        <p class="text-sm text-red-500">{{ $message }}</p>
                    @enderror
                    <p class="text-xs text-slate-400">Format: JPG, PNG, WEBP. Maks: 2MB.</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Title -->
                    <div class="flex flex-col gap-2">
                        <label for="title" class="text-sm font-bold text-slate-700 dark:text-slate-300">Judul</label>
                        <input type="text" name="title" id="title" value="{{ old('title') }}"
                            class="w-full px-4 py-2.5 rounded-lg border border-slate-300 dark:border-gray-700 bg-slate-50 dark:bg-gray-800 text-slate-900 dark:text-white focus:ring-2 focus:ring-primary focus:border-transparent outline-none transition-all"
                            placeholder="Contoh: PPDB Telah Dibuka">
                        @error('title')
                            <p class="text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Order -->
                    <div class="flex flex-col gap-2">
                        <label for="order" class="text-sm font-bold text-slate-700 dark:text-slate-300">Urutan</label>
                        <input type="number" name="order" id="order" value="{{ old('order', 0) }}"
                            class="w-full px-4 py-2.5 rounded-lg border border-slate-300 dark:border-gray-700 bg-slate-50 dark:bg-gray-800 text-slate-900 dark:text-white focus:ring-2 focus:ring-primary focus:border-transparent outline-none transition-all">
                        @error('order')
                            <p class="text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Description -->
                <div class="flex flex-col gap-2">
                    <label for="description" class="text-sm font-bold text-slate-700 dark:text-slate-300">Deskripsi</label>
                    <textarea name="description" id="description" rows="3"
                        class="w-full px-4 py-2.5 rounded-lg border border-slate-300 dark:border-gray-700 bg-slate-50 dark:bg-gray-800 text-slate-900 dark:text-white focus:ring-2 focus:ring-primary focus:border-transparent outline-none transition-all"
                        placeholder="Deskripsi singkat...">{{ old('description') }}</textarea>
                    @error('description')
                        <p class="text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Is Active -->
                <div class="flex items-center gap-3">
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" name="is_active" class="sr-only peer" checked>
                        <div
                            class="w-11 h-6 bg-slate-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-primary/20 dark:peer-focus:ring-primary/30 rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-primary">
                        </div>
                        <span class="ml-3 text-sm font-bold text-slate-700 dark:text-slate-300">Status Aktif</span>
                    </label>
                </div>

                <div class="flex items-center justify-end gap-4 pt-4 border-t border-border-light dark:border-border-dark">
                    <button type="button" onclick="history.back()"
                        class="px-6 py-2.5 rounded-lg text-slate-600 dark:text-slate-300 font-bold hover:bg-slate-100 dark:hover:bg-gray-800 transition-colors">Batal</button>
                    <button type="submit"
                        class="px-6 py-2.5 rounded-lg bg-primary text-white font-bold hover:bg-primary-hover shadow-lg shadow-primary/30 transition-all">Simpan</button>
                </div>
            </form>
        </div>
    </div>
@endsection