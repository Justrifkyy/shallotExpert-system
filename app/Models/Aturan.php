<?php

namespace App\Models;

use App\Models\Concerns\UrutKode;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Aturan extends Model
{
    use UrutKode;

    protected $table = 'aturan';

    protected $fillable = ['kode', 'penyakit_id', 'bobot', 'is_active'];

    protected function casts(): array
    {
        return [
            'bobot' => 'float',
            'is_active' => 'boolean',
        ];
    }

    public function penyakit(): BelongsTo
    {
        return $this->belongsTo(Penyakit::class, 'penyakit_id');
    }

    public function gejala(): BelongsToMany
    {
        return $this->belongsToMany(Gejala::class, 'detail_aturan', 'aturan_id', 'gejala_id')
            ->orderBy('detail_aturan.id');
    }

    /** Contoh: "IF G3 AND G1 THEN P1" (butuh relasi gejala dan penyakit sudah dimuat). */
    protected function rumus(): Attribute
    {
        return Attribute::get(fn () => 'IF '
            .$this->gejala->pluck('kode')->implode(' AND ')
            .' THEN '.($this->penyakit?->kode ?? '?'));
    }
}
