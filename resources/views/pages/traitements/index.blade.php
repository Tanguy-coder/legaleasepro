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
                    
                    <table id="example" class="table table-striped" style="width:100%">
                        <thead class="table-dark">
                            <tr class="text-center">
                                <th scope="col">#</th>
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
                                    <td>traitement-{{ $item->id }}</td>

                                    <td>{{ $item->libelle }}</td>
                                    <td>{{ $item->resume }}</td>
                                    <td>
                                        @if ($item->type == 1)
                                            Model
                                        @endif
                                        @if ($item->type == 2)
                                            Preuve
                                        @endif
                                        @if ($item->type == 3)
                                            Constat
                                        @endif

                                    </td>
                                    <td>
                                        <a href="{{ route('traitement.show',$item->id) }}" class="btn btn-light btn-sm me-1"
                                            data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="Voir les details"><i
                                                class="link-icon fa fa-eye-slash text-success"></i>
                                        </a>
                                    </td>
                                    <td>
                                        <a href="{{ route('traitement.delete',$item->id) }}" class="btn btn-light btn-sm me-1"
                                            data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="supprimer ce traitement"><i
                                                class="link-icon fa fa-trash text-danger"></i>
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
