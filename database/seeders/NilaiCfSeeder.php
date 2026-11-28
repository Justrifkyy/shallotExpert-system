<?php

namespace Database\Seeders;

use App\Models\Gejala;
use App\Models\NilaiCf;
use App\Models\Penyakit;

class NilaiCfSeeder extends BaseKnowledgeSeeder
{
    public function run(): void
    {
        $gejala = Gejala::pluck('id', 'kode');
        $penyakit = Penyakit::pluck('id', 'kode');

        foreach ($this->kb()['nilai_cf'] as $kodeGejala => $relasi) {
            foreach ($relasi as $kodePenyakit => $cf) {
                // Sementara: MB = CF pakar, MD = 0. Ganti setelah pakar memberi MB/MD asli.
                NilaiCf::updateOrCreate(
                    ['gejala_id' => $gejala[$kodeGejala], 'penyakit_id' => $penyakit[$kodePenyakit]],
                    ['mb' => $cf, 'md' => 0],
                );
            }
        }
    }
}
