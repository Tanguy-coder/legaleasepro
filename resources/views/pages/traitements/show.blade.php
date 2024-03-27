@extends('layouts.base')

@section('title')
    info dtraitement
@endsection

@section('content')
    <div class="masonry-item col-md-8 offset-md-2 mt-5">
        <div class="bgc-white  bd shadow p-3 m-5 mt-3 bg-body rounded">
            <h5 class="c-grey-900 text-center"> Information du Traitement {{ $item->libelle }} </h5>
            <div class="mT-30">
                <ul class="list-group list-group-flush h6">
                    <li class="list-group-item-action list-group-item d-flex justify-content-between align-items-center">
                        LIBELLE :
                        <span > {{ $item->libelle }}</span>
                    </li>
                    <li class="list-group-item-action list-group-item d-flex justify-content-between align-items-center">
                        RESUME :
                        <span >{{ $item->resume }}</span>
                    </li>
                    <li class="list-group-item-action list-group-item d-flex justify-content-between align-items-center">
                        TYPE :
                        <span>
                            @if ($item->type == 1)
                                Model
                            @endif
                            @if ($item->type == 2)
                                Preuve
                            @endif
                            @if ($item->type == 3)
                                Constat
                            @endif
                        </span>
                    </li>
                   @if($item->type == 1)
                    <li class="list-group-item-action list-group-item d-flex justify-content-between align-items-center">
                        MODEL :
                        <span >{!! $item->model_constat !!}</span>
                    </li>
                   @endif
                    @if($item->type == 3)
                    <li class="list-group-item-action list-group-item d-flex justify-content-between align-items-center">
                        CONSTAT :
                        <span >{!! $item->model_constat !!}</span>
                    </li>
                   @endif
                    @if ($item->type==2)
                        <li class="list-group-item-action list-group-item d-flex justify-content-between align-items-center">
                            PREUVE :
                            <span > <a class="btn btn-sm btn-secondary mb-2 {{!!$item->preuve?'':'disabled'}}" {{!$item->preuve?:'disabled'}} target="_blank" href="{{ asset('/storage/'.$item->preuve) }}" > <i class=" fa fa-eye" aria-hidden="true" ></i> voir la carte</a>
                                {{-- <a class="btn btn-sm btn-primary mb-2 {{!!$client->urlCarte?'':'disabled'}}" {{!$client->urlCarte?:'disabled'}} href="{{ route('clients.download',$item->id) }}"> <i class=" fa fa-download" aria-hidden="true" ></i> télécharger la carte</a> --}}
                            </span>
                        </li>
                    @endif

                </ul>

            </div>
        </div>
    </div>
@endsection
