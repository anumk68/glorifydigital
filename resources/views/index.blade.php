@extends('layouts.app')
@section('title', $title)
@section('meta_description', $desc)
@section('meta_keywords', $key)
@section('section')

    <section class="hero-slider-one hero-main-slider" id="home">
        <div class="hero-slider-one__carousel getizy-owl__carousel getizy-owl__carousel--with-shadow getizy-owl__carousel--basic-nav owl-carousel owl-theme"
            data-owl-options='{
		                "loop": true,
		                "animateOut": "fadeOut",
                        "animateIn": "fadeIn",
		                "items": 1,
		                "autoplay": true,
		                "autoplayTimeout": 7000,
		                "smartSpeed": 1000,
		                "nav": false,
                        "navText": ["<span class=\"icon-left-arrow\"></span>","<span class=\"icon-right-arrow\"></span>"],
		                "dots": true,
		                "margin": 0
	                    }'>
            <div class="item">
                <div class="hero-slider-one__item">
                    <div class="hero-slider-one__bg"
                        style="background-image: url(assets/images/backgrounds/slider-1-1.webp);">
                    </div><!-- /.hero-slider-one__bg -->
                    <div class="hero-slider-one__shapes">
                        <img src="{{ asset('public/assets/images/shapes/slider-shape-1-1.png') }}" alt=""
                            class="hero-slider-one__shape__one">
                        <img src="{{ asset('public/assets/images/shapes/slider-shape-1-2.png') }}" alt=""
                            class="hero-slider-one__shape__two">
                    </div>
                    <div class="container">
                        <div class="row gutter-y-60">
                            <div class="col-xxl-7 col-xl-6 col-lg-12">
                                <div class="hero-slider-one__content">
                                    <h5 class="hero-slider-one__sub-title">Your growth starts with Glorify Digital</h5>
                                    <!-- /.slider-sub-title -->
                                    <h1 class="hero-slider-one__title">
                                        <span class="hero-slider-one__title__anim">Digital Innovation</span>
                                        <span class="hero-slider-one__title__anim">That Delivers</span>
                                        <span class="hero-slider-one__title__anim"><span class="solu">Res</span><span
                                                class="tion">ults</span></span>

                                    </h1><!-- /.slider-title -->
                                    <div class="hero-slider-one__title__anim__image">
                                        <img src="{{ asset('public/assets/images/shapes/slider-shape-1-6.webp') }}"
                                            alt="">
                                    </div>
                                    <p class="hero-slider-one__text">Empower your brand with data-driven strategies and
                                        creative web design. At Glorify Digital, we craft solutions that help businesses
                                        grow, connect, and convert.
                                    </p><!-- /.hero-slider-one__text -->
                                    <div class="hero-slider-one__btn">
                                        <a href="{{ route('seoService') }}" class="getizy-btn btn-hover-cropping">Discover
                                            More</a><!-- slider-btn -->


                                    </div>

                                </div><!-- /.hero-slider-one__content -->
                            </div><!-- /.col-xxl-7 col-xl-6 -->
                            <div class="col-xxl-5 col-xl-6 col-lg-12">
                                <div class="hero-slider-one__images__one">
                                    <img src="{{ asset('public/assets/images/resources/hero-slider-1.1.png') }}"
                                        alt="hero-slider" class="hero-slider-one__img__one">
                                    <a href="" class="border-shape">

                                    </a>
                                    <div class="hero-slider-one__images__one__shape__one">
                                        <img src="{{ asset('public/assets/images/shapes/slider-shape-1-4.png') }}"
                                            alt="">
                                    </div>
                                    <div class="hero-slider-one__images__one__shape__two">
                                        <img src="{{ asset('public/assets/images/shapes/slider-shape-1-5.png') }}"
                                            alt="">
                                    </div>

                                </div><!-- /.hero-slider-one__image -->
                                <div class="hero-slider-one__images__two">
                                    <img src="{{ asset('public/assets/images/resources/hero-slider-1.1.2.png') }}"
                                        alt="hero-slider-shape" class="hero-slider-one__img__two">
                                    <div class="hero-slider-one__images__two__btn">
                                        <span class="icon-right-arrow"></span>
                                    </div>
                                    <!-- /.hero-slider-one__image__bg -->
                                    <div class="hero-slider-one__img__two__bg"></div>
                                </div><!-- /.hero-slider-one__image -->
                            </div><!-- /.col-xxl-5 col-xl-6 -->
                        </div>
                    </div>
                </div>
            </div><!-- /.slider-item -->
            <div class="item">
                <div class="hero-slider-one__item">
                    <div class="hero-slider-one__bg"
                        style="background-image: url(assets/images/backgrounds/slider-1-1.jpg);">
                    </div><!-- /.hero-slider-one__bg -->
                    <div class="hero-slider-one__shapes">
                        <img src="{{ asset('public/assets/images/shapes/slider-shape-1-1.png') }}" alt=""
                            class="hero-slider-one__shape__one">
                        <img src="{{ asset('public/assets/images/shapes/slider-shape-1-2.png') }}" alt=""
                            class="hero-slider-one__shape__two">
                    </div>
                    <div class="container">
                        <div class="row gutter-y-60">
                            <div class="col-xxl-7 col-xl-6">
                                <div class="hero-slider-one__content">
                                    <h5 class="hero-slider-one__sub-title">Take the Digital Advantages</h5>
                                    <!-- /.slider-sub-title -->
                                    <h2 class="hero-slider-one__title">
                                        <span class="hero-slider-one__title__anim">Smart Marketing</span>
                                        <span class="hero-slider-one__title__anim">for Modern</span>
                                        <span class="hero-slider-one__title__anim"><span class="solu">Bra</span><span
                                                class="tion">nds</span></span>

                                    </h2><!-- /.slider-title -->
                                    <div class="hero-slider-one__title__anim__image">
                                        <img src="{{ asset('public/assets/images/shapes/slider-shape-1-6.png') }}"
                                            alt="">
                                    </div>
                                    <p class="hero-slider-one__text">We combine creativity with advanced analytics to boost
                                        visibility and performance. From SEO to social media and paid campaigns, every move
                                        is designed to maximize ROI.
                                    </p><!-- /.hero-slider-one__text -->
                                    <div class="hero-slider-one__btn">
                                        <a href="{{ route('seoService') }}" class="getizy-btn btn-hover-cropping">Discover
                                            More</a><!-- slider-btn -->


                                    </div>

                                </div><!-- /.hero-slider-one__content -->
                            </div><!-- /.col-xxl-7 col-xl-6 -->
                            <div class="col-xxl-5 col-xl-6">
                                <div class="hero-slider-one__images__one">
                                    <img src="{{ asset('public/assets/images/resources/hero-slider-1.2.png') }}"
                                        alt="hero-slider" class="hero-slider-one__img__one">
                                    <a href="" class="border-shape">
                                    </a>
                                    <div class="hero-slider-one__images__one__shape__one">
                                        <img src="{{ asset('public/assets/images/shapes/slider-shape-1-4.png') }}"
                                            alt="">
                                    </div>
                                    <div class="hero-slider-one__images__one__shape__two">
                                        <img src="{{ asset('public/assets/images/shapes/slider-shape-1-5.png') }}"
                                            alt="">
                                    </div>

                                </div><!-- /.hero-slider-one__image -->
                                <div class="hero-slider-one__images__two">
                                    <img src="{{ asset('public/assets/images/resources/hero-slider-1.1.2.png') }}"
                                        alt="hero-slider-shape" class="hero-slider-one__img__two">
                                    <div class="hero-slider-one__images__two__btn">
                                        <span class="icon-right-arrow"></span>
                                    </div>
                                    <!-- /.hero-slider-one__image__bg -->
                                    <div class="hero-slider-one__img__two__bg"></div>
                                </div><!-- /.hero-slider-one__image -->
                            </div><!-- /.col-xxl-5 col-xl-6 -->
                        </div>
                    </div>
                </div>
            </div><!-- /.slider-item -->
            <div class="item">
                <div class="hero-slider-one__item">
                    <div class="hero-slider-one__bg"
                        style="background-image: url(assets/images/backgrounds/slider-1-1.jpg);">
                    </div><!-- /.hero-slider-one__bg -->
                    <div class="hero-slider-one__shapes">
                        <img src="{{ asset('public/assets/images/shapes/slider-shape-1-1.png') }}" alt=""
                            class="hero-slider-one__shape__one">
                        <img src="{{ asset('public/assets/images/shapes/slider-shape-1-2.png') }}" alt=""
                            class="hero-slider-one__shape__two">
                    </div>
                    <div class="container">
                        <div class="row gutter-y-60">
                            <div class="col-xxl-7 col-xl-6">
                                <div class="hero-slider-one__content">
                                    <h5 class="hero-slider-one__sub-title">Take the Digital Advantages</h5>
                                    <!-- /.slider-sub-title -->
                                    <h2 class="hero-slider-one__title">
                                        <span class="hero-slider-one__title__anim">Building Digital</span>
                                        <span class="hero-slider-one__title__anim">Experiences That</span>
                                        <span class="hero-slider-one__title__anim"><span class="solu">Ins</span><span
                                                class="tion">pire</span></span>
                                    </h2><!-- /.slider-title -->
                                    <div class="hero-slider-one__title__anim__image">
                                        <img src="{{ asset('public/assets/images/shapes/slider-shape-1-6.png') }}"
                                            alt="">
                                    </div>
                                    <p class="hero-slider-one__text">Your website is more than pixels; it’s your story
                                        online. Our team delivers modern, responsive designs tailored to engage audiences
                                        and drive impact.
                                    </p><!-- /.hero-slider-one__text -->
                                    <div class="hero-slider-one__btn">
                                        <a href="{{ route('seoService') }}" class="getizy-btn btn-hover-cropping">Discover
                                            More</a><!-- slider-btn -->


                                    </div>

                                </div><!-- /.hero-slider-one__content -->
                            </div><!-- /.col-xxl-7 col-xl-6 -->
                            <div class="col-xxl-5 col-xl-6">
                                <div class="hero-slider-one__images__one">
                                    <img src="{{ asset('public/assets/images/resources/hero-slider-1.3.png') }}"
                                        alt="hero-slider" class="hero-slider-one__img__one">
                                    <a href="" class="border-shape"></a>
                                    <div class="hero-slider-one__images__one__shape__one">
                                        <img src="{{ asset('public/assets/images/shapes/slider-shape-1-4.png') }}"
                                            alt="">
                                    </div>
                                    <div class="hero-slider-one__images__one__shape__two">
                                        <img src="{{ asset('public/assets/images/shapes/slider-shape-1-5.png') }}"
                                            alt="">
                                    </div>

                                </div><!-- /.hero-slider-one__image -->
                                <div class="hero-slider-one__images__two">
                                    <img src="{{ asset('public/assets/images/resources/hero-slider-1.1.2.png') }}"
                                        alt="hero-slider-shape" class="hero-slider-one__img__two">
                                    <div class="hero-slider-one__images__two__btn">
                                        <span class="icon-right-arrow"></span>
                                    </div>
                                    <!-- /.hero-slider-one__image__bg -->
                                    <div class="hero-slider-one__img__two__bg"></div>
                                </div><!-- /.hero-slider-one__image -->
                            </div><!-- /.col-xxl-5 col-xl-6 -->
                        </div>
                    </div>
                </div>
            </div><!-- /.slider-item -->
        </div><!-- /.hero-slider-one__carousel -->
    </section><!-- /.hero-slider-one -->

    <section class="features-one section-space">
        <div class="features-one__shapes">
            <div class="body-shape-one"></div>
            <div class="body-shape-two"></div>
        </div>
        <div class="container">
            <div class="row gutter-y-80">
                <div class="col-lg-4 col-md-6">
                    <div class="features-one__item  wow fadeInUp" data-wow-duration='1500ms' data-wow-delay='000ms'>
                        <div class="features-one__card__hover">
                            <h2 class="features-one__card__hover__title">
                                Versatile Latest Technology
                            </h2>
                            <a href="" class="features-one__card__hover__btn "><span
                                    class="icon-right-arrow"></span></a>
                            <div class="features-one__card__hover__icon">
                                <span class="icon-idea-1"></span>
                            </div>
                        </div>
                        <div class="features-one__card">
                            <div class="features-one__card__top__wrap">
                                <h2 class="features-one__card__title">Versatile Latest
                                    Technology</h2>
                                <a href="" class="features-one__card__btn features-one__card__btn-two"><span
                                        class="icon-right-arrow"></span></a>
                                <p class="features-one__card__desc">Stay ahead of the curve with cutting-edge solutions.
                                    At Glorify Digital, we leverage the latest technology to drive efficiency and
                                    innovation, enabling your brand to stay competitive in today’s fast-paced market.
                                </p>
                            </div>
                            <div class="features-one__card__bottom__wrap">
                                <div class="features-one__card__image">
                                    <img src="{{ asset('public/assets/images/features/features-1.png') }}"
                                        alt="">
                                </div>
                                <div class="features-one__card__icon">
                                    <span class="icon-idea-1"></span>
                                </div>
                            </div>
                        </div>

                    </div>
                </div><!-- /.col-lg-4 col-md-6 -->
                <div class="col-lg-4 col-md-6">
                    <div class="features-one__item features-one__card__hover__active wow fadeInUp"
                        data-wow-duration='1500ms' data-wow-delay='200ms'>
                        <div class="features-one__card__hover ">
                            <h2 class="features-one__card__hover__title">
                                Business Planning
                                Strategies
                            </h2>
                            <a href="" class="features-one__card__hover__btn "><span
                                    class="icon-right-arrow"></span></a>
                            <div class="features-one__card__hover__icon">
                                <span class="icon-growth-1"></span>
                            </div>
                        </div>
                        <div class="features-one__card">
                            <div class="features-one__card__top__wrap">
                                <h2 class="features-one__card__title">Business Planning
                                    Strategies</h2>
                                <a href="" class="features-one__card__btn features-one__card__btn-two"><span
                                        class="icon-right-arrow"></span></a>
                                <p class="features-one__card__desc">A solid strategy is the foundation of success.
                                    Our expert team at Glorify Digital crafts tailored strategies that align with your
                                    business goals and market dynamics, ensuring growth and long-term success.
                                </p>
                            </div>
                            <div class="features-one__card__bottom__wrap">
                                <div class="features-one__card__image">
                                    <img src="{{ asset('public/assets/images/features/features-2.png') }}"
                                        alt="">
                                </div>
                                <div class="features-one__card__icon">
                                    <span class="icon-growth-1"></span>
                                </div>
                            </div>
                        </div>

                    </div>
                </div><!-- /.col-lg-4 col-md-6 -->
                <div class="col-lg-4 col-md-6">
                    <div class="features-one__item wow fadeInUp " data-wow-duration='1500ms' data-wow-delay='400ms'>
                        <div class="features-one__card__hover">
                            <h2 class="features-one__card__hover__title">
                                Professional Team Members
                            </h2>
                            <a href="" class="features-one__card__hover__btn"><span
                                    class="icon-right-arrow"></span></a>
                            <div class="features-one__card__hover__icon">
                                <span class="icon-address-book-2"></span>
                            </div>
                        </div>
                        <div class="features-one__card">
                            <div class="features-one__card__top__wrap">
                                <h2 class="features-one__card__title">Professional Team Members</h2>
                                <a href="" class="features-one__card__btn"><span
                                        class="icon-right-arrow"></span></a>
                                <p class="features-one__card__desc">Collaboration with experts who understand your
                                    business.
                                    At Glorify Digital, our diverse and skilled team collaborates to deliver personalized,
                                    high-quality digital solutions that make a lasting impact.
                                </p>
                            </div>
                            <div class="features-one__card__bottom__wrap">
                                <div class="features-one__card__image">
                                    <img src="{{ asset('public/assets/images/features/features-3.png') }}"
                                        alt="">
                                </div>
                                <div class="features-one__card__icon">
                                    <span class="icon-address-book-2"></span>
                                </div>
                            </div>
                        </div>

                    </div>
                </div><!-- /.col-lg-4 col-md-6 -->
            </div><!-- /.row -->
        </div><!-- /.container -->
    </section><!-- /.features-one -->

    <section class="about-one section-space">
        <div class="about-one__bg"></div>
        <div class="about-one__shapes">
            <div class="body-shape-one"></div>
            <div class="body-shape-two"></div>
        </div><!-- /.about-one__shapes-->
        <div class="container">
            <div class="row">
                <div class="col-lg-7">
                    <div class="about-one__images  wow fadeInUp" data-wow-delay="500ms">
                        <div class="about-one__img__one">
                            <img src="{{ asset('public/assets/images/about/about-1-1.png') }}" alt="">
                        </div>
                        <div class="about-one__img__two">
                            <img src="{{ asset('public/assets/images/about/about-1-2.png') }}" alt="">
                        </div>
                        <div class="about-one__logo__icon">
                            <img src="{{ asset('public/assets/images/resources/inner-logo-light.png') }}" alt="">
                        </div>
                    </div>
                </div><!-- /.col-lg-7 -->
                <div class="col-lg-5">
                    <div class="about-one__wrapper  wow fadeInUp" data-wow-delay="500ms">
                        <div class="about-one__wrapper__bg__overlay"></div>
                        <div class="about-one__content">
                            <div class="sec-title">
                                <h6 class="sec-title__tagline">
                                    <span class="icon-sec-icon"></span>
                                    About us
                                </h6><!-- /.sec-title__tagline -->

                                <h2 class="sec-title__title">Explore Our Global Marketing Expertise</h2>
                                <!-- /.sec-title__title -->
                            </div><!-- /.sec-title -->
                            <div class="about-one__content__desc">
                                At Glorify Digital, we’re here to help your brand reach its fullest potential through
                                tailored digital marketing strategies. With our expertise, we ensure your message gets to
                                the right audience, driving meaningful results and long-term success.

                            </div>
                            <div class="about-one__content__eliment">
                                <div class="about-one__content__eliment__img">
                                    <img src="{{ asset('public/assets/images/about/about-1.3.png') }}" alt="">
                                </div>
                                <div class="about-one__content__eliment__content">
                                    <h3 class="about-one__content__eliment__title">Free Consultation</h3>
                                    <p class="about-one__content__eliment__desc">Begin your journey with a complimentary
                                        consultation and let us assess your brand’s current position.
                                    </p>
                                </div>
                            </div>
                            <ul class="about-one__content__list">
                                <li><i class="fa-solid fa-circle-check"></i>Expert Digital Marketing Strategies
                                </li>
                                <li><i class="fa-solid fa-circle-check"></i>Data-Driven Insights

                                </li>
                                <li><i class="fa-solid fa-circle-check"></i>Tailored Solutions for Growth</li>
                            </ul>
                            <a href="{{ route('about') }}" class="getizy-btn btn-hover-cropping">Discover More</a>
                        </div>
                    </div>
                </div><!-- /.col-lg-5-->
            </div><!-- /.row -->
        </div><!-- /.container -->
    </section><!-- /.about-one -->

    <section class="service-one section-space-top">
        <div class="service-one__shapes">
            <div class="body-shape-one"></div>
            <div class="body-shape-two"></div>
        </div><!-- /.service-one -->
        <div class="container">
            <div class="row">
                <div class="col-xl-6 col-lg-8">
                    <div class="service-one__card__wrap  wow fadeInUp" data-wow-delay="500ms">
                        <div class="service-one__card__shape"></div><!-- /.service-one__card__shape -->
                        <div class="service-one__card__single">
                            <div class="service-one__card">
                                <div class="service-one__card__icon">
                                    <span class="icon-software-2"></span>
                                </div>
                                <a href="{{ route('webDevelopment') }}" class="service-one__card__title">Website <br>
                                    development</a>
                                <p class="service-one__card__desc">Build powerful, responsive websites tailored to your
                                    business needs.
                                </p>
                                <a href="{{ route('webDevelopment') }}" class="service-one__card__btn">
                                    Read More
                                    <div class="service-one__card__arrow">
                                        <span class="icon-right-arrow"></span>
                                    </div>
                                </a>
                            </div><!-- /.service-one__card -->
                        </div>
                        <div class="service-one__card__single">
                            <div class="service-one__card">
                                <div class="service-one__card__icon">
                                    <span class="icon-user-experience-1"></span>
                                </div>
                                <a href="{{ route('webDesign') }}" class="service-one__card__title">Digital <br>
                                    Product Design</a>
                                <p class="service-one__card__desc">Craft user-friendly digital products that captivate and
                                    convert.
                                </p>
                                <a href="{{ route('webDesign') }}" class="service-one__card__btn">
                                    Read More
                                    <div class="service-one__card__arrow">
                                        <span class="icon-right-arrow"></span>
                                    </div>
                                </a>
                            </div><!-- /.service-one__card -->
                        </div>
                        <div class="service-one__card__single">
                            <div class="service-one__card">
                                <div class="service-one__card__icon">
                                    <span class="icon-growth-2"></span>
                                </div>
                                <a href="{{ route('socialMediaMarketing') }}" class="service-one__card__title">marketing
                                    <br>
                                    strategy</a>
                                <p class="service-one__card__desc">Implement effective marketing strategies to drive growth
                                    and engagement.</p>
                                <a href="{{ route('socialMediaMarketing') }}" class="service-one__card__btn">
                                    Read More
                                    <div class="service-one__card__arrow">
                                        <span class="icon-right-arrow"></span>
                                    </div>
                                </a>
                            </div><!-- /.service-one__card -->
                        </div>
                        <div class="service-one__card__single">
                            <div class="service-one__card">
                                <div class="service-one__card__icon">
                                    <span class="icon-vector-1"></span>
                                </div>
                                <a href="{{ route('webDesign') }}" class="service-one__card__title">Modern <br>
                                    designing</a>
                                <p class="service-one__card__desc">Create visually stunning designs that reflect your
                                    brand’s identity.
                                </p>
                                <a href="{{ route('webDesign') }}" class="service-one__card__btn">
                                    Read More
                                    <div class="service-one__card__arrow">
                                        <span class="icon-right-arrow"></span>
                                    </div>
                                </a>
                            </div><!-- /.service-one__card -->
                        </div>
                    </div><!-- /.service-one__card__wrap -->
                </div><!-- /.col-xl-6 col-lg-8 -->
                <div class="col-xl-6 col-lg-8 col-md-12">
                    <div class="service-one__content  wow fadeInUp" data-wow-delay="500ms">
                        <div class="sec-title">
                            <h6 class="sec-title__tagline">
                                <span class="icon-sec-icon"></span>
                                Our Service
                            </h6><!-- /.sec-title__tagline -->
                            <h2 class="sec-title__title">We Deliver Excellence in Every Service</h2>
                            <!-- /.sec-title__title -->
                        </div><!-- /.sec-title -->
                        <p class="service-one__desc">
                            At Glorify Digital, we’re committed to delivering exceptional services that boost your brand’s
                            online presence. From SEO to web development and digital marketing, we offer cutting-edge
                            solutions designed to foster your business’s growth. Our personalized strategies leverage
                            innovative tools and expert execution to drive lasting success. We focus on providing tailored
                            solutions that meet your specific needs, ensuring measurable results and maximum ROI.


                        </p>
                        <p>Whether you’re looking to improve search engine rankings, create an engaging website, or develop
                            a powerful marketing strategy, we have the expertise to support your business at every stage.
                            Let us help you unlock your brand’s full potential and achieve sustained growth in the
                            competitive digital landscape.
                        </p>
                        <a href="{{ route('allServices') }}" class="getizy-btn btn-hover-cropping">Discover More</a>
                    </div>
                </div><!-- /.col-xl-6 col-lg-8 col-md-12 -->
            </div><!-- /.row -->
        </div><!-- /.container -->
    </section><!-- /.service-one -->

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
                            <p class="testimonials-one__carousel__item__content__text">There are many variations of
                                passages of Lorem Ipsum available, but the majority have suffered alteration in some form,
                                by injected humor. </p>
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
                            <p class="testimonials-one__carousel__item__content__text">The team’s dedication and quality of
                                service are unparalleled. They helped us streamline our processes and maximize our business
                                potential. </p>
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
                            <p class="testimonials-one__carousel__item__content__text">Working with this team has been a
                                fantastic experience. Their expertise and commitment to success have helped us grow our
                                business exponentially. </p>
                            <!-- /.testimonials-one__inner__carousel__item__content__text -->

                        </div><!-- /.testimonials-one__inner__carousel__item__content -->
                    </div><!-- /.testimonials-one__inner__carousel__item -->
                </div><!-- /.testimonials-one__inner__carousel -->
            </div><!-- /.container -->

        </div><!-- /.testimonials-one__inner -->
    </section><!-- /.testimonials-one -->

    <section class="why-choose-one section-space">
        <div class="why-choose-one__shapes">
            <div class="body-shape-one"></div>
            <div class="body-shape-two"></div>
        </div><!-- /.why-choose-one__shapes -->
        <div class="container">
            <div class="row">
                <div class="col-lg-6 col-md-12">
                    <div class="why-choose-one__wrap wow " data-wow-delay="500ms">

                        <div class="why-choose-one__image">
                            <img src="{{ asset('public/assets/images/why-choose/why-choose-1.png') }}" alt="">
                        </div>
                    </div>
                </div><!-- /.col-lg-6 col-md-12 -->
                <div class="col-lg-6 col-md-12">
                    <div class="why-choose-one__content wow fadeInUp" data-wow-delay="500ms">
                        <div class="sec-title ">
                            <h6 class="sec-title__tagline ">
                                <span class="icon-sec-icon"></span>
                                Why Choose Us

                            </h6><!-- /.sec-title__tagline -->

                            <h2 class="sec-title__title">Choose Glorify Digital for Proven Success</h2>
                            <!-- /.sec-title__title -->
                        </div><!-- /.sec-title -->
                        <p class="why-choose-one__desc">
                            At Glorify Digital, we are committed to delivering exceptional digital marketing strategies that
                            drive business success. With decades of experience and a thorough understanding of market
                            trends, we help brands unlock the full power of their brands.

                        </p>
                        <div class="why-choose-one__cards">
                            <div class="why-choose-one__card__single">
                                <div class="why-choose-one__card__top">
                                    <span class="icon-high-quality-1"></span>
                                    <h4 class="why-choose-one__card__title">Expertise and
                                        <br>
                                        Proven Results
                                    </h4>
                                </div>
                                <p class="why-choose-one__card__desc">
                                    Our data-driven strategies are designed to maximize your ROI, grow your online presence,
                                    and align with your business goals. We guarantee sustainable growth and quantifiable
                                    results.
                                </p>
                            </div>
                            <div class="why-choose-one__card__single">
                                <div class="why-choose-one__card__top">
                                    <span class="icon-group-1"></span>
                                    <h4 class="why-choose-one__card__title">Dedicated <br> Professionals
                                    </h4>
                                </div>
                                <p class="why-choose-one__card__desc">
                                    Our team consists of leading industry professionals who collaborate with you to deliver
                                    personalized strategies and targeted solutions to meet your business goals.

                                </p>
                            </div>
                        </div>
                    </div>
                    <a href="{{ route('about') }}" class="getizy-btn btn-hover-cropping wow fadeInUp"
                        data-wow-delay="500ms">Discover More</a>
                </div><!-- /.col-lg-6 col-md-12 -->
            </div><!-- /.row -->
        </div><!-- /.container -->
    </section><!-- /.why-choose-one -->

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

    <section class="faq-page section-space pt-0">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="sec-title wow fadeInUp animated" data-wow-duration="1500ms"
                        style="visibility: visible; animation-duration: 1500ms; animation-name: fadeInUp;">
                        <h6 class="sec-title__tagline text-center"> <span class="icon-sec-icon"></span>FAQs</h6>
                        <!-- /.sec-title__tagline -->

                        <h3 class="sec-title__title text-center">Frequently Asked Questions </h3>
                        <!-- /.sec-title__title -->
                    </div><!-- /.sec-title -->
                </div><!-- /.col-md-12 -->
            </div><!-- /.row -->
            <div class="faq-one__wrappper">
                <div class="row gutter-y-50">
                    <div class="col-lg-6">
                        <div class="faq-one__accordion">
                            <div class="faq-accordion getizy-accordion" data-grp-name="getizy-accordion">
                                <div class="accordion wow fadeInUp animated" data-wow-duration="1500ms"
                                    data-wow-delay="00ms"
                                    style="visibility: visible; animation-duration: 1500ms; animation-delay: 0ms; animation-name: fadeInUp;">
                                    <div class="accordion-title">
                                        <h4>
                                            What services does Glorify Digital offer?
                                            <span class="accordion-title__icon"></span><!-- /.accordion-title__icon -->
                                        </h4>
                                    </div><!-- /.accordion-title -->
                                    <div class="accordion-content" style="display: none;">
                                        <div class="inner">
                                            <p>Glorify Digital provides a wide range of digital marketing services,
                                                including SEO, content marketing, social media management, and web
                                                development, to help businesses grow online.</p>
                                        </div><!-- /.accordion-content -->
                                    </div>
                                </div><!-- /.accordion-item -->
                                <div class="accordion wow fadeInUp animated" data-wow-duration="1500ms"
                                    data-wow-delay="00ms"
                                    style="visibility: visible; animation-duration: 1500ms; animation-delay: 0ms; animation-name: fadeInUp;">
                                    <div class="accordion-title">
                                        <h4>
                                            How can Glorify Digital help my business?
                                            <span class="accordion-title__icon"></span><!-- /.accordion-title__icon -->
                                        </h4>
                                    </div><!-- /.accordion-title -->
                                    <div class="accordion-content" style="display: none;">
                                        <div class="inner">
                                            <p>Our expert strategies focus on increasing online visibility, boosting
                                                traffic, and converting leads into customers, all while ensuring sustainable
                                                growth for your business. </p>
                                        </div><!-- /.accordion-content -->
                                    </div>
                                </div><!-- /.accordion-item -->
                                <div class="accordion wow fadeInUp animated" data-wow-duration="1500ms"
                                    data-wow-delay="00ms"
                                    style="visibility: visible; animation-duration: 1500ms; animation-delay: 0ms; animation-name: fadeInUp;">
                                    <div class="accordion-title">
                                        <h4>
                                            Why should I choose Glorify Digital for my digital marketing needs?
                                            <span class="accordion-title__icon"></span><!-- /.accordion-title__icon -->
                                        </h4>
                                    </div><!-- /.accordion-title -->
                                    <div class="accordion-content" style="display: none;">
                                        <div class="inner">
                                            <p>With over 20 years of experience, a dedicated team, and a client-centric
                                                approach, Glorify Digital offers tailored solutions that meet your specific
                                                business goals. </p>
                                        </div><!-- /.accordion-content -->
                                    </div>
                                </div><!-- /.accordion-item -->
                                <div class="accordion wow fadeInUp animated active" data-wow-duration="1500ms"
                                    data-wow-delay="00ms"
                                    style="visibility: visible; animation-duration: 1500ms; animation-delay: 0ms; animation-name: fadeInUp;">
                                    <div class="accordion-title">
                                        <h4>
                                            How long will it take to see results from your services?

                                            <span class="accordion-title__icon"></span><!-- /.accordion-title__icon -->
                                        </h4>
                                    </div><!-- /.accordion-title -->
                                    <div class="accordion-content" style="">
                                        <div class="inner">
                                            <p>The timeline depends on your business goals and the scope of services
                                                provided. Typically, significant improvements can be seen within 3-6 months,
                                                especially for SEO and content marketing. </p>
                                        </div><!-- /.accordion-content -->
                                    </div>
                                </div><!-- /.accordion-item -->
                            </div><!-- /.faq-accordion -->
                        </div><!-- /.faq-one__accordion -->
                    </div><!-- /.col-lg-6 -->
                    <div class="col-lg-6">
                        <div class="faq-one__images">
                            <div class="faq-one__img">
                                <img src="{{ asset('public/assets/images/resources/faq-1-1.webp') }}" alt>
                            </div>

                        </div><!-- /.faq-one__images -->
                    </div><!-- /.col-lg-6 -->
                </div><!-- /.row -->
            </div><!-- /.faq-one__wrappper -->
        </div><!-- /.container -->
    </section>

    <!-- <section class="blog-one section-space ">
                <div class="blog-one__shapes">
                    <div class="body-shape-one"></div>
                    <div class="body-shape-two"></div>
                </div>            <div class="container">
                    <div class="sec-title  text-center wow fadeInUp" data-wow-duration='300ms'>

                        <h6 class="sec-title__tagline">
                            <span class="icon-sec-icon"></span>
                            Articles
                        </h6>

                        <h3 class="sec-title__title">Latest News & Articles from <br> the Blog Posts</h3>
                       
                    </div>
                    <div class="blog-one__wrapper">
                        <div class="blog-one__carousel getizy-owl__carousel getizy-owl__carousel--with-shadow  owl-carousel owl-theme"
                            data-owl-options='{
                                     "items": 1,
                                     "margin": 0,
                                     "loop": false,
                                     "smartSpeed": 700,
                                     "nav": false,
                                     "dots": false,
                                     "autoplay": false,
                                     "responsive": {
                                         "0": {
                                             "items": 1
                                         },
                                         "775": {
                                             "items": 2,
                                             "margin": 30
                                         },
                                         "992": {
                                             "items": 3,
                                             "margin": 30
                                         }
                                     }
                                     }'>
                            <div class="item">
                                <div class="blog-card wow fadeInUp" data-wow-duration='1500ms' data-wow-delay='00ms'>
                                    <div class="blog-card__image">
                                        <div class="blog-card__image-item">
                                            <img src="{{ asset('public/assets/images/blog/blog-1.1.png') }}"
                                                alt="10 Simple Practices that Will Help You Get 1% ">
                                        </div>
                                        <a class="blog-card__image-link"><span
                                                class="sr-only">10
                                                Simple Practices that Will Help You Get 1% </span></a>
                                    </div>

                                    <div class="blog-card__content">
                                        <div class="blog-card__date">
                                            <h2 class="blog-card__date__month">03</h2>
                                            <span class="blog-card__date__year">fev</span>
                                        </div>
                                        <a class="blog-card__meta">
                                            <div class="blog-card__content-thumb">
                                                <div class="author-img">
                                                    <img src="{{ asset('public/assets/images/blog/lp-1.1.png') }}" alt>
                                                </div>
                                            </div>
                                            <div class="blog-card__content-author">
                                                <h6 class="author-name">Dianne Russell</h6>
                                                <span class="author-title">Admin</span>
                                            </div>
                                        </a>
                                        <h3 class="blog-card__title"><a>10 Simple Practices
                                                that
                                                Will Help You Get 1%</a></h3>
                                        <a
                                            class="getizy-btn btn-hover-cropping getizy-btn--black"> Read
                                            more</a>
                                    </div>
                                </div>
                            </div>

                            <div class="item">
                                <div class="blog-card wow fadeInUp" data-wow-duration='1500ms' data-wow-delay='200ms'>
                                    <div class="blog-card__image">
                                        <div class="blog-card__image-item">
                                            <img src="{{ asset('public/assets/images/blog/blog-1.2.png') }}"
                                                alt="10 Simple Practices that Will Help You Get 1% ">
                                        </div>
                                        <a class="blog-card__image-link"><span
                                                class="sr-only">10
                                                Simple Practices that Will Help You Get 1% </span></a>
                                    </div>

                                    <div class="blog-card__content">
                                        <div class="blog-card__date">
                                            <h2 class="blog-card__date__month">04</h2>
                                            <span class="blog-card__date__year">jan</span>
                                        </div>
                                        <a class="blog-card__meta">
                                            <div class="blog-card__content-thumb">
                                                <div class="author-img">
                                                    <img src="{{ asset('public/assets/images/blog/lp-1.2.png') }}" alt>
                                                </div>
                                            </div>
                                            <div class="blog-card__content-author">
                                                <h6 class="author-name">Brooklyn Simmons</h6>
                                                <span class="author-title">Admin</span>
                                            </div>
                                        </a>
                                        <h3 class="blog-card__title"><a>10 Simple Practices
                                                that
                                                Will Help You Get 1%</a></h3>
                                        <a
                                            class="getizy-btn btn-hover-cropping getizy-btn--black"> Read
                                            more</a>
                                    </div>
                                </div>
                            </div>

                            <div class="item">
                                <div class="blog-card wow fadeInUp" data-wow-duration='1500ms' data-wow-delay='400ms'>
                                    <div class="blog-card__image">
                                        <div class="blog-card__image-item">
                                            <img src="{{ asset('public/assets/images/blog/blog-1.3.png') }}"
                                                alt="10 Simple Practices that Will Help You Get 1% ">
                                        </div>
                                        <a class="blog-card__image-link"><span
                                                class="sr-only">10
                                                Simple Practices that Will Help You Get 1% </span></a>
                                    </div>

                                    <div class="blog-card__content">
                                        <div class="blog-card__date">
                                            <h2 class="blog-card__date__month">06</h2>
                                            <span class="blog-card__date__year">mar</span>
                                        </div>
                                        <a class="blog-card__meta">
                                            <div class="blog-card__content-thumb">
                                                <div class="author-img">
                                                    <img src="{{ asset('public/assets/images/blog/lp-1.3.png') }}" alt>
                                                </div>
                                            </div>
                                            <div class="blog-card__content-author">
                                                <h6 class="author-name">Darrell Steward</h6>
                                                <span class="author-title">Admin</span>
                                            </div>
                                        </a>
                                        <h3 class="blog-card__title"><a>10 Simple Practices
                                                that
                                                Will Help You Get 1%</a></h3>
                                        <a
                                            class="getizy-btn btn-hover-cropping getizy-btn--black"> Read
                                            more</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section> -->

@endsection
