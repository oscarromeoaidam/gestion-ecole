<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EmploiDuTemps;
use App\Models\Classe;
use App\Models\Matiere;
use App\Models\Professeur;
use Illuminate\Http\Request;

class EmploiDuTempsController extends Controller
{
    /**
     * Voir la grille d'emplois du temps d'une classe.
     */
    public function index(Request $request)
    {
        $classes = Classe::all();
        $matieres = Matiere::all();
        $professeurs = Professeur::with('user')->get();

        $selectedClasseId = $request->input('classe_id', $classes->first()?->id);
        
        $emplois = EmploiDuTemps::with(['matiere', 'professeur.user'])
            ->where('classe_id', $selectedClasseId)
            ->get();

        // Organiser les cours par jour de la semaine
        $planning = [
            'Lundi' => [], 'Mardi' => [], 'Mercredi' => [], 
            'Jeudi' => [], 'Vendredi' => [], 'Samedi' => []
        ];

        foreach ($emplois as $emploi) {
            $planning[$emploi->jour][] = $emploi;
        }

        return view('admin.emplois-du-temps.index', compact(
            'classes',
            'matieres',
            'professeurs',
            'selectedClasseId',
            'planning'
        ));
    }

    /**
     * Enregistrer un créneau horaire de cours.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'classe_id' => 'required|exists:classes,id',
            'matiere_id' => 'required|exists:matieres,id',
            'professeur_id' => 'required|exists:professeurs,id',
            'jour' => 'required|in:Lundi,Mardi,Mercredi,Jeudi,Vendredi,Samedi',
            'heure_debut' => 'required|date_format:H:i',
            'heure_fin' => 'required|date_format:H:i|after:heure_debut',
            'salle' => 'nullable|string|max:100',
        ]);

        EmploiDuTemps::create($data);

        return redirect()->route('admin.emplois-du-temps.index', ['classe_id' => $request->classe_id])
            ->with('success', 'Créneau horaire ajouté avec succès !');
    }

    /**
     * Retirer un créneau d'emploi du temps.
     */
    public function destroy(EmploiDuTemps $emplois_du_temp)
    {
        $classeId = $emplois_du_temp->classe_id;
        $emplois_du_temp->delete();

        return redirect()->route('admin.emplois-du-temps.index', ['classe_id' => $classeId])
            ->with('success', 'Créneau supprimé de l\'emploi du temps.');
    }
}
