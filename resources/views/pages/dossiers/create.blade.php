@extends('layouts.base')

@section('title')
Nouvel entretien
@endsection

@section('extra-css')
<link rel="stylesheet" href="{{ asset('richtexteditor/rte_theme_default.css') }}">
@endsection

@section('content')
<div class="masonry-item col-md-12">
    <div class="bgc-white p-20 bd">
        <h6 class="c-grey-900">Créer le dossier de M/Mme : {{ $client->nom }} {{ $client->prenom }}</h6>
        <div class="mT-30">
            <form method="Post" action="{{ route('audience.store') }}" enctype="multipart/form-data"
                id="needs-validation" novalidate>
                @csrf
                <div class="row">
                    <div class="mb-3 col-md-6">
                        <label class="form-label" for="date">Catégorie Dossier</label>
                       <select id="nationalite" class="form-control" required name="nationalite">
                            <option selected></option>
                            @foreach ($datas as $categorie)
                            <option value="{{ $categorie->id }}">{{ $categorie->libelle }}</option>
                            @endforeach
                        </select>
                        <div class="invalid-feedback">
                            veuillez renseigner la catégorie
                        </div>
                    </div>
                    <div class="mb-3 col-md-3">
                        <label class="form-label" for="montant">Montant à payer</label>
                        <input type="number" class="form-control" required name="montant" id="montant"
                            placeholder="montant">
                        <div class="invalid-feedback">
                            veuillez renseigner le montant
                        </div>
                    </div>
                    <div class="mb-3 col-md-3">
                        <label class="form-label" for="echeance">Échéance de règlement</label>
                        <input type="date" class="form-control" required name="echeance" id="echeance"
                            placeholder="echeance">
                        <div class="invalid-feedback">
                            veuillez renseigner l'échéance
                        </div>
                    </div>
                    <input type="hidden" name="client_id" value="{{ $client->id }}">
                </div>
                <div class="row">
                    <div class="mb-3 col-md-12">
                        <label class="form-label" for="description">Description</label>
                        <textarea id="div_editor1" name="description" class="form-control" id="" cols="10" rows="3"
                            required></textarea>
                    </div>
                </div>

                <svg xmlns="http://www.w3.org/2000/svg" x="0px" y="0px" width="100" height="100" viewBox="0 0 48 48">
                    <path fill="#FFA000" d="M40,12H22l-4-4H8c-2.2,0-4,1.8-4,4v8h40v-4C44,13.8,42.2,12,40,12z"></path>
                    <path fill="#FFCA28" d="M40,12H8c-2.2,0-4,1.8-4,4v20c0,2.2,1.8,4,4,4h32c2.2,0,4-1.8,4-4V16C44,13.8,42.2,12,40,12z">
                    </path>
                </svg>

                <button type="submit" class="btn btn-primary btn-color float-end"> <i class=" ti-save"></i>
                    Enrégistrer</button>
            </form>
        </div>
    </div>
</div>
@endsection



@section('extra-js')
<script src="{{ asset('richtexteditor/rte.js') }}"></script>
<script src="{{ asset('richtexteditor/all_plugins.js') }}"></script>
<script>
    var editor1cfg = {}
	editor1cfg.toolbar = "basic";
	var editor1 = new RichTextEditor("#div_editor1", editor1cfg);
</script>
@endsection
