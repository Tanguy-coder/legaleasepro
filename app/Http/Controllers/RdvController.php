<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Rdv;
use Illuminate\Http\Request;

class RdvController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $rdvs = Rdv::orderBy('date', 'DESC')->get();

        return view('pages.agenda.rdvs', compact('rdvs'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Client $client)
    {
        return view('pages.agenda.createRdv', compact('client'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // dd($request->all());
        Rdv::create([
            "date" => $request->date,
            "user_id" => auth()->user()->id,
            "objet" => $request->objet,
            "client_id" => $request->client_id,
            "commentaire" => $request->commentaire,
        ]);

        return redirect()->route('rdvs.index')->with('success','rendez-vous programmé avec succès');
    }

    public function calendrier()
    {
        $rdvs = Rdv::with('client')->where('deja',0)->orderBy('date', 'DESC')->get();
        return view('pages.agenda.calendrier', compact('rdvs'));
    }



    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Rdv $rdv)
    {
        // dd('ok');
        $rdv->delete();

        return redirect()->route('rdvs.index')->with('delete', 'Rendez-vous annulé avec succès');
    }
}
