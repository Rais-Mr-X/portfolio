<x-site.mise-en-page titre="Parcours" description="Formations, expériences, missions de terrain, certifications et événements d’Israël Mukadi.">
    <x-entete-page surtitre="Parcours" titre="Apprendre, construire, recommencer.">
        Des études en informatique, une startup, une mission de terrain nationale et beaucoup de formations : voici le chemin, avec ses réussites et ses leçons.
    </x-entete-page>

    <section class="conteneur grid gap-16 py-20 md:py-28 xl:grid-cols-[1.5fr_1fr] xl:gap-24">
        <div>
            <p class="surtitre" data-apparition>La frise</p>
            <ol class="relative mt-10 grid gap-10">
                <span class="absolute top-2 bottom-2 left-[15px] w-0.5 bg-bleu-100 dark:bg-bleu-900" aria-hidden="true"></span>
                @forelse ($etapes as $index => $etape)
                    <li class="relative grid grid-cols-[32px_1fr] gap-6" data-apparition data-delai="{{ min($index, 4) * 60 }}">
                        <span class="relative z-10 mt-1 grid size-8 place-items-center rounded-lg bg-bleu-600 ring-4 ring-papier dark:ring-nuit" aria-hidden="true">
                            <span class="size-2.5 rounded-sm bg-or-300 {{ $etape->en_cours ? 'animate-led' : '' }}"></span>
                        </span>
                        <article class="carte p-7">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="rounded-md bg-bleu-50 px-2 py-1 font-mono text-[11px] font-semibold text-bleu-700 dark:bg-bleu-900/60 dark:text-bleu-200">{{ $etape->periode() }}</span>
                                <span class="rounded-md bg-or-100 px-2 py-1 font-mono text-[11px] font-semibold text-or-700 dark:bg-or-700/20 dark:text-or-200">{{ $etape->type->libelle() }}</span>
                            </div>
                            <h2 class="mt-4 text-xl font-extrabold sm:text-2xl">{{ $etape->poste }}</h2>
                            <p class="mt-1 font-semibold text-bleu-700 dark:text-bleu-300">{{ $etape->organisation }}@if ($etape->lieu) <span class="font-normal text-slate-500">· {{ $etape->lieu }}</span>@endif</p>
                            <p class="mt-4 leading-7 text-slate-600 dark:text-slate-300">{{ $etape->description }}</p>
                            @if ($etape->lecon)
                                <div class="mt-5 flex gap-4 rounded-2xl border border-gingembre-200 bg-gingembre-50 p-5 dark:border-gingembre-700/40 dark:bg-gingembre-700/10">
                                    <x-motif.gingembre class="h-6 shrink-0" />
                                    <p class="leading-7 text-slate-700 dark:text-slate-200"><span class="font-semibold">Ce que j’en retiens :</span> {{ $etape->lecon }}</p>
                                </div>
                            @endif
                        </article>
                    </li>
                @empty
                    <li class="text-slate-500">Le parcours détaillé arrive bientôt.</li>
                @endforelse
            </ol>
        </div>

        <aside>
            <p class="surtitre" data-apparition>Formations & distinctions</p>
            <div class="mt-10 grid gap-10">
                @forelse ($distinctions as $type => $elements)
                    <div data-apparition>
                        <h2 class="flex items-center gap-3 font-titre text-lg font-extrabold"><span class="led"></span>{{ $type }}</h2>
                        <ul class="mt-4 grid gap-3">
                            @foreach ($elements as $distinction)
                                <li class="carte p-5">
                                    <p class="font-semibold">{{ $distinction->titre }}</p>
                                    <p class="mt-1 text-sm text-slate-500">{{ $distinction->organisme }}@if ($distinction->date_obtention) · {{ $distinction->date_obtention->format('Y') }}@endif @if ($distinction->en_cours)· <span class="font-semibold text-gingembre-600 dark:text-gingembre-400">en cours</span>@endif</p>
                                    @if ($distinction->description)
                                        <p class="mt-2 text-sm leading-6 text-slate-600 dark:text-slate-300">{{ $distinction->description }}</p>
                                    @endif
                                    @if ($distinction->lien_preuve)
                                        <a href="{{ $distinction->lien_preuve }}" target="_blank" rel="noopener" class="mt-3 inline-flex items-center gap-1.5 text-sm font-semibold text-bleu-700 dark:text-or-300">Vérifier <x-icone nom="externe" class="size-3.5" /></a>
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @empty
                    <p class="text-slate-500">Les formations et distinctions arrivent bientôt.</p>
                @endforelse
            </div>
        </aside>
    </section>

    <x-appel-contact />
</x-site.mise-en-page>
