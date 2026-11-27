<?php

namespace App\Http\Controllers;

use App\Models\Certification;
use App\Models\Experience;
use Illuminate\Contracts\View\View;

class ParcoursController extends Controller
{
    public function __invoke(): View
    {
        return view('public.parcours', [
            'etapes' => Experience::publiees()->chronologiques()->get(),
            'distinctions' => Certification::publiees()->orderByDesc('date_obtention')->orderBy('ordre')->get()->groupBy(fn (Certification $distinction): string => $distinction->type->libelle()),
        ]);
    }
}
