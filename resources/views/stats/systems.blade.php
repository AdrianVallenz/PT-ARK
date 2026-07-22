@extends('layouts.app')

@section('title', 'Perangkat ATCS/ITS Terpasang - PT Andalan Reka Karya')

@section('content')
<section class="py-20 relative bg-grid-pattern dark:bg-grid-pattern bg-grid-pattern-light min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- Page Header --}}
        <div class="mb-12">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2 text-xs text-brand-red hover:text-red-400 font-semibold mb-6 transition group">
                <svg class="w-4 h-4 group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                Kembali ke Beranda
            </a>
            <span class="text-brand-red font-bold text-sm tracking-wider uppercase">Intelligent Transportation System</span>
            <h1 class="text-4xl sm:text-5xl font-black tracking-tight mt-2 text-black dark:text-white uppercase">{{ count($systems) }} Perangkat ATCS/ITS Terpasang</h1>
            <p class="text-sm text-slate-600 dark:text-brand-light-grey mt-3 max-w-2xl leading-relaxed">
                Katalog lengkap unit sistem ITS yang telah berhasil dipasang dan dioperasikan oleh PT Andalan Reka Karya di berbagai kota dan infrastruktur jalan tol di seluruh Indonesia.
            </p>
        </div>

        {{-- Filter & Search Bar --}}
        <div class="glass-card-light dark:glass-card rounded-2xl border border-slate-200 dark:border-slate-800/50 p-6 mb-8 shadow-xl">
            <form method="GET" action="{{ route('stats.systems') }}" class="flex flex-col md:flex-row gap-4">
                <div class="relative flex-1">
                    <svg class="absolute left-3 top-3 w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    <input 
                        type="text" 
                        name="search" 
                        value="{{ $search }}"
                        placeholder="Cari sistem atau lokasi (contoh: APILL, Bandung, VMS...)"
                        class="w-full pl-10 pr-4 py-3 rounded-lg glass-input-light dark:glass-input text-sm focus:outline-none focus:border-brand-red focus:ring-1 focus:ring-brand-red transition"
                    >
                </div>

                <select name="category" class="px-4 py-3 rounded-lg glass-input-light dark:glass-input text-sm focus:outline-none focus:border-brand-red md:w-64 transition">
                    <option value="">— Semua Kategori Sistem —</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat }}" {{ $category === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                    @endforeach
                </select>

                <button type="submit" class="px-6 py-3 rounded-lg bg-brand-red hover:bg-red-700 text-white text-sm font-bold tracking-wide uppercase transition flex items-center gap-2 shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path></svg>
                    Filter
                </button>

                @if($search || $category)
                    <a href="{{ route('stats.systems') }}" class="px-6 py-3 rounded-lg border border-slate-300 dark:border-slate-700 hover:border-brand-red text-sm font-semibold text-slate-700 dark:text-slate-300 hover:text-brand-red flex items-center gap-2 transition shrink-0">
                        Reset
                    </a>
                @endif
            </form>
        </div>

        {{-- Results Count --}}
        <div class="flex items-center justify-between mb-6 flex-wrap gap-3">
            <p class="text-sm text-slate-600 dark:text-brand-light-grey">
                Menampilkan <span class="font-bold text-brand-red">{{ count($systems) }}</span> unit sistem
            </p>
            @if($category)
                <span class="text-xs px-3 py-1 rounded-full bg-brand-red/10 border border-brand-red/30 text-brand-red font-semibold">{{ $category }}</span>
            @endif
        </div>

        {{-- Category Quick Filter --}}
        <div class="flex flex-wrap gap-2 mb-8">
            <a href="{{ route('stats.systems') }}{{ $search ? '?search='.$search : '' }}"
               class="px-4 py-2 rounded-full text-xs font-bold transition-all {{ !$category ? 'bg-brand-red text-white shadow-lg' : 'bg-slate-100 dark:bg-slate-900 text-slate-700 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-slate-800' }}">
                Semua
            </a>
            @foreach($categories as $cat)
                <a href="{{ route('stats.systems', array_filter(['search' => $search, 'category' => $cat])) }}"
                   class="px-4 py-2 rounded-full text-xs font-bold transition-all {{ $category === $cat ? 'bg-brand-red text-white shadow-lg' : 'bg-slate-100 dark:bg-slate-900 text-slate-700 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-slate-800' }}">
                    {{ $cat }}
                </a>
            @endforeach
        </div>

        @if(count($systems) === 0)
            <div class="text-center py-24">
                <svg class="w-16 h-16 text-slate-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                <h3 class="text-xl font-bold text-black dark:text-white">Tidak ditemukan</h3>
                <p class="text-sm text-slate-500 mt-2">Coba ubah kata kunci pencarian atau filter kategori sistem.</p>
                <a href="{{ route('stats.systems') }}" class="mt-6 inline-block px-6 py-3 rounded-lg bg-brand-red text-white text-sm font-bold transition hover:bg-red-700">Reset Filter</a>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                @foreach($systems as $item)
                    @php
                        $catColors = [
                            'APILL Adaptif Cerdas' => ['icon' => 'M13 10V3L4 14h7v7l9-11h-7z', 'bg' => 'bg-yellow-500/10 text-yellow-600 dark:text-yellow-400 border-yellow-500/30'],
                            'ATCS Terpusat' => ['icon' => 'M9 3H5a2 2 0 00-2 2v4m6-6h10a2 2 0 012 2v4M9 3v18m0 0h10a2 2 0 002-2V9M9 21H5a2 2 0 01-2-2V9m0 0h18', 'bg' => 'bg-blue-500/10 text-blue-600 dark:text-blue-400 border-blue-500/30'],
                            'VMS Digital Tol' => ['icon' => 'M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z', 'bg' => 'bg-purple-500/10 text-purple-600 dark:text-purple-400 border-purple-500/30'],
                            'IoT Traffic Monitoring' => ['icon' => 'M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z', 'bg' => 'bg-green-500/10 text-green-600 dark:text-green-400 border-green-500/30'],
                        ];
                        $c = $catColors[$item['category']] ?? ['icon' => 'M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18', 'bg' => 'bg-slate-500/10 text-slate-500 border-slate-500/30'];
                    @endphp
                    <div class="group glass-card-light dark:glass-card rounded-xl border border-slate-200 dark:border-slate-800/50 p-5 hover:border-brand-red/50 hover:-translate-y-1 transition-all duration-300 shadow hover:shadow-xl relative overflow-hidden">
                        <div class="absolute top-0 right-0 w-16 h-16 bg-brand-red/5 rounded-full blur-xl group-hover:bg-brand-red/10 transition-colors pointer-events-none"></div>
                        
                        {{-- System Icon + Category --}}
                        <div class="flex items-start gap-3 mb-4">
                            <div class="w-10 h-10 shrink-0 rounded-lg bg-brand-red/10 border border-brand-red/20 text-brand-red flex items-center justify-center">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $c['icon'] }}"></path></svg>
                            </div>
                            <div class="flex-1 min-w-0">
                                <span class="inline-block text-[8px] font-bold uppercase tracking-wider px-2 py-0.5 rounded-full border {{ $c['bg'] }}">{{ $item['category'] }}</span>
                                <h3 class="text-xs font-bold text-black dark:text-slate-100 group-hover:text-brand-red transition-colors leading-snug mt-1">{{ $item['name'] }}</h3>
                            </div>
                        </div>

                        <div class="border-t border-slate-200 dark:border-slate-800/50 pt-3 space-y-1.5">
                            <div class="flex items-center gap-2">
                                <svg class="w-3 h-3 text-brand-red shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                <span class="text-[10px] text-slate-600 dark:text-brand-light-grey">{{ $item['location'] }}</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <svg class="w-3 h-3 text-brand-red shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                <span class="text-[10px] text-slate-600 dark:text-brand-light-grey">Dipasang: {{ $item['installed_date'] }}</span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif

    </div>
</section>
@endsection
