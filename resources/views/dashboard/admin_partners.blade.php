@extends('layouts.admin')

@section('title', 'Panel Admin - Logo Partner')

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
                    <h2 class="text-3xl font-extrabold text-slate-100 dark:text-slate-100 uppercase">Logo Partner & Klien</h2>
                    <p class="text-xs text-brand-light-grey mt-1">Upload logo partner, klien, atau sponsor yang akan tampil di marquee beranda.</p>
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

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <!-- Nama Partner -->
                            <div>
                                <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-1.5">Nama Partner (Opsional)</label>
                                <input type="text" name="name" placeholder="Contoh: PT Marktel, Kemenhub, dll" 
                                    class="w-full px-4 py-2.5 rounded-lg bg-slate-900 border border-slate-700 text-white text-xs focus:outline-none focus:border-brand-red transition placeholder-slate-600"
                                    value="{{ old('name') }}">
                            </div>

                            <!-- URL Partner -->
                            <div>
                                <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-1.5">URL Website Partner (Opsional)</label>
                                <input type="url" name="url" placeholder="Contoh: https://marktel.co.id" 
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

                        <!-- Drop Zone -->
                        <div 
                            id="drop-zone"
                            class="relative border-2 border-dashed border-slate-700 hover:border-brand-red rounded-xl p-10 text-center cursor-pointer transition-colors group"
                            onclick="document.getElementById('logo-input').click()"
                        >
                            <!-- Preview -->
                            <img id="logo-preview" src="" alt="Preview" class="hidden mx-auto max-h-32 mb-4 object-contain rounded-lg border border-slate-700">
                            
                            <!-- Placeholder icon -->
                            <div id="drop-placeholder">
                                <svg class="w-12 h-12 text-slate-600 group-hover:text-brand-red mx-auto mb-3 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                                <p class="text-slate-400 text-xs font-semibold">Klik atau drag & drop file logo</p>
                                <p class="text-slate-600 text-[10px] mt-1">PNG, JPG, WEBP, SVG — maks. 5 MB</p>
                                <p class="text-brand-red text-[9px] mt-2 italic">Logo akan dikompresi & disesuaikan ukurannya secara otomatis agar tidak terpotong saat ditampilkan di beranda.</p>
                            </div>

                            <input type="file" name="logo" id="logo-input" accept="image/*" class="hidden" required>
                        </div>

                        <!-- Status & Aktif -->
                        <div class="flex items-center gap-3">
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="checkbox" name="is_active" id="is_active" value="1" class="sr-only peer" checked>
                                <div class="w-10 h-5 bg-slate-700 peer-focus:outline-none rounded-full relative peer peer-checked:after:translate-x-[20px] after:content-[''] after:absolute after:top-0.5 after:left-[2px] after:bg-white after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-brand-red"></div>
                            </label>
                            <label for="is_active" class="text-xs text-slate-300 cursor-pointer">Tampilkan di halaman utama</label>
                        </div>

                        <button type="submit" id="submit-btn" class="px-6 py-2.5 rounded-lg bg-brand-red hover:bg-red-700 text-white text-xs font-bold uppercase tracking-wider transition flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path></svg>
                            Upload Logo
                        </button>
                    </form>
                </div>

                <!-- Logo Grid -->
                <div class="glass-card dark:glass-card glass-card-light rounded-xl border border-slate-800/80 p-6 bg-black/35 shadow-lg">
                    <h3 class="text-sm font-bold text-slate-100 uppercase tracking-wider mb-5 flex items-center gap-2 justify-between">
                        <span class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-brand-red" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                            Logo Tersimpan
                        </span>
                        <span class="text-[10px] font-normal text-brand-light-grey bg-slate-800/60 px-2 py-1 rounded-full">{{ $logos->count() }} logo</span>
                    </h3>

                    @if($logos->isEmpty())
                        <div class="text-center py-16">
                            <svg class="w-12 h-12 text-slate-700 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            <p class="text-slate-500 text-xs">Belum ada logo partner yang diupload.</p>
                        </div>
                    @else
                        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4">
                            @foreach($logos as $logo)
                                <div class="group relative rounded-xl border border-slate-800/60 bg-slate-900/50 p-4 flex flex-col items-center gap-3 hover:border-brand-red/50 transition">
                                    <!-- Status badge -->
                                    <span class="absolute top-2 right-2 text-[9px] px-1.5 py-0.5 rounded-full font-bold uppercase tracking-wider
                                        {{ $logo->is_active ? 'bg-green-500/20 text-green-400 border border-green-500/30' : 'bg-slate-700/60 text-slate-500 border border-slate-700' }}">
                                        {{ $logo->is_active ? 'Aktif' : 'Hidden' }}
                                    </span>

                                    <!-- Logo image -->
                                    <div class="w-full h-20 flex items-center justify-center rounded-lg bg-white/5 border border-slate-800/50 overflow-hidden">
                                        <img src="{{ Storage::disk('public')->url($logo->logo_path) }}" 
                                             alt="{{ $logo->name ?? 'Logo Partner' }}"
                                             class="max-h-16 max-w-full object-contain">
                                    </div>

                                    <!-- Name & order -->
                                    <div class="text-center w-full">
                                        <p class="text-xs font-semibold text-slate-300 truncate">{{ $logo->name ?: '—' }}</p>
                                        @if($logo->url)
                                            <a href="{{ $logo->url }}" target="_blank" class="text-[9px] text-brand-red hover:underline block truncate">{{ $logo->url }}</a>
                                        @else
                                            <p class="text-[9px] text-slate-600 italic block">No Link</p>
                                        @endif
                                        <p class="text-[10px] text-slate-600 mt-0.5">Urutan: {{ $logo->order }}</p>
                                    </div>

                                    <!-- Delete button -->
                                    <form method="POST" action="{{ route('admin.partner.destroy', $logo->id) }}" 
                                          onsubmit="return confirm('Hapus logo {{ $logo->name ?: 'ini' }}?')"
                                          class="w-full">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                            class="w-full px-3 py-1.5 rounded-lg text-[10px] font-bold uppercase tracking-wider border border-slate-700 text-slate-500 hover:border-red-600 hover:text-red-500 hover:bg-red-900/20 transition flex items-center justify-center gap-1">
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

                <!-- Preview Marquee (Live) -->
                @if($logos->isNotEmpty())
                <div class="glass-card dark:glass-card glass-card-light rounded-xl border border-slate-800/80 p-6 bg-black/35 shadow-lg">
                    <h3 class="text-sm font-bold text-slate-100 uppercase tracking-wider mb-5 flex items-center gap-2">
                        <svg class="w-4 h-4 text-brand-red" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                        Preview Marquee (Live)
                    </h3>

                    <div class="overflow-hidden relative rounded-xl bg-slate-950/80 py-6 border border-slate-800/50">
                        <!-- Fade edges -->
                        <div class="absolute left-0 top-0 h-full w-16 bg-gradient-to-r from-slate-950 to-transparent z-10 pointer-events-none"></div>
                        <div class="absolute right-0 top-0 h-full w-16 bg-gradient-to-l from-slate-950 to-transparent z-10 pointer-events-none"></div>

                        <div class="flex gap-10 marquee-track" style="animation: marquee-scroll 20s linear infinite;">
                            @foreach($logos->where('is_active', true) as $logo)
                                <div class="shrink-0 h-12 w-32 flex items-center justify-center">
                                    <img src="{{ Storage::disk('public')->url($logo->logo_path) }}"
                                         alt="{{ $logo->name ?? 'Partner' }}"
                                         class="max-h-10 max-w-[120px] object-contain opacity-95 hover:opacity-100 transition-all duration-300">
                                </div>
                            @endforeach
                            {{-- Duplikat untuk efek infinite --}}
                            @foreach($logos->where('is_active', true) as $logo)
                                <div class="shrink-0 h-12 w-32 flex items-center justify-center">
                                    <img src="{{ Storage::disk('public')->url($logo->logo_path) }}"
                                         alt="{{ $logo->name ?? 'Partner' }}"
                                         class="max-h-10 max-w-[120px] object-contain opacity-95 hover:opacity-100 transition-all duration-300">
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                @endif

            </div>
        </div>
    </div>
</section>

<style>
@keyframes marquee-scroll {
    0% { transform: translateX(0); }
    100% { transform: translateX(-50%); }
}
.marquee-track {
    width: max-content;
    will-change: transform;
}
</style>

<script>
// Drag & Drop + Preview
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

logoInput.addEventListener('change', () => {
    if (logoInput.files.length) showPreview(logoInput.files[0]);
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
        logoInput.files = dt.files;
        showPreview(file);
    }
});
</script>
@endsection
