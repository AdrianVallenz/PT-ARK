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
    <div class="absolute bottom-0 left-0 w-full h-32 bg-gradient-to-t from-brand-black dark:from-brand-black from-slate-50 to-transparent"></div>

    <!-- Hero Content -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full z-10 text-left pt-12">
        <div class="max-w-3xl animate-fade-in-up">
            <h1 class="text-4xl sm:text-6xl font-black tracking-tight leading-tight uppercase font-sans text-white dark:text-white" data-i18n="hero.tagline">
                {{ $tagline }}
            </h1>

            <p class="mt-6 text-base sm:text-lg text-white dark:text-slate-200 leading-relaxed font-light" data-i18n="hero.description">
                {{ $description }}
            </p>

            <div class="mt-10 flex flex-wrap gap-4">
                <a href="{{ route('products.index') }}" class="px-8 py-4 rounded-lg bg-brand-red hover:bg-brand-red-dark text-white font-bold tracking-wide uppercase transition duration-300 shadow-lg glow-red-hover flex items-center gap-2 group">
                    <span data-i18n="hero.explore">Jelajahi Solusi</span>
                    <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                </a>
                <a href="{{ route('contact') }}" class="px-8 py-4 rounded-lg border border-slate-700/60 hover:border-brand-red hover:text-brand-red hover:bg-slate-800/35 text-white dark:text-slate-300 font-bold tracking-wide uppercase transition" data-i18n="hero.contact">
                    Hubungi Kami
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Statistics Section (100+ Cities, 50+ Companies, 100+ Systems) -->
<section class="py-16 relative bg-slate-100/50 dark:bg-brand-black/60">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Cities Card -->
            <div class="glass-card-light dark:glass-card rounded-2xl border border-slate-200 dark:border-slate-800/50 p-8 text-center hover:scale-105 transition-transform duration-300">
                <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-brand-red/10 border border-brand-red/30 text-brand-red mb-4">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                </div>
                <div class="text-5xl font-black text-brand-red mb-2">100+</div>
                <div class="text-sm font-semibold text-slate-800 dark:text-slate-300 uppercase tracking-wider" data-i18n="stats.cities">Kota Kerjasama</div>
            </div>

            <!-- Companies Card -->
            <div class="glass-card-light dark:glass-card rounded-2xl border border-slate-200 dark:border-slate-800/50 p-8 text-center hover:scale-105 transition-transform duration-300">
                <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-brand-red/10 border border-brand-red/30 text-brand-red mb-4">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                </div>
                <div class="text-5xl font-black text-brand-red mb-2">50+</div>
                <div class="text-sm font-semibold text-slate-800 dark:text-slate-300 uppercase tracking-wider" data-i18n="stats.companies">Perusahaan Kerjasama</div>
            </div>

            <!-- Systems Card -->
            <div class="glass-card-light dark:glass-card rounded-2xl border border-slate-200 dark:border-slate-800/50 p-8 text-center hover:scale-105 transition-transform duration-300">
                <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-brand-red/10 border border-brand-red/30 text-brand-red mb-4">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                </div>
                <div class="text-5xl font-black text-brand-red mb-2">100+</div>
                <div class="text-sm font-semibold text-slate-800 dark:text-slate-300 uppercase tracking-wider" data-i18n="stats.systems">Sistem ITS Terpasang</div>
            </div>
        </div>
    </div>
</section>

