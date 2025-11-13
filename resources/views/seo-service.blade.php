@extends('layouts.app')
@section('title', $title)
@section('meta_description', $desc)
@section('meta_keywords', $key)


@section('section')
    <section class="page-header">
        <div class="page-header__bg" style="background-image: url({{asset('public/assets/images/backgrounds/bg-3.png')}});">
        </div>
        <div class="page-header__bg__overlay"></div>
        <!-- /.page-header__bg -->
        <div class="container">
            <h1 class="page-header__title">SEO Services</h1>
          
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
                            <h2 class="sec-title__title">Boosting Your Online Visibility with Expert SEO Strategies
</h2>
                            <!-- /.sec-title__title -->
                        </div><!-- /.sec-title -->
                        <p class="about-two__desc">
                          Your website is more than just a page — it’s your business’s digital foundation. At [Your Company Name], we offer result-driven SEO services that combine strategy, optimization, creativity, and technology to help your business stand out in the competitive online landscape.


                        </p>
                        <div class="about-two__features">
                            <div class="about-two__item">
                                <div class="about-two__item__eliment">
                                    <div class="about-two__item__eliment__icon"><span class="icon-idea-1"></span>
                                    </div>
                                    <h5 class="about-two__item__eliment__title">Comprehensive SEO & Optimization Techniques</h5>
                                </div>
                                <p class="about-two__item__desc"> Boost your website’s rankings with our comprehensive SEO and optimization strategies.

 </p>
                            </div>
                            <div class="about-two__line"></div>
                            <div class="about-two__item">
                                <div class="about-two__item__eliment">
                                    <div class="about-two__item__eliment__icon">
                                        <span class="icon-address-book-2"></span>
                                    </div>
                                    <h5 class="about-two__item__eliment__title">Skilled SEO Experts & Consultants</h5>
                                </div>
                                <p class="about-two__item__desc">Our skilled SEO experts deliver tailored strategies to boost your online visibility.
</p>
                            </div>
                        </div>
                        <div class="about-two__list__image">
                            <div class="about-two__list">
                                <ul>
                                    <li><i class="fa-solid fa-circle-check"></i>On-page optimization for improved ranking and user experience
                                    </li>
                                    <li><i class="fa-solid fa-circle-check"></i>Off-page SEO to increase website authority and build backlinks
                                    </li>
                                    <li><i class="fa-solid fa-circle-check"></i>Technical SEO for faster load times and improved site performance

                                    </li>
                                 
                                </ul>


                            </div>
                            <div class="about-two__list__img">
                                <img src="{{ asset('public/assets/images/about/about2.png') }}" alt="">
                            </div>
                        </div>
                    
                    </div><!-- /.about-two__wrapper -->
                </div><!-- /.col-xl-6 col-lg-6 -->
                <div class="col-xl-6 col-lg-6">
                    <div class="about-two__image__wrap  wow fadeInUp" data-wow-delay="500ms">
                        <div class="about-two__image">
                            <img src="{{ asset('public/assets/images/about/about-2-2.png') }}" alt="">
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

    <section class="service-page section-space  pt-0">
        <div class="container">
            <div class="row gutter-y-30">
                <div class="col-md-6 col-lg-4">
                    <div class="service-one__card">
                        <div class="service-one__card__icon">
                             <img src="{{ asset('public/assets/images/favicons/search-engine-optimization.png') }}" alt="">
                        </div>
                        <div class="service-one__card__title">Search Engine Optimization (SEO)
                        </div>
                        <p class="service-one__card__desc"> There are many variations of passages of Lorem Ipsum available, but the majority have suffered
</p>
                      
                    </div><!-- /.service-one__card -->
                </div><!-- /.col-md-6 col-lg-4 -->

                <div class="col-md-6 col-lg-4">
                    <div class="service-one__card">
                        <div class="service-one__card__icon">
                            <img src="{{ asset('public/assets/images/favicons/local-seo.png') }}" alt="">
                        </div>
                        <div class="service-one__card__title">Local SEO Optimization
                        </div>
                        <p class="service-one__card__desc"> There are many variations of passages of Lorem Ipsum available, but the majority have suffered
