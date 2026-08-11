// Language translations
const translations = {
    id: {
        nav: {
            home: 'Beranda',
            about: 'Tentang Kami',
            products: 'Produk & Solusi',
            contact: 'Kontak',
            login: 'Masuk',
            register: 'Daftar',
            logout: 'Keluar',
            adminPanel: 'Panel Admin',
            userDashboard: 'Dashboard Saya'
        },
        hero: {
            tagline: 'SOLUSI MOBILITAS CERDAS',
            description: 'PT Andalan Reka Karya menghadirkan solusi Intelligent Transportation System (ITS) terintegrasi untuk transportasi masa depan Indonesia.',
            explore: 'Jelajahi Solusi',
            contact: 'Hubungi Kami',
            ecatalog: 'E-Katalog LKPP'
        },
        home: {
            catalogBadge: 'Katalog Pilihan',
            catalogTitle: 'Solusi Utama Kami',
            catalogDesc: 'Kami merancang, memproduksi, dan memelihara ekosistem transportasi pintar terpadu untuk jalan raya bebas hambatan maupun persimpangan kota.',
            viewAllProducts: 'Lihat Semua Produk & Layanan',
            govBadge: 'Kemitraan Strategis',
            govTitle: 'Instansi Pemerintah & BUMN',
            govDesc: 'Dinas Perhubungan, kementerian, dan instansi pemerintah daerah yang mempercayakan solusi sistem transportasi cerdas (ITS) kepada PT ARK.',
            privateBadge: 'Kolaborasi Industri',
            privateTitle: 'Mitra Swasta & Teknologi',
            privateDesc: 'Perusahaan industri, manufaktur, operator, dan pengembang teknologi terkemuka yang bersinergi dalam ekosistem PT ARK.',
            ctaBadge: 'Konsultasi Sistem ITS',
            ctaTitle: 'Siap Mentransformasi Transportasi Kota Anda?',
            ctaDesc: 'Diskusikan kebutuhan Intelligent Transportation System (ITS), ATCS, maupun VMS bersama tim teknis terkemuka PT Andalan Reka Karya.',
            ctaBtn1: 'Hubungi Tim Ahli',
            ctaBtn2: 'Lihat Katalog Produk'
        },
        stats: {
            cities: 'Kota Kerjasama',
            companies: 'Mitra Kerjasama',
            systems: 'Perangkat ATCS/ITS Terpasang'
        },
        about: {
            badge: 'Profil Perusahaan',
            title: 'TENTANG PT ANDALAN REKA KARYA',
            subtitle: 'Anak Perusahaan dari PT Marktel',
            directorPhoto: 'Foto Direktur',
            directorPhotoPath: 'images/director.jpg',
            directorWelcome: 'Sambutan Direktur',
            directorTitle: 'Direktur Utama',
            leadershipBadge: 'Pesan Kepemimpinan',
            directorMessage1: '"Selamat datang di PT Andalan Reka Karya. Sebagai anak perusahaan dari PT Marktel, kami berkomitmen untuk menghadirkan solusi Intelligent Transportation System (ITS) terdepan di Indonesia. Dengan dukungan teknologi dan pengalaman puluhan tahun dari PT Marktel, kami siap membantu transformasi transportasi nasional menuju sistem yang lebih cerdas, aman, dan efisien."',
            directorMessage2: '"Kami percaya bahwa teknologi transportasi pintar bukan hanya tentang perangkat keras dan perangkat lunak, tetapi tentang menciptakan ekosistem mobilitas yang meningkatkan kualitas hidup masyarakat Indonesia. Bersama stakeholder dan mitra kami, kami terus berinovasi untuk masa depan transportasi yang lebih baik."',
            history: 'Sejarah & Kemitraan',
            historyP1: 'Bermula dari kegiatan riset di Laboratorium Elektronika Institut Teknologi Bandung yang dilakukan oleh sekelompok pengajar dari Institut tersebut, yang layak ditindaklanjuti dengan mewujudkan hasil riset tersebut menjadi produk-produk teknologi yang dapat dipertanggungjawabkan. Maka pada tanggal <strong class="text-brand-red dark:text-slate-200">15 Mei 1973</strong> didirikan perusahaan perseroan di Bandung, dengan nama <strong class="text-black dark:text-slate-200">PT. Telnic Industries</strong>, yang bergerak di bidang bisnis Elektronika Profesional (Customized Product) yang membuat hardware dan software produk-produk Signalling, Perangkat Telekomunikasi, Sistem Informasi, baik dalam bentuk produk satuan dan atau produk jaringan yang terintegrasi.',
            historyP2: 'Sejalan dengan upaya pemenuhan kebutuhan pasar yang ada, <strong class="text-black dark:text-slate-200">PT. Telnic Industries</strong> memberi kesempatan kepada tenaga terdidik untuk mengembangkan keahliannya masing-masing dalam kegiatan riset dan pengembangan (R&D), yang kemudian melahirkan tenaga-tenaga ahli yang handal dan banyak berperan menentukan keberadaan <strong class="text-black dark:text-slate-200">PT. Telnic Industries</strong> selama itu.',
            historyP3: 'Perkembangan teknologi dan tumbuhnya permintaan pasar akan produk teknologi, menjadi pertimbangan dan menjadi tuntutan akan penguasaan teknologi sedemikian rupa sehingga kemudian tidak dapat dipenuhi oleh <strong class="text-black dark:text-slate-200">PT. Telnic Industries</strong> dengan sumber dayanya yang terbatas. Namun dengan berbekal pengalaman dan penguasaan teknologi yang cukup memadai maka para senior engineer bersemangat untuk maju terus dan bahkan mampu bersaing dengan produk-produk import.',
            historyP4: 'Untuk mengatasi keterbatasan sumber daya perusahaan tersebut, maka para Senior Engineer mengambil inisiatif untuk bergabung dan mendirikan perusahaan perseroan yang berkedudukan di Bandung, dengan nama <strong class="text-brand-red">PT. Manunggaling Rizki Karyatama Telnics (MARKTEL)</strong> dengan mendapat dukungan permodalan dan management dari <strong>PT. Batavia International Ventura</strong>, Jakarta dan BRI-Syariah.',
            vision: 'Visi',
            visionDesc: 'Menjadi perusahaan produsen barang dan jasa di bidang “Elektronika Profesional” dengan kemampuan R&D sebagai “Core Competencies”.',
            mission: 'Misi',
            mission1: 'Memberikan sumbangsihnya di dalam kegiatan penyediaan barang dan jasa yang berbasis teknologi dalam kaitannya dengan kegiatan “Pelayanan Masyarakat”.',
            mission2: 'Memberikan kesempatan kepada SDM yang cakap dibidangnya untuk mengembangkan kemampuan rancang bangun sesuai dengan tuntutan teknologi dan perkembangan pasar.',
            mission3: 'Menjadi perusahaan yang dapat memberikan kesejahteraan hidup yang layak bagi SDM dan Keluarganya.',
            mission4: 'Menjadi perusahaan yang profesional dibidangnya dengan menghasilkan produk dan jasa yang “reliable” dan memberikan manfaat jangka panjang bagi semua pihak yang terkait.',
            journeyBadge: 'Our Journey',
            timeline: 'Sejarah Perusahaan',
            timeline2023Title: 'Pendirian PT Andalan Reka Karya',
            timeline2023Desc: 'PT ARK didirikan sebagai anak perusahaan PT MARKTEL yang berdiri pada 9 November 2023',
            timeline2024Title1: 'Sertifikasi ISO',
            timeline2024Desc1: 'Perusahaan telah tersertifikasi ISO 9001:2015, standar internasional Sistem Manajemen Mutu yang menjadi bukti komitmen kami terhadap kualitas, kepuasan pelanggan, dan perbaikan berkelanjutan.',
            timeline2024Title2: 'Memperoleh 20 paket pekerjaan di 8 client',
            timeline2024Desc2: '1 Balai Pengelola Transportasi Darat (BPTD)<br>5 Dinas Perhubungan Kabupaten/Kota<br>1 Kementerian Perhubungan<br>PT KIW',
            timeline2025Title: 'Memperoleh 11 klien dan 30 paket pekerjaan',
            timeline2025Desc: '4 Balai Pengelola Transportasi Darat (BPTD)<br>6 Dinas Perhubungan Kabupaten/Kota<br>1 Dinas Perhubungan Provinsi'
        },
        productsPage: {
            badge: 'Inovasi Sistem Pintar',
            title: 'PRODUK & LAYANAN KAMI',
            subtitle: 'Solusi Rekayasa Transportasi Berstandar Nasional yang inovatif, andal, dan berkualitas.'
        },
        footer: {
            desc: 'Menghadirkan solusi rekayasa lalu lintas dan Intelligent Transportation System (ITS) yang inovatif, andal, dan berkualitas untuk mendukung infrastruktur transportasi Indonesia.',
            contactTitle: 'Kontak Kami',
            addressLabel: 'Alamat:',
            addressLine1: 'Jl. Duren No.94b, Griyan, Baturan',
            addressLine2: 'Kec. Colomadu, Kabupaten Karanganyar',
            addressLine3: 'Jawa Tengah 57171, Indonesia',
            navTitle: 'Navigasi',
            subsidiary: 'Anak Perusahaan Resmi dari <span class="font-semibold text-black dark:text-slate-300">PT Marktel</span>',
            copyright: 'PT Andalan Reka Karya. Hak Cipta Dilindungi Undang-Undang.',
            privacyBtn: 'Kebijakan Privasi',
            termsBtn: 'Syarat & Ketentuan',
            privacyTitle: 'Kebijakan Privasi',
            privacyP1: '<strong>PT Andalan Reka Karya</strong> berkomitmen melindungi privasi data pribadi Anda saat menggunakan website kami.',
            privacyH1: '1. Pengumpulan Data',
            privacyP2: 'Kami mengumpulkan informasi yang Anda berikan secara sukarela seperti nama, email, perusahaan, dan pesan melalui formulir Kontak atau fitur Customer Service.',
            privacyH2: '2. Penggunaan Data',
            privacyP3: 'Informasi yang terkumpul digunakan khusus untuk memberikan respon teknis, layanan konsultasi proyek ITS, serta tindak lanjut komunikasi kerja sama bisnis.',
            privacyH3: '3. Keamanan Data',
            privacyP4: 'Sistem kami dilengkapi dengan enkripsi SSL 256-bit dan perlindungan server untuk mencegah akses pihak ketiga yang tidak berwenang.',
            privacyH4: '4. Kontak Privasi',
            privacyP5: 'Pertanyaan terkait perlindungan data pribadi dapat dikirimkan melalui email resmi kami di <a href="mailto:andalanrekakarya@gmail.com" class="text-brand-red font-semibold">andalanrekakarya@gmail.com</a>.',
            termsTitle: 'Syarat & Ketentuan',
            termsP1: 'Dengan mengakses website <strong>PT Andalan Reka Karya</strong>, Anda menyetujui Syarat & Ketentuan berikut:',
            termsH1: '1. Hak Kekayaan Intelektual',
            termsP2: 'Seluruh konten, merek dagang, gambar produk ITS, serta materi teknis pada website ini adalah milik sah PT Andalan Reka Karya dan dilindungi undang-undang hak cipta.',
            termsH2: '2. Penggunaan Informasi Produk',
            termsP3: 'Spesifikasi sistem (APILL, ATCS, VMS, IoT) yang ditampilkan pada website adalah untuk tujuan informasi umum dan konsultasi awal proyek.',
            termsH3: '3. Batasan Tanggung Jawab',
            termsP4: 'PT Andalan Reka Karya berhak melakukan pembaruan materi dan informasi solusi kapan saja tanpa pemberitahuan sebelumnya demi peningkatan mutu pelayanan.',
            closeBtn: 'Tutup'
        },
        contact: {
            tagline: 'Hubungi Kami',
            title: 'HUBUNGI PT ANDALAN REKA KARYA',
            subtitle: 'Diskusikan Kebutuhan Rekayasa Lalu Lintas & Jalan Tol Anda',
            infoTitle: 'Informasi Kontak',
            hqAddress: 'Alamat Kantor Pusat',
            openMap: 'Buka Lokasi di Google Maps &rarr;',
            emailLabel: 'Surat Elektronik (Email)',
            phoneLabel: 'Telepon / Fax',
            formTitle: 'Kirim Pesan',
            formSubtitle: 'Pesan Anda akan langsung masuk ke Dashboard Admin kami.',
            nameLabel: 'Nama Lengkap *',
            emailInputLabel: 'Alamat Email *',
            companyLabel: 'Nama Perusahaan / Instansi (Opsional)',
            messageLabel: 'Isi Pesan Anda *',
            sendBtn: 'Kirim Pesan'
        }
    },
    en: {
        nav: {
            home: 'Home',
            about: 'About Us',
            products: 'Products & Solutions',
            contact: 'Contact',
            login: 'Login',
            register: 'Register',
            logout: 'Logout',
            adminPanel: 'Admin Panel',
            userDashboard: 'My Dashboard'
        },
        hero: {
            tagline: 'SMART MOBILITY SOLUTION',
            description: 'PT Andalan Reka Karya provides integrated Intelligent Transportation System (ITS) solutions for Indonesia\'s future transportation.',
            explore: 'Explore Solutions',
            contact: 'Contact Us',
            ecatalog: 'E-Catalog LKPP'
        },
        home: {
            catalogBadge: 'Featured Catalog',
            catalogTitle: 'Our Main Solution Choices',
            catalogDesc: 'We design, manufacture, and maintain an integrated intelligent transportation ecosystem for highways and urban intersections.',
            viewAllProducts: 'View All Products & Services',
            govBadge: 'Strategic Partnerships',
            govTitle: 'Government Agencies & SOEs',
            govDesc: 'Transportation Departments, ministries, and local government agencies that trust PT ARK with intelligent transportation system (ITS) solutions.',
            privateBadge: 'Industry Collaboration',
            privateTitle: 'Private & Technology Partners',
            privateDesc: 'Leading industrial, manufacturing, operating, and technology development companies synergizing within the PT ARK ecosystem.',
            ctaBadge: 'ITS System Consultation',
            ctaTitle: 'Ready to Transform Your City\'s Transportation?',
            ctaDesc: 'Discuss your Intelligent Transportation System (ITS), ATCS, or VMS needs with the leading technical team at PT Andalan Reka Karya.',
            ctaBtn1: 'Contact Our Experts',
            ctaBtn2: 'View Product Catalog'
        },
        stats: {
            cities: 'Partner Cities',
            companies: 'Partner Companies',
            systems: 'ITS Systems Installed'
        },
        about: {
            badge: 'Company Profile',
            title: 'ABOUT PT ANDALAN REKA KARYA',
            subtitle: 'A Subsidiary of PT Marktel',
            directorPhoto: 'Director\'s Photo',
            directorPhotoPath: 'images/director.jpg',
            directorWelcome: 'Director\'s Welcome',
            directorTitle: 'Chief Executive Officer',
            leadershipBadge: 'Leadership Message',
            directorMessage1: '"Welcome to PT Andalan Reka Karya. As a subsidiary of PT Marktel, we are committed to providing leading Intelligent Transportation System (ITS) solutions in Indonesia. Supported by technology and decades of experience from PT Marktel, we are ready to assist the transformation of national transportation towards a smarter, safer, and more efficient system."',
            directorMessage2: '"We believe that smart transportation technology is not just about hardware and software, but about creating a mobility ecosystem that enhances the quality of life for the Indonesian people. Together with our stakeholders and partners, we continue to innovate for a better future in transportation."',
            history: 'History & Partnership',
            historyP1: 'Starting from research activities at the Electronics Laboratory of Institut Teknologi Bandung conducted by a group of lecturers from the institute, which was worthy of follow-up by translating those research results into accountable technology products. Thus, on <strong class="text-brand-red dark:text-slate-200">May 15, 1973</strong>, a corporation was established in Bandung named <strong class="text-black dark:text-slate-200">PT Telnic Industries</strong>, operating in the Professional Electronics business (Customized Products) producing hardware and software for Signalling products, Telecommunication Devices, and Information Systems, both as individual units and integrated network products.',
            historyP2: 'In line with efforts to meet existing market demands, <strong class="text-black dark:text-slate-200">PT Telnic Industries</strong> provided opportunities for educated personnel to develop their respective expertise in research and development (R&D) activities, which subsequently produced reliable experts who played major roles in shaping <strong class="text-black dark:text-slate-200">PT Telnic Industries</strong>\' presence during that era.',
            historyP3: 'Technological developments and growing market demand for technology products created demands for technological mastery to an extent that could no longer be met by <strong class="text-black dark:text-slate-200">PT Telnic Industries</strong> with its limited resources. However, armed with sufficient experience and technological mastery, the senior engineers were eager to move forward and even compete with imported products.',
            historyP4: 'To overcome the company\'s resource limitations, the Senior Engineers took the initiative to join together and establish a corporation based in Bandung named <strong class="text-brand-red">PT Manunggaling Rizki Karyatama Telnics (MARKTEL)</strong>, supported by capital investment and management from <strong>PT Batavia International Ventura</strong>, Jakarta, and BRI-Syariah.',
            vision: 'Vision',
            visionDesc: 'To become a goods and services manufacturing company in the field of "Professional Electronics" with R&D capability as "Core Competencies".',
            mission: 'Mission',
            mission1: 'Contributing to the provision of technology-based goods and services in connection with "Public Service" activities.',
            mission2: 'Providing opportunities for skilled human resources in their fields to develop engineering design capabilities in accordance with technological demands and market developments.',
            mission3: 'Becoming a company that provides a decent standard of living and welfare for its human resources and their families.',
            mission4: 'Becoming a professional company in its field by producing "reliable" products and services that deliver long-term benefits for all stakeholders.',
            journeyBadge: 'Our Journey',
            timeline: 'Company History',
            timeline2023Title: 'Establishment of PT Andalan Reka Karya',
            timeline2023Desc: 'PT ARK was established as a subsidiary of PT MARKTEL on November 9, 2023',
            timeline2024Title1: 'ISO Certification',
            timeline2024Desc1: 'The company has been ISO 9001:2015 certified, an international Quality Management System standard serving as proof of our commitment to quality, customer satisfaction, and continuous improvement.',
            timeline2024Title2: 'Acquired 20 work packages across 8 clients',
            timeline2024Desc2: '1 Land Transportation Management Agency (BPTD)<br>5 Regency/City Transportation Departments<br>1 Ministry of Transportation<br>PT KIW',
            timeline2025Title: 'Acquired 11 clients and 30 work packages',
            timeline2025Desc: '4 Land Transportation Management Agencies (BPTD)<br>6 Regency/City Transportation Departments<br>1 Provincial Transportation Department'
        },
        productsPage: {
            badge: 'Smart System Innovation',
            title: 'OUR PRODUCTS & SERVICES',
            subtitle: 'Innovative, reliable, and high-quality National Standard Transportation Engineering Solutions.'
        },
        footer: {
            desc: 'Providing innovative, reliable, and high-quality traffic engineering and Intelligent Transportation System (ITS) solutions to support Indonesia\'s transportation infrastructure.',
            contactTitle: 'Contact Us',
            addressLabel: 'Address:',
            addressLine1: 'Jl. Duren No.94b, Griyan, Baturan',
            addressLine2: 'Colomadu District, Karanganyar Regency',
            addressLine3: 'Central Java 57171, Indonesia',
            navTitle: 'Navigation',
            subsidiary: 'Official Subsidiary of <span class="font-semibold text-black dark:text-slate-300">PT Marktel</span>',
            copyright: 'PT Andalan Reka Karya. All Rights Reserved.',
            privacyBtn: 'Privacy Policy',
            termsBtn: 'Terms of Service',
            privacyTitle: 'Privacy Policy',
            privacyP1: '<strong>PT Andalan Reka Karya</strong> is committed to protecting your personal data privacy when using our website.',
            privacyH1: '1. Data Collection',
            privacyP2: 'We collect information you voluntarily provide such as name, email, company, and messages through the Contact form or Customer Service features.',
            privacyH2: '2. Data Usage',
            privacyP3: 'Collected information is used exclusively to provide technical responses, ITS project consultation services, and business cooperation follow-ups.',
            privacyH3: '3. Data Security',
            privacyP4: 'Our systems feature 256-bit SSL encryption and server protection to prevent unauthorized third-party access.',
            privacyH4: '4. Privacy Contact',
            privacyP5: 'Questions regarding personal data protection can be sent to our official email at <a href="mailto:andalanrekakarya@gmail.com" class="text-brand-red font-semibold">andalanrekakarya@gmail.com</a>.',
            termsTitle: 'Terms of Service',
            termsP1: 'By accessing the <strong>PT Andalan Reka Karya</strong> website, you agree to the following Terms & Conditions:',
            termsH1: '1. Intellectual Property Rights',
            termsP2: 'All content, trademarks, ITS product images, and technical materials on this website are the lawful property of PT Andalan Reka Karya and protected by copyright laws.',
            termsH2: '2. Product Information Usage',
            termsP3: 'System specifications (APILL, ATCS, VMS, IoT) displayed on the website are for general information and initial project consultation purposes.',
            termsH3: '3. Limitation of Liability',
            termsP4: 'PT Andalan Reka Karya reserves the right to update solution materials and information at any time without prior notice to improve service quality.',
            closeBtn: 'Close'
        },
        contact: {
            tagline: 'Contact Us',
            title: 'CONTACT PT ANDALAN REKA KARYA',
            subtitle: 'Discuss Your Traffic Engineering & Highway Solutions Needs',
            infoTitle: 'Contact Information',
            hqAddress: 'Headquarters Address',
            openMap: 'Open Location in Google Maps &rarr;',
            emailLabel: 'Email Address',
            phoneLabel: 'Phone / Fax',
            formTitle: 'Send a Message',
            formSubtitle: 'Your message will be sent directly to our Admin Dashboard.',
            nameLabel: 'Full Name *',
            emailInputLabel: 'Email Address *',
            companyLabel: 'Company / Organization Name (Optional)',
            messageLabel: 'Your Message *',
            sendBtn: 'Send Message'
        }
    }
};

