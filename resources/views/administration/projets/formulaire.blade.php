<x-administration.mise-en-page :titre="$projet->exists ? 'Modifier le projet' : 'Nouveau projet'">
    <h1 class="font-titre text-3xl font-bold">{{ $projet->exists ? 'Modifier le projet' : 'Nouveau projet' }}</h1>
    <form class="mt-8 grid max-w-3xl gap-10" method="POST" enctype="multipart/form-data" action="{{ $projet->exists ? route('administration.projets.update', $projet) : route('administration.projets.store') }}">
        @csrf
        @if ($projet->exists)
            @method('PUT')
        @endif
        @include('administration.projets.champs')
        <div><button class="bouton-principal">Enregistrer</button></div>
    </form>

    @if ($projet->exists)
        @foreach ($projet->images as $image)
            <form id="supprimer-image-{{ $image->id }}" method="POST" action="{{ route('administration.projets.images.supprimer', [$projet, $image]) }}" class="hidden">@csrf @method('DELETE')</form>
        @endforeach
    @endif
</x-administration.mise-en-page>
