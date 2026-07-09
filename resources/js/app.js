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
            contact: 'Hubungi Kami'
        },
        stats: {
            cities: 'Kota Kerjasama',
            companies: 'Perusahaan Kerjasama',
            systems: 'Sistem ITS Terpasang'
        },
        about: {
            title: 'TENTANG PT ANDALAN REKA KARYA',
            subtitle: 'Anak Perusahaan dari PT Marktel',
            history: 'Sejarah & Kemitraan',
            vision: 'Visi',
            mission: 'Misi',
            director: 'Sambutan Direktur',
            directorName: 'Direktur Utama',
            timeline: 'Sejarah Perusahaan'
        },
        monitoring: {
            title: 'LIVE MONITORING PROJECT',
            active: 'Project Aktif',
            completed: 'Project Selesai',
            inProgress: 'Sedang Berjalan',
            pending: 'Menunggu'
        },
        traffic: {
            title: 'PETA LALU LINTAS REAL-TIME',
            subtitle: 'Monitor kondisi jalan dan kemacetan secara langsung',
            congested: 'Macet',
            moderate: 'Sedang',
            smooth: 'Lancar'
        },
        whyChooseUs: {
            title: 'MENGAPA MEMILIH KAMI?',
            subtitle: 'Tim profesional berpengalaman di bidang ITS'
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
            contact: 'Contact Us'
        },
        stats: {
            cities: 'Partner Cities',
            companies: 'Partner Companies',
            systems: 'ITS Systems Installed'
        },
        about: {
            title: 'ABOUT PT ANDALAN REKA KARYA',
            subtitle: 'A Subsidiary of PT Marktel',
            history: 'History & Partnership',
            vision: 'Vision',
            mission: 'Mission',
            director: 'Director\'s Welcome',
            directorName: 'Chief Executive Officer',
            timeline: 'Company History'
        },
        monitoring: {
            title: 'LIVE PROJECT MONITORING',
            active: 'Active Projects',
            completed: 'Completed Projects',
            inProgress: 'In Progress',
            pending: 'Pending'
        },
        traffic: {
            title: 'REAL-TIME TRAFFIC MAP',
            subtitle: 'Monitor road conditions and congestion live',
            congested: 'Congested',
            moderate: 'Moderate',
            smooth: 'Smooth'
        },
        whyChooseUs: {
            title: 'WHY CHOOSE US?',
            subtitle: 'Experienced professional team in ITS field'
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
    
    // Update navigation
    document.querySelectorAll('[data-i18n]').forEach(el => {
        const key = el.getAttribute('data-i18n');
        const keys = key.split('.');
        let value = t;
        keys.forEach(k => value = value?.[k]);
        if (value) el.textContent = value;
    });

    // Update HTML lang attribute
    document.documentElement.lang = currentLang;

    // Update language selector display
    const langSelector = document.querySelector('.lang-selector span');
    if (langSelector) {
        langSelector.textContent = currentLang === 'id' ? 'ID (INA)' : 'EN (USA)';
    }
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

    // Sample traffic data for Surakarta
    const trafficData = [
        { lat: -7.5615, lng: 110.8294, status: 'congested', name: 'Jl. Slamet Riyadi' },
        { lat: -7.5515, lng: 110.8394, status: 'moderate', name: 'Jl. Brigjen Suryadi' },
        { lat: -7.5715, lng: 110.8194, status: 'smooth', name: 'Jl. Moewardi' },
        { lat: -7.5455, lng: 110.8354, status: 'congested', name: 'Jl. Yosodipuro' },
        { lat: -7.5755, lng: 110.8454, status: 'moderate', name: 'Jl. Dr. Rajiman' },
        { lat: -7.5585, lng: 110.8154, status: 'smooth', name: 'Jl. Adi Sucipto' },
    ];

    // Add markers for traffic conditions
    trafficData.forEach(point => {
        const color = point.status === 'congested' ? '#dc2626' :
                     point.status === 'moderate' ? '#eab308' : '#22c55e';

        const marker = L.circleMarker([point.lat, point.lng], {
            radius: 15,
            fillColor: color,
            color: '#fff',
            weight: 2,
            opacity: 1,
            fillOpacity: 0.8
        }).addTo(map);

        marker.bindPopup(`
            <div style="color: #000;">
                <strong>${point.name}</strong><br>
                Status: <span style="color: ${color}; font-weight: bold;">
                    ${point.status === 'congested' ? 'Macet' :
                      point.status === 'moderate' ? 'Sedang' : 'Lancar'}
                </span>
            </div>
        `);
    });

    // Update traffic data periodically (simulation)
    setInterval(() => {
        trafficData.forEach(point => {
            // Randomly change traffic status
            const statuses = ['congested', 'moderate', 'smooth'];
            point.status = statuses[Math.floor(Math.random() * statuses.length)];
        });

        // Update markers
        map.eachLayer(layer => {
            if (layer instanceof L.CircleMarker) {
                const randomPoint = trafficData[Math.floor(Math.random() * trafficData.length)];
                const color = randomPoint.status === 'congested' ? '#dc2626' :
                             randomPoint.status === 'moderate' ? '#eab308' : '#22c55e';
                layer.setStyle({ fillColor: color });
            }
        });
    }, 10000); // Update every 10 seconds
}

