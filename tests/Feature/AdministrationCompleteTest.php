<?php

namespace Tests\Feature;

use App\Enums\GroupeElementPage;
use App\Models\ConfigurationPortfolio;
use App\Models\ElementPage;
use App\Models\MessageContact;
use App\Models\ReseauSocial;
use App\Models\Service;
use App\Models\User;
use Database\Seeders\PortfolioSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdministrationCompleteTest extends TestCase
{
    use RefreshDatabase;

    private User $administrateur;

    protected function setUp(): void
    {
        parent::setUp();

        $this->administrateur = User::factory()->administrateur()->create();
        $this->seed(PortfolioSeeder::class);
    }

    public function test_tous_les_ecrans_d_administration_s_affichent(): void
    {
        $this->actingAs($this->administrateur);

        foreach (['tableau-de-bord', 'services.index', 'services.create', 'reseaux.index', 'reseaux.create', 'elements.index', 'elements.create', 'messages.index', 'profil.editer', 'mot-de-passe.editer', 'cv.editer'] as $route) {
            $this->get(route('administration.'.$route))->assertOk();
        }

        $this->get(route('administration.services.edit', Service::query()->first()))->assertOk();
        $this->get(route('administration.reseaux.edit', ReseauSocial::query()->first()))->assertOk();
        $this->get(route('administration.elements.edit', ElementPage::query()->first()))->assertOk();
    }

    public function test_les_formules_d_un_service_se_saisissent_ligne_par_ligne(): void
    {
        $this->actingAs($this->administrateur)
            ->post(route('administration.services.store'), [
                'domaine' => 'Photographie',
                'titre' => 'Photographie événementielle',
                'slug' => 'photographie-evenementielle',
                'resume' => 'Couverture de vos événements.',
                'exemples' => "Conférences\nCérémonies",
                'formules' => "Demi-journée | Dès 80 $ | Jusqu’à 4 heures\nJournée | Dès 150 $ | Couverture complète",
                'actif' => '1',
            ])
            ->assertRedirect(route('administration.services.index'));

        $service = Service::query()->where('slug', 'photographie-evenementielle')->sole();
        $this->assertSame(['Conférences', 'Cérémonies'], $service->exemples);
        $this->assertSame(['nom' => 'Journée', 'prix' => 'Dès 150 $', 'description' => 'Couverture complète'], $service->formules[1]);

        $this->get(route('services'))->assertSee('Photographie')->assertSee('Dès 80 $');
    }

    public function test_modifier_le_profil_change_l_accueil(): void
    {
        $this->actingAs($this->administrateur)
            ->put(route('administration.profil.mettre-a-jour'), [
                ...ConfigurationPortfolio::query()->first()->only(['nom_complet', 'titre_professionnel', 'biographie_courte', 'biographie_complete', 'email', 'whatsapp', 'ville']),
                'accroche' => 'Je soigne les processus lents.',
            ])
            ->assertSessionHasNoErrors();

        $this->get(route('accueil'))->assertSee('Je soigne les processus lents.');
    }

    public function test_un_reseau_desactive_disparait_du_site(): void
    {
        $reseau = ReseauSocial::query()->where('nom', 'GitHub')->sole();

        $this->actingAs($this->administrateur)
            ->put(route('administration.reseaux.update', $reseau), ['nom' => 'GitHub', 'url' => $reseau->url, 'icone' => 'github', 'actif' => '0'])
            ->assertRedirect(route('administration.reseaux.index'));

        $this->get(route('accueil'))->assertDontSee('https://github.com/Rais-Mr-X', false);
    }

    public function test_un_element_de_page_est_administrable(): void
    {
        $this->actingAs($this->administrateur)
            ->post(route('administration.elements.store'), ['groupe' => GroupeElementPage::Symptome->value, 'titre' => 'Des clients perdus faute de suivi.', 'actif' => '1'])
            ->assertRedirect(route('administration.elements.index'));

        $this->get(route('accueil'))->assertSee('Des clients perdus faute de suivi.');
    }

    public function test_ouvrir_un_message_le_marque_comme_lu(): void
    {
        $message = MessageContact::query()->create(['nom' => 'Client', 'email' => 'client@exemple.cd', 'sujet' => 'Projet', 'message' => 'Bonjour, j’ai un besoin.']);

        $this->actingAs($this->administrateur)->get(route('administration.messages.afficher', $message))->assertOk()->assertSee('j’ai un besoin');

        $this->assertNotNull($message->fresh()->lu_le);
    }

    public function test_changer_le_mot_de_passe_exige_l_actuel(): void
    {
        $this->actingAs($this->administrateur)
            ->put(route('administration.mot-de-passe.mettre-a-jour'), ['mot_de_passe_actuel' => 'mauvais', 'password' => 'NouveauMotDePasse2026', 'password_confirmation' => 'NouveauMotDePasse2026'])
            ->assertSessionHasErrors('mot_de_passe_actuel');

        $this->actingAs($this->administrateur)
            ->put(route('administration.mot-de-passe.mettre-a-jour'), ['mot_de_passe_actuel' => 'password', 'password' => 'NouveauMotDePasse2026', 'password_confirmation' => 'NouveauMotDePasse2026'])
            ->assertSessionHasNoErrors();

        $this->assertTrue(Hash::check('NouveauMotDePasse2026', $this->administrateur->fresh()->password));
    }

    public function test_un_visiteur_ne_peut_pas_lire_les_messages(): void
    {
        $this->get(route('administration.messages.index'))->assertRedirect(route('connexion'));
    }
}
