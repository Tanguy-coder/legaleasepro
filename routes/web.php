<?php

use App\Http\Controllers\ClientController;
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
Route::resource('rdvs', RdvController::class,)->except(['delete','create']);

Route::get('/rdv/{client}/create', [RdvController::class, 'create'])->name('rdv.create');

Route::get('/calendrier', function () {
    return view('pages.agenda.calendrier');
});

// Route::resource('user', UserController::class);
