@extends('layouts.admin')

@section('title', 'Panel Admin - Logo Partner')

@section('content')
<section class="py-6 sm:py-12 relative bg-grid-pattern dark:bg-grid-pattern bg-grid-pattern-light">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 sm:gap-8">
            
            <!-- Left Sidebar Navigation -->
            <div class="col-span-1 lg:col-span-3">
                @include('dashboard.partials.sidebar')
            </div>

            <!-- Right Main Panel -->
            <div class="col-span-1 lg:col-span-9 space-y-6 sm:space-y-8 animate-fade-in-up">

                <!-- Header -->
                <div>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-100 dark:text-slate-100 uppercase">Logo Partner & Klien</h2>
                    <p class="text-xs text-brand-light-grey mt-1">Upload logo partner instansi pemerintah dan mitra swasta untuk ditampilkan di beranda.</p>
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

                <!-- Upload Form Card -->
                <div class="glass-card dark:glass-card glass-card-light rounded-xl border border-slate-800/80 p-6 bg-black/35 shadow-lg relative overflow-hidden">
                    <div class="absolute -top-10 -right-10 w-24 h-24 bg-brand-red/10 rounded-full blur-2xl pointer-events-none"></div>
                    <h3 class="text-sm font-bold text-slate-100 uppercase tracking-wider mb-5 flex items-center gap-2">
                        <svg class="w-4 h-4 text-brand-red" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path></svg>
                        Upload Logo Baru
                    </h3>

                    <form method="POST" action="{{ route('admin.partner.store') }}" enctype="multipart/form-data" class="space-y-4" id="upload-partner-form">
                        @csrf

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <!-- Kategori Partner -->
                            <div>
                                <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-1.5">Kategori Mitra *</label>
                                <select name="category" required class="w-full px-4 py-2.5 rounded-lg bg-slate-900 border border-slate-700 text-white text-xs focus:outline-none focus:border-brand-red transition">
                                    <option value="instansi_pemerintah" {{ old('category') == 'instansi_pemerintah' ? 'selected' : '' }}>🏛️ Instansi Pemerintah & BUMN</option>
                                    <option value="mitra_swasta" {{ old('category', 'mitra_swasta') == 'mitra_swasta' ? 'selected' : '' }}>💼 Mitra Swasta & Teknologi</option>
                                </select>
                            </div>

                            <!-- Nama Partner -->
                            <div>
                                <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-1.5">Nama Partner / Instansi</label>
                                <input type="text" name="name" placeholder="Contoh: Dishub Surakarta / PTV Group" 
                                    class="w-full px-4 py-2.5 rounded-lg bg-slate-900 border border-slate-700 text-white text-xs focus:outline-none focus:border-brand-red transition placeholder-slate-600"
                                    value="{{ old('name') }}">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <!-- Teks Subtitle / Label -->
                            <div>
                                <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-1.5">Label / Subtitle (Opsional)</label>
                                <input type="text" name="subtitle" placeholder="Contoh: Dinas Perhubungan Kota Surakarta" 
                                    class="w-full px-4 py-2.5 rounded-lg bg-slate-900 border border-slate-700 text-white text-xs focus:outline-none focus:border-brand-red transition placeholder-slate-600"
                                    value="{{ old('subtitle') }}">
                                <p class="text-[10px] text-slate-500 mt-1">Teks yang tampil di bawah logo (khusus instansi pemerintah).</p>
                            </div>

                            <!-- URL Partner -->
                            <div>
                                <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-1.5">URL Website Partner (Opsional)</label>
                                <input type="url" name="url" placeholder="Contoh: https://dishub.surakarta.go.id" 
                                    class="w-full px-4 py-2.5 rounded-lg bg-slate-900 border border-slate-700 text-white text-xs focus:outline-none focus:border-brand-red transition placeholder-slate-600"
                                    value="{{ old('url') }}">
                            </div>

                            <!-- Urutan -->
                            <div>
                                <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-1.5">Urutan Tampil</label>
                                <input type="number" name="order" placeholder="0" min="0" value="{{ old('order', 0) }}"
                                    class="w-full px-4 py-2.5 rounded-lg bg-slate-900 border border-slate-700 text-white text-xs focus:outline-none focus:border-brand-red transition">
                            </div>
                        </div>

                        <!-- Drop Zone Logo Utama -->
                        <div>
                            <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-1.5">Logo Utama * (misal Logo Dishub / PTV Group)</label>
                            <div 
                                id="drop-zone"
                                class="relative border-2 border-dashed border-slate-700 hover:border-brand-red rounded-xl p-8 text-center cursor-pointer transition-colors group bg-slate-900/30"
                                onclick="document.getElementById('logo-input').click()"
                            >
                                <!-- Preview -->
                                <img id="logo-preview" src="" alt="Preview" class="hidden mx-auto max-h-24 mb-3 object-contain rounded-lg border border-slate-700">
                                
                                <!-- Placeholder icon -->
                                <div id="drop-placeholder">
                                    <svg class="w-10 h-10 text-slate-600 group-hover:text-brand-red mx-auto mb-2 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                    </svg>
                                    <p class="text-slate-400 text-xs font-semibold">Klik atau drag & drop file logo utama</p>
                                    <p class="text-slate-600 text-[10px] mt-1">PNG, JPG, WEBP, SVG — maks. 5 MB</p>
                                </div>

                                <input type="file" name="logo" id="logo-input" accept="image/*" class="hidden" required>
                            </div>
                        </div>

                        <!-- Drop Zone Logo Sekunder (Opsional - Logo Kota) -->
                        <div>
                            <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-1.5">Logo Pendamping / Logo Kota (Opsional - misal Logo Pemkot Surakarta)</label>
                            <div class="p-4 bg-slate-900/60 rounded-xl border border-slate-800 flex items-center gap-4">
                                <div class="flex-1">
                                    <input type="file" name="secondary_logo" accept="image/png,image/jpeg,image/jpg,image/webp,image/svg+xml" 
                                        class="w-full text-slate-300 text-xs bg-slate-950 rounded-lg border border-slate-700 p-2 focus:outline-none focus:border-brand-red">
                                    <p class="text-[10px] text-slate-500 mt-1">Isi jika instansi memerlukan 2 logo berdampingan (misal Logo Dishub + Logo Kota Surakarta).</p>
                                </div>
                            </div>
                        </div>

                        <!-- Status & Aktif -->
                        <div class="flex items-center gap-3 pt-2">
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="checkbox" name="is_active" id="is_active" value="1" class="sr-only peer" checked>
                                <div class="w-10 h-5 bg-slate-700 peer-focus:outline-none rounded-full relative peer peer-checked:after:translate-x-[20px] after:content-[''] after:absolute after:top-0.5 after:left-[2px] after:bg-white after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-brand-red"></div>
                            </label>
                            <label for="is_active" class="text-xs text-slate-300 cursor-pointer">Tampilkan di halaman utama</label>
                        </div>

                        <button type="submit" id="submit-btn" class="px-6 py-2.5 rounded-lg bg-brand-red hover:bg-red-700 text-white text-xs font-bold uppercase tracking-wider transition flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path></svg>
                            Upload Logo Partner
                        </button>
                    </form>
                </div>

                <!-- Logo Grid -->
                <div class="glass-card dark:glass-card glass-card-light rounded-xl border border-slate-800/80 p-6 bg-black/35 shadow-lg">
                    <h3 class="text-sm font-bold text-slate-100 uppercase tracking-wider mb-5 flex items-center gap-2 justify-between">
                        <span class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-brand-red" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                            Daftar Logo Partner Tersimpan
                        </span>
                        <span class="text-[10px] font-normal text-brand-light-grey bg-slate-800/60 px-2 py-1 rounded-full">{{ $logos->count() }} logo</span>
                    </h3>

                    @if($logos->isEmpty())
                        <div class="text-center py-16">
                            <svg class="w-12 h-12 text-slate-700 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            <p class="text-slate-500 text-xs">Belum ada logo partner yang diupload.</p>
                        </div>
                    @else
                        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4">
                            @foreach($logos as $logo)
                                <div class="group relative rounded-xl border border-slate-800/60 bg-slate-900/50 p-4 flex flex-col items-center gap-3 hover:border-brand-red/50 transition">
                                    <!-- Kategori & Status badge -->
                                    <div class="w-full flex items-center justify-between gap-2">
                                        <span class="text-[9px] px-2 py-0.5 rounded-full font-bold uppercase tracking-wider
                                            {{ $logo->category === 'instansi_pemerintah' ? 'bg-blue-500/20 text-blue-400 border border-blue-500/30' : 'bg-purple-500/20 text-purple-300 border border-purple-500/30' }}">
                                            {{ $logo->category === 'instansi_pemerintah' ? '🏛️ Instansi' : '💼 Swasta' }}
                                        </span>
                                        <span class="text-[9px] px-1.5 py-0.5 rounded-full font-bold uppercase tracking-wider
                                            {{ $logo->is_active ? 'bg-green-500/20 text-green-400 border border-green-500/30' : 'bg-slate-700/60 text-slate-500 border border-slate-700' }}">
                                            {{ $logo->is_active ? 'Aktif' : 'Hidden' }}
                                        </span>
                                    </div>

                                    <!-- Logo Image Container -->
                                    <div class="w-full h-24 flex items-center justify-center gap-3 rounded-lg bg-white/5 border border-slate-800/50 p-2 overflow-hidden">
                                        @if($logo->secondary_logo_path)
                                            <!-- Logo Utama -->
                                            <img src="{{ Storage::disk('public')->url($logo->logo_path) }}" 
                                                 alt="{{ $logo->name ?? 'Logo Partner' }}"
                                                 class="max-h-16 max-w-[45%] object-contain">
                                            <span class="text-slate-600 text-xs font-light shrink-0">+</span>
                                            <!-- Logo Sekunder -->
                                            <img src="{{ Storage::disk('public')->url($logo->secondary_logo_path) }}" 
                                                 alt="Logo Sekunder"
                                                 class="max-h-16 max-w-[45%] object-contain">
                                        @else
                                            <!-- Logo Utama Single -->
                                            <img src="{{ Storage::disk('public')->url($logo->logo_path) }}" 
                                                 alt="{{ $logo->name ?? 'Logo Partner' }}"
                                                 class="max-h-18 max-w-full object-contain">
                                        @endif
                                    </div>

                                    <!-- Name & Details -->
                                    <div class="text-center w-full">
                                        <p class="text-xs font-semibold text-slate-200 truncate">{{ $logo->name ?: '—' }}</p>
                                        @if($logo->displayText && $logo->displayText !== $logo->name)
                                            <p class="text-[10px] text-slate-400 font-medium mt-0.5 truncate">{{ $logo->displayText }}</p>
                                        @endif

                                        @if($logo->url)
                                            <a href="{{ $logo->url }}" target="_blank" class="text-[9px] text-brand-red hover:underline block truncate mt-1">{{ $logo->url }}</a>
                                        @endif
                                        <p class="text-[10px] text-slate-600 mt-1">Urutan: {{ $logo->order }}</p>
                                    </div>

                                    <!-- Action buttons (Edit & Delete) -->
                                    <div class="grid grid-cols-2 gap-2 w-full pt-1">
                                        <button type="button" onclick="openEditPartnerModal({{ json_encode($logo) }})"
                                            class="w-full px-2 py-1.5 rounded-lg text-[10px] font-bold uppercase tracking-wider border border-blue-500/30 text-blue-400 hover:bg-blue-500/10 hover:text-blue-300 transition flex items-center justify-center gap-1">
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                            Edit
                                        </button>
                                        <form method="POST" action="{{ route('admin.partner.destroy', $logo->id) }}" 
                                              onsubmit="return confirm('Hapus logo {{ $logo->name ?: 'ini' }}?')"
                                              class="w-full">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" 
                                                class="w-full px-2 py-1.5 rounded-lg text-[10px] font-bold uppercase tracking-wider border border-slate-700 text-slate-500 hover:border-red-600 hover:text-red-500 hover:bg-red-900/20 transition flex items-center justify-center gap-1">
                                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                                Hapus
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
    </div>
