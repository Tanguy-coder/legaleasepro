@extends('layouts.base')

@section('title')
    Edition d'un client
@endsection

@section('content')
    <div class="masonry-item col-md-12">
        <div class="bgc-white p-20 bd">
            <h6 class="c-grey-900">Edition d'un client</h6>
            <div class="mT-30">
                <form method="post" action="{{ route('clients.update', $client->id) }}" enctype="multipart/form-data">
                    @csrf
                    @method('PATCH')
                    <div class="row">
                        <div class="mb-3 col-md-4">
                            <label class="form-label" for="nom">Nom</label>
                            <input type="text" class="form-control" value="{{ old('', $client->nom) }}" required
                                name="nom" id="nom" placeholder="Nom">
                        </div>
                        <div class="mb-3 col-md-4">
                            <label class="form-label" for="prenom">Prénoms</label>
                            <input type="text" class="form-control" value="{{ old('', $client->prenom) }}"
                                name="prenom" id="prenom" placeholder="prenom">
                        </div>

                        <div class="mb-3 col-md-4">
                            <label class="form-label" for="nationalite">Nationalité</label>
                            <input type="text" class="form-control" value="{{ old('', $client->nationalite) }}" required name="nationalite" id="nationalite" placeholder="Exple : Togolaise">
                            <div class="invalid-feedback">
                                veuillez renseigner la nationalité
                            </div>
                        </div>
                        {{-- <div class="mb-3 col-md-4">
                            <label class="form-label" for="inputState">Nationalité</label>
                            <select id="nationalite" class="form-control" required name="nationalite">
                                <option selected></option>
                                @foreach ($data as $nationalite)
                                    <option value="{{ $nationalite->id }}" @selected($client->nationalite_id)>
                                        {{ $nationalite->nom }}</option>
                                @endforeach
                            </select>
                        </div> --}}
                    </div>
                    <div class="row">
                        <div class="mb-3 col-md-4">
                            <label class="form-label" for="carte">CNI/Passport</label>
                            <input type="text" class="form-control" value="{{ old('', $client->numCarte) }}"
                                name="cni" id="cni" placeholder="cni">
                        </div>
                        <div class="mb-3 col-md-4">
                            <label class="form-label" for="profession">Profession</label>
                            <input type="text" class="form-control" value="{{ old('', $client->profession) }}"
                                name="profession" id="profession" placeholder="profession">
                        </div>

                        <div class="mb-3 col-md-4">
                            <label class="form-label" for="telephone">Téléphone</label>
                            <input type="text" class="form-control"
                                value="{{ old('', $client->contact) }}"name="telephone" id="telephone"
                                placeholder="telephone">
                        </div>
                    </div>
                    <div class="row">
                        <div class="mb-3 col-md-4">
                            <label class="form-label" for="email">Email</label>
                            <input type="email" class="form-control" value="{{ old('', $client->email) }}" name="email"
                                id="email" placeholder="email">
                        </div>
                        <div class="mb-3 col-md-4">
                            <label class="form-label" for="adresse">Adresse</label>
                            <input type="text" class="form-control" name="adresse"
                                value="{{ old('', $client->adresse) }}" id="adresse" placeholder="adresse">
                        </div>

                        <div class="mb-3 col-md-4">
                            <label class="form-label" for="url_carte">Copie carte/passport</label>
                            <input type="file" class="form-control" name="file"
                                value="{{ old('') }}"id="url_carte" placeholder="url_carte">
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary btn-color float-end"> <i class=" ti-save"></i>
                        Enrégistrer</button>
                </form>
            </div>
        </div>
    </div>
@endsection
