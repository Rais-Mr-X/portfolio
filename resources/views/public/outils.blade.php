<x-site.mise-en-page titre="Boîte à outils" description="Les logiciels et services qu’Israël Mukadi utilise réellement pour concevoir, développer, créer et communiquer.">
    <x-entete-page surtitre="Boîte à outils" titre="Les outils de l’atelier.">
        Les logiciels et services que j’utilise vraiment pour analyser, concevoir, développer, et bientôt photographier et communiquer. Pas de liste pour impressionner : seulement ce qui sert.
    </x-entete-page>

    <section class="conteneur py-16 md:py-24">
        <div class="grid gap-6 lg:grid-cols-2 2xl:grid-cols-3">
            @forelse ($outils as $categorie => $liste)
                <article class="carte-puce p-7" data-apparition>
                    <h2 class="flex items-center gap-3 font-titre text-xl font-extrabold"><span class="led"></span>{{ $categorie }}</h2>
                    <ul class="mt-6 grid gap-4">
                        @foreach ($liste as $outil)
                            <li class="flex items-start gap-4">
                                <span class="grid size-11 shrink-0 place-items-center rounded-xl bg-bleu-600 font-titre text-lg font-extrabold text-or-300">{{ mb_strtoupper(mb_substr($outil->nom, 0, 1)) }}</span>
                                <span>
                                    @if ($outil->lien)
                                        <a href="{{ $outil->lien }}" target="_blank" rel="noopener nofollow" class="font-semibold hover:text-bleu-700 dark:hover:text-or-300">{{ $outil->nom }} <x-icone nom="externe" class="inline size-3.5 opacity-50" /></a>
                                    @else
                                        <span class="font-semibold">{{ $outil->nom }}</span>
                                    @endif
                                    @if ($outil->usage)
                                        <span class="mt-0.5 block text-sm leading-6 text-slate-600 dark:text-slate-300">{{ $outil->usage }}</span>
                                    @endif
                                </span>
                            </li>
                        @endforeach
                    </ul>
                </article>
            @empty
                <p class="carte col-span-full p-10 text-center text-slate-500">La boîte à outils se remplit bientôt.</p>
            @endforelse
        </div>
    </section>

    <x-appel-contact />
</x-site.mise-en-page>
