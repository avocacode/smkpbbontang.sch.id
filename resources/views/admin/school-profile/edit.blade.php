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
        <span class="text-slate-900 dark:text-white text-sm font-medium leading-normal">Profil Sekolah</span>
    </div>

    <!-- Page Header -->
    <div class="flex flex-wrap justify-between items-center gap-4">
        <div class="flex flex-col gap-1">
            <h1 class="text-slate-900 dark:text-white text-3xl md:text-4xl font-bold leading-tight tracking-tight">Profil Sekolah</h1>
            <p class="text-slate-500 dark:text-slate-400 text-base font-normal leading-normal">Atur informasi profil, visi, misi, dan pimpinan sekolah.</p>
        </div>
    </div>

    <!-- Peringatan Sukses/Error -->
    @if(session('success'))
        <div class="p-4 bg-green-50 text-green-700 rounded-lg flex items-center gap-2">
            <span class="material-symbols-outlined">check_circle</span>
            {{ session('success') }}
        </div>
    @endif

    <!-- Form Profil -->
    <div class="bg-white dark:bg-surface-dark rounded-xl shadow-sm border border-border-light dark:border-border-dark overflow-hidden">
        <div class="p-6 border-b border-border-light dark:border-border-dark">
            <h3 class="font-bold text-lg text-slate-900 dark:text-white">Informasi Umum</h3>
        </div>
        <form action="{{ route('admin.school-profile.update') }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-6">
            @csrf
            @method('PUT')

            <!-- Title -->
            <div>
                <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">Judul Profil</label>
                <input type="text" name="title" value="{{ old('title', $profile->title ?? 'Profil Sekolah') }}" class="w-full rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white focus:ring-primary focus:border-primary">
                @error('title') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <!-- History -->
            <div>
                <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">Sejarah</label>
                <textarea name="history" rows="4" class="w-full rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white focus:ring-primary focus:border-primary">{{ old('history', $profile->history ?? '') }}</textarea>
                @error('history') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="grid md:grid-cols-2 gap-6">
                <!-- Vision -->
                <div>
                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">Visi</label>
                    <textarea name="vision" rows="4" class="w-full rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white focus:ring-primary focus:border-primary">{{ old('vision', $profile->vision ?? '') }}</textarea>
                    @error('vision') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <!-- Mission -->
                <div>
                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">Misi</label>
                    <textarea name="mission" rows="4" class="w-full rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white focus:ring-primary focus:border-primary" placeholder="Tuliskan misi per baris...">{{ old('mission', $profile->mission ?? '') }}</textarea>
                    <p class="text-xs text-slate-500 mt-1">Gunakan baris baru untuk setiap poin misi.</p>
                    @error('mission') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

             <!-- Image -->
             <div>
                <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">Gambar Sampul</label>
                @if(isset($profile->image_url))
                    <div class="mb-2">
                        <img src="{{ asset($profile->image_url) }}" alt="Current Image" class="h-32 rounded-lg object-cover">
                    </div>
                @endif
                <input type="file" name="image" class="w-full text-sm text-slate-500 dark:text-slate-400 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-primary/10 file:text-primary hover:file:bg-primary/20">
                @error('image') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="flex justify-end">
                <button type="submit" class="bg-primary hover:bg-primary-hover text-white px-6 py-2 rounded-lg font-medium transition-colors">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>

    <!-- Daftar Pimpinan -->
    <div class="bg-white dark:bg-surface-dark rounded-xl shadow-sm border border-border-light dark:border-border-dark overflow-hidden">
        <div class="p-6 border-b border-border-light dark:border-border-dark flex justify-between items-center">
            <h3 class="font-bold text-lg text-slate-900 dark:text-white">Pimpinan Sekolah</h3>
            <button onclick="document.getElementById('addLeaderModal').classList.remove('hidden')" class="bg-primary hover:bg-primary-hover text-white px-4 py-2 rounded-lg text-sm font-medium flex items-center gap-2 transition-colors">
                <span class="material-symbols-outlined text-[18px]">add</span>
                Tambah Pimpinan
            </button>
        </div>
        <div class="p-6">
            @if($leaders->isEmpty())
                <div class="text-center py-8 text-slate-500 dark:text-slate-400">
                    Belum ada data pimpinan.
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($leaders as $leader)
                        <div class="bg-slate-50 dark:bg-slate-800 rounded-lg p-4 flex items-center gap-4 relative group">
                            <div class="size-16 rounded-full overflow-hidden bg-slate-200 flex-shrink-0">
                                @if($leader->image_url)
                                    <img src="{{ asset($leader->image_url) }}" alt="{{ $leader->name }}" class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full flex items-center justify-center bg-primary/10 text-primary font-bold text-xl">
                                        {{ substr($leader->name, 0, 1) }}
                                    </div>
                                @endif
                            </div>
                            <div class="flex-1 min-w-0">
                                <h4 class="font-bold text-slate-900 dark:text-white truncate">{{ $leader->name }}</h4>
                                <p class="text-sm text-primary truncate">{{ $leader->role }}</p>
                            </div>
                            <div class="absolute top-2 right-2 opacity-0 group-hover:opacity-100 transition-opacity flex gap-1">
                                <button onclick="editLeader({{ $leader }})" class="p-1 bg-white dark:bg-slate-700 text-amber-500 rounded hover:bg-amber-50 shadow-sm">
                                    <span class="material-symbols-outlined text-[18px]">edit</span>
                                </button>
                                <form action="{{ route('admin.school-leaders.destroy', $leader->id) }}" method="POST" onsubmit="return confirm('Hapus pimpinan ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-1 bg-white dark:bg-slate-700 text-red-500 rounded hover:bg-red-50 shadow-sm">
                                        <span class="material-symbols-outlined text-[18px]">delete</span>
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Modal Tambah/Edit Leader -->
<div id="addLeaderModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true" onclick="closeLeaderModal()"></div>
        <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
        <div class="inline-block align-bottom bg-white dark:bg-surface-dark rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
            <form id="leaderForm" action="{{ route('admin.school-leaders.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="_method" id="leaderMethod" value="POST">
                
                <div class="bg-white dark:bg-surface-dark px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                    <h3 class="text-lg leading-6 font-medium text-slate-900 dark:text-white" id="modalTitle">Tambah Pimpinan</h3>
                    <div class="mt-4 space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Nama Lengkap</label>
                            <input type="text" name="name" id="leaderName" required class="w-full rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Jabatan</label>
                            <input type="text" name="role" id="leaderRole" required class="w-full rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Foto</label>
                            <input type="file" name="image" id="leaderImage" class="w-full text-sm text-slate-500 dark:text-slate-400 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-primary/10 file:text-primary hover:file:bg-primary/20">
                            <p class="text-xs text-slate-500 mt-1">Biarkan kosong jika tidak ingin mengubah foto (saat edit).</p>
                        </div>
                    </div>
                </div>
                <div class="bg-gray-50 dark:bg-slate-800 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                    <button type="submit" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-primary text-base font-medium text-white hover:bg-primary-hover focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary sm:ml-3 sm:w-auto sm:text-sm">
                        Simpan
                    </button>
                    <button type="button" onclick="closeLeaderModal()" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
                        Batal
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function closeLeaderModal() {
        document.getElementById('addLeaderModal').classList.add('hidden');
        document.getElementById('leaderForm').reset();
        document.getElementById('leaderForm').action = "{{ route('admin.school-leaders.store') }}";
        document.getElementById('leaderMethod').value = "POST";
        document.getElementById('modalTitle').innerText = "Tambah Pimpinan";
    }

    function editLeader(leader) {
        document.getElementById('addLeaderModal').classList.remove('hidden');
        document.getElementById('leaderForm').action = "/admin/school-leaders/" + leader.id;
        document.getElementById('leaderMethod').value = "PUT";
        document.getElementById('modalTitle').innerText = "Edit Pimpinan";
        
        document.getElementById('leaderName').value = leader.name;
        document.getElementById('leaderRole').value = leader.role;
    }
</script>
@endsection
