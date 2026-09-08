<?php

use App\Http\Controllers\AccueilController;
use App\Http\Controllers\Administration\CertificationController;
use App\Http\Controllers\Administration\CompetenceController;
use App\Http\Controllers\Administration\CvController;
use App\Http\Controllers\Administration\ExperienceController;
use App\Http\Controllers\Administration\ProjetController;
use App\Http\Controllers\Administration\TableauDeBordController;
use App\Http\Controllers\AuthentificationController;
use Illuminate\Support\Facades\Route;

Route::get('/', [AccueilController::class, 'index'])->name('accueil');
Route::get('/projets/{projet:slug}', [AccueilController::class, 'projet'])->name('projets.afficher');
Route::get('/cv', [AccueilController::class, 'telechargerCv'])->name('cv.telecharger');

Route::middleware('guest')->group(function (): void {
    Route::get('/administration/connexion', [AuthentificationController::class, 'creer'])->name('connexion');
    Route::post('/administration/connexion', [AuthentificationController::class, 'stocker'])->middleware('throttle:5,1')->name('connexion.stocker');
});

Route::post('/administration/deconnexion', [AuthentificationController::class, 'detruire'])->middleware('auth')->name('deconnexion');

Route::prefix('administration')->name('administration.')->middleware(['auth', 'administrateur'])->group(function (): void {
    Route::get('/', TableauDeBordController::class)->name('tableau-de-bord');
    Route::resource('projets', ProjetController::class)->except('show');
    Route::resource('competences', CompetenceController::class)->except('show');
    Route::resource('experiences', ExperienceController::class)->except('show');
    Route::resource('certifications', CertificationController::class)->except('show');
    Route::get('cv', [CvController::class, 'editer'])->name('cv.editer');
    Route::put('cv', [CvController::class, 'mettreAJour'])->name('cv.mettre-a-jour');
});
