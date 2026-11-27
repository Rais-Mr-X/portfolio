<x-administration.mise-en-page :titre="$experience->exists ? 'Modifier l’étape' : 'Nouvelle étape du parcours'">
    <h1 class="font-titre text-3xl font-bold">{{ $experience->exists ? 'Modifier l’étape' : 'Nouvelle étape du parcours' }}</h1>
    <form class="mt-8 grid max-w-2xl gap-5" method="POST" action="{{ $experience->exists ? route('administration.experiences.update', $experience) : route('administration.experiences.store') }}">
        @csrf
        @if ($experience->exists)
            @method('PUT')
        @endif
        <x-formulaire.selection nom="type" libelle="Type d’étape" :options="App\Enums\TypeEtapeParcours::cases()" :valeur="$experience->type" />
        <div class="grid gap-5 sm:grid-cols-2">
            <x-formulaire.champ nom="poste" libelle="Intitulé (poste, diplôme…)" :valeur="$experience->poste" required />
            <x-formulaire.champ nom="organisation" libelle="Organisation / établissement" :valeur="$experience->organisation" required />
            <x-formulaire.champ nom="lieu" libelle="Lieu" :valeur="$experience->lieu" />
            <x-formulaire.champ nom="ordre" libelle="Ordre (à date égale)" type="number" :valeur="$experience->ordre ?? 0" />
            <x-formulaire.champ nom="date_debut" libelle="Début" type="date" :valeur="$experience->date_debut?->format('Y-m-d')" required />
            <x-formulaire.champ nom="date_fin" libelle="Fin" type="date" :valeur="$experience->date_fin?->format('Y-m-d')" />
        </div>
        <x-formulaire.zone-texte nom="description" libelle="Description" :valeur="$experience->description" required />
        <x-formulaire.zone-texte nom="lecon" libelle="Ce que j’en retiens (facultatif)" :valeur="$experience->lecon" :lignes="3" />
        <div class="grid gap-3 sm:grid-cols-2">
            <x-formulaire.case nom="en_cours" libelle="En cours" :coche="$experience->en_cours" />
            <x-formulaire.case nom="publie" libelle="Affichée sur le site" :coche="$experience->publie ?? true" />
        </div>
        <div><button class="bouton-principal">Enregistrer</button></div>
    </form>
</x-administration.mise-en-page>
