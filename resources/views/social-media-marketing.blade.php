@extends('layouts.app')
@section('title', $title)
@section('meta_description', $desc)
@section('meta_keywords', $key)

@section('section')
    <section class="page-header">
        <div class="page-header__bg" style="background-image: url({{asset('public/assets/images/backgrounds/page-header-bg.jpg')}});">
        </div>
        <div class="page-header__bg__overlay"></div>
        <!-- /.page-header__bg -->
        <div class="container">
            <h1 class="page-header__title">Social Media Marketing</h1>
            
        </div><!-- /.container -->
    </section><!-- /.page-header -->

    <section class="about-two section-space" id="about">
        <div class="about-two__shapes">
            <div class="body-shape-one"></div>
        </div>
        <div class="container">
            <div class="row">
                <div class="col-xl-6 col-lg-6">
                    <div class="about-two__wrapper  wow fadeInUp" data-wow-delay="500ms">
                        <div class="sec-title">
                          
                            <h2 class="sec-title__title">Smart Social. Real Results</h2>
                            <!-- /.sec-title__title -->
                        </div><!-- /.sec-title -->
                        <p class="about-two__desc">
                       There are countless social media strategies available, but only a few deliver real results. At Glorify Digital, we craft authentic campaigns that engage audiences and boost your brand’s online presence.

                        </p>
                        <div class="about-two__features">
                            <div class="about-two__item">
                                <div class="about-two__item__eliment">
                                    <div class="about-two__item__eliment__icon"><span class="icon-idea-1"></span>
                                    </div>
                                    <h5 class="about-two__item__eliment__title">Innovative Social Media Strategies
</h5>
                                </div>
                                <p class="about-two__item__desc">We use modern tools to craft creative campaigns that reach your audience.
 </p>
                            </div>
                            <div class="about-two__line"></div>
                            <div class="about-two__item">
                                <div class="about-two__item__eliment">
                                    <div class="about-two__item__eliment__icon">
                                        <span class="icon-address-book-2"></span>
                                    </div>
                                    <h5 class="about-two__item__eliment__title">Experienced Digital Marketing Team</h5>
                                </div>
                                <p class="about-two__item__desc">Our experts use creative strategies to grow your business through social media.
</p>
                            </div>
                        </div>
                        <div class="about-two__list__image">
                            <div class="about-two__list">
                                <ul>
                                    <li><i class="fa-solid fa-circle-check"></i>Creative Social Media Strategies

                                    </li>
                                    <li><i class="fa-solid fa-circle-check"></i>Data-Driven Marketing Approach

                                    </li>
                                    <li><i class="fa-solid fa-circle-check"></i>Expert Social Media Specialists

                                    </li>
                                </ul>


                            </div>
                            <div class="about-two__list__img">
                                <img src="{{ asset('public/assets/images/about/social-2.1.png') }}" alt="">
                            </div>
                        </div>
                      
                    </div><!-- /.about-two__wrapper -->
                </div><!-- /.col-xl-6 col-lg-6 -->
                <div class="col-xl-6 col-lg-6">
                    <div class="about-two__image__wrap  wow fadeInUp" data-wow-delay="500ms">
                        <div class="about-two__image">
                            <img src="{{ asset('public/assets/images/about/social-2.2.png') }}" alt="">
                        </div>
                        <div class="about-two__image__shape">
                            <img src="{{ asset('public/assets/images/shapes/about-shape-2-1.png') }}" alt=""
                                class="">
                            <div class="about-two__experience count-box">
                                <div class="about-two__experience__years">
                                    <h2 class="about-two__experience__years__text count-text" data-stop="20"
                                        data-speed="1500">
                                    </h2>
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

    <section class="service-page section-space pt-0">
        <div class="container">
            <div class="row gutter-y-30">
                <div class="col-md-6 col-lg-4">
                    <div class="service-one__card">
                        <div class="service-one__card__icon">
                          <img src="{{ asset('public/assets/images/favicons/media.png') }}" alt="">
                        </div>
                        <div class="service-one__card__title">Social Media Strategy & Planning
