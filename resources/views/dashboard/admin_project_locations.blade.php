@extends('layouts.admin')

@section('title', 'Panel Admin - Peta Project')

@section('content')
<section class="py-6 sm:py-12 relative bg-grid-pattern dark:bg-grid-pattern bg-grid-pattern-light">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 sm:gap-8">
            
            <!-- Left Sidebar Navigation -->
            <div class="col-span-1 lg:col-span-3">
                @include('dashboard.partials.sidebar')
            </div>

            <!-- Right Main Panel: Project Locations CRUD -->
            <div class="col-span-1 lg:col-span-9 space-y-6 sm:space-y-8 animate-fade-in-up">
                
                <div class="flex justify-between items-center gap-4 flex-wrap">
                    <div>
                        <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-100 dark:text-slate-100 uppercase">PETA PROJECT</h2>
                        <p class="text-xs text-brand-light-grey">Kelola lokasi project yang dikerjakan PT ARK — ditampilkan di peta pada halaman utama website.</p>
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

                {{-- Form Add Project Location --}}
                <div class="glass-card dark:glass-card glass-card-light rounded-xl border border-slate-800/80 p-6 bg-black/35 shadow-lg">
                    <h3 class="text-sm font-bold text-slate-100 uppercase tracking-wider mb-5 flex items-center gap-2">
                        <svg class="w-4 h-4 text-brand-red" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        Tambah Lokasi Project
                    </h3>

                    <form method="POST" action="{{ route('admin.project-locations.store') }}" class="space-y-4">
                        @csrf
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <!-- Nama Project -->
                            <div>
                                <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-1.5">Nama Project / Sistem *</label>
                                <input type="text" name="name" placeholder="Contoh: ATCS Simpang Lima Semarang" required
                                    class="w-full px-4 py-2.5 rounded-lg bg-slate-900 border border-slate-700 text-white text-xs focus:outline-none focus:border-brand-red transition placeholder-slate-500"
                                    value="{{ old('name') }}">
                            </div>

                            <!-- Tahun -->
                            <div>
                                <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-1.5">Tahun Pengerjaan</label>
                                <input type="number" name="year" placeholder="Contoh: 2023" min="2000" max="2100"
                                    class="w-full px-4 py-2.5 rounded-lg bg-slate-900 border border-slate-700 text-white text-xs focus:outline-none focus:border-brand-red transition"
                                    value="{{ old('year', date('Y')) }}">
                            </div>
                        </div>

                        <!-- Alamat Lengkap -->
                        <div>
                            <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-1.5">Alamat Lengkap / Lokasi * <span class="text-brand-light-grey font-normal normal-case">(digunakan untuk auto-geocode → koordinat peta)</span></label>
                            <textarea name="address" rows="2" required
                                placeholder="Contoh: Jl. Pahlawan No.1, Semarang Tengah, Kota Semarang, Jawa Tengah"
                                class="w-full px-4 py-2.5 rounded-lg bg-slate-900 border border-slate-700 text-white text-xs focus:outline-none focus:border-brand-red transition placeholder-slate-500 resize-none">{{ old('address') }}</textarea>
                        </div>

                        {{-- Optional Manual Lat/Lng Override --}}
                        <div class="rounded-lg bg-slate-900/50 border border-slate-800 p-4 space-y-2">
                            <p class="text-[10px] text-slate-400 font-semibold uppercase tracking-wider">⚙ Override Koordinat Manual <span class="font-normal normal-case text-slate-500">(opsional — isi jika geocoding gagal atau ingin tentukan koordinat secara manual)</span></p>
                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <label class="block text-[10px] font-bold text-slate-400 mb-1">Latitude</label>
                                    <input type="number" name="lat" step="any" placeholder="Contoh: -7.0051"
                                        class="w-full px-3 py-2 rounded-lg bg-slate-900 border border-slate-700 text-white text-xs focus:outline-none focus:border-brand-red transition placeholder-slate-600"
                                        value="{{ old('lat') }}">
                                </div>
                                <div>
                                    <label class="block text-[10px] font-bold text-slate-400 mb-1">Longitude</label>
                                    <input type="number" name="lng" step="any" placeholder="Contoh: 110.4381"
                                        class="w-full px-3 py-2 rounded-lg bg-slate-900 border border-slate-700 text-white text-xs focus:outline-none focus:border-brand-red transition placeholder-slate-600"
                                        value="{{ old('lng') }}">
                                </div>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <!-- Status -->
                            <div>
                                <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-1.5">Status</label>
                                <select name="status" class="w-full px-4 py-2.5 rounded-lg bg-slate-900 border border-slate-700 text-white text-xs focus:outline-none focus:border-brand-red transition">
                                    <option value="Selesai">Selesai</option>
                                    <option value="Berjalan">Sedang Berjalan</option>
                                    <option value="Maintenance">Maintenance</option>
                                </select>
                            </div>

                            <!-- Deskripsi singkat -->
                            <div>
                                <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-1.5">Deskripsi Singkat (Opsional)</label>
                                <input type="text" name="description" placeholder="Contoh: Pemasangan 12 unit APILL + ATCS"
                                    class="w-full px-4 py-2.5 rounded-lg bg-slate-900 border border-slate-700 text-white text-xs focus:outline-none focus:border-brand-red transition placeholder-slate-500"
                                    value="{{ old('description') }}">
                            </div>
                        </div>

                        <button type="submit" class="px-6 py-2.5 rounded-lg bg-brand-red hover:bg-red-700 text-white text-xs font-bold uppercase tracking-wider transition flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path></svg>
                            Tandai di Peta
                        </button>
                    </form>
                </div>

                {{-- Info Box --}}
                <div class="px-4 py-3 rounded-lg bg-blue-500/10 border border-blue-500/20 text-blue-300 text-xs flex items-start gap-2">
                    <svg class="w-4 h-4 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <p>Alamat yang dimasukkan akan di-<em>geocode</em> secara otomatis menggunakan Nominatim (OpenStreetMap). Pastikan alamat cukup spesifik agar pin peta muncul dengan tepat.</p>
                </div>

                {{-- Table Location List --}}
                <div class="glass-card dark:glass-card glass-card-light rounded-xl border border-slate-800/80 p-6 bg-black/35 shadow-lg">
                    <h3 class="text-sm font-bold text-slate-100 uppercase tracking-wider mb-5 flex items-center gap-2 justify-between">
                        <span class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-brand-red" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"></path></svg>
                            Daftar Lokasi Project di Peta
                        </span>
                        <span class="text-[10px] font-normal text-brand-light-grey bg-slate-800/60 px-2 py-1 rounded-full">{{ $locations->total() }} lokasi</span>
                    </h3>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs border-collapse">
                            <thead>
                                <tr class="border-b border-slate-800 text-slate-400 font-bold uppercase tracking-wider text-[10px]">
                                    <th class="py-3 px-4">Nama Project</th>
                                    <th class="py-3 px-4">Alamat</th>
                                    <th class="py-3 px-4">Tahun</th>
                                    <th class="py-3 px-4">Status</th>
                                    <th class="py-3 px-4">Koordinat</th>
                                    <th class="py-3 px-4 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($locations as $item)
                                    <tr class="border-b border-slate-850 hover:bg-slate-900/20 text-slate-300">
                                        <td class="py-3 px-4 font-bold text-white">{{ $item->name }}</td>
                                        <td class="py-3 px-4 max-w-xs">
                                            <span class="line-clamp-2">{{ $item->address }}</span>
                                            @if($item->description)
                                                <span class="text-[9px] text-brand-light-grey">{{ $item->description }}</span>
                                            @endif
                                        </td>
                                        <td class="py-3 px-4">{{ $item->year }}</td>
                                        <td class="py-3 px-4">
                                            <span class="px-2 py-0.5 rounded text-[9px] font-bold uppercase tracking-wider
                                                @if($item->status === 'Selesai') bg-green-500/15 text-green-400 border border-green-500/20
                                                @elseif($item->status === 'Berjalan') bg-blue-500/15 text-blue-400 border border-blue-500/20
                                                @else bg-yellow-500/15 text-yellow-400 border border-yellow-500/20 @endif">
                                                {{ $item->status }}
                                            </span>
                                        </td>
                                        <td class="py-3 px-4">
                                            @if($item->lat && $item->lng)
                                                <span class="inline-flex items-center gap-1 text-[9px] text-green-400 font-mono bg-green-500/10 border border-green-500/20 px-2 py-0.5 rounded">
                                                    <svg class="w-2.5 h-2.5 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                                                    {{ number_format($item->lat, 4) }}, {{ number_format($item->lng, 4) }}
                                                </span>
                                            @else
                                                <span class="inline-flex items-center gap-1 text-[9px] text-red-400 font-semibold bg-red-500/10 border border-red-500/20 px-2 py-0.5 rounded">
                                                    <svg class="w-2.5 h-2.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                                    Gagal — hapus & tambah ulang
                                                </span>
                                            @endif
                                        </td>
                                        <td class="py-3 px-4 text-right">
                                            <form method="POST" action="{{ route('admin.project-locations.destroy', $item->id) }}" 
                                                  onsubmit="return confirm('Hapus lokasi {{ $item->name }}?')" class="inline-block">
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
                                        <td colspan="6" class="text-center py-10 text-slate-500">
                                            Belum ada lokasi project. Tambahkan lokasi pertama di atas.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4">
                        {{ $locations->links() }}
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>
@endsection
