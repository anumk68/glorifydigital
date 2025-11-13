 <style>
     .main-footer__logo img {
         width: 100%;
         max-width: 230px;
     }
 </style>




 <section class="main-footer">
     <div class="main-footer__bg__overlay"></div><!-- /.main-footer__bg__overlay -->
     <div class="container">
         <div class="main-footer__wrapper">
             <div class="row">
                 <div class="col-xl-4 col-lg-4 col-md-6">
                     <div class="footer-widget main-footer__left  wow fadeInUp" data-wow-duration='1500ms'
                         data-wow-delay='000ms'>
                         <div class="main-footer__logo">
                             <a href="{{ route('Index') }}">
                                 <img src="{{ asset('public/assets/images/logo_dark.png') }}" alt="">
                             </a>
                         </div>
                         <p class="main-footer__desc">We help businesses grow effectively by leveraging digital
                             strategies that drive results.
                         </p>

                     </div>
                 </div><!-- /.col-xl-4 col-lg-4 col-md-6 -->
                 <div class="col-xl-3 col-lg-2 col-md-6">
                     <div class="footer-widget main-footer__navmenu  wow fadeInUp" data-wow-duration='1500ms'
                         data-wow-delay='200ms'>
                         <div class="main-footer__navmenu__title">
                             <h5>Quick Links</h5>
                         </div>
                         <ul class="main-footer__navmenu__list">
                             <li><a href="{{ route('about') }}">About Us</a></li>
                             <li><a href="{{ route('contact') }}">Contact Us</a></li>
                             <li><a href="{{ route('webDevelopment') }}">Web Development</a></li>
                             <li><a href="{{ route('webDesign') }}">Web Design</a></li>
                             <li><a href="{{ route('seoService') }}">Seo service</a></li>
                             <li><a href="{{ route('privacyPolicy') }}">Privacy Policy</a></li>
                             <li><a href="{{ route('refundPolicy') }}">Refund Policy</a></li>
                             <li><a href="{{ route('termsConditions') }}">Terms & Conditions</a></li>
                         </ul>
                     </div>
                 </div><!-- /.col-xl-3 col-lg-2 col-md-6 -->
                 <div class="col-xl-2 col-lg-2 col-md-6">
                     <div class="footer-widget main-footer__navmenu  wow fadeInUp" data-wow-duration='1500ms'
                         data-wow-delay='400ms'>
                         <div class="main-footer__navmenu__title">
                             <h5>Digital Marketing</h5>
                         </div>
                         <ul class="main-footer__navmenu__list">
                             <li><a href="{{ route('ppcServices') }}">PPC Service</a></li>
                             <li><a href="{{ route('contentMarketingAgency') }}">Content Marketing Agency</a></li>
                             <li><a href="{{ route('localSeo') }}">Local Seo</a></li>
                             <li><a href="{{ route('socialMediaMarketing') }}">Social Media Marketing</a></li>
                         </ul>
                     </div>
                 </div><!-- /.col-xl-2 col-lg-2 col-md-6 -->
                 
                 <div class="col-xl-3 col-lg-4 col-md-6">
                     <div class="footer-widget main-footer__gallery  wow fadeInUp" data-wow-duration='1500ms'
                         data-wow-delay='600ms'>
                         <div class="main-footer__navmenu__title">
                             <h5>Contact Us</h5>
                         </div>
                         <div class="footer-widget--gallry">
                             <!-- <div class="footer-widget__grid">
                               <a href="{{ url('gallery') }}"
                                        class="footer-widget__grid-item popup-gallery"
                                        style="background-image: url('{{ asset('public/assets/images/gallery/footer-widget-gallery-1.png') }}');">
                                        </a>
                                                                    <a href="{{ url('gallery') }}"
                                        class="footer-widget__grid-item popup-gallery"
                                        style="background-image: url('{{ asset('public/assets/images/gallery/footer-widget-2.png') }}');">
                                        </a>
                                                                    <a href="{{ url('gallery') }}"
                                        class="footer-widget__grid-item popup-gallery"
                                        style="background-image: url('{{ asset('public/assets/images/gallery/footer-widget-gallery3.png') }}');">
                                        </a>
                                                                    <a href="{{ url('gallery') }}"
                                        class="footer-widget__grid-item popup-gallery"
                                        style="background-image: url('{{ asset('public/assets/images/gallery/footer-4.png') }}');">
                                        </a>

                                    </div> -->
                         </div>

                         <div class="main-footer__socials">
                             <a href="mailto:contact@gmail.com">contact@gmail.com</a>
                         </div>

                     </div>
                 </div><!-- /.col-xl-3 col-lg-4 col-md-6 -->
             </div><!-- /.row -->
             <!-- <div class="main-footer__infu__card  wow fadeInUp" data-wow-duration='1500ms'
                        data-wow-delay='800ms'>
                        <div class="main-footer__infu">
                            <div class="infu">
                                <div class="infu__icon"><span class="icon-phone-1"></span></div>
                                <div class="infu__link">
                                    <a href="">+92 3800 8060</a>
                                    <a href="">+21 9555-0114</a>
                                </div>
                            </div>
                            <div class="infu">
                                <div class="infu__icon"><span class="icon-world"></span></div>
                                <div class="infu__link">
                                    <a href="">mitc@example.com</a>
                                    <a href="">www.website.com</a>
                                </div>
                            </div>
                        </div>
                        <div class="main-footer__infu__card__line"></div>
                        <div class="main-footer__infu">
                            <div class="infu">
                                <div class="infu__icon"><span class="icon-location"></span></div>
                                <div class="infu__link">
                                    <a href=""> 3891 Ranchview Dr. Richardson, California 62639</a>
                                </div>
                            </div>
                        </div>
                    </div> -->
         </div><!-- /.main-footer__wrapper -->
     </div><!-- /.container -->
     <div class="main-footer__bottom">
         <div class="container">
             <div class="main-footer__bottom__inner">
                 <p class="main-footer__copyright"> &copy; Copyright <span class="dynamic-year"></span> by
                     Glorify Digital</p>
             </div><!-- /.main-footer__bottom__inner -->
         </div><!-- /.container -->
     </div><!-- /.main-footer__bottom -->
 </section><!-- /.main-footer -->

 </div><!-- /.page-wrapper -->



 <div class="mobile-nav__wrapper">
     <div class="mobile-nav__overlay mobile-nav__toggler"></div>
     <!-- /.mobile-nav__overlay -->
     <div class="mobile-nav__content">
         <span class="mobile-nav__close mobile-nav__toggler"><i class="fa fa-times"></i></span>

         <div class="logo-box">
             <a href="{{ route('Index') }}" aria-label="logo image"><img
                     src="{{ asset('public/assets/images/logo-light.png') }}" width="155" alt="logo drivschol"></a>
         </div>
         <!-- /.logo-box -->
         <div class="mobile-nav__container"></div>
         <!-- /.mobile-nav__container -->

         {{-- <ul class="mobile-nav__contact list-unstyled">
             <li>
                 <i class="fa fa-envelope"></i>
                 <a href="mailto:needhelp@drivschol.com">needhelp@drivschol.com</a>
             </li>
             <li>
                 <i class="fa fa-phone-alt"></i>
                 <a href="tel:666-888-0000">666 888 0000</a>
             </li>
         </ul><!-- /.mobile-nav__contact --> --}}
         {{-- <div class="mobile-nav__social">
             <!-- social link-->
             <a href="https://facebook.com"><i class="fab fa-facebook-f" aria-hidden="true"></i></a>
             <a href="https://twitter.com"><i class="fab fa-twitter" aria-hidden="true"></i></a>
             <a href="https://pinterest.com"><i class="fab fa-pinterest-p" aria-hidden="true"></i></a>
             <a href="https://instagram.com"><i class="fab fa-instagram" aria-hidden="true"></i></a>
         </div><!-- /.mobile-nav__social --> --}}
     </div>
     <!-- /.mobile-nav__content -->
 </div>
 <!-- /.mobile-nav__wrapper -->

 <div class="search-popup">
     <div class="search-popup__overlay search-toggler"></div>
     <!-- /.search-popup__overlay -->
     <div class="search-popup__content">
         <form role="search" method="get" class="search-popup__form" action="#">
             <input type="text" id="search" placeholder="Search Here...">
             <button type="submit" aria-label="search submit" class="getizy-btn btn-hover-cropping">
                 <span class="icon-Search"></span>
             </button>
         </form>
     </div>
     <!-- /.search-popup__content -->
 </div>
 <!-- /.search-popup -->


 <a href="#" data-target="html" class="scroll-to-target scroll-to-top">
     <span class="scroll-to-top__text">back top</span>
     <span class="scroll-to-top__wrapper"><span class="scroll-to-top__inner"></span></span>
 </a>

 <script src="{{ asset('public/assets/vendors/jquery/jquery-3.7.1.min.js') }}"></script>
 <script src="{{ asset('public/assets/vendors/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
 <script src="{{ asset('public/assets/vendors/bootstrap-select/bootstrap-select.min.js') }}"></script>
 <script src="{{ asset('public/assets/vendors/jarallax/jarallax.min.js') }}"></script>
 <script src="{{ asset('public/assets/vendors/jquery-ui/jquery-ui.js') }}"></script>
 <script src="{{ asset('public/assets/vendors/jquery-ajaxchimp/jquery.ajaxchimp.min.js') }}"></script>
 <script src="{{ asset('public/assets/vendors/jquery-appear/jquery.appear.min.js') }}"></script>
 <script src="{{ asset('public/assets/vendors/jquery-circle-progress/jquery.circle-progress.min.js') }}"></script>
 <script src="{{ asset('public/assets/vendors/jquery-magnific-popup/jquery.magnific-popup.min.js') }}"></script>
 <script src="{{ asset('public/assets/vendors/jquery-validate/jquery.validate.min.js') }}"></script>
 <script src="{{ asset('public/assets/vendors/nouislider/nouislider.min.js') }}"></script>
 <script src="{{ asset('public/assets/vendors/tiny-slider/tiny-slider.js') }}"></script>
 <script src="{{ asset('public/assets/vendors/wnumb/wNumb.min.js') }}"></script>
 <script src="{{ asset('public/assets/vendors/owl-carousel/js/owl.carousel.min.js') }}"></script>
 <script src="{{ asset('public/assets/vendors/swiper/js/swiper-bundle.min.js') }}"></script>
 <script src="{{ asset('public/assets/vendors/wow/wow.js') }}"></script>
 <script src="{{ asset('public/assets/vendors/imagesloaded/imagesloaded.min.js') }}"></script>
 <script src="{{ asset('public/assets/vendors/isotope/isotope.js') }}"></script>
 <script src="{{ asset('public/assets/vendors/countdown/countdown.min.js') }}"></script>
 <script src="{{ asset('public/assets/vendors/jquery-circleType/jquery.circleType.js') }}"></script>
 <script src="{{ asset('public/assets/vendors/jquery-lettering/jquery.lettering.min.js') }}"></script>
 <!-- template js -->
 <script src="{{ asset('public/assets/js/getizy.js') }}"></script>
 </body>


 <script>
     $(document).ready(function() {

         // Live error removal
         $('#contactForm input, #contactForm select').on('input change', function() {
             let name = $(this).attr('name');
             $('.error-' + name).text('');
         });

         // Form submit via AJAX
         $('#contactForm').on('submit', function(e) {
             e.preventDefault();

             let form = $(this);
             let actionUrl = form.attr('action');
             let formData = form.serialize();

             // clear previous errors
             form.find('small.text-danger').text('');

             $.ajax({
                 url: actionUrl,
                 method: "POST",
                 data: formData,
                 beforeSend: function() {
                     form.find('button[type=submit]').prop('disabled', true).text(
                         'Sending...');
                 },
                 success: function(response) {
                     $('#formMessage')
                         .hide()
                         .html(`
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            Message sent successfully!
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    `)
                         .fadeIn();

                     setTimeout(function() {
                         $('#formMessage .alert').alert('close');
                     }, 3000);

                     form.trigger('reset');
                 },
                 error: function(xhr) {
                     if (xhr.status === 422) {
                         let errors = xhr.responseJSON.errors;
                         $.each(errors, function(key, value) {
                             $('.error-' + key).text(value[0]);
                         });
                     } else {
                         alert('Something went wrong, please try again.');
                     }
                 },
                 complete: function() {
                     form.find('button[type=submit]').prop('disabled', false).text(
                         'Send a Message');
                 }
             });
         });

     });
 </script>

 </html>
