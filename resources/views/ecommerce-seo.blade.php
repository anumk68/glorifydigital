@extends('layouts.app')
@section('title', $title)
@section('meta_description', $desc)
@section('meta_keywords', $key)

@section('section')
    <section class="page-header">
        <div class="page-header__bg" style="background-image: url({{asset('public/assets/images/backgrounds/bg-5.png')}});">
        </div>
        <div class="page-header__bg__overlay"></div>
        <!-- /.page-header__bg -->
        <div class="container">
            <h1 class="page-header__title">E-commerce Seo</h1>
           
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
                       
                            <h2 class="sec-title__title">We’re the Best Agency in Downtown</h2>
                            <!-- /.sec-title__title -->
                        </div><!-- /.sec-title -->
                        <p class="about-two__desc">
                          At Glorify Digital, we specialize in helping ecommerce brands rank higher, attract more shoppers, and increase sales through data-driven SEO strategies. Our expert team ensures your products get maximum visibility and deliver measurable results.

                        </p>
                        <div class="about-two__features">
                            <div class="about-two__item">
                                <div class="about-two__item__eliment">
                                    <div class="about-two__item__eliment__icon"><span class="icon-idea-1"></span>
                                    </div>
                                    <h5 class="about-two__item__eliment__title">Smart Ecommerce Technology
</h5>
                                </div>
                                <p class="about-two__item__desc">Boost your online store with tailored ecommerce SEO solutions.
 </p>
                            </div>
                            <div class="about-two__line"></div>
                            <div class="about-two__item">
                                <div class="about-two__item__eliment">
                                    <div class="about-two__item__eliment__icon">
                                        <span class="icon-address-book-2"></span>
                                    </div>
                                    <h5 class="about-two__item__eliment__title">Expert Ecommerce Team
</h5>
                                </div>
                                <p class="about-two__item__desc">Our SEO experts boost rankings, traffic, and online sales.
</p>
                            </div>
                        </div>
                        <div class="about-two__list__image">
                            <div class="about-two__list">
                                <ul>
                                    <li><i class="fa-solid fa-circle-check"></i>Optimized Online Stores

                                    </li>
                                    <li><i class="fa-solid fa-circle-check"></i>Strategic SEO Solutions

                                    </li>
                                    <li><i class="fa-solid fa-circle-check"></i>Ecommerce Growth Experts

                                    </li>
                                </ul>


                            </div>
                            <div class="about-two__list__img">
                                <img src="{{ asset('public/assets/images/about/ecommerce-2.1.png') }}" alt="">
                            </div>
                        </div>
                        
                    </div><!-- /.about-two__wrapper -->
                </div><!-- /.col-xl-6 col-lg-6 -->
                <div class="col-xl-6 col-lg-6">
                    <div class="about-two__image__wrap  wow fadeInUp" data-wow-delay="500ms">
                        <div class="about-two__image">
                            <img src="{{ asset('public/assets/images/about/ecommerce-2.2.png') }}" alt="">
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
                            <img src="{{ asset('public/assets/images/favicons/ecommerceseo_stretgy.png') }}" alt="">
                        </div>
                        <div class="service-one__card__title">Ecommerce SEO Strategy Development
</div>
                        <p class="service-one__card__desc">We create a custom SEO roadmap designed to improve your online store’s visibility, attract quality traffic, and increase product sales.
 </p>
                       
                    </div><!-- /.service-one__card -->
                </div><!-- /.col-md-6 col-lg-4 -->

                <div class="col-md-6 col-lg-4">
                    <div class="service-one__card">
                        <div class="service-one__card__icon">
                            <img src="{{ asset('public/assets/images/favicons/product_page_ecommmerce.png') }}" alt="">
                        </div>
                        <div class="service-one__card__title">Product Page Optimization
</div>
                        <p class="service-one__card__desc">Our team enhances product titles, descriptions, and images with the right keywords to boost search rankings and drive conversions.
 </p>
                       
                    </div><!-- /.service-one__card -->
                </div><!-- /.col-md-6 col-lg-4 -->

                <div class="col-md-6 col-lg-4">
                    <div class="service-one__card">
                        <div class="service-one__card__icon">
                            <img src="{{ asset('public/assets/images/favicons/technical_seo_ecommerce.png') }}" alt="">
                        </div>
                        <div class="service-one__card__title">Technical SEO & Site Performance
</div>
                        <p class="service-one__card__desc">We fix technical issues, improve site speed, and ensure your ecommerce store runs smoothly for users and search engines alike.
</p>
                      
                    </div><!-- /.service-one__card -->
                </div><!-- /.col-md-6 col-lg-4 -->

                <div class="col-md-6 col-lg-4">
                    <div class="service-one__card">
                        <div class="service-one__card__icon">
                            <img src="{{ asset('public/assets/images/favicons/content_marketing_ecommerce.png') }}" alt="">
                        </div>
                        <div class="service-one__card__title">Content Marketing for Ecommerce
