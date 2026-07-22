@extends('layouts.app')

@section('title', 'Tentang Kami')

@section('content')
    <section class="py-20 relative bg-grid-pattern dark:bg-grid-pattern bg-grid-pattern-light">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- Breadcrumb / Header -->
            <div class="text-left mb-12 reveal">
                <span class="text-brand-red font-bold text-sm tracking-wider uppercase">Profil Perusahaan</span>
                <h1
                    class="text-4xl font-extrabold tracking-tight mt-2 text-black dark:text-slate-100 uppercase section-title-line">
                    TENTANG PT ANDALAN REKA KARYA</h1>
                <p class="text-xs text-black dark:text-brand-light-grey mt-2">Anak Perusahaan dari PT Marktel</p>
            </div>

            <!-- 1. Sambutan Direktur Utama - Featured Hero Card -->
            <div class="mb-16 reveal">
                <div class="glass-card-light dark:glass-card rounded-2xl border border-slate-200 dark:border-slate-800/60 p-8 sm:p-10 shadow-2xl relative overflow-hidden card-gradient-border">
                    <div class="absolute -top-16 -right-16 w-32 h-32 bg-brand-red/10 rounded-full blur-3xl"></div>
                    <div class="absolute -bottom-16 -left-16 w-32 h-32 bg-brand-red/10 rounded-full blur-3xl"></div>

                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                        <!-- Left Column: Director Photo Slot & Title -->
                        <div class="lg:col-span-4 flex flex-col items-center justify-center text-center">
                            <div class="relative group">
                                <div class="absolute -inset-1 bg-gradient-to-r from-brand-red via-red-500 to-brand-red rounded-2xl blur opacity-30 group-hover:opacity-60 transition duration-500"></div>
                                <div class="relative w-44 h-56 sm:w-48 sm:h-60 rounded-2xl overflow-hidden bg-slate-100 dark:bg-slate-800 border-2 border-brand-red/30 shadow-xl flex flex-col items-center justify-center">
                                    <img src="{{ asset('images/director.jpg') }}" 
                                         onerror="this.onerror=null; this.classList.add('hidden'); this.nextElementSibling.classList.remove('hidden');" 
                                         alt="Foto Direktur Utama PT ARK" 
                                         class="w-full h-full object-cover object-top">
                                    
                                    <!-- Fallback photo slot placeholder if image not uploaded yet -->
                                    <div class="hidden flex flex-col items-center justify-center p-6 text-center w-full h-full bg-slate-200/60 dark:bg-slate-800/70 backdrop-blur-sm">
                                        <div class="w-20 h-20 rounded-full bg-brand-red/15 border-2 border-brand-red/40 flex items-center justify-center text-brand-red mb-3 shadow-inner">
                                            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                            </svg>
                                        </div>
                                        <span class="text-[11px] uppercase font-bold text-slate-600 dark:text-slate-300 tracking-wider">Foto Direktur</span>
                                        <span class="text-[9px] text-slate-400 dark:text-slate-500 mt-1">images/director.jpg</span>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-4 text-center">
                                <h3 class="font-extrabold text-lg text-black dark:text-slate-100" data-i18n="about.director">Sambutan Direktur</h3>
                                <div class="mt-1">
                                    <span class="inline-block px-3 py-1 rounded-full text-xs font-bold bg-brand-red/10 text-brand-red border border-brand-red/20 uppercase tracking-wider" data-i18n="about.directorName">
                                        Direktur Utama
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- Right Column: Greeting Message -->
                        <div class="lg:col-span-8 space-y-4">
                            <div class="flex items-center gap-3 mb-2">
                                <span class="w-10 h-1 bg-brand-red rounded-full"></span>
                                <span class="text-brand-red font-bold text-xs uppercase tracking-widest">Pesan Kepemimpinan</span>
                            </div>

                            <div class="relative pl-6 sm:pl-8 border-l-4 border-brand-red/40 space-y-4">
                                <p class="text-sm sm:text-base text-black dark:text-slate-200 leading-relaxed italic font-normal">
                                    "Selamat datang di PT Andalan Reka Karya. Sebagai anak perusahaan dari PT Marktel, kami berkomitmen untuk menghadirkan solusi Intelligent Transportation System (ITS) terdepan di Indonesia. Dengan dukungan teknologi dan pengalaman puluhan tahun dari PT Marktel, kami siap membantu transformasi transportasi nasional menuju sistem yang lebih cerdas, aman, dan efisien."
                                </p>
                                <p class="text-sm sm:text-base text-black dark:text-slate-200 leading-relaxed italic font-normal">
                                    "Kami percaya bahwa teknologi transportasi pintar bukan hanya tentang perangkat keras dan perangkat lunak, tetapi tentang menciptakan ekosistem mobilitas yang meningkatkan kualitas hidup masyarakat Indonesia. Bersama stakeholder dan mitra kami, kami terus berinovasi untuk masa depan transportasi yang lebih baik."
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 2. Main Content Grid: Visi & Misi + Sejarah & Kemitraan -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                
                <!-- Left Column: Visi & Misi (5 Cols) -->
                <div class="col-span-1 lg:col-span-5 space-y-6 reveal-left">
                    <div class="glass-card-light dark:glass-card rounded-2xl border border-slate-200 dark:border-slate-800/60 p-8 shadow-xl relative overflow-hidden card-gradient-border">
                        <div class="absolute -top-12 -right-12 w-24 h-24 bg-brand-red/10 rounded-full blur-2xl"></div>

                        <!-- Visi Section -->
                        <div class="mb-8">
                            <div class="flex items-center gap-3 mb-3">
                                <div class="p-2 rounded-lg bg-brand-red/10 text-brand-red border border-brand-red/20">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                    </svg>
                                </div>
                                <h3 class="text-xl font-bold text-black dark:text-slate-100 uppercase tracking-wide" data-i18n="about.vision">Visi</h3>
                            </div>
                            <div class="p-4 rounded-xl bg-slate-50/80 dark:bg-slate-800/40 border border-slate-200/80 dark:border-slate-700/50">
                                <p class="text-xs sm:text-sm text-black dark:text-brand-light-grey leading-relaxed font-medium">
                                    Menjadi perusahaan produsen barang dan jasa di bidang “Elektronika Profesional” dengan kemampuan R&D sebagai “Core Competencies”.
                                </p>
                            </div>
                        </div>

                        <!-- Misi Section -->
                        <div>
                            <div class="flex items-center gap-3 mb-4">
                                <div class="p-2 rounded-lg bg-brand-red/10 text-brand-red border border-brand-red/20">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                                    </svg>
                                </div>
                                <h3 class="text-xl font-bold text-black dark:text-slate-100 uppercase tracking-wide" data-i18n="about.mission">Misi</h3>
                            </div>
                            
                            <div class="space-y-3">
                                <div class="flex items-start gap-3 p-3.5 rounded-xl bg-slate-50/80 dark:bg-slate-800/40 border border-slate-200/80 dark:border-slate-700/50 transition-all hover:border-brand-red/40">
                                    <span class="w-6 h-6 rounded-full bg-brand-red/10 border border-brand-red/30 text-brand-red text-xs font-bold flex items-center justify-center shrink-0 mt-0.5">1</span>
                                    <p class="text-xs text-black dark:text-brand-light-grey leading-relaxed">
                                        Memberikan sumbangsihnya di dalam kegiatan penyediaan barang dan jasa yang berbasis teknologi dalam kaitannya dengan kegiatan “Pelayanan Masyarakat”.
                                    </p>
                                </div>
                                <div class="flex items-start gap-3 p-3.5 rounded-xl bg-slate-50/80 dark:bg-slate-800/40 border border-slate-200/80 dark:border-slate-700/50 transition-all hover:border-brand-red/40">
                                    <span class="w-6 h-6 rounded-full bg-brand-red/10 border border-brand-red/30 text-brand-red text-xs font-bold flex items-center justify-center shrink-0 mt-0.5">2</span>
                                    <p class="text-xs text-black dark:text-brand-light-grey leading-relaxed">
                                        Memberikan kesempatan kepada SDM yang cakap dibidangnya untuk mengembangkan kemampuan rancang bangun sesuai dengan tuntutan teknologi dan perkembangan pasar.
                                    </p>
                                </div>
                                <div class="flex items-start gap-3 p-3.5 rounded-xl bg-slate-50/80 dark:bg-slate-800/40 border border-slate-200/80 dark:border-slate-700/50 transition-all hover:border-brand-red/40">
                                    <span class="w-6 h-6 rounded-full bg-brand-red/10 border border-brand-red/30 text-brand-red text-xs font-bold flex items-center justify-center shrink-0 mt-0.5">3</span>
                                    <p class="text-xs text-black dark:text-brand-light-grey leading-relaxed">
                                        Menjadi perusahaan yang dapat memberikan kesejahteraan hidup yang layak bagi SDM dan Keluarganya.
                                    </p>
                                </div>
                                <div class="flex items-start gap-3 p-3.5 rounded-xl bg-slate-50/80 dark:bg-slate-800/40 border border-slate-200/80 dark:border-slate-700/50 transition-all hover:border-brand-red/40">
                                    <span class="w-6 h-6 rounded-full bg-brand-red/10 border border-brand-red/30 text-brand-red text-xs font-bold flex items-center justify-center shrink-0 mt-0.5">4</span>
                                    <p class="text-xs text-black dark:text-brand-light-grey leading-relaxed">
                                        Menjadi perusahaan yang profesional dibidangnya dengan menghasilkan produk dan jasa yang “reliable” dan memberikan manfaat jangka panjang bagi semua pihak yang terkait.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Column: Sejarah & Kemitraan (7 Cols) -->
                <div class="col-span-1 lg:col-span-7 space-y-6 reveal-right">
                    <div class="glass-card-light dark:glass-card rounded-2xl border border-slate-200 dark:border-slate-800/60 p-8 shadow-xl card-gradient-border relative overflow-hidden">
                        <div class="flex items-center gap-3 mb-6">
                            <div class="p-2 rounded-lg bg-brand-red/10 text-brand-red border border-brand-red/20">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <h2 class="text-2xl font-bold text-black dark:text-slate-100 uppercase tracking-wide" data-i18n="about.history">Sejarah & Kemitraan</h2>
                        </div>

                        <div class="space-y-4 text-xs sm:text-sm text-black dark:text-brand-light-grey leading-relaxed">
                            <p>
                                Bermula dari kegiatan riset di Laboratorium Elektronika Institut Teknologi Bandung yang dilakukan oleh sekelompok pengajar dari Institut tersebut, yang layak ditindaklanjuti dengan mewujudkan hasil riset tersebut menjadi produk-produk teknologi yang dapat dipertanggungjawabkan. Maka pada tanggal <strong class="text-brand-red dark:text-slate-200">15 Mei 1973</strong> didirikan perusahaan perseroan di Bandung, dengan nama <strong class="text-black dark:text-slate-200">PT. Telnic Industries</strong>, yang bergerak di bidang bisnis Elektronika Profesional (Customized Product) yang membuat hardware dan software produk-produk Signalling, Perangkat Telekomunikasi, Sistem Informasi, baik dalam bentuk produk satuan dan atau produk jaringan yang terintegrasi.
                            </p>
                            <p>
                                Sejalan dengan upaya pemenuhan kebutuhan pasar yang ada, <strong class="text-black dark:text-slate-200">PT. Telnic Industries</strong> memberi kesempatan kepada tenaga terdidik untuk mengembangkan keahliannya masing-masing dalam kegiatan riset dan pengembangan (R&D), yang kemudian melahirkan tenaga-tenaga ahli yang handal dan banyak berperan menentukan keberadaan <strong class="text-black dark:text-slate-200">PT. Telnic Industries</strong> selama itu.
                            </p>
                            <p>
                                Perkembangan teknologi dan tumbuhnya permintaan pasar akan produk teknologi, menjadi pertimbangan dan menjadi tuntutan akan penguasaan teknologi sedemikian rupa sehingga kemudian tidak dapat dipenuhi oleh <strong class="text-black dark:text-slate-200">PT. Telnic Industries</strong> dengan sumber dayanya yang terbatas. Namun dengan berbekal pengalaman dan penguasaan teknologi yang cukup memadai maka para senior engineer bersemangat untuk maju terus dan bahkan mampu bersaing dengan produk-produk import.
                            </p>
                            <div class="p-4 rounded-xl bg-brand-red/5 border-l-4 border-brand-red text-black dark:text-slate-200 mt-2">
                                <p class="font-medium">
                                    Untuk mengatasi keterbatasan sumber daya perusahaan tersebut, maka para Senior Engineer mengambil inisiatif untuk bergabung dan mendirikan perusahaan perseroan yang berkedudukan di Bandung, dengan nama <strong class="text-brand-red">PT. Manunggaling Rizki Karyatama Telnics (MARKTEL)</strong> dengan mendapat dukungan permodalan dan management dari <strong>PT. Batavia International Ventura</strong>, Jakarta dan BRI-Syariah.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <!-- 3. Company History Timeline -->
            <div class="mt-20">
                <div class="text-center max-w-3xl mx-auto mb-16 reveal">
                    <span class="text-brand-red font-bold text-sm tracking-wider uppercase">Our Journey</span>
                    <h2 class="text-3xl sm:text-4xl font-extrabold tracking-tight mt-3 text-black dark:text-slate-100 uppercase section-title-line"
                        data-i18n="about.timeline">Sejarah Perusahaan</h2>
                </div>

                <div class="relative">
                    <!-- Timeline Line with dynamic colors -->
                    <div
                        class="absolute left-1/2 transform -translate-x-1/2 h-full w-[2px] bg-gradient-to-b from-brand-red via-brand-red/30 to-brand-red hidden md:block">
                    </div>

                    <!-- Timeline Items -->
                    <div class="space-y-16">
                        <!-- 2023 (Left Card) -->
                        <div class="flex flex-col md:flex-row items-center gap-8 reveal-left">
                            <div class="flex-1 text-left md:text-right md:pr-8">
                                <div
                                    class="glass-card-light dark:glass-card rounded-2xl border border-slate-200 dark:border-slate-800/50 p-6 shadow-md hover:shadow-xl hover:scale-[1.02] transition-all duration-300 card-gradient-border">
                                    <span class="text-3xl font-black text-brand-red">2023</span>
                                    <h3 class="text-lg font-bold text-black dark:text-slate-100 mt-2">Pendirian PT Andalan
                                        Reka Karya</h3>
                                    <p class="text-xs text-slate-655 dark:text-brand-light-grey mt-2 leading-relaxed">
                                        PT ARK didirikan sebagai anak perusahaan PT MARKTEL yang berdiri pada 9 November
                                        2023</p>
                                </div>
                            </div>
                            <div
                                class="w-6 h-6 rounded-full bg-brand-red border-4 border-slate-50 dark:border-brand-black z-10 hidden md:flex items-center justify-center shadow-lg shadow-brand-red/30">
                                <div class="w-1.5 h-1.5 rounded-full bg-white"></div>
                            </div>
                            <div class="flex-1 md:pl-8 hidden md:block"></div>
                        </div>

                        <!-- 2024 (Right Card) -->
                        <div class="flex flex-col md:flex-row items-center gap-8 reveal-right">
                            <div class="flex-1 md:pr-8 hidden md:block"></div>
                            <div
                                class="w-6 h-6 rounded-full bg-brand-red border-4 border-slate-50 dark:border-brand-black z-10 hidden md:flex items-center justify-center shadow-lg shadow-brand-red/30">
                                <div class="w-1.5 h-1.5 rounded-full bg-white"></div>
                            </div>
                            <div class="flex-1 md:pl-8 text-left">
                                <div
                                    class="glass-card-light dark:glass-card rounded-2xl border border-slate-200 dark:border-slate-800/50 p-6 shadow-md hover:shadow-xl hover:scale-[1.02] transition-all duration-300 card-gradient-border">
                                    <span class="text-3xl font-black text-brand-red">2024</span>
                                    <h3 class="text-lg font-bold text-black dark:text-slate-100 mt-2">Sertifikasi ISO</h3>
                                    <p class="text-xs text-slate-655 dark:text-brand-light-grey mt-2 leading-relaxed">
                                        Perusahaan telah tersertifikasi ISO 9001:2015, standar internasional Sistem
                                        Manajemen Mutu yang menjadi bukti komitmen kami terhadap kualitas, kepuasan
                                        pelanggan, dan perbaikan berkelanjutan.</p>
                                    <h3 class="text-lg font-bold text-black dark:text-slate-100 mt-2">Memperoleh 20 paket
                                        pekerjaan di 8 client</h3>
                                    <p class="text-xs text-slate-655 dark:text-brand-light-grey mt-2 leading-relaxed">
                                        1 Balai Pengelola Transportasi Darat (BPTD) <br>
                                        5 Dinas Perhubungan Kabupaten/Kota <br>
                                        1 Kementerian Perhubungan <br>
                                        PT KIW
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- 2025 (Left Card) -->
                        <div class="flex flex-col md:flex-row items-center gap-8 reveal-left">
                            <div class="flex-1 text-left md:text-right md:pr-8">
                                <div
                                    class="glass-card-light dark:glass-card rounded-2xl border border-slate-200 dark:border-slate-800/50 p-6 shadow-md hover:shadow-xl hover:scale-[1.02] transition-all duration-300 card-gradient-border">
                                    <span class="text-3xl font-black text-brand-red">2025</span>
                                    <h3 class="text-lg font-bold text-black dark:text-slate-100 mt-2">Memperoleh 11 klien
                                        dan 30 paket pekerjaan
                                    </h3>
                                    <p class="text-xs text-slate-655 dark:text-brand-light-grey mt-2 leading-relaxed">
                                        4 Balai Pengelola Transportasi Darat (BPTD) <br>
                                        6 Dinas Perhubungan Kabupaten/Kota <br>
                                        1 Dinas Perhubungan Provinsi <br>
                                    </p>
                                </div>
                            </div>
                            <div
                                class="w-6 h-6 rounded-full bg-brand-red border-4 border-slate-50 dark:border-brand-black z-10 hidden md:flex items-center justify-center shadow-lg shadow-brand-red/30">
                                <div class="w-1.5 h-1.5 rounded-full bg-white"></div>
                            </div>
                            <div class="flex-1 md:pl-8 hidden md:block"></div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>
@endsection