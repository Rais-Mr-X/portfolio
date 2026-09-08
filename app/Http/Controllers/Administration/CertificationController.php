<?php

namespace App\Http\Controllers\Administration;

use App\Http\Controllers\Controller;
use App\Http\Requests\EnregistrerCertificationRequest;
use App\Models\Certification;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class CertificationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $recherche = request('recherche');

        return view('administration.certifications.index', ['certifications' => Certification::when($recherche, fn ($q) => $q->where('titre', 'like', "%{$recherche}%"))->latest('date_obtention')->paginate(10)->withQueryString()]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('administration.certifications.formulaire', ['certification' => new Certification]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(EnregistrerCertificationRequest $requete): RedirectResponse
    {
        Certification::create($requete->validated());

        return redirect()->route('administration.certifications.index')->with('succes', 'Certification créée.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Certification $certification)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Certification $certification): View
    {
        return view('administration.certifications.formulaire', compact('certification'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(EnregistrerCertificationRequest $requete, Certification $certification): RedirectResponse
    {
        $certification->update($requete->validated());

        return redirect()->route('administration.certifications.index')->with('succes', 'Certification mise à jour.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Certification $certification): RedirectResponse
    {
        $certification->delete();

        return back()->with('succes', 'Certification supprimée.');
    }
}
