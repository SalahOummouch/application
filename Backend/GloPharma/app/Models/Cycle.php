<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cycle extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'start_date',
        'end_date',
        'status',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
    ];

    // 🧩 Relation : un cycle contient plusieurs visites
    public function visits()
    {
        return $this->hasMany(Visit::class);
    }

    /**
     * Lorsqu’un cycle est créé ou activé, les autres deviennent inactifs.
     */
    protected static function boot()
    {
        parent::boot();

        static::saving(function (Cycle $cycle) {
            // Si ce cycle est défini comme "actif"
            if ($cycle->status === 'actif') {
                // On désactive tous les autres cycles
                static::where('id', '!=', $cycle->id)
                    ->where('status', 'actif')
                    ->update(['status' => 'inactif']);
            }
        });
    }
}