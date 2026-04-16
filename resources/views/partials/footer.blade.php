<style>
    footer {
        background: #fff;
        color: #111;
        padding-top: 60px;
    }

    /* logo */
    footer .logo {
        max-width: 170px;
        margin-bottom: 15px;
    }

    /* titles */
    footer .widget-title {
        color: #ff7a00;
        font-weight: 700;
        margin-bottom: 15px;
        position: relative;
    }

    footer .widget-title::after {
        content: "";
        width: 40px;
        height: 3px;
        background: #ff7a00;
        display: block;
        margin-top: 6px;
        border-radius: 2px;
    }

    /* text */
    footer p, footer li, footer span {
        color: #444;
        font-size: 14px;
        line-height: 1.7;
    }

    /* links */
    footer a {
        color: #444;
        text-decoration: none;
        transition: 0.3s;
    }

    footer a:hover {
        color: #ff7a00;
        padding-left: 4px;
    }

    /* list */
    footer ul {
        padding: 0;
        list-style: none;
    }

    footer ul li {
        margin-bottom: 8px;
    }

    /* contact block */
    .footer-contact p {
        margin-bottom: 6px;
    }

    /* bottom */
    .footer-bottom {
        border-top: 1px solid #eee;
        margin-top: 40px;
        padding: 20px 0;
        text-align: center;
        background: #fafafa;
    }

    .footer-bottom p {
        margin: 0;
        font-size: 13px;
    }

    /* small orange line */
    .footer-line {
        width: 80px;
        height: 3px;
        background: #ff7a00;
        margin: 0 auto 30px auto;
        border-radius: 3px;
    }
    footer,
    footer p,
    footer li,
    footer li a,
    footer span,
    footer a,
    footer ul,
    footer div {
        color: #111 !important;
    }
</style>

<footer>

    <div class="container">


        <div class="row text-center text-md-start justify-content-center">

            <!-- ABOUT -->
            <div class="col-lg-4 col-md-6 mb-4">
                <img class="logo" src="{{ asset('assets/image/logo/img.png') }}" alt="Kit Service">

                <p>
                    Kit Service Sarl est une entreprise congolaise spécialisée dans la prestation de services et la facilitation des affaires en RDC, basée à Kolwezi.
                </p>
            </div>

            <!-- LINKS -->
            <div class="col-lg-2 col-md-6 mb-4">
                <h4 class="widget-title">Navigation</h4>
                <ul>
                    <li><a href="{{ route('about') }}">À propos</a></li>
                    <li><a href="{{ route('service.index') }}">Services</a></li>
                    <li><a href="{{ route('team') }}">Equipe</a></li>
                    <li><a href="{{ route('galery') }}">Galerie</a></li>
                    <li><a href="{{ route('contact') }}">Contact</a></li>
                </ul>
            </div>

            <!-- CONTACT -->
            <div class="col-lg-3 col-md-6 mb-4 footer-contact">
                <h4 class="widget-title">Contact</h4>

                <p>1627 B Avenue Kami na, Kolwezi</p>
                <p>+243 822 437 448</p>
                <p>+243 859 149 687</p>
                <p>kitservicel7@gmail.com</p>
            </div>

            <!-- HOURS -->
            <div class="col-lg-3 col-md-6 mb-4">
                <h4 class="widget-title">Horaires</h4>
                <p><b>Lundi - Vendredi:</b> 08h00 - 17h00</p>
                <p><b>Samedi:</b> 08h00 - 12h00</p>
                <p><b>Dimanche:</b> Fermé</p>
            </div>

        </div>

    </div>

    <!-- BOTTOM -->
    <div class="footer-bottom">
        <div class="container">
            <p>© 2026 Kit Service Sarl — Tous droits réservés.</p>
        </div>
    </div>

</footer>
