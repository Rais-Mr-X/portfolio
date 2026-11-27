{{--
    Bande séparatrice « puces numériques » : pistes qui se dessinent à l'apparition,
    puis des impulsions de données qui circulent. Motif original, décoratif.
--}}
<div {{ $attributes->merge(['class' => 'pointer-events-none text-bleu-300 dark:text-bleu-800']) }} aria-hidden="true">
    <svg data-piste class="h-12 w-full" viewBox="0 0 1600 48" preserveAspectRatio="none" fill="none" xmlns="http://www.w3.org/2000/svg">
        <g stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
            <path class="trace" style="--longueur: 820" vector-effect="non-scaling-stroke" d="M0 24h380l14-14h220l14 14h132"/>
            <path class="trace" style="--longueur: 820" vector-effect="non-scaling-stroke" d="M1600 24h-380l-14 14H986l-14-14H840"/>
            <path class="trace" style="--longueur: 320" vector-effect="non-scaling-stroke" d="M160 24l12 12h160M1440 24l-12-12h-160"/>
        </g>
        <g class="text-or-400" stroke="currentColor" stroke-width="2.5" stroke-linecap="round">
            <path class="impulsion" vector-effect="non-scaling-stroke" d="M0 24h380l14-14h220l14 14h132"/>
            <path class="impulsion" style="animation-delay: -1.6s" vector-effect="non-scaling-stroke" d="M1600 24h-380l-14 14H986l-14-14H840"/>
        </g>
        <rect x="760" y="10" width="80" height="28" rx="5" class="fill-papier stroke-or-400 dark:fill-nuit" stroke-width="1.5" vector-effect="non-scaling-stroke"/>
        <g class="fill-or-400">
            <circle cx="394" cy="10" r="3.5"/><circle cx="614" cy="10" r="3.5"/><circle cx="1206" cy="38" r="3.5"/><circle cx="986" cy="38" r="3.5"/>
            <rect x="784" y="19" width="32" height="10" rx="2"/>
        </g>
    </svg>
</div>
