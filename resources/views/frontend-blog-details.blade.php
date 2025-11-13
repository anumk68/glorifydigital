@extends('layouts.app')
@section('title', $title)
@section('meta_description', $desc)
@section('meta_keywords', $key)

@section('section')

        <section class="page-header">
            <div class="page-header__bg" style="background-image: url(assets/images/backgrounds/page-header-bg.jpg);">
            </div>
            <div class="page-header__bg__overlay"></div>
            <!-- /.page-header__bg -->
            <div class="container">
                <h2 class="page-header__title">Blog Details</h2>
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
                                        <img src="{{ asset('public/assets/images/blog/blog-l-1-1.jpg') }}" alt="blog details">
                                    </div>
                                    <div class="blog-card__date">
                                        <h2 class="blog-card__date__month">04</h2>
                                        <span class="blog-card__date__year">jan</span>
                                    </div>
                                </div><!-- /.blog-card__image -->

                                <div class="blog-details-card-content2">
                                    <ul class="list-unstyled blog-details-card__meta2">
                                        <li class="blog-details-card__meta2"><a href="#"> <i
                                                    class="icon-profile-user"></i>by
                                                Admin</a></li>
                                        <li class="blog-details-card__meta2"><a href="#"> <i
                                                    class="icon-bubble-chat-1"></i> 2 Comments</a></li>
                                    </ul><!-- /.list-unstyled blog-card__meta -->

                                    <h3 class="blog-card__title"><a href="{{ url('blog-details-right') }}">10 Simple Practices
                                            that Will Help You Get 1% </a></h3>
                                    <!-- /.blog-card__title -->
                                    <p class="blog-card-two__text">There are many variations of passages of Lorem Ipsum
                                        available, but the majority have suffered alteradution in some form by injected
                                        humour, or randomised words which don't look even slightly believable. If you
                                        are going There are many variations of passages of Lorem Ipsum available, but
                                        the majority have suffered alteradution in some form by injected humour, or
                                        randomised words which don't look even slightly believable. If you are going
                                    </p><!-- /.blog-card-two__text -->

                                    <p class="blog-card-two__text">There are many variations of passages of Lorem Ipsum
                                        available, but the majority have suffered alteradution in some form by injected
                                        humour, or randomised words which don't look even slightly believable. If you
                                        are going </p>
                                    <!-- /.blog-card-two__text -->
                                </div><!-- /.blog-card-two__content -->

                            </div><!-- /.blog-card -->

                            <div class="blog-details__meta">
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
                            </div><!-- /.blog-details__meta -->

                        </div><!-- /.blog-details -->

                       
                    </div><!-- /.col-lg-8 -->
                </div><!-- /.row -->
            </div><!-- /.container -->
        </section><!-- /.blog-one blog-one-->


     @endsection