<x-administration.mise-en-page titre="Formations & distinctions">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <h1 class="font-titre text-3xl font-bold">Formations & distinctions</h1>
        <a class="bouton-principal" href="{{ route('administration.certifications.create') }}">Ajouter</a>
    </div>
    <div class="mt-6 grid gap-2">
        @foreach ($certifications as $certification)
            <div class="carte flex flex-wrap items-center justify-between gap-3 p-4">
                <span>
                    <span class="font-semibold">{{ $certification->titre }}</span>
                    <span class="block text-sm text-slate-500">{{ $certification->organisme }} · {{ $certification->type->libelle() }}{{ $certification->publie ? '' : ' · masquée' }}</span>
                </span>
                <span class="text-sm whitespace-nowrap">
                    <a class="font-semibold text-bleu-700 dark:text-or-300" href="{{ route('administration.certifications.edit', $certification) }}">Modifier</a>
                    <form class="inline" method="POST" action="{{ route('administration.certifications.destroy', $certification) }}">
                        @csrf
                        @method('DELETE')
                        <button class="ml-3 text-red-600" onclick="return confirm('Supprimer cet élément ?')">Supprimer</button>
                    </form>
                </span>
            </div>
        @endforeach
    </div>
    <div class="mt-6">{{ $certifications->links() }}</div>
</x-administration.mise-en-page>
