@extends('layouts.base')

@section('title')
Nouveau client
@endsection

@section('content')
<div class="masonry-item col-md-12">
    <div class="bgc-white p-20 bd">
        <h6 class="c-grey-900">Nouveau client</h6>
        <div class="mT-30">
            <form method="Post" action="{{ route('clients.store') }}" enctype="multipart/form-data" id="needs-validation" novalidate>
                @csrf
                <div class="row">
                    <div class="mb-3 col-md-4">
                        <label class="form-label" for="nom">Nom</label>
                        <input type="text" class="form-control" required name="nom" id="nom" placeholder="Nom">
                        <div class="invalid-feedback">
                            veuillez renseigner le nom
                        </div>
                    </div>
                    <div class="mb-3 col-md-4">
                        <label class="form-label" for="prenom">Prénoms</label>
                        <input type="text" class="form-control" required name="prenom" id="prenom" placeholder="prenom">
                        <div class="invalid-feedback">
                            veuillez renseigner le prénom
                        </div>
                    </div>

                    <div class="mb-3 col-md-4">
                        <label class="form-label" for="nationalite">Nationalité</label>
                        <input type="text" class="form-control" required name="nationalite" id="nationalite" placeholder="Exple : Togolaise">
                        <div class="invalid-feedback">
                            veuillez renseigner la nationalité
                        </div>
                    </div>

                    {{-- <div class="mb-3 col-md-4">
                        <label class="form-label" for="inputState">Nationalité</label>
                        <select id="nationalite" class="form-control" required name="nationalite">
                            <option selected></option>
                            @foreach ($datas as $nationalite)
                                <option value="{{ $nationalite->id }}">{{ $nationalite->nom }}</option>
                            @endforeach
                        </select>
                    </div> --}}
                </div>
                <div class="row">
                    <div class="mb-3 col-md-4">
                        <label class="form-label" for="carte">CNI/Passport</label>
                        <input type="text" class="form-control" name="cni" id="cni" placeholder="cni">
                    </div>
                    <div class="mb-3 col-md-4">
                        <label class="form-label" for="profession">Profession</label>
                        <input type="text" class="form-control" name="profession" id="profession" placeholder="profession">
                    </div>

                    <div class="mb-3 col-md-4">
                        <label class="form-label" for="telephone">Téléphone</label>
                        <input type="text" class="form-control" name="telephone" id="telephone" placeholder="telephone">
                    </div>
                </div>
                <div class="row">
                    <div class="mb-3 col-md-4">
                        <label class="form-label" for="email">Email</label>
                        <input type="email" class="form-control" name="email" id="email" placeholder="email">
                    </div>
                    <div class="mb-3 col-md-4">
                        <label class="form-label" for="adresse">Adresse</label>
                        <input type="text" class="form-control" name="adresse" id="adresse" placeholder="adresse">
                    </div>

                    <div class="mb-3 col-md-4">
                        <label class="form-label" for="url_carte">Copie carte/passport</label>
                        <input type="file" class="form-control" name="file" id="url_carte" placeholder="url_carte">
                    </div>
                </div>

                <button type="submit" class="btn btn-primary btn-color float-end"> <i class=" ti-save"></i> Enrégistrer</button>
            </form>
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
