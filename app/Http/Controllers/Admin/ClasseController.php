<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Classe;
use Illuminate\Http\Request;

class ClasseController extends Controller
{
    /**
     * Liste des classes.
     */
    public function index()
    {
        $classes = Classe::withCount('eleves')->paginate(15);
        return view('admin.classes.index', compact('classes'));
    }

    /**
     * Enregistrer une nouvelle classe.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'nom' => 'required|string|max:255',
            'niveau' => 'required|string|max:255',
            'annee_scolaire' => 'required|string|max:9',
        ]);

        Classe::create($data);

        return redirect()->route('admin.classes.index')
            ->with('success', 'Classe créée avec succès !');
    }

    /**
     * Supprimer une classe.
     */
    public function destroy(Classe $classe)
    {
        $classe->delete();
        return redirect()->route('admin.classes.index')
            ->with('success', 'Classe supprimée avec succès.');
    }
}
