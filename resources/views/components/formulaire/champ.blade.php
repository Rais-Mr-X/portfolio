@props(['nom', 'libelle', 'valeur' => null, 'type' => 'text', 'aide' => null])

<label class="grid gap-1.5">
    <span class="text-sm font-semibold">{{ $libelle }}</span>
    <input
        name="{{ $nom }}"
        type="{{ $type }}"
        @unless (in_array($type, ['file', 'password'], true)) value="{{ old($nom, $valeur) }}" @endunless
        {{ $attributes->merge(['class' => 'w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm outline-none focus:border-bleu-500 focus:ring-2 focus:ring-bleu-500/20 dark:border-white/15 dark:bg-white/5']) }}
    >
    @if ($aide)
        <span class="text-xs text-slate-500">{{ $aide }}</span>
    @endif
    @error($nom)
        <span class="text-xs font-medium text-red-600">{{ $message }}</span>
    @enderror
</label>
