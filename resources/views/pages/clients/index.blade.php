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
                                <a href="" title="Voire" class="btn btn-light btn-sm"> <i class="c-green-900 ti-eye"></i> </a>
                                <a href="" title="Éditer" class="btn btn-light btn-sm"> <i class="c-blue-900 ti-pencil"></i> </a>
                                <a href="{{ route('rdv.create',$client->id) }}" title="Fixer un rendez vous" class="btn btn-light btn-sm"> <i class="c-purple-900 ti-calendar"></i>
                                </a>
                                <a href="" title="Créer un dossier" class="btn btn-light btn-sm"> <i class="c-orange-900 ti-folder"></i> </a>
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
