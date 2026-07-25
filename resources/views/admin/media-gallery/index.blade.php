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
        <span class="text-slate-900 dark:text-white text-sm font-medium leading-normal">Galeri</span>
    </div>

    <!-- Page Header -->
    <div class="flex flex-wrap justify-between items-center gap-4">
        <div class="flex flex-col gap-1">
            <h1 class="text-slate-900 dark:text-white text-3xl md:text-4xl font-bold leading-tight tracking-tight">Galeri Foto</h1>
            <p class="text-slate-500 dark:text-slate-400 text-base font-normal leading-normal">Kelola koleksi foto kegiatan, prestasi, dan fasilitas sekolah.</p>
        </div>
        <a href="{{ route('admin.media-galleries.create') }}" class="flex min-w-[84px] cursor-pointer items-center justify-center overflow-hidden rounded-lg h-10 px-4 bg-primary text-white text-sm font-bold leading-normal tracking-[0.015em] hover:bg-primary-hover transition-colors shadow-sm">
            <span class="material-symbols-outlined text-[20px] mr-2">add</span>
            <span class="truncate">Tambah Foto</span>
        </a>
    </div>

     @if(session('success'))
        <div class="p-4 bg-green-50 text-green-700 rounded-lg flex items-center gap-2">
            <span class="material-symbols-outlined">check_circle</span>
            {{ session('success') }}
        </div>
    @endif

    <!-- Content -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($galleries as $gallery)
            <div class="bg-white dark:bg-surface-dark rounded-xl shadow-sm border border-border-light dark:border-border-dark overflow-hidden group">
                <div class="relative aspect-[4/3] overflow-hidden">
                    <img src="{{ filter_var($gallery->image_url, FILTER_VALIDATE_URL) ? $gallery->image_url : asset($gallery->image_url) }}" alt="{{ $gallery->title }}" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
                    
                    @if($gallery->type === 'video')
                        <div class="absolute inset-0 flex items-center justify-center pointer-events-none">
                            <span class="material-symbols-outlined text-white text-5xl drop-shadow-md">play_circle</span>
                        </div>
                    @endif

                    <div class="absolute top-2 right-2 flex gap-1 opacity-0 group-hover:opacity-100 transition-opacity">
                         <a href="{{ route('admin.media-galleries.edit', $gallery->id) }}" class="p-2 bg-white/90 text-amber-500 rounded-lg hover:bg-white shadow-sm transition-colors">
                            <span class="material-symbols-outlined text-[20px]">edit</span>
                        </a>
                        <form action="{{ route('admin.media-galleries.destroy', $gallery->id) }}" method="POST" onsubmit="return confirm('Hapus foto ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="p-2 bg-white/90 text-red-500 rounded-lg hover:bg-white shadow-sm transition-colors">
                                <span class="material-symbols-outlined text-[20px]">delete</span>
                            </button>
                        </form>
                    </div>
                     <span class="absolute top-2 left-2 px-2 py-1 bg-primary text-white text-xs font-bold uppercase rounded tracking-wider shadow-sm">
                        {{ $gallery->category }}
                    </span>
                </div>
                <div class="p-4">
                    <h3 class="font-bold text-slate-900 dark:text-white text-lg leading-tight mb-1 truncate">{{ $gallery->title }}</h3>
                    <p class="text-xs text-slate-500 dark:text-slate-400 flex items-center gap-1">
                        <span class="material-symbols-outlined text-[14px]">event</span>
                        {{ $gallery->event_date ? $gallery->event_date->translatedFormat('d F Y') : '-' }}
                    </p>
                    <p class="mt-2 text-sm text-slate-600 dark:text-slate-300 line-clamp-2">
                        {{ $gallery->description ?? 'Tidak ada deskripsi' }}
                    </p>
                </div>
            </div>
        @empty
            <div class="col-span-full py-12 text-center text-slate-500 dark:text-slate-400 bg-white dark:bg-surface-dark rounded-xl border border-border-light dark:border-border-dark border-dashed">
                <span class="material-symbols-outlined text-4xl mb-2">image_not_supported</span>
                <p>Belum ada foto di galeri.</p>
            </div>
        @endforelse
    </div>
    
    <div class="mt-4">
        {{ $galleries->links() }}
    </div>
</div>
@endsection