</p>
                    
                    </div><!-- /.service-one__card -->
                </div><!-- /.col-md-6 col-lg-4 -->

                <div class="col-md-6 col-lg-4">
                    <div class="service-one__card">
                        <div class="service-one__card__icon">
                             <img src="{{ asset('public/assets/images/favicons/speed.png') }}" alt="">
                        </div>
                        <div class="service-one__card__title">On-Page SEO Optimization
                        </div>
                        <p class="service-one__card__desc"> There are many variations of passages of Lorem Ipsum available, but the majority have suffered
 </p>
                    
                    </div><!-- /.service-one__card -->
                </div><!-- /.col-md-6 col-lg-4 -->

                <div class="col-md-6 col-lg-4">
                    <div class="service-one__card">
                        <div class="service-one__card__icon">
                           <img src="{{ asset('public/assets/images/favicons/link-building.png') }}" alt="">
                        </div>
                        <div class="service-one__card__title">Link Building Strategies
                        </div>
                        <p class="service-one__card__desc"> There are many variations of passages of Lorem Ipsum available, but the majority havesuffered
 </p>
                     
                    </div><!-- /.service-one__card -->
                </div><!-- /.col-md-6 col-lg-4 -->

                <div class="col-md-6 col-lg-4">
                    <div class="service-one__card">
                        <div class="service-one__card__icon">
                             <img src="{{ asset('public/assets/images/favicons/seosudit.png') }}" alt="">
                        </div>
                        <div class="service-one__card__title">SEO Audits & Analysis</div>
                        <p class="service-one__card__desc"> There are many variations of passages of Lorem Ipsum available, but the majority have suffered
 </p>
                      
                    </div><!-- /.service-one__card -->
                </div><!-- /.col-md-6 col-lg-4 -->

                <div class="col-md-6 col-lg-4">
                    <div class="service-one__card">
                        <div class="service-one__card__icon">
                            <img src="{{ asset('public/assets/images/favicons/search-bar.png') }}" alt="">
                        </div>
                        <div class="service-one__card__title">E-commerce SEO
                        </div>
                        <p class="service-one__card__desc"> There are many variations of passages of Lorem Ipsum available, but the majority have suffered
 </p>
                    
                    </div><!-- /.service-one__card -->
                </div><!-- /.col-md-6 col-lg-4 -->


            </div><!-- /.row -->
        </div><!-- /.container -->
    </section><!-- /.blog-one blog-one-->

    <section class="service-two" id="services" >
        <div class="service-two__bg"></div>
        <div class="container">
            <div class="service-two__wrapper">
                <div class="sec-title">
                    <h6 class="sec-title__tagline text-center">
                        <span class="icon-sec-icon"></span>
                        Our Service
                    </h6><!-- /.sec-title__tagline -->

                    <h2 class="sec-title__title text-center">Advanced SEO Strategy Solutions</h2>
                    <!-- /.sec-title__title -->
                </div><!-- /.sec-title -->
                <div class="service-two__content">
                    <div class="service-two__item wow fadeInUp" data-wow-duration='1500ms' data-wow-delay='000ms'>
                        <div class="service-two__item__content">
                            <div class="service-two__item__title">Increase Organic Traffic</div>
                            <div class="service-two__item__shape">
                              


                            </div>
                            <p class="service-two__item__desc">Higher rankings bring more visibility and organic traffic from active searchers.
