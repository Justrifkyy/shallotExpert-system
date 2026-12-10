<?php

namespace App\Models;

use App\Models\Concerns\UrutKode;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Penyakit extends Model
{
    use UrutKode;

    protected $table = 'penyakit';

    protected $fillable = ['kode', 'nama', 'nama_ilmiah', 'deskripsi', 'penyebab', 'solusi', 'foto'];

    protected function fotoUrl(): Attribute
    {
        return Attribute::get(function (): string {
            if (filled($this->foto)) {
                return Str::startsWith($this->foto, ['http://', 'https://'])
                    ? $this->foto
                    : asset($this->foto);
            }

            $defaults = [
                'P1' => 'images/G3.webp',
                'P2' => 'images/G2.webp',
                'P3' => 'images/G6.webp',
                'P4' => 'images/G13.webp',
                'P5' => 'images/G9.webp',
                'P6' => 'images/G8.webp',
            ];

            return asset($defaults[$this->kode] ?? 'images/G1.webp');
        });
    }

    public function aturan(): HasMany
    {
        return $this->hasMany(Aturan::class, 'penyakit_id');
    }

    public function nilaiCf(): HasMany
    {
        return $this->hasMany(NilaiCf::class, 'penyakit_id');
    }

    public function hasilDiagnosis(): HasMany
    {
        return $this->hasMany(HasilDiagnosis::class, 'penyakit_id');
    }
}
