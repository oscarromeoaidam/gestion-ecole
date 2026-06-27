@extends('layouts.admin')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div>
        <h1 class="text-3xl font-bold font-title text-slate-800 tracking-tight">📅 Emplois du Temps</h1>
        <p class="text-sm text-slate-400 font-medium mt-1">Configurez le planning hebdomadaire des cours par classe.</p>
    </div>

    <!-- Sélecteur de classe -->
    <div class="p-6 bg-white border border-slate-100 rounded-3xl shadow-sm">
        <form method="GET" action="{{ route('admin.emplois-du-temps.index') }}" class="flex items-center gap-4">
            <div class="flex-1 max-w-xs">
                <label for="classe_select" class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Choisir une classe</label>
                <select name="classe_id" id="classe_select" onchange="this.form.submit()" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl text-sm focus:outline-none focus:border-indigo-500 transition-all">
                    @foreach($classes as $c)
                        <option value="{{ $c->id }}" {{ $selectedClasseId == $c->id ? 'selected' : '' }}>{{ $c->nom }}</option>
                    @endforeach
                </select>
            </div>
        </form>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Grille Hebdomadaire (Lundi - Samedi) -->
        <div class="lg:col-span-2 space-y-4">
            @foreach($planning as $jour => $cours)
                <div class="p-6 bg-white border border-slate-100 rounded-3xl shadow-sm space-y-4">
                    <h3 class="text-base font-bold font-title text-slate-800 border-b border-slate-50 pb-2 flex items-center justify-between">
                        <span>📅 {{ $jour }}</span>
                        <span class="text-xs font-semibold text-slate-400">{{ count($cours) }} cours programmé(s)</span>
                    </h3>
                    
                    @if(count($cours) > 0)
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            @foreach($cours as $c)
                                <div class="p-4 rounded-2xl bg-indigo-50/50 border border-indigo-100/50 flex flex-col justify-between hover:shadow-sm transition-all relative group">
                                    <div>
                                        <div class="text-sm font-bold text-indigo-950 font-title">{{ $c->matiere->nom }}</div>
                                        <div class="text-xs font-medium text-slate-400 mt-1">🕒 {{ substr($c->heure_debut, 0, 5) }} - {{ substr($c->heure_fin, 0, 5) }}</div>
                                        <div class="text-xs text-slate-500 mt-2">🧑‍🏫 Prof : {{ $c->professeur->user->name }}</div>
                                        @if($c->salle)
                                            <div class="text-xs font-semibold text-indigo-700 mt-1">🚪 Salle : {{ $c->salle }}</div>
                                        @endif
                                    </div>
                                    <form method="POST" action="{{ route('admin.emplois-du-temps.destroy', $c->id) }}" onsubmit="return confirm('Retirer ce cours de l\'emploi du temps ?');" class="absolute top-2 right-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-1.5 text-rose-600 hover:bg-rose-50 rounded-lg transition-all text-xs" title="Retirer">
                                            ❌
                                        </button>
                                    </form>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-sm text-slate-400 italic">Aucun cours planifié pour le {{ strtolower($jour) }}.</p>
                    @endif
                </div>
            @endforeach
        </div>

        <!-- Formulaire de Planification -->
        <div class="p-6 bg-white border border-slate-100 rounded-3xl shadow-sm h-fit">
            <h2 class="text-lg font-bold font-title text-slate-800 border-b border-slate-100 pb-4">➕ Planifier un Cours</h2>
            
            <form method="POST" action="{{ route('admin.emplois-du-temps.store') }}" class="mt-6 space-y-4">
                @csrf
                <input type="hidden" name="classe_id" value="{{ $selectedClasseId }}">

                <div>
                    <label for="matiere_id" class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Matière</label>
                    <select name="matiere_id" id="matiere_id" required class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl text-sm focus:outline-none focus:border-indigo-500 transition-all">
                        <option value="">Sélectionner la matière</option>
                        @foreach($matieres as $m)
                            <option value="{{ $m->id }}">{{ $m->nom }} (Coef: {{ $m->coefficient }})</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="professeur_id" class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Professeur</label>
                    <select name="professeur_id" id="professeur_id" required class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl text-sm focus:outline-none focus:border-indigo-500 transition-all">
                        <option value="">Sélectionner le professeur</option>
                        @foreach($professeurs as $p)
                            <option value="{{ $p->id }}">{{ $p->user->name }} ({{ $p->specialite }})</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="jour" class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Jour de la semaine</label>
                    <select name="jour" id="jour" required class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl text-sm focus:outline-none focus:border-indigo-500 transition-all">
                        <option value="Lundi">Lundi</option>
                        <option value="Mardi">Mardi</option>
                        <option value="Mercredi">Mercredi</option>
                        <option value="Jeudi">Jeudi</option>
                        <option value="Vendredi">Vendredi</option>
                        <option value="Samedi">Samedi</option>
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label for="heure_debut" class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Début</label>
                        <input type="text" name="heure_debut" id="heure_debut" required placeholder="08:00" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl text-sm focus:outline-none focus:border-indigo-500 transition-all">
                    </div>
                    <div>
                        <label for="heure_fin" class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Fin</label>
                        <input type="text" name="heure_fin" id="heure_fin" required placeholder="10:00" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl text-sm focus:outline-none focus:border-indigo-500 transition-all">
                    </div>
                </div>

                <div>
                    <label for="salle" class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Salle de classe</label>
                    <input type="text" name="salle" id="salle" placeholder="Ex: Salle A1" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl text-sm focus:outline-none focus:border-indigo-500 transition-all">
                </div>

                <button type="submit" class="w-full py-3 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold rounded-2xl transition-all shadow-md shadow-indigo-600/20">
                    Planifier ce cours
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
