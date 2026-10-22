<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TripExpense extends Model
{
    use HasFactory;

    protected $table = 'trip_expenses';

    // Matikan timestamps otomatis karena tabel tidak memiliki created_at/updated_at
    public $timestamps = false;

    // Izinkan semua kolom diisi secara mass-assignment
    protected $guarded = [];

    public function trip()
    {
        return $this->belongsTo(Trip::class);
    }
}
