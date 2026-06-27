<?php

namespace App\Services;

use App\Models\Eleve;
use App\Models\Matiere;
use App\Models\Note;

class NoteService
{
    /**
     * Calcule la moyenne d'un élève dans une matière pour un trimestre donné.
     */
    public function calculerMoyenneMatiere(Eleve $eleve, Matiere $matiere, int $trimestre): ?float
    {
        $notes = Note::where('eleve_id', $eleve->id)
            ->where('matiere_id', $matiere->id)
            ->where('trimestre', (string)$trimestre)
            ->get();

        if ($notes->isEmpty()) {
            return null;
        }

        // Nous pouvons différencier les types de notes, par exemple :
        // Les devoirs coefficient 1, examens coefficient 2 ou simple moyenne arithmétique.
        // Ici, faisons une moyenne simple pour rester propre, ou pondérée par le type :
        $somme = 0;
        $totalCoeff = 0;

        foreach ($notes as $note) {
            $coeff = $note->type === 'examen' ? 2 : 1;
            $somme += $note->valeur * $coeff;
            $totalCoeff += $coeff;
        }

        return $totalCoeff > 0 ? round($somme / $totalCoeff, 2) : 0.0;
    }

    /**
     * Calcule la moyenne générale pondérée (par coefficient de matière) pour un trimestre.
     */
    public function calculerMoyenne(Eleve $eleve, int $trimestre): float
    {
        $matieres = Matiere::all();
        $sommeMoyennesPonderees = 0;
        $totalCoefficients = 0;
        $aDesNotes = false;

        foreach ($matieres as $matiere) {
            $moyenneMatiere = $this->calculerMoyenneMatiere($eleve, $matiere, $trimestre);

            if ($moyenneMatiere !== null) {
                $sommeMoyennesPonderees += $moyenneMatiere * $matiere->coefficient;
                $totalCoefficients += $matiere->coefficient;
                $aDesNotes = true;
            }
        }

        return $aDesNotes && $totalCoefficients > 0 
            ? round($sommeMoyennesPonderees / $totalCoefficients, 2) 
            : 0.0;
    }

    /**
     * Calcule la moyenne générale annuelle de l'élève (moyenne des 3 trimestres).
     */
    public function calculerMoyenneGenerale(Eleve $eleve): float
    {
        $sommeTrimestres = 0;
        $trimestresActifs = 0;

        for ($trimestre = 1; $trimestre <= 3; $trimestre++) {
            $moyenne = $this->calculerMoyenne($eleve, $trimestre);
            // On ne compte le trimestre que s'il y a des notes
            if ($this->eleveADesNotesPourTrimestre($eleve, $trimestre)) {
                $sommeTrimestres += $moyenne;
                $trimestresActifs++;
            }
        }

        return $trimestresActifs > 0 ? round($sommeTrimestres / $trimestresActifs, 2) : 0.0;
    }

    /**
     * Détermine si un élève a des notes enregistrées pour un trimestre donné.
     */
    private function eleveADesNotesPourTrimestre(Eleve $eleve, int $trimestre): bool
    {
        return Note::where('eleve_id', $eleve->id)
            ->where('trimestre', (string)$trimestre)
            ->exists();
    }

    /**
     * Retourne la mention correspondant à une moyenne donnée.
     */
    public function getMentionByMoyenne(float $moyenne): string
    {
        if ($moyenne >= 16) {
            return 'Très Bien';
        } elseif ($moyenne >= 14) {
            return 'Bien';
        } elseif ($moyenne >= 12) {
            return 'Assez Bien';
        } elseif ($moyenne >= 10) {
            return 'Passable';
        } else {
            return 'Insuffisant';
        }
    }

    /**
     * Calcule le rang d'un élève dans sa classe pour un trimestre donné.
     */
    public function getRangDansClasse(Eleve $eleve, int $trimestre): int
    {
        // Récupérer tous les élèves de la même classe
        $camarades = Eleve::where('classe_id', $eleve->classe_id)->get();
        
        $moyennes = [];
        foreach ($camarades as $camarade) {
            $moyennes[$camarade->id] = $this->calculerMoyenne($camarade, $trimestre);
        }

        // Trier les moyennes du plus grand au plus petit
        arsort($moyennes);

        $rang = 1;
        foreach ($moyennes as $id => $moyenne) {
            if ($id == $eleve->id) {
                return $rang;
            }
            $rang++;
        }

        return 1;
    }
}
