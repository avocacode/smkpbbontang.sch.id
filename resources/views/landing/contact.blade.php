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
                            Hubungi Kami</h1>
                        <p class="text-[#617289] dark:text-[#9ca3af] text-base font-normal leading-normal max-w-2xl">
                            Punya pertanyaan atau ingin tahu lebih banyak tentang sekolah kami? Tim kami siap melayani dan
                            menjawab setiap pertanyaan Anda.
                        </p>
                    </div>
                </div>

                <div class="p-4 grid grid-cols-1 lg:grid-cols-2 gap-10">
                    <!-- Contact Info -->
                    <div class="flex flex-col gap-6">
                        <div class="grid grid-cols-1 gap-4">
                            <!-- Address -->
                            <div
                                class="flex items-start gap-4 p-5 rounded-2xl bg-white dark:bg-[#1a2632] border border-[#f0f2f4] dark:border-[#2a3645] shadow-sm transition-all hover:shadow-md">
                                <div
                                    class="size-10 rounded-lg bg-primary/10 flex items-center justify-center text-primary shrink-0">
                                    <span class="material-symbols-outlined text-[20px]">location_on</span>
                                </div>
                                <div>
                                    <h3 class="font-bold text-[#111418] dark:text-white text-base mb-1">Lokasi Kami</h3>
                                    <p class="text-[#617289] dark:text-[#9ca3af] text-sm leading-relaxed">
                                        {{ $contact->address ?? 'Alamat belum disetel.' }}
                                    </p>
                                </div>
                            </div>

                            <!-- Phone -->
                            <div
                                class="flex items-start gap-4 p-5 rounded-2xl bg-white dark:bg-[#1a2632] border border-[#f0f2f4] dark:border-[#2a3645] shadow-sm transition-all hover:shadow-md">
                                <div
                                    class="size-10 rounded-lg bg-green-500/10 flex items-center justify-center text-green-600 shrink-0">
                                    <span class="material-symbols-outlined text-[20px]">call</span>
                                </div>
                                <div>
                                    <h3 class="font-bold text-[#111418] dark:text-white text-base mb-1">Telepon & WhatsApp
                                    </h3>
                                    <p class="text-[#617289] dark:text-[#9ca3af] text-sm leading-relaxed">
                                        {{ $contact->phone ?? 'Telepon belum disetel.' }}
                                    </p>
                                </div>
                            </div>

                            <!-- Email -->
                            <div
                                class="flex items-start gap-4 p-5 rounded-2xl bg-white dark:bg-[#1a2632] border border-[#f0f2f4] dark:border-[#2a3645] shadow-sm transition-all hover:shadow-md">
                                <div
                                    class="size-10 rounded-lg bg-orange-500/10 flex items-center justify-center text-orange-600 shrink-0">
                                    <span class="material-symbols-outlined text-[20px]">mail</span>
                                </div>
                                <div>
                                    <h3 class="font-bold text-[#111418] dark:text-white text-base mb-1">Email Resmi</h3>
                                    <p class="text-[#617289] dark:text-[#9ca3af] text-sm leading-relaxed">
                                        {{ $contact->email ?? 'Email belum disetel.' }}
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Social Media Links -->
                        <div class="p-6 bg-primary/5 dark:bg-primary/10 rounded-2xl border border-primary/10">
                            <h3 class="font-bold text-[#111418] dark:text-white text-sm uppercase tracking-wider mb-4">Ikuti
                                Media Sosial</h3>
                            <div class="flex gap-4">
                                @if(isset($contact->instagram_url))
                                    <a href="{{ $contact->instagram_url }}" target="_blank"
                                        class="size-10 rounded-full bg-white dark:bg-[#1a2632] shadow-sm border border-[#f0f2f4] dark:border-[#2a3645] flex items-center justify-center text-primary hover:bg-primary hover:text-white transition-all">
                                        <span class="material-symbols-outlined text-[20px]">photo_camera</span>
                                    </a>
                                @endif
                                @if(isset($contact->youtube_url))
                                    <a href="{{ $contact->youtube_url }}" target="_blank"
                                        class="size-10 rounded-full bg-white dark:bg-[#1a2632] shadow-sm border border-[#f0f2f4] dark:border-[#2a3645] flex items-center justify-center text-primary hover:bg-primary hover:text-white transition-all">
                                        <span class="material-symbols-outlined text-[20px]">smart_display</span>
                                    </a>
                                @endif
                                @if(isset($contact->facebook_url))
                                    <a href="{{ $contact->facebook_url }}" target="_blank"
                                        class="size-10 rounded-full bg-white dark:bg-[#1a2632] shadow-sm border border-[#f0f2f4] dark:border-[#2a3645] flex items-center justify-center text-primary hover:bg-primary hover:text-white transition-all">
                                        <span class="material-symbols-outlined text-[20px]">public</span>
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Contact Form -->
                    <div
                        class="bg-white dark:bg-[#1a2632] rounded-3xl border border-[#f0f2f4] dark:border-[#2a3645] p-8 shadow-sm">
                        <h3 class="text-[#111418] dark:text-white text-xl font-bold mb-6 flex items-center gap-2">
                            <span class="material-symbols-outlined text-primary">chat</span>
                            Kirim Pesan
                        </h3>
                        <form action="#" method="POST" class="space-y-4">
                            @csrf
                            <div class="space-y-1.5">
                                <label class="text-xs font-bold text-[#617289] dark:text-[#9ca3af] uppercase ml-1">Nama
                                    Lengkap</label>
                                <input type="text"
                                    class="w-full px-4 py-2.5 rounded-xl border border-[#dbe0e6] dark:border-[#374151] bg-[#f8f9fa] dark:bg-[#101822] text-sm focus:ring-2 focus:ring-primary focus:border-transparent outline-none transition-all placeholder-[#adb5bd]"
                                    placeholder="Contoh: Budi Santoso">
                            </div>
                            <div class="space-y-1.5">
                                <label
                                    class="text-xs font-bold text-[#617289] dark:text-[#9ca3af] uppercase ml-1">Email</label>
                                <input type="email"
                                    class="w-full px-4 py-2.5 rounded-xl border border-[#dbe0e6] dark:border-[#374151] bg-[#f8f9fa] dark:bg-[#101822] text-sm focus:ring-2 focus:ring-primary focus:border-transparent outline-none transition-all placeholder-[#adb5bd]"
                                    placeholder="email@contoh.com">
                            </div>
                            <div class="space-y-1.5">
                                <label
                                    class="text-xs font-bold text-[#617289] dark:text-[#9ca3af] uppercase ml-1">Pesan</label>
                                <textarea rows="4"
                                    class="w-full px-4 py-3 rounded-xl border border-[#dbe0e6] dark:border-[#374151] bg-[#f8f9fa] dark:bg-[#101822] text-sm focus:ring-2 focus:ring-primary focus:border-transparent outline-none transition-all resize-none placeholder-[#adb5bd]"
                                    placeholder="Tuliskan pertanyaan anda..."></textarea>
                            </div>
                            <button type="submit"
                                class="w-full py-3 bg-primary hover:bg-blue-600 text-white font-black rounded-xl transition-all shadow-lg shadow-primary/20 flex items-center justify-center gap-2 group mt-2">
                                <span>Kirim Sekarang</span>
                                <span
                                    class="material-symbols-outlined text-[18px] group-hover:translate-x-1 transition-transform">send</span>
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Map Section -->
                <div class="px-4 py-6 mb-8">
                    <div
                        class="rounded-3xl overflow-hidden border border-[#f0f2f4] dark:border-[#2a3645] h-[400px] shadow-sm relative group">
                        <iframe
                            src="{{ $contact->maps_embed_url ?? 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d126915.22153835667!2d106.77258410065096!3d-6.244342419022379!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f3c2f94b159d%3A0x6a0d0d885a034292!2sSouth%20Jakarta%2C%20South%20Jakarta%20City%2C%20Jakarta!5e0!3m2!1sen!2sid!4v1700000000000!5m2!1sen!2sid' }}"
                            class="w-full h-full border-0 grayscale hover:grayscale-0 transition-all duration-700"
                            allowfullscreen="" loading="lazy">
                        </iframe>
                        <div
                            class="absolute top-4 right-4 bg-white/90 dark:bg-[#1a2632]/95 backdrop-blur-sm p-4 rounded-2xl shadow-lg border border-white/20 max-w-[200px] pointer-events-none opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                            <p class="text-[10px] font-black text-primary uppercase tracking-widest mb-1">Informasi Lokasi
                            </p>
                            <p class="text-[11px] text-[#617289] dark:text-[#9ca3af] leading-relaxed font-medium">Akses
                                mudah via Tol Lingkar Luar, tersedia parkir luas.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

@endsection