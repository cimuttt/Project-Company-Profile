<?php

namespace Database\Seeders;

use App\Models\Gallery;
use Illuminate\Database\Seeder;

class GallerySeeder extends Seeder
{
    /**
     * Contoh foto galeri awal (memakai foto yang sudah ada di public/images/services).
     */
    public function run(): void
    {
        $items = [
            ['title' => 'SPBU Pertamina Puri Beta', 'category' => 'Fasilitas', 'image' => 'images/services/spbu.jpg', 'description' => 'Fasilitas SPBU yang dikelola PUNDI Energy di Ciledug.'],
            ['title' => 'Proyek Green Building', 'category' => 'Proyek', 'image' => 'images/services/green-building.jpg', 'description' => 'Konstruksi gedung ramah lingkungan oleh PUNDI Contractor.'],
            ['title' => 'Pemasangan Panel Surya', 'category' => 'Proyek', 'image' => 'images/services/solar.jpg', 'description' => 'Instalasi PLTS atap untuk gedung perkantoran.'],
            ['title' => 'Gudang Fulfillment', 'category' => 'Fasilitas', 'image' => 'images/services/logistic.jpg', 'description' => 'Pusat pergudangan dan fulfillment PUNDI Logistic.'],
            ['title' => 'Pelatihan Talenta', 'category' => 'Kegiatan', 'image' => 'images/services/talenta-training.jpg', 'description' => 'Sesi pelatihan peserta program PUNDI Talenta.'],
            ['title' => 'Instalasi Sensor IoT', 'category' => 'Proyek', 'image' => 'images/services/iot.jpg', 'description' => 'Pemasangan sensor dan gateway IoT di area industri.'],
        ];

        foreach ($items as $i => $item) {
            Gallery::updateOrCreate(
                ['title' => $item['title']],
                $item + ['taken_at' => now()->subWeeks($i + 1)]
            );
        }
    }
}
