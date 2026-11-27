<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdministrationPortfolioTest extends TestCase
{
    use RefreshDatabase;

    public function test_un_visiteur_est_redirige_vers_la_connexion(): void
    {
        $this->get(route('administration.tableau-de-bord'))->assertRedirect(route('connexion'));
    }

    public function test_un_utilisateur_non_administrateur_est_refuse(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('administration.tableau-de-bord'))
            ->assertForbidden();
    }

    public function test_l_administrateur_accede_au_tableau_de_bord(): void
    {
        $this->actingAs(User::factory()->administrateur()->create())
            ->get(route('administration.tableau-de-bord'))
            ->assertOk();
    }

    public function test_la_page_de_connexion_n_est_pas_indexee(): void
    {
        $this->get(route('connexion'))->assertOk()->assertSee('noindex, nofollow', false);
    }
}
