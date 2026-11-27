@props(['code', 'titre', 'message', 'retour' => true])

{{-- Page d'erreur autonome : aucune requête en base, pour fonctionner même si la base est indisponible. --}}
<x-composants.mise-en-page :titre="$titre.' — Israël Mukadi'" :indexable="false">
    <main class="relative grid min-h-screen overflow-hidden bg-bleu-950 text-white">
        <div class="texture-circuit absolute inset-0 opacity-10" aria-hidden="true"></div>
        <x-motif.fond-circuit class="absolute -top-20 -right-32 w-[760px] text-bleu-800" />
        <x-motif.fond-circuit class="absolute -bottom-32 -left-40 w-[700px] rotate-180 text-bleu-900" />

        <div class="conteneur relative grid items-center gap-12 py-16 lg:grid-cols-[1.2fr_1fr]">
            <div>
                <a href="{{ url('/') }}" class="inline-flex items-center gap-3"><x-logo variante="clair" class="h-10" /><span class="font-titre text-lg font-extrabold">Israël Mukadi</span></a>
                <p class="mt-14 font-mono text-sm tracking-[0.3em] text-or-300 uppercase">Erreur {{ $code }}</p>
                <h1 class="mt-5 text-4xl leading-[1.05] font-extrabold tracking-tight sm:text-6xl">{{ $titre }}</h1>
                <p class="mt-6 max-w-xl text-lg leading-8 text-bleu-100">{{ $message }}</p>
                @if ($retour)
                    <div class="mt-10 flex flex-wrap gap-3">
                        <a href="{{ url('/') }}" class="bouton-or">Revenir à l’accueil</a>
                        <a href="{{ url('/contact') }}" class="bouton-clair">Me contacter</a>
                    </div>
                @endif
            </div>
            <div class="relative hidden justify-center lg:flex" aria-hidden="true">
                <div class="relative grid size-80 place-items-center rounded-[2.5rem] bg-bleu-600 ring-8 ring-white/5">
                    <span class="font-titre text-8xl font-extrabold text-white">{{ $code }}</span>
                    @for ($broche = 0; $broche < 6; $broche++)
                        <span class="absolute -top-3 h-4 w-3 rounded-sm bg-or-300" style="left: {{ 48 + $broche * 44 }}px"></span>
                        <span class="absolute -bottom-3 h-4 w-3 rounded-sm bg-or-300" style="left: {{ 48 + $broche * 44 }}px"></span>
                    @endfor
                    <x-motif.racine class="absolute -right-10 -bottom-10 w-40 animate-flotte" />
                </div>
            </div>
        </div>
    </main>
</x-composants.mise-en-page>
