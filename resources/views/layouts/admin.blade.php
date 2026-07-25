<!DOCTYPE html>
<html class="light" lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    @php
        $adminSetting = \App\Models\LandingSetting::first();
    @endphp
    @if($adminSetting && $adminSetting->school_logo)
        <link rel="icon" type="image/png" href="{{ asset($adminSetting->school_logo) }}">
    @endif
    <title>School Admin Dashboard</title>
    <!-- Google Fonts: Lexend -->
    <link href="https://fonts.googleapis.com" rel="preconnect" />
    <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect" />
    <link href="https://fonts.googleapis.com/css2?family=Lexend:wght@100..900&amp;display=swap" rel="stylesheet" />
    <!-- Material Symbols -->
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
        rel="stylesheet" />
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
        rel="stylesheet" />
    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.8/dist/cdn.min.js"></script>
    <!-- Tailwind CSS (Using CDN for simplicity as per design, but ideally should be compiled) -->
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script>
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "primary": "#136dec",
                        "primary-hover": "#0f5bbd",
                        "background-light": "#f6f7f8",
                        "background-dark": "#101822",
                        "border-light": "#e5e7eb",
                        "border-dark": "#1f2937",
                        "surface-light": "#ffffff",
                        "surface-dark": "#1a2432",
                    },
                    fontFamily: {
                        "display": ["Lexend", "sans-serif"]
                    },
                    borderRadius: { "DEFAULT": "0.25rem", "lg": "0.5rem", "xl": "0.75rem", "full": "9999px" },
                },
            },
        }
    </script>
    <style>
        body {
            font-family: 'Lexend', sans-serif;
        }

        .scrollbar-hide::-webkit-scrollbar {
            display: none;
        }

        .scrollbar-hide {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
    </style>
</head>

<body
    class="bg-background-light dark:bg-background-dark text-slate-900 dark:text-slate-100 flex h-screen overflow-hidden font-display"
    x-data="{ sidebarOpen: false }">
    <!-- Mobile Sidebar Overlay -->
    <div x-show="sidebarOpen" @click="sidebarOpen = false"
        x-transition:enter="transition-opacity ease-linear duration-300" x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100" x-transition:leave="transition-opacity ease-linear duration-300"
        x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
        class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm z-40 lg:hidden"></div>

    <!-- Sidebar -->
    <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
        class="fixed inset-y-0 left-0 w-72 lg:static lg:inset-auto bg-surface-light dark:bg-surface-dark border-r border-border-light dark:border-border-dark flex flex-col z-50 transition-transform duration-300 ease-in-out">
        <div
            class="h-16 flex items-center justify-between px-6 border-b border-border-light dark:border-border-dark flex-shrink-0">
            <div class="flex items-center gap-3">
                @if($adminSetting && $adminSetting->school_logo)
                    <img src="{{ asset($adminSetting->school_logo) }}" alt="Logo" class="h-10 w-auto object-contain">
                @else
                    <div class="bg-primary/10 text-primary p-1.5 rounded-lg">
                        <span class="material-symbols-outlined text-2xl md:text-3xl">school</span>
                    </div>
                @endif
                <div>
                    <h1 class="text-sm md:text-base font-bold leading-none text-slate-900 dark:text-white">Admin Sekolah
                    </h1>
                    <p class="text-[10px] md:text-xs text-slate-500 dark:text-slate-400 mt-1">Sistem Manajemen</p>
                </div>
            </div>
            <button @click="sidebarOpen = false" class="lg:hidden text-slate-500 hover:text-primary transition-colors">
                <span class="material-symbols-outlined">close</span>
            </button>
        </div>
        <div class="flex-1 overflow-y-auto py-4 px-3 flex flex-col gap-1 scrollbar-hide">
            <p class="px-3 text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2 mt-2">Menu Utama</p>
            <a class="flex items-center gap-3 px-3 py-2.5 rounded-lg {{ request()->routeIs('admin.dashboard') ? 'bg-primary/10 text-primary' : 'text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800 hover:text-slate-900 dark:hover:text-white transition-colors' }} group"
                href="{{ route('admin.dashboard') }}">
                <span
                    class="material-symbols-outlined {{ request()->routeIs('admin.dashboard') ? 'filled' : '' }}">dashboard</span>
                <span class="text-sm font-medium">Dashboard</span>
            </a>
            <a class="flex items-center gap-3 px-3 py-2.5 rounded-lg {{ request()->routeIs('admin.school-profile.*') ? 'bg-primary/10 text-primary' : 'text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800 hover:text-slate-900 dark:hover:text-white transition-colors' }} group"
                href="{{ route('admin.school-profile.edit') }}">
                <span
                    class="material-symbols-outlined {{ request()->routeIs('admin.school-profile.*') ? 'filled' : '' }}">school</span>
                <span class="text-sm font-medium">Profil Sekolah</span>
            </a>
            <a class="flex items-center gap-3 px-3 py-2.5 rounded-lg {{ request()->routeIs('admin.news.*') ? 'bg-primary/10 text-primary' : 'text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800 hover:text-slate-900 dark:hover:text-white transition-colors' }} group"
                href="{{ route('admin.news.index') }}">
                <span
                    class="material-symbols-outlined {{ request()->routeIs('admin.news.*') ? 'filled' : '' }}">newspaper</span>
                <span class="text-sm font-medium">Berita</span>
                <span
                    class="ml-auto bg-slate-100 dark:bg-slate-700 text-slate-600 dark:text-slate-300 py-0.5 px-2 rounded-full text-[10px] font-bold">{{ \App\Models\News::count() }}</span>
            </a>
            <a class="flex items-center gap-3 px-3 py-2.5 rounded-lg {{ request()->routeIs('admin.media-galleries.*') ? 'bg-primary/10 text-primary' : 'text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800 hover:text-slate-900 dark:hover:text-white transition-colors' }} group"
                href="{{ route('admin.media-galleries.index') }}">
                <span
                    class="material-symbols-outlined {{ request()->routeIs('admin.media-galleries.*') ? 'filled' : '' }}">photo_library</span>
                <span class="text-sm font-medium">Galeri</span>
            </a>
            <a class="flex items-center gap-3 px-3 py-2.5 rounded-lg {{ request()->routeIs('admin.contact.*') ? 'bg-primary/10 text-primary' : 'text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800 hover:text-slate-900 dark:hover:text-white transition-colors' }} group"
                href="{{ route('admin.contact.edit') }}">
                <span
                    class="material-symbols-outlined {{ request()->routeIs('admin.contact.*') ? 'filled' : '' }}">contact_support</span>
                <span class="text-sm font-medium">Kontak</span>
            </a>
            <p class="px-3 text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2 mt-6">Lainnya</p>
            <a class="flex items-center gap-3 px-3 py-2.5 rounded-lg {{ request()->routeIs('admin.landing-settings.*') ? 'bg-primary/10 text-primary' : 'text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800 hover:text-slate-900 dark:hover:text-white transition-colors' }} group"
                href="{{ route('admin.landing-settings.edit') }}">
                <span
                    class="material-symbols-outlined {{ request()->routeIs('admin.landing-settings.*') ? 'filled' : '' }}">settings</span>
                <span class="text-sm font-medium">Pengaturan</span>
            </a>
            <a class="flex items-center gap-3 px-3 py-2.5 rounded-lg {{ request()->routeIs('admin.carousels.*') ? 'bg-primary/10 text-primary' : 'text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800 hover:text-slate-900 dark:hover:text-white transition-colors' }} group"
                href="{{ route('admin.carousels.index') }}">
                <span
                    class="material-symbols-outlined {{ request()->routeIs('admin.carousels.*') ? 'filled' : '' }}">view_carousel</span>
                <span class="text-sm font-medium">Carousel</span>
            </a>
        </div>
        <div class="p-4 border-t border-border-light dark:border-border-dark bg-slate-50/50 dark:bg-slate-900/20"
            x-data="{ open: false }">
            <button @click="open = !open"
                class="w-full flex items-center gap-3 p-2 rounded-lg hover:bg-white dark:hover:bg-slate-800 transition-shadow text-left group border border-transparent hover:border-border-light dark:hover:border-border-dark shadow-sm hover:shadow-md">
                @if(Auth::user()->photo)
                    <div class="bg-center bg-no-repeat bg-cover rounded-full size-9 flex-shrink-0 border border-border-light"
                        style='background-image: url("{{ asset(Auth::user()->photo) }}");'></div>
                @else
                    <div class="bg-center bg-no-repeat bg-cover rounded-full size-9 flex-shrink-0 border border-border-light"
                        data-alt="Admin user profile picture"
                        style='background-image: url("https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=random");'>
                    </div>
                @endif
                <div class="overflow-hidden flex-1">
                    <p class="text-[13px] font-bold text-slate-900 dark:text-white truncate">{{ Auth::user()->name }}
                    </p>
                    <p class="text-[11px] text-slate-500 dark:text-slate-400 truncate">{{ Auth::user()->email }}</p>
                </div>
                <span class="material-symbols-outlined text-slate-400 transition-transform duration-200"
                    :class="{'rotate-180': open}">expand_more</span>
            </button>

            <div x-show="open" x-transition:enter="transition ease-out duration-100"
                x-transition:enter-start="opacity-0 -translate-y-2" x-transition:enter-end="opacity-100 translate-y-0"
                x-transition:leave="transition ease-in duration-75" x-transition:leave-start="opacity-100 translate-y-0"
                x-transition:leave-end="opacity-0 -translate-y-2" class="mt-2 space-y-1 pl-1">

                <a href="{{ route('admin.profile.edit') }}"
                    class="flex items-center gap-3 px-3 py-2 text-sm font-medium text-slate-600 dark:text-slate-300 hover:text-primary transition-colors">
                    <span class="material-symbols-outlined text-[18px]">person</span>
                    Edit Profile
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        class="w-full flex items-center gap-3 px-3 py-2 text-sm font-bold text-red-600 hover:text-red-700 transition-colors text-left">
                        <span class="material-symbols-outlined text-[18px]">logout</span>
                        Keluar
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <!-- Main Content -->
    <div class="flex-1 flex flex-col min-w-0 bg-background-light dark:bg-background-dark relative">
        <!-- Top Navigation -->
        <header
            class="h-16 flex items-center justify-between px-4 md:px-8 bg-surface-light dark:bg-surface-dark border-b border-border-light dark:border-border-dark sticky top-0 z-20">
            <div class="flex items-center gap-4">
                <button @click="sidebarOpen = true"
                    class="lg:hidden p-2 text-slate-500 hover:bg-slate-100 dark:hover:bg-slate-800 rounded-lg transition-colors">
                    <span class="material-symbols-outlined text-2xl">menu</span>
                </button>

                <!-- Search (Desktop) -->
                <div class="hidden md:block w-72 lg:w-96">
                    <div class="relative group">
                        <div
                            class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                            <span class="material-symbols-outlined text-xl">search</span>
                        </div>
                        <input
                            class="block w-full pl-10 pr-3 py-2 border-none rounded-lg leading-5 bg-slate-100 dark:bg-slate-800 text-slate-900 dark:text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-primary sm:text-sm transition-all shadow-sm"
                            placeholder="Cari apapun..." type="text" />
                    </div>
                </div>
            </div>

            <!-- Right Actions -->
            <div class="flex items-center gap-2 md:gap-4 ml-6">
                <!-- Landing Site Link (Hidden on small mobile) -->
                <a class="hidden sm:flex items-center gap-2 text-primary font-bold text-sm bg-primary/5 px-3 py-1.5 rounded-lg hover:bg-primary/10 transition-colors"
                    href="{{ route('landing.index') }}" target="_blank">
                    <span class="material-symbols-outlined text-[18px]">public</span>
                    <span class="hidden lg:inline">Buka Website</span>
                </a>

                <div class="h-6 w-px bg-border-light dark:bg-border-dark mx-1 hidden sm:block"></div>

                <button
                    class="relative p-2 text-slate-400 hover:text-primary hover:bg-primary/5 rounded-lg transition-all active:scale-95">
                    <span class="material-symbols-outlined italic">notifications</span>
                    <span
                        class="absolute top-2 right-2 size-2 bg-red-500 rounded-full ring-2 ring-white dark:ring-surface-dark"></span>
                </button>
            </div>
        </header>

        <!-- Scrollable Content -->
        <main class="flex-1 overflow-y-auto p-4 md:p-8">
            @yield('content')
        </main>
    </div>
</body>

</html>