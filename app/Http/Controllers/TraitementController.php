<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Document;
use App\Models\Dossier;
use App\Models\Traitement;
use App\Models\Version;
use Illuminate\Http\Request;

class TraitementController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = Traitement::all();
        return view('pages.traitements.index',compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create($type, Dossier $dossier, $rang, Traitement $traitement)
    {
        $data = $traitement;
        return view('pages.traitements.create', compact('type','data','rang','dossier'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request){
        // dd($request->all());

        //Mise à jour de l'étape du dossier
        $dossier = Dossier::findOrFail($request->dossier_id);
        if ($dossier->etape <= $request->rang) {
            $dossier->etape = $request->rang;
            $dossier->save();
        }

        //Création du document de base
        $document = new Document();
        $document->designation =  $request->libelle;
        $document->dossier_id = $dossier->id;
        $document->save();

        //Récupération Du client pour classer les preuves des traitement de son dossier

        $client = Client::findOrFail($dossier->client_id);
        $client_folder = strtolower($client->nom) . '' . strtolower($client->prenom);

        //Configuration du message en fonction du traitement
        $message = "";

        $type = $request->type;
        $type == 1 ? $message = 'Model de ' : ($type == 2 ? $message = 'Preuve de ' : $message = 'Acte de ');


        // dd($dossier);
        $traitement = Traitement::whereId($request->data)->first();

        // dd($traitement);
        $store='';
        $url = '';
        $filename = str_replace(' ', '-', strtolower($request->libelle));
        //Si c'est une image
        if (!!$request->file) {

            $ext = $request->file('file')->getClientOriginalExtension();
            $url = 'preuve.' . $ext;
        }
            $store = $traitement->update([
                "libelle" => $request->libelle,
                "resume"=>$request->resume,
                "type"=>$request->type,
                "preuve"=>$url,
                "model_constat" => $request->text
            ]);

            $version = Version::create([
                'code' => 1,
                'message' => $message.$request->libelle,
                'repertoire' => 'Traitements/'.$client_folder.'/' . $filename . '/',
                'user_id' =>  auth()->user()->id,
                'contenu' =>$request->text,
                'file_name' =>$url,
                'document_id' => $document->id,
            ]);


        if ((!!$request->file ) && !!$store) {
            $request->file->storeAs('Traitements/'.$client_folder.'/' . $filename, $url, 'public');
        }
        return redirect()->route('dossiers.show', $dossier->id)->with('success', 'Traitement Enrégistré avec succès');
    }

    /**
     * Display the specified resource.
     */
    public function show(Traitement $item)
    {
        return view('pages.traitements.show',compact('item'));
    }

    public function acte(Version $version)
    {
        return view('pages.traitements.acte', compact('version'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Traitement $id)
    {
        $id->delete();
        return back()->with('success', 'Traitement supprimé avec succès');

    }
}
