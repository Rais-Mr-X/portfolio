<?php

namespace Tests\Feature;

use App\Enums\NatureProjet;
use App\Enums\StatutProjet;
use App\Enums\TypeEtapeParcours;
use App\Models\Experience;
use App\Models\Projet;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GestionContenuAdministrationTest extends TestCase
{
    use RefreshDatabase;

    private function administrateur(): User
    {
        return User::factory()->administrateur()->create();
    }

    public function test_l_administrateur_cree_une_etude_de_cas(): void
    {
        $this->actingAs($this->administrateur())
            ->post(route('administration.projets.store'), [
                'titre' => 'Gestion scolaire',
                'slug' => 'gestion-scolaire',
                'nature' => NatureProjet::Academique->value,
                'statut' => StatutProjet::Termine->value,
                'extrait' => 'Un résumé.',
                'fonctionnalites' => "Inscriptions\r\nExports PDF\r\n",
                'technologies' => 'PHP, MySQL ,',
                'publie' => '1',
                'mis_en_avant' => '0',
            ])
            ->assertRedirect(route('administration.projets.index'));

        $projet = Projet::query()->sole();
        $this->assertSame(['Inscriptions', 'Exports PDF'], $projet->fonctionnalites);
        $this->assertSame(['PHP', 'MySQL'], $projet->technologies);
        $this->assertSame(StatutProjet::Termine, $projet->statut);
        $this->assertTrue($projet->publie);
        $this->assertFalse($projet->mis_en_avant);
    }

    public function test_un_statut_inconnu_est_refuse(): void
    {
        $this->actingAs($this->administrateur())
            ->post(route('administration.projets.store'), [
                'titre' => 'Test',
                'slug' => 'test',
                'nature' => NatureProjet::Personnel->value,
                'statut' => 'commercialise',
                'extrait' => 'Résumé',
            ])
            ->assertSessionHasErrors('statut');

        $this->assertDatabaseCount('projets', 0);
    }

    public function test_une_etape_en_cours_n_a_pas_de_date_de_fin(): void
    {
        $this->actingAs($this->administrateur())
            ->post(route('administration.experiences.store'), [
                'type' => TypeEtapeParcours::Formation->value,
                'poste' => 'Master 1',
                'organisation' => 'HEC Kin',
                'description' => 'Architecture logicielle.',
                'date_debut' => '2026-01-01',
                'date_fin' => '2026-06-30',
                'en_cours' => '1',
                'publie' => '1',
            ])
            ->assertRedirect(route('administration.experiences.index'));

        $this->assertNull(Experience::query()->sole()->date_fin);
    }

    public function test_les_formulaires_d_administration_s_affichent(): void
    {
        $this->actingAs($this->administrateur());

        foreach (['projets', 'competences', 'experiences', 'certifications'] as $ressource) {
            $this->get(route("administration.{$ressource}.index"))->assertOk();
            $this->get(route("administration.{$ressource}.create"))->assertOk();
        }
    }
}
