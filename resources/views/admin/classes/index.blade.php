@extends('layouts.admin')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div>
        <h1 class="text-3xl font-bold font-title text-slate-800 tracking-tight">📦 Gestion des Classes</h1>
        <p class="text-sm text-slate-400 font-medium mt-1">Créez et supprimez les divisions de l'établissement scolaire et suivez leurs effectifs.</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Liste des Classes -->
        <div class="lg:col-span-2 bg-white border border-slate-100 rounded-3xl shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full border-collapse text-left">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-100">
                            <th class="px-6 py-4.5 text-xs font-semibold text-slate-400 uppercase tracking-wider">Nom de la Classe</th>
                            <th class="px-6 py-4.5 text-xs font-semibold text-slate-400 uppercase tracking-wider">Niveau</th>
                            <th class="px-6 py-4.5 text-xs font-semibold text-slate-400 uppercase tracking-wider">Année Scolaire</th>
                            <th class="px-6 py-4.5 text-xs font-semibold text-slate-400 uppercase tracking-wider">Élèves inscrits</th>
                            <th class="px-6 py-4.5 text-xs font-semibold text-slate-400 uppercase tracking-wider text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($classes as $classe)
                            <tr class="hover:bg-slate-50/50 transition-colors">
                                <td class="px-6 py-4 text-sm font-semibold text-slate-800">{{ $classe->nom }}</td>
                                <td class="px-6 py-4 text-sm text-slate-600">{{ $classe->niveau }}</td>
                                <td class="px-6 py-4 text-sm text-slate-600">{{ $classe->annee_scolaire }}</td>
                                <td class="px-6 py-4 text-sm text-slate-600">
                                    <span class="px-2.5 py-1 text-xs font-semibold rounded-lg bg-indigo-50 text-indigo-700">
                                        {{ $classe->eleves_count }} élève(s)
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <form method="POST" action="{{ route('admin.classes.destroy', $classe->id) }}" onsubmit="return confirm('Attention ! La suppression de cette classe supprimera également tous les élèves qui y sont affectés. Continuer ?');" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-2 text-rose-600 hover:bg-rose-50 rounded-xl transition-all" title="Supprimer">
                                            🗑️
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-8 text-center text-sm text-slate-400 italic">Aucune classe n'a été créée pour le moment.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($classes->hasPages())
                <div class="p-6 bg-slate-50 border-t border-slate-100">
                    {{ $classes->links() }}
                </div>
            @endif
        </div>

        <!-- Formulaire de Création -->
        <div class="p-6 bg-white border border-slate-100 rounded-3xl shadow-sm h-fit">
            <h2 class="text-lg font-bold font-title text-slate-800 border-b border-slate-100 pb-4">➕ Créer une nouvelle Classe</h2>
            
            <form method="POST" action="{{ route('admin.classes.store') }}" class="mt-6 space-y-4">
                @csrf
                <div>
                    <label for="nom" class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Nom de la classe</label>
                    <input type="text" name="nom" id="nom" required placeholder="Ex: 3ème A" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl text-sm focus:outline-none focus:border-indigo-500 transition-all">
                </div>

                <div>
                    <label for="niveau" class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Niveau</label>
                    <input type="text" name="niveau" id="niveau" required placeholder="Ex: 3ème" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl text-sm focus:outline-none focus:border-indigo-500 transition-all">
                </div>

                <div>
                    <label for="annee_scolaire" class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Année Scolaire</label>
                    <input type="text" name="annee_scolaire" id="annee_scolaire" required value="2025-2026" placeholder="Ex: 2025-2026" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl text-sm focus:outline-none focus:border-indigo-500 transition-all">
                </div>

                <button type="submit" class="w-full py-3 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold rounded-2xl transition-all shadow-md shadow-indigo-600/20">
                    Enregistrer la classe
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
