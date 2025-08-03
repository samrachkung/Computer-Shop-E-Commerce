@extends('frontend.layout.master')
@section('title', 'About Us')
@section('content')
    <!-- Page Header -->
    <section class="py-5 bg-dark text-white">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <h1 class="display-4">About Us</h1>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="index.html" class="text-white">Home</a></li>
                            <li class="breadcrumb-item active text-white">About</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </section>

    <!-- About Content -->
    <section class="py-5">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-4 mb-lg-0">
                    <h2 class="mb-4">Our Story</h2>
                    <p class="lead">TechZone was founded in 2010 with a simple mission: to provide high-quality computer hardware at affordable prices.</p>
                    <p>What started as a small store in Silicon Valley has grown into one of the most trusted online retailers for computer hardware and accessories. Our team of tech enthusiasts is dedicated to helping you find the perfect products for your needs.</p>
                    <p>We pride ourselves on our excellent customer service, fast shipping, and competitive prices. Whether you're a gamer, a professional, or just looking for a reliable computer, we've got you covered.</p>
                </div>
                <div class="col-lg-6">
                    <img src="https://via.placeholder.com/600x400?text=Our+Store" alt="Our Store" class="img-fluid rounded">
                </div>
            </div>
        </div>
    </section>

    <!-- Our Team -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row mb-5">
                <div class="col-12 text-center">
                    <h2>Meet Our Team</h2>
                    <p class="lead">The people behind TechZone's success</p>
                </div>
            </div>
            <div class="row">
                <div class="col-md-4 mb-4">
                    <div class="card h-100 border-0 text-center">
                        <img src="https://via.placeholder.com/300x300?text=CEO" class="card-img-top rounded-circle w-50 mx-auto" alt="CEO">
                        <div class="card-body">
                            <h5 class="card-title">John Smith</h5>
                            <p class="text-muted">CEO & Founder</p>
                            <p class="card-text">With over 20 years in the tech industry, John started TechZone to make quality hardware accessible to everyone.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card h-100 border-0 text-center">
                        <img src="https://via.placeholder.com/300x300?text=CTO" class="card-img-top rounded-circle w-50 mx-auto" alt="CTO">
                        <div class="card-body">
                            <h5 class="card-title">Sarah Johnson</h5>
                            <p class="text-muted">Chief Technology Officer</p>
                            <p class="card-text">Sarah ensures all our products meet the highest technical standards before they reach our customers.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card h-100 border-0 text-center">
                        <img src="https://via.placeholder.com/300x300?text=CMO" class="card-img-top rounded-circle w-50 mx-auto" alt="CMO">
                        <div class="card-body">
                            <h5 class="card-title">Michael Chen</h5>
                            <p class="text-muted">Chief Marketing Officer</p>
                            <p class="card-text">Michael leads our marketing efforts and ensures we communicate our value to customers effectively.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Our Values -->
    <section class="py-5">
        <div class="container">
            <div class="row mb-5">
                <div class="col-12 text-center">
                    <h2>Our Values</h2>
                    <p class="lead">What makes TechZone different</p>
                </div>
            </div>
            <div class="row">
                <div class="col-md-4 mb-4">
                    <div class="card h-100 border-0 text-center">
                        <div class="card-body">
                            <div class="feature-icon mb-3">
                                <i class="fas fa-medal fa-3x text-primary"></i>
                            </div>
                            <h5 class="card-title">Quality</h5>
                            <p class="card-text">We only sell products that meet our rigorous quality standards. If we wouldn't use it ourselves, we won't sell it to you.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card h-100 border-0 text-center">
                        <div class="card-body">
                            <div class="feature-icon mb-3">
                                <i class="fas fa-hand-holding-usd fa-3x text-primary"></i>
                            </div>
                            <h5 class="card-title">Value</h5>
                            <p class="card-text">We work directly with manufacturers to bring you the best prices without compromising on quality.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card h-100 border-0 text-center">
                        <div class="card-body">
                            <div class="feature-icon mb-3">
                                <i class="fas fa-headset fa-3x text-primary"></i>
                            </div>
                            <h5 class="card-title">Service</h5>
                            <p class="card-text">Our customer service team is available 24/7 to help with any questions or issues you might have.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection
