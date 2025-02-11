<?php

namespace App\Http\Controllers;

use App\Models\Renvoie;
use Illuminate\Http\Request;

class RenvoieController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $renvoies = Renvoie::orderByDesc('created_at')->get();
        return view('pages.renvoie.index', compact('renvoies'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $store = Renvoie::create([
            'dossier_id' => $request->dossier_id,
            'user_id' => auth()->user()->id,
            'date_renvoie' => $request->date_renvoie,
            'heure_renvoie' => $request->heure_renvoie,
            'commentaire' => $request->commentaire,
            'dossier_id' => $request->dossier_id,
        ]);

        return redirect()->route('renvoie.index')->with('success','Renvoie enrégistré avec succès');
    }

    /**
     * Display the specified resource.
     */
    public function show(Renvoie $renvoie)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Renvoie $renvoie)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Renvoie $renvoie)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Renvoie $renvoie)
    {
        //
    }
}
