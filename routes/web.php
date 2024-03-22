<?php

use App\Http\Controllers\AudienceController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\DossierController;
use App\Http\Controllers\EntretienController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\RdvController;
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

Route::resource('clients', ClientController::class,)->except(['delete']);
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

Route::get('/calendrier', function () {
    return view('pages.agenda.calendrier');
});

// Route::resource('user', UserController::class);