<!-- Live Project Monitoring Section -->
<section class="py-24 relative bg-grid-pattern-light dark:bg-grid-pattern">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto mb-12">
            <span class="text-brand-red font-bold text-sm tracking-wider uppercase">Real-Time Data</span>
            <h2 class="text-3xl sm:text-4xl font-extrabold tracking-tight mt-3 text-black dark:text-slate-100 uppercase" data-i18n="monitoring.title">LIVE MONITORING PROJECT</h2>
            <p class="text-sm text-slate-600 dark:text-brand-light-grey mt-4 leading-relaxed">
                Pantau progress project ITS kami secara real-time dengan data yang diperbarui setiap detik.
            </p>
        </div>

        <div class="glass-card-light dark:glass-card rounded-2xl border border-slate-200 dark:border-slate-800/50 p-8 sm:p-12">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                <!-- Active Projects -->
                <div class="text-center p-6 rounded-xl bg-brand-red/5 border border-brand-red/20">
                    <div class="text-4xl font-black text-brand-red mb-2" id="active-projects">24</div>
                    <div class="text-xs font-semibold text-slate-800 dark:text-slate-300 uppercase tracking-wider" data-i18n="monitoring.active">Project Aktif</div>
                    <div class="mt-2 flex items-center justify-center gap-1">
                        <span class="w-2 h-2 rounded-full bg-green-500 animate-pulse"></span>
                        <span class="text-[10px] text-green-400">Live</span>
                    </div>
                </div>

                <!-- Completed Projects -->
                <div class="text-center p-6 rounded-xl bg-slate-100 dark:bg-brand-black/40 border border-slate-200 dark:border-slate-800/50">
                    <div class="text-4xl font-black text-slate-800 dark:text-slate-100 mb-2" id="completed-projects">156</div>
                    <div class="text-xs font-semibold text-slate-800 dark:text-slate-300 uppercase tracking-wider" data-i18n="monitoring.completed">Project Selesai</div>
                </div>

                <!-- In Progress -->
                <div class="text-center p-6 rounded-xl bg-slate-100 dark:bg-brand-black/40 border border-slate-200 dark:border-slate-800/50">
                    <div class="text-4xl font-black text-yellow-500 mb-2" id="in-progress-projects">18</div>
                    <div class="text-xs font-semibold text-slate-800 dark:text-slate-300 uppercase tracking-wider" data-i18n="monitoring.inProgress">Sedang Berjalan</div>
                </div>

                <!-- Pending -->
                <div class="text-center p-6 rounded-xl bg-slate-100 dark:bg-brand-black/40 border border-slate-200 dark:border-slate-800/50">
                    <div class="text-4xl font-black text-slate-400 mb-2" id="pending-projects">6</div>
                    <div class="text-xs font-semibold text-slate-800 dark:text-slate-300 uppercase tracking-wider" data-i18n="monitoring.pending">Menunggu</div>
                </div>
            </div>

            <!-- Progress Bar Visualization -->
            <div class="mt-8 space-y-4">
                <div>
                    <div class="flex justify-between text-xs mb-1">
                        <span class="text-slate-800 dark:text-slate-300">Project Completion Rate</span>
                        <span class="text-brand-red font-semibold">87%</span>
                    </div>
                    <div class="w-full bg-slate-300 dark:bg-slate-800 rounded-full h-2">
                        <div class="bg-brand-red h-2 rounded-full transition-all duration-1000" style="width: 87%"></div>
                    </div>
                </div>
                <div>
                    <div class="flex justify-between text-xs mb-1">
                        <span class="text-slate-800 dark:text-slate-300">On-Time Delivery</span>
                        <span class="text-green-500 font-semibold">94%</span>
                    </div>
                    <div class="w-full bg-slate-300 dark:bg-slate-800 rounded-full h-2">
                        <div class="bg-green-500 h-2 rounded-full transition-all duration-1000" style="width: 94%"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Traffic Map Section -->
