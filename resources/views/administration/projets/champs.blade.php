@php
    use App\Enums\NatureProjet;
    use App\Enums\StatutProjet;
@endphp

<fieldset class="grid gap-5">
    <legend class="mb-2 font-titre text-lg font-bold">Identité du projet</legend>
    <div class="grid gap-5 sm:grid-cols-2">
        <x-formulaire.champ nom="titre" libelle="Titre" :valeur="$projet->titre" required />
        <x-formulaire.champ nom="slug" libelle="Slug (adresse)" :valeur="$projet->slug" aide="Lettres, chiffres et tirets. Exemple : inscriptions-scolaires" required />
        <x-formulaire.selection nom="nature" libelle="Nature" :options="NatureProjet::cases()" :valeur="$projet->nature" />
        <x-formulaire.selection nom="statut" libelle="Statut réel" :options="StatutProjet::cases()" :valeur="$projet->statut" />
        <x-formulaire.champ nom="annee" libelle="Année" type="number" :valeur="$projet->annee" />
        <x-formulaire.champ nom="ordre" libelle="Ordre d’affichage" type="number" :valeur="$projet->ordre ?? 0" />
    </div>
    <x-formulaire.zone-texte nom="extrait" libelle="Résumé (une ou deux phrases)" :valeur="$projet->extrait" :lignes="2" required />
</fieldset>

<fieldset class="grid gap-5">
    <legend class="mb-2 font-titre text-lg font-bold">Étude de cas</legend>
    <x-formulaire.zone-texte nom="contexte" libelle="Contexte" :valeur="$projet->contexte" :lignes="3" />
    <x-formulaire.zone-texte nom="probleme" libelle="Le problème" :valeur="$projet->probleme" />
    <x-formulaire.zone-texte nom="solution" libelle="La solution" :valeur="$projet->solution" />
    <x-formulaire.zone-texte nom="fonctionnalites" libelle="Fonctionnalités" :valeur="implode(PHP_EOL, $projet->fonctionnalites ?? [])" :lignes="5" aide="Une fonctionnalité par ligne." />
    <x-formulaire.zone-texte nom="role" libelle="Mon rôle" :valeur="$projet->role" :lignes="2" />
    <x-formulaire.zone-texte nom="impact" libelle="État du projet (facultatif, une ou deux phrases)" :valeur="$projet->impact" :lignes="3" />
    <x-formulaire.zone-texte nom="enseignements" libelle="Ce que j’en retiens" :valeur="$projet->enseignements" :lignes="3" />
</fieldset>

<fieldset class="grid gap-5">
    <legend class="mb-2 font-titre text-lg font-bold">Technique et liens</legend>
    <x-formulaire.champ nom="technologies" libelle="Technologies" :valeur="implode(', ', $projet->technologies ?? [])" aide="Séparées par des virgules. Uniquement celles réellement utilisées." />
    <div class="grid gap-5 sm:grid-cols-2">
        <x-formulaire.champ nom="lien_projet" libelle="Lien de démonstration" type="url" :valeur="$projet->lien_projet" />
        <x-formulaire.champ nom="lien_depot" libelle="Dépôt GitHub" type="url" :valeur="$projet->lien_depot" />
    </div>
    <x-formulaire.champ nom="image" libelle="Image de couverture" type="file" accept="image/webp,image/jpeg,image/png" aide="WebP de préférence, 4 Mo maximum." />
    @if ($projet->url_image)
        <img src="{{ $projet->url_image }}" alt="Image actuelle" class="h-32 w-auto rounded-xl object-cover">
    @endif
</fieldset>

<fieldset class="grid gap-5">
    <legend class="mb-2 font-titre text-lg font-bold">Galerie du projet</legend>
    <x-formulaire.champ nom="galerie[]" libelle="Ajouter des photos" type="file" accept="image/webp,image/jpeg,image/png" multiple aide="Captures d’écran, démonstrations, présentation… Jusqu’à 12 photos à la fois." />
    @error('galerie.*')
        <span class="text-xs font-medium text-red-600">{{ $message }}</span>
    @enderror
    @if ($projet->exists && $projet->images->isNotEmpty())
        <div class="grid gap-4 sm:grid-cols-2">
            @foreach ($projet->images as $image)
                <div class="carte p-3">
                    <img src="{{ $image->url }}" alt="" class="aspect-video w-full rounded-lg object-cover">
                    <input name="legendes[{{ $image->id }}]" value="{{ old('legendes.'.$image->id, $image->legende) }}" placeholder="Légende" class="mt-3 w-full rounded-lg border border-slate-300 bg-transparent px-3 py-2 text-sm dark:border-white/15">
                    <button form="supprimer-image-{{ $image->id }}" class="mt-2 text-sm text-red-600" onclick="return confirm('Retirer cette photo ?')">Retirer la photo</button>
                </div>
            @endforeach
        </div>
    @endif
</fieldset>

<fieldset class="grid gap-3 sm:grid-cols-2">
    <legend class="mb-2 font-titre text-lg font-bold">Publication</legend>
    <x-formulaire.case nom="publie" libelle="Publié sur le site" :coche="$projet->publie" aide="Décochez tant que les informations ne sont pas vérifiées." />
    <x-formulaire.case nom="mis_en_avant" libelle="Mis en avant" :coche="$projet->mis_en_avant" aide="Affiché en premier sur l’accueil." />
</fieldset>
