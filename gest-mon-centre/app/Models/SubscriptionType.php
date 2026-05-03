<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Modèle représentant un type d'abonnement
 */
class SubscriptionType extends Model
{
    use HasFactory;

    protected $fillable = [
        'center_id',
        'name',
        'description',
        'duration_value',
        'duration_unit',
        'price',
        'sessions_included',
        'is_active',
    ];

    protected $casts = [
        'duration_value' => 'integer',
        'price' => 'decimal:2',
        'sessions_included' => 'integer',
        'is_active' => 'boolean',
    ];

    /**
     * Relation : Le type d'abonnement appartient à un centre
     */
    public function center(): BelongsTo
    {
        return $this->belongsTo(Center::class);
    }

    /**
     * Relation : Le type d'abonnement a plusieurs abonnements
     */
    public function subscriptions(): HasMany
    {
        return $this->hasMany(Subscription::class);
    }

    /**
     * Calcule la durée en jours
     */
    public function getDurationInDaysAttribute(): int
    {
        return match ($this->duration_unit) {
            'day' => $this->duration_value,
            'week' => $this->duration_value * 7,
            'month' => $this->duration_value * 30,
            'year' => $this->duration_value * 365,
            default => $this->duration_value,
        };
    }

    /**
     * Obtient le libellé de durée formaté
     */
    public function getFormattedDurationAttribute(): string
    {
        $units = [
            'day' => 'jour(s)',
            'week' => 'semaine(s)',
            'month' => 'mois',
            'year' => 'an(s)',
        ];
        
        return "{$this->duration_value} {$units[$this->duration_unit]}";
    }

    /**
     * Vérifie si le type d'abonnement est actif
     */
    public function isActive(): bool
    {
        return $this->is_active;
    }
}
