<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Modèle représentant un membre (client) d'un centre
 */
class Member extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'center_id',
        'civility',
        'first_name',
        'last_name',
        'gender',
        'birth_date',
        'email',
        'phone',
        'address',
        'photo',
        'status',
        'registered_at',
        'notes',
    ];

    protected $casts = [
        'birth_date' => 'date',
        'registered_at' => 'date',
    ];

    /**
     * Relation : Le membre appartient à un centre
     */
    public function center(): BelongsTo
    {
        return $this->belongsTo(Center::class);
    }

    /**
     * Relation : Le membre a plusieurs abonnements
     */
    public function subscriptions(): HasMany
    {
        return $this->hasMany(Subscription::class);
    }

    /**
     * Relation : Le membre est inscrit à plusieurs séances
     */
    public function sessions(): \Illuminate\Database\Eloquent\Relations\BelongsToMany
    {
        return $this->belongsToMany(Session::class, 'session_member')
            ->withPivot('attendance_status', 'registered_at', 'checked_in_at')
            ->withTimestamps();
    }

    /**
     * Relation : Le membre a plusieurs factures
     */
    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class);
    }

    /**
     * Obtient le nom complet du membre
     */
    public function getFullNameAttribute(): string
    {
        return "{$this->first_name} {$this->last_name}";
    }

    /**
     * Vérifie si le membre est actif
     */
    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    /**
     * Obtient l'abonnement en cours du membre
     */
    public function getCurrentSubscription(): ?Subscription
    {
        return $this->subscriptions()
            ->where('status', 'active')
            ->where('ends_at', '>=', now())
            ->orderBy('ends_at', 'desc')
            ->first();
    }

    /**
     * Calcule le nombre total de séances consommées
     */
    public function getTotalSessionsConsumed(): int
    {
        return $this->sessions()
            ->wherePivot('attendance_status', 'present')
            ->count();
    }
}