// Current language
let currentLang = localStorage.getItem('language') || 'id';

// Function to set language
function setLanguage(lang) {
    currentLang = lang;
    localStorage.setItem('language', lang);
    updateLanguage();
}

// Function to update language on page
function updateLanguage() {
    const t = translations[currentLang];
    
    // Update all data-i18n elements
    document.querySelectorAll('[data-i18n]').forEach(el => {
        const key = el.getAttribute('data-i18n');
        const keys = key.split('.');
        let value = t;
        keys.forEach(k => value = value?.[k]);
        if (value !== undefined && value !== null) {
            el.innerHTML = value;
        }
    });

    // Update HTML lang attribute
    document.documentElement.lang = currentLang;

    // Update language selector display (desktop)
    const langSelector = document.querySelector('.lang-selector span');
    if (langSelector) {
        langSelector.textContent = currentLang === 'id' ? 'ID (INA)' : 'EN (USA)';
    }

    // Update active state on ALL lang-option buttons (desktop + mobile)
    document.querySelectorAll('.lang-option').forEach(btn => {
        const btnLang = btn.getAttribute('data-lang');
        if (btnLang === currentLang) {
            btn.classList.add('bg-brand-red', 'text-white', 'border-brand-red');
            btn.classList.remove('text-black', 'dark:text-white');
        } else {
            btn.classList.remove('bg-brand-red', 'text-white', 'border-brand-red');
            btn.classList.add('text-black', 'dark:text-white');
        }
    });
}

