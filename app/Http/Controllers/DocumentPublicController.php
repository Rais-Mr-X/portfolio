<?php

namespace App\Http\Controllers;

use App\Models\Document;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DocumentPublicController extends Controller
{
    public function index(): View
    {
        return view('public.documents', [
            'documents' => Document::publies()->get()->groupBy(fn (Document $document): string => $document->type->libelle()),
        ]);
    }

    public function telecharger(Document $document): StreamedResponse
    {
        abort_unless($document->publie && Storage::disk('local')->exists($document->fichier), 404);

        return Storage::disk('local')->download(
            $document->fichier,
            Str::slug('israel-mukadi-'.$document->titre).'.'.pathinfo($document->fichier, PATHINFO_EXTENSION),
        );
    }
}
