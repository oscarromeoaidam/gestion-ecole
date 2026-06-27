<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Eleve;
use App\Models\Professeur;
use App\Models\Classe;
use App\Models\Absence;
use App\Models\Annonce;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Affiche le tableau de bord d'administration avec statistiques clés.
     */
    public function index()
    {
        $stats = [
            'total_eleves' => Eleve::count(),
            'total_professeurs' => Professeur::count(),
            'total_classes' => Classe::count(),
            'total_absences' => Absence::count(),
        ];

        // Calcul du taux de présence moyen estimé (ex: 100 - (absences / (élèves * 10)))
        $totalEleves = $stats['total_eleves'];
        if ($totalEleves > 0) {
            $absencesTotal = $stats['total_absences'];
            $tauxPresence = max(0, min(100, 100 - ($absencesTotal / ($totalEleves * 5)) * 100));
        } else {
            $tauxPresence = 100;
        }
        $stats['taux_presence'] = round($tauxPresence, 1);

        // Dernières annonces
        $dernieresAnnonces = Annonce::with('user')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        // Répartition des élèves par classe pour un graphique
        $classes = Classe::withCount('eleves')->get();
        $labelsClasses = $classes->pluck('nom');
        $donneesClasses = $classes->pluck('eleves_count');

        // Répartition par sexe
        $garcons = Eleve::where('sexe', 'M')->count();
        $filles = Eleve::where('sexe', 'F')->count();

        return view('admin.dashboard', compact(
            'stats',
            'dernieresAnnonces',
            'labelsClasses',
            'donneesClasses',
            'garcons',
            'filles'
        ));
    }
}
