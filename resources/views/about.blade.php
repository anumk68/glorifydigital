@extends('layouts.app')
@section('title', $title)
@section('meta_description', $desc)
@section('meta_keywords', $key)

@section('section')

        <section class="page-header">
              <div class="page-header__bg" style="background-image: url({{asset('public/assets/images/backgrounds/about-bg-1.png')}});">
        </div>
            <div class="page-header__bg__overlay"></div>
            <!-- /.page-header__bg -->
            <div class="container">
                <h1 class="page-header__title">About us</h1>
       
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

        <section class="about-two section-space">
            <div class="about-two__shapes">
                <div class="body-shape-one"></div>
            </div>
            <div class="container">
                <div class="row">
                    <div class="col-xl-6 col-lg-6">
                        <div class="about-two__wrapper  wow fadeInUp" data-wow-delay="500ms">
                            <div class="sec-title">
                                <h6 class="sec-title__tagline"> <span class="icon-sec-icon"></span> About us

                                </h6><!-- /.sec-title__tagline -->

                                <h2 class="sec-title__title">Glorify Digital: Your Premier Digital Partner</h2>
                                <!-- /.sec-title__title -->
                            </div><!-- /.sec-title -->
                            <p class="about-two__desc">
                               At Glorify Digital, we’re committed to delivering innovative solutions that drive results. With a team of experts in digital marketing and web development, we create strategies that help businesses thrive in today’s digital landscape.

                            </p>
                            <div class="about-two__features">
                                <div class="about-two__item">
                                    <div class="about-two__item__eliment">
                                        <div class="about-two__item__eliment__icon"><span class="icon-idea-1"></span>
                                        </div>
                                        <h5 class="about-two__item__eliment__title">Harnessing the Power 
 <br>
                                            of Modern Technology</h5>
                                    </div>
                                    <p class="about-two__item__desc">We use cutting-edge tools to deliver results and keep you ahead.
</p>
                                </div>
                                <div class="about-two__line"></div>
                                <div class="about-two__item">
                                    <div class="about-two__item__eliment">
                                        <div class="about-two__item__eliment__icon">
                                            <span class="icon-address-book-2"></span>
                                        </div>
                                        <h5 class="about-two__item__eliment__title">Meet Our <br> Professional Team
</h5>
                                    </div>
                                    <p class="about-two__item__desc">Experienced experts create tailored solutions to meet goals.</p>
                                </div>
                            </div>
                            <div class="about-two__list__image">
                                <div class="about-two__list">
                                    <ul>
                                        <li><i class="fa-solid fa-circle-check"></i>Proven Expertise

                                        </li>
                                        <li><i class="fa-solid fa-circle-check"></i>Custom-Tailored Solutions
                                        </li>
                                        <li><i class="fa-solid fa-circle-check"></i>Results-Driven Approach
                                        </li>
                                    </ul>


                                </div>
                                <div class="about-two__list__img">
                                    <img src="{{ asset('public/assets/images/about/about-2.1.png') }}" alt="">
                                </div>
                            </div>
                            <a href="{{ route('about') }}" class="getizy-btn btn-hover-cropping">Discover More</a>
                        </div><!-- /.about-two__wrapper -->
                    </div><!-- /.col-xl-6 col-lg-6 -->
                    <div class="col-xl-6 col-lg-6">
                        <div class="about-two__image__wrap  wow fadeInUp" data-wow-delay="500ms">
                            <div class="about-two__image">
                                <img src="{{ asset('public/assets/images/about/about-2.2.png') }}" alt="">
                            </div>
                            <div class="about-two__image__shape">
                                <img src="{{ asset('public/assets/images/shapes/about-shape-2-1.png') }}" alt="" class="">
                                <div class="about-two__experience count-box">
                                    <div class="about-two__experience__years">
                                        <span class="about-two__experience__years__text count-text" data-stop="20"
                                            data-speed="1500">
                                        </span>
                                        <span class="about-two__experience__years__text">+</span>
                                    </div>
                                    <h4 class="about-two__experience__text">year of experience</h4>
                                </div>
                            </div>

                        </div><!-- /.about-two__image__wrap -->
                    </div><!-- /.col-xl-6 col-lg-6 -->
                </div><!-- /.row -->
            </div><!-- /.container -->
        </section><!-- /.about-two -->

        <section class="why-choose-three section-space-top"
            style="background-image: url(assets/images/backgrounds/why-choose-bg-3-1.png);">
            <div class="why-choose-three__shape">
                <img src="{{ asset('public/assets/images/shapes/why-choose-bg-3-1.png') }}" alt="">
            </div><!-- /.why-choose-three__shape -->
            <div class="container">
                <div class="why-choose-three__wrapper">
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="why-choose-three__content">
                                <div class="sec-title wow fadeInUp" data-wow-duration="1500ms">
                                    <h6 class="sec-title__tagline"> <span class="icon-sec-icon"></span>Why Choose Us
                                    </h6><!-- /.sec-title__tagline -->

                                    <h3 class="sec-title__title">Why You Should Choose <br> Our Glorify Digital Agency</h3>
                                    <!-- /.sec-title__title -->
                                </div><!-- /.sec-title -->
                                <p class="why-choose-three__desc">At Glorify Digital, we combine experience, innovation, and dedication to deliver results-driven solutions tailored to your business needs. With a team of experts across various digital disciplines, we offer personalized strategies that guarantee growth, engagement, and measurable results. We’re committed to your success and ensuring your brand stands out in a competitive market.

