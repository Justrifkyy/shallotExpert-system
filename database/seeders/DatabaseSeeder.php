<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Urutan penting: penyakit dan gejala dulu, baru nilai CF dan aturan.
     */
    public function run(): void
    {
        $this->call([
            AdminSeeder::class,
            PenyakitSeeder::class,
            GejalaSeeder::class,
            NilaiCfSeeder::class,
            AturanSeeder::class,
        ]);
    }
}
