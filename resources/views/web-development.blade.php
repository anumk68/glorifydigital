@extends('layouts.app')
@section('title', $title)
@section('meta_description', $desc)
@section('meta_keywords', $key)

@section('section')
    <section class="page-header">
        <div class="page-header__bg" style="background-image: url({{asset('public/assets/images/backgrounds/bg-8.png')}});">
        </div>
        <div class="page-header__bg__overlay"></div>
        <!-- /.page-header__bg -->
        <div class="container">
            <h1 class="page-header__title">Web Development</h1>
          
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
                      <h2 class="sec-title__title">Professional Web Development Services That Perform
</h2>
                            <!-- /.sec-title__title -->
                        </div><!-- /.sec-title -->
                        <p class="about-two__desc">
                         Your website should not only look good — it must work smoothly and deliver results. We provide professional web development focused on performance, scalability, and user experience.

                        </p>
                        <div class="about-two__features">
                            <div class="about-two__item">
                                <div class="about-two__item__eliment">
                                    <div class="about-two__item__eliment__icon"><span class="icon-idea-1"></span>
                                    </div>
                                    <h5 class="about-two__item__eliment__title">Smart Functionality & Technology
</h5>
                                </div>
                                <p class="about-two__item__desc">We build high-performing websites ensuring speed and reliability.
 </p>
                            </div>
                            <div class="about-two__line"></div>
                            <div class="about-two__item">
                                <div class="about-two__item__eliment">
                                    <div class="about-two__item__eliment__icon">
                                        <span class="icon-address-book-2"></span>
                                    </div>
                                    <h5 class="about-two__item__eliment__title">Experienced & Certified Developers
</h5>
                                </div>
                                <p class="about-two__item__desc">We build functional websites from ideas, driving growth.
 </p>
                            </div>
                        </div>
                        <div class="about-two__list__image">
                            <div class="about-two__list">
                                <ul>
                                    <li><i class="fa-solid fa-circle-check"></i>Fast-loading, performance-driven websites

                                    </li>
                                    <li><i class="fa-solid fa-circle-check"></i>SEO-friendly coding structures for better ranking

                                    </li>
                                    <li><i class="fa-solid fa-circle-check"></i>Custom-built web solutions for long-term scalability

                                    </li>
                                </ul>


                            </div>
                            <div class="about-two__list__img">
                                <img src="{{ asset('public/assets/images/about/development-2.1.png') }}" alt="">
                            </div>
                        </div>
                        
                    </div><!-- /.about-two__wrapper -->
                </div><!-- /.col-xl-6 col-lg-6 -->
                <div class="col-xl-6 col-lg-6">
                    <div class="about-two__image__wrap  wow fadeInUp" data-wow-delay="500ms">
                        <div class="about-two__image">
                            <img src="{{ asset('public/assets/images/about/development-2.2.png') }}" alt="">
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
                            <img src="{{ asset('public/assets/images/favicons/custom-web-development.png') }}" alt="">
                        </div>
                        <div class="service-one__card__title">Custom Web Development</div>
                        <p class="service-one__card__desc">We design and develop websites tailored to your business needs — unique, scalable, and built for success.
 </p>
                    
                    </div><!-- /.service-one__card -->
                </div><!-- /.col-md-6 col-lg-4 -->

                <div class="col-md-6 col-lg-4">
                    <div class="service-one__card">
                        <div class="service-one__card__icon">
                             <img src="{{ asset('public/assets/images/favicons/cms_development.png') }}" alt="">
                        </div>
                        <div class="service-one__card__title">CMS Development
</div>
                        <p class="service-one__card__desc">Whether WordPress or a custom CMS, we give you complete control to update and manage your website with ease.
 </p>
                        
                    </div><!-- /.service-one__card -->
                </div><!-- /.col-md-6 col-lg-4 -->

                <div class="col-md-6 col-lg-4">
                    <div class="service-one__card">
                        <div class="service-one__card__icon">
                             <img src="{{ asset('public/assets/images/favicons/ecommerce_development.png') }}" alt="">
                        </div>
                        <div class="service-one__card__title">Ecommerce Development</div>
                        <p class="service-one__card__desc">We build powerful ecommerce websites that enhance shopping experiences, increase conversions, and drive revenue growth.
 </p>
                       
                    </div><!-- /.service-one__card -->
                </div><!-- /.col-md-6 col-lg-4 -->

                <div class="col-md-6 col-lg-4">
                    <div class="service-one__card">
                        <div class="service-one__card__icon">
                            <img src="{{ asset('public/assets/images/favicons/api_integration.png') }}" alt="">
                        </div>
                        <div class="service-one__card__title">API Integrations & Web Functionality
