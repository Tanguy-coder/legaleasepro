<?php

namespace App\Http\Controllers;

use App\Models\CategorieDossier;
use App\Models\Client;
use Illuminate\Http\Request;

class DossierController extends Controller
{
    public function create(Client $client)
    {
        $datas = CategorieDossier::orderByDesc('libelle')->get();
        return view('pages.dossiers.create', compact('client','datas'));
    }
}
