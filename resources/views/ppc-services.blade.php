@extends('layouts.app')
@section('title', $title)
@section('meta_description', $desc)
@section('meta_keywords', $key)

@section('section')
    <section class="page-header">
        <div class="page-header__bg" style="background-image: url({{asset('public/assets/images/backgrounds/bg-2.png')}});">
        </div>
        <div class="page-header__bg__overlay"></div>
        <!-- /.page-header__bg -->
        <div class="container">
            <h1 class="page-header__title">PPC Services</h1
            >
           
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
                
                            <h2 class="sec-title__title">Boost Your Business with Expert PPC Campaigns</h2>
                            <!-- /.sec-title__title -->
                        </div><!-- /.sec-title -->
                        <p class="about-two__desc">
                            We design customized PPC ads using GlorifyDigital that are centered on your company's objectives. By focusing on the correct demographic, our tactics ensure that every dollar spent on advertisements yields the best results.

                        </p>
                        <div class="about-two__features">
                            <div class="about-two__item">
                                <div class="about-two__item__eliment">
                                    <div class="about-two__item__eliment__icon"><span class="icon-idea-1"></span>
                                    </div>
                                    <h5 class="about-two__item__eliment__title">Expert PPC Management
</h5>
                                </div>
                                <p class="about-two__item__desc">Maximize ad performance with expert PPC.
</p>
                            </div>
                            <div class="about-two__line"></div>
                            <div class="about-two__item">
                                <div class="about-two__item__eliment">
                                    <div class="about-two__item__eliment__icon">
                                        <span class="icon-address-book-2"></span>
                                    </div>
                                    <h5 class="about-two__item__eliment__title">Data-Driven Results
</h5>
                                </div>
                                <p class="about-two__item__desc">Drive growth through data-driven results
 </p>
                            </div>
                        </div>
                        <div class="about-two__list__image">
                            <div class="about-two__list">
                                <ul>
                                    <li><i class="fa-solid fa-circle-check"></i>Customized for Your Business Success

                                    </li>
                                    <li><i class="fa-solid fa-circle-check"></i>Maximizes your ROI through targeted ads

                                    </li>
                                    <li><i class="fa-solid fa-circle-check"></i>Constant optimization for higher conversions

                                    </li>
                                </ul>


                            </div>
                            <div class="about-two__list__img">
                                <img src="{{ asset('public/assets/images/about/ppc-2.1.png') }}" alt="">
                            </div>
                        </div>
                        
                    </div><!-- /.about-two__wrapper -->
                </div><!-- /.col-xl-6 col-lg-6 -->
                <div class="col-xl-6 col-lg-6">
                    <div class="about-two__image__wrap  wow fadeInUp" data-wow-delay="500ms">
                        <div class="about-two__image">
                            <img src="{{ asset('public/assets/images/about/ppc-2.png') }}" alt="">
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
                           <img src="{{ asset('public/assets/images/favicons/target.png') }}" alt="">
                        </div>
                        <div class="service-one__card__title">Targeted Add Campaigns
</div>
                        <p class="service-one__card__desc">Maximize your business reach by targeting the right audience with the most relevant ads. At GlorifyDigital, our PPC experts ensure your ads reach the most promising prospects to drive results.
 </p>
                       
                    </div><!-- /.service-one__card -->
                </div><!-- /.col-md-6 col-lg-4 -->

                <div class="col-md-6 col-lg-4">
                    <div class="service-one__card">
                        <div class="service-one__card__icon">
                           <img src="{{ asset('public/assets/images/favicons/keywords.png') }}" alt="">
                        </div>
                        <div class="service-one__card__title">Keyword Strategy & Optimization
</div>
                        <p class="service-one__card__desc">We research and optimize the most effective keywords for your business, ensuring your ads appear in front of the right people at the right time.
 </p>
                        
                    </div><!-- /.service-one__card -->
                </div><!-- /.col-md-6 col-lg-4 -->

                <div class="col-md-6 col-lg-4">
                    <div class="service-one__card">
                        <div class="service-one__card__icon">
                         <img src="{{ asset('public/assets/images/favicons/online-advertisement.png') }}" alt="">
                        </div>
                        <div class="service-one__card__title">Add Copy Creation
</div>
                        <p class="service-one__card__desc">We create persuasive ad copy that resonates with your audience and encourages action, driving higher click-through rates and better conversion rates.
</p>
                      
                    </div><!-- /.service-one__card -->
                </div><!-- /.col-md-6 col-lg-4 -->

                <div class="col-md-6 col-lg-4">
                    <div class="service-one__card">
                        <div class="service-one__card__icon">
                           <img src="{{ asset('public/assets/images/favicons/bid.png') }}" alt="">
                        </div>
                        <div class="service-one__card__title">Bid Management
