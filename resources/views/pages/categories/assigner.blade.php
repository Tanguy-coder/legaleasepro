@extends('layouts.base')

@section('title')
Liste des clients
@endsection

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="bgc-white bd bdrs-3 p-20 mB-20">

                <div class="row gap-20  pos-r">
                    <div class="-item col-md-4">
                        <div class="bgc-white p-20 bd">
                            <h4 class="c-grey-900 mB-20">Traitements assignés</h4>
                            <div class="mT-30">
                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th scope="col">Libelle</th>
                                            <th scope="col">Rang</th>
                                            <th scope="col">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($assignes as $item)
                                        <tr>
                                            <td> {{ $item->libelle }}</td>
                                            <td> {{ $item->rang }}</td>
                                            <td>
                                                <a href="#" class="btn btn-danger btn-sm" onclick="confirmer(event, '{{ route('delete.assigne',$item->id) }}', 'Voulez-vous vraiment supprimer ?','warning')"> <i class="fa fa-remove"
                                                        aria-hidden="true"></i> </a>

                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <div class="-item col-md-8">
                        <div class="bgc-white p-20 bd">
                            <h4 class="c-grey-900 mB-20">Traitements non assignés</h4>
                            <div class="mT-30">
                                <form action="{{ route('lier') }}" method="POST">
                                    @csrf
                                    <table class="table table-bordered">
                                        <thead>
                                            <tr>
                                                <th scope="col">Libelle</th>
                                                <th scope="col">Résumé</th>
                                                <th scope="col">Sélectionner</th>
                                                <th scope="col" style="width: 25%">Rang</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($traitements as $item)
                                            <tr>
                                                <td>{{ $item->libelle }} </td>
                                                <td>{{ $item->resume }}</td>
                                                <td>
                                                    <input class="form-check-input choix_{{ $item->id }}" type="checkbox" name="traitement[{{ $item->id }}]"
                                                        id="flexCheckDefault" onchange="toggleReadOnly({{ $item->id }})">
                                                </td>
                                                <td>
                                                    <input type="text" class="form-control rang_{{ $item->id }} " name="rang[{{ $item->id }}]" readonly required>
                                                </td>
                                                <input type="hidden" name="categorie_dossier_id" value="{{ $categorieDossier->id }}">
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                    <div class="card-header">
                                        <button type="submit" class="btn btn-success btn-sm float-end valider"  title="Assigner" disabled>
                                            <i class="fa fa-check" aria-hidden="true"></i>
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                </div>

            </div>
        </div>
    </div>
</div>
@endsection

@section('extra-js')
<script>
    function toggleReadOnly(itemId) {
        var checkbox = document.querySelector('.choix_' + itemId);
        var inputField = document.querySelector('.rang_' + itemId);
        var valider = document.querySelector('.valider');

        // alert(checkbox.checked);
        inputField.readOnly = !checkbox.checked;
        valider.disabled = false;
    }
</script>
@endsection
