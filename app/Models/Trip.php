<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Trip extends Model
{
    use HasFactory;

    protected $table = 'trips';
    protected $guarded = [];

    // Relasi
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function budgets()
    {
        return $this->hasMany(TripBudget::class, 'trip_id');
    }

    public function documents()
    {
        return $this->hasMany(TripDocument::class, 'trip_id');
    }

    public function members()
    {
        return $this->hasMany(TripMember::class, 'trip_id');
    }

    // Accessor: Menghitung status dinamis berdasarkan tanggal dan status persetujuan
    public function getDynamicStatusAttribute()
    {
        if (in_array($this->status, ['Menunggu Verifikasi Bendahara', 'Menunggu', 'Draft'])) {
            return 'Menunggu Verifikasi';
        }

        if ($this->status === 'Selesai' || $this->status === 'SPJ Rampung') {
            return 'Selesai (SPJ Rampung)';
        }

        // Jika sudah disetujui, tentukan berdasarkan rentang tanggal
        $today = Carbon::today()->toDateString();
        $tglBerangkat = $this->tanggal_berangkat;
        $tglKembali = $this->tanggal_kembali;

        if ($today < $tglBerangkat) {
            return 'Akan Datang';
        } elseif ($today >= $tglBerangkat && $today <= $tglKembali) {
            return 'Sedang Berlangsung';
        } else {
            return 'Perlu SPJ Pasca-Dinas';
        }
    }
}
