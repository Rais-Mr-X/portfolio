<?php

namespace Tests\Feature;

use App\Enums\NiveauCompetence;
use App\Models\Certification;
use App\Models\Competence;
use App\Models\Experience;
use App\Models\Projet;
use App\Models\ReseauSocial;
use App\Models\Service;
use App\Support\PresencePublique;
use Database\Seeders\PortfolioSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class ContenuPortfolioTest extends TestCase
{
    use RefreshDatabase;

    public function test_les_competences_affichent_un_niveau_qualitatif_et_jamais_un_pourcentage(): void
    {
        Competence::factory()->create(['nom' => 'PHP', 'niveau' => NiveauCompetence::Maitrise]);

        $this->get(route('a-propos'))
            ->assertSee('PHP')
            ->assertSee(NiveauCompetence::Maitrise->libelle())
            ->assertDontSee('%</span>', false);
    }

    public function test_le_parcours_masque_les_etapes_non_publiees_et_affiche_les_lecons(): void
    {
        Experience::factory()->create(['poste' => 'Responsable marketing', 'lecon' => 'Le code ne suffit pas.']);
        Experience::factory()->masquee()->create(['poste' => 'Étape à confirmer']);
        Certification::factory()->masquee()->create(['titre' => 'Événement à préciser']);

        $this->get(route('parcours'))
            ->assertSee('Responsable marketing')
            ->assertSee('Le code ne suffit pas.')
            ->assertDontSee('Étape à confirmer')
            ->assertDontSee('Événement à préciser');
    }

    public function test_les_services_et_reseaux_viennent_de_la_base(): void
    {
        Service::factory()->create(['titre' => 'Photographie professionnelle', 'domaine' => 'Image & communication']);
        ReseauSocial::factory()->create(['nom' => 'Behance', 'url' => 'https://www.behance.net/exemple', 'icone' => 'externe']);
        ReseauSocial::factory()->create(['nom' => 'Réseau désactivé', 'url' => 'https://exemple.test/inactif', 'actif' => false]);

        $this->get(route('accueil'))
            ->assertSee('Photographie professionnelle')
            ->assertSee('https://www.behance.net/exemple', false)
            ->assertDontSee('https://exemple.test/inactif', false);
    }

    public function test_la_page_projet_presente_l_etude_de_cas(): void
    {
        $projet = Projet::factory()->create([
            'probleme' => 'Des inscriptions sur papier.',
            'solution' => 'Une application web centralisée.',
            'fonctionnalites' => ['Exports PDF'],
            'enseignements' => 'Analyser avant de coder.',
        ]);

        $this->get(route('projets.afficher', $projet))
            ->assertOk()
            ->assertSeeInOrder(['Le problème', 'Des inscriptions sur papier.', 'La solution', 'Une application web centralisée.'])
            ->assertSee('Exports PDF')
            ->assertSee('Analyser avant de coder.')
            ->assertSee($projet->statut->libelle());
    }

    public function test_le_contenu_de_depart_est_publiable_sans_mention_interdite(): void
    {
        $this->seed(PortfolioSeeder::class);
        $this->seed(PortfolioSeeder::class);

        $this->assertSame(3, Projet::query()->where('publie', true)->count(), 'Le seeder doit rester idempotent.');
        $this->assertFalse(Projet::query()->where('slug', 'tacom-academy')->value('publie'));

        $this->get(route('accueil'))->assertOk()->assertSee('Informatisation des inscriptions scolaires');
        $this->get(route('parcours'))->assertOk()->assertSee('RGPH-2');

        foreach (['accueil', 'a-propos', 'projets.index', 'services', 'parcours', 'contact'] as $route) {
            $this->get(route($route))
                ->assertDontSee('Raïs')
                ->assertDontSee('ASSAL')
                ->assertDontSee('TaCom Academy');
        }
    }

    public function test_la_presence_publique_ne_met_en_cache_que_des_donnees_scalaires(): void
    {
        $this->seed(PortfolioSeeder::class);
        Cache::spy();

        $donnees = PresencePublique::donnees();

        Cache::shouldHaveReceived('rememberForever')->withArgs(function (string $cle, \Closure $calcul): bool {
            $valeur = $calcul();
            array_walk_recursive($valeur, fn ($element) => $this->assertTrue(is_scalar($element) || $element === null));

            return true;
        });
        $this->assertSame('Israël Mukadi', $donnees['profil']->nom_complet);
        $this->assertNotEmpty($donnees['reseaux']);
    }
}
