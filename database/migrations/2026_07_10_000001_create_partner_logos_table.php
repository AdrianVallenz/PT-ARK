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
        Schema::create('partner_logos', function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable()->comment('Nama partner/klien/sponsor');
            $table->string('logo_path')->comment('Path file logo di storage');
            $table->unsignedTinyInteger('order')->default(0)->comment('Urutan tampil');
            $table->boolean('is_active')->default(true)->comment('Tampilkan di homepage');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('partner_logos');
    }
};