</p>
                            </div>
                        </div><!-- /.col-lg-6 -->
                        <div class="col-lg-6">
                            <div class="why-choose-three__img wow fadeInUp" data-wow-delay="500ms">
                                <img src="{{ asset('public/assets/images/why-choose/why-choose-3.1.png') }}" alt="">
                            </div>
                        </div><!-- /.col-lg-6 -->
                    </div><!-- /.row -->
                </div><!-- /.why-choose-three__wrapper -->
            </div><!-- /.container -->
        </section><!-- /.why-choose-three -->

  
        <section class="testimonials-one section-space">
            <div class="testimonials-one__inner wow fadeInUp" data-wow-delay="500ms">
                <div class="container">
                    <div class="testimonials-one__carousel getizy-owl__carousel getizy-owl__carousel--with-shadow getizy-owl__carousel--basic-nav owl-carousel owl-theme"
                        data-owl-options='{
                    "items": 1,
                    "margin": 0,
                    "smartSpeed": 700,
                    "loop":true,
                    "autoplay": true,
                    "nav":true,
                    "navText": ["<span class=\"icon-left-arrow\"></span>","<span class=\"icon-right-arrow\"></span>"],
                    "dots":true,
                    "responsive": {
                        "0": {
                            "items": 1
                        },
                        "500": {
                            "items": 1
                        }
                    }
                }'>

                        <div class="testimonials-one__carousel__item">
                            <div class="testimonials-one__carousel__item__image">
                                <img src="{{ asset('public/assets/images/testimonials/testimonial-1-1.png') }}"
                                    alt="testimonials-one__carousel__item__image">
                                <div class="quite icon-thm-btn">
                                    <span class="icon-quote"></span>
                                </div><!-- /.quite -->
                            </div><!-- /.testimonials-one__inner__carousel__item__image -->
                            <div class="testimonials-one__carousel__item__content">
                                <div class="testimonials-one__carousel__item__content__top">
                                    <div class="testimonials-one__carousel__item__content__author">
                                        <span class="testimonials-one__carousel__item__content__author__name"> Maya Smith
