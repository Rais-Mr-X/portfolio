<?php

namespace App\Http\Controllers\Administration;

use App\Http\Controllers\Controller;
use App\Models\IpBloquee;
use App\Models\JournalConnexion;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class SecuriteController extends Controller
{
    public function index(): View
    {
        return view('administration.securite', [
            'journal' => JournalConnexion::query()->latest('created_at')->paginate(30),
            'ipsBloquees' => IpBloquee::query()->where('bloquee_jusqua', '>', now())->latest()->get(),
        ]);
    }

    public function debloquer(IpBloquee $ip): RedirectResponse
    {
        $ip->delete();

        return back()->with('succes', 'Adresse '.$ip->ip.' débloquée.');
    }
}
