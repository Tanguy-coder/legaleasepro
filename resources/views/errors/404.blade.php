<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>404</title>
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
        <link rel="stylesheet" href="{{ asset('css/animate.css') }}">
        <link rel="stylesheet" href="{{ asset('css/custom.css') }}">
</head>

<body class="app animated fadeInUp">
    <div class='pos-a t-0 l-0 bgc-white w-100 h-100 d-f fxd-r fxw-w ai-c jc-c pos-r p-30'>
        <div class='mR-60'>
            <img alt='#' src='{{ asset("assets/static/images/404.png") }}' />
        </div>

        <div class='d-f jc-c fxd-c'>
            <h1 class='mB-30 fw-900 lh-1 c-red-500' style="font-size: 60px;">404</h1>
            <h3 class='mB-10 fsz-lg c-grey-900 tt-c'>Oops Page Non Trouvée</h3>
            <p class='mB-30 fsz-def c-grey-700'>La page à la quelle vous voulez accéder n'existe pas.</p>
            <div>
                <a href="/" type='primary' class='btn btn-primary'>Revenir à l'acceuil</a>
            </div>
        </div>
    </div>
    @vite(['public/assets/styles/index.scss', 'public/assets/scripts/index.js'])
</body>

</html>
