<?php

namespace App\Http\Controllers\Administration;

use App\Http\Controllers\Controller;
use App\Http\Requests\EnregistrerExperienceRequest;
use App\Models\Experience;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class ExperienceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $recherche = request('recherche');

        return view('administration.experiences.index', ['experiences' => Experience::query()->when($recherche, fn ($requete) => $requete->where(fn ($sous) => $sous->where('poste', 'like', "%{$recherche}%")->orWhere('organisation', 'like', "%{$recherche}%")))->chronologiques()->paginate(10)->withQueryString()]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('administration.experiences.formulaire', ['experience' => new Experience]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(EnregistrerExperienceRequest $requete): RedirectResponse
    {
        Experience::create($this->donnees($requete));

        return redirect()->route('administration.experiences.index')->with('succes', 'Expérience créée.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Experience $experience): View
    {
        return view('administration.experiences.formulaire', compact('experience'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(EnregistrerExperienceRequest $requete, Experience $experience): RedirectResponse
    {
        $experience->update($this->donnees($requete));

        return redirect()->route('administration.experiences.index')->with('succes', 'Expérience mise à jour.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Experience $experience): RedirectResponse
    {
        $experience->delete();

        return back()->with('succes', 'Expérience supprimée.');
    }

    /**
     * @return array<string, mixed>
     */
    private function donnees(EnregistrerExperienceRequest $requete): array
    {
        return [
            ...$requete->validated(),
            'date_fin' => $requete->boolean('en_cours') ? null : $requete->input('date_fin'),
            'ordre' => (int) $requete->input('ordre', 0),
        ];
    }
}
