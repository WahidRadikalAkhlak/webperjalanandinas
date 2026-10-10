<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TripDocument extends Model
{
    use HasFactory;

    protected $table = 'trip_documents';

    // Matikan update otomatis timestamp karena tidak ada kolom updated_at di tabel
    public $timestamps = false;

    protected $fillable = [
        'trip_id',
        'jenis_dokumen',
        'nomor_dokumen',
        'file_path',
        'tanggal_terbit',
    ];

    public function trip()
    {
        return $this->belongsTo(Trip::class);
    }
}
