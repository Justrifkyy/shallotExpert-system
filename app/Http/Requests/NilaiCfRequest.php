<?php

namespace App\Http\Requests;

use App\Models\Penyakit;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class NilaiCfRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $routeGejala = $this->route('gejala');

        return [
            'gejala_id' => $routeGejala
                ? ['nullable', 'integer', 'exists:gejala,id']
                : ['required', 'integer', 'exists:gejala,id'],
            'nilai' => ['required', 'array'],
        ];
    }

    public function messages(): array
    {
        return [
            'gejala_id.required' => 'Pilih gejala terlebih dahulu.',
            'gejala_id.exists' => 'Gejala tidak dikenali.',
            'nilai.required' => 'Isi nilai MB dan MD minimal untuk satu penyakit.',
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            $nilaiInput = $this->input('nilai');
            if (! is_array($nilaiInput)) {
                return;
            }

            $validPenyakitIds = Penyakit::pluck('id')->map(fn ($id) => (int) $id)->flip()->all();

            foreach ($nilaiInput as $penyakitId => $pair) {
                $pid = (int) $penyakitId;
                if (! isset($validPenyakitIds[$pid]) || ! is_array($pair)) {
                    continue;
                }

                $rawMb = $pair['mb'] ?? null;
                $rawMd = $pair['md'] ?? null;

                // Jika MB dikosongkan, relasi gejala-penyakit dihapus/tidak dibuat
                if ($rawMb === null || $rawMb === '') {
                    continue;
                }

                if (! is_numeric($rawMb) || (float) $rawMb < 0 || (float) $rawMb > 1) {
                    $validator->errors()->add("nilai.{$pid}.mb", 'Nilai harus antara 0 dan 1.');
                    continue;
                }

                $md = ($rawMd === null || $rawMd === '') ? 0.0 : $rawMd;
                if (! is_numeric($md) || (float) $md < 0 || (float) $md > 1) {
                    $validator->errors()->add("nilai.{$pid}.md", 'Nilai harus antara 0 dan 1.');
                    continue;
                }

                if (round((float) $rawMb, 4) < round((float) $md, 4)) {
                    $validator->errors()->add("nilai.{$pid}.mb", 'MB harus lebih besar atau sama dengan MD.');
                }
            }
        });
    }
}