<section class="py-24 relative bg-slate-100/50 dark:bg-brand-black/60">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto mb-12">
            <span class="text-brand-red font-bold text-sm tracking-wider uppercase">Intelligent Transportation</span>
            <h2 class="text-3xl sm:text-4xl font-extrabold tracking-tight mt-3 text-slate-800 dark:text-slate-100 uppercase" data-i18n="traffic.title">PETA LALU LINTAS REAL-TIME</h2>
            <p class="text-sm text-brand-light-grey mt-4 leading-relaxed" data-i18n="traffic.subtitle">
                Monitor kondisi jalan dan kemacetan secara langsung dengan sistem monitoring ITS terintegrasi.
            </p>
        </div>

        <div class="glass-card-light dark:glass-card rounded-2xl border border-slate-200 dark:border-slate-800/50 overflow-hidden">
            <!-- Map Container -->
            <div id="traffic-map" class="h-[500px] w-full bg-slate-900 relative">
                <!-- Placeholder for interactive map -->
                <div class="absolute inset-0 flex items-center justify-center">
                    <div class="text-center">
                        <svg class="w-16 h-16 text-brand-red mx-auto mb-4 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"></path></svg>
                        <p class="text-slate-400 text-sm">Interactive Traffic Map</p>
                        <p class="text-slate-500 text-xs mt-1">Loading Leaflet Map...</p>
                    </div>
                </div>
            </div>

            <!-- Legend -->
            <div class="p-6 border-t border-slate-200 dark:border-slate-800/50">
                <div class="flex flex-wrap items-center justify-center gap-6">
                    <div class="flex items-center gap-2">
                        <span class="w-4 h-4 rounded-full bg-red-600"></span>
                        <span class="text-xs text-slate-700 dark:text-slate-300" data-i18n="traffic.congested">Macet</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="w-4 h-4 rounded-full bg-yellow-500"></span>
                        <span class="text-xs text-slate-700 dark:text-slate-300" data-i18n="traffic.moderate">Sedang</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="w-4 h-4 rounded-full bg-green-500"></span>
                        <span class="text-xs text-slate-700 dark:text-slate-300" data-i18n="traffic.smooth">Lancar</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Section 2: Smart Mobility Showcase (Replicating User Design Example) -->
