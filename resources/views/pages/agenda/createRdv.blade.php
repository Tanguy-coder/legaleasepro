@extends('layouts.base')

@section('title')
Nouveau RDV
@endsection

@section('content')
<div class="masonry-item col-md-12">
    <div class="bgc-white p-20 bd">
        <h6 class="c-grey-900">Rendez-vous de M/Mme : {{ $client->nom }} {{ $client->prenom }}</h6>
        <div class="mT-30">
            <form method="Post" action="{{ route('rdvs.store') }}" enctype="multipart/form-data">
                @csrf
                <div class="row">
                    <div class="mb-3 col-md-6">
                        <label class="form-label" for="objet">Objet</label>
                        <input type="text" class="form-control" required name="objet" id="objet" placeholder="Objet">
                    </div>
                    <div class="mb-3 col-md-6">
                        <label class="form-label" for="date">Date du rendez-vous</label>
                        <input type="date" class="form-control" required name="date" id="date" placeholder="date">
                    </div>
                    <input type="hidden" name="client_id" value="{{ $client->id }}">
                </div>
                <div class="row">
                    <div class="mb-3 col-md-12">
                        <label class="form-label" for="Commentaire">Commentaire</label>
                        <textarea name="commentaire" class="form-control" id="" cols="10" rows="3" required></textarea>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary btn-color float-end"> <i class=" ti-save"></i>
                    Enrégistrer</button>
            </form>
        </div>
    </div>
</div>
@endsection