</div>
                        <p class="service-one__card__desc">We create customized social media strategies that align with your business goals, audience, and brand voice to maximize growth and engagement.
 </p>
                      
                    </div><!-- /.service-one__card -->
                </div><!-- /.col-md-6 col-lg-4 -->

                <div class="col-md-6 col-lg-4">
                    <div class="service-one__card">
                        <div class="service-one__card__icon">
                         <img src="{{ asset('public/assets/images/favicons/content-management.png') }}" alt="">
                        </div>
                        <div class="service-one__card__title">Content Creation & Management
</div>
                        <p class="service-one__card__desc">Our creative team designs compelling visuals, videos, and posts that boost visibility and connect with your audience on every platform.
</p>
                      
                    </div><!-- /.service-one__card -->
                </div><!-- /.col-md-6 col-lg-4 -->

                <div class="col-md-6 col-lg-4">
                    <div class="service-one__card">
                        <div class="service-one__card__icon">
                           <img src="{{ asset('public/assets/images/favicons/social-marketing-addvertise.png') }}" alt="">
                        </div>
                        <div class="service-one__card__title">Social Media Advertising (Paid Campaigns)</div>
                        <p class="service-one__card__desc">From Facebook to LinkedIn Ads, we manage targeted campaigns that increase traffic, generate leads, and drive measurable ROI.
 </p>
                        
                    </div><!-- /.service-one__card -->
                </div><!-- /.col-md-6 col-lg-4 -->

                <div class="col-md-6 col-lg-4">
                    <div class="service-one__card">
                        <div class="service-one__card__icon">
                            <img src="{{ asset('public/assets/images/favicons/influencer.png') }}" alt="">
                        </div>
                        <div class="service-one__card__title">Influencer & Brand Collaboration
</div>
                        <p class="service-one__card__desc">We help you connect with the right influencers to expand your reach, build credibility, and grow your community authentically.
</p>
                       
                    </div><!-- /.service-one__card -->
                </div><!-- /.col-md-6 col-lg-4 -->

                <div class="col-md-6 col-lg-4">
                    <div class="service-one__card">
                        <div class="service-one__card__icon">
                            <img src="{{ asset('public/assets/images/favicons/analytics_reporting.png') }}" alt="">
                        </div>
                        <div class="service-one__card__title">Social Media Analytics & Reporting
</div>
                        <p class="service-one__card__desc">Get detailed insights and performance reports to track engagement, reach, and campaign success — helping you make data-driven decisions.
 </p>
                       
                    </div><!-- /.service-one__card -->
                </div><!-- /.col-md-6 col-lg-4 -->

                <div class="col-md-6 col-lg-4">
                    <div class="service-one__card">
                        <div class="service-one__card__icon">
                          <img src="{{ asset('public/assets/images/favicons/onlinerepotation.png') }}" alt="">
                        </div>
                        <div class="service-one__card__title">Online Reputation Management
</div>
                        <p class="service-one__card__desc">We monitor and manage your brand’s presence online, ensuring positive engagement and building trust with your audience.
 </p>
                 
                    </div><!-- /.service-one__card -->
                </div><!-- /.col-md-6 col-lg-4 -->


            </div><!-- /.row -->
        </div><!-- /.container -->
    </section><!-- /.blog-one blog-one-->

    <section class="service-two section-space" id="services">
        <div class="service-two__bg"></div>
        <div class="container">
            <div class="service-two__wrapper">
                <div class="sec-title">
                    <h6 class="sec-title__tagline text-center">
                        <span class="icon-sec-icon"></span>
                        Our Service
                    </h6><!-- /.sec-title__tagline -->

                    <h2 class="sec-title__title text-center">We Deliver Powerful Social Media Marketing Solutions That Help Brands Grow Online
</h2>
                    <!-- /.sec-title__title -->
                </div><!-- /.sec-title -->
                <div class="service-two__content">
                    <div class="service-two__item wow fadeInUp" data-wow-duration='1500ms' data-wow-delay='000ms'>
                        <div class="service-two__item__content">
                            <div class="service-two__item__title">Social Media Strategy
</div>
                            <div class="service-two__item__shape">
                              
                            </div>
                            <p class="service-two__item__desc">We develop custom strategies that strengthen your online presence and drive meaningful audience engagement.
</p>
                        </div>
                        <div class="service-two__right">
                            <div class="service-two__icon">
                                <span class="icon-right-arrow"></span>
                            </div>

