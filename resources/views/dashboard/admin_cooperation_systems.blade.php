@extends('layouts.admin')

@section('title', 'Panel Admin - Kelola Perangkat Terpasang')

@section('content')
<section class="py-20 relative bg-grid-pattern dark:bg-grid-pattern bg-grid-pattern-light">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            
            <!-- Left Sidebar Navigation -->
            <div class="col-span-1 lg:col-span-3">
                @include('dashboard.partials.sidebar')
            </div>

            <!-- Right Main Panel: Systems CRUD & System Categories -->
            <div class="col-span-1 lg:col-span-9 space-y-8 animate-fade-in-up">
                
                <div class="flex justify-between items-center gap-4 flex-wrap">
                    <div>
                        <h2 class="text-3xl font-extrabold text-slate-100 dark:text-slate-100 text-slate-900 uppercase">PERANGKAT TERPASANG</h2>
                        <p class="text-xs text-brand-light-grey">Kelola daftar unit perangkat cerdas APILL, ATCS, VMS, IoT, serta Kategori Sistem secara mandiri.</p>
                    </div>
                </div>

                @if(session('success'))
                    <div class="px-4 py-3 rounded-lg bg-green-500/10 border border-green-500/30 text-green-400 text-xs font-semibold">
                        ✓ {{ session('success') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="px-4 py-3 rounded-lg bg-red-500/10 border border-red-500/30 text-red-400 text-xs">
                        <ul class="list-disc list-inside space-y-1">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- Section 1: Kelola Kategori Sistem (Dinamis dari Admin) --}}
                <div class="glass-card dark:glass-card glass-card-light rounded-xl border border-slate-800/80 p-6 bg-black/35 shadow-lg">
                    <h3 class="text-sm font-bold text-slate-100 uppercase tracking-wider mb-4 flex items-center justify-between">
                        <span class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-brand-red" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h10M7 12h10m-5 5h5"></path></svg>
                            Kelola Kategori Sistem Mandiri
                        </span>
                        <span class="text-[10px] text-slate-400 font-normal">Kategori ini digunakan pada dropdown pilihan sistem</span>
                    </h3>

                    {{-- Form Tambah Kategori Baru --}}
                    <form method="POST" action="{{ route('admin.system-category.store') }}" class="flex flex-wrap md:flex-nowrap gap-3 mb-6">
                        @csrf
                        <input type="text" name="name" placeholder="Nama Kategori Baru (contoh: Radar Sensor & Camera)" required
                            class="flex-1 px-4 py-2 rounded-lg bg-slate-900 border border-slate-700 text-white text-xs focus:outline-none focus:border-brand-red transition placeholder-slate-500">
                        
                        <input type="color" name="color" value="#ef4444" title="Warna Badge Kategori"
                            class="w-10 h-9 p-1 rounded bg-slate-900 border border-slate-700 cursor-pointer">

                        <button type="submit" class="px-5 py-2 rounded-lg bg-brand-red hover:bg-red-700 text-white text-xs font-bold uppercase tracking-wider transition shrink-0">
                            + Tambah Kategori
                        </button>
                    </form>

                    {{-- List Kategori Yang Ada --}}
                    <div class="flex flex-wrap gap-2">
                        @forelse($systemCategories as $cat)
                            <div class="inline-flex items-center gap-2 bg-slate-900/90 border border-slate-700/80 px-3 py-1.5 rounded-lg text-xs text-slate-200">
                                <span class="w-2.5 h-2.5 rounded-full" style="background-color: {{ $cat->color }};"></span>
                                <span class="font-semibold">{{ $cat->name }}</span>
                                
                                <form method="POST" action="{{ route('admin.system-category.destroy', $cat->id) }}" onsubmit="return confirm('Hapus kategori {{ $cat->name }}?')" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-slate-400 hover:text-red-400 text-xs font-bold ml-1">&times;</button>
                                </form>
                            </div>
                        @empty
                            <span class="text-xs text-slate-500 italic">Belum ada kategori sistem khusus.</span>
                        @endforelse
                    </div>
                </div>

                {{-- Section 2: Form Add System --}}
                <div class="glass-card dark:glass-card glass-card-light rounded-xl border border-slate-800/80 p-6 bg-black/35 shadow-lg">
                    <h3 class="text-sm font-bold text-slate-100 uppercase tracking-wider mb-5 flex items-center gap-2">
                        <svg class="w-4 h-4 text-brand-red" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        Tambah Unit Sistem Baru
                    </h3>

                    <form method="POST" action="{{ route('admin.cooperation-systems.store') }}" class="space-y-4">
                        @csrf
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <!-- Nama Sistem -->
                            <div>
                                <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-1.5">Nama Perangkat / Unit Sistem *</label>
                                <input type="text" name="name" placeholder="Contoh: Smart Controller ARK-01 (Lot A)" required
                                    class="w-full px-4 py-2.5 rounded-lg bg-slate-900 border border-slate-700 text-white text-xs focus:outline-none focus:border-brand-red transition placeholder-slate-500"
                                    value="{{ old('name') }}">
                            </div>

                            <!-- Kategori (Dynamic from systemCategories) -->
                            <div>
                                <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-1.5">Kategori Sistem *</label>
                                <select name="category" required class="w-full px-4 py-2.5 rounded-lg bg-slate-900 border border-slate-700 text-white text-xs focus:outline-none focus:border-brand-red transition">
                                    <option value="">— Pilih Kategori Sistem —</option>
                                    @foreach($systemCategories as $cat)
                                        <option value="{{ $cat->name }}">{{ $cat->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <!-- Lokasi -->
                            <div>
                                <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-1.5">Lokasi Pemasangan *</label>
                                <input type="text" name="location" placeholder="Contoh: Surakarta, Jawa Tengah" required
                                    class="w-full px-4 py-2.5 rounded-lg bg-slate-900 border border-slate-700 text-white text-xs focus:outline-none focus:border-brand-red transition placeholder-slate-500"
                                    value="{{ old('location') }}">
                            </div>

                            <!-- Tanggal Dipasang -->
                            <div>
                                <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-1.5">Tanggal/Waktu Pemasangan *</label>
                                <input type="text" name="installed_date" placeholder="Contoh: Januari 2023, Mei 2024" required
                                    class="w-full px-4 py-2.5 rounded-lg bg-slate-900 border border-slate-700 text-white text-xs focus:outline-none focus:border-brand-red transition placeholder-slate-500"
                                    value="{{ old('installed_date') }}">
                            </div>
                        </div>

                        <button type="submit" class="px-6 py-2.5 rounded-lg bg-brand-red hover:bg-red-700 text-white text-xs font-bold uppercase tracking-wider transition flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                            Tambah Sistem
                        </button>
                    </form>
                </div>

                <!-- Real-time Searchbar -->
                <div class="relative">
                    <input type="text" onkeyup="filterSystemRows(this.value)" placeholder="🔍 Cari perangkat, kategori, lokasi, atau tanggal..." class="w-full px-4 py-3 rounded-xl glass-input text-sm text-slate-800 dark:text-slate-100 bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-800 focus:outline-none focus:border-brand-red transition shadow-sm">
                </div>

                {{-- Table System List --}}
                <div class="glass-card dark:glass-card glass-card-light rounded-xl border border-slate-800/80 p-6 bg-black/35 shadow-lg">
                    <h3 class="text-sm font-bold text-slate-100 uppercase tracking-wider mb-5 flex items-center gap-2 justify-between">
                        <span class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-brand-red" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                            Daftar Unit Terpasang
                        </span>
                        <span class="text-[10px] font-normal text-brand-light-grey bg-slate-800/60 px-2 py-1 rounded-full">{{ $systems->total() }} total</span>
                    </h3>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs border-collapse">
                            <thead>
                                <tr class="border-b border-slate-800 text-slate-400 font-bold uppercase tracking-wider text-[10px]">
                                    <th class="py-3 px-4">Nama Sistem</th>
                                    <th class="py-3 px-4">Kategori</th>
                                    <th class="py-3 px-4">Lokasi</th>
                                    <th class="py-3 px-4">Waktu Pasang</th>
                                    <th class="py-3 px-4 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($systems as $item)
                                    <tr class="border-b border-slate-850 hover:bg-slate-900/20 text-slate-300">
                                        <td class="py-3 px-4 font-bold text-white">{{ $item->name }}</td>
                                        <td class="py-3 px-4">
                                            <span class="px-2 py-0.5 rounded text-[10px] font-semibold bg-slate-800 text-slate-300 border border-slate-700">
                                                {{ $item->category }}
                                            </span>
                                        </td>
                                        <td class="py-3 px-4">{{ $item->location }}</td>
                                        <td class="py-3 px-4">{{ $item->installed_date }}</td>
                                        <td class="py-3 px-4 text-right space-x-2 whitespace-nowrap">
                                            <button type="button" onclick="openEditModal({{ json_encode($item) }})" class="px-2 py-1 rounded text-[10px] font-bold border border-slate-700 text-blue-400 hover:border-blue-500 hover:text-blue-300 transition">
                                                Edit
                                            </button>
                                            <form method="POST" action="{{ route('admin.cooperation-systems.destroy', $item->id) }}" 
                                                  onsubmit="return confirm('Hapus {{ $item->name }}?')" class="inline-block">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="px-2 py-1 rounded text-[10px] font-bold border border-slate-700 text-slate-400 hover:border-red-500 hover:text-red-500 transition">
                                                    Hapus
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-10 text-slate-500">Belum ada data perangkat terpasang.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4">
                        {{ $systems->links() }}
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>

<!-- EDIT SYSTEM MODAL DIALOG -->
<div id="edit-system-modal" class="fixed inset-0 z-50 overflow-y-auto hidden bg-black/85 flex items-center justify-center p-4">
    <div class="glass-card rounded-2xl border border-slate-800 max-w-xl w-full p-8 relative overflow-hidden bg-brand-black shadow-2xl">
        <div class="flex justify-between items-center pb-4 border-b border-slate-800/80 mb-6">
            <h3 class="text-lg font-bold text-slate-100 uppercase">Ubah Unit Sistem</h3>
            <button onclick="closeEditModal()" class="text-brand-light-grey hover:text-white">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>
        
        <form id="edit-system-form" method="POST" class="space-y-4 text-xs">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <!-- Nama Sistem -->
                <div>
                    <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-1.5">Nama Perangkat / Unit Sistem *</label>
                    <input type="text" id="edit-name" name="name" required
                        class="w-full px-4 py-2.5 rounded-lg bg-slate-900 border border-slate-700 text-white text-xs focus:outline-none focus:border-brand-red transition">
                </div>

                <!-- Kategori -->
                <div>
                    <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-1.5">Kategori Sistem *</label>
                    <select id="edit-category" name="category" required class="w-full px-4 py-2.5 rounded-lg bg-slate-900 border border-slate-700 text-white text-xs focus:outline-none focus:border-brand-red transition">
                        @foreach($systemCategories as $cat)
                            <option value="{{ $cat->name }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <!-- Lokasi -->
                <div>
                    <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-1.5">Lokasi Pemasangan *</label>
                    <input type="text" id="edit-location" name="location" required
                        class="w-full px-4 py-2.5 rounded-lg bg-slate-900 border border-slate-700 text-white text-xs focus:outline-none focus:border-brand-red transition">
                </div>

                <!-- Tanggal Dipasang -->
                <div>
                    <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-1.5">Tanggal/Waktu Pemasangan *</label>
                    <input type="text" id="edit-installed-date" name="installed_date" required
                        class="w-full px-4 py-2.5 rounded-lg bg-slate-900 border border-slate-700 text-white text-xs focus:outline-none focus:border-brand-red transition">
                </div>
            </div>

            <div class="pt-4 flex justify-end gap-3">
                <button type="button" onclick="closeEditModal()" class="px-5 py-2.5 rounded border border-slate-700 hover:border-brand-red uppercase font-semibold text-slate-300">Batal</button>
                <button type="submit" class="px-5 py-2.5 bg-brand-red hover:bg-red-700 text-white rounded uppercase font-semibold">Simpan</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openEditModal(system) {
        document.getElementById('edit-system-form').action = '/admin/cooperation-systems/' + system.id;
        document.getElementById('edit-name').value = system.name;
        document.getElementById('edit-category').value = system.category;
        document.getElementById('edit-location').value = system.location;
        document.getElementById('edit-installed-date').value = system.installed_date;
        document.getElementById('edit-system-modal').classList.remove('hidden');
    }

    function closeEditModal() {
        document.getElementById('edit-system-modal').classList.add('hidden');
    }

    function filterSystemRows(query) {
        const q = query.toLowerCase().trim();
        const rows = document.querySelectorAll('tbody tr');
        rows.forEach(row => {
            const text = row.innerText.toLowerCase();
            row.style.display = text.includes(q) ? '' : 'none';
        });
    }
</script>
@endsection
