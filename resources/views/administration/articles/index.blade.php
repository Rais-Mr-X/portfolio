<x-administration.mise-en-page titre="Blog">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="font-titre text-3xl font-extrabold">Blog</h1>
            <p class="mt-1 text-sm text-slate-500">Articles rédigés en Markdown. Une date future programme la publication.</p>
        </div>
        <a href="{{ route('administration.articles.create') }}" class="bouton-principal">Nouvel article</a>
    </div>
    <div class="mt-6 grid gap-2">
        @forelse ($articles as $article)
            <div class="carte flex flex-wrap items-center justify-between gap-3 p-4">
                <span>
                    <span class="font-semibold">{{ $article->titre }}</span>
                    <span class="block text-sm text-slate-500">{{ $article->categorie }} · {{ $article->publie_le?->translatedFormat('d M Y, H:i') }} ·
                        @if (! $article->publie) brouillon @elseif ($article->publie_le?->isFuture()) programmé @else en ligne @endif
                    </span>
                </span>
                <span class="text-sm whitespace-nowrap">
                    @if ($article->estVisible())<a class="text-slate-500" href="{{ route('blog.afficher', $article) }}" target="_blank">Voir</a>@endif
                    <a class="ml-3 font-semibold text-bleu-700 dark:text-or-300" href="{{ route('administration.articles.edit', $article) }}">Modifier</a>
                    <form class="inline" method="POST" action="{{ route('administration.articles.destroy', $article) }}">@csrf @method('DELETE')<button class="ml-3 text-red-600" onclick="return confirm('Supprimer cet article ?')">Supprimer</button></form>
                </span>
            </div>
        @empty
            <p class="carte p-8 text-center text-slate-500">Aucun article. Écrivez le premier !</p>
        @endforelse
    </div>
    <div class="mt-6">{{ $articles->links() }}</div>
</x-administration.mise-en-page>
