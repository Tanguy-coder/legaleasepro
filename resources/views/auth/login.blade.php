<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Se connecter</title>
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/animate.css') }}">
    <link rel="stylesheet" href="{{ asset('css/custom.css') }}">
    <link rel="stylesheet" href="{{ asset('build/assets/index-BE-xmzq3.css') }}">
    <link rel="stylesheet" href="{{ asset('build/assets/index-DV025laN.css') }}">
</head>

<body class="app animated fadeInUp">
    <div class="peers ai-s fxw-nw h-100vh">
        <div class="d-n@sm- peer peer-greed h-100 pos-r bgr-n bgpX-c bgpY-c bgsz-cv"
            style='background-image: url("assets/images/banner.jpg")'>
            <div class="pos-a centerXY">
                <div class="bgc-white bdrs-50p pos-r" style='width: 120px; height: 120px;'>
                    <img class="pos-a centerXY" src="assets/static/images/logo.png" alt="">
                </div>
            </div>
        </div>
        <div class="col-12 col-md-4 peer pX-40 pY-80 h-100 bgc-white scrollable pos-r" style='min-width: 320px;'>
            <h4 class="fw-300 c-grey-900 mB-40">Informations de connexion</h4>
            <form action="{{ route('login') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="text-normal text-dark form-label">Username</label>
                    <input type="text" class="form-control" name="pseudo" placeholder="John46" required>
                </div>
                <div class="mb-3">
                    <label class="text-normal text-dark form-label">Password</label>
                    <input type="password" class="form-control" name="password" placeholder="Password" required>
                </div>
                <div class="">
                    <div class="peers ai-c jc-sb fxw-nw">
                        <div class="peer">
                            <div class="checkbox checkbox-circle checkbox-info peers ai-c">
                                <input type="checkbox" id="inputCall1" name="remember" class="peer">
                                <label for="inputCall1" class=" peers peer-greed js-sb ai-c form-label">
                                    <span class="peer peer-greed">Se souvenir de moi</span>
                                </label>
                            </div>
                        </div>
                        <div class="peer">
                            <button type="submit" class="btn btn-primary btn-color"> <i class="fa fa-sign-in" aria-hidden="true"></i> Connexion</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</body>
{{-- @vite(['public/assets/styles/index.scss', 'public/assets/scripts/index.js']) --}}
<script src="{{ asset('build/assets/index-DRBa4HQm.js') }}"></script>
</html>
