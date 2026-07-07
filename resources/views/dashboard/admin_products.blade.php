@extends('layouts.admin')

@section('title', 'Panel Admin - Kelola Produk')

@section('content')
<section class="py-20 relative bg-grid-pattern dark:bg-grid-pattern bg-grid-pattern-light">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            
            <!-- Left Sidebar Navigation -->
            <div class="col-span-1 lg:col-span-3">
                <div class="glass-card dark:glass-card glass-card-light rounded-2xl border border-slate-800/60 p-6 shadow-xl sticky top-24 bg-black/45">
                    <div class="flex items-center gap-3 mb-6 pb-4 border-b border-slate-800/60">
                        <div class="w-10 h-10 rounded-full bg-brand-red flex items-center justify-center text-white font-extrabold text-sm">A</div>
                        <div>
                            <h4 class="font-bold text-slate-100 dark:text-slate-100 text-slate-900 text-sm">Administrator</h4>
                            <span class="text-[9px] uppercase tracking-wider text-brand-red font-semibold">Tingkat Tertinggi</span>
                        </div>
                    </div>
                    
                    <ul class="space-y-2 text-xs">
                        <li>
                            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg border border-slate-800/50 text-slate-300 dark:text-slate-300 text-slate-700 hover:border-brand-red hover:text-brand-red transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2H6a2 2 0 01-2-2v-4zM14 16a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2h-2a2 2 0 01-2-2v-4z"></path></svg>
                                <span>Ringkasan</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('admin.products') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg bg-brand-red text-white font-bold transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                                <span>Kelola Produk</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('admin.inbox') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg border border-slate-800/50 text-slate-300 dark:text-slate-300 text-slate-700 hover:border-brand-red hover:text-brand-red transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                                <span>Kotak Masuk</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('admin.settings') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg border border-slate-800/50 text-slate-300 dark:text-slate-300 text-slate-700 hover:border-brand-red hover:text-brand-red transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                <span>Pengaturan Web</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Right Main Panel: CRUD -->
            <div class="col-span-1 lg:col-span-9 space-y-8 animate-fade-in-up">
                
                <div class="flex justify-between items-center gap-4 flex-wrap">
                    <div>
                        <h2 class="text-3xl font-extrabold text-slate-100 dark:text-slate-100 text-slate-900 uppercase">Kelola Solusi ITS & Produk</h2>
                        <p class="text-xs text-brand-light-grey">Tambahkan, ubah, atau hapus item katalog dari website utama</p>
                    </div>
                    
                    <button onclick="document.getElementById('add-product-modal').classList.remove('hidden')" class="px-5 py-2.5 rounded-lg bg-brand-red hover:bg-brand-red-dark text-white text-xs font-bold uppercase tracking-wider transition glow-red-hover flex items-center gap-1.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                        <span>Tambah Produk Baru</span>
                    </button>
                </div>

                <!-- Products Table List -->
                <div class="glass-card dark:glass-card glass-card-light rounded-xl border border-slate-800/60 overflow-hidden shadow-lg bg-black/35">
                    <table class="min-w-full divide-y divide-slate-800/80">
                        <thead class="bg-brand-black/50 text-[10px] uppercase font-bold tracking-wider text-slate-400">
                            <tr>
                                <th scope="col" class="px-6 py-4 text-left">Foto</th>
                                <th scope="col" class="px-6 py-4 text-left">Nama Solusi</th>
                                <th scope="col" class="px-6 py-4 text-left">Deskripsi Singkat</th>
                                <th scope="col" class="px-6 py-4 class-left">Tanggal Buat</th>
                                <th scope="col" class="px-6 py-4 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-850 text-xs text-brand-light-grey">
                            @forelse($products as $prod)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="w-12 h-12 rounded bg-slate-900 overflow-hidden flex items-center justify-center border border-slate-800">
                                            @if($prod->image_url)
                                                <img src="{{ Storage::disk(App\Models\CompanySetting::getVal('storage_disk', 'public'))->url($prod->image_url) }}" alt="img" class="w-full h-full object-cover">
                                            @else
                                                <svg class="w-6 h-6 text-brand-red/50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 font-bold text-slate-200">{{ $prod->title }}</td>
                                    <td class="px-6 py-4 max-w-xs truncate">{{ strip_tags($prod->description) }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">{{ $prod->created_at->format('d M Y') }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-center space-x-2">
                                        <!-- Edit trigger (simplified inline popup fill script) -->
                                        <button onclick="openEditModal({{ json_encode($prod) }})" class="text-blue-400 hover:text-blue-300 font-bold">Edit</button>
                                        <form method="POST" action="{{ route('admin.product.destroy', $prod->id) }}" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus produk ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-brand-red hover:text-brand-red-dark font-bold ml-2">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-8 text-center text-slate-500">Tidak ada produk terdaftar. Klik tombol Tambah Produk Baru di kanan atas.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div>{{ $products->links() }}</div>

            </div>
        </div>
    </div>
</section>

<!-- ADD PRODUCT MODAL DIALOG -->
<div id="add-product-modal" class="fixed inset-0 z-50 overflow-y-auto hidden bg-black/85 flex items-center justify-center p-4">
    <div class="glass-card rounded-2xl border border-slate-800 max-w-2xl w-full p-8 relative overflow-hidden bg-brand-black shadow-2xl">
        <div class="flex justify-between items-center pb-4 border-b border-slate-800/80 mb-6">
            <h3 class="text-xl font-bold text-slate-100 uppercase">Tambah Produk / Solusi Baru</h3>
            <button onclick="document.getElementById('add-product-modal').classList.add('hidden')" class="text-brand-light-grey hover:text-white">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>
        
        <form method="POST" action="{{ route('admin.product.store') }}" enctype="multipart/form-data" class="space-y-4 text-xs">
            @csrf
            <div>
                <label class="block font-bold uppercase text-slate-350 tracking-wider mb-1">Nama / Judul Produk *</label>
                <input type="text" name="title" required class="w-full px-4 py-2.5 rounded-lg glass-input text-sm focus:outline-none focus:border-brand-red">
            </div>
            <div>
                <label class="block font-bold uppercase text-slate-350 tracking-wider mb-1">Deskripsi Lengkap *</label>
                <textarea name="description" rows="4" required class="w-full px-4 py-2.5 rounded-lg glass-input text-sm focus:outline-none focus:border-brand-red"></textarea>
            </div>
            <div>
                <label class="block font-bold uppercase text-slate-350 tracking-wider mb-1">Fitur Utama & Spesifikasi Teknis (Satu fitur per baris)</label>
                <textarea name="features" rows="4" placeholder="Contoh:&#10;Catu Daya Solar Cell 100W&#10;Lampu LED Visibilitas Tinggi 500m&#10;Sertifikasi Kemenhub Hubdat" class="w-full px-4 py-2.5 rounded-lg glass-input text-sm focus:outline-none focus:border-brand-red"></textarea>
            </div>
            <div>
                <label class="block font-bold uppercase text-slate-350 tracking-wider mb-1">Foto / File Visual (Opsional)</label>
                <input type="file" name="image" accept="image/*" class="w-full px-3 py-2 text-slate-300 bg-slate-900 rounded-lg border border-slate-800">
                <span class="text-[9px] text-brand-light-grey mt-1 block">Foto diunggah secara aman dan disimpan di cloud storage terenkripsi jika terkonfigurasi.</span>
            </div>
            <div class="pt-4 flex justify-end gap-3">
                <button type="button" onclick="document.getElementById('add-product-modal').classList.add('hidden')" class="px-5 py-2.5 rounded border border-slate-700 hover:border-brand-red uppercase font-semibold">Batal</button>
                <button type="submit" class="px-5 py-2.5 bg-brand-red hover:bg-brand-red-dark text-white rounded uppercase font-semibold glow-red">Simpan</button>
            </div>
        </form>
    </div>
</div>

<!-- EDIT PRODUCT MODAL DIALOG -->
<div id="edit-product-modal" class="fixed inset-0 z-50 overflow-y-auto hidden bg-black/85 flex items-center justify-center p-4">
    <div class="glass-card rounded-2xl border border-slate-800 max-w-2xl w-full p-8 relative overflow-hidden bg-brand-black shadow-2xl">
        <div class="flex justify-between items-center pb-4 border-b border-slate-800/80 mb-6">
            <h3 class="text-xl font-bold text-slate-100 uppercase">Ubah Produk / Solusi</h3>
            <button onclick="document.getElementById('edit-product-modal').classList.add('hidden')" class="text-brand-light-grey hover:text-white">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>
        
        <form id="edit-form" method="POST" enctype="multipart/form-data" class="space-y-4 text-xs">
            @csrf
            @method('PUT')
            <div>
                <label class="block font-bold uppercase text-slate-350 tracking-wider mb-1">Nama / Judul Produk *</label>
                <input type="text" id="edit-title" name="title" required class="w-full px-4 py-2.5 rounded-lg glass-input text-sm focus:outline-none focus:border-brand-red">
            </div>
            <div>
                <label class="block font-bold uppercase text-slate-350 tracking-wider mb-1">Deskripsi Lengkap *</label>
                <textarea id="edit-description" name="description" rows="4" required class="w-full px-4 py-2.5 rounded-lg glass-input text-sm focus:outline-none focus:border-brand-red"></textarea>
            </div>
            <div>
                <label class="block font-bold uppercase text-slate-350 tracking-wider mb-1">Fitur Utama & Spesifikasi Teknis (Satu fitur per baris)</label>
                <textarea id="edit-features" name="features" rows="4" class="w-full px-4 py-2.5 rounded-lg glass-input text-sm focus:outline-none focus:border-brand-red"></textarea>
            </div>
            <div>
                <label class="block font-bold uppercase text-slate-350 tracking-wider mb-1">Ganti Foto / File Visual (Opsional)</label>
                <input type="file" name="image" accept="image/*" class="w-full px-3 py-2 text-slate-300 bg-slate-900 rounded-lg border border-slate-800">
                <span class="text-[9px] text-brand-light-grey mt-1 block">Biarkan kosong jika tidak ingin merubah gambar lama.</span>
            </div>
            <div class="pt-4 flex justify-end gap-3">
                <button type="button" onclick="document.getElementById('edit-product-modal').classList.add('hidden')" class="px-5 py-2.5 rounded border border-slate-700 hover:border-brand-red uppercase font-semibold">Batal</button>
                <button type="submit" class="px-5 py-2.5 bg-brand-red hover:bg-brand-red-dark text-white rounded uppercase font-semibold glow-red">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openEditModal(product) {
        document.getElementById('edit-form').action = '/admin/products/' + product.id;
        document.getElementById('edit-title').value = product.title;
        document.getElementById('edit-description').value = product.description;
        document.getElementById('edit-features').value = product.features || '';
        document.getElementById('edit-product-modal').classList.remove('hidden');
    }
</script>
@endsection
