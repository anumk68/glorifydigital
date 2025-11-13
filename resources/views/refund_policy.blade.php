@extends('layouts.app')
@section('title', $title)
@section('meta_description', $desc)
@section('meta_keywords', $key)

@section('section')
    <section class="page-header">
        <div class="page-header__bg" style="background-image: url({{asset('public/assets/images/backgrounds/bg-6.png')}});">
        </div>
        <div class="page-header__bg__overlay"></div>
        <!-- /.page-header__bg -->
        <div class="container">
            <h1 class="page-header__title">Refund Policy</h1>
            
        </div><!-- /.container -->
    </section><!-- /.page-header -->

 
<section class="privacy_main_under section-space">
<div class="container">
        <h1>Refund Policy</h1>
 
  <p>
    At Glorify Digital Online, we value our clients and strive to deliver the best possible results for every project.
    Our team invests time, skills, and resources to ensure high-quality deliverables.
    This Refund Policy explains how refunds are handled for our services.
  </p>
 
  <h3>1. Service-Based Refund Policy</h3>
  <p>
    Since we provide digital and service-based solutions (such as Website Design, Web Development, SEO, Branding, etc.),
    refunds are issued based on project progress and delivery status.
  </p>
 
  <p><strong>Refunds may be considered only under the following conditions:</strong></p>
  <ul>
    <li>Work has not yet started on the project after payment.</li>
    <li>A duplicate payment was made in error.</li>
  </ul>
 
  <p><strong>Refunds are not applicable when:</strong></p>
  <ul>
    <li>Project work has already begun.</li>
    <li>Initial concepts, designs, layouts, or development work have been delivered.</li>
    <li>Delays are caused by the client (lack of information, delayed approvals, content not shared, etc.).</li>
    <li>The client decides to cancel the project midway.</li>
    <li>The service is completed as per the agreed scope.</li>
  </ul>
 
  <h3>2. No Refund for Change of Mind</h3>
  <p>
    We do not offer refunds for:
  </p>
  <ul>
    <li>Change of mind after the project has started.</li>
    <li>Change in business direction or requirements after work begins.</li>
  </ul>
 
  <h3>3. Quality Guarantee</h3>
  <p>
    If you are not satisfied with the first draft/design/development phase, we provide revisions as per the package/service agreement.
    Our commitment is to revise until we deliver what was mutually agreed, within the project scope.
  </p>
 
  <h3>4. Project Cancellation by Company</h3>
  <p>
    In rare cases where we are unable to continue due to internal reasons, a partial refund will be issued for the unworked portion of the project.
  </p>
 
  <h3>5. Refund Processing</h3>
  <p>
    Eligible refunds (if approved) will be processed within <strong>7–14 business days</strong> to the original payment method.
  </p>
 
  <h3>6. Contact for Refund Queries</h3>
  <p><strong>Email:</strong> [Add your email here]</p>
  <p><strong>Phone:</strong> [Add your phone number here]</p>
  <p><strong>Website:</strong> <a href="https://www.glorifydigital.online" target="_blank">www.glorifydigital.online</a></p>
</div>
</section>
  
   
@endsection
