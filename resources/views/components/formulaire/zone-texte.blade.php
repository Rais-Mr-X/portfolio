@props(['nom', 'libelle', 'valeur' => null, 'aide' => null, 'lignes' => 4])

<label class="grid gap-1.5">
    <span class="text-sm font-semibold">{{ $libelle }}</span>
    <textarea name="{{ $nom }}" rows="{{ $lignes }}" {{ $attributes->merge(['class' => 'w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm leading-6 outline-none focus:border-bleu-500 focus:ring-2 focus:ring-bleu-500/20 dark:border-white/15 dark:bg-white/5']) }}>{{ old($nom, $valeur) }}</textarea>
    @if ($aide)
        <span class="text-xs text-slate-500">{{ $aide }}</span>
    @endif
    @error($nom)
        <span class="text-xs font-medium text-red-600">{{ $message }}</span>
    @enderror
</label>
