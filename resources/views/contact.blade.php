@extends('layouts.app')

@section('title', 'Kontak')

@section('content')
<section class="py-20 relative bg-grid-pattern dark:bg-grid-pattern bg-grid-pattern-light">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Page Header -->
        <div class="text-left mb-12">
            <span class="text-brand-red font-bold text-sm tracking-wider uppercase">Hubungi Kami</span>
            <h1 class="text-4xl font-extrabold tracking-tight mt-2 text-black dark:text-slate-100 uppercase">HUBUNGI PT ANDALAN REKA KARYA</h1>
            <p class="text-xs text-black dark:text-brand-light-grey mt-1">Diskusikan Kebutuhan Rekayasa Lalu Lintas & Jalan Tol Anda</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">
            <!-- Left Column: Contact details & Map -->
            <div class="col-span-1 lg:col-span-5 space-y-6">
                <!-- Details Card -->
                <div class="glass-card-light dark:glass-card rounded-2xl border border-slate-200 dark:border-slate-800/60 p-8 shadow-xl">
                    <h2 class="text-xl font-bold text-black dark:text-slate-100 mb-6 uppercase">Informasi Kontak</h2>
                    
                    <div class="space-y-6">
                        <div class="flex items-start gap-4">
                            <div class="p-3 rounded-lg bg-brand-red/10 border border-brand-red/20 text-brand-red shrink-0">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                            </div>
                            <div>
                                <h4 class="font-bold text-black dark:text-slate-200 text-sm">Alamat Kantor Pusat</h4>
                                <p class="text-xs text-black dark:text-brand-light-grey mt-1 leading-relaxed">{{ $address }}</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-4">
                            <div class="p-3 rounded-lg bg-brand-red/10 border border-brand-red/20 text-brand-red shrink-0">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                            </div>
                            <div>
                                <h4 class="font-bold text-black dark:text-slate-200 text-sm">Surat Elektronik (Email)</h4>
                                <p class="text-xs text-black dark:text-brand-light-grey mt-1">{{ $email }}</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-4">
                            <div class="p-3 rounded-lg bg-brand-red/10 border border-brand-red/20 text-brand-red shrink-0">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.94.725l.548 2.2a1 1 0 01-.321.988l-1.305.98a10.582 10.582 0 004.872 4.872l.98-1.305a1 1 0 01.988-.321l2.2.548a1 1 0 01.725.94V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                            </div>
                            <div>
                                <h4 class="font-bold text-black dark:text-slate-200 text-sm">Telepon / Fax</h4>
                                <p class="text-xs text-black dark:text-brand-light-grey mt-1">{{ $phone }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Leaflet map container -->
                <div class="rounded-2xl glass-card-light dark:glass-card border border-slate-200 dark:border-slate-800/60 overflow-hidden shadow-xl p-2 bg-slate-100 dark:bg-brand-black/40">
                    <div id="map" class="w-full h-64 rounded-xl z-10 border border-slate-850"></div>
                </div>
            </div>

            <!-- Right Column: Interactive glassmorphism form -->
            <div class="col-span-1 lg:col-span-7">
                <div class="glass-card-light dark:glass-card rounded-2xl border border-slate-200 dark:border-slate-800/60 p-8 sm:p-12 shadow-xl relative overflow-hidden">
                    <div class="absolute -top-12 -left-12 w-24 h-24 bg-brand-red/10 rounded-full blur-2xl"></div>
                    
                    <h2 class="text-2xl font-bold text-black dark:text-slate-100 mb-2 uppercase">Kirim Pesan</h2>
                    <p class="text-xs text-black dark:text-brand-light-grey mb-8">Pesan Anda akan langsung masuk ke Dashboard Admin terenkripsi kami.</p>

                    <form action="{{ route('contact.submit') }}" method="POST" class="space-y-6">
                        @csrf

                        <!-- Rate limiter error / Success -->
                        @if(session('error'))
                            <div class="p-4 rounded-lg bg-brand-red/10 border border-brand-red/20 text-xs text-brand-red">
                                {{ session('error') }}
                            </div>
                        @endif

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                            <div>
                                <label for="name" class="block text-xs font-bold uppercase text-black dark:text-slate-300 tracking-wider mb-2">Nama Lengkap *</label>
                                <input type="text" id="name" name="name" required value="{{ old('name') }}" class="w-full px-4 py-3 rounded-lg glass-input-light dark:glass-input text-sm focus:outline-none focus:border-brand-red">
                                @error('name') <span class="text-[10px] text-brand-red mt-1 block">{{ $message }}</span> @enderror
                            </div>
                            
                            <div>
                                <label for="email" class="block text-xs font-bold uppercase text-black dark:text-slate-300 tracking-wider mb-2">Alamat Email *</label>
                                <input type="email" id="email" name="email" required value="{{ old('email') }}" class="w-full px-4 py-3 rounded-lg glass-input-light dark:glass-input text-sm focus:outline-none focus:border-brand-red">
                                @error('email') <span class="text-[10px] text-brand-red mt-1 block">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <div>
                            <label for="company" class="block text-xs font-bold uppercase text-black dark:text-slate-300 tracking-wider mb-2">Nama Perusahaan / Instansi (Opsional)</label>
                            <input type="text" id="company" name="company" value="{{ old('company') }}" class="w-full px-4 py-3 rounded-lg glass-input-light dark:glass-input text-sm focus:outline-none focus:border-brand-red">
                            @error('company') <span class="text-[10px] text-brand-red mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label for="message" class="block text-xs font-bold uppercase text-black dark:text-slate-300 tracking-wider mb-2">Isi Pesan Anda *</label>
                            <textarea id="message" name="message" rows="5" required class="w-full px-4 py-3 rounded-lg glass-input-light dark:glass-input text-sm focus:outline-none focus:border-brand-red">{{ old('message') }}</textarea>
                            @error('message') <span class="text-[10px] text-brand-red mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div class="flex items-center justify-between gap-4 flex-wrap pt-4">
                            <span class="text-[10px] text-black dark:text-brand-light-grey flex items-center gap-1">
                                <svg class="w-4 h-4 text-green-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                                enkripsi SSL 256-bit aktif
                            </span>
                            <button type="submit" class="px-8 py-4 rounded-lg bg-brand-red hover:bg-brand-red-dark text-white font-bold tracking-wide uppercase transition duration-300 shadow-lg glow-red-hover flex items-center gap-2 group">
                                <span>Kirim Pesan</span>
                                <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </div>
</section>

<!-- Leaflet Map Script Initialization -->
<script>
    document.addEventListener("DOMContentLoaded", function () {
        var mapCoords = [-7.545255, 110.784100];
        var map = L.map('map', {
            scrollWheelZoom: true,
            zoomControl: true,
            doubleClickZoom: true,
            touchZoom: true
        }).setView(mapCoords, 17);

        // Check if dark mode is active
        var isDarkMode = document.documentElement.classList.contains('dark');
        var tileUrl = isDarkMode 
            ? 'https://{s}.basemaps.cartocdn.com/dark_all/{z}/{x}/{y}{r}.png'
            : 'https://{s}.basemaps.cartocdn.com/rastertiles/voyager/{z}/{x}/{y}{r}.png';

        var tiles = L.tileLayer(tileUrl, {
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors &copy; <a href="https://carto.com/attributions">CARTO</a>',
            maxZoom: 20
        }).addTo(map);

        // Add Marker with rich popup
        var popupContent = `
            <div style="font-family: system-ui, sans-serif; padding: 2px;">
                <strong style="color: #ef4444; font-size: 13px; display: block; margin-bottom: 2px;">PT Andalan Reka Karya</strong>
                <span style="font-size: 11px; color: #334155; line-height: 1.4; display: block;">
                    Jl. Duren No.94b, Griyan, Baturan<br>
                    Kec. Colomadu, Kab. Karanganyar<br>
                    Jawa Tengah 57171
                </span>
                <a href="https://www.google.com/maps/search/?api=1&query=-7.545255,110.784100" target="_blank" rel="noopener noreferrer" style="display: inline-block; margin-top: 6px; font-size: 11px; color: #ef4444; font-weight: 700; text-decoration: underline;">
                    📍 Buka di Google Maps &rarr;
                </a>
            </div>
        `;
        var marker = L.marker(mapCoords).addTo(map);
        marker.bindPopup(popupContent).openPopup();

        // Listen for theme toggle changes to reload map tile layers with matching design
        const themeBtn = document.getElementById('theme-toggle');
        const themeBtnMob = document.getElementById('theme-toggle-mobile');
        
        function updateMapTheme() {
            var currentDark = document.documentElement.classList.contains('dark');
            var newTileUrl = currentDark 
                ? 'https://{s}.basemaps.cartocdn.com/dark_all/{z}/{x}/{y}{r}.png'
                : 'https://{s}.basemaps.cartocdn.com/rastertiles/voyager/{z}/{x}/{y}{r}.png';
            
            map.removeLayer(tiles);
            tiles = L.tileLayer(newTileUrl, {
                attribution: '&copy; OpenStreetMap & CARTO'
            }).addTo(map);
        }

        if (themeBtn) themeBtn.addEventListener('click', () => setTimeout(updateMapTheme, 200));
        if (themeBtnMob) themeBtnMob.addEventListener('click', () => setTimeout(updateMapTheme, 200));
    });
</script>
@endsection
