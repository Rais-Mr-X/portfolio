<x-administration.mise-en-page :titre="'Message de '.$message->nom">
    <a href="{{ route('administration.messages.index') }}" class="text-sm font-semibold text-bleu-700 dark:text-or-300">← Tous les messages</a>
    <article class="carte mt-6 max-w-3xl p-8">
        <p class="font-mono text-xs text-slate-500">{{ $message->created_at->translatedFormat('l d F Y, H:i') }}</p>
        <h1 class="mt-2 font-titre text-2xl font-extrabold">{{ $message->sujet }}</h1>
        <dl class="mt-6 grid gap-3 text-sm sm:grid-cols-2">
            <div><dt class="text-slate-500">Nom</dt><dd class="font-semibold">{{ $message->nom }}</dd></div>
            <div><dt class="text-slate-500">E-mail</dt><dd><a class="font-semibold text-bleu-700 dark:text-or-300" href="mailto:{{ $message->email }}">{{ $message->email }}</a></dd></div>
            @if ($message->telephone)<div><dt class="text-slate-500">Téléphone</dt><dd class="font-semibold">{{ $message->telephone }}</dd></div>@endif
            @if ($message->organisation)<div><dt class="text-slate-500">Organisation</dt><dd class="font-semibold">{{ $message->organisation }}</dd></div>@endif
        </dl>
        <p class="mt-8 leading-8 whitespace-pre-line">{{ $message->message }}</p>
        <div class="mt-8 flex flex-wrap gap-3 border-t border-slate-200 pt-6 dark:border-white/10">
            <a href="mailto:{{ $message->email }}?subject={{ rawurlencode('Re : '.$message->sujet) }}" class="bouton-principal"><x-icone nom="mail" class="size-4" /> Répondre par e-mail</a>
            @if ($message->telephone)
                <a href="https://wa.me/{{ preg_replace('/\D/', '', $message->telephone) }}" target="_blank" rel="noopener" class="bouton-contour"><x-icone nom="whatsapp" class="size-4" /> WhatsApp</a>
            @endif
            <form method="POST" action="{{ route('administration.messages.vers-crm', $message) }}">@csrf<button class="bouton-contour">Suivre dans le CRM</button></form>
            <form method="POST" action="{{ route('administration.messages.supprimer', $message) }}" class="ml-auto">@csrf @method('DELETE')<button class="bouton text-red-600" onclick="return confirm('Supprimer ce message ?')">Supprimer</button></form>
        </div>
    </article>
</x-administration.mise-en-page>
