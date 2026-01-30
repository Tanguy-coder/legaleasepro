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
            <form method="Post" action="{{ route('dossiers.store') }}" enctype="multipart/form-data"
                id="needs-validation" novalidate>
                @csrf
                <div class="row">

                    <div class="mb-3 col-md-3">
                        <label class="form-label" for="montant">Libelle</label>
                        <input type="text" class="form-control" required name="libelle" id="libelle"
                            placeholder="Nom du dossier">
                        <div class="invalid-feedback">
                            veuillez renseigner le libelle
                        </div>
                    </div>

                    <div class="mb-3 col-md-3">
                        <label class="form-label" for="date">Catégorie Dossier</label>
                       <select id="categorie_id" class="form-control" required name="categorie_id">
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
                        <input type="number" class="form-control"  name="montant" id="montant"
                            placeholder="montant">
                        <div class="invalid-feedback">
                            veuillez renseigner le montant
                        </div>
                    </div>

                    <div class="mb-3 col-md-3">
                        <label class="form-label" for="echeance">Échéance de règlement</label>
                        <input type="date" class="form-control"  name="echeance" id="echeance"
                            placeholder="echeance">
                        <div class="invalid-feedback">
                            veuillez renseigner l'échéance
                        </div>
                    </div>
                    <input type="hidden" name="client_id" value="{{ $client->id }}">
                </div>
                <div class="row">
                    <div class="mb-3 col-md-3">
                        <label class="form-label" for="montant">Maître en charge</label>
                        <input type="text" class="form-control" name="en_charge" id="libelle"
                            placeholder="Maître en charge">
                        <div class="invalid-feedback">
                            veuillez renseigner le maître en charge
                        </div>
                    </div>
                    <div class="mb-3 col-md-3">
                        <label class="form-label" for="echeance">Date d'entrée</label>
                        <input type="date" class="form-control"  name="date_entree" id="echeance"
                            placeholder="echeance">
                        <div class="invalid-feedback">
                            veuillez renseigner l'échéance
                        </div>
                    </div>
                    <div class="mb-3 col-md-6">
                        <label class="form-label" for="description">Description</label>
                        <textarea id="div_edito" name="description" class="form-control" id="" cols="10" rows="3"
                            ></textarea>
                    </div>
                </div>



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

<script>
    // Example starter JavaScript for disabling form submissions if there are invalid fields
            (function() {
            'use strict';

            window.addEventListener('load', function() {
                var form = document.getElementById('needs-validation');
                form.addEventListener('submit', function(event) {
                if (form.checkValidity() === false) {
                    event.preventDefault();
                    event.stopPropagation();
                }
                form.classList.add('was-validated');
                }, false);
            }, false);
            })();
</script>
@endsection
