@extends('layouts.admin')

@section('content')
<div class="space-y-8">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold font-title text-slate-800 tracking-tight">Bonjour, Administrateur 👋</h1>
            <p class="text-sm text-slate-400 font-medium mt-1">Voici le résumé de l'activité de l'établissement scolaire pour aujourd'hui.</p>
        </div>
        <div class="px-4 py-2 bg-indigo-50 border border-indigo-100 text-indigo-700 text-sm font-semibold rounded-2xl">
            Année scolaire : {{ now()->format('Y') }}/{{ now()->addYear()->format('Y') }}
        </div>
    </div>

    <!-- Stat Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-6">
        <x-stat-card title="Élèves inscrits" value="{{ $stats['total_eleves'] }}" icon="🎓" color="indigo" />
        <x-stat-card title="Enseignants" value="{{ $stats['total_professeurs'] }}" icon="💼" color="violet" />
        <x-stat-card title="Classes actives" value="{{ $stats['total_classes'] }}" icon="📦" color="emerald" />
        <x-stat-card title="Taux de présence" value="{{ $stats['taux_presence'] }}%" icon="📅" color="amber" />
        <x-stat-card title="Absences totales" value="{{ $stats['total_absences'] }}" icon="⚠️" color="rose" />
    </div>

    <!-- Charts & Announcements -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Chart 1: Élèves par classe (Bar Chart) -->
        <div class="p-6 bg-white border border-slate-100 rounded-3xl shadow-sm lg:col-span-2">
            <h2 class="text-lg font-bold font-title text-slate-800 mb-4">🏫 Effectif par Classe</h2>
            <div class="h-80">
                <canvas id="chartClasses"></canvas>
            </div>
        </div>

        <!-- Chart 2: Répartition par sexe (Doughnut Chart) -->
        <div class="p-6 bg-white border border-slate-100 rounded-3xl shadow-sm">
            <h2 class="text-lg font-bold font-title text-slate-800 mb-4">👥 Répartition Filles/Garçons</h2>
            <div class="h-80 flex items-center justify-center">
                <canvas id="chartSexe"></canvas>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Announcements -->
        <div class="p-6 bg-white border border-slate-100 rounded-3xl shadow-sm lg:col-span-2 space-y-4">
            <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                <h2 class="text-lg font-bold font-title text-slate-800">🔔 Dernières Annonces Scolaires</h2>
                <a href="{{ route('admin.annonces.index') }}" class="text-xs font-bold text-indigo-600 hover:text-indigo-800">Voir toutes</a>
            </div>
            
            <div class="space-y-4 divide-y divide-slate-50">
                @forelse($dernieresAnnonces as $annonce)
                    <div class="pt-4 first:pt-0">
                        <div class="flex items-center justify-between">
                            <span class="px-2.5 py-0.5 text-xs font-semibold rounded-full bg-slate-100 text-slate-600 border border-slate-200">
                                Cible : {{ ucfirst($annonce->destinataire) }}
                            </span>
                            <span class="text-xs text-slate-400">{{ $annonce->created_at->diffForHumans() }}</span>
                        </div>
                        <h3 class="text-base font-semibold text-slate-800 mt-2">{{ $annonce->titre }}</h3>
                        <p class="text-sm text-slate-500 mt-1 line-clamp-2">{{ $annonce->contenu }}</p>
                        <p class="text-xs text-indigo-400 mt-2">Par : {{ $annonce->user->name }}</p>
                    </div>
                @empty
                    <p class="text-sm text-slate-400 py-4">Aucune annonce publiée pour le moment.</p>
                @endforelse
            </div>
        </div>

        <!-- Raccourcis Administratifs -->
        <div class="p-6 bg-slate-900 border border-slate-800 rounded-3xl shadow-sm text-white flex flex-col justify-between">
            <div>
                <h2 class="text-lg font-bold font-title tracking-wide mb-2">⚡ Raccourcis Rapides</h2>
                <p class="text-xs text-slate-400 font-medium">Accédez instantanément aux formulaires d'administration.</p>
            </div>
            
            <div class="mt-6 space-y-3">
                <a href="{{ route('admin.users.create') }}" class="w-full flex items-center justify-center py-3 bg-indigo-600 hover:bg-indigo-700 text-sm font-semibold rounded-2xl transition-all shadow-lg shadow-indigo-600/30">
                    ➕ Ajouter un Utilisateur
                </a>
                <a href="{{ route('admin.emplois-du-temps.index') }}" class="w-full flex items-center justify-center py-3 bg-slate-800 hover:bg-slate-700 text-sm font-semibold rounded-2xl transition-all border border-slate-700">
                    📅 Configurer Emploi du Temps
                </a>
                <a href="{{ route('admin.rapports') }}" class="w-full flex items-center justify-center py-3 bg-slate-800 hover:bg-slate-700 text-sm font-semibold rounded-2xl transition-all border border-slate-700">
                    📑 Consulter les Bulletins
                </a>
            </div>

            <div class="mt-6 text-center text-xs text-slate-500 font-medium border-t border-slate-800/80 pt-4">
                Éco-Manage v1.0.0
            </div>
        </div>
    </div>
</div>

<!-- Scripts de Graphiques -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Chart 1: Bar Chart pour les effectifs de classes
    const ctxClasses = document.getElementById('chartClasses').getContext('2d');
    new Chart(ctxClasses, {
        type: 'bar',
        data: {
            labels: {!! json_encode($labelsClasses) !!},
            datasets: [{
                label: 'Nombre d\'élèves',
                data: {!! json_encode($donneesClasses) !!},
                backgroundColor: 'rgba(79, 70, 229, 0.85)',
                borderColor: 'rgb(79, 70, 229)',
                borderWidth: 1,
                borderRadius: 8
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { stepSize: 1 }
                }
            }
        }
    });

    // Chart 2: Doughnut Chart pour la répartition fille/garçon
    const ctxSexe = document.getElementById('chartSexe').getContext('2d');
    new Chart(ctxSexe, {
        type: 'doughnut',
        data: {
            labels: ['Garçons', 'Filles'],
            datasets: [{
                data: [{{ $garcons }}, {{ $filles }}],
                backgroundColor: [
                    'rgba(14, 165, 233, 0.85)', // Ciel
                    'rgba(244, 63, 94, 0.85)'   // Rose
                ],
                borderColor: [
                    'rgb(14, 165, 233)',
                    'rgb(244, 63, 94)'
                ],
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });
</script>
@endsection
