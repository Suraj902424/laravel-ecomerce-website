@extends('front.pages.layouts.app')

@section('front-title', 'Contact - ')
@section('content')

    <!-- Breadcrumb Section Begin -->
    <section class="breadcrumb-option">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="breadcrumb__text">
                        <h4>Contact Us</h4>
                        <div class="breadcrumb__links">
                            <a href="{{ route('front.home') }}">Home</a>
                            <span>Contact Us</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Breadcrumb Section End -->

    <!-- Contact Section Begin -->
    <section class="contact spad">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 col-md-6">
                    <div class="contact__text">
                        <div class="section-title">
                            <span>Information</span>
                            <h2>Get in touch</h2>
                            <p>As you might expect of a company that began as a high-end interiors contractor, we pay
                                strict attention.</p>
                        </div>
                        <ul>
                            <li>
                                <h4>India</h4>
                                <p>{{ $globalSetting->address_1 }} <br />{{ $globalSetting->mobile_1 }}</p>
                            </li>
                            <li>
                                <h4>India</h4>
                                <p>{{ $globalSetting->address_2 }} <br />{{ $globalSetting->mobile_2 }}</p>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-6 col-md-6">
                    <div class="contact__form">
<form action="{{ route('contact.submit') }}" method="POST">
    @csrf <div class="row">
        <div class="col-lg-6">
            <input type="text" name="name" placeholder="Name" required>
        </div>
        <div class="col-lg-6">
            <input type="email" name="email" placeholder="Email" required>
        </div>
        <div class="col-lg-12">
            <textarea name="message" placeholder="Message" required></textarea>
            <button type="submit" class="site-btn">Send Message</button>
        </div>
    </div>
</form>

@if(session('success'))
    <div class="alert alert-success mt-3">
        {{ session('success') }}
    </div>
@endif                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Contact Section End -->

    <!-- Map Begin -->
    <div class="map">
        <iframe src="{{ $globalSetting->map_url }}" height="500" style="border:0;" allowfullscreen="" aria-hidden="false" tabindex="0"></iframe>
    </div>
    <!-- Map End -->

@endsection