// Initialize language on page load
document.addEventListener('DOMContentLoaded', () => {
    updateLanguage();

    // Language selector click handlers
    document.querySelectorAll('.lang-option').forEach(btn => {
        btn.addEventListener('click', (e) => {
            e.preventDefault();
            const lang = btn.getAttribute('data-lang');
            setLanguage(lang);
        });
    });

    // Initialize live project monitoring
    initLiveMonitoring();

    // Initialize traffic map if on home page
    if (document.getElementById('traffic-map')) {
        initTrafficMap();
    }

    // Initialize footer map
    if (document.getElementById('footer-map')) {
        initFooterMap();
    }

    // Initialize ARKSOLO keyboard shortcut
    initArkSoloShortcut();

    // Initialize customer service chat
    initCustomerServiceChat();
});

// ARKSOLO Keyboard Shortcut
function initArkSoloShortcut() {
    let keySequence = '';
    const targetSequence = 'ARKSOLO';

    document.addEventListener('keydown', (e) => {
        // Only on home page
        if (window.location.pathname !== '/' && window.location.pathname !== '/home') {
            keySequence = '';
            return;
        }

        keySequence += e.key.toUpperCase();

        // Keep only the last 7 characters
        if (keySequence.length > targetSequence.length) {
            keySequence = keySequence.slice(-targetSequence.length);
        }

        // Check if sequence matches
        if (keySequence === targetSequence) {
            window.location.href = '/admin-login';
            keySequence = '';
        }

        // Reset if wrong key pressed
        if (!targetSequence.includes(keySequence.slice(-1))) {
            keySequence = '';
        }
    });
}