// Footer Map Initialization
function initFooterMap() {
    const mapContainer = document.getElementById('footer-map');
    if (!mapContainer) return;

    // Initialize Leaflet map - Colomadu, Karanganyar coordinates
    const map = L.map('footer-map').setView([-7.4667, 110.8167], 15);

    // Add tile layer based on theme
    const isDark = document.documentElement.classList.contains('dark');
    const tileLayerUrl = isDark
        ? 'https://{s}.basemaps.cartocdn.com/dark_all/{z}/{x}/{y}{r}.png'
        : 'https://{s}.basemaps.cartocdn.com/light_all/{z}/{x}/{y}{r}.png';

    L.tileLayer(tileLayerUrl, {
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors &copy; <a href="https://carto.com/attributions">CARTO</a>',
        subdomains: 'abcd',
        maxZoom: 20
    }).addTo(map);

    // Add marker for company location
    L.marker([-7.4667, 110.8167]).addTo(map)
        .bindPopup('<strong>PT Andalan Reka Karya</strong><br>Jl. Duren No.94b, Griyan, Baturan<br>Kec. Colomadu, Kabupaten Karanganyar')
        .openPopup();
}

// Update map theme when theme is toggled
function updateMapTheme() {
    const mapContainer = document.getElementById('traffic-map');
    if (!mapContainer) return;

    const map = window.trafficMapInstance;
    if (!map) return;

    // Remove existing tile layers
    map.eachLayer(layer => {
        if (layer instanceof L.TileLayer) {
            map.removeLayer(layer);
        }
    });

    // Re-add Google Maps Traffic layer to preserve live traffic monitoring
    L.tileLayer('https://{s}.google.com/vt/lyrs=m,traffic&x={x}&y={y}&z={z}', {
        attribution: '&copy; Google Maps Traffic',
        subdomains: ['mt0','mt1','mt2','mt3'],
        maxZoom: 20
    }).addTo(map);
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
    const closeChatBtn = document.getElementById('close-chat');
    const chatForm = document.getElementById('chat-form');
    const chatInput = document.getElementById('chat-input');
    const chatMessages = document.getElementById('chat-messages');

    // Toggle chat widget
    customerServiceBtn.addEventListener('click', () => {
        chatWidget.classList.toggle('hidden');
    });

    closeChatBtn.addEventListener('click', () => {
        chatWidget.classList.add('hidden');
    });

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

    function addMessage(text, sender) {
        const messageDiv = document.createElement('div');
        messageDiv.className = 'flex items-start gap-3 ' + (sender === 'user' ? 'flex-row-reverse' : '');

        if (sender === 'user') {
            messageDiv.innerHTML = `
                <div class="bg-brand-red text-white rounded-lg p-3 max-w-[80%] shadow-sm">
                    <p class="text-sm">${text}</p>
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
                <div class="bg-slate-200/80 dark:bg-slate-800 rounded-lg p-3 max-w-[80%] shadow-sm">
                    <p class="text-sm text-slate-800 dark:text-slate-200">${text}</p>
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
       function getAIResponse(message) {
        const lowerMessage = message.toLowerCase();

        if (lowerMessage.includes('harga') || lowerMessage.includes('price') || lowerMessage.includes('biaya') || lowerMessage.includes('ongkos')) {
            return 'Informasi terkait harga dan pembiayaan solusi ITS kami sangat bergantung pada lingkup proyek, spesifikasi perangkat keras (seperti kapasitas Solar Cell, jenis sensor radar/kamera AI), serta kompleksitas integrasi sistem. Silakan isi formulir di halaman Kontak, atau kirim email langsung ke sales kami di info@ark.co.id. Tim sales kami akan segera merumuskan penawaran komersial (Quotation) terbaik untuk Anda.';
        } else if (lowerMessage.includes('produk') || lowerMessage.includes('layanan') || lowerMessage.includes('fitur') || lowerMessage.includes('alat')) {
            return 'Kami menyediakan berbagai solusi Intelligent Transportation System (ITS) terintegrasi, antara lain:\n1. **APILL Cerdas (Smart Traffic Light)**: Mengatur durasi lampu secara adaptif menggunakan sensor radar atau kamera berbasis AI.\n2. **ATCS (Area Traffic Control System)**: Pusat kendali lalu lintas terintegrasi untuk pemantauan real-time kota.\n3. **VMS Digital (Variable Message Sign)**: Papan informasi jalan tol digital dinamis dengan sistem CMS cloud.\n4. **Sistem Monitoring IoT**: Sensor loop induktif, klasifikasi kendaraan otomatis, dan monitoring kecepatan.\nSilakan jelajahi halaman Produk untuk info spesifikasi lengkap.';
        } else if (lowerMessage.includes('kontak') || lowerMessage.includes('hubungi') || lowerMessage.includes('telepon') || lowerMessage.includes('email') || lowerMessage.includes('alamat') || lowerMessage.includes('lokasi') || lowerMessage.includes('kantor') || lowerMessage.includes('posisi') || lowerMessage.includes('tempat')) {
            return 'Anda dapat menghubungi kantor pusat kami di:\n- **Alamat**: Jl. Duren No.94b, Griyan, Baturan, Kec. Colomadu, Kabupaten Karanganyar, Jawa Tengah 57171 (dekat Surakarta).\n- **Telepon**: +62 271 123 4567\n- **Email**: info@ark.co.id\n- **Jam Operasional**: Senin - Jumat, 08.00 - 17.00 WIB. Tim teknis support proyek kami selalu siaga 24/7.';
        } else if (lowerMessage.includes('jam') || lowerMessage.includes('buka') || lowerMessage.includes('operasional')) {
            return 'Kantor kami buka setiap hari Senin - Jumat, pukul 08.00 - 17.00 WIB. Namun untuk monitoring sistem dan dukungan darurat bagi instansi mitra (CCTV, ATCS, APILL), tim teknis lapangan kami siaga penuh 24 jam sehari, 7 hari seminggu.';
        } else if (lowerMessage.includes('terima kasih') || lowerMessage.includes('thanks') || lowerMessage.includes('makasih') || lowerMessage.includes('suwun')) {
            return 'Sama-sama! Senang bisa membantu Anda. Jika ada hal lain yang ingin Anda tanyakan seputar rekayasa lalu lintas atau sistem ITS kami, jangan ragu untuk bertanya lagi.';
        } else if (lowerMessage.includes('halo') || lowerMessage.includes('hi') || lowerMessage.includes('selamat') || lowerMessage.includes('pagi') || lowerMessage.includes('siang') || lowerMessage.includes('sore') || lowerMessage.includes('malam')) {
            return 'Halo! Selamat datang di layanan asisten virtual PT Andalan Reka Karya. Ada yang bisa saya bantu terkait solusi rekayasa lalu lintas dan Intelligent Transportation System (ITS) kami?';
        } else if (lowerMessage.includes('perusahaan') || lowerMessage.includes('company') || lowerMessage.includes('apa itu') || lowerMessage.includes('tentang')) {
            return 'PT Andalan Reka Karya (ARK) adalah anak perusahaan resmi dari PT Marktel yang bergerak di bidang Intelligent Transportation System (ITS). Kami berfokus pada penyusunan perangkat keras dan perangkat lunak cerdas untuk manajemen lalu lintas jalan perkotaan dan jalan tol di seluruh Indonesia guna mewujudkan mobilitas yang aman, lancar, dan efisien.';
        } else if (lowerMessage.includes('sejarah') || lowerMessage.includes('history') || lowerMessage.includes('berdiri') || lowerMessage.includes('didirikan') || lowerMessage.includes('journey')) {
            return 'PT Andalan Reka Karya didirikan pada tahun 2018 sebagai wujud komitmen PT Marktel dalam melahirkan anak perusahaan yang fokus khusus pada solusi integrasi transportasi pintar (ITS) dan rekayasa lalu lintas. Kami kini telah dipercaya untuk memasang dan mengelola sistem transportasi di lebih dari 100 kota di Indonesia.';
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
            return 'Kami bekerja sama erat dengan Dinas Perhubungan (Dishub) tingkat kota, kabupaten, dan provinsi, Kementerian Perhubungan (Kemenhub) RI, serta Badan Usaha Jalan Tol (BUJT) swasta maupun BUMN. Kami telah menyelesaikan lebih dari 100 instalasi sistem pintar di seluruh Indonesia.';
        } else if (lowerMessage.includes('sertifikat') || lowerMessage.includes('iso') || lowerMessage.includes('sni') || lowerMessage.includes('standar')) {
            return 'Seluruh produk lampu isyarat (APILL), kontroler ATCS, dan papan VMS kami telah memenuhi spesifikasi teknis resmi dari Kementerian Perhubungan, memiliki sertifikasi Standar Nasional Indonesia (SNI), serta diproduksi di bawah manajemen mutu ISO 9051.';
        } else if (lowerMessage.includes('web') || lowerMessage.includes('website') || lowerMessage.includes('fitur web')) {
            return 'Website kami menampilkan informasi lengkap mengenai rekayasa transportasi, profil tim, modul ATCS, live monitoring data, dan peta lalu lintas Surakarta. Anda juga dapat menggunakan formulir kontak untuk berkonsultasi mengenai kebutuhan proyek Anda.';
        } else {
            return 'Terima kasih atas pesan Anda. Terkait pertanyaan spesifik Anda, silakan ajukan secara resmi melalui email ke info@ark.co.id, atau tim admin kami akan segera menanggapi langsung chat ini apabila Anda meninggalkan kontak nama, email, atau nomor telepon aktif.';
        }
    }   }
}
