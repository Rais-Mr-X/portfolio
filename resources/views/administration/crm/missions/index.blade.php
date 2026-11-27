<x-administration.mise-en-page titre="Pipeline des missions">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="font-titre text-3xl font-extrabold">Pipeline des missions</h1>
            <p class="mt-1 text-sm text-slate-500">Chaque projet ou prestation, du premier contact au paiement.</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('administration.contacts.index') }}" class="bouton-contour">Contacts</a>
            <a href="{{ route('administration.missions.create') }}" class="bouton-principal">Nouvelle mission</a>
        </div>
    </div>

    <div class="mt-6 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ($indicateurs as $libelle => $valeur)
            <div class="carte p-5"><p class="text-sm text-slate-500">{{ $libelle }}</p><p @class(['mt-1 font-titre text-3xl font-extrabold', 'text-red-600' => $libelle === 'En retard' && $valeur > 0, 'text-bleu-700 dark:text-or-300' => ! ($libelle === 'En retard' && $valeur > 0)])>{{ $valeur }}</p></div>
        @endforeach
        @foreach ($montantsParDevise as $devise => $montants)
            <div class="carte p-5"><p class="text-sm text-slate-500">Encaissé / prévu ({{ $devise }})</p><p class="mt-1 font-titre text-2xl font-extrabold text-bleu-700 dark:text-or-300">{{ \Illuminate\Support\Number::currency($montants['encaisse'], $devise, 'fr') }}</p><p class="text-sm text-slate-500">sur {{ \Illuminate\Support\Number::currency($montants['prevu'], $devise, 'fr') }}</p></div>
        @endforeach
    </div>

    <div class="mt-8 flex gap-4 overflow-x-auto pb-4">
        @foreach (\App\Enums\StatutMission::cases() as $statut)
            <section class="w-72 shrink-0 rounded-2xl bg-slate-100 p-3 dark:bg-white/5">
                <h2 class="flex items-center justify-between px-2 py-1 font-titre text-sm font-extrabold">{{ $statut->libelle() }} <span class="rounded-full bg-white px-2 font-mono text-xs dark:bg-bleu-950">{{ $colonnes[$statut->value]->count() }}</span></h2>
                <div class="mt-3 grid gap-2">
                    @foreach ($colonnes[$statut->value] as $mission)
                        <a href="{{ route('administration.missions.show', $mission) }}" @class(['carte block p-4 hover:border-bleu-300', 'border-l-4 border-l-red-500' => $mission->estEnRetard()])>
                            <p class="font-semibold leading-snug">{{ $mission->titre }}</p>
                            @if ($mission->contact)<p class="mt-1 text-xs text-slate-500">{{ $mission->contact->libelleComplet() }}</p>@endif
                            <p class="mt-3 flex items-center justify-between font-mono text-xs"><span>{{ $mission->formater($mission->montant) }}</span>@if ($mission->echeance)<span @class(['text-red-600' => $mission->estEnRetard()])>{{ $mission->echeance->translatedFormat('d M') }}</span>@endif</p>
                        </a>
                    @endforeach
                </div>
            </section>
        @endforeach
    </div>
</x-administration.mise-en-page>
