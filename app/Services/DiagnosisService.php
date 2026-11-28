<?php

namespace App\Services;

use App\Models\Konsultasi;

/**
 * Orkestrasi diagnosis: validasi input -> Forward Chaining -> CF -> simpan hasil.
 */
class DiagnosisService
{
    public function __construct(
        protected ForwardChainingService $forwardChaining,
        protected CertaintyFactorService $certaintyFactor,
    ) {
    }

    /**
     * @param  array<int,float>  $input  gejala_id => cf_user
     */
    public function diagnose(array $input, ?string $namaPetani = null): Konsultasi
    {
        throw new \LogicException('TODO: implementasi pipeline diagnosis (lihat business_logic.pipeline).');
    }
}
