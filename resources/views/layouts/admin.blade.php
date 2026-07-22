<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Dashboard') - PT Andalan Reka Karya</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=outfit:300,400,500,600,700,800" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-900 text-slate-100 min-h-screen">
    <!-- Admin Header -->
    <header class="bg-slate-800/50 border-b border-slate-700/50 sticky top-0 z-50 backdrop-blur-xl">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <div class="flex items-center gap-3">
                    <img src="{{ asset('images/logoark.png') }}" alt="PT Andalan Reka Karya Logo" class="h-8 w-auto object-contain">
                    <div>
                        <h1 class="text-lg font-bold text-black dark:text-slate-100">Admin Dashboard</h1>
                        <p class="text-xs text-black dark:text-slate-400">PT Andalan Reka Karya</p>
                    </div>
                </div>
                <div class="flex items-center gap-4">
                    <div class="flex items-center gap-2">
                        <div class="w-8 h-8 rounded-full bg-brand-red/20 flex items-center justify-center">
                            <svg class="w-4 h-4 text-brand-red" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                        </div>
                        <span class="text-sm text-black dark:text-slate-300">{{ auth()->user()->name }}</span>
                    </div>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="px-4 py-2 rounded-lg border border-slate-700 hover:border-brand-red text-black dark:text-slate-300 hover:text-brand-red text-sm font-semibold transition">
                            Keluar
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </header>

    <!-- Admin Navigation -->
    <nav class="bg-slate-800/30 border-b border-slate-700/50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center gap-1 py-2 overflow-x-auto">
                <a href="{{ route('admin.dashboard') }}" class="px-4 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('admin.dashboard') ? 'bg-brand-red text-white' : 'text-black dark:text-slate-300 hover:bg-slate-700/50' }} transition">
                    Dashboard
                </a>
                <a href="{{ route('admin.products') }}" class="px-4 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('admin.products*') ? 'bg-brand-red text-white' : 'text-black dark:text-slate-300 hover:bg-slate-700/50' }} transition">
                    Produk
                </a>
                <a href="{{ route('admin.inbox') }}" class="px-4 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('admin.inbox*') ? 'bg-brand-red text-white' : 'text-black dark:text-slate-300 hover:bg-slate-700/50' }} transition">
                    Inbox
                </a>
                <a href="{{ route('admin.chats.index') }}" class="px-4 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('admin.chats*') ? 'bg-brand-red text-white' : 'text-black dark:text-slate-300 hover:bg-slate-700/50' }} transition">
                    Chats
                </a>
                <a href="{{ route('admin.partners') }}" class="px-4 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('admin.partners*') || request()->routeIs('admin.partner.*') ? 'bg-brand-red text-white' : 'text-black dark:text-slate-300 hover:bg-slate-700/50' }} transition">
                    Logo Partner
                </a>
                <a href="{{ route('admin.team') }}" class="px-4 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('admin.team*') ? 'bg-brand-red text-white' : 'text-black dark:text-slate-300 hover:bg-slate-700/50' }} transition">
                    Our Team
                </a>
                <a href="{{ route('admin.settings') }}" class="px-4 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('admin.settings*') ? 'bg-brand-red text-white' : 'text-black dark:text-slate-300 hover:bg-slate-700/50' }} transition">
                    Settings
                </a>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="w-full py-4">
        @yield('content')
    </main>

    <!-- Toast Notification -->
    @if(session('success') || session('error'))
        <div id="toast" class="fixed bottom-5 right-5 z-50 glass-card rounded-lg border-l-4 {{ session('success') ? 'border-green-500' : 'border-brand-red' }} shadow-xl max-w-sm p-4 animate-fade-in-up duration-300">
            <div class="flex items-start gap-3">
                <div class="shrink-0 mt-0.5">
                    @if(session('success'))
                        <svg class="w-5 h-5 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    @else
                        <svg class="w-5 h-5 text-brand-red" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                    @endif
                </div>
                <div>
                    <p class="text-sm font-medium {{ session('success') ? 'text-green-400' : 'text-brand-red' }}">
                        {{ session('success') ?? session('error') }}
                    </p>
                </div>
            </div>
        </div>
        <script>
            setTimeout(() => {
                document.getElementById('toast').remove();
            }, 3000);
        </script>
    @endif
</body>
</html>
