<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        foreach ([
            ['name' => 'Akun & Akses', 'description' => 'Bantuan login, akun, dan akses layanan.'],
            ['name' => 'Masalah Teknis', 'description' => 'Laporkan error, gangguan, atau kendala teknis.'],
            ['name' => 'Informasi Layanan', 'description' => 'Pertanyaan seputar produk dan layanan kami.'],
        ] as $category) {
            Category::query()->firstOrCreate(['name' => $category['name']], $category + ['is_active' => true]);
        }
    }
}
