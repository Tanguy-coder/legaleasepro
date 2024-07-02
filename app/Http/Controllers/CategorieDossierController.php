<?php

namespace App\Http\Controllers;

use App\Models\CategorieDossier;
use App\Models\CategorieTraitement;
use App\Models\Traitement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CategorieDossierController extends Controller
{
    public function index()
    {
        $categories = CategorieDossier::all();
        $traitements = Traitement::all();
        return view('pages.categories.index', compact("categories","traitements"));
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

    public function traitement(Request $request)
    {
        // dd($request->all());
        $traitement = new Traitement();
        $traitement->libelle = $request->libelle;
        $traitement->resume = $request->resume;
        $traitement->type = $request->options;
        $traitement->save();

        return back();
    }

    public function assigner(CategorieDossier $categorieDossier)
    {
        $traitements = Traitement::all();
        $assignes = DB::table('categorie_traitements')
        ->join('categorie_dossiers', 'categorie_traitements.categorie_dossier_id', '=', 'categorie_dossiers.id')
        ->join('traitements', 'categorie_traitements.traitement_id', '=', 'traitements.id')
        ->where('categorie_dossiers.id', '=', $categorieDossier->id)
            ->select('traitements.*', 'categorie_traitements.rang',)->orderBy('rang','ASC')
            ->get();

        // dd($assignes);
        return view('pages.categories.assigner',compact("categorieDossier","traitements","assignes"));
    }

    public function lier(Request $request)
    {
        // dd($request->all());
        $rangs = array_values(array_filter($request->rang));

        $traitements = array_keys(array_filter($request->rang));

        foreach ($traitements as $index => $traitementId) {
            $rang = $rangs[$index];

            // dd($rang);

            $existingCategorieTraitement = CategorieTraitement::where('categorie_dossier_id', $request->categorie_dossier_id)
                ->where(function ($query) use ($rang, $traitementId) {
                    $query->where('rang', $rang)->orWhere('traitement_id', $traitementId);
                })
                ->exists();

            // dd($existingCategorieTraitement);
            if (!$existingCategorieTraitement) {
                CategorieTraitement::create([
                    'categorie_dossier_id' => $request->categorie_dossier_id,
                    'traitement_id' => $traitementId,
                    'rang' => $rang
                ]);
            }
        }

        return redirect()->route('assigner', $request->categorie_dossier_id)->with('success','Traitement assigné avec succès');
    }

    public function update(Request $request, $id)
    {
        $categorie = CategorieDossier::find($id);
        $categorie->update([
            'libelle' => $request->libelle,
            'duree_conservation' => $request->duree_conservation
        ]);

        return back()->with('success','Catégorie mis à jour avec succès');
    }

    public function delete($id)
    {
        CategorieTraitement::where('traitement_id', $id)->delete();

        return back()->with('success', 'Supprimé avec succès');
    }
}
