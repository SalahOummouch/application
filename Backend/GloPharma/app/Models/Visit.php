<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Visit extends Model
{
    use HasFactory;

    protected $table = 'visits';

    /**
     * Champs pouvant être remplis via create() ou update()
     */
    protected $fillable = [
        'user_id',
        'cycle_id',
        'listing_id',
        'visit_type_id',
        'date_visit',
        'user_latitude',
        'user_longitude',
        'distance_meters',
        'admin_pending',
        'interlocuteur',
        'role',
        'rupture_stock',
        'marche_direct',
        'objection',
        'important',
        'elapsed_time',
        'proposed_meds',
        'requested_meds',
        'results',
        'notes',
        'status',
    ];

    /**
     * Casts automatiques
     */
    protected $casts = [
        'rupture_stock' => 'boolean',
        'marche_direct' => 'boolean',
        'objection' => 'boolean',
        'important' => 'boolean',
        'admin_pending' => 'boolean',
        'elapsed_time' => 'integer',
        'distance_meters' => 'float',
        'proposed_meds' => 'array',
        'requested_meds' => 'array',
        'results' => 'array',
        'date_visit' => 'datetime',
    ];

    /**
     * Relations
     */

    // 👤 L’utilisateur qui a effectué la visite
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // 📍 Le listing (client / pharmacie / autre)
    public function listing()
    {
        return $this->belongsTo(Listing::class);
    }

    // 🏷️ Type de visite (Face à face, Double, Accompagné...)
    public function visitType()
    {
        return $this->belongsTo(VisitType::class);
    }
    public function cycle()
    {
        return $this->belongsTo(Cycle::class);
    }
}