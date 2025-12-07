<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Client extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'code',
        'client_type',
        'name',
        'trade_name',
        'speciality',
        'email',
        'phone',
        'mobile',
        'fax',
        'website',
        'tax_id',
        'license_number',
        'rc_number',
        'cnss_number',
        'address',
        'address_2',
        'city_id',
        'neighborhood',
        'latitude',
        'longitude',
        'category',
        'potential_type',
        'loyalty_status',
        'monthly_potential',
        'payment_terms',
        'credit_limit',
        'discount_rate',
        'is_key_account',
        'visiting_days',
        'preferred_visit_time',
        'opening_time',
        'closing_time',
        'break_start_time',
        'break_end_time',
        'decision_maker_name',
        'decision_maker_phone',
        'decision_maker_email',
        'decision_maker_position',
        'notes',
        'tags',
        'preferences',
        'birthday',
        'secretary_name',
        'secretary_phone',
        'created_by',
        'assigned_to',
        'parent_client_id',
        'is_active',
        'do_not_visit',
        'do_not_visit_reason',
        'is_prospect',
        'last_visit_date',
        'next_visit_date',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'visiting_days' => 'array',
        'tags' => 'array',
        'preferences' => 'array',
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
        'credit_limit' => 'decimal:2',
        'discount_rate' => 'decimal:2',
        'monthly_potential' => 'integer',
        'payment_terms' => 'integer',
        'is_active' => 'boolean',
        'is_key_account' => 'boolean',
        'do_not_visit' => 'boolean',
        'is_prospect' => 'boolean',
        'birthday' => 'date',
        'last_visit_date' => 'date',
        'next_visit_date' => 'date',
        'opening_time' => 'datetime:H:i',
        'closing_time' => 'datetime:H:i',
        'break_start_time' => 'datetime:H:i',
        'break_end_time' => 'datetime:H:i',
    ];

    /**
     * Boot method
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($client) {
            if (empty($client->code)) {
                $client->code = $client->generateUniqueCode();
            }
        });

        static::updating(function ($client) {
            // Mettre à jour les coordonnées si l'adresse change
            if ($client->isDirty(['address', 'city_id'])) {
                // Ici vous pouvez appeler un service de géocodage
            }
        });
    }

    /**
     * Génération du code unique selon le type
     */
    protected function generateUniqueCode(): string
    {
        $prefix = match($this->client_type) {
            'doctor' => 'DOC',
            'pharmacy' => 'PHA',
            'clinic' => 'CLI',
            'hospital' => 'HOS',
            'wholesaler' => 'WHO',
            default => 'CLT',
        };

        do {
            $number = str_pad(mt_rand(1, 99999), 5, '0', STR_PAD_LEFT);
            $code = $prefix . $number;
        } while (self::where('code', $code)->exists());

        return $code;
    }

    /**
     * Relations
     */
    
    // Ville
    public function city()
    {
        return $this->belongsTo(City::class);
    }

    // Créateur
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // Visiteur assigné
    public function assignedVisitor()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    // Client parent (pour groupes)
    public function parentClient()
    {
        return $this->belongsTo(self::class, 'parent_client_id');
    }

    // Clients enfants (filiales)
    public function childClients()
    {
        return $this->hasMany(self::class, 'parent_client_id');
    }

    // Visites
    public function visits()
    {
        return $this->hasMany(Visit::class);
    }

    // Commandes
    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    // Contacts additionnels
    public function contacts()
    {
        return $this->hasMany(ClientContact::class);
    }

    /**
     * Scopes
     */
    
    // Clients actifs
    public function scopeActive($query)
    {
        return $query->where('is_active', true)
                     ->where('do_not_visit', false);
    }

    // Par type
    public function scopeOfType($query, $type)
    {
        return $query->where('client_type', $type);
    }

    // Médecins
    public function scopeDoctors($query)
    {
        return $query->where('client_type', 'doctor');
    }

    // Pharmacies
    public function scopePharmacies($query)
    {
        return $query->where('client_type', 'pharmacy');
    }

    // Par catégorie
    public function scopeCategory($query, $category)
    {
        return $query->where('category', $category);
    }

    // Comptes clés
    public function scopeKeyAccounts($query)
    {
        return $query->where('is_key_account', true);
    }

    // Prospects
    public function scopeProspects($query)
    {
        return $query->where('is_prospect', true);
    }

    // Clients d'un visiteur
    public function scopeAssignedTo($query, $visitorId)
    {
        return $query->where('assigned_to', $visitorId);
    }

    // Recherche
    public function scopeSearch($query, $search)
    {
        return $query->where(function ($q) use ($search) {
            $q->where('name', 'like', "%{$search}%")
              ->orWhere('code', 'like', "%{$search}%")
              ->orWhere('phone', 'like', "%{$search}%")
              ->orWhere('mobile', 'like', "%{$search}%")
              ->orWhere('email', 'like', "%{$search}%");
        });
    }

    /**
     * Accesseurs
     */
    
    // Type formaté
    public function getTypeFormattedAttribute()
    {
        return match($this->client_type) {
            'doctor' => 'Médecin',
            'pharmacy' => 'Pharmacie',
            'clinic' => 'Clinique',
            'hospital' => 'Hôpital',
            'wholesaler' => 'Grossiste',
            default => 'Autre',
        };
    }

    // Nom d'affichage
    public function getDisplayNameAttribute()
    {
        if ($this->client_type === 'doctor' && $this->speciality) {
            return "Dr. {$this->name} ({$this->speciality})";
                    }
        return $this->trade_name ?? $this->name;
    }

    // Adresse complète
    public function getFullAddressAttribute()
    {
        $parts = array_filter([
            $this->address,
            $this->address_2,
            $this->neighborhood,
            $this->city?->name
        ]);
        
        return implode(', ', $parts);
    }

    // Coordonnées GPS
    public function getCoordinatesAttribute()
    {
        if ($this->latitude && $this->longitude) {
            return [
                'lat' => (float) $this->latitude,
                'lng' => (float) $this->longitude
            ];
        }
        return null;
    }

    // Jours de visite formatés
    public function getVisitingDaysFormattedAttribute()
    {
        if (!$this->visiting_days) {
            return 'Tous les jours';
        }

        $days = [
            'monday' => 'Lundi',
            'tuesday' => 'Mardi',
            'wednesday' => 'Mercredi',
            'thursday' => 'Jeudi',
            'friday' => 'Vendredi',
            'saturday' => 'Samedi',
            'sunday' => 'Dimanche'
        ];

        $visitDays = [];
        foreach ($this->visiting_days as $day) {
            $visitDays[] = $days[$day] ?? $day;
        }

        return implode(', ', $visitDays);
    }

    // Heures d'ouverture formatées
    public function getBusinessHoursAttribute()
    {
        if (!$this->opening_time || !$this->closing_time) {
            return null;
        }

        $hours = "{$this->opening_time->format('H:i')} - {$this->closing_time->format('H:i')}";
        
        if ($this->break_start_time && $this->break_end_time) {
            $hours .= " (Pause: {$this->break_start_time->format('H:i')} - {$this->break_end_time->format('H:i')})";
        }

        return $hours;
    }

    // Statut de crédit
    public function getCreditStatusAttribute()
    {
        if ($this->payment_terms === 0) {
            return 'Comptant';
        }
        
        return "Crédit {$this->payment_terms} jours";
    }

    /**
     * Méthodes utilitaires
     */
    
    // Vérifier si le client peut être visité
    public function canBeVisited(): bool
    {
        return $this->is_active && !$this->do_not_visit;
    }

    // Vérifier si c'est un jour de visite
    public function isVisitDay($day = null): bool
    {
        if (!$this->visiting_days || count($this->visiting_days) === 0) {
            return true; // Peut être visité tous les jours
        }

        $day = $day ?? strtolower(now()->format('l'));
        
        return in_array($day, $this->visiting_days);
    }

    // Vérifier si c'est l'heure de visite
    public function isVisitTime($time = null): bool
    {
        if (!$this->opening_time || !$this->closing_time) {
            return true; // Pas d'heures définies
        }

        $time = $time ?? now();
        $currentTime = $time->format('H:i:s');
        
        // Vérifier si c'est pendant les heures d'ouverture
        if ($currentTime < $this->opening_time || $currentTime > $this->closing_time) {
            return false;
        }

        // Vérifier si c'est pendant la pause
        if ($this->break_start_time && $this->break_end_time) {
            if ($currentTime >= $this->break_start_time && $currentTime <= $this->break_end_time) {
                return false;
            }
        }

        return true;
    }

    // Calculer la distance depuis une position
    public function distanceFrom($latitude, $longitude): float
    {
        if (!$this->latitude || !$this->longitude) {
            return 0;
        }

        $earthRadius = 6371; // km

        $latDiff = deg2rad($latitude - $this->latitude);
        $lonDiff = deg2rad($longitude - $this->longitude);

        $a = sin($latDiff / 2) * sin($latDiff / 2) +
             cos(deg2rad($this->latitude)) * cos(deg2rad($latitude)) *
             sin($lonDiff / 2) * sin($lonDiff / 2);

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return round($earthRadius * $c, 2);
    }

    // Obtenir les statistiques de visite
    public function getVisitStats($startDate = null, $endDate = null)
    {
        $query = $this->visits()->completed();

        if ($startDate) {
            $query->where('visit_date', '>=', $startDate);
        }

        if ($endDate) {
            $query->where('visit_date', '<=', $endDate);
        }

        return [
            'total_visits' => $query->count(),
            'last_visit' => $this->last_visit_date,
            'next_visit' => $this->next_visit_date,
            'average_duration' => $query->avg('duration_minutes'),
        ];
    }

    // Obtenir les statistiques de commandes
    public function getOrderStats($startDate = null, $endDate = null)
    {
        $query = $this->orders();

        if ($startDate) {
            $query->where('order_date', '>=', $startDate);
        }

        if ($endDate) {
            $query->where('order_date', '<=', $endDate);
        }

        return [
            'total_orders' => $query->count(),
            'total_amount' => $query->sum('total_amount'),
            'average_order' => $query->avg('total_amount'),
            'pending_amount' => $query->where('payment_status', 'pending')->sum('total_amount'),
        ];
    }

    // Mettre à jour la date de prochaine visite
    public function updateNextVisitDate(): void
    {
        // Logique basée sur la catégorie et l'historique
        $days = match($this->category) {
            'A' => 7,   // Visite hebdomadaire
            'B' => 14,  // Visite bi-mensuelle
            'C' => 30,  // Visite mensuelle
            default => 21
        };

        $this->update([
            'next_visit_date' => now()->addDays($days)
        ]);
    }

    /**
     * Méthodes pour l'API
     */
    public function toArray()
    {
        $array = parent::toArray();
        
        // Ajouter les attributs calculés
        $array['type_formatted'] = $this->type_formatted;
        $array['display_name'] = $this->display_name;
        $array['full_address'] = $this->full_address;
        $array['coordinates'] = $this->coordinates;
        $array['credit_status'] = $this->credit_status;
        $array['can_be_visited'] = $this->canBeVisited();
        
        // Ajouter les relations si chargées
        if ($this->relationLoaded('city')) {
            $array['city_name'] = $this->city->name;
        }
        
        if ($this->relationLoaded('assignedVisitor')) {
            $array['visitor_name'] = $this->assignedVisitor->name;
        }
        
        return $array;
    }
}