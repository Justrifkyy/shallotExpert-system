<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HasilDiagnosis extends Model
{
    protected $table = 'hasil_diagnosis';

    /** Tabel hanya punya created_at. */
    const UPDATED_AT = null;

    protected $fillable = ['konsultasi_id', 'penyakit_id', 'nilai_cf', 'persentase', 'is_utama', 'rule_terpenuhi'];

    protected function casts(): array
    {
        return [
            'nilai_cf' => 'float',
            'persentase' => 'float',
            'is_utama' => 'boolean',
            'rule_terpenuhi' => 'array',
        ];
    }

    public function konsultasi(): BelongsTo
    {
        return $this->belongsTo(Konsultasi::class, 'konsultasi_id');
    }

    public function penyakit(): BelongsTo
    {
        return $this->belongsTo(Penyakit::class, 'penyakit_id');
    }
}
