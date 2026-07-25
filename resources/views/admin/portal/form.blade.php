@extends('layouts.admin')

@section('content')
<div class="max-w-4xl mx-auto flex flex-col gap-6">
    <!-- Breadcrumbs -->
    <div class="flex flex-wrap items-center gap-2">
        <a class="text-slate-500 hover:text-primary dark:text-slate-400 text-sm font-medium leading-normal flex items-center gap-1" href="{{ route('admin.dashboard') }}">
            <span class="material-symbols-outlined text-[18px]">dashboard</span>
            Dashboard
        </a>
        <span class="material-symbols-outlined text-slate-500 dark:text-slate-500 text-[16px]">chevron_right</span>
        <a class="text-slate-500 hover:text-primary dark:text-slate-400 text-sm font-medium leading-normal flex items-center gap-1" href="{{ route('admin.landing-settings.edit') }}">
            Pengaturan Landing Page
        </a>
        <span class="material-symbols-outlined text-slate-500 dark:text-slate-500 text-[16px]">chevron_right</span>
        <span class="text-slate-900 dark:text-white text-sm font-medium leading-normal">
            {{ isset($portal) ? 'Edit Portal Layanan' : 'Tambah Portal Layanan' }}
        </span>
    </div>

    <!-- Page Header -->
    <div class="flex flex-col gap-1">
        <h1 class="text-slate-900 dark:text-white text-3xl md:text-4xl font-bold leading-tight tracking-tight">
            {{ isset($portal) ? 'Edit Portal Layanan' : 'Tambah Portal Layanan' }}
        </h1>
        <p class="text-slate-500 dark:text-slate-400 text-base font-normal leading-normal">Silakan isi formulir di bawah ini dengan lengkap.</p>
    </div>

    @if($errors->any())
        <div class="p-4 bg-red-50 text-red-700 rounded-lg flex flex-col gap-2">
            <div class="flex items-center gap-2 font-bold">
                <span class="material-symbols-outlined">error</span>
                Terdapat Kesalahan:
            </div>
            <ul class="list-disc list-inside text-sm">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ isset($portal) ? route('admin.portals.update', $portal->id) : route('admin.portals.store') }}" method="POST" enctype="multipart/form-data" class="bg-white dark:bg-surface-dark rounded-xl border border-border-light dark:border-border-dark shadow-sm">
        @csrf
        @if(isset($portal))
            @method('PUT')
        @endif

        <div class="p-6 md:p-8 flex flex-col gap-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Title -->
                <div class="col-span-full md:col-span-1">
                    <label class="block text-sm font-semibold text-slate-900 dark:text-white mb-2" for="title">Judul Portal <span class="text-red-500">*</span></label>
                    <input type="text" name="title" id="title" class="w-full rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white focus:ring-primary focus:border-primary" placeholder="Contoh: Si Pintar (Cek PIP)" value="{{ old('title', $portal->title ?? '') }}" required>
                </div>

                <!-- URL -->
                <div class="col-span-full md:col-span-1">
                    <label class="block text-sm font-semibold text-slate-900 dark:text-white mb-2" for="url">URL Tujuan <span class="text-red-500">*</span></label>
                    <input type="text" name="url" id="url" class="w-full rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white focus:ring-primary focus:border-primary" placeholder="https://" value="{{ old('url', $portal->url ?? '') }}" required>
                </div>

                <!-- Description -->
                <div class="col-span-full">
                    <label class="block text-sm font-semibold text-slate-900 dark:text-white mb-2" for="description">Deskripsi</label>
                    <textarea name="description" id="description" rows="3" class="w-full rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white focus:ring-primary focus:border-primary" placeholder="Masukkan deskripsi singkat...">{{ old('description', $portal->description ?? '') }}</textarea>
                </div>

                <!-- Image Upload -->
                <div class="col-span-full md:col-span-1">
                    <label class="block text-sm font-semibold text-slate-900 dark:text-white mb-2" for="image">Gambar/Cover</label>
                    @if(isset($portal) && $portal->image)
                        <div class="mb-3">
                            <img src="{{ asset($portal->image) }}" alt="Preview" class="w-full max-w-[200px] h-auto rounded-lg border border-slate-200 dark:border-slate-700 object-cover">
                        </div>
                    @endif
                    <input type="file" name="image" id="image" accept="image/*" class="w-full rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white focus:ring-primary focus:border-primary file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-primary/10 file:text-primary hover:file:bg-primary/20">
                    <p class="text-xs text-slate-500 mt-2">Maksimal 2MB, format gambar (jpg, png, jpeg).</p>
                </div>

                <!-- Sort Order & Status -->
                <div class="col-span-full md:col-span-1 flex flex-col gap-6">
                    <div>
                        <label class="block text-sm font-semibold text-slate-900 dark:text-white mb-2" for="sort_order">Urutan (Sort Order)</label>
                        <input type="number" name="sort_order" id="sort_order" class="w-full rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white focus:ring-primary focus:border-primary" value="{{ old('sort_order', $portal->sort_order ?? 0) }}" required>
                    </div>

                    <div>
                        <label class="flex items-center gap-3 cursor-pointer mt-4">
                            <input type="checkbox" name="is_active" class="w-5 h-5 rounded border-slate-300 text-primary focus:ring-primary dark:border-slate-700 dark:bg-slate-800" value="1" {{ old('is_active', isset($portal) ? $portal->is_active : true) ? 'checked' : '' }}>
                            <span class="text-sm font-semibold text-slate-900 dark:text-white">Aktif (Tampilkan di Beranda)</span>
                        </label>
                    </div>
                </div>
            </div>
        </div>

        <div class="p-6 md:p-8 border-t border-border-light dark:border-border-dark flex items-center justify-end gap-3 bg-slate-50 dark:bg-slate-800/50 rounded-b-xl">
            <a href="{{ route('admin.landing-settings.edit') }}" class="px-5 py-2.5 rounded-lg text-sm font-bold text-slate-700 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-slate-700 transition-colors">
                Batal
            </a>
            <button type="submit" class="bg-primary hover:bg-primary-hover text-white px-5 py-2.5 rounded-lg text-sm font-bold flex items-center gap-2 transition-all shadow-lg shadow-primary/20">
                <span class="material-symbols-outlined">save</span>
                Simpan
            </button>
        </div>
    </form>
</div>
@endsection
