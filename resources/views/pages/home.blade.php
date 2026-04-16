@extends('layouts.app')

@section('title', 'Home')

@section('content')


    <style>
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
    </style>


    @include('partials.header')

    <!-- Start Banner Area
    ============================================= -->
    <div class="banner-area banner-style-one shadow zoom-effect overflow-hidden text-light">
        <!-- Slider main container -->
        <div class="banner-fade">
            <!-- Additional required wrapper -->
            <div class="swiper-wrapper">

                <!-- Single Item -->
                <div class="swiper-slide banner-style-one">
                    <div class="banner-thumb bg-cover shadow theme" style="background: url({{ asset('assets/image/home/1.jpeg') }});"></div>
                    <div class="container">
                        <div class="row align-center">
                            <div class="col-xl-8 offset-xl-4">
                                <div class="content">
                                    <h4>Entreprise de confiance</h4>
                                    <h2>Votre partenaire stratégique en services en RDC</h2>
                                    <div class="button mt-40">
                                        <a href="{{ route('contact') }}" class="btn btn-orange">
                                            Nous contacter
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Shape -->
{{--                    <div class="banner-shape-bg">--}}
{{--                        <img src="assets/img/shape/1.png" alt="Shape">--}}
{{--                    </div>--}}
                    <!-- End Shape -->
                </div>
                <!-- End Single Item -->

                <!-- Single Item -->
                <div class="swiper-slide banner-style-one">
                    <div class="banner-thumb bg-cover shadow theme" style="background: url({{ asset('assets/image/home/2.jpg') }});"></div>
                    <div class="container">
                        <div class="row align-center">
                            <div class="col-xl-8 offset-xl-4">
                                <div class="content">
                                    <h4>Solutions efficaces</h4>
                                    <h2>Des services de qualité pour booster vos activités</h2>
                                    <div class="button mt-40">
                                        <a href="#" class="btn btn-orange">
                                            Nous contacter
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Shape -->
{{--                    <div class="banner-shape-bg">--}}
{{--                        <img src="assets/img/shape/1.png" alt="Shape">--}}
{{--                    </div>--}}
                    <!-- End Shape -->
                </div>
                <!-- End Single Item -->

            </div>

            <!-- Navigation -->
            <div class="swiper-button-prev">
                <i class="fas fa-angle-left"></i>
            </div>
            <div class="swiper-button-next">
                <i class="fas fa-angle-right"></i>
            </div>

        </div>
    </div>
    <!-- End Main -->

    <style>
        .sub-titles {
            color: #ff7a00;
            font-weight: 600;
            text-transform: uppercase;
            border: 1px solid #ff7a00;
            padding: 5px 12px;
            display: inline-block;
            border-radius: 6px;
        }
    </style>

    <!-- Start Features -->
    <div class="feature-style-two-area default-padding bottom-less">
        <div class="container">

            <!-- TITLE -->
            <div class="text-center mb-50">
                <h4 class="sub-titles">Nos Objectifs</h4>
                <h2>Des solutions efficaces pour nos clients</h2>
            </div>

            <div class="row">

                <!-- Objectif 1 -->
                <div class="col-lg-4 col-md-6 mb-30">
                    <div class="feature-style-two wow fadeInUp">
                        <div class="thumb">
                            <img src="assets/img/service/4.jpg" alt="">
                        </div>
                        <div class="info">
                            <i class="fas fa-industry"></i>
                            <h4>Sous-traitance de qualité</h4>
                            <p>
                                Offrir une sous-traitance abordable de produits de qualité,
                                avec des services basés sur une approche rentable et efficace.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Objectif 2 -->
                <div class="col-lg-4 col-md-6 mb-30">
                    <div class="feature-style-two wow fadeInUp" data-wow-delay="100ms">
                        <div class="thumb">
                            <img src="assets/img/service/5.jpg" alt="">
                        </div>
                        <div class="info">
                            <i class="fas fa-cogs"></i>
                            <h4>Optimisation de production</h4>
                            <p>
                                Aider nos clients à optimiser leur production en offrant
                                un service de qualité dans des délais compétitifs.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Objectif 3 -->
                <div class="col-lg-4 col-md-6 mb-30">
                    <div class="feature-style-two wow fadeInUp" data-wow-delay="200ms">
                        <div class="thumb">
                            <img src="assets/img/service/6.jpg" alt="">
                        </div>
                        <div class="info">
                            <i class="fas fa-users"></i>
                            <h4>Partenaire fiable</h4>
                            <p>
                                Être un partenaire fiable pour nos clients en matière
                                de gestion et de mise à disposition des ressources humaines.
                            </p>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
    <!-- End Features -->

    <!-- Start Blog
    ============================================= -->
    <div class="home-blog-area default-padding bottom-less bg-gray bg-cover" style="background-image: url(assets/img/shape/banner.jpg);">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 offset-lg-2">



                    <div class="site-heading text-center">
                        <h4 class="sub-titles">Blog & Actualités</h4>
                        <h2 class="title split-text">Nos dernières nouvelles</h2>
                        <div class="divider"></div>
                    </div>
                </div>
            </div>
        </div>

        <style>
            .blog-style-one .info h4 a {
                color: #111;
                position: relative;
                text-decoration: none;
                transition: 0.3s ease;
            }

            /* underline animé */
            .blog-style-one .info h4 a::after {
                content: "";
                position: absolute;
                left: 0;
                bottom: -3px;
                width: 0%;
                height: 2px;
                background: #ff7a00;
                transition: 0.3s ease;
            }

            /* hover */
            .blog-style-one:hover .info h4 a {
                color: #ff7a00;
            }

            .blog-style-one:hover .info h4 a::after {
                width: 100%;
            }
            .blog-style-one .thumb {
                width: 100%;
                height: 250px; /* taille fixe */
                overflow: hidden;
                border-radius: 10px;
            }

            .blog-style-one .thumb img {
                width: 100%;
                height: 100%;
                object-fit: cover; /* garde le bon ratio sans déformation */
                transition: 0.4s ease;
            }

            /* effet hover (optionnel) */
            .blog-style-one:hover .thumb img {
                transform: scale(1.05);
            }
        </style>


        <div class="container">
            <div class="row">

                @foreach($blogs as $blog)
                    <div class="col-xl-4 col-md-6 mb-30 wow fadeInUp">
                        <div class="blog-style-one">

                            <div class="thumb">
                                <a href="#">
                                    <img src="{{ asset($blog->image) }}" alt="">
                                </a>

                            </div>

                            <div class="info">
                                <div class="blog-meta">
                                    <ul>
                                        <li>
                                            <span>By </span>
                                            <a href="#">Admin</a>
                                        </li>
                                        <li>
                                            {{ $blog->created_at->format('d F Y') }}
                                        </li>
                                    </ul>
                                </div>

                                <h4>
                                    <a href="#">{{ $blog->title }}</a>
                                </h4>

                                <p>{{ $blog->description }}</p>

{{--                                <a href="#" class="btn-animate">--}}
{{--                            <span class="circle">--}}
{{--                                <span class="icon arrow"></span>--}}
{{--                            </span>--}}
{{--                                    <span class="button-text">Lire plus</span>--}}
{{--                                </a>--}}
                            </div>

                        </div>
                    </div>
                @endforeach

            </div>
        </div>

    </div>
    <!-- End Blog  -->


    @include('partials.footer')

@endsection