</div>
                        <p class="service-one__card__desc">Our team uses proven strategies to manage bidding, ensuring your budget is used effectively to maximize returns on every campaign.
 </p>
                     
                    </div><!-- /.service-one__card -->
                </div><!-- /.col-md-6 col-lg-4 -->

                <div class="col-md-6 col-lg-4">
                    <div class="service-one__card">
                        <div class="service-one__card__icon">
                           <img src="{{ asset('public/assets/images/favicons/remarketing.png') }}" alt="">
                        </div>
                        <div class="service-one__card__title">Performance Tracking & Reporting
</div>
                        <p class="service-one__card__desc">We monitor and analyze the performance of your campaigns regularly, providing transparent reports that help you understand your ROI and areas for improvement.
 </p>
                       
                    </div><!-- /.service-one__card -->
                </div><!-- /.col-md-6 col-lg-4 -->

                <div class="col-md-6 col-lg-4">
                    <div class="service-one__card">
                        <div class="service-one__card__icon">
                           <img src="{{ asset('public/assets/images/favicons/seosudit.png') }}" alt="">
                        </div>
                        <div class="service-one__card__title">Remarketing Campaigns
</div>
                        <p class="service-one__card__desc">We help you reach customers who have interacted with your website but didn’t convert, ensuring they’re re-engaged with personalized ads that drive conversions.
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

                    <h2 class="sec-title__title text-center">Effective PPC Advertising Solutions</h2>
                    <!-- /.sec-title__title -->
                </div><!-- /.sec-title -->
                <div class="service-two__content">
                    <div class="service-two__item wow fadeInUp" data-wow-duration='1500ms' data-wow-delay='000ms'>
                        <div class="service-two__item__content">
                            <div class="service-two__item__title">Custom PPC Campaigns for Your Business</div>
                            <div class="service-two__item__shape">
                            </div>
                            <p class="service-two__item__desc"> Our PPC services create tailored campaigns designed to attract targeted traffic and maximize ROI. </p>
                        </div>
                        <div class="service-two__right">
                            <div class="service-two__icon">
                                <span class="icon-right-arrow"></span>
                            </div>

</div>
                        <div class="service-two__hover__img">
                            <img src="{{ asset('public/assets/images/services/ppc-2.1.png') }}" alt="">
                        </div>
                    </div><!-- /.service-two__item -->
                    <div class="service-two__item wow fadeInUp" data-wow-duration='1500ms' data-wow-delay='200ms'>
                        <div class="service-two__item__content">
                            <div class="service-two__item__title">Ads That Drive Results</div>
                            <div class="service-two__item__shape">
                               

                            </div>
                            <p class="service-two__item__desc"> We craft high-performing pay-per-click ads that ensure visibility, boost engagement, and drive conversions.</p>
                        </div>
                        <div class="service-two__right">
                            <div class="service-two__icon">
                                <span class="icon-right-arrow"></span>
                            </div>

</div>
                        <div class="service-two__hover__img">
                            <img src="{{ asset('public/assets/images/services/ppc-2.2.png') }}" alt="">
                        </div>
                    </div><!-- /.service-two__item -->
                    <div class="service-two__item wow fadeInUp" data-wow-duration='1500ms' data-wow-delay='400ms'>
                        <div class="service-two__item__content">
                            <div class="service-two__item__title">Growth-Focused Paid Search Strategies</div>
                            <div class="service-two__item__shape">
                               

                            </div>
                            <p class="service-two__item__desc"> Our PPC campaigns are designed to increase leads, drive traffic, and accelerate business growth through paid search.</p>
                        </div>
                        <div class="service-two__right">
                            <div class="service-two__icon">
                                <span class="icon-right-arrow"></span>
                            </div>

</div>
                        <div class="service-two__hover__img">
                            <img src="{{ asset('public/assets/images/services/ppc-2.3.png') }}" alt="">
                        </div>
                    </div><!-- /.service-two__item -->
                    <div class="service-two__item wow fadeInUp" data-wow-duration='1500ms' data-wow-delay='600ms'>
                        <div class="service-two__item__content">
                            <div class="service-two__item__title">Maximize ROI with Smart Budgeting</div>
                            <div class="service-two__item__shape">
                             

                            </div>
                            <p class="service-two__item__desc"> We optimize your PPC budget to reach the right audience, ensuring an increased return on investment.
</p>
                        </div>
                        <div class="service-two__right">
                            <div class="service-two__icon">
                                <span class="icon-right-arrow"></span>
                            </div>

