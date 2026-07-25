<!DOCTYPE html>
<html class="light" lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @php
        $globalLandingSetting = \App\Models\LandingSetting::first();
    @endphp
    <title>{{ $globalLandingSetting?->page_title ?? 'Sekolah Unggul - Beranda' }}</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.8/dist/cdn.min.js"></script>
    
    @if($globalLandingSetting?->school_logo)
        <link rel="icon" type="image/png" href="{{ asset($globalLandingSetting->school_logo) }}">
    @endif
    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-background-light dark:bg-background-dark text-[#111418] dark:text-white font-sans antialiased flex flex-col min-h-screen">
    <!-- Navigation Header -->
    <header class="sticky top-0 z-50 flex items-center justify-between whitespace-nowrap border-b border-solid border-b-[#f0f2f4] dark:border-b-gray-800 bg-white/90 dark:bg-background-dark/95 backdrop-blur-sm px-6 py-4 md:px-10 lg:px-20">
        <div class="flex items-center gap-4 text-[#111418] dark:text-white">
            @if($globalLandingSetting?->school_logo)
                <img src="{{ asset($globalLandingSetting->school_logo) }}" alt="Logo" class="size-10 object-contain">
            @else
                <div class="size-8 flex items-center justify-center rounded bg-primary text-white">
                    <span class="material-symbols-outlined text-xl">school</span>
                </div>
            @endif
            <h2 class="text-lg font-bold leading-tight tracking-[-0.015em]">{{ $globalLandingSetting?->school_name ?? 'Sekolah Cendekia' }}</h2>
        </div>
        <div class="hidden flex-1 justify-end gap-8 lg:flex">
            <div class="flex items-center gap-6 xl:gap-9">
                <a class="text-[#111418] dark:text-gray-300 hover:text-primary dark:hover:text-primary transition-colors text-sm font-medium leading-normal {{ request()->routeIs('landing.index') ? 'text-primary font-bold' : '' }}" href="{{ route('landing.index') }}">Beranda</a>
                <a class="text-[#111418] dark:text-gray-300 hover:text-primary dark:hover:text-primary transition-colors text-sm font-medium leading-normal {{ request()->routeIs('landing.profile') ? 'text-primary font-bold' : '' }}" href="{{ route('landing.profile') }}">Profil</a>
                <a class="text-[#111418] dark:text-gray-300 hover:text-primary dark:hover:text-primary transition-colors text-sm font-medium leading-normal {{ request()->routeIs('landing.news') ? 'text-primary font-bold' : '' }}" href="{{ route('landing.news') }}">Berita</a>
                <a class="text-[#111418] dark:text-gray-300 hover:text-primary dark:hover:text-primary transition-colors text-sm font-medium leading-normal {{ request()->routeIs('landing.gallery') ? 'text-primary font-bold' : '' }}" href="{{ route('landing.gallery') }}">Galeri</a>
                <a class="text-[#111418] dark:text-gray-300 hover:text-primary dark:hover:text-primary transition-colors text-sm font-medium leading-normal {{ request()->routeIs('landing.contact') ? 'text-primary font-bold' : '' }}" href="{{ route('landing.contact') }}">Kontak</a>
            </div>
            @auth
                <a href="{{ route('admin.dashboard') }}" class="flex min-w-[84px] cursor-pointer items-center justify-center overflow-hidden rounded-lg h-10 px-4 border border-primary text-primary hover:bg-primary hover:text-white transition-colors text-sm font-bold leading-normal tracking-[0.015em]">
                    <span class="truncate">Dashboard</span>
                </a>
            @else
                <a href="{{ route('login') }}" class="flex min-w-[84px] cursor-pointer items-center justify-center overflow-hidden rounded-lg h-10 px-4 border border-primary text-primary hover:bg-primary hover:text-white transition-colors text-sm font-bold leading-normal tracking-[0.015em]">
                    <span class="truncate">Login</span>
                </a>
            @endauth
        </div>
        <button id="mobile-menu-button" class="lg:hidden text-[#111418] dark:text-white p-2">
            <span class="material-symbols-outlined text-3xl">menu</span>
        </button>
    </header>

    <!-- Mobile Menu Drawer -->
    <div id="mobile-menu-overlay" class="fixed inset-0 bg-black/50 z-[60] opacity-0 pointer-events-none transition-opacity duration-300 lg:hidden"></div>
    <div id="mobile-menu" class="fixed inset-y-0 right-0 w-[280px] bg-white dark:bg-background-dark z-[70] translate-x-full transition-transform duration-300 ease-in-out lg:hidden shadow-2xl">
        <div class="flex flex-col h-full">
            <div class="flex items-center justify-between p-6 border-b border-gray-100 dark:border-gray-800">
                <div class="flex items-center gap-3">
                    @if($globalLandingSetting?->school_logo)
                        <img src="{{ asset($globalLandingSetting->school_logo) }}" alt="Logo" class="size-10 object-contain">
                    @else
                        <div class="size-8 flex items-center justify-center rounded bg-primary text-white">
                            <span class="material-symbols-outlined text-xl">school</span>
                        </div>
                    @endif
                </div>
                <button id="close-menu-button" class="text-gray-500 dark:text-gray-400 hover:text-primary transition-colors">
                    <span class="material-symbols-outlined text-3xl">close</span>
                </button>
            </div>
            <div class="flex-1 overflow-y-auto py-6 px-4">
                <nav class="flex flex-col gap-2">
                    <a class="flex items-center gap-4 px-4 py-3 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs('landing.index') ? 'bg-primary/10 text-primary font-bold' : 'text-[#111418] dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800' }}" href="{{ route('landing.index') }}">
                        <span class="material-symbols-outlined">home</span>
                        Beranda
                    </a>
                    <a class="flex items-center gap-4 px-4 py-3 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs('landing.profile') ? 'bg-primary/10 text-primary font-bold' : 'text-[#111418] dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800' }}" href="{{ route('landing.profile') }}">
                        <span class="material-symbols-outlined">info</span>
                        Profil
                    </a>
                    <a class="flex items-center gap-4 px-4 py-3 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs('landing.news') ? 'bg-primary/10 text-primary font-bold' : 'text-[#111418] dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800' }}" href="{{ route('landing.news') }}">
                        <span class="material-symbols-outlined">newspaper</span>
                        Berita
                    </a>
                    <a class="flex items-center gap-4 px-4 py-3 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs('landing.gallery') ? 'bg-primary/10 text-primary font-bold' : 'text-[#111418] dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800' }}" href="{{ route('landing.gallery') }}">
                        <span class="material-symbols-outlined">gallery_thumbnail</span>
                        Galeri
                    </a>
                    <a class="flex items-center gap-4 px-4 py-3 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs('landing.contact') ? 'bg-primary/10 text-primary font-bold' : 'text-[#111418] dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800' }}" href="{{ route('landing.contact') }}">
                        <span class="material-symbols-outlined">contact_support</span>
                        Kontak
                    </a>
                </nav>
            </div>
            <div class="p-6 border-t border-gray-100 dark:border-gray-800">
                @auth
                    <a href="{{ route('admin.dashboard') }}" class="flex w-full items-center justify-center gap-2 rounded-lg bg-primary py-3 text-sm font-bold text-white hover:bg-primary-dark transition-colors shadow-lg">
                        <span class="material-symbols-outlined text-sm">dashboard</span>
                        Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="flex w-full items-center justify-center gap-2 rounded-lg bg-primary py-3 text-sm font-bold text-white hover:bg-primary-dark transition-colors shadow-lg">
                        <span class="material-symbols-outlined text-sm">login</span>
                        Login
                    </a>
                @endauth
            </div>
        </div>
    </div>

    <div class="flex-1 w-full flex flex-col overflow-x-hidden">
        @yield('content')
    </div>

    <!-- Footer -->
    <footer class="bg-[#111418] text-white pt-16 pb-8 px-6 md:px-20 mt-auto">
        <div class="max-w-[1280px] mx-auto">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12 mb-12">
                <!-- Brand -->
                <div class="flex flex-col gap-4">
                    <div class="flex items-center gap-3">
                        @if($globalLandingSetting?->school_logo)
                            <img src="{{ asset($globalLandingSetting->school_logo) }}" alt="Logo" class="size-12 object-contain">
                        @else
                            <div class="size-8 flex items-center justify-center rounded bg-primary text-white">
                                <span class="material-symbols-outlined text-xl">school</span>
                            </div>
                        @endif
                        <h2 class="text-xl font-bold">{{ $globalLandingSetting?->school_name ?? 'Sekolah Cendekia' }}</h2>
                    </div>
                    <p class="text-gray-400 text-sm leading-relaxed">
                        {{ $globalLandingSetting?->footer_description ?? 'Mewujudkan pendidikan berkualitas untuk generasi masa depan yang cerdas dan berkarakter.' }}
                    </p>
                    <div class="flex gap-4 mt-2">
                        @if($globalSchoolContact->facebook_url)
                        <a class="text-gray-400 hover:text-white transition-colors" href="{{ $globalSchoolContact->facebook_url }}" target="_blank"><i class="fa-brands fa-facebook text-xl"></i></a>
                        @endif
                        @if($globalSchoolContact->instagram_url)
                        <a class="text-gray-400 hover:text-white transition-colors" href="{{ $globalSchoolContact->instagram_url }}" target="_blank"><i class="fa-brands fa-instagram text-xl"></i></a>
                        @endif
                        @if($globalSchoolContact->youtube_url)
                        <a class="text-gray-400 hover:text-white transition-colors" href="{{ $globalSchoolContact->youtube_url }}" target="_blank"><i class="fa-brands fa-youtube text-xl"></i></a>
                        @endif
                    </div>
                </div>
                <!-- Links -->
                <div>
                    <h3 class="font-bold text-lg mb-4 text-white">Tautan Cepat</h3>
                    <ul class="flex flex-col gap-3 text-sm text-gray-400">
                        <li><a class="hover:text-primary transition-colors" href="{{ route('landing.profile') }}">Tentang Kami</a></li>
                        <li><a class="hover:text-primary transition-colors" href="{{ route('landing.profile') }}">Visi &amp; Misi</a></li>
                        <li><a class="hover:text-primary transition-colors" href="{{ route('landing.profile') }}">Tenaga Pengajar</a></li>
                        <li><a class="hover:text-primary transition-colors" href="#">Karir</a></li>
                        <li><a class="hover:text-primary transition-colors" href="#">Alumni</a></li>
                    </ul>
                </div>
                <!-- Programs -->
                <div>
                    <h3 class="font-bold text-lg mb-4 text-white">Akademik</h3>
                    <ul class="flex flex-col gap-3 text-sm text-gray-400">
                        <li><a class="hover:text-primary transition-colors" href="#">Kurikulum</a></li>
                        <li><a class="hover:text-primary transition-colors" href="#">Kalender Akademik</a></li>
                        <li><a class="hover:text-primary transition-colors" href="#">E-Learning</a></li>
                        <li><a class="hover:text-primary transition-colors" href="#">Perpustakaan</a></li>
                    </ul>
                </div>
                <!-- Contact -->
                <div>
                    <h3 class="font-bold text-lg mb-4 text-white">Hubungi Kami</h3>
                    <ul class="flex flex-col gap-4 text-sm text-gray-400">
                        <li class="flex gap-3">
                            <span class="material-symbols-outlined text-primary shrink-0">location_on</span>
                            <span>{{ $globalSchoolContact->address ?? 'Jl. Pendidikan No. 123, Jakarta Selatan' }}</span>
                        </li>
                        <li class="flex gap-3">
                            <span class="material-symbols-outlined text-primary shrink-0">call</span>
                            <span>{{ $globalSchoolContact->phone ?? '(021) 1234-5678' }}</span>
                        </li>
                        <li class="flex gap-3">
                            <span class="material-symbols-outlined text-primary shrink-0">mail</span>
                            <span>{{ $globalSchoolContact->email ?? 'info@sekolahcendekia.sch.id' }}</span>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-gray-800 pt-8 flex flex-col md:flex-row justify-between items-center gap-4">
                <p class="text-sm text-gray-500">© {{ date('Y') }} Edu School. All rights reserved.</p>
                <div class="flex gap-6 text-sm text-gray-500">
                    <a class="hover:text-white" href="#">Privacy Policy</a>
                    <a class="hover:text-white" href="#">Terms of Service</a>
                </div>
            </div>
        </div>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const menuButton = document.getElementById('mobile-menu-button');
            const closeButton = document.getElementById('close-menu-button');
            const menu = document.getElementById('mobile-menu');
            const overlay = document.getElementById('mobile-menu-overlay');
            const body = document.body;

            function openMenu() {
                menu.classList.remove('translate-x-full');
                overlay.classList.remove('opacity-0', 'pointer-events-none');
                body.classList.add('overflow-hidden');
            }

            function closeMenu() {
                menu.classList.add('translate-x-full');
                overlay.classList.add('opacity-0', 'pointer-events-none');
                body.classList.remove('overflow-hidden');
            }

            menuButton.addEventListener('click', openMenu);
            closeButton.addEventListener('click', closeMenu);
            overlay.addEventListener('click', closeMenu);

            // Close menu on resize if screen becomes large
            window.addEventListener('resize', function() {
                if (window.innerWidth >= 1024) { // lg breakpoint
                    closeMenu();
                }
            });
        });
    </script>
</body>
</html>
