@extends('layouts.professeur')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div>
        <h1 class="text-3xl font-bold font-title text-slate-800 tracking-tight">⚠️ Signaler une Absence</h1>
        <p class="text-sm text-slate-400 font-medium mt-1">Sélectionnez la classe pour déclarer l'absence d'un élève pendant votre cours.</p>
    </div>

    <!-- Filtre Classe -->
    <div class="p-6 bg-white border border-slate-100 rounded-3xl shadow-sm">
        <form method="GET" action="{{ route('professeur.absences.create') }}" class="flex items-center gap-4">
            <div class="flex-1 max-w-xs">
                <label for="classe_id" class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Choisir une classe</label>
                <select name="classe_id" id="classe_id" onchange="this.form.submit()" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl text-sm focus:outline-none focus:border-indigo-500 transition-all">
                    @foreach($classes as $c)
                        <option value="{{ $c->id }}" {{ $selectedClasseId == $c->id ? 'selected' : '' }}>{{ $c->nom }}</option>
                    @endforeach
                </select>
            </div>
        </form>
    </div>

    @if($selectedClasseId)
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Renseignements Élèves de la classe -->
            <div class="lg:col-span-2 bg-white border border-slate-100 rounded-3xl shadow-sm p-6">
                <h2 class="text-lg font-bold font-title text-slate-800 border-b border-slate-50 pb-4">📋 Liste des élèves de la classe</h2>
                <div class="mt-4 space-y-2 max-h-96 overflow-y-auto pr-2">
                    @foreach($eleves as $e)
                        <div class="flex items-center justify-between p-3.5 bg-slate-50 rounded-2xl border border-slate-100">
                            <div>
                                <span class="text-sm font-semibold text-slate-800">{{ $e->user->name }}</span>
                                <span class="text-xs text-slate-400 block mt-0.5">Matricule : {{ $e->matricule }}</span>
                            </div>
                            <span class="text-xs font-semibold px-2 py-0.5 rounded-lg bg-indigo-50 text-indigo-700">En classe</span>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Formulaire de signalement -->
            <div class="p-6 bg-white border border-slate-100 rounded-3xl shadow-sm h-fit">
                <h2 class="text-lg font-bold font-title text-slate-800 border-b border-slate-100 pb-4">📝 Déclarer une Absence</h2>
                
                <form method="POST" action="{{ route('professeur.absences.store') }}" class="mt-6 space-y-4">
                    @csrf
                    
                    <div>
                        <label for="eleve_id" class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Choisir l'élève absent</label>
                        <select name="eleve_id" id="eleve_id" required class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl text-sm focus:outline-none focus:border-indigo-500 transition-all">
                            <option value="">Sélectionner l'élève</option>
                            @foreach($eleves as $e)
                                <option value="{{ $e->id }}">{{ $e->user->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="date_absence" class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Date de l'absence</label>
                        <input type="date" name="date_absence" id="date_absence" required value="{{ now()->format('Y-m-d') }}" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl text-sm focus:outline-none focus:border-indigo-500 transition-all">
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label for="heure_debut" class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Heure Début</label>
                            <input type="text" name="heure_debut" id="heure_debut" required placeholder="08:00" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl text-sm focus:outline-none focus:border-indigo-500 transition-all">
                        </div>
                        <div>
                            <label for="heure_fin" class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Heure Fin</label>
                            <input type="text" name="heure_fin" id="heure_fin" required placeholder="10:00" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl text-sm focus:outline-none focus:border-indigo-500 transition-all">
                        </div>
                    </div>

                    <div>
                        <label for="motif" class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Motif (si connu)</label>
                        <textarea name="motif" id="motif" rows="3" placeholder="Ex: Raison de santé..." class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl text-sm focus:outline-none focus:border-indigo-500 transition-all"></textarea>
                    </div>

                    <button type="submit" class="w-full py-3 bg-rose-600 hover:bg-rose-700 text-white text-sm font-semibold rounded-2xl transition-all shadow-md shadow-rose-600/20">
                        Signaler l'Absence
                    </button>
                </form>
            </div>
        </div>
    @endif
</div>
@endsection
