@extends('layouts.admin')

@section('title', 'Panel Admin - Kelola Mitra Kerjasama')

@section('content')
<section class="py-20 relative bg-grid-pattern dark:bg-grid-pattern bg-grid-pattern-light">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            
            <!-- Left Sidebar Navigation -->
            <div class="col-span-1 lg:col-span-3">
                @include('dashboard.partials.sidebar')
            </div>

            <!-- Right Main Panel: Companies CRUD -->
            <div class="col-span-1 lg:col-span-9 space-y-8 animate-fade-in-up">
                
                <div class="flex justify-between items-center gap-4 flex-wrap">
                    <div>
                        <h2 class="text-3xl font-extrabold text-slate-100 dark:text-slate-100 text-slate-900 uppercase">MITRA KERJASAMA</h2>
                        <p class="text-xs text-brand-light-grey">Kelola daftar instansi pemerintah, BUMN, dan kontraktor mitra kerja sama.</p>
                    </div>
                </div>

                {{-- Form Add Company --}}
                <div class="glass-card dark:glass-card glass-card-light rounded-xl border border-slate-800/80 p-6 bg-black/35 shadow-lg">
                    <h3 class="text-sm font-bold text-slate-100 uppercase tracking-wider mb-5 flex items-center gap-2">
                        <svg class="w-4 h-4 text-brand-red" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        Tambah Mitra Kerjasama Baru
                    </h3>

                    <form method="POST" action="{{ route('admin.cooperation-companies.store') }}" class="space-y-4">
                        @csrf
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <!-- Nama Perusahaan -->
                            <div>
                                <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-1.5">Nama Perusahaan/Instansi *</label>
                                <input type="text" name="name" placeholder="Contoh: PT Jasa Marga, Dinas Perhubungan Kota Solo" required
                                    class="w-full px-4 py-2.5 rounded-lg bg-slate-900 border border-slate-700 text-white text-xs focus:outline-none focus:border-brand-red transition placeholder-slate-500"
                                    value="{{ old('name') }}">
                            </div>

                            <!-- Kategori -->
                            <div>
                                <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-1.5">Kategori Mitra *</label>
                                <select name="category" required class="w-full px-4 py-2.5 rounded-lg bg-slate-900 border border-slate-700 text-white text-xs focus:outline-none focus:border-brand-red transition">
                                    <option value="Instansi Pemerintah">Instansi Pemerintah</option>
                                    <option value="BUMN / Operator Tol">BUMN / Operator Tol</option>
                                    <option value="Kontraktor Infrastruktur">Kontraktor Infrastruktur</option>
                                    <option value="Partner Teknologi">Partner Teknologi</option>
                                </select>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <!-- Tahun Mulai Kerja Sama -->
                            <div>
                                <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-1.5">Mulai Tahun Kerja Sama</label>
                                <input type="number" name="cooperation_since" placeholder="Contoh: 2018" min="1900" max="2100"
                                    class="w-full px-4 py-2.5 rounded-lg bg-slate-900 border border-slate-700 text-white text-xs focus:outline-none focus:border-brand-red transition placeholder-slate-500"
                                    value="{{ old('cooperation_since') }}">
                            </div>

                            <!-- Tahun Selesai Kerja Sama -->
                            <div>
                                <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-1.5">Hingga Tahun (Kosongkan jika masih aktif)</label>
                                <input type="number" name="cooperation_until" placeholder="Contoh: 2024" min="1900" max="2100"
                                    class="w-full px-4 py-2.5 rounded-lg bg-slate-900 border border-slate-700 text-white text-xs focus:outline-none focus:border-brand-red transition placeholder-slate-500"
                                    value="{{ old('cooperation_until') }}">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 gap-4">
                            <!-- Proyek / Pekerjaan -->
                            <div>
                                <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-1.5">Pekerjaan / Detail Proyek *</label>
                                <input type="text" name="projects" placeholder="Contoh: Integrasi Pusat Kendali ATCS, Penyediaan VMS Tol" required
                                    class="w-full px-4 py-2.5 rounded-lg bg-slate-900 border border-slate-700 text-white text-xs focus:outline-none focus:border-brand-red transition placeholder-slate-500"
                                    value="{{ old('projects') }}">
                            </div>
                        </div>

                        <button type="submit" class="px-6 py-2.5 rounded-lg bg-brand-red hover:bg-red-700 text-white text-xs font-bold uppercase tracking-wider transition flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                            Tambah Mitra Kerjasama
                        </button>
                    </form>
                </div>

                <!-- Real-time Searchbar -->
                <div class="relative">
                    <input type="text" onkeyup="filterCompanyRows(this.value)" placeholder="🔍 Cari mitra, kategori, atau proyek..." class="w-full px-4 py-3 rounded-xl glass-input text-sm text-slate-800 dark:text-slate-100 bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-800 focus:outline-none focus:border-brand-red transition shadow-sm">
                </div>

                {{-- Table Company List --}}
                <div class="glass-card dark:glass-card glass-card-light rounded-xl border border-slate-800/80 p-6 bg-black/35 shadow-lg">
                    <h3 class="text-sm font-bold text-slate-100 uppercase tracking-wider mb-5 flex items-center gap-2 justify-between">
                        <span class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-brand-red" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                            Daftar Mitra Kerjasama
                        </span>
                        <span class="text-[10px] font-normal text-brand-light-grey bg-slate-800/60 px-2 py-1 rounded-full">{{ $companies->total() }} total</span>
                    </h3>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs border-collapse">
                            <thead>
                                <tr class="border-b border-slate-800 text-slate-400 font-bold uppercase tracking-wider text-[10px]">
                                    <th class="py-3 px-4">Nama Perusahaan/Instansi</th>
                                    <th class="py-3 px-4">Kategori</th>
                                    <th class="py-3 px-4">Tahun Kerja Sama</th>
                                    <th class="py-3 px-4">Proyek</th>
                                    <th class="py-3 px-4 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($companies as $item)
                                    <tr class="border-b border-slate-850 hover:bg-slate-900/20 text-slate-300">
                                        <td class="py-3 px-4 font-bold text-white">{{ $item->name }}</td>
                                        <td class="py-3 px-4">{{ $item->category }}</td>
                                        <td class="py-3 px-4">
                                            @if($item->cooperation_since)
                                                {{ $item->cooperation_since }} &ndash; {{ $item->cooperation_until ?: 'Sekarang' }}
                                            @else
                                                <span class="text-slate-500 italic">&mdash;</span>
                                            @endif
                                        </td>
                                        <td class="py-3 px-4">{{ $item->projects }}</td>
                                        <td class="py-3 px-4 text-right space-x-2 whitespace-nowrap">
                                            <button type="button" onclick="openEditModal({{ json_encode($item) }})" class="px-2 py-1 rounded text-[10px] font-bold border border-slate-700 text-blue-400 hover:border-blue-500 hover:text-blue-300 transition">
                                                Edit
                                            </button>
                                            <form method="POST" action="{{ route('admin.cooperation-companies.destroy', $item->id) }}" 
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
                                        <td colspan="5" class="text-center py-10 text-slate-500">Belum ada data mitra kerjasama.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4">
                        {{ $companies->links() }}
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>
@endsection

