<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Modèle représentant une salle dans un centre
 */
class Room extends Model
{
    use HasFactory;

    protected $fillable = [
        'center_id',
        'name',
        'description',
        'capacity',
        'equipment',
        'color',
        'is_active',
    ];

    protected $casts = [
        'capacity' => 'integer',
        'equipment' => 'array',
        'is_active' => 'boolean',
    ];

    /**
     * Relation : La salle appartient à un centre
     */
    public function center(): BelongsTo
    {
        return $this->belongsTo(Center::class);
    }

    /**
     * Relation : La salle a plusieurs séances
     */
    public function sessions(): HasMany
    {
        return $this->hasMany(Session::class);
    }

    /**
     * Vérifie s'il y a un conflit de réservation pour la période donnée
     */
    public function hasConflict(\DateTime $startTime, \DateTime $endTime, ?int $excludeSessionId = null): bool
    {
        $query = $this->sessions()
            ->where('start_time', '<', $endTime)
            ->where('end_time', '>', $startTime)
            ->where('is_active', true);
        
        if ($excludeSessionId) {
            $query->where('id', '!=', $excludeSessionId);
        }
        
        return $query->exists();
    }

    /**
     * Obtient les équipements sous forme de liste
     */
    public function getEquipmentListAttribute(): array
    {
        return $this->equipment ?? [];
    }

    /**
     * Vérifie si la salle est active
     */
    public function isActive(): bool
    {
        return $this->is_active;
    }
}
