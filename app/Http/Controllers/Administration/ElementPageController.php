<?php

namespace App\Http\Controllers\Administration;

use App\Enums\GroupeElementPage;
use App\Http\Controllers\Controller;
use App\Http\Requests\EnregistrerElementPageRequest;
use App\Models\ElementPage;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ElementPageController extends Controller
{
    public function index(Request $requete): View
    {
        $groupe = GroupeElementPage::tryFrom((string) $requete->query('groupe'));

        return view('administration.elements.index', [
            'elements' => ElementPage::query()->when($groupe, fn ($requeteElements) => $requeteElements->where('groupe', $groupe))->orderBy('groupe')->orderBy('ordre')->get()->groupBy(fn (ElementPage $element): string => $element->groupe->libelle()),
            'groupeActif' => $groupe,
        ]);
    }

    public function create(Request $requete): View
    {
        return view('administration.elements.formulaire', ['element' => new ElementPage([
            'groupe' => GroupeElementPage::tryFrom((string) $requete->query('groupe')) ?? GroupeElementPage::Symptome,
            'actif' => true,
        ])]);
    }

    public function store(EnregistrerElementPageRequest $requete): RedirectResponse
    {
        ElementPage::query()->create($this->donnees($requete));

        return to_route('administration.elements.index')->with('succes', 'Élément ajouté.');
    }

    public function edit(ElementPage $element): View
    {
        return view('administration.elements.formulaire', compact('element'));
    }

    public function update(EnregistrerElementPageRequest $requete, ElementPage $element): RedirectResponse
    {
        $element->update($this->donnees($requete, $element));

        return to_route('administration.elements.index')->with('succes', 'Élément mis à jour.');
    }

    public function destroy(ElementPage $element): RedirectResponse
    {
        $this->supprimerImage($element);
        $element->delete();

        return back()->with('succes', 'Élément supprimé.');
    }

    /**
     * @return array<string, mixed>
     */
    private function donnees(EnregistrerElementPageRequest $requete, ?ElementPage $element = null): array
    {
        $donnees = [...$requete->safe()->except('image'), 'ordre' => (int) $requete->input('ordre', 0)];

        if ($requete->hasFile('image')) {
            if ($element) {
                $this->supprimerImage($element);
            }

            $donnees['image'] = $requete->file('image')->store('elements', 'public');
        }

        return $donnees;
    }

    private function supprimerImage(ElementPage $element): void
    {
        if ($element->image && ! str_starts_with($element->image, 'images/')) {
            Storage::disk('public')->delete($element->image);
        }
    }
}