</p>
                        </div>
                        <div class="service-two__right">
                            <div class="service-two__icon">
                                <span class="icon-right-arrow"></span>
                            </div>

                        </div>
                        <div class="service-two__hover__img">
                            <img src="{{ asset('public/assets/images/services/service-2.1.png') }}" alt="">
                        </div>
                    </div><!-- /.service-two__item -->
                    <div class="service-two__item wow fadeInUp" data-wow-duration='1500ms' data-wow-delay='200ms'>
                        <div class="service-two__item__content">
                            <div class="service-two__item__title">Improve User Experience</div>
                            <div class="service-two__item__shape">
                               

                            </div>
                            <p class="service-two__item__desc">Optimized sites offer better user experiences, leading to higher engagement and conversions</p>
                        </div>
                        <div class="service-two__right">
                            <div class="service-two__icon">
                                <span class="icon-right-arrow"></span>
                            </div>

                        </div>
                        <div class="service-two__hover__img">
                            <img src="{{ asset('public/assets/images/services/service-2.2.png') }}" alt="">
                        </div>
                    </div><!-- /.service-two__item -->
                    <div class="service-two__item wow fadeInUp" data-wow-duration='1500ms' data-wow-delay='400ms'>
                        <div class="service-two__item__content">
                            <div class="service-two__item__title">Build Credibility & Trust</div>
                            <div class="service-two__item__shape">
                                

                            </div>
                            <p class="service-two__item__desc">Higher rankings establish authority, building trust with customers and industry peers.
</p>
                        </div>
                        <div class="service-two__right">
                            <div class="service-two__icon">
                                <span class="icon-right-arrow"></span>
                            </div>

                        </div>
                        <div class="service-two__hover__img">
                            <img src="{{ asset('public/assets/images/services/service-2.3.png') }}" alt="">
                        </div>
                    </div><!-- /.service-two__item -->
                    <div class="service-two__item wow fadeInUp" data-wow-duration='1500ms' data-wow-delay='600ms'>
                        <div class="service-two__item__content">
                            <div class="service-two__item__title">Increase Conversions & Sales</div>
                            <div class="service-two__item__shape">
                                

                            </div>
                            <p class="service-two__item__desc">Targeted SEO attracts relevant visitors, boosting leads, conversions, and sales.
</p>
                        </div>
                        <div class="service-two__right">
                            <div class="service-two__icon">
                                <span class="icon-right-arrow"></span>
                            </div>

                        </div>
                        <div class="service-two__hover__img">
                            <img src="{{ asset('public/assets/images/services/service-2.4.png') }}" alt="">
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
                <div class="row align-items-center">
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
                                               What is SEO, and why is it important for my business?

                                                <span class="accordion-title__icon"></span><!-- /.accordion-title__icon -->
                                            </h4>
                                        </div><!-- /.accordion-title -->
                                        <div class="accordion-content" style="display: none;">
                                            <div class="inner">
                                                <p>SEO (Search Engine Optimization) is the process of improving your website’s visibility on search engines like Google. At GlorifyDigital, we help businesses enhance their online presence, driving organic traffic and increasing conversions through effective SEO strategies.
 </p>
                                            </div><!-- /.accordion-content -->
                                        </div>
                                    </div><!-- /.accordion-item -->
                                    <div class="accordion wow fadeInUp animated" data-wow-duration="1500ms" data-wow-delay="00ms" style="visibility: visible; animation-duration: 1500ms; animation-delay: 0ms; animation-name: fadeInUp;">
                                        <div class="accordion-title">
                                            <h4>
                                                How long will it take to see results from SEO?
                                                <span class="accordion-title__icon"></span><!-- /.accordion-title__icon -->
                                            </h4>
                                        </div><!-- /.accordion-title -->
                                        <div class="accordion-content" style="display: none;">
                                            <div class="inner">
                                                <p>SEO is a long-term strategy. With GlorifyDigital, you can expect to see noticeable improvements in your rankings within 3-6 months. However, for sustainable, long-term results, it may take 6-12 months, depending on your industry and competition.
 </p>
                                            </div><!-- /.accordion-content -->
                                        </div>
                                    </div><!-- /.accordion-item -->
                                    <div class="accordion wow fadeInUp animated" data-wow-duration="1500ms" data-wow-delay="00ms" style="visibility: visible; animation-duration: 1500ms; animation-delay: 0ms; animation-name: fadeInUp;">
                                        <div class="accordion-title">
                                            <h4>
                                               Do you guarantee top rankings on Google?

                                                <span class="accordion-title__icon"></span><!-- /.accordion-title__icon -->
                                            </h4>
                                        </div><!-- /.accordion-title -->
                                        <div class="accordion-content" style="display: none;">
                                            <div class="inner">
                                                <p>While GlorifyDigital cannot guarantee #1 rankings due to the dynamic nature of search engines, we use time-tested SEO strategies to improve your website’s rankings and visibility over time. Our goal is to deliver consistent, measurable results.
