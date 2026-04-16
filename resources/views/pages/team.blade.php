<!-- Start Team
    ============================================= -->

@extends('layouts.app')

@section('title', 'Accueil')

@section('content')

    @include('partials.header')

    @include('partials.breadcrumb', [
        'title' => 'Notre équipe',
        'image' => asset('assets/image/bannier/service/4.jpg')
    ])

    <style>
        .sub-titles {
            color: #ff7a00;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 10px;
            border: 1px solid #ff7a00;
            padding: 5px 10px;
            display: inline-block;
            border-radius: 6px;
        }

        /* CARD */
        .team-card {
            background: #fff;
            border-radius: 12px;
            overflow: hidden;
            text-align: center;
            padding-bottom: 15px;
            transition: 0.3s ease;
        }

        /* image */
        .team-card .thumb {
            overflow: hidden;
            border-radius: 12px 12px 0 0;
        }

        .team-card .thumb img {
            width: 100%;
            height: 280px;
            object-fit: cover;
            border-radius: 12px 12px 0 0;
            transition: 0.4s ease;
        }

        /* hover image */
        .team-card:hover .thumb img {
            transform: scale(1.05);
        }

        /* info */
        .team-card .info {
            padding: 15px 10px;
        }

        /* role */
        .team-card .info span {
            color: #ff7a00;
            font-weight: 600;
            font-size: 13px;
            display: block;
            margin-bottom: 5px;
            letter-spacing: 0.5px;
        }

        /* name */
        .team-card .info h4 {
            font-size: 16px;
            margin: 0;
        }

        .team-card .info h4 a {
            color: #111;
            text-decoration: none;
            transition: 0.3s;
        }

        .team-card .info h4 a:hover {
            color: #ff7a00;
        }

        /* hover card léger */
        .team-card:hover {
            transform: translateY(-5px);
        }
    </style>
    <div class="team-style-onea-rea default-padding-top pb-70 pb-xs-0 bg-gray bg-cover"
         style="background-image: url(assets/img/shape/banner.jpg);">

        <div class="container">

            <!-- TITLE -->
            <div class="row">
                <div class="col-lg-8 offset-lg-2 text-center mb-40">
                    <h4 class="sub-titles">Notre équipe</h4>
                    <h2 style="font-weight:700;">Les experts Kit Service</h2>
                    <p style="color:#666;">
                        Une équipe professionnelle dédiée à la qualité et à la performance.
                    </p>
                </div>
            </div>

            <!-- GRID -->
            <div class="row justify-content-center g-4">

                <!-- CARD -->
                <div class="col-xl-3 col-md-6">
                    <div class="team-card">
                        <div class="thumb">
                            <img src="{{ asset('assets/image/galery/user.jpg') }}" alt="">
                        </div>
                        <div class="info">
                            <span>HIGH MANAGER</span>
                            <h4><a href="#">KALUMBU KUZO NELLY</a></h4>
                        </div>
                    </div>
                </div>

                <!-- CARD -->
                <div class="col-xl-3 col-md-6">
                    <div class="team-card">
                        <div class="thumb">
                            <img src="{{ asset('assets/image/galery/user.jpg') }}" alt="">
                        </div>
                        <div class="info">
                            <span>DIRECTEUR FINANCE</span>
                            <h4><a href="#">KAMPINGA KASONGO ROBIN</a></h4>
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </div>
    @include('partials.footer')
@endsection
