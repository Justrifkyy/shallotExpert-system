<?php

namespace App\Services;

/**
 * Certainty Factor:
 *   CF gejala = CF_user x CF_pakar
 *   CFcombine = CF1 + CF2 x (1 - CF1)
 */
class CertaintyFactorService
{
    /** Kombinasi bertahap beberapa nilai CF (hasil 0..1). */
    public function combine(array $cfs): float
    {
        throw new \LogicException('TODO: implementasi kombinasi CF. Uji: [0.8, 0.32] => 0.864');
    }
}
