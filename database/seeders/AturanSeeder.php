<?php

namespace Database\Seeders;

use App\Models\Aturan;
use App\Models\Gejala;
use App\Models\Penyakit;

class AturanSeeder extends BaseKnowledgeSeeder
{
    public function run(): void
    {
        $gejala = Gejala::pluck('id', 'kode');
        $penyakit = Penyakit::pluck('id', 'kode');

        foreach ($this->kb()['rules'] as $rule) {
            $aturan = Aturan::updateOrCreate(
                ['kode' => $rule['kode']],
                ['penyakit_id' => $penyakit[$rule['then']]],
            );

            $aturan->gejala()->sync(array_map(fn ($kode) => $gejala[$kode], $rule['if']));
        }
    }
}
