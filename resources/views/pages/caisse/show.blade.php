@extends('layouts.base')

@section('title')
Détails des règlements
@endsection

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="bgc-white bd bdrs-3 p-20 mB-20">
                <h4 class="c-grey-900 mB-20">Détails des règlements de {{ $client->nom .' '.$client->prenom }}</h4>

                <table id="example" class="table table-striped" style="width:100%">
                    <thead class="table-dark">
                        <tr class="text-center">
                            <th scope="col">libelle</th>
                            <th scope="col">Montant</th>
                            <th scope="col">Mode de règlement</th>
                            <th scope="col">Date du règlement</th>
                            <th scope="col">Dossier</th>
                            {{-- <th scope="col">DETAILS</th> --}}
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($reglements as $reglement)
                        <tr>
                            <td>{{ $reglement->procedure }}</td>
                            <td>{{number_format($reglement->montant,0 ,'.', ' ')}} XOF</td>
                            <td>{{ type($reglement->type) }}</td>
                            <td>{{ $reglement->date_reglement }}</td>
                            <td>{{ $reglement->libelle }}</td>
                            {{-- <td>{{number_format($client->dossiers->sum('reste'),0 ,'.', ' ')}} XOF</td> --}}

                            {{-- <td>
                                <a href="{{ route('reglements.show',$client->id) }}" class="btn btn-light btn-sm me-1"
                                    data-bs-toggle="tooltip" data-bs-placement="bottom"
                                    data-bs-title="Voir les details"><i class="fa fa-eye text-success"
                                        aria-hidden="true"></i>
                                </a>
                            </td> --}}
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
