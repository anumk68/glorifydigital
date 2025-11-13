@extends('layouts.app')

@section('section')
    <section class="page-header">
        <div class="page-header__bg" style="background-image: url(assets/images/backgrounds/page-header-bg.jpg);">
        </div>
        <div class="page-header__bg__overlay"></div>
        <!-- /.page-header__bg -->
        <div class="container">
            <h2 class="page-header__title">Blog</h2>
            <ul class="getizy-breadcrumb list-unstyled">
                <li><a href="{{ route('Index') }}">Home</a></li>
                <li><span>Blog</span></li>
            </ul><!-- /.thm-breadcrumb list-unstyled -->
        </div><!-- /.container -->
    </section><!-- /.page-header -->

    <!-- //extra schema 10nov,25 -->
<script type="application/ld+json">
{{ $extra }}
</script>
<!-- extra schema 10nov,25 ends -->

<!-- //faq schema 10nov,25 -->
<script type="application/ld+json">
    {{ $faq }}
</script>
<!-- faq schema 10nov,25 ends -->

    <section class="blog-one blog-one--page section-space">
        <div class="container">
            <div class="row gutter-y-40">
                {{-- <div class="col-md-6 col-lg-4">
                        <div class="blog-card wow fadeInUp" data-wow-duration='1500ms' data-wow-delay='00ms'>
                            <div class="blog-card__image">
                                <div class="blog-card__image-item">
                                    <img src="{{ asset('public/assets/images/blog/blog-1-1.png') }}"
                                        alt="10 Simple Practices that Will Help You Get 1% ">
                                </div>
                                <a href="{{ url('blog-details') }}" class="blog-card__image-link"><span class="sr-only">10
                                        Simple Practices that Will Help You Get 1% </span></a>
                            </div><!-- /.blog-card__image -->

                            <div class="blog-card__content">
                                <div class="blog-card__date">
                                    <h2 class="blog-card__date__month">03</h2>
                                    <span class="blog-card__date__year">fev</span>
                                </div>
                                <a href="{{ url('blog-details') }}" class="blog-card__meta">
                                    <div class="blog-card__content-thumb">
                                        <div class="author-img">
                                            <img src="{{ asset('public/assets/images/blog/lp-1-1.jpg') }}" alt>
                                        </div>
                                    </div>
                                    <div class="blog-card__content-author">
                                        <h6 class="author-name">Dianne Russell</h6>
                                        <span class="author-title">Admin</span>
                                    </div>
                                </a>
                                <h3 class="blog-card__title"><a href="{{ url('blog-details') }}">10 Simple Practices
                                        that
                                        Will Help You Get 1%</a></h3>
                                <a href="{{ url('blog-details') }}"
                                    class="getizy-btn btn-hover-cropping getizy-btn--black"> Read
                                    more</a>
                            </div><!-- /.blog-card__content -->
                        </div><!-- /.blog-card -->
                    </div><!-- /.col-md-6 col-lg-4 --> --}}

                {{-- <div class="col-md-6 col-lg-4">
                        <div class="blog-card wow fadeInUp" data-wow-duration='1500ms' data-wow-delay='200ms'>
                            <div class="blog-card__image">
                                <div class="blog-card__image-item">
                                    <img src="{{ asset('public/assets/images/blog/blog-1-2.png') }}"
                                        alt="10 Simple Practices that Will Help You Get 1% ">
                                </div>
                                <a href="{{ url('blog-details') }}" class="blog-card__image-link"><span class="sr-only">10
                                        Simple Practices that Will Help You Get 1% </span></a>
                            </div><!-- /.blog-card__image -->

                            <div class="blog-card__content">
                                <div class="blog-card__date">
                                    <h2 class="blog-card__date__month">04</h2>
                                    <span class="blog-card__date__year">jan</span>
                                </div>
                                <a href="{{ url('blog-details') }}" class="blog-card__meta">
                                    <div class="blog-card__content-thumb">
                                        <div class="author-img">
                                            <img src="{{ asset('public/assets/images/blog/lp-1-2.jpg') }}" alt>
                                        </div>
                                    </div>
                                    <div class="blog-card__content-author">
                                        <h6 class="author-name">Brooklyn Simmons</h6>
                                        <span class="author-title">Admin</span>
                                    </div>
                                </a>
                                <h3 class="blog-card__title"><a href="{{ url('blog-details') }}">10 Simple Practices
                                        that
                                        Will Help You Get 1%</a></h3>
                                <a href="{{ url('blog-details') }}"
                                    class="getizy-btn btn-hover-cropping getizy-btn--black"> Read
                                    more</a>
                            </div><!-- /.blog-card__content -->
                        </div><!-- /.blog-card -->
                    </div><!-- /.col-md-6 col-lg-4 -->

                    <div class="col-md-6 col-lg-4">
                        <div class="blog-card wow fadeInUp" data-wow-duration='1500ms' data-wow-delay='300ms'>
                            <div class="blog-card__image">
                                <div class="blog-card__image-item">
                                    <img src="{{ asset('public/assets/images/blog/blog-1-3.png') }}"
                                        alt="10 Simple Practices that Will Help You Get 1% ">
                                </div>
                                <a href="{{ url('blog-details') }}" class="blog-card__image-link"><span class="sr-only">10
                                        Simple Practices that Will Help You Get 1% </span></a>
                            </div><!-- /.blog-card__image -->

                            <div class="blog-card__content">
                                <div class="blog-card__date">
                                    <h2 class="blog-card__date__month">06</h2>
                                    <span class="blog-card__date__year">mar</span>
                                </div>
                                <a href="{{ url('blog-details') }}" class="blog-card__meta">
                                    <div class="blog-card__content-thumb">
                                        <div class="author-img">
                                            <img src="{{ asset('public/assets/images/blog/lp-1-3.jpg') }}" alt>
                                        </div>
                                    </div>
                                    <div class="blog-card__content-author">
                                        <h6 class="author-name">Darrell Steward</h6>
                                        <span class="author-title">Admin</span>
                                    </div>
                                </a>
                                <h3 class="blog-card__title"><a href="{{ url('blog-details') }}">10 Simple Practices
                                        that
                                        Will Help You Get 1%</a></h3>
                                <a href="{{ url('blog-details') }}"
                                    class="getizy-btn btn-hover-cropping getizy-btn--black"> Read
                                    more</a>
                            </div><!-- /.blog-card__content -->
                        </div><!-- /.blog-card -->
                    </div><!-- /.col-md-6 col-lg-4 -->

                    <div class="col-md-6 col-lg-4">
                        <div class="blog-card wow fadeInUp" data-wow-duration='1500ms' data-wow-delay='400ms'>
                            <div class="blog-card__image">
                                <div class="blog-card__image-item">
                                    <img src="{{ asset('public/assets/images/blog/blog-1-4.png') }}"
                                        alt="10 Simple Practices that Will Help You Get 1% ">
                                </div>
                                <a href="{{ url('blog-details') }}" class="blog-card__image-link"><span class="sr-only">10
                                        Simple Practices that Will Help You Get 1% </span></a>
                            </div><!-- /.blog-card__image -->

                            <div class="blog-card__content">
                                <div class="blog-card__date">
                                    <h2 class="blog-card__date__month">06</h2>
                                    <span class="blog-card__date__year">mar</span>
                                </div>
                                <a href="{{ url('blog-details') }}" class="blog-card__meta">
                                    <div class="blog-card__content-thumb">
                                        <div class="author-img">
                                            <img src="{{ asset('public/assets/images/blog/lp-1-3.jpg') }}" alt>
                                        </div>
                                    </div>
                                    <div class="blog-card__content-author">
                                        <h6 class="author-name">Darrell Steward</h6>
                                        <span class="author-title">Admin</span>
                                    </div>
                                </a>
                                <h3 class="blog-card__title"><a href="{{ url('blog-details') }}">10 Simple Practices
                                        that
                                        Will Help You Get 1%</a></h3>
                                <a href="{{ url('blog-details') }}"
                                    class="getizy-btn btn-hover-cropping getizy-btn--black"> Read
                                    more</a>
                            </div><!-- /.blog-card__content -->
                        </div><!-- /.blog-card -->
                    </div><!-- /.col-md-6 col-lg-4 -->

                    <div class="col-md-6 col-lg-4">
                        <div class="blog-card wow fadeInUp" data-wow-duration='1500ms' data-wow-delay='500ms'>
                            <div class="blog-card__image">
                                <div class="blog-card__image-item">
                                    <img src="{{ asset('public/assets/images/blog/blog-1-5.png') }}"
                                        alt="10 Simple Practices that Will Help You Get 1% ">
                                </div>
                                <a href="{{ url('blog-details') }}" class="blog-card__image-link"><span class="sr-only">10
                                        Simple Practices that Will Help You Get 1% </span></a>
                            </div><!-- /.blog-card__image -->

                            <div class="blog-card__content">
                                <div class="blog-card__date">
                                    <h2 class="blog-card__date__month">06</h2>
                                    <span class="blog-card__date__year">mar</span>
                                </div>
                                <a href="{{ url('blog-details') }}" class="blog-card__meta">
                                    <div class="blog-card__content-thumb">
                                        <div class="author-img">
                                            <img src="{{ asset('public/assets/images/blog/lp-1-3.jpg') }}" alt>
                                        </div>
                                    </div>
                                    <div class="blog-card__content-author">
                                        <h6 class="author-name">Darrell Steward</h6>
                                        <span class="author-title">Admin</span>
                                    </div>
                                </a>
                                <h3 class="blog-card__title"><a href="{{ url('blog-details') }}">10 Simple Practices
                                        that
                                        Will Help You Get 1%</a></h3>
                                <a href="{{ url('blog-details') }}"
                                    class="getizy-btn btn-hover-cropping getizy-btn--black"> Read
                                    more</a>
                            </div><!-- /.blog-card__content -->
                        </div><!-- /.blog-card -->
                    </div><!-- /.col-md-6 col-lg-4 --> --}}

                @foreach ($blogs as $key => $blog)
                    <div class="col-md-6 col-lg-4">
                        <div class="blog-card wow fadeInUp" data-wow-duration='1500ms' data-wow-delay='600ms'>
                            <div class="blog-card__image">
                                <div class="blog-card__image-item">
                                    <img src="{{ asset('public/' . $blog->banner) }}" alt="{{ $blog->title }}">

                                </div>
                                <a href="{{ url($blog->slug) }}" class="blog-card__image-link"><span class="sr-only">
                                        {{ $blog->title }}
                                    </span></a>
                            </div><!-- /.blog-card__image -->

                            <div class="blog-card__content">
                                <div class="blog-card__date">
                                    <h2 class="blog-card__date__month">{{ $blog->created_at->format('d') }}</h2>
                                    <span class="blog-card__date__year">{{ $blog->created_at->format('M') }}</span>
                                </div>
                                <a href="{{ url($blog->slug) }}" class="blog-card__meta">
                                    <div class="blog-card__content-thumb">
                                        <div class="author-img">
                                            <img src="{{ asset('public/assets/images/blog/lp-1-3.jpg') }}" alt>
                                        </div>
                                    </div>
                                    <div class="blog-card__content-author">
                                        <h6 class="author-name">Admin</h6>
                                        <span class="author-title">{{ $blog->category->category_name ?? 'Uncategorized' }}</span>
                                    </div>
                                </a>
                                <h3 class="blog-card__title"><a href="{{ route('blog.details' , $blog->slug) }}">
                                   {{ $blog->title }}
                                    </a></h3>
                                <a href="{{ route('blog.details' , $blog->slug) }}"
                                    class="getizy-btn btn-hover-cropping getizy-btn--black"> Read
                                    more</a>
                            </div><!-- /.blog-card__content -->
                        </div><!-- /.blog-card -->
                    </div><!-- /.col-md-6 col-lg-4 -->
                @endforeach



                <div class="col-12">
                    <div class="pronation_widget text-center">
                        <ul>
                            <li><a href="#" class="active">1</a></li>
                            <li><a href="#">2</a></li>
                            <li><a href="#"><i class="fas fa-angle-right"></i></a></li>
                        </ul>
                    </div>
                </div>

            </div><!-- /.row -->
        </div><!-- /.container -->
    </section><!-- /.blog-one blog-one-->
@endsection
