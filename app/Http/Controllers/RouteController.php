<?php

namespace App\Http\Controllers;

// use Illuminate\Http\Request;
use Illuminate\Support\Facades\Request;
use App\Models\SettingsPag;


class RouteController extends Controller
{

    protected $title_default;
    protected $description_default;
    protected $keyword_default;

    public function __construct()
    {
        $this->title_default = 'Digital Marketing Services | Internet Marketing Agency';
        $this->description_default  = 'We offer SEO, PPC, and complete digital marketing solutions.';
        $this->keyword_default   = 'digital marketing, SEO, PPC, social media';
    }

    public function Index()
    {
        $data  = SettingsPag::where('page', 'home')->first();
        $title = $data->title ?? $this->title_default;
        $desc  = $data->description ?? $this->description_default;
        $key   = $data->keyword ?? $this->keyword_default;
        $faq   = $data->queue ?? '';
        $extra = $data->extra ?? '';
        return view('index', compact('title', 'desc', 'key', 'faq', 'extra'));
    }

    public function seoService()
    {
        $pageSlug = Request::path();
        $data  = SettingsPag::where('page', $pageSlug)->first();
        $title = $data->title ?? $this->title_default;
        $desc  = $data->description ?? $this->description_default;
        $key   = $data->keyword ?? $this->keyword_default;
        $faq   = $data->queue ?? '';
        $extra = $data->extra ?? '';
        return view('seo-service', compact('title', 'desc', 'key', 'faq', 'extra'));
    }

    public function ppcServices()
    {
        $pageSlug = Request::path();
        $data  = SettingsPag::where('page', $pageSlug)->first();
        $title = $data->title ?? $this->title_default;
        $desc  = $data->description ?? $this->description_default;
        $key   = $data->keyword ?? $this->keyword_default;
        $faq   = $data->queue ?? '';
        $extra = $data->extra ?? '';
        return view('ppc-services', compact('title', 'desc', 'key', 'faq', 'extra'));
    }

    public function ecommerceSeo()
    {
        $pageSlug = Request::path();
        $data  = SettingsPag::where('page', $pageSlug)->first();
        $title = $data->title ?? $this->title_default;
        $desc  = $data->description ?? $this->description_default;
        $key   = $data->keyword ?? $this->keyword_default;
        $faq   = $data->queue ?? '';
        $extra = $data->extra ?? '';
        return view('ecommerce-seo', compact('title', 'desc', 'key', 'faq', 'extra'));
    }

    public function localSeo()
    {
         $pageSlug = Request::path();
        $data  = SettingsPag::where('page', $pageSlug)->first();
        $title = $data->title ?? $this->title_default;
        $desc  = $data->description ?? $this->description_default;
        $key   = $data->keyword ?? $this->keyword_default;
        $faq   = $data->queue ?? '';
        $extra = $data->extra ?? '';
        return view('local-seo', compact('title', 'desc', 'key', 'faq', 'extra'));
    }

    public function contentMarketingAgency()
    {
        $pageSlug = Request::path();
        $data  = SettingsPag::where('page', $pageSlug)->first();
        $title = $data->title ?? $this->title_default;
        $desc  = $data->description ?? $this->description_default;
        $key   = $data->keyword ?? $this->keyword_default;
        $faq   = $data->queue ?? '';
        $extra = $data->extra ?? '';
        return view('content-marketing-agency', compact('title', 'desc', 'key', 'faq', 'extra'));
    }

    public function socialMediaMarketing()
    {
         $pageSlug = Request::path();
        $data  = SettingsPag::where('page', $pageSlug)->first();
        $title = $data->title ?? $this->title_default;
        $desc  = $data->description ?? $this->description_default;
        $key   = $data->keyword ?? $this->keyword_default;
        $faq   = $data->queue ?? '';
        $extra = $data->extra ?? '';
        return view('social-media-marketing', compact('title', 'desc', 'key', 'faq', 'extra'));
    }

    public function about()
    {
         $pageSlug = Request::path();
        $data  = SettingsPag::where('page', $pageSlug)->first();
        $title = $data->title ?? $this->title_default;
        $desc  = $data->description ?? $this->description_default;
        $key   = $data->keyword ?? $this->keyword_default;
        $faq   = $data->queue ?? '';
        $extra = $data->extra ?? '';
        return view('about', compact('title', 'desc', 'key', 'faq', 'extra'));
    }

    public function blogDetails()
    {
        $pageSlug = Request::path();
        $data  = SettingsPag::where('page', $pageSlug)->first();
        $title = $data->title ?? $this->title_default;
        $desc  = $data->description ?? $this->description_default;
        $key   = $data->keyword ?? $this->keyword_default;
        $faq   = $data->queue ?? '';
        $extra = $data->extra ?? '';
        return view('blog-details', compact('title', 'desc', 'key', 'faq', 'extra'));
    }

    public function blogGrid()
    {
        $pageSlug = Request::path();
        $data  = SettingsPag::where('page', $pageSlug)->first();
        $title = $data->title ?? $this->title_default;
        $desc  = $data->description ?? $this->description_default;
        $key   = $data->keyword ?? $this->keyword_default;
        $faq   = $data->queue ?? '';
        $extra = $data->extra ?? '';
        return view('blog-grid', compact('title', 'desc', 'key', 'faq', 'extra'));
    }

