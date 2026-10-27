<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TripDocument extends Model
{
    use HasFactory;

    protected $table = 'trip_documents';

    // Matikan timestamps otomatis jika tabel tidak memiliki created_at dan updated_at
    public $timestamps = false;

    // Kolom yang diizinkan untuk mass-assignment
    protected $fillable = [
        'trip_id',
        'jenis_dokumen',
        'nomor_dokumen',
        'file_path',
        'tanggal_terbit',
    ];

    /**
     * Relasi ke model Trip
     */
    public function trip()
    {
        return $this->belongsTo(Trip::class, 'trip_id');
    }
}
