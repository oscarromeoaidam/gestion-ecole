<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Matiere extends Model
{
    protected $fillable = ['nom', 'coefficient', 'description'];

    /**
     * Relation avec les affectations de professeurs.
     */
    public function professeurMatieres(): HasMany
    {
        return $this->hasMany(ProfesseurMatiere::class, 'matiere_id');
    }

    /**
     * Relation avec les notes obtenues dans cette matière.
     */
    public function notes(): HasMany
    {
        return $this->hasMany(Note::class, 'matiere_id');
    }

    /**
     * Relation avec les créneaux d'emploi du temps de cette matière.
     */
    public function emploisDuTemps(): HasMany
    {
        return $this->hasMany(EmploiDuTemps::class, 'matiere_id');
    }
}
