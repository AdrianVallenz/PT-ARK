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
        <div class="absolute inset-0 bg-brand-black/45 dark:bg-brand-black/70 pointer-events-none"></div>

        <!-- Overlay Gradient to blend with content -->
        <div
            class="absolute bottom-0 left-0 w-full h-32 bg-gradient-to-t from-white dark:from-brand-black to-transparent">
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

                <div class="mt-10 flex flex-wrap items-center gap-4">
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
                </div>

                <!-- ISO Logos below Jelajahi Solusi & Hubungi Kami buttons -->
                <div class="mt-6 inline-flex items-center gap-3 border border-slate-700/60 hover:border-brand-red hover:bg-slate-800/35 bg-slate-800/20 backdrop-blur-md px-4 py-2.5 rounded-lg transition shadow-lg">
                    <img src="{{ asset('images/iso-9001.png') }}" 
                         alt="ISO 9001" 
                         onerror="this.onerror=null; this.src='{{ asset('images/iso1.png') }}';" 
                         class="h-9 sm:h-10 w-auto object-contain drop-shadow hover:scale-105 transition-transform" 
                         title="Sertifikasi ISO 9001">
                    <div class="w-px h-7 bg-slate-700/60"></div>
                    <img src="{{ asset('images/iso-37001.png') }}" 
                         alt="ISO 37001" 
                         onerror="this.onerror=null; this.src='{{ asset('images/iso2.png') }}';" 
                         class="h-9 sm:h-10 w-auto object-contain drop-shadow hover:scale-105 transition-transform" 
                         title="Sertifikasi ISO 37001">
                </div>
            </div>
        </div>
    </section>

    
   

    <!-- ============================================
         SECTION: LAYANAN & PRODUK UNGGULAN (3D Interactive Showcase)
         ============================================= -->
    <section class="py-24 relative bg-slate-50 dark:bg-[#0a0a0b] overflow-hidden transition-colors duration-300">
        
        <!-- 3D Interactive Background Particle Canvas -->
        <canvas id="ark-products-3d-bg" class="absolute inset-0 w-full h-full pointer-events-none z-0 opacity-20 dark:opacity-50"></canvas>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">

            <!-- Header -->
            <div class="text-center max-w-3xl mx-auto mb-16 reveal">
                <div class="inline-flex items-center gap-2 bg-brand-red/10 dark:bg-brand-red/15 border border-brand-red/30 px-4 py-1.5 rounded-full mb-4 shadow-sm">
                    <span class="w-2 h-2 bg-brand-red rounded-full animate-ping"></span>
                    <span class="text-brand-red font-extrabold text-xs tracking-widest uppercase" data-i18n="home.catalogBadge">Katalog Pilihan</span>
                </div>
                <h2 class="text-3xl sm:text-4xl font-extrabold tracking-tight mt-1 text-slate-900 dark:text-white uppercase section-title-line" data-i18n="home.catalogTitle">
                    Solusi Utama Kami
                </h2>
                <p class="text-sm text-slate-500 dark:text-slate-400 mt-4 leading-relaxed max-w-xl mx-auto" data-i18n="home.catalogDesc">
                    Kami merancang, memproduksi, dan memelihara ekosistem transportasi pintar terpadu untuk jalan raya bebas hambatan maupun persimpangan kota.
                </p>
            </div>

            <!-- Products Grid (With 3D Parallax & Depth Elevation) -->
            <div class="grid grid-cols-2 md:grid-cols-3 gap-3 sm:gap-6 lg:gap-8 ark-3d-cards-container">
                @forelse($products as $index => $product)
                    @php
                        $delayIndex = ($index % 3) + 1;
                    @endphp
                    <div
                        class="ark-3d-card group relative rounded-xl sm:rounded-2xl bg-white dark:bg-zinc-900/90 border border-slate-200 dark:border-zinc-800 p-3.5 sm:p-6 flex flex-col justify-between overflow-hidden shadow-md dark:shadow-zinc-950 hover:shadow-xl dark:hover:shadow-brand-red/10 transition-all duration-500 card-gradient-border reveal reveal-delay-{{ $delayIndex }}">
                        
                        <!-- Spotlight Overlay -->
                        <div class="ark-card-spotlight pointer-events-none absolute inset-0 opacity-0 group-hover:opacity-100 transition-opacity duration-500 bg-[radial-gradient(500px_at_var(--mouse-x,50%)_var(--mouse-y,50%),rgba(224,26,34,0.15),transparent_70%)]"></div>

                        <!-- Scanner Line Animation -->
                        <div class="absolute inset-0 overflow-hidden pointer-events-none rounded-xl sm:rounded-2xl">
                            <div class="ark-scanner-line absolute left-0 right-0 h-px bg-gradient-to-r from-transparent via-brand-red/70 to-transparent"></div>
                        </div>

                        <div class="relative z-10 ark-card-inner">
                            <!-- Image Container with Hover Scale & 3D Spatial Elevation -->
                            <div
                                class="w-full aspect-square rounded-lg sm:rounded-xl bg-slate-100 dark:bg-zinc-950 border border-slate-200 dark:border-zinc-800 mb-3 sm:mb-6 overflow-hidden flex items-center justify-center relative shadow-inner ark-depth-layer">
                                @if($product->image_url)
                                    <img src="{{ Storage::disk(App\Models\CompanySetting::getVal('storage_disk', 'public'))->url($product->image_url) }}"
                                        alt="{{ $product->title }}"
                                        class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700 ease-out">
                                    <div class="absolute inset-0 bg-gradient-to-t from-slate-950/30 to-transparent"></div>
                                @else
                                    <div class="absolute inset-0 bg-gradient-to-br from-brand-red/5 to-slate-900/10 flex flex-col items-center justify-center">
                                        <div class="w-10 h-10 sm:w-16 sm:h-16 rounded-full bg-brand-red/10 border border-brand-red/20 flex items-center justify-center text-brand-red mb-1 sm:mb-2 group-hover:scale-110 group-hover:bg-brand-red group-hover:text-white transition-all duration-500 shadow-sm">
                                            <svg class="w-5 h-5 sm:w-8 sm:h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                                    d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10">
                                                </path>
                                            </svg>
                                        </div>
                                    </div>
                                @endif

                                <!-- Floating 3D Badge Overlay -->
                                <div class="absolute top-2 left-2 sm:top-3 sm:left-3 bg-brand-red text-white text-[8px] sm:text-[9px] uppercase tracking-widest font-black px-2 sm:px-3 py-0.5 sm:py-1 rounded sm:rounded-md shadow-md glow-red border border-white/20">
                                    ITS Solution 3D
                                </div>
                            </div>

                            <h3 class="text-xs sm:text-lg md:text-xl font-extrabold text-slate-900 dark:text-white group-hover:text-brand-red transition-colors duration-300 leading-snug line-clamp-2 ark-depth-layer">
                                {{ $product->title }}
                            </h3>
                            <p class="text-[11px] sm:text-xs text-slate-500 dark:text-zinc-400 mt-1.5 sm:mt-3 line-clamp-2 sm:line-clamp-3 leading-relaxed ark-depth-layer">
                                {{ strip_tags($product->description) }}
                            </p>
                        </div>

                        <div class="relative z-10 mt-3 sm:mt-6 pt-2.5 sm:pt-4 border-t border-slate-100 dark:border-zinc-800 flex justify-end items-center ark-depth-layer">
                            <a href="{{ route('products.show', $product->slug) }}"
                                class="text-[10px] sm:text-xs font-bold text-slate-700 dark:text-zinc-300 hover:text-brand-red dark:hover:text-brand-red flex items-center gap-1 group/btn transition-colors duration-300">
                                <span>Detail Selengkapnya</span>
                                <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4 group-hover/btn:translate-x-1 transition-transform duration-300 text-brand-red"
                                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                </svg>
                            </a>
                        </div>
                    </div>
                @empty
                    <!-- Fallback Mock 3D Products -->
                    <div class="ark-3d-card group relative rounded-xl sm:rounded-2xl bg-white dark:bg-zinc-900/90 border border-slate-200 dark:border-zinc-800 p-3.5 sm:p-6 flex flex-col justify-between shadow-md dark:shadow-zinc-950 hover:shadow-xl dark:hover:shadow-brand-red/10 transition-all duration-500 reveal reveal-delay-1 overflow-hidden">
                        <div class="ark-card-spotlight pointer-events-none absolute inset-0 opacity-0 group-hover:opacity-100 transition-opacity duration-500 bg-[radial-gradient(500px_at_var(--mouse-x,50%)_var(--mouse-y,50%),rgba(224,26,34,0.15),transparent_70%)]"></div>
                        <div class="ark-scanner-line absolute left-0 right-0 h-px bg-gradient-to-r from-transparent via-brand-red/70 to-transparent"></div>

                        <div class="relative z-10 ark-card-inner">
                            <div class="w-full aspect-square rounded-lg sm:rounded-xl bg-gradient-to-br from-slate-100 to-slate-200 dark:from-zinc-900 dark:to-zinc-950 mb-3 sm:mb-6 flex flex-col items-center justify-center border border-slate-200 dark:border-zinc-800 relative overflow-hidden shadow-inner ark-depth-layer">
                                <span class="text-[8px] sm:text-[9px] text-brand-red font-black uppercase tracking-widest bg-brand-red/10 border border-brand-red/30 px-2 sm:px-3 py-1 rounded shadow-sm">ATCS INTEGRASI</span>
                            </div>
                            <h3 class="text-xs sm:text-lg md:text-xl font-extrabold text-slate-900 dark:text-white group-hover:text-brand-red transition-colors duration-300 line-clamp-2 ark-depth-layer">
                                Area Traffic Control System (ATCS)
                            </h3>
                            <p class="text-[11px] sm:text-xs text-slate-500 dark:text-zinc-400 mt-1.5 sm:mt-3 line-clamp-2 sm:line-clamp-3 leading-relaxed ark-depth-layer">
                                Sistem kendali lalu lintas terpusat berbasis server cloud untuk persimpangan jalan perkotaan secara real-time.
                            </p>
                        </div>
                        <div class="relative z-10 mt-3 sm:mt-6 pt-2.5 sm:pt-4 border-t border-slate-100 dark:border-zinc-800 flex justify-between items-center ark-depth-layer">
                            <span class="text-[8px] sm:text-[9px] text-brand-red uppercase font-black tracking-widest bg-brand-red/10 dark:bg-brand-red/15 px-2 py-0.5 rounded border border-brand-red/20">Smart IoT</span>
                            <a href="{{ route('products.index') }}" class="text-[10px] sm:text-xs font-bold text-slate-700 dark:text-zinc-300 hover:text-brand-red flex items-center gap-1 group/btn transition-colors duration-300">
                                <span>Detail Selengkapnya</span>
                                <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4 group-hover/btn:translate-x-1 transition-transform text-brand-red" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                            </a>
                        </div>
                    </div>

                    <div class="ark-3d-card group relative rounded-xl sm:rounded-2xl bg-white dark:bg-zinc-900/90 border border-slate-200 dark:border-zinc-800 p-3.5 sm:p-6 flex flex-col justify-between shadow-md dark:shadow-zinc-950 hover:shadow-xl dark:hover:shadow-brand-red/10 transition-all duration-500 reveal reveal-delay-2 overflow-hidden">
                        <div class="ark-card-spotlight pointer-events-none absolute inset-0 opacity-0 group-hover:opacity-100 transition-opacity duration-500 bg-[radial-gradient(500px_at_var(--mouse-x,50%)_var(--mouse-y,50%),rgba(224,26,34,0.15),transparent_70%)]"></div>
                        <div class="ark-scanner-line absolute left-0 right-0 h-px bg-gradient-to-r from-transparent via-brand-red/70 to-transparent"></div>

                        <div class="relative z-10 ark-card-inner">
                            <div class="w-full aspect-square rounded-lg sm:rounded-xl bg-gradient-to-br from-slate-100 to-slate-200 dark:from-zinc-900 dark:to-zinc-950 mb-3 sm:mb-6 flex flex-col items-center justify-center border border-slate-200 dark:border-zinc-800 relative overflow-hidden shadow-inner ark-depth-layer">
                                <span class="text-[8px] sm:text-[9px] text-brand-red font-black uppercase tracking-widest bg-brand-red/10 border border-brand-red/30 px-2 sm:px-3 py-1 rounded shadow-sm">APILL LED</span>
                            </div>
                            <h3 class="text-xs sm:text-lg md:text-xl font-extrabold text-slate-900 dark:text-white group-hover:text-brand-red transition-colors duration-300 line-clamp-2 ark-depth-layer">
                                Traffic Light Cerdas (APILL)
                            </h3>
                            <p class="text-[11px] sm:text-xs text-slate-500 dark:text-zinc-400 mt-1.5 sm:mt-3 line-clamp-2 sm:line-clamp-3 leading-relaxed ark-depth-layer">
                                Alat Pemberi Isyarat Lalu Lintas dengan sistem deteksi kendaraan radar dan catu daya Solar Cell hemat energi.
                            </p>
                        </div>
                        <div class="relative z-10 mt-3 sm:mt-6 pt-2.5 sm:pt-4 border-t border-slate-100 dark:border-zinc-800 flex justify-between items-center ark-depth-layer">
                            <span class="text-[8px] sm:text-[9px] text-brand-red uppercase font-black tracking-widest bg-brand-red/10 dark:bg-brand-red/15 px-2 py-0.5 rounded border border-brand-red/20">Solar Cell</span>
                            <a href="{{ route('products.index') }}" class="text-[10px] sm:text-xs font-bold text-slate-700 dark:text-zinc-300 hover:text-brand-red flex items-center gap-1 group/btn transition-colors duration-300">
                                <span>Detail Selengkapnya</span>
                                <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4 group-hover/btn:translate-x-1 transition-transform text-brand-red" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                            </a>
                        </div>
                    </div>

                    <div class="ark-3d-card group relative rounded-xl sm:rounded-2xl bg-white dark:bg-zinc-900/90 border border-slate-200 dark:border-zinc-800 p-3.5 sm:p-6 flex flex-col justify-between shadow-md dark:shadow-zinc-950 hover:shadow-xl dark:hover:shadow-brand-red/10 transition-all duration-500 reveal reveal-delay-3 overflow-hidden">
                        <div class="ark-card-spotlight pointer-events-none absolute inset-0 opacity-0 group-hover:opacity-100 transition-opacity duration-500 bg-[radial-gradient(500px_at_var(--mouse-x,50%)_var(--mouse-y,50%),rgba(224,26,34,0.15),transparent_70%)]"></div>
                        <div class="ark-scanner-line absolute left-0 right-0 h-px bg-gradient-to-r from-transparent via-brand-red/70 to-transparent"></div>

                        <div class="relative z-10 ark-card-inner">
                            <div class="w-full aspect-square rounded-lg sm:rounded-xl bg-gradient-to-br from-slate-100 to-slate-200 dark:from-zinc-900 dark:to-zinc-950 mb-3 sm:mb-6 flex flex-col items-center justify-center border border-slate-200 dark:border-zinc-800 relative overflow-hidden shadow-inner ark-depth-layer">
                                <span class="text-[8px] sm:text-[9px] text-brand-red font-black uppercase tracking-widest bg-brand-red/10 border border-brand-red/30 px-2 sm:px-3 py-1 rounded shadow-sm">VMS DIGITAL</span>
                            </div>
                            <h3 class="text-xs sm:text-lg md:text-xl font-extrabold text-slate-900 dark:text-white group-hover:text-brand-red transition-colors duration-300 line-clamp-2 ark-depth-layer">
                                Variable Message Sign (VMS)
                            </h3>
                            <p class="text-[11px] sm:text-xs text-slate-500 dark:text-zinc-400 mt-1.5 sm:mt-3 line-clamp-2 sm:line-clamp-3 leading-relaxed ark-depth-layer">
                                Papan informasi jalan tol digital dinamis dengan visibilitas tinggi dan manajemen konten berbasis awan (cloud CMS).
                            </p>
                        </div>
                        <div class="relative z-10 mt-3 sm:mt-6 pt-2.5 sm:pt-4 border-t border-slate-100 dark:border-zinc-800 flex justify-between items-center ark-depth-layer">
                            <span class="text-[8px] sm:text-[9px] text-brand-red uppercase font-black tracking-widest bg-brand-red/10 dark:bg-brand-red/15 px-2 py-0.5 rounded border border-brand-red/20">VMS Cloud</span>
                            <a href="{{ route('products.index') }}" class="text-[10px] sm:text-xs font-bold text-slate-700 dark:text-zinc-300 hover:text-brand-red flex items-center gap-1 group/btn transition-colors duration-300">
                                <span>Detail Selengkapnya</span>
                                <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4 group-hover/btn:translate-x-1 transition-transform text-brand-red" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                            </a>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </section>


    <!-- ============================================
         SECTION: PARTNER LOGOS (3D Interactive Marquee & Cards)
         ============================================= -->
    @if(($governmentLogos ?? collect())->isNotEmpty() || ($privateLogos ?? collect())->isNotEmpty() || $partnerLogos->isNotEmpty())
        <section class="py-16 relative overflow-hidden bg-slate-50 dark:bg-[#0a0a0b] border-y border-slate-200 dark:border-zinc-800/80 space-y-16">
            
            <!-- SECTION 1: INSTANSI PEMERINTAH & BUMN -->
            @php
                $govList = ($governmentLogos ?? collect())->isNotEmpty() 
                    ? $governmentLogos 
                    : $partnerLogos->filter(fn($l) => $l->category === 'instansi_pemerintah');
            @endphp

            @if($govList->isNotEmpty())
                <div class="space-y-8">
                    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center reveal">
                        <span class="text-brand-red font-bold text-xs sm:text-sm tracking-wider uppercase bg-brand-red/10 dark:bg-brand-red/15 px-3 py-1 rounded-full border border-brand-red/20" data-i18n="home.govBadge">Kemitraan Strategis</span>
                        <h2 class="text-2xl sm:text-3xl font-extrabold tracking-tight mt-3 text-slate-900 dark:text-white uppercase section-title-line" data-i18n="home.govTitle">
                            Instansi Pemerintah & BUMN
                        </h2>
                        <p class="text-xs text-slate-500 dark:text-zinc-400 mt-2 max-w-2xl mx-auto" data-i18n="home.govDesc">
                            Dinas Perhubungan, kementerian, dan instansi pemerintah daerah yang mempercayakan solusi sistem transportasi cerdas (ITS) kepada PT ARK.
                        </p>
                    </div>

                    <!-- Marquee Container Instansi Pemerintah -->
                    <div class="relative overflow-hidden">
                        <!-- Fade edges -->
                        <div class="absolute left-0 top-0 h-full w-24 bg-gradient-to-r from-slate-50 dark:from-[#0a0a0b] to-transparent z-10 pointer-events-none"></div>
                        <div class="absolute right-0 top-0 h-full w-24 bg-gradient-to-l from-slate-50 dark:from-[#0a0a0b] to-transparent z-10 pointer-events-none"></div>

                        @php
                            $govItems = $govList;
                            if ($govItems->count() > 0 && $govItems->count() < 6) {
                                $repeats = (int) ceil(6 / $govItems->count());
                                $govItems = collect();
                                for($r = 0; $r < $repeats; $r++) {
                                    $govItems = $govItems->concat($govList);
                                }
                            }
                        @endphp

                        <!-- Marquee Track -->
                        <div class="partner-marquee-wrap flex gap-6 items-stretch py-6 ark-3d-cards-container"
                            style="width: max-content; animation: partner-marquee 24s linear infinite;">
                            
                            {{-- Set pertama --}}
                            @foreach($govItems as $logo)
                                <div class="ark-3d-card shrink-0 group flex flex-col items-center justify-between p-4 bg-white dark:bg-zinc-900 rounded-2xl border border-slate-200 dark:border-zinc-800 shadow-lg dark:shadow-zinc-950 backdrop-blur-md transition-all duration-300 hover:border-brand-red/70 hover:shadow-2xl dark:hover:shadow-brand-red/10 hover:scale-105 min-w-[240px] sm:min-w-[260px] max-w-[300px]">
                                    @if($logo->url)
                                        <a href="{{ $logo->url }}" target="_blank" rel="noopener noreferrer" title="{{ $logo->displayText }}" class="w-full flex flex-col items-center justify-between h-full">
                                    @else
                                        <div class="w-full flex flex-col items-center justify-between h-full">
                                    @endif

                                        <div class="h-24 w-full flex items-center justify-center gap-3 py-2 px-3 bg-slate-50 dark:bg-zinc-950/80 rounded-xl border border-slate-100 dark:border-zinc-800 ark-depth-layer">
                                            @if($logo->secondary_logo_path)
                                                <img src="{{ Storage::disk('public')->url($logo->logo_path) }}"
                                                    alt="{{ $logo->name ?? 'Instansi Government Partner' }}"
                                                    class="max-h-16 max-w-[105px] sm:max-w-[115px] w-auto h-auto object-contain opacity-95 dark:opacity-90 group-hover:opacity-100 group-hover:scale-110 transition-all duration-500">
                                                
                                                <div class="h-10 w-[1px] bg-slate-300 dark:bg-slate-700/80 shrink-0"></div>

                                                <img src="{{ Storage::disk('public')->url($logo->secondary_logo_path) }}"
                                                    alt="Logo Kota / Pendamping"
                                                    class="max-h-16 max-w-[105px] sm:max-w-[115px] w-auto h-auto object-contain opacity-95 dark:opacity-90 group-hover:opacity-100 group-hover:scale-110 transition-all duration-500">
                                            @else
                                                <img src="{{ Storage::disk('public')->url($logo->logo_path) }}"
                                                    alt="{{ $logo->name ?? 'Instansi Government Partner' }}"
                                                    class="max-h-18 max-w-[190px] w-auto h-auto object-contain opacity-95 dark:opacity-90 group-hover:opacity-100 group-hover:scale-110 transition-all duration-500">
                                            @endif
                                        </div>

                                        <div class="mt-3 text-center w-full pt-1 border-t border-slate-100 dark:border-zinc-800/60 ark-depth-layer">
                                            <p class="text-xs font-semibold text-slate-700 dark:text-zinc-200 group-hover:text-brand-red transition-colors leading-snug truncate max-w-[250px]">
                                                {{ $logo->displayText ?: ($logo->name ?: 'Instansi Pemerintah') }}
                                            </p>
                                        </div>

                                    @if($logo->url)
                                        </a>
                                    @else
                                        </div>
                                    @endif
                                </div>
                            @endforeach

                            {{-- Duplikat set kedua untuk efek seamless infinite loop --}}
                            @foreach($govItems as $logo)
                                <div class="ark-3d-card shrink-0 group flex flex-col items-center justify-between p-4 bg-white/90 dark:bg-black/90 rounded-2xl border border-slate-200 dark:border-slate-800 shadow-lg backdrop-blur-md transition-all duration-300 hover:border-brand-red/70 hover:shadow-2xl hover:scale-105 min-w-[240px] sm:min-w-[260px] max-w-[300px]" aria-hidden="true">
                                    @if($logo->url)
                                        <a href="{{ $logo->url }}" target="_blank" rel="noopener noreferrer" tabindex="-1" title="{{ $logo->displayText }}" class="w-full flex flex-col items-center justify-between h-full">
                                    @else
                                        <div class="w-full flex flex-col items-center justify-between h-full">
                                    @endif

                                        <div class="h-24 w-full flex items-center justify-center gap-3 py-2 px-3 bg-slate-50 dark:bg-zinc-950/80 rounded-xl border border-slate-100 dark:border-zinc-800 ark-depth-layer">
                                            @if($logo->secondary_logo_path)
                                                <img src="{{ Storage::disk('public')->url($logo->logo_path) }}"
                                                    alt="{{ $logo->name ?? 'Instansi Government Partner' }}"
                                                    class="max-h-16 max-w-[105px] sm:max-w-[115px] w-auto h-auto object-contain opacity-95 dark:opacity-90 group-hover:opacity-100 group-hover:scale-110 transition-all duration-500">
                                                
                                                <div class="h-10 w-[1px] bg-slate-300 dark:bg-slate-700/80 shrink-0"></div>

                                                <img src="{{ Storage::disk('public')->url($logo->secondary_logo_path) }}"
                                                    alt="Logo Kota / Pendamping"
                                                    class="max-h-16 max-w-[105px] sm:max-w-[115px] w-auto h-auto object-contain opacity-95 dark:opacity-90 group-hover:opacity-100 group-hover:scale-110 transition-all duration-500">
                                            @else
                                                <img src="{{ Storage::disk('public')->url($logo->logo_path) }}"
                                                    alt="{{ $logo->name ?? 'Instansi Government Partner' }}"
                                                    class="max-h-18 max-w-[190px] w-auto h-auto object-contain opacity-95 dark:opacity-90 group-hover:opacity-100 group-hover:scale-110 transition-all duration-500">
                                            @endif
                                        </div>

                                        <div class="mt-3 text-center w-full pt-1 border-t border-slate-100 dark:border-zinc-800/60 ark-depth-layer">
                                            <p class="text-xs font-semibold text-slate-700 dark:text-zinc-200 group-hover:text-brand-red transition-colors leading-snug truncate max-w-[250px]">
                                                {{ $logo->displayText ?: ($logo->name ?: 'Instansi Pemerintah') }}
                                            </p>
                                        </div>

                                    @if($logo->url)
                                        </a>
                                    @else
                                        </div>
                                    @endif
                                </div>
                            @endforeach

                        </div>
                    </div>
                </div>
            @endif

            <!-- SECTION 2: MITRA SWASTA & TEKNOLOGI -->
            @php
                $privList = ($privateLogos ?? collect())->isNotEmpty() 
                    ? $privateLogos 
                    : $partnerLogos->filter(fn($l) => $l->category !== 'instansi_pemerintah');
            @endphp

            @if($privList->isNotEmpty())
                <div class="space-y-8 pt-6 border-t border-slate-200/60 dark:border-zinc-800/40">
                    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center reveal">
                        <span class="text-brand-red font-bold text-xs sm:text-sm tracking-wider uppercase bg-brand-red/10 dark:bg-brand-red/15 px-3 py-1 rounded-full border border-brand-red/20" data-i18n="home.privateBadge">Kolaborasi Industri</span>
                        <h2 class="text-2xl sm:text-3xl font-extrabold tracking-tight mt-3 text-slate-900 dark:text-white uppercase section-title-line" data-i18n="home.privateTitle">
                            Mitra Swasta & Teknologi
                        </h2>
                        <p class="text-xs text-slate-500 dark:text-zinc-400 mt-2 max-w-2xl mx-auto" data-i18n="home.privateDesc">
                            Perusahaan industri, manufaktur, operator, dan pengembang teknologi terkemuka yang bersinergi dalam ekosistem PT ARK.
                        </p>
                    </div>

                    <!-- Marquee Container Swasta -->
                    <div class="relative overflow-hidden">
                        <div class="absolute left-0 top-0 h-full w-24 bg-gradient-to-r from-slate-50 dark:from-[#0a0a0b] to-transparent z-10 pointer-events-none"></div>
                        <div class="absolute right-0 top-0 h-full w-24 bg-gradient-to-l from-slate-50 dark:from-[#0a0a0b] to-transparent z-10 pointer-events-none"></div>

                        <!-- Marquee Track -->
                        <div class="partner-marquee-wrap flex gap-8 items-center py-6 ark-3d-cards-container"
                            style="width: max-content; animation: partner-marquee 16s linear infinite;">
                            @foreach($privList as $logo)
                                <div class="ark-3d-card shrink-0 h-24 px-8 py-3 flex items-center justify-center bg-white dark:bg-zinc-900 rounded-2xl border border-slate-200 dark:border-zinc-800 shadow-md dark:shadow-zinc-950 backdrop-blur-md transition-all duration-300 hover:border-brand-red/70 hover:shadow-2xl dark:hover:shadow-brand-red/10 hover:scale-105">
                                    @if($logo->url)
                                        <a href="{{ $logo->url }}" target="_blank" rel="noopener noreferrer" title="{{ $logo->name }}" class="flex items-center justify-center h-full w-full ark-depth-layer">
                                            <img src="{{ Storage::disk('public')->url($logo->logo_path) }}"
                                                alt="{{ $logo->name ?? 'Partner Swasta ARK' }}"
                                                class="max-h-16 max-w-[200px] w-auto h-auto object-contain opacity-95 dark:opacity-90 hover:opacity-100 transition-all duration-300 hover:scale-110">
                                        </a>
                                    @else
                                        <img src="{{ Storage::disk('public')->url($logo->logo_path) }}" alt="{{ $logo->name ?? 'Partner Swasta ARK' }}"
                                            title="{{ $logo->name }}"
                                            class="max-h-16 max-w-[200px] w-auto h-auto object-contain opacity-95 dark:opacity-90 hover:opacity-100 transition-all duration-300 hover:scale-110 ark-depth-layer">
                                    @endif
                                </div>
                            @endforeach
                            @foreach($privList as $logo)
                                <div class="ark-3d-card shrink-0 h-24 px-8 py-3 flex items-center justify-center bg-white/90 dark:bg-black/90 rounded-2xl border border-slate-200 dark:border-slate-800 shadow-md backdrop-blur-md transition-all duration-300 hover:border-brand-red/70 hover:shadow-2xl hover:scale-105" aria-hidden="true">
                                    @if($logo->url)
                                        <a href="{{ $logo->url }}" target="_blank" rel="noopener noreferrer" tabindex="-1" class="flex items-center justify-center h-full w-full ark-depth-layer">
                                            <img src="{{ Storage::disk('public')->url($logo->logo_path) }}"
                                                alt="{{ $logo->name ?? 'Partner Swasta ARK' }}"
                                                class="max-h-16 max-w-[200px] w-auto h-auto object-contain opacity-95 dark:opacity-90 hover:opacity-100 transition-all duration-300 hover:scale-110">
                                        </a>
                                    @else
                                        <img src="{{ Storage::disk('public')->url($logo->logo_path) }}" alt="{{ $logo->name ?? 'Partner Swasta ARK' }}"
                                            class="max-h-16 max-w-[200px] w-auto h-auto object-contain opacity-95 dark:opacity-90 hover:opacity-100 transition-all duration-300 hover:scale-110 ark-depth-layer">
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif

        </section>

        <style>
            @keyframes partner-marquee {
                0% { transform: translateX(0); }
                100% { transform: translateX(-50%); }
            }
            .partner-marquee-wrap { will-change: transform; }
            .partner-marquee-wrap:hover { animation-play-state: paused; }
        </style>
    @endif

    <!-- ============================================
         SECTION: CTA BANNER PENUTUP
         ============================================= -->
    <section class="py-20 sm:py-24 relative overflow-hidden bg-slate-50 dark:bg-[#0a0a0b]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
            <div class="relative rounded-3xl overflow-hidden bg-gradient-to-br from-brand-red via-brand-red-dark to-[#800b10] shadow-2xl p-8 sm:p-14 text-center sm:text-left reveal">
                <!-- Background decorative elements -->
                <div class="absolute -right-16 -bottom-16 w-80 h-80 bg-white/10 rounded-full blur-3xl pointer-events-none"></div>
                <div class="absolute top-0 left-1/3 w-64 h-64 bg-black/20 rounded-full blur-2xl pointer-events-none"></div>
                <div class="absolute inset-0 bg-grid-pattern opacity-10 pointer-events-none"></div>

                <div class="relative z-10 flex flex-col lg:flex-row items-center justify-between gap-8">
                    <div class="max-w-2xl text-white">
                        <div class="inline-flex items-center gap-2 bg-white/15 backdrop-blur-md px-3.5 py-1.5 rounded-full border border-white/20 text-white text-xs font-bold uppercase tracking-wider mb-4">
                            <span class="w-2 h-2 bg-white rounded-full animate-pulse"></span>
                            <span data-i18n="home.ctaBadge">Konsultasi Sistem ITS</span>
                        </div>
                        <h2 class="text-3xl sm:text-4xl lg:text-5xl font-black tracking-tight uppercase leading-tight" data-i18n="home.ctaTitle">
                            Siap Mentransformasi Transportasi Kota Anda?
                        </h2>
                        <p class="mt-4 text-sm sm:text-base text-white/85 leading-relaxed font-light" data-i18n="home.ctaDesc">
                            Diskusikan kebutuhan Intelligent Transportation System (ITS), ATCS, maupun VMS bersama tim teknis terkemuka PT Andalan Reka Karya.
                        </p>
                    </div>

                    <div class="shrink-0 flex flex-col sm:flex-row gap-4 w-full sm:w-auto">
                        <a href="{{ route('contact') }}" class="px-8 py-4 rounded-xl bg-white text-brand-red hover:bg-slate-100 font-extrabold text-sm tracking-wider uppercase transition-all duration-300 shadow-xl hover:scale-105 flex items-center justify-center gap-2 group">
                            <span data-i18n="home.ctaBtn1">Hubungi Tim Ahli</span>
                            <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                            </svg>
                        </a>
                        <a href="{{ route('products.index') }}" class="px-8 py-4 rounded-xl border-2 border-white/40 hover:border-white text-white font-bold text-sm tracking-wider uppercase transition-all duration-300 backdrop-blur-sm hover:bg-white/10 flex items-center justify-center" data-i18n="home.ctaBtn2">
                            Lihat Katalog Produk
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Global CSS 3D & Particle Canvas Animation Script -->
    <style>
        .ark-3d-cards-container {
            perspective: 1200px;
        }
        .ark-3d-card {
            transform-style: preserve-3d;
            will-change: transform;
            transition: transform 0.15s ease-out, border-color 0.3s ease, box-shadow 0.3s ease;
        }
        .ark-card-inner {
            transform-style: preserve-3d;
        }
        .ark-depth-layer {
            transition: transform 0.25s ease-out;
        }
        .ark-3d-card:hover .ark-depth-layer {
            transform: translateZ(25px);
        }
        .ark-scanner-line {
            top: -1px;
            animation: arkScan 4s linear infinite;
        }
        @keyframes arkScan {
            0% { top: -1px; opacity: 0; }
            5% { opacity: 1; }
            95% { opacity: 1; }
            100% { top: 100%; opacity: 0; }
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Products Section Particle Background Canvas
            (function initProductBgCanvas() {
                const canvas = document.getElementById('ark-products-3d-bg');
                if (!canvas) return;
                const ctx = canvas.getContext('2d');
                let width, height;

                function resize() {
                    width = canvas.width = canvas.parentElement.clientWidth;
                    height = canvas.height = canvas.parentElement.clientHeight;
                }
                resize();
                window.addEventListener('resize', resize);

                const particles = [];
                const particleCount = 40;

                for (let i = 0; i < particleCount; i++) {
                    particles.push({
                        x: Math.random() * width,
                        y: Math.random() * height,
                        vx: (Math.random() - 0.5) * 0.3,
                        vy: (Math.random() - 0.5) * 0.3,
                        radius: Math.random() * 2 + 1
                    });
                }

                function draw() {
                    ctx.clearRect(0, 0, width, height);

                    for (let i = 0; i < particleCount; i++) {
                        const p = particles[i];
                        p.x += p.vx;
                        p.y += p.vy;

                        if (p.x < 0 || p.x > width) p.vx *= -1;
                        if (p.y < 0 || p.y > height) p.vy *= -1;

                        ctx.fillStyle = '#e01a22';
                        ctx.beginPath();
                        ctx.arc(p.x, p.y, p.radius, 0, Math.PI * 2);
                        ctx.fill();

                        for (let j = i + 1; j < particleCount; j++) {
                            const p2 = particles[j];
                            const dx = p.x - p2.x;
                            const dy = p.y - p2.y;
                            const dist = Math.sqrt(dx * dx + dy * dy);

                            if (dist < 120) {
                                ctx.strokeStyle = `rgba(224, 26, 34, ${0.15 * (1 - dist / 120)})`;
                                ctx.lineWidth = 1;
                                ctx.beginPath();
                                ctx.moveTo(p.x, p.y);
                                ctx.lineTo(p2.x, p2.y);
                                ctx.stroke();
                            }
                        }
                    }
                    requestAnimationFrame(draw);
                }
                draw();
            })();

            // CSS 3D Card Parallax Mouse Tilt Listener for Products & Logo Cards
            const cards = document.querySelectorAll('.ark-3d-card');
            cards.forEach(card => {
                card.addEventListener('mousemove', function(e) {
                    const rect = card.getBoundingClientRect();
                    const x = e.clientX - rect.left;
                    const y = e.clientY - rect.top;

                    const centerX = rect.width / 2;
                    const centerY = rect.height / 2;

                    const rotateX = ((y - centerY) / centerY) * -8;
                    const rotateY = ((x - centerX) / centerX) * 8;

                    card.style.transform = `perspective(1000px) rotateX(${rotateX}deg) rotateY(${rotateY}deg) scale3d(1.03, 1.03, 1.03)`;

                    card.style.setProperty('--mouse-x', `${(x / rect.width) * 100}%`);
                    card.style.setProperty('--mouse-y', `${(y / rect.height) * 100}%`);
                });

                card.addEventListener('mouseleave', function() {
                    card.style.transform = `perspective(1000px) rotateX(0deg) rotateY(0deg) scale3d(1, 1, 1)`;
                });
            });
        });
    </script>

@endsection