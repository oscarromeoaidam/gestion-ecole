@extends('layouts.professeur')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div>
        <h1 class="text-3xl font-bold font-title text-slate-800 tracking-tight">📝 Saisie et Suivi des Notes</h1>
        <p class="text-sm text-slate-400 font-medium mt-1">Sélectionnez la classe et la matière pour enregistrer les évaluations.</p>
    </div>

    <!-- Filtres Classe & Matière -->
    <div class="p-6 bg-white border border-slate-100 rounded-3xl shadow-sm">
        <form method="GET" action="{{ route('professeur.notes.index') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <!-- Classe -->
            <div>
                <label for="classe_id" class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Classe</label>
                <select name="classe_id" id="classe_id" onchange="this.form.submit()" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl text-sm focus:outline-none focus:border-indigo-500 transition-all">
                    @foreach($classes as $c)
                        <option value="{{ $c->id }}" {{ $selectedClasseId == $c->id ? 'selected' : '' }}>{{ $c->nom }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Matière -->
            <div>
                <label for="matiere_id" class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Matière</label>
                <select name="matiere_id" id="matiere_id" onchange="this.form.submit()" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl text-sm focus:outline-none focus:border-indigo-500 transition-all">
                    @foreach($matieres as $m)
                        <option value="{{ $m->id }}" {{ $selectedMatiereId == $m->id ? 'selected' : '' }}>{{ $m->nom }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Trimestre -->
            <div>
                <label for="trimestre" class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Trimestre</label>
                <select name="trimestre" id="trimestre" onchange="this.form.submit()" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl text-sm focus:outline-none focus:border-indigo-500 transition-all">
                    <option value="1" {{ $selectedTrimestre == '1' ? 'selected' : '' }}>Trimestre 1</option>
                    <option value="2" {{ $selectedTrimestre == '2' ? 'selected' : '' }}>Trimestre 2</option>
                    <option value="3" {{ $selectedTrimestre == '3' ? 'selected' : '' }}>Trimestre 3</option>
                </select>
            </div>

            <div class="flex items-end">
                <button type="submit" class="w-full py-3 bg-slate-900 hover:bg-slate-800 text-white text-sm font-semibold rounded-2xl transition-all">
                    Actualiser la liste
                </button>
            </div>
        </form>
    </div>

    @if($selectedClasseId && $selectedMatiereId)
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Liste des élèves & Notes existantes -->
            <div class="lg:col-span-2 bg-white border border-slate-100 rounded-3xl shadow-sm overflow-hidden h-fit">
                <div class="overflow-x-auto">
                    <table class="w-full border-collapse text-left">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-100">
                                <th class="px-6 py-4.5 text-xs font-semibold text-slate-400 uppercase tracking-wider">Élève</th>
                                <th class="px-6 py-4.5 text-xs font-semibold text-slate-400 uppercase tracking-wider">Matricule</th>
                                <th class="px-6 py-4.5 text-xs font-semibold text-slate-400 uppercase tracking-wider">Note (Dernier Devoir)</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($eleves as $eleve)
                                @php
                                    $noteExistante = $notes->get($eleve->id);
                                @endphp
                                <tr class="hover:bg-slate-50/50 transition-colors">
                                    <td class="px-6 py-4 text-sm font-semibold text-slate-800">{{ $eleve->user->name }}</td>
                                    <td class="px-6 py-4 text-sm text-slate-600 font-medium">{{ $eleve->matricule }}</td>
                                    <td class="px-6 py-4">
                                        @if($noteExistante)
                                            <x-note-badge :note="$noteExistante->valeur" />
                                            <span class="text-xs text-slate-400 ml-2">({{ ucfirst($noteExistante->type) }})</span>
                                        @else
                                            <span class="text-xs text-slate-400 italic">Pas de note saisie</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="px-6 py-8 text-center text-sm text-slate-400 italic">Aucun élève affecté à cette classe.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Formulaire de Saisie Rapide -->
            <div class="p-6 bg-white border border-slate-100 rounded-3xl shadow-sm h-fit">
                <h2 class="text-lg font-bold font-title text-slate-800 border-b border-slate-100 pb-4">➕ Enregistrer une Note</h2>
                
                <form method="POST" action="{{ route('professeur.notes.store') }}" class="mt-6 space-y-4">
                    @csrf
                    <input type="hidden" name="matiere_id" value="{{ $selectedMatiereId }}">
                    <input type="hidden" name="trimestre" value="{{ $selectedTrimestre }}">

                    <div>
                        <label for="eleve_id" class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Choisir l'élève</label>
                        <select name="eleve_id" id="eleve_id" required class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl text-sm focus:outline-none focus:border-indigo-500 transition-all">
                            <option value="">Sélectionner</option>
                            @foreach($eleves as $e)
                                <option value="{{ $e->id }}">{{ $e->user->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label for="valeur" class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Note (0 à 20)</label>
                            <input type="number" name="valeur" id="valeur" required step="0.25" min="0" max="20" placeholder="Ex: 15.5" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl text-sm focus:outline-none focus:border-indigo-500 transition-all">
                        </div>
                        <div>
                            <label for="type" class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Type d'évaluation</label>
                            <select name="type" id="type" required class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl text-sm focus:outline-none focus:border-indigo-500 transition-all">
                                <option value="devoir">Devoir</option>
                                <option value="composition">Composition</option>
                                <option value="examen">Examen</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label for="date_evaluation" class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Date d'évaluation</label>
                        <input type="date" name="date_evaluation" id="date_evaluation" required value="{{ now()->format('Y-m-d') }}" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl text-sm focus:outline-none focus:border-indigo-500 transition-all">
                    </div>

                    <div>
                        <label for="commentaire" class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Appréciation / Commentaire</label>
                        <textarea name="commentaire" id="commentaire" rows="3" placeholder="Excellent trimestre..." class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl text-sm focus:outline-none focus:border-indigo-500 transition-all"></textarea>
                    </div>

                    <button type="submit" class="w-full py-3 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold rounded-2xl transition-all shadow-md shadow-indigo-600/20">
                        Enregistrer la note
                    </button>
                </form>
            </div>
        </div>
    @endif
</div>
@endsection
