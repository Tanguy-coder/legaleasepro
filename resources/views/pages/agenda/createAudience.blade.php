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
        <h6 class="c-grey-900">Audience de M/Mme : {{ $client->nom }} {{ $client->prenom }}</h6>
        <div class="mT-30">
            <form method="Post" action="{{ route('audience.store') }}" enctype="multipart/form-data" id="needs-validation" novalidate>
                @csrf
                <div class="row">
                    <div class="mb-3 col-md-6">
                        <label class="form-label" for="date">Date</label>
                        <input type="date" class="form-control" required name="date" id="date" placeholder="date" >
                        <div class="invalid-feedback">
                            veuillez renseigner la date
                        </div>
                    </div>
                    <input type="hidden" name="rdv_id" value="{{  $rdv->id }}"/>
                    <div class="mb-3 col-md-3">
                        <label class="form-label" for="heure_debut">heure début</label>
                        <input type="time" class="form-control" required name="heure_debut" id="heure_debut" placeholder="heure_debut">
                        <div class="invalid-feedback">
                            veuillez renseigner heure début
                        </div>
                    </div>
                    <div class="mb-3 col-md-3">
                        <label class="form-label" for="heure_fin">heure fin</label>
                        <input type="time" class="form-control" required name="heure_fin" id="heure_fin"
                            placeholder="heure_fin">
                        <div class="invalid-feedback">
                            veuillez renseigner heure fin
                        </div>
                    </div>
                    <input type="hidden" name="client_id" value="{{ $client->id }}">
                    <input type="hidden" name="rdv_id" value="{{ $rdv->id }}">
                </div>
                <div class="row">
                    <div class="mb-3 col-md-12">
                        <label class="form-label" for="resume">Résumé</label>
                        <textarea id="div_editor1"  name="resume" class="form-control" id="" cols="10" rows="3" required></textarea>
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
@endsection
