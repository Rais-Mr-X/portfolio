<x-administration.mise-en-page :titre="$mission->titre">
    <a href="{{ route('administration.missions.index') }}" class="text-sm font-semibold text-bleu-700 dark:text-or-300">← Pipeline</a>
    <div class="mt-6 grid gap-6 xl:grid-cols-[1.2fr_1fr]">
        <section class="carte p-7">
            <div class="flex flex-wrap items-center gap-2">
                <span class="rounded-md bg-bleu-50 px-2 py-1 font-mono text-xs font-semibold text-bleu-700 dark:bg-bleu-900/60 dark:text-bleu-200">{{ $mission->statut->libelle() }}</span>
                @if ($mission->domaine)<span class="rounded-md bg-or-100 px-2 py-1 font-mono text-xs font-semibold text-or-700 dark:bg-or-700/20 dark:text-or-200">{{ $mission->domaine }}</span>@endif
                @if ($mission->estEnRetard())<span class="rounded-md bg-red-50 px-2 py-1 font-mono text-xs font-semibold text-red-700">En retard</span>@endif
            </div>
            <h1 class="mt-4 font-titre text-3xl font-extrabold">{{ $mission->titre }}</h1>
            @if ($mission->contact)<a href="{{ route('administration.contacts.show', $mission->contact) }}" class="mt-1 inline-block font-semibold text-bleu-700 dark:text-or-300">{{ $mission->contact->libelleComplet() }}</a>@endif
            <dl class="mt-6 grid gap-4 sm:grid-cols-3">
                <div class="rounded-xl bg-slate-50 p-4 dark:bg-white/5"><dt class="text-xs text-slate-500">Montant</dt><dd class="font-titre text-xl font-extrabold">{{ $mission->formater($mission->montant) }}</dd></div>
                <div class="rounded-xl bg-slate-50 p-4 dark:bg-white/5"><dt class="text-xs text-slate-500">Encaissé</dt><dd class="font-titre text-xl font-extrabold text-emerald-600">{{ $mission->formater($mission->montant_encaisse) }}</dd></div>
                <div class="rounded-xl bg-slate-50 p-4 dark:bg-white/5"><dt class="text-xs text-slate-500">Reste</dt><dd class="font-titre text-xl font-extrabold">{{ $mission->formater($mission->resteAEncaisser()) }}</dd></div>
            </dl>
            <p class="mt-6 text-sm text-slate-500">@if ($mission->date_debut)Début : {{ $mission->date_debut->translatedFormat('d M Y') }} · @endif @if ($mission->echeance)Échéance : {{ $mission->echeance->translatedFormat('d M Y') }}@endif</p>
            @if ($mission->description)<p class="mt-6 leading-7 whitespace-pre-line">{{ $mission->description }}</p>@endif
            <div class="mt-8 flex flex-wrap gap-3 border-t border-slate-200 pt-6 dark:border-white/10">
                <a href="{{ route('administration.missions.edit', $mission) }}" class="bouton-principal py-2">Modifier / changer d’étape</a>
                <form method="POST" action="{{ route('administration.missions.destroy', $mission) }}">@csrf @method('DELETE')<button class="bouton py-2 text-red-600" onclick="return confirm('Supprimer cette mission et son suivi ?')">Supprimer</button></form>
            </div>
        </section>

        <section>
            <h2 class="font-titre text-xl font-extrabold">Suivi des échanges</h2>
            <form method="POST" action="{{ route('administration.missions.notes.store', $mission) }}" class="carte mt-4 grid gap-4 p-5">
                @csrf
                <div class="grid gap-4 sm:grid-cols-2">
                    <x-formulaire.selection nom="type" libelle="Type" :options="\App\Enums\TypeNoteCrm::cases()" />
                    <x-formulaire.champ nom="date_echange" libelle="Date" type="datetime-local" :valeur="now()->format('Y-m-d\TH:i')" />
                </div>
                <x-formulaire.zone-texte nom="contenu" libelle="Ce qui s’est dit / fait" :lignes="3" required />
                <div><button class="bouton-principal py-2">Ajouter</button></div>
            </form>
            <ol class="mt-4 grid gap-2">
                @forelse ($mission->notes as $note)
                    <li class="carte p-4">
                        <div class="flex items-center justify-between gap-3">
                            <span class="font-mono text-xs font-semibold text-bleu-600 dark:text-or-300">{{ $note->type->libelle() }} · {{ $note->date_echange->translatedFormat('d M Y, H:i') }}</span>
                            <form method="POST" action="{{ route('administration.missions.notes.destroy', [$mission, $note]) }}">@csrf @method('DELETE')<button class="text-xs text-red-600" onclick="return confirm('Supprimer cet échange ?')">Supprimer</button></form>
                        </div>
                        <p class="mt-2 leading-7 whitespace-pre-line">{{ $note->contenu }}</p>
                    </li>
                @empty
                    <li class="carte p-5 text-sm text-slate-500">Aucun échange consigné.</li>
                @endforelse
            </ol>
        </section>
    </div>
</x-administration.mise-en-page>
