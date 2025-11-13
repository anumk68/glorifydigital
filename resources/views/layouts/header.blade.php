<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>@yield('title', 'Digital Marketing & Web Development | Glorify Digital')</title>
    <meta name="description" content="@yield('meta_description', 'Glorify Digital offers expert digital marketing and web development services, helping businesses grow with tailored strategies, SEO, and creative web design.')">
    <meta name="keywords" content="@yield('meta_keywords', '')">
    <meta name="robots" content="noindex, nofollow">

    <!-- Organisation Schema can be written here -->
     <script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "WebPage",
  "name": "IT Care Digital",
  "url": "https://itcaredigital.com/",
  "publisher": {
	"@type": "Organization",
	"name": "IT Care Digital",
	"logo": {
  	"@type": "ImageObject",
  	"url": "https://itcaredigital.com/public/frontend/assets/images/Artboard%201It%20care%20digital.png"
	}
  },
  "hasPart": [
	{
  	"@type": "WebPage",
  	"url": "https://itcaredigital.com/about-us"
	},
	{
  	"@type": "WebPage",
  	"url": "https://itcaredigital.com/web-development"
	},
	{
  	"@type": "WebPage",
  	"url": "https://itcaredigital.com/web-design"
	},
	{
  	"@type": "WebPage",
  	"url": "https://itcaredigital.com/search-engine-optimization"
	},
	{
  	"@type": "WebPage",
  	"url": "https://itcaredigital.com/ppc-services"
	},
	{
  	"@type": "WebPage",
  	"url": "https://itcaredigital.com/social-media-marketing"
	},
	{
  	"@type": "WebPage",
  	"url": "https://itcaredigital.com/digital-content-marketing"
	},
	{
  	"@type": "WebPage",
  	"url": "https://itcaredigital.com/local-seo"
	},
	{
  	"@type": "WebPage",
  	"url": "https://itcaredigital.com/ecommerce-seo"
	},
	{
  	"@type": "WebPage",
  	"url": "https://itcaredigital.com/blog"
	},
	{
  	"@type": "WebPage",
  	"url": "https://itcaredigital.com/contact-us"
	}
  ]
}
</script>


    <!-- favicons Icons -->
    <link rel="apple-touch-icon" sizes="180x180"
        href="{{ asset('public/assets/images/favicons/apple-touch-icon.png') }}" />
    <link rel="icon" type="image/png" sizes="32x32"
        href="{{ asset('public/assets/images/favicons/favicon-32x32.png') }}" />
    <link rel="icon" type="image/png" sizes="16x16"
        href="{{ asset('public/assets/images/favicons/favicon-16x16.png') }}" />
    <link rel="manifest" href="{{ asset('public/assets/images/favicons/site.webmanifest') }}" />

    <!-- fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,200..800;1,200..800&display=swap"
        rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('public/assets/vendors/bootstrap/css/bootstrap.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('public/assets/vendors/bootstrap-select/bootstrap-select.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('public/assets/vendors/animate/animate.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('public/assets/vendors/fontawesome/css/all.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('public/assets/vendors/jquery-ui/jquery-ui.css') }}" />
    <link rel="stylesheet" href="{{ asset('public/assets/vendors/jarallax/jarallax.css') }}" />
    <link rel="stylesheet"
        href="{{ asset('public/assets/vendors/jquery-magnific-popup/jquery.magnific-popup.css') }}" />
    <link rel="stylesheet" href="{{ asset('public/assets/vendors/getizy-icon/style.css') }}" />
    <link rel="stylesheet" href="{{ asset('public/assets/vendors/nouislider/nouislider.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('public/assets/vendors/nouislider/nouislider.pips.css') }}" />
    <link rel="stylesheet" href="{{ asset('public/assets/vendors/tiny-slider/tiny-slider.css') }}" />
    <link rel="stylesheet" href="{{ asset('public/assets/vendors/owl-carousel/css/owl.carousel.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('public/assets/vendors/owl-carousel/css/owl.theme.default.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('public/assets/vendors/swiper/css/swiper-bundle.min.css') }}" />

    <!-- template styles -->
    <link rel="stylesheet" href="{{ asset('public/assets/css/getizy.css') }}" />
</head>


<style>
    h6.content__call a {
        color: #fff;
        font-size: 16px;
    }
</style>

