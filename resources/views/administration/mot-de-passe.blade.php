<x-administration.mise-en-page titre="Mot de passe">
    <h1 class="font-titre text-3xl font-extrabold">Mot de passe</h1>
    <form class="carte mt-8 grid max-w-xl gap-5 p-8" method="POST" action="{{ route('administration.mot-de-passe.mettre-a-jour') }}">
        @csrf
        @method('PUT')
        <x-formulaire.champ nom="mot_de_passe_actuel" libelle="Mot de passe actuel" type="password" autocomplete="current-password" required />
        <x-formulaire.champ nom="password" libelle="Nouveau mot de passe" type="password" autocomplete="new-password" aide="12 caractères minimum, avec des lettres et des chiffres." required />
        <x-formulaire.champ nom="password_confirmation" libelle="Confirmer le nouveau mot de passe" type="password" autocomplete="new-password" required />
        <div><button class="bouton-principal">Changer le mot de passe</button></div>
    </form>
</x-administration.mise-en-page>
