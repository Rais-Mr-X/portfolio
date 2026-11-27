<x-administration.mise-en-page titre="Parcours">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <h1 class="font-titre text-3xl font-bold">Parcours</h1>
        <a class="bouton-principal" href="{{ route('administration.experiences.create') }}">Ajouter une étape</a>
    </div>
    <div class="mt-6 grid gap-2">
        @foreach ($experiences as $experience)
            <div class="carte flex flex-wrap items-center justify-between gap-3 p-4">
                <span>
                    <span class="font-semibold">{{ $experience->poste }}</span>
                    <span class="block text-sm text-slate-500">{{ $experience->organisation }} · {{ $experience->periode() }} · {{ $experience->type->libelle() }}{{ $experience->publie ? '' : ' · masquée' }}</span>
                </span>
                <span class="text-sm whitespace-nowrap">
                    <a class="font-semibold text-bleu-700 dark:text-or-300" href="{{ route('administration.experiences.edit', $experience) }}">Modifier</a>
                    <form class="inline" method="POST" action="{{ route('administration.experiences.destroy', $experience) }}">
                        @csrf
                        @method('DELETE')
                        <button class="ml-3 text-red-600" onclick="return confirm('Supprimer cette étape ?')">Supprimer</button>
                    </form>
                </span>
            </div>
        @endforeach
    </div>
    <div class="mt-6">{{ $experiences->links() }}</div>
</x-administration.mise-en-page>
