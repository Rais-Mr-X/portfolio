<x-administration.mise-en-page titre="Documents">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="font-titre text-3xl font-extrabold">Documents</h1>
            <p class="mt-1 text-sm text-slate-500">Portfolio PDF, rapports d’activité annuels, présentations… téléchargeables depuis la page Documents.</p>
        </div>
        <a href="{{ route('administration.documents.create') }}" class="bouton-principal">Ajouter un document</a>
    </div>
    <div class="mt-6 grid gap-3">
        @forelse ($documents as $document)
            <div class="carte flex flex-wrap items-center justify-between gap-3 p-4">
                <span class="flex items-center gap-4">
                    <span class="grid size-12 place-items-center rounded-xl bg-bleu-600 font-mono text-[11px] font-bold text-or-300">{{ $document->extension() }}</span>
                    <span><span class="font-semibold">{{ $document->titre }}</span><span class="block text-sm text-slate-500">{{ $document->type->libelle() }}@if ($document->annee) · {{ $document->annee }}@endif · {{ $document->taille_lisible }}{{ $document->publie ? '' : ' · masqué' }}</span></span>
                </span>
                <span class="text-sm whitespace-nowrap">
                    <a class="font-semibold text-bleu-700 dark:text-or-300" href="{{ route('administration.documents.edit', $document) }}">Modifier</a>
                    <form class="inline" method="POST" action="{{ route('administration.documents.destroy', $document) }}">@csrf @method('DELETE')<button class="ml-3 text-red-600" onclick="return confirm('Supprimer ce document et son fichier ?')">Supprimer</button></form>
                </span>
            </div>
        @empty
            <p class="carte p-8 text-center text-slate-500">Aucun document pour le moment. Ajoutez votre portfolio PDF ou votre rapport d’activité.</p>
        @endforelse
    </div>
</x-administration.mise-en-page>
