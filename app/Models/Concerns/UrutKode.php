<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Builder;

/**
 * Mengurutkan kode seperti G1, G2, ..., G10 (bukan G1, G10, G2).
 * Memakai LENGTH agar jalan di MySQL maupun SQLite (untuk testing).
 */
trait UrutKode
{
    public function scopeUrut(Builder $query): Builder
    {
        return $query->orderByRaw('LENGTH(kode)')->orderBy('kode');
    }
}
