<?php

namespace App\Http\Controllers\Administration;

use App\Http\Controllers\Controller;
use App\Models\MessageContact;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class MessageController extends Controller
{
    public function index(): View
    {
        return view('administration.messages.index', [
            'messages' => MessageContact::query()->orderByRaw('lu_le is not null')->latest()->paginate(15),
        ]);
    }

    public function afficher(MessageContact $message): View
    {
        if (! $message->lu_le) {
            $message->forceFill(['lu_le' => now()])->save();
        }

        return view('administration.messages.afficher', compact('message'));
    }

    public function supprimer(MessageContact $message): RedirectResponse
    {
        $message->delete();

        return to_route('administration.messages.index')->with('succes', 'Message supprimé.');
    }
}
