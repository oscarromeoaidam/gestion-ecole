@props([
    'title',
    'value',
    'icon',
    'color' => 'indigo'
])

@php
    $colors = [
        'indigo' => 'bg-indigo-50 border-indigo-100 text-indigo-700 icon-bg-indigo-200',
        'emerald' => 'bg-emerald-50 border-emerald-100 text-emerald-700 icon-bg-emerald-200',
        'rose' => 'bg-rose-50 border-rose-100 text-rose-700 icon-bg-rose-200',
        'violet' => 'bg-violet-50 border-violet-100 text-violet-700 icon-bg-violet-200',
        'amber' => 'bg-amber-50 border-amber-100 text-amber-700 icon-bg-amber-200'
    ];

    $selectedColor = $colors[$color] ?? $colors['indigo'];
@endphp

<div class="p-6 rounded-3xl border bg-white shadow-sm flex items-center justify-between hover:shadow-md transition-all duration-300">
    <div>
        <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">{{ $title }}</p>
        <h3 class="text-3xl font-bold font-title text-slate-800 mt-2">{{ $value }}</h3>
    </div>
    <div class="w-12 h-12 rounded-2xl flex items-center justify-center text-2xl shadow-inner {{ $selectedColor }}">
        {{ $icon }}
    </div>
</div>
