@extends('layouts.app')
@section('title', $title)
@section('meta_description', $desc)
@section('meta_keywords', $key)

@section('section')
    <section class="page-header">
        <div class="page-header__bg" style="background-image: url({{asset('public/assets/images/backgrounds/bg-6.png')}});">
        </div>
        <div class="page-header__bg__overlay"></div>
        <!-- /.page-header__bg -->
        <div class="container">
            <h1 class="page-header__title">Content Marketing Agency</h1>
            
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
                          <h2 class="sec-title__title">Transforming Brands with Powerful Content Marketing Strategies</h2>
                            <!-- /.sec-title__title -->
                        </div><!-- /.sec-title -->
                        <p class="about-two__desc">
                          At Glorify Digital, we create engaging content that tells your brand story and drives conversions. Our content marketing strategies combine creativity, data-driven insights, and proven techniques to help businesses grow and thrive in the digital landscape.

                        </p>
                        <div class="about-two__features">
                            <div class="about-two__item">
                                <div class="about-two__item__eliment">
                                    <div class="about-two__item__eliment__icon"><span class="icon-idea-1"></span>
                                    </div>
                                    <h5 class="about-two__item__eliment__title">Content that Captivates and Converts
</h5>
                                </div>
                                <p class="about-two__item__desc">We create engaging, value-driven content that attracts attention </p>
                            </div>
                            <div class="about-two__line"></div>
                            <div class="about-two__item">
                                <div class="about-two__item__eliment">
                                    <div class="about-two__item__eliment__icon">
                                        <span class="icon-address-book-2"></span>
                                    </div>
                                    <h5 class="about-two__item__eliment__title">Strategic Content Marketing Solutions
</h5>
                                </div>
                                <p class="about-two__item__desc">Our approach combines creativity and data insights </p>
                            </div>
                        </div>
                        <div class="about-two__list__image">
                            <div class="about-two__list">
                                <ul>
                                    <li><i class="fa-solid fa-circle-check"></i>Customized Content Strategies for Growth
                                    </li>
                                    <li><i class="fa-solid fa-circle-check"></i>Complete Content Solutions from Start to Finish
                                    </li>
                                    <li><i class="fa-solid fa-circle-check"></i>Results-Driven Content That Delivers Impact
                                    </li>
                                </ul>


                            </div>
                            <div class="about-two__list__img">
                                <img src="{{ asset('public/assets/images/about/content-2.1.png') }}" alt="">
                            </div>
                        </div>
                       
                    </div><!-- /.about-two__wrapper -->
                </div><!-- /.col-xl-6 col-lg-6 -->
                <div class="col-xl-6 col-lg-6">
                    <div class="about-two__image__wrap  wow fadeInUp" data-wow-delay="500ms">
                        <div class="about-two__image">
                            <img src="{{ asset('public/assets/images/about/content-2.2.png') }}" alt="">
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
                           <img src="{{ asset('public/assets/images/favicons/content_stretgy_.png') }}" alt="">
                        </div>
                        <div class="service-one__card__title">Content Strategy Development</div>
                        <p class="service-one__card__desc">We build content strategies that align with your business objectives, audience, and market trends. Our approach ensures that your content not only engages but also drives measurable results.
</p>
                      
                    </div><!-- /.service-one__card -->
                </div><!-- /.col-md-6 col-lg-4 -->

                <div class="col-md-6 col-lg-4">
                    <div class="service-one__card">
                        <div class="service-one__card__icon">
                           <img src="{{ asset('public/assets/images/favicons/seo_contetnt.png') }}" alt="">
                        </div>
                        <div class="service-one__card__title">SEO Content Creation</div>
                        <p class="service-one__card__desc">Our team produces SEO-optimized content that enhances your website’s visibility on search engines, bringing more organic traffic to your business.
 </p>
                      
                    </div><!-- /.service-one__card -->
                </div><!-- /.col-md-6 col-lg-4 -->

                <div class="col-md-6 col-lg-4">
                    <div class="service-one__card">
                        <div class="service-one__card__icon">
                           <img src="{{ asset('public/assets/images/favicons/blog_article.png') }}" alt="">
                        </div>
                        <div class="service-one__card__title">Blog & Article Writing</div>
                        <p class="service-one__card__desc">We craft well-researched, informative, and engaging blogs and articles that provide value to your audience and establish your authority in your industry.
 </p>
                        
                    </div><!-- /.service-one__card -->
                </div><!-- /.col-md-6 col-lg-4 -->

                <div class="col-md-6 col-lg-4">
                    <div class="service-one__card">
                        <div class="service-one__card__icon">
                           <img src="{{ asset('public/assets/images/favicons/social_media_contetnt.png') }}" alt="">
                        </div>
                        <div class="service-one__card__title">Social Media Content</div>
                        <p class="service-one__card__desc">Our creative social media content is designed to engage your audience, increase your reach, and drive meaningful interactions across platforms.
