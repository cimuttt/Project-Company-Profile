<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Akun administrator. Password disimpan dalam bentuk hash (bcrypt).
        User::updateOrCreate(
            ['email' => 'admin@pundigroup.co.id'],
            [
                'name' => 'Administrator',
                'password' => Hash::make('admin123'),
            ]
        );

        $this->call([
            CompanyProfileSeeder::class,
            ServiceSeeder::class,
            ArticleSeeder::class,
            GallerySeeder::class,
        ]);
    }
}
