<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Eleve;
use App\Models\Classe;
use App\Models\User;
use App\Http\Requests\EleveRequest;
use Illuminate\Http\Request;

class EleveController extends Controller
{
    /**
     * Liste complète des élèves de l'école.
     */
    public function index(Request $request)
    {
        $query = Eleve::with(['user', 'classe', 'parent']);

        if ($request->filled('classe_id')) {
            $query->where('classe_id', $request->classe_id);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('user', function($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                  ->orWhere('email', 'like', '%' . $search . '%');
            })->orWhere('matricule', 'like', '%' . $search . '%');
        }

        $eleves = $query->paginate(15);
        $classes = Classe::all();

        return view('admin.eleves.index', compact('eleves', 'classes'));
    }

    /**
     * Formulaire d'édition de profil.
     */
    public function edit(Eleve $eleve)
    {
        $classes = Classe::all();
        $parents = User::where('role', 'parent')->get();
        return view('admin.eleves.edit', compact('eleve', 'classes', 'parents'));
    }

    /**
     * Mettre à jour l'élève.
     */
    public function update(EleveRequest $request, Eleve $eleve)
    {
        $eleve->update($request->validated());

        return redirect()->route('admin.eleves.index')
            ->with('success', 'Dossier de l\'élève mis à jour avec succès.');
    }
}
