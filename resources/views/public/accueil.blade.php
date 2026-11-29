@php
    $projetPrincipal = $projets->first();
    $autresProjets = $projets->slice(1);
    $etiquettesHero = $methode->take(3)->pluck('titre');
@endphp

<x-site.mise-en-page>
    {{-- 1. ACCUEIL : la promesse + la puce --}}
    <section class="relative overflow-hidden">
        <div class="texture-points absolute inset-0 opacity-70 dark:opacity-25" aria-hidden="true"></div>
        <x-motif.fond-circuit class="absolute top-0 right-0 hidden w-[58%] text-bleu-100 lg:block dark:text-bleu-900/60" />

        <div class="conteneur relative grid items-center gap-14 pt-12 pb-20 lg:grid-cols-[0.95fr_1.05fr] lg:pt-16 lg:pb-24 xl:gap-16">
            <div>
                <div class="flex flex-wrap items-center gap-3" data-apparition>
                    <x-motif.puce :libelle="$profil->ville" />
                    @if ($profil->disponibilite)
                        <span class="text-sm font-medium text-slate-600 dark:text-slate-300">{{ $profil->disponibilite }}</span>
                    @endif
                </div>

                <h1 class="mt-8 text-[2.6rem] leading-[1.02] font-extrabold tracking-tight text-bleu-950 sm:text-6xl xl:text-[5.4rem] dark:text-white" data-apparition data-delai="80">
                    {{ $profil->accroche ?? 'Je transforme les problèmes métier en solutions numériques.' }}
                </h1>

                <p class="mt-8 max-w-2xl text-lg leading-8 text-slate-600 sm:text-xl sm:leading-9 dark:text-slate-300" data-apparition data-delai="160">{{ $profil->sous_accroche }}</p>

                <div class="mt-10 flex flex-wrap gap-3" data-apparition data-delai="240">
                    <a href="{{ route('contact') }}" class="bouton-principal px-6 py-3.5 text-base">Parlons de votre projet <x-icone nom="fleche" class="size-4" /></a>
                    <a href="{{ route('projets.index') }}" class="bouton-contour px-6 py-3.5 text-base">Voir mes réalisations</a>
                </div>

                <div class="mt-12 flex items-center gap-4 border-t border-slate-200 pt-8 dark:border-white/10" data-apparition data-delai="320">
                    <x-motif.gingembre class="h-8 shrink-0" />
                    <p class="font-mono text-sm leading-6 text-slate-600 dark:text-slate-300">{{ $profil->signature }} <span class="text-gingembre-600 dark:text-gingembre-400">Le premier diagnostic est le début du traitement.</span></p>
                </div>
            </div>

            {{-- La puce : portrait monté comme un circuit intégré, relié aux étapes de la méthode. --}}
            <div class="relative mx-auto aspect-square w-full max-w-[800px]" data-apparition data-delai="200">
                <svg data-piste class="absolute inset-0 h-full w-full text-bleu-300 dark:text-bleu-700" viewBox="0 0 600 600" fill="none" aria-hidden="true">
                    <g stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path class="trace" style="--longueur: 300" d="M104 200H70L40 170V60"/>
                        <path class="trace" style="--longueur: 300" d="M496 240h34l30-30V90"/>
                        <path class="trace" style="--longueur: 300" d="M380 496v44l-30 30H170"/>
                        <path class="trace" style="--longueur: 200" d="M104 400H40M300 104V24"/>
                    </g>
                    <g class="text-or-400" stroke="currentColor" stroke-width="3.5" stroke-linecap="round">
                        <path class="impulsion" d="M104 200H70L40 170V60"/>
                        <path class="impulsion" style="animation-delay: -1.1s" d="M496 240h34l30-30V90"/>
                        <path class="impulsion" style="animation-delay: -2.2s" d="M380 496v44l-30 30H170"/>
                    </g>
                    <g class="fill-or-300 stroke-bleu-600 dark:stroke-or-300" stroke-width="3">
                        <circle cx="40" cy="400" r="7"/><circle cx="300" cy="24" r="7"/>
                    </g>
                    <g class="fill-or-300">
                        @for ($broche = 0; $broche < 8; $broche++)
                            <rect x="{{ 146 + $broche * 44 }}" y="96" width="16" height="18" rx="3"/>
                            <rect x="{{ 146 + $broche * 44 }}" y="486" width="16" height="18" rx="3"/>
                            <rect x="96" y="{{ 146 + $broche * 44 }}" width="18" height="16" rx="3"/>
                            <rect x="486" y="{{ 146 + $broche * 44 }}" width="18" height="16" rx="3"/>
                        @endfor
                    </g>
                </svg>

                <div class="absolute inset-[19%] rounded-[2.5rem] bg-bleu-600 p-3.5 shadow-[0_50px_100px_-40px] shadow-bleu-900/70 ring-1 ring-bleu-700">
                    <img src="{{ $profil->urlPhoto() }}" alt="Portrait d’{{ $profil->nom_complet }}" width="500" height="500" class="h-full w-full rounded-[2rem] object-cover" fetchpriority="high">
                    <span class="absolute top-7 right-7 size-4 rounded-full bg-or-300 ring-4 ring-bleu-600 animate-led" aria-hidden="true"></span>
                    <span class="absolute bottom-6 left-6 rounded-lg bg-bleu-950/85 px-3 py-1.5 font-mono text-[11px] font-semibold tracking-widest text-or-300 uppercase">{{ $profil->titre_professionnel }}</span>
                </div>

                @foreach ($etiquettesHero as $index => $etiquette)
                    <x-motif.puce
                        :libelle="$etiquette"
                        :numero="str_pad($index + 1, 2, '0', STR_PAD_LEFT)"
                        @class([
                            'absolute',
                            'top-[5%] left-0' => $index === 0,
                            'top-[10%] right-0' => $index === 1,
                            'bottom-[1%] left-[12%]' => $index === 2,
                        ])
                    />
                @endforeach

                <x-motif.racine class="absolute -right-3 bottom-[4%] w-36 animate-flotte sm:w-48" />
            </div>
        </div>
    </section>

    <x-bandeau-defilant :elements="['Diagnostiquer', 'Concevoir', 'Développer', 'Accompagner', 'Applications web', 'Systèmes de gestion', 'Digitalisation', 'Construire · Apprendre · Partager']" />

    {{-- 2. LE DIAGNOSTIC --}}
    @if ($symptomes->isNotEmpty())
        <section class="relative">
        <span class="numero-fantome absolute top-10 right-6 text-[9rem] sm:text-[14rem]" aria-hidden="true">01</span>
        <div class="conteneur relative grid gap-12 py-24 md:py-32 lg:grid-cols-[1fr_1.2fr] lg:items-center xl:gap-24">
            <div>
                <p class="surtitre" data-apparition>01 · Le diagnostic</p>
                <h2 class="titre-section mt-5" data-apparition>Votre organisation présente-t-elle ces symptômes&nbsp;?</h2>
                <p class="mt-6 max-w-xl text-lg leading-8 text-slate-600 dark:text-slate-300" data-apparition>Ces difficultés semblent normales… jusqu’au jour où elles freinent la croissance. Elles ne demandent pas toujours plus d’efforts : parfois, simplement le bon outil.</p>
                <div class="mt-9 flex flex-wrap gap-3" data-apparition>
                    <a href="{{ route('contact') }}" class="bouton-principal">Demander un diagnostic</a>
                    <a href="{{ route('services') }}" class="bouton-contour">Voir les traitements</a>
                </div>
            </div>

            <div class="relative overflow-hidden rounded-3xl border border-bleu-900 bg-bleu-950 text-bleu-100 shadow-[0_40px_80px_-40px] shadow-bleu-950" data-apparition>
                <div class="absolute inset-x-0 top-0 h-16 bg-or-300/5 animate-balayage" aria-hidden="true"></div>
                <div class="flex items-center justify-between border-b border-white/10 px-6 py-4">
                    <div class="flex gap-2" aria-hidden="true"><span class="size-3 rounded-full bg-gingembre-500"></span><span class="size-3 rounded-full bg-or-300"></span><span class="size-3 rounded-full bg-bleu-400"></span></div>
                    <p class="font-mono text-xs text-bleu-300">diagnostic --organisation</p>
                </div>
                <ul class="grid gap-1 p-4 sm:p-6">
                    @foreach ($symptomes as $index => $symptome)
                        <li class="flex items-start gap-4 rounded-xl px-3 py-3.5 transition hover:bg-white/5" data-apparition data-delai="{{ $index * 90 }}">
                            <span class="mt-0.5 font-mono text-xs font-bold text-or-300">[{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}]</span>
                            <span class="flex-1 leading-7">{{ $symptome->titre }}</span>
                            <span class="mt-1 hidden rounded bg-gingembre-500/20 px-2 py-0.5 font-mono text-[10px] font-bold text-gingembre-200 uppercase sm:inline">Symptôme</span>
                        </li>
                    @endforeach
                </ul>
                <div class="flex flex-wrap items-center gap-3 border-t border-white/10 px-6 py-5 font-mono text-sm">
                    <x-motif.gingembre class="h-6" />
                    <span class="text-bleu-200">Traitement recommandé :</span>
                    <span class="text-or-300">une solution numérique adaptée</span>
                </div>
            </div>
        </div>
        </section>
    @endif

    {{-- 3. LE TRAITEMENT : la méthode en circuit --}}
    @if ($methode->isNotEmpty())
        <section class="relative overflow-hidden bg-white py-24 md:py-32 dark:bg-bleu-950/40">
            <x-motif.fond-circuit class="absolute -bottom-24 -left-24 w-[720px] text-bleu-100 dark:text-bleu-900/70" />
            <span class="numero-fantome absolute top-10 right-6 text-[9rem] sm:text-[14rem]" aria-hidden="true">02</span>
            <div class="conteneur relative">
                <div class="flex flex-wrap items-end justify-between gap-6">
                    <div class="max-w-3xl">
                        <p class="surtitre" data-apparition>02 · Le traitement</p>
                        <h2 class="titre-section mt-5" data-apparition>{{ $profil->signature }}</h2>
                    </div>
                    <p class="max-w-md leading-7 text-slate-600 dark:text-slate-300" data-apparition>Le code n’est pas le produit. La solution l’est. Chaque projet suit le même circuit, du problème à l’impact.</p>
                </div>

                <div class="relative mt-16">
                    <svg data-piste class="absolute top-12 left-0 hidden h-4 w-full text-bleu-200 lg:block dark:text-bleu-800" viewBox="0 0 1000 16" preserveAspectRatio="none" fill="none" aria-hidden="true">
                        <path class="trace" style="--longueur: 1000" d="M0 8h1000" stroke="currentColor" stroke-width="2" vector-effect="non-scaling-stroke"/>
                        <path class="impulsion text-or-400" d="M0 8h1000" stroke="currentColor" stroke-width="4" vector-effect="non-scaling-stroke"/>
                    </svg>
                    <ol class="relative grid gap-6 md:grid-cols-2 lg:grid-cols-4">
                        @foreach ($methode as $index => $etape)
                            <li class="carte-puce group px-7 pt-7 pb-8 hover:-translate-y-1 hover:border-bleu-300 dark:hover:border-or-400/40" data-apparition data-delai="{{ $index * 110 }}">
                                <span class="grid size-12 place-items-center rounded-xl bg-bleu-600 font-mono text-sm font-bold text-or-300 ring-4 ring-bleu-100 transition group-hover:rotate-6 dark:ring-bleu-900">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span>
                                <h3 class="mt-6 text-xl font-extrabold">{{ $etape->titre }}</h3>
                                <p class="mt-3 leading-7 text-slate-600 dark:text-slate-300">{{ $etape->texte }}</p>
                            </li>
                        @endforeach
                    </ol>
                </div>
            </div>
        </section>
    @endif

    {{-- 4. RÉALISATIONS --}}
    @if ($projetPrincipal)
        <section class="relative">
        <span class="numero-fantome absolute top-10 right-6 text-[9rem] sm:text-[14rem]" aria-hidden="true">03</span>
        <div class="conteneur relative py-24 md:py-32">
            <div class="flex flex-wrap items-end justify-between gap-6">
                <div class="max-w-3xl">
                    <p class="surtitre" data-apparition>03 · Réalisations</p>
                    <h2 class="titre-section mt-5" data-apparition>Des projets construits autour de vrais besoins.</h2>
                </div>
                <a href="{{ route('projets.index') }}" class="bouton-contour" data-apparition>Toutes les études de cas <x-icone nom="fleche" class="size-4" /></a>
            </div>

            <div class="mt-14 grid gap-6">
                <x-carte-projet :projet="$projetPrincipal" grande data-apparition />
                <div class="grid gap-6 md:grid-cols-2">
                    @foreach ($autresProjets as $index => $projet)
                        <x-carte-projet :projet="$projet" data-apparition data-delai="{{ ($index + 1) * 100 }}" />
                    @endforeach
                </div>
            </div>
        </div>
        </section>
    @endif

    {{-- 5. SERVICES --}}
    @if ($services->isNotEmpty())
        <section class="relative overflow-hidden bg-bleu-950 py-24 text-white md:py-32">
            <x-motif.fond-circuit class="absolute -top-16 -right-24 w-[760px] text-bleu-800" />
            <div class="conteneur relative">
                <div class="flex flex-wrap items-end justify-between gap-6">
                    <div class="max-w-3xl">
                        <p class="surtitre text-or-300" data-apparition>04 · Ce que je fais</p>
                        <h2 class="titre-section mt-5" data-apparition>Des solutions pensées pour votre activité, pas pour la démonstration technique.</h2>
                    </div>
                    <a href="{{ route('services') }}" class="bouton-clair" data-apparition>Services & tarifs <x-icone nom="fleche" class="size-4" /></a>
                </div>

                <div class="mt-14 grid gap-px overflow-hidden rounded-3xl border border-white/10 bg-white/10 sm:grid-cols-2 xl:grid-cols-4">
                    @foreach ($services as $index => $service)
                        <a href="{{ route('services') }}#{{ $service->slug }}" class="group relative flex flex-col bg-bleu-950 p-8 transition hover:bg-bleu-900" data-apparition data-delai="{{ $index * 90 }}">
                            <x-motif.coin-puce class="opacity-0 transition group-hover:opacity-100" />
                            <span class="font-mono text-sm font-bold text-or-300">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span>
                            <h3 class="mt-8 text-xl font-extrabold">{{ $service->titre }}</h3>
                            <p class="mt-4 flex-1 leading-7 text-bleu-200">{{ $service->resume }}</p>
                            @if ($service->tarif_indicatif)
                                <p class="mt-8 font-mono text-sm font-semibold text-or-300">{{ $service->tarif_indicatif }}</p>
                            @endif
                            <span class="mt-4 inline-flex items-center gap-2 text-sm font-semibold text-white">En savoir plus <x-icone nom="fleche" class="size-4 transition group-hover:translate-x-1" /></span>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- 6. QUI EST DERRIÈRE --}}
    <section class="conteneur grid items-center gap-14 py-24 md:py-32 lg:grid-cols-2 xl:gap-24">
        <div class="relative grid aspect-[5/4] grid-cols-6 grid-rows-6 gap-3 sm:gap-4" data-apparition>
            @foreach ($galerie->take(3) as $index => $photo)
                <img src="{{ $photo->url_image }}" alt="{{ $photo->titre }}" @class(['h-full w-full rounded-3xl object-cover', 'col-span-3 row-span-6' => $index === 0, 'col-span-3 row-span-3' => $index > 0]) loading="lazy">
            @endforeach
            <span class="absolute -bottom-5 left-6 rounded-2xl bg-or-300 px-5 py-3 font-mono text-xs font-bold text-bleu-950 shadow-lg">{{ $profil->ville }}</span>
        </div>
        <div>
            <p class="surtitre" data-apparition>05 · Qui est derrière</p>
            <h2 class="titre-section mt-5" data-apparition>Avant la première ligne de code, il y a le vrai problème.</h2>
            <p class="mt-6 text-lg leading-8 text-slate-600 dark:text-slate-300" data-apparition>{{ $profil->biographie_courte }}</p>
            <ul class="mt-8 grid gap-4 sm:grid-cols-3" data-apparition>
                @foreach (['Construire' => 'Des projets réels, avec leur statut réel.', 'Apprendre' => 'Master en architecture logicielle et formations continues.', 'Partager' => 'Rendre la technologie accessible à tous.'] as $pilier => $texte)
                    <li class="carte p-5">
                        <x-motif.gingembre class="h-6" />
                        <p class="mt-4 font-titre font-extrabold">{{ $pilier }}</p>
                        <p class="mt-1.5 text-sm leading-6 text-slate-600 dark:text-slate-300">{{ $texte }}</p>
                    </li>
                @endforeach
            </ul>
            <div class="mt-10 flex flex-wrap gap-3" data-apparition>
                <a href="{{ route('a-propos') }}" class="bouton-principal">Mon histoire</a>
                <a href="{{ route('parcours') }}" class="bouton-contour">Mon parcours</a>
            </div>
        </div>
    </section>

    {{-- 7. DOMAINES --}}
    @if ($domaines->isNotEmpty())
        <section class="border-y border-slate-200 bg-white py-16 dark:border-white/10 dark:bg-bleu-950/40">
            <div class="conteneur grid gap-10 lg:grid-cols-[1fr_3fr] lg:items-center">
                <p class="font-titre text-2xl leading-tight font-extrabold tracking-tight sm:text-3xl" data-apparition>Là où le numérique change le quotidien.</p>
                <ul class="grid gap-6 sm:grid-cols-2 xl:grid-cols-5">
                    @foreach ($domaines as $index => $domaine)
                        <li class="border-l-2 border-or-400 pl-4" data-apparition data-delai="{{ $index * 70 }}">
                            <p class="font-titre font-extrabold">{{ $domaine->titre }}</p>
                            <p class="mt-1 text-sm leading-6 text-slate-600 dark:text-slate-300">{{ $domaine->texte }}</p>
                        </li>
                    @endforeach
                </ul>
            </div>
        </section>
    @endif

    {{-- 8. RÉFLEXIONS --}}
    @if ($reflexions->isNotEmpty())
        <section class="conteneur py-24 md:py-32">
            <div class="max-w-3xl">
                <p class="surtitre" data-apparition>06 · Je partage</p>
                <h2 class="titre-section mt-5" data-apparition>Ce que le code ne montre pas.</h2>
            </div>
            <div class="mt-14 grid gap-6 md:grid-cols-3">
                @foreach ($reflexions as $index => $reflexion)
                    <figure class="carte-interactive group" data-apparition data-delai="{{ $index * 100 }}">
                        @if ($reflexion->url_image)
                            <img src="{{ $reflexion->url_image }}" alt="{{ $reflexion->titre }}" class="aspect-[4/3] w-full object-cover transition duration-700 group-hover:scale-105" loading="lazy">
                        @endif
                        <figcaption class="p-6">
                            @if (! $reflexion->url_image || ! $reflexion->texte)
                                <p class="font-titre text-lg leading-7 font-bold">« {{ $reflexion->titre }} »</p>
                            @endif
                            @if ($reflexion->texte)
                                <p @class(['leading-7 text-slate-600 dark:text-slate-300', 'mt-3 text-sm' => ! $reflexion->url_image])>{{ $reflexion->texte }}</p>
                            @endif
                        </figcaption>
                    </figure>
                @endforeach
            </div>
        </section>
    @endif

    <x-appel-contact />
</x-site.mise-en-page>
