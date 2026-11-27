<x-administration.mise-en-page :titre="$competence->exists ? 'Modifier la compétence' : 'Nouvelle compétence'">
    <h1 class="font-titre text-3xl font-bold">{{ $competence->exists ? 'Modifier la compétence' : 'Nouvelle compétence' }}</h1>
    <form class="mt-8 grid max-w-xl gap-5" method="POST" action="{{ $competence->exists ? route('administration.competences.update', $competence) : route('administration.competences.store') }}">
        @csrf
        @if ($competence->exists)
            @method('PUT')
        @endif
        <x-formulaire.champ nom="nom" libelle="Nom" :valeur="$competence->nom" required />
        <x-formulaire.champ nom="categorie" libelle="Catégorie" :valeur="$competence->categorie" aide="Exemples : Back-end, Front-end, Données, Conception, Outils, Exploration." required />
        <x-formulaire.selection nom="niveau" libelle="Niveau réel d’utilisation" :options="App\Enums\NiveauCompetence::cases()" :valeur="$competence->niveau" />
        <x-formulaire.champ nom="contexte" libelle="Contexte (facultatif)" :valeur="$competence->contexte" aide="Où vous l’avez utilisée ou apprise. Exemple : Formation ODC." />
        <x-formulaire.champ nom="ordre" libelle="Ordre d’affichage" type="number" :valeur="$competence->ordre ?? 0" />
        <x-formulaire.case nom="active" libelle="Affichée sur le site" :coche="$competence->active ?? true" />
        <div><button class="bouton-principal">Enregistrer</button></div>
    </form>
</x-administration.mise-en-page>
