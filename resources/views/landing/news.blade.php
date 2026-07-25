@extends('layouts.landing')

@section('content')

<main class="flex-1 overflow-x-hidden">
    <div class="max-w-[1280px] mx-auto px-4 md:px-10 lg:px-20 py-8">
        <div class="flex flex-col w-full">
            <!-- PageHeading -->
            <div class="flex flex-wrap justify-between gap-3 p-4 mb-2">
                <div class="flex min-w-72 flex-col gap-3">
                    <h1 class="text-[#111418] dark:text-white text-3xl md:text-4xl font-black leading-tight tracking-[-0.033em]">Pengumuman & Berita</h1>
                    <p class="text-[#617289] dark:text-[#9ca3af] text-base font-normal leading-normal max-w-2xl">
                        Dapatkan informasi terkini seputar kegiatan akademik, prestasi siswa, dan agenda penting sekolah lainnya.
                    </p>
                </div>
            </div>

            <div class="p-4">
                <!-- Featured Card (Hero) -->
                @if($news->currentPage() == 1 && $news->count() > 0)
                @php $featured = $news->first(); @endphp
                <div class="mb-10">
                    <div class="relative overflow-hidden rounded-2xl bg-white dark:bg-surface-dark shadow-xl border border-gray-100 dark:border-gray-800 group">
                        <div class="flex flex-col lg:flex-row min-h-[400px]">
                            <div class="w-full lg:w-3/5 h-[250px] lg:h-auto overflow-hidden relative">
                                <div class="w-full h-full bg-cover bg-center transition-transform duration-700 group-hover:scale-105" 
                                     style='background-image: url("{{ $featured->thumbnail ? asset($featured->thumbnail) : 'https://images.unsplash.com/photo-1546410531-bb4caa6b424d?q=80&w=2071&auto=format&fit=crop' }}");'>
                                </div>
                                <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent lg:hidden"></div>
                                @if($featured->category == 'pengumuman')
                                    <div class="absolute top-6 left-6 bg-red-600 text-white text-xs font-bold px-4 py-1.5 rounded-full uppercase tracking-wider shadow-lg flex items-center gap-2">
                                        <span class="material-symbols-outlined text-[18px]">campaign</span>
                                        Penting
                                    </div>
                                @endif
                            </div>
                            <div class="flex-1 p-8 lg:p-12 flex flex-col justify-center">
                                <div class="flex items-center gap-3 mb-4">
                                    <span class="bg-primary/10 text-primary dark:bg-primary/20 text-xs font-bold px-3 py-1 rounded-lg uppercase tracking-wider border border-primary/20">{{ $featured->category }}</span>
                                    <span class="text-[#617289] dark:text-gray-400 text-sm flex items-center gap-1">
                                        <span class="material-symbols-outlined text-[18px]">calendar_today</span>
                                        {{ $featured->published_at->format('d M Y') }}
                                    </span>
                                </div>
                                <h3 class="text-[#111418] dark:text-white text-2xl md:text-4xl font-bold leading-[1.2] mb-4 group-hover:text-primary transition-colors">
                                    {{ $featured->title }}
                                </h3>
                                <p class="text-[#617289] dark:text-gray-400 text-base md:text-lg mb-8 line-clamp-3 leading-relaxed">
                                    {{ Str::limit(strip_tags($featured->content), 220) }}
                                </p>
                                <div class="flex">
                                    <a href="{{ route('landing.news.show', $featured->slug) }}" class="inline-flex items-center justify-center bg-primary hover:bg-primary-dark text-white px-8 py-4 rounded-xl text-base font-bold transition-all hover:shadow-lg active:scale-95 gap-2">
                                        Baca Artikel Lengkap
                                        <span class="material-symbols-outlined">arrow_forward</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Filters & Search Section -->
            <div class="bg-surface-light dark:bg-surface-dark/50 rounded-2xl p-6 mb-10 border border-gray-100 dark:border-gray-800">
                <form action="{{ route('landing.news') }}" method="GET" class="flex flex-col gap-6">
                    <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
                        <!-- Search Input -->
                        <div class="relative flex-1 group">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-gray-400 group-focus-within:text-primary transition-colors">
                                <span class="material-symbols-outlined">search</span>
                            </div>
                            <input name="search" value="{{ request('search') }}" 
                                   class="block w-full pl-12 pr-4 py-3.5 border border-gray-200 dark:border-gray-700 rounded-xl leading-5 bg-white dark:bg-background-dark/50 placeholder-gray-400 text-[#111418] dark:text-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all shadow-sm" 
                                   placeholder="Cari berita atau pengumuman..." type="text"/>
                        </div>
                        
                        <!-- Actions / Pagination Info could go here -->
                        @if(request('search') || request('category'))
                            <a href="{{ route('landing.news') }}" class="text-[#617289] hover:text-red-500 text-sm font-medium flex items-center gap-1 transition-colors">
                                <span class="material-symbols-outlined text-[18px]">close</span>
                                Reset Filter
                            </a>
                        @endif
                    </div>

                    <!-- Categories Chips -->
                    <div class="flex flex-col gap-3">
                        <span class="text-xs font-bold text-[#617289] dark:text-gray-400 uppercase tracking-widest pl-1">Kategori</span>
                        <div class="flex flex-wrap gap-2 md:gap-3">
                            <a href="{{ route('landing.news', ['category' => 'all'] + request()->except('category', 'page')) }}" 
                               class="h-11 px-6 rounded-xl flex items-center justify-center text-sm font-bold transition-all border {{ request('category', 'all') == 'all' ? 'bg-primary border-primary text-white shadow-lg shadow-primary/25' : 'bg-white dark:bg-background-dark border-gray-200 dark:border-gray-700 text-gray-600 dark:text-gray-300 hover:border-primary hover:text-primary' }}">
                                Semua
                            </a>
                            @foreach(['pengumuman', 'akademik', 'kegiatan', 'prestasi'] as $cat)
                                <a href="{{ route('landing.news', ['category' => $cat] + request()->except('category', 'page')) }}" 
                                   class="h-11 px-6 rounded-xl flex items-center justify-center text-sm font-bold transition-all border {{ request('category') == $cat ? 'bg-primary border-primary text-white shadow-lg shadow-primary/25' : 'bg-white dark:bg-background-dark border-gray-200 dark:border-gray-700 text-gray-600 dark:text-gray-300 hover:border-primary hover:text-primary' }}">
                                    {{ ucfirst($cat) }}
                                </a>
                            @endforeach
                        </div>
                    </div>
                </form>
            </div>

            <!-- News Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 mb-16">
                @forelse($news as $item)
                    <article class="flex flex-col bg-white dark:bg-surface-dark rounded-2xl shadow-sm border border-gray-100 dark:border-gray-800 overflow-hidden hover:shadow-xl transition-all duration-300 group cursor-pointer" onclick="window.location.href='{{ route('landing.news.show', $item->slug) }}'">
                        <div class="aspect-[16/10] overflow-hidden relative">
                            <div class="w-full h-full bg-cover bg-center transition-transform duration-700 group-hover:scale-110" 
                                 style='background-image: url("{{ $item->thumbnail ? asset($item->thumbnail) : 'https://images.unsplash.com/photo-1546410531-bb4caa6b424d?q=80&w=2071&auto=format&fit=crop' }}");'>
                            </div>
                            <div class="absolute top-4 left-4">
                                <span class="bg-white/90 dark:bg-background-dark/90 backdrop-blur-sm text-primary text-[10px] font-bold px-2.5 py-1 rounded-lg uppercase tracking-widest border border-primary/20 shadow-sm">{{ $item->category }}</span>
                            </div>
                        </div>
                        <div class="p-6 flex flex-col flex-1">
                            <div class="flex items-center gap-2 mb-3 text-xs text-[#617289] dark:text-gray-400">
                                <span class="material-symbols-outlined text-[16px]">calendar_month</span>
                                {{ $item->published_at->format('d M Y') }}
                            </div>
                            <h4 class="text-[#111418] dark:text-white text-xl font-bold leading-snug mb-3 group-hover:text-primary transition-colors line-clamp-2">{{ $item->title }}</h4>
                            <p class="text-[#617289] dark:text-gray-400 text-sm mb-6 line-clamp-3 flex-1 leading-relaxed">
                                {{ Str::limit(strip_tags($item->content), 120) }}
                            </p>
                            <div class="flex items-center justify-between pt-4 border-t border-gray-50 dark:border-gray-800">
                                <span class="text-primary text-sm font-bold flex items-center gap-1 group-hover:gap-2 transition-all">
                                    Baca Selengkapnya
                                    <span class="material-symbols-outlined text-[18px]">east</span>
                                </span>
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="col-span-full py-20 text-center">
                        <div class="inline-flex size-20 items-center justify-center rounded-full bg-gray-100 dark:bg-gray-800 text-gray-400 mb-6">
                            <span class="material-symbols-outlined text-4xl">search_off</span>
                        </div>
                        <h3 class="text-2xl font-bold text-[#111418] dark:text-white mb-2">Tidak Ada Hasil</h3>
                        <p class="text-[#617289] dark:text-gray-400 max-w-md mx-auto">Kami tidak dapat menemukan berita yang Anda cari. Silakan coba kata kunci lain atau pilih kategori yang berbeda.</p>
                        <a href="{{ route('landing.news') }}" class="inline-flex mt-8 text-primary font-bold hover:underline">Lihat Semua Berita</a>
                    </div>
                @endforelse
            </div>

            <!-- Pagination -->
            <div class="mb-20">
                {{ $news->appends(request()->query())->links() }}
            </div>
            </div>
        </div>
    </div>
</main>

@endsection
