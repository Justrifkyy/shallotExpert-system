<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $admin = config('diagnosa.admin');

        if (blank($admin['password'])) {
            throw new \RuntimeException('Isi ADMIN_PASSWORD di file .env sebelum menjalankan seeder.');
        }

        User::updateOrCreate(
            ['username' => $admin['username']],
            ['name' => $admin['name'], 'password' => $admin['password']],
        );
    }
}
