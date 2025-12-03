<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FieldSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        DB::table('fields')->insert([
            [
                'name' => 'kos A',
                'price_per_hour' => 100000,
                'description' => 'Kos modern dengan fasilitas lengkap, lokasi strategis, dekat dengan kampus dan pusat perbelanjaan. Dilengkapi AC, wifi, dan kamar mandi dalam.',
                'photo'=>'fields/default-kos.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            // Tambahkan data lainnya sesuai kebutuhan
        ]);
    }
}
