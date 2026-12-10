<?php

namespace App\Services;

/**
 * Certainty Factor:
 *   CF gejala = CF_user x CF_pakar
 *   CF rule   = min(CF_user gejala pada rule) x Bobot Rule
 *   CFcombine = CF1 + CF2 x (1 - CF1)
 */
class CertaintyFactorService
{
    /**
     * Hitung CF gejala tunggal = CF_user x CF_pakar.
     */
    public function calculateSymptomCf(float $cfUser, float $cfPakar): float
    {
        return $cfUser * $cfPakar;
    }

    /**
     * Hitung CF sebuah rule = min(CF_user gejala penyusun rule) x bobot rule.
     *
     * @param  array<int,float>  $userCfs
     */
    public function calculateRuleCf(array $userCfs, float $ruleWeight): float
    {
        if ($userCfs === []) {
            return 0.0;
        }

        $minUserCf = min(array_map('floatval', $userCfs));

        return round($minUserCf * $ruleWeight, 6);
    }

    /**
     * Kombinasi bertahap beberapa nilai CF (hasil 0..1).
     *
     * @param  array<int,float>  $cfs
     */
    public function combine(array $cfs): float
    {
        $values = array_values($cfs);

        if ($values === []) {
            return 0.0;
        }

        $cfCombine = null;

        foreach ($values as $cf) {
            $cf = (float) $cf;
            $cfCombine = $cfCombine === null
                ? $cf
                : $cfCombine + ($cf * (1.0 - $cfCombine));
        }

        return round((float) $cfCombine, 6);
    }
}

