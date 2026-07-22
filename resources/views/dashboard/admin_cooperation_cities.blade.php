@extends('layouts.admin')

@section('title', 'Panel Admin - Kelola Kota Kerjasama')

@section('content')
<section class="py-20 relative bg-grid-pattern dark:bg-grid-pattern bg-grid-pattern-light">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            
            <!-- Left Sidebar Navigation -->
            <div class="col-span-1 lg:col-span-3">
                @include('dashboard.partials.sidebar')
            </div>

            <!-- Right Main Panel: Cities CRUD -->
            <div class="col-span-1 lg:col-span-9 space-y-8 animate-fade-in-up">
                
                <div class="flex justify-between items-center gap-4 flex-wrap">
                    <div>
                        <h2 class="text-3xl font-extrabold text-slate-100 dark:text-slate-100 text-slate-900 uppercase">KOTA KERJASAMA</h2>
                        <p class="text-xs text-brand-light-grey">Kelola daftar kota/kabupaten mitra pemasangan sistem ITS.</p>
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

                {{-- Form Add City --}}
                <div class="glass-card dark:glass-card glass-card-light rounded-xl border border-slate-800/80 p-6 bg-black/35 shadow-lg">
                    <h3 class="text-sm font-bold text-slate-100 uppercase tracking-wider mb-5 flex items-center gap-2">
                        <svg class="w-4 h-4 text-brand-red" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        Tambah Kota Kerjasama Baru
                    </h3>

                    <form method="POST" action="{{ route('admin.cooperation-cities.store') }}" class="space-y-4">
                        @csrf
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <!-- Nama Kota -->
                            <div>
                                <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-1.5">Nama Kota/Kabupaten *</label>
                                <input type="text" name="city" placeholder="Contoh: Denpasar, Surakarta" required
                                    class="w-full px-4 py-2.5 rounded-lg bg-slate-900 border border-slate-700 text-white text-xs focus:outline-none focus:border-brand-red transition placeholder-slate-500"
                                    value="{{ old('city') }}">
                            </div>

                            <!-- Provinsi -->
                            <div>
                                <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-1.5">Provinsi *</label>
                                <input type="text" name="province" placeholder="Contoh: Bali, Jawa Tengah" required
                                    class="w-full px-4 py-2.5 rounded-lg bg-slate-900 border border-slate-700 text-white text-xs focus:outline-none focus:border-brand-red transition placeholder-slate-500"
                                    value="{{ old('province') }}">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <!-- Tahun Pemasangan -->
                            <div>
                                <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-1.5">Tahun Pemasangan *</label>
                                <input type="number" name="installed_year" placeholder="Contoh: 2021" required min="2000" max="2100"
                                    class="w-full px-4 py-2.5 rounded-lg bg-slate-900 border border-slate-700 text-white text-xs focus:outline-none focus:border-brand-red transition"
                                    value="{{ old('installed_year', date('Y')) }}">
                            </div>
                        </div>

                        <!-- Institusi Mitra Dinamis -->
                        <div>
                            <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-1.5">Institusi Mitra (Pilih Perusahaan Kerja Sama)</label>
                            <div id="add-institutions-container" class="space-y-2">
                                <!-- JS will insert elements here -->
                            </div>
                        </div>

                        <button type="submit" class="px-6 py-2.5 rounded-lg bg-brand-red hover:bg-red-700 text-white text-xs font-bold uppercase tracking-wider transition flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                            Tambah Kota
                        </button>
                    </form>
                </div>

                <!-- Real-time Searchbar -->
                <div class="relative">
                    <input type="text" onkeyup="filterCityRows(this.value)" placeholder="🔍 Cari kota, provinsi, institusi mitra, atau tahun..." class="w-full px-4 py-3 rounded-xl glass-input text-sm text-slate-800 dark:text-slate-100 bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-800 focus:outline-none focus:border-brand-red transition shadow-sm">
                </div>

                {{-- Table City List --}}
                <div class="glass-card dark:glass-card glass-card-light rounded-xl border border-slate-800/80 p-6 bg-black/35 shadow-lg">
                    <h3 class="text-sm font-bold text-slate-100 uppercase tracking-wider mb-5 flex items-center gap-2 justify-between">
                        <span class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-brand-red" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path></svg>
                            Daftar Kota Kerjasama
                        </span>
                        <span class="text-[10px] font-normal text-brand-light-grey bg-slate-800/60 px-2 py-1 rounded-full">{{ $cities->total() }} total</span>
                    </h3>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs border-collapse">
                            <thead>
                                <tr class="border-b border-slate-800 text-slate-400 font-bold uppercase tracking-wider text-[10px]">
                                    <th class="py-3 px-4">Kota/Kabupaten</th>
                                    <th class="py-3 px-4">Provinsi</th>
                                    <th class="py-3 px-4">Institusi Mitra</th>
                                    <th class="py-3 px-4">Tahun</th>
                                    <th class="py-3 px-4">Koordinat Peta</th>
                                    <th class="py-3 px-4 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($cities as $item)
                                    <tr class="border-b border-slate-850 hover:bg-slate-900/20 text-slate-300">
                                        <td class="py-3 px-4 font-bold text-white">{{ $item->city }}</td>
                                        <td class="py-3 px-4">{{ $item->province }}</td>
                                        <td class="py-3 px-4 max-w-sm">
                                            @if(!empty($item->partner_companies) && $item->partner_companies->isNotEmpty())
                                                <div class="flex flex-wrap gap-1">
                                                    @foreach($item->partner_companies as $company)
                                                        <span class="inline-block bg-slate-800/80 px-2 py-0.5 rounded text-[9px] text-slate-300 border border-slate-700">{{ $company->name }}</span>
                                                    @endforeach
                                                </div>
                                            @elseif(!empty($item->partner_institution))
                                                <span class="text-slate-400 italic text-[10px]">{{ is_array($item->partner_institution) ? implode(', ', $item->partner_institution) : $item->partner_institution }}</span>
                                            @else
                                                <span class="text-slate-500 italic">—</span>
                                            @endif
                                        </td>
                                        <td class="py-3 px-4">{{ $item->installed_year }}</td>
                                        <td class="py-3 px-4 font-mono text-[10px]">
                                            @if($item->lat && $item->lng)
                                                <span class="text-green-400 flex items-center gap-1">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-green-500"></span>
                                                    {{ number_format($item->lat, 4) }}, {{ number_format($item->lng, 4) }}
                                                </span>
                                            @else
                                                <span class="text-slate-500 italic">Belum terdeteksi</span>
                                            @endif
                                        </td>
                                        <td class="py-3 px-4 text-right space-x-2 whitespace-nowrap">
                                            <button type="button" onclick="openEditModal({{ json_encode($item) }})" class="px-2 py-1 rounded text-[10px] font-bold border border-slate-700 text-blue-400 hover:border-blue-500 hover:text-blue-300 transition">
                                                Edit
                                            </button>
                                            <form method="POST" action="{{ route('admin.cooperation-cities.destroy', $item->id) }}" 
                                                  onsubmit="return confirm('Hapus {{ $item->city }}?')" class="inline-block">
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
                                        <td colspan="5" class="text-center py-10 text-slate-500">Belum ada data kota kerjasama.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4">
                        {{ $cities->links() }}
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>

