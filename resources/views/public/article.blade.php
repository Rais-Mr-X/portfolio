@php
    $donneesArticle = array_filter([
        '@context' => 'https://schema.org',
        '@type' => 'BlogPosting',
        'headline' => $article->titre,
        'description' => $article->extrait,
        'datePublished' => $article->publie_le->toAtomString(),
        'dateModified' => $article->updated_at->toAtomString(),
        'image' => $article->url_couverture,
        'url' => route('blog.afficher', $article),
        'author' => ['@id' => route('accueil').'#personne'],
    ]);
@endphp

@push('donnees-structurees')
    <script type="application/ld+json">{!! json_encode($donneesArticle, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
@endpush

<x-site.mise-en-page :titre="$article->titre" :description="$article->extrait" :image="$article->url_couverture">
    <article>
        <header class="relative overflow-hidden border-b border-slate-200 bg-white dark:border-white/10 dark:bg-bleu-950/40">
            <div class="texture-points absolute inset-0 opacity-60 dark:opacity-30" aria-hidden="true"></div>
            <div class="conteneur relative max-w-5xl py-14 md:py-20">
                <a href="{{ route('blog.index') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-bleu-700 dark:text-or-300"><x-icone nom="fleche" class="size-4 rotate-180" /> Tous les articles</a>
                <p class="mt-10 font-mono text-xs tracking-wider text-bleu-600 uppercase dark:text-or-300">{{ $article->categorie }} · {{ $article->publie_le->translatedFormat('d F Y') }} · {{ $article->minutesDeLecture() }} min de lecture</p>
                <h1 class="mt-4 text-4xl leading-[1.08] font-extrabold tracking-tight sm:text-5xl xl:text-6xl">{{ $article->titre }}</h1>
                <p class="mt-6 text-xl leading-8 text-slate-600 dark:text-slate-300">{{ $article->extrait }}</p>
                <div class="mt-8 flex items-center gap-3">
                    <img src="{{ $profil->urlPhoto() }}" alt="" class="size-11 rounded-full object-cover ring-2 ring-or-300">
                    <span class="text-sm"><span class="block font-semibold">{{ $profil->nom_complet }}</span><span class="text-slate-500">{{ $profil->titre_professionnel }}</span></span>
                </div>
            </div>
        </header>

        <div class="conteneur max-w-5xl py-14 md:py-20">
            @if ($article->url_couverture)
                <img src="{{ $article->url_couverture }}" alt="" class="mb-14 w-full rounded-3xl">
            @endif
            <div class="contenu-article mx-auto max-w-3xl">{{ $article->contenuHtml() }}</div>

            <aside class="mx-auto mt-16 flex max-w-3xl flex-wrap items-center justify-between gap-6 rounded-3xl border border-gingembre-200 bg-gingembre-50 p-7 dark:border-gingembre-700/40 dark:bg-gingembre-700/10">
                <div class="flex items-center gap-4">
                    <x-motif.gingembre class="h-8 shrink-0" />
                    <p class="font-titre text-lg font-extrabold">Ce sujet vous parle pour votre organisation&nbsp;?</p>
                </div>
                <a href="{{ route('contact', ['sujet' => 'Suite à l’article : '.$article->titre]) }}" class="bouton-principal">Parlons-en</a>
            </aside>
        </div>
    </article>

    @if ($suggestions->isNotEmpty())
        <section class="conteneur pb-16">
            <p class="surtitre">À lire aussi</p>
            <div class="mt-8 grid gap-6 md:grid-cols-3">
                @foreach ($suggestions as $suggestion)
                    <a href="{{ route('blog.afficher', $suggestion) }}" class="carte-interactive group block p-6">
                        <x-motif.coin-puce />
                        <p class="font-mono text-[11px] tracking-wider text-slate-500 uppercase">{{ $suggestion->categorie }}</p>
                        <h3 class="mt-2 text-lg font-extrabold">{{ $suggestion->titre }}</h3>
                        <span class="mt-4 inline-flex items-center gap-2 text-sm font-semibold text-bleu-700 dark:text-or-300">Lire <x-icone nom="fleche" class="size-4 transition group-hover:translate-x-1" /></span>
                    </a>
                @endforeach
            </div>
        </section>
    @endif
</x-site.mise-en-page>
