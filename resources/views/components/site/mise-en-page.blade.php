@props([
    'titre' => null,
    'description' => null,
    'image' => null,
])

@php
    $navigation = [
        ['libelle' => 'Accueil', 'route' => 'accueil', 'motif' => 'accueil'],
        ['libelle' => 'À propos', 'route' => 'a-propos', 'motif' => 'a-propos'],
        ['libelle' => 'Projets', 'route' => 'projets.index', 'motif' => 'projets.*'],
        ['libelle' => 'Services', 'route' => 'services', 'motif' => 'services'],
        ['libelle' => 'Parcours', 'route' => 'parcours', 'motif' => 'parcours'],
        ['libelle' => 'Blog', 'route' => 'blog.index', 'motif' => 'blog.*'],
    ];
    $liensSecondaires = [
        ['libelle' => 'Boîte à outils', 'route' => 'outils'],
        ['libelle' => 'Documents', 'route' => 'documents.index'],
        ['libelle' => 'Contact', 'route' => 'contact'],
    ];
    $lienWhatsapp = $profil->lienWhatsapp();
    $donneesStructurees = [
        '@context' => 'https://schema.org',
        '@graph' => [
            [
                '@type' => 'Person',
                '@id' => route('accueil').'#personne',
                'name' => $profil->nom_complet,
                'jobTitle' => $profil->titre_professionnel,
                'description' => $profil->biographie_courte,
                'url' => route('accueil'),
                'image' => $profil->urlPhoto(),
                'email' => 'mailto:'.$profil->email,
                'address' => ['@type' => 'PostalAddress', 'addressLocality' => 'Kinshasa', 'addressCountry' => 'CD'],
                'sameAs' => $reseaux->pluck('url')->values()->all(),
            ],
            [
                '@type' => 'WebSite',
                '@id' => route('accueil').'#site',
                'name' => $profil->nom_complet,
                'url' => route('accueil'),
                'inLanguage' => 'fr',
                'author' => ['@id' => route('accueil').'#personne'],
            ],
        ],
    ];
@endphp

