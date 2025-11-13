@extends('layouts.app')

@section('section')

        <section class="page-header">
            <div class="page-header__bg" style="background-image: url(assets/images/backgrounds/page-header-bg.jpg);">
            </div>
            <div class="page-header__bg__overlay"></div>
            <!-- /.page-header__bg -->
            <div class="container">
                <h2 class="page-header__title">404 Error</h2>
                <ul class="getizy-breadcrumb list-unstyled">
                    <li><a href="{{ route('Index') }}">Home</a></li>
                    <li><span>404 Error</span></li>
                </ul><!-- /.thm-breadcrumb list-unstyled -->
            </div><!-- /.container -->
        </section><!-- /.page-header -->

        <section class="error-404">
            <div class="container">
                <div class="error-404__img">
                    <img src="{{ asset('public/assets/images/resources/404-error.png') }}" alt="">

                    <div class="error-404__img__svg-one">
                        <div class="error-404__img__svg-one__dot"></div>
                        <svg width="72" height="72" viewBox="0 0 72 72" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M4.57575 16.9618L0.125 28.2445L4.59729 30.0099C3.78635 34.3306 3.88065 38.6782 4.80475 42.8155L0.405203 44.7265L5.23314 55.8529L9.63269 53.9419C12.0224 57.4404 15.1368 60.4781 18.844 62.8338L17.0793 67.3081L28.3571 71.7581L30.1218 67.2838C34.4405 68.0951 38.7862 68.0008 42.9217 67.079L44.8319 71.4805L55.9533 66.6477L54.0432 62.2462C57.5402 59.8555 60.5765 56.7396 62.9312 53.0309L67.4035 54.7963L71.8515 43.5136L67.3792 41.7482C68.1902 37.4275 68.0959 33.0799 67.1745 28.9426L71.5741 27.0316L66.7461 15.9052L62.3466 17.8162C59.9569 14.3177 56.8424 11.28 53.1352 8.92428L54.8999 4.45001L43.6222 0L41.8575 4.47427C37.5415 3.66297 33.1931 3.75731 29.0603 4.67911L27.1501 0.27762L16.0286 5.10767L17.9388 9.50917C14.4418 11.8999 11.4054 15.0158 9.05075 18.7245L4.57575 16.9618ZM43.5252 16.7731C54.0728 20.9347 59.251 32.8643 55.0885 43.4166C50.9287 53.9688 39.0044 59.1493 28.4568 54.985C17.9091 50.8234 12.731 38.8938 16.8907 28.3415C21.0532 17.7893 32.9776 12.6115 43.5252 16.7731Z"
                                fill="#222230" />
                        </svg>

                    </div>
                    <div class="error-404__img__svg-two">
                        <div class="error-404__img__svg-two__dot"></div>
                        <svg width="44" height="45" viewBox="0 0 44 45" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M2.70225 10.8009L0 17.6497L2.7157 18.7225C2.22267 21.3451 2.27927 23.9838 2.83965 26.4985L0.169733 27.6602L3.10098 34.4148L5.77359 33.2531C7.22575 35.377 9.11435 37.2233 11.3667 38.6518L10.2944 41.3687L17.1429 44.0722L18.2125 41.3553C20.8339 41.8485 23.4742 41.7919 25.9851 41.2313L27.1463 43.9024L33.8979 40.9698L32.7367 38.2961C34.8597 36.8433 36.7025 34.9538 38.1331 32.7005L40.8515 33.7706L43.5511 26.919L40.8354 25.8463C41.3284 23.2237 41.2718 20.5823 40.7114 18.0702L43.384 16.9085L40.4528 10.154L37.7829 11.3157C36.3307 9.19175 34.4394 7.34544 32.1898 5.91691L33.2594 3.20001L26.4135 0.496582L25.3413 3.21348C22.7198 2.72024 20.0795 2.77684 17.5686 3.33747L16.4101 0.66639L9.65855 3.59892L10.8197 6.27C8.69675 7.72279 6.85124 9.61492 5.42334 11.8655L2.70225 10.8009ZM26.3516 10.685C32.7556 13.2132 35.8997 20.4556 33.3725 26.8624C30.8454 33.2692 23.6062 36.4147 17.2022 33.8865C10.7982 31.3582 7.65411 24.1159 10.1812 17.709C12.7057 11.3049 19.9449 8.15944 26.3516 10.685Z"
                                fill="#222230" />
                        </svg>

                    </div>
                </div>
                <h3 class="error-404__title">Oops! Page not Found</h3><!-- /.error-404__title -->
                <p class="error-404__text">The page you are looking for is not exist.</p><!-- /.error-404__text -->
                <form action="#" class="error-404__search">
                    <input type="text" id="error-search" placeholder="Type Here">
                    <button type="submit" class="error-404__search__btn" aria-label="search submit">
                        <span><i class="icon-Search"></i></span>
                    </button>
                </form><!-- /.error-404__search -->
                <div class="error-404__btns">
                    <a href="{{ route('Index') }}" class="getizy-btn btn-hover-cropping error-404__btn"><span>Back to
                            Home</span></a>
                </div><!-- /.error-404__btns -->
            </div><!-- /.container -->
        </section><!-- /.error-404 -->

@endsection