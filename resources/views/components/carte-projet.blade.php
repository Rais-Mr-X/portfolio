@props(['projet', 'grande' => false])

<article {{ $attributes->merge(['class' => 'carte-interactive group flex flex-col '.($grande ? 'lg:grid lg:grid-cols-[1.3fr_1fr]' : '')]) }}>
    <x-motif.coin-puce />
    <div class="relative overflow-hidden {{ $grande ? 'lg:aspect-[16/10]' : '' }}">
        @if ($projet->url_image)
            <img src="{{ $projet->url_image }}" alt="Aperçu du projet {{ $projet->titre }}" class="aspect-[16/10] h-full w-full object-cover transition duration-700 group-hover:scale-105" loading="lazy">
        @else
            <div class="texture-circuit relative grid aspect-[16/10] h-full place-items-center bg-bleu-600" aria-hidden="true">
                <div class="grid size-24 place-items-center rounded-2xl border-4 border-or-300 bg-bleu-700 transition duration-500 group-hover:rotate-6">
                    <span class="font-titre text-4xl font-extrabold text-white">{{ mb_strtoupper(mb_substr($projet->titre, 0, 1)) }}</span>
                </div>
            </div>
        @endif
    </div>
    <div class="flex flex-1 flex-col p-6 {{ $grande ? 'lg:justify-center lg:p-12' : '' }}">
        <div class="flex flex-wrap gap-2"><x-badge-projet :projet="$projet" /></div>
        <h3 class="mt-4 font-extrabold tracking-tight {{ $grande ? 'text-2xl xl:text-4xl' : 'text-xl' }}">{{ $projet->titre }}</h3>
        <p class="mt-3 leading-7 text-slate-600 dark:text-slate-300 {{ $grande ? 'text-lg' : 'flex-1' }}">{{ $projet->extrait }}</p>
        @if ($grande && $projet->probleme)
            <p class="mt-5 border-l-2 border-gingembre-400 pl-4 text-sm leading-6 text-slate-600 dark:text-slate-300"><span class="font-semibold text-gingembre-600 dark:text-gingembre-400">Le symptôme :</span> {{ \Illuminate\Support\Str::limit($projet->probleme, 180) }}</p>
        @endif
        @if ($projet->technologies)
            <p class="mt-5 font-mono text-[11px] tracking-wider text-slate-500 uppercase">{{ implode(' · ', array_slice($projet->technologies, 0, 5)) }}</p>
        @endif
        <a href="{{ route('projets.afficher', $projet) }}" class="mt-6 inline-flex items-center gap-2 text-sm font-bold text-bleu-700 after:absolute after:inset-0 dark:text-or-300">
            Lire l’étude de cas <x-icone nom="fleche" class="size-4 transition group-hover:translate-x-1" />
        </a>
    </div>
</article>
