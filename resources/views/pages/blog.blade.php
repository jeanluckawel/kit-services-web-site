<!-- Start Blog
    ============================================= -->
<div class="home-blog-area default-padding bottom-less bg-gray bg-cover" style="background-image: url(assets/img/shape/banner.jpg);">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 offset-lg-2">
                <div class="site-heading text-center">
                    <h4 class="sub-title">Latest Blog</h4>
                    <h2 class="title split-text">News & Update</h2>
                    <div class="devider"></div>
                </div>
            </div>
        </div>
    </div>
{{--    <div class="container">--}}
{{--        <div class="row">--}}
{{--            <!-- Single Item -->--}}
{{--            @foreach($blogs as $blog)--}}

{{--                <div class="col-xl-4 col-md-6 mb-30 wow fadeInUp" data-wow-delay="300ms">--}}
{{--                    <div class="blog-style-one">--}}
{{--                        <div class="thumb">--}}
{{--                            <a href="#"><img src="assets/img/blog/4.jpg" alt="Thumb"></a>--}}
{{--                        </div>--}}
{{--                        <div class="info">--}}
{{--                            <div class="blog-meta">--}}
{{--                                <ul>--}}
{{--                                    <li>--}}
{{--                                        <span>By </span>--}}
{{--                                        <a href="#">John Baus</a>--}}
{{--                                    </li>--}}
{{--                                    <li>--}}
{{--                                        12 August, 2025 {{ $blog->title}}--}}
{{--                                    </li>--}}
{{--                                </ul>--}}
{{--                            </div>--}}
{{--                            <h4>--}}
{{--                                <a href="blog-single-with-sidebar.html">Discovery incommode earnestly commanded if.</a>--}}
{{--                            </h4>--}}
{{--                            <a href="blog-single-with-sidebar.html" class="btn-animate">--}}
{{--                                <span class="circle">--}}
{{--                                    <span class="icon arrow"></span>--}}
{{--                                </span>--}}
{{--                                <span class="button-text">Read More</span>--}}
{{--                            </a>--}}
{{--                        </div>--}}
{{--                    </div>--}}
{{--                </div>--}}

{{--            @endforeach--}}

{{--        </div>--}}
{{--    </div>--}}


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

                            <a href="#" class="btn-animate">
                            <span class="circle">
                                <span class="icon arrow"></span>
                            </span>
                                <span class="button-text">Lire plus</span>
                            </a>
                        </div>

                    </div>
                </div>
            @endforeach

        </div>
    </div>

</div>
<!-- End Blog  -->