<!-- EDIT COMPANY MODAL DIALOG -->
<div id="edit-company-modal" class="fixed inset-0 z-50 overflow-y-auto hidden bg-black/85 flex items-center justify-center p-4">
    <div class="glass-card rounded-2xl border border-slate-800 max-w-xl w-full p-8 relative overflow-hidden bg-brand-black shadow-2xl">
        <div class="flex justify-between items-center pb-4 border-b border-slate-800/80 mb-6">
            <h3 class="text-lg font-bold text-slate-100 uppercase">Ubah Mitra Kerjasama</h3>
            <button onclick="closeEditModal()" class="text-brand-light-grey hover:text-white">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>
        
        <form id="edit-company-form" method="POST" class="space-y-4 text-xs">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <!-- Nama Perusahaan -->
                <div>
                    <label class="block text-xs font-bold text-slate-350 uppercase tracking-wider mb-1.5">Nama Perusahaan/Instansi *</label>
                    <input type="text" id="edit-name" name="name" required
                        class="w-full px-4 py-2.5 rounded-lg bg-slate-900 border border-slate-700 text-white text-xs focus:outline-none focus:border-brand-red transition">
                </div>

                <!-- Kategori -->
                <div>
                    <label class="block text-xs font-bold text-slate-350 uppercase tracking-wider mb-1.5">Kategori Mitra *</label>
                    <select id="edit-category" name="category" required class="w-full px-4 py-2.5 rounded-lg bg-slate-900 border border-slate-700 text-white text-xs focus:outline-none focus:border-brand-red transition">
                        <option value="Instansi Pemerintah">Instansi Pemerintah</option>
                        <option value="BUMN / Operator Tol">BUMN / Operator Tol</option>
                        <option value="Kontraktor Infrastruktur">Kontraktor Infrastruktur</option>
                        <option value="Partner Teknologi">Partner Teknologi</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <!-- Tahun Mulai Kerja Sama -->
                <div>
                    <label class="block text-xs font-bold text-slate-350 uppercase tracking-wider mb-1.5">Mulai Tahun Kerja Sama</label>
                    <input type="number" id="edit-cooperation-since" name="cooperation_since" min="1900" max="2100"
                        class="w-full px-4 py-2.5 rounded-lg bg-slate-900 border border-slate-700 text-white text-xs focus:outline-none focus:border-brand-red transition">
                </div>

                <!-- Tahun Selesai Kerja Sama -->
                <div>
                    <label class="block text-xs font-bold text-slate-355 uppercase tracking-wider mb-1.5">Hingga Tahun (Kosongkan jika masih aktif)</label>
                    <input type="number" id="edit-cooperation-until" name="cooperation_until" min="1900" max="2100"
                        class="w-full px-4 py-2.5 rounded-lg bg-slate-900 border border-slate-700 text-white text-xs focus:outline-none focus:border-brand-red transition">
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4">
                <!-- Proyek / Pekerjaan -->
                <div>
                    <label class="block text-xs font-bold text-slate-350 uppercase tracking-wider mb-1.5">Pekerjaan / Detail Proyek *</label>
                    <input type="text" id="edit-projects" name="projects" required
                        class="w-full px-4 py-2.5 rounded-lg bg-slate-900 border border-slate-700 text-white text-xs focus:outline-none focus:border-brand-red transition">
                </div>
            </div>

            <div class="pt-4 flex justify-end gap-3">
                <button type="button" onclick="closeEditModal()" class="px-5 py-2.5 rounded border border-slate-700 hover:border-brand-red uppercase font-semibold">Batal</button>
                <button type="submit" class="px-5 py-2.5 bg-brand-red hover:bg-brand-red-dark text-white rounded uppercase font-semibold glow-red">Simpan</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openEditModal(company) {
        document.getElementById('edit-company-form').action = '/admin/cooperation-companies/' + company.id;
        document.getElementById('edit-name').value = company.name;
        document.getElementById('edit-category').value = company.category;
        document.getElementById('edit-cooperation-since').value = company.cooperation_since || '';
        document.getElementById('edit-cooperation-until').value = company.cooperation_until || '';
        document.getElementById('edit-projects').value = company.projects;
        document.getElementById('edit-company-modal').classList.remove('hidden');
    }

    function closeEditModal() {
        document.getElementById('edit-company-modal').classList.add('hidden');
    }

    function filterCompanyRows(query) {
        const q = query.toLowerCase().trim();
        const rows = document.querySelectorAll('tbody tr');
        rows.forEach(row => {
            const text = row.innerText.toLowerCase();
            row.style.display = text.includes(q) ? '' : 'none';
        });
    }
</script>