<section class="py-24 relative bg-grid-pattern-light dark:bg-grid-pattern">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            
            <!-- Left: Interactive Traffic Light Visualization (matches the user image) -->
            <div class="col-span-1 lg:col-span-6 flex justify-center">
                <div class="relative w-80 h-[520px] rounded-3xl glass-card-light dark:glass-card border border-slate-200 dark:border-slate-800/80 p-8 shadow-2xl flex flex-col justify-between items-center bg-slate-100/80 dark:bg-black/40">
                    
                    <!-- Traffic Light Structure -->
                    <div class="w-28 bg-brand-black border border-slate-700/50 rounded-full py-8 flex flex-col gap-6 items-center shadow-inner relative z-10">
                        <!-- Red Light (active pulsing) -->
                        <div class="w-16 h-16 rounded-full bg-red-600 shadow-[0_0_20px_#dc2626] traffic-red border-4 border-slate-800 flex items-center justify-center">
                            <span class="text-[10px] text-white/50 font-bold font-mono">RED</span>
                        </div>
                        
                        <!-- Yellow Light -->
                        <div class="w-16 h-16 rounded-full bg-yellow-600/20 border-4 border-slate-850 flex items-center justify-center">
                            <span class="text-[10px] text-yellow-600/30 font-bold font-mono">YEL</span>
                        </div>
                        
                        <!-- Green Light -->
                        <div class="w-16 h-16 rounded-full bg-green-600/20 border-4 border-slate-850 flex items-center justify-center">
                            <span class="text-[10px] text-green-600/30 font-bold font-mono">GRN</span>
                        </div>
                    </div>
                    
                    <!-- Post / Pole support -->
                    <div class="absolute bottom-0 w-8 h-20 bg-gradient-to-r from-slate-850 via-slate-700 to-slate-850 border border-slate-800/85 z-0"></div>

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
            <div class="col-span-1 lg:col-span-6">
                <div class="glass-card-light dark:glass-card rounded-2xl border border-slate-200 dark:border-slate-800/50 p-8 sm:p-12 relative overflow-hidden">
                    <div class="absolute top-0 right-0 w-24 h-24 bg-brand-red/10 rounded-full blur-2xl"></div>
                    
                    <span class="text-brand-red font-bold text-sm tracking-wider uppercase">Teknologi Masa Depan</span>
                    <h2 class="text-3xl sm:text-4xl font-extrabold tracking-tight mt-3 text-slate-800 dark:text-slate-100 uppercase">
                        SMART MOBILITY SOLUTIONS
                    </h2>
                    
                    <p class="mt-6 text-brand-light-grey leading-relaxed text-sm sm:text-base">
                        Sebagai anak perusahaan dari <strong>PT Marktel</strong>, PT Andalan Reka Karya mewarisi keandalan dalam manufaktur dan integrasi teknologi lalu lintas. Kami mengembangkan infrastruktur Intelligent Transportation System (ITS) yang terintegrasi penuh untuk jalan perkotaan dan jalan tol di Indonesia.
                    </p>

                    <!-- Core highlights list -->
                    <div class="mt-8 space-y-4">
                        <div class="flex items-start gap-4">
                            <div class="p-2 rounded-lg bg-brand-red/10 border border-brand-red/30 text-brand-red shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                            </div>
                            <div>
                                <h4 class="font-bold text-slate-800 dark:text-slate-200">Sertifikasi SNI & Kemenhub</h4>
                                <p class="text-xs text-brand-light-grey mt-0.5">Seluruh hardware diproduksi dengan kepatuhan standar keselamatan nasional yang ketat.</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-4">
                            <div class="p-2 rounded-lg bg-brand-red/10 border border-brand-red/30 text-brand-red shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                            </div>
                            <div>
                                <h4 class="font-bold text-slate-800 dark:text-slate-200">Teknologi Deteksi IoT</h4>
                                <p class="text-xs text-brand-light-grey mt-0.5">Integrasi sensor radar, kamera bertenaga AI, dan sistem loop induktif untuk data real-time.</p>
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
        <div class="text-center max-w-3xl mx-auto mb-16">
            <span class="text-brand-red font-bold text-sm tracking-wider uppercase">Katalog Pilihan</span>
            <h2 class="text-3xl sm:text-4xl font-extrabold tracking-tight mt-3 text-black dark:text-slate-100 uppercase">Solusi Utama Kami</h2>
            <p class="text-sm text-slate-600 dark:text-brand-light-grey mt-4 leading-relaxed">
                Kami merancang, memproduksi, dan memelihara ekosistem transportasi pintar terpadu untuk jalan raya bebas hambatan maupun persimpangan kota.
            </p>
        </div>

        <!-- Products Grid (Dynamic / Fallback) -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @forelse($products as $product)
                <div class="group relative rounded-xl glass-card-light dark:glass-card border border-slate-200 dark:border-slate-800/80 p-6 flex flex-col justify-between overflow-hidden shadow-lg transition-all duration-300 hover:scale-[1.02] glow-red-hover">
                    <div class="absolute top-0 right-0 w-16 h-16 bg-brand-red/5 rounded-full blur-xl group-hover:bg-brand-red/10 transition-colors"></div>
                    
                    <div>
                        <!-- Image Container -->
                        <div class="w-full h-48 rounded-lg bg-slate-100 dark:bg-slate-900/60 border border-slate-200 dark:border-slate-800/50 mb-6 overflow-hidden flex items-center justify-center">
                            @if($product->image_url)
                                <img src="{{ Storage::disk(App\Models\CompanySetting::getVal('storage_disk', 'public'))->url($product->image_url) }}" alt="{{ $product->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            @else
                                <!-- Modern placeholder SVG -->
                                <svg class="w-16 h-16 text-brand-red/50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                                </svg>
                            @endif
                        </div>

                        <h3 class="text-xl font-bold text-black dark:text-slate-100 group-hover:text-brand-red transition-colors">{{ $product->title }}</h3>
                        <p class="text-xs text-slate-600 dark:text-brand-light-grey mt-3 line-clamp-3 leading-relaxed">
                            {{ strip_tags($product->description) }}
                        </p>
                    </div>

                    <div class="mt-6 pt-4 border-t border-slate-200 dark:border-slate-800/50 flex justify-between items-center">
                        <span class="text-[10px] text-brand-red uppercase font-semibold tracking-wider">Terintegrasi Cloud</span>
                        <a href="{{ route('products.show', $product->slug) }}" class="text-xs font-semibold text-slate-800 dark:text-white hover:text-brand-red dark:hover:text-brand-red flex items-center gap-1 group/btn">
                            <span>Detail Selengkapnya</span>
                            <svg class="w-4 h-4 group-hover/btn:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                        </a>
                    </div>
                </div>
            @empty
                <!-- Fallback Mock products if seeder has not run yet -->
                <div class="rounded-xl glass-card-light dark:glass-card border border-slate-200 dark:border-slate-800/80 p-6 flex flex-col justify-between hover:scale-[1.02] transition duration-300">
                    <div>
                        <div class="w-full h-48 rounded-lg bg-slate-100 dark:bg-slate-950/80 mb-6 flex items-center justify-center">
                            <span class="text-xs text-brand-red font-bold">ATCS INTEGRASI</span>
                        </div>
                        <h3 class="text-xl font-bold text-black dark:text-slate-100">Area Traffic Control System (ATCS)</h3>
                        <p class="text-xs text-slate-600 dark:text-brand-light-grey mt-3 leading-relaxed">
                            Sistem kendali lalu lintas terpusat berbasis server cloud untuk persimpangan jalan perkotaan secara real-time.
                        </p>
                    </div>
                    <a href="{{ route('products.index') }}" class="mt-6 text-xs text-brand-red font-semibold flex items-center gap-1">Jelajahi detail</a>
                </div>
                
                <div class="rounded-xl glass-card-light dark:glass-card border border-slate-200 dark:border-slate-800/80 p-6 flex flex-col justify-between hover:scale-[1.02] transition duration-300">
                    <div>
                        <div class="w-full h-48 rounded-lg bg-slate-100 dark:bg-slate-950/80 mb-6 flex items-center justify-center">
                            <span class="text-xs text-brand-red font-bold">APILL LED</span>
                        </div>
                        <h3 class="text-xl font-bold text-black dark:text-slate-100">Traffic Light Cerdas (APILL)</h3>
                        <p class="text-xs text-slate-600 dark:text-brand-light-grey mt-3 leading-relaxed">
                            Alat Pemberi Isyarat Lalu Lintas dengan sistem deteksi kendaraan radar dan catu daya Solar Cell hemat energi.
                        </p>
                    </div>
                    <a href="{{ route('products.index') }}" class="mt-6 text-xs text-brand-red font-semibold flex items-center gap-1">Jelajahi detail</a>
                </div>

                <div class="rounded-xl glass-card-light dark:glass-card border border-slate-200 dark:border-slate-800/80 p-6 flex flex-col justify-between hover:scale-[1.02] transition duration-300">
                    <div>
                        <div class="w-full h-48 rounded-lg bg-slate-100 dark:bg-slate-950/80 mb-6 flex items-center justify-center">
                            <span class="text-xs text-brand-red font-bold">VMS DIGITAL</span>
                        </div>
                        <h3 class="text-xl font-bold text-black dark:text-slate-100">Variable Message Sign (VMS)</h3>
                        <p class="text-xs text-slate-600 dark:text-brand-light-grey mt-3 leading-relaxed">
                            Papan informasi jalan tol digital dinamis dengan visibilitas tinggi dan manajemen konten berbasis awan (cloud CMS).
                        </p>
                    </div>
                    <a href="{{ route('products.index') }}" class="mt-6 text-xs text-brand-red font-semibold flex items-center gap-1">Jelajahi detail</a>
                </div>
            @endforelse
        </div>

        <div class="text-center mt-12">
            <a href="{{ route('products.index') }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-lg border border-slate-300 dark:border-slate-800 text-slate-800 dark:text-white hover:text-brand-red dark:hover:text-brand-red text-xs font-semibold tracking-wider uppercase transition">
                <span>Lihat Semua Produk & Layanan</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
            </a>
        </div>
    </div>
