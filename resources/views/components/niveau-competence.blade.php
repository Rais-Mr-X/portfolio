@props(['niveau', 'avecLibelle' => true])

{{-- Indicateur qualitatif : 4 broches de puce, allumées selon le niveau d'utilisation réel. --}}
<span class="inline-flex items-center gap-2" title="{{ $niveau->libelle() }}">
    <span class="flex gap-1" aria-hidden="true">
        @for ($broche = 1; $broche <= 4; $broche++)
            <span @class(['h-2.5 w-1.5 rounded-[2px]', 'bg-or-300' => $broche <= $niveau->intensite(), 'bg-bleu-100 dark:bg-white/15' => $broche > $niveau->intensite()])></span>
        @endfor
    </span>
    @if ($avecLibelle)
        <span class="sr-only">{{ $niveau->libelle() }}</span>
    @endif
</span>
