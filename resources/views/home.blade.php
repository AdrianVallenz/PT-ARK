@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
    <!-- Hero Section with Background Video -->
    <section class="relative h-[95vh] flex items-center justify-center overflow-hidden">
        <!-- Background Video -->
        <video autoplay loop muted playsinline class="absolute inset-0 w-full h-full object-cover">
            <source src="/videos/headerberanda.mp4" type="video/mp4">
        </video>

        <!-- Dark Background Video Cover -->
        <div class="absolute inset-0 bg-brand-black/45 dark:bg-brand-black/60 bg-slate-50/10 pointer-events-none"></div>

        <!-- Overlay Gradient to blend with content -->
        <div
            class="absolute bottom-0 left-0 w-full h-32 bg-gradient-to-t from-brand-black dark:from-brand-black from-slate-50 to-transparent">
        </div>

        <!-- Hero Content -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full z-10 text-left pt-12">
            <div class="max-w-3xl animate-fade-in-up">
                <h1 class="text-4xl sm:text-6xl font-black tracking-tight leading-tight uppercase font-sans text-white dark:text-white"
                    data-i18n="hero.tagline">
                    {{ $tagline }}
                </h1>

                <p class="mt-6 text-base sm:text-lg text-white dark:text-slate-200 leading-relaxed font-light"
                    data-i18n="hero.description">
                    {{ $description }}
                </p>

                <div class="mt-10 flex flex-wrap gap-4">
                    <a href="{{ route('products.index') }}"
                        class="px-8 py-4 rounded-lg bg-brand-red hover:bg-brand-red-dark text-white font-bold tracking-wide uppercase transition duration-300 shadow-lg glow-red-hover flex items-center gap-2 group">
                        <span data-i18n="hero.explore">Jelajahi Solusi</span>
                        <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                        </svg>
                    </a>
                    <a href="{{ route('contact') }}"
                        class="px-8 py-4 rounded-lg border border-slate-700/60 hover:border-brand-red hover:text-brand-red hover:bg-slate-800/35 text-white dark:text-slate-300 font-bold tracking-wide uppercase transition"
                        data-i18n="hero.contact">
                        Hubungi Kami
                    </a>
                    <a href="https://katalog.inaproc.id/andalan-reka-karya" target="_blank" rel="noopener noreferrer"
                        class="px-8 py-4 rounded-lg bg-amber-500 hover:bg-amber-600 text-white font-bold tracking-wide uppercase transition duration-300 shadow-lg flex items-center gap-2 group">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                        </svg>
                        <span data-i18n="hero.ecatalog">E-Katalog LKPP</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Statistics Section (Dynamic Counts from DB) -->
    <section class="py-16 relative bg-slate-100/50 dark:bg-brand-black/60">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Cities Card -->
                <a href="{{ route('stats.cities') }}"
                    class="group glass-card-light dark:glass-card rounded-2xl border border-slate-200 dark:border-slate-800/50 p-8 text-center hover:scale-105 hover:border-brand-red/60 transition-all duration-300 cursor-pointer block card-gradient-border reveal reveal-delay-1">
                    <div
                        class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-brand-red/10 border border-brand-red/30 text-brand-red mb-4 group-hover:bg-brand-red group-hover:text-white transition-all duration-300">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z">
                            </path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                    </div>
                    <div class="text-5xl font-black text-brand-red mb-2 stat-number stat-number-glow"
                        data-counter="{{ $cityCount }}" data-suffix="">{{ $cityCount }}</div>
                    <div class="text-sm font-semibold text-slate-800 dark:text-slate-300 uppercase tracking-wider"
                        data-i18n="stats.cities">Kota Kerjasama</div>
                    <div
                        class="mt-3 text-[10px] text-brand-red font-semibold opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center gap-1">
                        Lihat Semua <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </div>
                </a>

                <!-- Companies Card -->
                <a href="{{ route('stats.companies') }}"
                    class="group glass-card-light dark:glass-card rounded-2xl border border-slate-200 dark:border-slate-800/50 p-8 text-center hover:scale-105 hover:border-brand-red/60 transition-all duration-300 cursor-pointer block card-gradient-border reveal reveal-delay-2">
                    <div
                        class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-brand-red/10 border border-brand-red/30 text-brand-red mb-4 group-hover:bg-brand-red group-hover:text-white transition-all duration-300">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4">
                            </path>
                        </svg>
                    </div>
                    <div class="text-5xl font-black text-brand-red mb-2 stat-number stat-number-glow"
                        data-counter="{{ $companyCount }}" data-suffix="">{{ $companyCount }}</div>
                    <div class="text-sm font-semibold text-slate-800 dark:text-slate-300 uppercase tracking-wider"
                        data-i18n="stats.companies">Mitra Kerjasama</div>
                    <div
                        class="mt-3 text-[10px] text-brand-red font-semibold opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center gap-1">
                        Lihat Semua <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </div>
                </a>

                <!-- Systems Card -->
                <a href="{{ route('stats.systems') }}"
                    class="group glass-card-light dark:glass-card rounded-2xl border border-slate-200 dark:border-slate-800/50 p-8 text-center hover:scale-105 hover:border-brand-red/60 transition-all duration-300 cursor-pointer block card-gradient-border reveal reveal-delay-3">
                    <div
                        class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-brand-red/10 border border-brand-red/30 text-brand-red mb-4 group-hover:bg-brand-red group-hover:text-white transition-all duration-300">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z">
                            </path>
                        </svg>
                    </div>
                    <div class="text-5xl font-black text-brand-red mb-2 stat-number stat-number-glow"
                        data-counter="{{ $systemCount }}" data-suffix="">{{ $systemCount }}</div>
                    <div class="text-sm font-semibold text-slate-800 dark:text-slate-300 uppercase tracking-wider"
                        data-i18n="stats.systems">Perangkat ATCS/ITS Terpasang</div>
                    <div
                        class="mt-3 text-[10px] text-brand-red font-semibold opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center gap-1">
                        Lihat Semua <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </div>
                </a>
            </div>
        </div>
    </section>


    <!-- Project Map Section (Per-City Location Pins Aggregated from Installed ITS Systems) -->
    <section class="py-24 relative bg-slate-100/50 dark:bg-brand-black/60">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-12 reveal">
                <span class="text-brand-red font-bold text-sm tracking-wider uppercase">Jangkauan Nasional</span>
                <h2
                    class="text-3xl sm:text-4xl font-extrabold tracking-tight mt-3 text-slate-800 dark:text-slate-100 uppercase section-title-line">
                    PERANGKAT TERPASANG</h2>
                <p class="text-sm text-brand-light-grey mt-4 leading-relaxed">
                    Sebaran lokasi titik perangkat ATCS / ITS terpasang oleh PT Andalan Reka Karya
                </p>
            </div>

            <div
                class="glass-card-light dark:glass-card rounded-2xl border border-slate-200 dark:border-slate-800/50 overflow-hidden reveal reveal-delay-1 shadow-2xl">
                <!-- Map Container -->
                <div id="project-map" style="height: 480px;" class="w-full bg-slate-900 relative z-0"></div>

                <!-- Legend -->
                <div class="p-6 border-t border-slate-200 dark:border-slate-800/50 bg-white/50 dark:bg-slate-900/50">
                    <div class="flex flex-wrap items-center justify-between gap-4">
                        <div class="flex flex-wrap items-center gap-6 text-xs text-slate-700 dark:text-slate-300">
                            <div class="flex items-center gap-2">
                                <span
                                    class="w-4 h-4 rounded-full bg-brand-red flex items-center justify-center text-white text-[9px] font-bold shadow">📍</span>
                                <span class="font-semibold">Titik Lokasi Per Kota</span>
                            </div>
                            <div class="flex items-center gap-2 text-slate-500 text-[11px]">
                                <span>(Klik titik kota untuk melihat total sistem & detail rincian)</span>
                            </div>
                        </div>
                        <div class="flex items-center gap-4 text-xs font-mono">
                            <span class="text-slate-600 dark:text-slate-400">Total Kota: <strong
                                    class="text-brand-red">{{ count($cityMapData) }}</strong></span>
                            <span class="text-slate-600 dark:text-slate-400">Total Sistem Terpasang: <strong
                                    class="text-brand-red">{{ $systemCount }}</strong></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Project Map Script (Leaflet — Per City Location Pin Markers) -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var mapEl = document.getElementById('project-map');
            if (!mapEl) return;

            var map = L.map('project-map', {
                center: [-2.5489, 118.0149],
                zoom: 5,
                zoomControl: true,
                scrollWheelZoom: true
            });

            // Use the same voyager tile style regardless of dark/light mode for consistent look
            var stableTiles = 'https://{s}.basemaps.cartocdn.com/rastertiles/voyager/{z}/{x}/{y}{r}.png';

            var tileLayer = L.tileLayer(stableTiles, {
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors &copy; <a href="https://carto.com/attributions">CARTO</a>',
                subdomains: 'abcd',
                maxZoom: 19
            }).addTo(map);

            var cities = @json($cityMapData);
            if (!Array.isArray(cities) || cities.length === 0) return;

            var bounds = [];

            function createPinIcon(count) {
                var displayCount = count > 99 ? '99+' : count;
                var pinSvg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 36" width="30" height="42">' +
                    '<defs>' +
                    '<linearGradient id="pinGrad" x1="0%" y1="0%" x2="100%" y2="100%">' +
                    '<stop offset="0%" stop-color="#ef4444" />' +
                    '<stop offset="100%" stop-color="#b91c1c" />' +
                    '</linearGradient>' +
                    '<filter id="pinShadow" x="-20%" y="-20%" width="140%" height="140%">' +
                    '<feDropShadow dx="0" dy="3" stdDeviation="2" flood-color="#000" flood-opacity="0.4"/>' +
                    '</filter>' +
                    '</defs>' +
                    '<path d="M12 0C5.37 0 0 5.37 0 12c0 9 12 24 12 24s12-15 12-24c0-6.63-5.37-12-12-12z" fill="url(#pinGrad)" filter="url(#pinShadow)"/>' +
                    '<circle cx="12" cy="12" r="7.5" fill="#ffffff"/>' +
                    '<text x="12" y="15" font-size="9" font-weight="bold" fill="#b91c1c" text-anchor="middle" font-family="sans-serif">' + displayCount + '</text>' +
                    '</svg>';

                return L.divIcon({
                    className: 'custom-location-pin',
                    html: '<div style="cursor:pointer;" class="hover:scale-110 transition-transform duration-200">' + pinSvg + '</div>',
                    iconSize: [30, 42],
                    iconAnchor: [15, 42],
                    popupAnchor: [0, -40]
                });
            }

            cities.forEach(function (c) {
                if (!c.lat || !c.lng) return;
                var lat = parseFloat(c.lat);
                var lng = parseFloat(c.lng);
                if (isNaN(lat) || isNaN(lng)) return;

                var marker = L.marker([lat, lng], { icon: createPinIcon(c.system_count) }).addTo(map);

                var sampleListHtml = '';
                if (Array.isArray(c.systems) && c.systems.length > 0) {
                    sampleListHtml = '<ul style="margin:4px 0 0 0;padding-left:14px;max-height:80px;overflow-y:auto;font-size:11px;color:#475569;">';
                    c.systems.slice(0, 3).forEach(function (s) {
                        sampleListHtml += '<li style="margin-bottom:2px;">' + s + '</li>';
                    });
                    if (c.systems.length > 3) {
                        sampleListHtml += '<li style="color:#94a3b8;font-style:italic;">+ ' + (c.systems.length - 3) + ' perangkat lainnya</li>';
                    }
                    sampleListHtml += '</ul>';
                }

                var popupHtml = '<div style="font-family:sans-serif;padding:2px;min-width:200px;">' +
                    '<div style="display:flex;align-items:center;justify-content:space-between;border-bottom:1px solid #e2e8f0;padding-bottom:6px;margin-bottom:8px;">' +
                    '<div>' +
                    '<strong style="font-size:13px;font-weight:800;color:#c8102e;display:block;">Kota ' + (c.city || '') + '</strong>' +
                    '<span style="font-size:10px;color:#64748b;">' + (c.province || '') + '</span>' +
                    '</div>' +
                    '<span style="background:#fee2e2;color:#c8102e;border:1px solid #fca5a5;padding:2px 8px;border-radius:999px;font-size:10px;font-weight:bold;">' +
                    c.system_count + ' Perangkat' +
                    '</span>' +
                    '</div>' +
                    '<div style="font-size:11px;color:#334155;margin-bottom:8px;">' +
                    '<strong>Perangkat ATCS/ITS Terpasang:</strong>' +
                    sampleListHtml +
                    '</div>' +
                    '<a href="/sistem-terpasang?search=' + encodeURIComponent(c.city) + '" style="display:block;text-align:center;background:#c8102e;color:#ffffff;text-decoration:none;padding:6px 12px;border-radius:6px;font-size:10px;font-weight:bold;text-transform:uppercase;letter-spacing:0.5px;">' +
                    'Lihat Rincian Perangkat (' + c.system_count + ' Unit) →' +
                    '</a>' +
                    '</div>';

                marker.bindPopup(popupHtml, { maxWidth: 300 });
                bounds.push([lat, lng]);
            });

            if (bounds.length > 0) {
                map.fitBounds(bounds, { padding: [50, 50], maxZoom: 7 });
            }
        });
    </script>



    <!-- Section 2: Smart Mobility Showcase (Replicating User Design Example) -->
    <section class="py-24 relative bg-grid-pattern-light dark:bg-grid-pattern">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">

                <!-- Left: Interactive Traffic Light Visualization (matches the user image) -->
                <div class="col-span-1 lg:col-span-6 flex justify-center reveal-left">
                    <div
                        class="relative w-80 h-[520px] rounded-3xl glass-card-light dark:glass-card border border-slate-200 dark:border-slate-800/80 p-8 shadow-2xl flex flex-col justify-between items-center bg-slate-100/80 dark:bg-black/40">

                        <!-- Traffic Light Structure -->
                        <div
                            class="w-28 bg-brand-black border border-slate-700/50 rounded-full py-8 flex flex-col gap-6 items-center shadow-inner relative z-10">
                            <!-- Red Light (active pulsing) -->
                            <div
                                class="w-16 h-16 rounded-full bg-red-600 shadow-[0_0_20px_#dc2626] traffic-red border-4 border-slate-800 flex items-center justify-center">
                                <span class="text-[10px] text-white/50 font-bold font-mono">RED</span>
                            </div>

                            <!-- Yellow Light -->
                            <div
                                class="w-16 h-16 rounded-full bg-yellow-600/20 border-4 border-slate-850 flex items-center justify-center">
                                <span class="text-[10px] text-yellow-600/30 font-bold font-mono">YEL</span>
                            </div>

                            <!-- Green Light -->
                            <div
                                class="w-16 h-16 rounded-full bg-green-600/20 border-4 border-slate-850 flex items-center justify-center">
                                <span class="text-[10px] text-green-600/30 font-bold font-mono">GRN</span>
                            </div>
                        </div>

                        <!-- Post / Pole support -->
                        <div
                            class="absolute bottom-0 w-8 h-20 bg-gradient-to-r from-slate-850 via-slate-700 to-slate-850 border border-slate-800/85 z-0">
                        </div>

                        <!-- Glowing Decorative lines -->
                        <div class="absolute top-10 right-4 flex flex-col gap-1 items-end">
                            <span class="w-12 h-1 bg-brand-red glow-red"></span>
                            <span class="w-6 h-1 bg-slate-700"></span>
                        </div>

                        <div class="z-10 text-center w-full">
                            <span class="text-xs uppercase tracking-widest text-brand-red font-bold">APILL Pintar</span>
                            <h4 class="text-lg font-bold mt-1 text-slate-900 dark:text-slate-100">Alat Pemberi Isyarat</h4>
                            <p class="text-xs text-brand-light-grey mt-1">Dikendalikan AI & Sensor Kendaraan</p>
                        </div>
                    </div>
                </div>

                <!-- Right: Content Showcase -->
                <div class="col-span-1 lg:col-span-6 reveal-right">
                    <div
                        class="glass-card-light dark:glass-card rounded-2xl border border-slate-200 dark:border-slate-800/50 p-8 sm:p-12 relative overflow-hidden">
                        <div class="absolute top-0 right-0 w-24 h-24 bg-brand-red/10 rounded-full blur-2xl"></div>

                        <span class="text-brand-red font-bold text-sm tracking-wider uppercase">Teknologi Masa Depan</span>
                        <h2
                            class="text-3xl sm:text-4xl font-extrabold tracking-tight mt-3 text-slate-800 dark:text-slate-100 uppercase">
                            SMART MOBILITY SOLUTIONS
                        </h2>

                        <p class="mt-6 text-brand-light-grey leading-relaxed text-sm sm:text-base">
                            Sebagai anak perusahaan dari <strong>PT Marktel</strong>, PT Andalan Reka Karya mewarisi
                            keandalan dalam manufaktur dan integrasi teknologi lalu lintas. Kami mengembangkan infrastruktur
                            Intelligent Transportation System (ITS) yang terintegrasi penuh untuk jalan perkotaan dan jalan
                            tol di Indonesia.
                        </p>

                        <!-- Core highlights list -->
                        <div class="mt-8 space-y-4">
                            <div class="flex items-start gap-4">
                                <div
                                    class="p-2 rounded-lg bg-brand-red/10 border border-brand-red/30 text-brand-red shrink-0">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2">
                                        </path>
                                    </svg>
                                </div>
                                <div>
                                    <h4 class="font-bold text-slate-800 dark:text-slate-200">Sertifikasi SNI & Kemenhub</h4>
                                    <p class="text-xs text-brand-light-grey mt-0.5">Seluruh hardware diproduksi dengan
                                        kepatuhan standar keselamatan nasional yang ketat.</p>
                                </div>
                            </div>

                            <div class="flex items-start gap-4">
                                <div
                                    class="p-2 rounded-lg bg-brand-red/10 border border-brand-red/30 text-brand-red shrink-0">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                                    </svg>
                                </div>
                                <div>
                                    <h4 class="font-bold text-slate-800 dark:text-slate-200">Teknologi Deteksi IoT</h4>
                                    <p class="text-xs text-brand-light-grey mt-0.5">Integrasi sensor radar, kamera bertenaga
                                        AI, dan sistem loop induktif untuk data real-time.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- Section 3: Layanan & Produk Unggulan -->
    <section class="py-24 relative bg-slate-50 dark:bg-brand-black/40">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- Header -->
            <div class="text-center max-w-3xl mx-auto mb-16 reveal">
                <span class="text-brand-red font-bold text-sm tracking-wider uppercase">Katalog Pilihan</span>
                <h2
                    class="text-3xl sm:text-4xl font-extrabold tracking-tight mt-3 text-black dark:text-slate-100 uppercase section-title-line">
                    Solusi Utama Kami</h2>
                <p class="text-sm text-slate-600 dark:text-brand-light-grey mt-4 leading-relaxed">
                    Kami merancang, memproduksi, dan memelihara ekosistem transportasi pintar terpadu untuk jalan raya bebas
                    hambatan maupun persimpangan kota.
                </p>
            </div>

            <!-- Products Grid (Dynamic / Fallback) -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @forelse($products as $index => $product)
                    @php
                        $delayIndex = ($index % 3) + 1;
                    @endphp
                    <div
                        class="group relative rounded-2xl glass-card-light dark:glass-card border border-slate-200 dark:border-slate-800/60 p-6 flex flex-col justify-between overflow-hidden shadow-md hover:shadow-2xl transition-all duration-500 hover:scale-[1.025] hover:-translate-y-1.5 glow-red-hover card-gradient-border reveal reveal-delay-{{ $delayIndex }}">
                        <div
                            class="absolute top-0 right-0 w-24 h-24 bg-brand-red/5 rounded-full blur-2xl group-hover:bg-brand-red/10 transition-colors duration-500">
                        </div>

                        <div>
                            <!-- Image Container with Hover Scale & Dark Overlay -->
                            <div
                                class="w-full aspect-square rounded-xl bg-slate-100 dark:bg-slate-900/60 border border-slate-250 dark:border-slate-800/80 mb-6 overflow-hidden flex items-center justify-center relative shadow-inner">
                                @if($product->image_url)
                                    <img src="{{ Storage::disk(App\Models\CompanySetting::getVal('storage_disk', 'public'))->url($product->image_url) }}"
                                        alt="{{ $product->title }}"
                                        class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700 ease-out">
                                    <div class="absolute inset-0 bg-gradient-to-t from-slate-950/20 to-transparent"></div>
                                @else
                                    <!-- Modern premium placeholder with red circle -->
                                    <div
                                        class="absolute inset-0 bg-gradient-to-br from-brand-red/5 to-slate-900/10 flex flex-col items-center justify-center">
                                        <div
                                            class="w-16 h-16 rounded-full bg-brand-red/10 border border-brand-red/20 flex items-center justify-center text-brand-red mb-2 group-hover:scale-110 group-hover:bg-brand-red group-hover:text-white transition-all duration-500 shadow-sm">
                                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                                    d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10">
                                                </path>
                                            </svg>
                                        </div>
                                    </div>
                                @endif

                                <!-- Floating badge overlay -->
                                <div
                                    class="absolute top-3 left-3 bg-brand-red text-white text-[9px] uppercase tracking-widest font-black px-2.5 py-1 rounded-md shadow-md glow-red">
                                    ITS Solution
                                </div>
                            </div>

                            <h3
                                class="text-xl font-extrabold text-black dark:text-slate-100 group-hover:text-brand-red transition-colors duration-300 leading-snug">
                                {{ $product->title }}</h3>
                            <p class="text-xs text-slate-600 dark:text-brand-light-grey mt-3 line-clamp-3 leading-relaxed">
                                {{ strip_tags($product->description) }}
                            </p>
                        </div>

                        <div class="mt-6 pt-4 border-t border-slate-150 dark:border-slate-800/50 flex justify-end items-center">
                            <a href="{{ route('products.show', $product->slug) }}"
                                class="text-xs font-bold text-slate-800 dark:text-white hover:text-brand-red dark:hover:text-brand-red flex items-center gap-1 group/btn transition-colors duration-300">
                                <span>Detail Selengkapnya</span>
                                <svg class="w-4 h-4 group-hover/btn:translate-x-1.5 transition-transform duration-300 text-brand-red"
                                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7">
                                    </path>
                                </svg>
                            </a>
                        </div>
                    </div>
                @empty
                    <!-- Fallback Mock products if seeder has not run yet -->
                    <div
                        class="rounded-2xl glass-card-light dark:glass-card border border-slate-200 dark:border-slate-800/60 p-6 flex flex-col justify-between hover:scale-[1.025] hover:-translate-y-1.5 transition-all duration-500 shadow-md hover:shadow-2xl card-gradient-border reveal reveal-delay-1 glow-red-hover">
                        <div>
                            <div
                                class="w-full aspect-square rounded-xl bg-gradient-to-br from-slate-100 to-slate-200 dark:from-slate-900/60 dark:to-slate-900 mb-6 flex flex-col items-center justify-center border border-slate-250 dark:border-slate-800/80 relative overflow-hidden shadow-inner">
                                <span
                                    class="text-[9px] text-brand-red font-black uppercase tracking-widest bg-brand-red/10 border border-brand-red/20 px-3 py-1 rounded shadow-sm">ATCS
                                    INTEGRASI</span>
                            </div>
                            <h3
                                class="text-xl font-extrabold text-black dark:text-slate-100 group-hover:text-brand-red transition-colors duration-300">
                                Area Traffic Control System (ATCS)</h3>
                            <p class="text-xs text-slate-600 dark:text-brand-light-grey mt-3 leading-relaxed">
                                Sistem kendali lalu lintas terpusat berbasis server cloud untuk persimpangan jalan perkotaan
                                secara real-time.
                            </p>
                        </div>
                        <div
                            class="mt-6 pt-4 border-t border-slate-150 dark:border-slate-800/50 flex justify-between items-center">
                            <span
                                class="text-[9px] text-brand-red uppercase font-black tracking-widest bg-brand-red/5 px-2 py-0.5 rounded border border-brand-red/10">Smart
                                IoT</span>
                            <a href="{{ route('products.index') }}"
                                class="text-xs font-bold text-slate-800 dark:text-white hover:text-brand-red dark:hover:text-brand-red flex items-center gap-1 group/btn transition-colors duration-300">
                                <span>Detail Selengkapnya</span>
                                <svg class="w-4 h-4 group-hover/btn:translate-x-1.5 transition-transform duration-300 text-brand-red"
                                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7">
                                    </path>
                                </svg>
                            </a>
                        </div>
                    </div>

                    <div
                        class="rounded-2xl glass-card-light dark:glass-card border border-slate-200 dark:border-slate-800/60 p-6 flex flex-col justify-between hover:scale-[1.025] hover:-translate-y-1.5 transition-all duration-500 shadow-md hover:shadow-2xl card-gradient-border reveal reveal-delay-2 glow-red-hover">
                        <div>
                            <div
                                class="w-full aspect-square rounded-xl bg-gradient-to-br from-slate-100 to-slate-200 dark:from-slate-900/60 dark:to-slate-900 mb-6 flex flex-col items-center justify-center border border-slate-250 dark:border-slate-800/80 relative overflow-hidden shadow-inner">
                                <span
                                    class="text-[9px] text-brand-red font-black uppercase tracking-widest bg-brand-red/10 border border-brand-red/20 px-3 py-1 rounded shadow-sm">APILL
                                    LED</span>
                            </div>
                            <h3
                                class="text-xl font-extrabold text-black dark:text-slate-100 group-hover:text-brand-red transition-colors duration-300">
                                Traffic Light Cerdas (APILL)</h3>
                            <p class="text-xs text-slate-600 dark:text-brand-light-grey mt-3 leading-relaxed">
                                Alat Pemberi Isyarat Lalu Lintas dengan sistem deteksi kendaraan radar dan catu daya Solar Cell
                                hemat energi.
                            </p>
                        </div>
                        <div
                            class="mt-6 pt-4 border-t border-slate-150 dark:border-slate-800/50 flex justify-between items-center">
                            <span
                                class="text-[9px] text-brand-red uppercase font-black tracking-widest bg-brand-red/5 px-2 py-0.5 rounded border border-brand-red/10">Solar
                                Cell</span>
                            <a href="{{ route('products.index') }}"
                                class="text-xs font-bold text-slate-800 dark:text-white hover:text-brand-red dark:hover:text-brand-red flex items-center gap-1 group/btn transition-colors duration-300">
                                <span>Detail Selengkapnya</span>
                                <svg class="w-4 h-4 group-hover/btn:translate-x-1.5 transition-transform duration-300 text-brand-red"
                                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7">
                                    </path>
                                </svg>
                            </a>
                        </div>
                    </div>

                    <div
                        class="rounded-2xl glass-card-light dark:glass-card border border-slate-200 dark:border-slate-800/60 p-6 flex flex-col justify-between hover:scale-[1.025] hover:-translate-y-1.5 transition-all duration-500 shadow-md hover:shadow-2xl card-gradient-border reveal reveal-delay-3 glow-red-hover">
                        <div>
                            <div
                                class="w-full aspect-square rounded-xl bg-gradient-to-br from-slate-100 to-slate-200 dark:from-slate-900/60 dark:to-slate-900 mb-6 flex flex-col items-center justify-center border border-slate-250 dark:border-slate-800/80 relative overflow-hidden shadow-inner">
                                <span
                                    class="text-[9px] text-brand-red font-black uppercase tracking-widest bg-brand-red/10 border border-brand-red/20 px-3 py-1 rounded shadow-sm">VMS
                                    DIGITAL</span>
                            </div>
                            <h3
                                class="text-xl font-extrabold text-black dark:text-slate-100 group-hover:text-brand-red transition-colors duration-300">
                                Variable Message Sign (VMS)</h3>
                            <p class="text-xs text-slate-600 dark:text-brand-light-grey mt-3 leading-relaxed">
                                Papan informasi jalan tol digital dinamis dengan visibilitas tinggi dan manajemen konten
                                berbasis awan (cloud CMS).
                            </p>
                        </div>
                        <div
                            class="mt-6 pt-4 border-t border-slate-150 dark:border-slate-800/50 flex justify-between items-center">
                            <span
                                class="text-[9px] text-brand-red uppercase font-black tracking-widest bg-brand-red/5 px-2 py-0.5 rounded border border-brand-red/10">VMS
                                Cloud</span>
                            <a href="{{ route('products.index') }}"
                                class="text-xs font-bold text-slate-800 dark:text-white hover:text-brand-red dark:hover:text-brand-red flex items-center gap-1 group/btn transition-colors duration-300">
                                <span>Detail Selengkapnya</span>
                                <svg class="w-4 h-4 group-hover/btn:translate-x-1.5 transition-transform duration-300 text-brand-red"
                                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7">
                                    </path>
                                </svg>
                            </a>
                        </div>
                    </div>
                @endforelse
            </div>

            <div class="text-center mt-12">
                <a href="{{ route('products.index') }}"
                    class="inline-flex items-center gap-2 px-6 py-3 rounded-lg border border-slate-300 dark:border-slate-800 text-slate-800 dark:text-white hover:text-brand-red dark:hover:text-brand-red text-xs font-semibold tracking-wider uppercase transition">
                    <span>Lihat Semua Produk & Layanan</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3">
                        </path>
                    </svg>
                </a>
            </div>
        </div>
    </section>

    <!-- Partner Logos Marquee Section -->
    @if($partnerLogos->isNotEmpty())
        <section
            class="py-16 relative overflow-hidden bg-slate-50/80 dark:bg-brand-black/50 border-y border-slate-200 dark:border-slate-800/50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mb-10 text-center reveal">
                <span class="text-brand-red font-bold text-sm tracking-wider uppercase">Kepercayaan Klien</span>
                <h2
                    class="text-2xl sm:text-3xl font-extrabold tracking-tight mt-2 text-black dark:text-slate-100 uppercase section-title-line">
                    Dipercaya Oleh
                </h2>
                <p class="text-xs text-slate-500 dark:text-brand-light-grey mt-2">
                    Lembaga pemerintah, BUMN, dan mitra swasta yang telah mempercayakan proyek ITS kepada kami.
                </p>
            </div>

            <!-- Marquee Container -->
            <div class="relative overflow-hidden">
                <!-- Fade edges -->
                <div
                    class="absolute left-0 top-0 h-full w-24 bg-gradient-to-r from-slate-50 dark:from-brand-black to-transparent z-10 pointer-events-none">
                </div>
                <div
                    class="absolute right-0 top-0 h-full w-24 bg-gradient-to-l from-slate-50 dark:from-brand-black to-transparent z-10 pointer-events-none">
                </div>

                <!-- Marquee Track (Smooth relaxed scroll speed) -->
                <div class="partner-marquee-wrap flex gap-8 items-center py-4"
                    style="width: max-content; animation: partner-marquee 14s linear infinite;">
                    {{-- Set pertama --}}
                    @foreach($partnerLogos as $logo)
                        <div class="shrink-0 h-24 px-7 py-3 flex items-center justify-center bg-white/70 dark:bg-slate-900/70 rounded-2xl border border-slate-200 dark:border-slate-800 shadow-md backdrop-blur-md transition-all duration-300 hover:border-brand-red/70 hover:bg-white dark:hover:bg-slate-900">
                            @if($logo->url)
                                <a href="{{ $logo->url }}" target="_blank" rel="noopener noreferrer" title="{{ $logo->name }}" class="flex items-center justify-center h-full w-full">
                                    <img src="{{ Storage::disk('public')->url($logo->logo_path) }}"
                                        alt="{{ $logo->name ?? 'Partner ARK' }}"
                                        class="max-h-16 max-w-[200px] w-auto h-auto object-contain opacity-95 dark:opacity-90 hover:opacity-100 transition-all duration-300 hover:scale-105">
                                </a>
                            @else
                                <img src="{{ Storage::disk('public')->url($logo->logo_path) }}" alt="{{ $logo->name ?? 'Partner ARK' }}"
                                    title="{{ $logo->name }}"
                                    class="max-h-16 max-w-[200px] w-auto h-auto object-contain opacity-95 dark:opacity-90 hover:opacity-100 transition-all duration-300 hover:scale-105">
                            @endif
                        </div>
                    @endforeach
                    {{-- Duplikat set kedua untuk efek seamless infinite loop --}}
                    @foreach($partnerLogos as $logo)
                        <div class="shrink-0 h-24 px-7 py-3 flex items-center justify-center bg-white/70 dark:bg-slate-900/70 rounded-2xl border border-slate-200 dark:border-slate-800 shadow-md backdrop-blur-md transition-all duration-300 hover:border-brand-red/70 hover:bg-white dark:hover:bg-slate-900" aria-hidden="true">
                            @if($logo->url)
                                <a href="{{ $logo->url }}" target="_blank" rel="noopener noreferrer" tabindex="-1" class="flex items-center justify-center h-full w-full">
                                    <img src="{{ Storage::disk('public')->url($logo->logo_path) }}"
                                        alt="{{ $logo->name ?? 'Partner ARK' }}"
                                        class="max-h-16 max-w-[200px] w-auto h-auto object-contain opacity-95 dark:opacity-90 hover:opacity-100 transition-all duration-300 hover:scale-105">
                                </a>
                            @else
                                <img src="{{ Storage::disk('public')->url($logo->logo_path) }}" alt="{{ $logo->name ?? 'Partner ARK' }}"
                                    class="max-h-16 max-w-[200px] w-auto h-auto object-contain opacity-95 dark:opacity-90 hover:opacity-100 transition-all duration-300 hover:scale-105">
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <style>
            @keyframes partner-marquee {
                0% {
                    transform: translateX(0);
                }

                100% {
                    transform: translateX(-50%);
                }
            }

            .partner-marquee-wrap {
                will-change: transform;
            }

            .partner-marquee-wrap:hover {
                animation-play-state: paused;
            }
        </style>
    @endif

    @if($teamMembers->count() > 0)
        <!-- Our Team Section -->
        <section class="py-24 relative bg-grid-pattern-light dark:bg-grid-pattern overflow-x-hidden">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center max-w-3xl mx-auto mb-16 reveal">
                    <span class="text-brand-red font-bold text-sm tracking-wider uppercase">Our Team</span>
                    <h2 class="text-3xl sm:text-4xl font-extrabold tracking-tight mt-3 text-slate-900 dark:text-slate-100 uppercase section-title-line"
                        data-i18n="ourTeam.title">OUR TEAM</h2>
                    <p class="text-sm text-brand-light-grey mt-4 leading-relaxed" data-i18n="ourTeam.subtitle">
                        Tim profesional berpengalaman di bidang ITS dengan dedikasi tinggi untuk solusi transportasi cerdas.
                    </p>
                </div>

                <!-- Horizontal Scrollable Team Cards -->
                <div class="relative">
                    <!-- Scroll hint fade -->
                    <div
                        class="absolute right-0 top-0 h-full w-16 bg-gradient-to-l from-white/80 dark:from-brand-black/80 to-transparent z-10 pointer-events-none">
                    </div>
                    <div
                        class="absolute left-0 top-0 h-full w-8 bg-gradient-to-r from-white/80 dark:from-brand-black/80 to-transparent z-10 pointer-events-none">
                    </div>

                    <div class="overflow-x-auto pb-2"
                        style="scrollbar-width: thin; scrollbar-color: #c0392b transparent;">
                        <div class="flex gap-6 py-4 snap-x snap-mandatory scroll-smooth team-scroll-track"
                            style="width: max-content; min-width: 100%;">
                        @foreach($teamMembers as $index => $member)
                            @php
                                $delayIndex = ($index % 4) + 1;
                            @endphp
                            <div
                                class="snap-start shrink-0 w-64 glass-card-light dark:glass-card rounded-xl border border-slate-200 dark:border-slate-800/50 p-6 text-center hover:scale-105 hover:border-brand-red/50 transition-all duration-300 group card-gradient-border reveal-zoom reveal-delay-{{ $delayIndex }}">
                                <div
                                    class="w-24 h-24 mx-auto rounded-full overflow-hidden mb-4 border-2 border-brand-red/30 group-hover:border-brand-red transition-all duration-300">
                                    @if($member->photo_path)
                                        <img src="{{ Storage::disk('public')->url($member->photo_path) }}" alt="{{ $member->name }}"
                                            class="w-full h-full object-cover">
                                    @else
                                        <div
                                            class="w-full h-full bg-gradient-to-br from-brand-red to-brand-dark-grey flex items-center justify-center">
                                            <span
                                                class="text-2xl font-black text-white">{{ strtoupper(substr($member->name, 0, 2)) }}</span>
                                        </div>
                                    @endif
                                </div>
                                <h3
                                    class="text-base font-bold text-black dark:text-slate-100 group-hover:text-brand-red transition-colors">
                                    {{ $member->name }}</h3>
                                <p class="text-xs text-brand-red uppercase tracking-wider mt-1 font-semibold">
                                    {{ $member->position }}</p>
                                @if($member->description)
                                    <p class="text-xs text-slate-600 dark:text-brand-light-grey mt-3 leading-relaxed">
                                        {{ $member->description }}</p>
                                @endif
                            </div>
                        @endforeach
                        </div>{{-- end inner flex track --}}
                    </div>{{-- end outer overflow-x-auto --}}
                </div>

                <!-- Scroll indicator dots -->
                <div class="flex items-center justify-center gap-2 mt-6">
                    <svg class="w-4 h-4 text-slate-400 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                    <span class="text-xs text-slate-500 dark:text-brand-light-grey">Geser untuk melihat semua anggota tim</span>
                    <svg class="w-4 h-4 text-slate-400 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </div>
            </div>
        </section>
    @endif
@endsection