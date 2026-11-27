@php
    $sections = array_filter([
        'Le contexte' => $projet->contexte,
        'Le problème' => $projet->probleme,
        'La solution' => $projet->solution,
    ]);
@endphp

@php
    $donneesProjet = array_filter([
        '@context' => 'https://schema.org',
        '@type' => 'CreativeWork',
        'name' => $projet->titre,
        'abstract' => $projet->extrait,
        'url' => route('projets.afficher', $projet),
        'image' => $projet->url_image,
        'dateCreated' => $projet->annee ? (string) $projet->annee : null,
        'keywords' => $projet->technologies ? implode(', ', $projet->technologies) : null,
        'creator' => ['@id' => route('accueil').'#personne'],
    ]);
@endphp

@push('donnees-structurees')
    <script type="application/ld+json">{!! json_encode($donneesProjet, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
@endpush

<x-site.mise-en-page :titre="$projet->titre" :description="$projet->extrait" :image="$projet->url_image">
    <article>
        <header class="relative overflow-hidden border-b border-slate-200 bg-white dark:border-white/10 dark:bg-bleu-950/40">
            <div class="texture-points absolute inset-0 opacity-60 dark:opacity-30" aria-hidden="true"></div>
            <div class="conteneur relative py-14 md:py-20">
                <a href="{{ route('projets.index') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-bleu-700 dark:text-or-300">
                    <x-icone nom="fleche" class="size-4 rotate-180" /> Tous les projets
                </a>
                <div class="mt-10 flex flex-wrap gap-2"><x-badge-projet :projet="$projet" /></div>
                <h1 class="mt-5 max-w-5xl text-4xl leading-[1.05] font-extrabold tracking-tight sm:text-5xl xl:text-7xl">{{ $projet->titre }}</h1>
                <p class="mt-6 max-w-3xl text-xl leading-8 text-slate-600 dark:text-slate-300">{{ $projet->extrait }}</p>

                @if ($projet->lien_projet || $projet->lien_depot)
                    <div class="mt-10 flex flex-wrap gap-3">
                        @if ($projet->lien_projet)
                            <a class="bouton-principal" href="{{ $projet->lien_projet }}" target="_blank" rel="noopener">Voir le projet <x-icone nom="externe" class="size-4" /></a>
                        @endif
                        @if ($projet->lien_depot)
                            <a class="bouton-contour" href="{{ $projet->lien_depot }}" target="_blank" rel="noopener"><x-icone nom="github" class="size-4" /> Code source</a>
                        @endif
                    </div>
                @endif
            </div>
        </header>

        <div class="conteneur py-14 md:py-20">
            @if ($projet->url_image)
                <img src="{{ $projet->url_image }}" alt="Aperçu du projet {{ $projet->titre }}" class="mb-16 w-full rounded-2xl shadow-xl shadow-bleu-900/10">
            @endif

            @if ($projet->images->isNotEmpty())
                <div class="-mt-8 mb-16 grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
                    @foreach ($projet->images as $image)
                        <figure class="group overflow-hidden rounded-2xl border border-slate-200 bg-white dark:border-white/10 dark:bg-bleu-950/60" data-apparition>
                            <a href="{{ $image->url }}" target="_blank" rel="noopener" class="block overflow-hidden">
                                <img src="{{ $image->url }}" alt="{{ $image->legende ?? $projet->titre }}" class="aspect-video w-full object-cover transition duration-700 group-hover:scale-105" loading="lazy">
                            </a>
                            @if ($image->legende)
                                <figcaption class="flex items-center gap-2 px-4 py-3 text-sm text-slate-600 dark:text-slate-300"><span class="led shrink-0"></span>{{ $image->legende }}</figcaption>
                            @endif
                        </figure>
                    @endforeach
                </div>
            @endif

            <div class="grid gap-14 lg:grid-cols-[1fr_22rem] xl:gap-24">
                <div class="grid gap-12">
                    @foreach ($sections as $titre => $texte)
                        <section data-apparition>
                            <h2 class="surtitre">{{ $titre }}</h2>
                            <p class="mt-4 max-w-3xl text-lg leading-8 whitespace-pre-line text-slate-700 dark:text-slate-200">{{ $texte }}</p>
                        </section>
                    @endforeach

                    @if ($projet->fonctionnalites)
                        <section data-apparition>
                            <h2 class="surtitre">Ce que fait la solution</h2>
                            <ul class="mt-5 grid gap-3 md:grid-cols-2">
                                @foreach ($projet->fonctionnalites as $fonctionnalite)
                                    <li class="carte flex items-start gap-3 p-4 leading-7"><span class="mt-2.5 size-2 shrink-0 rotate-45 bg-or-400" aria-hidden="true"></span>{{ $fonctionnalite }}</li>
                                @endforeach
                            </ul>
                        </section>
                    @endif

                    @if ($projet->impact)
                        <section data-apparition>
                            <h2 class="surtitre">État du projet</h2>
                            <p class="mt-4 text-lg leading-8 text-slate-700 dark:text-slate-200">{{ $projet->impact }}</p>
                        </section>
                    @endif

                    @if ($projet->enseignements)
                        <section class="rounded-2xl border-l-4 border-gingembre-400 bg-gingembre-100/40 p-6 dark:bg-gingembre-700/10" data-apparition>
                            <h2 class="flex items-center gap-3 font-titre text-lg font-bold"><x-motif.gingembre class="h-5" /> Ce que j’en retiens</h2>
                            <p class="mt-3 leading-8 text-slate-700 dark:text-slate-200">{{ $projet->enseignements }}</p>
                        </section>
                    @endif
                </div>

                <aside class="carte grid content-start gap-8 self-start p-7 lg:sticky lg:top-28">
                    @if ($projet->role)
                        <div>
                            <p class="font-mono text-xs tracking-[0.18em] text-slate-500 uppercase">Mon rôle</p>
                            <p class="mt-2 text-sm leading-6">{{ $projet->role }}</p>
                        </div>
                    @endif
                    @if ($projet->technologies)
                        <div>
                            <p class="font-mono text-xs tracking-[0.18em] text-slate-500 uppercase">Technologies</p>
                            <ul class="mt-3 flex flex-wrap gap-2">
                                @foreach ($projet->technologies as $technologie)
                                    <li class="rounded-lg bg-bleu-50 px-2.5 py-1 text-xs font-medium text-bleu-800 dark:bg-bleu-900/60 dark:text-bleu-100">{{ $technologie }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </aside>
            </div>
        </div>

        <x-motif.bande-circuit />

        @if ($autresProjets->isNotEmpty())
            <section class="conteneur py-16">
                <p class="surtitre">À voir aussi</p>
                <div class="mt-8 grid gap-6 md:grid-cols-2">
                    @foreach ($autresProjets as $autre)
                        <x-carte-projet :projet="$autre" />
                    @endforeach
                </div>
            </section>
        @endif
    </article>

    <x-appel-contact />
</x-site.mise-en-page>
