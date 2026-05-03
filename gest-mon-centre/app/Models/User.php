<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Laravel\Jetstream\HasProfilePhoto;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Permission\Traits\HasRoles;

/**
 * Modèle utilisateur avec authentification Jetstream et rôles Spatie
 */
class User extends Authenticatable
{
    use HasApiTokens, HasFactory, HasProfilePhoto, Notifiable, TwoFactorAuthenticatable, SoftDeletes, HasRoles;

    protected $fillable = [
        'name',
        'email',
        'password',
        'center_id',
        'two_factor_enabled',
        'two_factor_secret',
        'two_factor_recovery_codes',
    ];

    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_secret',
        'two_factor_recovery_codes',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'two_factor_enabled' => 'boolean',
    ];

    /**
     * Relation : L'utilisateur appartient à un centre
     */
    public function center(): BelongsTo
    {
        return $this->belongsTo(Center::class);
    }

    /**
     * Relation : L'utilisateur peut être instructeur de plusieurs séances
     */
    public function instructedSessions(): HasMany
    {
        return $this->hasMany(Session::class, 'instructor_id');
    }

    /**
     * Vérifie si l'utilisateur est un Super Admin
     */
    public function isSuperAdmin(): bool
    {
        return $this->hasRole('super-admin');
    }

    /**
     * Vérifie si l'utilisateur est un Gérant
     */
    public function isManager(): bool
    {
        return $this->hasRole('manager');
    }

    /**
     * Vérifie si l'utilisateur est un Employé
     */
    public function isEmployee(): bool
    {
        return $this->hasRole('employee');
    }

    /**
     * Vérifie si l'utilisateur est un Membre (client)
     */
    public function isMember(): bool
    {
        return $this->hasRole('member');
    }

    /**
     * Obtient le nom complet pour l'affichage
     */
    public function getFullNameAttribute(): string
    {
        return $this->name;
    }
}
