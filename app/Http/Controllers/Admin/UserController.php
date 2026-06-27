<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UserRequest;
use App\Models\User;
use App\Models\Classe;
use App\Models\Eleve;
use App\Models\Professeur;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class UserController extends Controller
{
    /**
     * Liste des utilisateurs paginée.
     */
    public function index(Request $request)
    {
        $query = User::query();

        // Filtrer par rôle ou par recherche de nom/email
        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }
        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%');
            });
        }

        $users = $query->orderBy('name', 'asc')->paginate(15);
        return view('admin.users.index', compact('users'));
    }

    /**
     * Formulaire de création.
     */
    public function create()
    {
        $classes = Classe::all();
        $parents = User::where('role', 'parent')->get();
        return view('admin.users.create', compact('classes', 'parents'));
    }

    /**
     * Enregistrer un nouvel utilisateur.
     */
    public function store(UserRequest $request)
    {
        $data = $request->validated();
        $data['password'] = Hash::make($data['password']);

        // Upload de la photo si fournie
        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('photos_profil', 'public');
        }

        $user = User::create($data);

        // Si le rôle est élève, créer la relation profil élève
        if ($user->role === 'eleve') {
            $request->validate([
                'classe_id' => 'required|exists:classes,id',
                'matricule' => 'required|string|unique:eleves,matricule',
                'date_naissance' => 'required|date',
                'sexe' => 'required|in:M,F',
                'parent_id' => 'nullable|exists:users,id',
            ]);

            Eleve::create([
                'user_id' => $user->id,
                'classe_id' => $request->classe_id,
                'matricule' => $request->matricule,
                'date_naissance' => $request->date_naissance,
                'sexe' => $request->sexe,
                'parent_id' => $request->parent_id,
            ]);
        }

        // Si le rôle est professeur, créer la relation profil professeur
        if ($user->role === 'professeur') {
            $request->validate([
                'specialite' => 'required|string',
                'date_embauche' => 'required|date',
            ]);

            Professeur::create([
                'user_id' => $user->id,
                'specialite' => $request->specialite,
                'date_embauche' => $request->date_embauche,
            ]);
        }

        return redirect()->route('admin.users.index')
            ->with('success', 'Utilisateur créé avec succès !');
    }

    /**
     * Supprimer un utilisateur.
     */
    public function destroy(User $user)
    {
        // Supprimer la photo s'il y en a une
        if ($user->photo) {
            Storage::disk('public')->delete($user->photo);
        }

        $user->delete();

        return redirect()->route('admin.users.index')
            ->with('success', 'Utilisateur supprimé avec succès.');
    }
}
