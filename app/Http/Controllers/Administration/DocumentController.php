<?php

namespace App\Http\Controllers\Administration;

use App\Http\Controllers\Controller;
use App\Http\Requests\EnregistrerDocumentRequest;
use App\Models\Document;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;

/**
 * Documents téléchargeables. Les fichiers sont rangés hors du dossier public
 * et ne sont servis que par la route de téléchargement, uniquement s'ils sont publiés.
 */
class DocumentController extends Controller
{
    public function index(): View
    {
        return view('administration.documents.index', ['documents' => Document::query()->orderByDesc('annee')->orderBy('ordre')->get()]);
    }

    public function create(): View
    {
        return view('administration.documents.formulaire', ['document' => new Document(['publie' => true, 'annee' => now()->year])]);
    }

    public function store(EnregistrerDocumentRequest $requete): RedirectResponse
    {
        Document::query()->create($this->donnees($requete, new Document));

        return to_route('administration.documents.index')->with('succes', 'Document ajouté.');
    }

    public function edit(Document $document): View
    {
        return view('administration.documents.formulaire', compact('document'));
    }

    public function update(EnregistrerDocumentRequest $requete, Document $document): RedirectResponse
    {
        $document->update($this->donnees($requete, $document));

        return to_route('administration.documents.index')->with('succes', 'Document mis à jour.');
    }

    public function destroy(Document $document): RedirectResponse
    {
        Storage::disk('local')->delete($document->fichier);

        if ($document->couverture) {
            Storage::disk('public')->delete($document->couverture);
        }

        $document->delete();

        return back()->with('succes', 'Document supprimé.');
    }

    /**
     * @return array<string, mixed>
     */
    private function donnees(EnregistrerDocumentRequest $requete, Document $document): array
    {
        $donnees = [...$requete->safe()->except(['fichier', 'couverture']), 'ordre' => (int) $requete->input('ordre', 0)];

        if ($requete->hasFile('fichier')) {
            if ($document->fichier) {
                Storage::disk('local')->delete($document->fichier);
            }

            $donnees['fichier'] = $requete->file('fichier')->store('documents', 'local');
            $donnees['taille_octets'] = $requete->file('fichier')->getSize();
        }

        if ($requete->hasFile('couverture')) {
            if ($document->couverture) {
                Storage::disk('public')->delete($document->couverture);
            }

            $donnees['couverture'] = $requete->file('couverture')->store('documents', 'public');
        }

        return $donnees;
    }
}
