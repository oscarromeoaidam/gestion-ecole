<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Professeur extends Model
{
    protected $fillable = [
        'user_id',
        'specialite',
        'date_embauche'
    ];

    protected $casts = [
        'date_embauche' => 'date',
    ];

    /**
     * Profil utilisateur lié.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Classes et matières enseignées.
     */
    public function professeurMatieres(): HasMany
    {
        return $this->hasMany(ProfesseurMatiere::class, 'professeur_id');
    }

    /**
     * Notes saisies par le professeur.
     */
    public function notes(): HasMany
    {
        return $this->hasMany(Note::class, 'professeur_id');
    }

    /**
     * Absences enregistrées par le professeur.
     */
    public function absences(): HasMany
    {
        return $this->hasMany(Absence::class, 'professeur_id');
    }

    /**
     * Emploi du temps du professeur.
     */
    public function emploisDuTemps(): HasMany
    {
        return $this->hasMany(EmploiDuTemps::class, 'professeur_id');
    }
}
