<x-administration.mise-en-page :titre="$contact->nom">
    <a href="{{ route('administration.contacts.index') }}" class="text-sm font-semibold text-bleu-700 dark:text-or-300">← Tous les contacts</a>
    <div class="mt-6 grid gap-6 xl:grid-cols-[1fr_1.4fr]">
        <section class="carte p-7">
            <p class="font-mono text-xs tracking-widest text-bleu-600 uppercase dark:text-or-300">{{ $contact->type->libelle() }}@if ($contact->source) · {{ $contact->source }}@endif</p>
            <h1 class="mt-2 font-titre text-3xl font-extrabold">{{ $contact->nom }}</h1>
            @if ($contact->organisation)<p class="text-lg text-slate-600 dark:text-slate-300">{{ $contact->organisation }}</p>@endif
            <div class="mt-6 flex flex-wrap gap-2">
                @if ($contact->email)<a href="mailto:{{ $contact->email }}" class="bouton-contour py-2"><x-icone nom="mail" class="size-4" /> {{ $contact->email }}</a>@endif
                @if ($contact->telephone)<a href="https://wa.me/{{ preg_replace('/\D/', '', $contact->telephone) }}" target="_blank" rel="noopener" class="bouton-contour py-2"><x-icone nom="whatsapp" class="size-4" /> {{ $contact->telephone }}</a>@endif
            </div>
            @if ($contact->notes)<p class="mt-6 leading-7 whitespace-pre-line text-slate-700 dark:text-slate-200">{{ $contact->notes }}</p>@endif
            <div class="mt-8 flex flex-wrap gap-3 border-t border-slate-200 pt-6 dark:border-white/10">
                <a href="{{ route('administration.contacts.edit', $contact) }}" class="bouton-contour py-2">Modifier</a>
                <form method="POST" action="{{ route('administration.contacts.destroy', $contact) }}">@csrf @method('DELETE')<button class="bouton py-2 text-red-600" onclick="return confirm('Supprimer ce contact ? Ses missions seront conservées.')">Supprimer</button></form>
            </div>
        </section>
        <section>
            <div class="flex items-center justify-between gap-4">
                <h2 class="font-titre text-xl font-extrabold">Missions</h2>
                <a href="{{ route('administration.missions.create', ['contact' => $contact->id]) }}" class="bouton-principal py-2">Nouvelle mission</a>
            </div>
            <div class="mt-4 grid gap-2">
                @forelse ($contact->missions as $mission)
                    <a href="{{ route('administration.missions.show', $mission) }}" class="carte flex flex-wrap items-center justify-between gap-3 p-4 hover:border-bleu-300">
                        <span><span class="font-semibold">{{ $mission->titre }}</span><span class="block text-sm text-slate-500">{{ $mission->statut->libelle() }}@if ($mission->echeance) · échéance {{ $mission->echeance->translatedFormat('d M Y') }}@endif</span></span>
                        <span class="font-mono text-sm">{{ $mission->formater($mission->montant) }}</span>
                    </a>
                @empty
                    <p class="carte p-6 text-sm text-slate-500">Aucune mission avec ce contact.</p>
                @endforelse
            </div>
        </section>
    </div>
</x-administration.mise-en-page>
