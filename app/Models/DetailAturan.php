<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailAturan extends Model
{
    protected $table = 'detail_aturan';

    public $timestamps = false;

    protected $fillable = ['aturan_id', 'gejala_id'];
}
