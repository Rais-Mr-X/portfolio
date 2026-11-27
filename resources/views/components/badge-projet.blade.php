@props(['projet'])

{{-- Nature et statut réels du projet : l'honnêteté fait partie de la présentation. --}}
<span class="rounded-md bg-bleu-50 px-2 py-1 font-mono text-[11px] font-semibold text-bleu-700 dark:bg-bleu-900/60 dark:text-bleu-200">{{ $projet->nature->libelle() }}</span>
<span @class([
    'rounded-md px-2 py-1 font-mono text-[11px] font-semibold',
    'bg-emerald-50 text-emerald-700 dark:bg-emerald-900/40 dark:text-emerald-300' => in_array($projet->statut, [\App\Enums\StatutProjet::Termine, \App\Enums\StatutProjet::EnProduction]),
    'bg-or-100 text-or-700 dark:bg-or-700/20 dark:text-or-200' => ! in_array($projet->statut, [\App\Enums\StatutProjet::Termine, \App\Enums\StatutProjet::EnProduction]),
])>{{ $projet->statut->libelle() }}@if ($projet->annee) · {{ $projet->annee }}@endif</span>
