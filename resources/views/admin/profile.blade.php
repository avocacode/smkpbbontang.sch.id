@extends('layouts.admin')

@section('content')
<div class="max-w-6xl mx-auto space-y-8">
    <!-- Breadcrumbs -->
    <div class="flex flex-wrap items-center gap-2">
        <a class="text-slate-500 hover:text-primary dark:text-slate-400 text-sm font-medium leading-normal flex items-center gap-1" href="{{ route('admin.dashboard') }}">
            <span class="material-symbols-outlined text-[18px]">dashboard</span>
            Dashboard
        </a>
        <span class="material-symbols-outlined text-slate-500 dark:text-slate-500 text-[16px]">chevron_right</span>
        <span class="text-slate-900 dark:text-white text-sm font-medium leading-normal">Edit Profile</span>
    </div>

    <!-- Page Header -->
    <div class="flex flex-wrap justify-between items-center gap-4">
        <div class="flex flex-col gap-1">
            <h1 class="text-slate-900 dark:text-white text-3xl md:text-4xl font-bold leading-tight tracking-tight">Edit Profile</h1>
            <p class="text-slate-500 dark:text-slate-400 text-base font-normal leading-normal">Update informasi profil dan kata sandi akun Anda.</p>
        </div>
    </div>

    @if(session('success'))
    <div class="bg-green-50 border border-green-200 text-green-600 px-4 py-3 rounded-lg text-sm mb-4">
        {{ session('success') }}
    </div>
    @endif

    <form action="{{ route('admin.profile.update') }}" method="POST" enctype="multipart/form-data" class="flex flex-col gap-6">
        @csrf
        @method('PUT')

        <!-- Main Content Card -->
        <div class="bg-surface-light dark:bg-surface-dark border border-border-light dark:border-border-dark rounded-xl shadow-sm overflow-hidden p-6 space-y-6">
            <!-- Profile Photo -->
            <div class="space-y-2">
                <label class="block text-sm font-medium text-slate-700 dark:text-slate-200">Profile Photo</label>
                <div class="flex items-center gap-4">
                    <div class="shrink-0">
                        @if($user->photo)
                            <img class="h-16 w-16 object-cover rounded-full" src="{{ asset($user->photo) }}" alt="Current profile photo" />
                        @else
                            <span class="inline-block h-16 w-16 overflow-hidden rounded-full bg-slate-100 dark:bg-slate-800">
                                <svg class="h-full w-full text-slate-300" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M24 20.993V24H0v-2.996A14.977 14.977 0 0112.004 15c4.904 0 9.26 2.354 11.996 5.993zM16.002 8.999a4 4 0 11-8 0 4 4 0 018 0z" />
                                </svg>
                            </span>
                        @endif
                    </div>
                    <div>
                        <input type="file" name="photo" class="block w-full text-sm text-slate-500
                            file:mr-4 file:py-2 file:px-4
                            file:rounded-full file:border-0
                            file:text-sm file:font-semibold
                            file:bg-primary/10 file:text-primary
                            hover:file:bg-primary/20
                        "/>
                        <p class="mt-1 text-xs text-slate-500">JPG, GIF or PNG. Max size 2MB.</p>
                        @error('photo')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Name -->
                <div class="space-y-2">
                    <label for="name" class="block text-sm font-medium text-slate-700 dark:text-slate-200">Name</label>
                    <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}" class="w-full rounded-lg border-slate-200 dark:border-slate-700 dark:bg-slate-800 dark:text-white focus:border-primary focus:ring-primary">
                    @error('name')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Email -->
                <div class="space-y-2">
                    <label for="email" class="block text-sm font-medium text-slate-700 dark:text-slate-200">Email</label>
                    <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}" class="w-full rounded-lg border-slate-200 dark:border-slate-700 dark:bg-slate-800 dark:text-white focus:border-primary focus:ring-primary">
                    @error('email')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- New Password -->
                <div class="space-y-2">
                    <label for="password" class="block text-sm font-medium text-slate-700 dark:text-slate-200">New Password</label>
                    <input type="password" name="password" id="password" class="w-full rounded-lg border-slate-200 dark:border-slate-700 dark:bg-slate-800 dark:text-white focus:border-primary focus:ring-primary">
                    <p class="text-xs text-slate-500">Leave blank to keep current password.</p>
                    @error('password')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Confirm Password -->
                <div class="space-y-2">
                    <label for="password_confirmation" class="block text-sm font-medium text-slate-700 dark:text-slate-200">Confirm Password</label>
                    <input type="password" name="password_confirmation" id="password_confirmation" class="w-full rounded-lg border-slate-200 dark:border-slate-700 dark:bg-slate-800 dark:text-white focus:border-primary focus:ring-primary">
                </div>
            </div>
        </div>



        <!-- Action Buttons -->
        <div class="flex flex-wrap justify-end gap-3">
            <a href="{{ route('admin.dashboard') }}" class="flex min-w-[84px] cursor-pointer items-center justify-center overflow-hidden rounded-lg h-10 px-4 bg-white dark:bg-slate-800 text-slate-900 dark:text-white text-sm font-bold leading-normal tracking-[0.015em] border border-slate-200 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors">
                <span class="truncate">Batal</span>
            </a>
            <button type="submit" class="flex min-w-[84px] cursor-pointer items-center justify-center overflow-hidden rounded-lg h-10 px-4 bg-primary text-white text-sm font-bold leading-normal tracking-[0.015em] hover:bg-primary-hover transition-colors shadow-sm">
                <span class="material-symbols-outlined text-[20px] mr-2">save</span>
                <span class="truncate">Simpan Perubahan</span>
            </button>
        </div>
    </form>
</div>
@endsection