</div>
                        <div class="service-two__hover__img">
                            <img src="{{ asset('public/assets/images/services/social1.png') }}" alt="">
                        </div>
                    </div><!-- /.service-two__item -->
                    <div class="service-two__item wow fadeInUp" data-wow-duration='1500ms' data-wow-delay='200ms'>
                        <div class="service-two__item__content">
                            <div class="service-two__item__title">Creative Content Design
</div>
                            <div class="service-two__item__shape">
                             

                            </div>
                            <p class="service-two__item__desc">Our experts craft visually stunning and engaging posts that highlight your brand and attract attention across platforms.
</p>
                        </div>
                       
                        <div class="service-two__hover__img">
                            <img src="{{ asset('public/assets/images/services/social2.png') }}" alt="">
                        </div>
                    </div><!-- /.service-two__item -->
                    <div class="service-two__item wow fadeInUp" data-wow-duration='1500ms' data-wow-delay='400ms'>
                        <div class="service-two__item__content">
                            <div class="service-two__item__title">Targeted Ad Campaigns
</div>
                            <div class="service-two__item__shape">
                             

                            </div>
                            <p class="service-two__item__desc">Boost visibility and conversions with paid social ads designed to reach the right audience and deliver measurable results.
</p>
                        </div>
                        <div class="service-two__right">
                            <div class="service-two__icon">
                                <span class="icon-right-arrow"></span>
                            </div>

</div>
                        <div class="service-two__hover__img">
                            <img src="{{ asset('public/assets/images/services/social3.png') }}" alt="">
                        </div>
                    </div><!-- /.service-two__item -->
                    <div class="service-two__item wow fadeInUp" data-wow-duration='1500ms' data-wow-delay='600ms'>
                        <div class="service-two__item__content">
                            <div class="service-two__item__title">Performance Analytics
</div>
                            <div class="service-two__item__shape">
                               
                            </div>
                            <p class="service-two__item__desc">Track campaign success with real-time reports and insights to optimize your marketing performance effectively.
</p>
                        </div>
                        
                        <div class="service-two__hover__img">
                            <img src="{{ asset('public/assets/images/services/social4.png') }}" alt="">
                        </div>
                    </div><!-- /.service-two__item -->
                </div><!-- /.service-two__content -->
            </div><!-- /.service-two__wrapper -->
        </div><!-- /.container -->
    </section><!-- /.service-two -->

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
   <section class="faq-page section-space">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <div class="sec-title wow fadeInUp animated" data-wow-duration="1500ms" style="visibility: visible; animation-duration: 1500ms; animation-name: fadeInUp;">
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
                                    <div class="accordion wow fadeInUp animated" data-wow-duration="1500ms" data-wow-delay="00ms" style="visibility: visible; animation-duration: 1500ms; animation-delay: 0ms; animation-name: fadeInUp;">
                                        <div class="accordion-title">
                                            <h4>
                                                What is Social Media Marketing, and why is it important for my business?

                                                <span class="accordion-title__icon"></span><!-- /.accordion-title__icon -->
                                            </h4>
                                        </div><!-- /.accordion-title -->
                                        <div class="accordion-content" style="display: none;">
                                            <div class="inner">
                                                <p>Social Media Marketing (SMM) helps your business connect with your audience, build brand awareness, and drive sales through platforms like Facebook, Instagram, LinkedIn, and X (Twitter). It’s essential for increasing visibility and customer engagement.
