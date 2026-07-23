@extends('layouts.admin')

@section('title', 'Panel Admin - Kelola Produk')

@section('content')
<section class="relative bg-grid-pattern dark:bg-grid-pattern bg-grid-pattern-light">
    <div class="w-full px-4 sm:px-6 lg:px-8 py-6">
        
        <div class="flex flex-col lg:flex-row gap-6">
            
            <!-- Left Sidebar Navigation -->
            <div class="w-full lg:w-64 shrink-0">
                @include('dashboard.partials.sidebar')
            </div>

            <!-- Right Main Panel: CRUD -->
            <div class="flex-1 min-w-0 space-y-6 animate-fade-in-up">
                
                <div class="flex justify-between items-center gap-4 flex-wrap">
                    <div>
                        <h2 class="text-2xl font-extrabold text-slate-100 dark:text-slate-100 text-slate-900 uppercase">Kelola Solusi ITS & Produk</h2>
                        <p class="text-xs text-brand-light-grey">Tambahkan, ubah, atau hapus item katalog dari website utama</p>
                    </div>
                    
                    <button onclick="document.getElementById('add-product-modal').classList.remove('hidden')" class="px-5 py-2.5 rounded-lg bg-brand-red hover:bg-brand-red-dark text-white text-xs font-bold uppercase tracking-wider transition glow-red-hover flex items-center gap-1.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                        <span>Tambah Produk Baru</span>
                    </button>
                </div>

                {{-- Flash success message --}}
                @if(session('success'))
                    <div class="p-4 rounded-xl bg-green-500/10 border border-green-500/30 text-green-400 text-sm font-semibold flex items-center gap-2">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        {{ session('success') }}
                    </div>
                @endif

                {{-- Error messages --}}
                @if($errors->any())
                    <div class="p-4 rounded-xl bg-brand-red/10 border border-brand-red/30 text-brand-red text-sm font-semibold flex items-start gap-2">
                        <svg class="w-4 h-4 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <div>{{ $errors->first() }}</div>
                    </div>
                @endif

                <!-- Real-time Searchbar -->
                <div class="relative">
                    <input type="text" onkeyup="filterAdminItems(this.value)" placeholder="🔍 Cari produk, deskripsi, atau kategori..." class="w-full px-4 py-3 rounded-xl glass-input text-sm text-slate-800 dark:text-slate-100 bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-800 focus:outline-none focus:border-brand-red transition shadow-sm">
                </div>

                <!-- Products Card List -->
                <div class="grid grid-cols-1 gap-4" id="admin-items-list">
                    @forelse($products as $prod)
                        <div class="admin-item-card glass-card dark:glass-card glass-card-light rounded-xl border border-slate-800/60 shadow-lg bg-black/35 p-4">
                            <div class="flex flex-col sm:flex-row gap-4">
                                <!-- Image -->
                                <div class="w-full sm:w-20 h-20 rounded-lg bg-slate-900 overflow-hidden flex items-center justify-center border border-slate-800 shrink-0">
                                    @if($prod->image_url)
                                        <img src="{{ Storage::disk(App\Models\CompanySetting::getVal('storage_disk', 'public'))->url($prod->image_url) }}" alt="img" class="w-full h-full object-cover aspect-square">
                                    @else
                                        <svg class="w-8 h-8 text-brand-red/50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                                    @endif
                                </div>

                                <!-- Info -->
                                <div class="flex-1 min-w-0">
                                    <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-2">
                                        <div class="min-w-0">
                                            <h4 class="text-sm font-bold text-slate-200 truncate">{{ $prod->title }}</h4>
                                            <div class="flex flex-wrap gap-1 mt-1">
                                                @forelse($prod->categories as $c)
                                                    <span class="px-1.5 py-0.5 rounded text-[8px] font-bold text-white uppercase tracking-wider" style="background-color: {{ $c->color }};">
                                                        {{ $c->name }}
                                                    </span>
                                                @empty
                                                    <span class="text-[9px] text-slate-500 italic">Tanpa Kategori</span>
                                                @endforelse
                                            </div>
                                        </div>
                                        <div class="flex items-center gap-2 shrink-0">
                                            @if($prod->pin_order > 0)
                                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[9px] font-bold bg-amber-500/20 border border-amber-500/30 text-amber-400">
                                                    <svg class="w-2.5 h-2.5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                                    Pin #{{ $prod->pin_order }}
                                                </span>
                                            @endif
                                            <span class="text-[10px] text-slate-500">{{ $prod->created_at->format('d M Y') }}</span>
                                        </div>
                                    </div>
                                    <p class="text-xs text-slate-400 mt-2 line-clamp-2 leading-relaxed">{{ strip_tags($prod->description) }}</p>
                                    @if($prod->product_url)
                                        <a href="{{ $prod->product_url }}" target="_blank" class="text-blue-400 hover:text-blue-300 text-[10px] mt-1 inline-block break-all" title="{{ $prod->product_url }}">{{ Str::limit($prod->product_url, 60) }}</a>
                                    @endif
                                </div>

                                <!-- Actions -->
                                <div class="flex sm:flex-col items-center gap-2 shrink-0 sm:border-l sm:border-slate-800/60 sm:pl-4">
                                    <button onclick="openEditModal({{ json_encode($prod) }})" class="px-3 py-1.5 rounded-lg border border-blue-500/30 text-blue-400 hover:bg-blue-500/10 hover:text-blue-300 text-xs font-bold transition w-full text-center">Edit</button>
                                    <form method="POST" action="{{ route('admin.product.destroy', $prod->id) }}" class="w-full" onsubmit="return confirm('Apakah Anda yakin ingin menghapus produk ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-3 py-1.5 rounded-lg border border-brand-red/30 text-brand-red hover:bg-brand-red/10 hover:text-brand-red-dark text-xs font-bold transition w-full">Hapus</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="glass-card rounded-xl border border-slate-800/60 p-8 text-center">
                            <svg class="w-12 h-12 text-brand-red/30 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                            <p class="text-sm text-slate-500">Tidak ada produk terdaftar. Klik tombol <span class="text-brand-red font-bold">Tambah Produk Baru</span> di atas.</p>
                        </div>
                    @endforelse
                </div>

                <!-- Pagination -->
                <div>{{ $products->links() }}</div>

            </div>
        </div>
    </div>