</section>

<!-- Why Choose Us Section -->
<section class="py-24 relative bg-grid-pattern-light dark:bg-grid-pattern">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto mb-16">
            <span class="text-brand-red font-bold text-sm tracking-wider uppercase">Our Team</span>
            <h2 class="text-3xl sm:text-4xl font-extrabold tracking-tight mt-3 text-slate-100 dark:text-slate-100 text-slate-900 uppercase" data-i18n="whyChooseUs.title">MENGAPA MEMILIH KAMI?</h2>
            <p class="text-sm text-brand-light-grey mt-4 leading-relaxed" data-i18n="whyChooseUs.subtitle">
                Tim profesional berpengalaman di bidang ITS dengan dedikasi tinggi untuk solusi transportasi cerdas.
            </p>
        </div>

        <!-- Team Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- Team Member 1 -->
            <div class="glass-card-light dark:glass-card rounded-xl border border-slate-200 dark:border-slate-800/50 p-6 text-center hover:scale-105 transition-transform duration-300">
                <div class="w-24 h-24 mx-auto rounded-full bg-gradient-to-br from-brand-red to-brand-dark-grey flex items-center justify-center mb-4">
                    <span class="text-3xl font-bold text-white">DM</span>
                </div>
                <h3 class="text-lg font-bold text-black dark:text-slate-100">Dimes</h3>
                <p class="text-xs text-brand-red uppercase tracking-wider mt-1">Lead Engineer</p>
                <p class="text-xs text-brand-light-grey mt-3 leading-relaxed">Spesialis sistem ATCS dan integrasi traffic control.</p>
            </div>

            <!-- Team Member 2 -->
            <div class="glass-card-light dark:glass-card rounded-xl border border-slate-200 dark:border-slate-800/50 p-6 text-center hover:scale-105 transition-transform duration-300">
                <div class="w-24 h-24 mx-auto rounded-full bg-gradient-to-br from-brand-red to-brand-dark-grey flex items-center justify-center mb-4">
                    <span class="text-3xl font-bold text-white">VK</span>
                </div>
                <h3 class="text-lg font-bold text-black dark:text-slate-100">Viki</h3>
                <p class="text-xs text-brand-red uppercase tracking-wider mt-1">Project Manager</p>
                <p class="text-xs text-brand-light-grey mt-3 leading-relaxed">Manajemen project ITS dan koordinasi klien.</p>
            </div>

            <!-- Team Member 3 -->
            <div class="glass-card-light dark:glass-card rounded-xl border border-slate-200 dark:border-slate-800/50 p-6 text-center hover:scale-105 transition-transform duration-300">
                <div class="w-24 h-24 mx-auto rounded-full bg-gradient-to-br from-brand-red to-brand-dark-grey flex items-center justify-center mb-4">
                    <span class="text-3xl font-bold text-white">GT</span>
                </div>
                <h3 class="text-lg font-bold text-black dark:text-slate-100">Guntur</h3>
                <p class="text-xs text-brand-red uppercase tracking-wider mt-1">Technical Director</p>
                <p class="text-xs text-brand-light-grey mt-3 leading-relaxed">Ahli rekayasa lalu lintas dan sistem sensor.</p>
            </div>

            <!-- Team Member 4 -->
            <div class="glass-card-light dark:glass-card rounded-xl border border-slate-200 dark:border-slate-800/50 p-6 text-center hover:scale-105 transition-transform duration-300">
                <div class="w-24 h-24 mx-auto rounded-full bg-gradient-to-br from-brand-red to-brand-dark-grey flex items-center justify-center mb-4">
                    <span class="text-3xl font-bold text-white">BT</span>
                </div>
                <h3 class="text-lg font-bold text-black dark:text-slate-100">Bintang</h3>
                <p class="text-xs text-brand-red uppercase tracking-wider mt-1">Software Architect</p>
                <p class="text-xs text-brand-light-grey mt-3 leading-relaxed">Pengembangan platform cloud dan monitoring system.</p>
            </div>
        </div>
    </div>
</section>
@endsection