</p>
                        
                    </div><!-- /.service-one__card -->
                </div><!-- /.col-md-6 col-lg-4 -->

                <div class="col-md-6 col-lg-4">
                    <div class="service-one__card">
                        <div class="service-one__card__icon">
                            <img src="{{ asset('public/assets/images/favicons/emailmarleting_campaigns.png') }}" alt="">
                        </div>
                        <div class="service-one__card__title">Email Marketing Campaigns</div>
                        <p class="service-one__card__desc">We design personalized email campaigns that resonate with your audience, nurture leads, and keep your customers coming back for more.
 </p>
                     
                    </div><!-- /.service-one__card -->
                </div><!-- /.col-md-6 col-lg-4 -->

                <div class="col-md-6 col-lg-4">
                    <div class="service-one__card">
                        <div class="service-one__card__icon">
                            <img src="{{ asset('public/assets/images/favicons/content_distribution.png') }}" alt="">
                        </div>
                        <div class="service-one__card__title">Content Distribution & Promotion</div>
                        <p class="service-one__card__desc">We not only create quality content but also ensure it reaches the right audience through strategic distribution channels and targeted promotions.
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

                    <h2 class="sec-title__title text-center">Innovative Content Marketing Solutions</h2>
                    <!-- /.sec-title__title -->
                </div><!-- /.sec-title -->
                <div class="service-two__content">
                    <div class="service-two__item wow fadeInUp" data-wow-duration='1500ms' data-wow-delay='000ms'>
                        <div class="service-two__item__content">
                            <div class="service-two__item__title">Tailored Content Strategies for Your Brand</div>
                            <div class="service-two__item__shape">
                            

                            </div>
                            <p class="service-two__item__desc">We create personalized content strategies that resonate with your audience and align with your business goals, driving traffic and boosting engagement.
</p>
                        </div>
                        <div class="service-two__right">
                            <div class="service-two__icon">
                                <span class="icon-right-arrow"></span>
                            </div>

</div>
                        <div class="service-two__hover__img">
                            <img src="{{ asset('public/assets/images/services/content1.png') }}" alt="">
                        </div>
                    </div><!-- /.service-two__item -->
                    <div class="service-two__item wow fadeInUp" data-wow-duration='1500ms' data-wow-delay='200ms'>
                        <div class="service-two__item__content">
                            <div class="service-two__item__title">Compelling Content That Converts</div>
                            <div class="service-two__item__shape">
                                

                            </div>
                            <p class="service-two__item__desc">Our expert team crafts content that captivates your target audience, turning visitors into loyal customers through engaging blogs, social media posts, and videos.
</p>
                        </div>
                        <div class="service-two__right">
                            <div class="service-two__icon">
                                <span class="icon-right-arrow"></span>
                            </div>

</div>
                        <div class="service-two__hover__img">
                            <img src="{{ asset('public/assets/images/services/content2.png') }}" alt="">
                        </div>
                    </div><!-- /.service-two__item -->
                    <div class="service-two__item wow fadeInUp" data-wow-duration='1500ms' data-wow-delay='400ms'>
                        <div class="service-two__item__content">
                            <div class="service-two__item__title">Results-Driven Marketing Campaigns</div>
                            <div class="service-two__item__shape">
                              

                            </div>
                            <p class="service-two__item__desc">We focus on delivering measurable results with data-driven strategies that increase brand visibility, engagement, and conversions across various digital platforms.
</p>
                        </div>
                        <div class="service-two__right">
                            <div class="service-two__icon">
                                <span class="icon-right-arrow"></span>
                            </div>

</div>
                        <div class="service-two__hover__img">
                            <img src="{{ asset('public/assets/images/services/content3.png') }}" alt="">
                        </div>
                    </div><!-- /.service-two__item -->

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
   <section class="faq-page section-space pb-0">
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
                                               What is content marketing, and why is it important for my business?  

                                                <span class="accordion-title__icon"></span><!-- /.accordion-title__icon -->
                                            </h4>
                                        </div><!-- /.accordion-title -->
                                        <div class="accordion-content" style="display: none;">
                                            <div class="inner">
                                                <p>Content marketing is a strategy that involves creating and distributing valuable, relevant content to attract and engage your target audience. It helps build brand trust, improve SEO, and drive conversions.
