<!-- Start About
    ============================================= -->

@extends('layouts.app')

@section('title', 'Accueil')

@section('content')

    @include('partials.header')

    @include('partials.breadcrumb', [
        'title' => 'À propos de nous',
        'image' => asset('assets/image/bannier/service/2.jpg')
    ])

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
    .about-card {
        background-color: #ff7a00;
        border-radius: 10px;
        padding: 20px;
        color: #fff;
    }

    .about-card .icon i {
        color: #fff;
    }

    .about-card .medium {
        color: #fff;
    }
    /* Bouton actif */
    .accordion-button:not(.collapsed) {
        background-color: #ff7a00 !important;
        color: #fff !important;
    }

    /* Icône (flèche) en blanc */
    .accordion-button:not(.collapsed)::after {
        filter: brightness(0) invert(1);
    }

    /* Hover */
    .accordion-button:hover {
        background-color: #ff7a00;
        color: black;
    }

    /* Bordure */
    .accordion-button {
        border: none;
        box-shadow: none;
    }

    /* Focus */
    .accordion-button:focus {
        box-shadow: none;
    }
</style>

<div class="about-style-one-area default-padding">
    <div class="shape-animated-left">
    </div>
    <div class="container">
        <div class="row align-center">
            <div class="about-style-one col-xl-5 col-lg-6">
                <div class="about-thumb">
                    <img class="wow fadeInRight" src="{{ asset('assets/image/about/1.jpg') }}" alt="Image Not Found">
                    <div class="about-card wow fadeInUp" data-wow-delay="500ms">
                        <ul>
                            <li>
                                <div class="fun-fact">
                                    <div class="counter">
                                        <div class="timer" data-to="50" data-speed="2000">50</div>
                                        <div class="operator">+</div>
                                    </div>
                                    <span class="medium">Clients</span>
                                </div>
                            </li>

                            <li>
                                <div class="fun-fact">
                                    <div class="counter">
                                        <div class="timer" data-to="120" data-speed="2000">120</div>
                                        <div class="operator">+</div>
                                    </div>
                                    <span class="medium">Projets réalisés</span>
                                </div>
                            </li>
                        </ul>
                    </div>

                </div>
            </div>
            <div class="about-style-one col-xl-6 col-lg-5 offset-xl-1 offset-lg-1">
                <h4 class="sub-titles">À propos de nous</h4>
                <h2 class="title split-text mb-25">Votre partenaire de confiance</h2>

                <div class="wow fadeInUp" data-wow-delay="200ms">
                    <p>
                        Kit Service Sarl est une entreprise 100% congolaise spécialisée dans la prestation de services et la facilitation des affaires en RDC. Basée à Kolwezi, elle accompagne les organisations avec des solutions efficaces, adaptées et orientées vers la performance.
                    </p>

                    <div class="accordion mt-30" id="faqAccordion">

                        <!-- Mission -->
                        <div class="accordion-single">
                            <h2 class="accordion-header" id="headingOne">
                                <button class="accordion-button" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseOne" aria-expanded="true">
                                    Notre Mission
                                </button>
                            </h2>
                            <div id="collapseOne" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    <p>
                                        Assurer une prestation de qualité en proposant des solutions adaptées
                                        aux besoins de nos clients afin de garantir une satisfaction durable.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Vision -->
                        <div class="accordion-single">
                            <h2 class="accordion-header" id="headingTwo">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseTwo">
                                    Notre Vision
                                </button>
                            </h2>
                            <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    <p>
                                        Être la société la plus fiable et la plus professionnelle,
                                        en offrant un travail d’excellence en tout temps.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Objectifs -->
                        <div class="accordion-single">
                            <h2 class="accordion-header" id="headingThree">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseThree">
                                    Nos Objectifs
                                </button>
                            </h2>
                            <div id="collapseThree" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    <ul>
                                        <li>Fournir des services de qualité adaptés aux attentes des clients</li>
                                        <li>Offrir des solutions rentables et accessibles</li>
                                        <li>Optimiser la production des clients avec efficacité</li>
                                        <li>Être un partenaire fiable en ressources humaines</li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- End About -->
   @include('partials.footer')

@endsection
