<?php

namespace Tests\Feature;

use App\Models\Projet;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortfolioPublicTest extends TestCase
{
    use RefreshDatabase;

    public function test_l_accueil_presente_le_positionnement_et_les_contacts_reels(): void
    {
        $reponse = $this->get(route('accueil'));

        $reponse->assertOk()
            ->assertSee('Je transforme les problèmes métier en')
            ->assertSee('https://wa.me/'.config('portfolio.whatsapp'), false)
            ->assertSee(config('portfolio.email'));
    }

    public function test_l_accueil_n_affiche_aucun_chiffre_invente_quand_le_profil_est_vide(): void
    {
        $this->get(route('accueil'))
            ->assertOk()
            ->assertDontSee('projets livrés')
            ->assertDontSee('ans de pratique')
            ->assertDontSee('Raïs')
            ->assertDontSee('ASSAL');
    }

    public function test_l_accueil_liste_uniquement_les_projets_publies(): void
    {
        $projetPublie = Projet::factory()->create(['titre' => 'Inscriptions scolaires']);
        $brouillon = Projet::factory()->brouillon()->create(['titre' => 'Projet confidentiel']);

        $this->get(route('accueil'))
            ->assertSee($projetPublie->titre)
            ->assertDontSee($brouillon->titre);
    }

    public function test_un_projet_publie_a_sa_page(): void
    {
        $projet = Projet::factory()->create();

        $this->get(route('projets.afficher', $projet))
            ->assertOk()
            ->assertSee($projet->titre)
            ->assertSee($projet->extrait);
    }

    public function test_un_projet_non_publie_reste_introuvable(): void
    {
        $projet = Projet::factory()->brouillon()->create();

        $this->get(route('projets.afficher', $projet))->assertNotFound();
    }
}
