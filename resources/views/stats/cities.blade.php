@extends('layouts.app')

@section('title', 'Kota Kerjasama - PT Andalan Reka Karya')

@section('content')
<section class="py-20 relative bg-grid-pattern dark:bg-grid-pattern bg-grid-pattern-light min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- Page Header --}}
        <div class="mb-12">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2 text-xs text-brand-red hover:text-red-400 font-semibold mb-6 transition group">
                <svg class="w-4 h-4 group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                Kembali ke Beranda
            </a>
            <span class="text-brand-red font-bold text-sm tracking-wider uppercase">Rekayasa Transportasi Nasional</span>
            <h1 class="text-4xl sm:text-5xl font-black tracking-tight mt-2 text-black dark:text-white uppercase">{{ count($cities) }} Kota Kerjasama</h1>
            <p class="text-sm text-slate-600 dark:text-brand-light-grey mt-3 max-w-2xl leading-relaxed">
                Daftar kota dan kabupaten di seluruh Indonesia tempat PT Andalan Reka Karya telah memasang dan mengoperasikan sistem Intelligent Transportation System (ITS).
            </p>
        </div>

        {{-- Filter & Search Bar --}}
        <div class="glass-card-light dark:glass-card rounded-2xl border border-slate-200 dark:border-slate-800/50 p-6 mb-8 shadow-xl">
            <form method="GET" action="{{ route('stats.cities') }}" class="flex flex-col md:flex-row gap-4">
                {{-- Search Bar --}}
                <div class="relative flex-1">
                    <svg class="absolute left-3 top-3 w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    <input 
                        type="text" 
                        name="search" 
                        value="{{ $search }}" 
                        placeholder="Cari kota, atau institusi mitra..."
                        class="w-full pl-10 pr-4 py-3 rounded-lg glass-input-light dark:glass-input text-sm focus:outline-none focus:border-brand-red focus:ring-1 focus:ring-brand-red transition"
                    >
                </div>

                {{-- Province Filter --}}
                <select name="province" class="px-4 py-3 rounded-lg glass-input-light dark:glass-input text-sm focus:outline-none focus:border-brand-red md:w-64 transition">
                    <option value="">— Semua Provinsi —</option>
                    @foreach($provinces as $prov)
                        <option value="{{ $prov }}" {{ $province === $prov ? 'selected' : '' }}>{{ $prov }}</option>
                    @endforeach
                </select>

                <button type="submit" class="px-6 py-3 rounded-lg bg-brand-red hover:bg-red-700 text-white text-sm font-bold tracking-wide uppercase transition flex items-center gap-2 shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path></svg>
                    Filter
                </button>

                @if($search || $province)
                    <a href="{{ route('stats.cities') }}" class="px-6 py-3 rounded-lg border border-slate-300 dark:border-slate-700 hover:border-brand-red text-sm font-semibold text-slate-700 dark:text-slate-300 hover:text-brand-red flex items-center gap-2 transition shrink-0">
                        Reset
                    </a>
                @endif
            </form>
        </div>

        {{-- Results Count --}}
        <div class="flex items-center justify-between mb-6">
            <p class="text-sm text-slate-600 dark:text-brand-light-grey">
                Menampilkan <span class="font-bold text-brand-red">{{ count($cities) }}</span> kota
                @if($search || $province)
                    <span class="text-xs">(dari {{ \App\Models\CooperationCity::count() }} total)</span>
                @endif
            </p>
            @if($province)
                <span class="text-xs px-3 py-1 rounded-full bg-brand-red/10 border border-brand-red/30 text-brand-red font-semibold">Provinsi: {{ $province }}</span>
            @endif
        </div>

        {{-- Cities Grid --}}
        @if(count($cities) === 0)
            <div class="text-center py-24">
                <svg class="w-16 h-16 text-slate-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                <h3 class="text-xl font-bold text-black dark:text-white">Tidak ditemukan</h3>
                <p class="text-sm text-slate-500 mt-2">Coba ubah kata kunci pencarian atau filter provinsi.</p>
                <a href="{{ route('stats.cities') }}" class="mt-6 inline-block px-6 py-3 rounded-lg bg-brand-red text-white text-sm font-bold transition hover:bg-red-700">Reset Filter</a>
            </div>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                @foreach($cities as $index => $item)
                    @php
                        // Calculate staggered delay index (1 to 4)
                        $delayIndex = ($index % 4) + 1;
                    @endphp
                    <div class="group glass-card-light dark:glass-card rounded-2xl border border-slate-200 dark:border-slate-800/60 p-6 hover:border-brand-red/60 hover:-translate-y-1.5 transition-all duration-500 shadow-sm hover:shadow-xl relative overflow-hidden card-gradient-border reveal reveal-delay-{{ $delayIndex }}">
                        
                        <!-- Premium Background Glow -->
                        <div class="absolute top-0 right-0 w-24 h-24 bg-brand-red/5 rounded-full blur-2xl group-hover:bg-brand-red/10 transition-all duration-500 pointer-events-none"></div>

                        <div class="flex items-start justify-between mb-4">
                            {{-- City Icon with Glowing Ring --}}
                            <div class="w-12 h-12 rounded-xl bg-brand-red/10 border border-brand-red/20 text-brand-red flex items-center justify-center group-hover:bg-brand-red group-hover:text-white transition-all duration-500 shadow-sm">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                </svg>
                            </div>
                            
                            {{-- Installed Year Badge --}}
                            <span class="text-[10px] font-semibold text-slate-400 dark:text-slate-500 bg-slate-100 dark:bg-slate-900 px-2.5 py-1 rounded-full border border-slate-200 dark:border-slate-800/80 font-mono">
                                Sejak {{ $item['installed_year'] }}
                            </span>
                        </div>

                        <div class="space-y-1">
                            <h3 class="text-base font-extrabold text-slate-900 dark:text-slate-100 group-hover:text-brand-red transition-colors duration-300">
                                {{ $item['city'] }}
                            </h3>
                            <span class="inline-block text-[10px] text-brand-red uppercase tracking-widest font-bold">
                                {{ $item['province'] }}
                            </span>
                        </div>

                        {{-- Divider --}}
                        <div class="my-4 border-t border-slate-150 dark:border-slate-800/50"></div>

                        {{-- Partner Institutions & Connected Systems --}}
                        <div class="space-y-3">
                            <div>
                                <span class="text-[9px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider block mb-1">Institusi Mitra Kerjasama</span>
                                
                                @if(!empty($item['partner_companies']) && $item['partner_companies']->isNotEmpty())
                                    <div class="flex flex-wrap gap-1.5">
                                        @foreach($item['partner_companies'] as $company)
                                            <a href="{{ route('stats.companies', ['search' => $company->name]) }}" class="inline-flex items-center gap-1 bg-brand-red/5 dark:bg-slate-900/60 border border-brand-red/10 dark:border-slate-800/80 rounded-md px-2 py-1 text-[10px] text-slate-700 dark:text-slate-300 font-medium hover:border-brand-red hover:text-brand-red transition">
                                                <span class="w-1.5 h-1.5 rounded-full bg-brand-red"></span>
                                                <span>{{ $company->name }}</span>
                                            </a>
                                        @endforeach
                                    </div>
                                @elseif(!empty($item['partner_institution']))
                                    <div class="flex flex-wrap gap-1.5">
                                        @if(is_array($item['partner_institution']))
                                            @foreach($item['partner_institution'] as $inst)
                                                <span class="inline-flex items-center gap-1 bg-brand-red/5 dark:bg-slate-900/60 border border-brand-red/10 dark:border-slate-800/80 rounded-md px-2 py-1 text-[10px] text-slate-700 dark:text-slate-300 font-medium">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-brand-red"></span>
                                                    <span>{{ $inst }}</span>
                                                </span>
                                            @endforeach
                                        @else
                                            <span class="inline-flex items-center gap-1 bg-brand-red/5 dark:bg-slate-900/60 border border-brand-red/10 dark:border-slate-800/80 rounded-md px-2 py-1 text-[10px] text-slate-700 dark:text-slate-300 font-medium">
                                                <span class="w-1.5 h-1.5 rounded-full bg-brand-red"></span>
                                                <span>{{ $item['partner_institution'] }}</span>
                                            </span>
                                        @endif
                                    </div>
                                @else
                                    <div class="text-[10px] text-slate-400 italic">Tidak ada institusi tercatat</div>
                                @endif
                            </div>

                            {{-- Connected Installed Systems --}}
                            <div class="pt-2 border-t border-slate-100 dark:border-slate-800/40">
                                <div class="flex items-center justify-between">
                                    <span class="text-[9px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider block">Sistem Terpasang</span>
                                    <a href="{{ route('stats.systems', ['search' => $item['city']]) }}" class="text-[10px] font-bold text-brand-red hover:underline flex items-center gap-1">
                                        {{ $item['system_count'] }} Unit →
                                    </a>
                                </div>
                                @if(!empty($item['installed_systems']) && $item['installed_systems']->isNotEmpty())
                                    <div class="mt-1.5 flex flex-wrap gap-1">
                                        @foreach($item['installed_systems']->take(2) as $sys)
                                            <span class="text-[9px] bg-slate-100 dark:bg-slate-900/80 border border-slate-200 dark:border-slate-800 text-slate-600 dark:text-slate-400 px-2 py-0.5 rounded truncate max-w-full">
                                                ⚙ {{ $sys->name }}
                                            </span>
                                        @endforeach
                                        @if($item['installed_systems']->count() > 2)
                                            <span class="text-[9px] text-slate-400 italic">+{{ $item['installed_systems']->count() - 2 }} lainnya</span>
                                        @endif
                                    </div>
                                @else
                                    <div class="text-[10px] text-slate-400 italic mt-0.5">Sistem rekayasa & ITS terintegrasi</div>
                                @endif
                            </div>
                        </div>

                    </div>
                @endforeach
            </div>
        @endif

    </div>
</section>
@endsection
