<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>LEGALEASEPRO::@yield('title')</title>
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/select2-bootstrap-5-theme.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/buttons.bootstrap5.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/dataTables.bootstrap5.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/select2.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/animate.css') }}">
    <link rel="stylesheet" href="{{ asset('css/custom.css') }}">
    <link rel="stylesheet" href="{{ asset('build/assets/index-BE-xmzq3.css') }}">
    <link rel="stylesheet" href="{{ asset('build/assets/index-DV025laN.css') }}">


    @yield('extra-css')

</head>

<body class="app animated fadeInUp">
    <!-- @TOC -->
    <!-- =================================================== -->
    <!--
      + @Page Loader
      + @App Content
          - #Left Sidebar
              > $Sidebar Header
              > $Sidebar Menu

          - #Main
              > $Topbar
              > $App Screen Content
    -->

    <!-- @Page Loader -->
    <!-- =================================================== -->
    {{-- <div id='loader'>
        <div class="spinner"></div>
    </div> --}}

    {{-- <script>
        window.addEventListener('load', function load() {
            const loader = document.getElementById('loader');
            setTimeout(function() {
                loader.classList.add('fadeOut');
            }, 300);
        });
    </script> --}}

    <!-- @App Content -->
    <!-- =================================================== -->
    <div>
        <!-- #Left Sidebar ==================== -->
        <div class="sidebar">
            @include('layouts.partials.sidebar')
        </div>

        <!-- #Main ============================ -->
        <div class="page-container">
            <!-- ### $Topbar ### -->
            <div class="header navbar">
                @include('layouts.partials.navbar')
            </div>

            <!-- ### $App Screen Content ### -->
            <main class='main-content bgc-grey-100'>
                @if (session('delete'))
                    <div class="alert alert-danger alert-dismissible fade show mt-1 text-center " role="alert">
                        <i class="me-2 fa fa-trash c-red-900"></i>{{ session('delete') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show mt-1 text-center " role="alert"">
                        <i class=" me-2 fa fa-check c-green-800"></i>
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
                @if (session('update'))
                    <div class="alert alert-info alert-dismissible fade show mt-1 text-center" role="alert"">
                        <i class=" me-2 fa fa-info c-blue-800"></i>
                        {{ session('update') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @if (session('warning'))
                    <div class="alert alert-warning alert-dismissible fade show mt-1" role="alert"">
                        <i class=" me-2 fa fa-check c-green-800"></i>
                        {{ session('warning') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
                <br>
                @yield('content')
            </main>

            <!-- ### $App Screen Footer ### -->
            @include('layouts.partials.footer')
        </div>
    </div>

    {{-- @vite(['public/assets/styles/index.scss', 'public/assets/scripts/index.js']) --}}
    <script src="{{ asset('build/assets/index-DRBa4HQm.js') }}"></script>
    <!-- Scripts -->
    <script src="{{ asset('js/jquery.slim.min.js') }}"></script>
    <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('js/select2.min.js') }}"></script>

<script src="{{ asset('js/sweetalert2@11.js') }}"></script>
<script src="{{ asset('js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('js/dataTables.bootstrap5.min.js') }}"></script>
<script src="{{ asset('js/dataTables.buttons.min.js') }}"></script>
<script src="{{ asset('js/buttons.bootstrap5.min.js') }}"></script>
<script src="{{ asset('js/jszip.min.js') }}"></script>
<script src="{{ asset('js/pdfmake.min.js') }}"></script>
<script src="{{ asset('js/vfs_fonts.js') }}"></script>
<script src="{{ asset('js/buttons.html5.min.js') }}"></script>
<script src="{{ asset('js/buttons.print.min.js') }}"></script>
<script src="{{ asset('js/buttons.colVis.min.js') }}"></script>
<script>
    $(document).ready(function() {
    var table = $('#example').DataTable( {
    lengthChange: false,
    //
    } );

    table.buttons().container()
            .appendTo('#example_wrapper .col-md-6:eq(0)');
    });
    </script>


    <script>
        $('#basic-usage').select2({
            theme: "bootstrap-5",
            width: $(this).data('width') ? $(this).data('width') : $(this).hasClass('w-100') ? '100%' : 'style',
            placeholder: $(this).data('placeholder'),
        });
    </script>

    <script>
        // Fonction pour confirmer la
        function confirmer(event, url,title,icon) {
            event.preventDefault();
            Swal.fire({
                title: title,
                text: "Vous ne pourrez peut-être pas revenir en arrière!",
                icon: icon,
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Oui!',
                cancelButtonText: 'Annuler'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Si l'utilisateur clique sur "Oui, supprimer", vous pouvez rediriger l'utilisateur vers une autre page
                    window.location.href = url; // Redirection vers l'URL spécifiée
                }
            });
        }
    </script>

    @yield('extra-js')
</body>

</html>
