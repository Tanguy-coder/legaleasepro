@extends('layouts.base')

@section('title')
    Liste des Traitements
@endsection

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="bgc-white bd bdrs-3 p-20 mB-20">
                    <h4 class="c-grey-900 mB-20">Liste des traitements</h4>
                    <p class="text-center">
                        <a href="{{ route('traitement.create',1) }}" class="btn btn-primary btn-sm me-1"
                            data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="Rediger un model">
                            Rediger un model
                        </a>
                        <a href="{{ route('traitement.create',2) }}" class="btn btn-secondary btn-sm me-1"
                            data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="Télecharger une preuve">
                            Télecharger une preuve
                        </a>
                        <a href="{{ route('traitement.create',3) }}" class="btn btn-warning text-black btn-sm me-1"
                            data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="Rediger un constat">
                             Rediger un constat
                        </a>
                    </p>
                    <hr>
                    <table id="example" class="table table-striped" style="width:100%">
                        <thead class="table-dark">
                            <tr class="text-center">
                                <th scope="col">LIBELLE</th>
                                <th scope="col">RESUME</th>
                                <th scope="col">TYPE</th>
                                <th scope="col">DETAILS</th>
                                <th scope="col">ACTION</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($data as $item)
                                <tr>
                                    <td>{{ $item->libelle }}</td>
                                    <td>{{ $item->resume }}</td>
                                    <td>{{ $item->type }}</td>
                                    <td>
                                        <a href="" class="btn btn-light btn-sm me-1"
                                            data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="Voir les versions"><i
                                                class="link-icon fa fa-eye-slash text-success"></i>
                                        </a></td>
                                    <td>{{ $item->dossier->client->prenom }}</td>
                                    <td>
                                        <a href="" class="btn btn-light btn-sm me-1"
                                            data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="Voir les versions"><i
                                                class="link-icon fa fa-trush text-danger"></i>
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
