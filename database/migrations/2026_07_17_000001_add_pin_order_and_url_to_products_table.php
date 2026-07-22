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
        Schema::table('products', function (Blueprint $table) {
            // pin_order: 0 = tidak disematkan, 1-N = urutan sematan
            $table->unsignedInteger('pin_order')->default(0)->after('image_url');
            // product_url: URL produk (wajib diisi via form)
            $table->string('product_url')->nullable()->after('pin_order');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['pin_order', 'product_url']);
        });
    }
};