</section>

<!-- ADD PRODUCT MODAL DIALOG -->
<div id="add-product-modal" class="fixed inset-0 z-50 hidden bg-black/85 flex items-start justify-center overflow-y-auto py-8 px-4">
    <div class="glass-card rounded-2xl border border-slate-800 max-w-2xl w-full p-6 sm:p-8 relative bg-brand-black shadow-2xl my-auto">
        <div class="flex justify-between items-center pb-4 border-b border-slate-800/80 mb-5">
            <h3 class="text-lg font-bold text-slate-100 uppercase">Tambah Produk / Solusi Baru</h3>
            <button onclick="document.getElementById('add-product-modal').classList.add('hidden')" class="text-brand-light-grey hover:text-white">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>
        
        <form method="POST" action="{{ route('admin.product.store') }}" enctype="multipart/form-data" class="space-y-4 text-xs">
            @csrf
            <!-- Two-column layout for shorter fields -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block font-bold uppercase text-slate-350 tracking-wider mb-1">Nama / Judul Produk *</label>
                    <input type="text" name="title" required class="w-full px-4 py-2.5 rounded-lg glass-input text-sm focus:outline-none focus:border-brand-red">
                </div>
                <div>
                    <label class="block font-bold uppercase text-slate-350 tracking-wider mb-1">URL Produk / Halaman Resmi *</label>
                    <input type="url" name="product_url" required placeholder="https://example.com/produk" class="w-full px-4 py-2.5 rounded-lg glass-input text-sm focus:outline-none focus:border-brand-red">
                </div>
            </div>
            <div>
                <label class="block font-bold uppercase text-slate-350 tracking-wider mb-1">Deskripsi Lengkap *</label>
                <textarea name="description" rows="3" required class="w-full px-4 py-2.5 rounded-lg glass-input text-sm focus:outline-none focus:border-brand-red"></textarea>
            </div>
            <div>
                <label class="block font-bold uppercase text-slate-350 tracking-wider mb-1">Fitur Utama & Spesifikasi Teknis (Satu fitur per baris)</label>
                <textarea name="features" rows="3" placeholder="Contoh:&#10;Catu Daya Solar Cell 100W&#10;Lampu LED Visibilitas Tinggi 500m&#10;Sertifikasi Kemenhub Hubdat" class="w-full px-4 py-2.5 rounded-lg glass-input text-sm focus:outline-none focus:border-brand-red"></textarea>
            </div>
            <!-- Photo Upload Section -->
            <div class="space-y-2">
                <div class="flex items-center justify-between">
                    <label class="block font-bold uppercase text-slate-350 tracking-wider text-xs">Foto Produk & Galeri *</label>
                    <span id="add-photo-counter" class="text-[11px] font-bold text-brand-red bg-brand-red/10 px-2.5 py-0.5 rounded-full border border-brand-red/30">0 / 10 Foto</span>
                </div>

                <!-- Dropzone Box -->
                <div id="add-dropzone" onclick="document.getElementById('add-images-input').click()" 
                     class="border-2 border-dashed border-slate-700 hover:border-brand-red/80 bg-slate-900/60 hover:bg-slate-900 rounded-xl p-4 text-center cursor-pointer transition-all duration-200 group">
                    <input type="file" id="add-images-input" name="images[]" multiple accept="image/png,image/jpeg,image/jpg,image/webp,image/svg+xml" class="hidden" onchange="handleAddPhotos(this)">
                    <div class="flex flex-col items-center justify-center gap-1.5 py-1">
                        <div class="w-9 h-9 rounded-full bg-brand-red/10 group-hover:bg-brand-red/20 text-brand-red flex items-center justify-center transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        </div>
                        <p class="text-xs font-semibold text-slate-200">Klik atau Tarik Foto ke Sini untuk Upload</p>
                        <p class="text-[10px] text-slate-400">Pilih hingga 10 foto sekaligus (PNG, JPG, WEBP, SVG • Maks 10MB/foto)</p>
                    </div>
                </div>

                <!-- Thumbnail Preview Grid -->
                <div id="add-photo-preview-grid" class="grid grid-cols-4 sm:grid-cols-6 gap-2.5 pt-1 hidden"></div>
            </div>

            <div>
                <label class="block font-bold uppercase text-slate-350 tracking-wider mb-1">Urutan Sematan (Pin Order)</label>
                <input type="number" name="pin_order" min="0" value="0" class="w-full px-4 py-2.5 rounded-lg glass-input text-sm focus:outline-none focus:border-brand-red">
                <span class="text-[9px] text-brand-light-grey mt-1 block">0 = tidak disematkan. Isi 1–6 untuk menyematkan di urutan teratas halaman Produk & Solusi (/produk).</span>
            </div>
            <div>
                <label class="block font-bold uppercase text-slate-350 tracking-wider mb-1.5">Pilih Kategori Produk (Bisa lebih dari satu)</label>
                <div class="space-y-3 p-3 bg-slate-900 rounded-lg border border-slate-800 max-h-48 overflow-y-auto">
                    @forelse($categories as $parent)
                        <div class="border-b border-slate-800/80 pb-2 mb-2 last:border-0 last:pb-0 last:mb-0">
                            <label class="flex items-center gap-2 cursor-pointer text-slate-200 font-bold hover:text-white text-xs">
                                <input type="checkbox" name="categories[]" value="{{ $parent->id }}" class="rounded bg-slate-955 border-slate-700 text-brand-red focus:ring-brand-red">
                                <span>{{ $parent->name }} (Parent)</span>
                            </label>
                            @if($parent->children->isNotEmpty())
                                <div class="grid grid-cols-2 gap-2 pl-5 mt-1.5">
                                    @foreach($parent->children as $child)
                                        <label class="flex items-center gap-2 cursor-pointer text-slate-400 hover:text-white text-[11px]">
                                            <input type="checkbox" name="categories[]" value="{{ $child->id }}" class="rounded bg-slate-955 border-slate-700 text-brand-red focus:ring-brand-red">
                                            <span>{{ $child->name }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    @empty
                        <div class="text-slate-500 italic text-[10px]">Belum ada kategori. Buat kategori di bawah terlebih dahulu.</div>
                    @endforelse
                </div>
            </div>
            <div class="pt-3 flex justify-end gap-3">
                <button type="button" onclick="document.getElementById('add-product-modal').classList.add('hidden')" class="px-5 py-2.5 rounded border border-slate-700 hover:border-brand-red uppercase font-semibold">Batal</button>
                <button type="submit" class="px-5 py-2.5 bg-brand-red hover:bg-brand-red-dark text-white rounded uppercase font-semibold glow-red">Simpan</button>
            </div>
        </form>
    </div>
</div>

<!-- EDIT PRODUCT MODAL DIALOG -->
<div id="edit-product-modal" class="fixed inset-0 z-50 hidden bg-black/85 flex items-start justify-center overflow-y-auto py-8 px-4">
    <div class="glass-card rounded-2xl border border-slate-800 max-w-2xl w-full p-6 sm:p-8 relative bg-brand-black shadow-2xl my-auto">
        <div class="flex justify-between items-center pb-4 border-b border-slate-800/80 mb-5">
            <h3 class="text-lg font-bold text-slate-100 uppercase">Ubah Produk / Solusi</h3>
            <button onclick="document.getElementById('edit-product-modal').classList.add('hidden')" class="text-brand-light-grey hover:text-white">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>
        
        <form id="edit-form" method="POST" enctype="multipart/form-data" class="space-y-4 text-xs">
            @csrf
            @method('PUT')
            <!-- Two-column layout for shorter fields -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block font-bold uppercase text-slate-350 tracking-wider mb-1">Nama / Judul Produk *</label>
                    <input type="text" id="edit-title" name="title" required class="w-full px-4 py-2.5 rounded-lg glass-input text-sm focus:outline-none focus:border-brand-red">
                </div>
                <div>
                    <label class="block font-bold uppercase text-slate-350 tracking-wider mb-1">URL Produk / Halaman Resmi *</label>
                    <input type="url" id="edit-product-url" name="product_url" required placeholder="https://example.com/produk" class="w-full px-4 py-2.5 rounded-lg glass-input text-sm focus:outline-none focus:border-brand-red">
                </div>
            </div>
            <div>
                <label class="block font-bold uppercase text-slate-350 tracking-wider mb-1">Deskripsi Lengkap *</label>
                <textarea id="edit-description" name="description" rows="3" required class="w-full px-4 py-2.5 rounded-lg glass-input text-sm focus:outline-none focus:border-brand-red"></textarea>
            </div>
            <div>
                <label class="block font-bold uppercase text-slate-350 tracking-wider mb-1">Fitur Utama & Spesifikasi Teknis (Satu fitur per baris)</label>
                <textarea id="edit-features" name="features" rows="3" class="w-full px-4 py-2.5 rounded-lg glass-input text-sm focus:outline-none focus:border-brand-red"></textarea>
            </div>
            <!-- Photo Upload Section -->
            <div class="space-y-2">
                <div class="flex items-center justify-between">
                    <label class="block font-bold uppercase text-slate-350 tracking-wider text-xs">Foto Produk & Galeri</label>
                    <span id="edit-photo-counter" class="text-[11px] font-bold text-brand-red bg-brand-red/10 px-2.5 py-0.5 rounded-full border border-brand-red/30">0 / 10 Foto</span>
                </div>

                <!-- Existing Photos Grid -->
                <div id="edit-existing-photos-grid" class="grid grid-cols-4 sm:grid-cols-6 gap-2.5 hidden"></div>

                <!-- Dropzone Box -->
                <div id="edit-dropzone" onclick="document.getElementById('edit-images-input').click()"
                     class="border-2 border-dashed border-slate-700 hover:border-brand-red/80 bg-slate-900/60 hover:bg-slate-900 rounded-xl p-4 text-center cursor-pointer transition-all duration-200 group">
                    <input type="file" id="edit-images-input" name="images[]" multiple accept="image/png,image/jpeg,image/jpg,image/webp,image/svg+xml" class="hidden" onchange="handleEditPhotos(this)">
                    <div class="flex flex-col items-center justify-center gap-1.5 py-1">
                        <div class="w-9 h-9 rounded-full bg-brand-red/10 group-hover:bg-brand-red/20 text-brand-red flex items-center justify-center transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        </div>
                        <p class="text-xs font-semibold text-slate-200">Klik atau Tarik Foto Baru ke Sini</p>
                        <p class="text-[10px] text-slate-400">PNG, JPG, WEBP, SVG • Maks 10MB/foto</p>
                    </div>
                </div>

                <!-- New Photo Preview Grid -->
                <div id="edit-photo-preview-grid" class="grid grid-cols-4 sm:grid-cols-6 gap-2.5 pt-1 hidden"></div>
            </div>

            <div>
                <label class="block font-bold uppercase text-slate-350 tracking-wider mb-1">Urutan Sematan (Pin Order)</label>
                <input type="number" id="edit-pin-order" name="pin_order" min="0" value="0" class="w-full px-4 py-2.5 rounded-lg glass-input text-sm focus:outline-none focus:border-brand-red">
                <span class="text-[9px] text-brand-light-grey mt-1 block">0 = tidak disematkan. Isi 1–6 untuk menyematkan di urutan teratas halaman Produk & Solusi (/produk).</span>
            </div>
            <div>
                <label class="block font-bold uppercase text-slate-350 tracking-wider mb-1.5">Pilih Kategori Produk (Bisa lebih dari satu)</label>
                <div class="space-y-3 p-3 bg-slate-900 rounded-lg border border-slate-800 max-h-48 overflow-y-auto">
                    @forelse($categories as $parent)
                        <div class="border-b border-slate-800/80 pb-2 mb-2 last:border-0 last:pb-0 last:mb-0">
                            <label class="flex items-center gap-2 cursor-pointer text-slate-200 font-bold hover:text-white text-xs">
                                <input type="checkbox" name="categories[]" value="{{ $parent->id }}" id="edit-cat-{{ $parent->id }}" class="edit-category-checkbox rounded bg-slate-955 border-slate-700 text-brand-red focus:ring-brand-red">
                                <span>{{ $parent->name }} (Parent)</span>
                            </label>
                            @if($parent->children->isNotEmpty())
                                <div class="grid grid-cols-2 gap-2 pl-5 mt-1.5">
                                    @foreach($parent->children as $child)
                                        <label class="flex items-center gap-2 cursor-pointer text-slate-400 hover:text-white text-[11px]">
                                            <input type="checkbox" name="categories[]" value="{{ $child->id }}" id="edit-cat-{{ $child->id }}" class="edit-category-checkbox rounded bg-slate-955 border-slate-700 text-brand-red focus:ring-brand-red">
                                            <span>{{ $child->name }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    @empty
                        <div class="text-slate-500 italic text-[10px]">Belum ada kategori. Buat kategori di bawah terlebih dahulu.</div>
                    @endforelse
                </div>
            </div>
            <div class="pt-3 flex justify-end gap-3">
                <button type="button" onclick="document.getElementById('edit-product-modal').classList.add('hidden')" class="px-5 py-2.5 rounded border border-slate-700 hover:border-brand-red uppercase font-semibold">Batal</button>
                <button type="submit" class="px-5 py-2.5 bg-brand-red hover:bg-brand-red-dark text-white rounded uppercase font-semibold glow-red">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<!-- Categories Manager Card -->
<div class="w-full px-4 sm:px-6 lg:px-8 pb-8">
<div class="grid grid-cols-1 md:grid-cols-12 gap-8 bg-black/35 p-6 rounded-xl border border-slate-800/60 glass-card">
    <!-- Left: Category List & Bulk Sort Form -->
    <div class="md:col-span-8">
        <h3 class="text-sm font-bold text-slate-100 uppercase tracking-wider mb-5 flex items-center gap-2">
            <svg class="w-4 h-4 text-brand-red" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
            Daftar & Urutan Kategori Produk
        </h3>

        @if($categories->isEmpty())
            <div class="text-center py-8 text-slate-500 text-xs">Belum ada kategori. Tambahkan di form sebelah kanan.</div>
        @else
            <form method="POST" action="{{ route('admin.category.update-order') }}">
                @csrf
                <div class="overflow-hidden rounded-lg border border-slate-800 mb-4">
                    <table class="min-w-full divide-y divide-slate-850 text-xs">
                        <thead class="bg-brand-black/40 text-slate-400 font-bold uppercase tracking-wider text-[10px]">
                            <tr>
                                <th class="px-4 py-3 text-left">Nama Kategori</th>
                                <th class="px-4 py-3 text-left">Warna Badge</th>
                                <th class="px-4 py-3 text-center w-24">Urutan (Sort)</th>
                                <th class="px-4 py-3 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-850 text-slate-300">
                            @foreach($categories as $parent)
                                <!-- Parent Row -->
                                <tr class="bg-slate-900/40">
                                    <td class="px-4 py-3 font-bold text-slate-100 flex items-center gap-1.5">
                                        <span class="w-1.5 h-1.5 rounded-full bg-brand-red"></span>
                                        {{ $parent->name }} <span class="text-[9px] font-normal uppercase text-slate-500 tracking-wider">(Induk)</span>
                                    </td>
                                    <td class="px-4 py-3">
                                        <span class="px-2.5 py-0.5 rounded text-[10px] text-white" style="background-color: {{ $parent->color }};">
                                            {{ $parent->color }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 text-center">
                                        <input type="number" name="sort_order[{{ $parent->id }}]" value="{{ $parent->sort_order }}" class="w-16 px-2 py-1 rounded bg-slate-950 border border-slate-700 text-white text-xs text-center focus:outline-none focus:border-brand-red">
                                    </td>
                                    <td class="px-4 py-3 text-center space-x-2">
                                        <button type="button" onclick="openEditCategoryModal({{ json_encode($parent) }})" class="text-blue-400 hover:text-blue-300 font-bold">Edit</button>
                                        <form method="POST" action="{{ route('admin.category.destroy', $parent->id) }}" class="inline" onsubmit="return confirm('Hapus kategori ini? Kategori anak di bawahnya juga akan ikut terhapus.')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-brand-red hover:text-brand-red-dark font-bold ml-2">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                                
                                <!-- Children Rows -->
                                @foreach($parent->children as $child)
                                    <tr class="hover:bg-slate-900/10">
                                        <td class="px-4 py-3 pl-8 text-slate-400">
                                            &mdash;&nbsp;&nbsp;{{ $child->name }}
                                        </td>
                                        <td class="px-4 py-3">
                                            <span class="px-2.5 py-0.5 rounded text-[10px] text-white" style="background-color: {{ $child->color }};">
                                                {{ $child->color }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-3 text-center">
                                            <input type="number" name="sort_order[{{ $child->id }}]" value="{{ $child->sort_order }}" class="w-16 px-2 py-1 rounded bg-slate-955 border border-slate-700 text-white text-xs text-center focus:outline-none focus:border-brand-red">
                                        </td>
                                        <td class="px-4 py-3 text-center space-x-2">
                                            <button type="button" onclick="openEditCategoryModal({{ json_encode($child) }})" class="text-blue-400 hover:text-blue-300 font-bold">Edit</button>
                                            <form method="POST" action="{{ route('admin.category.destroy', $child->id) }}" class="inline" onsubmit="return confirm('Hapus kategori anak ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-brand-red hover:text-brand-red-dark font-bold ml-2">Hapus</button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="flex justify-end">
                    <button type="submit" class="px-4 py-2 bg-slate-800 hover:bg-slate-700 border border-slate-700 text-white text-xs font-bold uppercase tracking-wider rounded transition">
                        Simpan Urutan
                    </button>
                </div>
            </form>
        @endif
    </div>

    <!-- Right: Add Category Forms -->
    <div class="md:col-span-4 border-t md:border-t-0 md:border-l border-slate-800/80 md:pl-6 pt-6 md:pt-0 space-y-8">
        <!-- Parent Category Form -->
        <div class="bg-black/20 p-4 rounded-xl border border-slate-800/50">
            <h3 class="text-sm font-bold text-slate-100 uppercase tracking-wider mb-4 flex items-center gap-2">
                <svg class="w-4 h-4 text-brand-red" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                Kategori Induk Baru
            </h3>
            <form method="POST" action="{{ route('admin.category.store') }}" class="space-y-4 text-xs">
                @csrf
                <div>
                    <label class="block font-bold uppercase text-slate-350 tracking-wider mb-1">Nama Kategori Induk *</label>
                    <input type="text" name="name" required placeholder="Contoh: Intelligent Transportation System" class="w-full px-4 py-2.5 rounded-lg bg-slate-900 border border-slate-700 text-white text-xs focus:outline-none focus:border-brand-red transition placeholder-slate-600">
                </div>
                <div>
                    <label class="block font-bold uppercase text-slate-350 tracking-wider mb-1">Warna Badge</label>
                    <div class="flex gap-2 items-center">
                        <input type="color" name="color" value="#ef4444" class="w-10 h-10 rounded border-0 bg-transparent cursor-pointer">
                        <span class="text-slate-400 text-[10px]">Klik ikon warna di kiri untuk memilih</span>
                    </div>
                </div>
                <button type="submit" class="w-full py-2.5 bg-brand-red hover:bg-brand-red-dark text-white rounded uppercase font-semibold glow-red">Simpan Kategori Induk</button>
            </form>
        </div>

        <!-- Child Category Form -->
        <div class="bg-black/20 p-4 rounded-xl border border-slate-800/50">
            <h3 class="text-sm font-bold text-slate-100 uppercase tracking-wider mb-4 flex items-center gap-2">
                <svg class="w-4 h-4 text-brand-red" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                Kategori Anak (Child) Baru
            </h3>
            <form method="POST" action="{{ route('admin.category.store') }}" class="space-y-4 text-xs">
                @csrf
                <div>
                    <label class="block font-bold uppercase text-slate-355 tracking-wider mb-1">Pilih Kategori Induk *</label>
                    <select name="parent_id" required class="w-full px-4 py-2.5 rounded-lg bg-slate-900 border border-slate-700 text-white text-xs focus:outline-none focus:border-brand-red">
                        <option value="">-- Pilih Induk --</option>
                        @foreach($categories as $parent)
                            <option value="{{ $parent->id }}">{{ $parent->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block font-bold uppercase text-slate-350 tracking-wider mb-1">Nama Kategori Anak *</label>
                    <input type="text" name="name" required placeholder="Contoh: ATCS, Smart Parking" class="w-full px-4 py-2.5 rounded-lg bg-slate-900 border border-slate-700 text-white text-xs focus:outline-none focus:border-brand-red transition placeholder-slate-600">
                </div>
                <div>
                    <label class="block font-bold uppercase text-slate-350 tracking-wider mb-1">Warna Badge</label>
                    <div class="flex gap-2 items-center">
                        <input type="color" name="color" value="#3b82f6" class="w-10 h-10 rounded border-0 bg-transparent cursor-pointer">
                        <span class="text-slate-400 text-[10px]">Klik ikon warna di kiri untuk memilih</span>
                    </div>
                </div>
                <button type="submit" class="w-full py-2.5 bg-brand-red hover:bg-brand-red-dark text-white rounded uppercase font-semibold glow-red">Simpan Kategori Anak</button>
            </form>
        </div>
    </div>
</div>
</div>

<!-- EDIT CATEGORY MODAL DIALOG -->
<div id="edit-category-modal" class="fixed inset-0 z-50 overflow-y-auto hidden bg-black/85 flex items-center justify-center p-4">
    <div class="glass-card rounded-2xl border border-slate-800 max-w-md w-full p-8 relative overflow-hidden bg-brand-black shadow-2xl">
        <div class="flex justify-between items-center pb-4 border-b border-slate-800/80 mb-6">
            <h3 class="text-lg font-bold text-slate-100 uppercase">Ubah Kategori</h3>
            <button onclick="document.getElementById('edit-category-modal').classList.add('hidden')" class="text-brand-light-grey hover:text-white">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>
        
        <form id="edit-category-form" method="POST" class="space-y-4 text-xs">
            @csrf
            @method('PUT')
            <div>
                <label class="block font-bold uppercase text-slate-350 tracking-wider mb-1">Nama Kategori *</label>
                <input type="text" id="edit-cat-name" name="name" required class="w-full px-4 py-2.5 rounded-lg glass-input text-sm focus:outline-none focus:border-brand-red">
            </div>
            
            <div>
                <label class="block font-bold uppercase text-slate-350 tracking-wider mb-1">Kategori Induk (Parent)</label>
                <select id="edit-cat-parent-id" name="parent_id" class="w-full px-4 py-2.5 rounded-lg bg-slate-900 border border-slate-700 text-white text-xs focus:outline-none focus:border-brand-red">
                    <option value="">-- Tanpa Induk (Jadikan Parent) --</option>
                    @foreach($categories as $parent)
                        <option value="{{ $parent->id }}">{{ $parent->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block font-bold uppercase text-slate-350 tracking-wider mb-1">Nomor Urutan (Sort Order)</label>
                <input type="number" id="edit-cat-sort-order" name="sort_order" class="w-full px-4 py-2.5 rounded-lg glass-input text-sm focus:outline-none focus:border-brand-red">
            </div>

            <div>
                <label class="block font-bold uppercase text-slate-350 tracking-wider mb-1">Warna Badge</label>
                <div class="flex gap-2 items-center">
                    <input type="color" id="edit-cat-color" name="color" class="w-10 h-10 rounded border-0 bg-transparent cursor-pointer">
                    <span class="text-slate-400 text-[10px]">Klik warna untuk memilih</span>
                </div>
            </div>
            <div class="pt-4 flex justify-end gap-3">
                <button type="button" onclick="document.getElementById('edit-category-modal').classList.add('hidden')" class="px-5 py-2.5 rounded border border-slate-700 hover:border-brand-red uppercase font-semibold">Batal</button>
                <button type="submit" class="px-5 py-2.5 bg-brand-red hover:bg-brand-red-dark text-white rounded uppercase font-semibold glow-red">Simpan</button>
            </div>
        </form>
    </div>
</div>

<script>
    const storageUrl = "{{ Storage::disk(App\Models\CompanySetting::getVal('storage_disk', 'public'))->url('') }}";

    // ── Shared: File collection for Add modal ──
    let addFiles = [];       // Array of File objects
    let editNewFiles = [];   // Array of File objects for Edit modal

    // ── Helper: build a thumbnail card ──
    function buildThumb(src, onRemove) {
        const el = document.createElement('div');
        el.className = 'relative aspect-square rounded-lg bg-slate-950 border border-slate-800 overflow-hidden group animate-fade-in-up';
        el.innerHTML = `
            <img src="${src}" alt="preview" class="w-full h-full object-cover">
            <button type="button" class="absolute inset-0 bg-black/70 opacity-0 group-hover:opacity-100 flex items-center justify-center transition-opacity duration-150" title="Hapus">
                <svg class="w-5 h-5 text-brand-red" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
            </button>
        `;
        el.querySelector('button').addEventListener('click', function(e) {
            e.stopPropagation();
            onRemove();
            el.remove();
        });
        return el;
    }

    // ── Helper: sync a FileList onto a hidden <input> from an array ──
    function syncFileInput(inputId, fileArray) {
        const dt = new DataTransfer();
        fileArray.forEach(f => dt.items.add(f));
        document.getElementById(inputId).files = dt.files;
    }

    // ── ADD MODAL: handle photos ──
    function handleAddPhotos(input) {
        if (!input.files) return;
        const grid = document.getElementById('add-photo-preview-grid');
        const remaining = 10 - addFiles.length;
        const filesToAdd = Array.from(input.files).slice(0, remaining);

        filesToAdd.forEach(file => {
            addFiles.push(file);
            const reader = new FileReader();
            reader.onload = function(e) {
                const idx = addFiles.indexOf(file);
                const thumb = buildThumb(e.target.result, () => {
                    const i = addFiles.indexOf(file);
                    if (i > -1) addFiles.splice(i, 1);
                    syncFileInput('add-images-input', addFiles);
                    updateAddCounter();
                    if (addFiles.length === 0) grid.classList.add('hidden');
                });
                grid.appendChild(thumb);
                grid.classList.remove('hidden');
            };
            reader.readAsDataURL(file);
        });

        syncFileInput('add-images-input', addFiles);
        updateAddCounter();

        if (addFiles.length >= 10) {
            document.getElementById('add-dropzone').classList.add('opacity-40', 'pointer-events-none');
        }
    }

    function updateAddCounter() {
        const el = document.getElementById('add-photo-counter');
        if (el) el.textContent = addFiles.length + ' / 10 Foto';
        const dz = document.getElementById('add-dropzone');
        if (addFiles.length >= 10) {
            dz.classList.add('opacity-40', 'pointer-events-none');
        } else {
            dz.classList.remove('opacity-40', 'pointer-events-none');
        }
    }

    // ── EDIT MODAL: handle new photos ──
    function handleEditPhotos(input) {
        if (!input.files) return;
        const grid = document.getElementById('edit-photo-preview-grid');
        const existingCount = document.querySelectorAll('#edit-existing-photos-grid .existing-photo-item').length;
        const remaining = 10 - existingCount - editNewFiles.length;
        const filesToAdd = Array.from(input.files).slice(0, remaining);

        filesToAdd.forEach(file => {
            editNewFiles.push(file);
            const reader = new FileReader();
            reader.onload = function(e) {
                const thumb = buildThumb(e.target.result, () => {
                    const i = editNewFiles.indexOf(file);
                    if (i > -1) editNewFiles.splice(i, 1);
                    syncFileInput('edit-images-input', editNewFiles);
                    updateEditCounter();
                    if (editNewFiles.length === 0) grid.classList.add('hidden');
                });
                grid.appendChild(thumb);
                grid.classList.remove('hidden');
            };
            reader.readAsDataURL(file);
        });

        syncFileInput('edit-images-input', editNewFiles);
        updateEditCounter();
    }

    function updateEditCounter() {
        const existingCount = document.querySelectorAll('#edit-existing-photos-grid .existing-photo-item').length;
        const total = existingCount + editNewFiles.length;
        const el = document.getElementById('edit-photo-counter');
        if (el) el.textContent = total + ' / 10 Foto';
        const dz = document.getElementById('edit-dropzone');
        if (total >= 10) {
            dz.classList.add('opacity-40', 'pointer-events-none');
        } else {
            dz.classList.remove('opacity-40', 'pointer-events-none');
        }
    }

    // ── Drag & drop support ──
    function initDropzone(dzId, handler) {
        const dz = document.getElementById(dzId);
        if (!dz) return;
        ['dragenter','dragover'].forEach(evt => dz.addEventListener(evt, e => { e.preventDefault(); dz.classList.add('border-brand-red', 'bg-slate-900'); }));
        ['dragleave','drop'].forEach(evt => dz.addEventListener(evt, e => { e.preventDefault(); dz.classList.remove('border-brand-red', 'bg-slate-900'); }));
        dz.addEventListener('drop', e => {
            const fakeInput = { files: e.dataTransfer.files };
            handler(fakeInput);
        });
    }

    // ── Open Edit Modal ──
    function openEditModal(product) {
        document.getElementById('edit-form').action = '/admin/products/' + product.id;
        document.getElementById('edit-title').value = product.title || '';
        document.getElementById('edit-description').value = product.description || '';
        document.getElementById('edit-features').value = product.features || '';
        document.getElementById('edit-product-url').value = product.product_url || '';
        document.getElementById('edit-pin-order').value = product.pin_order || 0;

        // Reset category checkboxes
        document.querySelectorAll('.edit-category-checkbox').forEach(cb => cb.checked = false);
        if (product.categories && Array.isArray(product.categories)) {
            product.categories.forEach(cat => {
                const cb = document.getElementById('edit-cat-' + cat.id);
                if (cb) cb.checked = true;
            });
        }

        // Reset photo state
        editNewFiles = [];
        const existingGrid = document.getElementById('edit-existing-photos-grid');
        const newGrid = document.getElementById('edit-photo-preview-grid');
        existingGrid.innerHTML = '';
        newGrid.innerHTML = '';
        newGrid.classList.add('hidden');

        // Collect existing photos
        let photos = [];
        if (product.image_url) photos.push(product.image_url);
        if (product.gallery) {
            try {
                let extra = Array.isArray(product.gallery) ? product.gallery : JSON.parse(product.gallery);
                if (Array.isArray(extra)) {
                    extra.forEach(img => { if (img && !photos.includes(img)) photos.push(img); });
                }
            } catch(e) {}
        }

        if (photos.length > 0) {
            existingGrid.classList.remove('hidden');
            photos.forEach(imgPath => {
                const fullUrl = imgPath.startsWith('http') ? imgPath : (storageUrl + imgPath);
                const item = document.createElement('div');
                item.className = 'existing-photo-item relative aspect-square rounded-lg bg-slate-950 border border-slate-800 overflow-hidden group';
                item.innerHTML = `
                    <img src="${fullUrl}" alt="existing" class="w-full h-full object-cover">
                    <input type="hidden" name="existing_gallery[]" value="${imgPath}">
                    <button type="button" class="absolute inset-0 bg-black/70 opacity-0 group-hover:opacity-100 flex items-center justify-center transition-opacity duration-150" title="Hapus foto">
                        <svg class="w-5 h-5 text-brand-red" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                    </button>
                `;
                item.querySelector('button').addEventListener('click', function() {
                    item.remove();
                    updateEditCounter();
                    if (existingGrid.querySelectorAll('.existing-photo-item').length === 0) existingGrid.classList.add('hidden');
                });
                existingGrid.appendChild(item);
            });
        } else {
            existingGrid.classList.add('hidden');
        }

        updateEditCounter();
        document.getElementById('edit-product-modal').classList.remove('hidden');
    }

    // ── Open Edit Category Modal ──
    function openEditCategoryModal(category) {
        document.getElementById('edit-category-form').action = '/admin/categories/' + category.id;
        document.getElementById('edit-cat-name').value = category.name;
        document.getElementById('edit-cat-color').value = category.color || '#ef4444';
        document.getElementById('edit-cat-parent-id').value = category.parent_id || '';
        document.getElementById('edit-cat-sort-order').value = category.sort_order || 0;
        document.getElementById('edit-category-modal').classList.remove('hidden');
    }

    // ── Search filter ──
    function filterAdminItems(query) {
        const q = query.toLowerCase().trim();
        document.querySelectorAll('.admin-item-card').forEach(card => {
            card.style.display = card.innerText.toLowerCase().includes(q) ? '' : 'none';
        });
    }

    // ── Init on DOM ready ──
    document.addEventListener('DOMContentLoaded', function() {
        initDropzone('add-dropzone', handleAddPhotos);
        initDropzone('edit-dropzone', handleEditPhotos);
    });
</script>
@endsection
