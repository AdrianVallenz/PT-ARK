<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Add lat/lng to cooperation_cities for geocoded coordinates
        Schema::table('cooperation_cities', function (Blueprint $table) {
            $table->decimal('lat', 10, 7)->nullable()->after('installed_year');
            $table->decimal('lng', 10, 7)->nullable()->after('lat');
        });

        // 2. Drop status column from cooperation_systems
        Schema::table('cooperation_systems', function (Blueprint $table) {
            $table->dropColumn('status');
        });

        // 3. Create system_categories table for admin-managed system categories
        Schema::create('system_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('color')->default('#ef4444')->nullable();
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        // 4. Seed default system categories if empty
        DB::table('system_categories')->insertOrIgnore([
            ['name' => 'APILL Adaptif Cerdas',   'color' => '#eab308', 'sort_order' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'ATCS Terpusat',           'color' => '#3b82f6', 'sort_order' => 2, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'VMS Digital Tol',         'color' => '#a855f7', 'sort_order' => 3, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'IoT Traffic Monitoring',  'color' => '#22c55e', 'sort_order' => 4, 'created_at' => now(), 'updated_at' => now()],
        ]);

        // 5. Backfill lat/lng for existing cities using known city coordinates registry
        $registry = [
            'Semarang'          => ['lat' => -6.9667,   'lng' => 110.4167],
            'Surakarta'         => ['lat' => -7.5666,   'lng' => 110.8166],
            'Solo'              => ['lat' => -7.5666,   'lng' => 110.8166],
            'Bandung'           => ['lat' => -6.9175,   'lng' => 107.6191],
            'Surabaya'          => ['lat' => -7.2575,   'lng' => 112.7521],
            'Denpasar'          => ['lat' => -8.6705,   'lng' => 115.2126],
            'Badung'            => ['lat' => -8.5833,   'lng' => 115.1833],
            'Jakarta'           => ['lat' => -6.2088,   'lng' => 106.8456],
            'Jakarta Selatan'   => ['lat' => -6.2615,   'lng' => 106.8106],
            'Jakarta Pusat'     => ['lat' => -6.1805,   'lng' => 106.8284],
            'Jakarta Barat'     => ['lat' => -6.1683,   'lng' => 106.7589],
            'Jakarta Utara'     => ['lat' => -6.1384,   'lng' => 106.8640],
            'Jakarta Timur'     => ['lat' => -6.2250,   'lng' => 106.9004],
            'Medan'             => ['lat' => 3.5952,    'lng' => 98.6722],
            'Yogyakarta'        => ['lat' => -7.7956,   'lng' => 110.3695],
            'Sleman'            => ['lat' => -7.7156,   'lng' => 110.3556],
            'Makassar'          => ['lat' => -5.1477,   'lng' => 119.4327],
            'Balikpapan'        => ['lat' => -1.2379,   'lng' => 116.8529],
            'Samarinda'         => ['lat' => -0.5022,   'lng' => 117.1536],
            'Bogor'             => ['lat' => -6.5971,   'lng' => 106.8060],
            'Bekasi'            => ['lat' => -6.2383,   'lng' => 106.9756],
            'Tangerang'         => ['lat' => -6.1783,   'lng' => 106.6300],
            'Tangerang Selatan' => ['lat' => -6.2886,   'lng' => 106.7179],
            'Palembang'         => ['lat' => -2.9761,   'lng' => 104.7754],
            'Pekanbaru'         => ['lat' => 0.5071,    'lng' => 101.4478],
            'Padang'            => ['lat' => -0.9471,   'lng' => 100.4172],
            'Pontianak'         => ['lat' => -0.0263,   'lng' => 109.3425],
            'Banjarmasin'       => ['lat' => -3.3186,   'lng' => 114.5944],
            'Manado'            => ['lat' => 1.4748,    'lng' => 124.8428],
            'Jayapura'          => ['lat' => -2.5489,   'lng' => 140.7197],
            'Bandar Lampung'    => ['lat' => -5.4500,   'lng' => 105.2667],
            'Banda Aceh'        => ['lat' => 5.5483,    'lng' => 95.3238],
            'Malang'            => ['lat' => -7.9666,   'lng' => 112.6326],
            'Cirebon'           => ['lat' => -6.7320,   'lng' => 108.5523],
            'Magelang'          => ['lat' => -7.4706,   'lng' => 110.2178],
            'Tegal'             => ['lat' => -6.8694,   'lng' => 109.1402],
            'Pekalongan'        => ['lat' => -6.8886,   'lng' => 109.6753],
            'Kediri'            => ['lat' => -7.8480,   'lng' => 112.0178],
            'Madiun'            => ['lat' => -7.6298,   'lng' => 111.5239],
            'Probolinggo'       => ['lat' => -7.7543,   'lng' => 113.2159],
            'Mataram'           => ['lat' => -8.5833,   'lng' => 116.1167],
            'Kupang'            => ['lat' => -10.1772,  'lng' => 123.6070],
            'Banyuwangi'        => ['lat' => -8.2190,   'lng' => 114.3691],
            'Jember'            => ['lat' => -8.1845,   'lng' => 113.7004],
            'Pasuruan'          => ['lat' => -7.6456,   'lng' => 112.9101],
            'Mojokerto'         => ['lat' => -7.4714,   'lng' => 112.4349],
            'Blitar'            => ['lat' => -8.0957,   'lng' => 112.1680],
            'Klaten'            => ['lat' => -7.7059,   'lng' => 110.6102],
            'Wonogiri'          => ['lat' => -7.8150,   'lng' => 110.9240],
            'Karanganyar'       => ['lat' => -7.6061,   'lng' => 110.9516],
            'Boyolali'          => ['lat' => -7.5324,   'lng' => 110.5988],
            'Salatiga'          => ['lat' => -7.3306,   'lng' => 110.5083],
            'Purwokerto'        => ['lat' => -7.4249,   'lng' => 109.2355],
            'Banyumas'          => ['lat' => -7.5149,   'lng' => 109.2934],
            'Cilacap'           => ['lat' => -7.7154,   'lng' => 109.0148],
            'Gresik'            => ['lat' => -7.1561,   'lng' => 112.6522],
            'Sidoarjo'          => ['lat' => -7.4478,   'lng' => 112.7183],
            'Lamongan'          => ['lat' => -7.1175,   'lng' => 112.4142],
            'Tuban'             => ['lat' => -6.8999,   'lng' => 112.0438],
            'Bojonegoro'        => ['lat' => -7.1500,   'lng' => 111.8833],
            'Serang'            => ['lat' => -6.1200,   'lng' => 106.1506],
            'Cilegon'           => ['lat' => -6.0030,   'lng' => 106.0068],
            'Depok'             => ['lat' => -6.4025,   'lng' => 106.7942],
        ];

        $cities = DB::table('cooperation_cities')->get();
        foreach ($cities as $city) {
            if (isset($registry[$city->city])) {
                DB::table('cooperation_cities')
                    ->where('id', $city->id)
                    ->update([
                        'lat' => $registry[$city->city]['lat'],
                        'lng' => $registry[$city->city]['lng'],
                    ]);
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('system_categories');

        Schema::table('cooperation_systems', function (Blueprint $table) {
            $table->string('status')->default('Operasional')->after('installed_date');
        });

        Schema::table('cooperation_cities', function (Blueprint $table) {
            $table->dropColumn(['lat', 'lng']);
        });
    }
};
