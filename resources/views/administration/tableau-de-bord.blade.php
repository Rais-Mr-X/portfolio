<x-administration.mise-en-page titre="Tableau de bord">
    <p class="surtitre">Vue d’ensemble</p>
    <h1 class="mt-3 font-titre text-3xl font-extrabold sm:text-4xl">Bonjour {{ \Illuminate\Support\Str::before(auth()->user()->name, ' ') }}.</h1>

    <div class="mt-8 grid gap-4 sm:grid-cols-2 xl:grid-cols-5">
        @foreach ($statistiques as $statistique)
            <a href="{{ route($statistique['route']) }}" class="carte-interactive p-6">
                <x-motif.coin-puce />
                <p class="text-sm text-slate-500">{{ $statistique['libelle'] }}</p>
                <p class="mt-2 font-titre text-4xl font-extrabold text-bleu-700 dark:text-or-300">{{ $statistique['valeur'] }}</p>
            </a>
        @endforeach
    </div>

    <section class="carte mt-8 p-6">
        <div class="flex items-center justify-between gap-4">
            <h2 class="font-titre text-lg font-extrabold">Missions en cours (CRM)</h2>
            <a href="{{ route('administration.missions.index') }}" class="text-sm font-semibold text-bleu-700 dark:text-or-300">Pipeline</a>
        </div>
        <ul class="mt-4 grid gap-2">
            @forelse ($missionsAVenir as $mission)
                <li><a href="{{ route('administration.missions.show', $mission) }}" class="flex flex-wrap items-center justify-between gap-3 rounded-xl p-3 hover:bg-bleu-50 dark:hover:bg-white/5"><span><span class="font-semibold">{{ $mission->titre }}</span> <span class="text-sm text-slate-500">· {{ $mission->statut->libelle() }}@if ($mission->contact) · {{ $mission->contact->nom }}@endif</span></span>@if ($mission->echeance)<span @class(['font-mono text-xs', 'text-red-600' => $mission->estEnRetard(), 'text-slate-500' => ! $mission->estEnRetard()])>{{ $mission->echeance->translatedFormat('d M Y') }}</span>@endif</a></li>
            @empty
                <li class="text-sm text-slate-500">Aucune mission ouverte. <a href="{{ route('administration.missions.create') }}" class="font-semibold text-bleu-700 dark:text-or-300">En créer une</a></li>
            @endforelse
        </ul>
    </section>

    <div class="mt-8 grid gap-6 xl:grid-cols-2">
        <section class="carte p-6">
            <div class="flex items-center justify-between gap-4">
                <h2 class="font-titre text-lg font-extrabold">Messages non lus</h2>
                <a href="{{ route('administration.messages.index') }}" class="text-sm font-semibold text-bleu-700 dark:text-or-300">Tous les messages</a>
            </div>
            <ul class="mt-4 grid gap-2">
                @forelse ($messagesNonLus as $message)
                    <li><a href="{{ route('administration.messages.afficher', $message) }}" class="flex items-center justify-between gap-4 rounded-xl p-3 hover:bg-bleu-50 dark:hover:bg-white/5"><span><span class="font-semibold">{{ $message->nom }}</span> <span class="text-sm text-slate-500">· {{ $message->sujet }}</span></span><span class="text-xs text-slate-500">{{ $message->created_at->diffForHumans() }}</span></a></li>
                @empty
                    <li class="text-sm text-slate-500">Aucun nouveau message.</li>
                @endforelse
            </ul>
        </section>

        <section class="carte p-6">
            <h2 class="font-titre text-lg font-extrabold">Projets masqués à compléter</h2>
            <p class="mt-1 text-sm text-slate-500">Complétez-les puis cochez « Publié » pour les afficher sur le site.</p>
            <ul class="mt-4 grid gap-2">
                @forelse ($projetsACompleter as $projet)
                    <li><a href="{{ route('administration.projets.edit', $projet) }}" class="block rounded-xl p-3 hover:bg-bleu-50 dark:hover:bg-white/5"><span class="font-semibold">{{ $projet->titre }}</span>@if ($projet->role)<span class="block text-sm text-slate-500">{{ $projet->role }}</span>@endif</a></li>
                @empty
                    <li class="text-sm text-slate-500">Tous les projets sont publiés.</li>
                @endforelse
            </ul>
        </section>
    </div>
</x-administration.mise-en-page>