</div>
                        <div class="service-two__hover__img">
                            <img src="{{ asset('public/assets/images/services/ppc-2.4.png') }}" alt="">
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

                            <h3 class="sec-title__title text-center">Have Questions in Your Mind? <br> Get the Answers
                                Now </h3>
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
                                                Is my technology allowed on tech?
                                                <span class="accordion-title__icon"></span><!-- /.accordion-title__icon -->
                                            </h4>
                                        </div><!-- /.accordion-title -->
                                        <div class="accordion-content" style="display: none;">
                                            <div class="inner">
                                                <p>There are many variations of passages of Lorem Ipsum available, but
                                                    the
                                                    majority have suffered alteradution in some form by injected humour,
                                                    or
                                                    randomised words which don't look even slightly believable. If you
                                                    are
                                                    going </p>
                                            </div><!-- /.accordion-content -->
                                        </div>
                                    </div><!-- /.accordion-item -->
                                    <div class="accordion wow fadeInUp animated" data-wow-duration="1500ms" data-wow-delay="00ms" style="visibility: visible; animation-duration: 1500ms; animation-delay: 0ms; animation-name: fadeInUp;">
                                        <div class="accordion-title">
                                            <h4>
                                                How to soft launch your business?
                                                <span class="accordion-title__icon"></span><!-- /.accordion-title__icon -->
                                            </h4>
                                        </div><!-- /.accordion-title -->
                                        <div class="accordion-content" style="display: none;">
                                            <div class="inner">
                                                <p>There are many variations of passages of Lorem Ipsum available, but
                                                    the
                                                    majority have suffered alteradution in some form by injected humour,
                                                    or
                                                    randomised words which don't look even slightly believable. If you
                                                    are
                                                    going </p>
                                            </div><!-- /.accordion-content -->
                                        </div>
                                    </div><!-- /.accordion-item -->
                                    <div class="accordion wow fadeInUp animated" data-wow-duration="1500ms" data-wow-delay="00ms" style="visibility: visible; animation-duration: 1500ms; animation-delay: 0ms; animation-name: fadeInUp;">
                                        <div class="accordion-title">
                                            <h4>
                                                How to turn visitors into contributors?
                                                <span class="accordion-title__icon"></span><!-- /.accordion-title__icon -->
                                            </h4>
                                        </div><!-- /.accordion-title -->
                                        <div class="accordion-content" style="display: none;">
                                            <div class="inner">
                                                <p>There are many variations of passages of Lorem Ipsum available, but
                                                    the
                                                    majority have suffered alteradution in some form by injected humour,
                                                    or
                                                    randomised words which don't look even slightly believable. If you
                                                    are
                                                    going </p>
                                            </div><!-- /.accordion-content -->
                                        </div>
                                    </div><!-- /.accordion-item -->
                                    <div class="accordion wow fadeInUp animated active" data-wow-duration="1500ms" data-wow-delay="00ms" style="visibility: visible; animation-duration: 1500ms; animation-delay: 0ms; animation-name: fadeInUp;">
                                        <div class="accordion-title">
                                            <h4>
                                                How can I find my solution
                                                <span class="accordion-title__icon"></span><!-- /.accordion-title__icon -->
                                            </h4>
                                        </div><!-- /.accordion-title -->
                                        <div class="accordion-content" style="">
                                            <div class="inner">
                                                <p>There are many variations of passages of Lorem Ipsum available, but
                                                    the
                                                    majority have suffered alteradution in some form by injected humour,
                                                    or
                                                    randomised words which don't look even slightly believable. If you
                                                    are
                                                    going </p>
                                            </div><!-- /.accordion-content -->
                                        </div>
                                    </div><!-- /.accordion-item -->
                                </div><!-- /.faq-accordion -->
                            </div><!-- /.faq-one__accordion -->
                        </div><!-- /.col-lg-6 -->
                        <div class="col-lg-6">
                            <div class="faq-one__images">
                                <div class="faq-one__img">
                                     <img src="{{ asset('public/assets/images/why-choose/ppc_faq.jpg') }}" alt>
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
                            <img src="{{ asset('public/assets/images/why-choose/ppc_pertise.jpg') }}" alt="">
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

                            <h2 class="sec-title__title">Why Choose Our PPC Services
</h2>
                            <!-- /.sec-title__title -->
                        </div><!-- /.sec-title -->
                        <p class="why-choose-one__desc">
                         At GlorifyDigital, our expert PPC strategies drive targeted traffic, increase conversions, and maximize ROI for your business growth."

                        </p>
                        <div class="why-choose-one__cards">
                            <div class="why-choose-one__card__single">
                                <div class="why-choose-one__card__top">
                                    <span class="icon-high-quality-1"></span>
                                    <h4 class="why-choose-one__card__title">Proven Track Record of Success
</h4>
                                </div>
                                <p class="why-choose-one__card__desc">
                                    At GlorifyDigital, we focus on delivering real, measurable results. Our team has a proven history of driving targeted traffic, improving conversions, and maximizing ROI through expertly managed PPC campaigns.

                                </p>
                            </div>
                            <div class="why-choose-one__card__single">
                                <div class="why-choose-one__card__top">
                                    <span class="icon-group-1"></span>
                                    <h4 class="why-choose-one__card__title">Expert PPC Management</h4>
                                </div>
                                <p class="why-choose-one__card__desc">
                                    With years of experience, our experts craft tailored PPC campaigns that maximize your reach and budget. From keyword targeting to ad copy creation and bid management, we handle it all.

                                </p>
                            </div>
                        </div>
                    </div>
                  
                </div><!-- /.col-lg-6 col-md-12 -->
            </div><!-- /.row -->
        </div><!-- /.container -->
    </section><!-- /.why-choose-one -->

  
@endsection
