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
        Schema::create('cooperation_cities', function (Blueprint $table) {
            $table->id();
            $table->string('city');
            $table->string('province');
            $table->text('projects');
            $table->integer('installed_year');
            $table->string('status')->default('Aktif');
            $table->timestamps();
        });

        Schema::create('cooperation_companies', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('category');
            $table->text('projects');
            $table->string('status')->default('Mitra Aktif');
            $table->timestamps();
        });

        Schema::create('cooperation_systems', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('category');
            $table->string('location');
            $table->string('installed_date');
            $table->string('status')->default('Operasional');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cooperation_systems');
        Schema::dropIfExists('cooperation_companies');
        Schema::dropIfExists('cooperation_cities');
    }
};
