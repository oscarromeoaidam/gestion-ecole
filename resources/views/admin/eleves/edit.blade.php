@extends('layouts.admin')

@section('content')
<div class="space-y-6 max-w-2xl">
    <!-- Header -->
    <div>
        <a href="{{ route('admin.eleves.index') }}" class="text-sm text-indigo-600 hover:text-indigo-800 font-semibold flex items-center gap-1 mb-2">
            ⬅️ Retour au registre
        </a>
        <h1 class="text-3xl font-bold font-title text-slate-800 tracking-tight">✏️ Modifier le Dossier Élève</h1>
        <p class="text-sm text-slate-400 font-medium mt-1">Modifiez les informations d'affectation scolaire pour l'élève {{ $eleve->user->name }}.</p>
    </div>

    <!-- Formulaire d'édition -->
    <div class="p-8 bg-white border border-slate-100 rounded-3xl shadow-sm">
        <form method="POST" action="{{ route('admin.eleves.update', $eleve->id) }}" class="space-y-6">
            @csrf
            @method('PUT')

            <div>
                <label for="matricule" class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Matricule de l'élève</label>
                <input type="text" name="matricule" id="matricule" required value="{{ old('matricule', $eleve->matricule) }}" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl text-sm focus:outline-none focus:border-indigo-500 transition-all font-medium">
            </div>

            <div>
                <label for="classe_id" class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Classe d'affectation</label>
                <select name="classe_id" id="classe_id" required class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl text-sm focus:outline-none focus:border-indigo-500 transition-all text-slate-700 font-semibold">
                    @foreach($classes as $classe)
                        <option value="{{ $classe->id }}" {{ $eleve->classe_id == $classe->id ? 'selected' : '' }}>{{ $classe->nom }} ({{ $classe->niveau }})</option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div>
                    <label for="date_naissance" class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Date de naissance</label>
                    <input type="date" name="date_naissance" id="date_naissance" required value="{{ old('date_naissance', $eleve->date_naissance->format('Y-m-d')) }}" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl text-sm focus:outline-none focus:border-indigo-500 transition-all">
                </div>

                <div>
                    <label for="sexe" class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Sexe</label>
                    <select name="sexe" id="sexe" required class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl text-sm focus:outline-none focus:border-indigo-500 transition-all font-semibold text-slate-700">
                        <option value="M" {{ $eleve->sexe == 'M' ? 'selected' : '' }}>Masculin</option>
                        <option value="F" {{ $eleve->sexe == 'F' ? 'selected' : '' }}>Féminin</option>
                    </select>
                </div>
            </div>

            <div>
                <label for="parent_id" class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Compte Parent Associé</label>
                <select name="parent_id" id="parent_id" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl text-sm focus:outline-none focus:border-indigo-500 transition-all text-slate-700">
                    <option value="">Aucun parent lié</option>
                    @foreach($parents as $parent)
                        <option value="{{ $parent->id }}" {{ $eleve->parent_id == $parent->id ? 'selected' : '' }}>{{ $parent->name }} ({{ $parent->email }})</option>
                    @endforeach
                </select>
            </div>

            <button type="submit" class="w-full py-4 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold rounded-2xl transition-all shadow-md shadow-indigo-600/20">
                Enregistrer les Modifications
            </button>
        </form>
    </div>
</div>
@endsection