<body class="custom-cursor">

    <div class="custom-cursor__cursor"></div>
    <div class="custom-cursor__cursor-two"></div>

    <div class="preloader">
        <div class="preloader__image" style="background-image: url(assets/images/loader.png);"></div>
    </div>
    <!-- /.preloader -->
    <div class="page-wrapper">
        <!-- <div class="topbar">
            <div class="container-fluid">
                <div class="topbar__inner">
                    <ul class="list-unstyled topbar__info">
                        <li>
                            <i class="fa-solid fa-location-dot"></i>
                            <a href="https://maps.app.goo.gl/RU419bHcAWhNFQqb8">30 Commercial Road Fratton, Australia
                            </a>
                        </li>
                        <li>
                            <i class="fa-solid fa-envelope"></i>
                            <a href=" mailto:needhelp@company.com">needhelp@company.com</a>
                        </li>
                    </ul>
                    <ul class="list-unstyled topbar__info">
                        <li>
                            <i class="fa-solid fa-clock"></i>
                            <a href="">Mon to Sat: 8.00 am - 7.00 pm</a>
                        </li>
                    </ul>
                    <div class="topbar__right topbar__info">

                        <div class="topbar__social">
                            <a href="https://facebook.com">
                                <i class="fab fa-facebook-f" aria-hidden="true"></i>
                                <span class="sr-only">Facebook</span>
                            </a>
                            <a href="https://twitter.com">
                                <i class="fab fa-twitter" aria-hidden="true"></i>
                                <span class="sr-only">Twitter</span>
                            </a>
                            <a href="https://pinterest.com">
                                <i class="fab fa-pinterest-p" aria-hidden="true"></i>
                                <span class="sr-only">Pinterest</span>
                            </a>
                            <a href="https://instagram.com">
                                <i class="fab fa-instagram" aria-hidden="true"></i>
                                <span class="sr-only">Instagram</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div> -->

        <header class="main-header sticky-header sticky-header--normal">
            <div class="main-header__container-fluid container-fluid">
                <div class="main-header__inner">
                    <div class="main-header__logo">
                        <a href="{{ route('Index') }}">
                            <img src="{{ asset('public/assets/images/logo_dark.png') }}" alt="getizy HTML"
                                width="100">
                        </a>
                    </div><!-- /.main-header__logo -->
                    <div class="main-header__right">
                        <div class="main-header__right__inner">
                            <div class="main-header__right__left">
                                <nav class="main-header__nav main-menu">
                                    <ul class="main-menu__list">
                                        <li class="{{ request()->routeIs('Index') ? 'active' : '' }}"> <a
                                                href="{{ route('Index') }}">Home</a>

                                        </li>
                                        <li class="{{ request()->routeIs('about') ? 'active' : '' }}"><a
                                                href="{{ route('about') }}">About</a></li>

                                        <li class="dropdown"><a href="#">Digital Marketing</a>
                                            <ul class="sub-menu">
                                                <li
                                                    class="{{ request()->routeIs('seoService') ? 'active' : '' }}  dropdown megamenu">
                                                    <a href="{{ route('seoService') }}">SEO Services</a>
                                                    <ul class="sub-menu">
                                                        <li
                                                            class="{{ request()->routeIs('localSeo') ? 'active' : '' }}">
                                                            <a href="{{ route('localSeo') }}">Local SEO</a>
                                                        </li>
                                                        <li
                                                            class="{{ request()->routeIs('ecommerceSeo') ? 'active' : '' }}">
                                                            <a href="{{ route('ecommerceSeo') }}">E-Commerce SEO</a>
                                                        </li>
                                                        <li
                                                            class="{{ request()->routeIs('contentMarketingAgency') ? 'active' : '' }}">
                                                            <a href="{{ route('contentMarketingAgency') }}">Content
                                                                Marketing Agency</a>
                                                        </li>
                                                    </ul>
                                                </li>
                                                <li class="{{ request()->routeIs('ppcServices') ? 'active' : '' }}"><a
                                                        href="{{ route('ppcServices') }}">PPC Services</a></li>
                                                <li
                                                    class="{{ request()->routeIs('socialMediaMarketing') ? 'active' : '' }}">
                                                    <a href="{{ route('socialMediaMarketing') }}">Social Media
                                                        Marketing</a>
                                                </li>
                                            </ul>
                                        </li>

                                        <li class="dropdown"><a href="#">Web Service</a>
                                            <ul>
                                                <li class="{{ request()->routeIs('webDesign') ? 'active' : '' }}"><a
                                                        href="{{ route('webDesign') }}">Web Design</a></li>
                                                <li
                                                    class="{{ request()->routeIs('webDevelopment') ? 'active' : '' }}">
                                                    <a href="{{ route('webDevelopment') }}">Web Development</a>
                                                </li>
                                            </ul>
                                        </li>

                                        <li><a href="{{ route('blogGrid') }}">Blog</a>
                                        </li>
                                        <li class="d-xl-none onMobileOnly">
                                            <a href="{{ route('contact') }}">Contact Us</a>
                                        </li>

                                    </ul>
                                </nav><!-- /.main-header__nav -->
                            </div><!-- /.main-header__right__left -->
                            <div class="main-header__right__right">
                                <a href="{{ route('contact') }}"
                                    class="getizy-btn btn-hover-cropping main-header__btn">
                                    Contact Us
                                </a>
                                <div class="info-item">

                                    <div class="content">

                                        <h6 class="content__call"><a
                                                href="mailto:contact@gmail.com">contact@gmail.com</a></h6>
                                    </div>

                                </div>
                                <!-- <div class="info-item ">
                                    <a href="#" class="search-toggler info-item__btn">
                                        <span class="icon-Search"></span><span class="sr-only">Search</span>
                                    </a>
                                </div>
                                <div class="info-item ">
                                    <a href="#" class=" info-item__btn">
                                        <span class="icon-user-1"></span><span class="sr-only">Profile</span>
                                    </a>
                                </div> -->
                            </div><!-- /.main-header__right__right -->
                        </div><!-- /.main-header__right__inner -->
                        <div class="mobile-nav__btn mobile-nav__toggler">
                            <span></span>
                            <span></span>
                            <span></span>
                        </div><!-- /.mobile-nav__toggler -->
                    </div><!-- /.main-header__right -->
                </div><!-- /.main-header__inner -->
            </div><!-- /.container-fluid -->
        </header><!-- /.main-header -->
