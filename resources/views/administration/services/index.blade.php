<x-administration.mise-en-page titre="Services & tarifs">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="font-titre text-3xl font-extrabold">Services & tarifs</h1>
            <p class="mt-1 text-sm text-slate-500">Un nouveau « domaine » (photographie, communication digitale…) crée automatiquement une nouvelle rubrique sur la page Services.</p>
        </div>
        <a href="{{ route('administration.services.create') }}" class="bouton-principal">Nouveau service</a>
    </div>
    <div class="mt-6 grid gap-3">
        @foreach ($services as $service)
            <div class="carte flex flex-wrap items-center justify-between gap-3 p-5">
                <span>
                    <span class="font-semibold">{{ $service->titre }}</span>
                    <span class="block text-sm text-slate-500">{{ $service->domaine }} · {{ count($service->formules ?? []) }} formule(s) · {{ $service->tarif_indicatif ?? 'sans tarif' }}{{ $service->actif ? '' : ' · masqué' }}</span>
                </span>
                <span class="text-sm whitespace-nowrap">
                    <a class="font-semibold text-bleu-700 dark:text-or-300" href="{{ route('administration.services.edit', $service) }}">Modifier</a>
                    <form class="inline" method="POST" action="{{ route('administration.services.destroy', $service) }}">@csrf @method('DELETE')<button class="ml-3 text-red-600" onclick="return confirm('Supprimer ce service ?')">Supprimer</button></form>
                </span>
            </div>
        @endforeach
    </div>
</x-administration.mise-en-page>
