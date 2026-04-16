@extends('layouts.app')

@section('title', 'Contact')

@section('content')

    <style>

        .email-link {
            color: #ff7a00;
            font-weight: 500;
            text-decoration: none;
            transition: 0.3s;
        }

        .email-link:hover {
            color: #e66a00;
            text-decoration: underline;
        }
        .circle-number {
            width: 50px;
            height: 50px;
            border-radius: 100%;
            background: #ff6600;
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
        }
        .btn-orange {
            background-color: #ff7a00;
            color: #fff;
            border: none;
            transition: 0.3s;
        }

        .btn-orange:hover {
            background-color: #e66900;
            color: #fff;
        }
        .sub-titles {
            color: #ff7a00;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 10px;

            border: 1px solid #ff7a00;
            padding: 5px 10px;
            display: inline-block;
            border-radius: 4px;
        }
    </style>



    @include('partials.header')

    @include('partials.breadcrumb', [
        'title' => 'Contact',
        'image' => asset('assets/image/bannier/service/6.jpg')
    ])



    <div class="contact-style-one-area overflow-hidden default-padding">

        <div class="container">
            <div class="row align-center">

                <!-- INFOS -->
                <div class="contact-stye-one col-lg-5 mb-md-50 mb-xs-20">

                    <div class="contact-style-one-info">
                        <h2 class="split-text">Informations de Contact</h2>

                        <ul>

                            <!-- TELEPHONE -->
                            <li class="wow fadeInUp">
                                <div class="icon">
                            <span class="icon-bg" >
                                <i class="fas fa-phone-alt" style="color: white;"></i>
                            </span>
                                </div>
                                <div class="content">
                                    <h5 class="title">Téléphones</h5>
                                    <a href="#">+243 822 437 448</a><br>
                                    <a href="#">+243 859 149 687</a><br>
                                    <a href="#">+243 996 804 066</a><br>
                                    <a href="#">+243 812 519 207</a>
                                </div>
                            </li>

                            <!-- ADRESSE -->
                            <li class="wow fadeInUp" data-wow-delay="300ms">
                                <div class="icon">
                            <span class="icon-bg">
                                <i class="fas fa-map-marker-alt" style="color: white;"></i>
                            </span>
                                </div>
                                <div class="info">
                                    <h5 class="title">Adresse</h5>
                                    <p>
                                        1627 B Avenue Kami Na<br>
                                        Commune de Manika<br>
                                        Ville de Kolwezi, Province du Lualaba
                                    </p>
                                </div>
                            </li>

                            <!-- EMAIL -->
                            <li class="wow fadeInUp" data-wow-delay="500ms">
                                <div class="icon">
                            <span class="icon-bg">
                                <i class="fas fa-envelope-open-text" style="color: white;"></i>
                            </span>
                                </div>
                                <div class="info">
                                    <h5 class="title">Email</h5>
                                    <a href="mailto:kitservicel7@gmail.com">kitservicel7@gmail.com</a>
                                </div>
                            </li>

                            <!-- INFOS LEGALES -->
                            <li class="wow fadeInUp" data-wow-delay="700ms">
                                <div class="icon">
                            <span class="icon-bg" >
                                <i class="fas fa-file-alt" style="color: white;"></i>
                            </span>
                                </div>
                                <div class="info">
                                    <h5 class="title">Informations légales</h5>
                                    <p>
                                        RCCM : CD/LSH/RCCM/20-8-00584<br>
                                        ID NAT : 05-H5300-N87645R
                                    </p>
                                </div>
                            </li>

                        </ul>
                    </div>
                </div>

                <!-- FORMULAIRE -->
                <div class="contact-stye-one col-lg-7 pl-60 pl-md-15 pl-xs-15">
                    <div class="contact-form-style-one">
                        <h4 class="sub-titles">Une question ?</h4>

                        <h2 class="title">Envoyez-nous un message</h2>

                        <form action="#" method="POST" class="contact-form">

                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="form-group">
                                        <input class="form-control" name="name" placeholder="Nom complet" type="text">
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <input class="form-control" name="email" placeholder="Email*" type="email">
                                    </div>
                                </div>

                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <input class="form-control" name="phone" placeholder="Téléphone" type="text">
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="form-group comments">
                                        <textarea class="form-control" name="comments" placeholder="Décrivez votre besoin *"></textarea>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-lg-12">
                                    <a href="#" class="btn btn-orange">
                                        <i class="fa fa-paper-plane"></i>  Nous contacter
                                    </a>
                                </div>
                            </div>

                            <div class="col-lg-12 alert-notification">
                                <div class="alert-msg"></div>
                            </div>

                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>

    @include('partials.footer')

@endsection
