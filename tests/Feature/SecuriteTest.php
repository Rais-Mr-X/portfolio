<?php

namespace Tests\Feature;

use App\Enums\EvenementConnexion;
use App\Models\ConfigurationPortfolio;
use App\Models\IpBloquee;
use App\Models\JournalConnexion;
use App\Models\User;
use App\Notifications\AlerteSecurite;
use App\Notifications\CodeConnexion;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Notifications\AnonymousNotifiable;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class SecuriteTest extends TestCase
{
    use RefreshDatabase;

    private User $administrateur;

    protected function setUp(): void
    {
        parent::setUp();

        Notification::fake();
        ConfigurationPortfolio::factory()->create(['email' => 'public@exemple.cd', 'email_securite' => 'securite@exemple.cd']);
        $this->administrateur = User::factory()->administrateur()->create(['email' => 'admin@exemple.cd']);
    }

    private function codeRecu(): string
    {
        $code = null;

        Notification::assertSentOnDemand(CodeConnexion::class, function (CodeConnexion $notification, array $canaux, AnonymousNotifiable $destinataire) use (&$code): bool {
            $code = $notification->code;

            return $destinataire->routes['mail'] === 'securite@exemple.cd';
        });

        return $code;
    }

    public function test_un_mauvais_mot_de_passe_est_refuse_consigne_et_signale(): void
    {
        $this->post(route('connexion.stocker'), ['email' => 'admin@exemple.cd', 'password' => 'mauvais'])
            ->assertSessionHasErrors('email');

        $this->assertGuest();
        $this->assertSame(EvenementConnexion::EchecIdentifiants, JournalConnexion::query()->sole()->evenement);
        Notification::assertSentOnDemand(AlerteSecurite::class, fn ($notification, $canaux, AnonymousNotifiable $destinataire): bool => $destinataire->routes['mail'] === 'securite@exemple.cd');
    }

    public function test_un_email_inconnu_recoit_la_meme_reponse(): void
    {
        $this->post(route('connexion.stocker'), ['email' => 'inconnu@exemple.cd', 'password' => 'password'])
            ->assertSessionHasErrors(['email' => 'Ces identifiants ne correspondent à aucun compte administrateur.']);
    }

    public function test_le_bon_mot_de_passe_ne_suffit_pas_sans_le_code(): void
    {
        $this->post(route('connexion.stocker'), ['email' => 'admin@exemple.cd', 'password' => 'password'])
            ->assertRedirect(route('verification'));

        $this->assertGuest();
        $this->get(route('administration.tableau-de-bord'))->assertRedirect(route('connexion'));
        $this->assertNotEmpty($this->codeRecu());
    }

    public function test_le_code_recu_par_email_ouvre_la_session(): void
    {
        $this->post(route('connexion.stocker'), ['email' => 'admin@exemple.cd', 'password' => 'password']);

        $this->post(route('verification.verifier'), ['code' => $this->codeRecu()])
            ->assertRedirect(route('administration.tableau-de-bord'));

        $this->assertAuthenticatedAs($this->administrateur);
        $this->assertTrue(JournalConnexion::query()->where('evenement', EvenementConnexion::ConnexionReussie)->exists());
    }

    public function test_un_code_errone_est_refuse_puis_le_defi_est_detruit_apres_cinq_essais(): void
    {
        $this->post(route('connexion.stocker'), ['email' => 'admin@exemple.cd', 'password' => 'password']);
        $codeErrone = $this->codeRecu() === '000000' ? '111111' : '000000';

        for ($essai = 1; $essai <= 5; $essai++) {
            $this->post(route('verification.verifier'), ['code' => $codeErrone])->assertSessionHasErrors('code');
        }

        $this->post(route('verification.verifier'), ['code' => $codeErrone])->assertRedirect(route('connexion'));
        $this->assertGuest();
    }

    public function test_un_code_expire_ne_fonctionne_plus(): void
    {
        $this->post(route('connexion.stocker'), ['email' => 'admin@exemple.cd', 'password' => 'password']);
        $code = $this->codeRecu();

        $this->travel(11)->minutes();

        $this->post(route('verification.verifier'), ['code' => $code])->assertRedirect(route('connexion'));
        $this->assertGuest();
    }

    public function test_un_lien_piege_bannit_le_robot_de_tout_le_site(): void
    {
        $this->get(route('accueil'))->assertSee(route('piege', 'annuaire-des-contacts'), false);

        $this->get(route('piege', 'annuaire-des-contacts'))->assertForbidden()->assertSee('Accès bloqué');

        $this->assertTrue(IpBloquee::estBloquee('127.0.0.1'));
        $this->get(route('accueil'))->assertForbidden();
        $this->get(route('connexion'))->assertOk();
    }

    public function test_les_scanners_de_failles_sont_bannis(): void
    {
        $this->get('/wp-login.php')->assertForbidden();
        $this->get('/.env')->assertForbidden();

        $this->assertSame('Scanner de failles', IpBloquee::query()->sole()->motif);
    }

    public function test_un_aspirateur_de_site_est_bloque_d_office(): void
    {
        $this->withHeader('User-Agent', 'Mozilla/5.0 (compatible; HTTrack 3.0x; Windows 98)')
            ->get(route('accueil'))
            ->assertForbidden();

        $this->assertSame('Aspirateur ou robot interdit', IpBloquee::query()->sole()->motif);
    }

    public function test_robots_txt_interdit_les_pieges_aux_robots_respectueux(): void
    {
        $this->get(route('referencement.robots'))->assertSee('Disallow: /acces-reserve');
    }

    public function test_l_administrateur_consulte_le_journal_et_debloque_une_adresse(): void
    {
        $ip = IpBloquee::query()->create(['ip' => '10.0.0.9', 'motif' => 'Lien piège invisible', 'bloquee_jusqua' => now()->addDay()]);

        $this->actingAs($this->administrateur)->get(route('administration.securite.index'))->assertOk()->assertSee('10.0.0.9');
        $this->actingAs($this->administrateur)->delete(route('administration.securite.debloquer', $ip))->assertRedirect();

        $this->assertFalse(IpBloquee::estBloquee('10.0.0.9'));
    }

    public function test_les_pages_d_erreur_sont_personnalisees(): void
    {
        $this->get('/une-page-qui-n-existe-pas')->assertNotFound()->assertSee('Cette page n’existe pas')->assertSee('Revenir à l’accueil');
    }
}
