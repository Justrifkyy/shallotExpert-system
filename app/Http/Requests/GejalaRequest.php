<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class GejalaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $routeParam = $this->route('gejala');
        $gejalaId = is_object($routeParam) ? $routeParam->getKey() : $routeParam;

        return [
            'kode' => [
                'required',
                'string',
                'max:10',
                'regex:/^G[0-9]+$/',
                Rule::unique('gejala', 'kode')->ignore($gejalaId),
            ],
            'nama' => ['required', 'string', 'max:150'],
            'pertanyaan' => ['nullable', 'string', 'max:200'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ];
    }

    public function messages(): array
    {
        return [
            'kode.required' => 'Kode wajib diisi.',
            'kode.unique' => 'Kode sudah dipakai.',
            'kode.regex' => 'Format kode: huruf G diikuti angka, contoh G14.',
            'kode.max' => 'Kode maksimal 10 karakter.',
            'nama.required' => 'Nama gejala wajib diisi.',
            'nama.max' => 'Nama gejala maksimal 150 karakter.',
            'pertanyaan.max' => 'Kalimat pertanyaan maksimal 200 karakter.',
            'foto.image' => 'File harus berupa gambar.',
            'foto.mimes' => 'Format foto harus JPG, PNG, atau WEBP.',
            'foto.max' => 'Ukuran foto maksimal 5 MB.',
        ];
    }
}
