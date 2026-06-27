@extends('layouts.eleve')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-3xl font-bold font-title text-slate-800 tracking-tight">📝 Relevé des Notes</h1>
            <p class="text-sm text-slate-400 font-medium mt-1">Consultez le détail de vos notes par matière pour ce trimestre.</p>
        </div>
        
        @php
            $rolePrefix = Auth::user()->role === 'parent' ? 'parent' : 'eleve';
        @endphp

        <form method="GET" action="{{ route($rolePrefix . '.notes.index') }}" class="flex items-center gap-2">
            <select name="trimestre" onchange="this.form.submit()" class="px-4 py-2 bg-white border border-slate-200 rounded-xl text-sm focus:outline-none font-semibold text-slate-700">
                <option value="1" {{ $trimestre == 1 ? 'selected' : '' }}>Trimestre 1</option>
                <option value="2" {{ $trimestre == 2 ? 'selected' : '' }}>Trimestre 2</option>
                <option value="3" {{ $trimestre == 3 ? 'selected' : '' }}>Trimestre 3</option>
            </select>
        </form>
    </div>

    <!-- Notes par Matière -->
    <div class="space-y-6">
        @forelse($notes as $matiereId => $notesMatiere)
            @php
                $matiere = $notesMatiere->first()->matiere;
            @endphp
            <div class="p-6 bg-white border border-slate-100 rounded-3xl shadow-sm space-y-4">
                <!-- Subject Header -->
                <div class="flex items-center justify-between border-b border-slate-50 pb-3">
                    <div>
                        <h3 class="text-base font-bold font-title text-slate-800">{{ $matiere->nom }}</h3>
                        <p class="text-xs text-slate-450 mt-0.5">Coefficient : {{ $matiere->coefficient }}</p>
                    </div>
                </div>

                <!-- Notes Details List -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 mt-2">
                    @foreach($notesMatiere as $note)
                        <div class="p-4 bg-slate-50 rounded-2xl border border-slate-100/50 flex flex-col justify-between">
                            <div>
                                <div class="flex items-center justify-between">
                                    <span class="text-xs font-semibold px-2 py-0.5 rounded bg-indigo-50 border border-indigo-100 text-indigo-700 uppercase">{{ $note->type }}</span>
                                    <span class="text-[10px] text-slate-400 font-medium">{{ $note->date_evaluation->format('d/m/Y') }}</span>
                                </div>
                                @if($note->commentaire)
                                    <p class="text-xs text-slate-500 italic mt-3 leading-relaxed">« {{ $note->commentaire }} »</p>
                                @endif
                            </div>
                            <div class="mt-4 flex items-center justify-between border-t border-slate-100 pt-3">
                                <span class="text-[10px] text-slate-400">Évalué par : {{ $note->professeur->user->name }}</span>
                                <x-note-badge :note="$note->valeur" />
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @empty
            <div class="p-8 bg-white border border-slate-150 rounded-3xl shadow-sm text-center text-slate-400 italic">
                Aucune note n'a été saisie pour ce trimestre.
            </div>
        @endforelse
    </div>
</div>
@endsection