</div>
                        <p class="service-one__card__desc">We add advanced features and third-party integrations to enhance your website’s capability and user experience.
</p>
                      
                    </div><!-- /.service-one__card -->
                </div><!-- /.col-md-6 col-lg-4 -->

                <div class="col-md-6 col-lg-4">
                    <div class="service-one__card">
                        <div class="service-one__card__icon">
                             <img src="{{ asset('public/assets/images/favicons/performance.png') }}" alt="">
                        </div>
                        <div class="service-one__card__title">Performance Optimization
</div>
                        <p class="service-one__card__desc">We refine loading speed, responsiveness, and technical performance to deliver smooth user journeys.
 </p>
                       
                    </div><!-- /.service-one__card -->
                </div><!-- /.col-md-6 col-lg-4 -->

                <div class="col-md-6 col-lg-4">
                    <div class="service-one__card">
                        <div class="service-one__card__icon">
                             <img src="{{ asset('public/assets/images/favicons/security_maintence.png') }}" alt="">
                        </div>
                        <div class="service-one__card__title">Security & Maintenance
</div>
                        <p class="service-one__card__desc">Ongoing monitoring, updates, backups, and cybersecurity measures ensure your website stays protected 24/7.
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

                    <h2 class="sec-title__title text-center">Smart & Scalable Web Development Solutions
</h2>
                    <!-- /.sec-title__title -->
                </div><!-- /.sec-title -->
                <div class="service-two__content">
                    <div class="service-two__item wow fadeInUp" data-wow-duration='1500ms' data-wow-delay='000ms'>
                        <div class="service-two__item__content">
                            <div class="service-two__item__title">Custom Development </div>
                            <div class="service-two__item__shape">
                              

                            </div>
                            <p class="service-two__item__desc">We build future-ready websites that grow and scale together with your business.
</p>
                        </div>
                        <div class="service-two__right">
                            <div class="service-two__icon">
                                <span class="icon-right-arrow"></span>
                            </div>

</div>
                        <div class="service-two__hover__img">
                            <img src="{{ asset('public/assets/images/services/development1.png') }}" alt="">
                        </div>
                    </div><!-- /.service-two__item -->
                    <div class="service-two__item wow fadeInUp" data-wow-duration='1500ms' data-wow-delay='200ms'>
                        <div class="service-two__item__content">
                            <div class="service-two__item__title">Interactive Digital Experiences
</div>
                            <div class="service-two__item__shape">
                             

                            </div>
                            <p class="service-two__item__desc">We develop intuitive interfaces that improve engagement and customer satisfaction.
</p>
                        </div>
                        <div class="service-two__right">
                            <div class="service-two__icon">
                                <span class="icon-right-arrow"></span>
                            </div>

</div>
                        <div class="service-two__hover__img">
                            <img src="{{ asset('public/assets/images/services/development2.png') }}" alt="">
                        </div>
                    </div><!-- /.service-two__item -->
                    <div class="service-two__item wow fadeInUp" data-wow-duration='1500ms' data-wow-delay='400ms'>
                        <div class="service-two__item__content">
                            <div class="service-two__item__title">Business-Focused Development Strategy</div>
                            <div class="service-two__item__shape">
                           

                            </div>
                            <p class="service-two__item__desc">Our work aligns with your goals, driving traffic, engagement, and conversions consistently.
</p>
                        </div>
                       
                        <div class="service-two__hover__img">
                            <img src="{{ asset('public/assets/images/services/development3.png') }}" alt="">
                        </div>
                    </div><!-- /.service-two__item -->
                    <div class="service-two__item wow fadeInUp" data-wow-duration='1500ms' data-wow-delay='600ms'>
                        <div class="service-two__item__content">
                            <div class="service-two__item__title">Future-Ready Technology Integration</div>
                            <div class="service-two__item__shape">
                               

                            </div>
                            <p class="service-two__item__desc">We use modern development methods to keep your business ahead of competitors.
</p>
                        </div>
                        <div class="service-two__right">
                            <div class="service-two__icon">
                                <span class="icon-right-arrow"></span>
                            </div>

