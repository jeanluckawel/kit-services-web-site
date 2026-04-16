<div class="breadcrumb-area bg-cover shadow theme-hard text-center text-light"
     style="background-image: url({{ $image ?? asset('assets/img/banner/default.jpg') }});">

    <div class="container">
        <div class="row">
            <div class="col-lg-8 offset-lg-2">

                <h1>{{ $title ?? 'Page' }}</h1>

                <ul class="breadcrumb">
                    <li>
                        <a href="{{ url('/') }}">
                            <i class="fas fa-home"></i> Accueil
                        </a>
                    </li>

                    <li>{{ $title ?? 'Page' }}</li>
                </ul>

            </div>
        </div>
    </div>
</div>
