@extends('layouts.admin')

@section('content')
<div class="max-w-7xl mx-auto flex flex-col gap-6">
    <!-- Breadcrumbs -->
    <div class="flex flex-wrap items-center gap-2">
        <a class="text-slate-500 hover:text-primary dark:text-slate-400 text-sm font-medium leading-normal flex items-center gap-1" href="{{ route('admin.dashboard') }}">
            <span class="material-symbols-outlined text-[18px]">dashboard</span>
            Dashboard
        </a>
        <span class="material-symbols-outlined text-slate-500 dark:text-slate-500 text-[16px]">chevron_right</span>
        <span class="text-slate-900 dark:text-white text-sm font-medium leading-normal">Kontak & Lokasi</span>
    </div>

    <!-- Page Header -->
    <div class="flex flex-wrap justify-between items-center gap-4">
        <div class="flex flex-col gap-1">
            <h1 class="text-slate-900 dark:text-white text-3xl md:text-4xl font-bold leading-tight tracking-tight">Kontak & Lokasi</h1>
            <p class="text-slate-500 dark:text-slate-400 text-base font-normal leading-normal">Atur informasi kontak, sosial media, dan lokasi sekolah.</p>
        </div>
    </div>

    @if(session('success'))
        <div class="p-4 bg-green-50 text-green-700 rounded-lg flex items-center gap-2">
            <span class="material-symbols-outlined">check_circle</span>
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('admin.contact.update') }}" method="POST" class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        @csrf
        @method('PUT')

        <!-- Contact Info -->
        <div class="bg-white dark:bg-surface-dark rounded-xl border border-border-light dark:border-border-dark shadow-sm p-6 flex flex-col gap-6">
            <h3 class="font-bold text-lg text-slate-900 dark:text-white flex items-center gap-2">
                <span class="material-symbols-outlined text-primary">contact_support</span>
                Informasi Kontak
            </h3>

            <div>
                <label class="block text-sm font-semibold text-slate-900 dark:text-white mb-2">Alamat Lengkap</label>
                <textarea name="address" rows="3" class="w-full rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white focus:ring-primary focus:border-primary">{{ old('address', $contact->address ?? '') }}</textarea>
                @error('address') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-900 dark:text-white mb-2">Nomor Telepon / WhatsApp</label>
                <input type="text" name="phone" value="{{ old('phone', $contact->phone ?? '') }}" class="w-full rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white focus:ring-primary focus:border-primary" placeholder="Contoh: (021) 123-4567 / 0812-3456-7890">
                @error('phone') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-900 dark:text-white mb-2">Email Resmi</label>
                <input type="email" name="email" value="{{ old('email', $contact->email ?? '') }}" class="w-full rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white focus:ring-primary focus:border-primary">
                @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
        </div>

        <!-- Social Media -->
        <div class="bg-white dark:bg-surface-dark rounded-xl border border-border-light dark:border-border-dark shadow-sm p-6 flex flex-col gap-6">
            <h3 class="font-bold text-lg text-slate-900 dark:text-white flex items-center gap-2">
                <span class="material-symbols-outlined text-primary">share</span>
                Media Sosial
            </h3>

            <div>
                <label class="block text-sm font-semibold text-slate-900 dark:text-white mb-2">Instagram URL</label>
                <input type="url" name="instagram_url" value="{{ old('instagram_url', $contact->instagram_url ?? '') }}" class="w-full rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white focus:ring-primary focus:border-primary" placeholder="https://instagram.com/...">
                @error('instagram_url') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-900 dark:text-white mb-2">YouTube URL</label>
                <input type="url" name="youtube_url" value="{{ old('youtube_url', $contact->youtube_url ?? '') }}" class="w-full rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white focus:ring-primary focus:border-primary" placeholder="https://youtube.com/...">
                @error('youtube_url') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-900 dark:text-white mb-2">Facebook URL</label>
                <input type="url" name="facebook_url" value="{{ old('facebook_url', $contact->facebook_url ?? '') }}" class="w-full rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white focus:ring-primary focus:border-primary" placeholder="https://facebook.com/...">
                @error('facebook_url') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
        </div>

        <!-- Maps Embed -->
        <div class="lg:col-span-2 bg-white dark:bg-surface-dark rounded-xl border border-border-light dark:border-border-dark shadow-sm p-6 flex flex-col gap-6">
            <h3 class="font-bold text-lg text-slate-900 dark:text-white flex items-center gap-2">
                <span class="material-symbols-outlined text-primary">map</span>
                Google Maps Embed
            </h3>

            <div>
                <label class="block text-sm font-semibold text-slate-900 dark:text-white mb-2">Embed URL (src)</label>
                <textarea name="maps_embed_url" rows="3" class="w-full rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white focus:ring-primary focus:border-primary" placeholder="Tempel URL dari src iframe Google Maps disini...">{{ old('maps_embed_url', $contact->maps_embed_url ?? '') }}</textarea>
                <p class="text-xs text-slate-500 mt-1">Hanya masukkan URL yang ada di dalam atribut <code>src="..."</code> pada kode embed Google Maps.</p>
                @error('maps_embed_url') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
             @if(isset($contact->maps_embed_url))
                <div class="rounded-lg overflow-hidden border border-slate-200 dark:border-slate-700 h-64">
                    <iframe src="{{ $contact->maps_embed_url }}" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
                </div>
            @endif
        </div>

        <div class="lg:col-span-2 flex justify-end">
            <button type="submit" class="bg-primary hover:bg-primary-hover text-white px-8 py-3 rounded-lg font-bold transition-all shadow-lg shadow-primary/20">
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>
@endsection
