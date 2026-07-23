@extends('layouts.admin')

@section('title', 'Panel Admin - Kelola Tim')

@section('content')
<section class="py-20 relative bg-grid-pattern dark:bg-grid-pattern bg-grid-pattern-light">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            
            <!-- Left Sidebar Navigation -->
            <div class="col-span-1 lg:col-span-3">
                @include('dashboard.partials.sidebar')
            </div>

            <!-- Right Main Panel -->
            <div class="col-span-1 lg:col-span-9 space-y-8 animate-fade-in-up">

                <!-- Header -->
                <div>
                    <h2 class="text-3xl font-extrabold text-slate-100 dark:text-slate-100 uppercase">Kelola Anggota Tim</h2>
                    <p class="text-xs text-brand-light-grey mt-1">Tambahkan atau hapus anggota tim yang akan tampil di slider beranda.</p>
                </div>

                <!-- Flash Message -->
                @if(session('success'))
                    <div class="flex items-center gap-3 px-5 py-3 rounded-xl bg-green-500/10 border border-green-500/30 text-green-400 text-xs font-semibold">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        {{ session('success') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="flex items-start gap-3 px-5 py-3 rounded-xl bg-red-500/10 border border-red-500/30 text-red-400 text-xs font-semibold">
                        <svg class="w-4 h-4 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <ul class="list-disc ml-2 space-y-0.5">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- Add Member Form Card -->
                <div class="glass-card dark:glass-card glass-card-light rounded-xl border border-slate-800/80 p-6 bg-black/35 shadow-lg relative overflow-hidden">
                    <div class="absolute -top-10 -right-10 w-24 h-24 bg-brand-red/10 rounded-full blur-2xl pointer-events-none"></div>
                    <h3 class="text-sm font-bold text-slate-100 uppercase tracking-wider mb-5 flex items-center gap-2">
                        <svg class="w-4 h-4 text-brand-red" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path></svg>
                        Tambah Anggota Baru
                    </h3>

                    <form method="POST" action="{{ route('admin.team.store') }}" enctype="multipart/form-data" class="space-y-4" id="add-team-form">
                        @csrf

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <!-- Nama -->
                            <div>
                                <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-1.5">Nama Lengkap *</label>
                                <input type="text" name="name" placeholder="Contoh: Dimes, Viki, dll" required
                                    class="w-full px-4 py-2.5 rounded-lg bg-slate-900 border border-slate-700 text-white text-xs focus:outline-none focus:border-brand-red transition placeholder-slate-650"
                                    value="{{ old('name') }}">
                            </div>

                            <!-- Posisi/Jabatan -->
                            <div>
                                <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-1.5">Jabatan / Posisi *</label>
                                <input type="text" name="position" placeholder="Contoh: Lead Engineer, Project Manager, dll" required
                                    class="w-full px-4 py-2.5 rounded-lg bg-slate-900 border border-slate-700 text-white text-xs focus:outline-none focus:border-brand-red transition placeholder-slate-650"
                                    value="{{ old('position') }}">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <!-- Urutan -->
                            <div>
                                <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-1.5">Urutan Tampil (Order)</label>
                                <input type="number" name="order" placeholder="0" min="0" value="{{ old('order', 0) }}"
                                    class="w-full px-4 py-2.5 rounded-lg bg-slate-900 border border-slate-700 text-white text-xs focus:outline-none focus:border-brand-red transition">
                            </div>

                            <!-- Status Aktif -->
                            <div class="flex items-center pt-8">
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox" name="is_active" id="is_active" value="1" class="sr-only peer" checked>
                                    <div class="w-10 h-5 bg-slate-700 peer-focus:outline-none rounded-full relative peer peer-checked:after:translate-x-[20px] after:content-[''] after:absolute after:top-0.5 after:left-[2px] after:bg-white after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-brand-red"></div>
                                </label>
                                <label for="is_active" class="text-xs text-slate-300 ml-3 cursor-pointer">Tampilkan di Halaman Utama</label>
                            </div>
                        </div>

                        <!-- Deskripsi Singkat -->
                        <div>
                            <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-1.5">Deskripsi Singkat / Keahlian (Opsional)</label>
                            <textarea name="description" placeholder="Deskripsi singkat tugas atau keahlian anggota tim..." rows="2"
                                class="w-full px-4 py-2.5 rounded-lg bg-slate-900 border border-slate-700 text-white text-xs focus:outline-none focus:border-brand-red transition placeholder-slate-650">{{ old('description') }}</textarea>
                        </div>

                        <!-- Drop Zone Foto -->
                        <div>
                            <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-1.5">Foto Profil (Opsional)</label>
                            <div 
                                id="drop-zone"
                                class="relative border-2 border-dashed border-slate-700 hover:border-brand-red rounded-xl p-6 text-center cursor-pointer transition-colors group"
                                onclick="document.getElementById('photo-input').click()"
                            >
                                <!-- Preview -->
                                <img id="photo-preview" src="" alt="Preview" class="hidden mx-auto max-h-24 mb-3 object-contain rounded-full border border-slate-700">
                                
                                <!-- Placeholder icon -->
                                <div id="drop-placeholder">
                                    <svg class="w-8 h-8 text-slate-600 group-hover:text-brand-red mx-auto mb-2 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0zm6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    <p class="text-slate-400 text-[11px] font-semibold">Klik atau drag & drop foto anggota</p>
                                    <p class="text-slate-650 text-[9px] mt-0.5">PNG, JPG, WEBP — maks. 5 MB. (Akan dikompresi otomatis)</p>
                                </div>

                                <input type="file" name="photo" id="photo-input" accept="image/*" class="hidden">
                            </div>
                        </div>

                        <button type="submit" id="submit-btn" class="px-6 py-2.5 rounded-lg bg-brand-red hover:bg-red-700 text-white text-xs font-bold uppercase tracking-wider transition flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                            Tambah Anggota
                        </button>
                    </form>
                </div>

                <!-- Team Members Grid -->
                <div class="glass-card dark:glass-card glass-card-light rounded-xl border border-slate-800/80 p-6 bg-black/35 shadow-lg">
                    <h3 class="text-sm font-bold text-slate-100 uppercase tracking-wider mb-5 flex items-center gap-2 justify-between">
                        <span class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-brand-red" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                            Anggota Tim Tersimpan
                        </span>
                        <span class="text-[10px] font-normal text-brand-light-grey bg-slate-800/60 px-2 py-1 rounded-full">{{ $members->count() }} orang</span>
                    </h3>

                    @if($members->isEmpty())
                        <div class="text-center py-16">
                            <svg class="w-12 h-12 text-slate-700 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857"></path></svg>
                            <p class="text-slate-500 text-xs">Belum ada anggota tim khusus yang ditambahkan di database. Halaman utama menggunakan data fallback default.</p>
                        </div>
                    @else
                        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4">
                            @foreach($members as $member)
                                <div class="group relative rounded-xl border border-slate-800/60 bg-slate-900/50 p-4 flex flex-col justify-between gap-3 hover:border-brand-red/50 transition">
                                    <!-- Status badge -->
                                    <span class="absolute top-2 right-2 text-[9px] px-1.5 py-0.5 rounded-full font-bold uppercase tracking-wider
                                        {{ $member->is_active ? 'bg-green-500/20 text-green-400 border border-green-500/30' : 'bg-slate-700/60 text-slate-500 border border-slate-700' }}">
                                        {{ $member->is_active ? 'Aktif' : 'Hidden' }}
                                    </span>

                                    <!-- Member photo -->
                                    <div class="flex items-center gap-3 pt-2">
                                        <div class="w-12 h-12 rounded-full bg-slate-800 overflow-hidden shrink-0 flex items-center justify-center border border-slate-700">
                                            @if($member->photo_path)
                                                <img src="{{ Storage::disk('public')->url($member->photo_path) }}" 
                                                     alt="{{ $member->name }}"
                                                     class="w-full h-full object-cover">
                                            @else
                                                <span class="text-base font-extrabold text-brand-red">{{ strtoupper(substr($member->name, 0, 2)) }}</span>
                                            @endif
                                        </div>
                                        <div>
                                            <h4 class="text-xs font-bold text-slate-200 truncate max-w-[120px]">{{ $member->name }}</h4>
                                            <p class="text-[10px] text-brand-red tracking-wider font-semibold uppercase">{{ $member->position }}</p>
                                        </div>
                                    </div>

                                    <!-- Short desc -->
                                    <p class="text-[10px] text-slate-450 line-clamp-2 h-8 leading-relaxed italic">
                                        {{ $member->description ?: '— Tidak ada deskripsi —' }}
                                    </p>

                                    <!-- Order & Actions -->
                                    <div class="flex items-center justify-between border-t border-slate-800/60 pt-3">
                                        <span class="text-[9px] text-slate-650">Urutan: {{ $member->order }}</span>
                                        <div class="flex items-center gap-1.5">
                                            <!-- Edit button -->
                                            <button type="button"
                                                onclick="openEditMemberModal({{ json_encode(['id' => $member->id, 'name' => $member->name, 'position' => $member->position, 'description' => $member->description ?? '', 'order' => $member->order, 'is_active' => $member->is_active, 'photo_url' => $member->photo_path ? Storage::disk('public')->url($member->photo_path) : null]) }})"
                                                class="px-2.5 py-1 rounded text-[9px] font-bold uppercase tracking-wider border border-slate-700 text-slate-400 hover:border-brand-red/60 hover:text-brand-red hover:bg-brand-red/10 transition flex items-center gap-1">
                                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                                Edit
                                            </button>
                                            <!-- Delete button -->
                                            <form method="POST" action="{{ route('admin.team.destroy', $member->id) }}"
                                                  onsubmit="return confirm('Hapus {{ $member->name }} dari anggota tim?')"
                                                  class="inline-block">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="px-2.5 py-1 rounded text-[9px] font-bold uppercase tracking-wider border border-slate-700 text-slate-500 hover:border-red-650 hover:text-red-500 hover:bg-red-950/20 transition flex items-center gap-1">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

            </div>
        </div>
    </div>
</section>

<!-- Edit Member Modal -->
<dialog id="edit-member-modal" class="rounded-2xl border border-slate-700 bg-slate-950 shadow-2xl p-0 w-full max-w-lg backdrop:bg-black/60 backdrop:backdrop-blur-sm">
    <div class="p-6 space-y-5">
        <div class="flex items-center justify-between mb-1">
            <h3 class="text-sm font-bold text-slate-100 uppercase tracking-wider flex items-center gap-2">
                <svg class="w-4 h-4 text-brand-red" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                Edit Anggota Tim
            </h3>
            <button onclick="document.getElementById('edit-member-modal').close()" class="text-slate-500 hover:text-slate-200 transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>

        <form method="POST" id="edit-member-form" action="" enctype="multipart/form-data" class="space-y-4">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-1.5">Nama Lengkap *</label>
                    <input type="text" name="name" id="edit-member-name" required
                        class="w-full px-4 py-2.5 rounded-lg bg-slate-900 border border-slate-700 text-white text-xs focus:outline-none focus:border-brand-red transition">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-1.5">Jabatan / Posisi *</label>
                    <input type="text" name="position" id="edit-member-position" required
                        class="w-full px-4 py-2.5 rounded-lg bg-slate-900 border border-slate-700 text-white text-xs focus:outline-none focus:border-brand-red transition">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-1.5">Urutan (Order)</label>
                    <input type="number" name="order" id="edit-member-order" min="0"
                        class="w-full px-4 py-2.5 rounded-lg bg-slate-900 border border-slate-700 text-white text-xs focus:outline-none focus:border-brand-red transition">
                </div>
                <div class="flex items-center pt-7">
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" name="is_active" id="edit-member-active" value="1" class="sr-only peer">
                        <div class="w-10 h-5 bg-slate-700 peer-focus:outline-none rounded-full relative peer peer-checked:after:translate-x-[20px] after:content-[''] after:absolute after:top-0.5 after:left-[2px] after:bg-white after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-brand-red"></div>
                    </label>
                    <label for="edit-member-active" class="text-xs text-slate-300 ml-3 cursor-pointer">Tampilkan di Halaman Utama</label>
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-1.5">Deskripsi Singkat (Opsional)</label>
                <textarea name="description" id="edit-member-description" rows="2"
                    class="w-full px-4 py-2.5 rounded-lg bg-slate-900 border border-slate-700 text-white text-xs focus:outline-none focus:border-brand-red transition placeholder-slate-650"></textarea>
            </div>

            <!-- Foto -->
            <div>
                <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-1.5">Ganti Foto Profil (Opsional)</label>
                <div id="edit-drop-zone"
                    class="relative border-2 border-dashed border-slate-700 hover:border-brand-red rounded-xl p-5 text-center cursor-pointer transition-colors group"
                    onclick="document.getElementById('edit-photo-input').click()">
                    <img id="edit-photo-preview" src="" alt="Preview" class="hidden mx-auto max-h-20 mb-2 object-contain rounded-full border border-slate-700">
                    <div id="edit-drop-placeholder">
                        <svg class="w-7 h-7 text-slate-600 group-hover:text-brand-red mx-auto mb-1 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0zm6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <p class="text-slate-400 text-[11px] font-semibold">Klik atau drag foto baru (biarkan kosong untuk tetap pakai foto lama)</p>
                    </div>
                    <input type="file" name="photo" id="edit-photo-input" accept="image/*" class="hidden">
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 pt-2 border-t border-slate-800">
                <button type="button" onclick="document.getElementById('edit-member-modal').close()"
                    class="px-5 py-2 rounded-lg border border-slate-700 text-slate-400 text-xs font-bold uppercase tracking-wider hover:border-slate-500 transition">
                    Batal
                </button>
                <button type="submit"
                    class="px-6 py-2.5 rounded-lg bg-brand-red hover:bg-red-700 text-white text-xs font-bold uppercase tracking-wider transition flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</dialog>

<script>
// Drag & Drop + Preview untuk Foto
const dropZone = document.getElementById('drop-zone');
const photoInput = document.getElementById('photo-input');
const photoPreview = document.getElementById('photo-preview');
const dropPlaceholder = document.getElementById('drop-placeholder');

function showPreview(file) {
    if (!file || !file.type.startsWith('image/')) return;
    if (file.size > 5242880) {
        alert("Ukuran file terlalu besar! Maksimal 5 MB.");
        photoInput.value = "";
        photoPreview.classList.add('hidden');
        dropPlaceholder.classList.remove('hidden');
        return;
    }
    const reader = new FileReader();
    reader.onload = (e) => {
        photoPreview.src = e.target.result;
        photoPreview.classList.remove('hidden');
        dropPlaceholder.classList.add('hidden');
    };
    reader.readAsDataURL(file);
}

photoInput.addEventListener('change', () => {
    if (photoInput.files.length) showPreview(photoInput.files[0]);
});

dropZone.addEventListener('dragover', (e) => {
    e.preventDefault();
    dropZone.classList.add('border-brand-red', 'bg-brand-red/5');
});

dropZone.addEventListener('dragleave', () => {
    dropZone.classList.remove('border-brand-red', 'bg-brand-red/5');
});

dropZone.addEventListener('drop', (e) => {
    e.preventDefault();
    dropZone.classList.remove('border-brand-red', 'bg-brand-red/5');
    const file = e.dataTransfer.files[0];
    if (file) {
        const dt = new DataTransfer();
        dt.items.add(file);
        photoInput.files = dt.files;
        showPreview(file);
    }
});

// ─── Edit Member Modal ────────────────────────────────────────────
const editModal       = document.getElementById('edit-member-modal');
const editForm        = document.getElementById('edit-member-form');
const editPhotoInput  = document.getElementById('edit-photo-input');
const editPhotoPreview= document.getElementById('edit-photo-preview');
const editDropPlaceholder = document.getElementById('edit-drop-placeholder');
const editDropZone    = document.getElementById('edit-drop-zone');

function openEditMemberModal(member) {
    // Set form action
    editForm.action = `/admin/team/${member.id}`;
    // Fill in fields
    document.getElementById('edit-member-name').value        = member.name;
    document.getElementById('edit-member-position').value    = member.position;
    document.getElementById('edit-member-description').value = member.description || '';
    document.getElementById('edit-member-order').value       = member.order;
    document.getElementById('edit-member-active').checked    = !!member.is_active;

    // Show existing photo if present
    if (member.photo_url) {
        editPhotoPreview.src = member.photo_url;
        editPhotoPreview.classList.remove('hidden');
        editDropPlaceholder.classList.add('hidden');
    } else {
        editPhotoPreview.src = '';
        editPhotoPreview.classList.add('hidden');
        editDropPlaceholder.classList.remove('hidden');
    }

    // Reset photo input
    editPhotoInput.value = '';
    editModal.showModal();
}

// Edit photo preview on file select
editPhotoInput.addEventListener('change', () => {
    if (editPhotoInput.files.length) {
        const reader = new FileReader();
        reader.onload = (e) => {
            editPhotoPreview.src = e.target.result;
            editPhotoPreview.classList.remove('hidden');
            editDropPlaceholder.classList.add('hidden');
        };
        reader.readAsDataURL(editPhotoInput.files[0]);
    }
});

// Drag & drop for edit photo
editDropZone.addEventListener('dragover', (e) => {
    e.preventDefault();
    editDropZone.classList.add('border-brand-red', 'bg-brand-red/5');
});
editDropZone.addEventListener('dragleave', () => {
    editDropZone.classList.remove('border-brand-red', 'bg-brand-red/5');
});
editDropZone.addEventListener('drop', (e) => {
    e.preventDefault();
    editDropZone.classList.remove('border-brand-red', 'bg-brand-red/5');
    const file = e.dataTransfer.files[0];
    if (file && file.type.startsWith('image/')) {
        const dt = new DataTransfer();
        dt.items.add(file);
        editPhotoInput.files = dt.files;
        const reader = new FileReader();
        reader.onload = (ev) => {
            editPhotoPreview.src = ev.target.result;
            editPhotoPreview.classList.remove('hidden');
            editDropPlaceholder.classList.add('hidden');
        };
        reader.readAsDataURL(file);
    }
});
</script>
@endsection
