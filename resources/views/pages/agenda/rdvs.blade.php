@extends('layouts.base')

@section('title')
 RDVS
@endsection

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="bgc-white bd bdrs-3 p-20 mB-20">
                <h4 class="c-grey-900 mB-20 text-center">Rendez-vous programmés</h4>
                <table id="example" class="table table-striped" style="width:100%">
                    <thead class="table-dark">
                        <tr>
                            <th scope="col">Client</th>
                            <th scope="col">Membre</th>
                            <th scope="col">Objet</th>
                            <th scope="col">Date</th>
                            <th scope="col">Commentaire</th>
                            <th scope="col">Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($rdvs as $rdv)
                        <tr>
                            <td>{{ $rdv->client->nom .' '.$rdv->client->nom}}</td>
                            <td>{{ $rdv->user_id }}</td>
                            <td>{{ $rdv->objet }}</td>
                            <td>{{ $rdv->date }}</td>
                            <td>{{ $rdv->commentaire }}</td>
                            <td>
                                <a href="" title="Voire" class="btn btn-light btn-sm"> <i
                                        class="c-green-900 ti-eye"></i> </a>
                                <a href="" title="Éditer" class="btn btn-light btn-sm"> <i
                                        class="c-blue-900 ti-pencil"></i> </a>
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
