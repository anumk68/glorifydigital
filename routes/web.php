<?php
 
 
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\BlogCategoryController;
use App\Http\Controllers\Admin\BlogController;
use App\Http\Controllers\Admin\ContactController;
use App\Http\Controllers\Admin\InquiryController;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RouteController;
use App\Http\Controllers\ContactQueryController;

Route::get('/', [RouteController::class, 'Index'])->name('Index');
Route::get('seo-service', [RouteController::class, 'seoService'])->name('seoService');
Route::get('ppc-services', [RouteController::class, 'ppcServices'])->name('ppcServices');
Route::get('ecommerce-seo', [RouteController::class, 'ecommerceSeo'])->name('ecommerceSeo');
Route::get('local-seo', [RouteController::class, 'localSeo'])->name('localSeo');
Route::get('content-marketing-agency', [RouteController::class, 'contentMarketingAgency'])->name('contentMarketingAgency');
Route::get('social-media-marketing', [RouteController::class, 'socialMediaMarketing'])->name('socialMediaMarketing');
Route::get('about', [RouteController::class, 'about'])->name('about');
Route::get('blog-details', [RouteController::class, 'blogDetails'])->name('blogDetails');
Route::get('blog-grid', [BlogController::class, 'blogGrid'])->name('blogGrid');
Route::get('/blog-details/{slug}', [BlogController::class, 'showBlogDetails'])->name('blog.details');

Route::get('contact', [RouteController::class, 'contact'])->name('contact');
Route::get('web-development', [RouteController::class, 'webDevelopment'])->name('webDevelopment');
Route::get('web-design', [RouteController::class, 'webDesign'])->name('webDesign');
Route::get('all-services', [RouteController::class, 'allServices'])->name('allServices');
Route::get('privacy-policy', [RouteController::class, 'privacyPolicy'])->name('privacyPolicy');
Route::get('refund-policy', [RouteController::class, 'refundPolicy'])->name('refundPolicy');
Route::get('terms-conditions', [RouteController::class, 'termsConditions'])->name('termsConditions');

Route::get('how-do-you-protect-your-seo-during-a-website-redesign', [RouteController::class, 'blogFirst'])->name('blog-first');
Route::get('how-to-boost-audience-engagement-with-content-marketing', [RouteController::class, 'blogSecond'])->name('blog-second');
Route::get('common-mistakes-in-setting-marketing-goals-and-how-to-avoid-them', [RouteController::class, 'blogThird'])->name('blog-third');
Route::get('why-nap-data-accuracy-matters-for-local-businesses', [RouteController::class, 'blogFourth'])->name('blog-fourth');
Route::get('the-role-of-localization-seo-in-global-digital-marketing-success', [RouteController::class, 'blogFifth'])->name('blog-fifth');
Route::get('add-business-to-apple-maps-for-better-local-search-ranking', [RouteController::class, 'blogSixth'])->name('blog-sixth');


Route::post('contact', [ContactQueryController::class, 'contact'])->name('contact');



Route::get('/clear-route-cache', function () {
    Artisan::call('route:clear');
    return "Route cache cleared!";
});
Route::get('/clear-app-cache', function () {
    Artisan::call('cache:clear');
    return "Application cache cleared!";
});

 //========================Login Or Register With Otp Into One Form=====================//

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('admin.login');
Route::post('/login', [AuthController::class, 'login'])->name('adminlogin');
Route::post('/send-otps', [AuthController::class, 'sendOtp'])->name('send.otp');

Route::any('/register', [AuthController::class, 'register'])->name('register');
Route::post('/verify-register', [AuthController::class, 'verifyOtpAndRegister'])->name('verify.register');
Route::post('/verify-login', [AuthController::class, 'verifyOtpAndLogin'])->name('verify.login');

