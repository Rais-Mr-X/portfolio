@props(['surtitre', 'titre', 'numero' => null])

{{-- En-tête des pages intérieures : titre à gauche, circuit animé et gingembre à droite. --}}
<header class="relative overflow-hidden border-b border-slate-200 bg-white dark:border-white/10 dark:bg-bleu-950/40">
    <div class="texture-points absolute inset-0 opacity-60 dark:opacity-30" aria-hidden="true"></div>
    <div class="conteneur relative grid items-center gap-10 py-16 md:py-24 lg:grid-cols-[1.4fr_1fr]">
        <div>
            <p class="surtitre" data-apparition>@if ($numero)<span class="text-or-600 dark:text-or-300">{{ $numero }}</span> @endif{{ $surtitre }}</p>
            <h1 class="mt-6 text-4xl leading-[1.05] font-extrabold tracking-tight sm:text-5xl xl:text-7xl" data-apparition data-delai="80">{{ $titre }}</h1>
            @if ($slot->isNotEmpty())
                <div class="mt-7 max-w-2xl text-lg leading-8 text-slate-600 dark:text-slate-300" data-apparition data-delai="160">{{ $slot }}</div>
            @endif
            @isset($actions)
                <div class="mt-9 flex flex-wrap gap-3" data-apparition data-delai="220">{{ $actions }}</div>
            @endisset
        </div>

        <div class="relative hidden h-72 lg:block" aria-hidden="true">
            <svg data-piste class="absolute inset-0 h-full w-full text-bleu-200 dark:text-bleu-800" viewBox="0 0 420 280" fill="none">
                <g stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path class="trace" style="--longueur: 420" d="M0 70h120l30 30h90l26-26h154"/>
                    <path class="trace" style="--longueur: 420" d="M0 210h80l40-40h110l30 30h160"/>
                    <path class="trace" style="--longueur: 260" d="M240 100v-80M290 170v90"/>
                </g>
                <g class="text-or-400" stroke="currentColor" stroke-width="3" stroke-linecap="round">
                    <path class="impulsion" d="M0 70h120l30 30h90l26-26h154"/>
                    <path class="impulsion" style="animation-delay: -1.8s" d="M0 210h80l40-40h110l30 30h160"/>
                </g>
                <rect x="190" y="110" width="110" height="60" rx="10" class="fill-bleu-600 stroke-bleu-700"/>
                <g class="fill-or-300">
                    @for ($broche = 0; $broche < 5; $broche++)
                        <rect x="{{ 202 + $broche * 19 }}" y="102" width="8" height="8" rx="2"/>
                        <rect x="{{ 202 + $broche * 19 }}" y="170" width="8" height="8" rx="2"/>
                    @endfor
                </g>
                <circle cx="240" cy="20" r="6" class="fill-or-300 stroke-bleu-600" stroke-width="3"/>
                <circle cx="290" cy="260" r="6" class="fill-or-300 stroke-bleu-600" stroke-width="3"/>
            </svg>
            <span class="absolute top-[124px] left-[calc(50%+12px)] font-mono text-xs font-bold tracking-widest text-white">MI</span>
            <x-motif.racine class="absolute -bottom-6 left-4 w-44 animate-flotte" />
        </div>
    </div>
</header>
