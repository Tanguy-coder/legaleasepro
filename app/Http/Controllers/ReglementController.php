<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Dossier;
use App\Models\Reglement;
use Illuminate\Http\Request;

class ReglementController extends Controller
{

    public function index()
    {
        $clients = Client::whereHas('dossiers')->get();

        return view('pages.caisse.index', compact('clients'));
    }
    public function store(Request $request)
    {

        // dd($request->all( ));
        $dossier = Dossier::findOrFail($request->dossier_id);

        $store = Reglement::create([
            'montant' => $request->montant,
            'procedure' => $request->procedure,
            'date_reglement' => $request->date,
            'type' => $request->type,
            'dossier_id' => $dossier->id,
        ]);

        $reste = $dossier->reste - $request->montant;

        $dossier->reste = $reste;
        $dossier->save();

        return redirect()->route('reglements.index')->with('success', 'Règlement enrégistré avec succès');
    }

    public function show(Client $client)
    {
        $reglements = Dossier::join('reglements','reglements.dossier_id','dossiers.id')
        ->where('client_id',$client->id)->get();

        return view('pages.caisse.show', compact('client', 'reglements'));
    }
}
