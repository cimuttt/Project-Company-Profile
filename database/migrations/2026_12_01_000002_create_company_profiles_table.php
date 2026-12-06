<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tabel company_profiles: data profil perusahaan (nama, visi, misi, kontak).
     * Boleh ada beberapa versi, tetapi hanya satu yang aktif (is_active = true)
     * dan versi aktif itulah yang tampil di halaman "Tentang Kami" & "Kontak".
     */
    public function up(): void
    {
        Schema::create('company_profiles', function (Blueprint $table) {
            $table->id();
            $table->string('company_name');                 // nama perusahaan
            $table->string('tagline')->nullable();          // slogan singkat
            $table->text('description');                    // profil singkat
            $table->text('vision');                         // visi
            $table->text('mission');                        // misi (satu baris = satu poin)
            $table->string('address');                      // alamat kantor
            $table->string('phone', 30);                    // nomor telepon
            $table->string('email');                        // email kantor
            $table->unsignedSmallInteger('founded_year')->nullable(); // tahun berdiri
            $table->string('logo')->nullable();             // path logo di folder public
            $table->boolean('is_active')->default(false);   // versi yang ditampilkan
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('company_profiles');
    }
};
