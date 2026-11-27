<x-administration.mise-en-page :titre="$article->exists ? 'Modifier l’article' : 'Nouvel article'">
    <h1 class="font-titre text-3xl font-extrabold">{{ $article->exists ? 'Modifier l’article' : 'Nouvel article' }}</h1>
    <form class="mt-8 grid max-w-4xl gap-5" method="POST" enctype="multipart/form-data" action="{{ $article->exists ? route('administration.articles.update', $article) : route('administration.articles.store') }}">
        @csrf
        @if ($article->exists)
            @method('PUT')
        @endif
        <div class="grid gap-5 sm:grid-cols-2">
            <x-formulaire.champ nom="titre" libelle="Titre" :valeur="$article->titre" required />
            <x-formulaire.champ nom="slug" libelle="Slug (adresse)" :valeur="$article->slug" aide="Exemple : pourquoi-excel-devient-dangereux" required />
            <x-formulaire.champ nom="categorie" libelle="Catégorie" :valeur="$article->categorie" list="categories-blog" aide="Exemples : Digitalisation, Développement web, Photographie, Communication digitale, Carrière." required />
            <x-formulaire.champ nom="publie_le" libelle="Date de publication" type="datetime-local" :valeur="$article->publie_le?->format('Y-m-d\TH:i')" aide="Une date future programme l’article." />
        </div>
        <datalist id="categories-blog">
            @foreach (['Digitalisation', 'Développement web', 'Solutions métier', 'Photographie', 'Communication digitale', 'Carrière', 'Vie de développeur'] as $suggestion)
                <option value="{{ $suggestion }}"></option>
            @endforeach
        </datalist>
        <x-formulaire.zone-texte nom="extrait" libelle="Résumé (affiché dans la liste et sur les réseaux)" :valeur="$article->extrait" :lignes="2" required />
        <x-formulaire.zone-texte nom="contenu" libelle="Contenu (Markdown)" :valeur="$article->contenu" :lignes="22" class="font-mono" aide="## Titre de partie · **gras** · *italique* · - liste · [lien](https://…) · > citation · `code`" required />
        <x-formulaire.champ nom="couverture" libelle="Image de couverture (facultatif)" type="file" accept="image/webp,image/jpeg,image/png" />
        @if ($article->url_couverture)
            <img src="{{ $article->url_couverture }}" alt="Couverture actuelle" class="h-40 w-auto rounded-xl object-cover">
        @endif
        <x-formulaire.case nom="publie" libelle="Publier" :coche="$article->publie" aide="Décoché : l’article reste un brouillon invisible." />
        <div><button class="bouton-principal">Enregistrer</button></div>
    </form>
</x-administration.mise-en-page>
