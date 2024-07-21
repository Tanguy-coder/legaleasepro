<?php

namespace App\Http\Controllers;

use App\Models\Acteur;
use App\Models\Nationalite;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ActeurController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create($dossier)
    {
        $datas = Nationalite::orderBy('nom', 'ASC')->get();
        return view('pages.acteurs.create', compact('datas','dossier'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // dd($request->all());
        $request->validate([
            'nom' => 'required|string',
            'prenom' => 'required|string',
        ]);
        if ($request->file != null) {
            $filename = strtolower($request->nom) . '' . strtolower($request->prenom);
            $ext = $request->file('file')->getClientOriginalExtension();
            $url = 'Documents/' . $filename . '/carte.' . $ext;
        } else {
            $url = "";
        }
        $store = Acteur::create(
            [
                'nom' => $request->nom,
                'prenom' => $request->prenom,
                'nationalite_id' => $request->nationalite,
                'numCarte' => $request->cni,
                'telephone' => $request->telephone,
                'profession' => $request->profession,
                'email' => $request->email,
                'adresse' => $request->adresse,
                'urlCarte' => $url
            ]
        );

        if ($store) {
            DB::table('acteur_dossier')->insert([
                'dossier_id' => $request->dossier_id,
                'acteur_id' => $store->id,
                'role' => $request->role]);
        }

        if (($request->file != null) && $store) {

            $fichier = $request->file->storeAs('Documents/' . $filename, 'carte.' . $ext, 'public');
        }
        return redirect()->route('dossiers.show',$request->dossier_id)->with('success', 'Acteur Enrégistré avec succès');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
