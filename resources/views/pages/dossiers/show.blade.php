@extends('layouts.base')

@section('title')
Détails du dossier
@endsection

@section('content')
<div class="full-container">
    <div class="peers fxw-nw pos-r">
        <!-- Sidebar -->
        {{-- <div class="peer bdR" id="chat-sidebar">
            <div class="layers h-100">
                <!-- Search -->
                <div class="bdB layer w-100">
                    <input type="text" placeholder="rechercher un client" name="search" id="search"
                        class="form-constrol p-15 bdrs-0 w-100 bdw-0">
                </div>

                <!-- List -->
                <div class="layer w-100 fxg-1 scrollable pos-r" id="clients">
                    @foreach ($datas as $client)

                    <div class="peers fxw-nw ai-c p-20 bdB bgc-white bgcH-grey-50 cur-p client">
                        <input type="hidden" value="{{ $client->id }}">

                        <div class="peer peer-greed pL-20">
                            <h6 class="mB-0 lh-1 fw-400">{{ $client->nom .' '.$client->prenom }}</h6>
                            <small class="lh-1 c-green-500">{{ $client->contact }}</small>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div> --}}

        <!-- Chat Box -->
        <div class="peer peer-greed tada" id='chat-box'>
            <div class="layers h-100">
                <div class="layer w-100">
                    <div class="peers fxw-nw jc-sb ai-c pY-20 pX-30 bgc-white">
                        <div class="peers ai-c">
                            <div class="peer d-n@md+">
                                <a href="" title="" id='chat-sidebar-toggle' class="td-n c-grey-900 cH-blue-500 mR-30">
                                    <i class="ti-menu"></i>
                                </a>
                            </div>

                        </div>

                    </div>
                </div>
                <h5>Dossier : {{ $dossier->libelle }} Type dossier :{{ $dossier->categorieDossier->libelle }} Client : {{ $dossier->client->nom .' '.$dossier->client->prenom}} Pris en charge par : {{ $dossier->en_charge }}</h5>
                <a href="{{ route('dossiers.edit',$dossier->id) }}" class="btn btn-success btn-sm float-end" title="Modifier le dossier"> <span class="fa fa-edit"></span> </a>
                <div class="layer w-100 fxg-1 bgc-grey-200 scrollable pos-r animated fadeInDown">
                    <div class="card-header">
                        <p class=""> Description du dossier : {!! $dossier->description !!}</p>
                    </div>
                    @php
                            $date_echeance = new DateTime($dossier->echeance);
                            $now = new DateTime();
                            $diff = $now->diff($date_echeance);
                            $jours = $diff->days;
                            @endphp
                    <div class="card-header">
                        <div class="row">
                            <div class="col-6">
                                <li class="text-start"> Montant dossier : {{number_format($dossier->montant,0 ,'.', ' ')}} XOF</li>
                                <li class="text-start"> Reste à payer : {{number_format($dossier->reste,0 ,'.', ' ')}} XOF</li>
                                <li class="text-start">@if ($dossier->reste > 0)
                                    Echéance : {{ Carbon\Carbon::parse($dossier->echeance)->format('d M, Y') }}
                                @else
                                    <span class="text-success">Dossier soldé</span>
                                @endif</li>
                                @if ($dossier->reste > 0)
                                <li class="text-start">@if (strtotime($dossier->echeance) < strtotime(date('Y-m-d')))
                                    <span class="text-danger">Paiement échu depuis {{ $jours }} jours</span>
                                @else
                                @endif
                                    <span class="text-success">Paiement arrive à échéance dans {{ $jours }} jours</span>
                                @endif</li>
                            </div>
                            <div class="col-6">
                                <button type="button" class="btn btn-primary btn-sm float-end @if ($dossier->reste<=0)
                                    disabled
                                @endif" data-bs-toggle="modal" data-bs-target="#exampleModal1"
                                    title="Ajouter un règlement">
                                    Ajouter un règlement
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="card-header">
                        <h6 class="text-center text-success">Documents du dossier</h6>
                    </div>
                    <div class="card-header">
                        <button type="button" class="btn btn-primary btn-sm float-end" data-bs-toggle="modal" data-bs-target="#exampleModal" title="Ajouter un document">
                            <i class="fa fa-upload" aria-hidden="true"></i>
                        </button>

                        <button type="button" class="btn btn-primary btn-sm float-start" data-bs-toggle="modal" data-bs-target="#exampleModal2" title="Programmer un renvoi">
                            <i class="fa fa-calendar" aria-hidden="true"></i>
                        </button>
                    </div>

                    <div class="row" id="dossiers_liste">
                        <div class="col-lg-12  mt-5">
                            <div class="row">
                                <div class="col-lg-12">
                                    @foreach ($documents as $document)
                                    <div class="file-box ml-1">
                                        <div class="file">
                                            <a href="{{ route('documents',$document->id) }}" title="Voire les versions">
                                                <span class="corner"></span>
                                                <div class="icon">
                                                    <i class="fa fa-file"></i>
                                                </div>
                                                <div class="file-name">
                                                    {{ $document->designation }}
                                                    <br />
                                                    <small>Créé le: {{ Carbon\Carbon::parse($document->created_at)->format('d M, Y') }}</small>
                                                </div>
                                            </a>
                                        </div>

                                    </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                    <hr>

                    <div class="masonry-item col-md-12">
                        <div class="d-flex justify-content-center align-items-center ">
                            <div class="p-20  text-center">
                                <h6 class="c-grey-900">Étapes du dossier</h6>
                                <div class="mt-4">
                                    @for($i = 0; $i < count($trait); $i++)
                                        @php
                                            // Déterminer si l'étape actuelle est l'étape active
                                            $isCurrentStep = ($trait[$i]->rang == $dossier->etape);
                                            // Déterminer si l'étape actuelle doit être désactivée
                                            $isDisabled = ($trait[$i]->rang < $dossier->etape);

                                            // Déterminer la classe du bouton
                                            if ($isCurrentStep) {
                                                $btnClass = 'btn btn-success'; // Étape active
                                            } elseif ($isDisabled) {
                                                $btnClass = 'btn btn-secondary'; // Étape déjà passée
                                            } else {
                                                $btnClass = 'btn btn-primary'; // Étape à venir
                                            }

                                            // Déterminer l'URL et le onclick handler
                                            $url = route('traitement.create', [$trait[$i]->type, $dossier->id, $trait[$i]->rang, $trait[$i]->id]);
                                            $onclick = "confirmer(event, '{$url}', 'Êtes-vous sûr de passer à cette étape?', 'warning')";
                                        @endphp

                                        <a class="{{ $btnClass }} btn-sm mb-2"
                                        href="{{ $url }}"
                                        onclick="{{ $onclick }}">
                                        {{ $trait[$i]->rang . '- ' . $trait[$i]->libelle }}
                                        </a>
                                    @endfor
                                </div>
                            </div>
                        </div>
                    </div>


                    <div class="card-header">
                        <div class="row">
                            <div class="col-6">
                                <p>Parties prenantes</p>
                                @if ($acteurs->isNotEmpty())
                                <ul style="list-style: none;">
                                    @foreach($acteurs as $acteur)
                                        <li><strong>{{$acteur->nom}} {{$acteur->prenom}} : </strong>{{$acteur->role}}, {{ $acteur->telephone }}</li>
                                    @endforeach
                                @else
                                Aucun acteur pour ce dossier
                                @endif
                            </div>
                            <div class="col-6">
                                <a href="{{ route('acteurs.create',$dossier->id) }}" class="btn btn-primary btn-sm float-end" title="Ajouter un acteur">
                                    Ajouter un acteur
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="card-footer">
                        @php
                             $url = route('dossiers.archiver',$dossier->id);
                             $onclick = "confirmer(event, '{$url}', 'Êtes-vous sûr d\'archiver ce dossier?', 'warning')";
                        @endphp
                        <a href="{{ $url }}" onclick="{{ $onclick }}" class="btn btn-danger btn-sm float-start" title="Archiver">
                            <i class="fa fa-archive" aria-hidden="true"></i>
                        </a>
                    </div>
                </div>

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
                    <form method="Post" action="{{ route('documents.store') }}" enctype="multipart/form-data" id="needs-validation"
                        novalidate>
                        @csrf

                            <div class="mb-3 ">
                                <label class="form-label" for="designation">Désignation</label>
                                <input type="text" class="form-control" required name="designation" id="designation" placeholder="désignation">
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
                            <input type="hidden" name="client_id" value="{{ $client->id }}">
                            <input type="hidden" name="dossier_id" value="{{ $dossier->id }}">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                <button type="submit" class="btn btn-primary">Créer</button>
            </div></form>
        </div>
    </div>
