@extends('layouts.admin')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-3xl font-bold font-title text-slate-800 tracking-tight">👥 Annuaire des Utilisateurs</h1>
            <p class="text-sm text-slate-400 font-medium mt-1">Consultez, recherchez et gérez les comptes de tous les intervenants (élèves, profs, parents, admins).</p>
        </div>
        <a href="{{ route('admin.users.create') }}" class="inline-flex items-center justify-center px-5 py-3 bg-indigo-600 hover:bg-indigo-700 text-sm font-semibold rounded-2xl text-white transition-all shadow-md shadow-indigo-600/20 gap-2">
            <span>➕</span> Créer un Utilisateur
        </a>
    </div>

    <!-- Filters & Search -->
    <div class="p-6 bg-white border border-slate-100 rounded-3xl shadow-sm">
        <form method="GET" action="{{ route('admin.users.index') }}" class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <!-- Recherche -->
            <div>
                <label for="search" class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Rechercher</label>
                <input type="text" name="search" id="search" value="{{ request('search') }}" placeholder="Nom complet ou email..." class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl text-sm focus:outline-none focus:border-indigo-500 transition-all">
            </div>

            <!-- Filtre Role -->
            <div>
                <label for="role" class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Filtrer par Rôle</label>
                <select name="role" id="role" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl text-sm focus:outline-none focus:border-indigo-500 transition-all text-slate-700">
                    <option value="">Tous les rôles</option>
                    <option value="admin" {{ request('role') == 'admin' ? 'selected' : '' }}>Administrateurs</option>
                    <option value="professeur" {{ request('role') == 'professeur' ? 'selected' : '' }}>Professeurs</option>
                    <option value="eleve" {{ request('role') == 'eleve' ? 'selected' : '' }}>Élèves</option>
                    <option value="parent" {{ request('role') == 'parent' ? 'selected' : '' }}>Parents</option>
                </select>
            </div>

            <!-- Boutons -->
            <div class="flex items-end gap-3">
                <button type="submit" class="flex-1 py-3 bg-slate-900 hover:bg-slate-800 text-white text-sm font-semibold rounded-2xl transition-all">
                    Filtrer
                </button>
                <a href="{{ route('admin.users.index') }}" class="px-5 py-3 bg-slate-100 hover:bg-slate-200 text-slate-600 text-sm font-semibold rounded-2xl transition-all">
                    Réinitialiser
                </a>
            </div>
        </form>
    </div>

    <!-- Users Table -->
    <div class="bg-white border border-slate-100 rounded-3xl shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full border-collapse text-left">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-100">
                        <th class="px-6 py-4.5 text-xs font-semibold text-slate-400 uppercase tracking-wider">Utilisateur</th>
                        <th class="px-6 py-4.5 text-xs font-semibold text-slate-400 uppercase tracking-wider">Rôle</th>
                        <th class="px-6 py-4.5 text-xs font-semibold text-slate-400 uppercase tracking-wider">Téléphone</th>
                        <th class="px-6 py-4.5 text-xs font-semibold text-slate-400 uppercase tracking-wider">Adresse</th>
                        <th class="px-6 py-4.5 text-xs font-semibold text-slate-400 uppercase tracking-wider text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($users as $user)
                        <tr class="hover:bg-slate-50/50 transition-colors">
                            <td class="px-6 py-4 flex items-center gap-3">
                                <div class="w-10 h-10 rounded-xl overflow-hidden bg-indigo-50 border border-slate-200 flex items-center justify-center font-bold text-indigo-700">
                                    @if($user->photo)
                                        <img src="{{ asset('storage/' . $user->photo) }}" alt="" class="w-full h-full object-cover">
                                    @else
                                        {{ substr($user->name, 0, 2) }}
                                    @endif
                                </div>
                                <div>
                                    <div class="text-sm font-semibold text-slate-800">{{ $user->name }}</div>
                                    <div class="text-xs text-slate-400">{{ $user->email }}</div>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-sm text-slate-600">
                                @php
                                    $rolesStyles = [
                                        'admin' => 'bg-rose-50 text-rose-700 border-rose-100',
                                        'professeur' => 'bg-violet-50 text-violet-700 border-violet-100',
                                        'eleve' => 'bg-indigo-50 text-indigo-700 border-indigo-100',
                                        'parent' => 'bg-emerald-50 text-emerald-700 border-emerald-100'
                                    ];
                                    $style = $rolesStyles[$user->role] ?? 'bg-slate-50 text-slate-700 border-slate-100';
                                @endphp
                                <span class="px-2.5 py-1 text-xs font-semibold rounded-lg border {{ $style }}">
                                    {{ ucfirst($user->role) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-sm text-slate-600">{{ $user->phone ?? '—' }}</td>
                            <td class="px-6 py-4 text-sm text-slate-600 truncate max-w-xs">{{ $user->adresse ?? '—' }}</td>
                            <td class="px-6 py-4 text-right">
                                @if($user->id !== Auth::id())
                                    <form method="POST" action="{{ route('admin.users.destroy', $user->id) }}" onsubmit="return confirm('Attention ! La suppression de cet utilisateur supprimera définitivement tous ses enregistrements liés. Continuer ?');" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-2 text-rose-600 hover:bg-rose-50 rounded-xl transition-all" title="Supprimer">
                                            🗑️
                                        </button>
                                    </form>
                                @else
                                    <span class="text-xs text-slate-400 italic">Compte actif</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center text-sm text-slate-400 italic">Aucun utilisateur trouvé.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($users->hasPages())
            <div class="p-6 bg-slate-50 border-t border-slate-100">
                {{ $users->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
