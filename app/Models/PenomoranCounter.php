<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PenomoranCounter extends Model
{
    protected $table = 'penomoran_counter';

    protected $fillable = [
        'lingkup',
        'tahun',
        'nomor_terakhir',
    ];
}
