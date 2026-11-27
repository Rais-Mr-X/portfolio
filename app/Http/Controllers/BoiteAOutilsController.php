<?php

namespace App\Http\Controllers;

use App\Models\Outil;
use Illuminate\Contracts\View\View;

class BoiteAOutilsController extends Controller
{
    public function __invoke(): View
    {
        return view('public.outils', ['outils' => Outil::actifs()->get()->groupBy('categorie')]);
    }
}
