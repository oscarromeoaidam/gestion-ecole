<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Note extends Model
{
    protected $fillable = [
        'eleve_id',
        'matiere_id',
        'professeur_id',
        'valeur',
        'type',
        'trimestre',
        'commentaire',
        'date_evaluation'
    ];

    protected $casts = [
        'valeur' => 'float',
        'date_evaluation' => 'date',
    ];

    /**
     * Élève évalué.
     */
    public function eleve(): BelongsTo
    {
        return $this->belongsTo(Eleve::class, 'eleve_id');
    }

    /**
     * Matière de la note.
     */
    public function matiere(): BelongsTo
    {
        return $this->belongsTo(Matiere::class, 'matiere_id');
    }

    /**
     * Professeur ayant attribué la note.
     */
    public function professeur(): BelongsTo
    {
        return $this->belongsTo(Professeur::class, 'professeur_id');
    }
}
