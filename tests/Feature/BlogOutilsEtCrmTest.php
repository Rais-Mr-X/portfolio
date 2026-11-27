<?php

namespace Tests\Feature;

use App\Enums\NatureProjet;
use App\Enums\StatutMission;
use App\Enums\TypeNoteCrm;
use App\Models\Article;
use App\Models\ContactCrm;
use App\Models\MessageContact;
use App\Models\Mission;
use App\Models\NoteCrm;
use App\Models\Outil;
use App\Models\Projet;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BlogOutilsEtCrmTest extends TestCase
{
    use RefreshDatabase;

    private function administrateur(): User
    {
        return User::factory()->administrateur()->create();
    }

    public function test_le_blog_montre_les_articles_publies_et_cache_brouillons_et_programmes(): void
    {
        $publie = Article::factory()->create(['titre' => 'Le jour où Excel devient dangereux']);
        $brouillon = Article::factory()->create(['titre' => 'Brouillon secret', 'publie' => false]);
        $programme = Article::factory()->create(['titre' => 'Article de demain', 'publie_le' => now()->addDay()]);

        $this->get(route('blog.index'))->assertOk()->assertSee($publie->titre)->assertDontSee($brouillon->titre)->assertDontSee($programme->titre);
        $this->get(route('blog.afficher', $publie))->assertOk()->assertSee('<h2>Le problème</h2>', false);
        $this->get(route('blog.afficher', $brouillon))->assertNotFound();
        $this->get(route('blog.afficher', $programme))->assertNotFound();
        $this->get(route('referencement.sitemap'))->assertSee(route('blog.afficher', $publie), false)->assertDontSee(route('blog.afficher', $programme), false);
    }

    public function test_le_markdown_d_un_article_ne_peut_pas_injecter_de_script(): void
    {
        $article = Article::factory()->create(['contenu' => "Texte\n\n<script>alert('piege')</script>\n\n[lien](javascript:alert(1))"]);

        $this->get(route('blog.afficher', $article))
            ->assertDontSee("<script>alert('piege')</script>", false)
            ->assertDontSee('href="javascript:', false);
    }

    public function test_l_administrateur_publie_un_article(): void
    {
        $this->actingAs($this->administrateur())
            ->post(route('administration.articles.store'), [
                'titre' => 'Pourquoi digitaliser les inscriptions',
                'slug' => 'pourquoi-digitaliser-les-inscriptions',
                'categorie' => 'Digitalisation',
                'extrait' => 'Un résumé.',
                'contenu' => '## Diagnostic',
                'publie' => '1',
            ])
            ->assertRedirect(route('administration.articles.index'));

        $this->get(route('blog.index'))->assertSee('Pourquoi digitaliser les inscriptions');
    }

    public function test_la_boite_a_outils_affiche_les_outils_actifs_par_categorie(): void
    {
        Outil::factory()->create(['nom' => 'Lightroom', 'categorie' => 'Photographie']);
        Outil::factory()->create(['nom' => 'Outil abandonné', 'actif' => false]);

        $this->get(route('outils'))->assertOk()->assertSee('Photographie')->assertSee('Lightroom')->assertDontSee('Outil abandonné');
    }

    public function test_un_projet_de_photographie_se_filtre_sur_la_page_projets(): void
    {
        Projet::factory()->create(['titre' => 'Reportage remise de diplômes', 'nature' => NatureProjet::Photographie]);
        Projet::factory()->create(['titre' => 'Application web', 'nature' => NatureProjet::Personnel]);

        $this->get(route('projets.index', ['nature' => 'photographie']))->assertSee('Reportage remise de diplômes')->assertDontSee('Application web');
    }

    public function test_un_message_du_site_devient_un_prospect_sans_doublon(): void
    {
        $message = MessageContact::query()->create(['nom' => 'Directeur', 'email' => 'ecole@exemple.cd', 'organisation' => 'École', 'sujet' => 'Inscriptions', 'message' => 'Nous voulons digitaliser.']);
        $administrateur = $this->administrateur();

        $this->actingAs($administrateur)->post(route('administration.messages.vers-crm', $message))->assertRedirect();
        $this->actingAs($administrateur)->post(route('administration.messages.vers-crm', $message))->assertRedirect();

        $contact = ContactCrm::query()->sole();
        $this->assertSame('École', $contact->organisation);
        $this->assertStringContainsString('Nous voulons digitaliser.', $contact->notes);
    }

    public function test_une_mission_suit_le_pipeline_avec_ses_echanges(): void
    {
        $administrateur = $this->administrateur();
        $contact = ContactCrm::factory()->create();

        $this->actingAs($administrateur)
            ->post(route('administration.missions.store'), [
                'contact_crm_id' => $contact->id,
                'titre' => 'Système de gestion scolaire',
                'statut' => StatutMission::DevisEnvoye->value,
                'devise' => 'USD',
                'montant' => 600,
                'echeance' => now()->subDay()->format('Y-m-d'),
            ])
            ->assertSessionHasNoErrors();

        $mission = Mission::query()->sole();
        $this->assertTrue($mission->estEnRetard());
        $this->assertSame(600.0, $mission->resteAEncaisser());

        $this->actingAs($administrateur)->post(route('administration.missions.notes.store', $mission), ['type' => TypeNoteCrm::Appel->value, 'contenu' => 'Devis validé par téléphone.'])->assertRedirect();

        $this->actingAs($administrateur)->get(route('administration.missions.show', $mission))->assertOk()->assertSee('Devis validé par téléphone.');
        $this->actingAs($administrateur)->get(route('administration.missions.index'))->assertOk()->assertSee('Système de gestion scolaire')->assertSee('Devis envoyé');
    }

    public function test_on_ne_peut_pas_supprimer_l_echange_d_une_autre_mission(): void
    {
        $note = NoteCrm::factory()->create();
        $autreMission = Mission::factory()->create();

        $this->actingAs($this->administrateur())
            ->delete(route('administration.missions.notes.destroy', [$autreMission, $note]))
            ->assertNotFound();
    }

    public function test_les_nouveaux_ecrans_d_administration_s_affichent(): void
    {
        $administrateur = $this->administrateur();
        $contact = ContactCrm::factory()->create();
        $mission = Mission::factory()->create();

        foreach ([
            route('administration.articles.index'), route('administration.articles.create'),
            route('administration.outils.index'), route('administration.outils.create'),
            route('administration.contacts.index'), route('administration.contacts.create'), route('administration.contacts.show', $contact),
            route('administration.missions.index'), route('administration.missions.create'), route('administration.missions.edit', $mission),
        ] as $url) {
            $this->actingAs($administrateur)->get($url)->assertOk();
        }
    }

    public function test_le_code_de_connexion_n_est_jamais_affiche_hors_environnement_local(): void
    {
        User::factory()->administrateur()->create(['email' => 'admin@exemple.cd']);

        $this->post(route('connexion.stocker'), ['email' => 'admin@exemple.cd', 'password' => 'password']);

        $this->get(route('verification'))->assertOk()->assertDontSee('Mode local');
    }

    public function test_la_commande_de_secours_change_le_mot_de_passe(): void
    {
        $administrateur = User::factory()->administrateur()->create(['email' => 'admin@exemple.cd']);

        $this->artisan('portfolio:acces-secours')
            ->expectsChoice('Compte administrateur', 'admin@exemple.cd', ['admin@exemple.cd'])
            ->expectsQuestion('Nouveau mot de passe (12 caractères minimum, lettres et chiffres)', 'SecoursSolide2026')
            ->expectsQuestion('E-mail de sécurité qui recevra les codes (Entrée pour garder « (aucune) »)', '')
            ->assertSuccessful();

        $this->assertTrue(password_verify('SecoursSolide2026', $administrateur->fresh()->password));
    }
}