// Live Project Monitoring
function initLiveMonitoring() {
    const activeProjects = document.getElementById('active-projects');
    const completedProjects = document.getElementById('completed-projects');
    const inProgressProjects = document.getElementById('in-progress-projects');
    const pendingProjects = document.getElementById('pending-projects');

    if (activeProjects) {
        // Simulate live data updates
        setInterval(() => {
            // Randomly increment/decrement active projects
            const currentActive = parseInt(activeProjects.textContent);
            const change = Math.random() > 0.5 ? 1 : -1;
            const newValue = Math.max(20, Math.min(30, currentActive + change));
            activeProjects.textContent = newValue;

            // Animate the change
            activeProjects.classList.add('scale-110');
            setTimeout(() => activeProjects.classList.remove('scale-110'), 200);
        }, 5000);
    }
}

// Traffic Map Initialization
function initTrafficMap() {
    const mapContainer = document.getElementById('traffic-map');
    if (!mapContainer) return;

    // Initialize Leaflet map - Surakarta coordinates
    const map = L.map('traffic-map').setView([-7.5615, 110.8294], 13);

    // Store map instance globally for theme updates
    window.trafficMapInstance = map;

    // Load Google Maps Traffic layer directly to show Surakarta traffic conditions
    L.tileLayer('https://{s}.google.com/vt/lyrs=m,traffic&x={x}&y={y}&z={z}', {
        attribution: '&copy; Google Maps Traffic',
        subdomains: ['mt0','mt1','mt2','mt3'],
        maxZoom: 20
    }).addTo(map);

    // Google Maps Traffic layer is enough, no need for redundant circle overlays
}

