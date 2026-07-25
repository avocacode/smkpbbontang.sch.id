@extends('layouts.admin')

@section('content')
<div class="max-w-[1400px] mx-auto space-y-6 md:space-y-8">
    <!-- Breadcrumbs & Header -->
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
        <div class="space-y-2">
            <div class="flex items-center gap-2 text-sm text-slate-500">
                <a class="hover:text-primary transition-colors" href="{{ route('admin.dashboard') }}">Home</a>
                <span class="material-symbols-outlined text-[12px]">chevron_right</span>
                <span class="text-slate-900 dark:text-white font-medium">Dashboard</span>
            </div>
            <h1 class="text-2xl md:text-3xl font-bold text-slate-900 dark:text-white tracking-tight">Ringkasan Website</h1>
            <p class="text-slate-500 dark:text-slate-400 text-sm md:text-base">Pantau perkembangan konten website sekolah hari ini.</p>
        </div>
        <div class="flex md:hidden lg:flex">
             <a href="{{ route('landing.index') }}" target="_blank" class="inline-flex items-center gap-2 text-primary bg-primary/10 px-4 py-2 rounded-lg font-bold text-sm hover:bg-primary/20 transition-colors">
                <span class="material-symbols-outlined text-[20px]">public</span>
                Lihat Website
            </a>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 md:gap-6">
        <!-- Stat Card 1 -->
        <div class="bg-surface-light dark:bg-surface-dark p-5 md:p-6 rounded-xl border border-border-light dark:border-border-dark shadow-sm hover:shadow-md transition-shadow">
            <div class="flex justify-between items-start mb-4">
                <div class="bg-blue-50 dark:bg-blue-900/20 p-2.5 rounded-lg text-primary">
                    <span class="material-symbols-outlined text-[24px]">newspaper</span>
                </div>
            </div>
            <p class="text-slate-500 dark:text-slate-400 text-xs md:text-sm font-medium uppercase tracking-wider">Total Berita</p>
            <p class="text-2xl md:text-3xl font-bold text-slate-900 dark:text-white mt-1">{{ $totalNews }}</p>
        </div>
        <!-- Stat Card 2 -->
        <div class="bg-surface-light dark:bg-surface-dark p-5 md:p-6 rounded-xl border border-border-light dark:border-border-dark shadow-sm hover:shadow-md transition-shadow">
            <div class="flex justify-between items-start mb-4">
                <div class="bg-orange-50 dark:bg-orange-900/20 p-2.5 rounded-lg text-orange-600">
                    <span class="material-symbols-outlined text-[24px]">campaign</span>
                </div>
                <span class="bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-400 text-[10px] font-black px-2 py-0.5 rounded-full uppercase">Aktif</span>
            </div>
            <p class="text-slate-500 dark:text-slate-400 text-xs md:text-sm font-medium uppercase tracking-wider">Pengumuman Aktif</p>
            <p class="text-2xl md:text-3xl font-bold text-slate-900 dark:text-white mt-1">{{ $totalAnnouncements }}</p>
        </div>
        <!-- Stat Card 3 -->
        <div class="bg-surface-light dark:bg-surface-dark p-5 md:p-6 rounded-xl border border-border-light dark:border-border-dark shadow-sm hover:shadow-md transition-shadow">
            <div class="flex justify-between items-start mb-4">
                <div class="bg-purple-50 dark:bg-purple-900/20 p-2.5 rounded-lg text-purple-600">
                    <span class="material-symbols-outlined text-[24px]">photo_library</span>
                </div>
            </div>
            <p class="text-slate-500 dark:text-slate-400 text-xs md:text-sm font-medium uppercase tracking-wider">Foto Galeri</p>
            <p class="text-2xl md:text-3xl font-bold text-slate-900 dark:text-white mt-1">{{ $totalGallery }}</p>
        </div>
        <!-- Stat Card 4 -->
        <div class="bg-surface-light dark:bg-surface-dark p-5 md:p-6 rounded-xl border border-border-light dark:border-border-dark shadow-sm hover:shadow-md transition-shadow">
            <div class="flex justify-between items-start mb-4">
                <div class="bg-teal-50 dark:bg-teal-900/20 p-2.5 rounded-lg text-teal-600">
                    <span class="material-symbols-outlined text-[24px]">visibility</span>
                </div>
            </div>
            <p class="text-slate-500 dark:text-slate-400 text-xs md:text-sm font-medium uppercase tracking-wider">Pengunjung Hari Ini</p>
            <p class="text-2xl md:text-3xl font-bold text-slate-900 dark:text-white mt-1">{{ number_format($visits) }}</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 md:gap-8">
        <!-- Recent Content Table (Left/Main) -->
        <div class="lg:col-span-2 space-y-4">
            <div class="bg-surface-light dark:bg-surface-dark border border-border-light dark:border-border-dark rounded-xl shadow-sm overflow-hidden">
                <div class="p-5 md:p-6 border-b border-border-light dark:border-border-dark flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div>
                        <h2 class="text-lg font-bold text-slate-900 dark:text-white">Konten Terbaru</h2>
                        <p class="text-sm text-slate-500 dark:text-slate-400">Daftar publikasi terbaru Anda.</p>
                    </div>
                    <a href="{{ route('admin.news.index') }}" class="text-sm font-bold text-primary hover:bg-primary/5 px-3 py-1.5 rounded-lg transition-colors inline-flex items-center gap-1 group">
                        Lihat Semua <span class="material-symbols-outlined text-[18px] group-hover:translate-x-1 transition-transform">east</span>
                    </a>
                </div>
                <div class="overflow-x-auto scrollbar-hide">
                    <table class="w-full text-left border-collapse min-w-[600px]">
                        <thead>
                            <tr class="bg-slate-50/50 dark:bg-slate-800/30 border-b border-border-light dark:border-border-dark">
                                <th class="px-6 py-4 text-[10px] font-bold text-slate-500 uppercase tracking-widest">Konten</th>
                                <th class="px-6 py-4 text-[10px] font-bold text-slate-500 uppercase tracking-widest">Kategori</th>
                                <th class="px-6 py-4 text-[10px] font-bold text-slate-500 uppercase tracking-widest text-right">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-border-light dark:divide-border-dark">
                            @forelse($recentContent as $item)
                            <tr class="group hover:bg-slate-50/50 dark:hover:bg-slate-800/50 transition-colors">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-4">
                                        <div class="size-11 rounded-lg bg-slate-100 dark:bg-slate-800 flex-shrink-0 overflow-hidden border border-border-light dark:border-border-dark">
                                            @if($item->thumbnail)
                                                <img src="{{ filter_var($item->thumbnail, FILTER_VALIDATE_URL) ? $item->thumbnail : asset($item->thumbnail) }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                                            @else
                                                <div class="w-full h-full flex items-center justify-center text-slate-400">
                                                    <span class="material-symbols-outlined">image</span>
                                                </div>
                                            @endif
                                        </div>
                                        <div class="min-w-0">
                                            <p class="text-sm font-bold text-slate-900 dark:text-white truncate max-w-[200px] md:max-w-xs group-hover:text-primary transition-colors">{{ $item->title }}</p>
                                            <p class="text-xs text-slate-500 mt-0.5">{{ $item->created_at->format('d M, Y') }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="text-xs font-medium text-slate-600 dark:text-slate-400 bg-slate-100 dark:bg-slate-800 px-2 py-1 rounded-md capitalize">{{ $item->category }}</span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="flex flex-col items-end gap-1">
                                        @if($item->status == 'published')
                                            <span class="text-[10px] font-black uppercase text-green-600 dark:text-green-400">Published</span>
                                        @else
                                            <span class="text-[10px] font-black uppercase text-amber-500">Draft</span>
                                        @endif
                                        <a href="{{ route('admin.news.edit', $item->id) }}" class="text-[12px] font-bold text-primary opacity-0 group-hover:opacity-100 transition-all hover:underline">Edit</a>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="3" class="px-6 py-12 text-center text-slate-500 italic">Belum ada konten terbaru.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Quick Actions (Right/Sidebar) -->
        <div class="space-y-6">
            <h2 class="text-sm font-bold text-slate-500 uppercase tracking-widest px-1">Aksi Cepat</h2>
            <div class="grid grid-cols-1 gap-4">
                <a href="{{ route('admin.news.create') }}" class="group flex items-center gap-4 p-4 md:p-5 bg-white dark:bg-surface-dark border border-border-light dark:border-border-dark rounded-xl hover:border-primary/50 hover:shadow-lg transition-all active:scale-[0.98]">
                    <div class="size-12 rounded-xl bg-blue-50 dark:bg-blue-900/20 text-blue-600 flex items-center justify-center group-hover:bg-primary group-hover:text-white transition-colors">
                        <span class="material-symbols-outlined text-[28px]">add_task</span>
                    </div>
                    <div class="flex-1">
                        <h3 class="text-sm font-bold text-slate-900 dark:text-white">Tambah Berita</h3>
                        <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5 whitespace-nowrap">Tulis artikel terbaru hari ini</p>
                    </div>
                    <span class="material-symbols-outlined text-slate-300 group-hover:text-primary transition-colors">chevron_right</span>
                </a>
                
                <a href="{{ route('admin.news.create') }}" class="group flex items-center gap-4 p-4 md:p-5 bg-white dark:bg-surface-dark border border-border-light dark:border-border-dark rounded-xl hover:border-primary/50 hover:shadow-lg transition-all active:scale-[0.98]">
                    <div class="size-12 rounded-xl bg-orange-50 dark:bg-orange-900/20 text-orange-600 flex items-center justify-center group-hover:bg-orange-500 group-hover:text-white transition-colors">
                        <span class="material-symbols-outlined text-[28px]">campaign</span>
                    </div>
                    <div class="flex-1">
                        <h3 class="text-sm font-bold text-slate-900 dark:text-white">Buat Pengumuman</h3>
                        <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5 whitespace-nowrap">Informasikan agenda penting</p>
                    </div>
                    <span class="material-symbols-outlined text-slate-300 group-hover:text-orange-500 transition-colors">chevron_right</span>
                </a>

                <a href="{{ route('admin.media-galleries.index') }}" class="group flex items-center gap-4 p-4 md:p-5 bg-white dark:bg-surface-dark border border-border-light dark:border-border-dark rounded-xl hover:border-primary/50 hover:shadow-lg transition-all active:scale-[0.98]">
                    <div class="size-12 rounded-xl bg-purple-50 dark:bg-purple-900/20 text-purple-600 flex items-center justify-center group-hover:bg-purple-600 group-hover:text-white transition-colors">
                        <span class="material-symbols-outlined text-[28px]">add_a_photo</span>
                    </div>
                    <div class="flex-1">
                        <h3 class="text-sm font-bold text-slate-900 dark:text-white">Upload Galeri</h3>
                        <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5 whitespace-nowrap">Dokumentasikan kegiatan</p>
                    </div>
                    <span class="material-symbols-outlined text-slate-300 group-hover:text-purple-600 transition-colors">chevron_right</span>
                </a>
            </div>

            <!-- Helpful Tip Card -->
            <div class="bg-gradient-to-br from-primary to-blue-700 rounded-2xl p-6 text-white shadow-xl relative overflow-hidden hidden lg:block">
                <div class="absolute -right-4 -bottom-4 opacity-10">
                    <span class="material-symbols-outlined text-[100px]">lightbulb</span>
                </div>
                <h3 class="font-bold mb-2">Tips Hari Ini</h3>
                <p class="text-blue-100 text-xs leading-relaxed">Gunakan gambar dengan resolusi minimal 1200x800px untuk hasil berita terbaik di halaman landing.</p>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="mt-8 md:mt-12 text-center text-[11px] font-bold text-slate-400 dark:text-slate-600 pb-6 uppercase tracking-[0.2em]">
        <p>© {{ date('Y') }} Admin Sekolah • Managed with Style</p>
    </footer>
</div>

@endsection
