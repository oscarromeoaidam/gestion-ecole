@extends('layouts.admin')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div>
        <h1 class="text-3xl font-bold font-title text-slate-800 tracking-tight">🔔 Communications & Annonces</h1>
        <p class="text-sm text-slate-400 font-medium mt-1">Publiez des annonces ciblées destinées aux professeurs, aux élèves, aux parents, ou à tous.</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Historique des annonces -->
        <div class="lg:col-span-2 bg-white border border-slate-100 rounded-3xl shadow-sm overflow-hidden p-6 space-y-4">
            <h2 class="text-lg font-bold font-title text-slate-800 border-b border-slate-50 pb-4">📋 Annonces Publiées</h2>
            
            <div class="space-y-4 divide-y divide-slate-100">
                @forelse($annonces as $annonce)
                    <div class="pt-4 first:pt-0">
                        <div class="flex items-center justify-between">
                            <span class="px-2.5 py-0.5 text-xs font-semibold rounded-full bg-indigo-50 border border-indigo-150 text-indigo-700">
                                Cible : {{ ucfirst($annonce->destinataire) }}
                            </span>
                            <div class="flex items-center gap-3">
                                <span class="text-xs text-slate-400">{{ $annonce->created_at->format('d/m/Y H:i') }}</span>
                                <form method="POST" action="{{ route('admin.annonces.destroy', $annonce->id) }}" onsubmit="return confirm('Retirer définitivement cette annonce ?');" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs text-rose-600 hover:underline">Retirer</button>
                                </form>
                            </div>
                        </div>
                        <h3 class="text-base font-bold text-slate-800 mt-2">{{ $annonce->titre }}</h3>
                        <p class="text-sm text-slate-550 mt-1 leading-relaxed">{{ $annonce->contenu }}</p>
                        <p class="text-xs text-slate-400 mt-2">Par : {{ $annonce->user->name }}</p>
                    </div>
                @empty
                    <p class="text-sm text-slate-450 italic py-4">Aucune annonce publiée à ce jour.</p>
                @endforelse
            </div>
            
            @if($annonces->hasPages())
                <div class="pt-4 border-t border-slate-50">
                    {{ $annonces->links() }}
                </div>
            @endif
        </div>

        <!-- Formulaire de Publication -->
        <div class="p-6 bg-white border border-slate-100 rounded-3xl shadow-sm h-fit">
            <h2 class="text-lg font-bold font-title text-slate-800 border-b border-slate-100 pb-4">➕ Publier une Info</h2>
            
            <form method="POST" action="{{ route('admin.annonces.store') }}" class="mt-6 space-y-4">
                @csrf
                <div>
                    <label for="titre" class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Titre de l'annonce</label>
                    <input type="text" name="titre" id="titre" required placeholder="Ex: Réunion de rentrée scolaire" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl text-sm focus:outline-none focus:border-indigo-500 transition-all font-medium">
                </div>

                <div>
                    <label for="destinataire" class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Destinataires</label>
                    <select name="destinataire" id="destinataire" required class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl text-sm focus:outline-none focus:border-indigo-500 transition-all font-semibold text-slate-700">
                        <option value="tous">Tous (Public)</option>
                        <option value="professeurs">Professeurs uniquement</option>
                        <option value="eleves">Élèves uniquement</option>
                        <option value="parents">Parents uniquement</option>
                    </select>
                </div>

                <div>
                    <label for="contenu" class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Contenu du message</label>
                    <textarea name="contenu" id="contenu" rows="6" required placeholder="Saisissez les détails de l'annonce..." class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl text-sm focus:outline-none focus:border-indigo-500 transition-all leading-relaxed"></textarea>
                </div>

                <button type="submit" class="w-full py-3 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold rounded-2xl transition-all shadow-md shadow-indigo-600/20">
                    Publier l'annonce
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
