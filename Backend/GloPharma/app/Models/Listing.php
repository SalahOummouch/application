<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Listing extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'type', 'specialty', 'address',
        'city_id', 'lat', 'lng'
    ];

    public function city()
    {
        return $this->belongsTo(City::class);
    }

    public function visits()
    {
        return $this->hasMany(Visit::class);
    }

    public function actionRequests()
    {
        return $this->hasMany(ActionRequest::class);
    }

    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }
}