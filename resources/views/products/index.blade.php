@extends('layouts.app')

@section('title', 'Produk & Solusi')

@section('content')
<section class="py-12 sm:py-20 relative bg-grid-pattern dark:bg-grid-pattern bg-grid-pattern-light dark:bg-brand-black">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Page Header -->
        <div class="mb-8 sm:mb-12 reveal">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2 text-xs text-brand-red hover:text-red-400 font-semibold mb-4 sm:mb-6 transition group">
                <svg class="w-4 h-4 group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                Kembali ke Beranda
            </a>
            <br>
            <span class="text-brand-red font-bold text-xs sm:text-sm tracking-wider uppercase" data-i18n="productsPage.badge">Inovasi Sistem Pintar</span>
            <h1 class="text-3xl sm:text-4xl md:text-5xl font-black tracking-tight mt-2 text-black dark:text-white uppercase section-title-line" data-i18n="productsPage.title">PRODUK & LAYANAN KAMI</h1>
            <p class="text-xs sm:text-sm text-slate-655 dark:text-brand-light-grey mt-3 max-w-2xl leading-relaxed" data-i18n="productsPage.subtitle">
                Solusi Rekayasa Transportasi Berstandar Nasional yang inovatif, andal, dan berkualitas.
            </p>
        </div>

        <!-- Filter & Search Bar -->
        <div class="glass-card-light dark:glass-card rounded-2xl border border-slate-200 dark:border-slate-800/80 p-4 sm:p-5 mb-8 shadow-xl">
            <form id="product-filter-form" action="{{ route('products.index') }}" method="GET" class="flex flex-col md:flex-row gap-3 sm:gap-4 items-center">
                <!-- Input Pencarian -->
                <div class="relative flex-1 w-full">
                    <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-4.5 h-4.5 text-slate-400 dark:text-slate-400 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    <input 
                        type="text" 
                        name="search" 
                        id="product-search"
                        value="{{ request('search') }}" 
                        placeholder="Cari produk atau solusi..."
                        class="w-full pl-12 pr-5 py-3 sm:py-3.5 rounded-xl bg-white dark:bg-black/70 border border-slate-300 dark:border-slate-800 text-slate-900 dark:text-white placeholder-slate-400 dark:placeholder-slate-400 text-sm focus:outline-none focus:border-brand-red focus:ring-2 focus:ring-brand-red/20 transition duration-200 shadow-sm backdrop-blur-md"
                    >
                </div>
                
                <!-- Custom Multi-Select Category Dropdown -->
                <div class="relative w-full md:w-80" id="category-dropdown-wrapper">
                    <button type="button" id="category-dropdown-toggle"
                        class="w-full px-4 py-3 sm:py-3.5 pr-10 text-sm rounded-xl bg-white dark:bg-black/70 border border-slate-300 dark:border-slate-800 text-slate-700 dark:text-white cursor-pointer text-left flex items-center justify-between focus:outline-none focus:border-brand-red focus:ring-2 focus:ring-brand-red/20 transition-all duration-200 shadow-sm backdrop-blur-md">
                        <span id="dropdown-label" class="truncate font-semibold flex items-center gap-2">
                            <svg class="w-4 h-4 text-slate-400 dark:text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h10M4 18h6"></path></svg>
                            @if(!empty($selectedSlugs))
                                {{ count($selectedSlugs) }} kategori dipilih
                            @elseif(!empty($selectedParent))
                                Filter Aktif
                            @else
                                Semua Kategori
                            @endif
                        </span>
                        <svg class="w-4 h-4 text-slate-500 dark:text-slate-400 shrink-0 transition-transform duration-200" id="dropdown-chevron" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </button>

                    <!-- Dropdown Panel (Dual Column Panel) -->
                    <div id="category-dropdown-panel" class="absolute left-0 right-0 md:left-auto md:right-0 top-full mt-2 w-full md:w-[540px] z-50 rounded-2xl shadow-2xl border border-slate-200 dark:border-slate-800 bg-white/95 dark:bg-black/95 backdrop-blur-2xl overflow-hidden hidden transition-all duration-200 origin-top-right">
                        <div class="flex h-[320px]">
                            <!-- Left Column: Parent Categories -->
                            <div class="w-1/2 border-r border-slate-100 dark:border-slate-800/80 overflow-y-auto bg-slate-50/50 dark:bg-black/80 py-2">
                                <!-- "Semua Kategori" Option -->
                                <a href="{{ route('products.index', request()->only('search')) }}"
                                   class="flex items-center gap-3 px-4 py-2.5 text-xs font-bold text-slate-800 dark:text-white hover:bg-slate-100 dark:hover:bg-slate-900 transition-colors {{ empty($selectedSlugs) && empty($selectedParent) ? 'bg-brand-red/10 text-brand-red dark:bg-brand-red/20 dark:text-brand-red' : '' }}">
                                    <svg class="w-3.5 h-3.5 {{ empty($selectedSlugs) && empty($selectedParent) ? 'text-brand-red' : 'text-slate-400 dark:text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                                    Semua Kategori
                                </a>
                                
                                @foreach($categories as $parent)
                                    <div class="parent-category-item flex items-center justify-between px-4 py-2 hover:bg-slate-100 dark:hover:bg-slate-900 transition-colors {{ in_array($parent->slug, $selectedSlugs ?? []) ? 'bg-brand-red/5 text-brand-red dark:bg-brand-red/15 dark:text-brand-red' : '' }}" data-parent-slug="{{ $parent->slug }}">
                                        <!-- Clicking name filters by parent -->
                                        <a href="{{ route('products.index', array_merge(request()->only('search'), ['categories' => [$parent->slug]])) }}"
                                           class="flex items-center gap-2 text-xs font-bold text-slate-800 dark:text-white hover:text-brand-red dark:hover:text-brand-red transition-colors flex-1 py-1">
                                            <span class="w-2 h-2 rounded-full shrink-0" style="background-color: {{ $parent->color }};"></span>
                                            <span class="truncate">{{ $parent->name }}</span>
                                        </a>
                                        
                                        @if($parent->children->isNotEmpty())
                                            <!-- Arrow triggers children list on the right -->
                                            <button type="button" class="parent-arrow-btn p-1 rounded hover:bg-slate-200 dark:hover:bg-slate-800 text-slate-400 dark:text-slate-400 hover:text-brand-red dark:hover:text-brand-red transition" data-parent-slug="{{ $parent->slug }}">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                                            </button>
                                        @endif
                                    </div>
                                @endforeach
                            </div>

                            <!-- Right Column: Sub Categories -->
                            <div class="w-1/2 overflow-y-auto py-2 bg-white dark:bg-black/90">
                                <div id="subcat-default-msg" class="h-full flex flex-col items-center justify-center text-center p-4 text-slate-450 dark:text-slate-400">
                                    <svg class="w-6 h-6 mb-1.5 opacity-60 text-slate-400 dark:text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 5l7 7-7 7M5 5l7 7-7 7"></path></svg>
                                    <p class="text-[10px] font-semibold">Klik panah <svg class="inline w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg> di kiri untuk melihat sub kategori</p>
                                </div>

                                @foreach($categories as $parent)
                                    @if($parent->children->isNotEmpty())
                                        <div id="subcat-list-{{ $parent->slug }}" class="subcat-list-panel hidden px-2 space-y-0.5">
                                            <div class="px-2.5 py-1 text-[9px] font-extrabold text-slate-400 dark:text-slate-400 uppercase tracking-wider border-b border-slate-100 dark:border-slate-800 mb-2">
                                                Sub {{ $parent->name }}
                                            </div>
                                            @foreach($parent->children as $child)
                                                <a href="{{ route('products.index', array_merge(request()->only('search'), ['categories' => [$child->slug]])) }}"
                                                   class="flex items-center gap-2 px-2.5 py-1.5 rounded-lg text-xs text-slate-600 dark:text-slate-200 hover:bg-brand-red/5 dark:hover:bg-brand-red/10 hover:text-brand-red dark:hover:text-brand-red transition-colors {{ in_array($child->slug, $selectedSlugs ?? []) ? 'text-brand-red font-bold bg-brand-red/5 dark:bg-brand-red/15 dark:text-brand-red' : '' }}">
                                                    <span class="w-1.5 h-1.5 rounded-full shrink-0" style="background-color: {{ $child->color ?? $parent->color }};"></span>
                                                    <span class="truncate">{{ $child->name }}</span>
                                                </a>
                                            @endforeach
                                        </div>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>

                @if(request('search') || !empty($selectedSlugs) || !empty($selectedParent))
                    <a href="{{ route('products.index') }}" class="w-full md:w-auto px-6 py-3 sm:py-3.5 rounded-xl border border-slate-300 dark:border-slate-800 hover:border-brand-red text-sm font-semibold text-slate-600 dark:text-slate-200 hover:text-brand-red flex items-center justify-center gap-2 transition bg-white dark:bg-black/70 backdrop-blur-md shrink-0">
                        Reset
                    </a>
                @endif
            </form>
        </div>

        <!-- Active Filter Pills -->
        @if(!empty($selectedSlugs))
            <div class="flex flex-wrap items-center gap-2 mb-6">
                <span class="text-[10px] font-bold text-slate-400 dark:text-slate-400 uppercase tracking-wider">Filter Aktif:</span>
                @php
                    $activeCats = \App\Models\ProductCategory::whereIn('slug', $selectedSlugs)->get();
                @endphp
                @foreach($activeCats as $activeCat)
                    @php
                        $remainingSlugs = array_values(array_diff($selectedSlugs, [$activeCat->slug]));
                        $pillUrl = route('products.index', array_filter([
                            'search' => request('search'),
                            'categories' => !empty($remainingSlugs) ? $remainingSlugs : null,
                        ]));
                    @endphp
                    <a href="{{ $pillUrl }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-[11px] font-bold text-white shadow-sm transition-all duration-200 hover:scale-105 hover:shadow-md group" style="background-color: {{ $activeCat->color ?? '#ef4444' }};">
                        {{ $activeCat->name }}
                        <svg class="w-3 h-3 opacity-70 group-hover:opacity-100 transition-opacity" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </a>
                @endforeach
                <a href="{{ route('products.index', request()->only('search')) }}" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-full text-[10px] font-bold text-slate-500 dark:text-slate-400 border border-slate-300 dark:border-slate-800 hover:border-brand-red hover:text-brand-red transition-colors">
                    Hapus Semua
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </a>
            </div>
        @endif

        <div class="mb-8 border-b border-slate-200 dark:border-slate-800"></div>

        <!-- Product list grid -->
        <div class="grid grid-cols-2 sm:grid-cols-2 lg:grid-cols-3 gap-3 sm:gap-6 lg:gap-8">
            @forelse($products as $index => $product)
                @php
                    $delayIndex = ($index % 3) + 1;
                @endphp
                <div class="group relative rounded-xl sm:rounded-2xl glass-card-light dark:glass-card {{ $product->pin_order > 0 ? 'border-2 border-brand-red/40 dark:border-brand-red/50 bg-brand-red/5 dark:bg-brand-red/10' : 'border border-slate-200 dark:border-slate-800/80 bg-white/45 dark:bg-black/60' }} p-3 sm:p-5 md:p-6 flex flex-col justify-between overflow-hidden shadow-md hover:shadow-2xl transition-all duration-500 hover:scale-[1.02] hover:-translate-y-1.5 glow-red-hover card-gradient-border reveal reveal-delay-{{ $delayIndex }}">
                    <div class="absolute top-0 right-0 w-24 h-24 bg-brand-red/5 rounded-full blur-2xl group-hover:bg-brand-red/10 transition-colors duration-500 pointer-events-none"></div>
                    
                    @if($product->pin_order > 0)
                        <!-- Pin badge -->
                        <div class="absolute top-2 left-2 sm:top-3 sm:left-3 inline-flex items-center justify-center p-1 sm:p-1.5 rounded-full bg-brand-red text-white shadow-md z-10 glow-red">
                            <svg class="w-2.5 h-2.5 sm:w-3.5 sm:h-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                        </div>
                    @endif
                    
                    <div>
                        <!-- Image representation with custom hover effect -->
                        <a href="{{ route('products.show', $product->slug) }}" class="block w-full aspect-square rounded-lg sm:rounded-xl bg-slate-100 dark:bg-black/80 border border-slate-200 dark:border-slate-800/60 mb-3 sm:mb-5 overflow-hidden flex items-center justify-center relative shadow-inner">
                            @if($product->image_url)
                                <img src="{{ Storage::disk(App\Models\CompanySetting::getVal('storage_disk', 'public'))->url($product->image_url) }}" alt="{{ $product->title }}" class="w-full h-full object-cover aspect-square group-hover:scale-110 transition-transform duration-700 ease-out">
                                <div class="absolute inset-0 bg-gradient-to-t from-slate-950/20 to-transparent"></div>
                            @else
                                <div class="absolute inset-0 bg-gradient-to-br from-brand-red/5 to-transparent"></div>
                                <div class="w-10 h-10 sm:w-16 sm:h-16 rounded-full bg-brand-red/10 border border-brand-red/20 flex items-center justify-center text-brand-red group-hover:scale-110 group-hover:bg-brand-red group-hover:text-white transition-all duration-500 shadow-sm">
                                    <svg class="w-5 h-5 sm:w-8 sm:h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                                    </svg>
                                </div>
                            @endif
                        </a>

                        <!-- Category badges -->
                        <div class="flex flex-wrap gap-1 sm:gap-1.5 mb-2.5 sm:mb-4">
                            @foreach($product->categories as $c)
                                <span class="px-1.5 sm:px-2.5 py-0.5 rounded text-[8px] sm:text-[9px] font-bold text-white uppercase tracking-wider shadow-sm" style="background-color: {{ $c->color }};">
                                    {{ $c->name }}
                                </span>
                            @endforeach
                        </div>

                        <h3 class="text-xs sm:text-base md:text-lg font-extrabold text-slate-900 dark:text-white group-hover:text-brand-red transition-colors duration-300 leading-snug line-clamp-2">{{ $product->title }}</h3>
                        <p class="text-[11px] sm:text-xs text-slate-655 dark:text-brand-light-grey mt-1.5 sm:mt-2.5 line-clamp-2 sm:line-clamp-3 leading-relaxed">
                            {{ strip_tags($product->description) }}
                        </p>
                    </div>

                    <div class="mt-3 sm:mt-6 pt-2.5 sm:pt-4 border-t border-slate-200 dark:border-slate-800/80 flex justify-end items-center">
                        <a href="{{ route('products.show', $product->slug) }}" class="text-[10px] sm:text-xs font-bold text-slate-800 dark:text-white hover:text-brand-red dark:hover:text-brand-red flex items-center gap-0.5 sm:gap-1 group/btn transition-colors duration-300">
                            <span>Detail Selengkapnya</span>
                            <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4 group-hover/btn:translate-x-1 transition-transform duration-300 text-brand-red" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                        </a>
                    </div>
                </div>
            @empty
                <!-- Fallback content if database is empty -->
                <div class="col-span-2 sm:col-span-2 lg:col-span-3 text-center py-16 sm:py-20 bg-white/35 dark:bg-black/60 backdrop-blur-md rounded-2xl border border-slate-200 dark:border-slate-800/80 p-6 sm:p-8 shadow-xl">
                    <svg class="w-16 h-16 text-brand-red/50 mx-auto mb-4 animate-bounce" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <h3 class="text-xl font-bold text-slate-900 dark:text-white">Belum Ada Produk</h3>
                    <p class="text-xs text-slate-650 dark:text-slate-400 mt-2">Tidak ditemukan produk atau solusi sesuai pencarian atau filter Anda.</p>
                </div>
            @endforelse
        </div>

        <!-- Pagination Section -->
        <div class="mt-12">
            {{ $products->links() }}
        </div>

    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const wrapper = document.getElementById('category-dropdown-wrapper');
    const toggle = document.getElementById('category-dropdown-toggle');
    const panel = document.getElementById('category-dropdown-panel');
    const chevron = document.getElementById('dropdown-chevron');

    // Toggle dropdown panel
    toggle.addEventListener('click', function (e) {
        e.preventDefault();
        panel.classList.toggle('hidden');
        chevron.classList.toggle('rotate-180');
    });

    // Close dropdown when clicking outside
    document.addEventListener('click', function (e) {
        if (!wrapper.contains(e.target)) {
            panel.classList.add('hidden');
            chevron.classList.remove('rotate-180');
        }
    });

    // Arrow button click handling to show subcategories list on the right
    const arrowBtns = document.querySelectorAll('.parent-arrow-btn');
    const defaultMsg = document.getElementById('subcat-default-msg');
    const panels = document.querySelectorAll('.subcat-list-panel');

    function showSubcategories(parentSlug) {
        // Hide default message
        if (defaultMsg) defaultMsg.classList.add('hidden');
        
        // Hide all panels
        panels.forEach(p => p.classList.add('hidden'));

        // Show matching panel
        const targetPanel = document.getElementById('subcat-list-' + parentSlug);
        if (targetPanel) {
            targetPanel.classList.remove('hidden');
        }

        // Highlight parent row
        document.querySelectorAll('.parent-category-item').forEach(item => {
            if (item.getAttribute('data-parent-slug') === parentSlug) {
                item.classList.add('bg-slate-100', 'dark:bg-neutral-600/40');
            } else {
                item.classList.remove('bg-slate-100', 'dark:bg-neutral-600/40');
            }
        });
    }

    arrowBtns.forEach(btn => {
        btn.addEventListener('click', function (e) {
            e.preventDefault();
            e.stopPropagation();
            const parentSlug = this.getAttribute('data-parent-slug');
            showSubcategories(parentSlug);
        });
    });

    // Auto-open active parent category list on load
    const activeItem = document.querySelector('.parent-category-item.bg-brand-red\\/5');
    if (activeItem) {
        const activeSlug = activeItem.getAttribute('data-parent-slug');
        showSubcategories(activeSlug);
    } else {
        // Check if there is an active subcategory list panel to open
        const activeSubPanel = document.querySelector('.subcat-list-panel a.text-brand-red');
        if (activeSubPanel) {
            const parentPanel = activeSubPanel.closest('.subcat-list-panel');
            if (parentPanel) {
                const panelId = parentPanel.id;
                const parentSlug = panelId.replace('subcat-list-', '');
                showSubcategories(parentSlug);
            }
        }
    }
});
</script>
@endsection
