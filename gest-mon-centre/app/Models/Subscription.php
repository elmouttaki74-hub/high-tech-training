<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Carbon\Carbon;

/**
 * Modèle représentant un abonnement d'un membre
 */
class Subscription extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'member_id',
        'subscription_type_id',
        'starts_at',
        'ends_at',
        'status',
        'auto_renew',
        'sessions_consumed',
        'notes',
    ];

    protected $casts = [
        'starts_at' => 'date',
        'ends_at' => 'date',
        'auto_renew' => 'boolean',
        'sessions_consumed' => 'integer',
    ];

    /**
     * Relation : L'abonnement appartient à un membre
     */
    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class);
    }

    /**
     * Relation : L'abonnement est basé sur un type d'abonnement
     */
    public function subscriptionType(): BelongsTo
    {
        return $this->belongsTo(SubscriptionType::class);
    }

    /**
     * Relation : L'abonnement a une facture
     */
    public function invoice(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(Invoice::class);
    }

    /**
     * Vérifie si l'abonnement est actif
     */
    public function isActive(): bool
    {
        return $this->status === 'active' && $this->ends_at >= now();
    }

    /**
     * Vérifie si l'abonnement expire bientôt (dans 3 jours)
     */
    public function isExpiringSoon(int $days = 3): bool
    {
        return $this->isActive() && $this->ends_at->diffInDays(now(), false) <= $days;
    }

    /**
     * Vérifie si l'abonnement est expiré
     */
    public function isExpired(): bool
    {
        return $this->ends_at < now();
    }

    /**
     * Calcule le nombre de jours restants
     */
    public function getRemainingDaysAttribute(): int
    {
        return max(0, now()->diffInDays($this->ends_at, false));
    }

    /**
     * Met à jour le statut en fonction de la date de fin
     */
    public function updateStatus(): void
    {
        if ($this->ends_at < now()) {
            $this->update(['status' => 'expired']);
        }
    }

    /**
     * Incrémente le nombre de séances consommées
     */
    public function consumeSession(): void
    {
        $this->increment('sessions_consumed');
    }

    /**
     * Vérifie si des séances sont encore disponibles
     */
    public function hasSessionsAvailable(): bool
    {
        if (is_null($this->subscription_type->sessions_included)) {
            return true; // Illimité
        }
        
        return $this->sessions_consumed < $this->subscription_type->sessions_included;
    }
}
