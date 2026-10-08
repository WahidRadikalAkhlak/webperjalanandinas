<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'users';

    protected $fillable = [
        'nip',
        'name',
        'gelar',
        'email',
        'password',
        'jabatan',
        'golongan',
        'unit_kerja',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    // Relasi ke tabel trips sebagai pemohon
    public function trips()
    {
        return $this->hasMany(Trip::class, 'user_id');
    }

    // Pengecekan peran
    public function isAtasan(): bool
    {
        return in_array($this->role, ['atasan', 'admin', 'pimpinan']);
    }
}
