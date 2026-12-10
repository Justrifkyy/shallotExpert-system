<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PenyakitRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $routeParam = $this->route('penyakit');
        $penyakitId = is_object($routeParam) ? $routeParam->getKey() : $routeParam;

        return [
            'kode' => [
                'required',
                'string',
                'max:10',
                'regex:/^P[0-9]+$/',
                Rule::unique('penyakit', 'kode')->ignore($penyakitId),
            ],
            'nama' => ['required', 'string', 'max:100'],
            'nama_ilmiah' => ['nullable', 'string', 'max:150'],
            'deskripsi' => ['nullable', 'string', 'max:500'],
            'penyebab' => ['nullable', 'string'],
            'solusi' => ['required', 'string'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ];
    }

    public function messages(): array
    {
        return [
            'kode.required' => 'Kode wajib diisi.',
            'kode.unique' => 'Kode sudah dipakai.',
            'kode.regex' => 'Format kode: huruf P diikuti angka, contoh P7.',
            'kode.max' => 'Kode maksimal 10 karakter.',
            'nama.required' => 'Nama penyakit wajib diisi.',
            'nama.max' => 'Nama penyakit maksimal 100 karakter.',
            'nama_ilmiah.max' => 'Nama ilmiah maksimal 150 karakter.',
            'deskripsi.max' => 'Deskripsi singkat maksimal 500 karakter.',
            'solusi.required' => 'Solusi penanganan wajib diisi karena ditampilkan pada hasil diagnosa.',
            'foto.image' => 'File harus berupa gambar.',
            'foto.mimes' => 'Format foto harus JPG, PNG, atau WEBP.',
            'foto.max' => 'Ukuran foto maksimal 5 MB.',
        ];
    }
}