</section>

<!-- EDIT PARTNER LOGO MODAL DIALOG -->
<div id="edit-partner-modal" class="fixed inset-0 z-50 hidden bg-black/85 flex items-center justify-center overflow-y-auto py-8 px-4">
    <div class="glass-card rounded-2xl border border-slate-800 max-w-lg w-full p-6 sm:p-8 relative bg-brand-black shadow-2xl my-auto">
        <div class="flex justify-between items-center pb-4 border-b border-slate-800/80 mb-5">
            <h3 class="text-lg font-bold text-slate-100 uppercase">Ubah Logo Partner</h3>
            <button onclick="document.getElementById('edit-partner-modal').classList.add('hidden')" class="text-brand-light-grey hover:text-white">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>

        <form id="edit-partner-form" method="POST" enctype="multipart/form-data" class="space-y-4 text-xs">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block font-bold uppercase text-slate-350 tracking-wider mb-1">Kategori Mitra</label>
                    <select id="edit-partner-category" name="category" class="w-full px-4 py-2.5 rounded-lg glass-input text-sm focus:outline-none focus:border-brand-red">
                        <option value="instansi_pemerintah">🏛️ Instansi Pemerintah</option>
                        <option value="mitra_swasta">💼 Mitra Swasta</option>
                    </select>
                </div>

                <div>
                    <label class="block font-bold uppercase text-slate-350 tracking-wider mb-1">Nama Partner</label>
                    <input type="text" id="edit-partner-name" name="name" placeholder="Contoh: Dishub Surakarta" class="w-full px-4 py-2.5 rounded-lg glass-input text-sm focus:outline-none focus:border-brand-red">
                </div>
            </div>

            <div>
                <label class="block font-bold uppercase text-slate-350 tracking-wider mb-1">Label / Subtitle (Teks di bawah logo)</label>
                <input type="text" id="edit-partner-subtitle" name="subtitle" placeholder="Contoh: Dinas Perhubungan Kota Surakarta" class="w-full px-4 py-2.5 rounded-lg glass-input text-sm focus:outline-none focus:border-brand-red">
            </div>

            <div>
                <label class="block font-bold uppercase text-slate-350 tracking-wider mb-1">URL / Link Website (Opsional)</label>
                <input type="url" id="edit-partner-url" name="url" placeholder="https://example.com" class="w-full px-4 py-2.5 rounded-lg glass-input text-sm focus:outline-none focus:border-brand-red">
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block font-bold uppercase text-slate-350 tracking-wider mb-1">Urutan Tampil (Order)</label>
                    <input type="number" id="edit-partner-order" name="order" min="0" value="0" class="w-full px-4 py-2.5 rounded-lg glass-input text-sm focus:outline-none focus:border-brand-red">
                </div>

                <div>
                    <label class="block font-bold uppercase text-slate-350 tracking-wider mb-1">Status Visibilitas</label>
                    <label class="flex items-center gap-2 mt-2 cursor-pointer text-slate-300 font-semibold">
                        <input type="checkbox" id="edit-partner-active" name="is_active" value="1" class="rounded bg-slate-950 border-slate-700 text-brand-red focus:ring-brand-red">
                        <span>Tampilkan di Beranda</span>
                    </label>
                </div>
            </div>

            <!-- Ganti Logo Utama -->
            <div>
                <label class="block font-bold uppercase text-slate-350 tracking-wider mb-1">Ganti Logo Utama (Kosongkan jika tidak diganti)</label>
                <div class="flex items-center gap-4 p-3 bg-slate-900/80 rounded-xl border border-slate-800">
                    <div class="w-14 h-14 shrink-0 rounded-lg bg-white/10 border border-slate-700 overflow-hidden flex items-center justify-center p-1">
                        <img id="edit-partner-current-img" src="" alt="Current logo" class="max-h-full max-w-full object-contain">
                    </div>
                    <div class="flex-1">
                        <input type="file" name="logo" accept="image/png,image/jpeg,image/jpg,image/webp,image/svg+xml" class="w-full text-slate-300 text-xs bg-slate-950 rounded border border-slate-700 p-1.5 focus:outline-none focus:border-brand-red">
                    </div>
                </div>
            </div>

            <!-- Ganti Logo Sekunder -->
            <div>
                <label class="block font-bold uppercase text-slate-350 tracking-wider mb-1">Ganti Logo Sekunder/Kota (Kosongkan jika tidak diganti)</label>
                <div class="flex items-center gap-4 p-3 bg-slate-900/80 rounded-xl border border-slate-800">
                    <div class="w-14 h-14 shrink-0 rounded-lg bg-white/10 border border-slate-700 overflow-hidden flex items-center justify-center p-1">
                        <img id="edit-partner-secondary-img" src="" alt="Secondary logo" class="max-h-full max-w-full object-contain hidden">
                        <span id="edit-partner-no-secondary" class="text-[9px] text-slate-600 italic">Kosong</span>
                    </div>
                    <div class="flex-1">
                        <input type="file" name="secondary_logo" accept="image/png,image/jpeg,image/jpg,image/webp,image/svg+xml" class="w-full text-slate-300 text-xs bg-slate-950 rounded border border-slate-700 p-1.5 focus:outline-none focus:border-brand-red">
                    </div>
                </div>
            </div>

            <div class="pt-3 flex justify-end gap-3">
                <button type="button" onclick="document.getElementById('edit-partner-modal').classList.add('hidden')" class="px-5 py-2.5 rounded border border-slate-700 hover:border-brand-red uppercase font-semibold">Batal</button>
                <button type="submit" class="px-5 py-2.5 bg-brand-red hover:bg-brand-red-dark text-white rounded uppercase font-semibold glow-red">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<script>
