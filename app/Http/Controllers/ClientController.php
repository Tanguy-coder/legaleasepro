<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Nationalite;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ClientController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $clients = Client::all();

        return view('pages.clients.index', compact('clients'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $datas = Nationalite::orderBy('nom', 'ASC')->get();

        return view('pages.clients.create', compact('datas'));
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
        $store = Client::create(
            [
                'nom' => $request->nom,
                'prenom' => $request->prenom,
                'nationalite_id' => $request->nationalite,
                'numCarte' => $request->cni,
                'contact' => $request->telephone,
                'profession' => $request->profession,
                'email' => $request->email,
                'adresse' => $request->adresse,
                'urlCarte' => $url
            ]
        );
        if (($request->file != null) && $store) {
            $fichier = $request->file->storeAs('Documents/' . $filename, 'carte.' . $ext, 'public');
        }
        return redirect()->route('clients.index')->with('success', 'Client Enrégistré avec succès');
    }

    /**
     * Display the specified resource.
     */
    public function show(Client $client)
    {
        return view('pages.clients.show',compact('client'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Client $client)
    {
        $data = Nationalite::orderBy('nom', 'ASC')->get();

        return view('pages.clients.edit', compact('client', 'data'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Client $client)
    {
        // dd('ok');
        if (!!$request->file) {
            if (!!$client->url_carte) {
                Storage::delete($client->url_carte);
            }

            $filename = strtolower($request->nom) . '' . strtolower($request->prenom);
            $ext = $request->file('file')->getClientOriginalExtension();
            $url = 'Documents/' . $filename . '/carte.' . $ext;
        } else {
            $url = $client->url_carte;
        }


        $store = $client->update(
            [
                'nom' => $request->nom,
                'prenom' => $request->prenom,
                'nationalite_id' => $request->nationalite,
                'numCarte' => $request->cni,
                'contact' => $request->telephone,
                'profession' => $request->profession,
                'email' => $request->email,
                'adresse' => $request->adresse,
                'urlCarte' => $url
            ]
        );

        if ((!!$request->file) && !!$store) {
            $fichier = $request->file->storeAs('Documents/' . $filename, 'carte.' . $ext, 'public');
        }
        return redirect()->route('clients.index')->with('success', 'Information Modifié avec succès');
    }

    public function download(Client $client)
    {
        $filePath = public_path('storage/'.$client->urlCarte);
        return response()->download($filePath);
        // return Storage::download($filePath);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
    }
}
