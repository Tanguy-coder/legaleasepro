@extends('layouts.base')

@section('title')
    info d'un client
@endsection

@section('content')
    <div class="masonry-item col-md-8 offset-md-2 mt-5">
        <div class="bgc-white  bd shadow p-3 m-5 mt-3 bg-body rounded">
            <h5 class="c-grey-900 text-center"> Information du client {{ $client->nom }} {{ $client->prenom }}</h5>
            <div class="mT-30">
                <ul class="list-group list-group-flush h6">
                    <li class="list-group-item-action list-group-item d-flex justify-content-between align-items-center">
                        NOM ET PRENOM :
                        <span > {{ $client->nom }} {{ $client->prenom }}</span>
                    </li>
                    <li class="list-group-item-action list-group-item d-flex justify-content-between align-items-center">
                        NATIONALITE :
                        <span >{{ $client->nationalite->nom }}</span>
                    </li>
                    <li class="list-group-item-action list-group-item d-flex justify-content-between align-items-center">
                        CONTACT :
                        <span >{{ $client->contact }}</span>
                    </li>
                    <li class="list-group-item-action list-group-item d-flex justify-content-between align-items-center">
                        PROFESSION :
                        <span >{{ $client->profession }}</span>
                    </li>
                    <li class="list-group-item-action list-group-item d-flex justify-content-between align-items-center">
                        ADRESSE :
                        <span >{{ $client->adresse }}</span>
                    </li>
                    <li class="list-group-item-action list-group-item d-flex justify-content-between align-items-center">
                        NEMERO DE CARTE :
                        <span >{{ $client->numCarte }}</span>
                    </li>
                    <li class="list-group-item-action list-group-item d-flex justify-content-between align-items-center">
                        EMAIL :
                        <span >{{ $client->email }}</span>
                    </li>
                </ul>
                <hr>
                <p class="text-center">
                    <a class="btn btn-sm btn-secondary mb-2 {{!!$client->urlCarte?'':'disabled'}}" {{!$client->urlCarte?:'disabled'}} target="_blank" href="{{ asset('/storage/'.$client->urlCarte) }}" > <i class=" fa fa-eye" aria-hidden="true" ></i> voir la carte</a>

                    <a class="btn btn-sm btn-primary mb-2 {{!!$client->urlCarte?'':'disabled'}}" {{!$client->urlCarte?:'disabled'}} href="{{ route('clients.download',$client->id) }}"> <i class=" fa fa-download" aria-hidden="true" ></i> télécharger la carte</a>
                </p>
            </div>
        </div>
    </div>
@endsection
