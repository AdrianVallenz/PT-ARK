<?php

namespace Database\Seeders;

use App\Models\CompanySetting;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Setup Admin Account
        User::updateOrCreate(
            ['email' => 'admin@ark.co.id'],
            [
                'name' => 'Admin PT ARK',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
                'phone' => '+62 811-2222-3333',
            ]
        );

        // 2. Setup Normal User Account
        User::updateOrCreate(
            ['email' => 'user@ark.co.id'],
            [
                'name' => 'Klien Demo',
                'password' => Hash::make('user123'),
                'role' => 'user',
                'phone' => '+62 855-6666-7777',
            ]
        );

        // 3. Setup Company Settings
        $settings = [
            'address' => 'Jl. Duren No.94b, Griyan, Baturan, Kec. Colomadu, Kabupaten Karanganyar, Jawa Tengah 57171, Indonesia',
            'email' => 'andalanrekakarya@gmail.com',
            'phone' => '+62 271 123 4567',
            'hero_video_url' => 'https://player.vimeo.com/external/371433846.sd.mp4?s=236da2f3c054ba2011c750bb206eedaf0e86b937&profile_id=139&oauth2_token_id=57447761',
            'tagline' => 'SMART MOBILITY SOLUTIONS',
            'company_description' => 'PT Andalan Reka Karya menghadirkan solusi rekayasa lalu lintas dan Intelligent Transportation System (ITS) yang inovatif, andal, dan berkualitas untuk mendukung terciptanya infrastruktur transportasi yang aman, efisien, dan berkelanjutan di Indonesia.',
            'about_text' => 'PT Andalan Reka Karya didirikan sebagai respon atas meningkatnya kebutuhan sistem transportasi cerdas di Indonesia. Sebagai anak perusahaan dari PT Marktel, perusahaan elektronik dan telekomunikasi terkemuka yang telah memiliki pengalaman puluhan tahun, PT Andalan Reka Karya hadir dengan komitmen tinggi untuk menghadirkan keahlian rekayasa lalu lintas (Traffic Engineering) dan sistem navigasi digital. Kami mengintegrasikan teknologi perangkat keras berkualitas militer/industri dengan aplikasi perangkat lunak berbasis web dan cloud. Kolaborasi erat dengan PT Marktel memberikan kami kekuatan manufaktur lokal dengan standar internasional guna memasok peralatan transportasi bersertifikat resmi.',
            'vision' => 'Menjadi pionir terdepan dalam penyediaan teknologi transportasi pintar terintegrasi di Indonesia yang meningkatkan keselamatan, kenyamanan, dan efisiensi mobilitas masyarakat.',
            'mission' => "Mengembangkan inovasi perangkat keras dan perangkat lunak Intelligent Transportation System (ITS) yang andal dan berdaya saing tinggi.\nMembantu instansi pemerintah dan pengelola jalan tol dalam memecahkan masalah kemacetan dan keselamatan berkendara.\nMenjamin ketersediaan pasokan manufaktur dalam negeri dengan tingkat komponen dalam negeri (TKDN) yang optimal bersama PT Marktel.",
            'storage_disk' => 'public',
        ];

        foreach ($settings as $key => $val) {
            CompanySetting::setVal($key, $val);
        }

        // 4. Setup Core Products
        $products = [
            [
                'title' => 'Area Traffic Control System (ATCS)',
                'description' => 'ATCS (Area Traffic Control System) adalah sistem pengendalian lalu lintas berbasis komputer yang mengontrol seluruh persimpangan lampu lalu lintas di suatu area kota secara terpadu. Sistem ini memantau arus kendaraan secara real-time menggunakan AI camera, sensor radar, dan loop induktif untuk mendeteksi kepadatan kendaraan pada persimpangan, lalu menyesuaikan siklus lampu hijau secara dinamis guna meminimalkan hambatan dan antrean.',
                'features' => "Integrasi kontroler cloud monitoring real-time\nOptimasi siklus lampu hijau adaptif dan dinamis\nDeteksi kemacetan berbasis AI (Artificial Intelligence)\nSertifikasi teknis Kementerian Perhubungan RI",
            ],
            [
                'title' => 'Traffic Light Cerdas (APILL)',
                'description' => 'Alat Pemberi Isyarat Lalu Lintas (APILL) pintar dirancang untuk persimpangan jalan perkotaan dengan konsumsi daya rendah dan tingkat keandalan tinggi. Menggunakan lampu LED ultra-bright berdaya tahan tinggi dengan opsi catu daya cadangan Solar Cell (tenaga surya) ramah lingkungan. Dilengkapi smart controller IoT untuk sinkronisasi antarlampu lalu lintas via jaringan cloud.',
                'features' => "Lampu aspek LED visibilitas tinggi hingga 500 meter\nCatu daya cadangan Solar Cell ramah lingkungan\nSmart controller berbasis mikrokontroler IoT\nSertifikasi SNI (Standar Nasional Indonesia) keselamatan jalan",
            ],
            [
                'title' => 'Variable Message Sign (VMS) Jalan Tol',
                'description' => 'Papan informasi digital dinamis yang ditempatkan di jalan tol maupun jalan arteri utama perkotaan. Berfungsi menyebarkan informasi darurat, tingkat kepadatan lalu lintas, kecelakaan, cuaca buruk, maupun imbauan keselamatan kepada pengendara secara instan dari pusat kendali (Control Room) melalui CMS web yang dihosting di cloud terenkripsi.',
                'features' => "Lampu LED outdoor kecerahan tinggi (High Brightness) IP65\nSistem manajemen konten (CMS) berbasis Web Cloud\nKonektivitas seluler 4G/5G terenkripsi\nSesuai regulasi standar teknis BPJT",
            ],
            [
                'title' => 'Sistem Gerbang Tol Otomatis (Toll Gate System)',
                'description' => 'Sistem pengumpulan tol elektronik otomatis (E-Toll reader) terintegrasi yang andal, cepat, dan aman. Dilengkapi pembaca kartu nirkabel (RFID/Dedicated Short Range Communication), sensor klasifikasi golongan kendaraan otomatis, dan palang pintu tol berkecepatan tinggi.',
                'features' => "Reader kartu multi-issuer frekuensi tinggi\nKlasifikasi golongan kendaraan otomatis (AVC)\nPalang tol otomatis berkecepatan 0.6 detik\nIntegrasi pelaporan data transaksi real-time ke cloud",
            ]
        ];

        foreach ($products as $prod) {
            Product::updateOrCreate(
                ['slug' => Str::slug($prod['title'])],
                [
                    'title' => $prod['title'],
                    'description' => $prod['description'],
                    'features' => $prod['features'],
                ]
            );
        }

        $this->call(CooperationDataSeeder::class);

        // 5. Setup Sample Project Locations (Map Pins)
        $projectLocations = [
            [
                'name' => 'ATCS Kota Bandung',
                'address' => 'Jl. Soekarno-Hatta, Gedebage, Kota Bandung, Jawa Barat',
                'description' => 'Penyusunan Kontroler APILL Cerdas & Kamera AI',
                'year' => 2024,
                'status' => 'Selesai',
            ],
            [
                'name' => 'Sistem APILL Adaptif Surakarta',
                'address' => 'Jl. Slamet Riyadi, Kota Surakarta, Jawa Tengah',
                'description' => 'Instalasi APILL Adaptif Cerdas Terintegrasi',
                'year' => 2025,
                'status' => 'Selesai',
            ],
            [
                'name' => 'VMS Tol Cipali',
                'address' => 'Gerbang Tol Cikopo, Purwakarta, Jawa Barat',
                'description' => 'Penyediaan Variable Message Sign (VMS) Tol',
                'year' => 2026,
                'status' => 'Berjalan',
            ],
            [
                'name' => 'ATCS Kota Semarang',
                'address' => 'Simpang Lima, Kota Semarang, Jawa Tengah',
                'description' => 'Integrasi Pusat Kendali ATCS Kota',
                'year' => 2023,
                'status' => 'Selesai',
            ],
            [
                'name' => 'Monitoring Kamera AI Surabaya',
                'address' => 'Jl. Tunjungan, Kota Surabaya, Jawa Timur',
                'description' => 'Sensor Kamera AI Klasifikasi Kendaraan',
                'year' => 2025,
                'status' => 'Maintenance',
            ],
            [
                'name' => 'ATCS Kota Denpasar',
                'address' => 'Jl. Teuku Umar, Kota Denpasar, Bali',
                'description' => 'Penyusunan Kontroler APILL Cerdas',
                'year' => 2024,
                'status' => 'Selesai',
            ],
        ];

        foreach ($projectLocations as $loc) {
            \App\Models\ProjectLocation::updateOrCreate(
                ['name' => $loc['name']],
                $loc
            );
        }
    }
}
