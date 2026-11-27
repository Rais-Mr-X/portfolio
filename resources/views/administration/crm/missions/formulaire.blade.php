<x-administration.mise-en-page :titre="$mission->exists ? 'Modifier la mission' : 'Nouvelle mission'">
    <h1 class="font-titre text-3xl font-extrabold">{{ $mission->exists ? 'Modifier la mission' : 'Nouvelle mission' }}</h1>
    <form class="mt-8 grid max-w-3xl gap-5" method="POST" action="{{ $mission->exists ? route('administration.missions.update', $mission) : route('administration.missions.store') }}">
        @csrf
        @if ($mission->exists)
            @method('PUT')
        @endif
        <x-formulaire.champ nom="titre" libelle="Titre" :valeur="$mission->titre" required />
        <div class="grid gap-5 sm:grid-cols-2">
            <label class="grid gap-1.5">
                <span class="text-sm font-semibold">Contact</span>
                <select name="contact_crm_id" class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm dark:border-white/15 dark:bg-bleu-950">
                    <option value="">Aucun (projet personnel)</option>
                    @foreach ($contacts as $contact)
                        <option value="{{ $contact->id }}" @selected((int) old('contact_crm_id', $mission->contact_crm_id) === $contact->id)>{{ $contact->libelleComplet() }}</option>
                    @endforeach
                </select>
            </label>
            <x-formulaire.selection nom="statut" libelle="Étape" :options="\App\Enums\StatutMission::cases()" :valeur="$mission->statut" />
            <x-formulaire.champ nom="domaine" libelle="Domaine" :valeur="$mission->domaine" list="domaines-missions" />
            <label class="grid gap-1.5">
                <span class="text-sm font-semibold">Devise</span>
                <select name="devise" class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm dark:border-white/15 dark:bg-bleu-950">
                    @foreach (['USD' => 'Dollar US', 'CDF' => 'Franc congolais', 'EUR' => 'Euro'] as $code => $libelle)
                        <option value="{{ $code }}" @selected(old('devise', $mission->devise) === $code)>{{ $libelle }}</option>
                    @endforeach
                </select>
            </label>
            <x-formulaire.champ nom="montant" libelle="Montant convenu" type="number" step="0.01" min="0" :valeur="$mission->montant" />
            <x-formulaire.champ nom="montant_encaisse" libelle="Déjà encaissé" type="number" step="0.01" min="0" :valeur="$mission->montant_encaisse ?? 0" />
            <x-formulaire.champ nom="date_debut" libelle="Début" type="date" :valeur="$mission->date_debut?->format('Y-m-d')" />
            <x-formulaire.champ nom="echeance" libelle="Échéance" type="date" :valeur="$mission->echeance?->format('Y-m-d')" />
        </div>
        <datalist id="domaines-missions">
            @foreach (['Développement & digitalisation', 'Site web', 'Maintenance', 'Photographie', 'Communication digitale', 'Formation'] as $suggestion)
                <option value="{{ $suggestion }}"></option>
            @endforeach
        </datalist>
        <x-formulaire.zone-texte nom="description" libelle="Description / périmètre" :valeur="$mission->description" :lignes="5" />
        <div><button class="bouton-principal">Enregistrer</button></div>
    </form>
</x-administration.mise-en-page>
