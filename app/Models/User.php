<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'phone',
        'adresse',
        'photo',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Vérifie si l'utilisateur possède un rôle spécifique.
     */
    public function hasRole(string $role): bool
    {
        return $this->role === $role;
    }

    /**
     * Relation vers le profil Élève si applicable.
     */
    public function eleve(): HasOne
    {
        return $this->hasOne(Eleve::class, 'user_id');
    }

    /**
     * Relation vers le profil Professeur si applicable.
     */
    public function professeur(): HasOne
    {
        return $this->hasOne(Professeur::class, 'user_id');
    }

    /**
     * Relation vers les enfants de ce parent (si role == parent).
     */
    public function enfants(): HasMany
    {
        return $this->hasMany(Eleve::class, 'parent_id');
    }

    /**
     * Relation vers les annonces créées par l'utilisateur.
     */
    public function annonces(): HasMany
    {
        return $this->hasMany(Annonce::class, 'user_id');
    }
}