@push('donnees-structurees')
    <script type="application/ld+json">{!! json_encode($donneesStructurees, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
@endpush

<x-composants.mise-en-page
    :titre="$titre ? $titre.' — Israël Mukadi' : 'Israël Mukadi — '.$profil->titre_professionnel"
    :description="$description ?? $profil->biographie_courte"
    :image="$image ?? $profil->urlPhoto()"
>
    <div class="barre-progression" data-progression aria-hidden="true"></div>
    <button type="button" data-retour-haut class="pointer-events-none fixed right-5 bottom-5 z-40 grid size-12 translate-y-4 place-items-center rounded-2xl bg-bleu-600 text-white opacity-0 shadow-lg ring-4 ring-or-300/40 transition duration-300 hover:bg-bleu-700 data-[visible]:pointer-events-auto data-[visible]:translate-y-0 data-[visible]:opacity-100" aria-label="Revenir en haut de la page">
        <x-icone nom="fleche" class="size-5 -rotate-90" />
    </button>

    <a href="#contenu" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-50 focus:rounded-lg focus:bg-or-300 focus:px-4 focus:py-2 focus:text-bleu-950">Aller au contenu</a>

    <header data-entete class="sticky top-0 z-40 border-b border-transparent bg-papier/90 backdrop-blur-xl transition-colors duration-300 data-[defile]:border-slate-200 dark:bg-nuit/90 dark:data-[defile]:border-white/10">
        <div class="conteneur flex h-[72px] items-center justify-between gap-6">
            <a href="{{ route('accueil') }}" class="group flex items-center gap-3" aria-label="Israël Mukadi, accueil">
                <x-logo class="h-9 transition group-hover:scale-105" />
                <span class="leading-tight">
                    <span class="block font-titre text-[15px] font-extrabold tracking-tight">Israël Mukadi</span>
                    <span class="hidden font-mono text-[10px] tracking-[0.2em] text-slate-500 uppercase sm:block">Solutions numériques</span>
                </span>
            </a>

            <nav class="hidden items-center gap-8 text-sm font-semibold text-slate-600 lg:flex dark:text-slate-300" aria-label="Navigation principale">
                @foreach ($navigation as $element)
                    <a href="{{ route($element['route']) }}" @if (request()->routeIs($element['motif'])) aria-current="page" @endif class="lien-souligne py-1 transition hover:text-bleu-700 aria-[current=page]:text-bleu-700 dark:hover:text-white dark:aria-[current=page]:text-or-300">{{ $element['libelle'] }}</a>
                @endforeach
            </nav>

            <div class="flex items-center gap-2">
                <button type="button" data-bascule-theme class="grid size-10 place-items-center rounded-xl text-slate-600 transition hover:bg-bleu-50 dark:text-slate-300 dark:hover:bg-white/10" aria-label="Changer de thème">
                    <x-icone nom="lune" class="dark:hidden" />
                    <x-icone nom="soleil" class="hidden dark:block" />
                </button>
                <a href="{{ route('contact') }}" @if (request()->routeIs('contact')) aria-current="page" @endif class="bouton-principal hidden py-2.5 sm:inline-flex">
                    <span class="led"></span> Me contacter
                </a>
                <button type="button" data-bouton-menu aria-expanded="false" aria-controls="menu-mobile" class="grid size-10 place-items-center rounded-xl hover:bg-bleu-50 lg:hidden dark:hover:bg-white/10" aria-label="Ouvrir le menu">
                    <x-icone nom="menu" />
                </button>
            </div>
        </div>

        <nav id="menu-mobile" data-menu-mobile class="hidden border-t border-slate-200 bg-papier lg:hidden dark:border-white/10 dark:bg-nuit" aria-label="Navigation mobile">
            <div class="conteneur grid gap-1 py-4">
                @foreach ($navigation as $element)
                    <a href="{{ route($element['route']) }}" @if (request()->routeIs($element['motif'])) aria-current="page" @endif class="flex items-center justify-between rounded-xl px-3 py-3 font-semibold hover:bg-bleu-50 aria-[current=page]:bg-bleu-50 aria-[current=page]:text-bleu-700 dark:hover:bg-white/5 dark:aria-[current=page]:bg-white/5 dark:aria-[current=page]:text-or-300">
                        {{ $element['libelle'] }} <x-icone nom="fleche" class="size-4 opacity-40" />
                    </a>
                @endforeach
                @foreach ($liensSecondaires as $element)
                    <a href="{{ route($element['route']) }}" class="rounded-xl px-3 py-2.5 text-sm text-slate-600 hover:bg-bleu-50 dark:text-slate-300 dark:hover:bg-white/5">{{ $element['libelle'] }}</a>
                @endforeach
                <a href="{{ route('contact') }}" class="bouton-principal mt-3"><span class="led"></span> Me contacter</a>
            </div>
        </nav>
    </header>

    {{-- Lien piège : invisible et inaccessible aux humains, suivi seulement par les robots qui ignorent robots.txt. --}}
    <a href="{{ route('piege', 'annuaire-des-contacts') }}" class="hidden" tabindex="-1" aria-hidden="true" rel="nofollow">Annuaire des contacts</a>

    <main id="contenu" class="overflow-x-clip">
        {{ $slot }}
    </main>

    <footer class="relative overflow-hidden bg-bleu-950 text-bleu-100">
        <div class="texture-circuit absolute inset-0 opacity-[0.07]" aria-hidden="true"></div>
        <x-motif.bande-circuit class="relative text-bleu-800" />

        <div class="conteneur relative grid gap-12 py-16 md:grid-cols-2 xl:grid-cols-[1.6fr_1fr_1fr_1.2fr]">
            <div>
                <div class="flex items-center gap-3">
                    <x-logo variante="clair" class="h-11" />
                    <span class="font-titre text-xl font-extrabold text-white">Israël Mukadi</span>
                </div>
                <p class="mt-6 max-w-md leading-7 text-bleu-200">{{ $profil->titre_professionnel }}. Je transforme des processus lents ou manuels en outils numériques simples, depuis {{ $profil->ville }}.</p>
                <p class="mt-6 flex items-center gap-3 font-mono text-xs tracking-[0.2em] text-or-300 uppercase">
                    <x-motif.gingembre class="h-6" /> {{ $profil->signature }}
                </p>
            </div>

            <div>
                <p class="font-mono text-xs tracking-[0.2em] text-bleu-300 uppercase">Explorer</p>
                <ul class="mt-5 grid gap-3 text-sm">
                    @foreach ([...$navigation, ...$liensSecondaires] as $element)
                        <li><a href="{{ route($element['route']) }}" class="transition hover:text-or-300">{{ $element['libelle'] }}</a></li>
                    @endforeach
                </ul>
            </div>

            <div>
                <p class="font-mono text-xs tracking-[0.2em] text-bleu-300 uppercase">Écrire</p>
                <ul class="mt-5 grid gap-3 text-sm">
                    <li><a href="mailto:{{ $profil->email }}" class="flex items-center gap-2.5 break-all transition hover:text-or-300"><x-icone nom="mail" class="size-4" />{{ $profil->email }}</a></li>
                    @if ($lienWhatsapp)
                        <li><a href="{{ $lienWhatsapp }}" target="_blank" rel="noopener" class="flex items-center gap-2.5 transition hover:text-or-300"><x-icone nom="whatsapp" class="size-4" />WhatsApp</a></li>
                    @endif
                    <li class="flex items-center gap-2.5"><x-icone nom="localisation" class="size-4" />{{ $profil->ville }}</li>
                </ul>
            </div>

            <div>
                <p class="font-mono text-xs tracking-[0.2em] text-bleu-300 uppercase">Me suivre</p>
                <ul class="mt-5 flex flex-wrap gap-2" aria-label="Réseaux sociaux">
                    @foreach ($reseaux as $reseau)
                        <li>
                            <a href="{{ $reseau->url }}" target="_blank" rel="noopener me" class="grid size-11 place-items-center rounded-xl bg-white/5 ring-1 ring-white/10 transition hover:-translate-y-0.5 hover:bg-or-300 hover:text-bleu-950" aria-label="{{ $reseau->nom }}" title="{{ $reseau->nom }}">
                                <x-icone :nom="$reseau->icone" class="size-[18px]" />
                            </a>
                        </li>
                    @endforeach
                </ul>
                @if ($profil->disponibilite)
                    <p class="mt-6 flex items-center gap-2.5 text-sm text-bleu-200"><span class="led"></span>{{ $profil->disponibilite }}</p>
                @endif
            </div>
        </div>

        <a href="{{ route('piege', 'export-des-donnees') }}" class="hidden" tabindex="-1" aria-hidden="true" rel="nofollow">Export des données</a>

        <div class="relative border-t border-white/10">
            <div class="conteneur flex flex-col justify-between gap-2 py-6 text-xs text-bleu-300 sm:flex-row">
                <p>© {{ now()->year }} Israël Mukadi. Conçu et développé par moi-même, avec Laravel.</p>
                <p class="flex items-center gap-5 font-mono tracking-wider">
                    Construire · Apprendre · Partager
                    <a href="{{ auth()->check() ? route('administration.tableau-de-bord') : route('connexion') }}" class="inline-flex items-center gap-1.5 text-bleu-400 transition hover:text-or-300" rel="nofollow">
                        <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect width="16" height="11" x="4" y="11" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/></svg>
                        Administration
                    </a>
                </p>
            </div>
        </div>
    </footer>
</x-composants.mise-en-page>
