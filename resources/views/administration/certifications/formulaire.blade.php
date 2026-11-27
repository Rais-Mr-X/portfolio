<x-administration.mise-en-page :titre="$certification->exists ? 'Modifier' : 'Nouvelle formation ou distinction'">
    <h1 class="font-titre text-3xl font-bold">{{ $certification->exists ? 'Modifier' : 'Nouvelle formation ou distinction' }}</h1>
    <form class="mt-8 grid max-w-2xl gap-5" method="POST" action="{{ $certification->exists ? route('administration.certifications.update', $certification) : route('administration.certifications.store') }}">
        @csrf
        @if ($certification->exists)
            @method('PUT')
        @endif
        <x-formulaire.selection nom="type" libelle="Type" :options="App\Enums\TypeDistinction::cases()" :valeur="$certification->type" />
        <div class="grid gap-5 sm:grid-cols-2">
            <x-formulaire.champ nom="titre" libelle="Titre" :valeur="$certification->titre" required />
            <x-formulaire.champ nom="organisme" libelle="Organisme" :valeur="$certification->organisme" required />
            <x-formulaire.champ nom="date_obtention" libelle="Date" type="date" :valeur="$certification->date_obtention?->format('Y-m-d')" />
            <x-formulaire.champ nom="ordre" libelle="Ordre d’affichage" type="number" :valeur="$certification->ordre ?? 0" />
        </div>
        <x-formulaire.zone-texte nom="description" libelle="Description (facultatif)" :valeur="$certification->description" :lignes="3" />
        <x-formulaire.champ nom="lien_preuve" libelle="Lien de vérification (Credly, attestation…)" type="url" :valeur="$certification->lien_preuve" />
        <div class="grid gap-3 sm:grid-cols-2">
            <x-formulaire.case nom="en_cours" libelle="En cours" :coche="$certification->en_cours" />
            <x-formulaire.case nom="publie" libelle="Affichée sur le site" :coche="$certification->publie ?? true" />
        </div>
        <div><button class="bouton-principal">Enregistrer</button></div>
    </form>
</x-administration.mise-en-page>
