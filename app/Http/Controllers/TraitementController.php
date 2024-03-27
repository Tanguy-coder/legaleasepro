<?php

namespace App\Http\Controllers;

use App\Models\Traitement;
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
    public function create($type)
    {
        return view('pages.traitements.create', compact('type'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request){
        $store='';
        if (!!$request->file) {
            $filename = strtolower($request->libelle);
            $ext = $request->file('file')->getClientOriginalExtension();
            $url = 'Traiements/' . $filename . '/preuve.' . $ext;
        }
        if ($request->type==2) {
            $store = Traitement::create([
                "libelle" => $request->libelle,
                "resume"=>$request->resume,
                "type"=>$request->type,
                "preuve"=>$url
            ]);
        }else{
            $store = Traitement::create([
                "libelle" => $request->libelle,
                "resume" => $request->resume,
                "type" => $request->type,
                "model_constat" => $request->text
            ]);
        }

        if ((!!$request->file ) && !!$store) {
            $request->file->storeAs('Traitements/' . $filename, 'preuve.' . $ext, 'public');
        }
        return back()->with('success', 'Traitement Enrégistré avec succès');
    }

    /**
     * Display the specified resource.
     */
    public function show(Traitement $item)
    {
        return view('pages.traitements.show',compact('item'));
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
    public function destroy(Traitement $id)
    {
        $id->delete();
        return back()->with('success', 'Traitement supprimé avec succès');

    }
}
