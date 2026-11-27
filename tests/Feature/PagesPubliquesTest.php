<?php

namespace Tests\Feature;

use App\Enums\GroupeElementPage;
use App\Enums\NatureProjet;
use App\Models\ElementPage;
use App\Models\MessageContact;
use App\Models\Projet;
use App\Models\Service;
use Database\Seeders\PortfolioSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PagesPubliquesTest extends TestCase
{
    use RefreshDatabase;

    public function test_chaque_page_publique_repond_et_signale_la_page_active(): void
    {
        $this->seed(PortfolioSeeder::class);

        foreach (['accueil', 'a-propos', 'projets.index', 'services', 'parcours', 'contact'] as $route) {
            $this->get(route($route))->assertOk()->assertSee('aria-current="page"', false);
        }
    }

    public function test_aucun_degrade_n_est_utilise_dans_les_pages(): void
    {
        $this->seed(PortfolioSeeder::class);

        foreach (['accueil', 'a-propos', 'projets.index', 'services', 'parcours', 'contact'] as $route) {
            $this->get(route($route))->assertDontSee('gradient', false);
        }
    }

    public function test_les_textes_de_l_accueil_viennent_de_l_administration(): void
    {
        ElementPage::factory()->create(['groupe' => GroupeElementPage::Symptome, 'titre' => 'Des registres papier partout.']);
        ElementPage::factory()->create(['groupe' => GroupeElementPage::Symptome, 'titre' => 'Symptôme masqué', 'actif' => false]);

        $this->get(route('accueil'))
            ->assertSee('Des registres papier partout.')
            ->assertDontSee('Symptôme masqué');
    }

    public function test_les_projets_se_filtrent_par_nature(): void
    {
        Projet::factory()->create(['titre' => 'Mémoire académique', 'nature' => NatureProjet::Academique]);
        Projet::factory()->create(['titre' => 'Produit personnel', 'nature' => NatureProjet::Personnel]);

        $this->get(route('projets.index', ['nature' => NatureProjet::Academique->value]))
            ->assertSee('Mémoire académique')
            ->assertDontSee('Produit personnel');
    }

    public function test_la_page_services_affiche_les_formules_tarifaires(): void
    {
        Service::factory()->create(['titre' => 'Applications web', 'formules' => [['nom' => 'Essentiel', 'prix' => 'Dès 250 $', 'description' => 'Un besoin ciblé.']]]);

        $this->get(route('services'))->assertSeeInOrder(['Applications web', 'Essentiel', 'Dès 250 $', 'Un besoin ciblé.']);
    }

    public function test_un_visiteur_envoie_un_message_de_contact(): void
    {
        $this->post(route('contact.envoyer'), [
            'nom' => 'Directrice d’école',
            'email' => 'ecole@exemple.cd',
            'sujet' => 'Applications web',
            'message' => 'Nos inscriptions se font encore sur papier.',
        ])->assertRedirect(route('contact'))->assertSessionHas('message_envoye');

        $this->assertDatabaseHas('messages_contact', ['email' => 'ecole@exemple.cd', 'lu_le' => null]);
    }

    public function test_le_champ_piege_bloque_les_robots_sans_le_leur_dire(): void
    {
        $this->post(route('contact.envoyer'), [
            'nom' => 'Robot',
            'email' => 'robot@exemple.test',
            'sujet' => 'Autre demande',
            'message' => 'Achetez mes produits miracles.',
            'site_web' => 'https://spam.test',
        ])->assertRedirect(route('contact'))->assertSessionHas('message_envoye');

        $this->assertSame(0, MessageContact::query()->count());
    }

    public function test_un_message_incomplet_est_refuse(): void
    {
        $this->post(route('contact.envoyer'), ['nom' => '', 'email' => 'pas-un-email', 'sujet' => '', 'message' => 'court'])
            ->assertSessionHasErrors(['nom', 'email', 'sujet', 'message']);
    }
}
