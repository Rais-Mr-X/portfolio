<x-administration.mise-en-page titre="Compétences">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <h1 class="font-titre text-3xl font-bold">Compétences</h1>
        <a class="bouton-principal" href="{{ route('administration.competences.create') }}">Ajouter</a>
    </div>
    <form class="mt-6 flex gap-2">
        <input class="w-full max-w-xs rounded-xl border border-slate-300 bg-transparent px-3.5 py-2 text-sm dark:border-white/15" name="recherche" value="{{ request('recherche') }}" placeholder="Rechercher">
        <button class="bouton-contour py-2">Rechercher</button>
    </form>
    <div class="mt-6 grid gap-2">
        @foreach ($competences as $competence)
            <div class="carte flex flex-wrap items-center justify-between gap-3 p-4">
                <span><span class="font-semibold">{{ $competence->nom }}</span> <span class="text-sm text-slate-500">· {{ $competence->categorie }} · {{ $competence->niveau->libelle() }}{{ $competence->active ? '' : ' · masquée' }}</span></span>
                <span class="text-sm whitespace-nowrap">
                    <a class="font-semibold text-bleu-700 dark:text-or-300" href="{{ route('administration.competences.edit', $competence) }}">Modifier</a>
                    <form class="inline" method="POST" action="{{ route('administration.competences.destroy', $competence) }}">
                        @csrf
                        @method('DELETE')
                        <button class="ml-3 text-red-600" onclick="return confirm('Supprimer cette compétence ?')">Supprimer</button>
                    </form>
                </span>
            </div>
        @endforeach
    </div>
    <div class="mt-6">{{ $competences->links() }}</div>
</x-administration.mise-en-page>
