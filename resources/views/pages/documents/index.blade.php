@extends('layouts.base')

@section('titles')
Versions
@endsection

@section('content')
<div class="col-lg-12 animated fadeInDown">
    <div class="card-header">
        <h6 class="text-center text-primary">Versions du document : {{ $document->designation }}</h6>
    </div>
    <div class="card-header">
        <button type="button" class="btn btn-primary btn-sm float-end" data-bs-toggle="modal" title="Ajouter une version"
            data-bs-target="#exampleModal">
            <i class="fa fa-upload" aria-hidden="true"></i>
        </button>
    </div>
    <div class="row">

        <div class="col-lg-12">
            @foreach ($versions as $version)
                @if ($version->file_name == null)

                <div class="file-box">
                    <div class="file">
                        <a href="{{ route('acte', $version->id) }}" target="_blank">
                            <svg xmlns="http://www.w3.org/2000/svg" x="0px" y="0px" width="100" height="100" viewBox="0 0 48 48">
                                <linearGradient id="MKomEWifiuPrQgaP9QvlCa_MG9ci5zWEW89_gr1" x1="41.945" x2="37.951" y1="8.5" y2="8.5"
                                    gradientUnits="userSpaceOnUse">
                                    <stop offset="0" stop-color="#0d61a9"></stop>
                                    <stop offset="1" stop-color="#16528c"></stop>
                                </linearGradient>
                                <path fill="url(#MKomEWifiuPrQgaP9QvlCa_MG9ci5zWEW89_gr1)" d="M37,11h5V8c0-1.105-0.895-2-2-2h-3V11z"></path>
                                <linearGradient id="MKomEWifiuPrQgaP9QvlCb_MG9ci5zWEW89_gr2" x1="14.002" x2="35.437" y1="6.793" y2="42.14"
                                    gradientUnits="userSpaceOnUse">
                                    <stop offset="0" stop-color="#7dd8f3"></stop>
                                    <stop offset="1" stop-color="#45b0d0"></stop>
                                </linearGradient>
                                <path fill="url(#MKomEWifiuPrQgaP9QvlCb_MG9ci5zWEW89_gr2)"
                                    d="M36,42H10c-1.105,0-2-0.895-2-2V8c0-1.105,0.895-2,2-2l30,0c-1.105,0-2,0.895-2,2v32	C38,41.105,37.105,42,36,42z">
                                </path>
                                <linearGradient id="MKomEWifiuPrQgaP9QvlCc_MG9ci5zWEW89_gr3" x1="20" x2="20" y1="37.284" y2="42.01"
                                    gradientUnits="userSpaceOnUse">
                                    <stop offset="0" stop-color="#0176d0"></stop>
                                    <stop offset="1" stop-color="#16538c"></stop>
                                </linearGradient>
                                <path fill="url(#MKomEWifiuPrQgaP9QvlCc_MG9ci5zWEW89_gr3)"
                                    d="M34,40v-3H4v3c0,1.105,0.895,2,2,2h30C34.895,42,34,41.105,34,40z"></path>
                                <path fill="#057093"
                                    d="M32.5,19h-19c-0.276,0-0.5-0.224-0.5-0.5v-2c0-0.276,0.224-0.5,0.5-0.5h19c0.276,0,0.5,0.224,0.5,0.5	v2C33,18.776,32.776,19,32.5,19z">
                                </path>
                                <path fill="#057093"
                                    d="M32.5,25h-19c-0.276,0-0.5-0.224-0.5-0.5v-2c0-0.276,0.224-0.5,0.5-0.5h19c0.276,0,0.5,0.224,0.5,0.5	v2C33,24.776,32.776,25,32.5,25z">
                                </path>
                                <path fill="#057093"
                                    d="M32.5,31h-19c-0.276,0-0.5-0.224-0.5-0.5v-2c0-0.276,0.224-0.5,0.5-0.5h19c0.276,0,0.5,0.224,0.5,0.5	v2C33,30.776,32.776,31,32.5,31z">
                                </path>
                            </svg>
                        </a>
                        <div class="file-name">
                            {{-- <a href="{{ route('documents.download',$version->id) }}">{{ $version->file_name }} <i class="fa fa-download"
                                    aria-hidden="true"></i></a>
                            <br /> --}}
                            <small class="text-success">{{ $version->message }}</small> <br>
                            <small>Créé le: {{ Carbon\Carbon::parse($version->created_at)->format('d M, Y à H:i') }}</small>
                        </div>
                    </div>
                </div>
                @else
                <div class="file-box">
                    <div class="file">
                        <a href="{{ asset('/storage/'.$version->repertoire.'/'.$version->file_name) }}" target="_blank">
                            <span class="corner"></span>
                            <svg xmlns="http://www.w3.org/2000/svg" x="0px" y="0px" width="100" height="100" viewBox="0 0 64 64">
                                <path fill="#37d0ee"
                                    d="M48,55H17c-2.209,0-4-1.791-4-4V11c0-2.209,1.791-4,4-4h21.311c1.06,0,2.077,0.421,2.827,1.17 l9.689,9.68C51.578,18.601,52,19.619,52,20.68V51C52,53.209,50.209,55,48,55z">
                                </path>
                                <ellipse cx="32" cy="61" opacity=".3" rx="20.125" ry="3"></ellipse>
                                <path fill="#fff"
                                    d="M13,11v18c2.762,0,5-2.238,5-5V12.652c0-0.42,0.264-0.795,0.66-0.934 C20.605,11.033,22,9.18,22,7h-5C14.791,7,13,8.791,13,11z"
                                    opacity=".3"></path>
                                <path
                                    d="M52,51V28c-2.762,0-5,2.238-5,5v16c0,0.552-0.448,1-1,1h-9c-2.762,0-5,2.238-5,5h16 C50.209,55,52,53.209,52,51z"
                                    opacity=".15"></path>
                                <line x1="16.5" x2="16.5" y1="12.5" y2="19.5" fill="none" stroke="#fff" stroke-linecap="round"
                                    stroke-linejoin="round" stroke-miterlimit="10" stroke-width="3"></line>
                                <path fill="#008aa9"
                                    d="M50.827,17.851l-9.689-9.68C40.806,7.839,40.417,7.584,40,7.389V15c0,2.209,1.791,4,4,4h7.616 C51.42,18.579,51.162,18.185,50.827,17.851z">
                                </path>
                            </svg>
                        </a>
                        <div class="file-name">
                            <a href="{{ route('documents.download',$version->id) }}">{{ $version->file_name }} <i class="fa fa-download"
                                    aria-hidden="true"></i></a>
                            <br />
                            <small class="text-success">{{ $version->message }}</small> <br>
                            <small>Créé le: {{ Carbon\Carbon::parse($version->created_at)->format('d M, Y à H:i') }}</small>
                        </div>

                    </div>
                </div>
                @endif
            @endforeach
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
                    <form method="Post" action="{{ route('versions.create') }}" enctype="multipart/form-data"
                        id="needs-validation" novalidate>
                        @csrf

                        <div class="mb-3 ">
                            <label class="form-label" for="designation">Désignation</label>
                            <input type="text" class="form-control" required name="designation" id="designation"
                                placeholder="désignation">
                            <div class="invalid-feedback">
                                veuillez renseigner la désignation
                            </div>
                        </div>
                        <div class="mb-3 ">
                            <label class="form-label" for="file">Fichier</label>
                            <input type="file" class="form-control" required name="file" id="file" placeholder="file">
                            <div class="invalid-feedback">
                                veuillez Choisir un fichier
                            </div>
                        </div>
                        <input type="hidden" name="document_id" value="{{ $document->id }}">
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
