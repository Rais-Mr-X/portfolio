<x-administration.mise-en-page titre="Profil & accueil">
    <h1 class="font-titre text-3xl font-extrabold">Profil & accueil</h1>
    <p class="mt-1 text-sm text-slate-500">Ces informations alimentent l’accueil, la page À propos, le pied de page et le référencement.</p>
    <form class="mt-8 grid max-w-3xl gap-10" method="POST" enctype="multipart/form-data" action="{{ route('administration.profil.mettre-a-jour') }}">
        @csrf
        @method('PUT')
        <fieldset class="grid gap-5">
            <legend class="mb-2 font-titre text-lg font-bold">Identité</legend>
            <div class="grid gap-5 sm:grid-cols-2">
                <x-formulaire.champ nom="nom_complet" libelle="Nom complet" :valeur="$profil->nom_complet" required />
                <x-formulaire.champ nom="titre_professionnel" libelle="Titre professionnel" :valeur="$profil->titre_professionnel" required />
                <x-formulaire.champ nom="signature" libelle="Signature" :valeur="$profil->signature" />
                <x-formulaire.champ nom="disponibilite" libelle="Disponibilité" :valeur="$profil->disponibilite" />
            </div>
            <x-formulaire.champ nom="photo" libelle="Photo de profil" type="file" accept="image/webp,image/jpeg,image/png" aide="Carrée de préférence, 4 Mo maximum." />
            <img src="{{ $profil->urlPhoto() }}" alt="Photo actuelle" class="size-28 rounded-2xl object-cover">
        </fieldset>
        <fieldset class="grid gap-5">
            <legend class="mb-2 font-titre text-lg font-bold">Page d’accueil</legend>
            <x-formulaire.zone-texte nom="accroche" libelle="Grand titre" :valeur="$profil->accroche" :lignes="2" />
            <x-formulaire.zone-texte nom="sous_accroche" libelle="Texte sous le titre" :valeur="$profil->sous_accroche" :lignes="3" />
        </fieldset>
        <fieldset class="grid gap-5">
            <legend class="mb-2 font-titre text-lg font-bold">Biographie</legend>
            <x-formulaire.zone-texte nom="biographie_courte" libelle="Biographie courte (aussi utilisée pour le référencement)" :valeur="$profil->biographie_courte" :lignes="3" required />
            <x-formulaire.zone-texte nom="biographie_complete" libelle="Biographie complète (page À propos)" :valeur="$profil->biographie_complete" :lignes="10" aide="Séparez les paragraphes par une ligne vide." required />
        </fieldset>
        <fieldset class="grid gap-5 sm:grid-cols-3">
            <legend class="mb-2 font-titre text-lg font-bold">Coordonnées</legend>
            <x-formulaire.champ nom="email" libelle="E-mail" type="email" :valeur="$profil->email" required />
            <x-formulaire.champ nom="whatsapp" libelle="WhatsApp" :valeur="$profil->whatsapp" aide="Chiffres uniquement, avec l’indicatif : 243…" />
            <x-formulaire.champ nom="ville" libelle="Ville" :valeur="$profil->ville" />
        </fieldset>
        <fieldset class="grid gap-5">
            <legend class="mb-2 font-titre text-lg font-bold">Sécurité</legend>
            <x-formulaire.champ nom="email_securite" libelle="E-mail de sécurité" type="email" :valeur="$profil->email_securite" aide="Reçoit les codes de connexion et l’alerte de chaque tentative. Vide : l’e-mail public ci-dessus est utilisé. Vérifiez bien l’adresse : sans elle, vous ne pourrez plus vous connecter." />
        </fieldset>
        <div><button class="bouton-principal">Enregistrer</button></div>
    </form>
</x-administration.mise-en-page>
