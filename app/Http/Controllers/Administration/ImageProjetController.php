<?php

namespace App\Http\Controllers\Administration;

use App\Http\Controllers\Controller;
use App\Models\ImageProjet;
use App\Models\Projet;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;

class ImageProjetController extends Controller
{
    public function supprimer(Projet $projet, ImageProjet $image): RedirectResponse
    {
        abort_unless($image->projet_id === $projet->id, 404);

        if (! str_starts_with($image->chemin, 'images/')) {
            Storage::disk('public')->delete($image->chemin);
        }

        $image->delete();

        return back()->with('succes', 'Photo retirée du projet.');
    }
}
