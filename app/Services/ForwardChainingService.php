<?php

namespace App\Services;

/**
 * Forward Chaining: mencocokkan gejala input dengan rule IF-THEN.
 * Rule terpenuhi jika SEMUA gejala pada detail_aturan ada di input.
 */
class ForwardChainingService
{
    /**
     * @param  array<int,int>  $gejalaIds  id gejala yang dipilih pengguna
     * @return array<int, array{aturan: string, penyakit_id: int, gejala_ids: array<int,int>}>
     */
    public function match(array $gejalaIds): array
    {
        throw new \LogicException('TODO: implementasi Forward Chaining (lihat business_logic di docs).');
    }
}