const storageUrl = "{{ Storage::disk('public')->url('') }}";

function openEditPartnerModal(logo) {
    document.getElementById('edit-partner-form').action = '/admin/partners/' + logo.id;
    document.getElementById('edit-partner-category').value = logo.category || 'mitra_swasta';
    document.getElementById('edit-partner-name').value = logo.name || '';
    document.getElementById('edit-partner-subtitle').value = logo.subtitle || logo.caption || '';
    document.getElementById('edit-partner-url').value = logo.url || '';
    document.getElementById('edit-partner-order').value = logo.order || 0;
    document.getElementById('edit-partner-active').checked = !!logo.is_active;

    const imgEl = document.getElementById('edit-partner-current-img');
    if (logo.logo_path) {
        imgEl.src = logo.logo_path.startsWith('http') ? logo.logo_path : (storageUrl + logo.logo_path);
    }

    const secImgEl = document.getElementById('edit-partner-secondary-img');
    const noSecEl = document.getElementById('edit-partner-no-secondary');
    if (logo.secondary_logo_path) {
        secImgEl.src = logo.secondary_logo_path.startsWith('http') ? logo.secondary_logo_path : (storageUrl + logo.secondary_logo_path);
        secImgEl.classList.remove('hidden');
        noSecEl.classList.add('hidden');
    } else {
        secImgEl.classList.add('hidden');
        noSecEl.classList.remove('hidden');
    }

    document.getElementById('edit-partner-modal').classList.remove('hidden');
}

// Drag & Drop + Preview for Add Logo Form
const dropZone = document.getElementById('drop-zone');
const logoInput = document.getElementById('logo-input');
const logoPreview = document.getElementById('logo-preview');
const dropPlaceholder = document.getElementById('drop-placeholder');

function showPreview(file) {
    if (!file || !file.type.startsWith('image/')) return;
    if (file.size > 5242880) {
        alert("Ukuran file terlalu besar! Maksimal 5 MB.");
        logoInput.value = "";
        logoPreview.classList.add('hidden');
        dropPlaceholder.classList.remove('hidden');
        return;
    }
    const reader = new FileReader();
    reader.onload = (e) => {
        logoPreview.src = e.target.result;
        logoPreview.classList.remove('hidden');
        dropPlaceholder.classList.add('hidden');
    };
    reader.readAsDataURL(file);
}

if (logoInput) {
    logoInput.addEventListener('change', () => {
        if (logoInput.files.length) showPreview(logoInput.files[0]);
    });
}

if (dropZone) {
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
            logoInput.files = dt.files;
            showPreview(file);
        }
    });
}
</script>
@endsection
