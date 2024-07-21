<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Dossier;
use App\Models\Rdv;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
       
        $clients = Client::all();
        $encours = Dossier::where('date_archivage', null)->get();
        $archives = Dossier::where('date_archivage','!=', null)->get();
        $rdvs = Rdv::where('deja', 0)->get();
        return view('pages.home', compact('clients','encours','archives','rdvs'));
    }
}
