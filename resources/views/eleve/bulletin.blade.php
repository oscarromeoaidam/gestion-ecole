@extends('layouts.eleve')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-3xl font-bold font-title text-slate-800 tracking-tight">📑 Bulletins Trimestriels</h1>
            <p class="text-sm text-slate-400 font-medium mt-1">Consultez et téléchargez votre bulletin scolaire officiel signé par la direction.</p>
        </div>
        
        @php
            $rolePrefix = Auth::user()->role === 'parent' ? 'parent' : 'eleve';
        @endphp

        <form method="GET" action="{{ route($rolePrefix . '.bulletin.index') }}" class="flex items-center gap-2">
            <select name="trimestre" onchange="this.form.submit()" class="px-4 py-2 bg-white border border-slate-200 rounded-xl text-sm focus:outline-none font-semibold text-slate-700">
                <option value="1" {{ $trimestre == 1 ? 'selected' : '' }}>Trimestre 1</option>
                <option value="2" {{ $trimestre == 2 ? 'selected' : '' }}>Trimestre 2</option>
                <option value="3" {{ $trimestre == 3 ? 'selected' : '' }}>Trimestre 3</option>
            </select>
        </form>
    </div>

    <!-- Bulletin preview card -->
    <div class="p-8 bg-white border border-slate-100 rounded-3xl shadow-sm space-y-6 max-w-3xl">
        <div class="flex items-center justify-between border-b border-slate-100 pb-6">
            <div>
                <span class="text-xs font-bold text-indigo-500 uppercase tracking-widest">Aperçu du Document</span>
                <h3 class="text-xl font-bold font-title text-slate-800 mt-1">Bulletin du Trimestre {{ $trimestre }}</h3>
                <p class="text-xs text-slate-400 mt-1">Établi pour l'élève {{ $eleve->user->name }} - Année : {{ $eleve->classe->annee_scolaire }}</p>
            </div>
            
            <a href="{{ route($rolePrefix . '.bulletin.telecharger', ['trimestre' => $trimestre]) }}" class="inline-flex items-center justify-center px-5 py-3.5 bg-indigo-600 hover:bg-indigo-700 text-sm font-semibold rounded-2xl text-white transition-all shadow-md shadow-indigo-600/20 gap-2">
                📥 Télécharger le PDF Officiel
            </a>
        </div>

        <div class="p-6 bg-slate-50 border border-slate-200/50 rounded-2xl flex flex-col sm:flex-row gap-6 items-center justify-between">
            <div class="space-y-1">
                <p class="text-xs text-slate-400 font-semibold uppercase">Informations Académiques</p>
                <p class="text-sm font-bold text-slate-800">Classe : {{ $eleve->classe->nom }}</p>
                <p class="text-xs text-slate-500">Matricule élève : {{ $eleve->matricule }}</p>
            </div>
            <div class="border-t sm:border-t-0 sm:border-l border-slate-200 sm:pl-6 pt-4 sm:pt-0 w-full sm:w-auto">
                <p class="text-xs text-slate-400 font-semibold uppercase">Généré le</p>
                <p class="text-sm font-bold text-slate-800">{{ now()->format('d/m/Y') }}</p>
                <p class="text-xs text-slate-500">Par l'Administration scolaire</p>
            </div>
        </div>

        <div class="rounded-2xl border border-rose-200/50 bg-rose-50/20 p-4 text-xs text-slate-500 leading-relaxed">
            📢 <strong>Note aux parents :</strong> Ce document fait foi de relevé trimestriel officiel. En cas de contestation d'une note ou d'une heure d'absence constatée, veuillez vous rapprocher de la direction d'ici 15 jours.
        </div>
    </div>
</div>
@endsection
