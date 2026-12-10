<?php

namespace App\Models;

use App\Models\Concerns\UrutKode;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Gejala extends Model
{
    use UrutKode;

    protected $table = 'gejala';

    protected $fillable = ['kode', 'nama', 'pertanyaan', 'foto'];

    protected function fotoUrl(): Attribute
    {
        return Attribute::get(function (): ?string {
            if (filled($this->foto)) {
                return Str::startsWith($this->foto, ['http://', 'https://'])
                    ? $this->foto
                    : asset($this->foto);
            }

            $defaultPath = "images/{$this->kode}.webp";

            return file_exists(public_path($defaultPath)) ? asset($defaultPath) : null;
        });
    }

    public function aturan(): BelongsToMany
    {
        return $this->belongsToMany(Aturan::class, 'detail_aturan', 'gejala_id', 'aturan_id');
    }

    public function nilaiCf(): HasMany
    {
        return $this->hasMany(NilaiCf::class, 'gejala_id');
    }

    public function detailKonsultasi(): HasMany
    {
        return $this->hasMany(DetailKonsultasi::class, 'gejala_id');
    }
}
