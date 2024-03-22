@extends('layouts.base')

@section('title')
Liste des audiences
@endsection

@section('extra-css')
<link rel="stylesheet" href="{{ asset('richtexteditor/rte_theme_default.css') }}">
@endsection

@section('content')
    <div class="full-container">
        <div class="peers fxw-nw pos-r">
            <!-- Sidebar -->
            <div class="peer bdR" id="chat-sidebar">
                <div class="layers h-100">
                    <!-- Search -->
                    <div class="bdB layer w-100">
                        <input type="text" placeholder="rechercher un client" name="search" id="search"
                            class="form-constrol p-15 bdrs-0 w-100 bdw-0">
                    </div>

                    <!-- List -->
                    <div class="layer w-100 fxg-1 scrollable pos-r" id="clients">
                    @foreach ($datas as $client)

                        <div class="peers fxw-nw ai-c p-20 bdB bgc-white bgcH-grey-50 cur-p client" >
                            <input type="hidden" value="{{ $client->id }}">

                            <div class="peer peer-greed pL-20">
                                <h6 class="mB-0 lh-1 fw-400">{{ $client->nom .' '.$client->prenom }}</h6>
                                <small class="lh-1 c-green-500">{{ $client->contact }}</small>
                            </div>
                        </div>
                    @endforeach
                </div>
                </div>
            </div>

            <!-- Chat Box -->
            <div class="peer peer-greed" id='chat-box'>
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
                    <div class="layer w-100 fxg-1 bgc-grey-200 scrollable pos-r" id="audiences_liste">
                        <!-- Chat Box -->

                    </div>

                </div>
            </div>
        </div>
    </div>
@endsection


@section('extra-js')
<script src="{{ asset('js/jquery-3.5.1.min.js') }}"></script>
<script>
    $(document).ready(function () {
        $(document).on('click', '.client', function () {

            // var client_id = $('.client input[type="hidden"]').val();
            var client_id = $(this).find('input[type="hidden"]').val();
            // alert(client_id);
            if (!isNaN(client_id )) {
                $.ajax({
                url: '/fetch/client/'+ client_id,
                type: 'GET',
                // data: { client_id: client_id },
                success: function (data) {
                    var productHtml= '';
                data.forEach(function (audience) {
                    productHtml+='<div class="p-20 gapY-15">';
                        productHtml += '<div class="mT-30">';
                            productHtml += '<div class="list-group">';
                                productHtml += '<li class="list-group-item text-center">Audience de : <span class="text-danger">' + audience.client + '</span> </li>';
                                productHtml += '<li class="list-group-item">Date : <span class="float-end">' + audience.date + '</span> </li>';
                                productHtml += '<li class="list-group-item">Heure début : <span class="float-end">' + audience.debut + '</span></li>';
                                productHtml += '<li class="list-group-item">Heure Fin : <span class="float-end">' + audience.fin + '</span></li>';
                                productHtml += '</div>';
                            productHtml += '<div class="row">';
                                productHtml += '<div class="mb-3 col-md-12">';
                                    productHtml += '<label class="form-label" for="resume">Résumé</label>';
                                    productHtml += '<textarea id="div_editor1_'+ audience.id +'"  name="resume" class="form-control" id="" cols="10" rows="3" required> '+ audience.resume +'</textarea>';
                                    productHtml += '</div>';
                                productHtml += '</div>';
                            productHtml += '</div>';
                        productHtml += '</div>';
                });

                // Ajouter le HTML généré à votre page
                $('#audiences_liste').html(productHtml);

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
            if (search.length >= 0) {
                $.ajax({
                url: '/client/search',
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
</script>

<script src="{{ asset('richtexteditor/rte.js') }}"></script>
<script src="{{ asset('richtexteditor/all_plugins.js') }}"></script>
<script>
    var editor1cfg = {}
	editor1cfg.toolbar = "basic";
	var editor1 = new RichTextEditor("#div_editor1", editor1cfg);
</script>
@endsection
