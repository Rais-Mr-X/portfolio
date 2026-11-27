<x-composants.mise-en-page titre="Vérification de connexion" :indexable="false">
    <main class="grid min-h-screen place-items-center bg-papier px-5 py-16 dark:bg-nuit">
        <form method="POST" action="{{ route('verification.verifier') }}" class="carte grid w-full max-w-md gap-6 p-8 sm:p-10">
            @csrf
            <x-logo class="h-10" />
            <div>
                <p class="surtitre">Étape 2 sur 2</p>
                <h1 class="mt-3 font-titre text-3xl font-extrabold">Vérifiez votre identité</h1>
                <p class="mt-3 leading-7 text-slate-600 dark:text-slate-300">Un code à 6 chiffres vient d’être envoyé à votre adresse de sécurité. Il expire dans {{ \App\Services\DoubleAuthentification::MINUTES_DE_VALIDITE }} minutes.</p>
            </div>

            @if ($codeLocal)
                <p class="rounded-xl border border-or-300 bg-or-50 p-4 text-sm text-or-700 dark:bg-or-700/15 dark:text-or-200">Mode local : votre code est <strong class="font-mono text-base">{{ $codeLocal }}</strong>. Ce raccourci n’existe pas en production.</p>
            @endif

            <p class="text-xs leading-5 text-slate-500">Rien reçu ? Avec Gmail, un e-mail envoyé à soi-même arrive souvent dans « Messages envoyés » : vérifiez ce dossier et vos spams.</p>

            <label class="grid gap-2">
                <span class="text-sm font-semibold">Code de vérification</span>
                <input name="code" inputmode="numeric" autocomplete="one-time-code" pattern="[0-9]{6}" maxlength="6" required autofocus class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3.5 text-center font-mono text-3xl tracking-[0.5em] outline-none focus:border-bleu-500 focus:ring-2 focus:ring-bleu-500/20 dark:border-white/15 dark:bg-white/5">
                @error('code')
                    <span class="text-sm font-medium text-red-600">{{ $message }} Il reste {{ $essaisRestants }} essai(s).</span>
                @enderror
            </label>

            <button class="bouton-principal py-3.5">Se connecter</button>
            <a href="{{ route('connexion') }}" class="text-center text-sm text-slate-500 hover:text-bleu-700">Recommencer la connexion</a>
        </form>
    </main>
</x-composants.mise-en-page>
