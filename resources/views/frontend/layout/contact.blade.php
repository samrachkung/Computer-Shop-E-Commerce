@extends('frontend.layout.master')
@section('title', 'Contact Us')
@section('content')

    <!-- Page Header -->
    <section class="py-5 bg-dark text-white">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <h1 class="display-4">Contact Us</h1>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="index.html" class="text-white">Home</a></li>
                            <li class="breadcrumb-item active text-white">Contact</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Content -->
    <section class="py-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 mb-5 mb-lg-0">
                    <h2 class="mb-4">Get In Touch</h2>
                    <p class="lead">Have questions or need assistance? We're here to help!</p>

                    <form id="contactForm">
                        <div class="mb-3">
                            <label for="name" class="form-label">Your Name</label>
                            <input type="text" class="form-control" id="name" required>
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Email Address</label>
                            <input type="email" class="form-control" id="email" required>
                        </div>
                        <div class="mb-3">
                            <label for="subject" class="form-label">Subject</label>
                            <select class="form-select" id="subject" required>
                                <option value="" selected disabled>Select a subject</option>
                                <option value="order">Order Inquiry</option>
                                <option value="return">Returns & Refunds</option>
                                <option value="product">Product Questions</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="message" class="form-label">Message</label>
                            <textarea class="form-control" id="message" rows="5" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary">Send Message</button>
                    </form>
                </div>
                <div class="col-lg-6">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body">
                            <h3 class="card-title mb-4">Contact Information</h3>
                            <div class="mb-4">
                                <h5><i class="fas fa-map-marker-alt text-primary me-2"></i> Our Location</h5>
                                <p>123 Tech Street<br>Silicon Valley, CA 94000<br>United States</p>
                            </div>
                            <div class="mb-4">
                                <h5><i class="fas fa-phone text-primary me-2"></i> Phone</h5>
                                <p>Main: (123) 456-7890<br>Support: (123) 456-7891</p>
                            </div>
                            <div class="mb-4">
                                <h5><i class="fas fa-envelope text-primary me-2"></i> Email</h5>
                                <p>General: info@techzone.com<br>Support: support@techzone.com</p>
                            </div>
                            <div>
                                <h5><i class="fas fa-clock text-primary me-2"></i> Hours</h5>
                                <p>Monday - Friday: 9:00 AM - 6:00 PM<br>Saturday: 10:00 AM - 4:00 PM<br>Sunday: Closed</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Map -->
    <section class="py-0">
        <div class="container-fluid p-0">
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3172.3325395304414!2d-122.01116148439422!3d37.33464724514764!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x808fb596e9e188fd%3A0x3b0d8391510688f0!2sApple%20Park!5e0!3m2!1sen!2sus!4v1620000000000!5m2!1sen!2sus" width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
        </div>
    </section>

    <script>
        // Contact form submission
        document.getElementById('contactForm').addEventListener('submit', function(e) {
            e.preventDefault();
            alert('Thank you for your message! We will get back to you soon.');
            this.reset();
        });
    </script>
@endsection
