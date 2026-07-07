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
</head>
<body class="bg-white text-slate-900 dark:bg-brand-black dark:text-white transition-colors duration-300 min-h-screen flex flex-col font-sans overflow-x-hidden">

    <!-- Top Glow Overlay for dark mode -->
    <div class="absolute top-0 left-1/4 w-[500px] h-[500px] bg-brand-red/5 rounded-full blur-[150px] pointer-events-none dark:block hidden"></div>
    <div class="absolute top-1/4 right-1/4 w-[400px] h-[400px] bg-brand-red/5 rounded-full blur-[130px] pointer-events-none dark:block hidden"></div>

    <!-- Navigation Header -->
    <nav id="navbar" class="fixed top-0 left-0 w-full z-50 transition-all duration-300 glass-navbar dark:glass-navbar glass-navbar-light">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-20">
                <!-- Logo PT ARK -->
                <div class="flex-shrink-0 flex items-center">
                    <a href="{{ route('home') }}" class="flex items-center gap-2">
                        <!-- Custom SVG Modern Logo mimicking the red R/ARK theme -->
                        <svg class="h-10 w-10 text-brand-red" viewBox="0 0 100 100" fill="currentColor">
                            <polygon points="10,90 40,10 60,10 30,90" />
                            <polygon points="45,90 65,30 80,30 60,90" fill="#ffffff" class="dark:fill-white fill-brand-dark-grey" />
                            <polygon points="50,90 70,50 90,50 70,90" fill="#e01a22" />
                        </svg>
                        <span class="font-extrabold text-xl tracking-wider text-white dark:text-white text-brand-black flex flex-col leading-none">
                            <span>ANDALAN</span>
                            <span class="text-brand-red text-xs tracking-widest font-semibold mt-0.5">REKA KARYA</span>
                        </span>
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden md:flex items-center space-x-8">
                    <a href="{{ route('home') }}" data-i18n="nav.home" class="text-sm font-semibold tracking-wide hover:text-brand-red transition {{ request()->routeIs('home') ? 'text-brand-red border-b-2 border-brand-red pb-1' : 'text-slate-300 dark:text-slate-300 text-slate-700' }}">Beranda</a>
                    <a href="{{ route('about') }}" data-i18n="nav.about" class="text-sm font-semibold tracking-wide hover:text-brand-red transition {{ request()->routeIs('about') ? 'text-brand-red border-b-2 border-brand-red pb-1' : 'text-slate-300 dark:text-slate-300 text-slate-700' }}">Tentang Kami</a>
                    <a href="{{ route('products.index') }}" data-i18n="nav.products" class="text-sm font-semibold tracking-wide hover:text-brand-red transition {{ request()->routeIs('products.*') ? 'text-brand-red border-b-2 border-brand-red pb-1' : 'text-slate-300 dark:text-slate-300 text-slate-700' }}">Produk & Solusi</a>
                    <a href="{{ route('contact') }}" data-i18n="nav.contact" class="text-sm font-semibold tracking-wide hover:text-brand-red transition {{ request()->routeIs('contact') ? 'text-brand-red border-b-2 border-brand-red pb-1' : 'text-slate-300 dark:text-slate-300 text-slate-700' }}">Kontak</a>
                </div>

                <!-- Right Nav Controls (Language, Theme Toggle, Auth) -->
                <div class="hidden md:flex items-center space-x-6">
                    <!-- Language Selector -->
                    <div class="relative group lang-selector">
                        <button class="flex items-center gap-1 text-sm font-medium hover:text-brand-red text-slate-300 dark:text-slate-300 text-slate-700 transition">
                            <span>ID (INA)</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </button>
                        <div class="absolute right-0 mt-2 w-32 rounded-md shadow-lg glass-card dark:glass-card glass-card-light opacity-0 invisible group-hover:opacity-100 group-hover:visible transition duration-200 z-50 p-1">
                            <a href="#" class="lang-option block px-4 py-2 text-xs rounded hover:bg-brand-red hover:text-white text-slate-300 dark:text-slate-300 text-slate-700" data-lang="id">Indonesia (ID)</a>
                            <a href="#" class="lang-option block px-4 py-2 text-xs rounded hover:bg-brand-red hover:text-white text-slate-300 dark:text-slate-300 text-slate-700" data-lang="en">English (EN)</a>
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
                    
                    <button id="mobile-menu-btn" class="text-slate-300 hover:text-brand-red focus:outline-none">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Drawer Menu -->
        <div id="mobile-menu" class="hidden md:hidden glass-navbar dark:glass-navbar glass-navbar-light border-b border-slate-800/80 px-4 pt-2 pb-6 space-y-2 animate-fade-in-up">
            <a href="{{ route('home') }}" class="block px-3 py-2 rounded text-base font-semibold hover:bg-brand-red/10 hover:text-brand-red transition">Beranda</a>
            <a href="{{ route('about') }}" class="block px-3 py-2 rounded text-base font-semibold hover:bg-brand-red/10 hover:text-brand-red transition">Tentang Kami</a>
            <a href="{{ route('products.index') }}" class="block px-3 py-2 rounded text-base font-semibold hover:bg-brand-red/10 hover:text-brand-red transition">Produk & Solusi</a>
            <a href="{{ route('contact') }}" class="block px-3 py-2 rounded text-base font-semibold hover:bg-brand-red/10 hover:text-brand-red transition">Kontak</a>
            <hr class="border-slate-800 my-2">
            @auth
                <div class="px-3 py-2 text-xs text-brand-light-grey">Akses: {{ Auth::user()->role === 'admin' ? 'Admin' : 'Pengguna' }}</div>
                @if(Auth::user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="block px-3 py-2 rounded text-base font-semibold hover:bg-brand-red/10 hover:text-brand-red transition">Panel Admin</a>
                @else
                    <a href="{{ route('user.dashboard') }}" class="block px-3 py-2 rounded text-base font-semibold hover:bg-brand-red/10 hover:text-brand-red transition">Dashboard Saya</a>
                @endif
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full text-left block px-3 py-2 rounded text-base font-semibold hover:bg-brand-red/10 hover:text-brand-red transition">Keluar (Logout)</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="block text-center py-2 rounded border border-slate-700 hover:border-brand-red text-base font-semibold">Masuk</a>
                <a href="{{ route('register') }}" class="block text-center py-2 rounded bg-brand-red hover:bg-brand-red-dark text-white text-base font-semibold glow-red">Daftar</a>
            @endauth
        </div>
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
                        <svg class="h-8 w-8 text-brand-red" viewBox="0 0 100 100" fill="currentColor">
                            <polygon points="10,90 40,10 60,10 30,90" />
                            <polygon points="45,90 65,30 80,30 60,90" fill="#ffffff" class="dark:fill-white fill-brand-dark-grey" />
                            <polygon points="50,90 70,50 90,50 70,90" fill="#e01a22" />
                        </svg>
                        <span class="font-bold text-lg tracking-wider text-slate-900 dark:text-white">PT ANDALAN REKA KARYA</span>
                    </div>
                    <p class="text-xs text-brand-light-grey max-w-sm leading-relaxed mb-4">
                        Menghadirkan solusi rekayasa lalu lintas dan Intelligent Transportation System (ITS) yang inovatif, andal, dan berkualitas untuk mendukung infrastruktur transportasi Indonesia.
                    </p>

                    <!-- Company Map -->
                    <div class="mt-4 rounded-xl overflow-hidden border border-slate-800/50 h-48">
                        <div id="footer-map" class="w-full h-full bg-slate-200 dark:bg-slate-800"></div>
                    </div>
                </div>

                <!-- Contact & Navigation -->
                <div class="space-y-6">
                    <!-- Contact Info -->
                    <div>
                        <h3 class="text-brand-red font-semibold text-sm tracking-wider uppercase mb-4">Kontak Kami</h3>
                        <ul class="space-y-3 text-xs text-brand-light-grey">
                            <li class="flex items-start gap-2">
                                <svg class="w-4 h-4 text-brand-red shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                <span>
                                    <strong class="text-slate-300 dark:text-slate-300 text-slate-700">Alamat:</strong><br>
                                    Jl. Duren No.94b, Griyan, Baturan<br>
                                    Kec. Colomadu, Kabupaten Karanganyar<br>
                                    Jawa Tengah 57171
                                </span>
                            </li>
                            <li class="flex items-center gap-2">
                                <svg class="w-4 h-4 text-brand-red shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                                <span>info@ark.co.id</span>
                            </li>
                            <li class="flex items-center gap-2">
                                <svg class="w-4 h-4 text-brand-red shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.94.725l.548 2.2a1 1 0 01-.321.988l-1.305.98a10.582 10.582 0 004.872 4.872l.98-1.305a1 1 0 01.988-.321l2.2.548a1 1 0 01.725.94V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                                <span>+62 271 123 4567</span>
                            </li>
                        </ul>
                    </div>

                    <!-- Navigation -->
                    <div>
                        <h3 class="text-brand-red font-semibold text-sm tracking-wider uppercase mb-4">Navigasi</h3>
                        <ul class="space-y-2 text-xs text-brand-light-grey">
                            <li><a href="{{ route('home') }}" class="hover:text-brand-red transition">Beranda</a></li>
                            <li><a href="{{ route('about') }}" class="hover:text-brand-red transition">Tentang Kami</a></li>
                            <li><a href="{{ route('products.index') }}" class="hover:text-brand-red transition">Produk & Solusi</a></li>
                            <li><a href="{{ route('contact') }}" class="hover:text-brand-red transition">Kontak</a></li>
                        </ul>
                    </div>

                    <!-- Subsidiary Badge -->
                    <div class="text-xs px-3 py-2 rounded-lg bg-brand-red/10 border border-brand-red/20 text-brand-red inline-block">
                        Anak Perusahaan Resmi dari <span class="font-semibold text-slate-300 dark:text-slate-300 text-slate-700">PT Marktel</span>
                    </div>
                </div>
            </div>

            <div class="border-t border-slate-800/80 mt-8 pt-6 flex flex-col md:flex-row justify-between items-center gap-4 text-xs text-brand-light-grey">
                <div>
                    &copy; {{ date('Y') }} PT Andalan Reka Karya. Hak Cipta Dilindungi Undang-Undang.
                </div>
                <div class="flex items-center gap-4">
                    <a href="#" class="hover:text-white transition">Kebijakan Privasi</a>
                    <a href="#" class="hover:text-white transition">Syarat & Ketentuan</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Customer Service Chat Widget -->
    <div id="chat-widget" class="fixed bottom-6 right-6 z-50 hidden">
        <div class="glass-card dark:glass-card glass-card-light rounded-2xl border border-slate-800/50 shadow-2xl w-96 max-w-[calc(100vw-2rem)] overflow-hidden">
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
            <div id="chat-messages" class="h-80 overflow-y-auto p-4 space-y-4 bg-slate-50 dark:bg-slate-900">
                <!-- Welcome Message -->
                <div class="flex items-start gap-3">
                    <div class="w-8 h-8 rounded-full bg-brand-red flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path></svg>
                    </div>
                    <div class="bg-white dark:bg-slate-800 rounded-lg p-3 max-w-[80%] shadow-sm">
                        <p class="text-sm text-slate-700 dark:text-slate-300">Halo! Selamat datang di PT Andalan Reka Karya. Ada yang bisa saya bantu?</p>
                    </div>
                </div>
            </div>

            <!-- Chat Input -->
            <div class="p-4 border-t border-slate-800/50 bg-white dark:bg-slate-900">
                <form id="chat-form" class="flex gap-2">
                    <input type="text" id="chat-input" placeholder="Ketik pesan Anda..." class="flex-1 px-4 py-2 rounded-lg border border-slate-800/50 bg-slate-50 dark:bg-slate-800 text-slate-900 dark:text-white text-sm focus:outline-none focus:border-brand-red transition">
                    <button type="submit" class="px-4 py-2 rounded-lg bg-brand-red hover:bg-brand-red-dark text-white text-sm font-semibold transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path></svg>
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Toast Notification Widget -->
    @if(session('success') || session('error'))
        <div id="toast" class="fixed bottom-5 right-5 z-50 glass-card dark:glass-card glass-card-light rounded-lg border-l-4 {{ session('success') ? 'border-green-500' : 'border-brand-red' }} shadow-xl max-w-sm p-4 animate-fade-in-up duration-300">
            <div class="flex items-start gap-3">
                <div class="shrink-0 mt-0.5">
                    @if(session('success'))
                        <svg class="w-5 h-5 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    @else
                        <svg class="w-5 h-5 text-brand-red" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                    @endif
                </div>
                <div class="flex-grow">
                    <h4 class="text-sm font-semibold dark:text-white text-slate-800">{{ session('success') ? 'Berhasil' : 'Galat/Error' }}</h4>
                    <p class="text-xs text-brand-light-grey mt-1">{{ session('success') ?? session('error') }}</p>
                </div>
                <button onclick="document.getElementById('toast').remove()" class="shrink-0 text-brand-light-grey hover:text-white">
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

    <!-- Main Navigation Scripts & Dark Mode Switcher -->
    <script>
        // Navbar scroll effect
        window.addEventListener('scroll', () => {
            const navbar = document.getElementById('navbar');
            if (window.scrollY > 20) {
                navbar.classList.remove('h-20');
                navbar.classList.add('h-16', 'shadow-lg');
            } else {
                navbar.classList.remove('h-16', 'shadow-lg');
                navbar.classList.add('h-20');
            }
        });

        // Mobile Menu toggle
        const mobileMenuBtn = document.getElementById('mobile-menu-btn');
        const mobileMenu = document.getElementById('mobile-menu');
        mobileMenuBtn.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
        });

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
</body>
</html>