<!-- EDIT CITY MODAL DIALOG -->
<div id="edit-city-modal" class="fixed inset-0 z-50 overflow-y-auto hidden bg-black/85 flex items-center justify-center p-4">
    <div class="glass-card rounded-2xl border border-slate-800 max-w-xl w-full p-8 relative overflow-hidden bg-brand-black shadow-2xl">
        <div class="flex justify-between items-center pb-4 border-b border-slate-800/80 mb-6">
            <h3 class="text-lg font-bold text-slate-100 uppercase">Ubah Kota Kerjasama</h3>
            <button onclick="closeEditModal()" class="text-brand-light-grey hover:text-white">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>
        
        <form id="edit-city-form" method="POST" class="space-y-4 text-xs">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <!-- Nama Kota -->
                <div>
                    <label class="block text-xs font-bold text-slate-350 uppercase tracking-wider mb-1.5">Nama Kota/Kabupaten *</label>
                    <input type="text" id="edit-city" name="city" required
                        class="w-full px-4 py-2.5 rounded-lg bg-slate-900 border border-slate-700 text-white text-xs focus:outline-none focus:border-brand-red transition">
                </div>

                <!-- Provinsi -->
                <div>
                    <label class="block text-xs font-bold text-slate-350 uppercase tracking-wider mb-1.5">Provinsi *</label>
                    <input type="text" id="edit-province" name="province" required
                        class="w-full px-4 py-2.5 rounded-lg bg-slate-900 border border-slate-700 text-white text-xs focus:outline-none focus:border-brand-red transition">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <!-- Tahun Pemasangan -->
                <div>
                    <label class="block text-xs font-bold text-slate-350 uppercase tracking-wider mb-1.5">Tahun Pemasangan *</label>
                    <input type="number" id="edit-installed-year" name="installed_year" required min="2000" max="2100"
                        class="w-full px-4 py-2.5 rounded-lg bg-slate-900 border border-slate-700 text-white text-xs focus:outline-none focus:border-brand-red transition">
                </div>
            </div>

            <!-- Institusi Mitra Dinamis -->
            <div>
                <label class="block text-xs font-bold text-slate-350 uppercase tracking-wider mb-1.5">Institusi Mitra (Pilih Perusahaan Kerja Sama)</label>
                <div id="edit-institutions-container" class="space-y-2">
                    <!-- JS will insert elements here -->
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
    // List of companies printed from blade to JS
    const companiesList = @json($companies);

    // Initializer for dynamic dropdowns
    function initDynamicSelects(containerId, initialValues = []) {
        const container = document.getElementById(containerId);
        container.innerHTML = ''; // clear it first
        
        if (initialValues.length === 0) {
            addNewInstitutionSelect(containerId);
        } else {
            initialValues.forEach(val => {
                addNewInstitutionSelect(containerId, val);
            });
            // Append one more empty select at the bottom
            addNewInstitutionSelect(containerId);
        }
    }

    function handleInstitutionSelectChange(selectElement, containerId) {
        const container = document.getElementById(containerId);
        const selects = container.querySelectorAll('select');
        const lastSelect = selects[selects.length - 1];
        
        // If the last dropdown has been set, add a new empty dropdown below it
        if (selectElement === lastSelect && selectElement.value !== '') {
            addNewInstitutionSelect(containerId);
        }
    }

    function addNewInstitutionSelect(containerId, value = '') {
        const container = document.getElementById(containerId);
        const div = document.createElement('div');
        div.className = 'flex items-center gap-2 mt-2';
        
        const select = document.createElement('select');
        select.name = 'partner_institutions[]';
        select.className = 'w-full px-4 py-2.5 rounded-lg bg-slate-900 border border-slate-700 text-white text-xs focus:outline-none focus:border-brand-red transition';
        select.onchange = function() { handleInstitutionSelectChange(this, containerId); };
        
        const emptyOption = document.createElement('option');
        emptyOption.value = '';
        emptyOption.text = '-- Pilih Perusahaan Kerja Sama --';
        select.appendChild(emptyOption);
        
        companiesList.forEach(company => {
            const option = document.createElement('option');
            option.value = company.id;
            option.text = company.name;
            if (company.id == value) {
                option.selected = true;
            }
            select.appendChild(option);
        });
        
        const removeBtn = document.createElement('button');
        removeBtn.type = 'button';
        removeBtn.className = 'text-brand-red hover:text-red-400 font-bold px-2.5 py-1 text-base transition duration-150';
        removeBtn.innerHTML = '&times;';
        removeBtn.onclick = function() {
            div.remove();
            // Ensure there is always at least one select box
            if (container.querySelectorAll('select').length === 0) {
                addNewInstitutionSelect(containerId);
            }
        };
        
        div.appendChild(select);
        div.appendChild(removeBtn);
        container.appendChild(div);
    }

    // Modal helpers
    function openEditModal(city) {
        document.getElementById('edit-city-form').action = '/admin/cooperation-cities/' + city.id;
        document.getElementById('edit-city').value = city.city;
        document.getElementById('edit-province').value = city.province;
        document.getElementById('edit-installed-year').value = city.installed_year;
        
        // Handle loading dynamic institutions
        let institutions = [];
        if (city.partner_institution) {
            if (Array.isArray(city.partner_institution)) {
                institutions = city.partner_institution;
            } else {
                try {
                    institutions = JSON.parse(city.partner_institution);
                } catch(e) {
                    institutions = [];
                }
            }
        }
        
        initDynamicSelects('edit-institutions-container', institutions);
        document.getElementById('edit-city-modal').classList.remove('hidden');
    }

    function closeEditModal() {
        document.getElementById('edit-city-modal').classList.add('hidden');
    }

    // Initialize Add form selects on page load
    document.addEventListener('DOMContentLoaded', function() {
        initDynamicSelects('add-institutions-container');
    });

    function filterCityRows(query) {
        const q = query.toLowerCase().trim();
        const rows = document.querySelectorAll('tbody tr');
        rows.forEach(row => {
            const text = row.innerText.toLowerCase();
            row.style.display = text.includes(q) ? '' : 'none';
        });
    }
</script>
@endsection
