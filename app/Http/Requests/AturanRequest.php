<?php

namespace App\Http\Requests;

use App\Models\Aturan;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class AturanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $routeParam = $this->route('aturan');
        $aturanId = is_object($routeParam) ? $routeParam->getKey() : $routeParam;

        return [
            'kode' => [
                'nullable',
                'string',
                'max:10',
                'regex:/^R[0-9]+$/',
                Rule::unique('aturan', 'kode')->ignore($aturanId),
            ],
            'penyakit_id' => ['required', 'integer', 'exists:penyakit,id'],
            'bobot' => ['nullable', 'numeric', 'min:0.1', 'max:1'],
            'is_active' => ['nullable', 'boolean'],
            'gejala_ids' => ['required', 'array', 'min:2'],
            'gejala_ids.*' => ['required', 'integer', 'distinct', 'exists:gejala,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'kode.unique' => 'Kode sudah dipakai.',
            'kode.regex' => 'Format kode: huruf R diikuti angka, contoh R26.',
            'penyakit_id.required' => 'Pilih penyakit.',
            'penyakit_id.exists' => 'Pilih penyakit.',
            'bobot.numeric' => 'Bobot aturan harus berupa angka.',
            'bobot.min' => 'Bobot aturan minimal 0,1.',
            'bobot.max' => 'Bobot aturan maksimal 1,0.',
            'gejala_ids.required' => 'Pilih minimal 2 gejala.',
            'gejala_ids.array' => 'Pilih minimal 2 gejala.',
            'gejala_ids.min' => 'Pilih minimal 2 gejala.',
            'gejala_ids.*.distinct' => 'Gejala tidak boleh sama.',
            'gejala_ids.*.exists' => 'Gejala tidak dikenali.',
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            if ($validator->errors()->isNotEmpty()) {
                return;
            }

            $routeParam = $this->route('aturan');
            $ignoreId = is_object($routeParam) ? (int) $routeParam->getKey() : ($routeParam ? (int) $routeParam : null);

            $penyakitId = (int) $this->input('penyakit_id');
            $gejalaIds = array_values(array_unique(array_map('intval', (array) $this->input('gejala_ids', []))));
            sort($gejalaIds);

            $existingRules = Aturan::query()
                ->with('gejala')
                ->where('penyakit_id', $penyakitId)
                ->when($ignoreId !== null, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->get();

            foreach ($existingRules as $rule) {
                $ruleGejalaIds = $rule->gejala->pluck('id')->map(fn ($id) => (int) $id)->all();
                sort($ruleGejalaIds);

                if ($ruleGejalaIds === $gejalaIds) {
                    $validator->errors()->add(
                        'gejala_ids',
                        'Aturan dengan kombinasi gejala dan penyakit yang sama sudah ada.'
                    );
                    break;
                }
            }
        });
    }
}