</div>
                        <div class="service-two__hover__img">
                            <img src="{{ asset('public/assets/images/services/development4.png') }}" alt="">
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

                            <h3 class="sec-title__title text-center">Frequently Asked Questions
 </h3>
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
                                               What types of Web Development Services do you offer?

                                                <span class="accordion-title__icon"></span><!-- /.accordion-title__icon -->
                                            </h4>
                                        </div><!-- /.accordion-title -->
                                        <div class="accordion-content" style="display: none;">
                                            <div class="inner">
                                                <p>We offer custom website development, CMS development, ecommerce development, API integration, security updates, and performance optimization.
 </p>
                                            </div><!-- /.accordion-content -->
                                        </div>
                                    </div><!-- /.accordion-item -->
                                    <div class="accordion wow fadeInUp animated" data-wow-duration="1500ms" data-wow-delay="00ms" style="visibility: visible; animation-duration: 1500ms; animation-delay: 0ms; animation-name: fadeInUp;">
                                        <div class="accordion-title">
                                            <h4>
                                              Will my website be fast and optimized?

                                                <span class="accordion-title__icon"></span><!-- /.accordion-title__icon -->
                                            </h4>
                                        </div><!-- /.accordion-title -->
                                        <div class="accordion-content" style="display: none;">
                                            <div class="inner">
                                                <p>Yes. We use performance-driven coding practices to ensure fast loading, smooth navigation, and high user engagement.
 </p>
                                            </div><!-- /.accordion-content -->
                                        </div>
                                    </div><!-- /.accordion-item -->
                                    <div class="accordion wow fadeInUp animated" data-wow-duration="1500ms" data-wow-delay="00ms" style="visibility: visible; animation-duration: 1500ms; animation-delay: 0ms; animation-name: fadeInUp;">
                                        <div class="accordion-title">
                                            <h4>
                                               Are the websites SEO-friendly?

                                                <span class="accordion-title__icon"></span><!-- /.accordion-title__icon -->
                                            </h4>
                                        </div><!-- /.accordion-title -->
                                        <div class="accordion-content" style="display: none;">
                                            <div class="inner">
                                                <p>Absolutely. All websites are built using SEO-ready coding structures that help your website rank better on search engines.
 </p>
                                            </div><!-- /.accordion-content -->
                                        </div>
                                    </div><!-- /.accordion-item -->
                                    <div class="accordion wow fadeInUp animated active" data-wow-duration="1500ms" data-wow-delay="00ms" style="visibility: visible; animation-duration: 1500ms; animation-delay: 0ms; animation-name: fadeInUp;">
                                        <div class="accordion-title">
                                            <h4>
                                               Why is Glorify Digital Online a trusted choice?

                                                <span class="accordion-title__icon"></span><!-- /.accordion-title__icon -->
                                            </h4>
                                        </div><!-- /.accordion-title -->
                                        <div class="accordion-content" style="">
                                            <div class="inner">
                                                <p>With 20+ years of experience and 350+ completed projects, we deliver secure, scalable, and fully customized websites.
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
                                     <img src="{{ asset('public/assets/images/why-choose/web_development_Faq.jpg') }}" alt>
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
                    <div class="why-choose-one__wrap wow" data-wow-delay="500ms">
                       
                        <div class="why-choose-one__image">
                            <img src="{{ asset('public/assets/images/why-choose/web_dvelopment.jpg') }}" alt="">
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

                            <h2 class="sec-title__title">Why Choose Glorify Digital Online?
</h2>
                            <!-- /.sec-title__title -->
                        </div><!-- /.sec-title -->
                        <p class="why-choose-one__desc">
                          With over 20 years of experience and more than 350 successful projects, Glorify Digital Online is your trusted partner for delivering reliable, high-quality web development solutions.

                        </p>
                        <div class="why-choose-one__cards">
                            <div class="why-choose-one__card__single">
                                <div class="why-choose-one__card__top">
                                    <span class="icon-high-quality-1"></span>
                                    <h4 class="why-choose-one__card__title">Result-Focused Execution</h4>
                                </div>
                                <p class="why-choose-one__card__desc">
                                   We deliver websites that load quickly, convert effectively, and fully support your marketing goals.

                                </p>
                            </div>
                            <div class="why-choose-one__card__single">
                                <div class="why-choose-one__card__top">
                                    <span class="icon-group-1"></span>
                                    <h4 class="why-choose-one__card__title">Best Development Team</h4>
                                </div>
                                <p class="why-choose-one__card__desc">
                                   Our developers collaborate to make your website secure, user-friendly, and optimized for performance.

                                </p>
                            </div>
                        </div>
                    </div>
                  
                </div><!-- /.col-lg-6 col-md-12 -->
            </div><!-- /.row -->
        </div><!-- /.container -->
    </section><!-- /.why-choose-one -->

  
   
@endsection
