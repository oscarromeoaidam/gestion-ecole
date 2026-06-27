<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Matiere;
use Illuminate\Http\Request;

class MatiereController extends Controller
{
    /**
     * Liste des matières enseignées.
     */
    public function index()
    {
        $matieres = Matiere::paginate(15);
        return view('admin.matieres.index', compact('matieres'));
    }

    /**
     * Enregistrer une matière.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'nom' => 'required|string|max:255',
            'coefficient' => 'required|integer|min:1|max:10',
            'description' => 'nullable|string|max:1000',
        ]);

        Matiere::create($data);

        return redirect()->route('admin.matieres.index')
            ->with('success', 'Matière créée avec succès !');
    }

    /**
     * Supprimer une matière.
     */
    public function destroy(Matiere $matiere)
    {
        $matiere->delete();
        return redirect()->route('admin.matieres.index')
            ->with('success', 'Matière supprimée.');
    }
}
