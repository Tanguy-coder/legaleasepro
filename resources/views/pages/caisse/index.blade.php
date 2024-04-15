@extends('layouts.base')

@section('title')
Caisse
@endsection

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="bgc-white bd bdrs-3 p-20 mB-20">
                <h4 class="c-grey-900 mB-20">Caisse</h4>

                <table id="example" class="table table-striped" style="width:100%">
                    <thead class="table-dark">
                        <tr class="text-center">
                            <th scope="col">Nom & Prénom</th>
                            <th scope="col">Nbre dossiers</th>
                            <th scope="col">Montant dossiers</th>
                            <th scope="col">Reste à payer</th>
                            <th scope="col">DETAILS</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($clients as $client)
                        <tr>
                            <td>{{ $client->nom .' '.$client->prenom }}</td>
                            <td>{{ $client->dossiers->count() }}</td>
                            <td>{{number_format($client->dossiers->sum('montant'),0 ,'.', ' ')}} XOF</td>
                            <td>{{number_format($client->dossiers->sum('reste'),0 ,'.', ' ')}} XOF</td>

                            <td>
                                <a href="{{ route('reglements.show',$client->id) }}" class="btn btn-light btn-sm me-1"
                                    data-bs-toggle="tooltip" data-bs-placement="bottom"
                                    data-bs-title="Voir les règlements"><i class="fa fa-eye text-success" aria-hidden="true"></i>
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
