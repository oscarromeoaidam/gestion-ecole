@extends('layouts.admin')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div>
        <h1 class="text-3xl font-bold font-title text-slate-800 tracking-tight">📑 Rapports & Bulletins Trimestriels</h1>
        <p class="text-sm text-slate-400 font-medium mt-1">Générez les synthèses de moyennes de classes, examinez les rangs et téléchargez les bulletins PDF officiels.</p>
    </div>

    <!-- Selectors -->
    <div class="p-6 bg-white border border-slate-100 rounded-3xl shadow-sm">
        <form method="GET" action="{{ route('admin.rapports') }}" class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <!-- Classe -->
            <div>
                <label for="classe_id" class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Classe</label>
                <select name="classe_id" id="classe_id" onchange="this.form.submit()" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl text-sm focus:outline-none focus:border-indigo-500 transition-all font-semibold text-slate-700">
                    @foreach($classes as $c)
                        <option value="{{ $c->id }}" {{ $selectedClasseId == $c->id ? 'selected' : '' }}>{{ $c->nom }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Trimestre -->
            <div>
                <label for="trimestre" class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Trimestre</label>
                <select name="trimestre" id="trimestre" onchange="this.form.submit()" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl text-sm focus:outline-none focus:border-indigo-500 transition-all font-semibold text-slate-700">
                    <option value="1" {{ $selectedTrimestre == 1 ? 'selected' : '' }}>Trimestre 1</option>
                    <option value="2" {{ $selectedTrimestre == 2 ? 'selected' : '' }}>Trimestre 2</option>
                    <option value="3" {{ $selectedTrimestre == 3 ? 'selected' : '' }}>Trimestre 3</option>
                </select>
            </div>

            <div class="flex items-end">
                <button type="submit" class="w-full py-3 bg-slate-900 hover:bg-slate-800 text-white text-sm font-semibold rounded-2xl transition-all">
                    Générer le rapport
                </button>
            </div>
        </form>
    </div>

    @if($selectedClasseId)
        <!-- Statistiques de classe -->
        <div class="p-6 bg-white border border-slate-100 rounded-3xl shadow-sm flex items-center justify-between">
            <div>
                <h3 class="text-sm font-bold font-title text-slate-400 uppercase">Moyenne Générale de la Classe</h3>
                <p class="text-3xl font-bold font-title text-indigo-750 mt-1">{{ number_format($moyenneDeClasse, 2) }}/20</p>
            </div>
            <div class="text-xs text-slate-400 font-semibold">
                Trimestre {{ $selectedTrimestre }} • {{ count($eleves) }} Élèves Évalués
            </div>
        </div>

        <!-- Tableau des Élèves de la classe -->
        <div class="bg-white border border-slate-100 rounded-3xl shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full border-collapse text-left">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-100">
                            <th class="px-6 py-4.5 text-xs font-semibold text-slate-400 uppercase tracking-wider">Rang</th>
                            <th class="px-6 py-4.5 text-xs font-semibold text-slate-400 uppercase tracking-wider">Élève</th>
                            <th class="px-6 py-4.5 text-xs font-semibold text-slate-400 uppercase tracking-wider">Matricule</th>
                            <th class="px-6 py-4.5 text-xs font-semibold text-slate-400 uppercase tracking-wider">Moyenne Générale</th>
                            <th class="px-6 py-4.5 text-xs font-semibold text-slate-400 uppercase tracking-wider">Mention</th>
                            <th class="px-6 py-4.5 text-xs font-semibold text-slate-400 uppercase tracking-wider text-right">Bulletin</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($eleves as $row)
                            <tr class="hover:bg-slate-50/50 transition-colors">
                                <td class="px-6 py-4 text-sm font-bold text-slate-800">
                                    <span class="inline-flex items-center justify-center w-7 h-7 rounded-full text-xs font-bold {{ $row['rang'] == 1 ? 'bg-amber-100 text-amber-800 border border-amber-200' : 'bg-slate-100 text-slate-600' }}">
                                        #{{ $row['rang'] }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm font-semibold text-slate-800">{{ $row['eleve']->user->name }}</td>
                                <td class="px-6 py-4 text-sm text-slate-550">{{ $row['eleve']->matricule }}</td>
                                <td class="px-6 py-4">
                                    <x-note-badge :note="$row['moyenne']" />
                                </td>
                                <td class="px-6 py-4 text-sm font-medium text-slate-600">{{ $row['mention'] }}</td>
                                <td class="px-6 py-4 text-right">
                                    @php
                                        // On utilise le préfixe du parent si besoin mais ici c'est l'admin donc on peut créer une route de téléchargement dédiée ou passer par la route élève
                                    @endphp
                                    <a href="{{ route('eleve.bulletin.telecharger', ['trimestre' => $selectedTrimestre]) }}?eleve_id={{ $row['eleve']->id }}" class="text-xs font-semibold text-indigo-600 hover:text-indigo-800 hover:underline">
                                        📥 Télécharger (PDF)
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-8 text-center text-sm text-slate-400 italic">Aucun élève trouvé.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endif
</div>
@endsection
