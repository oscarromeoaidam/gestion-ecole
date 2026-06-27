<?php

namespace App\Http\Controllers\Eleve;

use App\Http\Controllers\Controller;
use App\Models\Eleve;
use App\Models\Note;
use App\Models\Absence;
use App\Models\EmploiDuTemps;
use App\Models\Annonce;
use App\Services\NoteService;
use App\Services\AbsenceService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NoteController extends Controller
{
    protected NoteService $noteService;
    protected AbsenceService $absenceService;

    public function __construct(NoteService $noteService, AbsenceService $absenceService)
    {
        $this->noteService = $noteService;
        $this->absenceService = $absenceService;
    }

    /**
     * Dashboard de l'élève (statistiques + annonces + emploi du temps).
     */
    public function dashboard(Request $request)
    {
        $user = Auth::user();
        $eleve = null;

        if ($user->role === 'eleve') {
            $eleve = $user->eleve;
        } elseif ($user->role === 'parent') {
            // Pour le parent, on prend le premier enfant disponible pour le dashboard
            $eleve = $user->enfants()->first();
        }

        if (!$eleve) {
            abort(403, "Profil élève non trouvé.");
        }

        $trimestre = $request->input('trimestre', 1);

        $stats = [
            'moyenne_generale' => $this->noteService->calculerMoyenne($eleve, $trimestre),
            'rang' => $this->noteService->getRangDansClasse($eleve, $trimestre),
            'total_absences' => $this->absenceService->getTotalHeures($eleve),
            'absences_non_justifiees' => $this->absenceService->getNonJustifiees($eleve)
        ];

        // Annonces pertinentes
        $annonces = Annonce::whereIn('destinataire', ['tous', 'eleves'])
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        // Emploi du temps de la classe de l'élève
        $cours = EmploiDuTemps::with(['matiere', 'professeur.user'])
            ->where('classe_id', $eleve->classe_id)
            ->get();

        $emploiDuTemps = [
            'Lundi' => [], 'Mardi' => [], 'Mercredi' => [], 
            'Jeudi' => [], 'Vendredi' => [], 'Samedi' => []
        ];

        foreach ($cours as $c) {
            $emploiDuTemps[$c->jour][] = $c;
        }

        return view('eleve.dashboard', compact('eleve', 'stats', 'annonces', 'emploiDuTemps', 'trimestre'));
    }

    /**
     * Voir les notes de l'élève.
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $eleve = $user->role === 'eleve' ? $user->eleve : $user->enfants()->first();

        if (!$eleve) {
            abort(403, "Profil élève non trouvé.");
        }

        $trimestre = $request->input('trimestre', 1);

        // Notes obtenues par l'élève groupées par matière
        $notes = Note::with('matiere')
            ->where('eleve_id', $eleve->id)
            ->where('trimestre', $trimestre)
            ->get()
            ->groupBy('matiere_id');

        return view('eleve.notes.index', compact('eleve', 'notes', 'trimestre'));
    }
}
