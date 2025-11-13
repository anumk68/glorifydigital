@extends('layouts.app')
@section('title', $title)
@section('meta_description', $desc)
@section('meta_keywords', $key)

@section('section')
    <section class="page-header">
        <div class="page-header__bg"
            style="background-image: url({{ asset('public/assets/images/backgrounds/contact-bg-1.png') }});">
        </div>
        <div class="page-header__bg__overlay"></div>
        <!-- /.page-header__bg -->
        <div class="container">
            <h2 class="page-header__title">Contact</h2>
            <ul class="getizy-breadcrumb list-unstyled">
                <li><a href="{{ route('Index') }}">Home</a></li>
                <li><span>Contact</span></li>
            </ul><!-- /.thm-breadcrumb list-unstyled -->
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
    <section class="contact-one">
        <div class="container">
            <div class="contact-one__inner">
                <div class="row">
                    <div class="col-12">
                        <div class="sec-title">
                            <h6 class="sec-title__tagline text-center">
                                <span class="icon-sec-icon"></span>
                                Contact with us
                            </h6><!-- /.sec-title__tagline -->

                            <h2 class="sec-title__title text-center">Feel Free To Write Us Anytime</h2>
                            <!-- /.sec-title__title -->
                        </div><!-- /.sec-title -->
                    </div><!-- /.col-12 -->
                </div><!-- /.row -->
                {{-- @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif --}}
                <div id="formMessage" class="text-center mt-3" style="display:none;"></div>

                <form id="contactForm" class="form-one" method="POST" action="{{ route('contact') }}">
                    @csrf
                    <div class="form-one__group wow fadeInUp" data-wow-delay='300ms'>

                        <div class="contact-one__form__control form-one__control__full">
                            <input type="text" name="name" placeholder="Your Name">
                            <small class="text-danger error-name"></small>
                        </div>

                        <div class="contact-one__form__control form-one__control__full">
                            <input type="email" name="email" placeholder="Email Address">
                            <small class="text-danger error-email"></small>
                        </div>

                        <div class="contact-one__form__control form-one__control__full">
                            <input type="text" name="phone" placeholder="Phone">
                            <small class="text-danger error-phone"></small>
                        </div>

                        <div class="contact-one__form__control form-one__control__full">
                            <input type="text" name="subject" placeholder="Write a subject">
                            <small class="text-danger error-subject"></small>
                        </div>

                        <div class="contact-one__form__control form-one__control__full">
                            <select name="message">
                                <option value="" disabled selected>Select a service</option>
                                <option value="SEO_Services">SEO Services</option>
                                <option value="Local_SEO">Local SEO</option>
                                <option value="PPC_Services">PPC Services</option>
                                <option value="E_Commerce">E Commerce</option>
                                <option value="Social_Media_Marketing">Social Media Marketing</option>
                                <option value="Content_Marketing_Management">Content Marketing Management</option>
                            </select>
                            <small class="text-danger error-message"></small>
                        </div>

                        <div class="contact-one__form__control form-one__control__full text-center">
                            <button type="submit" class="getizy-btn btn-hover-cropping">
                                <span>Send a Message</span>
                            </button>
                        </div>
                    </div>
                </form>

            </div><!-- /.contact-one__inner -->
        </div><!-- /.container -->
    </section><!-- /.contact-one -->

    <section class="contact-location section-space-bottom">
        <div class="container">
            <div class="row gutter-y-30">
                <div class="col-lg-4 col-md-6">
                    <div class="contact-location__inner__item__content">
                        <div class="contact-location__inner__item__content__info">
                            <a href="tel:+8801775-338747"
                                class="contact-location__inner__item__content__info__btn d-flex align-items-center">
                                <div class="contact-location__inner__item__content__info__icon">
                                    <i class="icon-phone-1"></i>
                                </div>
                                <div class="content">
                                    <span class="contact-location__inner__item__content__info__text">Call
                                        to Questions</span>
                                    <h6 class="contact-location__inner__item__content__info__call">Free + 23
                                        (000)-8050</h6>
                                </div>
                            </a>
                        </div>

                        <div class="contact-location__inner__item__content__info">
                            <a href="mailto:motabbirdev@gmail.com"
                                class="contact-location__inner__item__content__info__btn d-flex align-items-center">
                                <div class="contact-location__inner__item__content__info__icon">
                                    <i class="fa-solid fa-envelope"></i>
                                </div>
                                <div class="content">
                                    <span class="contact-location__inner__item__content__info__text">Send
                                        Email</span>
                                    <h6 class="contact-location__inner__item__content__info__call">
                                        Demo@gmail.com</h6>
                                </div>
                            </a>
                        </div>

                        <div class="contact-location__inner__item__content__info">
                            <a href="https://www.google.com/maps"
                                class="contact-location__inner__item__content__info__btn d-flex align-items-center">
                                <div class="contact-location__inner__item__content__info__icon">
                                    <i class="icon-location"></i>
                                </div>
                                <div class="content">
                                    <span class="contact-location__inner__item__content__info__text">Visit
                                        Anytime</span>
                                    <h6 class="contact-location__inner__item__content__info__call">6391
                                        Elgin
                                        St.
                                        Delaware</h6>
                                </div>
                            </a>
                        </div>

                    </div><!-- /.contact-location__inner__item__content -->
                </div><!-- /.col-lg-4 -->
                <div class="col-lg-8 col-md-6">
                    <div class="google-map google-map__contact">
                        <iframe title="template google map"
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d4562.753041141002!2d-118.80123790098536!3d34.152323469614075!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x80e82469c2162619%3A0xba03efb7998eef6d!2sCostco+Wholesale!5e0!3m2!1sbn!2sbd!4v1562518641290!5m2!1sbn!2sbd"
                            class="map__contact" allowfullscreen></iframe>
                    </div>
                    <!-- /.google-map -->
                </div>
            </div>
        </div>
    </section>


@endsection
