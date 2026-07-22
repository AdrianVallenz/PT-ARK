@extends('layouts.app')

@section('title', 'Mitra Kerjasama - PT Andalan Reka Karya')

@section('content')
<section class="py-20 relative bg-grid-pattern dark:bg-grid-pattern bg-grid-pattern-light min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- Page Header --}}
        <div class="mb-12">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2 text-xs text-brand-red hover:text-red-400 font-semibold mb-6 transition group">
                <svg class="w-4 h-4 group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                Kembali ke Beranda
            </a>
            <span class="text-brand-red font-bold text-sm tracking-wider uppercase">Ekosistem Kemitraan</span>
            <h1 class="text-4xl sm:text-5xl font-black tracking-tight mt-2 text-black dark:text-white uppercase">{{ count($companies) }} Mitra Kerjasama</h1>
            <p class="text-sm text-slate-600 dark:text-brand-light-grey mt-3 max-w-2xl leading-relaxed">
                Daftar mitra strategis — instansi pemerintah, operator tol BUMN, kontraktor infrastruktur, dan partner teknologi — yang bersama PT Andalan Reka Karya membangun ekosistem transportasi cerdas Indonesia.
            </p>
        </div>

        {{-- Filter & Search Bar --}}
        <div class="glass-card-light dark:glass-card rounded-2xl border border-slate-200 dark:border-slate-800/50 p-6 mb-8 shadow-xl">
            <form method="GET" action="{{ route('stats.companies') }}" class="flex flex-col md:flex-row gap-4">
                <div class="relative flex-1">
                    <svg class="absolute left-3 top-3 w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    <input 
                        type="text" 
                        name="search" 
                        value="{{ $search }}"
                        placeholder="Cari nama perusahaan atau instansi (contoh: Jasa Marga, Dishub...)"
                        class="w-full pl-10 pr-4 py-3 rounded-lg glass-input-light dark:glass-input text-sm focus:outline-none focus:border-brand-red focus:ring-1 focus:ring-brand-red transition"
                    >
                </div>

                <select name="category" class="px-4 py-3 rounded-lg glass-input-light dark:glass-input text-sm focus:outline-none focus:border-brand-red md:w-64 transition">
                    <option value="">— Semua Kategori —</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat }}" {{ $category === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                    @endforeach
                </select>

                <button type="submit" class="px-6 py-3 rounded-lg bg-brand-red hover:bg-red-700 text-white text-sm font-bold tracking-wide uppercase transition flex items-center gap-2 shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path></svg>
                    Filter
                </button>

                @if($search || $category)
                    <a href="{{ route('stats.companies') }}" class="px-6 py-3 rounded-lg border border-slate-300 dark:border-slate-700 hover:border-brand-red text-sm font-semibold text-slate-700 dark:text-slate-300 hover:text-brand-red flex items-center gap-2 transition shrink-0">
                        Reset
                    </a>
                @endif
            </form>
        </div>

        {{-- Results Count + Category Badge --}}
        <div class="flex items-center justify-between mb-6 flex-wrap gap-3">
            <p class="text-sm text-slate-600 dark:text-brand-light-grey">
                Menampilkan <span class="font-bold text-brand-red">{{ count($companies) }}</span> perusahaan
            </p>
            @if($category)
                <span class="text-xs px-3 py-1 rounded-full bg-brand-red/10 border border-brand-red/30 text-brand-red font-semibold">{{ $category }}</span>
            @endif
        </div>

        {{-- Category badges quick filter --}}
        <div class="flex flex-wrap gap-2 mb-8">
            <a href="{{ route('stats.companies') }}{{ $search ? '?search='.$search : '' }}" 
               class="px-4 py-2 rounded-full text-xs font-bold transition-all {{ !$category ? 'bg-brand-red text-white shadow-lg' : 'bg-slate-100 dark:bg-slate-900 text-slate-700 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-slate-800' }}">
                Semua
            </a>
            @foreach($categories as $cat)
                <a href="{{ route('stats.companies', array_filter(['search' => $search, 'category' => $cat])) }}"
                   class="px-4 py-2 rounded-full text-xs font-bold transition-all {{ $category === $cat ? 'bg-brand-red text-white shadow-lg' : 'bg-slate-100 dark:bg-slate-900 text-slate-700 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-slate-800' }}">
                    {{ $cat }}
                </a>
            @endforeach
        </div>

        @if(count($companies) === 0)
            <div class="text-center py-24">
                <svg class="w-16 h-16 text-slate-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                <h3 class="text-xl font-bold text-black dark:text-white">Tidak ditemukan</h3>
                <p class="text-sm text-slate-500 mt-2">Coba ubah kata kunci pencarian atau filter kategori.</p>
                <a href="{{ route('stats.companies') }}" class="mt-6 inline-block px-6 py-3 rounded-lg bg-brand-red text-white text-sm font-bold transition hover:bg-red-700">Reset Filter</a>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                @foreach($companies as $i => $item)
                    @php
                        $catColors = [
                            'Instansi Pemerintah' => 'bg-blue-500/10 text-blue-600 dark:text-blue-400 border-blue-500/30',
                            'BUMN / Operator Tol' => 'bg-green-500/10 text-green-600 dark:text-green-400 border-green-500/30',
                            'Kontraktor Infrastruktur' => 'bg-orange-500/10 text-orange-600 dark:text-orange-400 border-orange-500/30',
                            'Partner Teknologi' => 'bg-purple-500/10 text-purple-600 dark:text-purple-400 border-purple-500/30',
                        ];
                        $catBg = $catColors[$item['category']] ?? 'bg-slate-500/10 text-slate-500 border-slate-500/30';
                    @endphp
                    <div class="group glass-card-light dark:glass-card rounded-xl border border-slate-200 dark:border-slate-800/50 p-5 hover:border-brand-red/50 hover:-translate-y-1 transition-all duration-300 shadow hover:shadow-xl relative overflow-hidden">
                        <div class="absolute top-0 right-0 w-20 h-20 bg-brand-red/5 rounded-full blur-3xl group-hover:bg-brand-red/10 transition-colors pointer-events-none"></div>

                        {{-- Company Icon --}}
                        <div class="flex items-start gap-3 mb-4">
                            <div class="w-10 h-10 shrink-0 rounded-lg bg-brand-red/10 border border-brand-red/20 text-brand-red flex items-center justify-center">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                            </div>
                            <div class="flex-1 min-w-0">
                                <h3 class="text-sm font-bold text-black dark:text-slate-100 group-hover:text-brand-red transition-colors leading-snug">{{ $item['name'] }}</h3>
                                <span class="inline-block mt-1 text-[9px] font-bold uppercase tracking-wider px-2 py-0.5 rounded-full border {{ $catBg }}">{{ $item['category'] }}</span>
                            </div>
                        </div>

                        <div class="border-t border-slate-200 dark:border-slate-800/50 pt-3">
                            <p class="text-[10px] text-slate-500 dark:text-brand-light-grey leading-relaxed">
                                <span class="font-semibold text-slate-700 dark:text-slate-300">Proyek:</span> {{ $item['projects'] }}
                            </p>
                        </div>
                        @if(!empty($item['cooperation_since']))
                            <div class="mt-2 text-[9px] text-slate-400 font-mono flex items-center gap-1">
                                <svg class="w-3.5 h-3.5 text-brand-red shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                <span>Kerja Sama: {{ $item['cooperation_since'] }} {{ $item['cooperation_until'] ? 's/d ' . $item['cooperation_until'] : 's/d Sekarang' }}</span>
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        @endif

    </div>
</section>
@endsection
