<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Str;

class Konsultasi extends Model
{
    protected $table = 'konsultasi';

    protected $fillable = ['token', 'nama_petani'];

    protected static function booted(): void
    {
        static::creating(function (Konsultasi $konsultasi) {
            $konsultasi->token ??= Str::random(32);
        });
    }

    public function getRouteKeyName(): string
    {
        return 'token';
    }

    public function detail(): HasMany
    {
        return $this->hasMany(DetailKonsultasi::class, 'konsultasi_id');
    }

    public function hasil(): HasMany
    {
        return $this->hasMany(HasilDiagnosis::class, 'konsultasi_id')->orderByDesc('persentase');
    }

    public function hasilUtama(): HasOne
    {
        return $this->hasOne(HasilDiagnosis::class, 'konsultasi_id')->where('is_utama', true);
    }
}
