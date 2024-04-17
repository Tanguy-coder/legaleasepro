@extends('layouts.base')

@section('title')
 RDVS
@endsection

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="bgc-white bd bdrs-3 p-20 mB-20">
                <h4 class="c-grey-900 mB-20">Rendez-vous programmés</h4>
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
                        @foreach ($rdvs as  $rdv)
                        <tr>
                            <td>{{ $rdv->client->nom .' '.$rdv->client->nom}}</td>
                            <td>{{ $rdv->user->name }}</td>
                            <td>{{ $rdv->objet }}</td>
                            <td>{{ $rdv->date }}</td>
                            <td>{{ $rdv->commentaire }}</td>
                            <td class="d-flex justify-content-center align-items-center">
                                @if ($rdv->deja == 0)
                                <a href="{{ route('audience.create',[$rdv->client->id,$rdv->id]) }}" class="btn btn-light btn-sm me-1"
                                    data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="Entretien"><i class="fa fa-gavel text-primary"
                                        aria-hidden="true"></i></a>

                                <form action="{{ route('rdvs.destroy',$rdv->id) }}" method="post">
                                    @method('DELETE')
                                    @csrf
                                    <button class="btn btn-light btn-sm ms-1" data-bs-toggle="tooltip" data-bs-placement="bottom"
                                        data-bs-title="Supprimer"><i class="fa fa-trash text-danger"></i></button>
                                </form>
                                @else
                                Déjà
                                @endif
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
