<?php

namespace Database\Seeders;

use App\Models\Gejala;

class GejalaSeeder extends BaseKnowledgeSeeder
{
    public function run(): void
    {
        foreach ($this->kb()['gejala'] as $row) {
            Gejala::updateOrCreate(['kode' => $row['kode']], $row);
        }
    }
}
