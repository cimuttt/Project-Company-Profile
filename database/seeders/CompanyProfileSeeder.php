<?php

namespace Database\Seeders;

use App\Models\CompanyProfile;
use Illuminate\Database\Seeder;

class CompanyProfileSeeder extends Seeder
{
    /**
     * Profil perusahaan awal (bisa diubah dari menu admin "Profil Perusahaan").
     * Nomor telepon & email masih contoh: ganti lewat admin dengan data asli.
     */
    public function run(): void
    {
        CompanyProfile::updateOrCreate(
            ['company_name' => 'PT Pundi Puri Sejahtera'],
            [
                'tagline' => 'Solusi Terintegrasi untuk Indonesia yang Berkelanjutan',
                'description' => 'PT Pundi Puri Sejahtera adalah perusahaan induk PUNDI Group yang berbasis di Tangerang. Kami mengelola enam sektor bisnis yang saling terhubung untuk menghadirkan solusi terintegrasi, mulai dari teknologi digital hingga energi terbarukan.',
                'vision' => 'Menjadi grup usaha terintegrasi yang mendorong transformasi digital dan energi berkelanjutan di Indonesia.',
                'mission' => implode("\n", [
                    'Menghadirkan teknologi tepat guna bagi industri dan UMKM.',
                    'Mendukung transisi menuju energi bersih.',
                    'Mengembangkan talenta lokal yang kompeten.',
                    'Memberikan layanan yang aman, andal, dan berkelanjutan.',
                ]),
                'address' => 'Puri Beta, Ciledug, Kota Tangerang, Banten',
                'phone' => '(021) 0000-0000',
                'email' => 'info@pundi.group',
                'founded_year' => null,
                'logo' => null,
                'is_active' => true,
            ]
        );
    }
}
