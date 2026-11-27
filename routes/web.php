<?php

use App\Http\Controllers\AccueilController;
use App\Http\Controllers\Administration\ArticleController;
use App\Http\Controllers\Administration\CertificationController;
use App\Http\Controllers\Administration\CompetenceController;
use App\Http\Controllers\Administration\ContactCrmController;
use App\Http\Controllers\Administration\CvController;
use App\Http\Controllers\Administration\DocumentController;
use App\Http\Controllers\Administration\ElementPageController;
use App\Http\Controllers\Administration\ExperienceController;
use App\Http\Controllers\Administration\ImageProjetController;
use App\Http\Controllers\Administration\MessageController;
use App\Http\Controllers\Administration\MissionController;
use App\Http\Controllers\Administration\MotDePasseController;
use App\Http\Controllers\Administration\NoteCrmController;
use App\Http\Controllers\Administration\OutilController;
use App\Http\Controllers\Administration\ProfilController;
use App\Http\Controllers\Administration\ProjetController;
use App\Http\Controllers\Administration\ReseauSocialController;
use App\Http\Controllers\Administration\SecuriteController;
use App\Http\Controllers\Administration\ServiceController;
use App\Http\Controllers\Administration\TableauDeBordController;
use App\Http\Controllers\AProposController;
use App\Http\Controllers\AuthentificationController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\BoiteAOutilsController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\DocumentPublicController;
use App\Http\Controllers\PageServicesController;
use App\Http\Controllers\ParcoursController;
use App\Http\Controllers\PiegeController;
use App\Http\Controllers\ProjetPublicController;
use App\Http\Controllers\ReferencementController;
use Illuminate\Support\Facades\Route;

Route::get('/', [AccueilController::class, 'index'])->name('accueil');
Route::get('/sitemap.xml', [ReferencementController::class, 'sitemap'])->name('referencement.sitemap');
Route::get('/robots.txt', [ReferencementController::class, 'robots'])->name('referencement.robots');
Route::get('/a-propos', AProposController::class)->name('a-propos');
Route::get('/projets', [ProjetPublicController::class, 'index'])->name('projets.index');
Route::get('/projets/{projet:slug}', [ProjetPublicController::class, 'afficher'])->name('projets.afficher');
Route::get('/services', PageServicesController::class)->name('services');
Route::get('/parcours', ParcoursController::class)->name('parcours');
Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/{article}', [BlogController::class, 'afficher'])->name('blog.afficher');
Route::get('/boite-a-outils', BoiteAOutilsController::class)->name('outils');
Route::get('/documents', [DocumentPublicController::class, 'index'])->name('documents.index');
Route::get('/documents/{document}/telecharger', [DocumentPublicController::class, 'telecharger'])->middleware('throttle:30,1')->name('documents.telecharger');
Route::get('/contact', [ContactController::class, 'creer'])->name('contact');
Route::post('/contact', [ContactController::class, 'envoyer'])->middleware('throttle:5,10')->name('contact.envoyer');
Route::get('/cv', [AccueilController::class, 'telechargerCv'])->name('cv.telecharger');

Route::middleware('guest')->group(function (): void {
    Route::get('/administration/connexion', [AuthentificationController::class, 'creer'])->name('connexion');
    Route::post('/administration/connexion', [AuthentificationController::class, 'stocker'])->middleware('throttle:connexion')->name('connexion.stocker');
    Route::get('/administration/verification', [AuthentificationController::class, 'afficherVerification'])->name('verification');
    Route::post('/administration/verification', [AuthentificationController::class, 'verifier'])->middleware('throttle:verification')->name('verification.verifier');
});

Route::post('/administration/deconnexion', [AuthentificationController::class, 'detruire'])->middleware('auth')->name('deconnexion');

Route::prefix('administration')->name('administration.')->middleware(['auth', 'administrateur'])->group(function (): void {
    Route::get('/', TableauDeBordController::class)->name('tableau-de-bord');
    Route::resource('projets', ProjetController::class)->except('show');
    Route::resource('competences', CompetenceController::class)->except('show');
    Route::resource('experiences', ExperienceController::class)->except('show');
    Route::resource('certifications', CertificationController::class)->except('show');
    Route::delete('projets/{projet}/images/{image}', [ImageProjetController::class, 'supprimer'])->name('projets.images.supprimer');
    Route::resource('documents', DocumentController::class)->except('show');
    Route::resource('articles', ArticleController::class)->except('show');
    Route::resource('outils', OutilController::class)->except('show');
    Route::resource('contacts', ContactCrmController::class)->parameters(['contacts' => 'contact']);
    Route::post('messages/{message}/crm', [ContactCrmController::class, 'depuisMessage'])->name('messages.vers-crm');
    Route::resource('missions', MissionController::class);
    Route::post('missions/{mission}/notes', [NoteCrmController::class, 'store'])->name('missions.notes.store');
    Route::delete('missions/{mission}/notes/{note}', [NoteCrmController::class, 'destroy'])->name('missions.notes.destroy');
    Route::resource('services', ServiceController::class)->except('show');
    Route::resource('reseaux', ReseauSocialController::class)->except('show')->parameters(['reseaux' => 'reseau']);
    Route::resource('elements', ElementPageController::class)->except('show')->parameters(['elements' => 'element']);
    Route::get('messages', [MessageController::class, 'index'])->name('messages.index');
    Route::get('messages/{message}', [MessageController::class, 'afficher'])->name('messages.afficher');
    Route::delete('messages/{message}', [MessageController::class, 'supprimer'])->name('messages.supprimer');
    Route::get('profil', [ProfilController::class, 'editer'])->name('profil.editer');
    Route::put('profil', [ProfilController::class, 'mettreAJour'])->name('profil.mettre-a-jour');
    Route::get('securite', [SecuriteController::class, 'index'])->name('securite.index');
    Route::delete('securite/ips/{ip}', [SecuriteController::class, 'debloquer'])->name('securite.debloquer');
    Route::get('mot-de-passe', [MotDePasseController::class, 'editer'])->name('mot-de-passe.editer');
    Route::put('mot-de-passe', [MotDePasseController::class, 'mettreAJour'])->name('mot-de-passe.mettre-a-jour');
    Route::get('cv', [CvController::class, 'editer'])->name('cv.editer');
    Route::put('cv', [CvController::class, 'mettreAJour'])->name('cv.mettre-a-jour');
});

/*
 * Pièges à robots : liens invisibles du site et adresses visées par les scanners de failles.
 * Aucun humain ne peut y arriver en naviguant ; toute visite entraîne un blocage temporaire.
 */
Route::any('/acces-reserve/{suite?}', PiegeController::class)->where('suite', '.*')->name('piege');
foreach (['wp-login.php', 'wp-admin/{suite?}', 'xmlrpc.php', '.env', '.git/{suite?}', 'phpmyadmin/{suite?}', 'administrator/{suite?}', 'config.php', 'backup.zip'] as $cheminPiege) {
    Route::any($cheminPiege, PiegeController::class)->where('suite', '.*');
}
