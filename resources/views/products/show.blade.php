@extends('layouts.app')

@section('title', $product->title)

@section('content')
<section class="py-20 relative bg-grid-pattern dark:bg-grid-pattern bg-grid-pattern-light">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Back button link -->
        <a href="{{ route('products.index') }}" class="inline-flex items-center gap-2 text-xs font-semibold text-brand-red hover:text-brand-red-dark transition uppercase tracking-wider mb-8">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            <span>Kembali ke Katalog</span>
        </a>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">
            <!-- Left Column: Product Visuals -->
            <div class="col-span-1 lg:col-span-5">
                <div class="rounded-2xl glass-card-light dark:glass-card border border-slate-200 dark:border-slate-800/80 p-4 shadow-xl flex items-center justify-center overflow-hidden">
                    <div class="w-full h-80 rounded-xl bg-slate-100 dark:bg-slate-900/60 overflow-hidden flex items-center justify-center border border-slate-200 dark:border-slate-800/50">
                        @if($product->image_url)
                            <img src="{{ Storage::disk(App\Models\CompanySetting::getVal('storage_disk', 'public'))->url($product->image_url) }}" alt="{{ $product->title }}" class="w-full h-full object-cover">
                        @else
                            <svg class="w-24 h-24 text-brand-red/40" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                            </svg>
                        @endif
                    </div>
                </div>

                <!-- Safe Cloud Shield Notice -->
                <div class="mt-6 p-5 rounded-xl border border-slate-200 dark:border-slate-800/80 bg-slate-100 dark:bg-brand-black/40 glass-card-light dark:glass-card">
                    <div class="flex gap-3">
                        <svg class="w-5 h-5 text-brand-red shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                        <div>
                            <h4 class="text-xs font-bold text-black dark:text-white uppercase">Cloud storage shield active</h4>
                            <p class="text-[10px] text-black dark:text-brand-light-grey mt-1">
                                File gambar dan spesifikasi teknis produk ini dilayani dari CDN Cloud Storage aman yang terisolasi sepenuhnya dari server operasional utama PT ARK.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column: Product Details -->
            <div class="col-span-1 lg:col-span-7">
                <div class="glass-card-light dark:glass-card rounded-2xl border border-slate-200 dark:border-slate-800/80 p-8 sm:p-12 shadow-xl">
                    <span class="text-xs font-bold tracking-widest text-brand-red uppercase">Detail Solusi ITS</span>
                    <h1 class="text-3xl sm:text-4xl font-extrabold text-black dark:text-white mt-2 uppercase">{{ $product->title }}</h1>
                    
                    <div class="mt-8 border-t border-slate-200 dark:border-slate-800/50 pt-8">
                        <h3 class="text-lg font-bold text-black dark:text-white mb-3">Deskripsi Produk</h3>
                        <div class="text-sm text-slate-600 dark:text-brand-light-grey leading-relaxed space-y-4">
                            {!! nl2br(e($product->description)) !!}
                        </div>
                    </div>

                    @if(count($product->features_array) > 0)
                        <div class="mt-8 border-t border-slate-200 dark:border-slate-800/50 pt-8">
                            <h3 class="text-lg font-bold text-black dark:text-white mb-4">Fitur Utama & Spesifikasi</h3>
                            <ul class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                @foreach($product->features_array as $feature)
                                    <li class="flex items-start gap-2.5 text-xs text-black dark:text-brand-light-grey">
                                        <svg class="w-4.5 h-4.5 text-brand-red shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                        <span>{{ $feature }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="mt-10 pt-8 border-t border-slate-200 dark:border-slate-800/50 flex flex-wrap gap-4">
                        <a href="{{ route('contact') }}" class="px-6 py-3 rounded-lg bg-brand-red hover:bg-brand-red-dark text-white text-xs font-bold uppercase tracking-wider transition glow-red-hover flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
                            <span>Ajukan Penawaran / Kemitraan</span>
                        </a>
                        <a href="https://marktel.co.id/" target="_blank" class="px-6 py-3 rounded-lg border border-slate-300 dark:border-slate-800 hover:border-brand-red text-slate-800 dark:text-slate-300 hover:text-brand-red text-xs font-bold uppercase tracking-wider transition">
                            Kunjungi PT Marktel
                        </a>
                    </div>
                </div>
            </div>
        </div>

    </div>
</section>
@endsection
