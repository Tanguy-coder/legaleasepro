<?php

namespace App\Http\Controllers;

use App\Http\Resources\DossierResource;
use App\Models\Acteur;
use App\Models\CategorieDossier;
use App\Models\Client;
use App\Models\Document;
use App\Models\Dossier;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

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

    public function edit(Dossier $dossier)
    {
        $datas = CategorieDossier::all();
        return view('pages.dossiers.edit',compact(['dossier','datas']));
    }

    public function update(Request $request, Dossier $dossier)
    {
        // dd($request->all());
        $categorie = CategorieDossier::findOrFail($request->categorie_id);

            $store =$dossier->update([
            'libelle' => $request->libelle,
            'montant' => $request->montant,
            'reste' => $request->montant,
            'description' => $request->description,
            'categorie_dossier_id' => $categorie->id,
            'echeance' => $request->echeance,
            'duree_reste' => $categorie->duree_conservation,
            'date_entree' => $request->date_entree? $request->date_entree : now(),
            'en_charge' => $request->en_charge,
            'date_archivage' => null,
        ]);

        return redirect()->route('dossiers')->with('success','Dossier édité avec succès');
    }

    public function store(Request $request)
    {
        // dd($request->all());
        $categorie = CategorieDossier::findOrFail($request->categorie_id);
        // dd($categorie);
         $store = Dossier::create([
            'libelle' => $request->libelle,
            'montant' => $request->montant,
            'reste' => $request->montant,
            'etape' => 1,
            'description' => $request->description,
            'client_id' => $request->client_id,
            'categorie_dossier_id' => $categorie->id,
            'echeance' => $request->echeance,
            'duree_reste' => $categorie->duree_conservation,
            'date_entree' => $request->date_entree? $request->date_entree : now(),
            'en_charge' => $request->en_charge,
            'date_archivage' => null,
        ]);

        return redirect()->route('dossiers')->with('success','Dossier créé avec succès');
    }

    public function show(Dossier $dossier)
    {
        // dd();
        $client = Client::whereId($dossier->client_id)->first();
        // $datas = Client::whereHas('dossiers')->orderBy('nom', 'ASC')->get();
        $documents = Document::where('dossier_id', $dossier->id)->get();
        $acteurs = Acteur::join('acteur_dossier','acteur_dossier.acteur_id','acteurs.id')->where('dossier_id',$dossier->id)->get();        // $documents = Document
        $trait = DB::table('categorie_traitements')
                ->join('traitements','categorie_traitements.traitement_id','=','traitements.id')
                ->where('categorie_traitements.categorie_dossier_id','=',$dossier->categorie_dossier_id)
                ->select('traitements.id','traitements.type','traitements.libelle','traitements.model_constat','categorie_traitements.rang')
                ->orderBy('rang','asc')
                ->get();

        // dd($trait);
        return view('pages.dossiers.show', compact('dossier', 'client','documents','acteurs','trait'));
    }


    public function fetch($client_id)
    {
        $datas = Dossier::where('client_id',$client_id)->where('date_archivage',null)->orderBy('created_at', 'desc')->get();
        // dd(DossierResource::collection($datas));
        return response()->json(DossierResource::collection($datas));
    }

    public function search(Request $request)
    {
        $search = $request->input('search');
        $clients = Client::whereAny(['nom', 'prenom', 'contact'], 'like', "%$search%")->whereHas('dossiers')->get();

        return response()->json($clients);
    }

    public function archiver(Dossier $dossier)
    {
        // dd($dossier);
        $dossier->date_archivage = now();
        $dossier->save();

        return redirect()->route('dossiers', 'Dossier archivé avec succès');
    }

    public function archives()
    {
        // dd('ok');
        $archives = DB::table('dossiers')
        ->join('documents', 'documents.dossier_id', '=', 'dossiers.id')
        ->join('clients', 'dossiers.client_id', '=', 'clients.id')
        ->join('categorie_dossiers', 'dossiers.categorie_dossier_id', '=', 'categorie_dossiers.id')
        ->where('dossiers.date_archivage', '<>', null)
            ->select('documents.designation', 'documents.created_at', 'clients.nom', 'clients.prenom', 'dossiers.description',
             'categorie_dossiers.libelle', 'duree_conservation',)
            ->get();

        // dd($archives);

        return view("pages.dossiers.archives",compact('archives'));
    }


}
