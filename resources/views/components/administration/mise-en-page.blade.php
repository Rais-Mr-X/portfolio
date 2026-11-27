@props(['titre' => 'Administration'])

@php
    $messagesNonLus = \App\Models\MessageContact::query()->whereNull('lu_le')->count();
    $rubriques = [
        'Pilotage' => [
            ['Tableau de bord', 'administration.tableau-de-bord', 'administration.tableau-de-bord'],
            ['Messages', 'administration.messages.index', 'administration.messages.*'],
        ],
        'CRM' => [
            ['Pipeline des missions', 'administration.missions.index', 'administration.missions.*'],
            ['Contacts', 'administration.contacts.index', 'administration.contacts.*'],
        ],
        'Contenus' => [
            ['Projets', 'administration.projets.index', 'administration.projets.*'],
            ['Blog', 'administration.articles.index', 'administration.articles.*'],
            ['Services & tarifs', 'administration.services.index', 'administration.services.*'],
            ['Parcours', 'administration.experiences.index', 'administration.experiences.*'],
            ['Formations & distinctions', 'administration.certifications.index', 'administration.certifications.*'],
            ['Compétences', 'administration.competences.index', 'administration.competences.*'],
            ['Documents', 'administration.documents.index', 'administration.documents.*'],
            ['Boîte à outils', 'administration.outils.index', 'administration.outils.*'],
            ['Textes & galerie', 'administration.elements.index', 'administration.elements.*'],
        ],
        'Identité' => [
            ['Profil & accueil', 'administration.profil.editer', 'administration.profil.*'],
            ['Réseaux sociaux', 'administration.reseaux.index', 'administration.reseaux.*'],
            ['CV', 'administration.cv.editer', 'administration.cv.*'],
            ['Sécurité', 'administration.securite.index', 'administration.securite.*'],
            ['Mot de passe', 'administration.mot-de-passe.editer', 'administration.mot-de-passe.*'],
        ],
    ];
@endphp

<x-composants.mise-en-page :titre="$titre.' — Administration'" :indexable="false" class="bg-papier">
    <div class="min-h-screen lg:grid lg:grid-cols-[280px_1fr]">
        <aside class="relative bg-bleu-950 text-bleu-100 lg:sticky lg:top-0 lg:h-screen lg:overflow-y-auto">
            <div class="texture-circuit absolute inset-0 opacity-[0.06]" aria-hidden="true"></div>
            <div class="relative flex items-center justify-between gap-3 border-b border-white/10 p-5">
                <a href="{{ route('administration.tableau-de-bord') }}" class="flex items-center gap-3">
                    <x-logo variante="clair" class="h-8" />
                    <span class="leading-tight">
                        <span class="block font-titre font-extrabold text-white">Israël Mukadi</span>
                        <span class="font-mono text-[10px] tracking-widest text-or-300 uppercase">Administration</span>
                    </span>
                </a>
                <button type="button" data-bouton-menu aria-expanded="false" aria-controls="menu-administration" class="grid size-10 place-items-center rounded-xl hover:bg-white/10 lg:hidden" aria-label="Ouvrir le menu"><x-icone nom="menu" /></button>
            </div>

            <nav id="menu-administration" data-menu-mobile class="relative hidden p-4 lg:block" aria-label="Administration">
                @foreach ($rubriques as $rubrique => $liens)
                    <p class="mt-5 mb-2 px-3 font-mono text-[10px] tracking-[0.2em] text-bleu-300 uppercase first:mt-0">{{ $rubrique }}</p>
                    <ul class="grid gap-0.5">
                        @foreach ($liens as [$libelle, $route, $motif])
                            <li>
                                <a href="{{ route($route) }}" @if (request()->routeIs($motif)) aria-current="page" @endif class="flex items-center justify-between rounded-xl px-3 py-2.5 text-sm font-medium transition hover:bg-white/5 hover:text-white aria-[current=page]:bg-bleu-600 aria-[current=page]:text-white">
                                    {{ $libelle }}
                                    @if ($route === 'administration.messages.index' && $messagesNonLus > 0)
                                        <span class="rounded-full bg-or-300 px-2 py-0.5 font-mono text-[11px] font-bold text-bleu-950">{{ $messagesNonLus }}</span>
                                    @endif
                                </a>
                            </li>
                        @endforeach
                    </ul>
                @endforeach

                <div class="mt-8 grid gap-2 border-t border-white/10 pt-5">
                    <a href="{{ route('accueil') }}" target="_blank" class="flex items-center gap-2 rounded-xl px-3 py-2.5 text-sm hover:bg-white/5"><x-icone nom="externe" class="size-4" /> Voir le site</a>
                    <form method="POST" action="{{ route('deconnexion') }}">
                        @csrf
                        <button class="w-full rounded-xl px-3 py-2.5 text-left text-sm text-or-300 hover:bg-white/5">Se déconnecter</button>
                    </form>
                </div>
            </nav>
        </aside>

        <div class="min-w-0">
            <div class="flex items-center justify-end gap-2 border-b border-slate-200 bg-white px-5 py-3 sm:px-10 dark:border-white/10 dark:bg-bleu-950/40">
                <button type="button" data-bascule-theme class="grid size-9 place-items-center rounded-lg text-slate-600 hover:bg-bleu-50 dark:text-slate-300 dark:hover:bg-white/10" aria-label="Changer de thème">
                    <x-icone nom="lune" class="dark:hidden" /><x-icone nom="soleil" class="hidden dark:block" />
                </button>
                <span class="text-sm text-slate-500">{{ auth()->user()->name }}</span>
            </div>
            <main class="px-5 py-8 sm:px-10 sm:py-10">
                @if (session('succes'))
                    <p class="mb-6 flex items-center gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 p-4 font-medium text-emerald-800 dark:border-emerald-800 dark:bg-emerald-950/40 dark:text-emerald-200" role="status"><span class="led bg-emerald-500"></span>{{ session('succes') }}</p>
                @endif
                @if ($errors->any())
                    <p class="mb-6 rounded-2xl border border-red-200 bg-red-50 p-4 font-medium text-red-800 dark:border-red-900 dark:bg-red-950/40 dark:text-red-200" role="alert">Le formulaire contient des erreurs : vérifiez les champs signalés.</p>
                @endif
                {{ $slot }}
            </main>
        </div>
    </div>
</x-composants.mise-en-page>
