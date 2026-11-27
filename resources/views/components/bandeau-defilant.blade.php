@props(['elements'])

{{-- Bandeau qui défile en continu ; le contenu est dupliqué pour une boucle sans couture. --}}
<div {{ $attributes->merge(['class' => 'group relative overflow-hidden border-y border-bleu-900 bg-bleu-950 py-5 text-white']) }}>
    <div class="flex w-max animate-defilement gap-10 group-hover:[animation-play-state:paused]">
        @foreach ([1, 2] as $copie)
            <ul class="flex shrink-0 items-center gap-10" @if ($copie === 2) aria-hidden="true" @endif>
                @foreach ($elements as $element)
                    <li class="flex items-center gap-10 font-titre text-lg font-bold whitespace-nowrap sm:text-xl">
                        {{ $element }}
                        <x-motif.gingembre class="h-6" />
                    </li>
                @endforeach
            </ul>
        @endforeach
    </div>
</div>
