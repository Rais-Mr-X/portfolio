<?php

namespace App\Http\Controllers\Administration;

use App\Enums\TypeContactCrm;
use App\Http\Controllers\Controller;
use App\Http\Requests\EnregistrerContactCrmRequest;
use App\Models\ContactCrm;
use App\Models\MessageContact;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ContactCrmController extends Controller
{
    public function index(Request $requete): View
    {
        $recherche = $requete->string('recherche')->toString();
        $type = TypeContactCrm::tryFrom($requete->string('type')->toString());

        return view('administration.crm.contacts.index', [
            'contacts' => ContactCrm::query()
                ->withCount('missions')
                ->when($recherche, fn ($requeteContacts) => $requeteContacts->where(fn ($sous) => $sous->where('nom', 'like', "%{$recherche}%")->orWhere('organisation', 'like', "%{$recherche}%")->orWhere('email', 'like', "%{$recherche}%")))
                ->when($type, fn ($requeteContacts) => $requeteContacts->where('type', $type))
                ->latest()
                ->paginate(20)
                ->withQueryString(),
            'typeActif' => $type,
        ]);
    }

    public function create(): View
    {
        return view('administration.crm.contacts.formulaire', ['contact' => new ContactCrm(['type' => TypeContactCrm::Prospect])]);
    }

    public function store(EnregistrerContactCrmRequest $requete): RedirectResponse
    {
        $contact = ContactCrm::query()->create($requete->validated());

        return to_route('administration.contacts.show', $contact)->with('succes', 'Contact ajouté.');
    }

    public function show(ContactCrm $contact): View
    {
        return view('administration.crm.contacts.afficher', ['contact' => $contact->load(['missions' => fn ($requete) => $requete->latest()])]);
    }

    public function edit(ContactCrm $contact): View
    {
        return view('administration.crm.contacts.formulaire', compact('contact'));
    }

    public function update(EnregistrerContactCrmRequest $requete, ContactCrm $contact): RedirectResponse
    {
        $contact->update($requete->validated());

        return to_route('administration.contacts.show', $contact)->with('succes', 'Contact mis à jour.');
    }

    public function destroy(ContactCrm $contact): RedirectResponse
    {
        $contact->delete();

        return to_route('administration.contacts.index')->with('succes', 'Contact supprimé. Ses missions sont conservées.');
    }

    /**
     * Transforme un message reçu via le site en prospect du CRM (sans doublon sur l'e-mail).
     */
    public function depuisMessage(MessageContact $message): RedirectResponse
    {
        $contact = ContactCrm::query()->firstOrCreate(['email' => $message->email], [
            'type' => TypeContactCrm::Prospect,
            'nom' => $message->nom,
            'organisation' => $message->organisation,
            'telephone' => $message->telephone,
            'source' => 'Formulaire du site',
            'notes' => 'Premier message ('.$message->created_at->format('d/m/Y').') : '.$message->sujet."\n\n".$message->message,
        ]);

        return to_route('administration.contacts.show', $contact)->with('succes', 'Le message est maintenant suivi dans le CRM.');
    }
}
