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
        // 1. Add parent_id and sort_order to product_categories
        Schema::table('product_categories', function (Blueprint $table) {
            $table->foreignId('parent_id')->nullable()->after('id')->constrained('product_categories')->onDelete('cascade');
            $table->integer('sort_order')->default(0)->after('color');
        });

        // 2. Add cooperation_since and cooperation_until to cooperation_companies
        Schema::table('cooperation_companies', function (Blueprint $table) {
            $table->integer('cooperation_since')->nullable()->after('projects');
            $table->integer('cooperation_until')->nullable()->after('cooperation_since');
        });

        // 3. Drop projects column and change partner_institution to text in cooperation_cities
        Schema::table('cooperation_cities', function (Blueprint $table) {
            $table->dropColumn('projects');
            $table->text('partner_institution')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('cooperation_cities', function (Blueprint $table) {
            $table->string('partner_institution')->nullable()->change();
            $table->text('projects')->nullable()->after('province');
        });

        Schema::table('cooperation_companies', function (Blueprint $table) {
            $table->dropColumn(['cooperation_since', 'cooperation_until']);
        });

        Schema::table('product_categories', function (Blueprint $table) {
            $table->dropForeign(['parent_id']);
            $table->dropColumn(['parent_id', 'sort_order']);
        });
    }
};
