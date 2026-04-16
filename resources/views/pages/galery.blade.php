@extends('layouts.app')

@section('title', 'Galerie')

@section('content')

    @include('partials.header')

    @include('partials.breadcrumb', [
        'title' => 'Notre Galerie',
        'image' => asset('assets/image/bannier/service/5.jpg')
    ])

    <style>
        .sub-titles {
            color: #ff7a00;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 20px;
            border: 1px solid #ff7a00;
            padding: 6px 12px;
            display: inline-block;
            border-radius: 6px;
        }

        .gallery-card {
            background: #fff;
            border-radius: 12px;
            overflow: hidden;
            transition: 0.3s ease;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        }

        .gallery-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }

        .gallery-thumb {
            width: 100%;
            height: 260px;
            overflow: hidden;
        }

        .gallery-thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: 0.4s ease;
        }

        .gallery-card:hover .gallery-thumb img {
            transform: scale(1.06);
        }

        .gallery-info {
            padding: 15px;
            text-align: center;
        }

        .gallery-info h5 {
            margin: 0;
            font-size: 16px;
            font-weight: 600;
            color: #111;
        }

        .gallery-info span {
            color: #ff7a00;
            font-size: 13px;
            font-weight: 500;
        }
    </style>

    <div class="default-padding bg-light">
        <div class="container">

            <!-- TITLE -->
            <div class="text-center mb-40">
                <h4 class="sub-titles">Notre Galerie</h4>
            </div>

            <!-- GRID -->
            <div class="row g-4">

                @foreach($galery as $gal)
                    <div class="col-xl-3 col-lg-4 col-md-6">
                        <div class="gallery-card">


                            <div class="gallery-thumb">
                                <img src="{{ asset($gal->picture) }}" alt="{{ $gal->name }}">
                            </div>


{{--                            <div class="gallery-info">--}}
{{--                                <span>{{ $gal->name }}</span>--}}
{{--                            </div>--}}

                        </div>
                    </div>

                @endforeach

            </div>

        </div>
    </div>

    @include('partials.footer')

@endsection
