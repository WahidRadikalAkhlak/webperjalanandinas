<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TripExpense extends Model
{
    use HasFactory;

    protected $table = 'trip_expenses';
    protected $guarded = ['id'];

    public function trip()
    {
        return $this->belongsTo(Trip::class);
    }
}
