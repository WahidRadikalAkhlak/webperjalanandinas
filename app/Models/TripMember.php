<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TripMember extends Model
{
    protected $table = 'trip_members';
    public $timestamps = false;

    protected $fillable = [
        'trip_id',
        'user_id',
        'peran',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
