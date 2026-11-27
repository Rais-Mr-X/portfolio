{{--
    Grand fond « carte électronique » : pistes à 45°, pastilles, vias, deux puces et des impulsions.
    Purement décoratif, en aplats ; la couleur suit `currentColor` (classe text-* du parent).
--}}
<svg {{ $attributes->merge(['class' => 'pointer-events-none']) }} viewBox="0 0 640 420" fill="none" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" data-piste>
    <g stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
        <path class="trace" style="--longueur: 700" d="M0 60h140l40 40h120l30-30h310"/>
        <path class="trace" style="--longueur: 700" d="M0 130h90l30 30h70l20 20v80l30 30h160l40-40h200"/>
        <path class="trace" style="--longueur: 600" d="M640 340H470l-30 30H260l-40-40H0"/>
        <path class="trace" style="--longueur: 400" d="M330 0v40l20 20v60M420 420v-60l20-20h80l20-20v-90"/>
        <path class="trace" style="--longueur: 400" d="M560 0v50l-20 20v70h100M60 420v-40l20-20h80"/>
        <path class="trace" style="--longueur: 300" d="M210 260h-60l-20 20v50M480 160h70l20-20"/>
    </g>
    <g class="text-or-400" stroke="currentColor" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round">
        <path class="impulsion" d="M0 60h140l40 40h120l30-30h310"/>
        <path class="impulsion" style="animation-delay: -1.4s" d="M640 340H470l-30 30H260l-40-40H0"/>
        <path class="impulsion" style="animation-delay: -2.4s" d="M0 130h90l30 30h70l20 20v80l30 30h160l40-40h200"/>
    </g>
    <g stroke="currentColor" stroke-width="1.6">
        <rect x="350" y="150" width="110" height="80" rx="8"/>
        <rect x="60" y="190" width="70" height="50" rx="6"/>
        @for ($broche = 0; $broche < 6; $broche++)
            <path d="M{{ 362 + $broche * 17 }} 150v-10M{{ 362 + $broche * 17 }} 230v10"/>
        @endfor
        @for ($broche = 0; $broche < 4; $broche++)
            <path d="M{{ 70 + $broche * 16 }} 190v-8M{{ 70 + $broche * 16 }} 240v8"/>
        @endfor
    </g>
    <g fill="currentColor">
        <circle cx="140" cy="60" r="4"/><circle cx="300" cy="100" r="4"/><circle cx="190" cy="160" r="4"/>
        <circle cx="440" cy="370" r="4"/><circle cx="350" cy="120" r="4"/><circle cx="540" cy="340" r="4"/>
        <circle cx="130" cy="330" r="4"/><circle cx="570" cy="140" r="4"/>
    </g>
    <g class="text-or-300" fill="currentColor">
        <circle cx="330" cy="0" r="5"/><circle cx="540" cy="70" r="5"/><circle cx="160" cy="360" r="5"/><circle cx="440" cy="270" r="5"/>
    </g>
</svg>
