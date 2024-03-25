@extends('layouts.base')

@section('title')
Nouveau Utilisateur
@endsection

@section('content')
<div class="masonry-item col-md-12">
    <div class="bgc-white p-20 bd">
        <h6 class="c-grey-900">Nouveau Utilisateur</h6>
        <div class="mT-30">
            <form method="Post" action="{{ route('users.store') }}" enctype="multipart/form-data" id="needs-validation" novalidate>
                @csrf
                <div class="row">
                    <div class="mb-3 col-md-4">
                        <label class="form-label" for="name">Nom & Prénoms</label>
                        <input type="text" class="form-control" required name="name" id="name" placeholder="nom & prénoms">
                        <div class="invalid-feedback">
                            veuillez renseigner lesinformations
                        </div>
                    </div>
                    <div class="mb-3 col-md-4">
                        <label class="form-label" for="pseudo">Pseudo</label>
                        <input type="text" class="form-control" required name="pseudo" id="pseudo" placeholder="pseudo">
                        <div class="invalid-feedback">
                            veuillez renseigner le pseudo
                        </div>
                    </div>

                    <div class="mb-3 col-md-4">
                        <label class="form-label" for="role">Rôle</label>
                        <select id="groupe" class="form-control" required name="groupe">
                            <option selected></option>
                            @foreach ($groupes as $groupe)
                                <option value="{{ $groupe->id }}">{{ $groupe->libelle }}</option>
                            @endforeach
                        </select>
                        <div class="invalid-feedback">
                            veuillez choisir le role
                        </div>
                    </div>
                </div>
                <div class="row">

                    <div class="mb-3 col-md-4">
                        <label class="form-label" for="contact">Téléphone</label>
                        <input type="text" class="form-control" required name="contact" id="contact" placeholder="contact">
                    </div>
                    <div class="invalid-feedback">
                        veuillez renseigner le contact
                    </div>

                    <div class="mb-3 col-md-4">
                        <label class="form-label" for="email">Email</label>
                        <input type="email" class="form-control" required name="email" id="email" placeholder="email">
                    </div>
                    <div class="invalid-feedback">
                        veuillez renseigner l'email
                    </div>

                    <div class="mb-3 col-md-4">
                        <label class="form-label" for="password">Mot de pass</label>
                        <input type="password" class="form-control" required name="password" id="password" placeholder="password">
                    </div>
                    <div class="invalid-feedback">
                        veuillez renseigner le password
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
