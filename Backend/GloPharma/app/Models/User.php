<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Support\Facades\Hash;
use PHPOpenSourceSaver\JWTAuth\Contracts\JWTSubject;

class User extends Authenticatable implements MustVerifyEmail, JWTSubject
{
    use HasApiTokens, HasFactory, Notifiable, SoftDeletes;

    protected $fillable = [
        'code', 'name', 'email', 'password', 'phone', 'mobile', 'address',
        'birth_date', 'national_id', 'city_id', 'manager_id', 'role',
        'hire_date', 'contract_type', 'department', 'monthly_target',
        'commission_rate', 'car_registration', 'car_model', 'fcm_token',
        'last_login_at', 'last_login_ip', 'last_location_latitude',
        'last_location_longitude', 'last_location_updated_at',
        'settings', 'is_active', 'must_change_password', 'password_changed_at',
    ];

    protected $hidden = [
        'password', 'remember_token', 'fcm_token', 'login_attempts', 'locked_until',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'birth_date' => 'date',
        'hire_date' => 'date',
        'last_login_at' => 'datetime',
        'locked_until' => 'datetime',
        'password_changed_at' => 'datetime',
        'last_location_updated_at' => 'datetime',
        'settings' => 'array',
        'is_active' => 'boolean',
        'must_change_password' => 'boolean',
        'monthly_target' => 'decimal:2',
        'commission_rate' => 'decimal:2',
        'last_location_latitude' => 'decimal:8',
        'last_location_longitude' => 'decimal:8',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($user) {
            if (empty($user->code)) {
                $user->code = $user->generateUniqueCode();
            }

            if (!empty($user->password) && !Hash::isHashed($user->password)) {
                $user->password = Hash::make($user->password);
            }
        });

        static::updating(function ($user) {
            if ($user->isDirty('password') && !Hash::isHashed($user->password)) {
                $user->password = Hash::make($user->password);
                $user->password_changed_at = now();
            }
        });
    }

    protected function generateUniqueCode(): string
    {
        $prefix = match($this->role) {
            'admin' => 'ADM',
            'manager' => 'MAN',
            'supervisor' => 'SUP',
            'visitor' => 'VIS',
            default => 'USR',
        };

        do {
            $number = str_pad(mt_rand(1, 99999), 5, '0', STR_PAD_LEFT);
            $code = $prefix . $number;
        } while (self::where('code', $code)->exists());

        return $code;
    }


    // 👥 Un délégué a plusieurs visites
    public function visits()
    {
        return $this->hasMany(Visit::class);
    }

    // 🗺️ Relation N:N avec les villes autorisées
    public function cities()
    {
        return $this->belongsToMany(City::class);
    }

    // 🧾 Notes de frais
    public function expenses()
    {
        return $this->hasMany(Expense::class);
    }

    // 🕒 Déplacements
    public function deplacements()
    {
        return $this->hasMany(Deplacement::class);
    }

    // ⏰ Permissions
    public function permissions()
    {
        return $this->hasMany(Permission::class);
    }

    // 🧩 Objectifs
    public function objectives()
    {
        return $this->hasMany(Objective::class);
    }

    // 💼 Budgets promotionnels
    public function budgets()
    {
        return $this->hasMany(Budget::class);
    }

    // 🧱 Actions promotionnelles
    public function actionRequests()
    {
        return $this->hasMany(ActionRequest::class);
    }

    // 📅 Rendez-vous
    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }
    // JWT methods
    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    public function getJWTCustomClaims()
    {
        return [];
    }
}
