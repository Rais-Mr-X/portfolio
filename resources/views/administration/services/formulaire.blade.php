@php
    $formules = collect($service->formules ?? [])->map(fn (array $formule): string => implode(' | ', [$formule['nom'], $formule['prix'], $formule['description']]))->implode(PHP_EOL);
@endphp

<x-administration.mise-en-page :titre="$service->exists ? 'Modifier le service' : 'Nouveau service'">
    <h1 class="font-titre text-3xl font-extrabold">{{ $service->exists ? 'Modifier le service' : 'Nouveau service' }}</h1>
    <form class="mt-8 grid max-w-3xl gap-6" method="POST" action="{{ $service->exists ? route('administration.services.update', $service) : route('administration.services.store') }}">
        @csrf
        @if ($service->exists)
            @method('PUT')
        @endif
        <div class="grid gap-5 sm:grid-cols-2">
            <x-formulaire.champ nom="titre" libelle="Titre" :valeur="$service->titre" required />
            <x-formulaire.champ nom="slug" libelle="Slug (ancre)" :valeur="$service->slug" aide="Exemple : photographie-evenementielle" required />
            <x-formulaire.champ nom="domaine" libelle="Domaine" :valeur="$service->domaine ?? 'Développement & digitalisation'" aide="Exemples : Développement & digitalisation, Photographie, Communication digitale." required />
            <x-formulaire.champ nom="tarif_indicatif" libelle="Tarif résumé" :valeur="$service->tarif_indicatif" aide="Affiché sur l’accueil. Exemple : À partir de 250 $" />
        </div>
        <x-formulaire.zone-texte nom="resume" libelle="Description courte" :valeur="$service->resume" :lignes="3" required />
        <x-formulaire.zone-texte nom="exemples" libelle="Exemples de besoins" :valeur="implode(PHP_EOL, $service->exemples ?? [])" aide="Un exemple par ligne." />
        <x-formulaire.zone-texte nom="formules" libelle="Formules et tarifs" :valeur="$formules" :lignes="5" aide="Une formule par ligne, au format : Nom | Prix | Description. Exemple : Essentiel | Dès 250 $ | Un besoin ciblé." class="font-mono" />
        <div class="grid gap-5 sm:grid-cols-2">
            <x-formulaire.champ nom="ordre" libelle="Ordre d’affichage" type="number" :valeur="$service->ordre ?? 0" />
            <x-formulaire.case nom="actif" libelle="Affiché sur le site" :coche="$service->actif" />
        </div>
        <div><button class="bouton-principal">Enregistrer</button></div>
    </form>
</x-administration.mise-en-page>