</div>

<div class="modal fade" id="exampleModal2" tabindex="-1" aria-labelledby="exampleModalLabel2" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Renseigner la date de renvoie du dossier</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mT-30">
                    <form method="Post" action="{{ route('renvoie.store') }}" enctype="multipart/form-data" id="needs-validation3"
                        novalidate>
                        @csrf

                            <div class="mb-3 ">
                                <label class="form-label" for="date_renvoie">Date de renvoie du dossier</label>
                                <input type="date" class="form-control" required name="date_renvoie" id="date_renvoie" placeholder="désignation">
                                <div class="invalid-feedback">
                                    veuillez renseigner la date de renvoie du dossier
                                </div>
                            </div>

                            <div class="mb-3 ">
                                <label class="form-label" for="heure_renvoie">Heure de renvoie du dossier</label>
                                <input type="time" class="form-control" required name="heure_renvoie" id="heure_renvoie" placeholder="désignation">
                                <div class="invalid-feedback">
                                    veuillez renseigner la l'heure de renvoie du dossier
                                </div>
                            </div>
                            <div class="mb-3 ">
                                <label class="form-label" for="commentaire">Commentaire</label>
                                <input type="text" class="form-control"  name="commentaire" id="commentaire" placeholder="commentaire">
                                <div class="invalid-feedback">
                                    Commentaire
                                </div>
                            </div>
                            {{-- <input type="hidden" name="client_id" value="{{ $client->id }}"> --}}
                            <input type="hidden" name="dossier_id" value="{{ $dossier->id }}">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                <button type="submit" class="btn btn-primary">Appliquer</button>
            </div></form>
        </div>
    </div>
