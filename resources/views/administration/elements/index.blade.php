<x-administration.mise-en-page titre="Textes des pages">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="font-titre text-3xl font-extrabold">Textes des pages</h1>
            <p class="mt-1 text-sm text-slate-500">Symptômes, méthode, engagements, domaines et réflexions affichés sur le site.</p>
        </div>
        <a href="{{ route('administration.elements.create', ['groupe' => $groupeActif?->value]) }}" class="bouton-principal">Ajouter un élément</a>
    </div>
    <nav class="mt-6 flex flex-wrap gap-2">
        <a href="{{ route('administration.elements.index') }}" @class(['rounded-full border px-3.5 py-1.5 text-sm font-semibold', 'border-bleu-600 bg-bleu-600 text-white' => ! $groupeActif, 'border-slate-300 dark:border-white/15' => $groupeActif])>Tous</a>
        @foreach (\App\Enums\GroupeElementPage::cases() as $groupe)
            <a href="{{ route('administration.elements.index', ['groupe' => $groupe->value]) }}" @class(['rounded-full border px-3.5 py-1.5 text-sm font-semibold', 'border-bleu-600 bg-bleu-600 text-white' => $groupeActif === $groupe, 'border-slate-300 dark:border-white/15' => $groupeActif !== $groupe])>{{ $groupe->libelle() }}</a>
        @endforeach
    </nav>
    @foreach ($elements as $groupe => $liste)
        <h2 class="mt-10 font-titre text-lg font-extrabold">{{ $groupe }}</h2>
        <div class="mt-3 grid gap-2">
            @foreach ($liste as $element)
                <div class="carte flex flex-wrap items-center justify-between gap-3 p-4">
                    <span class="flex items-center gap-4">
                        @if ($element->url_image)
                            <img src="{{ $element->url_image }}" alt="" class="size-12 rounded-lg object-cover">
                        @endif
                        <span><span class="font-semibold">{{ $element->titre }}</span>@if ($element->texte)<span class="block text-sm text-slate-500">{{ \Illuminate\Support\Str::limit($element->texte, 110) }}</span>@endif</span>
                    </span>
                    <span class="text-sm whitespace-nowrap">
                        {{ $element->actif ? '' : 'masqué ·' }}
                        <a class="font-semibold text-bleu-700 dark:text-or-300" href="{{ route('administration.elements.edit', $element) }}">Modifier</a>
                        <form class="inline" method="POST" action="{{ route('administration.elements.destroy', $element) }}">@csrf @method('DELETE')<button class="ml-3 text-red-600" onclick="return confirm('Supprimer cet élément ?')">Supprimer</button></form>
                    </span>
                </div>
            @endforeach
        </div>
    @endforeach
</x-administration.mise-en-page>
