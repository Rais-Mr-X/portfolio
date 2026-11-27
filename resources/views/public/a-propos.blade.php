<x-site.mise-en-page titre="À propos" :description="$profil->biographie_courte">
    <x-entete-page surtitre="À propos" :titre="'Je m’appelle '.$profil->nom_complet.'.'">
        {{ $profil->biographie_courte }}
        <x-slot:actions>
            <a href="{{ route('contact') }}" class="bouton-principal">Travaillons ensemble</a>
            <a href="{{ route('documents.index') }}" class="bouton-contour">Mes documents</a>
            @if ($profil->cv)
                <a href="{{ route('cv.telecharger') }}" class="bouton-contour"><x-icone nom="telecharger" class="size-4" /> Télécharger mon CV</a>
            @endif
        </x-slot:actions>
    </x-entete-page>

    {{-- Histoire --}}
    <section class="conteneur grid gap-14 py-24 lg:grid-cols-[0.9fr_1.1fr] xl:gap-24">
        <div class="relative" data-apparition>
            <div class="sticky top-28">
                <div class="relative rounded-[2rem] bg-bleu-600 p-3">
                    <img src="{{ asset('images/portfolio/portrait-sourire.webp') }}" alt="Israël Mukadi" class="aspect-[4/5] w-full rounded-[1.5rem] object-cover" loading="lazy">
                    <span class="absolute top-7 right-7 size-3.5 rounded-full bg-or-300 ring-4 ring-bleu-600 animate-led" aria-hidden="true"></span>
                </div>
                <div class="carte absolute -right-4 -bottom-8 max-w-xs p-5 shadow-xl sm:-right-8">
                    <p class="font-mono text-[11px] tracking-widest text-bleu-600 uppercase dark:text-or-300">Mon mantra</p>
                    <p class="mt-2 font-titre text-lg font-extrabold">Construire. Apprendre. Partager.</p>
                </div>
            </div>
        </div>

        <div>
            <p class="surtitre" data-apparition>Mon histoire</p>
            <h2 class="titre-section mt-5" data-apparition>La technologie n’a de valeur que lorsqu’elle résout un vrai problème.</h2>
            <div class="mt-8 grid gap-6 text-lg leading-8 text-slate-700 dark:text-slate-200">
                @foreach (preg_split('/\R{2,}/', trim($profil->biographie_complete)) as $paragraphe)
                    <p data-apparition>{{ $paragraphe }}</p>
                @endforeach
            </div>

            <div class="mt-12 rounded-3xl border border-gingembre-200 bg-gingembre-50 p-8 dark:border-gingembre-700/40 dark:bg-gingembre-700/10" data-apparition>
                <div class="flex items-center gap-4">
                    <x-motif.racine class="w-24 shrink-0" />
                    <div>
                        <p class="font-mono text-xs tracking-widest text-gingembre-700 uppercase dark:text-gingembre-400">Le gingembre numérique</p>
                        <p class="mt-2 font-titre text-xl font-extrabold">Agir à la racine, pas sur les symptômes.</p>
                    </div>
                </div>
                <p class="mt-5 leading-7 text-slate-700 dark:text-slate-200">Comme le gingembre, une bonne solution numérique ne se voit pas toujours, mais elle soigne en profondeur : moins de lenteurs, moins d’erreurs, plus de visibilité. Mon rôle : observer les symptômes, poser le diagnostic, puis concevoir le traitement adapté.</p>
            </div>
        </div>
    </section>

    {{-- Galerie (administrable) --}}
    @if ($galerie->isNotEmpty())
        <section class="relative overflow-hidden bg-bleu-950 py-24 text-white">
            <x-motif.fond-circuit class="absolute -top-10 -right-20 w-[640px] text-bleu-800" />
            <div class="conteneur relative">
                <p class="surtitre text-or-300" data-apparition>En images</p>
                <h2 class="titre-section mt-5 max-w-4xl" data-apparition>Des projets, des événements tech et beaucoup d’apprentissage.</h2>
                <div class="mt-12 grid grid-flow-row-dense auto-rows-[230px] grid-cols-2 gap-4 md:grid-cols-4">
                    @foreach ($galerie as $index => $photo)
                        <figure @class(['group relative overflow-hidden rounded-3xl', 'row-span-2' => in_array($index % 7, [0, 4]), 'col-span-2' => $index % 7 === 1]) data-apparition data-delai="{{ ($index % 4) * 80 }}">
                            <img src="{{ $photo->url_image }}" alt="{{ $photo->titre }}" class="h-full w-full object-cover transition duration-700 group-hover:scale-105" loading="lazy">
                            <figcaption class="absolute inset-x-3 bottom-3 flex items-center gap-2 rounded-xl bg-bleu-950/90 px-3 py-2 text-xs font-medium text-white"><span class="led shrink-0"></span>{{ $photo->titre }}</figcaption>
                        </figure>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Engagements --}}
    @if ($engagements->isNotEmpty())
        <section class="conteneur py-24">
            <p class="surtitre" data-apparition>Ma façon de travailler</p>
            <h2 class="titre-section mt-5 max-w-3xl" data-apparition>Ce sur quoi vous pouvez compter.</h2>
            <div class="mt-12 grid gap-6 md:grid-cols-2 xl:grid-cols-4">
                @foreach ($engagements as $index => $engagement)
                    <article class="carte-puce px-7 py-8" data-apparition data-delai="{{ $index * 90 }}">
                        <x-motif.gingembre class="h-7" />
                        <h3 class="mt-6 text-lg font-extrabold">{{ $engagement->titre }}</h3>
                        <p class="mt-3 leading-7 text-slate-600 dark:text-slate-300">{{ $engagement->texte }}</p>
                    </article>
                @endforeach
            </div>
        </section>
    @endif

    {{-- Stack --}}
    @if ($competences->isNotEmpty())
        <section class="border-y border-slate-200 bg-white py-24 dark:border-white/10 dark:bg-bleu-950/40">
            <div class="conteneur">
                <div class="flex flex-wrap items-end justify-between gap-8">
                    <div class="max-w-2xl">
                        <p class="surtitre" data-apparition>Stack</p>
                        <h2 class="titre-section mt-5" data-apparition>Ce que j’utilise, et ce que j’apprends.</h2>
                        <p class="mt-5 leading-7 text-slate-600 dark:text-slate-300" data-apparition>Pas de pourcentages inventés : chaque technologie indique comment je l’utilise réellement aujourd’hui.</p>
                    </div>
                    <ul class="grid gap-2 text-sm text-slate-600 dark:text-slate-300" aria-label="Légende des niveaux" data-apparition>
                        @foreach (\App\Enums\NiveauCompetence::cases() as $niveau)
                            <li class="flex items-center gap-3"><x-niveau-competence :niveau="$niveau" :avec-libelle="false" />{{ $niveau->libelle() }}</li>
                        @endforeach
                    </ul>
                </div>
                <div class="mt-12 grid gap-5 md:grid-cols-2 xl:grid-cols-3">
                    @foreach ($competences as $categorie => $elements)
                        <article class="carte p-6" data-apparition>
                            <h3 class="font-mono text-xs tracking-[0.2em] text-bleu-600 uppercase dark:text-or-300">{{ $categorie }}</h3>
                            <ul class="mt-5 grid gap-3.5">
                                @foreach ($elements as $competence)
                                    <li class="flex items-center justify-between gap-4">
                                        <span>
                                            <span class="font-medium">{{ $competence->nom }}</span>
                                            @if ($competence->contexte)
                                                <span class="block text-xs text-slate-500">{{ $competence->contexte }}</span>
                                            @endif
                                        </span>
                                        <x-niveau-competence :niveau="$competence->niveau" />
                                    </li>
                                @endforeach
                            </ul>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Réflexions --}}
    @if ($reflexions->isNotEmpty())
        <section class="conteneur py-24">
            <p class="surtitre" data-apparition>Mes convictions</p>
            <h2 class="titre-section mt-5 max-w-3xl" data-apparition>Trois phrases que je publie, et que j’applique à chaque projet.</h2>
            <div class="mt-12 grid gap-6 md:grid-cols-3">
                @foreach ($reflexions as $index => $reflexion)
                    <blockquote class="carte flex flex-col p-8" data-apparition data-delai="{{ $index * 90 }}">
                        <span class="font-titre text-6xl leading-none text-or-400" aria-hidden="true">“</span>
                        <p class="mt-2 flex-1 font-titre text-xl leading-8 font-bold">{{ $reflexion->titre }}</p>
                        <footer class="mt-6 font-mono text-xs text-slate-500">— {{ $profil->nom_complet }}</footer>
                    </blockquote>
                @endforeach
            </div>
        </section>
    @endif

    <x-appel-contact />
</x-site.mise-en-page>
