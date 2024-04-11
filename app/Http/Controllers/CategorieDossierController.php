<?php

namespace App\Http\Controllers;

use App\Models\CategorieDossier;
use Illuminate\Http\Request;

class CategorieDossierController extends Controller
{
    public function index()
    {
        $categories = CategorieDossier::all();
        return view('pages.categories.index', compact("categories"));
    }

    public function store(Request $request)
    {
        request()->validate([
            "libelle" => ["required", "min:3"],
        ]);
        $categorie = new CategorieDossier();
        $categorie->libelle = $request->libelle;
        $categorie->duree_conservation = $request->duree_conservation;
        $categorie->save();

        return back();
    }
}
