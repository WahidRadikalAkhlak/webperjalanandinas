<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TripBudget extends Model
{
    protected $table = 'trip_budgets';
    public $timestamps = false;

    protected $fillable = [
        'trip_id',
        'kategori',
        'keterangan',
        'estimasi_biaya',
        'realisasi_biaya',
    ];
}
