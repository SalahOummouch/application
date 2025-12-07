<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Deplacement extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'from_city', 'to_city',
        'distance_km', 'date_depart', 'status'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}