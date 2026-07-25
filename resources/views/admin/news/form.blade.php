@extends('layouts.admin')

@section('content')
    <style>
        .editor-content:empty:before {
            content: attr(placeholder);
            color: #94a3b8;
            cursor: text;
        }
    </style>

    <div class="max-w-7xl mx-auto flex flex-col gap-6">
        <!-- Breadcrumbs -->
        <div class="flex flex-wrap items-center gap-2">
            <a class="text-slate-500 hover:text-primary dark:text-slate-400 text-sm font-medium leading-normal flex items-center gap-1"
                href="{{ route('admin.dashboard') }}">
                <span class="material-symbols-outlined text-[18px]">dashboard</span>
                Dashboard
            </a>
            <span class="material-symbols-outlined text-slate-500 dark:text-slate-500 text-[16px]">chevron_right</span>
            <a class="text-slate-500 hover:text-primary dark:text-slate-400 text-sm font-medium leading-normal"
                href="{{ route('admin.news.index') }}">Berita</a>
            <span class="material-symbols-outlined text-slate-500 dark:text-slate-500 text-[16px]">chevron_right</span>
            <span
                class="text-slate-900 dark:text-white text-sm font-medium leading-normal">{{ $news->exists ? 'Edit Berita' : 'Buat Baru' }}</span>
        </div>

        <!-- Page Header -->
        <div class="flex flex-wrap justify-between items-center gap-4">
            <div class="flex flex-col gap-1">
                <h1 class="text-slate-900 dark:text-white text-3xl md:text-4xl font-bold leading-tight tracking-tight">
                    {{ $news->exists ? 'Edit Berita' : 'Buat Berita Baru' }}</h1>
                <p class="text-slate-500 dark:text-slate-400 text-base font-normal leading-normal">
                    {{ $news->exists ? 'Perbarui informasi berita di bawah ini.' : 'Isi formulir di bawah ini untuk mempublikasikan berita sekolah terbaru.' }}
                </p>
            </div>
        </div>

        @if ($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative">
                <strong class="font-bold">Ada kesalahan!</strong>
                <ul class="list-disc pl-5 mt-2">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ $news->exists ? route('admin.news.update', $news->id) : route('admin.news.store') }}" method="POST"
            enctype="multipart/form-data">
            @csrf
            @if($news->exists)
                @method('PUT')
            @endif

            <div class="flex flex-wrap justify-end gap-3 mb-6">
                <a href="{{ route('admin.news.index') }}"
                    class="flex min-w-[84px] cursor-pointer items-center justify-center overflow-hidden rounded-lg h-10 px-4 bg-white dark:bg-slate-800 text-slate-900 dark:text-white text-sm font-bold leading-normal tracking-[0.015em] border border-slate-200 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors">
                    <span class="truncate">Batal</span>
                </a>
                <button type="submit"
                    class="flex min-w-[84px] cursor-pointer items-center justify-center overflow-hidden rounded-lg h-10 px-4 bg-primary text-white text-sm font-bold leading-normal tracking-[0.015em] hover:bg-primary-hover transition-colors shadow-sm">
                    <span class="material-symbols-outlined text-[20px] mr-2">save</span>
                    <span class="truncate">{{ $news->exists ? 'Perbarui Berita' : 'Simpan Berita' }}</span>
                </button>
            </div>

            <!-- Main Content Area -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Left Column: Main Editor (2/3 width) -->
                <div class="lg:col-span-2 flex flex-col gap-6">
                    <!-- Title & Content Card -->
                    <div
                        class="bg-surface-light dark:bg-surface-dark rounded-xl border border-border-light dark:border-border-dark shadow-sm p-6 flex flex-col gap-6">
                        <label class="flex flex-col gap-2">
                            <span class="text-slate-900 dark:text-white text-base font-semibold leading-normal">Judul
                                Berita</span>
                            <input name="title" type="text" value="{{ old('title', $news->title) }}"
                                class="form-input flex w-full min-w-0 resize-none overflow-hidden rounded-lg text-slate-900 dark:text-white focus:outline-0 focus:ring-2 focus:ring-primary/50 border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 h-12 px-4 text-base font-normal placeholder:text-slate-400"
                                placeholder="Masukkan judul berita yang menarik..." required />
                        </label>
                            <div class="flex flex-col gap-2 flex-1" x-data="{ 
                                content: @js(old('content', $news->content ?? '')),
                                activeFormatting: { bold: false, italic: false, underline: false },
                                format(command) {
                                    document.execCommand(command, false, null);
                                    this.updateActiveFormatting();
                                },
                                updateActiveFormatting() {
                                    this.activeFormatting.bold = document.queryCommandState('bold');
                                    this.activeFormatting.italic = document.queryCommandState('italic');
                                    this.activeFormatting.underline = document.queryCommandState('underline');
                                },
                                syncContent() {
                                    this.content = this.$refs.editor.innerHTML;
                                }
                            }" x-init="$refs.editor.innerHTML = content; updateActiveFormatting()">
                                <span class="text-slate-900 dark:text-white text-base font-semibold leading-normal">Konten Berita</span>
                                <div class="flex flex-col border border-slate-200 dark:border-slate-700 rounded-lg overflow-hidden bg-white dark:bg-slate-800">
                                    <!-- Toolbar -->
                                    <div class="flex items-center gap-1 p-2 border-b border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 flex-wrap">
                                        <button type="button" @click="format('bold')" :class="activeFormatting.bold ? 'bg-slate-200 dark:bg-slate-700 text-primary' : 'text-slate-500 dark:text-slate-400'" class="p-2 rounded hover:bg-slate-200 dark:hover:bg-slate-700 transition-colors">
                                            <span class="material-symbols-outlined text-[20px]">format_bold</span>
                                        </button>
                                        <button type="button" @click="format('italic')" :class="activeFormatting.italic ? 'bg-slate-200 dark:bg-slate-700 text-primary' : 'text-slate-500 dark:text-slate-400'" class="p-2 rounded hover:bg-slate-200 dark:hover:bg-slate-700 transition-colors">
                                            <span class="material-symbols-outlined text-[20px]">format_italic</span>
                                        </button>
                                        <button type="button" @click="format('underline')" :class="activeFormatting.underline ? 'bg-slate-200 dark:bg-slate-700 text-primary' : 'text-slate-500 dark:text-slate-400'" class="p-2 rounded hover:bg-slate-200 dark:hover:bg-slate-700 transition-colors">
                                            <span class="material-symbols-outlined text-[20px]">format_underlined</span>
                                        </button>
                                    </div>
                                    <!-- Editor Area -->
                                    <div x-ref="editor" 
                                         contenteditable="true" 
                                         class="w-full min-h-[400px] p-4 text-base font-normal leading-relaxed text-slate-900 dark:text-white bg-white dark:bg-slate-800 outline-none focus:ring-0 editor-content"
                                         @input="syncContent"
                                         @keyup="updateActiveFormatting"
                                         @click="updateActiveFormatting"
                                         @blur="syncContent"
                                         placeholder="Tulis detail berita, pengumuman, atau artikel di sini...">
                                    </div>
                                    <!-- Hidden input for submission -->
                                    <input type="hidden" name="content" x-model="content">
                                </div>
                            </div>
                    </div>
                </div>

                <!-- Right Column: Metadata & Settings (1/3 width) -->
                <div class="flex flex-col gap-6">
                    <!-- Publish Settings -->
                    <div class="bg-surface-light dark:bg-surface-dark rounded-xl border border-border-light dark:border-border-dark shadow-sm p-5 flex flex-col gap-5">
                        <h3 class="text-slate-900 dark:text-white text-lg font-bold">Publikasi</h3>
                        <div class="flex flex-col gap-4">
                            <label class="flex flex-col gap-2">
                                <span class="text-slate-900 dark:text-white text-sm font-semibold">Status</span>
                                <div class="relative">
                                    <select name="status" class="form-select w-full rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-900 dark:text-white h-11 pl-4 pr-10 focus:ring-primary/50 focus:border-primary appearance-none cursor-pointer">
                                        <option value="draft" {{ old('status', $news->status) == 'draft' ? 'selected' : '' }}>Draft (Konsep)</option>
                                        <option value="published" {{ old('status', $news->status) == 'published' ? 'selected' : '' }}>Published (Terbit)</option>
                                        <option value="archived" {{ old('status', $news->status) == 'archived' ? 'selected' : '' }}>Archived (Arsip)</option>
                                    </select>
                                    <span class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 text-slate-500 pointer-events-none text-[20px]">expand_more</span>
                                </div>
                            </label>

                            <label class="flex flex-col gap-2">
                                <span class="text-slate-900 dark:text-white text-sm font-semibold">Kategori</span>
                                <div class="relative">
                                    <select name="category" class="form-select w-full rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-900 dark:text-white h-11 pl-4 pr-10 focus:ring-primary/50 focus:border-primary appearance-none cursor-pointer" required>
                                        <option disabled selected value="">Pilih Kategori</option>
                                        <option value="akademik" {{ old('category', $news->category) == 'akademik' ? 'selected' : '' }}>Akademik</option>
                                        <option value="kegiatan" {{ old('category', $news->category) == 'kegiatan' ? 'selected' : '' }}>Kegiatan Sekolah</option>
                                        <option value="prestasi" {{ old('category', $news->category) == 'prestasi' ? 'selected' : '' }}>Prestasi</option>
                                        <option value="pengumuman" {{ old('category', $news->category) == 'pengumuman' ? 'selected' : '' }}>Pengumuman Penting</option>
                                    </select>
                                    <span class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 text-slate-500 pointer-events-none text-[20px]">expand_more</span>
                                </div>
                            </label>

                            <label class="flex flex-col gap-2">
                                <span class="text-slate-900 dark:text-white text-sm font-semibold">Tanggal</span>
                                <div class="flex w-full items-stretch rounded-lg h-11 border border-slate-200 dark:border-slate-700 overflow-hidden focus-within:ring-2 focus-within:ring-primary/50 focus-within:border-primary bg-white dark:bg-slate-800">
                                    <div class="text-slate-500 flex items-center justify-center pl-3">
                                        <span class="material-symbols-outlined text-[20px]">calendar_today</span>
                                    </div>
                                    <input name="published_at" type="datetime-local" value="{{ old('published_at', $news->published_at ? $news->published_at->format('Y-m-d\TH:i') : now()->format('Y-m-d\TH:i')) }}" class="form-input flex w-full min-w-0 flex-1 border-none bg-transparent h-full text-slate-900 dark:text-white focus:outline-0 focus:ring-0 px-3 text-sm" />
                                </div>
                            </label>
                        </div>
                    </div>

                    <!-- Thumbnail Upload -->
                    <div class="bg-surface-light dark:bg-surface-dark rounded-xl border border-border-light dark:border-border-dark shadow-sm p-5 flex flex-col gap-4">
                        <h3 class="text-slate-900 dark:text-white text-lg font-bold">Gambar Unggulan</h3>
                        <div class="flex flex-col gap-4">
                            <div id="image-preview-container" class="{{ old('thumbnail', $news->thumbnail) ? '' : 'hidden' }} relative w-full aspect-video rounded-xl overflow-hidden border border-slate-200 dark:border-slate-700 bg-slate-100 dark:bg-slate-800">
                                <img id="image-preview" src="{{ old('thumbnail', $news->thumbnail) ? asset($news->thumbnail) : '' }}" class="w-full h-full object-cover">
                                <button type="button" onclick="removeImage()" class="absolute top-2 right-2 size-8 bg-red-500 text-white rounded-full flex items-center justify-center shadow-lg hover:bg-red-600 transition-colors">
                                    <span class="material-symbols-outlined text-[18px]">close</span>
                                </button>
                            </div>
                            
                            <label id="upload-label" class="{{ old('thumbnail', $news->thumbnail) ? 'hidden' : '' }} flex flex-col items-center justify-center w-full h-40 border-2 border-dashed border-slate-300 dark:border-slate-600 rounded-xl cursor-pointer bg-slate-50 dark:bg-slate-800/50 hover:bg-slate-100 dark:hover:bg-slate-800 transition-all group">
                                <div class="flex flex-col items-center justify-center pt-5 pb-6">
                                    <span class="material-symbols-outlined text-slate-400 group-hover:text-primary transition-colors text-[32px] mb-2">image</span>
                                    <p class="text-xs text-slate-500 dark:text-slate-400">Klik untuk upload thumbnail</p>
                                    <p class="text-[10px] text-slate-400 mt-1">PNG, JPG up to 2MB</p>
                                </div>
                                <input name="thumbnail" id="thumbnail-input" type="file" class="hidden" accept="image/*" onchange="previewThumbnail(this)" />
                            </label>
                        </div>
                    </div>

                    <!-- Tags -->
                    <div class="bg-surface-light dark:bg-surface-dark rounded-xl border border-border-light dark:border-border-dark shadow-sm p-5 flex flex-col gap-4">
                        <h3 class="text-slate-900 dark:text-white text-lg font-bold">Tags</h3>
                        <div class="flex flex-col gap-3">
                            <div class="relative group">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                                    <span class="material-symbols-outlined text-[18px]">sell</span>
                                </div>
                                <input name="tags" value="{{ old('tags', is_array($news->tags) ? implode(', ', $news->tags) : (is_string($news->tags) ? $news->tags : '')) }}" 
                                       class="form-input w-full pl-10 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-900 dark:text-white h-11 text-sm focus:ring-primary/50 focus:border-primary placeholder:text-slate-400" 
                                       placeholder="Tambah tag (pisahkan koma)..." />
                            </div>
                            <p class="text-[10px] text-slate-500 leading-relaxed px-1">Gunakan koma untuk memisahkan antar tag. Contoh: prestasi, lomba, osn</p>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <script>
        function previewThumbnail(input) {
            const preview = document.getElementById('image-preview');
            const container = document.getElementById('image-preview-container');
            const label = document.getElementById('upload-label');
            
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    container.classList.remove('hidden');
                    label.classList.add('hidden');
                }
                reader.readAsDataURL(input.files[0]);
            }
        }

        function removeImage() {
            const input = document.getElementById('thumbnail-input');
            const preview = document.getElementById('image-preview');
            const container = document.getElementById('image-preview-container');
            const label = document.getElementById('upload-label');
            
            input.value = '';
            preview.src = '';
            container.classList.add('hidden');
            label.classList.remove('hidden');
        }
    </script>
@endsection