// Footer Map Initialization
function initFooterMap() {
    const mapContainer = document.getElementById('footer-map');
    if (!mapContainer) return;

    // Initialize Leaflet map - Colomadu, Karanganyar exact coordinates (Zoom 17 for detailed street view)
    const mapCoords = [-7.545255, 110.784100];
    const map = L.map('footer-map', {
        scrollWheelZoom: true,
        zoomControl: true,
        doubleClickZoom: true,
        touchZoom: true
    }).setView(mapCoords, 17);

    // Store footer map instance globally for theme toggling
    window.footerMapInstance = map;

    // Load Google Maps layer directly
    L.tileLayer('https://{s}.google.com/vt/lyrs=m,traffic&x={x}&y={y}&z={z}', {
        attribution: '&copy; <a href="https://maps.google.com" target="_blank" rel="noopener">Google Maps</a>',
        subdomains: ['mt0','mt1','mt2','mt3'],
        maxZoom: 20
    }).addTo(map);

    // Rich popup content with Google Maps link
    const popupContent = `
        <div style="font-family: system-ui, sans-serif; padding: 2px;">
            <strong style="color: #ef4444; font-size: 13px; display: block; margin-bottom: 2px;">PT Andalan Reka Karya</strong>
            <span style="font-size: 11px; color: #334155; line-height: 1.4; display: block;">
                Jl. Duren No.94b, Griyan, Baturan<br>
                Kec. Colomadu, Kab. Karanganyar<br>
                Jawa Tengah 57171
            </span>
            <a href="https://www.google.com/maps/search/?api=1&query=-7.545255,110.784100" target="_blank" rel="noopener noreferrer" style="display: inline-block; margin-top: 6px; font-size: 11px; color: #ef4444; font-weight: 700; text-decoration: underline;">
                📍 Buka di Google Maps &rarr;
            </a>
        </div>
    `;

    L.marker(mapCoords).addTo(map)
        .bindPopup(popupContent)
        .openPopup();
}

// Update map themes when theme is toggled
function updateMapTheme() {
    // 1. Update Traffic Map if present
    const trafficContainer = document.getElementById('traffic-map');
    if (trafficContainer && window.trafficMapInstance) {
        const tMap = window.trafficMapInstance;
        tMap.eachLayer(layer => {
            if (layer instanceof L.TileLayer) {
                tMap.removeLayer(layer);
            }
        });
        L.tileLayer('https://{s}.google.com/vt/lyrs=m,traffic&x={x}&y={y}&z={z}', {
            attribution: '&copy; Google Maps Traffic',
            subdomains: ['mt0','mt1','mt2','mt3'],
            maxZoom: 20
        }).addTo(tMap);
    }

    // 2. Update Footer Map if present
    const footerContainer = document.getElementById('footer-map');
    if (footerContainer && window.footerMapInstance) {
        const fMap = window.footerMapInstance;
        fMap.eachLayer(layer => {
            if (layer instanceof L.TileLayer) {
                fMap.removeLayer(layer);
            }
        });

        L.tileLayer('https://{s}.google.com/vt/lyrs=m,traffic&x={x}&y={y}&z={z}', {
            attribution: '&copy; Google Maps',
            subdomains: ['mt0','mt1','mt2','mt3'],
            maxZoom: 20
        }).addTo(fMap);
    }
}

