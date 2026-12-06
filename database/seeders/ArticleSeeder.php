<?php

namespace Database\Seeders;

use App\Models\Article;
use Illuminate\Database\Seeder;

class ArticleSeeder extends Seeder
{
    /**
     * Contoh berita awal. Gambar memakai foto yang sudah ada di public/images/services.
     */
    public function run(): void
    {
        $articles = [
            [
                'title' => 'PUNDI Group Kembangkan Layanan EV Charging di Jabodetabek',
                'category' => 'Berita',
                'excerpt' => 'PUNDI Energy menyiapkan titik pengisian kendaraan listrik di area perkantoran dan perumahan.',
                'content' => "PUNDI Energy terus mengembangkan layanan stasiun pengisian kendaraan listrik (EV charging) untuk area komersial, perkantoran, dan perumahan di Jabodetabek.\n\nSetiap titik pengisian dilengkapi sistem pemantauan jarak jauh sehingga status charger dapat dipantau secara real-time oleh tim operasional.",
                'image' => 'images/services/ev-charging.jpg',
                'published_at' => now()->subDays(3),
            ],
            [
                'title' => 'Mengenal PUNDI.IO: Digital Twin untuk Pemantauan Aset',
                'category' => 'Teknologi',
                'excerpt' => 'Bagaimana model digital twin membantu perusahaan memantau kondisi gedung dan mesin.',
                'content' => "Digital twin adalah replika digital dari aset fisik. Melalui PUNDI.IO, data sensor dari gedung, mesin, maupun jaringan utilitas dikirim secara berkala ke satu dashboard.\n\nDengan data tersebut, tim pemeliharaan dapat mendeteksi masalah lebih awal dan merencanakan perawatan dengan lebih efisien.",
                'image' => 'images/services/pundi-io.jpg',
                'published_at' => now()->subDays(10),
            ],
            [
                'title' => 'Program Pelatihan Talenta Teknis Angkatan Baru',
                'category' => 'Kegiatan',
                'excerpt' => 'PUNDI Talenta membuka program pelatihan keterampilan teknis dan soft skill.',
                'content' => "PUNDI Talenta kembali menyelenggarakan program pelatihan untuk calon tenaga kerja di bidang teknis dan administrasi.\n\nMateri meliputi keselamatan kerja, keterampilan teknis dasar, komunikasi, dan kerja sama tim.",
                'image' => 'images/services/talenta-training.jpg',
                'published_at' => now()->subDays(17),
            ],
            [
                'title' => 'Panel Surya Atap: Langkah Awal Hemat Energi',
                'category' => 'Teknologi',
                'excerpt' => 'Tips memilih sistem PLTS atap on-grid atau off-grid untuk rumah dan kantor.',
                'content' => "Pembangkit listrik tenaga surya (PLTS) atap dapat membantu menekan biaya listrik sekaligus mengurangi emisi karbon.\n\nSebelum pemasangan, tim PUNDI Energy melakukan survei lokasi untuk menentukan kapasitas panel dan jenis sistem yang paling sesuai.",
                'image' => 'images/services/solar.jpg',
                'published_at' => now()->subDays(25),
            ],
            [
                'title' => 'Draf: Rencana Perluasan Layanan Logistik',
                'category' => 'Pengumuman',
                'excerpt' => 'Contoh berita berstatus draft yang belum tampil di website.',
                'content' => 'Berita ini masih berstatus draft sehingga hanya terlihat di halaman admin.',
                'image' => 'images/services/logistic.jpg',
                'published_at' => null,
                'is_published' => false,
            ],
        ];

        foreach ($articles as $data) {
            Article::updateOrCreate(
                ['title' => $data['title']],
                $data + ['is_published' => true]
            );
        }
    }
}
