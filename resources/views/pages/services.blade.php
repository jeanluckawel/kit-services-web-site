@extends('layouts.app')

@section('title', 'Accueil')

@section('content')

    <style>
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
        'title' => 'Nos Services',
        'image' => asset('assets/image/bannier/service/3.jpg')
    ])

    <div class="services-style-one-area default-padding bg-gray bg-cover" style="background-image: url(assets/img/shape/banner.jpg);">
        <div class="center-shape" style="background-image: url(assets/img/shape/5.png);"></div>
        <div class="service-style-one-items">
            <div class="container">

                <div class="row align-center">
                    <div class="col-lg-8 mb-30 mb-xs-50 mb-md-50">

                        <h4 class="sub-titles">Nos Services</h4>

                        <h2 class="title split-text">
                            Des solutions sur mesure pour vos projets.
                        </h2>

                        <a href="{{ route('contact') }}" class="btn btn-orange">
                            Nous contacter
                        </a>
                    </div>

                    @foreach($services as $service)
                        <div class="col-lg-4 mb-30">
                        <div class="services-style-one-item wow fadeInUp">
                            <div class="icon">
                                <img src="{{ $service->icon }}" alt="{{ $service->slug }}">
                            </div>
                            <h4><a href="#">{{ $service->name }}</a></h4>
                            <p>
                                {{ $service->description }}
                            </p>
                            <div class="circle-number">{{ $service->id }}</div>
                        </div>
                    </div>
                    @endforeach
                </div>


            </div>
        </div>

    </div>


    @include('partials.footer')

@endsection
