<?php

namespace App\Http\Controllers\Administration;

use App\Http\Controllers\Controller;
use App\Http\Requests\EnregistrerNoteCrmRequest;
use App\Models\Mission;
use App\Models\NoteCrm;
use Illuminate\Http\RedirectResponse;

class NoteCrmController extends Controller
{
    public function store(EnregistrerNoteCrmRequest $requete, Mission $mission): RedirectResponse
    {
        $mission->notes()->create([...$requete->validated(), 'date_echange' => $requete->date('date_echange') ?? now()]);

        return back()->with('succes', 'Échange ajouté au suivi.');
    }

    public function destroy(Mission $mission, NoteCrm $note): RedirectResponse
    {
        abort_unless($note->mission_id === $mission->id, 404);
        $note->delete();

        return back()->with('succes', 'Échange supprimé.');
    }
}
