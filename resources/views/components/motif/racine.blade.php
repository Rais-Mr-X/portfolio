{{--
    Illustration « gingembre numérique » : un rhizome de gingembre (peau ocre, bouts coupés
    couleur chair) dont les pousses deviennent des pistes de circuit. Aplats uniquement.
--}}
<svg {{ $attributes->merge(['class' => 'w-56 h-auto']) }} viewBox="0 0 260 180" fill="none" aria-hidden="true" xmlns="http://www.w3.org/2000/svg">
    <g data-piste>
        <g class="text-bleu-600 dark:text-or-300" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
            <path class="trace" style="--longueur: 120" d="M66 44V26L52 12"/>
            <path class="trace" style="--longueur: 120" d="M132 40V18h28"/>
            <path class="trace" style="--longueur: 120" d="M196 62l14-14h22"/>
        </g>
        <g class="fill-or-300 stroke-bleu-600 dark:stroke-or-300" stroke-width="3">
            <circle cx="48" cy="9" r="6"/><circle cx="166" cy="18" r="6"/><circle cx="238" cy="48" r="6"/>
        </g>
    </g>

    {{-- Corps et doigts du rhizome --}}
    <g class="fill-gingembre-400">
        <rect x="20" y="104" width="190" height="52" rx="26"/>
        <rect x="50" y="48" width="32" height="86" rx="16" transform="rotate(-12 66 91)"/>
        <rect x="116" y="42" width="32" height="90" rx="16" transform="rotate(6 132 87)"/>
        <rect x="176" y="62" width="30" height="74" rx="15" transform="rotate(28 191 99)"/>
        <rect x="6" y="118" width="44" height="34" rx="17"/>
    </g>
    {{-- Bouts coupés : la chair jaune pâle du gingembre --}}
    <g class="fill-or-100 stroke-gingembre-500" stroke-width="2.5">
        <ellipse cx="60" cy="50" rx="14" ry="9" transform="rotate(-12 60 50)"/>
        <ellipse cx="135" cy="44" rx="14" ry="9" transform="rotate(6 135 44)"/>
        <ellipse cx="203" cy="72" rx="13" ry="8" transform="rotate(28 203 72)"/>
    </g>
    {{-- Anneaux caractéristiques de la peau --}}
    <g class="stroke-gingembre-700" stroke-width="2.4" stroke-linecap="round" opacity=".5">
        <path d="M54 82c8 3 18 3 26-1M57 108c8 3 18 3 26-1M124 76c8 2 17 2 25-1M126 100c8 2 17 2 25-1M176 98c7 4 15 6 22 5"/>
        <path d="M44 116v34M104 112v40M160 114v36"/>
    </g>
    {{-- Tranche coupée --}}
    <g transform="translate(214 128)">
        <circle r="22" class="fill-gingembre-400"/>
        <circle r="17" class="fill-or-100"/>
        <circle r="9" class="stroke-gingembre-400" stroke-width="2" stroke-dasharray="3 3"/>
    </g>
</svg>
