@extends('layouts.landing')

@section('content')

    <main class="flex-1 overflow-x-hidden">
        <div class="max-w-[1280px] mx-auto px-4 md:px-10 lg:px-20 py-8">
            <div class="flex flex-col w-full">
                <!-- PageHeading -->
                <div class="flex flex-wrap justify-between gap-3 p-4 mb-2">
                    <div class="flex min-w-72 flex-col gap-3">
                        <h1
                            class="text-[#111418] dark:text-white text-3xl md:text-4xl font-black leading-tight tracking-[-0.033em]">
                            Galeri Foto</h1>
                        <p class="text-[#617289] dark:text-[#9ca3af] text-base font-normal leading-normal max-w-2xl">
                            Koleksi momen berharga dari berbagai kegiatan, prestasi siswa, dan fasilitas pendukung di
                            {{ $globalLandingSetting->school_name ?? 'Sekolah Cendekia' }}.
                        </p>
                    </div>
                </div>

                <!-- Filters & Search -->
                <form action="{{ route('landing.gallery') }}" method="GET"
                    class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 px-4 py-2 mb-6">
                    <!-- Search album/category -->
                    <div class="relative flex-1 max-w-xs">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <span class="material-symbols-outlined text-[#617289] text-[20px]">search</span>
                        </div>
                        <input name="search" value="{{ request('search') }}"
                            class="block w-full pl-10 pr-3 py-2 border border-[#dbe0e6] dark:border-[#374151] rounded-lg bg-white dark:bg-[#1a2632] placeholder-[#617289] text-[#111418] dark:text-white focus:outline-none focus:ring-1 focus:ring-primary focus:border-primary text-sm transition-shadow shadow-sm"
                            placeholder="Cari foto..." type="text" onchange="this.form.submit()" />
                    </div>
                    <!-- Chips Categories -->
                    <div class="flex gap-2 overflow-x-auto pb-2 lg:pb-0 scrollbar-hide">
                        @php
                            $currentCategory = request('category', 'all');
                            $categories = [
                                'all' => 'Semua',
                                'kegiatan' => 'Kegiatan',
                                'prestasi' => 'Prestasi',
                                'fasilitas' => 'Fasilitas'
                            ];
                        @endphp

                        @foreach($categories as $key => $label)
                            <a href="{{ route('landing.gallery', array_merge(request()->except('category', 'page'), ['category' => $key])) }}"
                                class="flex h-9 shrink-0 items-center justify-center gap-x-2 rounded-full px-4 transition-all active:scale-95 {{ $currentCategory == $key ? 'bg-[#111418] dark:bg-white text-white dark:text-[#111418]' : 'bg-[#f0f2f4] dark:bg-[#2a3645] hover:bg-[#e1e4e8] dark:hover:bg-[#374151] text-[#111418] dark:text-white' }}">
                                <p class="text-sm font-medium">{{ $label }}</p>
                            </a>
                        @endforeach
                    </div>
                </form>

                <!-- Gallery Grid -->
                @if($galleries->isEmpty())
                    <div class="text-center py-20">
                        <span
                            class="material-symbols-outlined text-6xl text-slate-300 dark:text-slate-600 mb-4">image_not_supported</span>
                        <h3 class="text-xl font-bold text-[#111418] dark:text-white mb-2">Tidak ada foto ditemukan</h3>
                        <p class="text-[#617289] dark:text-[#9ca3af]">Coba ubah kata kunci pencarian atau kategori.</p>
                    </div>
                @else
                    <div class="px-4 grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6 mb-12" x-data="{ isVideoModalOpen: false, activeVideoId: null }">
                        @foreach($galleries as $gallery)
                            <div
                                @if($gallery->type === 'video' && $gallery->youtube_id)
                                    @click="activeVideoId = '{{ $gallery->youtube_id }}'; isVideoModalOpen = true"
                                @endif
                                class="group relative overflow-hidden rounded-xl aspect-[4/3] cursor-pointer shadow-md hover:shadow-xl transition-all duration-300 border border-transparent dark:border-[#2a3645]">
                                <div class="absolute inset-0 bg-cover bg-center transition-transform duration-700 group-hover:scale-110"
                                    style='background-image: url("{{ filter_var($gallery->image_url, FILTER_VALIDATE_URL) ? $gallery->image_url : asset($gallery->image_url) }}");'></div>
                                
                                @if($gallery->type === 'video')
                                    <div class="absolute inset-0 flex items-center justify-center pointer-events-none z-10">
                                        <div class="bg-black/50 backdrop-blur-sm rounded-full p-3 text-white flex items-center justify-center group-hover:bg-primary transition-colors">
                                            <span class="material-symbols-outlined text-4xl">play_arrow</span>
                                        </div>
                                    </div>
                                @endif

                                <div
                                    class="absolute inset-0 bg-gradient-to-t from-[#111418]/90 via-[#111418]/40 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex flex-col justify-end p-5 z-20">
                                    <span
                                        class="inline-block w-fit px-2 py-0.5 rounded bg-primary text-white text-[10px] font-bold uppercase tracking-wider mb-2">{{ $gallery->category }}</span>
                                    <p class="text-white text-lg font-bold leading-tight line-clamp-2">{{ $gallery->title }}</p>
                                    <p class="text-gray-300 text-xs mt-1">
                                        {{ $gallery->event_date ? $gallery->event_date->translatedFormat('F Y') : '' }}</p>
                                </div>
                            </div>
                        @endforeach

                        <!-- Video Modal -->
                        <div x-show="isVideoModalOpen" x-cloak
                            class="fixed inset-0 z-[100] flex items-center justify-center p-4 sm:p-6 bg-black/80 backdrop-blur-sm"
                            @keydown.escape.window="isVideoModalOpen = false; activeVideoId = null">
                            
                            <!-- Modal Overlay -->
                            <div class="absolute inset-0" @click="isVideoModalOpen = false; activeVideoId = null"></div>
                            
                            <!-- Modal Content -->
                            <div x-show="isVideoModalOpen"
                                x-transition:enter="transition ease-out duration-300"
                                x-transition:enter-start="opacity-0 scale-90"
                                x-transition:enter-end="opacity-100 scale-100"
                                x-transition:leave="transition ease-in duration-200"
                                x-transition:leave-start="opacity-100 scale-100"
                                x-transition:leave-end="opacity-0 scale-90"
                                class="relative w-full max-w-4xl bg-black rounded-2xl overflow-hidden shadow-2xl z-10 aspect-video">
                                
                                <!-- Close Button -->
                                <button @click="isVideoModalOpen = false; activeVideoId = null"
                                    class="absolute top-4 right-4 z-20 w-10 h-10 flex items-center justify-center bg-black/50 hover:bg-primary text-white rounded-full transition-colors">
                                    <span class="material-symbols-outlined text-2xl">close</span>
                                </button>
                                
                                <!-- Iframe (Only render when activeVideoId is set) -->
                                <template x-if="activeVideoId">
                                    <iframe 
                                        :src="'https://www.youtube.com/embed/' + activeVideoId + '?autoplay=1&rel=0'" 
                                        class="w-full h-full border-0" 
                                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                                        allowfullscreen>
                                    </iframe>
                                </template>
                            </div>
                        </div>
                    </div>

                    <!-- Pagination -->
                    <div class="px-4 mb-12">
                        {{ $galleries->withQueryString()->links() }}
                    </div>
                @endif

                <!-- CTA Section -->
                <div class="px-4 mb-12">
                    <div class="bg-primary rounded-3xl p-10 text-center text-white relative overflow-hidden shadow-xl">
                        <div
                            class="absolute inset-0 bg-[linear-gradient(45deg,rgba(255,255,255,0.1)_25%,transparent_25%,transparent_50%,rgba(255,255,255,0.1)_50%,rgba(255,255,255,0.1)_75%,transparent_75%,transparent)] bg-[length:40px_40px] opacity-10">
                        </div>
                        <div class="relative z-10">
                            <h2 class="text-2xl md:text-3xl font-bold mb-4 italic">Ingin melihat lebih banyak?</h2>
                            <p class="text-white/80 text-base mb-8 max-w-xl mx-auto">Ikuti media sosial resmi kami untuk
                                mendapatkan update harian mengenai kegiatan dan keceriaan siswa {{ $globalLandingSetting->school_name ?? 'Sekolah Cendekia' }}.</p>
                            <div class="flex flex-wrap justify-center gap-4">
                                <a href="#"
                                    class="px-6 py-2.5 bg-white text-primary rounded-lg font-bold hover:bg-gray-100 transition-all flex items-center gap-2 text-sm shadow-md">
                                    <span class="material-symbols-outlined text-[20px]">photo_camera</span> Instagram
                                </a>
                                <a href="#"
                                    class="px-6 py-2.5 bg-primary-dark text-white rounded-lg font-bold border border-white/20 hover:bg-white hover:text-primary transition-all flex items-center gap-2 text-sm">
                                    <span class="material-symbols-outlined text-[20px]">smart_display</span> YouTube
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection