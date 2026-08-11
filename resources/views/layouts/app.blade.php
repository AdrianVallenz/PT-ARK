<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'PT Andalan Reka Karya') - Smart Mobility & Intelligent Transportation Systems</title>
    
    <!-- Meta SEO -->
    <meta name="description" content="PT Andalan Reka Karya (ARK) merupakan anak perusahaan PT Marktel yang menghadirkan solusi rekayasa lalu lintas dan Intelligent Transportation System (ITS) terbaik dan andal di Indonesia.">
    <meta name="keywords" content="ITS, Intelligent Transportation System, Rekayasa Lalu Lintas, ATCS, Alat Pemberi Isyarat Lalu Lintas, APILL, VMS, Variable Message Sign, Marktel, Andalan Reka Karya">
    
    <!-- Google Fonts / Bunny Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=outfit:300,400,500,600,700,800" rel="stylesheet" />

    <!-- Leaflet JS & CSS for Contact Map (Loaded only if needed or globally) -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <script>
        // Inline script to prevent theme flashbang
        if (localStorage.getItem('color-theme') === 'dark' || (!('color-theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    </script>
    <style>
        /* Force modals and toast notifications to render on top of all maps and elements */
        #privacy-modal, #terms-modal {
            z-index: 9999999 !important;
            position: fixed !important;
        }
        #toast {
            z-index: 99999999 !important;
            position: fixed !important;
        }
        /* Keep Leaflet map containers beneath modals */
        .leaflet-container, .leaflet-pane, .leaflet-top, .leaflet-bottom {
            z-index: 10 !important;
        }
    </style>
</head>
<body class="bg-white text-black dark:bg-brand-black dark:text-white transition-colors duration-300 min-h-screen flex flex-col font-sans overflow-x-hidden">

    <!-- Top Glow Overlay for dark mode -->
    <div class="absolute top-0 left-1/4 w-[500px] h-[500px] bg-brand-red/5 rounded-full blur-[150px] pointer-events-none dark:block hidden"></div>
    <div class="absolute top-1/4 right-1/4 w-[400px] h-[400px] bg-brand-red/5 rounded-full blur-[130px] pointer-events-none dark:block hidden"></div>

    <!-- Navigation Header -->
    <nav id="navbar" class="fixed top-0 left-0 w-full z-50 transition-all duration-300 glass-navbar dark:glass-navbar glass-navbar-light">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-20">
                <!-- Logo PT ARK -->
                <div class="flex-shrink-0 flex items-center -mt-1.5 sm:-mt-2.5">
                    <a href="{{ route('home') }}" class="flex items-center">
                        <img src="{{ asset('images/logoark.png') }}" alt="PT Andalan Reka Karya Logo" class="h-10 sm:h-11 w-auto object-contain transition-transform duration-200 hover:scale-105">
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden md:flex items-center space-x-8">
                    <a href="{{ route('home') }}" data-i18n="nav.home" class="text-sm font-semibold tracking-wide hover:text-brand-red transition {{ request()->routeIs('home') ? 'text-brand-red border-b-2 border-brand-red pb-1' : 'text-black dark:text-slate-300' }}">Beranda</a>
                    <a href="{{ route('about') }}" data-i18n="nav.about" class="text-sm font-semibold tracking-wide hover:text-brand-red transition {{ request()->routeIs('about') ? 'text-brand-red border-b-2 border-brand-red pb-1' : 'text-black dark:text-slate-300' }}">Tentang Kami</a>
                    <a href="{{ route('products.index') }}" data-i18n="nav.products" class="text-sm font-semibold tracking-wide hover:text-brand-red transition {{ request()->routeIs('products.*') ? 'text-brand-red border-b-2 border-brand-red pb-1' : 'text-black dark:text-slate-300' }}">Produk & Solusi</a>
                    <a href="{{ route('contact') }}" data-i18n="nav.contact" class="text-sm font-semibold tracking-wide hover:text-brand-red transition {{ request()->routeIs('contact') ? 'text-brand-red border-b-2 border-brand-red pb-1' : 'text-black dark:text-slate-300' }}">Kontak</a>
                </div>

                <!-- Right Nav Controls (Language, Theme Toggle, Auth) -->
                <div class="hidden md:flex items-center space-x-6">
                    <!-- Language Selector -->
                    <div class="relative lang-selector" id="lang-selector-wrapper">
                        <button id="lang-selector-btn" class="flex items-center gap-1 text-sm font-medium hover:text-brand-red text-black dark:text-slate-300 transition focus:outline-none">
                            <span>ID (INA)</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </button>
                        <div id="lang-selector-menu" class="absolute right-0 mt-2 w-32 rounded-md shadow-lg glass-card dark:glass-card glass-card-light opacity-0 invisible transition-all duration-200 z-50 p-1">
                            <a href="#" class="lang-option block px-4 py-2 text-xs rounded hover:bg-brand-red hover:text-white text-black dark:text-white" data-lang="id">Indonesia (ID)</a>
                            <a href="#" class="lang-option block px-4 py-2 text-xs rounded hover:bg-brand-red hover:text-white text-black dark:text-white" data-lang="en">English (EN)</a>
                        </div>
                    </div>

                    <!-- Theme Toggle Button -->
                    <button id="theme-toggle" class="p-2.5 rounded-lg border border-slate-700/50 hover:bg-slate-800/30 hover:border-brand-red dark:hover:bg-slate-800/50 text-brand-red transition duration-300">
                        <!-- Sun Icon (Light Mode) -->
                        <svg id="theme-toggle-light-icon" class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M10 2a1 1 0 011 1v1a1 1 0 11-2 0V3a1 1 0 011-1zm4 2.293a1 1 0 011.414 0l.707.707a1 1 0 01-1.414 1.414l-.707-.707a1 1 0 010-1.414zm4 4.707a1 1 0 011 1v1a1 1 0 11-2 0V10a1 1 0 011-1zm-2.293 4a1 1 0 010 1.414l-.707.707a1 1 0 01-1.414-1.414l.707-.707a1 1 0 011.414 0zM10 14a1 1 0 011 1v1a1 1 0 11-2 0v-1a1 1 0 011-1zM5.707 13.707a1 1 0 010 1.414l-.707.707a1 1 0 01-1.414-1.414l.707-.707a1 1 0 011.414 0zM2 10a1 1 0 011-1h1a1 1 0 110 2H3a1 1 0 01-1-1zm2.293-4.707a1 1 0 010-1.414l.707-.707a1 1 0 111.414 1.414l-.707.707a1 1 0 01-1.414 0zM14 10a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                        <!-- Moon Icon (Dark Mode) -->
                        <svg id="theme-toggle-dark-icon" class="hidden w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M17.293 13.293A8 8 0 016.707 2.707a8.001 8.001 0 1010.586 10.586z"></path></svg>
                    </button>

                    <!-- Customer Service Button -->
                    <button id="customer-service-btn" class="p-2.5 rounded-lg border border-slate-700/50 hover:bg-slate-800/30 hover:border-brand-red dark:hover:bg-slate-800/50 text-brand-red transition duration-300 relative">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path></svg>
                        <span class="absolute -top-1 -right-1 w-3 h-3 bg-brand-red rounded-full animate-pulse"></span>
                    </button>
                </div>

                <!-- Mobile Menu Button -->
                <div class="md:hidden flex items-center space-x-4">
                    <!-- Mobile theme toggle -->
                    <button id="theme-toggle-mobile" class="p-2 rounded text-brand-red hover:bg-slate-800/30">
                        <svg id="theme-toggle-light-icon-mob" class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M10 2a1 1 0 011 1v1a1 1 0 11-2 0V3a1 1 0 011-1zm4 2.293a1 1 0 011.414 0l.707.707a1 1 0 01-1.414 1.414l-.707-.707a1 1 0 010-1.414zm4 4.707a1 1 0 011 1v1a1 1 0 11-2 0V10a1 1 0 011-1zm-2.293 4a1 1 0 010 1.414l-.707.707a1 1 0 01-1.414-1.414l.707-.707a1 1 0 011.414 0zM10 14a1 1 0 011 1v1a1 1 0 11-2 0v-1a1 1 0 011-1zM5.707 13.707a1 1 0 010 1.414l-.707.707a1 1 0 01-1.414-1.414l.707-.707a1 1 0 011.414 0zM2 10a1 1 0 011-1h1a1 1 0 110 2H3a1 1 0 01-1-1zm2.293-4.707a1 1 0 010-1.414l.707-.707a1 1 0 111.414 1.414l-.707.707a1 1 0 01-1.414 0zM14 10a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                        <svg id="theme-toggle-dark-icon-mob" class="hidden w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M17.293 13.293A8 8 0 016.707 2.707a8.001 8.001 0 1010.586 10.586z"></path></svg>
                    </button>

                    <!-- Mobile Customer Service -->
                    <button id="customer-service-btn-mobile" class="p-2 rounded text-brand-red hover:bg-slate-800/30 relative">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path></svg>
                        <span class="absolute top-1.5 right-1.5 w-2 h-2 bg-brand-red rounded-full animate-pulse"></span>
                    </button>
                    
                    <button id="mobile-menu-btn" class="text-black dark:text-slate-300 hover:text-brand-red focus:outline-none">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Drawer Menu -->
        <div id="mobile-menu" class="hidden md:hidden glass-navbar dark:glass-navbar glass-navbar-light border-b border-slate-800/80 px-4 pt-2 pb-6 space-y-2 animate-fade-in-up">
            <a href="{{ route('home') }}" data-i18n="nav.home" class="block px-3 py-2 rounded text-base font-semibold text-black dark:text-white hover:bg-brand-red/10 hover:text-brand-red transition">Beranda</a>
            <a href="{{ route('about') }}" data-i18n="nav.about" class="block px-3 py-2 rounded text-base font-semibold text-black dark:text-white hover:bg-brand-red/10 hover:text-brand-red transition">Tentang Kami</a>
            <a href="{{ route('products.index') }}" data-i18n="nav.products" class="block px-3 py-2 rounded text-base font-semibold text-black dark:text-white hover:bg-brand-red/10 hover:text-brand-red transition">Produk & Solusi</a>
            <a href="{{ route('contact') }}" data-i18n="nav.contact" class="block px-3 py-2 rounded text-base font-semibold text-black dark:text-white hover:bg-brand-red/10 hover:text-brand-red transition">Kontak</a>
            <hr class="border-slate-800 my-2">
            {{-- Mobile Language Switcher --}}
            <div class="px-3 py-2">
                <p class="text-xs text-slate-500 dark:text-slate-500 uppercase tracking-wider font-semibold mb-2">Bahasa / Language</p>
                <div class="flex gap-2">
                    <button class="lang-option flex-1 py-2 px-3 rounded-lg text-sm font-bold border border-slate-300 dark:border-slate-700 hover:bg-brand-red hover:border-brand-red hover:text-white text-black dark:text-white transition" data-lang="id">
                        🇮🇩 Indonesia
                    </button>
                    <button class="lang-option flex-1 py-2 px-3 rounded-lg text-sm font-bold border border-slate-300 dark:border-slate-700 hover:bg-brand-red hover:border-brand-red hover:text-white text-black dark:text-white transition" data-lang="en">
                        🇺🇸 English
                    </button>
                </div>
            </div>
            <hr class="border-slate-800 my-2">
            @auth
                <div class="px-3 py-2 text-xs text-black dark:text-brand-light-grey">Akses: {{ Auth::user()->role === 'admin' ? 'Admin' : 'Pengguna' }}</div>
                @if(Auth::user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" data-i18n="nav.adminPanel" class="block px-3 py-2 rounded text-base font-semibold text-black dark:text-white hover:bg-brand-red/10 hover:text-brand-red transition">Panel Admin</a>
                @else
                    <a href="{{ route('user.dashboard') }}" data-i18n="nav.userDashboard" class="block px-3 py-2 rounded text-base font-semibold text-black dark:text-white hover:bg-brand-red/10 hover:text-brand-red transition">Dashboard Saya</a>
                @endif
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" data-i18n="nav.logout" class="w-full text-left block px-3 py-2 rounded text-base font-semibold text-black dark:text-white hover:bg-brand-red/10 hover:text-brand-red transition">Keluar (Logout)</button>
                </form>
            @endauth
        </div>      </div>
    </nav>

    <!-- Main Content wrapper -->
    <main class="flex-grow pt-20">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="glass-navbar dark:glass-navbar glass-navbar-light border-t border-slate-800/50 mt-auto py-12 relative overflow-hidden">
        <div class="absolute bottom-0 left-0 right-0 h-1 bg-gradient-to-r from-brand-red via-brand-dark-grey to-brand-red"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Company Info & Map -->
                <div class="col-span-1 lg:col-span-2">
                    <div class="flex items-center gap-2 mb-4">
                        <div id="footer-ark-logo-wrap" class="relative select-none cursor-default" style="-webkit-tap-highlight-color: transparent;">
                            <img id="footer-ark-logo" src="{{ asset('images/logoark.png') }}" alt="PT Andalan Reka Karya Logo" class="h-8 w-auto object-contain transition-transform duration-100" draggable="false">
                        </div>
                        <span class="font-bold text-lg tracking-wider text-black dark:text-white">PT ANDALAN REKA KARYA</span>
                    </div>
                    <p data-i18n="footer.desc" class="text-xs text-black dark:text-brand-light-grey max-w-sm leading-relaxed mb-4">
                        Menghadirkan solusi rekayasa lalu lintas dan Intelligent Transportation System (ITS) yang inovatif, andal, dan berkualitas untuk mendukung infrastruktur transportasi Indonesia.
                    </p>

                    <!-- Company Map -->
                    <div class="mt-4 rounded-xl overflow-hidden border border-slate-800/50 h-48">
                        <div id="footer-map" class="w-full h-full bg-slate-200 dark:bg-black"></div>
                    </div>
                </div>

                <!-- Contact & Navigation -->
                <div class="space-y-6">
                    <!-- Contact Info -->
                    <div>
                        <h3 data-i18n="footer.contactTitle" class="text-brand-red font-semibold text-sm tracking-wider uppercase mb-4">Kontak Kami</h3>
                        <ul class="space-y-3 text-xs text-black dark:text-brand-light-grey">
                            <li class="flex items-start gap-2">
                                <svg class="w-4 h-4 text-brand-red shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                <span>
                                    <strong data-i18n="footer.addressLabel" class="text-black dark:text-slate-300">Alamat:</strong><br>
                                    <span data-i18n="footer.addressLine1">Jl. Duren No.94b, Griyan, Baturan</span><br>
                                    <span data-i18n="footer.addressLine2">Kec. Colomadu, Kabupaten Karanganyar</span><br>
                                    <span data-i18n="footer.addressLine3">Jawa Tengah 57171, Indonesia</span>
                                </span>
                            </li>
                            <li class="flex items-center gap-2">
                                <svg class="w-4 h-4 text-brand-red shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                                <a href="mailto:{{ \App\Models\CompanySetting::getVal('email', 'andalanrekakarya@gmail.com') }}" class="hover:text-brand-red transition">
                                    {{ \App\Models\CompanySetting::getVal('email', 'andalanrekakarya@gmail.com') }}
                                </a>
                            </li>
                            <li class="flex items-center gap-2">
                                <svg class="w-4 h-4 text-brand-red shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.94.725l.548 2.2a1 1 0 01-.321.988l-1.305.98a10.582 10.582 0 004.872 4.872l.98-1.305a1 1 0 01.988-.321l2.2.548a1 1 0 01.725.94V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                                <a href="tel:{{ \App\Models\CompanySetting::getVal('phone', '+62 271 123 4567') }}" class="hover:text-brand-red transition">
                                    {{ \App\Models\CompanySetting::getVal('phone', '+62 271 123 4567') }}
                                </a>
                            </li>
                        </ul>
                    </div>

                    <!-- Navigation -->
                    <div>
                        <h3 data-i18n="footer.navTitle" class="text-brand-red font-semibold text-sm tracking-wider uppercase mb-4">Navigasi</h3>
                        <ul class="space-y-2 text-xs text-black dark:text-brand-light-grey">
                            <li><a href="{{ route('home') }}" data-i18n="nav.home" class="text-black dark:text-white hover:text-brand-red transition">Beranda</a></li>
                            <li><a href="{{ route('about') }}" data-i18n="nav.about" class="text-black dark:text-white hover:text-brand-red transition">Tentang Kami</a></li>
                            <li><a href="{{ route('products.index') }}" data-i18n="nav.products" class="text-black dark:text-white hover:text-brand-red transition">Produk & Solusi</a></li>
                            <li><a href="{{ route('contact') }}" data-i18n="nav.contact" class="text-black dark:text-white hover:text-brand-red transition">Kontak</a></li>
                        </ul>
                    </div>

                    <!-- Subsidiary Badge -->
                    <div data-i18n="footer.subsidiary" class="text-xs px-3 py-2 rounded-lg bg-brand-red/10 border border-brand-red/20 text-brand-red inline-block">
                        Anak Perusahaan Resmi dari <span class="font-semibold text-black dark:text-slate-300">PT Marktel</span>
                    </div>
                </div>
            </div>

            <div class="border-t border-slate-800/80 mt-8 pt-6 flex flex-col md:flex-row justify-between items-center gap-4 text-xs text-black dark:text-brand-light-grey">
                <div>
                    &copy; {{ date('Y') }} <span data-i18n="footer.copyright">PT Andalan Reka Karya. Hak Cipta Dilindungi Undang-Undang.</span>
                </div>
                <div class="flex items-center gap-4">
                    <button type="button" onclick="openPrivacyModal()" data-i18n="footer.privacyBtn" class="text-black dark:text-brand-light-grey hover:text-brand-red transition font-medium">Kebijakan Privasi</button>
                    <button type="button" onclick="openTermsModal()" data-i18n="footer.termsBtn" class="text-black dark:text-brand-light-grey hover:text-brand-red transition font-medium">Syarat & Ketentuan</button>
                </div>
            </div>
        </div>
    </footer>

    <!-- Customer Service Chat Widget -->
    <div id="chat-widget" class="fixed bottom-6 right-6 z-50 hidden">
        <div class="glass-card-light dark:glass-card rounded-2xl border border-slate-200 dark:border-slate-800/50 shadow-2xl w-96 max-w-[calc(100vw-2rem)] overflow-hidden">
            <!-- Chat Header -->
            <div class="bg-brand-red p-4 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-white/20 flex items-center justify-center">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path></svg>
                    </div>
                    <div>
                        <h3 class="font-bold text-white text-sm">Customer Service</h3>
                        <p class="text-white/70 text-xs">Online • AI Powered</p>
                    </div>
                </div>
                <button id="close-chat" class="text-white/70 hover:text-white transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>

            <!-- Chat Messages -->
            <div id="chat-messages" class="h-80 overflow-y-auto p-4 space-y-4 bg-slate-50 dark:bg-black/90">
                <!-- Welcome Message -->
                <div class="flex items-start gap-3">
                    <div class="w-8 h-8 rounded-full bg-brand-red flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path></svg>
                    </div>
                    <div class="bg-slate-200/80 dark:bg-black/70 rounded-lg p-3 max-w-[80%] shadow-sm">
                        <p class="text-sm text-slate-800 dark:text-slate-200">Halo! Selamat datang di PT Andalan Reka Karya. Ada yang bisa saya bantu?</p>
                    </div>
                </div>
            </div>

            <!-- Chat Input -->
            <div class="p-4 border-t border-slate-200 dark:border-slate-800/50 bg-slate-50 dark:bg-black/95">
                <form id="chat-form" class="flex gap-2">
                    <input type="text" id="chat-input" placeholder="Ketik pesan Anda..." class="flex-1 px-4 py-2 rounded-lg border border-slate-200 dark:border-slate-800/50 bg-white dark:bg-black/80 text-slate-800 dark:text-white text-sm focus:outline-none focus:border-brand-red transition">
                    <button type="submit" class="px-4 py-2 rounded-lg bg-brand-red hover:bg-brand-red-dark text-white text-sm font-semibold transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path></svg>
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Toast Notification Widget (Readable in both Light and Dark mode) -->
    @if(session('success') || session('error'))
        <div id="toast" class="fixed bottom-5 right-5 z-[999999] bg-white dark:bg-black/95 border border-slate-200 dark:border-slate-800 rounded-xl border-l-4 {{ session('success') ? 'border-l-green-500' : 'border-l-brand-red' }} shadow-2xl max-w-sm p-4 animate-fade-in-up duration-300">
            <div class="flex items-start gap-3">
                <div class="shrink-0 mt-0.5">
                    @if(session('success'))
                        <svg class="w-5 h-5 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    @else
                        <svg class="w-5 h-5 text-brand-red" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                    @endif
                </div>
                <div class="flex-grow">
                    <h4 class="text-sm font-bold text-slate-900 dark:text-white">{{ session('success') ? 'Berhasil' : 'Galat/Error' }}</h4>
                    <p class="text-xs text-slate-700 dark:text-slate-300 mt-1 leading-relaxed">{{ session('success') ?? session('error') }}</p>
                </div>
                <button onclick="document.getElementById('toast').remove()" class="shrink-0 text-slate-400 hover:text-slate-700 dark:hover:text-white">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
        </div>
        <script>
            setTimeout(() => {
                const toast = document.getElementById('toast');
                if (toast) toast.remove();
            }, 6000);
        </script>
    @endif

    <!-- Privacy Policy Modal -->
    <div id="privacy-modal" class="fixed inset-0 hidden bg-black/80 flex items-center justify-center p-4 backdrop-blur-sm" style="z-index: 9999999 !important;">
        <div class="bg-white dark:bg-brand-black rounded-2xl max-w-2xl w-full p-6 sm:p-8 relative max-h-[85vh] overflow-y-auto shadow-2xl border border-slate-200 dark:border-slate-800" style="z-index: 10000000 !important;">
            <div class="flex justify-between items-center pb-4 border-b border-slate-200 dark:border-slate-800 mb-4">
                <h3 data-i18n="footer.privacyTitle" class="text-lg font-bold text-slate-900 dark:text-white uppercase">Kebijakan Privasi</h3>
                <button onclick="closePrivacyModal()" class="text-slate-400 hover:text-slate-600 dark:hover:text-white">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
            <div class="space-y-4 text-xs text-slate-800 dark:text-slate-200 leading-relaxed">
                <p data-i18n="footer.privacyP1"><strong>PT Andalan Reka Karya</strong> berkomitmen melindungi privasi data pribadi Anda saat menggunakan website kami.</p>
                <h4 data-i18n="footer.privacyH1" class="font-bold text-slate-900 dark:text-white text-sm">1. Pengumpulan Data</h4>
                <p data-i18n="footer.privacyP2">Kami mengumpulkan informasi yang Anda berikan secara sukarela seperti nama, email, perusahaan, dan pesan melalui formulir Kontak atau fitur Customer Service.</p>
                <h4 data-i18n="footer.privacyH2" class="font-bold text-slate-900 dark:text-white text-sm">2. Penggunaan Data</h4>
                <p data-i18n="footer.privacyP3">Informasi yang terkumpul digunakan khusus untuk memberikan respon teknis, layanan konsultasi proyek ITS, serta tindak lanjut komunikasi kerja sama bisnis.</p>
                <h4 data-i18n="footer.privacyH3" class="font-bold text-slate-900 dark:text-white text-sm">3. Keamanan Data</h4>
                <p data-i18n="footer.privacyP4">Sistem kami dilengkapi dengan enkripsi SSL 256-bit dan perlindungan server untuk mencegah akses pihak ketiga yang tidak berwenang.</p>
                <h4 data-i18n="footer.privacyH4" class="font-bold text-slate-900 dark:text-white text-sm">4. Kontak Privasi</h4>
                <p data-i18n="footer.privacyP5">Pertanyaan terkait perlindungan data pribadi dapat dikirimkan melalui email resmi kami di <a href="mailto:andalanrekakarya@gmail.com" class="text-brand-red font-semibold">andalanrekakarya@gmail.com</a>.</p>
            </div>
            <div class="pt-6 border-t border-slate-200 dark:border-slate-800 mt-6 flex justify-end">
                <button onclick="closePrivacyModal()" data-i18n="footer.closeBtn" class="px-6 py-2 rounded-lg bg-brand-red text-white text-xs font-bold uppercase">Tutup</button>
            </div>
        </div>
    </div>

    <!-- Terms of Service Modal -->
    <div id="terms-modal" class="fixed inset-0 hidden bg-black/80 flex items-center justify-center p-4 backdrop-blur-sm" style="z-index: 9999999 !important;">
        <div class="bg-white dark:bg-brand-black rounded-2xl max-w-2xl w-full p-6 sm:p-8 relative max-h-[85vh] overflow-y-auto shadow-2xl border border-slate-200 dark:border-slate-800" style="z-index: 10000000 !important;">
            <div class="flex justify-between items-center pb-4 border-b border-slate-200 dark:border-slate-800 mb-4">
                <h3 data-i18n="footer.termsTitle" class="text-lg font-bold text-slate-900 dark:text-white uppercase">Syarat & Ketentuan</h3>
                <button onclick="closeTermsModal()" class="text-slate-400 hover:text-slate-600 dark:hover:text-white">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
            <div class="space-y-4 text-xs text-slate-700 dark:text-slate-300 leading-relaxed">
                <p data-i18n="footer.termsP1">Dengan mengakses website <strong>PT Andalan Reka Karya</strong>, Anda menyetujui Syarat & Ketentuan berikut:</p>
                <h4 data-i18n="footer.termsH1" class="font-bold text-slate-900 dark:text-white text-sm">1. Hak Kekayaan Intelektual</h4>
                <p data-i18n="footer.termsP2">Seluruh konten, merek dagang, gambar produk ITS, serta materi teknis pada website ini adalah milik sah PT Andalan Reka Karya dan dilindungi undang-undang hak cipta.</p>
                <h4 data-i18n="footer.termsH2" class="font-bold text-slate-900 dark:text-white text-sm">3. Penggunaan Informasi Produk</h4>
                <p data-i18n="footer.termsP3">Spesifikasi sistem (APILL, ATCS, VMS, IoT) yang ditampilkan pada website adalah untuk tujuan informasi umum dan konsultasi awal proyek.</p>
                <h4 data-i18n="footer.termsH3" class="font-bold text-slate-900 dark:text-white text-sm">3. Batasan Tanggung Jawab</h4>
                <p data-i18n="footer.termsP4">PT Andalan Reka Karya berhak melakukan pembaruan materi dan informasi solusi kapan saja tanpa pemberitahuan sebelumnya demi peningkatan mutu pelayanan.</p>
            </div>
            <div class="pt-6 border-t border-slate-200 dark:border-slate-800 mt-6 flex justify-end">
                <button onclick="closeTermsModal()" data-i18n="footer.closeBtn" class="px-6 py-2 rounded-lg bg-brand-red text-white text-xs font-bold uppercase">Tutup</button>
            </div>
        </div>
    </div>

    <script>
        function openPrivacyModal() {
            document.getElementById('privacy-modal').classList.remove('hidden');
        }
        function closePrivacyModal() {
            document.getElementById('privacy-modal').classList.add('hidden');
        }
        function openTermsModal() {
            document.getElementById('terms-modal').classList.remove('hidden');
        }
        function closeTermsModal() {
            document.getElementById('terms-modal').classList.add('hidden');
        }
    </script>

    <!-- Main Navigation Scripts & Dark Mode Switcher -->
    <script>
        // Navbar hide-on-scroll effect
        let lastScrollY = window.scrollY;
        const navbar = document.getElementById('navbar');

        window.addEventListener('scroll', () => {
            const currentScrollY = window.scrollY;
            
            if (currentScrollY > 20) {
                navbar.classList.remove('h-20');
                navbar.classList.add('h-16', 'shadow-lg');
            } else {
                navbar.classList.remove('h-16', 'shadow-lg');
                navbar.classList.add('h-20');
            }

            // Slide out when scrolling down, slide in when scrolling up
            if (currentScrollY > lastScrollY && currentScrollY > 100) {
                navbar.style.transform = 'translateY(-100%)';
            } else {
                navbar.style.transform = 'translateY(0)';
            }
            
            lastScrollY = currentScrollY;
        });

        // Mobile Menu toggle
        const mobileMenuBtn = document.getElementById('mobile-menu-btn');
        const mobileMenu = document.getElementById('mobile-menu');
        mobileMenuBtn.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
        });

        // Desktop Language Dropdown Toggle (Click-based)
        const langSelectorBtn = document.getElementById('lang-selector-btn');
        const langSelectorMenu = document.getElementById('lang-selector-menu');
        if (langSelectorBtn && langSelectorMenu) {
            langSelectorBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                langSelectorMenu.classList.toggle('opacity-0');
                langSelectorMenu.classList.toggle('invisible');
            });

            document.addEventListener('click', (e) => {
                if (!langSelectorBtn.contains(e.target) && !langSelectorMenu.contains(e.target)) {
                    langSelectorMenu.classList.add('opacity-0', 'invisible');
                }
            });
        }

        // Theme Switcher Logic
        const themeToggleBtn = document.getElementById('theme-toggle');
        const themeToggleBtnMob = document.getElementById('theme-toggle-mobile');
        
        const lightIcon = document.getElementById('theme-toggle-light-icon');
        const darkIcon = document.getElementById('theme-toggle-dark-icon');
        const lightIconMob = document.getElementById('theme-toggle-light-icon-mob');
        const darkIconMob = document.getElementById('theme-toggle-dark-icon-mob');

        // Set initial icon states
        function updateThemeIcons() {
            const isDark = document.documentElement.classList.contains('dark');
            if (isDark) {
                lightIcon.classList.remove('hidden');
                darkIcon.classList.add('hidden');
                lightIconMob.classList.remove('hidden');
                darkIconMob.classList.add('hidden');
            } else {
                lightIcon.classList.add('hidden');
                darkIcon.classList.remove('hidden');
                lightIconMob.classList.add('hidden');
                darkIconMob.classList.remove('hidden');
            }
        }
        
        updateThemeIcons();

        function toggleTheme() {
            if (document.documentElement.classList.contains('dark')) {
                document.documentElement.classList.remove('dark');
                localStorage.setItem('color-theme', 'light');
            } else {
                document.documentElement.classList.add('dark');
                localStorage.setItem('color-theme', 'dark');
            }
            updateThemeIcons();
            // Update map theme if function exists
            if (typeof updateMapTheme === 'function') {
                updateMapTheme();
            }
        }

        themeToggleBtn.addEventListener('click', toggleTheme);
        if (themeToggleBtnMob) themeToggleBtnMob.addEventListener('click', toggleTheme);
    </script>

    <!-- Easter Egg: Tap ARK Logo in footer 8x fast on mobile → Admin Login -->
    <script>
        (function () {
            var logoWrap = document.getElementById('footer-ark-logo-wrap');
            var logo = document.getElementById('footer-ark-logo');
            if (!logoWrap || !logo) return;

            var TAP_TARGET = 8;
            var TAP_WINDOW = 3000; // ms
            var tapCount = 0;
            var tapTimer = null;

            function resetTaps() {
                tapCount = 0;
                clearTimeout(tapTimer);
            }

            function spawnRipple(x, y) {
                var ripple = document.createElement('span');
                ripple.style.cssText = [
                    'position:fixed',
                    'left:' + x + 'px',
                    'top:' + y + 'px',
                    'width:36px',
                    'height:36px',
                    'margin-left:-18px',
                    'margin-top:-18px',
                    'border-radius:50%',
                    'background:rgba(220,38,38,0.45)',
                    'transform:scale(0)',
                    'animation:ark-ripple 0.45s ease-out forwards',
                    'pointer-events:none',
                    'z-index:999999'
                ].join(';');
                document.body.appendChild(ripple);
                setTimeout(function () { ripple.remove(); }, 500);
            }

            function onTap(e) {
                // Only fire on touch events OR on non-desktop (mobile check)
                var isTouch = e.type === 'touchstart';
                var isMobile = window.matchMedia('(max-width: 1023px)').matches;
                if (!isTouch && !isMobile) return;

                e.preventDefault();
                tapCount++;

                // Get coordinates for ripple
                var cx, cy;
                if (isTouch && e.touches && e.touches[0]) {
                    cx = e.touches[0].clientX;
                    cy = e.touches[0].clientY;
                } else {
                    var rect = logo.getBoundingClientRect();
                    cx = rect.left + rect.width / 2;
                    cy = rect.top + rect.height / 2;
                }
                spawnRipple(cx, cy);

                // Shake logo slightly
                logo.style.transform = 'scale(0.88) rotate(-4deg)';
                setTimeout(function () { logo.style.transform = ''; }, 120);

                // Reset window timer
                clearTimeout(tapTimer);
                tapTimer = setTimeout(resetTaps, TAP_WINDOW);

                if (tapCount >= TAP_TARGET) {
                    // Redirect to admin login
                    clearTimeout(tapTimer);
                    setTimeout(function () {
                        window.location.href = '{{ route('admin.login') }}';
                    }, 300);
                }
            }

            logoWrap.addEventListener('touchstart', onTap, { passive: false });
            // Fallback for mobile browser emulation (DevTools / desktop test)
            logoWrap.addEventListener('click', function (e) {
                if (window.matchMedia('(max-width: 1023px)').matches) onTap(e);
            });

            // Inject ripple keyframe once
            if (!document.getElementById('ark-ripple-style')) {
                var style = document.createElement('style');
                style.id = 'ark-ripple-style';
                style.textContent = '@keyframes ark-ripple { to { transform: scale(2.5); opacity: 0; } }';
                document.head.appendChild(style);
            }
        })();
    </script>
</body>
</html>
