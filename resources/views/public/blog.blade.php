<x-site.mise-en-page titre="Blog" description="Articles d’Israël Mukadi : digitalisation, développement web, solutions numériques, photographie et communication digitale.">
    <x-entete-page surtitre="Blog" titre="Expliquer la technologie autrement.">
        Des problèmes concrets, des solutions expliquées simplement, et ce que j’apprends en construisant. Pour les organisations, les curieux et les développeurs.
    </x-entete-page>

    <section class="conteneur py-16 md:py-24">
        @if ($categories->count() > 1)
            <nav class="mb-10 flex flex-wrap gap-2" aria-label="Catégories">
                <a href="{{ route('blog.index') }}" @class(['rounded-full border px-4 py-2 text-sm font-semibold transition', 'border-bleu-600 bg-bleu-600 text-white' => ! $categorieActive, 'border-slate-300 hover:border-bleu-400 dark:border-white/15' => $categorieActive])>Tous les articles</a>
                @foreach ($categories as $categorie)
                    <a href="{{ route('blog.index', ['categorie' => $categorie]) }}" @class(['rounded-full border px-4 py-2 text-sm font-semibold transition', 'border-bleu-600 bg-bleu-600 text-white' => $categorieActive === $categorie, 'border-slate-300 hover:border-bleu-400 dark:border-white/15' => $categorieActive !== $categorie])>{{ $categorie }}</a>
                @endforeach
            </nav>
        @endif

        <div class="grid gap-6 md:grid-cols-2 xl:grid-cols-3">
            @forelse ($articles as $index => $article)
                <article class="carte-interactive group flex flex-col" data-apparition data-delai="{{ ($index % 3) * 80 }}">
                    <x-motif.coin-puce />
                    @if ($article->url_couverture)
                        <img src="{{ $article->url_couverture }}" alt="" class="aspect-[16/9] w-full object-cover transition duration-700 group-hover:scale-105" loading="lazy">
                    @else
                        <div class="texture-circuit grid aspect-[16/9] place-items-center bg-bleu-600" aria-hidden="true"><x-motif.racine class="w-32" /></div>
                    @endif
                    <div class="flex flex-1 flex-col p-6">
                        <p class="font-mono text-[11px] tracking-wider text-bleu-600 uppercase dark:text-or-300">{{ $article->categorie }} · {{ $article->publie_le->translatedFormat('d M Y') }} · {{ $article->minutesDeLecture() }} min</p>
                        <h2 class="mt-3 text-xl leading-snug font-extrabold">{{ $article->titre }}</h2>
                        <p class="mt-3 flex-1 leading-7 text-slate-600 dark:text-slate-300">{{ $article->extrait }}</p>
                        <a href="{{ route('blog.afficher', $article) }}" class="mt-6 inline-flex items-center gap-2 text-sm font-bold text-bleu-700 after:absolute after:inset-0 dark:text-or-300">Lire l’article <x-icone nom="fleche" class="size-4 transition group-hover:translate-x-1" /></a>
                    </div>
                </article>
            @empty
                <div class="carte col-span-full mx-auto max-w-2xl p-12 text-center">
                    <x-motif.racine class="mx-auto w-40" />
                    <p class="mt-6 font-titre text-xl font-extrabold">Les premiers articles arrivent bientôt.</p>
                    <p class="mt-2 text-slate-600 dark:text-slate-300">En attendant, mes réflexions sont sur mes réseaux sociaux.</p>
                </div>
            @endforelse
        </div>

        <div class="mt-12">{{ $articles->links() }}</div>
    </section>

    <x-appel-contact />
</x-site.mise-en-page>
