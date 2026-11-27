@props(['nom', 'libelle', 'options', 'valeur' => null])

{{-- $options : liste de cas d'énumération exposant libelle(). --}}
<label class="grid gap-1.5">
    <span class="text-sm font-semibold">{{ $libelle }}</span>
    <select name="{{ $nom }}" {{ $attributes->merge(['class' => 'w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm outline-none focus:border-bleu-500 focus:ring-2 focus:ring-bleu-500/20 dark:border-white/15 dark:bg-bleu-950']) }}>
        @foreach ($options as $option)
            <option value="{{ $option->value }}" @selected(old($nom, $valeur instanceof \BackedEnum ? $valeur->value : $valeur) === $option->value)>{{ $option->libelle() }}</option>
        @endforeach
    </select>
    @error($nom)
        <span class="text-xs font-medium text-red-600">{{ $message }}</span>
    @enderror
</label>
