<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tabel services: daftar layanan PT Pundi Puri Sejahtera (PUNDI Group).
     * Field selain id & timestamps: name, slug, sector, short_description,
     * description, location, image, is_featured (8 field).
     */
    public function up(): void
    {
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->string('name');                      // nama layanan
            $table->string('slug')->unique();            // untuk URL detail
            $table->string('sector');                    // sektor bisnis PUNDI
            $table->string('short_description');         // ringkasan untuk kartu
            $table->text('description');                 // penjelasan lengkap
            $table->string('location');                  // area layanan
            $table->string('image');                     // path gambar di folder public
            $table->boolean('is_featured')->default(false); // tampil di beranda
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};