</div>
                        <p class="service-one__card__desc">Engage your audience with SEO-optimized blogs, product guides, and descriptions that inspire purchases and build trust.
 </p>
                       
                    </div><!-- /.service-one__card -->
                </div><!-- /.col-md-6 col-lg-4 -->

                <div class="col-md-6 col-lg-4">
                    <div class="service-one__card">
                        <div class="service-one__card__icon">
                         <img src="{{ asset('public/assets/images/favicons/link_ecommerce.png') }}" alt="">
                        </div>
                        <div class="service-one__card__title">Link Building & Brand Authority
</div>
                        <p class="service-one__card__desc">We secure high-quality backlinks to increase your site’s authority, helping your store rank above competitors in search results.
 </p>
                      
                    </div><!-- /.service-one__card -->
                </div><!-- /.col-md-6 col-lg-4 -->

                <div class="col-md-6 col-lg-4">
                    <div class="service-one__card">
                        <div class="service-one__card__icon">
                            <img src="{{ asset('public/assets/images/favicons/seo_ecommerce.png') }}" alt="">
                        </div>
                        <div class="service-one__card__title">SEO Analytics & Growth Tracking
</div>
                        <p class="service-one__card__desc">Get clear, detailed reports that show keyword rankings, website traffic, and ROI—helping you measure the success of every campaign.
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

                    <h2 class="sec-title__title text-center">Boost your online store’s growth with expert Ecommerce SEO solutions.
</h2>
                    <!-- /.sec-title__title -->
                </div><!-- /.sec-title -->
                <div class="service-two__content">
                    <div class="service-two__item wow fadeInUp" data-wow-duration='1500ms' data-wow-delay='000ms'>
                        <div class="service-two__item__content">
                            <div class="service-two__item__title">Ecommerce Store Optimization
</div>
                            <div class="service-two__item__shape">
                             

                            </div>
                            <p class="service-two__item__desc">Enhance your online store’s performance with SEO strategies that drive traffic and boost sales.
</p>
                        </div>
                        <div class="service-two__right">
                            <div class="service-two__icon">
                                <span class="icon-right-arrow"></span>
                            </div>

</div>
                        <div class="service-two__hover__img">
                            <img src="{{ asset('public/assets/images/services/ecommerce1.png') }}" alt="">
                        </div>
                    </div><!-- /.service-two__item -->
                    <div class="service-two__item wow fadeInUp" data-wow-duration='1500ms' data-wow-delay='200ms'>
                        <div class="service-two__item__content">
                            <div class="service-two__item__title">Product Visibility Boost
</div>
                            <div class="service-two__item__shape">
                               

                            </div>
                            <p class="service-two__item__desc">Get your products noticed with keyword-rich optimization that attracts the right buyers.
</p>
                        </div>
                        <div class="service-two__right">
                            <div class="service-two__icon">
                                <span class="icon-right-arrow"></span>
                            </div>

</div>
                        <div class="service-two__hover__img">
                            <img src="{{ asset('public/assets/images/services/ecommerce2.png') }}" alt="">
                        </div>
                    </div><!-- /.service-two__item -->
                    <div class="service-two__item wow fadeInUp" data-wow-duration='1500ms' data-wow-delay='400ms'>
                        <div class="service-two__item__content">
                            <div class="service-two__item__title">Sales-Focused SEO Strategy
</div>
                            <div class="service-two__item__shape">
                               
                            </div>
                            <p class="service-two__item__desc">We design SEO campaigns that turn browsers into loyal ecommerce customers.
</p>
                        </div>
                        <div class="service-two__right">
                            <div class="service-two__icon">
                                <span class="icon-right-arrow"></span>
                            </div>

</div>
                        <div class="service-two__hover__img">
                            <img src="{{ asset('public/assets/images/services/ecommerce3.png') }}" alt="">
                        </div>
                    </div><!-- /.service-two__item -->
                    <div class="service-two__item wow fadeInUp" data-wow-duration='1500ms' data-wow-delay='600ms'>
                        <div class="service-two__item__content">
                            <div class="service-two__item__title">User Experience Enhancement
</div>
                            <div class="service-two__item__shape">
                              
                            </div>
                            <p class="service-two__item__desc">Create a seamless shopping experience that keeps visitors engaged and increases conversions.
</p>
                        </div>
                        <div class="service-two__right">
                            <div class="service-two__icon">
                                <span class="icon-right-arrow"></span>
                            </div>

