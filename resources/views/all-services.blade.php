@extends('layouts.app')
@section('title', $title)
@section('meta_description', $desc)
@section('meta_keywords', $key)

@section('section')
    <section class="page-header">
        <div class="page-header__bg" style="background-image: url({{ asset('public/assets/images/backgrounds/bg-8.png') }});">
        </div>
        <div class="page-header__bg__overlay"></div>
        <!-- /.page-header__bg -->
        <div class="container">
            <h1 class="page-header__title">All Services</h1>

        </div><!-- /.container -->
    </section><!-- /.page-header -->



    <section class="service-page section-space pt-0 mt-5">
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
                <div class="row gutter-y-30">
                    <div class="col-md-6 col-lg-4">
                        <div class="service-one__card">
                            <div class="service-one__card__icon">
                                <img src="{{ asset('public/assets/images/favicons/custom-web-development.png') }}"
                                    alt="">
                            </div>
                            <div class="service-one__card__title">Custom Web Development</div>
                            <p class="service-one__card__desc">We design and develop websites tailored to your business
                                needs —
                                unique, scalable, and built for success.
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
                            <p class="service-one__card__desc">Whether WordPress or a custom CMS, we give you complete
                                control
                                to update and manage your website with ease.
                            </p>

                        </div><!-- /.service-one__card -->
                    </div><!-- /.col-md-6 col-lg-4 -->

                    <div class="col-md-6 col-lg-4">
                        <div class="service-one__card">
                            <div class="service-one__card__icon">
                                <img src="{{ asset('public/assets/images/favicons/ecommerce_development.png') }}"
                                    alt="">
                            </div>
                            <div class="service-one__card__title">Ecommerce Development</div>
                            <p class="service-one__card__desc">We build powerful ecommerce websites that enhance shopping
                                experiences, increase conversions, and drive revenue growth.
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
                            <p class="service-one__card__desc">We add advanced features and third-party integrations to
                                enhance
                                your website’s capability and user experience.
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
                            <p class="service-one__card__desc">We refine loading speed, responsiveness, and technical
                                performance to deliver smooth user journeys.
                            </p>

                        </div><!-- /.service-one__card -->
                    </div><!-- /.col-md-6 col-lg-4 -->

                    <div class="col-md-6 col-lg-4">
                        <div class="service-one__card">
                            <div class="service-one__card__icon">
                                <img src="{{ asset('public/assets/images/favicons/security_maintence.png') }}"
                                    alt="">
                            </div>
                            <div class="service-one__card__title">Security & Maintenance
                            </div>
                            <p class="service-one__card__desc">Ongoing monitoring, updates, backups, and cybersecurity
                                measures
                                ensure your website stays protected 24/7.
                            </p>

                        </div><!-- /.service-one__card -->
                    </div><!-- /.col-md-6 col-lg-4 -->


                </div><!-- /.row -->

                 <div class="row gutter-y-30">
                <div class="col-md-6 col-lg-4">
                    <div class="service-one__card">
                        <div class="service-one__card__icon">
                            <img src="{{ asset('public/assets/images/favicons/creative_interface.png') }}" alt="">
                        </div>
                        <div class="service-one__card__title">Creative Interface Design</div>
                        <p class="service-one__card__desc">We design with intent — building interfaces that engage visitors
                            and create memorable first impressions that last.
                        </p>

                    </div><!-- /.service-one__card -->
                </div><!-- /.col-md-6 col-lg-4 -->

                <div class="col-md-6 col-lg-4">
                    <div class="service-one__card">
                        <div class="service-one__card__icon">
                            <img src="{{ asset('public/assets/images/favicons/custom_website_develops.png') }}"
                                alt="">
                        </div>
                        <div class="service-one__card__title">Custom Website Builds</div>
                        <p class="service-one__card__desc">Every brand is unique, and your website should be too. We develop
                            custom, scalable websites tailored to your goals and audience.
                        </p>

                    </div><!-- /.service-one__card -->
                </div><!-- /.col-md-6 col-lg-4 -->

                <div class="col-md-6 col-lg-4">
                    <div class="service-one__card">
                        <div class="service-one__card__icon">
                            <img src="{{ asset('public/assets/images/favicons/trend_driven.png') }}" alt="">
                        </div>
                        <div class="service-one__card__title">Trend-Driven Visuals</div>
                        <p class="service-one__card__desc">Our team stays ahead of trends, designing visually dynamic
                            websites that keep your brand modern and relevant.
                        </p>

                    </div><!-- /.service-one__card -->
                </div><!-- /.col-md-6 col-lg-4 -->

                <div class="col-md-6 col-lg-4">
                    <div class="service-one__card">
                        <div class="service-one__card__icon">
                            <img src="{{ asset('public/assets/images/favicons/stretgic_digital.png') }}" alt="">
                        </div>
                        <div class="service-one__card__title">Strategic Digital Presence</div>
                        <p class="service-one__card__desc">Your website becomes your strongest marketing asset with
                            strategies that boost traffic, visibility, and conversions.
                        </p>

                    </div><!-- /.service-one__card -->
                </div><!-- /.col-md-6 col-lg-4 -->

                <div class="col-md-6 col-lg-4">
                    <div class="service-one__card">
                        <div class="service-one__card__icon">
                            <img src="{{ asset('public/assets/images/favicons/insight_backend.png') }}" alt="">
                        </div>
                        <div class="service-one__card__title">Insight-Backed Optimization</div>
                        <p class="service-one__card__desc">We analyze user behavior to fine-tune performance, ensuring every
                            page delivers results that matter.
                        </p>

                    </div><!-- /.service-one__card -->
                </div><!-- /.col-md-6 col-lg-4 -->

                <div class="col-md-6 col-lg-4">
                    <div class="service-one__card">
                        <div class="service-one__card__icon">
                            <img src="{{ asset('public/assets/images/favicons/secure_online_framework.png') }}"
                                alt="">
                        </div>
                        <div class="service-one__card__title">Secure Online Framework</div>
                        <p class="service-one__card__desc">From encryption to malware defense, we keep your website
                            protected — so your users can trust your brand at every click.
                        </p>

                    </div><!-- /.service-one__card -->
                </div><!-- /.col-md-6 col-lg-4 -->


            </div><!-- /.row -->
              <div class="row gutter-y-30">
                <div class="col-md-6 col-lg-4">
                    <div class="service-one__card">
                        <div class="service-one__card__icon">
                            <img src="{{ asset('public/assets/images/favicons/media.png') }}" alt="">
                        </div>
                        <div class="service-one__card__title">Social Media Strategy & Planning
                        </div>
                        <p class="service-one__card__desc">We create customized social media strategies that align with your
                            business goals, audience, and brand voice to maximize growth and engagement.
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
                        <p class="service-one__card__desc">Our creative team designs compelling visuals, videos, and posts
                            that boost visibility and connect with your audience on every platform.
                        </p>

                    </div><!-- /.service-one__card -->
                </div><!-- /.col-md-6 col-lg-4 -->

                <div class="col-md-6 col-lg-4">
                    <div class="service-one__card">
                        <div class="service-one__card__icon">
                            <img src="{{ asset('public/assets/images/favicons/social-marketing-addvertise.png') }}"
                                alt="">
                        </div>
                        <div class="service-one__card__title">Social Media Advertising (Paid Campaigns)</div>
                        <p class="service-one__card__desc">From Facebook to LinkedIn Ads, we manage targeted campaigns that
                            increase traffic, generate leads, and drive measurable ROI.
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
                        <p class="service-one__card__desc">We help you connect with the right influencers to expand your
                            reach, build credibility, and grow your community authentically.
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
                        <p class="service-one__card__desc">Get detailed insights and performance reports to track
                            engagement, reach, and campaign success — helping you make data-driven decisions.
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
                        <p class="service-one__card__desc">We monitor and manage your brand’s presence online, ensuring
                            positive engagement and building trust with your audience.
                        </p>

                    </div><!-- /.service-one__card -->
                </div><!-- /.col-md-6 col-lg-4 -->


            </div><!-- /.row -->
              <div class="row gutter-y-30">
                <div class="col-md-6 col-lg-4">
                    <div class="service-one__card">
                        <div class="service-one__card__icon">
                            <img src="{{ asset('public/assets/images/favicons/search-engine-optimization.png') }}"
                                alt="">
                        </div>
                        <div class="service-one__card__title">Search Engine Optimization (SEO)
                        </div>
                        <p class="service-one__card__desc"> There are many variations of passages of Lorem Ipsum available,
                            but the majority have suffered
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
                        <p class="service-one__card__desc"> There are many variations of passages of Lorem Ipsum available,
                            but the majority have suffered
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
                        <p class="service-one__card__desc"> There are many variations of passages of Lorem Ipsum available,
                            but the majority have suffered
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
                        <p class="service-one__card__desc"> There are many variations of passages of Lorem Ipsum available,
                            but the majority havesuffered
                        </p>

                    </div><!-- /.service-one__card -->
                </div><!-- /.col-md-6 col-lg-4 -->

                <div class="col-md-6 col-lg-4">
                    <div class="service-one__card">
                        <div class="service-one__card__icon">
                            <img src="{{ asset('public/assets/images/favicons/seosudit.png') }}" alt="">
                        </div>
                        <div class="service-one__card__title">SEO Audits & Analysis</div>
                        <p class="service-one__card__desc"> There are many variations of passages of Lorem Ipsum available,
                            but the majority have suffered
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
                        <p class="service-one__card__desc"> There are many variations of passages of Lorem Ipsum available,
                            but the majority have suffered
                        </p>

                    </div><!-- /.service-one__card -->
                </div><!-- /.col-md-6 col-lg-4 -->


            </div><!-- /.row -->
             <div class="row gutter-y-30">
                <div class="col-md-6 col-lg-4">
                    <div class="service-one__card">
                        <div class="service-one__card__icon">
                            <img src="{{ asset('public/assets/images/favicons/target.png') }}" alt="">
                        </div>
                        <div class="service-one__card__title">Targeted Add Campaigns
                        </div>
                        <p class="service-one__card__desc">Maximize your business reach by targeting the right audience with
                            the most relevant ads. At GlorifyDigital, our PPC experts ensure your ads reach the most
                            promising prospects to drive results.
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
                        <p class="service-one__card__desc">We research and optimize the most effective keywords for your
                            business, ensuring your ads appear in front of the right people at the right time.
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
                        <p class="service-one__card__desc">We create persuasive ad copy that resonates with your audience
                            and encourages action, driving higher click-through rates and better conversion rates.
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
                        <p class="service-one__card__desc">Our team uses proven strategies to manage bidding, ensuring your
                            budget is used effectively to maximize returns on every campaign.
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
                        <p class="service-one__card__desc">We monitor and analyze the performance of your campaigns
                            regularly, providing transparent reports that help you understand your ROI and areas for
                            improvement.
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
                        <p class="service-one__card__desc">We help you reach customers who have interacted with your
                            website but didn’t convert, ensuring they’re re-engaged with personalized ads that drive
                            conversions.
                        </p>
                    </div><!-- /.service-one__card -->
                </div><!-- /.col-md-6 col-lg-4 -->


            </div><!-- /.row -->
            </div>
        </div><!-- /.container -->
    </section><!-- /.blog-one blog-one-->



@endsection
