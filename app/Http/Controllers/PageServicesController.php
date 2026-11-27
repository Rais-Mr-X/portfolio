<?php

namespace App\Http\Controllers;

use App\Enums\GroupeElementPage;
use App\Models\ElementPage;
use App\Models\Service;
use Illuminate\Contracts\View\View;

class PageServicesController extends Controller
{
    public function __invoke(): View
    {
        return view('public.services', [
            'services' => Service::actifs()->get()->groupBy('domaine'),
            'methode' => ElementPage::duGroupe(GroupeElementPage::Methode),
            'engagements' => ElementPage::duGroupe(GroupeElementPage::Engagement),
        ]);
    }
}