</div>
                        <div class="service-two__hover__img">
                            <img src="{{ asset('public/assets/images/services/ecommerce4.png') }}" alt="">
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
                                               What is Ecommerce SEO, and why is it important?

                                                <span class="accordion-title__icon"></span><!-- /.accordion-title__icon -->
                                            </h4>
                                        </div><!-- /.accordion-title -->
                                        <div class="accordion-content" style="display: none;">
                                            <div class="inner">
                                                <p>Ecommerce SEO helps your online store appear higher on search engines, attract more qualified traffic, and increase product sales. It’s essential for standing out in today’s competitive online marketplace.
</p>
                                            </div><!-- /.accordion-content -->
                                        </div>
                                    </div><!-- /.accordion-item -->
                                    <div class="accordion wow fadeInUp animated" data-wow-duration="1500ms" data-wow-delay="00ms" style="visibility: visible; animation-duration: 1500ms; animation-delay: 0ms; animation-name: fadeInUp;">
                                        <div class="accordion-title">
                                            <h4>
                                               How long does it take to see results from Ecommerce SEO?

                                                <span class="accordion-title__icon"></span><!-- /.accordion-title__icon -->
                                            </h4>
                                        </div><!-- /.accordion-title -->
                                        <div class="accordion-content" style="display: none;">
                                            <div class="inner">
                                                <p>Results typically start showing within 3 to 6 months, depending on your website’s structure, competition, and SEO strategy consistency.
</p>
                                            </div><!-- /.accordion-content -->
                                        </div>
                                    </div><!-- /.accordion-item -->
                                    <div class="accordion wow fadeInUp animated" data-wow-duration="1500ms" data-wow-delay="00ms" style="visibility: visible; animation-duration: 1500ms; animation-delay: 0ms; animation-name: fadeInUp;">
                                        <div class="accordion-title">
                                            <h4>
                                               Do you optimize product pages for search engines?
                                                <span class="accordion-title__icon"></span><!-- /.accordion-title__icon -->
                                            </h4>
                                        </div><!-- /.accordion-title -->
                                        <div class="accordion-content" style="display: none;">
                                            <div class="inner">
                                                <p>Yes, we optimize every product page with relevant keywords, engaging descriptions, and technical SEO improvements to help your products rank higher and convert better.
 </p>
                                            </div><!-- /.accordion-content -->
                                        </div>
                                    </div><!-- /.accordion-item -->
                                    <div class="accordion wow fadeInUp animated active" data-wow-duration="1500ms" data-wow-delay="00ms" style="visibility: visible; animation-duration: 1500ms; animation-delay: 0ms; animation-name: fadeInUp;">
                                        <div class="accordion-title">
                                            <h4>
                                                Can Ecommerce SEO improve my store’s sales and conversions?

                                                <span class="accordion-title__icon"></span><!-- /.accordion-title__icon -->
                                            </h4>
                                        </div><!-- /.accordion-title -->
                                        <div class="accordion-content" style="">
                                            <div class="inner">
                                                <p>Absolutely! By driving high-quality organic traffic, improving user experience, and targeting purchase-ready customers, Ecommerce SEO directly boosts sales and ROI.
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
                                     <img src="{{ asset('public/assets/images/why-choose/ecommerce_faq.jpg') }}" alt>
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
                    <div class="why-choose-one__wrap wow " data-wow-delay="500ms">
              
                        <div class="why-choose-one__image">
                            <img src="{{ asset('public/assets/images/why-choose/ecommerce_jpg.jpg') }}" alt="">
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

                            <h2 class="sec-title__title">Choose Glorify Digital for expert Ecommerce SEO that drives growth
</h2>
                            <!-- /.sec-title__title -->
                        </div><!-- /.sec-title -->
                        <p class="why-choose-one__desc">
                          We use proven ecommerce SEO strategies that enhance visibility, attract quality traffic, and boost your online sales effectively.

                        </p>
                        <div class="why-choose-one__cards">
                            <div class="why-choose-one__card__single">
                                <div class="why-choose-one__card__top">
                                    <span class="icon-high-quality-1"></span>
                                    <h4 class="why-choose-one__card__title">Quality Results
</h4>
                                </div>
                                <p class="why-choose-one__card__desc">
                                    Delivering measurable ecommerce growth with SEO strategies that drive traffic and boost conversions.

                                </p>
                            </div>
                            <div class="why-choose-one__card__single">
                                <div class="why-choose-one__card__top">
                                    <span class="icon-group-1"></span>
                                    <h4 class="why-choose-one__card__title">Expert Team
</h4>
                                </div>
                                <p class="why-choose-one__card__desc">
                                    A skilled team dedicated to optimizing your online store for maximum visibility and sales.

                                </p>
                            </div>
                        </div>
                    </div>

                </div><!-- /.col-lg-6 col-md-12 -->
            </div><!-- /.row -->
        </div><!-- /.container -->
    </section><!-- /.why-choose-one -->

  
@endsection
