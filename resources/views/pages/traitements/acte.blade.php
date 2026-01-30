@extends('layouts.base')

@section('titles')
Acte
@endsection

@section('extra-css')
<link rel="stylesheet" href="{{ asset('richtexteditor/rte_theme_default.css') }}">
@endsection

@section('content')
<div class="col-lg-12 animated fadeInDown">
    <div class="card-header">
        <h6 class="text-center text-primary"> {{ $version->message }}</h6>
    </div>

    <div class="col-lg-12">
        <textarea id="div_editor1" name="text" class="form-control" id="" cols="10" rows="3">
            {{ $version->contenu }}
        </textarea>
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
