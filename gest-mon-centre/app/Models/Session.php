<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Modèle représentant une séance/cours
 */
class Session extends Model
{
    use HasFactory;

    protected $fillable = [
        'center_id',
        'room_id',
        'instructor_id',
        'title',
        'description',
        'start_time',
        'end_time',
        'capacity',
        'type',
        'recurrence_rule',
        'is_active',
    ];

    protected $casts = [
        'start_time' => 'datetime',
        'end_time' => 'datetime',
        'capacity' => 'integer',
        'is_active' => 'boolean',
    ];

    /**
     * Relation : La séance appartient à un centre
     */
    public function center(): BelongsTo
    {
        return $this->belongsTo(Center::class);
    }

    /**
     * Relation : La séance se déroule dans une salle
     */
    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }

    /**
     * Relation : La séance est animée par un instructeur
     */
    public function instructor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'instructor_id');
    }

    /**
     * Relation : La séance a plusieurs membres inscrits
     */
    public function members(): BelongsToMany
    {
        return $this->belongsToMany(Member::class, 'session_member')
            ->withPivot('attendance_status', 'registered_at', 'checked_in_at')
            ->withTimestamps();
    }

    /**
     * Vérifie s'il reste des places disponibles
     */
    public function hasAvailableSeats(): bool
    {
        return $this->members()->count() < $this->capacity;
    }

    /**
     * Obtient le nombre de places restantes
     */
    public function getRemainingSeatsAttribute(): int
    {
        return max(0, $this->capacity - $this->members()->count());
    }

    /**
     * Obtient le nombre de participants inscrits
     */
    public function getRegisteredCountAttribute(): int
    {
        return $this->members()->count();
    }

    /**
     * Vérifie si la séance est complète
     */
    public function isFull(): bool
    {
        return $this->members()->count() >= $this->capacity;
    }

    /**
     * Vérifie si la séance est passée
     */
    public function isPast(): bool
    {
        return $this->end_time < now();
    }

    /**
     * Vérifie si la séance est en cours
     */
    public function isOngoing(): bool
    {
        return $this->start_time <= now() && $this->end_time >= now();
    }

    /**
     * Vérifie si la séance est à venir
     */
    public function isUpcoming(): bool
    {
        return $this->start_time > now();
    }

    /**
     * Inscrit un membre à la séance
     */
    public function registerMember(Member $member): bool
    {
        if (!$this->hasAvailableSeats()) {
            return false;
        }

        if ($this->members()->where('member_id', $member->id)->exists()) {
            return false; // Déjà inscrit
        }

        $this->members()->attach($member->id, [
            'attendance_status' => 'absent',
            'registered_at' => now(),
        ]);

        return true;
    }

    /**
     * Annule l'inscription d'un membre
     */
    public function cancelRegistration(Member $member): void
    {
        $this->members()->detach($member->id);
    }

    /**
     * Marque la présence d'un membre
     */
    public function markAttendance(Member $member, string $status): void
    {
        $this->members()->updateExistingPivot($member->id, [
            'attendance_status' => $status,
            'checked_in_at' => $status === 'present' ? now() : null,
        ]);
    }
}
