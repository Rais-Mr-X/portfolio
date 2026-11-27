<x-administration.mise-en-page titre="Contacts CRM">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="font-titre text-3xl font-extrabold">Contacts</h1>
            <p class="mt-1 text-sm text-slate-500">Prospects, clients et partenaires. Un message reçu sur le site se transforme en contact en un clic.</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('administration.missions.index') }}" class="bouton-contour">Pipeline</a>
            <a href="{{ route('administration.contacts.create') }}" class="bouton-principal">Nouveau contact</a>
        </div>
    </div>
    <form class="mt-6 flex flex-wrap gap-2">
        <input name="recherche" value="{{ request('recherche') }}" placeholder="Nom, organisation, e-mail" class="w-full max-w-xs rounded-xl border border-slate-300 bg-transparent px-3.5 py-2 text-sm dark:border-white/15">
        <select name="type" class="rounded-xl border border-slate-300 bg-transparent px-3.5 py-2 text-sm dark:border-white/15 dark:bg-bleu-950">
            <option value="">Tous les types</option>
            @foreach (\App\Enums\TypeContactCrm::cases() as $type)
                <option value="{{ $type->value }}" @selected($typeActif === $type)>{{ $type->libelle() }}</option>
            @endforeach
        </select>
        <button class="bouton-contour py-2">Filtrer</button>
    </form>
    <div class="carte mt-6 overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="text-xs text-slate-500 uppercase"><tr class="border-b border-slate-200 dark:border-white/10"><th class="p-3">Contact</th><th class="p-3">Type</th><th class="p-3">Coordonnées</th><th class="p-3">Missions</th></tr></thead>
            <tbody>
                @forelse ($contacts as $contact)
                    <tr class="border-b border-slate-100 hover:bg-bleu-50/50 dark:border-white/5 dark:hover:bg-white/5">
                        <td class="p-3"><a href="{{ route('administration.contacts.show', $contact) }}" class="font-semibold text-bleu-700 dark:text-or-300">{{ $contact->nom }}</a>@if ($contact->organisation)<span class="block text-slate-500">{{ $contact->organisation }}</span>@endif</td>
                        <td class="p-3">{{ $contact->type->libelle() }}</td>
                        <td class="p-3 text-slate-500">{{ $contact->email }}@if ($contact->telephone)<span class="block">{{ $contact->telephone }}</span>@endif</td>
                        <td class="p-3 font-mono">{{ $contact->missions_count }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="p-8 text-center text-slate-500">Aucun contact pour le moment.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-6">{{ $contacts->links() }}</div>
</x-administration.mise-en-page>
