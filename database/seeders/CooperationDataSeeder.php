<?php

namespace Database\Seeders;

use App\Models\CooperationCity;
use App\Models\CooperationCompany;
use App\Models\CooperationSystem;
use Illuminate\Database\Seeder;

class CooperationDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Seed Cities
        $provinces = [
            'Bali' => ['Denpasar', 'Badung', 'Gianyar', 'Tabanan', 'Buleleng', 'Klungkung', 'Karangasem', 'Jembrana', 'Bangli'],
            'DKI Jakarta' => ['Jakarta Selatan', 'Jakarta Pusat', 'Jakarta Barat', 'Jakarta Utara', 'Jakarta Timur'],
            'Jawa Barat' => ['Bandung', 'Bekasi', 'Bogor', 'Depok', 'Tasikmalaya', 'Cirebon', 'Cimahi', 'Sukabumi', 'Banjar', 'Sumedang', 'Garut'],
            'Jawa Tengah' => ['Semarang', 'Surakarta', 'Magelang', 'Tegal', 'Pekalongan', 'Salatiga', 'Klaten', 'Boyolali', 'Sukoharjo', 'Karanganyar', 'Wonogiri', 'Sragen'],
            'Jawa Timur' => ['Surabaya', 'Malang', 'Kediri', 'Madiun', 'Probolinggo', 'Pasuruan', 'Blitar', 'Batu', 'Sidoarjo', 'Gresik', 'Mojokerto', 'Banyuwangi'],
            'DI Yogyakarta' => ['Yogyakarta', 'Sleman', 'Bantul', 'Kulon Progo', 'Gunungkidul'],
            'Banten' => ['Tangerang', 'Serang', 'Cilegon', 'Tangerang Selatan', 'Pandeglang', 'Lebak'],
            'Sumatera Utara' => ['Medan', 'Binjai', 'Pematangsiantar', 'Tanjungbalai', 'Tebing Tinggi', 'Sibolga', 'Padang Sidempuan'],
            'Sumatera Barat' => ['Padang', 'Bukittinggi', 'Payakumbuh', 'Solok', 'Pariaman', 'Padang Panjang', 'Sawahlunto'],
            'Riau' => ['Pekanbaru', 'Dumai'],
            'Sumatera Selatan' => ['Palembang', 'Prabumulih', 'Lubuklinggau', 'Pagar Alam'],
            'Sulawesi Selatan' => ['Makassar', 'Gowa', 'Maros', 'Parepare', 'Palopo'],
            'Kalimantan Timur' => ['Samarinda', 'Balikpapan', 'Bontang', 'Kutai Kartanegara'],
            'Papua' => ['Jayapura', 'Merauke', 'Mimika'],
            'Aceh' => ['Banda Aceh', 'Lhokseumawe', 'Langsa', 'Meulaboh'],
            'Jambi' => ['Jambi', 'Sungai Penuh'],
            'Lampung' => ['Bandar Lampung', 'Metro'],
            'Kalimantan Barat' => ['Pontianak', 'Singkawang'],
            'Sulawesi Utara' => ['Manado', 'Bitung', 'Tomohon'],
            'Nusa Tenggara Barat' => ['Mataram', 'Bima'],
            'Nusa Tenggara Timur' => ['Kupang']
        ];

        $cityProjects = [
            'ATCS Simpang Utama & Monitoring Kamera AI',
            'Sistem APILL Adaptif Cerdas Terintegrasi',
            'Variable Message Sign (VMS) Info Lalu Lintas',
            'IoT Sensor Kecepatan & Volume Kendaraan',
            'Sistem Koordinasi Lampu Hijau Beruntun (Green Wave)',
            'CCTV Surveillance & Klasifikasi Kendaraan Otomatis'
        ];

        // Mapping institusi mitra per kota (prioritas kota utama, sisanya auto-generate)
        $institutionMap = [
            // Bali
            'Denpasar'          => 'Dinas Perhubungan Kota Denpasar',
            'Badung'            => 'Dinas Perhubungan Kabupaten Badung',
            'Gianyar'           => 'Dinas Perhubungan Kabupaten Gianyar',
            'Tabanan'           => 'Dinas Perhubungan Kabupaten Tabanan',
            'Buleleng'          => 'Dinas Perhubungan Kabupaten Buleleng',
            'Klungkung'         => 'Dinas Perhubungan Kabupaten Klungkung',
            'Karangasem'        => 'Dinas Perhubungan Kabupaten Karangasem',
            'Jembrana'          => 'Dinas Perhubungan Kabupaten Jembrana',
            'Bangli'            => 'Dinas Perhubungan Kabupaten Bangli',
            // DKI Jakarta
            'Jakarta Selatan'   => 'Dinas Perhubungan Provinsi DKI Jakarta',
            'Jakarta Pusat'     => 'Dinas Perhubungan Provinsi DKI Jakarta',
            'Jakarta Barat'     => 'Dinas Perhubungan Provinsi DKI Jakarta',
            'Jakarta Utara'     => 'Dinas Perhubungan Provinsi DKI Jakarta',
            'Jakarta Timur'     => 'Dinas Perhubungan Provinsi DKI Jakarta',
            // Jawa Barat
            'Bandung'           => 'Dinas Perhubungan Kota Bandung',
            'Bekasi'            => 'Dinas Perhubungan Kota Bekasi',
            'Bogor'             => 'Dinas Perhubungan Kota Bogor',
            'Depok'             => 'Dinas Perhubungan Kota Depok',
            'Tasikmalaya'       => 'Dinas Perhubungan Kota Tasikmalaya',
            'Cirebon'           => 'Dinas Perhubungan Kota Cirebon',
            'Cimahi'            => 'Dinas Perhubungan Kota Cimahi',
            'Sukabumi'          => 'Dinas Perhubungan Kota Sukabumi',
            'Banjar'            => 'Dinas Perhubungan Kota Banjar',
            'Sumedang'          => 'Dinas Perhubungan Kabupaten Sumedang',
            'Garut'             => 'Dinas Perhubungan Kabupaten Garut',
            // Jawa Tengah
            'Semarang'          => 'Dinas Perhubungan Kota Semarang',
            'Surakarta'         => 'Dinas Perhubungan Kota Surakarta',
            'Magelang'          => 'Dinas Perhubungan Kota Magelang',
            'Tegal'             => 'Dinas Perhubungan Kota Tegal',
            'Pekalongan'        => 'Dinas Perhubungan Kota Pekalongan',
            'Salatiga'          => 'Dinas Perhubungan Kota Salatiga',
            'Klaten'            => 'Dinas Perhubungan Kabupaten Klaten',
            'Boyolali'          => 'Dinas Perhubungan Kabupaten Boyolali',
            'Sukoharjo'         => 'Dinas Perhubungan Kabupaten Sukoharjo',
            'Karanganyar'       => 'Dinas Perhubungan Kabupaten Karanganyar',
            'Wonogiri'          => 'Dinas Perhubungan Kabupaten Wonogiri',
            'Sragen'            => 'Dinas Perhubungan Kabupaten Sragen',
            // Jawa Timur
            'Surabaya'          => 'Dinas Perhubungan Kota Surabaya',
            'Malang'            => 'Dinas Perhubungan Kota Malang',
            'Kediri'            => 'Dinas Perhubungan Kota Kediri',
            'Madiun'            => 'Dinas Perhubungan Kota Madiun',
            'Probolinggo'       => 'Dinas Perhubungan Kota Probolinggo',
            'Pasuruan'          => 'Dinas Perhubungan Kota Pasuruan',
            'Blitar'            => 'Dinas Perhubungan Kota Blitar',
            'Batu'              => 'Dinas Perhubungan Kota Batu',
            'Sidoarjo'          => 'Dinas Perhubungan Kabupaten Sidoarjo',
            'Gresik'            => 'Dinas Perhubungan Kabupaten Gresik',
            'Mojokerto'         => 'Dinas Perhubungan Kabupaten Mojokerto',
            'Banyuwangi'        => 'Dinas Perhubungan Kabupaten Banyuwangi',
            // DI Yogyakarta
            'Yogyakarta'        => 'Dinas Perhubungan Kota Yogyakarta',
            'Sleman'            => 'Dinas Perhubungan Kabupaten Sleman',
            'Bantul'            => 'Dinas Perhubungan Kabupaten Bantul',
            'Kulon Progo'       => 'Dinas Perhubungan Kabupaten Kulon Progo',
            'Gunungkidul'       => 'Dinas Perhubungan Kabupaten Gunungkidul',
            // Banten
            'Tangerang'         => 'Dinas Perhubungan Kota Tangerang',
            'Serang'            => 'Dinas Perhubungan Kota Serang',
            'Cilegon'           => 'Dinas Perhubungan Kota Cilegon',
            'Tangerang Selatan' => 'Dinas Perhubungan Kota Tangerang Selatan',
            'Pandeglang'        => 'Dinas Perhubungan Kabupaten Pandeglang',
            'Lebak'             => 'Dinas Perhubungan Kabupaten Lebak',
            // Sumatera Utara
            'Medan'             => 'Dinas Perhubungan Kota Medan',
            'Binjai'            => 'Dinas Perhubungan Kota Binjai',
            'Pematangsiantar'   => 'Dinas Perhubungan Kota Pematangsiantar',
            'Tanjungbalai'      => 'Dinas Perhubungan Kota Tanjungbalai',
            'Tebing Tinggi'     => 'Dinas Perhubungan Kota Tebing Tinggi',
            'Sibolga'           => 'Dinas Perhubungan Kota Sibolga',
            'Padang Sidempuan'  => 'Dinas Perhubungan Kota Padang Sidempuan',
            // Sumatera Barat
            'Padang'            => 'Dinas Perhubungan Kota Padang',
            'Bukittinggi'       => 'Dinas Perhubungan Kota Bukittinggi',
            'Payakumbuh'        => 'Dinas Perhubungan Kota Payakumbuh',
            'Solok'             => 'Dinas Perhubungan Kota Solok',
            'Pariaman'          => 'Dinas Perhubungan Kota Pariaman',
            'Padang Panjang'    => 'Dinas Perhubungan Kota Padang Panjang',
            'Sawahlunto'        => 'Dinas Perhubungan Kota Sawahlunto',
            // Riau
            'Pekanbaru'         => 'Dinas Perhubungan Kota Pekanbaru',
            'Dumai'             => 'Dinas Perhubungan Kota Dumai',
            // Sumatera Selatan
            'Palembang'         => 'Dinas Perhubungan Kota Palembang',
            'Prabumulih'        => 'Dinas Perhubungan Kota Prabumulih',
            'Lubuklinggau'      => 'Dinas Perhubungan Kota Lubuklinggau',
            'Pagar Alam'        => 'Dinas Perhubungan Kota Pagar Alam',
            // Sulawesi Selatan
            'Makassar'          => 'Dinas Perhubungan Kota Makassar',
            'Gowa'              => 'Dinas Perhubungan Kabupaten Gowa',
            'Maros'             => 'Dinas Perhubungan Kabupaten Maros',
            'Parepare'          => 'Dinas Perhubungan Kota Parepare',
            'Palopo'            => 'Dinas Perhubungan Kota Palopo',
            // Kalimantan Timur
            'Samarinda'         => 'Dinas Perhubungan Kota Samarinda',
            'Balikpapan'        => 'Dinas Perhubungan Kota Balikpapan',
            'Bontang'           => 'Dinas Perhubungan Kota Bontang',
            'Kutai Kartanegara' => 'Dinas Perhubungan Kabupaten Kutai Kartanegara',
            // Papua
            'Jayapura'          => 'Dinas Perhubungan Kota Jayapura',
            'Merauke'           => 'Dinas Perhubungan Kabupaten Merauke',
            'Mimika'            => 'Dinas Perhubungan Kabupaten Mimika',
            // Aceh
            'Banda Aceh'        => 'Dinas Perhubungan Kota Banda Aceh',
            'Lhokseumawe'       => 'Dinas Perhubungan Kota Lhokseumawe',
            'Langsa'            => 'Dinas Perhubungan Kota Langsa',
            'Meulaboh'          => 'Dinas Perhubungan Kabupaten Aceh Barat',
            // Jambi
            'Jambi'             => 'Dinas Perhubungan Kota Jambi',
            'Sungai Penuh'      => 'Dinas Perhubungan Kota Sungai Penuh',
            // Lampung
            'Bandar Lampung'    => 'Dinas Perhubungan Kota Bandar Lampung',
            'Metro'             => 'Dinas Perhubungan Kota Metro',
            // Kalimantan Barat
            'Pontianak'         => 'Dinas Perhubungan Kota Pontianak',
            'Singkawang'        => 'Dinas Perhubungan Kota Singkawang',
            // Sulawesi Utara
            'Manado'            => 'Dinas Perhubungan Kota Manado',
            'Bitung'            => 'Dinas Perhubungan Kota Bitung',
            'Tomohon'           => 'Dinas Perhubungan Kota Tomohon',
            // NTB
            'Mataram'           => 'Dinas Perhubungan Kota Mataram',
            'Bima'              => 'Dinas Perhubungan Kota Bima',
            // NTT
            'Kupang'            => 'Dinas Perhubungan Kota Kupang',
        ];

        $id = 1;
        foreach ($provinces as $prov => $cities) {
            foreach ($cities as $city) {
                CooperationCity::create([
                    'city'                => $city,
                    'province'            => $prov,
                    'projects'            => $cityProjects[($id % count($cityProjects))],
                    'partner_institution' => $institutionMap[$city] ?? 'Dinas Perhubungan ' . $city,
                    'installed_year'      => 2018 + ($id % 7),
                    'status'              => 'Aktif',
                ]);
                $id++;
            }
        }

        // 2. Seed Companies
        $companies = [
            'PT Jasa Marga (Persero) Tbk', 'PT Hutama Karya (Persero)', 'PT Waskita Toll Road',
            'PT Wijaya Karya (Persero) Tbk', 'PT Adhi Karya (Persero) Tbk', 'PT Pembangunan Perumahan (Persero) Tbk',
            'PT Nusantara Infrastructure Tbk', 'PT Citra Marga Nusaphala Persada Tbk', 'PT Astratel Nusantara (Astra Infra)',
            'Dinas Perhubungan Provinsi Jawa Tengah', 'Dinas Perhubungan Provinsi Jawa Barat', 'Dinas Perhubungan Provinsi Jawa Timur',
            'Dinas Perhubungan DKI Jakarta', 'Dinas Perhubungan Kota Bandung', 'Dinas Perhubungan Kota Surakarta',
            'Dinas Perhubungan Kota Surabaya', 'Dinas Perhubungan Kota Semarang', 'Dinas Perhubungan Kota Denpasar',
            'Kementerian Perhubungan RI (Ditjen Hubdat)', 'Badan Pengatur Jalan Tol (BPJT)', 'PT Telkom Indonesia (Persero) Tbk',
            'PT Len Industri (Persero)', 'PT Inti (Persero)', 'PT Marktel (Main Parent)',
            'PT Andalan Reka Teknindo', 'PT Solusi Transportasi Pintar', 'PT Global Trafindo Utama',
            'PT Nusantara Toll Systems', 'PT Lintas Marga Sedaya (Astra Tol Cipali)', 'PT Trans Marga Jateng',
            'PT Jasamarga Solo Ngawi', 'PT Jasamarga Ngawi Kertosono', 'PT Jasamarga Jogja Solo',
            'PT Marga Mandalasakti (Astra Tol Tangerang-Merak)', 'PT Citra Waspphutowa', 'PT Jakarta Tollroad Development',
            'PT Sriwijaya Toll Road', 'PT Kresna Kusuma Dyandra Marga', 'PT Pemalang Batang Toll Road',
            'PT Pejagan Pemalang Toll Road', 'PT Jasamarga Pandaan Tol', 'PT Jasamarga Kunciran Cengkareng',
            'Dinas Perhubungan Kota Medan', 'Dinas Perhubungan Kota Palembang', 'Dinas Perhubungan Kota Makassar',
            'Dinas Perhubungan Kota Balikpapan', 'Dinas Perhubungan Kota Yogyakarta', 'Dinas Perhubungan Kabupaten Badung',
            'PT Trans Jabar Toll', 'PT Marga Trans Nusantara', 'PT Translingkar Kita Jaya',
            'PT Cibitung Tanjung Priok Port Tollways'
        ];

        $companyId = 1;
        foreach ($companies as $name) {
            if (str_contains($name, 'Dinas Perhubungan') || str_contains($name, 'Kementerian') || str_contains($name, 'Badan')) {
                $category = 'Instansi Pemerintah';
            } elseif (str_contains($name, 'Toll') || str_contains($name, 'Tollroad') || str_contains($name, 'Marga') || str_contains($name, 'Jasamarga') || str_contains($name, 'Infra')) {
                $category = 'BUMN / Operator Tol';
            } elseif (str_contains($name, 'Waskita') || str_contains($name, 'Wijaya') || str_contains($name, 'Adhi') || str_contains($name, 'Pembangunan')) {
                $category = 'Kontraktor Infrastruktur';
            } else {
                $category = 'Partner Teknologi';
            }

            $companyProjects = [
                'Penyusunan Kontroler APILL Cerdas',
                'Integrasi Pusat Kendali ATCS Kota',
                'Penyediaan Variable Message Sign (VMS) Tol',
                'Instalasi Sensor Kamera AI Klasifikasi Kendaraan',
                'Maintenance dan Dukungan Teknis Sistem Komunikasi'
            ];

            CooperationCompany::create([
                'name' => $name,
                'category' => $category,
                'projects' => $companyProjects[$companyId % count($companyProjects)],
                'status' => 'Mitra Aktif'
            ]);
            $companyId++;
        }

        // 3. Seed Systems
        $systemCategories = [
            'APILL Adaptif Cerdas' => ['Smart Controller ARK-01', 'Smart Traffic Light Control Node v2', 'APILL Adaptif Radar Node'],
            'ATCS Terpusat' => ['ATCS Cloud Server Central System', 'ATCS Simpang Monitoring Engine', 'ATCS E-TLE Automatic Enforcement Module'],
            'VMS Digital Tol' => ['Outdoor VMS LED Board CMS', 'Variable Message Sign Tol v3', 'VMS Mobile Trailer Display'],
            'IoT Traffic Monitoring' => ['Radar Vehicle Classification Sensor', 'Inductive Loop Vehicle Detector Node', 'Smart CCTV Computer Vision Node']
        ];

        $systemCities = [
            'Surakarta, Jawa Tengah', 'Bandung, Jawa Barat', 'Denpasar, Bali', 'Semarang, Jawa Tengah',
            'Surabaya, Jawa Timur', 'Jakarta Selatan, DKI Jakarta', 'Medan, Sumatera Utara',
            'Yogyakarta, DI Yogyakarta', 'Makassar, Sulawesi Selatan', 'Balikpapan, Kalimantan Timur',
            'Badung, Bali', 'Bogor, Jawa Barat', 'Tangerang, Banten', 'Palembang, Sumatera Selatan'
        ];

        for ($i = 0; $i < 108; $i++) {
            $catKeys = array_keys($systemCategories);
            $cat = $catKeys[$i % count($catKeys)];
            $nameList = $systemCategories[$cat];
            $name = $nameList[$i % count($nameList)] . ' (Lot ' . (chr(65 + ($i % 6))) . ')';
            $city = $systemCities[$i % count($systemCities)];

            CooperationSystem::create([
                'name' => $name,
                'category' => $cat,
                'location' => $city,
                'installed_date' => ['Januari', 'Maret', 'Mei', 'Juli', 'September', 'November'][$i % 6] . ' ' . (2019 + ($i % 6)),
                'status' => ($i % 15 == 0) ? 'Maintenance' : 'Operasional'
            ]);
        }
    }
}
