<?php

namespace Tests\Feature;

use App\Models\ConfigurationPortfolio;
use App\Models\Service;
use Database\Seeders\PortfolioSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RefonteCatalogueTest extends TestCase
{
    use RefreshDatabase;

    public function test_une_installation_neuve_affiche_le_titre_et_les_quatre_niveaux(): void
    {
        $this->seed(PortfolioSeeder::class);

        $this->assertSame('Software Engineer', ConfigurationPortfolio::query()->sole()->titre_professionnel);
        $this->assertSame(['Starter', 'Business', 'Premium', 'Sur mesure'], collect(Service::query()->firstWhere('slug', 'sites-web-professionnels')->formules)->pluck('nom')->all());

        $this->get(route('services'))
            ->assertOk()
            ->assertSeeInOrder(['Développement &amp; solutions numériques', 'Communication digitale &amp; rédaction web', 'Offres combinées'], false)
            ->assertDontSee('SEA');
    }

    public function test_la_mise_a_jour_ne_touche_que_le_contenu_de_depart(): void
    {
        ConfigurationPortfolio::factory()->create(['id' => 1, 'titre_professionnel' => 'Développeur de solutions numériques']);
        Service::factory()->create([
            'slug' => 'sites-web-professionnels',
            'titre' => 'Sites web professionnels',
            'formules' => [
                ['nom' => 'Starter', 'prix' => 'Dès 100 $', 'description' => 'Ancienne description.'],
                ['nom' => 'Business', 'prix' => 'Dès 250 $', 'description' => 'Ancienne description.'],
                ['nom' => 'Sur mesure', 'prix' => 'Sur devis', 'description' => 'Ancienne description.'],
            ],
        ]);
        $tarifsModifies = [['nom' => 'Starter', 'prix' => 'Dès 300 $', 'description' => 'Fixé dans l’administration.']];
        Service::factory()->create(['slug' => 'applications-web-systemes-de-gestion', 'titre' => 'Applications web & systèmes de gestion', 'formules' => $tarifsModifies]);

        $this->seed(PortfolioSeeder::class);

        $this->assertSame('Software Engineer', ConfigurationPortfolio::query()->sole()->titre_professionnel);
        $this->assertContains('Premium', collect(Service::query()->firstWhere('slug', 'sites-web-professionnels')->formules)->pluck('nom'));
        $this->assertSame($tarifsModifies, Service::query()->firstWhere('slug', 'applications-web-systemes-de-gestion')->formules);
    }

    public function test_un_titre_personnalise_est_conserve(): void
    {
        ConfigurationPortfolio::factory()->create(['id' => 1, 'titre_professionnel' => 'Ingénieur logiciel']);

        $this->seed(PortfolioSeeder::class);

        $this->assertSame('Ingénieur logiciel', ConfigurationPortfolio::query()->sole()->titre_professionnel);
    }
}
