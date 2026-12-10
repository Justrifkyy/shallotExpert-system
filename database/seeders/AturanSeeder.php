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

        $kodes = [];

        foreach ($this->kb()['rules'] as $rule) {
            $kodes[] = $rule['kode'];

            $aturan = Aturan::updateOrCreate(
                ['kode' => $rule['kode']],
                [
                    'penyakit_id' => $penyakit[$rule['then']],
                    'bobot' => (float) ($rule['bobot'] ?? 0.6),
                ],
            );

            $aturan->gejala()->sync(array_map(fn ($kode) => $gejala[$kode], $rule['if']));
        }

        Aturan::whereNotIn('kode', $kodes)->delete();
    }
}
