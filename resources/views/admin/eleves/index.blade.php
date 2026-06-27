@extends('layouts.admin')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-3xl font-bold font-title text-slate-800 tracking-tight">🎓 Registre des Élèves</h1>
            <p class="text-sm text-slate-400 font-medium mt-1">Gérez les profils académiques, les affectations de classe et les informations des tuteurs.</p>
        </div>
        <a href="{{ route('admin.users.create') }}" class="inline-flex items-center justify-center px-5 py-3 bg-indigo-600 hover:bg-indigo-700 text-sm font-semibold rounded-2xl text-white transition-all shadow-md shadow-indigo-600/20 gap-2">
            <span>➕</span> Ajouter un Élève
        </a>
    </div>

    <!-- Filters & Search -->
    <div class="p-6 bg-white border border-slate-100 rounded-3xl shadow-sm">
        <form method="GET" action="{{ route('admin.eleves.index') }}" class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <!-- Recherche -->
            <div>
                <label for="search" class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Rechercher</label>
                <input type="text" name="search" id="search" value="{{ request('search') }}" placeholder="Nom, matricule ou email..." class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl text-sm focus:outline-none focus:border-indigo-500 transition-all">
            </div>

            <!-- Filtre Classe -->
            <div>
                <label for="classe_id" class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Classe</label>
                <select name="classe_id" id="classe_id" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl text-sm focus:outline-none focus:border-indigo-500 transition-all">
                    <option value="">Toutes les classes</option>
                    @foreach($classes as $classe)
                        <option value="{{ $classe->id }}" {{ request('classe_id') == $classe->id ? 'selected' : '' }}>{{ $classe->nom }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Boutons -->
            <div class="flex items-end gap-3">
                <button type="submit" class="flex-1 py-3 bg-slate-900 hover:bg-slate-800 text-white text-sm font-semibold rounded-2xl transition-all">
                    Filtrer
                </button>
                <a href="{{ route('admin.eleves.index') }}" class="px-5 py-3 bg-slate-100 hover:bg-slate-200 text-slate-600 text-sm font-semibold rounded-2xl transition-all">
                    Réinitialiser
                </a>
            </div>
        </form>
    </div>

    <!-- Pupils Table -->
    <div class="bg-white border border-slate-100 rounded-3xl shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full border-collapse text-left">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-100">
                        <th class="px-6 py-4.5 text-xs font-semibold text-slate-400 uppercase tracking-wider">Photo / Élève</th>
                        <th class="px-6 py-4.5 text-xs font-semibold text-slate-400 uppercase tracking-wider">Matricule</th>
                        <th class="px-6 py-4.5 text-xs font-semibold text-slate-400 uppercase tracking-wider">Classe</th>
                        <th class="px-6 py-4.5 text-xs font-semibold text-slate-400 uppercase tracking-wider">Sexe</th>
                        <th class="px-6 py-4.5 text-xs font-semibold text-slate-400 uppercase tracking-wider">Tuteur / Parent</th>
                        <th class="px-6 py-4.5 text-xs font-semibold text-slate-400 uppercase tracking-wider text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($eleves as $eleve)
                        <tr class="hover:bg-slate-50/50 transition-colors">
                            <td class="px-6 py-4 flex items-center gap-3">
                                <div class="w-10 h-10 rounded-xl overflow-hidden bg-indigo-50 border border-slate-200 flex items-center justify-center font-bold text-indigo-700">
                                    @if($eleve->user->photo)
                                        <img src="{{ asset('storage/' . $eleve->user->photo) }}" alt="" class="w-full h-full object-cover">
                                    @else
                                        {{ substr($eleve->user->name, 0, 2) }}
                                    @endif
                                </div>
                                <div>
                                    <div class="text-sm font-semibold text-slate-800">{{ $eleve->user->name }}</div>
                                    <div class="text-xs text-slate-400">{{ $eleve->user->email }}</div>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-sm font-medium text-slate-600">{{ $eleve->matricule }}</td>
                            <td class="px-6 py-4 text-sm font-medium text-slate-600">
                                <span class="px-2.5 py-1 text-xs font-semibold rounded-lg bg-indigo-50 text-indigo-700 border border-indigo-100">
                                    {{ $eleve->classe->nom }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-sm text-slate-600">
                                {{ $eleve->sexe === 'M' ? 'Garçon' : 'Fille' }}
                            </td>
                            <td class="px-6 py-4">
                                @if($eleve->parent)
                                    <div class="text-sm font-medium text-slate-700">{{ $eleve->parent->name }}</div>
                                    <div class="text-xs text-slate-400">{{ $eleve->parent->phone ?? 'Pas de numéro' }}</div>
                                @else
                                    <span class="text-xs text-slate-400 italic">Aucun parent lié</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.eleves.edit', $eleve->id) }}" class="p-2 text-indigo-600 hover:bg-indigo-50 rounded-xl transition-all" title="Modifier le dossier">
                                        ✏️
                                    </a>
                                    <form method="POST" action="{{ route('admin.users.destroy', $eleve->user_id) }}" onsubmit="return confirm('Voulez-vous supprimer définitivement cet élève ainsi que son compte ?');" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-2 text-rose-600 hover:bg-rose-50 rounded-xl transition-all" title="Supprimer">
                                            🗑️
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-sm text-slate-400 italic">Aucun élève trouvé correspondant aux critères.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <!-- Pagination -->
        @if($eleves->hasPages())
            <div class="p-6 bg-slate-50 border-t border-slate-100">
                {{ $eleves->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
