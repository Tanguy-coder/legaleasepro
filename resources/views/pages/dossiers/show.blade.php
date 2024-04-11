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
                <div class="layer w-100 fxg-1 bgc-grey-200 scrollable pos-r animated fadeInDown">
                    <div class="card-header">
                        <p class=""> Description du dossier : {!! $dossier->description !!}</p>
                    </div>
                    <div class="card-header">
                        <div class="row">
                            <div class="col-6">
                                <li class="text-start"> Montant dossier : {{number_format($dossier->montant,0 ,'.', ' ')}} XOF</>
                                <li class="text-start"> Reste à payer : {{number_format($dossier->reste,0 ,'.', ' ')}} XOF</>
                                <li class="text-start"> Echéance : {{ Carbon\Carbon::parse($dossier->echeance)->format('d M, Y') }}</>
                            </div>
                            <div class="col-6">
                                <button type="button" class="btn btn-primary btn-sm float-end" data-bs-toggle="modal" data-bs-target="#exampleModal1"
                                    title="Ajouter un document">
                                    Ajouter un règlement
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="card-header">
                        <h6 class="text-center text-success">Documents du dossier : {{ $dossier->categorieDossier->libelle }} de {{ $dossier->client->nom .' '.$dossier->client->prenom}}</h6>
                    </div>
                    <div class="card-header">
                        <button type="button" class="btn btn-primary btn-sm float-end" data-bs-toggle="modal" data-bs-target="#exampleModal" title="Ajouter un document">
                            <i class="fa fa-upload" aria-hidden="true"></i>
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
                                                    <small>Créé le: {{ Carbon\Carbon::parse($document->created_ad)->format('d M, Y') }}</small>
                                                </div>
                                            </a>
                                        </div>

                                    </div>
                                    @endforeach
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
                                        <li><strong>{{$acteur->nom}} {{$acteur->prenom}} : </strong>{{$acteur->role}}</li>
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
                        <a href="{{ route('dossiers.archiver',$dossier->id) }}" class="btn btn-danger btn-sm float-start" title="Archiver">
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

<div class="modal fade" id="exampleModal1" tabindex="-1" aria-labelledby="exampleModalLabel1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Renseigner les champs du formulaire</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mT-30">
                    <form method="Post" action="{{ route('documents.store') }}" enctype="multipart/form-data"
                        id="needs-validation" novalidate>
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
                            <label class="form-label" for="file">Date</label>
                            <input type="date" class="form-control" required name="date" id="date" placeholder="date">
                            <div class="invalid-feedback">
                                veuillez Choisir un fichier
                            </div>
                        </div>
                        <input type="hidden" name="dossier_id" value="{{ $dossier->id }}">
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
<script src="{{ asset('js/jquery-3.5.1.min.js') }}"></script>
{{-- <script>
    $(document).ready(function () {
        $(document).on('click', '.client', function () {

            var client_id = $(this).find('input[type="hidden"]').val();
            // alert(client_id);
            if (!isNaN(client_id )) {
                $.ajax({
                url: '/fetch/dossier/'+ client_id,
                type: 'GET',
                // data: { client_id: client_id },
                success: function (data) {
                    var productHtml= '';
                data.forEach(function (dossier) {
                productHtml += '<div class="col-md-2 dossier">';
                    productHtml += '<a href="/dossiers/' + dossier.id + '"> ';

                    productHtml += '<div>';
                        productHtml += '<svg xmlns="http://www.w3.org/2000/svg" x="0px" y="0px" width="100" height="100" viewBox="0 0 48 48">';
                            productHtml += '<path fill="#FFA000" d="M40,12H22l-4-4H8c-2.2,0-4,1.8-4,4v8h40v-4C44,13.8,42.2,12,40,12z"></path>';
                            productHtml += '<path fill="#FFCA28" d="M40,12H8c-2.2,0-4,1.8-4,4v20c0,2.2,1.8,4,4,4h32c2.2,0,4-1.8,4-4V16C44,13.8,42.2,12,40,12z"></path>';
                            productHtml += '</svg>';
                        productHtml += '</div>';
                    productHtml += '<div class="file-name">';
                        productHtml += dossier.categorie;
                    productHtml += '<br/>';
                        productHtml += '<small>créé le: '+ dossier.cree +'</small>';
                    productHtml += '</div>';
                    productHtml += '</a>';
                    productHtml += '</div>';
                });

                // Ajouter le HTML généré à votre page
                $('#dossiers_liste').html(productHtml);


                data.forEach(function (audience) {
                var editor1cfg = {}
                    editor1cfg.toolbar = "basic";
                    var editor1 = new RichTextEditor("#div_editor1_"+audience.id, editor1cfg);
                })
                }
            });
            }
        });

        $('#search').on('keyup', function () {
            var search = $(this).val();
        // console.log(search.length);
        // $(this).addClass('tada');
            if (search.length >= 0) {
                $.ajax({
                url: '/client/dossier/search',
                type: 'GET',
                data: { search: search },
                success: function (data) {
                    var productHtml = '';

                    data.forEach(function (client) {
                    productHtml += '<div class="peers fxw-nw ai-c p-20 bdB bgc-white bgcH-grey-50 cur-p client">';
                        productHtml += '<input type="hidden" value="' + client.id + '">';
                        productHtml += '<div class="peer peer-greed pL-20">';
                            productHtml += '<h6 class="mB-0 lh-1 fw-400">' + client.nom + ' ' + client.prenom + '</h6>';
                            productHtml += '<small class="lh-1 c-green-500">' + client.contact + '</small>';
                            productHtml += '</div>';
                        productHtml += '</div>';
                    });

                    $('#clients').html(productHtml);
                }
            });
        }
    });
    });
</script> --}}

@endsection
