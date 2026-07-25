@extends('layouts.admin')

@section('content')
<div class="max-w-7xl mx-auto flex flex-col gap-6" x-data="{ 
    activeTab: '{{ session('active_tab', 'general') }}',
    showProgramModal: false,
    isEdit: false,
    programAction: '',
    programTitle: '',
    programDescription: '',
    programIcon: 'school',
    
    openAddModal() {
        this.isEdit = false;
        this.programAction = '{{ route('admin.featured-programs.store') }}';
        this.programTitle = '';
        this.programDescription = '';
        this.programIcon = 'school';
        this.showProgramModal = true;
    },

    openEditModal(data, updateUrl) {
        this.isEdit = true;
        this.programAction = updateUrl;
        this.programTitle = data.title;
        this.programDescription = data.description;
        this.programIcon = data.icon;
        this.showProgramModal = true;
    },

    closeModal() {
        this.showProgramModal = false;
    }
}">
    <!-- Breadcrumbs -->
    <div class="flex flex-wrap items-center gap-2">
        <a class="text-slate-500 hover:text-primary dark:text-slate-400 text-sm font-medium leading-normal flex items-center gap-1" href="{{ route('admin.dashboard') }}">
            <span class="material-symbols-outlined text-[18px]">dashboard</span>
            Dashboard
        </a>
        <span class="material-symbols-outlined text-slate-500 dark:text-slate-500 text-[16px]">chevron_right</span>
        <span class="text-slate-900 dark:text-white text-sm font-medium leading-normal">Pengaturan Landing Page</span>
    </div>

    <!-- Page Header -->
    <div class="flex flex-wrap justify-between items-center gap-4">
        <div class="flex flex-col gap-1">
            <h1 class="text-slate-900 dark:text-white text-3xl md:text-4xl font-bold leading-tight tracking-tight">Pengaturan Landing Page</h1>
            <p class="text-slate-500 dark:text-slate-400 text-base font-normal leading-normal">Atur konten halaman depan website sekolah.</p>
        </div>
    </div>

    @if(session('success'))
        <div class="p-4 bg-green-50 text-green-700 rounded-lg flex items-center gap-2">
            <span class="material-symbols-outlined">check_circle</span>
            {{ session('success') }}
        </div>
    @endif

    <!-- Tabs -->
    <div class="flex border-b border-gray-200 dark:border-gray-700 overflow-x-auto">
        <button @click="activeTab = 'general'" :class="{ 'text-primary border-primary bg-primary/5': activeTab === 'general', 'text-slate-500 hover:text-slate-700 border-transparent hover:bg-slate-50': activeTab !== 'general' }" class="flex-1 py-3 px-4 text-center border-b-2 font-medium transition-colors text-sm">
            Umum & Hero
        </button>
        <button @click="activeTab = 'welcome'" :class="{ 'text-primary border-primary bg-primary/5': activeTab === 'welcome', 'text-slate-500 hover:text-slate-700 border-transparent hover:bg-slate-50': activeTab !== 'welcome' }" class="flex-1 py-3 px-4 text-center border-b-2 font-medium transition-colors text-sm">
            Sambutan
        </button>
        <button @click="activeTab = 'login'" :class="{ 'text-primary border-primary bg-primary/5': activeTab === 'login', 'text-slate-500 hover:text-slate-700 border-transparent hover:bg-slate-50': activeTab !== 'login' }" class="flex-1 py-3 px-4 text-center border-b-2 font-medium transition-colors text-sm">
            Login
        </button>
        <button @click="activeTab = 'stats'" :class="{ 'text-primary border-primary bg-primary/5': activeTab === 'stats', 'text-slate-500 hover:text-slate-700 border-transparent hover:bg-slate-50': activeTab !== 'stats' }" class="flex-1 py-3 px-4 text-center border-b-2 font-medium transition-colors text-sm">
            Statistik
        </button>
        <button @click="activeTab = 'cta'" :class="{ 'text-primary border-primary bg-primary/5': activeTab === 'cta', 'text-slate-500 hover:text-slate-700 border-transparent hover:bg-slate-50': activeTab !== 'cta' }" class="flex-1 py-3 px-4 text-center border-b-2 font-medium transition-colors text-sm">
            CTA & Footer
        </button>
        <button @click="activeTab = 'programs'" :class="{ 'border-primary text-primary': activeTab === 'programs', 'border-transparent text-slate-500 hover:text-slate-700 dark:text-slate-400 dark:hover:text-slate-300': activeTab !== 'programs' }" class="px-6 py-3 border-b-2 font-medium text-sm whitespace-nowrap transition-colors">
            Program Unggulan
        </button>
        <button @click="activeTab = 'portals'" :class="{ 'border-primary text-primary': activeTab === 'portals', 'border-transparent text-slate-500 hover:text-slate-700 dark:text-slate-400 dark:hover:text-slate-300': activeTab !== 'portals' }" class="px-6 py-3 border-b-2 font-medium text-sm whitespace-nowrap transition-colors">
            Portal Layanan
        </button>
        <button @click="activeTab = 'footer'" :class="{ 'border-primary text-primary': activeTab === 'footer', 'border-transparent text-slate-500 hover:text-slate-700 dark:text-slate-400 dark:hover:text-slate-300': activeTab !== 'footer' }" class="px-6 py-3 border-b-2 font-medium text-sm whitespace-nowrap transition-colors">
            Footer
        </button>
    </div>

    <!-- Featured Programs Tab Content (Outside Form) -->
    <div x-show="activeTab === 'programs'" style="display: none;" class="flex flex-col gap-6 py-6 transition-all" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0">
        <div class="flex justify-between items-center bg-white dark:bg-surface-dark rounded-xl border border-border-light dark:border-border-dark p-6 shadow-sm">
            <div>
                <h3 class="text-lg font-bold text-slate-900 dark:text-white">Daftar Program Unggulan</h3>
                <p class="text-slate-500 dark:text-slate-400 text-sm">Kelola program-program unggulan yang ditampilkan di halaman depan.</p>
            </div>
            <button @click="openAddModal()" class="bg-primary hover:bg-primary-hover text-white px-5 py-2.5 rounded-lg text-sm font-bold flex items-center gap-2 transition-all shadow-lg shadow-primary/20">
                <span class="material-symbols-outlined">add</span>
                Tambah
            </button>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($featuredPrograms as $program)
                <div class="bg-white dark:bg-surface-dark rounded-xl border border-border-light dark:border-border-dark p-6 flex flex-col gap-4 hover:shadow-lg transition-all group">
                    <div class="flex items-start justify-between">
                        <div class="size-12 rounded-lg bg-primary/10 text-primary flex items-center justify-center">
                            <span class="material-symbols-outlined text-3xl">{{ $program->icon }}</span>
                        </div>
                        <div class="flex items-center gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                            <button @click="openEditModal({{ $program }}, '{{ route('admin.featured-programs.update', $program->id) }}')" class="p-2 text-slate-500 hover:text-primary hover:bg-slate-50 dark:hover:bg-slate-800 rounded-lg transition-colors">
                                <span class="material-symbols-outlined text-[20px]">edit</span>
                            </button>
                            <form action="{{ route('admin.featured-programs.destroy', $program->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus program ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-2 text-slate-500 hover:text-red-500 hover:bg-red-50 dark:hover:bg-red-900/20 rounded-lg transition-colors">
                                    <span class="material-symbols-outlined text-[20px]">delete</span>
                                </button>
                            </form>
                        </div>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-slate-900 dark:text-white mb-2">{{ $program->title }}</h3>
                        <p class="text-slate-500 dark:text-slate-400 text-sm leading-relaxed">{{ $program->description }}</p>
                    </div>
                </div>
            @empty
                <div class="col-span-full py-12 flex flex-col items-center justify-center text-center gap-4">
                    <div class="size-16 rounded-full bg-slate-100 dark:bg-slate-800 flex items-center justify-center">
                        <span class="material-symbols-outlined text-3xl text-slate-400">inventory_2</span>
                    </div>
                    <div class="max-w-md">
                        <h3 class="text-lg font-bold text-slate-900 dark:text-white mb-1">Belum ada program unggulan</h3>
                        <p class="text-slate-500 dark:text-slate-400 text-sm">Silakan tambahkan program unggulan baru.</p>
                    </div>
                </div>
            @endforelse
        </div>
    </div>

    <!-- Program Modal -->
    <div x-show="showProgramModal" style="display: none;" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50 backdrop-blur-sm" x-transition.opacity>
        <div class="bg-white dark:bg-surface-dark rounded-xl shadow-2xl w-full max-w-lg overflow-hidden" @click.away="closeModal()">
            <div class="px-6 py-4 border-b border-border-light dark:border-border-dark flex justify-between items-center">
                <h3 class="text-lg font-bold text-slate-900 dark:text-white" x-text="isEdit ? 'Edit Program Unggulan' : 'Tambah Program Unggulan'"></h3>
                <button @click="closeModal()" class="text-slate-500 hover:text-slate-700 dark:text-slate-400 dark:hover:text-slate-200">
                    <span class="material-symbols-outlined">close</span>
                </button>
            </div>
            
            <form :action="programAction" method="POST" class="p-6 flex flex-col gap-6">
                @csrf
                <template x-if="isEdit">
                    <input type="hidden" name="_method" value="PUT">
                </template>

                <div>
                    <label class="block text-sm font-semibold text-slate-900 dark:text-white mb-2">Nama Program</label>
                    <input type="text" name="title" x-model="programTitle" class="w-full rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white focus:ring-primary focus:border-primary" placeholder="Contoh: Kurikulum Internasional" required>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-900 dark:text-white mb-2">Deskripsi Singkat</label>
                    <textarea name="description" x-model="programDescription" rows="4" class="w-full rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white focus:ring-primary focus:border-primary" placeholder="Deskripsikan program ini..." required></textarea>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-900 dark:text-white mb-2">Icon (Material Symbols)</label>
                    <div class="flex gap-4 items-center">
                        <input type="text" name="icon" x-model="programIcon" class="flex-1 rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white focus:ring-primary focus:border-primary" placeholder="Contoh: school, language, trophy" required>
                        <div class="size-10 flex items-center justify-center rounded-lg bg-primary/10 text-primary border border-primary/20">
                            <span class="material-symbols-outlined" x-text="programIcon"></span>
                        </div>
                    </div>
                    <p class="text-xs text-slate-500 mt-2">Gunakan nama icon dari <a href="https://fonts.google.com/icons" target="_blank" class="text-primary hover:underline">Google Material Symbols</a>.</p>
                </div>

                <div class="flex gap-3 pt-2">
                    <button type="button" @click="closeModal()" class="flex-1 py-2.5 px-4 border border-slate-300 dark:border-slate-700 rounded-lg text-center text-slate-700 dark:text-slate-300 font-medium hover:bg-slate-50 dark:hover:bg-slate-800 transition-colors">Batal</button>
                    <button type="submit" class="flex-1 py-2.5 px-4 bg-primary text-white rounded-lg font-medium hover:bg-primary-hover transition-colors shadow-sm">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Portal Layanan Tab Content (Outside Form) -->
    <div x-show="activeTab === 'portals'" style="display: none;" class="flex flex-col gap-6 py-6 transition-all" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0">
        <div class="flex justify-between items-center bg-white dark:bg-surface-dark rounded-xl border border-border-light dark:border-border-dark p-6 shadow-sm">
            <div>
                <h3 class="text-lg font-bold text-slate-900 dark:text-white">Daftar Portal Layanan</h3>
                <p class="text-slate-500 dark:text-slate-400 text-sm">Kelola link layanan sekolah yang ditampilkan di halaman depan.</p>
            </div>
            <a href="{{ route('admin.portals.create') }}" class="bg-primary hover:bg-primary-hover text-white px-5 py-2.5 rounded-lg text-sm font-bold flex items-center gap-2 transition-all shadow-lg shadow-primary/20">
                <span class="material-symbols-outlined">add</span>
                Tambah
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($portals as $portal)
                <div class="bg-white dark:bg-surface-dark rounded-xl border border-border-light dark:border-border-dark p-6 flex flex-col gap-4 hover:shadow-lg transition-all group {{ !$portal->is_active ? 'opacity-50' : '' }}">
                    <div class="flex justify-between items-start">
                        <div class="w-full h-32 bg-gray-100 dark:bg-gray-800 rounded-lg overflow-hidden mb-3">
                            @if($portal->image)
                                <img src="{{ asset($portal->image) }}" class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-gray-400">No Image</div>
                            @endif
                        </div>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-slate-900 dark:text-white mb-2">{{ $portal->title }}</h3>
                        <p class="text-slate-500 dark:text-slate-400 text-sm leading-relaxed line-clamp-2">{{ $portal->description }}</p>
                    </div>
                    <div class="flex justify-between items-center mt-auto pt-4 border-t border-gray-100 dark:border-gray-800">
                        <span class="text-xs font-bold px-2 py-1 rounded {{ $portal->is_active ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                            {{ $portal->is_active ? 'Aktif' : 'Nonaktif' }}
                        </span>
                        <div class="flex items-center gap-2">
                            <a href="{{ route('admin.portals.edit', $portal->id) }}" class="p-2 text-slate-500 hover:text-primary hover:bg-slate-50 dark:hover:bg-slate-800 rounded-lg transition-colors">
                                <span class="material-symbols-outlined text-[20px]">edit</span>
                            </a>
                            <form action="{{ route('admin.portals.destroy', $portal->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus portal ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-2 text-slate-500 hover:text-red-500 hover:bg-red-50 dark:hover:bg-red-900/20 rounded-lg transition-colors">
                                    <span class="material-symbols-outlined text-[20px]">delete</span>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full py-12 flex flex-col items-center justify-center text-center gap-4">
                    <div class="size-16 rounded-full bg-slate-100 dark:bg-slate-800 flex items-center justify-center">
                        <span class="material-symbols-outlined text-3xl text-slate-400">link</span>
                    </div>
                    <div class="max-w-md">
                        <h3 class="text-lg font-bold text-slate-900 dark:text-white mb-1">Belum ada portal layanan</h3>
                        <p class="text-slate-500 dark:text-slate-400 text-sm">Silakan tambahkan portal layanan baru.</p>
                    </div>
                </div>
            @endforelse
        </div>
    </div>

    <form action="{{ route('admin.landing-settings.update') }}" method="POST" enctype="multipart/form-data" x-show="activeTab !== 'programs' && activeTab !== 'portals'">
        @csrf
        @method('PUT')

        <!-- Footer Section (New) -->
        <div x-show="activeTab === 'footer'" class="flex flex-col gap-6" style="display: none;" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0">
             <div class="p-6 bg-white dark:bg-surface-dark rounded-xl border border-border-light dark:border-border-dark flex flex-col gap-6 shadow-sm">
                <div>
                    <h3 class="text-lg font-bold text-slate-900 dark:text-white mb-1">Pengaturan Footer</h3>
                    <p class="text-slate-500 dark:text-slate-400 text-sm">Atur konten deskripsi yang muncul di bagian footer website.</p>
                </div>
                
                <div>
                    <label class="block text-sm font-semibold text-slate-900 dark:text-white mb-2">Deskripsi Footer</label>
                    <textarea name="footer_description" rows="4" class="w-full rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white focus:ring-primary focus:border-primary" placeholder="Mewujudkan pendidikan berkualitas...">{{ old('footer_description', $setting->footer_description ?? '') }}</textarea>
                </div>
                
                <div class="p-4 bg-blue-50 dark:bg-blue-900/10 rounded-lg flex gap-3 text-blue-800 dark:text-blue-300 text-sm">
                    <span class="material-symbols-outlined text-[20px] shrink-0">info</span>
                    <p>Informasi kontak (alamat, telepon, sosial media) diambil dari menu <strong>Kontak Sekolah</strong>.</p>
                </div>
            </div>
        </div>

        <!-- Login Settings Tab (New) -->
        <div x-show="activeTab === 'login'" class="flex flex-col gap-6 py-6 transition-all" style="display: none;" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0">
             <div class="bg-white dark:bg-surface-dark rounded-xl border border-border-light dark:border-border-dark shadow-sm p-6 flex flex-col gap-6">
                <div>
                    <h3 class="text-lg font-bold text-slate-900 dark:text-white mb-1">Pengaturan Halaman Login</h3>
                    <p class="text-slate-500 dark:text-slate-400 text-sm">Sesuaikan tampilan halaman login siswa dan admin.</p>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- <div class="md:col-span-2">
                        <label class="block text-sm font-semibold text-slate-900 dark:text-white mb-2">Judul Login</label>
                        <input type="text" name="login_title" value="{{ old('login_title', $setting->login_title ?? '') }}" class="w-full rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white focus:ring-primary focus:border-primary" placeholder="Selamat Datang Kembali">
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-sm font-semibold text-slate-900 dark:text-white mb-2">Deskripsi Login</label>
                        <textarea name="login_description" rows="2" class="w-full rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white focus:ring-primary focus:border-primary" placeholder="Silakan masuk ke portal akademik.">{{ old('login_description', $setting->login_description ?? '') }}</textarea>
                    </div> -->

                    <div class="border-t border-slate-200 dark:border-slate-700 md:col-span-2 my-2"></div>
                    <!-- <div class="md:col-span-2">
                        <h4 class="text-md font-bold text-slate-900 dark:text-white mb-4">Bagian Hero (Sisi Kiri)</h4>
                    </div> -->

                    <div class="md:col-span-2">
                        <label class="block text-sm font-semibold text-slate-900 dark:text-white mb-2">Gambar Hero Login</label>
                        @if($setting && $setting->login_hero_image_url)
                            <div class="mb-2 relative w-64 h-32 rounded-lg overflow-hidden border border-slate-200">
                                 @if(filter_var($setting->login_hero_image_url, FILTER_VALIDATE_URL))
                                    <img src="{{ $setting->login_hero_image_url }}" alt="Login Hero" class="w-full h-full object-cover">
                                @else
                                    <img src="{{ asset($setting->login_hero_image_url) }}" alt="Login Hero" class="w-full h-full object-cover">
                                @endif
                            </div>
                        @endif
                        <input type="file" name="login_hero_image" class="block w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-primary/10 file:text-primary hover:file:bg-primary/20 transition-all">
                    </div>

                    <!-- <div class="md:col-span-2">
                        <label class="block text-sm font-semibold text-slate-900 dark:text-white mb-2">Judul Hero</label>
                        <input type="text" name="login_hero_title" value="{{ old('login_hero_title', $setting->login_hero_title ?? '') }}" class="w-full rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white focus:ring-primary focus:border-primary" placeholder="Pendidikan Berkualitas untuk Masa Depan Cerah">
                    </div>
                    
                    <div class="md:col-span-2">
                        <label class="block text-sm font-semibold text-slate-900 dark:text-white mb-2">Deskripsi Hero</label>
                        <textarea name="login_hero_description" rows="3" class="w-full rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white focus:ring-primary focus:border-primary" placeholder="Sistem Informasi Sekolah terpadu...">{{ old('login_hero_description', $setting->login_hero_description ?? '') }}</textarea>
                    </div> -->
                </div>
            </div>
        </div>

        <!-- General Tab (New) -->
        <div x-show="activeTab === 'general'" class="flex flex-col gap-6 py-6 transition-all" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0">
             <div class="bg-white dark:bg-surface-dark rounded-xl border border-border-light dark:border-border-dark shadow-sm p-6 flex flex-col gap-6">
                <div>
                    <h3 class="text-lg font-bold text-slate-900 dark:text-white mb-1">Pengaturan Umum</h3>
                    <p class="text-slate-500 dark:text-slate-400 text-sm">Informasi dasar website sekolah.</p>
                </div>
                
                <div>
                    <label class="block text-sm font-semibold text-slate-900 dark:text-white mb-2">Nama Sekolah</label>
                    <input type="text" name="school_name" value="{{ old('school_name', $setting->school_name ?? '') }}" class="w-full rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white focus:ring-primary focus:border-primary" placeholder="Sekolah Cendekia">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-900 dark:text-white mb-2">Logo Sekolah (Favicon)</label>
                    @if(isset($setting->school_logo))
                        <div class="mb-2">
                            <img src="{{ asset($setting->school_logo) }}" alt="School Logo" class="h-10 w-10 object-contain rounded-md border border-gray-200 dark:border-gray-700">
                        </div>
                    @endif
                    <input type="file" name="school_logo" class="w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-primary/10 file:text-primary hover:file:bg-primary/20 dark:file:bg-primary/20 dark:file:text-primary dark:hover:file:bg-primary/30"/>
                    <p class="text-xs text-slate-500 mt-1">Format: PNG, JPG. Ukuran max: 2MB. Disarankan rasio 1:1.</p>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-900 dark:text-white mb-2">Judul Halaman (Page Title)</label>
                    <input type="text" name="page_title" value="{{ old('page_title', $setting->page_title ?? '') }}" class="w-full rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white focus:ring-primary focus:border-primary" placeholder="Sekolah Unggul - Beranda">
                </div>

                 <div>
                    <label class="block text-sm font-semibold text-slate-900 dark:text-white mb-2">Teks Akreditasi</label>
                    <input type="text" name="accreditation_text" value="{{ old('accreditation_text', $setting->accreditation_text ?? '') }}" class="w-full rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white focus:ring-primary focus:border-primary" placeholder="Terakreditasi A Unggul">
                </div>

                <div class="border-t border-slate-200 dark:border-slate-700 my-2"></div>

                <div>
                    <h3 class="text-lg font-bold text-slate-900 dark:text-white mb-1">Pengaturan Hero Section</h3>
                    <p class="text-slate-500 dark:text-slate-400 text-sm">Konten utama yang muncul pertama kali di halaman beranda.</p>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-900 dark:text-white mb-2">Judul Utama</label>
                    <input type="text" name="hero_title" value="{{ old('hero_title', $setting->hero_title ?? '') }}" class="w-full rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white focus:ring-primary focus:border-primary" placeholder="Sekolah Cendekia">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-900 dark:text-white mb-2">Deskripsi</label>
                    <textarea name="hero_description" rows="3" class="w-full rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white focus:ring-primary focus:border-primary" placeholder="Mewujudkan generasi cerdas dan berkarakter...">{{ old('hero_description', $setting->hero_description ?? '') }}</textarea>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-900 dark:text-white mb-2">Gambar Background Hero</label>
                    @if($setting && $setting->hero_image_url)
                        <div class="mb-2 relative w-full md:w-1/2 aspect-video rounded-lg overflow-hidden border border-slate-200 group">
                             @if(filter_var($setting->hero_image_url, FILTER_VALIDATE_URL))
                                <img src="{{ $setting->hero_image_url }}" alt="Hero" class="w-full h-full object-cover">
                            @else
                                <img src="{{ asset($setting->hero_image_url) }}" alt="Hero" class="w-full h-full object-cover">
                            @endif
                        </div>
                    @endif
                    <input type="file" name="hero_image" class="block w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-primary/10 file:text-primary hover:file:bg-primary/20 transition-all dark:file:bg-primary/20 dark:file:text-primary">
                    <p class="text-xs text-slate-500 mt-1">Format: PNG, JPG. Ukuran direkomendasikan: 1920x1080px (Landscape).</p>
                </div>
            </div>
        </div>



        <!-- Welcome Tab -->
        <div x-show="activeTab === 'welcome'" style="display: none;" class="flex flex-col gap-6 py-6 transition-all" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0">
             <div class="bg-white dark:bg-surface-dark rounded-xl border border-border-light dark:border-border-dark shadow-sm p-6 flex flex-col gap-6">
                <div>
                    <label class="block text-sm font-semibold text-slate-900 dark:text-white mb-2">Judul Sambutan</label>
                    <input type="text" name="welcome_title" value="{{ old('welcome_title', $setting->welcome_title ?? '') }}" class="w-full rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white focus:ring-primary focus:border-primary">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-900 dark:text-white mb-2">Isi Sambutan</label>
                    <textarea name="welcome_message" rows="5" class="w-full rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white focus:ring-primary focus:border-primary">{{ old('welcome_message', $setting->welcome_message ?? '') }}</textarea>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-900 dark:text-white mb-2">Nama Tokoh (Kepala Sekolah)</label>
                    <input type="text" name="headmaster_name" value="{{ old('headmaster_name', $setting->headmaster_name ?? '') }}" class="w-full rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white focus:ring-primary focus:border-primary">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-900 dark:text-white mb-2">Foto Tokoh</label>
                    @if($setting && $setting->headmaster_image_url)
                        <div class="mb-2 relative w-32 h-32 rounded-lg overflow-hidden border border-slate-200">
                             @if(filter_var($setting->headmaster_image_url, FILTER_VALIDATE_URL))
                                <img src="{{ $setting->headmaster_image_url }}" alt="Headmaster" class="w-full h-full object-cover">
                            @else
                                <img src="{{ asset($setting->headmaster_image_url) }}" alt="Headmaster" class="w-full h-full object-cover">
                            @endif
                        </div>
                    @endif
                    <input type="file" name="headmaster_image" class="block w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-primary/10 file:text-primary hover:file:bg-primary/20 transition-all">
                </div>
            </div>
        </div>

        <!-- CTA Tab -->
        <div x-show="activeTab === 'cta'" style="display: none;" class="flex flex-col gap-6 py-6 transition-all" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0">
             <div class="bg-white dark:bg-surface-dark rounded-xl border border-border-light dark:border-border-dark shadow-sm p-6 flex flex-col gap-6">
                <div>
                    <label class="block text-sm font-semibold text-slate-900 dark:text-white mb-2">Judul CTA</label>
                    <input type="text" name="cta_title" value="{{ old('cta_title', $setting->cta_title ?? '') }}" class="w-full rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white focus:ring-primary focus:border-primary">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-900 dark:text-white mb-2">Deskripsi CTA</label>
                    <textarea name="cta_description" rows="3" class="w-full rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white focus:ring-primary focus:border-primary">{{ old('cta_description', $setting->cta_description ?? '') }}</textarea>
                </div>
                 <div>
                    <label class="block text-sm font-semibold text-slate-900 dark:text-white mb-2">Teks Tombol</label>
                    <input type="text" name="cta_text" value="{{ old('cta_text', $setting->cta_text ?? '') }}" class="w-full rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white focus:ring-primary focus:border-primary">
                </div>
                 <div>
                    <label class="block text-sm font-semibold text-slate-900 dark:text-white mb-2">URL Tujuan Tombol</label>
                    <input type="text" name="cta_url" value="{{ old('cta_url', $setting->cta_url ?? '') }}" class="w-full rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white focus:ring-primary focus:border-primary">
                </div>
            </div>
        </div>

        <!-- Statistik Tab (New) -->
        <div x-show="activeTab === 'stats'" style="display: none;" class="flex flex-col gap-6 py-6 transition-all" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0">
            <div class="bg-white dark:bg-surface-dark rounded-xl border border-border-light dark:border-border-dark shadow-sm p-6 flex flex-col gap-6">
                <div>
                    <h3 class="text-lg font-bold text-slate-900 dark:text-white mb-1">Pengaturan Statistik (Quick Stats)</h3>
                    <p class="text-slate-500 dark:text-slate-400 text-sm">Angka statistik yang muncul di halaman depan (Landing Page). Kosongkan jika tidak ingin ditampilkan.</p>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Stat 1 -->
                    <div class="space-y-4 p-4 border border-slate-200 dark:border-slate-700 rounded-lg">
                        <h4 class="font-bold text-slate-700 dark:text-slate-300">Statistik 1</h4>
                        <div>
                            <label class="block text-sm font-semibold text-slate-900 dark:text-white mb-2">Nilai (Angka)</label>
                            <input type="text" name="stats_1_value" value="{{ old('stats_1_value', $setting->stats_1_value ?? '1200+') }}" placeholder="Contoh: 1200+" class="w-full rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white focus:ring-primary focus:border-primary">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-slate-900 dark:text-white mb-2">Label (Keterangan)</label>
                            <input type="text" name="stats_1_label" value="{{ old('stats_1_label', $setting->stats_1_label ?? 'Siswa Aktif') }}" placeholder="Contoh: Siswa Aktif" class="w-full rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white focus:ring-primary focus:border-primary">
                        </div>
                    </div>

                     <!-- Stat 2 -->
                     <div class="space-y-4 p-4 border border-slate-200 dark:border-slate-700 rounded-lg">
                        <h4 class="font-bold text-slate-700 dark:text-slate-300">Statistik 2</h4>
                        <div>
                            <label class="block text-sm font-semibold text-slate-900 dark:text-white mb-2">Nilai (Angka)</label>
                            <input type="text" name="stats_2_value" value="{{ old('stats_2_value', $setting->stats_2_value ?? '85+') }}" placeholder="Contoh: 85+" class="w-full rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white focus:ring-primary focus:border-primary">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-slate-900 dark:text-white mb-2">Label (Keterangan)</label>
                            <input type="text" name="stats_2_label" value="{{ old('stats_2_label', $setting->stats_2_label ?? 'Guru Berdedikasi') }}" placeholder="Contoh: Guru Berdedikasi" class="w-full rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white focus:ring-primary focus:border-primary">
                        </div>
                    </div>

                     <!-- Stat 3 -->
                     <div class="space-y-4 p-4 border border-slate-200 dark:border-slate-700 rounded-lg">
                        <h4 class="font-bold text-slate-700 dark:text-slate-300">Statistik 3</h4>
                        <div>
                            <label class="block text-sm font-semibold text-slate-900 dark:text-white mb-2">Nilai (Angka)</label>
                            <input type="text" name="stats_3_value" value="{{ old('stats_3_value', $setting->stats_3_value ?? '40+') }}" placeholder="Contoh: 40+" class="w-full rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white focus:ring-primary focus:border-primary">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-slate-900 dark:text-white mb-2">Label (Keterangan)</label>
                            <input type="text" name="stats_3_label" value="{{ old('stats_3_label', $setting->stats_3_label ?? 'Ekstrakurikuler') }}" placeholder="Contoh: Ekstrakurikuler" class="w-full rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white focus:ring-primary focus:border-primary">
                        </div>
                    </div>

                     <!-- Stat 4 -->
                     <div class="space-y-4 p-4 border border-slate-200 dark:border-slate-700 rounded-lg">
                        <h4 class="font-bold text-slate-700 dark:text-slate-300">Statistik 4 (Opsional)</h4>
                        <div>
                            <label class="block text-sm font-semibold text-slate-900 dark:text-white mb-2">Nilai (Angka)</label>
                            <input type="text" name="stats_4_value" value="{{ old('stats_4_value', $setting->stats_4_value) }}" placeholder="Contoh: 10+" class="w-full rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white focus:ring-primary focus:border-primary">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-slate-900 dark:text-white mb-2">Label (Keterangan)</label>
                            <input type="text" name="stats_4_label" value="{{ old('stats_4_label', $setting->stats_4_label) }}" placeholder="Contoh: Tahun Pengalaman" class="w-full rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white focus:ring-primary focus:border-primary">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="flex justify-end pt-4 border-t border-gray-200 dark:border-gray-700">
            <button type="submit" class="bg-primary hover:bg-primary-hover text-white px-8 py-3 rounded-lg font-bold transition-all shadow-lg shadow-primary/20">
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>
@endsection