// Password visibility toggle
function togglePassword(inputId) {
    const passwordInput = document.getElementById(inputId);
    const eyeIcon = document.getElementById(inputId + '-eye');
    
    if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        if (eyeIcon) {
            eyeIcon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"></path>';
        }
    } else {
        passwordInput.type = 'password';
        if (eyeIcon) {
            eyeIcon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>';
        }
    }
}

// Customer Service Chat Widget
function initCustomerServiceChat() {
    const chatWidget = document.getElementById('chat-widget');
    const customerServiceBtn = document.getElementById('customer-service-btn');
    const customerServiceBtnMobile = document.getElementById('customer-service-btn-mobile');
    const closeChatBtn = document.getElementById('close-chat');
    const chatForm = document.getElementById('chat-form');
    const chatInput = document.getElementById('chat-input');
    const chatMessages = document.getElementById('chat-messages');

    // Toggle chat widget
    if (customerServiceBtn) {
        customerServiceBtn.addEventListener('click', () => {
            chatWidget.classList.toggle('hidden');
        });
    }

    if (customerServiceBtnMobile) {
        customerServiceBtnMobile.addEventListener('click', () => {
            chatWidget.classList.toggle('hidden');
        });
    }

    if (closeChatBtn) {
        closeChatBtn.addEventListener('click', () => {
            chatWidget.classList.add('hidden');
        });
    }

    // Handle chat form submission
    chatForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        const message = chatInput.value.trim();
        if (!message) return;

        // Add user message
        addMessage(message, 'user');
        chatInput.value = '';

        // Show typing indicator
        showTypingIndicator();

        try {
            // Try to send message to API
            const response = await fetch('/chat/send', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({ message })
            });

            const data = await response.json();

            removeTypingIndicator();

            if (data.success) {
                addMessage(data.ai_response, 'bot');

                // If AI can't answer, show notification
                if (data.needs_admin_response) {
                    addMessage('⚠️ Pertanyaan Anda akan dijawab oleh admin kami.', 'bot');
                }
            } else {
                // Fallback to client-side AI if API fails
                const aiResponse = getAIResponse(message);
                addMessage(aiResponse, 'bot');
            }
        } catch (error) {
            removeTypingIndicator();
            console.error('Error sending message:', error);
            // Fallback to client-side AI if API fails
            const aiResponse = getAIResponse(message);
            addMessage(aiResponse, 'bot');
        }
    });

    function formatChatMessage(text) {
        if (!text) return '';
        let str = String(text)
            .replace(/\\n/g, '\n')
            .replace(/&/g, "&amp;")
            .replace(/</g, "&lt;")
            .replace(/>/g, "&gt;");
        // Convert **text** to <strong>text</strong>
        str = str.replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>');
        return str;
    }

    function addMessage(text, sender) {
        const messageDiv = document.createElement('div');
        messageDiv.className = 'flex items-start gap-3 ' + (sender === 'user' ? 'flex-row-reverse' : '');

        if (sender === 'user') {
            messageDiv.innerHTML = `
                <div class="bg-brand-red text-white rounded-lg p-3 max-w-[80%] shadow-sm">
                    <p class="text-sm whitespace-pre-line leading-relaxed">${formatChatMessage(text)}</p>
                </div>
                <div class="w-8 h-8 rounded-full bg-slate-200 dark:bg-slate-700 flex items-center justify-center shrink-0">
                    <svg class="w-4 h-4 text-slate-600 dark:text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                </div>
            `;
        } else {
            messageDiv.innerHTML = `
                <div class="w-8 h-8 rounded-full bg-brand-red flex items-center justify-center shrink-0">
                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path></svg>
                </div>
                <div class="bg-slate-200/80 dark:bg-slate-800 rounded-lg p-3 max-w-[85%] shadow-sm">
                    <p class="text-sm text-slate-800 dark:text-slate-200 whitespace-pre-line leading-relaxed">${formatChatMessage(text)}</p>
                </div>
            `;
        }

        chatMessages.appendChild(messageDiv);
        chatMessages.scrollTop = chatMessages.scrollHeight;
    }

    function showTypingIndicator() {
        const typingDiv = document.createElement('div');
        typingDiv.id = 'typing-indicator';
        typingDiv.className = 'flex items-start gap-3';
        typingDiv.innerHTML = `
            <div class="w-8 h-8 rounded-full bg-brand-red flex items-center justify-center shrink-0">
                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path></svg>
            </div>
            <div class="bg-slate-200/80 dark:bg-slate-800 rounded-lg p-3 shadow-sm">
                <div class="flex gap-1">
                    <div class="w-2 h-2 bg-slate-400 rounded-full animate-bounce"></div>
                    <div class="w-2 h-2 bg-slate-400 rounded-full animate-bounce" style="animation-delay: 0.1s"></div>
                    <div class="w-2 h-2 bg-slate-400 rounded-full animate-bounce" style="animation-delay: 0.2s"></div>
                </div>
            </div>
        `;
        chatMessages.appendChild(typingDiv);
        chatMessages.scrollTop = chatMessages.scrollHeight;
    }

    function removeTypingIndicator() {
        const typingIndicator = document.getElementById('typing-indicator');
        if (typingIndicator) {
            typingIndicator.remove();
        }
    }

    function getAIResponse(message) {
        const lowerMessage = message.toLowerCase();

        if (lowerMessage.includes('harga') || lowerMessage.includes('price') || lowerMessage.includes('biaya') || lowerMessage.includes('ongkos')) {
            return 'Informasi terkait harga dan pembiayaan solusi ITS kami sangat bergantung pada lingkup proyek, spesifikasi perangkat keras, serta kompleksitas integrasi sistem. Silakan isi formulir di halaman Kontak, atau kirim email langsung ke sales kami di andalanrekakarya@gmail.com. Tim sales kami akan segera merumuskan penawaran komersial (Quotation) terbaik untuk Anda.';
        } else if (lowerMessage.includes('produk') || lowerMessage.includes('layanan') || lowerMessage.includes('fitur') || lowerMessage.includes('alat')) {
            return "Kami menyediakan berbagai solusi Intelligent Transportation System (ITS) terintegrasi:\n\n1. APILL Cerdas (Smart Traffic Light): Mengatur durasi lampu secara adaptif.\n2. ATCS (Area Traffic Control System): Pusat kendali lalu lintas terintegrasi.\n3. VMS Digital (Variable Message Sign): Papan informasi jalan tol digital.\n4. Sistem Monitoring IoT: Sensor loop induktif & klasifikasi kendaraan.\n\nSilakan jelajahi halaman Produk untuk spesifikasi lengkap.";
        } else if (lowerMessage.includes('kontak') || lowerMessage.includes('hubungi') || lowerMessage.includes('telepon') || lowerMessage.includes('email') || lowerMessage.includes('alamat') || lowerMessage.includes('lokasi') || lowerMessage.includes('kantor') || lowerMessage.includes('posisi') || lowerMessage.includes('tempat')) {
            return "Anda dapat menghubungi kantor pusat kami di:\n\n• Alamat: Jl. Duren No.94b, Griyan, Baturan, Kec. Colomadu, Kabupaten Karanganyar, Jawa Tengah 57171 (dekat Surakarta)\n• Telepon: +62 271 123 4567\n• Email: andalanrekakarya@gmail.com\n• Jam Operasional: Senin - Jumat, 08.00 - 17.00 WIB\n\nTim teknis support proyek kami selalu siaga 24/7.";
        } else if (lowerMessage.includes('jam') || lowerMessage.includes('buka') || lowerMessage.includes('operasional')) {
            return 'Kantor kami buka setiap hari Senin - Jumat, pukul 08.00 - 17.00 WIB. Namun untuk monitoring sistem dan dukungan darurat bagi instansi mitra (CCTV, ATCS, APILL), tim teknis lapangan kami siaga penuh 24 jam sehari, 7 hari seminggu.';
        } else if (lowerMessage.includes('terima kasih') || lowerMessage.includes('thanks') || lowerMessage.includes('makasih') || lowerMessage.includes('suwun')) {
            return 'Sama-sama! Senang bisa membantu Anda. Jika ada hal lain yang ingin Anda tanyakan seputar rekayasa lalu lintas atau sistem ITS kami, jangan ragu untuk bertanya lagi.';
        } else if (lowerMessage.includes('halo') || lowerMessage.includes('hi') || lowerMessage.includes('selamat') || lowerMessage.includes('pagi') || lowerMessage.includes('siang') || lowerMessage.includes('sore') || lowerMessage.includes('malam')) {
            return 'Halo! Selamat datang di layanan asisten virtual PT Andalan Reka Karya. Ada yang bisa saya bantu terkait solusi rekayasa lalu lintas dan Intelligent Transportation System (ITS) kami?';
        } else if (lowerMessage.includes('perusahaan') || lowerMessage.includes('company') || lowerMessage.includes('apa itu') || lowerMessage.includes('tentang')) {
            return 'PT Andalan Reka Karya (ARK) adalah anak perusahaan resmi dari PT Marktel yang bergerak di bidang Intelligent Transportation System (ITS). Kami berfokus pada penyusunan perangkat keras dan perangkat lunak cerdas untuk manajemen lalu lintas jalan perkotaan dan jalan tol di seluruh Indonesia guna mewujudkan mobilitas yang aman, lancar, dan efisien.';
        } else if (lowerMessage.includes('sejarah') || lowerMessage.includes('history') || lowerMessage.includes('berdiri') || lowerMessage.includes('didirikan') || lowerMessage.includes('journey')) {
            return 'PT Andalan Reka Karya didirikan sebagai wujud komitmen PT Marktel dalam melahirkan anak perusahaan yang fokus khusus pada solusi integrasi transportasi pintar (ITS) dan rekayasa lalu lintas. Kami kini telah dipercaya untuk memasang dan mengelola sistem transportasi di berbagai kota di Indonesia.';
        } else if (lowerMessage.includes('visi') || lowerMessage.includes('misi')) {
            return 'Visi kami adalah menjadi pelopor utama penyedia teknologi transportasi pintar terintegrasi di Indonesia yang meningkatkan keselamatan dan efisiensi berkendara. Misi kami meliputi pengembangan hardware-software berstandar nasional, membantu pemerintah menanggulangi kemacetan, serta menjaga kepatuhan TKDN dalam negeri.';
        } else if (lowerMessage.includes('apill') || lowerMessage.includes('traffic light') || lowerMessage.includes('lampu lalu lintas') || lowerMessage.includes('merah')) {
            return 'Sistem APILL (Alat Pemberi Isyarat Lalu Lintas) adaptif kami menggunakan radar pendeteksi panjang antrean kendaraan dan kamera kecerdasan buatan (AI). Sistem secara otomatis menghitung durasi hijau optimum sesuai kepadatan jalan, serta terintegrasi dengan koordinasi lampu hijau beruntun (Green Wave) antar persimpangan.';
        } else if (lowerMessage.includes('atcs') || lowerMessage.includes('area traffic')) {
            return 'ATCS (Area Traffic Control System) kami mengintegrasikan seluruh persimpangan jalan kota ke dalam server terpusat. Dilengkapi dengan deteksi otomatis pelanggaran lalu lintas (E-TLE friendly), pelacakan nomor kendaraan, penghitungan volume kendaraan otomatis, serta live streaming kamera pemantau untuk respon cepat manajemen jalan.';
        } else if (lowerMessage.includes('vms') || lowerMessage.includes('variable message') || lowerMessage.includes('papan informasi') || lowerMessage.includes('led')) {
            return 'VMS (Variable Message Sign) kami menggunakan modul LED luar ruangan (outdoor) berkepadatan tinggi yang tahan air dan panas ekstrim. Dikelola secara cloud menggunakan software CMS berbasis web, sehingga operator jalan tol atau dinas perhubungan dapat memperbarui info kemacetan, kecelakaan, atau pengalihan jalan secara instan.';
        } else if (lowerMessage.includes('monitoring') || lowerMessage.includes('cctv') || lowerMessage.includes('kamera') || lowerMessage.includes('sensor')) {
            return 'Kami merancang sistem monitoring lalu lintas berbasis Internet of Things (IoT) yang mencakup CCTV cerdas (computer vision), sensor radar, dan loop induktif. Data real-time disajikan dalam dashboard visual untuk analisis kecepatan rata-rata, volume kendaraan, dan deteksi kemacetan dini.';
        } else if (lowerMessage.includes('marktel') || lowerMessage.includes('induk')) {
            return 'PT Andalan Reka Karya adalah anak perusahaan resmi dari **PT Marktel**, produsen sistem telekomunikasi dan elektronik lalu lintas terkemuka di Indonesia. Kolaborasi ini menjamin pasokan hardware lokal bersertifikasi Kemenhub dengan TKDN tinggi serta dukungan layanan purna jual yang andal.';
        } else if (lowerMessage.includes('surakarta') || lowerMessage.includes('solo') || lowerMessage.includes('karanganyar') || lowerMessage.includes('colomadu')) {
            return 'Kantor operasional kami berada di Colomadu, Kabupaten Karanganyar, Jawa Tengah (wilayah Solo Raya / Surakarta). Kami sangat bangga melayani kebutuhan infrastruktur jalan pintar di daerah Surakarta dan sekitarnya, serta terus melakukan ekspansi proyek ke seluruh Indonesia.';
        } else if (lowerMessage.includes('proyek') || lowerMessage.includes('project') || lowerMessage.includes('klien') || lowerMessage.includes('kerjasama') || lowerMessage.includes('mitra')) {
            return 'Kami bekerja sama erat dengan Dinas Perhubungan (Dishub) tingkat kota, kabupaten, dan provinsi, Kementerian Perhubungan (Kemenhub) RI, serta Badan Usaha Jalan Tol (BUJT) swasta maupun BUMN. Silakan cek halaman Kota Kerjasama untuk melihat daftar sebaran kota.';
        } else if (lowerMessage.includes('sertifikat') || lowerMessage.includes('iso') || lowerMessage.includes('sni') || lowerMessage.includes('standar')) {
            return 'Seluruh produk lampu isyarat (APILL), kontroler ATCS, dan papan VMS kami telah memenuhi spesifikasi teknis resmi dari Kementerian Perhubungan, memiliki sertifikasi Standar Nasional Indonesia (SNI), serta diproduksi di bawah manajemen mutu ISO 9051.';
        } else if (lowerMessage.includes('web') || lowerMessage.includes('website') || lowerMessage.includes('fitur web')) {
            return 'Website kami menampilkan informasi lengkap mengenai rekayasa transportasi, profil tim, modul ATCS, live monitoring data, dan peta lalu lintas Surakarta. Anda juga dapat menggunakan formulir kontak untuk berkonsultasi mengenai kebutuhan proyek Anda.';
        } else {
            return 'Terima kasih atas pesan Anda. Silakan sampaikan detail kebutuhan Anda, atau ajukan pertanyaan resmi melalui email ke andalanrekakarya@gmail.com atau formulir di halaman Kontak.';
        }
    }
}

