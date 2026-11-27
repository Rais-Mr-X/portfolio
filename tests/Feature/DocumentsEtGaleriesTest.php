<?php

namespace Tests\Feature;

use App\Enums\GroupeElementPage;
use App\Enums\TypeDocument;
use App\Models\Document;
use App\Models\ElementPage;
use App\Models\ImageProjet;
use App\Models\Projet;
use App\Models\User;
use Database\Seeders\PortfolioSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DocumentsEtGaleriesTest extends TestCase
{
    use RefreshDatabase;

    public function test_l_administrateur_publie_un_document_stocke_hors_du_dossier_public(): void
    {
        Storage::fake('local');
        Storage::fake('public');

        $this->actingAs(User::factory()->administrateur()->create())
            ->post(route('administration.documents.store'), [
                'type' => TypeDocument::RapportActivite->value,
                'titre' => 'Rapport d’activité 2026',
                'slug' => 'rapport-activite-2026',
                'annee' => 2026,
                'fichier' => UploadedFile::fake()->create('rapport.pdf', 300, 'application/pdf'),
                'publie' => '1',
            ])
            ->assertRedirect(route('administration.documents.index'));

        $document = Document::query()->sole();
        Storage::disk('local')->assertExists($document->fichier);
        Storage::disk('public')->assertMissing($document->fichier);

        $this->get(route('documents.index'))->assertSee('Rapport d’activité 2026')->assertSee('PDF');
        $this->get(route('documents.telecharger', $document))->assertOk()->assertDownload('israel-mukadi-rapport-dactivite-2026.pdf');
    }

    public function test_un_document_masque_ne_se_telecharge_pas(): void
    {
        Storage::fake('local');
        Storage::disk('local')->put('documents/prive.pdf', 'contenu');
        $document = Document::factory()->create(['fichier' => 'documents/prive.pdf', 'publie' => false, 'titre' => 'Brouillon interne']);

        $this->get(route('documents.index'))->assertDontSee('Brouillon interne');
        $this->get(route('documents.telecharger', $document))->assertNotFound();
    }

    public function test_un_projet_accepte_plusieurs_photos_et_les_affiche(): void
    {
        Storage::fake('public');
        $projet = Projet::factory()->create();

        $this->actingAs(User::factory()->administrateur()->create())
            ->put(route('administration.projets.update', $projet), [
                ...$projet->only(['titre', 'slug', 'extrait']),
                'nature' => $projet->nature->value,
                'statut' => $projet->statut->value,
                'galerie' => [UploadedFile::fake()->create('capture-1.png', 40, 'image/png'), UploadedFile::fake()->create('capture-2.png', 40, 'image/png')],
                'publie' => '1',
            ])
            ->assertSessionHasNoErrors();

        $this->assertSame(2, $projet->images()->count());

        $image = $projet->images()->first();
        $image->update(['legende' => 'Écran d’accueil']);
        $this->get(route('projets.afficher', $projet))->assertSee('Écran d’accueil')->assertSee($image->url, false);
    }

    public function test_retirer_une_photo_d_un_autre_projet_est_impossible(): void
    {
        $image = ImageProjet::factory()->create();
        $autreProjet = Projet::factory()->create();

        $this->actingAs(User::factory()->administrateur()->create())
            ->delete(route('administration.projets.images.supprimer', [$autreProjet, $image]))
            ->assertNotFound();

        $this->assertModelExists($image);
    }

    public function test_la_galerie_a_propos_vient_de_l_administration(): void
    {
        ElementPage::factory()->create(['groupe' => GroupeElementPage::Galerie, 'titre' => 'Soutenance de ma licence', 'image' => 'images/portfolio/travail-equipe.webp']);

        $this->get(route('a-propos'))->assertSee('Soutenance de ma licence')->assertSee('Des projets, des événements tech');
    }

    public function test_le_parcours_reflete_les_corrections_du_proprietaire(): void
    {
        $this->seed(PortfolioSeeder::class);

        $this->get(route('parcours'))
            ->assertSee('Collège Notre-Dame du Congo (CNDC)')
            ->assertSee('Mathématiques-Physique')
            ->assertSee('Collège Erudissimo')
            ->assertSee('2016 — 2022')
            ->assertDontSee('Masterclass Tech Entrepreneurship')
            ->assertSee('Formation intensive de trois jours');

        $this->get(route('a-propos'))->assertDontSee('scènes')->assertDontSee('Travail en équipe');
    }
}
