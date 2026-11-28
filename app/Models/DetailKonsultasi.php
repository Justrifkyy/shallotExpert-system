<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DetailKonsultasi extends Model
{
    protected $table = 'detail_konsultasi';

    public $timestamps = false;

    protected $fillable = ['konsultasi_id', 'gejala_id', 'cf_user'];

    protected function casts(): array
    {
        return ['cf_user' => 'float'];
    }

    public function konsultasi(): BelongsTo
    {
        return $this->belongsTo(Konsultasi::class, 'konsultasi_id');
    }

    public function gejala(): BelongsTo
    {
        return $this->belongsTo(Gejala::class, 'gejala_id');
    }
}
