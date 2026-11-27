<?php

namespace App\Http\Controllers\Administration;

use App\Http\Controllers\Controller;
use App\Http\Requests\EnregistrerServiceRequest;
use App\Models\Service;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class ServiceController extends Controller
{
    public function index(): View
    {
        return view('administration.services.index', ['services' => Service::query()->orderBy('domaine')->orderBy('ordre')->get()]);
    }

    public function create(): View
    {
        return view('administration.services.formulaire', ['service' => new Service(['actif' => true])]);
    }

    public function store(EnregistrerServiceRequest $requete): RedirectResponse
    {
        Service::query()->create($this->donnees($requete));

        return to_route('administration.services.index')->with('succes', 'Service créé.');
    }

    public function edit(Service $service): View
    {
        return view('administration.services.formulaire', compact('service'));
    }

    public function update(EnregistrerServiceRequest $requete, Service $service): RedirectResponse
    {
        $service->update($this->donnees($requete));

        return to_route('administration.services.index')->with('succes', 'Service mis à jour.');
    }

    public function destroy(Service $service): RedirectResponse
    {
        $service->delete();

        return back()->with('succes', 'Service supprimé.');
    }

    /**
     * Les exemples se saisissent ligne par ligne, les formules au format « Nom | Prix | Description ».
     *
     * @return array<string, mixed>
     */
    private function donnees(EnregistrerServiceRequest $requete): array
    {
        $lignes = fn (string $champ) => collect(preg_split('/\R/', (string) $requete->input($champ)))->map(fn (string $ligne): string => trim($ligne))->filter();

        return [
            ...$requete->safe()->except(['exemples', 'formules']),
            'exemples' => $lignes('exemples')->values()->all(),
            'formules' => $lignes('formules')->map(function (string $ligne): array {
                [$nom, $prix, $description] = array_pad(array_map('trim', explode('|', $ligne, 3)), 3, '');

                return ['nom' => $nom, 'prix' => $prix, 'description' => $description];
            })->values()->all(),
            'ordre' => (int) $requete->input('ordre', 0),
        ];
    }
}
