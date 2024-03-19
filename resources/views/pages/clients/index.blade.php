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
                <table id="example" class="table table-striped table-bordered" cellspacing="0" width="100%">
                    <thead>
                        <tr>
                            <th>Nom</th>
                            <th>Prénoms</th>
                            <th>Téléphone</th>
                            <th>Profession</th>
                            <th>CNI/Passeport</th>
                            <th>Action</th>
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
                                <a href="" title="Voire" class="btn btn-light btn-lg"> <i class="c-green-900 ti-eye"></i> </a>
                                <a href="" title="Éditer" class="btn btn-light btn-lg"> <i class="c-blue-900 ti-pencil"></i> </a>
                                <a href="{{ route('rdv.create',$client->id) }}" title="Fixer un rendez vous" class="btn btn-light btn-lg"> <i class="c-purple-900 ti-calendar"></i>
                                </a>
                                <a href="" title="Créer un dossier" class="btn btn-light btn-lg"> <i class="c-orange-900 ti-folder"></i> </a>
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