// Forgot Password Routes
Route::post('/forgot-password/send-otp', [AuthController::class, 'sendForgotPasswordOtp'])->name('forgot.password.send.otp');
Route::post('/forgot-password/verify-otp', [AuthController::class, 'verifyForgotPasswordOtp'])->name('forgot.password.verify.otp');
Route::post('/forgot-password/reset', [AuthController::class, 'resetPassword'])->name('forgot.password.reset');
 
 Route::group(['prefix' => 'admin', 'middleware' => 'admin'], function () {

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [AuthController::class, 'dashboardPage'])->name('dashboard');
    Route::get('/setting', [AuthController::class, 'metaPage'])->name('metaPage');
    Route::post('/settings/update', [AuthController::class, 'updateSetting'])->name('setting.update');
    Route::post('/settings/new-meta', [AuthController::class, 'new_meta_add'])->name('settings.new_meta');
    Route::get('settings/edit-meta/{id}', [AuthController::class, 'editSettingForm'])->name('settings.edit_meta');


    //Settings pages
    Route::get('/pages-list', [AuthController::class, 'pagesList'])->name('pages.list');
    Route::get('/pages-create', [AuthController::class, 'pagesCreate'])->name('pages.create');
    Route::post('/pages-create-post', [AuthController::class, 'pagesCreatePost'])->name('pages.create.post');
    Route::delete('/pages-destroy/{id}', [AuthController::class, 'pagesDestroy'])->name('pages.destroy');

    //Meta
    Route::get('/meta-list', [AuthController::class, 'metaList'])->name('meta.list');
    Route::get('/meta-create', [AuthController::class, 'metaCreate'])->name('meta.create');
    Route::post('/meta-create-post', [AuthController::class, 'metaCreatePost'])->name('meta.create.post');
    Route::get('/meta-edit/{id}', [AuthController::class, 'metaEdit'])->name('meta.edit');
    Route::post('/meta-edit-post', [AuthController::class, 'metaEditPost'])->name('meta.edit.post');
    Route::delete('/meta-destroy/{id}', [AuthController::class, 'metaDestroy'])->name('meta.destroy');


    // Admin Blogs
    Route::get('/blogs', [BlogController::class, 'index'])->name('admin.blog');
    Route::get('/blog/create', [BlogController::class, 'create'])->name('blog.create');
    Route::post('/blog/store', [BlogController::class, 'store'])->name('blog.store');
    Route::get('/blog/edit/{id}', [BlogController::class, 'edit'])->name('blog.edit');
    Route::post('/blog/update/{id}', [BlogController::class, 'update'])->name('blog.update');
    Route::delete('/blog/{id}', [BlogController::class, 'destroy'])->name('blog.destroy');

    // Admin Blogs Category
    Route::get('/blog-category', [BlogCategoryController::class, 'index'])->name('blog.category');
    Route::post('/blog-category/store', [BlogCategoryController::class, 'store'])->name('blog-category.store');
    Route::get('/blog-category/edit/{id}', [BlogCategoryController::class, 'edit'])->name('blog-category.edit');
    Route::post('/blog-category/update/{id}', [BlogCategoryController::class, 'update'])->name('blog-category.update');
    Route::delete('/blog-category/destroy/{id}', [BlogCategoryController::class, 'destroy'])->name('blog-category.destroy');

    //Customer inquery
    Route::get('/inquiry-list', [InquiryController::class, 'inquery_list'])->name('inquiry.list');
    Route::get('/inquiry-detail/{id}', [InquiryController::class, 'inquery_show'])->name('inquery.show');
    Route::any('/inquery-destroy/{id}', [InquiryController::class, 'inquery_destroy'])->name('inquery.destroy');

    //bulk-delete
    Route::delete('/customer_inquery-bulk-delete', [AuthController::class, 'customer_inquerybulkDelete'])->name('customer_inquery.bulk-delete');
 
}); 

Route::post('/ckeditor/upload', [BlogController::class, 'uploadimage'])->name('ckeditor.upload');


