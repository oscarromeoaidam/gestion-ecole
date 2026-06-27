@extends('layouts.admin')

@section('content')
<div class="space-y-6 max-w-4xl">
    <!-- Header -->
    <div>
        <a href="{{ route('admin.users.index') }}" class="text-sm text-indigo-600 hover:text-indigo-800 font-semibold flex items-center gap-1 mb-2">
            ⬅️ Retour à la liste
        </a>
        <h1 class="text-3xl font-bold font-title text-slate-800 tracking-tight">👤 Ajouter un Nouvel Utilisateur</h1>
        <p class="text-sm text-slate-400 font-medium mt-1">Créez des comptes et configurez les rôles (Admin, Professeur, Élève, Parent).</p>
    </div>

    <!-- Formulaire -->
    <div class="p-8 bg-white border border-slate-100 rounded-3xl shadow-sm" x-data="{ role: 'eleve' }">
        <form method="POST" action="{{ route('admin.users.store') }}" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <!-- Informations Générales -->
            <div class="border-b border-slate-100 pb-6">
                <h3 class="text-base font-bold font-title text-slate-800 mb-4">🔑 Informations de Connexion</h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="name" class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Nom complet</label>
                        <input type="text" name="name" id="name" required placeholder="Ex: Jean Dupont" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl text-sm focus:outline-none focus:border-indigo-500 transition-all">
                    </div>

                    <div>
                        <label for="email" class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Adresse Email</label>
                        <input type="email" name="email" id="email" required placeholder="Ex: jean.dupont@gmail.com" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl text-sm focus:outline-none focus:border-indigo-500 transition-all">
                    </div>

                    <div>
                        <label for="password" class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Mot de passe</label>
                        <input type="password" name="password" id="password" required class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl text-sm focus:outline-none focus:border-indigo-500 transition-all">
                    </div>

                    <div>
                        <label for="password_confirmation" class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Confirmer le mot de passe</label>
                        <input type="password" name="password_confirmation" id="password_confirmation" required class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl text-sm focus:outline-none focus:border-indigo-500 transition-all">
                    </div>
                </div>
            </div>

            <!-- Coordonnées et Profil -->
            <div class="border-b border-slate-100 pb-6">
                <h3 class="text-base font-bold font-title text-slate-800 mb-4">📞 Profil & Rôle</h3>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <label for="role" class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Rôle</label>
                        <select name="role" id="role" x-model="role" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl text-sm focus:outline-none focus:border-indigo-500 transition-all font-semibold text-slate-700">
                            <option value="eleve">Élève</option>
                            <option value="professeur">Professeur</option>
                            <option value="parent">Parent</option>
                            <option value="admin">Administrateur</option>
                        </select>
                    </div>

                    <div>
                        <label for="phone" class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Numéro Téléphone</label>
                        <input type="text" name="phone" id="phone" placeholder="+33 6 12 34 56 78" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl text-sm focus:outline-none focus:border-indigo-500 transition-all">
                    </div>

                    <div>
                        <label for="photo" class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Photo de profil</label>
                        <input type="file" name="photo" id="photo" class="w-full text-xs text-slate-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                    </div>
                </div>

                <div class="mt-4">
                    <label for="adresse" class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Adresse postale</label>
                    <input type="text" name="adresse" id="adresse" placeholder="12 Rue des Écoles, Paris" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl text-sm focus:outline-none focus:border-indigo-500 transition-all">
                </div>
            </div>

            <!-- Champs spécifiques pour l'Élève -->
            <div x-show="role === 'eleve'" class="border-b border-slate-100 pb-6 bg-slate-50/50 p-6 rounded-2xl border border-slate-200/40">
                <h3 class="text-base font-bold font-title text-indigo-950 mb-4">🎓 Informations Spécifiques à l'Élève</h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="matricule" class="block text-xs font-semibold text-slate-450 uppercase tracking-wider mb-2">Matricule Unique</label>
                        <input type="text" name="matricule" id="matricule" placeholder="Ex: ELV2026-009" class="w-full px-4 py-3 bg-white border border-slate-200 rounded-2xl text-sm focus:outline-none focus:border-indigo-500 transition-all">
                    </div>

                    <div>
                        <label for="classe_id" class="block text-xs font-semibold text-slate-455 uppercase tracking-wider mb-2">Classe</label>
                        <select name="classe_id" id="classe_id" class="w-full px-4 py-3 bg-white border border-slate-200 rounded-2xl text-sm focus:outline-none focus:border-indigo-500 transition-all">
                            <option value="">Sélectionner la classe</option>
                            @foreach($classes as $classe)
                                <option value="{{ $classe->id }}">{{ $classe->nom }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="date_naissance" class="block text-xs font-semibold text-slate-455 uppercase tracking-wider mb-2">Date de naissance</label>
                        <input type="date" name="date_naissance" id="date_naissance" class="w-full px-4 py-3 bg-white border border-slate-200 rounded-2xl text-sm focus:outline-none focus:border-indigo-500 transition-all">
                    </div>

                    <div>
                        <label for="sexe" class="block text-xs font-semibold text-slate-455 uppercase tracking-wider mb-2">Sexe</label>
                        <select name="sexe" id="sexe" class="w-full px-4 py-3 bg-white border border-slate-200 rounded-2xl text-sm focus:outline-none focus:border-indigo-500 transition-all">
                            <option value="M">Masculin</option>
                            <option value="F">Féminin</option>
                        </select>
                    </div>

                    <div class="md:col-span-2">
                        <label for="parent_id" class="block text-xs font-semibold text-slate-455 uppercase tracking-wider mb-2">Parent / Tuteur Légaux</label>
                        <select name="parent_id" id="parent_id" class="w-full px-4 py-3 bg-white border border-slate-200 rounded-2xl text-sm focus:outline-none focus:border-indigo-500 transition-all">
                            <option value="">Lier à un compte parent existant</option>
                            @foreach($parents as $parent)
                                <option value="{{ $parent->id }}">{{ $parent->name }} ({{ $parent->email }})</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            <!-- Champs spécifiques pour le Professeur -->
            <div x-show="role === 'professeur'" class="border-b border-slate-100 pb-6 bg-slate-50/50 p-6 rounded-2xl border border-slate-200/40">
                <h3 class="text-base font-bold font-title text-indigo-950 mb-4">🧑‍🏫 Informations Spécifiques au Professeur</h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="specialite" class="block text-xs font-semibold text-slate-455 uppercase tracking-wider mb-2">Spécialité (Matière principale)</label>
                        <input type="text" name="specialite" id="specialite" placeholder="Ex: Mathématiques, Sciences Physiques" class="w-full px-4 py-3 bg-white border border-slate-200 rounded-2xl text-sm focus:outline-none focus:border-indigo-500 transition-all">
                    </div>

                    <div>
                        <label for="date_embauche" class="block text-xs font-semibold text-slate-455 uppercase tracking-wider mb-2">Date d'embauche</label>
                        <input type="date" name="date_embauche" id="date_embauche" class="w-full px-4 py-3 bg-white border border-slate-200 rounded-2xl text-sm focus:outline-none focus:border-indigo-500 transition-all">
                    </div>
                </div>
            </div>

            <button type="submit" class="w-full py-4 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold rounded-2xl transition-all shadow-md shadow-indigo-600/20">
                Créer le compte utilisateur
            </button>
        </form>
    </div>
</div>
@endsection
