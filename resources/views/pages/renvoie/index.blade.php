@extends('layouts.base')

@section('title')
Liste des renvois
@endsection

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="bgc-white bd bdrs-3 p-20 mB-20">
                <h4 class="c-grey-900 mB-20">Liste des renvois de dossiers</h4>
                <table id="example" class="table table-striped" style="width:100%">
                    <thead class="table-dark">
                        <tr>
                            <th scope="col">Dossier</th>
                            <th scope="col">Date</th>
                            <th scope="col">Commentaire</th>
                            <th scope="col">Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($renvoies as $renvoie)
                        <tr>
                            <td>{{ $renvoie->dossier->libelle }}</td>
                            <td>{{ $renvoie->date_renvoie.' à '.$renvoie->heure_renvoie }}</td>
                            <td>{{ $renvoie->commentaire }}</td>
                            <td>
                                {{-- <a href="{{ route('renvoie.show',$renvoie->id) }}" class="btn btn-light btn-sm me-1" data-bs-toggle="tooltip"
                                    data-bs-placement="bottom" data-bs-title="Voire"><i class="link-icon fa fa-eye text-success"></i></a>
                                <a href="{{ route('renvoie.edit',$renvoie->id) }}" class="btn btn-light btn-sm me-1" data-bs-toggle="tooltip"
                                    data-bs-placement="bottom" data-bs-title="Editer"><i class="link-icon fa fa-pencil text-primary"></i></a> --}}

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
