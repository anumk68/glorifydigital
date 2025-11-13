@extends('layouts.app')
@section('title', $title)
@section('meta_description', $desc)
@section('meta_keywords', $key)

@section('section')

        <section class="page-header">
                <div class="page-header__bg" style="background-image: url({{asset('public/assets/images/backgrounds/blog-bg-1.png')}});">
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


        <section class="blog-one blog-one--page section-space">
            <div class="container">
                <div class="row gutter-y-40">
                    <div class="col-md-6 col-lg-4">
                        <div class="blog-card wow fadeInUp" data-wow-duration='1500ms' data-wow-delay='00ms'>
                            <div class="blog-card__image">
                                <div class="blog-card__image-item">
                                    <img src="{{ asset('public/assets/images/blog/blog1.png') }}"
                                        alt="10 Simple Practices that Will Help You Get 1% ">
                                </div>
                                <a href="{{ url('how-do-you-protect-your-seo-during-a-website-redesign') }}" class="blog-card__image-link"><span class="sr-only">
                                    How Do You Protect Your SEO During a Website Redesign? </span></a>
                            </div><!-- /.blog-card__image -->

                            <div class="blog-card__content">
                                <div class="blog-card__date">
                                    <h2 class="blog-card__date__month">03</h2>
                                    <span class="blog-card__date__year">fev</span>
                                </div>
                                <a href="{{ url('how-do-you-protect-your-seo-during-a-website-redesign') }}" class="blog-card__meta">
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
                                <h3 class="blog-card__title"><a href="{{ url('how-do-you-protect-your-seo-during-a-website-redesign') }}">
                                   How Do You Protect Your SEO During a Website Redesign?
                                    </a></h3>
                                <a href="{{ url('blog-details/how-do-you-protect-your-seo-during-a-website-redesign') }}"
                                    class="getizy-btn btn-hover-cropping getizy-btn--black"> Read
                                    more</a>
                            </div><!-- /.blog-card__content -->
                        </div><!-- /.blog-card -->
                    </div><!-- /.col-md-6 col-lg-4 -->

                    <div class="col-md-6 col-lg-4">
                        <div class="blog-card wow fadeInUp" data-wow-duration='1500ms' data-wow-delay='200ms'>
                            <div class="blog-card__image">
                                <div class="blog-card__image-item">
                                    <img src="{{ asset('public/assets/images/blog/blog2.png') }}"
                                        alt="10 Simple Practices that Will Help You Get 1% ">
                                </div>
                                <a href="{{ url('how-to-boost-audience-engagement-with-content-marketing') }}" class="blog-card__image-link"><span class="sr-only">
                                  How To Boost Audience Engagement With Content Marketing </span></a>
                            </div><!-- /.blog-card__image -->

                            <div class="blog-card__content">
                                <div class="blog-card__date">
                                    <h2 class="blog-card__date__month">04</h2>
                                    <span class="blog-card__date__year">jan</span>
                                </div>
                                <a href="{{ url('how-to-boost-audience-engagement-with-content-marketing') }}" class="blog-card__meta">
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
                                <h3 class="blog-card__title"><a href="{{ url('how-to-boost-audience-engagement-with-content-marketing') }}">
                                   How To Boost Audience Engagement With Content Marketing</a></h3>
                                <a href="{{ url('how-to-boost-audience-engagement-with-content-marketing') }}"
                                    class="getizy-btn btn-hover-cropping getizy-btn--black"> Read
                                    more</a>
                            </div><!-- /.blog-card__content -->
                        </div><!-- /.blog-card -->
                    </div><!-- /.col-md-6 col-lg-4 -->

                    <div class="col-md-6 col-lg-4">
                        <div class="blog-card wow fadeInUp" data-wow-duration='1500ms' data-wow-delay='300ms'>
                            <div class="blog-card__image">
                                <div class="blog-card__image-item">
                                    <img src="{{ asset('public/assets/images/blog/blog3.png') }}"
                                        alt="10 Simple Practices that Will Help You Get 1% ">
                                </div>
                                <a href="{{ url('common-mistakes-in-setting-marketing-goals-and-how-to-avoid-them') }}" class="blog-card__image-link"><span class="sr-only">
                                      Common Mistakes in Setting Marketing Goals and How To Avoid Them </span></a>
                            </div><!-- /.blog-card__image -->

                            <div class="blog-card__content">
                                <div class="blog-card__date">
                                    <h2 class="blog-card__date__month">06</h2>
                                    <span class="blog-card__date__year">mar</span>
                                </div>
                                <a href="{{ url('common-mistakes-in-setting-marketing-goals-and-how-to-avoid-them') }}" class="blog-card__meta">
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
                                <h3 class="blog-card__title"><a href="{{ url('common-mistakes-in-setting-marketing-goals-and-how-to-avoid-them') }}">
                                    Common Mistakes in Setting Marketing Goals and How To Avoid Them
                                    </a></h3>
                                <a href="{{ url('common-mistakes-in-setting-marketing-goals-and-how-to-avoid-them') }}"
                                    class="getizy-btn btn-hover-cropping getizy-btn--black"> Read
                                    more</a>
                            </div><!-- /.blog-card__content -->
                        </div><!-- /.blog-card -->
                    </div><!-- /.col-md-6 col-lg-4 -->

                    <div class="col-md-6 col-lg-4">
                        <div class="blog-card wow fadeInUp" data-wow-duration='1500ms' data-wow-delay='400ms'>
                            <div class="blog-card__image">
                                <div class="blog-card__image-item">
                                    <img src="{{ asset('public/assets/images/blog/blog4.png') }}"
                                        alt="10 Simple Practices that Will Help You Get 1% ">
                                </div>
                                <a href="{{ url('why-nap-data-accuracy-matters-for-local-businesses') }}" class="blog-card__image-link"><span class="sr-only">
                                   Why NAP Data Accuracy Matters for Local Businesses 
                                    </span></a>
                            </div><!-- /.blog-card__image -->

                            <div class="blog-card__content">
                                <div class="blog-card__date">
                                    <h2 class="blog-card__date__month">06</h2>
                                    <span class="blog-card__date__year">mar</span>
                                </div>
                                <a href="{{ url('why-nap-data-accuracy-matters-for-local-businesses') }}" class="blog-card__meta">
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
                                <h3 class="blog-card__title"><a href="{{ url('why-nap-data-accuracy-matters-for-local-businesses') }}">
                                   Why NAP Data Accuracy Matters for Local Businesses
                                    </a></h3>
                                <a href="{{ url('why-nap-data-accuracy-matters-for-local-businesses') }}"
                                    class="getizy-btn btn-hover-cropping getizy-btn--black"> Read
                                    more</a>
                            </div><!-- /.blog-card__content -->
                        </div><!-- /.blog-card -->
                    </div><!-- /.col-md-6 col-lg-4 -->

                    <div class="col-md-6 col-lg-4">
                        <div class="blog-card wow fadeInUp" data-wow-duration='1500ms' data-wow-delay='500ms'>
                            <div class="blog-card__image">
                                <div class="blog-card__image-item">
                                    <img src="{{ asset('public/assets/images/blog/blog5.png') }}"
                                        alt="10 Simple Practices that Will Help You Get 1% ">
                                </div>
                                <a href="{{ url('the-role-of-localization-seo-in-global-digital-marketing-success') }}" class="blog-card__image-link"><span class="sr-only">
                                   The Role of Localization SEO in Global Digital Marketing Success
                                     </span></a>
                            </div><!-- /.blog-card__image -->

                            <div class="blog-card__content">
                                <div class="blog-card__date">
                                    <h2 class="blog-card__date__month">06</h2>
                                    <span class="blog-card__date__year">mar</span>
                                </div>
                                <a href="{{ url('the-role-of-localization-seo-in-global-digital-marketing-success') }}" class="blog-card__meta">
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
                                <h3 class="blog-card__title"><a href="{{ url('the-role-of-localization-seo-in-global-digital-marketing-success') }}">
                                    The Role of Localization SEO in Global Digital Marketing Success
                                    </a></h3>
                                <a href="{{ url('the-role-of-localization-seo-in-global-digital-marketing-success') }}"
                                    class="getizy-btn btn-hover-cropping getizy-btn--black"> Read
                                    more</a>
                            </div><!-- /.blog-card__content -->
                        </div><!-- /.blog-card -->
                    </div><!-- /.col-md-6 col-lg-4 -->

                    <div class="col-md-6 col-lg-4">
                        <div class="blog-card wow fadeInUp" data-wow-duration='1500ms' data-wow-delay='600ms'>
                            <div class="blog-card__image">
                                <div class="blog-card__image-item">
                                    <img src="{{ asset('public/assets/images/blog/blog6.png') }}"
                                        alt="10 Simple Practices that Will Help You Get 1% ">
                                </div>
                                <a href="{{ url('add-business-to-apple-maps-for-better-local-search-ranking') }}" class="blog-card__image-link"><span class="sr-only">
                                    Add Business to Apple Maps for Better Local Search Ranking
                                    </span></a>
                            </div><!-- /.blog-card__image -->

                            <div class="blog-card__content">
                                <div class="blog-card__date">
                                    <h2 class="blog-card__date__month">06</h2>
                                    <span class="blog-card__date__year">mar</span>
                                </div>
                                <a href="{{ url('add-business-to-apple-maps-for-better-local-search-ranking') }}" class="blog-card__meta">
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
                                <h3 class="blog-card__title"><a href="{{ url('add-business-to-apple-maps-for-better-local-search-ranking') }}">
                                    Add Business to Apple Maps for Better Local Search Ranking
                                    </a></h3>
                                <a href="{{ url('add-business-to-apple-maps-for-better-local-search-ranking') }}"
                                    class="getizy-btn btn-hover-cropping getizy-btn--black"> Read
                                    more</a>
                            </div><!-- /.blog-card__content -->
                        </div><!-- /.blog-card -->
                    </div><!-- /.col-md-6 col-lg-4 -->

                    <div class="col-12">
                        <div class="pronation_widget text-center">
                            <ul>
                                <li><a href="#" class="active">1</a></li>
                                <!-- <li><a href="#">2</a></li> -->
                                <li><a href="#"><i class="fas fa-angle-right"></i></a></li>
                            </ul>
                        </div>
                    </div>

                </div><!-- /.row -->
            </div><!-- /.container -->
        </section><!-- /.blog-one blog-one-->


      @endsection