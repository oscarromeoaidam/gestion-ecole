<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Classe extends Model
{
    protected $fillable = ['nom', 'niveau', 'annee_scolaire'];

    /**
     * Relation avec les élèves de la classe.
     */
    public function eleves(): HasMany
    {
        return $this->hasMany(Eleve::class, 'classe_id');
    }

    /**
     * Relation avec les cours/matières associés aux profs pour cette classe.
     */
    public function professeurMatieres(): HasMany
    {
        return $this->hasMany(ProfesseurMatiere::class, 'classe_id');
    }

    /**
     * Relation avec l'emploi du temps de la classe.
     */
    public function emploisDuTemps(): HasMany
    {
        return $this->hasMany(EmploiDuTemps::class, 'classe_id');
    }
}
