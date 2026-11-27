<x-administration.mise-en-page titre="Réseaux sociaux">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <h1 class="font-titre text-3xl font-extrabold">Réseaux sociaux</h1>
        <a href="{{ route('administration.reseaux.create') }}" class="bouton-principal">Ajouter un réseau</a>
    </div>
    <div class="mt-6 grid gap-3">
        @foreach ($reseaux as $reseau)
            <div class="carte flex flex-wrap items-center justify-between gap-3 p-4">
                <span class="flex items-center gap-4">
                    <span class="grid size-10 place-items-center rounded-xl bg-bleu-50 text-bleu-700 dark:bg-bleu-900 dark:text-or-300"><x-icone :nom="$reseau->icone" /></span>
                    <span><span class="font-semibold">{{ $reseau->nom }}</span><span class="block text-sm break-all text-slate-500">{{ $reseau->url }}{{ $reseau->actif ? '' : ' · masqué' }}</span></span>
                </span>
                <span class="text-sm whitespace-nowrap">
                    <a class="font-semibold text-bleu-700 dark:text-or-300" href="{{ route('administration.reseaux.edit', $reseau) }}">Modifier</a>
                    <form class="inline" method="POST" action="{{ route('administration.reseaux.destroy', $reseau) }}">@csrf @method('DELETE')<button class="ml-3 text-red-600" onclick="return confirm('Supprimer ce réseau ?')">Supprimer</button></form>
                </span>
            </div>
        @endforeach
    </div>
</x-administration.mise-en-page>
