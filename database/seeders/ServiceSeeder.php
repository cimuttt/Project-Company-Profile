<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ServiceSeeder extends Seeder
{
    /**
     * 12 data layanan PUNDI Group, masing-masing dengan gambar sendiri
     * di folder public/images/services.
     */
    public function run(): void
    {
        $services = [
            [
                'name' => 'PUNDI.IO Digital Twin Monitoring',
                'sector' => 'PUNDI Technology',
                'short_description' => 'Pemantauan aset secara real-time melalui model digital twin.',
                'description' => 'PUNDI.IO menghadirkan replika digital dari aset fisik seperti gedung, mesin, dan jaringan utilitas. Data sensor dikirim secara real-time sehingga kondisi aset dapat dipantau, dianalisis, dan diprediksi dari satu dashboard.',
                'location' => 'Seluruh Indonesia',
                'image' => 'images/services/pundi-io.jpg',
                'is_featured' => true,
            ],
            [
                'name' => 'Solusi Internet of Things (IoT)',
                'sector' => 'PUNDI Technology',
                'short_description' => 'Integrasi sensor dan perangkat pintar untuk industri dan gedung.',
                'description' => 'Perancangan dan pemasangan sistem IoT end-to-end: pemilihan sensor, gateway, konektivitas, hingga platform cloud untuk otomasi dan efisiensi operasional.',
                'location' => 'Jabodetabek',
                'image' => 'images/services/iot.jpg',
                'is_featured' => false,
            ],
            [
                'name' => 'RFID Traceability & Anti-Counterfeiting',
                'sector' => 'PUNDI Technology',
                'short_description' => 'Pelacakan produk dan perlindungan dari pemalsuan berbasis RFID.',
                'description' => 'Bekerja sama dengan PERURI, layanan ini menyediakan tag RFID aman untuk melacak perjalanan produk dari produsen ke konsumen sekaligus memverifikasi keaslian barang.',
                'location' => 'Seluruh Indonesia',
                'image' => 'images/services/rfid.jpg',
                'is_featured' => false,
            ],
            [
                'name' => 'SPBU Pertamina Puri Beta',
                'sector' => 'PUNDI Energy',
                'short_description' => 'Stasiun pengisian bahan bakar di Puri Beta, Ciledug.',
                'description' => 'SPBU Pertamina yang dikelola PUNDI Energy melayani kebutuhan bahan bakar kendaraan pribadi dan niaga dengan standar layanan Pertamina Way.',
                'location' => 'Puri Beta, Ciledug, Tangerang',
                'image' => 'images/services/spbu.jpg',
                'is_featured' => true,
            ],
            [
                'name' => 'Instalasi Panel Surya',
                'sector' => 'PUNDI Energy',
                'short_description' => 'Pembangkit listrik tenaga surya untuk rumah, kantor, dan pabrik.',
                'description' => 'Survei lokasi, desain sistem, pemasangan, dan perawatan PLTS atap (on-grid maupun off-grid) untuk menekan biaya listrik dan emisi karbon.',
                'location' => 'Jawa & Bali',
                'image' => 'images/services/solar.jpg',
                'is_featured' => false,
            ],
            [
                'name' => 'EV Charging Station',
                'sector' => 'PUNDI Energy',
                'short_description' => 'Penyediaan dan pengelolaan stasiun pengisian kendaraan listrik.',
                'description' => 'Pemasangan charger AC dan DC fast charging di area komersial, perkantoran, dan perumahan, lengkap dengan sistem pembayaran dan pemantauan jarak jauh.',
                'location' => 'Jabodetabek',
                'image' => 'images/services/ev-charging.jpg',
                'is_featured' => false,
            ],
            [
                'name' => 'Penyediaan Tenaga Kerja (Outsourcing)',
                'sector' => 'PUNDI Talenta',
                'short_description' => 'Tenaga kerja terlatih untuk operasional, teknis, dan administrasi.',
                'description' => 'PUNDI Talenta menyediakan SDM yang telah diseleksi dan dilatih, termasuk pengelolaan penggajian, BPJS, dan evaluasi kinerja secara berkala.',
                'location' => 'Seluruh Indonesia',
                'image' => 'images/services/talenta-outsourcing.jpg',
                'is_featured' => false,
            ],
            [
                'name' => 'Rekrutmen & Pelatihan Talenta',
                'sector' => 'PUNDI Talenta',
                'short_description' => 'Pencarian kandidat dan program pengembangan kompetensi karyawan.',
                'description' => 'Layanan headhunting, asesmen, serta pelatihan teknis dan soft skill yang disesuaikan dengan kebutuhan perusahaan klien.',
                'location' => 'Jabodetabek',
                'image' => 'images/services/talenta-training.jpg',
                'is_featured' => false,
            ],
            [
                'name' => 'Konstruksi Green Building',
                'sector' => 'PUNDI Contractor',
                'short_description' => 'Pembangunan gedung ramah lingkungan dan hemat energi.',
                'description' => 'Konstruksi bangunan dengan prinsip green building: efisiensi energi dan air, material ramah lingkungan, serta kenyamanan penghuni.',
                'location' => 'Jabodetabek',
                'image' => 'images/services/green-building.jpg',
                'is_featured' => true,
            ],
            [
                'name' => 'Mechanical Engineering & Renovasi',
                'sector' => 'PUNDI Contractor',
                'short_description' => 'Pekerjaan MEP serta renovasi properti komersial dan hunian.',
                'description' => 'Instalasi mekanikal, elektrikal, dan plumbing (MEP), sistem HVAC, hingga renovasi interior dan eksterior bangunan.',
                'location' => 'Jabodetabek & Banten',
                'image' => 'images/services/renovation.jpg',
                'is_featured' => false,
            ],
            [
                'name' => 'Freight Forwarding & Fulfillment',
                'sector' => 'PUNDI Logistic',
                'short_description' => 'Pengiriman barang domestik/internasional dan pusat fulfillment.',
                'description' => 'Pengurusan pengiriman via darat, laut, dan udara, termasuk kepabeanan, serta layanan pergudangan, packing, dan pengiriman pesanan e-commerce.',
                'location' => 'Tangerang',
                'image' => 'images/services/logistic.jpg',
                'is_featured' => false,
            ],
            [
                'name' => 'Marketplace & SME Blockchain',
                'sector' => 'PUNDI Trading',
                'short_description' => 'Platform perdagangan digital dan inisiatif blockchain untuk UMKM.',
                'description' => 'Pengembangan marketplace, aplikasi mobile, dan SMEBLOCKCHAIN.AI untuk membantu UMKM bertransaksi secara digital dengan pencatatan yang transparan.',
                'location' => 'Online',
                'image' => 'images/services/trading.jpg',
                'is_featured' => false,
            ],
        ];

        foreach ($services as $service) {
            Service::updateOrCreate(
                ['slug' => Str::slug($service['name'])],
                $service + ['slug' => Str::slug($service['name'])]
            );
        }
    }
}
