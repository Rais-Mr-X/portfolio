<x-administration.mise-en-page titre="Projets">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <h1 class="font-titre text-3xl font-bold">Projets</h1>
        <a href="{{ route('administration.projets.create') }}" class="bouton-principal">Nouveau projet</a>
    </div>
    <form class="mt-6 flex gap-2">
        <input name="recherche" value="{{ request('recherche') }}" placeholder="Rechercher un projet" class="w-full max-w-xs rounded-xl border border-slate-300 bg-transparent px-3.5 py-2 text-sm dark:border-white/15">
        <button class="bouton-contour py-2">Rechercher</button>
    </form>
    <div class="mt-6 overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="text-xs text-slate-500 uppercase">
                <tr class="border-b border-slate-200 dark:border-white/10"><th class="p-3">Titre</th><th class="p-3">Nature / statut</th><th class="p-3">Site</th><th class="p-3"></th></tr>
            </thead>
            <tbody>
                @foreach ($projets as $projet)
                    <tr class="border-b border-slate-100 dark:border-white/5">
                        <td class="p-3 font-semibold">{{ $projet->titre }}</td>
                        <td class="p-3"><div class="flex flex-wrap gap-1.5"><x-badge-projet :projet="$projet" /></div></td>
                        <td class="p-3">{{ $projet->publie ? 'Publié' : 'Masqué' }}</td>
                        <td class="p-3 text-right whitespace-nowrap">
                            <a class="font-semibold text-bleu-700 dark:text-or-300" href="{{ route('administration.projets.edit', $projet) }}">Modifier</a>
                            <form class="inline" method="POST" action="{{ route('administration.projets.destroy', $projet) }}">
                                @csrf
                                @method('DELETE')
                                <button class="ml-3 text-red-600" onclick="return confirm('Supprimer ce projet ?')">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-6">{{ $projets->links() }}</div>
</x-administration.mise-en-page>
