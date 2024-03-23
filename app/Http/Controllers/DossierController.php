<?php

namespace App\Http\Controllers;

use App\Http\Resources\DossierResource;
use App\Models\CategorieDossier;
use App\Models\Client;
use App\Models\Document;
use App\Models\Dossier;
use Illuminate\Http\Request;

class DossierController extends Controller
{

    public function index()
    {
        $datas = Client::whereHas('dossiers')->orderBy('nom', 'ASC')->get();

        return view('pages.dossiers.index',compact( 'datas'));
    }
    public function create(Client $client)
    {
        $datas = CategorieDossier::orderBy('libelle','asc')->get();
        return view('pages.dossiers.create', compact('client','datas'));
    }

    public function store(Request $request)
    {
        // dd($request->all());
        $categorie = CategorieDossier::findOrFail($request->categorie_id);

        // dd($categorie);

         $store = Dossier::create([
            'montant' => $request->montant,
            'reste' => $request->montant,
            'etape' => 1,
            'description' => $request->description,
            'client_id' => $request->client_id,
            'categorie_dossier_id' => $categorie->id,
            'echeance' => $request->echeance,
            'duree_reste' => $categorie->duree_conservation,
            'date_archivage' => null
        ]);

        return redirect()->route('dossiers')->with('success','Dossier créé avec succès');
    }

    public function show(Dossier $dossier)
    {
        // dd($dossier);
        $client = Client::whereId($dossier->client_id)->first();
        $datas = Client::whereHas('dossiers')->orderBy('nom', 'ASC')->get();
        $documents = Document::where('dossier_id', $dossier->id)->get();
        // $documents = Document

        return view('pages.dossiers.show', compact('dossier', 'client', 'datas','documents'));
    }

    public function fetch($client_id)
    {
        $datas = Dossier::where('client_id',$client_id)->orderBy('created_at', 'desc')->get();
        // dd(DossierResource::collection($datas));
        return response()->json(DossierResource::collection($datas));
    }

    public function search(Request $request)
    {
        $search = $request->input('search');
        $clients = Client::whereAny(['nom', 'prenom', 'contact'], 'like', "%$search%")->whereHas('dossiers')->get();

        return response()->json($clients);
    }
}
