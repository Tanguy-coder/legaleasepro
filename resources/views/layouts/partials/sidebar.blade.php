<div class="sidebar-inner">
    <!-- ### $Sidebar Header ### -->
    <div class="sidebar-logo">
        <div class="peers ai-c fxw-nw">
            <div class="peer peer-greed">
                <a class="sidebar-link td-n" href="/">
                    <div class="peers ai-c fxw-nw">
                        <div class="peer">
                            <div class="logo">
                                <img src="{{ asset('assets/static/images/logo.png') }}" alt="">
                            </div>
                        </div>
                        <div class="peer peer-greed">
                            <h5 class="lh-1 mB-0 logo-text">LEGALEASEPRO</h5>
                        </div>
                    </div>
                </a>
            </div>
            <div class="peer">
                <div class="mobile-toggle sidebar-toggle">
                    <a href="" class="td-n">
                        <i class="ti-arrow-circle-left"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- ### $Sidebar Menu ### -->
    <ul class="sidebar-menu scrollable pos-r">
        <li class="nav-item mT-30 actived">
            <a class="sidebar-link" href="/">
                <span class="icon-holder">
                    <i class="c-blue-500 ti-home"></i>
                </span>
                <span class="title">Dashboard</span>
            </a>
        </li>

        <li class="nav-item dropdown">
            <a class="dropdown-toggle" href="javascript:void(0);">
                <span class="icon-holder">
                    <i class="c-orange-900 ti-user"></i>
                </span>
                <span class="title">Clientèle</span>
                <span class="arrow">
                    <i class="ti-angle-right"></i>
                </span>
            </a>
            <ul class="dropdown-menu">
               <li class="nav-item">
                    <a class='sidebar-link' href="{{ route('clients.create') }}">

                        <span class="title">Nouveau client</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a class='sidebar-link' href="{{ route('clients.index') }}">

                        <span class="title">Liste des clients</span>
                    </a>
                </li>
            </ul>
        </li>

        <li class="nav-item dropdown {{ Request::routeIs('dossiers*') || Request::routeIs('categories*') ? 'active' : '' }}">
            <a class="dropdown-toggle dro" href="javascript:void(0);">
                <span class="icon-holder">
                    <i class="c-blue-500 ti-calendar"></i>
                </span>
                <span class="title">Agenda</span>
                <span class="arrow">
                    <i class="ti-angle-right"></i>
                </span>
            </a>
            <ul class="dropdown-menu">
                <li class="nav-item">
                    <a class='sidebar-link' href="{{ route('calendrier') }}">

                        <span class="title">Calendrier</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a class='sidebar-link' href="{{ route('rdvs.index') }}">

                        <span class="title">Rendez-vous</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a class='sidebar-link' href="{{ route('audiences.index') }}">

                        <span class="title">Entretiens</span>
                    </a>
                </li>

            </ul>
        </li>

        <li class="nav-item dropdown {{ Request::routeIs('dossiers*') || Request::routeIs('categories*') ? 'active' : '' }}">
            <a class="dropdown-toggle" href="javascript:void(0);">
                <span class="icon-holder">
                    <i class="c-yellow-900 ti-folder"></i>
                </span>
                <span
                    class="title {{ Request::routeIs('dossiers*') || Request::routeIs('categories*') ? 'c-purple-500 text-decoration-underline' : '' }}">Dossiers</span>
                <span class="arrow">
                    <i class="ti-angle-right"></i>
                </span>
            </a>
            <ul class="dropdown-menu"
                style="{{ Request::routeIs('dossiers*') || Request::routeIs('categories*') || Request::routeIs('assi*') ? 'display: block;' : '' }}">
                <li class="nav-item {{ Request::routeIs('dossiers*') ? 'active' : '' }}">
                    <a class='sidebar-link' href="{{ route('dossiers') }}">
                        <span class="title">Voir les dossiers</span>
                    </a>
                </li>

                <li class="nav-item {{ Request::routeIs('renvoie*') ? 'active' : '' }}">
                    <a class='sidebar-link' href="{{ route('renvoie.index') }}">
                        <span class="title">Liste des renvois</span>
                    </a>
                </li>

                <li class="nav-item {{ Request::routeIs('categories*') ? 'active' : '' }}">
                    <a class='sidebar-link' href="{{ route('categories.index') }}">
                        <span class="title">Catégorie dossiers</span>
                    </a>
                </li>

                {{-- <li class="nav-item">
                    <a class='sidebar-link' href="{{ route('traitement') }}">
                        <span class="title">Traitements</span>
                    </a>
                </li> --}}
            </ul>
        </li>

        <li class="nav-item dropdown">
            <a class="dropdown-toggle" href="javascript:void(0);">
                <span class="icon-holder">
                    <i class="c-green-900 ti-files"></i>
                </span>
                <span class="title">Documents</span>
                <span class="arrow">
                    <i class="ti-angle-right"></i>
                </span>
            </a>
            <ul class="dropdown-menu">
                <li class="nav-item">
                    <a class='sidebar-link' href="{{ route('documents.recherche') }}">
                        <span class="title">Recherche</span>
                    </a>
                </li>
            </ul>
        </li>

        <li class="nav-item dropdown">
            <a class="dropdown-toggle" href="javascript:void(0);">
                <span class="icon-holder">
                    <i class="c-red-500 ti-archive"></i>
                </span>
                <span class="title">Archivage</span>
                <span class="arrow">
                    <i class="ti-angle-right"></i>
                </span>
            </a>
            <ul class="dropdown-menu">
                <li class="nav-item">
                    <a class='sidebar-link' href="{{ route('dossiers.archives') }}">

                        <span class="title">Archives</span>
                    </a>
                </li>
            </ul>
        </li>

        <li class="nav-item dropdown">
            <a class="dropdown-toggle" href="javascript:void(0);">
                <span class="icon-holder">
                    <i class="c-red-500 ti-money"></i>
                </span>
                <span class="title">Caisse</span>
                <span class="arrow">
                    <i class="ti-angle-right"></i>
                </span>
            </a>
            <ul class="dropdown-menu">
                <li class="nav-item">
                    <a class='sidebar-link' href="{{ route('reglements.index') }}">

                        <span class="title">Règlements</span>
                    </a>
                </li>
            </ul>
        </li>

        <li class="nav-item dropdown">
            <a class="dropdown-toggle" href="javascript:void(0);">
                <span class="icon-holder">
                    <i class="c-red-500 fa fa-home"></i>
                </span>
                <span class="title">Administrations</span>
                <span class="arrow">
                    <i class="ti-angle-right"></i>
                </span>
            </a>
            <ul class="dropdown-menu">
                <li class="nav-item">
                    <a class='sidebar-link' href="{{ route('users.create') }}">
                        <span class="title">Créer un utilisateur</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class='sidebar-link' href="{{ route('users.index') }}">
                        <span class="title">Utilisateurs</span>
                    </a>
                </li>
            </ul>
        </li>



    </ul>
</div>
