@extends('layouts.base')

@section('title')
Liste des clients
@endsection

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="bgc-white bd bdrs-3 p-20 mB-20">
                <h4 class="c-grey-900 mB-20">Liste des clients</h4>
                <table id="example" class="table table-striped" style="width:100%">
                    <thead class="table-dark">
                        <tr>
                            <th scope="col">Nom</th>
                            <th scope="col">Prénoms</th>
                            <th scope="col">Téléphone</th>
                            <th scope="col">Profession</th>
                            <th scope="col">CNI/Passeport</th>
                            <th scope="col">Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($clients as $client)
                        <tr>
                            <td>{{ $client->nom }}</td>
                            <td>{{ $client->prenom }}</td>
                            <td>{{ $client->contact }}</td>
                            <td>{{ $client->profession }}</td>
                            <td>{{ $client->numCarte }}</td>
                            <td>
                                <a href="{{ route('clients.show',$client->id) }}" class="btn btn-light btn-sm me-1" data-bs-toggle="tooltip"
                                    data-bs-placement="bottom" data-bs-title="Voire"><i class="link-icon fa fa-eye text-success"></i></a>
                                <a href="{{ route('clients.edit',$client->id) }}" class="btn btn-light btn-sm me-1" data-bs-toggle="tooltip"
                                    data-bs-placement="bottom" data-bs-title="Editer"><i class="link-icon fa fa-pencil text-primary"></i></a>
                                <a href="{{ route('rdv.create',$client->id) }}" class="btn btn-light btn-sm me-1" data-bs-toggle="tooltip"
                                    data-bs-placement="bottom" data-bs-title="Programmer RDV"><i class="link-icon fa fa-calendar text-info"></i></a>
                                <a href="{{ route('dossiers.create',$client->id) }}" class="btn btn-light btn-sm me-1" data-bs-toggle="tooltip" data-bs-placement="bottom"
                                    data-bs-title=" Créer un Dossier"><i class="link-icon fa fa-folder text-warning"></i></a>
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
