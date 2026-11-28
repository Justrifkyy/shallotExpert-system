<?php

namespace App\Models;

use App\Models\Concerns\UrutKode;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Penyakit extends Model
{
    use UrutKode;

    protected $table = 'penyakit';

    protected $fillable = ['kode', 'nama', 'nama_ilmiah', 'deskripsi', 'penyebab', 'solusi'];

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
