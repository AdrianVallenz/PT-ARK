@extends('layouts.app')

@section('title', $product->title)

@section('content')
<section class="py-12 sm:py-20 relative bg-grid-pattern dark:bg-grid-pattern bg-grid-pattern-light dark:bg-brand-black">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Back button link -->
        <a href="{{ route('products.index') }}" class="inline-flex items-center gap-2 text-xs font-semibold text-brand-red hover:text-brand-red-dark transition uppercase tracking-wider mb-6 sm:mb-8">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            <span>Kembali ke Katalog</span>
        </a>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12">
            <!-- Left Column: Product Visuals & Multi-Image Gallery -->
            <div class="col-span-1 lg:col-span-5 space-y-4">
                @php
                    $disk = App\Models\CompanySetting::getVal('storage_disk', 'public');
                    $gallery = $product->gallery_array;
                @endphp
                <div class="rounded-2xl glass-card-light dark:glass-card border border-slate-200 dark:border-slate-800/80 p-3 shadow-xl flex flex-col items-center justify-center overflow-hidden">
                    <div class="w-full aspect-square rounded-xl bg-slate-100 dark:bg-black/80 overflow-hidden flex items-center justify-center border border-slate-200 dark:border-slate-800/60 relative group">
                        @if(!empty($gallery))
                            <img id="main-product-image" src="{{ Storage::disk($disk)->url($gallery[0]) }}" alt="{{ $product->title }}" class="w-full h-full object-cover aspect-square transition-all duration-300">
                            
                            @if(count($gallery) > 1)
                                <!-- Previous Photo Button -->
                                <button type="button" 
                                        onclick="prevSlide()" 
                                        aria-label="Foto Sebelumnya"
                                        class="absolute left-3 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-slate-950/75 hover:bg-brand-red text-white flex items-center justify-center transition-all duration-200 shadow-xl border border-white/20 backdrop-blur-md z-20 hover:scale-110 active:scale-95"
                                        style="transform: translateY(-50%);">
                                    <svg class="w-5 h-5 -ml-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"></path></svg>
                                </button>
                                
                                <!-- Next Photo Button -->
                                <button type="button" 
                                        onclick="nextSlide()" 
                                        aria-label="Foto Selanjutnya"
                                        class="absolute right-3 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-slate-950/75 hover:bg-brand-red text-white flex items-center justify-center transition-all duration-200 shadow-xl border border-white/20 backdrop-blur-md z-20 hover:scale-110 active:scale-95"
                                        style="transform: translateY(-50%);">
                                    <svg class="w-5 h-5 -mr-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"></path></svg>
                                </button>

                                <!-- Photo Count Indicator Badge -->
                                <div class="absolute bottom-3 right-3 px-3 py-1 rounded-full bg-slate-950/80 backdrop-blur-md border border-white/20 text-white text-[11px] font-mono font-bold tracking-wider z-20 shadow-md">
                                    <span id="current-slide-num">1</span> / {{ count($gallery) }}
                                </div>
                            @endif
                        @else
                            <svg class="w-24 h-24 text-brand-red/40" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 01-2-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                            </svg>
                        @endif
                    </div>
                </div>

                <!-- Multi-Image Thumbnails Carousel / Slider -->
                @if(count($gallery) > 1)
                    <div class="p-3 glass-card-light dark:glass-card rounded-xl border border-slate-200 dark:border-slate-800/80">
                        <div class="flex items-center justify-between text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-2">
                            <span>Galeri Foto Produk</span>
                            <span>Maksimal 10 Foto</span>
                        </div>
                        <div class="flex items-center gap-2 overflow-x-auto pb-1 scrollbar-thin">
                            @foreach($gallery as $idx => $img)
                                <button type="button" 
                                        onclick="switchSlide({{ $idx }})" 
                                        class="gallery-thumb gallery-thumb-{{ $idx }} w-14 h-14 rounded-lg overflow-hidden border-2 border-slate-200 dark:border-slate-800 shrink-0 transition-all duration-200 {{ $idx === 0 ? 'border-brand-red scale-105' : '' }}">
                                    <img src="{{ Storage::disk($disk)->url($img) }}" alt="thumb {{ $idx + 1 }}" class="w-full h-full object-cover aspect-square">
                                </button>
                            @endforeach
                        </div>
                    </div>

                    <script>
                        const galleryUrls = @json(array_map(fn($img) => Storage::disk($disk)->url($img), $gallery));
                        let currentSlideIndex = 0;

                        function switchSlide(index) {
                            if (index < 0 || index >= galleryUrls.length) return;
                            currentSlideIndex = index;
                            document.getElementById('main-product-image').src = galleryUrls[index];
                            document.getElementById('current-slide-num').textContent = index + 1;
                            
                            document.querySelectorAll('.gallery-thumb').forEach(el => el.classList.remove('border-brand-red', 'scale-105'));
                            const activeThumb = document.querySelector('.gallery-thumb-' + index);
                            if (activeThumb) {
                                activeThumb.classList.add('border-brand-red', 'scale-105');
                                activeThumb.scrollIntoView({ behavior: 'smooth', inline: 'nearest', block: 'nearest' });
                            }
                        }

                        function nextSlide() {
                            let next = (currentSlideIndex + 1) % galleryUrls.length;
                            switchSlide(next);
                        }

                        function prevSlide() {
                            let prev = (currentSlideIndex - 1 + galleryUrls.length) % galleryUrls.length;
                            switchSlide(prev);
                        }
                    </script>
                @endif


            </div>

            <!-- Right Column: Product Details -->
            <div class="col-span-1 lg:col-span-7">
                <div class="glass-card-light dark:glass-card rounded-2xl border border-slate-200 dark:border-slate-800/80 p-5 sm:p-8 md:p-12 shadow-xl">
                    @php
                        $childCategory = null;
                        foreach ($product->categories as $cat) {
                            if ($cat->parent_id !== null) {
                                $childCategory = $cat;
                                break;
                            }
                        }
                        if (!$childCategory && $product->categories->first()) {
                            $childCategory = $product->categories->first();
                        }
                        $categoryName = $childCategory ? $childCategory->name : 'Solusi ITS';
                    @endphp
                    <span class="text-xs font-bold tracking-widest text-brand-red uppercase">Detail {{ $categoryName }}</span>
                    <h1 class="text-2xl sm:text-3xl md:text-4xl font-extrabold text-black dark:text-white mt-2 uppercase leading-tight">{{ $product->title }}</h1>
                    
                    <div class="mt-6 sm:mt-8 border-t border-slate-200 dark:border-slate-800/80 pt-6 sm:pt-8">
                        <h3 class="text-base sm:text-lg font-bold text-black dark:text-white mb-3">Deskripsi Produk</h3>
                        <div class="text-xs sm:text-sm text-slate-600 dark:text-brand-light-grey leading-relaxed space-y-4">
                            {!! nl2br(e($product->description)) !!}
                        </div>
                    </div>

                    @if(count($product->features_array) > 0)
                        <div class="mt-6 sm:mt-8 border-t border-slate-200 dark:border-slate-800/80 pt-6 sm:pt-8">
                            <h3 class="text-base sm:text-lg font-bold text-black dark:text-white mb-4">Fitur Utama & Spesifikasi</h3>
                            <ul class="grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-4">
                                @foreach($product->features_array as $feature)
                                    <li class="flex items-start gap-2.5 text-xs text-black dark:text-brand-light-grey">
                                        <svg class="w-4.5 h-4.5 text-brand-red shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                        <span>{{ $feature }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="mt-8 sm:mt-10 pt-6 sm:pt-8 border-t border-slate-200 dark:border-slate-800/80 flex flex-col sm:flex-row gap-3 sm:gap-4">
                        <a href="{{ route('contact') }}" class="w-full sm:w-auto px-6 py-3.5 rounded-lg bg-brand-red hover:bg-brand-red-dark text-white text-xs font-bold uppercase tracking-wider transition glow-red-hover flex items-center justify-center gap-2 text-center">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
                            <span>Ajukan Penawaran / Kemitraan</span>
                        </a>
                        <a href="{{ $product->product_url ?? 'https://marktel.co.id/' }}" target="_blank" class="w-full sm:w-auto px-6 py-3.5 rounded-lg border border-slate-300 dark:border-slate-800 hover:border-brand-red text-slate-800 dark:text-slate-300 hover:text-brand-red text-xs font-bold uppercase tracking-wider transition text-center flex items-center justify-center">
                            Lihat Produk
                        </a>
                    </div>
                </div>
            </div>
        </div>

    </div>
</section>
@endsection
