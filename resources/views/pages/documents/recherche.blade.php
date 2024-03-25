@extends('layouts.base')

@section('title')
    Liste des documents
@endsection

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="bgc-white bd bdrs-3 p-20 mB-20">
                    <h4 class="c-grey-900 mB-20">Liste des documents</h4>
                    <table id="example" class="table table-striped" style="width:100%">
                        <thead class="table-dark">
                            <tr>
                                <th scope="col">DESIGNATION</th>
                                <th scope="col">DATE DE TELECHARGEMENT</th>
                                <th scope="col">CATEGORIE</th>
                                <th scope="col">NOM</th>
                                <th scope="col">PRENOM</th>
                                <th scope="col">EMPLACEMENT</th>
                                <th scope="col">Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($data as $item)
                                <tr>
                                    <td>{{ $item->designation }}</td>
                                    <td>{{ Carbon\Carbon::parse($item->created_at)->format('d M, Y à H:i') }}</td>
                                    <td>{{ $item->dossier->categorieDossier->libelle }}</td>
                                    <td>{{ $item->dossier->client->nom }}</td>
                                    <td>{{ $item->dossier->client->prenom }}</td>
                                    <td class="text-uppercase">{{ $item->dossier->categorieDossier->libelle }}-00{{ $item->dossier->id }}</td>
                                    <td>
                                        <a href="{{ route('documents', $item) }}" class="btn btn-light btn-sm me-1"
                                            data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="Voir les versions"><i
                                                class="link-icon fa fa-eye-slash text-success"></i>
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
