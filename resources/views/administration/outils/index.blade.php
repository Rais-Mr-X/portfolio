<x-administration.mise-en-page titre="Boîte à outils">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="font-titre text-3xl font-extrabold">Boîte à outils</h1>
            <p class="mt-1 text-sm text-slate-500">Logiciels et services réellement utilisés, affichés sur la page publique « Boîte à outils ».</p>
        </div>
        <a href="{{ route('administration.outils.create') }}" class="bouton-principal">Ajouter un outil</a>
    </div>
    @forelse ($outils as $categorie => $liste)
        <h2 class="mt-8 font-titre text-lg font-extrabold">{{ $categorie }}</h2>
        <div class="mt-3 grid gap-2">
            @foreach ($liste as $outil)
                <div class="carte flex flex-wrap items-center justify-between gap-3 p-4">
                    <span><span class="font-semibold">{{ $outil->nom }}</span><span class="block text-sm text-slate-500">{{ $outil->usage }}{{ $outil->actif ? '' : ' · masqué' }}</span></span>
                    <span class="text-sm whitespace-nowrap">
                        <a class="font-semibold text-bleu-700 dark:text-or-300" href="{{ route('administration.outils.edit', $outil) }}">Modifier</a>
                        <form class="inline" method="POST" action="{{ route('administration.outils.destroy', $outil) }}">@csrf @method('DELETE')<button class="ml-3 text-red-600" onclick="return confirm('Supprimer cet outil ?')">Supprimer</button></form>
                    </span>
                </div>
            @endforeach
        </div>
    @empty
        <p class="carte mt-6 p-8 text-center text-slate-500">Aucun outil pour le moment.</p>
    @endforelse
</x-administration.mise-en-page>
