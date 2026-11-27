<x-administration.mise-en-page :titre="$element->exists ? 'Modifier l’élément' : 'Nouvel élément'">
    <h1 class="font-titre text-3xl font-extrabold">{{ $element->exists ? 'Modifier l’élément' : 'Nouvel élément' }}</h1>
    <form class="mt-8 grid max-w-2xl gap-5" method="POST" enctype="multipart/form-data" action="{{ $element->exists ? route('administration.elements.update', $element) : route('administration.elements.store') }}">
        @csrf
        @if ($element->exists)
            @method('PUT')
        @endif
        <x-formulaire.selection nom="groupe" libelle="Section du site" :options="\App\Enums\GroupeElementPage::cases()" :valeur="$element->groupe" />
        <x-formulaire.zone-texte nom="titre" libelle="Titre / phrase" :valeur="$element->titre" :lignes="2" required />
        <x-formulaire.zone-texte nom="texte" libelle="Texte (facultatif)" :valeur="$element->texte" :lignes="4" />
        <x-formulaire.champ nom="image" libelle="Image (facultatif, utile pour les réflexions)" type="file" accept="image/webp,image/jpeg,image/png" />
        @if ($element->url_image)
            <img src="{{ $element->url_image }}" alt="Image actuelle" class="h-32 w-auto rounded-xl object-cover">
        @endif
        <div class="grid gap-5 sm:grid-cols-2">
            <x-formulaire.champ nom="ordre" libelle="Ordre d’affichage" type="number" :valeur="$element->ordre ?? 0" />
            <x-formulaire.case nom="actif" libelle="Affiché sur le site" :coche="$element->actif" />
        </div>
        <div><button class="bouton-principal">Enregistrer</button></div>
    </form>
</x-administration.mise-en-page>
