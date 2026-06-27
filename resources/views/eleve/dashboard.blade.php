@extends('layouts.eleve')

@section('content')
<div class="space-y-8">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-3xl font-bold font-title text-slate-800 tracking-tight">Bonjour, {{ $eleve->user->name }} 👋</h1>
            <p class="text-sm text-slate-400 font-medium mt-1">Espace personnel - Classe de {{ $eleve->classe->nom }}</p>
        </div>
        <form method="GET" action="{{ route(Auth::user()->role === 'parent' ? 'parent.dashboard' : 'eleve.dashboard') }}" class="flex items-center gap-2">
            <select name="trimestre" onchange="this.form.submit()" class="px-4 py-2 bg-white border border-slate-200 rounded-xl text-sm focus:outline-none font-semibold text-slate-700">
                <option value="1" {{ $trimestre == 1 ? 'selected' : '' }}>Trimestre 1</option>
                <option value="2" {{ $trimestre == 2 ? 'selected' : '' }}>Trimestre 2</option>
                <option value="3" {{ $trimestre == 3 ? 'selected' : '' }}>Trimestre 3</option>
            </select>
        </form>
    </div>

    <!-- Stat Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <x-stat-card title="Moyenne générale" value="{{ number_format($stats['moyenne_generale'], 2) }}/20" icon="📝" color="indigo" />
        <x-stat-card title="Rang dans la classe" value="{{ $stats['rang'] }}{{ $stats['rang'] == 1 ? 'er' : 'ème' }}" icon="🏆" color="emerald" />
        <x-stat-card title="Absences totales (h)" value="{{ $stats['total_absences'] }}h" icon="📅" color="amber" />
        <x-stat-card title="Heures non justifiées" value="{{ $stats['absences_non_justifiees'] }}h" icon="⚠️" color="rose" />
    </div>

    <!-- Annonces & Planning -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Weekly schedule -->
        <div class="lg:col-span-2 space-y-4">
            <h2 class="text-lg font-bold font-title text-slate-800 flex items-center gap-2">
                <span>📅 Emploi du Temps de la Semaine</span>
            </h2>
            
            <div class="space-y-4 max-h-[600px] overflow-y-auto pr-2">
                @foreach($emploiDuTemps as $jour => $cours)
                    <div class="p-5 bg-white border border-slate-100 rounded-3xl shadow-sm">
                        <h3 class="text-sm font-bold font-title text-slate-800 border-b border-slate-50 pb-2 mb-3">📅 {{ $jour }}</h3>
                        
                        @if(count($cours) > 0)
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                @foreach($cours as $c)
                                    <div class="p-3.5 rounded-xl bg-indigo-50/30 border border-indigo-100/30 flex flex-col justify-between">
                                        <div>
                                            <div class="text-sm font-bold text-slate-850 font-title">{{ $c->matiere->nom }}</div>
                                            <div class="text-xs text-indigo-500 font-semibold mt-1">🕒 {{ substr($c->heure_debut, 0, 5) }} - {{ substr($c->heure_fin, 0, 5) }}</div>
                                            <div class="text-xs text-slate-400 mt-2">Prof : {{ $c->professeur->user->name }}</div>
                                            @if($c->salle)
                                                <div class="text-xs text-slate-400">Salle : {{ $c->salle }}</div>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <p class="text-xs text-slate-400 italic">Pas de cours programmé.</p>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Announcements -->
        <div class="p-6 bg-white border border-slate-100 rounded-3xl shadow-sm space-y-4 h-fit">
            <h2 class="text-lg font-bold font-title text-slate-800 border-b border-slate-50 pb-4">🔔 Infos Établissement</h2>
            
            <div class="space-y-4 divide-y divide-slate-100">
                @forelse($annonces as $annonce)
                    <div class="pt-4 first:pt-0">
                        <span class="text-[10px] text-slate-400 block">{{ $annonce->created_at->format('d/m/Y') }}</span>
                        <h4 class="text-sm font-semibold text-slate-800 mt-1">{{ $annonce->titre }}</h4>
                        <p class="text-xs text-slate-500 mt-1 line-clamp-3 leading-relaxed">{{ $annonce->contenu }}</p>
                    </div>
                @empty
                    <p class="text-xs text-slate-400 italic py-4">Aucune annonce publiée récemment.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