/* =============================================
   SCROLL REVEAL ANIMATIONS (IntersectionObserver)
   ============================================= */

(function initScrollReveal() {
    // All reveal selectors
    const revealSelectors = '.reveal, .reveal-left, .reveal-right, .reveal-zoom';

    const revealObserver = new IntersectionObserver(function(entries) {
        entries.forEach(function(entry) {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
                // Once revealed, stop observing to save resources
                revealObserver.unobserve(entry.target);
            }
        });
    }, {
        threshold: 0.12,       // trigger when 12% of element is visible
        rootMargin: '0px 0px -40px 0px'  // slightly before the element enters
    });

    // Also trigger section-title-line animated underline
    const titleLineObserver = new IntersectionObserver(function(entries) {
        entries.forEach(function(entry) {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
                titleLineObserver.unobserve(entry.target);
            }
        });
    }, { threshold: 0.3 });

    function attachObservers() {
        document.querySelectorAll(revealSelectors).forEach(function(el) {
            revealObserver.observe(el);
        });
        document.querySelectorAll('.section-title-line').forEach(function(el) {
            titleLineObserver.observe(el);
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', attachObservers);
    } else {
        attachObservers();
    }
})();

/* =============================================
   ANIMATED NUMBER COUNTER (stat-number)
   ============================================= */

