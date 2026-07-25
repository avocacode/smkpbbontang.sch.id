<!DOCTYPE html>
<html class="light" lang="en">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>{{ $setting->school_name ?? 'Sekolah' }} - Masuk Portal</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Lexend:wght@300;400;500;600;700;900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "primary": "#136dec",
                        "primary-dark": "#0e52b5",
                        "background-light": "#f8fafc",
                        "background-dark": "#0f172a",
                    },
                    fontFamily: {
                        "display": ["Lexend", "sans-serif"],
                        "sans": ["Plus Jakarta Sans", "sans-serif"]
                    },
                    animation: {
                        'fade-in-up': 'fadeInUp 0.6s ease-out forwards',
                        'fade-in': 'fadeIn 0.8s ease-out forwards',
                        'float': 'float 6s ease-in-out infinite',
                    },
                    keyframes: {
                        fadeInUp: {
                            '0%': { opacity: '0', transform: 'translateY(20px)' },
                            '100%': { opacity: '1', transform: 'translateY(0)' },
                        },
                        fadeIn: {
                            '0%': { opacity: '0' },
                            '100%': { opacity: '1' },
                        },
                        float: {
                            '0%, 100%': { transform: 'translateY(0)' },
                            '50%': { transform: 'translateY(-10px)' },
                        }
                    }
                },
            },
        }
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .glass-panel {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        .input-focus-effect:focus-within {
            box-shadow: 0 0 0 4px rgba(19, 109, 236, 0.1);
        }
        [animate-in] {
            opacity: 0;
        }
        .animate-delay-100 { animation-delay: 100ms; }
        .animate-delay-200 { animation-delay: 200ms; }
        .animate-delay-300 { animation-delay: 300ms; }
    </style>
    @if(isset($setting) && $setting->school_logo)
        <link rel="icon" type="image/png" href="{{ asset($setting->school_logo) }}">
    @endif
</head>
<body class="bg-background-light dark:bg-background-dark font-sans text-slate-900 dark:text-slate-100 overflow-x-hidden antialiased">
    <div class="relative min-h-screen flex flex-col lg:flex-row overflow-hidden">
        
        <!-- Left Side: Immersive Hero Section -->
        <div class="hidden lg:flex lg:w-3/5 relative overflow-hidden bg-primary overflow-hidden">
            @php
                $heroImage = $setting->login_hero_image_url ?? 'https://images.unsplash.com/photo-1541339906962-ce9907347400?q=80&w=2070&auto=format&fit=crop';
                if ($setting && $setting->login_hero_image_url && !filter_var($setting->login_hero_image_url, FILTER_VALIDATE_URL)) {
                    $heroImage = asset($setting->login_hero_image_url);
                }
            @endphp
            
            <!-- Hero Image with subtle scale animation -->
            <div class="absolute inset-0 bg-cover bg-center transition-transform duration-[10s] hover:scale-105" 
                 style="background-image: url('{{ $heroImage }}');">
            </div>
            
            <!-- Dynamic Gradient Overlay -->
            <div class="absolute inset-0 bg-gradient-to-tr from-primary/90 via-primary/60 to-transparent"></div>
            
            <!-- Hero Content -->
            <div class="relative z-10 w-full h-full p-16 flex flex-col justify-between">
                <!-- Branding -->
                <div class="animate-fade-in flex items-center gap-3">
                    <div class="p-2.5 bg-white/20 backdrop-blur-md rounded-2xl border border-white/30 shadow-xl">
                        @if(isset($setting) && $setting->school_logo)
                            <img src="{{ asset($setting->school_logo) }}" class="size-8 object-contain" alt="Logo">
                        @else
                            <span class="material-symbols-outlined text-white text-3xl">school</span>
                        @endif
                    </div>
                    <span class="text-2xl font-black text-white tracking-tight uppercase">{{ $setting->school_name ?? 'SIS Sekolah' }}</span>
                </div>

            </div>
            
            <!-- Decorative Elements -->
            <div class="absolute -bottom-24 -left-24 size-96 bg-white/10 blur-[100px] rounded-full"></div>
            <div class="absolute -top-24 -right-24 size-96 bg-primary-dark/40 blur-[100px] rounded-full"></div>
        </div>

        <!-- Right Side: Login Form -->
        <div class="flex-1 flex flex-col bg-white dark:bg-slate-900 overflow-y-auto">
            
            <!-- Mobile Navigation / Logo -->
            <div class="lg:hidden p-6 flex justify-between items-center bg-white/80 dark:bg-slate-900/80 backdrop-blur-md sticky top-0 z-50">
                <div class="flex items-center gap-2">
                    <div class="size-9 bg-primary flex items-center justify-center rounded-xl shadow-lg shadow-primary/30">
                        <span class="material-symbols-outlined text-white text-xl">school</span>
                    </div>
                    <span class="text-lg font-black text-slate-800 dark:text-white tracking-tight uppercase">{{ $setting->school_name ?? 'SIS' }}</span>
                </div>
                <a href="/" class="p-2 rounded-full hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors">
                    <span class="material-symbols-outlined text-slate-500">home</span>
                </a>
            </div>

            <div class="flex-1 flex items-center justify-center p-6 md:p-10 lg:p-16">
                <div class="w-full max-w-sm">
                    <!-- Header -->
                    <div class="mb-8 text-center lg:text-left">
                        <div class="inline-flex lg:hidden mb-4 size-14 items-center justify-center rounded-xl bg-primary text-white shadow-2xl shadow-primary/40 animate-fade-in-up">
                            <span class="material-symbols-outlined text-3xl">school</span>
                        </div>
                        <h1 class="text-3xl font-black text-slate-900 dark:text-white mb-2 tracking-tight animate-fade-in-up">
                            Selamat Datang
                        </h1>
                        <p class="text-base text-slate-500 dark:text-slate-400 font-medium animate-fade-in-up animate-delay-100">
                            Masukkan kredensial Anda untuk mengakses portal.
                        </p>
                    </div>

                    <!-- Alerts/Errors -->
                    @if ($errors->any())
                        <div class="mb-8 p-4 bg-rose-50 dark:bg-rose-900/20 border border-rose-100 dark:border-rose-900/30 rounded-2xl animate-fade-in">
                            <ul class="flex flex-col gap-1">
                                @foreach ($errors->all() as $error)
                                    <li class="flex items-center gap-2 text-rose-600 dark:text-rose-400 text-sm font-semibold">
                                        <span class="material-symbols-outlined text-lg">error</span>
                                        {{ $error }}
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <!-- Login Form -->
                    <form class="space-y-4" action="{{ route('login.post') }}" method="POST">
                        @csrf
                        
                        <!-- Email Field -->
                        <div class="space-y-1.5 animate-fade-in-up animate-delay-200">
                            <label for="email" class="text-xs font-bold text-slate-700 dark:text-slate-300 ml-1 uppercase tracking-wider">Email Admin</label>
                            <div class="group relative input-focus-effect rounded-xl transition-all duration-300">
                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400 group-focus-within:text-primary transition-colors">
                                    <span class="material-symbols-outlined text-lg">alternate_email</span>
                                </div>
                                <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus
                                    class="block w-full pl-11 pr-4 py-3 bg-slate-50 dark:bg-slate-800 border-2 border-transparent focus:border-primary dark:focus:border-primary rounded-xl text-slate-900 dark:text-white placeholder:text-slate-400 font-semibold transition-all outline-none text-sm"
                                    placeholder="admin@school.com">
                            </div>
                        </div>

                        <!-- Password Field -->
                        <div class="space-y-1.5 animate-fade-in-up animate-delay-300">
                            <div class="flex justify-between items-center px-1">
                                <label for="password" class="text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider">Kata Sandi</label>
                                <a href="#" class="text-[10px] font-bold text-primary hover:text-primary-dark transition-colors uppercase tracking-tight">Lupa?</a>
                            </div>
                            <div class="group relative input-focus-effect rounded-xl transition-all duration-300">
                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400 group-focus-within:text-primary transition-colors">
                                    <span class="material-symbols-outlined text-lg">lock</span>
                                </div>
                                <input type="password" id="password" name="password" required
                                    class="block w-full pl-11 pr-11 py-3 bg-slate-50 dark:bg-slate-800 border-2 border-transparent focus:border-primary dark:focus:border-primary rounded-xl text-slate-900 dark:text-white placeholder:text-slate-400 font-semibold transition-all outline-none text-sm"
                                    placeholder="••••••••">
                                <button type="button" onclick="const p = document.getElementById('password'); p.type = p.type === 'password' ? 'text' : 'password'; this.children[0].textContent = p.type === 'password' ? 'visibility' : 'visibility_off';"
                                    class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-primary transition-colors">
                                    <span class="material-symbols-outlined text-lg">visibility</span>
                                </button>
                            </div>
                        </div>

                        <!-- Remember & Options -->
                        <div class="flex items-center px-1 animate-fade-in-up animate-delay-300">
                            <label class="flex items-center group cursor-pointer">
                                <div class="relative flex items-center">
                                    <input type="checkbox" id="remember" name="remember" class="peer h-4 w-4 cursor-pointer appearance-none rounded border-2 border-slate-300 bg-white checked:border-primary checked:bg-primary transition-all duration-200">
                                    <span class="material-symbols-outlined absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 text-white text-[10px] scale-0 peer-checked:scale-100 transition-transform duration-200 pointer-events-none">check</span>
                                </div>
                                <span class="ml-2.5 text-xs font-bold text-slate-500 dark:text-slate-400 group-hover:text-primary transition-colors">Ingat saya</span>
                            </label>
                        </div>

                        <!-- Submit Button -->
                        <div class="pt-1 animate-fade-in-up animate-delay-300">
                            <button type="submit" class="group relative w-full flex items-center justify-center gap-2.5 py-3.5 bg-primary hover:bg-primary-dark text-white rounded-xl font-black text-base shadow-lg shadow-primary/25 hover:shadow-primary/40 active:scale-[0.98] transition-all duration-200 uppercase tracking-wide">
                                <span>MASUK portal</span>
                                <span class="material-symbols-outlined text-xl group-hover:translate-x-1 transition-transform">arrow_forward</span>
                            </button>
                        </div>
                    </form>

                    <!-- Help / Register -->
                    <div class="mt-12 text-center animate-fade-in animate-delay-300">
                        <p class="text-slate-500 dark:text-slate-400 font-medium">
                            Ada masalah saat masuk? <a href="#" class="text-primary font-bold hover:underline decoration-2 transition-all">Hubungi Helpdesk</a>
                        </p>
                        
                        <!-- Extra Links -->
                        <div class="mt-10 pt-10 border-t border-slate-100 dark:border-slate-800 flex flex-wrap justify-center gap-x-8 gap-y-4">
                            <a href="/" class="flex items-center gap-2 text-sm font-bold text-slate-400 hover:text-primary transition-colors">
                                <span class="material-symbols-outlined text-lg">keyboard_backspace</span>
                                Kembali ke Beranda
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts for animations if needed beyond CSS -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const animatedElements = document.querySelectorAll('[animate-in]');
            animatedElements.forEach((el, index) => {
                setTimeout(() => {
                    el.classList.add('animate-fade-in-up');
                    el.style.opacity = '1';
                }, index * 100);
            });
        });
    </script>
</body>
</html>

