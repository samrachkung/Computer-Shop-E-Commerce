@extends('frontend.layout.master')
@section('title', 'Track Order')
@section('content')

    <!-- Page Header -->
    <section class="py-5 bg-dark text-white">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <h1 class="display-4">Track Your Order</h1>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="index.html" class="text-white">Home</a></li>
                            <li class="breadcrumb-item active text-white">Track Order</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </section>

    <!-- Track Order Content -->
    <section class="py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="card shadow-sm">
                        <div class="card-body p-5">
                            <h2 class="text-center mb-4">Track Your Order Status</h2>
                            <p class="text-center mb-5">Enter your order ID and email address to track your order</p>

                            <form id="trackOrderForm">
                                <div class="mb-4">
                                    <label for="orderNumber" class="form-label">Order Number</label>
                                    <input type="text" class="form-control form-control-lg" id="orderNumber" placeholder="e.g. TECH123456" required>
                                </div>
                                <div class="mb-4">
                                    <label for="email" class="form-label">Email Address</label>
                                    <input type="email" class="form-control form-control-lg" id="email" placeholder="your@email.com" required>
                                </div>
                                <div class="d-grid">
                                    <button type="submit" class="btn btn-primary btn-lg">Track Order</button>
                                </div>
                            </form>

                            <div id="orderStatus" class="mt-5 d-none">
                                <h3 class="text-center mb-4">Order Status</h3>
                                <div class="timeline">
                                    <div class="timeline-item active">
                                        <div class="timeline-point"></div>
                                        <div class="timeline-content">
                                            <h5>Order Placed</h5>
                                            <p class="text-muted">June 15, 2023 - 10:30 AM</p>
                                            <p>Your order has been received and is being processed.</p>
                                        </div>
                                    </div>
                                    <div class="timeline-item active">
                                        <div class="timeline-point"></div>
                                        <div class="timeline-content">
                                            <h5>Order Processed</h5>
                                            <p class="text-muted">June 15, 2023 - 2:45 PM</p>
                                            <p>Your order has been processed and is ready for shipping.</p>
                                        </div>
                                    </div>
                                    <div class="timeline-item">
                                        <div class="timeline-point"></div>
                                        <div class="timeline-content">
                                            <h5>Shipped</h5>
                                            <p class="text-muted">Expected June 17, 2023</p>
                                            <p>Your order is on its way to you.</p>
                                        </div>
                                    </div>
                                    <div class="timeline-item">
                                        <div class="timeline-point"></div>
                                        <div class="timeline-content">
                                            <h5>Delivered</h5>
                                            <p class="text-muted">Expected June 19, 2023</p>
                                            <p>Your order will be delivered to your address.</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="card mt-4">
                                    <div class="card-header bg-light">
                                        <h5 class="mb-0">Order Details</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <p><strong>Order Number:</strong> TECH123456</p>
                                                <p><strong>Order Date:</strong> June 15, 2023</p>
                                                <p><strong>Payment Method:</strong> Credit Card</p>
                                            </div>
                                            <div class="col-md-6">
                                                <p><strong>Shipping Address:</strong></p>
                                                <p>John Doe<br>123 Main St<br>Apt 4B<br>New York, NY 10001</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <h2 class="text-center mb-5">Shipping & Delivery FAQs</h2>

                    <div class="accordion" id="faqAccordion">
                        <div class="accordion-item">
                            <h3 class="accordion-header" id="headingOne">
                                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne">
                                    How long does shipping take?
                                </button>
                            </h3>
                            <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    <p>Standard shipping typically takes 3-5 business days. Express shipping is available for delivery in 1-2 business days.</p>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h3 class="accordion-header" id="headingTwo">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo">
                                    Can I change my shipping address after ordering?
                                </button>
                            </h3>
                            <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    <p>You can change your shipping address within 1 hour of placing your order by contacting our customer service. After that, changes may not be possible as your order will be processed for shipping.</p>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h3 class="accordion-header" id="headingThree">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree">
                                    How can I contact customer service about my order?
                                </button>
                            </h3>
                            <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    <p>You can reach our customer service team 24/7 by phone at (123) 456-7890 or by email at support@techzone.com.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <script>
        // Track order form submission
        document.getElementById('trackOrderForm').addEventListener('submit', function(e) {
            e.preventDefault();
            document.getElementById('orderStatus').classList.remove('d-none');
            // Scroll to order status
            document.getElementById('orderStatus').scrollIntoView({ behavior: 'smooth' });
        });
    </script>
@endsection
