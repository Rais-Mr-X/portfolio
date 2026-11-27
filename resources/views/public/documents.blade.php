<x-site.mise-en-page titre="Documents" description="Portfolio PDF, rapports d’activité et présentations d’Israël Mukadi, à télécharger.">
    <x-entete-page surtitre="Documents" titre="À lire, à télécharger, à partager.">
        Mon portfolio en PDF, mes rapports d’activité annuels et mes présentations : tout ce qu’il faut pour me connaître hors ligne.
    </x-entete-page>

    <section class="conteneur py-20 md:py-28">
        @forelse ($documents as $type => $liste)
            <div class="mb-16 last:mb-0">
                <h2 class="flex items-center gap-3 font-titre text-2xl font-extrabold" data-apparition><span class="led"></span>{{ $type }}</h2>
                <div class="mt-8 grid gap-6 sm:grid-cols-2 xl:grid-cols-4">
                    @foreach ($liste as $index => $document)
                        <article class="carte-interactive group flex flex-col" data-apparition data-delai="{{ $index * 80 }}">
                            <x-motif.coin-puce />
                            @if ($document->url_couverture)
                                <img src="{{ $document->url_couverture }}" alt="Couverture : {{ $document->titre }}" class="aspect-[3/4] w-full object-cover" loading="lazy">
                            @else
                                <div class="texture-circuit relative grid aspect-[3/4] place-items-center bg-bleu-600" aria-hidden="true">
                                    <div class="grid h-40 w-32 place-items-center rounded-xl border-4 border-or-300 bg-bleu-700 shadow-xl transition duration-500 group-hover:-rotate-3">
                                        <span class="font-mono text-xl font-bold text-or-300">{{ $document->extension() }}</span>
                                    </div>
                                </div>
                            @endif
                            <div class="flex flex-1 flex-col p-6">
                                <p class="font-mono text-[11px] tracking-wider text-slate-500 uppercase">{{ $document->extension() }} · {{ $document->taille_lisible }}@if ($document->annee) · {{ $document->annee }}@endif</p>
                                <h3 class="mt-2 text-lg font-extrabold">{{ $document->titre }}</h3>
                                @if ($document->description)
                                    <p class="mt-2 flex-1 text-sm leading-6 text-slate-600 dark:text-slate-300">{{ $document->description }}</p>
                                @endif
                                <a href="{{ route('documents.telecharger', $document) }}" class="bouton-principal mt-6 after:absolute after:inset-0"><x-icone nom="telecharger" class="size-4" /> Télécharger</a>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        @empty
            <div class="carte mx-auto max-w-2xl p-12 text-center" data-apparition>
                <x-motif.racine class="mx-auto w-40" />
                <p class="mt-6 font-titre text-xl font-extrabold">Les premiers documents arrivent bientôt.</p>
                <p class="mt-2 text-slate-600 dark:text-slate-300">En attendant, le plus simple est de m’écrire.</p>
                <a href="{{ route('contact') }}" class="bouton-principal mt-6">Me contacter</a>
            </div>
        @endforelse
    </section>

    <x-appel-contact />
</x-site.mise-en-page>
