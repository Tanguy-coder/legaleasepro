<?php

use App\Http\Controllers\ActeurController;
use App\Http\Controllers\AudienceController;
use App\Http\Controllers\CategorieDossierController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\DossierController;
use App\Http\Controllers\EntretienController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\RdvController;
use App\Http\Controllers\ReglementController;
use App\Http\Controllers\RenvoieController;
use App\Http\Controllers\TraitementController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\VersionController;
use Illuminate\Support\Facades\Artisan;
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

Route::get('/', [HomeController::class,'index']);

Route::get('/clear-cache', function () {
    $exitCode = Artisan::call('config:cache');
    return 'DONE'; //Return anything
});

Route::get('/storage', function () {
    $exitCode = Artisan::call('storage:link');
    return 'DONE'; //Return anything
});






Route::middleware(['auth'])->group(function () {

    //administration
    Route::middleware(['admin'])->group(function(){
        Route::resource('/users', UserController::class,);
        Route::resource('/groupes', UserController::class,)->except('destroy');
    });

    Route::middleware(['api'])->group(function(){
        //clients
        Route::resource('clients', ClientController::class,)->except(['destroy']);
        Route::get('/client/{client}/dowload',[ClientController::class,'download'])->name('clients.download');

        // Route pour les RDV
        Route::resource('rdvs', RdvController::class,)->except(['create']);
        Route::get('/audience/{client}/{rdv}/create',[AudienceController::class,'create'])->name('audience.create');
        Route::post('/audience/store',[AudienceController::class,'store'])->name('audience.store');
        Route::get('/audiences',[AudienceController::class,'index'])->name('audiences.index');
        Route::get('/fetch/client/{client_id}', [AudienceController::class, 'fetch']);
        Route::get('/client/search', [AudienceController::class, 'search']);
        Route::get('/rdv/{client}/create', [RdvController::class, 'create'])->name('rdv.create');

        //Route pour les dossiers
        Route::get('/dossier/{client}/create', [DossierController::class, 'create'])->name('dossiers.create');
        Route::post('/dossies/store', [DossierController::class, 'store'])->name('dossiers.store');
        Route::get('/dossiers', [DossierController::class, 'index'])->name('dossiers');
        Route::get('/fetch/dossier/{client_id}', [DossierController::class, 'fetch']);
        Route::get('/client/dossier/search', [DossierController::class, 'search']);
        Route::get('/dossiers/{dossier}', [DossierController::class, 'show'])->name('dossiers.show');
        Route::get('/dossiers/{dossier}/edit', [DossierController::class, 'edit'])->name('dossiers.edit');
        Route::post('/dossiers/{dossier}/update', [DossierController::class, 'update'])->name('dossiers.update');
        Route::get('/dossiers/{dossier}/archiver', [DossierController::class, 'archiver'])->name('dossiers.archiver');
        Route::get('/archives', [DossierController::class, 'archives'])->name('dossiers.archives');

        //Acteurs

        Route::resource('acteurs', ActeurController::class)->except('create');
        Route::get('acteurs/create/{dossier}', [ActeurController::class, 'create'])->name('acteurs.create');


        ////Catégorie Dossier

        Route::resource('/categories', CategorieDossierController::class,);
        Route::post('/traitemen', [CategorieDossierController::class, 'traitement'])->name('traitemen');
        Route::get('/assigner/{categorieDossier}', [CategorieDossierController::class, 'assigner'])->name('assigner');
        Route::post('/lier', [CategorieDossierController::class, 'lier'])->name('lier');
        Route::get('/delete/assigne/{id}' ,[CategorieDossierController::class,'delete'])->name( 'delete.assigne' );

        //Route pour les documents
        Route::post('/documents/store', [DocumentController::class, 'store'])->name('documents.store');
        Route::get('/documents/{document}', [DocumentController::class, 'index'])->name('documents');
        Route::get('/document/{version}/dowload',[DocumentController::class,'download'])->name('documents.download');
        Route::get('/document/recherche', [DocumentController::class, 'recherche'])->name('documents.recherche');

        //versionnement
        Route::post('version/create', [VersionController::class, 'create'])->name('versions.create');

        //calendrier
        Route::get('/calendrier', [RdvController::class,'calendrier'])->name('calendrier');

        /*================================ TRAITEMENT ==============================*/

        Route::get('traitement',[TraitementController::class,'index'])->name('traitement');
        Route::get('/traitement/{type}/{dossier}/{rang}/{traitement}/create', [TraitementController::class, 'create'])->name('traitement.create');
        Route::post('/traitement/store', [TraitementController::class, 'store'])->name('traitement.store');
        Route::get('/traitement/{id}/delete', [TraitementController::class, 'destroy'])->name('traitement.delete');
        Route::get('/traitement/{item}/show', [TraitementController::class, 'show'])->name('traitement.show');
        Route::get('/acte/{version}', [TraitementController::class, 'acte'])->name('acte');


            //Règlement des montants des dossiers
        Route::resource('/reglements', ReglementController::class)->except('show');
        Route::get('/reglements/{client}', [ReglementController::class, 'show'])->name('reglements.show');

        //Renvoie routes
        Route::resource('renvoie',RenvoieController::class);
    });

});

require __DIR__.'/auth.php';
