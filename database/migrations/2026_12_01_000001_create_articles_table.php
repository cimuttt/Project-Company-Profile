<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tabel articles: berita / artikel PUNDI Group yang dikelola dari halaman admin.
     */
    public function up(): void
    {
        Schema::create('articles', function (Blueprint $table) {
            $table->id();
            $table->string('title');                          // judul berita
            $table->string('slug')->unique();                 // untuk URL detail
            $table->string('category', 50);                   // kategori: Berita, Kegiatan, CSR, dll.
            $table->string('excerpt', 300);                   // ringkasan singkat
            $table->longText('content');                      // isi lengkap
            $table->string('image')->nullable();              // path gambar di folder public
            $table->boolean('is_published')->default(true);   // tampil di website atau draft
            $table->date('published_at')->nullable();         // tanggal terbit
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('articles');
    }
};
