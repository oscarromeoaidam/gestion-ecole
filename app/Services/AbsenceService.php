<?php

namespace App\Services;

use App\Models\Eleve;
use App\Models\Absence;
use Carbon\Carbon;

class AbsenceService
{
    /**
     * Calcule le total des heures d'absences d'un élève.
     */
    public function getTotalHeures(Eleve $eleve): int
    {
        $absences = Absence::where('eleve_id', $eleve->id)->get();
        $totalHeures = 0;

        foreach ($absences as $absence) {
            $debut = Carbon::parse($absence->heure_debut);
            $fin = Carbon::parse($absence->heure_fin);
            $totalHeures += $fin->diffInHours($debut);
        }

        return $totalHeures;
    }

    /**
     * Calcule le total des heures d'absences non justifiées d'un élève.
     */
    public function getNonJustifiees(Eleve $eleve): int
    {
        $absences = Absence::where('eleve_id', $eleve->id)
            ->where('justifiee', false)
            ->get();

        $totalHeures = 0;

        foreach ($absences as $absence) {
            $debut = Carbon::parse($absence->heure_debut);
            $fin = Carbon::parse($absence->heure_fin);
            $totalHeures += $fin->diffInHours($debut);
        }

        return $totalHeures;
    }
}
