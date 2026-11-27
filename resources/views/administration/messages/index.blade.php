<x-administration.mise-en-page titre="Messages">
    <h1 class="font-titre text-3xl font-extrabold">Messages</h1>
    <p class="mt-1 text-sm text-slate-500">Demandes reçues via la page Contact. Les non lus apparaissent en premier.</p>
    <div class="mt-6 grid gap-2">
        @forelse ($messages as $message)
            <a href="{{ route('administration.messages.afficher', $message) }}" @class(['carte flex flex-wrap items-center justify-between gap-3 p-4 hover:border-bleu-300', 'border-l-4 border-l-or-400' => ! $message->lu_le])>
                <span>
                    <span class="flex items-center gap-2 font-semibold">@unless ($message->lu_le)<span class="led"></span>@endunless{{ $message->nom }} <span class="font-normal text-slate-500">· {{ $message->sujet }}</span></span>
                    <span class="block text-sm text-slate-500">{{ \Illuminate\Support\Str::limit($message->message, 120) }}</span>
                </span>
                <span class="text-xs text-slate-500">{{ $message->created_at->translatedFormat('d M Y, H:i') }}</span>
            </a>
        @empty
            <p class="carte p-8 text-center text-slate-500">Aucun message pour le moment.</p>
        @endforelse
    </div>
    <div class="mt-6">{{ $messages->links() }}</div>
</x-administration.mise-en-page>
