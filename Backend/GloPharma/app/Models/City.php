<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class City extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'region'];

    // 🔁 Relation N:N avec les utilisateurs
    public function users()
    {
        return $this->belongsToMany(User::class);
    }

    // 🏥 Une ville possède plusieurs listings
    public function listings()
    {
        return $this->hasMany(Listing::class);
    }
}