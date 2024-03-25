<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Document;
use App\Models\Dossier;
use App\Models\Version;
use Illuminate\Http\Request;

class DocumentController extends Controller
{

    public function index(Document $document)
    {

        $versions = $document->versions;

        return view('pages.documents.index', compact('document','versions'));

    }
    public function store(Request $request)
    {

        $client = Client::findOrFail($request->client_id);
        $dossier_id = $request->dossier_id;
        // dd($client);
        $filename = strtolower($client->nom) . '' . strtolower($client->prenom);
        $ext = $request->file('file')->getClientOriginalExtension();
        $url = 'Documents/' . $filename . '/' . $request->designation . '.' . $ext;
        $verif = Document::where('designation', $request->designation)->where('dossier_id', '=', $dossier_id)->get();
        if ($verif->isNotEmpty()) {
            return redirect()->route('dossiers.show',$dossier_id)->with('warning','Ce fichier existe déjà');
        } else {
            $document = Document::create([
                'designation' => $request->designation,
                'dossier_id' => $dossier_id,
            ]);

            $document_id = $document->id;

            // $user_id = User::whereName($request->user)->first()->id;
            $store = Version::create([
                'code' => 1,
                'repertoire' => 'Documents/' . $filename . '/',
                'file_name' => $request->designation . '.' . $ext,
                'message' => "Document d'origine",
                'user_id' => 1,//Utiliser l'id de user connecté auth()->user()->id
                'document_id' => $document_id
            ]);
        }
        if ($store) {
            $fichier = $request->file->storeAs('Documents/' . $filename, $request->designation . '.' . $ext, 'public');
            return redirect()->route('dossiers.show',$dossier_id)->with('success','Document créé avec succès');

        }
    }

    public function download(Version $version)
    {
        $filePath = public_path('storage/'.$version->repertoire.'/'.$version->file_name);
        return response()->download($filePath);
    }

      public function recherche()
      {
        $data = Document::all();

        return view("pages.documents.recherche",compact('data'));
    }
}
