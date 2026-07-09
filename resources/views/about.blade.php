@extends('layouts.app')

@section('title', 'Tentang Kami')

@section('content')
<section class="py-20 relative bg-grid-pattern dark:bg-grid-pattern bg-grid-pattern-light">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Breadcrumb / Header -->
        <div class="text-left mb-12">
            <span class="text-brand-red font-bold text-sm tracking-wider uppercase">Profil Perusahaan</span>
            <h1 class="text-4xl font-extrabold tracking-tight mt-2 text-black dark:text-slate-100 uppercase">TENTANG PT ANDALAN REKA KARYA</h1>
            <p class="text-xs text-black dark:text-brand-light-grey mt-2">Anak Perusahaan dari PT Marktel</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">
            <!-- Left Column: Story -->
            <div class="col-span-1 lg:col-span-7 space-y-6">
                <!-- Director's Welcome Message -->
                <div class="glass-card-light dark:glass-card rounded-2xl border border-slate-200 dark:border-slate-800/60 p-8 shadow-xl relative overflow-hidden">
                    <div class="absolute -top-12 -right-12 w-24 h-24 bg-brand-red/10 rounded-full blur-2xl"></div>

                    <div class="flex items-start gap-4 mb-6">
                        <div class="w-20 h-20 rounded-full bg-gradient-to-br from-brand-red to-brand-dark-grey flex items-center justify-center shrink-0">
                            <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                        </div>
                        <div>
                            <h2 class="text-2xl font-bold text-black dark:text-slate-100 mb-1" data-i18n="about.director">Sambutan Direktur</h2>
                            <p class="text-xs text-brand-red uppercase tracking-wider font-semibold" data-i18n="about.directorName">Direktur Utama</p>
                        </div>
                    </div>

                    <div class="relative pl-6 border-l-2 border-brand-red/30">
                        <p class="text-sm text-black dark:text-brand-light-grey leading-relaxed italic">
                            "Selamat datang di PT Andalan Reka Karya. Sebagai anak perusahaan dari PT Marktel, kami berkomitmen untuk menghadirkan solusi Intelligent Transportation System (ITS) terdepan di Indonesia. Dengan dukungan teknologi dan pengalaman puluhan tahun dari PT Marktel, kami siap membantu transformasi transportasi nasional menuju sistem yang lebih cerdas, aman, dan efisien."
                        </p>
                        <p class="text-sm text-black dark:text-brand-light-grey leading-relaxed italic mt-4">
                            "Kami percaya bahwa teknologi transportasi pintar bukan hanya tentang perangkat keras dan perangkat lunak, tetapi tentang menciptakan ekosistem mobilitas yang meningkatkan kualitas hidup masyarakat Indonesia. Bersama stakeholder dan mitra kami, kami terus berinovasi untuk masa depan transportasi yang lebih baik."
                        </p>
                    </div>
                </div>

                <div class="glass-card-light dark:glass-card rounded-2xl border border-slate-200 dark:border-slate-800/60 p-8 shadow-xl">
                    <h2 class="text-2xl font-bold text-black dark:text-slate-100 mb-4" data-i18n="about.history">Sejarah & Kemitraan</h2>
                    <p class="text-sm text-black dark:text-brand-light-grey leading-relaxed">
                        PT Andalan Reka Karya didirikan sebagai respon atas meningkatnya kebutuhan sistem transportasi cerdas di Indonesia. Sebagai anak perusahaan dari <strong>PT Marktel</strong>, perusahaan elektronik dan telekomunikasi terkemuka yang telah memiliki pengalaman puluhan tahun, PT Andalan Reka Karya hadir dengan komitmen tinggi untuk menghadirkan keahlian rekayasa lalu lintas (*Traffic Engineering*) dan sistem navigasi digital.
                    </p>
                    <p class="text-sm text-black dark:text-brand-light-grey leading-relaxed mt-4">
                        Kami mengintegrasikan teknologi perangkat keras berkualitas militer/industri dengan aplikasi perangkat lunak berbasis web dan cloud. Kolaborasi erat dengan PT Marktel memberikan kami kekuatan manufaktur lokal dengan standar internasional guna memasok peralatan transportasi bersertifikat resmi.
                    </p>
                </div>

            </div>

            <!-- Right Column: Visi, Misi & Cloud Security -->
            <div class="col-span-1 lg:col-span-5 space-y-6">
                <!-- Vision & Mission -->
                <div class="glass-card-light dark:glass-card rounded-2xl border border-slate-200 dark:border-slate-800/60 p-8 shadow-xl relative overflow-hidden">
                    <div class="absolute -top-12 -right-12 w-24 h-24 bg-brand-red/10 rounded-full blur-2xl"></div>

                    <h3 class="text-lg font-bold text-black dark:text-slate-100 mb-2 uppercase border-l-4 border-brand-red pl-3" data-i18n="about.vision">Visi</h3>
                    <p class="text-xs text-black dark:text-brand-light-grey leading-relaxed mb-6">
                        "Menjadi pionir terdepan dalam penyediaan teknologi transportasi pintar terintegrasi di Indonesia yang meningkatkan keselamatan, kenyamanan, dan efisiensi mobilitas masyarakat."
                    </p>

                    <h3 class="text-lg font-bold text-black dark:text-slate-100 mb-2 uppercase border-l-4 border-brand-red pl-3" data-i18n="about.mission">Misi</h3>
                    <ul class="text-xs text-black dark:text-brand-light-grey space-y-3 list-decimal pl-4">
                        <li>Mengembangkan inovasi perangkat keras dan perangkat lunak *Intelligent Transportation System* (ITS) yang andal dan berdaya saing tinggi.</li>
                        <li>Membantu instansi pemerintah dan pengelola jalan tol dalam memecahkan masalah kemacetan dan keselamatan berkendara.</li>
                        <li>Menjamin ketersediaan pasokan manufaktur dalam negeri dengan tingkat komponen dalam negeri (TKDN) yang optimal bersama PT Marktel.</li>
                    </ul>
                </div>

                <!-- Cloud Security Statement -->

                <!-- Kepatuhan Standar Industri -->
                <div class="glass-card-light dark:glass-card rounded-2xl border border-slate-200 dark:border-slate-800/60 p-8 shadow-xl">
                    <h2 class="text-2xl font-bold text-black dark:text-slate-100 mb-4">Kepatuhan Standar Industri</h2>
                    <p class="text-sm text-black dark:text-brand-light-grey leading-relaxed">
                        Seluruh produk yang kami kembangkan dan pasang di berbagai kota besar di Indonesia telah memenuhi spesifikasi teknis dari:
                    </p>
                    <ul class="mt-4 space-y-2 text-xs text-black dark:text-brand-light-grey list-disc pl-5">
                        <li><strong>Kementerian Perhubungan (Kemenhub) Republik Indonesia</strong>.</li>
                        <li><strong>Dinas Perhubungan (Dishub) Provinsi/Kota/Kabupaten</strong>.</li>
                        <li><strong>Sertifikasi Standar Nasional Indonesia (SNI)</strong> untuk produk lampu isyarat (APILL) dan keselamatan jalan.</li>
                        <li><strong>Standar mutu ISO 9001</strong> untuk manajemen manufaktur dan perakitan elektronik.</li>
                    </ul>
                </div>
                
            </div>
        </div>

        <!-- Company History Timeline -->
        <div class="mt-16">
            <div class="text-center max-w-3xl mx-auto mb-12">
                <span class="text-brand-red font-bold text-sm tracking-wider uppercase">Our Journey</span>
                <h2 class="text-3xl sm:text-4xl font-extrabold tracking-tight mt-3 text-black dark:text-slate-100 uppercase" data-i18n="about.timeline">Sejarah Perusahaan</h2>
            </div>

            <div class="relative">
                <!-- Timeline Line -->
                <div class="absolute left-1/2 transform -translate-x-1/2 h-full w-0.5 bg-gradient-to-b from-brand-red via-brand-dark-grey to-brand-red hidden md:block"></div>

                <!-- Timeline Items -->
                <div class="space-y-12">
                    <!-- 2018 -->
                    <div class="flex flex-col md:flex-row items-center gap-8">
                        <div class="flex-1 text-right md:pr-8">
                            <div class="glass-card-light dark:glass-card rounded-xl border border-slate-200 dark:border-slate-800/50 p-6">
                                <span class="text-2xl font-black text-brand-red">2018</span>
                                <h3 class="text-lg font-bold text-black dark:text-slate-100 mt-2">Pendirian PT Andalan Reka Karya</h3>
                                <p class="text-xs text-black dark:text-brand-light-grey mt-2 leading-relaxed">Didirikan sebagai anak perusahaan PT Marktel untuk fokus pada solusi Intelligent Transportation System (ITS) di Indonesia.</p>
                            </div>
                        </div>
                        <div class="w-4 h-4 rounded-full bg-brand-red border-4 border-brand-black z-10 hidden md:block"></div>
                        <div class="flex-1 md:pl-8"></div>
                    </div>

                    <!-- 2019 -->
                    <div class="flex flex-col md:flex-row items-center gap-8">
                        <div class="flex-1 md:pr-8"></div>
                        <div class="w-4 h-4 rounded-full bg-brand-red border-4 border-brand-black z-10 hidden md:block"></div>
                        <div class="flex-1 md:pl-8">
                            <div class="glass-card-light dark:glass-card rounded-xl border border-slate-200 dark:border-slate-800/50 p-6">
                                <span class="text-2xl font-black text-brand-red">2019</span>
                                <h3 class="text-lg font-bold text-black dark:text-slate-100 mt-2">Sertifikasi SNI Pertama</h3>
                                <p class="text-xs text-black dark:text-brand-light-grey mt-2 leading-relaxed">Memperoleh sertifikasi SNI untuk produk APILL dan memulai kerjasama dengan Dinas Perhubungan di beberapa kota.</p>
                            </div>
                        </div>
                    </div>

                    <!-- 2020 -->
                    <div class="flex flex-col md:flex-row items-center gap-8">
                        <div class="flex-1 text-right md:pr-8">
                            <div class="glass-card-light dark:glass-card rounded-xl border border-slate-200 dark:border-slate-800/50 p-6">
                                <span class="text-2xl font-black text-brand-red">2020</span>
                                <h3 class="text-lg font-bold text-black dark:text-slate-100 mt-2">Ekspansi ke Jalan Tol</h3>
                                <p class="text-xs text-black dark:text-brand-light-grey mt-2 leading-relaxed">Memulai proyek VMS dan sistem monitoring untuk jalan tol bebas hambatan di Jawa dan Sumatera.</p>
                            </div>
                        </div>
                        <div class="w-4 h-4 rounded-full bg-brand-red border-4 border-brand-black z-10 hidden md:block"></div>
                        <div class="flex-1 md:pl-8"></div>
                    </div>

                    <!-- 2022 -->
                    <div class="flex flex-col md:flex-row items-center gap-8">
                        <div class="flex-1 md:pr-8"></div>
                        <div class="w-4 h-4 rounded-full bg-brand-red border-4 border-brand-black z-10 hidden md:block"></div>
                        <div class="flex-1 md:pl-8">
                            <div class="glass-card-light dark:glass-card rounded-xl border border-slate-200 dark:border-slate-800/50 p-6">
                                <span class="text-2xl font-black text-brand-red">2022</span>
                                <h3 class="text-lg font-bold text-black dark:text-slate-100 mt-2">Implementasi ATCS Terpusat</h3>
                                <p class="text-xs text-black dark:text-brand-light-grey mt-2 leading-relaxed">Berhasil mengimplementasikan sistem ATCS terpusat berbasis cloud untuk 50+ persimpangan di kota-kota besar.</p>
                            </div>
                        </div>
                    </div>

                    <!-- 2024 -->
                    <div class="flex flex-col md:flex-row items-center gap-8">
                        <div class="flex-1 text-right md:pr-8">
                            <div class="glass-card-light dark:glass-card rounded-xl border border-slate-200 dark:border-slate-800/50 p-6">
                                <span class="text-2xl font-black text-brand-red">2024</span>
                                <h3 class="text-lg font-bold text-black dark:text-slate-100 mt-2">100+ Sistem ITS Terpasang</h3>
                                <p class="text-xs text-black dark:text-brand-light-grey mt-2 leading-relaxed">Mencapai milestone 100+ sistem ITS terpasang di 100+ kota kerjasama di seluruh Indonesia dengan tingkat kepuasan klien tinggi.</p>
                            </div>
                        </div>
                        <div class="w-4 h-4 rounded-full bg-brand-red border-4 border-brand-black z-10 hidden md:block"></div>
                        <div class="flex-1 md:pl-8"></div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</section>
@endsection
