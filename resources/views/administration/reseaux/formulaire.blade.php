<x-administration.mise-en-page :titre="$reseau->exists ? 'Modifier le réseau' : 'Nouveau réseau'">
    <h1 class="font-titre text-3xl font-extrabold">{{ $reseau->exists ? 'Modifier le réseau' : 'Nouveau réseau' }}</h1>
    <form class="mt-8 grid max-w-xl gap-5" method="POST" action="{{ $reseau->exists ? route('administration.reseaux.update', $reseau) : route('administration.reseaux.store') }}">
        @csrf
        @if ($reseau->exists)
            @method('PUT')
        @endif
        <x-formulaire.champ nom="nom" libelle="Nom affiché" :valeur="$reseau->nom" required />
        <x-formulaire.champ nom="url" libelle="Adresse (URL complète)" type="url" :valeur="$reseau->url" required />
        <label class="grid gap-1.5">
            <span class="text-sm font-semibold">Icône</span>
            <select name="icone" class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm dark:border-white/15 dark:bg-bleu-950">
                @foreach (\App\Models\ReseauSocial::ICONES as $cle => $libelle)
                    <option value="{{ $cle }}" @selected(old('icone', $reseau->icone) === $cle)>{{ $libelle }}</option>
                @endforeach
            </select>
        </label>
        <x-formulaire.champ nom="ordre" libelle="Ordre d’affichage" type="number" :valeur="$reseau->ordre ?? 0" />
        <div class="grid gap-3 sm:grid-cols-2">
            <x-formulaire.case nom="actif" libelle="Affiché sur le site" :coche="$reseau->actif" />
            <x-formulaire.case nom="principal" libelle="Réseau principal" :coche="$reseau->principal" />
        </div>
        <div><button class="bouton-principal">Enregistrer</button></div>
    </form>
</x-administration.mise-en-page>
