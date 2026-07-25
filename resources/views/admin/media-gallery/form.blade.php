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
        <a class="text-slate-500 hover:text-primary dark:text-slate-400 text-sm font-medium leading-normal" href="{{ route('admin.media-galleries.index') }}">Galeri</a>
        <span class="material-symbols-outlined text-slate-500 dark:text-slate-500 text-[16px]">chevron_right</span>
        <span class="text-slate-900 dark:text-white text-sm font-medium leading-normal">{{ isset($gallery) ? 'Edit Foto' : 'Tambah Foto' }}</span>
    </div>

    <!-- Page Header -->
    <div class="flex flex-wrap justify-between items-center gap-4">
        <div class="flex flex-col gap-1">
            <h1 class="text-slate-900 dark:text-white text-3xl md:text-4xl font-bold leading-tight tracking-tight">{{ isset($gallery) ? 'Edit Foto' : 'Tambah Foto' }}</h1>
            <p class="text-slate-500 dark:text-slate-400 text-base font-normal leading-normal">
                {{ isset($gallery) ? 'Perbarui informasi foto.' : 'Tambahkan foto baru ke galeri sekolah.' }}
            </p>
        </div>
    </div>

    @if ($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative">
            <strong class="font-bold">Ada kesalahan!</strong>
            <ul class="list-disc pl-5 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ isset($gallery) ? route('admin.media-galleries.update', $gallery->id) : route('admin.media-galleries.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @if(isset($gallery))
            @method('PUT')
        @endif
        
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6" x-data="{ mediaType: '{{ old('type', $gallery->type ?? 'image') }}' }">
            <!-- Left Column -->
            <div class="lg:col-span-2 flex flex-col gap-6">
                <!-- Main Info -->
                <div class="bg-white dark:bg-surface-dark rounded-xl border border-border-light dark:border-border-dark shadow-sm p-6 flex flex-col gap-6">
                    <div>
                        <label class="block text-sm font-semibold text-slate-900 dark:text-white mb-2">Tipe Media</label>
                        <div class="flex gap-6">
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="radio" name="type" value="image" x-model="mediaType" class="text-primary focus:ring-primary h-4 w-4 border-gray-300">
                                <span class="text-slate-900 dark:text-white text-sm">Foto / Gambar</span>
                            </label>
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="radio" name="type" value="video" x-model="mediaType" class="text-primary focus:ring-primary h-4 w-4 border-gray-300">
                                <span class="text-slate-900 dark:text-white text-sm">Video YouTube</span>
                            </label>
                        </div>
                    </div>

                    <div x-show="mediaType === 'video'" x-cloak>
                        <label class="block text-sm font-semibold text-slate-900 dark:text-white mb-2">URL Video YouTube</label>
                        <input type="url" name="video_url" value="{{ old('video_url', $gallery->video_url ?? '') }}" class="w-full rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white focus:ring-primary focus:border-primary" placeholder="Contoh: https://www.youtube.com/watch?v=...">
                        <p class="text-xs text-slate-500 mt-1">Masukkan URL penuh video YouTube.</p>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-900 dark:text-white mb-2">Judul Media</label>
                        <input type="text" name="title" value="{{ old('title', $gallery->title ?? '') }}" class="w-full rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white focus:ring-primary focus:border-primary" required>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-slate-900 dark:text-white mb-2">Deskripsi (Opsional)</label>
                        <textarea name="description" rows="4" class="w-full rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white focus:ring-primary focus:border-primary">{{ old('description', $gallery->description ?? '') }}</textarea>
                    </div>
                </div>
            </div>

            <!-- Right Column -->
            <div class="flex flex-col gap-6">
                <div class="bg-white dark:bg-surface-dark rounded-xl border border-border-light dark:border-border-dark shadow-sm p-6 flex flex-col gap-5">
                    <h3 class="font-bold text-slate-900 dark:text-white">Pengaturan</h3>
                    
                    <div>
                        <label class="block text-sm font-semibold text-slate-900 dark:text-white mb-2">Kategori</label>
                        <select name="category" class="w-full rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white focus:ring-primary focus:border-primary">
                            <option value="kegiatan" {{ (old('category', $gallery->category ?? '') == 'kegiatan') ? 'selected' : '' }}>Kegiatan</option>
                            <option value="prestasi" {{ (old('category', $gallery->category ?? '') == 'prestasi') ? 'selected' : '' }}>Prestasi</option>
                            <option value="fasilitas" {{ (old('category', $gallery->category ?? '') == 'fasilitas') ? 'selected' : '' }}>Fasilitas</option>
                            <option value="lainnya" {{ (old('category', $gallery->category ?? '') == 'lainnya') ? 'selected' : '' }}>Lainnya</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-900 dark:text-white mb-2">Tanggal Kegiatan</label>
                        <input type="date" name="event_date" value="{{ old('event_date', isset($gallery) && $gallery->event_date ? $gallery->event_date->format('Y-m-d') : date('Y-m-d')) }}" class="w-full rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white focus:ring-primary focus:border-primary">
                    </div>
                </div>

                <div class="bg-white dark:bg-surface-dark rounded-xl border border-border-light dark:border-border-dark shadow-sm p-6 flex flex-col gap-4">
                    <h3 class="font-bold text-slate-900 dark:text-white">Gambar <span x-show="mediaType === 'video'" class="text-sm font-normal text-slate-500">(Opsional)</span></h3>
                    @if(isset($gallery) && $gallery->image_url)
                        <img src="{{ filter_var($gallery->image_url, FILTER_VALIDATE_URL) ? $gallery->image_url : asset($gallery->image_url) }}" alt="Current Image" class="w-full rounded-lg border border-slate-200 dark:border-slate-700">
                    @endif
                    <input type="file" name="image" class="w-full text-sm text-slate-500 dark:text-slate-400 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-primary/10 file:text-primary hover:file:bg-primary/20" x-bind:required="mediaType === 'image' && !{{ isset($gallery) ? 'true' : 'false' }}">
                    <p class="text-xs text-slate-500" x-show="mediaType === 'image'">Format: JPG, PNG, GIF. Max: 2MB.</p>
                    <p class="text-xs text-slate-500" x-show="mediaType === 'video'" x-cloak>Jika dikosongkan, thumbnail otomatis akan diambil dari YouTube.</p>
                </div>

                <div class="flex gap-3">
                    <a href="{{ route('admin.media-galleries.index') }}" class="flex-1 py-2 px-4 border border-slate-300 dark:border-slate-600 rounded-lg text-center text-slate-700 dark:text-slate-300 font-medium hover:bg-slate-50 dark:hover:bg-slate-800 transition-colors">Batal</a>
                    <button type="submit" class="flex-1 py-2 px-4 bg-primary text-white rounded-lg font-medium hover:bg-primary-hover transition-colors shadow-sm">Simpan</button>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection
