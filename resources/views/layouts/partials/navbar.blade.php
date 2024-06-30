<div class="header navbar mb-5">
    <div class="header-container">
        <ul class="nav-left">
            <li class="active">
                <a id='sidebar-toggle' class="sidebar-toggle active" href="javascript:void(0);">
                    <i class="ti-menu"></i>
                </a>
            </li>
            <li class="search-box">
                <a class="search-toggle no-pdd-right" href="javascript:void(0);">
                    <i class="search-icon ti-search pdd-right-10"></i>
                    <i class="search-icon-close ti-close pdd-right-10"></i>
                </a>
            </li>
            <li class="search-input">
                <input class="form-control" type="text" placeholder="Search...">
            </li>

            <li class="text-end">
                <a href="{{ route('calendrier') }}">
                    <i class="fa fa-calendar text-primary" aria-hidden="true"></i>
                    <span class="counter text-danger">{{ App\Models\Rdv::where('deja',0)->count() }}</span>
                </a>
            </li>

            @guest
            @else
            <li class="text-end">
                <a href="#" class="dropdown-toggle no-after peers fxw-nw ai-c lh-1 me-3" data-bs-toggle="dropdown">
                    <div class="peer me-2 text-success">
                        {{-- <img class="w-2r bdrs-50p" src="https://randomuser.me/api/portraits/men/10.jpg" alt="">
                        --}}
                        Vous êts connecté en tant que :
                    </div>
                    <div class="peer">
                        <span class="fsz-sm c-grey-900 text-uppercase fw-bold text-danger">{{ Auth::user()->name
                            }}</span>
                    </div>
                    <div class="peer mr-2">
                        <span class="fsz-sm c-grey-900 text-uppercase fw-bold">&#128525;</span>
                    </div>

                    {{-- <div class="peer float-end">
                        <span class="fsz-sm c-grey-900 text-uppercase fw-bold"><i class="fa fa-calendar" aria-hidden="true"></i></span>
                    </div> --}}

                </a>
            </li>
            @endguest
        </ul>
        <ul class="nav-right">


            <li class="dropdown">
                @guest
                <div class="mt-3 me-5">
                    <div class="peer mR-1 d-inline">
                        <a class="btn btn-primary btn-sm" href="{{route('login')}}"><i
                                class="fa fa-sign-in"></i>&nbsp;Se
                            connecter</a>
                    </div>
                    {{-- <div class="ms-1 d-inline">
                        <a class="btn btn-secondary btn-sm" href="{{ route('register') }}"><i
                                class="fa fa-register">S'enregistrer</i></a>
                    </div> --}}
                </div>
                @else



                <div class="mt-3 me-5 row">

                    <div class="peer mR- d-inline">
                        <form action="{{ route('logout') }}" method="post">
                            @csrf
                            <button class="btn btn-sm btn-danger" type="submit"><i class="fa fa-sign-out"
                                    aria-hidden="true"></i>Se
                                déconnecter</button>
                        </form>
                    </div>
                </div>

                @endguest

            </li>
        </ul>
    </div>
</div>
