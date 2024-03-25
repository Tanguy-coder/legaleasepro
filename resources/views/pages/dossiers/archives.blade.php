@extends('layouts.base')

@section('title')
Recherche des documents
@endsection

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="bgc-white bd bdrs-3 p-20 mB-20">
                <h4 class="c-grey-900 mB-20">Archives</h4>
                <table id="example" class="table table-striped" style="width:100%">
                    <thead class="table-dark">
                        <tr>
                            <th scope="col">DESIGNATION</th>
                            <th scope="col">DATE DE TELECHARGEMENT</th>
                            <th scope="col">CATEGORIE</th>
                            <th scope="col">NOM</th>
                            <th scope="col">PRENOM</th>
                            <th scope="col">DUREE RESTANTE</th>
                            <th scope="col">CASIER</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($archives as $archive)
                        <tr>
                            <td>{{ $archive->designation }}</td>
                            <td>{{ Carbon\Carbon::parse($archive->created_at)->format('d M, Y à H:i') }}</td>
                            <td>{{ $archive->libelle }}</td>
                            <td>{{ $archive->nom }}</td>
                            <td>{{ $archive->prenom }}</td>
                            <td >
                                {{-- {{ diffAnnees($archive->created_at, $archive->duree_conservation) }} --}}
                            </td>
                            <td class="text-uppercase">CASIER-{{ $archive->libelle }}</td>

                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
