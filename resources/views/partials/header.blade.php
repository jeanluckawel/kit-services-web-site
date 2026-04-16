{{--<style>--}}
{{--    .btn-orange {--}}
{{--        background-color: #ff7a00;--}}
{{--        color: #fff;--}}
{{--        border: none;--}}
{{--        transition: 0.3s;--}}
{{--    }--}}

{{--    .btn-orange:hover {--}}
{{--        background-color: #e66900;--}}
{{--        color: #fff;--}}
{{--    }--}}


{{--    .top-bar-area {--}}
{{--        background-color: #ff7a00;--}}
{{--        padding: 8px 0;--}}
{{--        font-size: 14px;--}}
{{--    }--}}

{{--    .top-bar-area .top-info {--}}
{{--        display: flex;--}}
{{--        align-items: center;--}}
{{--        gap: 8px;--}}
{{--    }--}}

{{--    .top-bar-area a {--}}
{{--        color: #fff;--}}
{{--        text-decoration: none;--}}
{{--        transition: 0.3s;--}}
{{--    }--}}

{{--    .top-bar-area a:hover {--}}
{{--        color: #000;--}}
{{--    }--}}

{{--    .top-bar-area i {--}}
{{--        color: #fff;--}}
{{--    }--}}
{{--</style>--}}

{{--<div class="top-bar-area top-bar-style-one text-light">--}}
{{--    <div class="container">--}}
{{--        <div class="row align-items-center">--}}

{{--            <!-- Adresse -->--}}
{{--            <div class="col-lg-6 col-md-6">--}}
{{--                <div class="top-info">--}}
{{--                    <i class="fas fa-map-marker-alt"></i>--}}
{{--                    Avenue des Services, Kolweziddd--}}
{{--                </div>--}}
{{--            </div>--}}

{{--            <!-- Contact -->--}}
{{--            <div class="col-lg-6 col-md-6 text-end">--}}
{{--                <div class="top-info">--}}
{{--                    <a href="tel:+243000000000">--}}
{{--                        <i class="fas fa-phone-alt"></i>--}}
{{--                        +243 000 000 000--}}
{{--                    </a>--}}
{{--                </div>--}}
{{--            </div>--}}

{{--        </div>--}}
{{--    </div>--}}
{{--</div>--}}

{{--<header>--}}
{{--    <!-- Start Navigation -->--}}
{{--    <nav class="navbar mobile-sidenav navbar-style-one navbar-sticky navbar-default validnavs white navbar-fixed no-background">--}}

{{--        <div class="container">--}}
{{--            <div class="row align-center">--}}

{{--                <!-- Start Header Navigation -->--}}
{{--                <div class="col-xl-2 col-lg-3 col-md-2 col-sm-1 col-1">--}}
{{--                    <div class="navbar-header">--}}
{{--                        <button type="button" class="navbar-toggle" data-toggle="collapse" data-target="#navbar-menu">--}}
{{--                            <i class="fa fa-bars"></i>--}}
{{--                        </button>--}}
{{--                        <a class="navbar-brand" href="index.html">--}}
{{--                            <img src="assets/img/logo.png" class="logo" alt="Logo">--}}
{{--                        </a>--}}
{{--                    </div>--}}
{{--                </div>--}}
{{--                <!-- End Header Navigation -->--}}

{{--                <!-- Collect the nav links, forms, and other content for toggling -->--}}
{{--                <div class="col-xl-6 offset-xl-1 col-lg-6 col-md-4 col-sm-4 col-4">--}}
{{--                    <div class="collapse navbar-collapse" id="navbar-menu">--}}

{{--                        <img src="assets/img/logo.png" alt="Logo">--}}
{{--                        <button type="button" class="navbar-toggle" data-toggle="collapse" data-target="#navbar-menu">--}}
{{--                            <i class="fa fa-times"></i>--}}
{{--                        </button>--}}

{{--                        <ul class="nav navbar-nav navbar-center" data-in="fadeInDown" data-out="fadeOutUp">--}}
{{--                            <li><a href="{{ url('/') }}">Accueil</a></li>--}}
{{--                            <li><a href="{{ route('service.index')  }}">Service</a></li>--}}
{{--                            <li><a href="{{ route('team') }}">Équipe</a></li>--}}
{{--                            <li><a href="{{ route('about') }}">À propos</a></li>--}}
{{--                            <li><a href="{{ route('galery') }}">Galerie</a></li>--}}
{{--                        </ul>--}}
{{--                    </div>--}}
{{--                </div>--}}
{{--                <!-- /.navbar-collapse -->--}}

{{--                <div class="col-xl-3 col-lg-3 col-md-6 col-sm-7 col-7">--}}
{{--                    <div class="attr-right">--}}
{{--                        <!-- Start Atribute Navigation -->--}}
{{--                        <div class="attr-nav">--}}
{{--                            <ul>--}}
{{--                                <li>--}}
{{--                                    <a href="{{ route('contact') }}" >Contact</a>--}}
{{--                                </li>--}}

{{--                            </ul>--}}
{{--                        </div>--}}
{{--                        <!-- End Atribute Navigation -->--}}

{{--                    </div>--}}
{{--                </div>--}}

{{--            </div>--}}
{{--            <!-- Main Nav -->--}}

{{--            <!-- Overlay screen for menu -->--}}
{{--            <div class="overlay-screen"></div>--}}
{{--            <!-- End Overlay screen for menu -->--}}
{{--        </div>--}}
{{--    </nav>--}}
{{--    <!-- End Navigation -->--}}
{{--</header>--}}


<!-- End Header Top -->

<!-- Header
============================================= -->
<header>




    <!-- Start Navigation -->
    <nav class="navbar mobile-sidenav navbar-style-one navbar-sticky navbar-default validnavs white navbar-fixed no-background">

        <div class="container">
            <div class="row align-center">

                <!-- Start Header Navigation -->
                <div class="col-xl-2 col-lg-3 col-md-2 col-sm-1 col-1">
                    <div class="navbar-header">
                        <button type="button" class="navbar-toggle" data-toggle="collapse" data-target="#navbar-menu">
                            <i class="fa fa-bars"></i>
                        </button>
                        <a class="navbar-brand" href="{{ asset('/') }}">
                            <img src="{{ asset('assets/image/logo/img.png') }}"  alt="Logo">
                        </a>
                    </div>
                </div>
                <!-- End Header Navigation -->

                <!-- Collect the nav links, forms, and other content for toggling -->
                <div class="col-xl-6 offset-xl-1 col-lg-6 col-md-4 col-sm-4 col-4">
                    <div class="collapse navbar-collapse" id="navbar-menu">

                        <img src="{{ asset('assets/image/logo/img.png') }}" alt="Logo">
                        <button type="button" class="navbar-toggle" data-toggle="collapse" data-target="#navbar-menu">
                            <i class="fa fa-times"></i>
                        </button>

                        <ul class="nav navbar-nav navbar-center" data-in="fadeInDown" data-out="fadeOutUp">
                            <li><a href="{{ url('') }}">Accueil</a></li>
                            <li><a href="{{ route('service.index') }}">Services</a></li>
                            <li><a href="{{ route('about') }}">À propos</a></li>
                            <li><a href="{{ route('team') }}">Équipe</a></li>
                            <li><a href="{{ route('galery') }}">Galerie</a></li>
                        </ul>
                    </div>
                </div>
                <!-- /.navbar-collapse -->

                <div class="col-xl-3 col-lg-3 col-md-6 col-sm-7 col-7">
                    <div class="attr-right">
                        <!-- Start Atribute Navigation -->
                        <div class="attr-nav">
                            <ul>
                                <li>
                                    <a href="{{ route('contact') }}" class="btn-orange">
                                        Contact
                                    </a>
                                </li>

                            </ul>
                        </div>
                        <!-- End Atribute Navigation -->

                    </div>
                </div>

            </div>
            <!-- Main Nav -->

            <!-- Overlay screen for menu -->
            <div class="overlay-screen"></div>
            <!-- End Overlay screen for menu -->
        </div>
    </nav>
    <!-- End Navigation -->
</header>
<!-- End Header -->
