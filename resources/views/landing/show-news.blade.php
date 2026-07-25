@extends('layouts.landing')

@section('content')
    <main class="flex-1 overflow-x-hidden">
    <div class="max-w-[1280px] mx-auto px-4 md:px-10 lg:px-20 py-8">
        <div class="flex flex-col w-full">
                <!-- Article Header -->
            <div class="mb-8">
                <nav class="flex flex-wrap text-sm text-gray-500 mb-6 gap-x-2 gap-y-1" aria-label="Breadcrumb">
                    <a href="{{ route('landing.index') }}" class="hover:text-primary transition-colors whitespace-nowrap">Beranda</a>
                    <span class="text-gray-400">/</span>
                    <a href="{{ route('landing.news') }}" class="hover:text-primary transition-colors whitespace-nowrap">Berita</a>
                    <span class="text-gray-400">/</span>
                    <span class="text-gray-900 dark:text-gray-300 font-medium line-clamp-1">{{ $news->title }}</span>
                </nav>

                    <h1 class="text-[#111418] dark:text-white text-2xl md:text-4xl lg:text-5xl font-black leading-tight tracking-[-0.033em] mb-6 break-words">
                    {{ $news->title }}
                </h1>

                <div class="flex flex-wrap items-center gap-x-6 gap-y-3 text-[#617289] dark:text-[#9ca3af] text-sm">
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-primary text-[20px]">calendar_today</span>
                        {{ $news->published_at->format('d F Y') }}
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-primary text-[20px]">person</span>
                        {{ $news->author->name ?? 'Admin Sekolah' }}
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="bg-primary/10 text-primary text-[11px] font-bold px-3 py-1 rounded-full uppercase tracking-wider">
                            {{ $news->category }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Main Content Container -->
            <div class="flex flex-col lg:flex-row gap-10">
                    <!-- Content Column -->
                    <div class="flex-1 min-w-0">
                        @if($news->thumbnail)
                            <div class="w-full aspect-video md:aspect-[21/9] rounded-2xl overflow-hidden mb-8 shadow-xl">
                                <img src="{{ asset($news->thumbnail) }}" alt="{{ $news->title }}"
                                    class="w-full h-full object-cover">
                            </div>
                        @endif

                        <!-- Article Body -->
                        <div
                            class="prose prose-lg dark:prose-invert max-w-none text-[#111418] dark:text-gray-200 leading-relaxed space-y-4 prose-img:w-full prose-img:rounded-xl prose-a:text-primary">
                            {!! $news->content !!}
                        </div>

                        <!-- Share Section -->
                        <div
                            class="mt-12 pt-8 border-t border-gray-200 dark:border-gray-800 flex flex-wrap items-center justify-between gap-4">
                            <div class="text-[#111418] dark:text-white font-bold text-lg">Bagikan Berita Ini:</div>
                            <div class="flex gap-2">
                                <a href="#"
                                    class="size-10 rounded-full bg-[#f0f2f4] dark:bg-[#2a3645] flex items-center justify-center hover:bg-primary hover:text-white transition-all">
                                    <i class="fa-brands fa-facebook-f"></i>
                                </a>
                                <a href="#"
                                    class="size-10 rounded-full bg-[#f0f2f4] dark:bg-[#2a3645] flex items-center justify-center hover:bg-primary hover:text-white transition-all">
                                    <i class="fa-brands fa-twitter"></i>
                                </a>
                                <a href="#"
                                    class="size-10 rounded-full bg-[#f0f2f4] dark:bg-[#2a3645] flex items-center justify-center hover:bg-primary hover:text-white transition-all">
                                    <i class="fa-brands fa-whatsapp"></i>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Sidebar (Related News) -->
                    <aside class="lg:w-1/3 flex flex-col gap-8">
                        <div
                            class="bg-[#f8fafc] dark:bg-[#1e293b] p-6 rounded-2xl border border-gray-100 dark:border-gray-800">
                            <h2 class="text-[#111418] dark:text-white text-xl font-bold mb-6 flex items-center gap-2">
                                <span class="material-symbols-outlined text-primary">news</span>
                                Berita Populer
                            </h2>
                            <div class="flex flex-col gap-6">
                                @foreach($relatedNews as $related)
                                    <a href="{{ route('landing.news.show', $related->slug) }}"
                                        class="flex gap-4 group cursor-pointer">
                                        <div class="size-20 shrink-0 rounded-lg overflow-hidden bg-gray-200">
                                            <img src="{{ $related->thumbnail ? asset($related->thumbnail) : 'https://images.unsplash.com/photo-1546410531-bb4caa6b424d?q=80&w=2071&auto=format&fit=crop' }}"
                                                alt="{{ $related->title }}"
                                                class="w-full h-full object-cover transition-transform group-hover:scale-110">
                                        </div>
                                        <div class="flex flex-col gap-1">
                                            <h3
                                                class="text-[#111418] dark:text-white text-sm font-bold leading-snug group-hover:text-primary transition-colors line-clamp-2">
                                                {{ $related->title }}
                                            </h3>
                                            <span
                                                class="text-xs text-gray-500">{{ $related->published_at->format('d M Y') }}</span>
                                        </div>
                                    </a>
                                @endforeach
                            </div>
                            <a href="{{ route('landing.news') }}"
                                class="mt-8 w-full block text-center py-3 rounded-lg border border-primary text-primary font-bold text-sm hover:bg-primary hover:text-white transition-all">
                                Lihat Semua Berita
                            </a>
                        </div>

                        <!-- Newsletter or Quick Links could go here -->
                    </aside>
                </div>
        </div>
    </div>
</main>
@endsection