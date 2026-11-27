@props(['variante' => 'couleur'])

{{--
    Monogramme « MI » d'Israël Mukadi, redessiné en vectoriel à partir du logo officiel
    (inspirations/logo israel mukadi/LOGO MUKADI.png).
    Variantes : « couleur » (bleu + or, s'inverse en sombre) ou « clair » (sur fond bleu/sombre).
--}}
@php
    $classesBarres = match ($variante) {
        'clair' => 'fill-white',
        default => 'fill-bleu-600 dark:fill-white',
    };
@endphp

<svg {{ $attributes->merge(['class' => 'h-9 w-auto']) }} viewBox="470 300 1070 1340" role="img" aria-label="Logo Israël Mukadi" xmlns="http://www.w3.org/2000/svg">
    <rect class="{{ $classesBarres }}" x="484" y="440" width="254" height="1188" rx="127"/>
    <rect class="{{ $classesBarres }}" x="1270" y="440" width="254" height="1188" rx="127"/>
    <rect class="{{ $classesBarres }}" x="874" y="708" width="256" height="492" rx="96"/>
    <circle class="fill-or-300" cx="1000" cy="414" r="103"/>
</svg>
