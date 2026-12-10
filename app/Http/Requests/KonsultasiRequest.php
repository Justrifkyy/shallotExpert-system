<?php

namespace App\Http\Requests;

use App\Models\Gejala;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class KonsultasiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'gejala' => ['nullable', 'array'],
            'cf' => ['nullable', 'array'],
            'nama_petani' => ['nullable', 'string', 'max:100'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            $rawCf = $this->input('cf');
            $rawGejala = $this->input('gejala');

            $cfArray = is_array($rawCf) ? $rawCf : [];
            $checkedIds = is_array($rawGejala)
                ? array_map('intval', $rawGejala)
                : array_map('intval', array_keys($cfArray));

            // Gabungkan semua gejala yang dicentang maupun yang dikirim via cf[...]
            $candidateIds = array_values(array_unique(array_merge(
                $checkedIds,
                array_map('intval', array_keys($cfArray))
            )));

            // Jika form menyertakan checkbox gejala[], saring hanya yang benar-benar dicentang
            // kecuali form dikirim langsung sebagai payload cf[id] => nilai (seperti di API/Feature Test).
            if (is_array($rawGejala)) {
                $candidateIds = array_values(array_unique($checkedIds));
            }

            // Abaikan gejala yang diisi 0.0 ("Tidak Yakin" -> otomatis tidak dipilih, sesuai D3)
            // hanya bila dikirim melalui checkbox UI dengan nilai 0.0?
            // Tunggu: di dokumentasi validation rule:
            // "Tingkat keyakinan harus salah satu dari 0,2 / 0,4 / 0,6 / 0,8 / 1,0 (0,0 ditolak, lihat business_logic.decisions)"
            // Message: "Tingkat keyakinan tidak valid."
            $minSymptoms = (int) config('diagnosa.min_symptoms', 2);

            if (count($candidateIds) < $minSymptoms) {
                $validator->errors()->add(
                    'cf',
                    "Pilih minimal {$minSymptoms} gejala agar sistem dapat mendiagnosis."
                );

                return;
            }

            $gejalaMap = Gejala::query()
                ->whereIn('id', $candidateIds)
                ->get()
                ->keyBy('id');

            $allowedLevels = collect(config('diagnosa.levels', []))
                ->pluck('value')
                ->map(fn ($v) => round((float) $v, 2))
                ->all();

            foreach ($candidateIds as $gejalaId) {
                if (! $gejalaMap->has($gejalaId)) {
                    $validator->errors()->add('cf', 'Gejala tidak dikenali.');

                    return;
                }

                $gejala = $gejalaMap->get($gejalaId);
                $rawVal = $cfArray[$gejalaId] ?? $cfArray[(string) $gejalaId] ?? null;

                if ($rawVal === null || $rawVal === '') {
                    $validator->errors()->add(
                        "cf.{$gejalaId}",
                        "Tentukan tingkat keyakinan untuk gejala: {$gejala->kode}."
                    );

                    continue;
                }

                if (! is_numeric($rawVal)) {
                    $validator->errors()->add("cf.{$gejalaId}", 'Tingkat keyakinan tidak valid.');

                    continue;
                }

                $numVal = round((float) $rawVal, 2);

                if (! in_array($numVal, $allowedLevels, true)) {
                    $validator->errors()->add("cf.{$gejalaId}", 'Tingkat keyakinan tidak valid.');
                }
            }
        });
    }

    /**
     * Ambil map gejala_id => cf_user yang sudah tervalidasi.
     *
     * @return array<int,float>
     */
    public function validatedCfInput(): array
    {
        $rawCf = $this->input('cf', []);
        $rawGejala = $this->input('gejala');

        $selectedIds = is_array($rawGejala)
            ? array_values(array_unique(array_map('intval', $rawGejala)))
            : array_map('intval', array_keys(is_array($rawCf) ? $rawCf : []));

        $clean = [];
        foreach ($selectedIds as $id) {
            $val = $rawCf[$id] ?? $rawCf[(string) $id] ?? null;
            if ($val !== null && $val !== '') {
                $clean[(int) $id] = round((float) $val, 2);
            }
        }

        return $clean;
    }
}
