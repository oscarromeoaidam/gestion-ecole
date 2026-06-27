@extends('layouts.admin')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div>
        <h1 class="text-3xl font-bold font-title text-slate-800 tracking-tight">📚 Gestion des Matières</h1>
        <p class="text-sm text-slate-400 font-medium mt-1">Configurez les matières d'enseignement, leurs coefficients de pondération et descriptions.</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Liste des Matières -->
        <div class="lg:col-span-2 bg-white border border-slate-100 rounded-3xl shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full border-collapse text-left">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-100">
                            <th class="px-6 py-4.5 text-xs font-semibold text-slate-400 uppercase tracking-wider">Intitulé de la Matière</th>
                            <th class="px-6 py-4.5 text-xs font-semibold text-slate-400 uppercase tracking-wider">Coefficient</th>
                            <th class="px-6 py-4.5 text-xs font-semibold text-slate-400 uppercase tracking-wider">Description</th>
                            <th class="px-6 py-4.5 text-xs font-semibold text-slate-400 uppercase tracking-wider text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($matieres as $matiere)
                            <tr class="hover:bg-slate-50/50 transition-colors">
                                <td class="px-6 py-4 text-sm font-semibold text-slate-800">{{ $matiere->nom }}</td>
                                <td class="px-6 py-4 text-sm text-slate-600 font-bold">
                                    <span class="px-2.5 py-1 text-xs font-semibold rounded-lg bg-indigo-50 text-indigo-700">
                                        Coef: {{ $matiere->coefficient }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm text-slate-500 truncate max-w-xs">{{ $matiere->description ?? '—' }}</td>
                                <td class="px-6 py-4 text-right">
                                    <form method="POST" action="{{ route('admin.matieres.destroy', $matiere->id) }}" onsubmit="return confirm('Attention ! Supprimer cette matière retirera également toutes les notes associées. Continuer ?');" class="inline">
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
                                <td colspan="4" class="px-6 py-8 text-center text-sm text-slate-400 italic">Aucune matière enregistrée.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($matieres->hasPages())
                <div class="p-6 bg-slate-50 border-t border-slate-100">
                    {{ $matieres->links() }}
                </div>
            @endif
        </div>

        <!-- Formulaire de Création -->
        <div class="p-6 bg-white border border-slate-100 rounded-3xl shadow-sm h-fit">
            <h2 class="text-lg font-bold font-title text-slate-800 border-b border-slate-100 pb-4">➕ Ajouter une Matière</h2>
            
            <form method="POST" action="{{ route('admin.matieres.store') }}" class="mt-6 space-y-4">
                @csrf
                <div>
                    <label for="nom" class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Intitulé de la matière</label>
                    <input type="text" name="nom" id="nom" required placeholder="Ex: Mathématiques" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl text-sm focus:outline-none focus:border-indigo-500 transition-all">
                </div>

                <div>
                    <label for="coefficient" class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Coefficient de pondération</label>
                    <input type="number" name="coefficient" id="coefficient" required min="1" max="10" value="2" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl text-sm focus:outline-none focus:border-indigo-500 transition-all">
                </div>

                <div>
                    <label for="description" class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Description</label>
                    <textarea name="description" id="description" rows="4" placeholder="Description courte..." class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl text-sm focus:outline-none focus:border-indigo-500 transition-all"></textarea>
                </div>

                <button type="submit" class="w-full py-3 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold rounded-2xl transition-all shadow-md shadow-indigo-600/20">
                    Enregistrer la matière
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