</div>

<div class="modal fade" id="exampleModal1" tabindex="-1" aria-labelledby="exampleModalLabel1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Renseigner les champs du formulaire</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mT-30">
                    <form method="Post" action="{{ route('reglements.store') }}" enctype="multipart/form-data"
                        id="needs-validation2" novalidate>
                        @csrf

                        <div class="mb-3 ">
                            <label class="form-label" for="montant">Montant</label>
                            <input type="number" class="form-control" required name="montant" id="montant"
                                placeholder="Montant">
                            <div class="invalid-feedback">
                                veuillez renseigner la Montant
                            </div>
                        </div>
                        <div class="mb-3 ">
                            <label class="form-label" for="file">Date du règlement</label>
                            <input type="date" class="form-control" required name="date" id="date" placeholder="date">
                            <div class="invalid-feedback">
                                veuillez renseigner la date
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label" for="inputState">Mode de paiement</label>
                            <select id="type" class="form-control" required name="type">
                                <option selected></option>
                                <option value="1">Espèce</option>
                                <option value="2">Mobile</option>
                                <option value="3">Chèque</option>
                            </select>
                            <div class="invalid-feedback">
                                veuillez choisir le type de paiement
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label" for="inputState">Type règlemet</label>
                            <select id="type" class="form-control" required name="procedure">
                                <option selected></option>
                                <option value="Frais de procédure">Frais de procédure</option>
                                <option value="Débours">Débours</option>
                                <option value="Frais de recouvrement">Frais de recouvrement</option>
                                <option value="Fonoraire de diligence">Honoraire de diligence</option>
                                <option value="Fonoraire de resultat">Honoraire de resultat</option>
                                <option value="TVA">TVA</option>
                            </select>
                            <div class="invalid-feedback">
                                veuillez choisir le type de paiement
                            </div>
                        </div>
                        <input type="hidden" name="dossier_id" value="{{ $dossier->id }}">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                <button type="submit" class="btn btn-primary">Valider</button>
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
<script>
    // Example starter JavaScript for disabling form submissions if there are invalid fields
            (function() {
            'use strict';

            window.addEventListener('load', function() {
                var form = document.getElementById('needs-validation2');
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
<script>
    // Example starter JavaScript for disabling form submissions if there are invalid fields
            (function() {
            'use strict';

            window.addEventListener('load', function() {
                var form = document.getElementById('needs-validation3');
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
