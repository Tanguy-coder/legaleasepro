@extends('layouts.base')

@section('title')
@if ($type == 1)
    Rédiger un model
@endif
@if ($type == 2)
    Télécharger une preuve
@endif
@if ($type == 3)
    Rédiger un constat
@endif
@endsection

@section('extra-css')
<link rel="stylesheet" href="{{ asset('richtexteditor/rte_theme_default.css') }}">
@endsection

@section('content')
<div class="masonry-item col-md-8 offset-2">
    <div class="bgc-white p-20 bd">
        <h6 class="c-grey-900">
            @if ($type == 1)
                Rédiger un model
            @endif
            @if ($type == 2)
                Télécharger une preuve
            @endif
            @if ($type == 3)
                Rédiger un constat
            @endif
        </h6>
        <div class="mT-30 mb-3">
            <form method="Post" action="{{ route('traitement.store') }}" enctype="multipart/form-data"
                id="needs-validation" novalidate>
                @csrf

                    <div class="mb-3 col">
                        <label class="form-label" for="Libelle">Libellé</label>
                        <input type="text" class="form-control" required name="libelle" id="libelle" value="{{ $data->libelle }}"
                            placeholder="libellé">
                        <div class="invalid-feedback">
                            veuillez renseigner le libellé
                        </div>
                    </div>
                    <input type="hidden" name="dossier_id" value="{{ $dossier->id }}">
                    <input type="hidden" name="rang" value="{{ $rang }}">
                    <div class="mb-3 col">
                        <label class="form-label" for="resumé">Résumé</label>
                        <input type="text" class="form-control" required name="resume" id="resume"
                            placeholder="résumé" value="{{ $data->resume }}">
                        <div class="invalid-feedback">
                            veuillez renseigner le résumé
                        </div>
                    </div>
                    <input type="hidden" name="type" value="{{ $type }}">
                    <input type="hidden" name="data" value="{{ $data->id }}">
                <div class="row">
                    @if ($type==2)
                        <div class="mb-3 col-md-12">
                            <label class="form-label" for="preuve">Charger une preuve</label>
                            <input type="file" required class="form-control" name="file" id="preuve" placeholder="preuve">
                        </div>
                    @else
                        <div class="mb-3 col-md-12">
                            <label class="form-label" for="text">
                                Rédiger un @if ($type==1) Model @endif @if ($type==3) Constat @endif
                            </label>
                            <textarea id="div_editor1" name="text" class="form-control" id="" cols="10" rows="3"
                                required></textarea>
                        </div>
                    @endif

                </div>
                <div class="footer">
                    <button type="submit" class=" btn btn-primary btn-color float-end"> <i class=" ti-save"></i>
                    Enrégistrer
                    </button>
                </div>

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
