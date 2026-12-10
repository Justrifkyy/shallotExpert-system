<?php

namespace App\Services;

use App\Models\Konsultasi;
use App\Models\Penyakit;
use Illuminate\Support\Facades\DB;

/**
 * Orkestrasi diagnosis: validasi input -> Forward Chaining -> CF berbasis Bobot Rule -> simpan hasil.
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
        $normalizedInput = [];
        foreach ($input as $gejalaId => $cfUser) {
            $normalizedInput[(int) $gejalaId] = (float) $cfUser;
        }

        $fired = $this->forwardChaining->match(array_keys($normalizedInput));

        $results = $this->calculateResults($normalizedInput, $fired);

        return DB::transaction(function () use ($normalizedInput, $namaPetani, $results) {
            $konsultasi = Konsultasi::create([
                'nama_petani' => $namaPetani ? trim($namaPetani) : null,
            ]);

            foreach ($normalizedInput as $gejalaId => $cfUser) {
                $konsultasi->detail()->create([
                    'gejala_id' => $gejalaId,
                    'cf_user' => $cfUser,
                ]);
            }

            foreach ($results as $index => $row) {
                $konsultasi->hasil()->create([
                    'penyakit_id' => $row['penyakit_id'],
                    'nilai_cf' => $row['nilai_cf'],
                    'persentase' => $row['persentase'],
                    'is_utama' => $index === 0,
                    'rule_terpenuhi' => $row['rule_terpenuhi'],
                ]);
            }

            return $konsultasi->load([
                'detail.gejala',
                'hasil.penyakit',
                'hasilUtama.penyakit',
            ]);
        });
    }

    /**
     * Hitung CF per penyakit berbasis bobot rule:
     *   CF_rule = min(CF_user gejala rule) x Bobot Rule
     *   CF_penyakit = CFcombine dari seluruh CF_rule yang terpenuhi untuk penyakit tersebut.
     *
     * @param  array<int,float>  $input
     * @param  array<int, array{aturan: string, penyakit_id: int, gejala_ids: array<int,int>, bobot: float}>  $fired
     * @return array<int, array{penyakit_id: int, kode_penyakit: string, nilai_cf: float, persentase: float, rule_terpenuhi: array<int,string>}>
     */
    protected function calculateResults(array $input, array $fired): array
    {
        if ($fired === []) {
            return [];
        }

        $groupedByPenyakit = [];
        foreach ($fired as $rule) {
            $pid = $rule['penyakit_id'];
            $groupedByPenyakit[$pid][] = $rule;
        }

        $penyakitIds = array_keys($groupedByPenyakit);

        $penyakitMap = Penyakit::query()
            ->whereIn('id', $penyakitIds)
            ->get()
            ->keyBy('id');

        $minCfDisplay = (float) config('diagnosa.min_cf_display', 0.0);
        $percentDecimals = (int) config('diagnosa.percent_decimals', 1);

        $results = [];

        foreach ($groupedByPenyakit as $penyakitId => $rules) {
            $ruleCfs = [];
            $ruleCodes = [];

            foreach ($rules as $rule) {
                $userCfs = [];
                foreach ($rule['gejala_ids'] as $gejalaId) {
                    $userCfs[] = $input[$gejalaId] ?? 0.0;
                }

                $ruleCfs[] = $this->certaintyFactor->calculateRuleCf($userCfs, (float) $rule['bobot']);
                $ruleCodes[] = $rule['aturan'];
            }

            $cfCombine = $this->certaintyFactor->combine($ruleCfs);
            $nilaiCf = round($cfCombine, 4);
            $persentase = round($cfCombine * 100, $percentDecimals);

            if ($nilaiCf <= $minCfDisplay) {
                continue;
            }

            $kodePenyakit = (string) ($penyakitMap[$penyakitId]->kode ?? '');

            $results[] = [
                'penyakit_id' => (int) $penyakitId,
                'kode_penyakit' => $kodePenyakit,
                'nilai_cf' => $nilaiCf,
                'persentase' => $persentase,
                'rule_terpenuhi' => $ruleCodes,
            ];
        }

        // Keputusan D4: urutkan CF menurun -> jumlah rule terpenuhi menurun -> urutan kode penyakit (P1, P2, ...).
        usort($results, function (array $a, array $b): int {
            if (abs($a['nilai_cf'] - $b['nilai_cf']) > 1e-9) {
                return $b['nilai_cf'] <=> $a['nilai_cf'];
            }

            $ruleCountDiff = count($b['rule_terpenuhi']) <=> count($a['rule_terpenuhi']);
            if ($ruleCountDiff !== 0) {
                return $ruleCountDiff;
            }

            return $this->compareKode($a['kode_penyakit'], $b['kode_penyakit']);
        });

        return $results;
    }

    protected function compareKode(string $a, string $b): int
    {
        $lenDiff = strlen($a) <=> strlen($b);

        return $lenDiff !== 0 ? $lenDiff : ($a <=> $b);
    }
}

