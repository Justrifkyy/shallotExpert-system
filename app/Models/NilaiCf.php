<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NilaiCf extends Model
{
    protected $table = 'nilai_cf';

    protected $fillable = ['penyakit_id', 'gejala_id', 'mb', 'md', 'cf_pakar'];

    protected function casts(): array
    {
        return ['mb' => 'float', 'md' => 'float', 'cf_pakar' => 'float'];
    }

    /** CF pakar selalu dihitung dari MB - MD agar konsisten dengan rumus (1) di proposal. */
    protected static function booted(): void
    {
        static::saving(function (NilaiCf $nilai) {
            $nilai->cf_pakar = round(((float) $nilai->mb) - ((float) ($nilai->md ?? 0)), 2);
        });
    }

    public function penyakit(): BelongsTo
    {
        return $this->belongsTo(Penyakit::class, 'penyakit_id');
    }

    public function gejala(): BelongsTo
    {
        return $this->belongsTo(Gejala::class, 'gejala_id');
    }
}
