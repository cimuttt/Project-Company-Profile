<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tabel galleries: foto kegiatan / proyek PUNDI Group.
     */
    public function up(): void
    {
        Schema::create('galleries', function (Blueprint $table) {
            $table->id();
            $table->string('title');                    // judul foto
            $table->string('category', 50);             // Proyek, Kegiatan, Fasilitas, dll.
            $table->text('description')->nullable();    // keterangan foto
            $table->string('image');                    // path gambar di folder public
            $table->date('taken_at')->nullable();       // tanggal foto diambil
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('galleries');
    }
};