    public function contact()
    {
        $pageSlug = Request::path();
        $data  = SettingsPag::where('page', $pageSlug)->first();
        $title = $data->title ?? $this->title_default;
        $desc  = $data->description ?? $this->description_default;
        $key   = $data->keyword ?? $this->keyword_default;
        $faq   = $data->queue ?? '';
        $extra = $data->extra ?? '';
        return view('contact', compact('title', 'desc', 'key', 'faq', 'extra'));
    }

    public function webDevelopment()
    {
         $pageSlug = Request::path();
        $data  = SettingsPag::where('page', $pageSlug)->first();
        $title = $data->title ?? $this->title_default;
        $desc  = $data->description ?? $this->description_default;
        $key   = $data->keyword ?? $this->keyword_default;
        $faq   = $data->queue ?? '';
        $extra = $data->extra ?? '';
        return view('web-development', compact('title', 'desc', 'key', 'faq', 'extra'));
    }

    public function webDesign()
    {
        $pageSlug = Request::path();
        $data  = SettingsPag::where('page', $pageSlug)->first();
        $title = $data->title ?? $this->title_default;
        $desc  = $data->description ?? $this->description_default;
        $key   = $data->keyword ?? $this->keyword_default;
        $faq   = $data->queue ?? '';
        $extra = $data->extra ?? '';
        return view('web-design', compact('title', 'desc', 'key', 'faq', 'extra'));
    }


    public function allServices()
    {
        $pageSlug = Request::path();
        $data  = SettingsPag::where('page', $pageSlug)->first();
        $title = $data->title ?? $this->title_default;
        $desc  = $data->description ?? $this->description_default;
        $key   = $data->keyword ?? $this->keyword_default;
        $faq   = $data->queue ?? '';
        $extra = $data->extra ?? '';
        return view('all-services', compact('title', 'desc', 'key', 'faq', 'extra'));
    }



    public function privacyPolicy()
    {
        $pageSlug = Request::path();
        $data  = SettingsPag::where('page', $pageSlug)->first();
        $title = $data->title ?? $this->title_default;
        $desc  = $data->description ?? $this->description_default;
        $key   = $data->keyword ?? $this->keyword_default;
        $faq   = $data->queue ?? '';
        $extra = $data->extra ?? '';
        return view('privacy_policy', compact('title', 'desc', 'key', 'faq', 'extra'));
    }

    public function refundPolicy()
    {
         $pageSlug = Request::path();
        $data  = SettingsPag::where('page', $pageSlug)->first();
        $title = $data->title ?? $this->title_default;
        $desc  = $data->description ?? $this->description_default;
        $key   = $data->keyword ?? $this->keyword_default;
        $faq   = $data->queue ?? '';
        $extra = $data->extra ?? '';
        return view('refund_policy', compact('title', 'desc', 'key', 'faq', 'extra'));
    }

    public function termsConditions()
    {
         $pageSlug = Request::path();
        $data  = SettingsPag::where('page', $pageSlug)->first();
        $title = $data->title ?? $this->title_default;
        $desc  = $data->description ?? $this->description_default;
        $key   = $data->keyword ?? $this->keyword_default;
        $faq   = $data->queue ?? '';
        $extra = $data->extra ?? '';
        return view('terms', compact('title', 'desc', 'key', 'faq', 'extra'));
    }


    public function blogFourth()
    {
        $title = 'Digital Marketing Services | Internet Marketing Agency';
        $desc  = 'We offer SEO, PPC, and complete digital marketing solutions.';
        $key  = 'digital marketing, SEO, PPC, social media';
        return view('blog-fourth', compact('title', 'desc', 'key'));
    }
    public function blogFifth()
    {
        $title = 'Digital Marketing Services | Internet Marketing Agency';
        $desc  = 'We offer SEO, PPC, and complete digital marketing solutions.';
        $key  = 'digital marketing, SEO, PPC, social media';
        return view('blog-fifth', compact('title', 'desc', 'key'));
    }
    public function blogSixth()
    {

        $title = 'Digital Marketing Services | Internet Marketing Agency';
        $desc  = 'We offer SEO, PPC, and complete digital marketing solutions.';
        $key  = 'digital marketing, SEO, PPC, social media';
        return view('blog-sixth', compact('title', 'desc', 'key'));
    }
    public function blogThird()
    {

        $title = 'Digital Marketing Services | Internet Marketing Agency';
        $desc  = 'We offer SEO, PPC, and complete digital marketing solutions.';
        $key  = 'digital marketing, SEO, PPC, social media';
        return view('blog-third', compact('title', 'desc', 'key'));
    }
    public function blogSecond()
    {

        $title = 'Digital Marketing Services | Internet Marketing Agency';
        $desc  = 'We offer SEO, PPC, and complete digital marketing solutions.';
        $key  = 'digital marketing, SEO, PPC, social media';
        return view('blog-second', compact('title', 'desc', 'key'));
    }
    public function blogFirst()
    {

        $title = 'Digital Marketing Services | Internet Marketing Agency';
        $desc  = 'We offer SEO, PPC, and complete digital marketing solutions.';
        $key  = 'digital marketing, SEO, PPC, social media';
        return view('blog-first', compact('title', 'desc', 'key'));
    }
}
