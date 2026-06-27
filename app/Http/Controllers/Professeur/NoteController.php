<?php

namespace App\Http\Controllers\Professeur;

use App\Http\Controllers\Controller;
use App\Http\Requests\NoteRequest;
use App\Models\Note;
use App\Models\Classe;
use App\Models\Matiere;
use App\Models\Eleve;
use App\Models\Professeur;
use App\Notifications\NoteAjouteeNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NoteController extends Controller
{
    /**
     * Saisie et liste des notes pour les classes du prof.
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $professeur = $user->professeur;

        if (!$professeur) {
            abort(403, "Profil professeur introuvable.");
        }

        // Récupérer les classes et matières associées à ce professeur
        $affectations = $professeur->professeurMatieres()->with(['classe', 'matiere'])->get();

        $classes = $affectations->pluck('classe')->unique('id');
        $matieres = $affectations->pluck('matiere')->unique('id');

        $selectedClasseId = $request->input('classe_id', $classes->first()?->id);
        $selectedMatiereId = $request->input('matiere_id', $matieres->first()?->id);
        $selectedTrimestre = $request->input('trimestre', '1');

        $eleves = [];
        $notes = [];

        if ($selectedClasseId && $selectedMatiereId) {
            $eleves = Eleve::where('classe_id', $selectedClasseId)->with('user')->get();
            $notes = Note::where('matiere_id', $selectedMatiereId)
                ->where('trimestre', $selectedTrimestre)
                ->whereIn('eleve_id', $eleves->pluck('id'))
                ->get()
                ->keyBy('eleve_id');
        }

        return view('professeur.notes.index', compact(
            'classes',
            'matieres',
            'selectedClasseId',
            'selectedMatiereId',
            'selectedTrimestre',
            'eleves',
            'notes'
        ));
    }

    /**
     * Enregistrer ou mettre à jour une note.
     */
    public function store(NoteRequest $request)
    {
        $professeur = Auth::user()->professeur;

        if (!$professeur) {
            return redirect()->back()->with('error', 'Action non autorisée.');
        }

        $validatedData = $request->validated();
        $validatedData['professeur_id'] = $professeur->id;

        // Chercher si une note existe déjà pour cet élève, cette matière, ce type d'évaluation et ce trimestre
        $note = Note::updateOrCreate(
            [
                'eleve_id' => $validatedData['eleve_id'],
                'matiere_id' => $validatedData['matiere_id'],
                'type' => $validatedData['type'],
                'trimestre' => $validatedData['trimestre'],
            ],
            $validatedData
        );

        // Envoyer la notification par mail à l'élève
        $eleve = Eleve::find($validatedData['eleve_id']);
        if ($eleve && $eleve->user) {
            $eleve->user->notify(new NoteAjouteeNotification($note));
        }

        return redirect()->route('professeur.notes.index', [
            'classe_id' => $eleve->classe_id,
            'matiere_id' => $validatedData['matiere_id'],
            'trimestre' => $validatedData['trimestre']
        ])->with('success', 'Note enregistrée avec succès, et élève notifié !');
    }
}