(function initCounterAnimations() {
    /**
     * Smoothly count up a number from 0 to target
     * @param {HTMLElement} el  - the element to update
     * @param {number} target   - final number value
     * @param {string} suffix   - appended text (e.g. "+")
     * @param {number} duration - animation duration in ms
     */
    function animateCounter(el, target, suffix, duration) {
        suffix = suffix || '';
        duration = duration || 1800;

        var startTime = null;
        var startValue = 0;

        // Easing function: ease-out cubic
        function easeOutCubic(t) {
            return 1 - Math.pow(1 - t, 3);
        }

        function step(timestamp) {
            if (!startTime) startTime = timestamp;
            var elapsed = timestamp - startTime;
            var progress = Math.min(elapsed / duration, 1);
            var eased = easeOutCubic(progress);
            var current = Math.floor(eased * (target - startValue) + startValue);
            el.textContent = current + suffix;

            if (progress < 1) {
                requestAnimationFrame(step);
            } else {
                // Snap to final value
                el.textContent = target + suffix;
                el.classList.add('counting'); // trigger pop animation
                setTimeout(function() { el.classList.remove('counting'); }, 400);
            }
        }

        requestAnimationFrame(step);
    }

    var counterObserver = new IntersectionObserver(function(entries) {
        entries.forEach(function(entry) {
            if (entry.isIntersecting) {
                var el = entry.target;
                var target = parseInt(el.getAttribute('data-counter'), 10);
                var suffix = el.getAttribute('data-suffix') || '';
                if (!isNaN(target)) {
                    animateCounter(el, target, suffix, 1600);
                }
                counterObserver.unobserve(el);
            }
        });
    }, {
        threshold: 0.5
    });

    function attachCounterObservers() {
        document.querySelectorAll('[data-counter]').forEach(function(el) {
            // Set initial display to 0 so counter starts from 0
            var suffix = el.getAttribute('data-suffix') || '';
            el.textContent = '0' + suffix;
            counterObserver.observe(el);
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', attachCounterObservers);
    } else {
        attachCounterObservers();
    }
})();
