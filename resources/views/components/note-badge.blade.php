@props([
    'note'
])

@php
    $valeur = (float) $note;
    if ($valeur >= 14) {
        // Très Bien / Bien -> Vert
        $bg = 'bg-emerald-50 text-emerald-700 border-emerald-200';
    } elseif ($valeur >= 10) {
        // Passable -> Bleu / Jaune
        $bg = 'bg-indigo-50 text-indigo-700 border-indigo-200';
    } else {
        // Échec -> Rouge
        $bg = 'bg-rose-50 text-rose-700 border-rose-200';
    }
@endphp

<span class="px-3 py-1 text-sm font-semibold rounded-full border {{ $bg }}">
    {{ number_format($valeur, 2) }}/20
</span>
