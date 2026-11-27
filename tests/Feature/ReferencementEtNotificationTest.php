<?php

namespace Tests\Feature;

use App\Models\ConfigurationPortfolio;
use App\Models\Projet;
use App\Notifications\NouveauMessageContact;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Notifications\AnonymousNotifiable;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class ReferencementEtNotificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_le_plan_du_site_liste_les_pages_et_les_projets_publies_uniquement(): void
    {
        $publie = Projet::factory()->create();
        $masque = Projet::factory()->brouillon()->create();

        $this->get(route('referencement.sitemap'))
            ->assertOk()
            ->assertHeader('Content-Type', 'application/xml; charset=UTF-8')
            ->assertSee(route('services'), false)
            ->assertSee(route('projets.afficher', $publie), false)
            ->assertDontSee(route('projets.afficher', $masque), false);
    }

    public function test_robots_bloque_l_administration_et_donne_l_adresse_absolue_du_plan(): void
    {
        $this->get(route('referencement.robots'))
            ->assertOk()
            ->assertSee('Disallow: /administration')
            ->assertSee('Sitemap: '.route('referencement.sitemap'));
    }

    public function test_chaque_page_publie_des_donnees_structurees_valides(): void
    {
        $projet = Projet::factory()->create();

        foreach ([route('accueil'), route('projets.afficher', $projet)] as $url) {
            $html = $this->get($url)->assertOk()->getContent();
            preg_match_all('#<script type="application/ld\+json">(.*?)</script>#s', $html, $blocs);

            $this->assertNotEmpty($blocs[1]);
            foreach ($blocs[1] as $json) {
                $donnees = json_decode($json, true, flags: JSON_THROW_ON_ERROR);
                $this->assertSame('https://schema.org', $donnees['@context']);
            }
        }
    }

    public function test_le_proprietaire_est_prevenu_par_e_mail_d_un_nouveau_message(): void
    {
        Notification::fake();
        ConfigurationPortfolio::factory()->create(['email' => 'proprietaire@exemple.cd']);

        $this->post(route('contact.envoyer'), [
            'nom' => 'Gérant de PME',
            'email' => 'pme@exemple.cd',
            'sujet' => 'Applications web',
            'message' => 'Notre stock est suivi dans trois fichiers Excel.',
        ])->assertRedirect(route('contact'));

        Notification::assertSentOnDemand(
            NouveauMessageContact::class,
            fn (NouveauMessageContact $notification, array $canaux, AnonymousNotifiable $destinataire): bool => $destinataire->routes['mail'] === 'proprietaire@exemple.cd'
                && $notification->message->email === 'pme@exemple.cd',
        );
    }
}
