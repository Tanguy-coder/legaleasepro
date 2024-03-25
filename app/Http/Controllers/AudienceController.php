<?php

namespace App\Http\Controllers;

use App\Http\Resources\AudienceResource;
use App\Models\Audience;
use App\Models\Client;
use App\Models\Rdv;
use Illuminate\Http\Request;

class AudienceController extends Controller
{
    public function index()
    {
        $datas = Client::whereHas('audiences')->with('audiences')->get();
        // dd($datas);

        return view('pages.agenda.audiences',compact('datas'));
    }
    public function create(Client $client, Rdv $rdv )
    {
        return view('pages.agenda.createAudience', compact('client','rdv'));
    }

    public function store(Request $request)
    {
        // dd($request->all());

        Audience::create([
            "date" => $request->date,
            // "user_id" => 1,//auth()->user()->id,
            "heure_debut" => $request->heure_debut,
            "heure_fin" => $request->heure_fin,
            "client_id" => $request->client_id,
            "resume" => $request->resume,
        ]);

        Rdv::whereId($request->rdv_id)->update(["deja"=>1]);

        return redirect()->route('audiences.index')->with('success','Audience  ajoutée avec succès');
    }

    public function fetch($client_id)
    {
        $datas = Audience::where('client_id',$client_id)->orderBy('created_at', 'desc')->get();

        // dd(AudienceResource::collection($datas));
        return response()->json(AudienceResource::collection($datas));
    }

    public function search(Request $request)
    {
        $search = $request->input('search');
        $clients = Client::whereAny(['nom', 'prenom', 'contact'], 'like', "%$search%")->whereHas('audiences')->get();

        return response()->json($clients);
    }
}
