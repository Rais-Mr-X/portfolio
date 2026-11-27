<x-composants.mise-en-page titre="Connexion administration" :indexable="false">
    <main class="grid min-h-screen lg:grid-cols-2">
        <div class="relative hidden overflow-hidden bg-bleu-950 lg:grid lg:place-items-center">
            <div class="texture-circuit absolute inset-0 opacity-10" aria-hidden="true"></div>
            <div class="relative text-center text-white">
                <x-logo variante="clair" class="mx-auto h-20" />
                <p class="mt-8 font-titre text-3xl font-extrabold">Israël Mukadi</p>
                <p class="mt-3 font-mono text-xs tracking-[0.2em] text-or-300 uppercase">Diagnostiquer. Concevoir. Développer.</p>
                <x-motif.racine class="mx-auto mt-10 w-48 animate-flotte" />
            </div>
        </div>
        <div class="grid place-items-center px-5 py-16">
            <form method="POST" action="{{ route('connexion.stocker') }}" class="grid w-full max-w-md gap-5">
                @csrf
                <x-logo class="h-10 lg:hidden" />
                <div>
                    <p class="surtitre">Espace privé</p>
                    <h1 class="mt-3 font-titre text-3xl font-extrabold">Administration</h1>
                    <p class="mt-2 text-sm text-slate-500">Accès réservé à l’administrateur du portfolio.</p>
                </div>
                <x-formulaire.champ nom="email" libelle="E-mail" type="email" autocomplete="username" required autofocus />
                <x-formulaire.champ nom="password" libelle="Mot de passe" type="password" autocomplete="current-password" required />
                <button class="bouton-principal py-3.5">Continuer</button>
                <p class="flex items-start gap-2 text-xs leading-5 text-slate-500"><span class="led mt-1.5 shrink-0"></span>Connexion protégée : un code de vérification vous sera envoyé par e-mail. Chaque tentative est signalée.</p>
                <a href="{{ route('accueil') }}" class="text-center text-sm text-slate-500 hover:text-bleu-700">← Retour au site</a>
            </form>
        </div>
    </main>
</x-composants.mise-en-page>
