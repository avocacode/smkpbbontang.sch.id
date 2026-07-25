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
                            {{ $profile->title ?? 'Profil Sekolah' }}
                        </h1>
                        <p class="text-[#617289] dark:text-[#9ca3af] text-base font-normal leading-normal max-w-2xl">
                            Mengenal lebih dekat {{ $globalLandingSetting->school_name ?? 'Sekolah Cendekia' }}, sejarah perjalanan kami, visi misi, dan jajaran pimpinan
                            yang berdedikasi membangun masa depan.
                        </p>
                    </div>
                </div>

                <!-- History Section -->
                @if($profile && $profile->history)
                    <div class="p-4 w-full mb-8">
                        <div
                            class="relative overflow-hidden rounded-xl bg-white dark:bg-[#1a2632] shadow-lg border-l-4 border-primary transition-all hover:shadow-xl">
                            <div class="flex flex-col md:flex-row">
                                @if($profile->image_url)
                                    <div class="w-full md:w-2/5 h-64 md:h-auto bg-cover bg-center"
                                        style='background-image: url("{{ asset($profile->image_url) }}");'>
                                @else
                                        <div class="w-full md:w-2/5 h-64 md:h-auto bg-cover bg-center"
                                            style='background-image: url("https://images.unsplash.com/photo-1523050853063-913ced3f773a?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&q=80");'>
                                    @endif
                                        <div
                                            class="absolute top-4 left-4 bg-primary text-white text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wider shadow-sm flex items-center gap-1">
                                            <span class="material-symbols-outlined text-[16px]">history</span>
                                            Sejarah
                                        </div>
                                    </div>
                                    <div class="flex-1 p-6 md:p-8 flex flex-col justify-center">
                                        <h3 class="text-[#111418] dark:text-white text-2xl font-bold leading-tight mb-4">
                                            Perjalanan Panjang Membangun Generasi
                                        </h3>
                                        <div class="text-[#617289] dark:text-[#9ca3af] text-base space-y-4 mb-2">
                                            {!! nl2br(e($profile->history)) !!}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                @endif

                    <!-- Vision & Mission Section -->
                    <div class="py-10 px-4">
                        <div class="text-center mb-10">
                            <h2 class="text-3xl font-bold text-[#111418] dark:text-white mb-3">Visi & Misi</h2>
                            <p class="text-[#617289] dark:text-gray-400 max-w-2xl mx-auto">Landasan utama kami dalam
                                memberikan pendidikan terbaik.</p>
                        </div>

                        <div class="grid md:grid-cols-2 gap-8">
                            <!-- Visi -->
                            <div
                                class="bg-white dark:bg-[#1a2430] p-8 rounded-2xl shadow-sm border border-[#dbe0e6] dark:border-gray-700 flex flex-col items-center text-center group hover:bg-primary/5 transition-colors">
                                <div
                                    class="size-16 rounded-full bg-primary/10 flex items-center justify-center text-primary mb-6 transition-transform group-hover:scale-110">
                                    <span class="material-symbols-outlined text-3xl">visibility</span>
                                </div>
                                <h3 class="text-xl font-bold text-[#111418] dark:text-white mb-4">Visi</h3>
                                <p class="text-[#617289] dark:text-gray-400 leading-relaxed italic">
                                    "{{ $profile->vision ?? 'Belum diatur' }}"
                                </p>
                            </div>

                            <!-- Misi -->
                            <div
                                class="bg-white dark:bg-[#1a2430] p-8 rounded-2xl shadow-sm border border-[#dbe0e6] dark:border-gray-700 flex flex-col items-center text-center group hover:bg-primary/5 transition-colors">
                                <div
                                    class="size-16 rounded-full bg-primary/10 flex items-center justify-center text-primary mb-6 transition-transform group-hover:scale-110">
                                    <span class="material-symbols-outlined text-3xl">target</span>
                                </div>
                                <h3 class="text-xl font-bold text-[#111418] dark:text-white mb-4">Misi</h3>
                                @if($profile && $profile->mission)
                                    <ul class="text-[#617289] dark:text-gray-400 text-left space-y-3 list-none">
                                        @foreach(explode("\n", $profile->mission) as $mission)
                                            @if(trim($mission) !== '')
                                                <li class="flex items-start gap-3">
                                                    <span
                                                        class="material-symbols-outlined text-primary text-sm mt-1 font-bold">check</span>
                                                    <span>{{ trim($mission) }}</span>
                                                </li>
                                            @endif
                                        @endforeach
                                    </ul>
                                @else
                                    <p class="text-[#617289] dark:text-gray-400">Belum diatur</p>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Leadership Section -->
                    <div class="py-12 px-4 mb-8">
                        <div class="text-center mb-12">
                            <h2 class="text-3xl font-bold text-[#111418] dark:text-white mb-3">Pimpinan Sekolah</h2>
                            <p class="text-[#617289] dark:text-gray-400">Tim penggerak kemajuan {{ $globalLandingSetting->school_name ?? 'Sekolah Cendekia' }}.</p>
                        </div>
                        @if($leaders->isEmpty())
                            <div class="text-center py-8 text-slate-500">Belum ada data pimpinan.</div>
                        @else
                            <div class="flex flex-wrap justify-center gap-8 md:gap-12">
                                @foreach($leaders as $leader)
                                    <div class="flex flex-col items-center w-40 md:w-48">
                                        <div
                                            class="w-28 h-28 md:w-32 md:h-32 rounded-full overflow-hidden mb-4 ring-4 ring-primary/10 shadow-md">
                                            @if($leader->image_url)
                                                <img src="{{ asset($leader->image_url) }}" alt="{{ $leader->name }}"
                                                    class="w-full h-full object-cover">
                                            @else
                                                <img src="https://ui-avatars.com/api/?name={{ urlencode($leader->name) }}&background=136dec&color=fff&size=200"
                                                    alt="{{ $leader->name }}" class="w-full h-full object-cover">
                                            @endif
                                        </div>
                                        <h4 class="font-bold text-[#111418] dark:text-white text-center text-base leading-tight">
                                            {{ $leader->name }}</h4>
                                        <p class="text-primary text-xs font-bold uppercase tracking-wider mt-1 text-center">
                                            {{ $leader->role }}</p>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>
            </div>
    </main>
@endsection