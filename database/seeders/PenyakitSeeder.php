<?php

namespace Database\Seeders;

use App\Models\Penyakit;

class PenyakitSeeder extends BaseKnowledgeSeeder
{
    public function run(): void
    {
        foreach ($this->kb()['penyakit'] as $row) {
            Penyakit::updateOrCreate(['kode' => $row['kode']], $row);
        }
    }
}
