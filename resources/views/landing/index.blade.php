@extends('layouts.landing')

@section('content')
    <!-- Hero Section -->
    <!-- Hero Section -->
    <div class="px-6 py-8 md:px-20 md:py-16">
        <div class="max-w-[1280px] mx-auto">
            <div class="@container">
                <div class="flex flex-col gap-6 lg:gap-12 lg:flex-row items-center">
                    <div class="flex flex-col gap-6 lg:w-1/2 lg:pr-8">
                        <div class="flex flex-col gap-4 text-left">
                            <div
                                class="inline-flex w-fit items-center gap-2 rounded-full bg-primary/10 px-3 py-1 text-xs font-medium text-primary dark:bg-primary/20 dark:text-blue-300">
                                <span class="material-symbols-outlined text-[16px]">verified</span>
                                {{ $setting?->accreditation_text ?? 'Terakreditasi A Unggul' }}
                            </div>
                            <h1
                                class="text-[#111418] dark:text-white text-4xl font-black leading-[1.15] tracking-[-0.033em] md:text-5xl lg:text-6xl">
                                {{ $setting?->hero_title ?? 'Sekolah Unggul, Berprestasi, dan Berkarakter' }}
                            </h1>
                            <h2 class="text-[#617289] dark:text-gray-400 text-base font-normal leading-relaxed md:text-lg">
                                {{ $setting?->hero_description ?? 'Mewujudkan generasi masa depan yang cerdas dan berakhlak mulia melalui pendidikan holistik yang berpusat pada siswa, didukung teknologi modern dan tenaga pengajar profesional.' }}
                            </h2>
                        </div>
                        <div class="flex flex-wrap gap-3">
                            <button
                                class="flex min-w-[84px] cursor-pointer items-center justify-center overflow-hidden rounded-lg h-12 px-6 bg-primary hover:bg-primary-dark transition-colors text-white text-base font-bold leading-normal tracking-[0.015em]">
                                <span class="truncate">Daftar PPDB</span>
                            </button>
                            <a href="{{ route('landing.news') }}"
                                class="flex min-w-[84px] cursor-pointer items-center justify-center overflow-hidden rounded-lg h-12 px-6 bg-surface-light dark:bg-surface-dark hover:bg-[#e8eaed] dark:hover:bg-gray-700 transition-colors text-[#111418] dark:text-white text-base font-bold leading-normal tracking-[0.015em] border border-transparent dark:border-gray-700">
                                <span class="truncate">Lihat Pengumuman</span>
                            </a>
                        </div>
                        <!-- Quick Stats -->
                        <div class="flex gap-8 pt-4 border-t border-gray-100 dark:border-gray-800 mt-2">
                            @if($setting?->stats_1_value && $setting?->stats_1_label)
                                <div>
                                    <p class="text-2xl font-bold text-primary">{{ $setting->stats_1_value }}</p>
                                    <p class="text-sm text-gray-500 dark:text-gray-400">{{ $setting->stats_1_label }}</p>
                                </div>
                            @endif
                            @if($setting?->stats_2_value && $setting?->stats_2_label)
                                <div>
                                    <p class="text-2xl font-bold text-primary">{{ $setting->stats_2_value }}</p>
                                    <p class="text-sm text-gray-500 dark:text-gray-400">{{ $setting->stats_2_label }}</p>
                                </div>
                            @endif
                            @if($setting?->stats_3_value && $setting?->stats_3_label)
                                <div>
                                    <p class="text-2xl font-bold text-primary">{{ $setting->stats_3_value }}</p>
                                    <p class="text-sm text-gray-500 dark:text-gray-400">{{ $setting->stats_3_label }}</p>
                                </div>
                            @endif
                            @if($setting?->stats_4_value && $setting?->stats_4_label)
                                <div>
                                    <p class="text-2xl font-bold text-primary">{{ $setting->stats_4_value }}</p>
                                    <p class="text-sm text-gray-500 dark:text-gray-400">{{ $setting->stats_4_label }}</p>
                                </div>
                            @endif
                        </div>
                    </div>
                    <div class="w-full lg:w-1/2">
                        <div class="relative w-full aspect-[4/3] rounded-2xl overflow-hidden shadow-xl group"
                            id="hero-carousel">
                            @if(isset($carousels) && $carousels->count() > 0)
                                @foreach($carousels as $index => $carousel)
                                    <div class="absolute inset-0 transition-opacity duration-700 ease-in-out carousel-item {{ $index === 0 ? 'opacity-100 z-10' : 'opacity-0 z-0' }}"
                                        data-index="{{ $index }}">
                                        <div class="w-full h-full bg-center bg-no-repeat bg-cover transform transition-transform duration-700 hover:scale-105"
                                            style='background-image: url("{{ asset($carousel->image_url) }}");'></div>
                                        <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
                                        @if($carousel->title || $carousel->description)
                                            <div class="absolute bottom-0 left-0 p-8 text-white max-w-[80%]">
                                                @if($carousel->title)
                                                    <h3 class="text-2xl font-bold mb-2 drop-shadow-md">{{ $carousel->title }}</h3>
                                                @endif
                                                @if($carousel->description)
                                                    <p class="text-base opacity-95 drop-shadow-sm">{{ $carousel->description }}</p>
                                                @endif
                                            </div>
                                        @endif
                                    </div>
                                @endforeach

                                @if($carousels->count() > 1)
                                    <button
                                        class="absolute top-1/2 left-4 -translate-y-1/2 bg-black/30 hover:bg-black/50 text-white p-3 rounded-full z-20 backdrop-blur-sm transition-all opacity-0 group-hover:opacity-100"
                                        onclick="prevSlide()">
                                        <span class="material-symbols-outlined">chevron_left</span>
                                    </button>
                                    <button
                                        class="absolute top-1/2 right-4 -translate-y-1/2 bg-black/30 hover:bg-black/50 text-white p-3 rounded-full z-20 backdrop-blur-sm transition-all opacity-0 group-hover:opacity-100"
                                        onclick="nextSlide()">
                                        <span class="material-symbols-outlined">chevron_right</span>
                                    </button>

                                    <div class="absolute bottom-4 right-4 z-20 flex gap-2">
                                        @foreach($carousels as $index => $carousel)
                                            <button
                                                class="w-2.5 h-2.5 rounded-full transition-all carousel-dot {{ $index === 0 ? 'bg-white w-6' : 'bg-white/50' }}"
                                                onclick="goToSlide({{ $index }})"></button>
                                        @endforeach
                                    </div>
                                @endif

                                <script>
                                    let currentSlide = 0;
                                    const slides = document.querySelectorAll('.carousel-item');
                                    const dots = document.querySelectorAll('.carousel-dot');
                                    const totalSlides = slides.length;
                                    let autoSlideInterval;

                                    function showSlide(index) {
                                        if (index >= totalSlides) currentSlide = 0;
                                        else if (index < 0) currentSlide = totalSlides - 1;
                                        else currentSlide = index;

                                        slides.forEach((slide, i) => {
                                            if (i === currentSlide) {
                                                slide.classList.remove('opacity-0', 'z-0');
                                                slide.classList.add('opacity-100', 'z-10');
                                            } else {
                                                slide.classList.remove('opacity-100', 'z-10');
                                                slide.classList.add('opacity-0', 'z-0');
                                            }
                                        });

                                        dots.forEach((dot, i) => {
                                            if (i === currentSlide) {
                                                dot.classList.remove('bg-white/50');
                                                dot.classList.add('bg-white', 'w-6');
                                            } else {
                                                dot.classList.remove('bg-white', 'w-6');
                                                dot.classList.add('bg-white/50');
                                            }
                                        });
                                    }

                                    function nextSlide() {
                                        showSlide(currentSlide + 1);
                                        resetTimer();
                                    }

                                    function prevSlide() {
                                        showSlide(currentSlide - 1);
                                        resetTimer();
                                    }

                                    function goToSlide(index) {
                                        showSlide(index);
                                        resetTimer();
                                    }

                                    function resetTimer() {
                                        clearInterval(autoSlideInterval);
                                        autoSlideInterval = setInterval(nextSlide, 5000);
                                    }

                                    if (totalSlides > 1) {
                                        autoSlideInterval = setInterval(nextSlide, 5000);
                                    }
                                </script>
                            @else
                                @php
                                    $heroImage = $setting?->hero_image_url ?? 'https://lh3.googleusercontent.com/aida-public/AB6AXuA2_-W2CQVpzwuLCFzoxcpHwhqK_y-HqhbjcM_nXf2HCFBg8uaAqgOISE93coU7RIaJpH8R1EoZE9T96IKfOzCNoBLueR2nw8sd__MymCCVgB5Fq1slo1jsUrDZly56itRJA2AAk7T7RgMr0jO_l7HHE2pwpMh8O5kCf6bzOUEZ6urT6F5gjG4cVgtXZ4xO6GP5-0zWTjiHFEj1bT9AVeElSEqeJjSfsyc-cpsz4GIjlvTqt3AB77xYZ4L3NBHKzx0FyHqhnEKRQCNW';
                                    $heroImageUrl = filter_var($heroImage, FILTER_VALIDATE_URL) ? $heroImage : asset($heroImage);
                                @endphp
                                <div class="w-full h-full bg-center bg-no-repeat bg-cover transform hover:scale-105 transition-transform duration-700"
                                    data-alt="Students participating in a science experiment in a modern laboratory"
                                    style='background-image: url("{{ $heroImageUrl }}");'>
                                </div>
                                <div class="absolute inset-0 bg-gradient-to-t from-black/40 to-transparent"></div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Welcome / Profile Summary -->
    <div class="bg-surface-light dark:bg-surface-dark py-16 px-6 md:px-20">
        <div class="max-w-[1280px] mx-auto flex flex-col md:flex-row gap-10 items-center">
            <div class="w-full md:w-5/12">
                @php
                    $kmImage = $setting?->headmaster_image_url ?? 'https://lh3.googleusercontent.com/aida-public/AB6AXuCFOOy3OPc7_P7PxyhbE9cXQtDJVwR5d5NmYfCrbRAHlXP6B_vIAsVEKcn-u70FpktjLOwQ_vkDymKvJJI3G43ZB9ThAPifQ2XvyMxsUbII6thgwnk2EQAZrIDs2vFHemql8yWJ8MPq8en610eQVz1JFIEG_L1mTKVvJZGMrzfuaIIIGmd0I6ExYnT5sNvWgzp0pohEkdafS1yF7GUV5-pGiaZ2dXit4hwb4Hr9yyceotAmeRCpI5qca4R2i29w8m32nbM_RSz0hgrN';
                    $kmImageUrl = filter_var($kmImage, FILTER_VALIDATE_URL) ? $kmImage : asset($kmImage);
                @endphp
                <div class="aspect-square md:aspect-[4/5] w-full rounded-xl bg-center bg-cover bg-no-repeat shadow-lg"
                    data-alt="School principal smiling warmly in front of the school building"
                    style='background-image: url("{{ $kmImageUrl }}");'>
                </div>
            </div>
            <div class="w-full md:w-7/12 flex flex-col gap-6">
                <h2 class="text-primary text-sm font-bold uppercase tracking-wider">
                    {{ $setting?->welcome_title ?? 'Sambutan Kepala Sekolah' }}</h2>
                <h3 class="text-[#111418] dark:text-white text-3xl md:text-4xl font-bold leading-tight">Membangun Karakter,
                    Mengukir Prestasi</h3>
                <p class="text-[#617289] dark:text-gray-300 text-lg leading-relaxed">
                    {{ $setting?->welcome_message ?? '"Selamat datang di website resmi ' . ($setting?->school_name ?? 'Sekolah Cendekia') . '. Kami berkomitmen untuk menyediakan lingkungan belajar yang aman, inklusif, dan menantang. Visi kami adalah melahirkan pemimpin masa depan yang tidak hanya cerdas secara akademis, tetapi juga memiliki integritas moral yang tinggi dan kepedulian sosial."' }}
                </p>
                <div class="flex items-center gap-4 mt-2">
                    <div>
                        <p class="text-[#111418] dark:text-white font-bold text-lg">
                            {{ $setting?->headmaster_name ?? 'Dr. Budi Santoso, M.Pd' }}</p>
                        <p class="text-[#617289] dark:text-gray-400">Kepala Sekolah</p>
                    </div>
                    <div class="h-12 w-px bg-gray-300 dark:bg-gray-600"></div>
                    <a class="text-primary font-bold hover:underline" href="#">Baca Selengkapnya</a>
                </div>
            </div>
        </div>
    </div>
    <!-- Features / Program Unggulan -->
    <div class="px-6 py-16 md:px-20">
        <div class="max-w-[1280px] mx-auto">
            <div class="flex flex-col gap-4 mb-10 text-center items-center">
                <h2 class="text-[#111418] dark:text-white text-3xl font-bold leading-tight md:text-4xl">Program Unggulan
                </h2>
                <p class="text-[#617289] dark:text-gray-400 text-base max-w-[720px]">
                    Kami menawarkan berbagai program unggulan untuk mendukung potensi akademik dan non-akademik siswa secara
                    maksimal.
                </p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($featuredPrograms as $program)
                    <div
                        class="group flex flex-col gap-4 rounded-xl border border-[#dbe0e6] dark:border-gray-700 bg-white dark:bg-surface-dark p-6 transition-all hover:shadow-lg hover:border-primary/50">
                        <div
                            class="flex size-12 items-center justify-center rounded-lg bg-primary/10 text-primary group-hover:bg-primary group-hover:text-white transition-colors">
                            <span class="material-symbols-outlined text-3xl">{{ $program->icon }}</span>
                        </div>
                        <div class="flex flex-col gap-2">
                            <h3 class="text-[#111418] dark:text-white text-xl font-bold">{{ $program->title }}</h3>
                            <p class="text-[#617289] dark:text-gray-400 text-sm leading-relaxed">{{ $program->description }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
    <!-- News & Announcements Split Section -->
    <div class="bg-surface-light dark:bg-surface-dark px-6 py-16 md:px-20">
        <div class="max-w-[1280px] mx-auto">
            <div class="flex flex-col lg:flex-row gap-10">
                <!-- Left Column: Latest News (Wider) -->
                <div class="flex-1 lg:w-2/3">
                    <div class="flex items-center justify-between mb-8">
                        <h2 class="text-[#111418] dark:text-white text-2xl font-bold">Berita Sekolah Terbaru</h2>
                        <a class="text-primary text-sm font-bold flex items-center gap-1 hover:underline"
                            href="{{ route('landing.news') }}">
                            Lihat Semua <span class="material-symbols-outlined text-sm">arrow_forward</span>
                        </a>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        @forelse($latestNews as $newsItem)
                            <!-- News Item -->
                            <article class="flex flex-col gap-3 group cursor-pointer"
                                onclick="window.location.href='{{ route('landing.news.show', $newsItem->slug) }}'">
                                <div class="w-full aspect-video rounded-lg overflow-hidden bg-gray-200">
                                    <div class="w-full h-full bg-cover bg-center transition-transform duration-500 group-hover:scale-105"
                                        style='background-image: url("{{ $newsItem->thumbnail ? asset($newsItem->thumbnail) : 'https://images.unsplash.com/photo-1546410531-bb4caa6b424d?q=80&w=2071&auto=format&fit=crop' }}");'>
                                    </div>
                                </div>
                                <div class="flex flex-col gap-1">
                                    <span
                                        class="text-primary text-xs font-bold uppercase tracking-wider">{{ $newsItem->category }}</span>
                                    <h3
                                        class="text-[#111418] dark:text-white text-lg font-bold group-hover:text-primary transition-colors line-clamp-2">
                                        {{ $newsItem->title }}</h3>
                                    <p class="text-[#617289] dark:text-gray-400 text-sm line-clamp-2">
                                        {{ Str::limit(strip_tags($newsItem->content), 100) }}</p>
                                    <p class="text-xs text-gray-400 mt-1">{{ $newsItem->published_at->format('d M Y') }}</p>
                                </div>
                            </article>
                        @empty
                            <p class="text-[#617289] dark:text-gray-400 italic">Belum ada berita terbaru.</p>
                        @endforelse
                    </div>
                </div>
                <!-- Right Column: Announcements (Narrower) -->
                <div class="lg:w-1/3 flex flex-col gap-6">
                    <div class="flex items-center justify-between mb-2">
                        <h2 class="text-[#111418] dark:text-white text-2xl font-bold">Pengumuman</h2>
                        <a class="text-primary text-sm font-bold hover:underline"
                            href="{{ route('landing.news', ['category' => 'pengumuman']) }}">Arsip</a>
                    </div>
                    <div class="flex flex-col gap-4">
                        @forelse($latestAnnouncements as $announcement)
                            <!-- Announcement Item -->
                            <div class="flex gap-4 p-4 rounded-lg bg-white dark:bg-[#1a2430] border border-[#dbe0e6] dark:border-gray-700 shadow-sm hover:border-primary/50 transition-colors cursor-pointer"
                                onclick="window.location.href='{{ route('landing.news.show', $announcement->slug) }}'">
                                <div
                                    class="flex flex-col items-center justify-center min-w-[60px] h-[60px] bg-primary/10 rounded-lg text-primary">
                                    <span
                                        class="text-xs font-bold uppercase">{{ $announcement->published_at->format('M') }}</span>
                                    <span class="text-2xl font-bold">{{ $announcement->published_at->format('d') }}</span>
                                </div>
                                <div>
                                    <h4
                                        class="font-bold text-[#111418] dark:text-white text-base mb-1 hover:text-primary transition-colors">
                                        {{ $announcement->title }}</h4>
                                    <p class="text-xs text-[#617289] dark:text-gray-400 line-clamp-1">
                                        {{ Str::limit(strip_tags($announcement->content), 50) }}</p>
                                </div>
                            </div>
                        @empty
                            <p class="text-[#617289] dark:text-gray-400 italic text-sm">Tidak ada pengumuman hari ini.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Portal / Layanan Sekolah -->
    @if(isset($portals) && $portals->count() > 0)
    <div class="px-6 py-16 md:px-20">
        <div class="max-w-[1280px] mx-auto">
            <div class="flex flex-col gap-4 mb-10 text-center items-center">
                <h2 class="text-[#111418] dark:text-white text-3xl font-bold leading-tight md:text-4xl">Portal Layanan Sekolah</h2>
                <p class="text-[#617289] dark:text-gray-400 text-base max-w-[720px]">
                    Akses cepat ke berbagai layanan dan sistem informasi terpadu milik sekolah.
                </p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($portals as $portal)
                <div class="group flex flex-col gap-4 rounded-xl border border-[#dbe0e6] dark:border-gray-700 bg-white dark:bg-surface-dark overflow-hidden transition-all hover:shadow-lg hover:border-primary/50">
                    <div class="w-full h-48 bg-gray-200 overflow-hidden">
                        @if($portal->image)
                            <img src="{{ asset($portal->image) }}" alt="{{ $portal->title }}" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-gray-400 bg-gray-100 dark:bg-gray-800">
                                <span class="material-symbols-outlined text-4xl">web</span>
                            </div>
                        @endif
                    </div>
                    <div class="flex flex-col gap-4 p-6 h-full">
                        <div class="flex flex-col gap-2">
                            <h3 class="text-[#111418] dark:text-white text-xl font-bold">{{ $portal->title }}</h3>
                            @if($portal->description)
                                <p class="text-[#617289] dark:text-gray-400 text-sm leading-relaxed">{{ $portal->description }}</p>
                            @endif
                        </div>
                        <a href="{{ $portal->url }}" target="_blank" class="mt-auto w-full flex items-center justify-center gap-2 rounded-lg py-2.5 px-4 bg-primary/10 text-primary font-bold hover:bg-primary hover:text-white transition-colors">
                            Kunjungi Portal <span class="material-symbols-outlined text-[18px]">open_in_new</span>
                        </a>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
    @endif
    <!-- Call to Action Banner -->
    <div class="px-6 py-10 md:px-20">
        <div class="max-w-[1280px] mx-auto">
            <div class="relative overflow-hidden rounded-2xl bg-primary px-8 py-16 md:px-16 text-center text-white">
                <div
                    class="absolute top-0 left-0 w-full h-full opacity-10 bg-[radial-gradient(ellipse_at_top_right,_var(--tw-gradient-stops))] from-white via-transparent to-transparent">
                </div>
                <div class="relative z-10 flex flex-col items-center gap-6">
                    <h2 class="text-3xl font-bold md:text-4xl max-w-2xl">
                        {{ $setting?->cta_title ?? 'Siap Menjadi Bagian dari Keluarga Besar Kami?' }}</h2>
                    <p class="text-white/90 text-lg max-w-xl">
                        {{ $setting?->cta_description ?? 'Pendaftaran Peserta Didik Baru (PPDB) Tahun Ajaran 2024/2025 telah dibuka. Segera daftarkan putra-putri Anda.' }}
                    </p>
                    <a href="{{ $setting?->cta_url ?? '#' }}"
                        class="bg-white text-primary hover:bg-gray-100 transition-colors px-8 py-3 rounded-lg font-bold text-lg shadow-lg">
                        {{ $setting?->cta_text ?? 'Daftar Sekarang' }}
                    </a>
                </div>
            </div>
        </div>
    </div>

@endsection