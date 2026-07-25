@extends('layouts.admin')

@section('content')
<div class="max-w-7xl mx-auto space-y-8">
    <div>
        <div class="flex items-center gap-2 text-sm text-slate-500 mb-2">
            <a class="hover:text-primary transition-colors" href="{{ route('admin.dashboard') }}">Home</a>
            <span class="material-symbols-outlined text-[12px]">chevron_right</span>
            <span class="text-slate-900 dark:text-white font-medium">Manajemen Berita</span>
        </div>
        <div class="flex flex-col sm:flex-row sm:justify-between sm:items-end gap-4">
            <div>
                <h1 class="text-3xl font-bold text-slate-900 dark:text-white tracking-tight">Manajemen Berita</h1>
                <p class="text-slate-500 dark:text-slate-400 mt-1">Kelola semua artikel dan berita terbaru sekolah di sini.</p>
            </div>
            <a href="{{ route('admin.news.create') }}" class="flex bg-primary hover:bg-primary-hover text-white px-4 py-2.5 rounded-lg text-sm font-semibold shadow-lg shadow-primary/20 transition-all items-center gap-2">
                <span class="material-symbols-outlined text-[20px]">add</span>
                Tambah Berita Baru
            </a>
        </div>
    </div>

    @if(session('success'))
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
        <strong class="font-bold">Berhasil!</strong>
        <span class="block sm:inline">{{ session('success') }}</span>
    </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="bg-surface-light dark:bg-surface-dark p-4 rounded-xl border border-border-light dark:border-border-dark flex items-center gap-4">
            <div class="bg-blue-100 dark:bg-blue-900/20 text-blue-600 p-3 rounded-lg">
                <span class="material-symbols-outlined">article</span>
            </div>
            <div>
                <p class="text-sm text-slate-500 dark:text-slate-400">Total Artikel</p>
                <p class="text-2xl font-bold text-slate-900 dark:text-white">{{ $news->total() }}</p>
            </div>
        </div>
        <div class="bg-surface-light dark:bg-surface-dark p-4 rounded-xl border border-border-light dark:border-border-dark flex items-center gap-4">
            <div class="bg-green-100 dark:bg-green-900/20 text-green-600 p-3 rounded-lg">
                <span class="material-symbols-outlined">check_circle</span>
            </div>
            <div>
                <p class="text-sm text-slate-500 dark:text-slate-400">Published</p>
                <p class="text-2xl font-bold text-slate-900 dark:text-white">{{ \App\Models\News::where('status', 'published')->count() }}</p>
            </div>
        </div>
        <div class="bg-surface-light dark:bg-surface-dark p-4 rounded-xl border border-border-light dark:border-border-dark flex items-center gap-4">
            <div class="bg-yellow-100 dark:bg-yellow-900/20 text-yellow-600 p-3 rounded-lg">
                <span class="material-symbols-outlined">draft</span>
            </div>
            <div>
                <p class="text-sm text-slate-500 dark:text-slate-400">Draft</p>
                <p class="text-2xl font-bold text-slate-900 dark:text-white">{{ \App\Models\News::where('status', 'draft')->count() }}</p>
            </div>
        </div>
    </div>

    <div class="bg-surface-light dark:bg-surface-dark border border-border-light dark:border-border-dark rounded-xl shadow-sm overflow-hidden">
        <div class="p-4 border-b border-border-light dark:border-border-dark flex flex-col sm:flex-row gap-4 justify-between items-center">
            <div class="flex gap-2 w-full sm:w-auto">
                {{-- Filters could go here --}}
            </div>
            <div class="flex items-center gap-2">
                <span class="text-sm text-slate-500 hidden sm:inline-block">
                    Menampilkan {{ $news->firstItem() ?? 0 }}-{{ $news->lastItem() ?? 0 }} dari {{ $news->total() }}
                </span>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 dark:bg-slate-800/50 border-b border-border-light dark:border-border-dark">
                        <th class="px-6 py-4 text-xs font-semibold text-slate-500 uppercase tracking-wider w-1/3">Judul Berita</th>
                        <th class="px-6 py-4 text-xs font-semibold text-slate-500 uppercase tracking-wider">Penulis</th>
                        <th class="px-6 py-4 text-xs font-semibold text-slate-500 uppercase tracking-wider">Kategori</th>
                        <th class="px-6 py-4 text-xs font-semibold text-slate-500 uppercase tracking-wider">Tanggal Publikasi</th>
                        <th class="px-6 py-4 text-xs font-semibold text-slate-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-4 text-xs font-semibold text-slate-500 uppercase tracking-wider text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border-light dark:divide-border-dark">
                    @forelse($news as $item)
                    <tr class="group hover:bg-slate-50 dark:hover:bg-slate-800/50 transition-colors">
                        <td class="px-6 py-4">
                            <div class="flex items-start gap-3">
                                <div class="size-12 rounded-lg bg-cover bg-center flex-shrink-0 border border-slate-200 dark:border-slate-700"
                                     style="background-image: url('{{ $item->thumbnail ? asset($item->thumbnail) : 'https://ui-avatars.com/api/?name='.urlencode($item->title) }}');">
                                </div>
                                <div>
                                    <p class="text-sm font-semibold text-slate-900 dark:text-white line-clamp-2">{{ $item->title }}</p>
                                    <p class="text-xs text-slate-500 mt-1 line-clamp-1">{!! Str::limit(strip_tags($item->content), 50) !!}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-2">
                                <div class="size-6 rounded-full bg-slate-200 dark:bg-slate-700 flex items-center justify-center text-xs font-bold text-slate-600 dark:text-slate-300">
                                    {{ substr($item->author->name, 0, 2) }}
                                </div>
                                <span class="text-sm text-slate-600 dark:text-slate-300">{{ $item->author->name }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <span class="inline-flex items-center px-2 py-1 rounded-md text-xs font-medium bg-blue-50 text-blue-700 dark:bg-blue-900/30 dark:text-blue-400">
                                {{ ucfirst($item->category) }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <span class="text-sm text-slate-600 dark:text-slate-300">{{ $item->published_at ? $item->published_at->format('d M Y') : '-' }}</span>
                            <p class="text-xs text-slate-400">{{ $item->published_at ? $item->published_at->format('H:i A') : '' }}</p>
                        </td>
                        <td class="px-6 py-4">
                            @if($item->status == 'published')
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400 gap-1">
                                    <span class="size-1.5 rounded-full bg-green-500"></span>
                                    Published
                                </span>
                            @elseif($item->status == 'draft')
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-400 gap-1">
                                    <span class="size-1.5 rounded-full bg-yellow-500"></span>
                                    Draft
                                </span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-slate-100 text-slate-800 dark:bg-slate-900/30 dark:text-slate-400 gap-1">
                                    <span class="size-1.5 rounded-full bg-slate-500"></span>
                                    Archived
                                </span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex items-center justify-end gap-2">
                                <a href="{{ route('admin.news.edit', $item->id) }}" class="text-slate-400 hover:text-primary transition-colors p-2 hover:bg-primary/10 rounded-lg" title="Edit">
                                    <span class="material-symbols-outlined text-[20px]">edit</span>
                                </a>
                                <form action="{{ route('admin.news.destroy', $item->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Apakah Anda yakin ingin menghapus berita ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-slate-400 hover:text-red-600 transition-colors p-2 hover:bg-red-50 dark:hover:bg-red-900/20 rounded-lg" title="Delete">
                                        <span class="material-symbols-outlined text-[20px]">delete</span>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-6 py-4 text-center text-slate-500">Belum ada berita.</td> {{-- Updated colspan to 7 --}}
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-6 py-4 border-t border-border-light dark:border-border-dark">
            {{ $news->links() }}
        </div>
    </div>
</div>
@endsection
