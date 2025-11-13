@extends('layouts.app')

@section('section')
{{-- {{ $blog }} --}}

        <section class="page-header">
            <div class="page-header__bg" style="background-image: url(assets/images/backgrounds/page-header-bg.jpg);">
            </div>
            <div class="page-header__bg__overlay"></div>
            <!-- /.page-header__bg -->
            <div class="container">
                <h2 class="page-header__title mb-4">{{ $blog->title }}</h2>
                <ul class="getizy-breadcrumb list-unstyled">
                    <li><a href="{{ route('Index') }}">Home</a></li>
                    <li><span>Blog</span></li>
                </ul><!-- /.thm-breadcrumb list-unstyled -->
            </div><!-- /.container -->
        </section><!-- /.page-header -->


        <section class="blog-one blog-one--page section-space">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-8">
                        <div class="blog-details">
                            <div class="blog-card blog-card-two @@extraClassName">

                                <div class="blog-card__image">
                                    <div class="blog-card__image-item2">
                                        <img src="{{ asset('public/' . $blog->banner) }}" alt="{{ $blog->title }}">
                                    </div>
                                    <div class="blog-card__date">
                                        <h2 class="blog-card__date__month">{{ $blog->created_at->format('d') }}</h2>
                                        <span class="blog-card__date__year">{{ $blog->created_at->format('M') }}</span>
                                    </div>
                                </div><!-- /.blog-card__image -->

                                <div class="blog-details-card-content2">
                                    {{-- <ul class="list-unstyled blog-details-card__meta2">
                                        <li class="blog-details-card__meta2"><a href="#"> <i
                                                    class="icon-profile-user"></i>by
                                                Admin</a></li>
                                        <li class="blog-details-card__meta2"><a href="#"> <i
                                                    class="icon-bubble-chat-1"></i> 2 Comments</a></li>
                                    </ul><!-- /.list-unstyled blog-card__meta --> --}}

                                {!! $blog->description !!}
                                    <!-- /.blog-card-two__text -->
                                </div><!-- /.blog-card-two__content -->

                            </div><!-- /.blog-card -->

                            {{-- <div class="blog-details__meta">
                                <div class="blog-details__tags">
                                    <h4 class="blog-details__tags__title">Post In: </h4>
                                    <!-- /.blog-details__tags__title -->
                                    <div class="sidebar__tags">
                                        <a href="#" class="getizy-btn btn-hover-cropping">Digital Marketing</a>
                                        <a href="#" class="getizy-btn btn-hover-cropping">Agency</a>
                                    </div><!-- /.sidebar__projects -->
                                </div><!-- /.blog-details__tags -->

                                <div class="blog-details__tags">
                                    <h4 class="blog-details__tags__title">Tags: </h4>
                                    <!-- /.blog-details__tags__title -->
                                    <div class="sidebar__tags2">
                                        <a href="#">Safty</a> <span> , </span> <a href="#">Learning</a>
                                    </div><!-- /.sidebar__projects -->
                                </div><!-- /.blog-details__tags -->
                            </div><!-- /.blog-details__meta --> --}}

                        </div><!-- /.blog-details -->

                       
                    </div><!-- /.col-lg-8 -->
                </div><!-- /.row -->
            </div><!-- /.container -->
        </section><!-- /.blog-one blog-one-->


     @endsection