</p>
                                            </div><!-- /.accordion-content -->
                                        </div>
                                    </div><!-- /.accordion-item -->
                                    <div class="accordion wow fadeInUp animated" data-wow-duration="1500ms" data-wow-delay="00ms" style="visibility: visible; animation-duration: 1500ms; animation-delay: 0ms; animation-name: fadeInUp;">
                                        <div class="accordion-title">
                                            <h4>
                                               How do you create content strategies for my business?  

                                                <span class="accordion-title__icon"></span><!-- /.accordion-title__icon -->
                                            </h4>
                                        </div><!-- /.accordion-title -->
                                        <div class="accordion-content" style="display: none;">
                                            <div class="inner">
                                                <p>We analyze your business goals, target audience, and market trends to create a customized content plan. We focus on your unique brand voice and ensure the content resonates with your audience.
</p>
                                            </div><!-- /.accordion-content -->
                                        </div>
                                    </div><!-- /.accordion-item -->
                                    <div class="accordion wow fadeInUp animated" data-wow-duration="1500ms" data-wow-delay="00ms" style="visibility: visible; animation-duration: 1500ms; animation-delay: 0ms; animation-name: fadeInUp;">
                                        <div class="accordion-title">
                                            <h4>
                                             Will content marketing help my website rank higher on search engines?  
                                                <span class="accordion-title__icon"></span><!-- /.accordion-title__icon -->
                                            </h4>
                                        </div><!-- /.accordion-title -->
                                        <div class="accordion-content" style="display: none;">
                                            <div class="inner">
                                                <p>Yes! Our SEO-optimized content strategies are designed to improve your website’s rankings on search engines and increase organic traffic.
 </p>
                                            </div><!-- /.accordion-content -->
                                        </div>
                                    </div><!-- /.accordion-item -->
                                    <div class="accordion wow fadeInUp animated active" data-wow-duration="1500ms" data-wow-delay="00ms" style="visibility: visible; animation-duration: 1500ms; animation-delay: 0ms; animation-name: fadeInUp;">
                                        <div class="accordion-title">
                                            <h4>
                                               How long does it take to see results from content marketing?  

                                                <span class="accordion-title__icon"></span><!-- /.accordion-title__icon -->
                                            </h4>
                                        </div><!-- /.accordion-title -->
                                        <div class="accordion-content" style="">
                                            <div class="inner">
                                                <p>Content marketing results vary based on your goals and the type of content produced. However, significant improvements in traffic and engagement can typically be seen within 3-6 months.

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
                                     <img src="{{ asset('public/assets/images/why-choose/faq_content.jpg') }}" alt>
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
                            <img src="{{ asset('public/assets/images/why-choose/pertise_content.jpg') }}" alt="">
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

                            <h2 class="sec-title__title">Why Choose Us for Content Marketing?</h2>
                            <!-- /.sec-title__title -->
                        </div><!-- /.sec-title -->
                        <p class="why-choose-one__desc">
                           Every business has unique needs, and so does its content strategy. We design bespoke marketing plans to ensure that your content reaches and resonates with the right audience.


                        </p>
                        <div class="why-choose-one__cards">
                            <div class="why-choose-one__card__single">
                                <div class="why-choose-one__card__top">
                                    <span class="icon-high-quality-1"></span>
                                    <h4 class="why-choose-one__card__title">End-to-End Content Creation
</h4>
                                </div>
                                <p class="why-choose-one__card__desc">
                                   From content ideation and creation to promotion and optimization, we handle every aspect of content marketing to ensure the best results for your business.

                                </p>
                            </div>
                            <div class="why-choose-one__card__single">
                                <div class="why-choose-one__card__top">
                                    <span class="icon-group-1"></span>
                                    <h4 class="why-choose-one__card__title">Proven Results
</h4>
                                </div>
                                <p class="why-choose-one__card__desc">
                                    We don’t just create content, we track, analyze, and optimize it for better performance. Our data-driven approach ensures that your content delivers measurable and impactful results.

                                </p>
                            </div>
                        </div>
                    </div>
                
                </div><!-- /.col-lg-6 col-md-12 -->
            </div><!-- /.row -->
        </div><!-- /.container -->
    </section><!-- /.why-choose-one -->

  
   
@endsection
