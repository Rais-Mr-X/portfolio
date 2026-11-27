@props(['libelle', 'numero' => null])

{{-- Petite puce étiquetée (nœud de circuit) : étapes, compétences, légendes. --}}
<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-2.5 rounded-lg border border-bleu-200 bg-white px-3 py-1.5 font-mono text-[11px] font-semibold tracking-wider text-bleu-800 uppercase shadow-sm dark:border-bleu-800 dark:bg-bleu-950 dark:text-bleu-100']) }}>
    <span class="led"></span>
    @if ($numero)
        <span class="text-or-600 dark:text-or-300">{{ $numero }}</span>
    @endif
    {{ $libelle }}
</span>
