<?php

use App\Http\Controllers\Admin\ActualiteController as AdminActualiteController;
use App\Http\Controllers\Admin\ArticleController;
use App\Http\Controllers\Admin\ContactMessageController;
use App\Http\Controllers\Admin\CotisationController;
use App\Http\Controllers\Admin\CotisationDetailController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DonationController;
use App\Http\Controllers\Admin\FamilleController;
use App\Http\Controllers\Admin\MemberCategoryController;
use App\Http\Controllers\Admin\MemberController;
use App\Http\Controllers\Admin\MutuelleInfoController;
use App\Http\Controllers\Admin\OrganeController;
use App\Http\Controllers\Admin\PenaltyController;
use App\Http\Controllers\Admin\SaleController;
use App\Http\Controllers\Admin\ProjetController;
use App\Http\Controllers\Admin\RapportFinancierController;
use App\Http\Controllers\Admin\RegionController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\PermissionController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\VilleController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StorageFileController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Front public
Route::get('/', [\App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::get('/presentation', function () {
    return view('front.presentation', ['info' => \App\Models\MutuelleInfo::getInstance()]);
})->name('presentation');
Route::get('/actualites', [\App\Http\Controllers\ActualiteController::class, 'index'])->name('actualites.index');
Route::get('/actualites/{slug}', [\App\Http\Controllers\ActualiteController::class, 'show'])->name('actualites.show');
Route::get('/projets', [\App\Http\Controllers\ProjetController::class, 'index'])->name('projets.index');
Route::get('/projets/{slug}', [\App\Http\Controllers\ProjetController::class, 'show'])->name('projets.show');
Route::get('/organes', [\App\Http\Controllers\OrganeController::class, 'index'])->name('organes');
Route::get('/contact', function () {
    return view('front.contact', ['info' => \App\Models\MutuelleInfo::getInstance()]);
})->name('contact');
Route::post('/contact', [\App\Http\Controllers\ContactController::class, 'store'])->name('contact.store');
Route::get('/adhesion', [\App\Http\Controllers\AdhesionController::class, 'create'])->name('adhesion.create');
Route::post('/adhesion', [\App\Http\Controllers\AdhesionController::class, 'store'])->name('adhesion.store');

// Fichiers stockés dans storage/app/public (sans lien symbolique, pour hébergement mutualisé)
Route::get('/fichiers/storage/{path}', [StorageFileController::class, 'show'])
    ->where('path', '.*')
    ->name('storage.file');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Espace membre (adhérents connectés avec compte lié à une fiche membre approuvée)
Route::middleware(['auth', 'member'])->prefix('espace-membre')->name('espace-membre.')->group(function () {
    Route::get('/', [\App\Http\Controllers\EspaceMembreController::class, 'index'])->name('index');
    Route::get('/profil', [\App\Http\Controllers\EspaceMembreController::class, 'profil'])->name('profil');
    Route::put('/profil', [\App\Http\Controllers\EspaceMembreController::class, 'updateProfil'])->name('profil.update');
    Route::get('/cotisations', [\App\Http\Controllers\EspaceMembreController::class, 'cotisations'])->name('cotisations');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Admin MUDEP (AdminLTE) : Spatie Permission — accès réservé aux rôles listés dans config/mudep.php
    Route::prefix('admin')->name('admin.')->middleware('can:access-admin')->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        Route::get('members/{member}/download-pdf', [MemberController::class, 'downloadPdf'])->name('members.download-pdf');
        Route::get('members/{member}/download-doc', [MemberController::class, 'downloadDoc'])->name('members.download-doc');
        Route::resource('members', MemberController::class);
        Route::get('members/{member}/cotisation-info', [MemberController::class, 'cotisationInfo'])->name('members.cotisation-info');
        Route::resource('cotisations', CotisationController::class);
        Route::post('cotisations/{cotisation}/valider', [CotisationController::class, 'valider'])->name('cotisations.valider');
        Route::post('cotisations/{cotisation}/rejeter', [CotisationController::class, 'rejeter'])->name('cotisations.rejeter');
        Route::get('cotisation-details', [CotisationDetailController::class, 'index'])->name('cotisation-details.index');
        Route::resource('donations', DonationController::class);
        Route::resource('penalties', PenaltyController::class);
        Route::resource('articles', ArticleController::class);
        Route::resource('sales', SaleController::class);
        Route::resource('recette-categories', \App\Http\Controllers\Admin\RecetteCategoryController::class)->parameters(['recette-categories' => 'recette_category']);
        Route::resource('recettes', \App\Http\Controllers\Admin\RecetteController::class);
        Route::resource('depense-categories', \App\Http\Controllers\Admin\DepenseCategoryController::class)->parameters(['depense-categories' => 'depense_category']);
        Route::resource('depenses', \App\Http\Controllers\Admin\DepenseController::class);
        Route::get('rapport-financier', [RapportFinancierController::class, 'index'])->name('rapport-financier.index');
        Route::get('rapport-financier/download', [RapportFinancierController::class, 'download'])->name('rapport-financier.download');
        Route::get('rapport-financier/download-pdf', [RapportFinancierController::class, 'downloadPdf'])->name('rapport-financier.download-pdf');
        Route::get('rapport-financier/download-doc', [RapportFinancierController::class, 'downloadDoc'])->name('rapport-financier.download-doc');
        Route::resource('actualites', AdminActualiteController::class);
        Route::resource('projets', ProjetController::class);
        Route::resource('organes', OrganeController::class);
        Route::resource('regions', RegionController::class);
        Route::resource('villes', VilleController::class);
        Route::resource('familles', FamilleController::class);
        Route::resource('member-categories', MemberCategoryController::class)->parameters(['member-categories' => 'member_category']);
        Route::resource('roles', RoleController::class);
        Route::resource('users', UserController::class);
        Route::get('permissions', [PermissionController::class, 'index'])->name('permissions.index');

        Route::get('contact-messages', [ContactMessageController::class, 'index'])->name('contact-messages.index');
        Route::get('contact-messages/{contact_message}', [ContactMessageController::class, 'show'])->name('contact-messages.show');
        Route::patch('contact-messages/{contact_message}/read', [ContactMessageController::class, 'markRead'])->name('contact-messages.mark-read');

        Route::get('mutuelle-infos', [MutuelleInfoController::class, 'edit'])->name('mutuelle-infos.edit');
        Route::put('mutuelle-infos', [MutuelleInfoController::class, 'update'])->name('mutuelle-infos.update');

        Route::resource('hero-slides', \App\Http\Controllers\Admin\HeroSlideController::class)->parameters(['hero-slides' => 'hero_slide']);
    });
});

require __DIR__.'/auth.php';