</p>
                                            </div><!-- /.accordion-content -->
                                        </div>
                                    </div><!-- /.accordion-item -->
                                    <div class="accordion wow fadeInUp animated" data-wow-duration="1500ms" data-wow-delay="00ms" style="visibility: visible; animation-duration: 1500ms; animation-delay: 0ms; animation-name: fadeInUp;">
                                        <div class="accordion-title">
                                            <h4>
                                              Which social media platforms do you manage?

                                                <span class="accordion-title__icon"></span><!-- /.accordion-title__icon -->
                                            </h4>
                                        </div><!-- /.accordion-title -->
                                        <div class="accordion-content" style="display: none;">
                                            <div class="inner">
                                                <p>We manage all major platforms, including Facebook, Instagram, LinkedIn, YouTube, X (Twitter), and Pinterest—creating tailored strategies to meet your brand’s goals.
 </p>
                                            </div><!-- /.accordion-content -->
                                        </div>
                                    </div><!-- /.accordion-item -->
                                    <div class="accordion wow fadeInUp animated" data-wow-duration="1500ms" data-wow-delay="00ms" style="visibility: visible; animation-duration: 1500ms; animation-delay: 0ms; animation-name: fadeInUp;">
                                        <div class="accordion-title">
                                            <h4>
                                                How does social media marketing help increase sales?

                                                <span class="accordion-title__icon"></span><!-- /.accordion-title__icon -->
                                            </h4>
                                        </div><!-- /.accordion-title -->
                                        <div class="accordion-content" style="display: none;">
                                            <div class="inner">
                                                <p>Through targeted ads, engaging content, and audience analysis, social media marketing drives qualified leads to your website or store, helping convert followers into loyal customers.
 </p>
                                            </div><!-- /.accordion-content -->
                                        </div>
                                    </div><!-- /.accordion-item -->
                                    <div class="accordion wow fadeInUp animated active" data-wow-duration="1500ms" data-wow-delay="00ms" style="visibility: visible; animation-duration: 1500ms; animation-delay: 0ms; animation-name: fadeInUp;">
                                        <div class="accordion-title">
                                            <h4>
                                               How long does it take to see results from social media marketing?

                                                <span class="accordion-title__icon"></span><!-- /.accordion-title__icon -->
                                            </h4>
                                        </div><!-- /.accordion-title -->
                                        <div class="accordion-content" style="">
                                            <div class="inner">
                                                <p>Most businesses start seeing engagement growth within the first month, while significant sales and brand awareness results usually appear within 3–6 months of consistent campaigns.
 </p>
                                            </div><!-- /.accordion-content -->
                                        </div>
                                    </div><!-- /.accordion-item -->
                                </div><!-- /.faq-accordion -->
                            </div><!-- /.faq-one__accordion -->
                        </div><!-- /.col-lg-6 -->
                        <div class="col-lg-6">
                            <div class="faq-one__images">
                                <div class="faq-one__img">
                                     <img src="{{ asset('public/assets/images/why-choose/faq_social.jpg') }}" alt>
                                </div>
                             
                            </div><!-- /.faq-one__images -->
                        </div><!-- /.col-lg-6 -->
                    </div><!-- /.row -->
                </div><!-- /.faq-one__wrappper -->
            </div><!-- /.container -->
        </section>

    <section class="why-choose-one section-space">
        <div class="why-choose-one__shapes">
            <div class="body-shape-one"></div>
            <div class="body-shape-two"></div>
        </div><!-- /.why-choose-one__shapes -->
        <div class="container">
            <div class="row">
                <div class="col-lg-6 col-md-12">
                    <div class="why-choose-one__wrap wow fadeInUp" data-wow-delay="500ms">
                        
                        <div class="why-choose-one__image">
                            <img src="{{ asset('public/assets/images/why-choose/expertise.jpg') }}" alt="">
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

                            <h2 class="sec-title__title">Choose Glorify Digital for Smart Social Media Marketing.
</h2>
                            <!-- /.sec-title__title -->
                        </div><!-- /.sec-title -->
                        <p class="why-choose-one__desc">
                          There are countless ways to promote your brand online, but true success comes from strategic, creative, and consistent social media marketing — that’s what we deliver at Glorify Digital.

                        </p>
                        <div class="why-choose-one__cards">
                            <div class="why-choose-one__card__single">
                                <div class="why-choose-one__card__top">
                                    <span class="icon-high-quality-1"></span>
                                    <h4 class="why-choose-one__card__title">Quality Results
</h4>
                                </div>
                                <p class="why-choose-one__card__desc">
                                    We create high-performing social media campaigns that deliver real growth and lasting impact.

                                </p>
                            </div>
                            <div class="why-choose-one__card__single">
                                <div class="why-choose-one__card__top">
                                    <span class="icon-group-1"></span>
                                    <h4 class="why-choose-one__card__title">Skilled Team Members
</h4>
                                </div>
                                <p class="why-choose-one__card__desc">
                                    Our expert marketers use strategy and creativity to help your brand stand out online.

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

 
  
@endsection
