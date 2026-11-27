@props(['nom', 'libelle', 'coche' => false, 'aide' => null])

<label class="flex items-start gap-3 rounded-xl border border-slate-200 p-3.5 dark:border-white/10">
    <input type="hidden" name="{{ $nom }}" value="0">
    <input type="checkbox" name="{{ $nom }}" value="1" @checked(old($nom, $coche)) class="mt-0.5 size-4 accent-bleu-600">
    <span class="grid gap-0.5">
        <span class="text-sm font-semibold">{{ $libelle }}</span>
        @if ($aide)
            <span class="text-xs text-slate-500">{{ $aide }}</span>
        @endif
    </span>
</label>
