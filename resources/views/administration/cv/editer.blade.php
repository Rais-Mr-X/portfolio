<x-administration.mise-en-page titre="CV">
    <h1 class="font-titre text-3xl font-extrabold">CV</h1>
    <p class="mt-1 text-sm text-slate-500">Le bouton « Télécharger mon CV » apparaît sur la page À propos dès qu’un fichier est en ligne.</p>
    <form method="POST" enctype="multipart/form-data" action="{{ route('administration.cv.mettre-a-jour') }}" class="carte mt-8 grid max-w-xl gap-5 p-8">
        @csrf
        @method('PUT')
        <x-formulaire.champ nom="cv" libelle="Nouveau fichier PDF" type="file" accept="application/pdf" required />
        <div class="flex flex-wrap items-center gap-4">
            <button class="bouton-principal">Enregistrer le CV</button>
            @if ($profil->cv)
                <a class="text-sm font-semibold text-bleu-700 dark:text-or-300" href="{{ route('cv.telecharger') }}">Télécharger le CV actuel</a>
            @endif
        </div>
    </form>
</x-administration.mise-en-page>
