<x-site.mise-en-page titre="Services & tarifs" description="Applications web, systèmes de gestion, sites web, mise en ligne, maintenance, community management et rédaction web : services et tarifs indicatifs.">
    <x-entete-page surtitre="Services & tarifs" titre="Le bon traitement pour votre organisation.">
        Je ne vends pas de la technologie pour la technologie. Je pars de votre réalité, puis je propose la réponse la plus simple qui règle vraiment le problème : le code d’abord, et la communication qui le fait connaître.
        <x-slot:actions>
            <a href="{{ route('contact') }}" class="bouton-principal">Demander un diagnostic</a>
            <a href="#conditions" class="bouton-contour">Conditions</a>
        </x-slot:actions>
    </x-entete-page>

    @foreach ($services as $domaine => $servicesDuDomaine)
        <section class="conteneur py-16 md:py-24">
            @if ($services->count() > 1)
                <p class="surtitre mb-10" data-apparition>{{ $domaine }}</p>
            @endif

            <div class="grid gap-20">
                @foreach ($servicesDuDomaine as $index => $service)
                    <article id="{{ $service->slug }}" class="grid scroll-mt-28 gap-10 border-t border-slate-200 pt-14 first:border-0 first:pt-0 xl:grid-cols-[1fr_1.6fr] xl:gap-20 dark:border-white/10">
                        <div data-apparition>
                            <span class="grid size-14 place-items-center rounded-2xl bg-bleu-600 font-mono text-lg font-bold text-or-300">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                            <h2 class="mt-6 text-3xl leading-tight font-extrabold tracking-tight sm:text-4xl">{{ $service->titre }}</h2>
                            <p class="mt-5 text-lg leading-8 text-slate-600 dark:text-slate-300">{{ $service->resume }}</p>
                            @if ($service->exemples)
                                <ul class="mt-6 grid gap-3">
                                    @foreach ($service->exemples as $exemple)
                                        <li class="flex items-center gap-3"><x-motif.gingembre class="h-5 shrink-0" />{{ $exemple }}</li>
                                    @endforeach
                                </ul>
                            @endif
                        </div>

                        @if ($service->formules)
                            <div class="grid gap-5 md:grid-cols-2">
                                @foreach ($service->formules as $rang => $formule)
                                    <div @class([
                                        'carte-puce flex flex-col p-7',
                                        'border-bleu-600! ring-4 ring-bleu-100 dark:ring-bleu-900' => $rang === 1,
                                    ]) data-apparition data-delai="{{ $rang * 90 }}">
                                        <p class="font-mono text-xs font-bold tracking-widest text-bleu-600 uppercase dark:text-or-300">{{ $formule['nom'] }}</p>
                                        <p class="mt-4 font-titre text-3xl font-extrabold">{{ $formule['prix'] }}</p>
                                        <p class="mt-4 flex-1 leading-7 text-slate-600 dark:text-slate-300">{{ $formule['description'] }}</p>
                                        <a href="{{ route('contact', ['sujet' => $service->titre.' — '.$formule['nom']]) }}" @class(['mt-8', 'bouton-principal' => $rang === 1, 'bouton-contour' => $rang !== 1])>Choisir</a>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </article>
                @endforeach
            </div>
        </section>
    @endforeach

    {{-- Méthode --}}
    @if ($methode->isNotEmpty())
        <section class="relative overflow-hidden bg-bleu-950 py-24 text-white">
            <div class="texture-circuit absolute inset-0 opacity-[0.08]" aria-hidden="true"></div>
            <div class="conteneur relative">
                <p class="surtitre text-or-300" data-apparition>Comment se déroule une prestation</p>
                <h2 class="titre-section mt-5" data-apparition>Un circuit clair, du besoin à la livraison.</h2>
                <ol class="mt-14 grid gap-px overflow-hidden rounded-3xl border border-white/10 bg-white/10 md:grid-cols-2 xl:grid-cols-4">
                    @foreach ($methode as $index => $etape)
                        <li class="bg-bleu-950 p-8" data-apparition data-delai="{{ $index * 90 }}">
                            <span class="font-mono text-sm font-bold text-or-300">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span>
                            <h3 class="mt-6 text-xl font-extrabold">{{ $etape->titre }}</h3>
                            <p class="mt-3 leading-7 text-bleu-200">{{ $etape->texte }}</p>
                        </li>
                    @endforeach
                </ol>
            </div>
        </section>
    @endif

    {{-- Conditions --}}
    <section id="conditions" class="conteneur grid scroll-mt-28 gap-12 py-24 lg:grid-cols-2">
        <div>
            <p class="surtitre" data-apparition>Conditions</p>
            <h2 class="titre-section mt-5" data-apparition>Des engagements définis avant le démarrage.</h2>
        </div>
        <ul class="grid gap-5 text-slate-700 dark:text-slate-200">
            @foreach ([
                'Devis' => 'Chaque projet fait l’objet d’une proposition précisant le périmètre, les livrables, les délais, les modalités de paiement et la durée de validité.',
                'Paiement' => 'Un acompte de 40 à 50 % peut être demandé au démarrage ; les paiements intermédiaires et le solde sont définis dans le devis.',
                'Évolutions' => 'Toute demande hors du périmètre initial fait l’objet d’une estimation complémentaire.',
                'Frais tiers' => 'Hébergement, nom de domaine, licences, SMS ou passerelles de paiement sont identifiés séparément.',
            ] as $titre => $texte)
                <li class="carte p-6" data-apparition>
                    <p class="font-titre font-extrabold">{{ $titre }}</p>
                    <p class="mt-2 leading-7">{{ $texte }}</p>
                </li>
            @endforeach
            <li class="text-sm text-slate-500" data-apparition>Les tarifs sont indicatifs : le montant final dépend du périmètre, de la complexité, des délais et des intégrations.</li>
        </ul>
    </section>

    <x-appel-contact />
</x-site.mise-en-page>