</p>
                                            </div><!-- /.accordion-content -->
                                        </div>
                                    </div><!-- /.accordion-item -->
                                    <div class="accordion wow fadeInUp animated active" data-wow-duration="1500ms" data-wow-delay="00ms" style="visibility: visible; animation-duration: 1500ms; animation-delay: 0ms; animation-name: fadeInUp;">
                                        <div class="accordion-title">
                                            <h4>
                                               Can GlorifyDigital help businesses of all sizes?

                                                <span class="accordion-title__icon"></span><!-- /.accordion-title__icon -->
                                            </h4>
                                        </div><!-- /.accordion-title -->
                                        <div class="accordion-content" style="">
                                            <div class="inner">
                                                <p>Yes! Whether you're a small local business or a large enterprise, GlorifyDigital offers SEO services tailored to your specific needs. We design custom SEO strategies that align with your business goals, helping you achieve measurable growth and success.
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
                                     <img src="{{ asset('public/assets/images/why-choose/faq_Seo.jpg') }}" alt>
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
                            <img src="{{ asset('public/assets/images/why-choose/seo_expertise.jpg') }}" alt="">
                        </div>
                    </div>
                </div><!-- /.col-lg-6 col-md-12 -->
                <div class="col-lg-6 col-md-12">
                    <div class="why-choose-one__content wow fadeInUp" data-wow-delay="500ms">
                        <div class="sec-title ">
                            <h6 class="sec-title__tagline ">
                                <span class="icon-sec-icon"></span>
                            Why Choose Our SEO Services
                            </h6><!-- /.sec-title__tagline -->

                            <h2 class="sec-title__title">Proven Expertise</h2>
                            <!-- /.sec-title__title -->
                        </div><!-- /.sec-title -->
                        <p class="why-choose-one__desc">
                            Having worked in the SEO field for more than a decade, our team has assisted hundreds of companies in achieving high search engine rankings and steady expansion. We continuously modify our tactics to produce results because we recognize how SEO is a dynamic field.
                        </p>
                        <div class="why-choose-one__cards">
                            <div class="why-choose-one__card__single">
                                <div class="why-choose-one__card__top">
                                    <span class="icon-high-quality-1"></span>
                                    <h4 class="why-choose-one__card__title">Customized SEO Solutions
</h4>
                                </div>
                                <p class="why-choose-one__card__desc">
                                   Every company has different SEO requirements. We offer customized SEO tactics to meet your unique objectives, guaranteeing increased exposure, more leads, and a higher return on investment.

                                </p>
                            </div>
                            <div class="why-choose-one__card__single">
                                <div class="why-choose-one__card__top">
                                    <span class="icon-group-1"></span>
                                    <h4 class="why-choose-one__card__title">Quality Results
</h4>
                                </div>
                                <p class="why-choose-one__card__desc">
                                    We prioritize your company's long-term, steady growth. Our tried-and-true SEO strategies increase your ranks, increase traffic, and eventually increase conversions.

                                </p>
                            </div>
                        </div>
                    </div>
                
                </div><!-- /.col-lg-6 col-md-12 -->
            </div><!-- /.row -->
        </div><!-- /.container -->
    </section><!-- /.why-choose-one -->

   
  
@endsection
