@extends('layouts.app')

@section('title', 'Produk & Solusi')

@section('content')
<section class="py-20 relative bg-grid-pattern dark:bg-grid-pattern bg-grid-pattern-light">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Page Header -->
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6 mb-12">
            <div>
                <span class="text-brand-red font-bold text-sm tracking-wider uppercase">Inovasi Sistem Pintar</span>
                <h1 class="text-4xl font-extrabold tracking-tight mt-2 text-black dark:text-white uppercase">PRODUK & LAYANAN KAMI</h1>
                <p class="text-xs text-black dark:text-brand-light-grey mt-1">Solusi Rekayasa Transportasi Berstandar Nasional</p>
            </div>
            
            <!-- Search Form -->
            <form action="{{ route('products.index') }}" method="GET" class="w-full md:w-auto flex gap-2">
                <div class="relative w-full md:w-80">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari solusi atau produk..." class="w-full px-4 py-3 text-sm rounded-lg glass-input-light dark:glass-input focus:outline-none focus:border-brand-red focus:ring-1 focus:ring-brand-red">
                    <button type="submit" class="absolute right-3 top-3.5 text-black dark:text-brand-light-grey hover:text-black dark:hover:text-white">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </button>
                </div>
                @if(request('search'))
                    <a href="{{ route('products.index') }}" class="px-4 py-3 rounded-lg border border-slate-300 dark:border-slate-800 hover:border-brand-red text-xs font-semibold flex items-center justify-center text-brand-red">Reset</a>
                @endif
            </form>
        </div>

        <!-- Product list grid -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @forelse($products as $product)
                <div class="group relative rounded-xl glass-card-light dark:glass-card border border-slate-200 dark:border-slate-800/80 p-6 flex flex-col justify-between overflow-hidden shadow-lg transition-all duration-300 hover:scale-[1.02] glow-red-hover">
                    <div class="absolute top-0 right-0 w-16 h-16 bg-brand-red/5 rounded-full blur-xl group-hover:bg-brand-red/10 transition-colors"></div>
                    
                    <div>
                        <!-- Image representation -->
                        <div class="w-full h-48 rounded-lg bg-slate-100 dark:bg-slate-900/60 border border-slate-200 dark:border-slate-800/50 mb-6 overflow-hidden flex items-center justify-center">
                            @if($product->image_url)
                                <img src="{{ Storage::disk(App\Models\CompanySetting::getVal('storage_disk', 'public'))->url($product->image_url) }}" alt="{{ $product->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            @else
                                <svg class="w-16 h-16 text-brand-red/55" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                                </svg>
                            @endif
                        </div>

                        <h3 class="text-xl font-bold text-black dark:text-white group-hover:text-brand-red transition-colors">{{ $product->title }}</h3>
                        <p class="text-xs text-slate-600 dark:text-brand-light-grey mt-3 line-clamp-3 leading-relaxed">
                            {{ strip_tags($product->description) }}
                        </p>
                    </div>

                    <div class="mt-6 pt-4 border-t border-slate-200 dark:border-slate-800/50 flex justify-between items-center">
                        <span class="text-[10px] text-brand-red uppercase font-semibold tracking-wider">Cloud Storage Security</span>
                        <a href="{{ route('products.show', $product->slug) }}" class="text-xs font-semibold text-slate-800 dark:text-white hover:text-brand-red dark:hover:text-brand-red flex items-center gap-1 group/btn">
                            <span>Detail Selengkapnya</span>
                            <svg class="w-4 h-4 group-hover/btn:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                        </a>
                    </div>
                </div>
            @empty
                <!-- Fallback content if database is empty -->
                <div class="col-span-3 text-center py-20 glass-card-light dark:glass-card rounded-2xl border border-slate-200 dark:border-slate-800/60 p-8">
                    <svg class="w-16 h-16 text-brand-red mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <h3 class="text-xl font-bold text-black dark:text-white">Belum Ada Produk</h3>
                    <p class="text-xs text-slate-600 dark:text-brand-light-grey mt-2">Tidak ditemukan produk atau solusi sesuai pencarian Anda.</p>
                </div>
            @endforelse
        </div>

        <!-- Pagination Section -->
        <div class="mt-12">
            {{ $products->links() }}
        </div>

    </div>
</section>
@endsection
