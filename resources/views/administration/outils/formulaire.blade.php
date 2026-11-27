<x-administration.mise-en-page :titre="$outil->exists ? 'Modifier l’outil' : 'Nouvel outil'">
    <h1 class="font-titre text-3xl font-extrabold">{{ $outil->exists ? 'Modifier l’outil' : 'Nouvel outil' }}</h1>
    <form class="mt-8 grid max-w-xl gap-5" method="POST" action="{{ $outil->exists ? route('administration.outils.update', $outil) : route('administration.outils.store') }}">
        @csrf
        @if ($outil->exists)
            @method('PUT')
        @endif
        <x-formulaire.champ nom="nom" libelle="Nom" :valeur="$outil->nom" required />
        <x-formulaire.champ nom="categorie" libelle="Catégorie" :valeur="$outil->categorie" list="categories-outils" required />
        <datalist id="categories-outils">
            @foreach (['Développement', 'Conception & modélisation', 'Bases de données', 'Environnement & serveurs', 'Photographie', 'Communication digitale', 'Productivité'] as $suggestion)
                <option value="{{ $suggestion }}"></option>
            @endforeach
        </datalist>
        <x-formulaire.champ nom="usage" libelle="À quoi il me sert" :valeur="$outil->usage" />
        <x-formulaire.champ nom="lien" libelle="Lien officiel (facultatif)" type="url" :valeur="$outil->lien" />
        <x-formulaire.champ nom="ordre" libelle="Ordre d’affichage" type="number" :valeur="$outil->ordre ?? 0" />
        <x-formulaire.case nom="actif" libelle="Affiché sur le site" :coche="$outil->actif" />
        <div><button class="bouton-principal">Enregistrer</button></div>
    </form>
</x-administration.mise-en-page>
