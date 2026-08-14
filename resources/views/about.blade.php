@extends('layouts.app')

@section('title', 'Tentang Kami')

@section('content')
    <section class="py-20 relative bg-grid-pattern dark:bg-grid-pattern bg-grid-pattern-light">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- Breadcrumb / Header -->
            <div class="text-left mb-12 reveal">
                <span class="text-brand-red font-bold text-sm tracking-wider uppercase" data-i18n="about.badge">Profil Perusahaan</span>
                <h1
                    class="text-4xl font-extrabold tracking-tight mt-2 text-black dark:text-slate-100 uppercase section-title-line"
                    data-i18n="about.title">
                    TENTANG PT ANDALAN REKA KARYA</h1>
                <p class="text-xs text-black dark:text-brand-light-grey mt-2" data-i18n="about.subtitle">Anak Perusahaan dari PT Marktel</p>
            </div>

            <!-- 1. Sambutan Direktur Utama - Featured Hero Card -->
            <div class="mb-16 reveal">
                <div class="glass-card-light dark:glass-card rounded-2xl border border-slate-200 dark:border-slate-800/60 p-8 sm:p-10 shadow-2xl relative overflow-hidden card-gradient-border">
                    <div class="absolute -top-16 -right-16 w-32 h-32 bg-brand-red/10 rounded-full blur-3xl"></div>
                    <div class="absolute -bottom-16 -left-16 w-32 h-32 bg-brand-red/10 rounded-full blur-3xl"></div>

                    <div class="space-y-6">
                        <!-- Header -->
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-slate-200 dark:border-slate-800/80 pb-6">
                            <div>
                                <div class="flex items-center gap-2 mb-1">
                                    <span class="w-8 h-1 bg-brand-red rounded-full"></span>
                                    <span class="text-brand-red font-bold text-xs uppercase tracking-widest" data-i18n="about.leadershipBadge">Pesan Kepemimpinan</span>
                                </div>
                                <h2 class="text-2xl sm:text-3xl font-black text-black dark:text-slate-100 uppercase tracking-wide" data-i18n="about.directorWelcome">
                                    Sambutan Direktur
                                </h2>
                            </div>
                            <div>
                                <span class="inline-block px-4 py-1.5 rounded-full text-xs font-bold bg-brand-red/10 text-brand-red border border-brand-red/20 uppercase tracking-wider" data-i18n="about.directorTitle">
                                    Chief Executive Officer
                                </span>
                            </div>
                        </div>

                        <!-- Quote Content -->
                        <div class="relative pl-6 sm:pl-8 border-l-4 border-brand-red space-y-4 py-2">
                            <div class="mb-2 text-brand-red/40">
                                <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z"/>
                                </svg>
                            </div>
                            <p class="text-sm sm:text-base text-black dark:text-slate-200 leading-relaxed italic font-medium" data-i18n="about.directorMessage1">
                                "Selamat datang di PT Andalan Reka Karya. Sebagai anak perusahaan dari PT Marktel, kami berkomitmen untuk menghadirkan solusi Intelligent Transportation System (ITS) terdepan di Indonesia. Dengan dukungan teknologi dan pengalaman puluhan tahun dari PT Marktel, kami siap membantu transformasi transportasi nasional menuju sistem yang lebih cerdas, aman, dan efisien."
                            </p>
                            <p class="text-sm sm:text-base text-black dark:text-slate-200 leading-relaxed italic font-medium" data-i18n="about.directorMessage2">
                                "Kami percaya bahwa teknologi transportasi pintar bukan hanya tentang perangkat keras dan perangkat lunak, tetapi tentang menciptakan ekosistem mobilitas yang meningkatkan kualitas hidup masyarakat Indonesia. Bersama stakeholder dan mitra kami, kami terus berinovasi untuk masa depan transportasi yang lebih baik."
                            </p>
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
                            <div class="p-4 rounded-xl bg-slate-50/80 dark:bg-black/50 border border-slate-200/80 dark:border-slate-700/50">
                                <p class="text-xs sm:text-sm text-black dark:text-brand-light-grey leading-relaxed font-medium" data-i18n="about.visionDesc">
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
                                <div class="flex items-start gap-3 p-3.5 rounded-xl bg-slate-50/80 dark:bg-black/50 border border-slate-200/80 dark:border-slate-700/50 transition-all hover:border-brand-red/40">
                                    <span class="w-6 h-6 rounded-full bg-brand-red/10 border border-brand-red/30 text-brand-red text-xs font-bold flex items-center justify-center shrink-0 mt-0.5">1</span>
                                    <p class="text-xs text-black dark:text-brand-light-grey leading-relaxed" data-i18n="about.mission1">
                                        Memberikan sumbangsihnya di dalam kegiatan penyediaan barang dan jasa yang berbasis teknologi dalam kaitannya dengan kegiatan “Pelayanan Masyarakat”.
                                    </p>
                                </div>
                                <div class="flex items-start gap-3 p-3.5 rounded-xl bg-slate-50/80 dark:bg-black/50 border border-slate-200/80 dark:border-slate-700/50 transition-all hover:border-brand-red/40">
                                    <span class="w-6 h-6 rounded-full bg-brand-red/10 border border-brand-red/30 text-brand-red text-xs font-bold flex items-center justify-center shrink-0 mt-0.5">2</span>
                                    <p class="text-xs text-black dark:text-brand-light-grey leading-relaxed" data-i18n="about.mission2">
                                        Memberikan kesempatan kepada SDM yang cakap dibidangnya untuk mengembangkan kemampuan rancang bangun sesuai dengan tuntutan teknologi dan perkembangan pasar.
                                    </p>
                                </div>
                                <div class="flex items-start gap-3 p-3.5 rounded-xl bg-slate-50/80 dark:bg-black/50 border border-slate-200/80 dark:border-slate-700/50 transition-all hover:border-brand-red/40">
                                    <span class="w-6 h-6 rounded-full bg-brand-red/10 border border-brand-red/30 text-brand-red text-xs font-bold flex items-center justify-center shrink-0 mt-0.5">3</span>
                                    <p class="text-xs text-black dark:text-brand-light-grey leading-relaxed" data-i18n="about.mission3">
                                        Menjadi perusahaan yang dapat memberikan kesejahteraan hidup yang layak bagi SDM dan Keluarganya.
                                    </p>
                                </div>
                                <div class="flex items-start gap-3 p-3.5 rounded-xl bg-slate-50/80 dark:bg-black/50 border border-slate-200/80 dark:border-slate-700/50 transition-all hover:border-brand-red/40">
                                    <span class="w-6 h-6 rounded-full bg-brand-red/10 border border-brand-red/30 text-brand-red text-xs font-bold flex items-center justify-center shrink-0 mt-0.5">4</span>
                                    <p class="text-xs text-black dark:text-brand-light-grey leading-relaxed" data-i18n="about.mission4">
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
                            <p data-i18n="about.historyP1">
                                Bermula dari kegiatan riset di Laboratorium Elektronika Institut Teknologi Bandung yang dilakukan oleh sekelompok pengajar dari Institut tersebut, yang layak ditindaklanjuti dengan mewujudkan hasil riset tersebut menjadi produk-produk teknologi yang dapat dipertanggungjawabkan. Maka pada tanggal <strong class="text-brand-red dark:text-slate-200">15 Mei 1973</strong> didirikan perusahaan perseroan di Bandung, dengan nama <strong class="text-black dark:text-slate-200">PT. Telnic Industries</strong>, yang bergerak di bidang bisnis Elektronika Profesional (Customized Product) yang membuat hardware dan software produk-produk Signalling, Perangkat Telekomunikasi, Sistem Informasi, baik dalam bentuk produk satuan dan atau produk jaringan yang terintegrasi.
                            </p>
                            <p data-i18n="about.historyP2">
                                Sejalan dengan upaya pemenuhan kebutuhan pasar yang ada, <strong class="text-black dark:text-slate-200">PT. Telnic Industries</strong> memberi kesempatan kepada tenaga terdidik untuk mengembangkan keahliannya masing-masing dalam kegiatan riset dan pengembangan (R&D), yang kemudian melahirkan tenaga-tenaga ahli yang handal dan banyak berperan menentukan keberadaan <strong class="text-black dark:text-slate-200">PT. Telnic Industries</strong> selama itu.
                            </p>
                            <p data-i18n="about.historyP3">
                                Perkembangan teknologi dan tumbuhnya permintaan pasar akan produk teknologi, menjadi pertimbangan dan menjadi tuntutan akan penguasaan teknologi sedemikian rupa sehingga kemudian tidak dapat dipenuhi oleh <strong class="text-black dark:text-slate-200">PT. Telnic Industries</strong> dengan sumber dayanya yang terbatas. Namun dengan berbekal pengalaman dan penguasaan teknologi yang cukup memadai maka para senior engineer bersemangat untuk maju terus dan bahkan mampu bersaing dengan produk-produk import.
                            </p>
                            <div class="p-4 rounded-xl bg-brand-red/5 border-l-4 border-brand-red text-black dark:text-slate-200 mt-2">
                                <p class="font-medium" data-i18n="about.historyP4">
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
                    <span class="text-brand-red font-bold text-sm tracking-wider uppercase" data-i18n="about.journeyBadge">Our Journey</span>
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
                                    <h3 class="text-lg font-bold text-black dark:text-slate-100 mt-2" data-i18n="about.timeline2023Title">Pendirian PT Andalan
                                        Reka Karya</h3>
                                    <p class="text-xs text-slate-655 dark:text-brand-light-grey mt-2 leading-relaxed" data-i18n="about.timeline2023Desc">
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
                                    <h3 class="text-lg font-bold text-black dark:text-slate-100 mt-2" data-i18n="about.timeline2024Title1">Sertifikasi ISO</h3>
                                    <p class="text-xs text-slate-655 dark:text-brand-light-grey mt-2 leading-relaxed" data-i18n="about.timeline2024Desc1">
                                        Perusahaan telah tersertifikasi ISO 9001:2015, standar internasional Sistem
                                        Manajemen Mutu yang menjadi bukti komitmen kami terhadap kualitas, kepuasan
                                        pelanggan, dan perbaikan berkelanjutan.</p>

                                    <!-- Logo Sertifikasi ISO & TKDN -->
                                    <div class="flex items-center gap-3 mt-4 pt-4 border-t border-slate-200/80 dark:border-slate-800/80">
                                        <div class="h-16 px-3 py-2 bg-white dark:bg-white/95 rounded-xl border border-slate-200 flex items-center justify-center transition-all hover:scale-105 shadow-sm">
                                            <img src="{{ asset('images/iso-9001.png') }}" 
                                                 alt="Logo ISO 9001" 
                                                 onerror="this.onerror=null; this.src='{{ asset('images/iso1.png') }}';" 
                                                 class="max-h-12 w-auto object-contain">
                                        </div>
                                        <div class="h-16 px-3 py-2 bg-white dark:bg-white/95 rounded-xl border border-slate-200 flex items-center justify-center transition-all hover:scale-105 shadow-sm">
                                            <img src="{{ asset('images/iso-37001.png') }}" 
                                                 alt="Logo ISO 37001" 
                                                 onerror="this.onerror=null; this.src='{{ asset('images/iso2.png') }}';" 
                                                 class="max-h-12 w-auto object-contain">
                                        </div>
                                        <div class="h-16 px-3 py-2 bg-white dark:bg-white/95 rounded-xl border border-slate-200 flex items-center justify-center transition-all hover:scale-105 shadow-sm">
                                            <img src="{{ asset('images/tdkn.png') }}" 
                                                 alt="Logo TKDN" 
                                                 class="max-h-12 w-auto object-contain">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>


                    </div>
                </div>
            </div>

        </div>
    </section>
@endsection