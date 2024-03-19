<?php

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

Route::get('/', function () {
    return view('layouts.base');
});

Route::get('/client/create', function () {
    return view('pages.clients.create');
});

Route::get('/clients', function () {
    return view('pages.clients.index');
});

Route::get('/calendrier', function () {
    return view('pages.agenda.calendrier');
});

// Route::resource('user', UserController::class);
