<?php

namespace App\Services;

use App\Models\Aturan;

/**
 * Forward Chaining: mencocokkan gejala input dengan rule IF-THEN.
 * Rule terpenuhi jika SEMUA gejala pada detail_aturan ada di input.
 */
class ForwardChainingService
{
    /**
     * @param  array<int,int>  $gejalaIds  id gejala yang dipilih pengguna
     * @return array<int, array{aturan: string, penyakit_id: int, gejala_ids: array<int,int>, bobot: float}>
     */
    public function match(array $gejalaIds): array
    {
        $selectedSet = array_flip(array_map('intval', $gejalaIds));

        if ($selectedSet === []) {
            return [];
        }

        $rules = Aturan::query()
            ->where('is_active', true)
            ->with('gejala')
            ->urut()
            ->get();

        $fired = [];

        foreach ($rules as $rule) {
            $ruleGejalaIds = $rule->gejala
                ->pluck('id')
                ->map(fn ($id) => (int) $id)
                ->all();

            if ($ruleGejalaIds === []) {
                continue;
            }

            $allMatched = true;
            foreach ($ruleGejalaIds as $gejalaId) {
                if (! isset($selectedSet[$gejalaId])) {
                    $allMatched = false;
                    break;
                }
            }

            if ($allMatched) {
                $fired[] = [
                    'aturan' => $rule->kode,
                    'penyakit_id' => (int) $rule->penyakit_id,
                    'gejala_ids' => $ruleGejalaIds,
                    'bobot' => (float) ($rule->bobot ?? 0.6),
                ];
            }
        }

        return $fired;
    }
}

