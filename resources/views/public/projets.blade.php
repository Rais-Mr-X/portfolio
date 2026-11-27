<x-site.mise-en-page titre="Projets" description="Études de cas : les problèmes rencontrés, les solutions conçues et ce que j’en ai appris.">
    <x-entete-page surtitre="Réalisations" titre="Des projets construits autour de vrais besoins.">
        Chaque étude de cas raconte le problème, la solution, mon rôle et ce que j’en retiens. Et chaque projet affiche son statut réel : académique, personnel, prototype ou en production.
    </x-entete-page>

    <section class="conteneur py-16 md:py-24">
        <nav class="flex flex-wrap gap-2" aria-label="Filtrer les projets">
            <a href="{{ route('projets.index') }}" @class(['rounded-full border px-4 py-2 text-sm font-semibold transition', 'border-bleu-600 bg-bleu-600 text-white' => ! $natureActive, 'border-slate-300 hover:border-bleu-400 dark:border-white/15' => $natureActive]) @if (! $natureActive) aria-current="page" @endif>Tous</a>
            @foreach ($naturesDisponibles as $nature)
                <a href="{{ route('projets.index', ['nature' => $nature->value]) }}" @class(['rounded-full border px-4 py-2 text-sm font-semibold transition', 'border-bleu-600 bg-bleu-600 text-white' => $natureActive === $nature, 'border-slate-300 hover:border-bleu-400 dark:border-white/15' => $natureActive !== $nature]) @if ($natureActive === $nature) aria-current="page" @endif>{{ $nature->libelle() }}</a>
            @endforeach
        </nav>

        <div class="mt-10 grid gap-6 md:grid-cols-2 2xl:grid-cols-3">
            @forelse ($projets as $index => $projet)
                <x-carte-projet :projet="$projet" data-apparition data-delai="{{ ($index % 3) * 90 }}" />
            @empty
                <p class="carte col-span-full p-10 text-center text-slate-500">Aucun projet publié dans cette catégorie pour le moment.</p>
            @endforelse
        </div>
    </section>

    <x-appel-contact />
</x-site.mise-en-page>
