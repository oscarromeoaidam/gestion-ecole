<?php

namespace App\Http\Controllers\Professeur;

use App\Http\Controllers\Controller;
use App\Http\Requests\AbsenceRequest;
use App\Models\Absence;
use App\Models\Classe;
use App\Models\Eleve;
use App\Notifications\AbsenceSignaleeNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AbsenceController extends Controller
{
    /**
     * Formulaire de saisie d'absence.
     */
    public function create(Request $request)
    {
        $professeur = Auth::user()->professeur;

        if (!$professeur) {
            abort(403, "Profil professeur introuvable.");
        }

        // Récupérer les classes du professeur
        $classes = $professeur->professeurMatieres()->with('classe')->get()->pluck('classe')->unique('id');

        $selectedClasseId = $request->input('classe_id', $classes->first()?->id);
        $eleves = [];

        if ($selectedClasseId) {
            $eleves = Eleve::where('classe_id', $selectedClasseId)->with('user')->get();
        }

        return view('professeur.absences.create', compact('classes', 'selectedClasseId', 'eleves'));
    }

    /**
     * Enregistrer l'absence et notifier le parent.
     */
    public function store(AbsenceRequest $request)
    {
        $professeur = Auth::user()->professeur;

        if (!$professeur) {
            return redirect()->back()->with('error', 'Action non autorisée.');
        }

        $validatedData = $request->validated();
        $validatedData['professeur_id'] = $professeur->id;
        $validatedData['justifiee'] = $request->has('justifiee') ? (bool)$request->justifiee : false;

        $absence = Absence::create($validatedData);

        // Récupérer le parent de l'élève pour lui envoyer un email
        $eleve = Eleve::with('parent')->find($validatedData['eleve_id']);
        if ($eleve && $eleve->parent) {
            $eleve->parent->notify(new AbsenceSignaleeNotification($absence));
        }

        return redirect()->route('professeur.absences.create', ['classe_id' => $eleve->classe_id])
            ->with('success', 'Absence enregistrée avec succès. Le parent a été notifié par email !');
    }
}
