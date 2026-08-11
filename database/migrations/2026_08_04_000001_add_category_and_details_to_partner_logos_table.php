<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('partner_logos', function (Blueprint $table) {
            if (!Schema::hasColumn('partner_logos', 'category')) {
                $table->string('category')->default('mitra_swasta')->after('name')->comment('instansi_pemerintah atau mitra_swasta');
            }
            if (!Schema::hasColumn('partner_logos', 'secondary_logo_path')) {
                $table->string('secondary_logo_path')->nullable()->after('logo_path')->comment('Logo pendamping (misal logo pemkot)');
            }
            if (!Schema::hasColumn('partner_logos', 'subtitle')) {
                $table->string('subtitle')->nullable()->after('url')->comment('Teks label di bawah logo, misal Dinas Perhubungan Kota Surakarta');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('partner_logos', function (Blueprint $table) {
            $colsToDrop = [];
            if (Schema::hasColumn('partner_logos', 'subtitle')) $colsToDrop[] = 'subtitle';
            if (!empty($colsToDrop)) {
                $table->dropColumn($colsToDrop);
            }
        });
    }
};
