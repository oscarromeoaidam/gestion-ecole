<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProfesseurMatiere extends Model
{
    protected $table = 'professeur_matiere';

    protected $fillable = [
        'professeur_id',
        'matiere_id',
        'classe_id'
    ];

    /**
     * Professeur associé.
     */
    public function professeur(): BelongsTo
    {
        return $this->belongsTo(Professeur::class, 'professeur_id');
    }

    /**
     * Matière enseignée.
     */
    public function matiere(): BelongsTo
    {
        return $this->belongsTo(Matiere::class, 'matiere_id');
    }

    /**
     * Classe concernée.
     */
    public function classe(): BelongsTo
    {
        return $this->belongsTo(Classe::class, 'classe_id');
    }
}
