<x-administration.mise-en-page :titre="$document->exists ? 'Modifier le document' : 'Nouveau document'">
    <h1 class="font-titre text-3xl font-extrabold">{{ $document->exists ? 'Modifier le document' : 'Nouveau document' }}</h1>
    <form class="mt-8 grid max-w-2xl gap-5" method="POST" enctype="multipart/form-data" action="{{ $document->exists ? route('administration.documents.update', $document) : route('administration.documents.store') }}">
        @csrf
        @if ($document->exists)
            @method('PUT')
        @endif
        <x-formulaire.selection nom="type" libelle="Type de document" :options="\App\Enums\TypeDocument::cases()" :valeur="$document->type" />
        <div class="grid gap-5 sm:grid-cols-2">
            <x-formulaire.champ nom="titre" libelle="Titre" :valeur="$document->titre" required />
            <x-formulaire.champ nom="slug" libelle="Slug (adresse)" :valeur="$document->slug" aide="Exemple : rapport-activite-2026" required />
            <x-formulaire.champ nom="annee" libelle="Année" type="number" :valeur="$document->annee" />
            <x-formulaire.champ nom="ordre" libelle="Ordre d’affichage" type="number" :valeur="$document->ordre ?? 0" />
        </div>
        <x-formulaire.zone-texte nom="description" libelle="Description" :valeur="$document->description" :lignes="3" />
        <x-formulaire.champ nom="fichier" libelle="{{ $document->exists ? 'Remplacer le fichier' : 'Fichier' }}" type="file" accept=".pdf,.docx,.pptx,.xlsx" aide="PDF, Word, PowerPoint ou Excel, 25 Mo maximum." :required="! $document->exists" />
        @if ($document->exists)
            <p class="text-sm text-slate-500">Fichier actuel : {{ $document->extension() }}, {{ $document->taille_lisible }}</p>
        @endif
        <x-formulaire.champ nom="couverture" libelle="Image de couverture (facultatif)" type="file" accept="image/webp,image/jpeg,image/png" />
        @if ($document->url_couverture)
            <img src="{{ $document->url_couverture }}" alt="Couverture actuelle" class="h-40 w-auto rounded-xl object-cover">
        @endif
        <x-formulaire.case nom="publie" libelle="Téléchargeable sur le site" :coche="$document->publie" />
        <div><button class="bouton-principal">Enregistrer</button></div>
    </form>
</x-administration.mise-en-page>
