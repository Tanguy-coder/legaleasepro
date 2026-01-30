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
                    <div class="-item col-md-6">
                        <div class="bgc-white p-20 bd">
                            <h4 class="c-grey-900 mB-20">Catégories</h4>
                            <div class="mT-30">
                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th scope="col">Libelle</th>
                                            <th scope="col">Conservation</th>
                                            <th scope="col">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($categories as $item)
                                        <tr>
                                            <td>{{ $item->libelle }} </td>
                                            <td>{{ $item->duree_conservation }} ans</td>
                                            <td>
                                                <a href="{{ route('assigner',$item->id) }}" class="btn btn-success btn-sm"> <i class="fa fa-check" aria-hidden="true" title="Associer traitements à le catégorie"></i> </a>
                                                <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#exampleModal-{{ $loop->index + 1}}"
                                                    title="Ajouter une catégorie">
                                                    <i class="fa fa-edit" aria-hidden="true"></i>
                                                </button>
                                            </td>
                                        </tr>
                                        <div class="modal fade" id="exampleModal-{{ $loop->index + 1 }}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title" id="exampleModalLabel">Renseigner les champs du formulaire</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <div class="mT-30">
                                                            <form method="POST" action="{{ route('categories.update',$item->id) }}" enctype="multipart/form-data"
                                                                id="needs-validation" novalidate>
                                                                @csrf
                                                                @method('PATCH')
                                                                <div class="mb-3 ">
                                                                    <label class="form-label" for="libelle">libelle</label>
                                                                    <input type="text" class="form-control" required name="libelle" id="libelle" value="{{ $item->libelle }}"
                                                                        placeholder="libelle">
                                                                    <div class="invalid-feedback">
                                                                        veuillez renseigner le libelle
                                                                    </div>
                                                                </div>
                                                                <div class="mb-3 ">
                                                                    <label class="form-label" for="duree_conservation">Durée Conservation</label>
                                                                    <input type="number" class="form-control" required value="{{ $item->duree_conservation }}" name="duree_conservation" id="duree_conservation" placeholder="duree_conservation">
                                                                    <div class="invalid-feedback">
                                                                        veuillez remplir ce champ
                                                                    </div>
                                                                </div>

                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                                                        <button type="submit" class="btn btn-primary">Mettre à jour</button>
                                                    </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                        @endforeach
                                    </tbody>
                                </table>
                                <div class="card-header">
                                    <button type="button" class="btn btn-primary btn-sm float-end" data-bs-toggle="modal" data-bs-target="#exampleModal"
                                        title="Ajouter une catégorie">
                                        <i class="fa fa-plus" aria-hidden="true"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="-item col-md-6">
                        <div class="bgc-white p-20 bd">
                            <h4 class="c-grey-900 mB-20">Traitements</h4>
                            <div class="mT-30">
                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th scope="col">Libelle</th>
                                            <th scope="col">Résumé</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($traitements as $item)
                                        <tr>
                                            <td>{{ $item->libelle }} </td>
                                            <td>{{ $item->resume }}</td>

                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                                <div class="card-header">
                                    <button type="button" class="btn btn-primary btn-sm float-end" data-bs-toggle="modal" data-bs-target="#exampleModal1"
                                        title="Ajouter un traitement">
                                        <i class="fa fa-plus" aria-hidden="true"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Modal -->
                    <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="exampleModalLabel">Renseigner les champs du formulaire</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="mT-30">
                                        <form method="Post" action="{{ route('categories.store') }}" enctype="multipart/form-data"
                                            id="needs-validation" novalidate>
                                            @csrf

                                            <div class="mb-3 ">
                                                <label class="form-label" for="libelle">libelle</label>
                                                <input type="text" class="form-control" required name="libelle" id="libelle"
                                                    placeholder="libelle">
                                                <div class="invalid-feedback">
                                                    veuillez renseigner le libelle
                                                </div>
                                            </div>
                                            <div class="mb-3 ">
                                                <label class="form-label" for="duree_conservation">Durée Conservation</label>
                                                <input type="number" class="form-control" required name="duree_conservation" id="duree_conservation" placeholder="duree_conservation">
                                                <div class="invalid-feedback">
                                                    veuillez remplir ce champ
                                                </div>
                                            </div>

                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                                    <button type="submit" class="btn btn-primary">Créer</button>
                                </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <div class="modal fade" id="exampleModal1" tabindex="-1" aria-labelledby="exampleModalLabel1" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="exampleModalLabel1">Renseigner les champs du formulaire</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="mT-30">
                                        <form method="Post" action="{{ route('traitemen') }}" enctype="multipart/form-data"
                                            id="needs-validation" novalidate>
                                            @csrf

                                            <div class="mb-3 ">
                                                <label class="form-label" for="libelle">libelle</label>
                                                <input type="text" class="form-control" required name="libelle" id="libelle"
                                                    placeholder="libelle">
                                                <div class="invalid-feedback">
                                                    veuillez renseigner le libelle
                                                </div>
                                            </div>

                                            <div class="mb-3 ">
                                                <label class="form-label" for="resume">Description</label>
                                                <input type="text" class="form-control" required name="resume" id="resume" placeholder="resume">
                                                <div class="invalid-feedback">
                                                    veuillez renseigner le resume
                                                </div>
                                            </div>

                                            <div class="mb-3">
                                                <div class="btn-group">
                                                    <input type="radio" class="btn-check" name="options" id="option1" autocomplete="off"  value="1" />
                                                    <label class="btn btn-outline-primary" for="option1">Rédiger un model</label>
                                                    <input type="radio" class="btn-check" name="options" id="option2" autocomplete="off" value="2" />
                                                    <label class="btn btn-outline-primary" for="option2">Télécharger une preuve</label>

                                                    <input type="radio" class="btn-check" name="options" id="option3" autocomplete="off" value="3" />
                                                    <label class="btn btn-outline-primary" for="option3">Rédiger un acte</label>
                                                </div>
                                            </div>

                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                                    <button type="submit" class="btn btn-primary">Créer</button>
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
    // Example starter JavaScript for disabling form submissions if there are invalid fields
            (function() {
            'use strict';

            window.addEventListener('load', function() {
                var form = document.getElementById('needs-validation');
                form.addEventListener('submit', function(event) {
                if (form.checkValidity() === false) {
                    event.preventDefault();
                    event.stopPropagation();
                }
                form.classList.add('was-validated');
                }, false);
            }, false);
            })();
</script>
@endsection
