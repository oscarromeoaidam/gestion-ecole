<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Eleve extends Model
{
    protected $fillable = [
        'user_id',
        'classe_id',
        'matricule',
        'date_naissance',
        'sexe',
        'parent_id'
    ];

    protected $casts = [
        'date_naissance' => 'date',
    ];

    /**
     * Profil utilisateur lié.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Classe associée.
     */
    public function classe(): BelongsTo
    {
        return $this->belongsTo(Classe::class, 'classe_id');
    }

    /**
     * Parent (User) associé.
     */
    public function parent(): BelongsTo
    {
        return $this->belongsTo(User::class, 'parent_id');
    }

    /**
     * Notes obtenues par l'élève.
     */
    public function notes(): HasMany
    {
        return $this->hasMany(Note::class, 'eleve_id');
    }

    /**
     * Absences de l'élève.
     */
    public function absences(): HasMany
    {
        return $this->hasMany(Absence::class, 'eleve_id');
    }
}