</span><!-- /.testimonials-one__inner__carousel__author__name -->
                                        <p class="testimonials-one__carousel__item__content__author__deganation">Manager
                                        </p>
                                    </div><!-- /.testimonials-one__inner__carousel__author -->
                                    <div class="testimonials-one__carousel__item__content__ratings">
                                        <span class="icon-Star-3"></span>
                                        <span class="icon-Star-3"></span>
                                        <span class="icon-Star-3"></span>
                                        <span class="icon-Star-3"></span>
                                        <span class="icon-Star-3"></span>
                                    </div>
                                </div>
                                <p class="testimonials-one__carousel__item__content__text">There are many variations of passages of Lorem Ipsum available, but the majority have suffered alteration in some form, by injected humor. </p>
                                <!-- /.testimonials-one__inner__carousel__item__content__text -->

                            </div><!-- /.testimonials-one__inner__carousel__item__content -->
                        </div><!-- /.testimonials-one__inner__carousel__item -->
                        <div class="testimonials-one__carousel__item">
                            <div class="testimonials-one__carousel__item__image">
                                <img src="{{ asset('public/assets/images/testimonials/testimonial-1-2.png') }}"
                                    alt="testimonials-one__carousel__item__image">
                                <div class="quite icon-thm-btn">
                                    <span class="icon-quote"></span>
                                </div><!-- /.quite -->
                            </div><!-- /.testimonials-one__inner__carousel__item__image -->
                            <div class="testimonials-one__carousel__item__content">
                                <div class="testimonials-one__carousel__item__content__top">
                                    <div class="testimonials-one__carousel__item__content__author">
                                        <span class="testimonials-one__carousel__item__content__author__name">David Lee
</span><!-- /.testimonials-one__inner__carousel__author__name -->
                                        <p class="testimonials-one__carousel__item__content__author__deganation">Director

                                        </p>
                                    </div><!-- /.testimonials-one__inner__carousel__author -->
                                    <div class="testimonials-one__carousel__item__content__ratings">
                                        <span class="icon-Star-3"></span>
                                        <span class="icon-Star-3"></span>
                                        <span class="icon-Star-3"></span>
                                        <span class="icon-Star-3"></span>
                                        <span class="icon-Star-3"></span>
                                    </div>
                                </div>
                                <p class="testimonials-one__carousel__item__content__text">The team’s dedication and quality of service are unparalleled. They helped us streamline our processes and maximize our business potential. </p>
                                <!-- /.testimonials-one__inner__carousel__item__content__text -->

                            </div><!-- /.testimonials-one__inner__carousel__item__content -->
                        </div><!-- /.testimonials-one__inner__carousel__item -->
                        <div class="testimonials-one__carousel__item">
                            <div class="testimonials-one__carousel__item__image">
                                <img src="{{ asset('public/assets/images/testimonials/testimonial-1-3.png') }}"
                                    alt="testimonials-one__carousel__item__image">
                                <div class="quite icon-thm-btn">
                                    <span class="icon-quote"></span>
                                </div><!-- /.quite -->
                            </div><!-- /.testimonials-one__inner__carousel__item__image -->
                            <div class="testimonials-one__carousel__item__content">
                                <div class="testimonials-one__carousel__item__content__top">
                                    <div class="testimonials-one__carousel__item__content__author">
                                        <span class="testimonials-one__carousel__item__content__author__name">Jhone Rox
</span><!-- /.testimonials-one__inner__carousel__author__name -->
                                        <p class="testimonials-one__carousel__item__content__author__deganation">Team Lead

                                        </p>
                                    </div><!-- /.testimonials-one__inner__carousel__author -->
                                    <div class="testimonials-one__carousel__item__content__ratings">
                                        <span class="icon-Star-3"></span>
                                        <span class="icon-Star-3"></span>
                                        <span class="icon-Star-3"></span>
                                        <span class="icon-Star-3"></span>
                                        <span class="icon-Star-3"></span>
                                    </div>
                                </div>
                                <p class="testimonials-one__carousel__item__content__text">Working with this team has been a fantastic experience. Their expertise and commitment to success have helped us grow our business exponentially. </p>
                                <!-- /.testimonials-one__inner__carousel__item__content__text -->

                            </div><!-- /.testimonials-one__inner__carousel__item__content -->
                        </div><!-- /.testimonials-one__inner__carousel__item -->
                    </div><!-- /.testimonials-one__inner__carousel -->
                </div><!-- /.container -->
           
            </div><!-- /.testimonials-one__inner -->
        </section><!-- /.testimonials-one -->





   @endsection