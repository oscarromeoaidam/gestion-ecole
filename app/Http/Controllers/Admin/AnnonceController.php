<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Annonce;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AnnonceController extends Controller
{
    /**
     * Liste des annonces.
     */
    public function index()
    {
        $annonces = Annonce::with('user')->orderBy('created_at', 'desc')->paginate(15);
        return view('admin.annonces.index', compact('annonces'));
    }

    /**
     * Enregistrer une annonce.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'titre' => 'required|string|max:255',
            'contenu' => 'required|string',
            'destinataire' => 'required|in:tous,professeurs,eleves,parents',
        ]);

        $data['user_id'] = Auth::id();

        Annonce::create($data);

        return redirect()->route('admin.annonces.index')
            ->with('success', 'Annonce publiée avec succès !');
    }

    /**
     * Supprimer une annonce.
     */
    public function destroy(Annonce $annonce)
    {
        $annonce->delete();
        return redirect()->route('admin.annonces.index')
            ->with('success', 'Annonce supprimée.');
    }
}
