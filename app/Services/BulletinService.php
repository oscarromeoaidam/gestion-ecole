<?php

namespace App\Services;

use App\Models\Eleve;
use App\Models\Matiere;
use App\Models\Note;
use App\Models\Classe;
use App\Models\Absence;
use Barryvdh\DomPDF\Facade\Pdf;

class BulletinService
{
    protected NoteService $noteService;
    protected AbsenceService $absenceService;

    public function __construct(NoteService $noteService, AbsenceService $absenceService)
    {
        $this->noteService = $noteService;
        $this->absenceService = $absenceService;
    }

    /**
     * Génère l'instance PDF du bulletin trimestriel d'un élève.
     */
    public function genererPDF(Eleve $eleve, int $trimestre)
    {
        $classe = $eleve->classe;
        $matieres = Matiere::all();
        
        $detailsMatieres = [];
        $tousLesElevesDeLaClasse = Eleve::where('classe_id', $classe->id)->get();

        foreach ($matieres as $matiere) {
            $moyenneMatiere = $this->noteService->calculerMoyenneMatiere($eleve, $matiere, $trimestre);
            
            // Calcul de la moyenne de la classe dans cette matière
            $sommeMoyennesClasse = 0;
            $nombreElevesAvecNotes = 0;
            
            foreach ($tousLesElevesDeLaClasse as $camarade) {
                $moyenneCamarade = $this->noteService->calculerMoyenneMatiere($camarade, $matiere, $trimestre);
                if ($moyenneCamarade !== null) {
                    $sommeMoyennesClasse += $moyenneCamarade;
                    $nombreElevesAvecNotes++;
                }
            }
            
            $moyenneClasse = $nombreElevesAvecNotes > 0 
                ? round($sommeMoyennesClasse / $nombreElevesAvecNotes, 2) 
                : null;

            // Appréciation automatique en fonction de la moyenne de la matière
            $appreciation = 'Non évalué';
            if ($moyenneMatiere !== null) {
                if ($moyenneMatiere >= 16) $appreciation = 'Excellent travail';
                elseif ($moyenneMatiere >= 14) $appreciation = 'Très bon trimestre';
                elseif ($moyenneMatiere >= 12) $appreciation = 'Bon travail';
                elseif ($moyenneMatiere >= 10) $appreciation = 'Travail convenable';
                else $appreciation = 'Trimestre insuffisant, doit se ressaisir';
            }

            $detailsMatieres[] = [
                'matiere' => $matiere->nom,
                'coefficient' => $matiere->coefficient,
                'moyenne_eleve' => $moyenneMatiere,
                'moyenne_classe' => $moyenneClasse,
                'appreciation' => $appreciation
            ];
        }

        // Calcul des statistiques globales
        $moyenneGenerale = $this->noteService->calculerMoyenne($eleve, $trimestre);
        $rang = $this->noteService->getRangDansClasse($eleve, $trimestre);
        $mention = $this->noteService->getMentionByMoyenne($moyenneGenerale);
        
        $absencesJustifiees = Absence::where('eleve_id', $eleve->id)->where('justifiee', true)->count();
        $absencesNonJustifiees = Absence::where('eleve_id', $eleve->id)->where('justifiee', false)->count();

        $data = [
            'eleve' => $eleve,
            'classe' => $classe,
            'trimestre' => $trimestre,
            'detailsMatieres' => $detailsMatieres,
            'moyenneGenerale' => $moyenneGenerale,
            'rang' => $rang,
            'mention' => $mention,
            'absencesJustifiees' => $absencesJustifiees,
            'absencesNonJustifiees' => $absencesNonJustifiees,
            'anneeScolaire' => $classe->annee_scolaire,
            'dateGeneration' => now()->format('d/m/Y')
        ];

        // Charger la vue Blade et générer le PDF
        return Pdf::loadView('bulletins.pdf', $data);
    }
}
