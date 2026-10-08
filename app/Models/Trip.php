<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Trip extends Model
{
    protected $table = 'trips';

    protected $fillable = [
        'nomor_surat',
        'user_id',
        'maksud_tujuan',
        'bidang_tujuan',
        'asal_kota',
        'provinsi_tujuan',
        'tujuan_kota',
        'tanggal_berangkat',
        'tanggal_kembali',
        'jumlah_hari',
        'moda_transportasi',
        'sumber_anggaran',
        'status',
        'catatan_revisi',
        'laporan_hasil',
        'tgl_selesai_laporan',
        'tte_signer_name',
        'tte_signer_nip',
        'tte_signed_at',
        'tte_verify_token',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function members()
    {
        return $this->hasMany(TripMember::class, 'trip_id');
    }

    public function budgets()
    {
        return $this->hasMany(TripBudget::class, 'trip_id');
    }
}
