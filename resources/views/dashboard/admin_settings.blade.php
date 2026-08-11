@extends('layouts.admin')

@section('title', 'Panel Admin - Pengaturan')

@section('content')
<section class="py-6 sm:py-12 relative bg-grid-pattern dark:bg-grid-pattern bg-grid-pattern-light">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 sm:gap-8">
            
            <!-- Left Sidebar Navigation -->
            <div class="col-span-1 lg:col-span-3">
                @include('dashboard.partials.sidebar')
            </div>

            <!-- Right Main Panel: Settings Form -->
            <div class="col-span-1 lg:col-span-9 space-y-6 sm:space-y-8 animate-fade-in-up">
                
                <div>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 dark:text-slate-100 uppercase">Pengaturan Website</h2>
                    <p class="text-xs text-slate-600 dark:text-brand-light-grey">Sesuaikan parameter profil perusahaan, media homepage, dan proteksi cloud storage</p>
                </div>

                <form method="POST" action="{{ route('admin.settings.update') }}" class="space-y-6 text-xs text-slate-700 dark:text-brand-light-grey">
                    @csrf

                    <!-- Cloud Shield settings Card -->
                    <div class="glass-card dark:glass-card glass-card-light rounded-xl border border-slate-800/80 p-6 bg-black/35 shadow-lg relative overflow-hidden">
                        <div class="absolute -top-12 -right-12 w-24 h-24 bg-brand-red/10 rounded-full blur-2xl"></div>
                        <h3 class="text-lg font-bold text-slate-800 dark:text-slate-100 mb-4 border-b border-slate-300 dark:border-slate-800/50 pb-2 uppercase flex items-center gap-2">
                            <svg class="w-5 h-5 text-brand-red" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                            <span>Proteksi File & Penyimpanan Cloud</span>
                        </h3>
                        
                        <div class="space-y-4">
                            <div>
                                <label class="block font-bold uppercase text-slate-700 dark:text-slate-350 tracking-wider mb-2">Driver Penyimpanan (Storage Driver) *</label>
                                <select name="storage_disk" class="w-full px-4 py-2.5 rounded-lg glass-input text-sm bg-slate-900 focus:outline-none focus:border-brand-red" onchange="toggleAwsFields(this.value)">
                                    <option value="public" {{ $settings['storage_disk'] === 'public' ? 'selected' : '' }}>Local Storage (Lokal Server - folder public/storage)</option>
                                    <option value="s3" {{ $settings['storage_disk'] === 's3' ? 'selected' : '' }}>Cloud Storage (Amazon S3 / Google Cloud / Cloudinary)</option>
                                </select>
                                <span class="text-[10px] text-slate-500 dark:text-brand-light-grey mt-1 block">Rekomendasi: Gunakan **Cloud Storage** di produksi untuk mencegah modifikasi file pada server lokal oleh hacker (*shell upload restriction*).</span>
                            </div>

                            <div id="aws-fields" class="{{ $settings['storage_disk'] === 's3' ? '' : 'hidden' }} space-y-4 pt-2 border-t border-slate-300 dark:border-slate-800/50">
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block font-bold uppercase text-slate-700 dark:text-slate-350 tracking-wider mb-1">Nama Cloud Bucket Name (AWS_BUCKET)</label>
                                        <input type="text" name="aws_bucket" value="{{ $settings['aws_bucket'] }}" class="w-full px-4 py-2.5 rounded-lg glass-input text-sm focus:outline-none focus:border-brand-red">
                                    </div>
                                    <div>
                                        <label class="block font-bold uppercase text-slate-700 dark:text-slate-350 tracking-wider mb-1">Cloud Region (AWS_DEFAULT_REGION)</label>
                                        <input type="text" name="aws_region" value="{{ $settings['aws_region'] }}" placeholder="ap-southeast-3 (Jakarta)" class="w-full px-4 py-2.5 rounded-lg glass-input text-sm focus:outline-none focus:border-brand-red">
                                    </div>
                                </div>
                                <div class="p-3 bg-brand-red/5 border border-brand-red/20 rounded-lg text-[10px] leading-relaxed text-brand-red">
                                    <strong>Catatan:</strong> Pastikan Anda telah memasukkan `AWS_ACCESS_KEY_ID` dan `AWS_SECRET_ACCESS_KEY` yang valid di berkas `.env` server Anda agar integrasi berjalan lancar.
                                </div>
                            </div>
                        </div>
                    <!-- Produk Pilihan Katalog Beranda -->
                    <div class="glass-card dark:glass-card glass-card-light rounded-xl border border-slate-800/80 p-6 bg-black/35 shadow-lg relative overflow-hidden">
                        <div class="absolute -top-12 -right-12 w-24 h-24 bg-brand-red/10 rounded-full blur-2xl"></div>
                        <h3 class="text-lg font-bold text-slate-800 dark:text-slate-100 mb-2 border-b border-slate-300 dark:border-slate-800/50 pb-2 uppercase flex items-center gap-2">
                            <svg class="w-5 h-5 text-brand-red" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                            <span>Produk Pilihan Katalog Beranda</span>
                        </h3>
                        <p class="text-xs text-slate-400 mb-4">Pilih produk yang ingin ditampilkan di 3 posisi kartu **Katalog Pilihan / Solusi Utama Kami** pada Beranda.</p>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <!-- Slot 1 -->
                            <div>
                                <label class="block font-bold uppercase text-brand-red tracking-wider mb-1.5 flex items-center gap-1">
                                    <span class="w-5 h-5 rounded-full bg-brand-red/20 text-brand-red text-[11px] flex items-center justify-center font-black">1</span>
                                    <span>Produk Slot 1 (Kiri)</span>
                                </label>
                                <select name="home_featured_product_1" class="w-full px-3 py-2.5 rounded-lg glass-input text-xs bg-slate-900 focus:outline-none focus:border-brand-red">
                                    <option value="">-- Otomatis (Terbaru) --</option>
                                    @foreach($allProducts as $p)
                                        <option value="{{ $p->id }}" {{ (string)($settings['home_featured_product_1'] ?? '') === (string)$p->id ? 'selected' : '' }}>
                                            {{ $p->title }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Slot 2 -->
                            <div>
                                <label class="block font-bold uppercase text-brand-red tracking-wider mb-1.5 flex items-center gap-1">
                                    <span class="w-5 h-5 rounded-full bg-brand-red/20 text-brand-red text-[11px] flex items-center justify-center font-black">2</span>
                                    <span>Produk Slot 2 (Tengah)</span>
                                </label>
                                <select name="home_featured_product_2" class="w-full px-3 py-2.5 rounded-lg glass-input text-xs bg-slate-900 focus:outline-none focus:border-brand-red">
                                    <option value="">-- Otomatis (Terbaru) --</option>
                                    @foreach($allProducts as $p)
                                        <option value="{{ $p->id }}" {{ (string)($settings['home_featured_product_2'] ?? '') === (string)$p->id ? 'selected' : '' }}>
                                            {{ $p->title }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Slot 3 -->
                            <div>
                                <label class="block font-bold uppercase text-brand-red tracking-wider mb-1.5 flex items-center gap-1">
                                    <span class="w-5 h-5 rounded-full bg-brand-red/20 text-brand-red text-[11px] flex items-center justify-center font-black">3</span>
                                    <span>Produk Slot 3 (Kanan)</span>
                                </label>
                                <select name="home_featured_product_3" class="w-full px-3 py-2.5 rounded-lg glass-input text-xs bg-slate-900 focus:outline-none focus:border-brand-red">
                                    <option value="">-- Otomatis (Terbaru) --</option>
                                    @foreach($allProducts as $p)
                                        <option value="{{ $p->id }}" {{ (string)($settings['home_featured_product_3'] ?? '') === (string)$p->id ? 'selected' : '' }}>
                                            {{ $p->title }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Profil Perusahaan & Homepage Details -->
                    <div class="glass-card dark:glass-card glass-card-light rounded-xl border border-slate-800/80 p-6 bg-black/35 shadow-lg">
                        <h3 class="text-lg font-bold text-slate-800 dark:text-slate-100 mb-4 border-b border-slate-300 dark:border-slate-800/50 pb-2 uppercase">Profil Perusahaan & Landing Page</h3>
                        
                        <div class="space-y-4">
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                                <div>
                                    <label class="block font-bold uppercase text-slate-700 dark:text-slate-350 tracking-wider mb-1">Jargon Utama (Tagline Homepage)</label>
                                    <input type="text" name="tagline" value="{{ $settings['tagline'] }}" class="w-full px-4 py-2.5 rounded-lg glass-input text-sm focus:outline-none focus:border-brand-red">
                                </div>
                                <div>
                                    <label class="block font-bold uppercase text-slate-700 dark:text-slate-350 tracking-wider mb-1">Video Latar Belakang Hero (URL MP4)</label>
                                    <input type="url" name="hero_video_url" value="{{ $settings['hero_video_url'] }}" class="w-full px-4 py-2.5 rounded-lg glass-input text-sm focus:outline-none focus:border-brand-red">
                                </div>
                            </div>

                            <div>
                                <label class="block font-bold uppercase text-slate-700 dark:text-slate-350 tracking-wider mb-1">Deskripsi Singkat Homepage</label>
                                <textarea name="company_description" rows="3" class="w-full px-4 py-2.5 rounded-lg glass-input text-sm focus:outline-none focus:border-brand-red">{{ $settings['company_description'] }}</textarea>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                                <div>
                                    <label class="block font-bold uppercase text-slate-700 dark:text-slate-350 tracking-wider mb-1">Alamat Kontak</label>
                                    <input type="text" name="address" value="{{ $settings['address'] }}" class="w-full px-4 py-2.5 rounded-lg glass-input text-sm focus:outline-none focus:border-brand-red">
                                </div>
                                <div>
                                    <label class="block font-bold uppercase text-slate-700 dark:text-slate-350 tracking-wider mb-1">Email Kontak</label>
                                    <input type="email" name="email" value="{{ $settings['email'] }}" class="w-full px-4 py-2.5 rounded-lg glass-input text-sm focus:outline-none focus:border-brand-red">
                                </div>
                                <div>
                                    <label class="block font-bold uppercase text-slate-700 dark:text-slate-350 tracking-wider mb-1">Nomor Telepon Kontak</label>
                                    <input type="text" name="phone" value="{{ $settings['phone'] }}" class="w-full px-4 py-2.5 rounded-lg glass-input text-sm focus:outline-none focus:border-brand-red">
                                </div>
                            </div>

                            <div>
                                <label class="block font-bold uppercase text-slate-700 dark:text-slate-350 tracking-wider mb-1">Sejarah Detail (Halaman About)</label>
                                <textarea name="about_text" rows="4" class="w-full px-4 py-2.5 rounded-lg glass-input text-sm focus:outline-none focus:border-brand-red">{{ $settings['about_text'] }}</textarea>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label class="block font-bold uppercase text-slate-700 dark:text-slate-350 tracking-wider mb-1">Visi Perusahaan</label>
                                    <textarea name="vision" rows="3" class="w-full px-4 py-2.5 rounded-lg glass-input text-sm focus:outline-none focus:border-brand-red">{{ $settings['vision'] }}</textarea>
                                </div>
                                <div>
                                    <label class="block font-bold uppercase text-slate-700 dark:text-slate-350 tracking-wider mb-1">Misi Perusahaan</label>
                                    <textarea name="mission" rows="3" class="w-full px-4 py-2.5 rounded-lg glass-input text-sm focus:outline-none focus:border-brand-red">{{ $settings['mission'] }}</textarea>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Submit -->
                    <button type="submit" class="w-full py-3.5 bg-brand-red hover:bg-brand-red-dark text-white rounded-lg font-bold tracking-wide uppercase transition duration-300 shadow-lg glow-red-hover flex items-center justify-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"></path></svg>
                        <span>Simpan Semua Pengaturan</span>
                    </button>
                </form>

            </div>

        </div>
    </div>
</section>

<script>
    function toggleAwsFields(val) {
        const fields = document.getElementById('aws-fields');
        if (val === 's3') {
            fields.classList.remove('hidden');
        } else {
            fields.classList.add('hidden');
        }
    }
</script>
@endsection
