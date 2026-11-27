<x-administration.mise-en-page titre="Sécurité">
    <h1 class="font-titre text-3xl font-extrabold">Sécurité</h1>
    <p class="mt-1 max-w-3xl text-sm text-slate-500">Chaque tentative de connexion et chaque robot bloqué est consigné ici et signalé par e-mail à votre adresse de sécurité (modifiable dans <a href="{{ route('administration.profil.editer') }}" class="font-semibold text-bleu-700 dark:text-or-300">Profil & accueil</a>).</p>

    <section class="mt-8">
        <h2 class="font-titre text-lg font-extrabold">Adresses bloquées ({{ $ipsBloquees->count() }})</h2>
        <div class="mt-3 grid gap-2">
            @forelse ($ipsBloquees as $ip)
                <div class="carte flex flex-wrap items-center justify-between gap-3 p-4">
                    <span>
                        <span class="font-mono font-semibold">{{ $ip->ip }}</span>
                        <span class="block text-sm text-slate-500">{{ $ip->motif }} · {{ $ip->chemin }} · jusqu’au {{ $ip->bloquee_jusqua->timezone('Africa/Kinshasa')->translatedFormat('d M à H:i') }}</span>
                        @if ($ip->agent)<span class="block max-w-2xl truncate text-xs text-slate-400">{{ $ip->agent }}</span>@endif
                    </span>
                    <form method="POST" action="{{ route('administration.securite.debloquer', $ip) }}">@csrf @method('DELETE')<button class="bouton-contour py-2">Débloquer</button></form>
                </div>
            @empty
                <p class="carte p-6 text-sm text-slate-500">Aucune adresse bloquée en ce moment.</p>
            @endforelse
        </div>
    </section>

    <section class="mt-10">
        <h2 class="font-titre text-lg font-extrabold">Journal</h2>
        <div class="carte mt-3 overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="text-xs text-slate-500 uppercase">
                    <tr class="border-b border-slate-200 dark:border-white/10"><th class="p-3">Date</th><th class="p-3">Événement</th><th class="p-3">Identifiant</th><th class="p-3">Adresse IP</th><th class="p-3">Navigateur</th></tr>
                </thead>
                <tbody>
                    @forelse ($journal as $entree)
                        <tr class="border-b border-slate-100 dark:border-white/5">
                            <td class="p-3 whitespace-nowrap">{{ $entree->created_at->timezone('Africa/Kinshasa')->translatedFormat('d M Y, H:i') }}</td>
                            <td class="p-3"><span @class(['rounded-md px-2 py-1 font-mono text-[11px] font-semibold', 'bg-red-50 text-red-700 dark:bg-red-950/50 dark:text-red-300' => $entree->evenement->estSuspect(), 'bg-emerald-50 text-emerald-700 dark:bg-emerald-950/50 dark:text-emerald-300' => ! $entree->evenement->estSuspect()])>{{ $entree->evenement->libelle() }}</span></td>
                            <td class="p-3">{{ $entree->email ?? '—' }}</td>
                            <td class="p-3 font-mono">{{ $entree->ip }}</td>
                            <td class="max-w-xs truncate p-3 text-slate-500" title="{{ $entree->agent }}">{{ $entree->agent ?? '—' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="p-6 text-center text-slate-500">Aucun événement pour le moment.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-6">{{ $journal->links() }}</div>
    </section>
</x-administration.mise-en-page>
