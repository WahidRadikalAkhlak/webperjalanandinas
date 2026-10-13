<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Trip extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function members()
    {
        return $this->hasMany(TripMember::class);
    }

    public function budgets()
    {
        return $this->hasMany(TripBudget::class);
    }

    public function documents()
    {
        return $this->hasMany(TripDocument::class);
    }

    public function expenses()
    {
        return $this->hasMany(TripExpense::class);
    }

    // Accessor status dinamis berdasarkan tanggal & kondisi riil
    public function getDynamicStatusAttribute()
    {
        if ($this->status === 'Menunggu' || str_contains(strtolower($this->status), 'revisi') || $this->status === 'Ditolak') {
            return $this->status;
        }

        if ($this->status === 'Selesai') {
            return 'Selesai';
        }

        $today = Carbon::today();
        $berangkat = Carbon::parse($this->tanggal_berangkat);
        $kembali = Carbon::parse($this->tanggal_kembali);

        // Jika sudah disetujui tapi belum hari H keberangkatan
        if ($today->lt($berangkat)) {
            return 'Akan Datang';
        }
        // Jika sedang berada dalam rentang dinas
        elseif ($today->gte($berangkat) && $today->lte($kembali)) {
            return 'Berlangsung';
        }
        // Jika tanggal perjadin telah lewat namun belum rampung SPJ
        else {
            return 'Menunggu Berkas SPJ';
        }
    }
}
