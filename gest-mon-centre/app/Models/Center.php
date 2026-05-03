<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Modèle représentant un centre (sportif, culturel, coworking, formation)
 */
class Center extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'slug',
        'address',
        'phone',
        'email',
        'logo',
        'opening_hours',
        'theme_color',
        'is_active',
    ];

    protected $casts = [
        'opening_hours' => 'array',
        'is_active' => 'boolean',
    ];

    /**
     * Relation : Un centre a plusieurs utilisateurs
     */
    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    /**
     * Relation : Un centre a plusieurs membres
     */
    public function members(): HasMany
    {
        return $this->hasMany(Member::class);
    }

    /**
     * Relation : Un centre a plusieurs types d'abonnement
     */
    public function subscriptionTypes(): HasMany
    {
        return $this->hasMany(SubscriptionType::class);
    }

    /**
     * Relation : Un centre a plusieurs salles
     */
    public function rooms(): HasMany
    {
        return $this->hasMany(Room::class);
    }

    /**
     * Relation : Un centre a plusieurs séances
     */
    public function sessions(): HasMany
    {
        return $this->hasMany(Session::class);
    }

    /**
     * Relation : Un centre a plusieurs factures
     */
    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class);
    }

    /**
     * Génère un slug unique à partir du nom
     */
    public static function generateSlug(string $name): string
    {
        $slug = \Str::slug($name);
        $count = 1;
        $originalSlug = $slug;
        
        while (static::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $count++;
        }
        
        return $slug;
    }
}
