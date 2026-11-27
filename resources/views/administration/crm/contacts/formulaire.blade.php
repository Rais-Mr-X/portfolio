<x-administration.mise-en-page :titre="$contact->exists ? 'Modifier le contact' : 'Nouveau contact'">
    <h1 class="font-titre text-3xl font-extrabold">{{ $contact->exists ? 'Modifier le contact' : 'Nouveau contact' }}</h1>
    <form class="mt-8 grid max-w-2xl gap-5" method="POST" action="{{ $contact->exists ? route('administration.contacts.update', $contact) : route('administration.contacts.store') }}">
        @csrf
        @if ($contact->exists)
            @method('PUT')
        @endif
        <div class="grid gap-5 sm:grid-cols-2">
            <x-formulaire.selection nom="type" libelle="Type" :options="\App\Enums\TypeContactCrm::cases()" :valeur="$contact->type" />
            <x-formulaire.champ nom="source" libelle="Source" :valeur="$contact->source" aide="Exemples : recommandation, Facebook, salon, formulaire du site." />
            <x-formulaire.champ nom="nom" libelle="Nom" :valeur="$contact->nom" required />
            <x-formulaire.champ nom="organisation" libelle="Organisation" :valeur="$contact->organisation" />
            <x-formulaire.champ nom="email" libelle="E-mail" type="email" :valeur="$contact->email" />
            <x-formulaire.champ nom="telephone" libelle="Téléphone / WhatsApp" :valeur="$contact->telephone" />
        </div>
        <x-formulaire.zone-texte nom="notes" libelle="Notes" :valeur="$contact->notes" :lignes="5" />
        <div><button class="bouton-principal">Enregistrer</button></div>
    </form>
</x-administration.mise-en-page>
