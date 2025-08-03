@extends('frontend.layout.master')
@section('title', 'Invoice')
@section('content')
    <style>

        .invoice-container {
            max-width: 900px;
            margin: 30px auto;
            background: #fff;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
            border-radius: 10px;
            overflow: hidden;
        }
        .invoice-header {
            background: linear-gradient(135deg, #6e8efb, #a777e3);
            color: white;
            padding: 30px;
            position: relative;
        }
        .invoice-header:after {
            content: '';
            position: absolute;
            bottom: -20px;
            left: 0;
            right: 0;
            height: 20px;
            background: #fff;
            border-radius: 0 0 10px 10px;
        }
        .invoice-title {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 0;
        }
        .invoice-logo {
            max-height: 60px;
            filter: brightness(0) invert(1);
        }
        .invoice-status {
            position: absolute;
            top: 30px;
            right: 30px;
            background: rgba(255, 255, 255, 0.2);
            padding: 8px 15px;
            border-radius: 20px;
            font-weight: 600;
        }
        .invoice-body {
            padding: 30px;
        }
        .invoice-details {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 30px;
        }
        .detail-label {
            font-weight: 600;
            color: #6c757d;
        }
        .product-row {
            border-bottom: 1px solid #eee;
            padding: 15px 0;
        }
        .product-row:last-child {
            border-bottom: none;
        }
        .product-img {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 4px;
        }
        .total-section {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 20px;
            margin-top: 30px;
        }
        .total-row {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
        }
        .total-row:last-child {
            border-top: 1px solid #dee2e6;
            margin-top: 10px;
            padding-top: 15px;
            font-size: 1.1rem;
            font-weight: 600;
        }
        .payment-method {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-top: 5px;
        }
        .payment-icon {
            font-size: 1.5rem;
            color: #6e8efb;
        }
        .qr-code {
            width: 120px;
            height: 120px;
            background: #f8f9fa;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            margin: 20px auto;
        }
        .qr-code i {
            font-size: 3rem;
            color: #6c757d;
        }
        .action-buttons {
            display: flex;
            gap: 10px;
            justify-content: center;
            margin-top: 30px;
            flex-wrap: wrap;
        }
        .timeline {
            position: relative;
            padding-left: 30px;
            margin-top: 30px;
        }
        .timeline:before {
            content: '';
            position: absolute;
            left: 10px;
            top: 0;
            bottom: 0;
            width: 2px;
            background: #dee2e6;
        }
        .timeline-item {
            position: relative;
            padding-bottom: 20px;
        }
        .timeline-item:last-child {
            padding-bottom: 0;
        }
        .timeline-dot {
            position: absolute;
            left: -30px;
            top: 0;
            width: 20px;
            height: 20px;
            border-radius: 50%;
            background: #6e8efb;
            border: 4px solid #fff;
        }
        .timeline-date {
            font-size: 0.85rem;
            color: #6c757d;
        }
        .timeline-content {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            margin-top: 5px;
        }
        @media print {
            body {
                background: none;
            }
            .invoice-container {
                box-shadow: none;
                border-radius: 0;
            }
            .no-print {
                display: none !important;
            }
            .action-buttons {
                display: none !important;
            }
        }
    </style>

    <div class="container py-4">
        <div class="invoice-container">
            <!-- Invoice Header -->
            <div class="invoice-header text-center text-md-start">
                <div class="d-flex flex-column flex-md-row align-items-center justify-content-between">
                    <div>
                        <h1 class="invoice-title">INVOICE</h1>
                        <p class="mb-0">#TECH1254</p>
                    </div>
                    <img src="https://via.placeholder.com/180x60?text=TechZone" alt="TechZone Logo" class="invoice-logo mt-3 mt-md-0">
                </div>
                <span class="invoice-status">PAID</span>
            </div>

            <!-- Invoice Body -->
            <div class="invoice-body">
                <!-- Invoice Details -->
                <div class="row">
                    <div class="col-md-6 mb-4 mb-md-0">
                        <div class="invoice-details">
                            <h5 class="mb-3">Bill To:</h5>
                            <p class="mb-1"><strong>John Doe</strong></p>
                            <p class="mb-1">123 Tech Street</p>
                            <p class="mb-1">San Francisco, CA 94107</p>
                            <p class="mb-3">United States</p>
                            <p class="mb-1"><span class="detail-label">Email:</span> john.doe@example.com</p>
                            <p class="mb-0"><span class="detail-label">Phone:</span> (123) 456-7890</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="invoice-details">
                            <div class="row">
                                <div class="col-6">
                                    <p class="mb-2"><span class="detail-label">Invoice Date:</span></p>
                                    <p class="mb-2"><span class="detail-label">Due Date:</span></p>
                                    <p class="mb-0"><span class="detail-label">Payment Method:</span></p>
                                </div>
                                <div class="col-6 text-end">
                                    <p class="mb-2">June 15, 2023</p>
                                    <p class="mb-2">June 15, 2023</p>
                                    <div class="payment-method justify-content-end">
                                        <span>Credit Card</span>
                                        <i class="fab fa-cc-visa payment-icon"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Products Table -->
                <h5 class="mt-5 mb-3">Order Details</h5>
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th class="text-end">Price</th>
                                <th class="text-end">Qty</th>
                                <th class="text-end">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr class="product-row">
                                <td>
                                    <div class="d-flex align-items-center">
                                        <img src="https://images.unsplash.com/photo-1629131726692-1accd0c53ce0?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=100&q=80"
                                             alt="RTX 4090"
                                             class="product-img me-3">
                                        <div>
                                            <p class="mb-0">NVIDIA GeForce RTX 4090</p>
                                            <small class="text-muted">SKU: GPU-NV-4090</small>
                                        </div>
                                    </div>
                                </td>
                                <td class="text-end">$1,599.00</td>
                                <td class="text-end">1</td>
                                <td class="text-end">$1,599.00</td>
                            </tr>
                            <tr class="product-row">
                                <td>
                                    <div class="d-flex align-items-center">
                                        <img src="https://images.unsplash.com/photo-1593642632823-8f785ba67e45?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=100&q=80"
                                             alt="Gaming Laptop"
                                             class="product-img me-3">
                                        <div>
                                            <p class="mb-0">Dell G15 Gaming Laptop</p>
                                            <small class="text-muted">SKU: LAP-DEL-G15</small>
                                        </div>
                                    </div>
                                </td>
                                <td class="text-end">$899.99</td>
                                <td class="text-end">1</td>
                                <td class="text-end">$899.99</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Totals -->
                <div class="row justify-content-end">
                    <div class="col-md-6">
                        <div class="total-section">
                            <div class="total-row">
                                <span>Subtotal:</span>
                                <span>$2,498.99</span>
                            </div>
                            <div class="total-row">
                                <span>Shipping:</span>
                                <span>$25.00</span>
                            </div>
                            <div class="total-row">
                                <span>Tax (8.5%):</span>
                                <span>$212.41</span>
                            </div>
                            <div class="total-row">
                                <span>Discount (CODE: TECH10):</span>
                                <span>-$250.00</span>
                            </div>
                            <div class="total-row">
                                <span>Total:</span>
                                <span>$2,486.40</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Payment QR Code (optional) -->
                <div class="text-center no-print">
                    <p class="mb-0">Thank you for your payment!</p>
                    <div class="qr-code">
                        <i class="fas fa-qrcode"></i>
                    </div>
                    <small class="text-muted">Scan QR code for payment confirmation</small>
                </div>

                <!-- Order Timeline -->
                <h5 class="mt-5 mb-3">Order Status</h5>
                <div class="timeline">
                    <div class="timeline-item">
                        <div class="timeline-dot"></div>
                        <div class="timeline-date">June 15, 2023 - 10:30 AM</div>
                        <div class="timeline-content">
                            <p class="mb-0">Payment received</p>
                        </div>
                    </div>
                    <div class="timeline-item">
                        <div class="timeline-dot"></div>
                        <div class="timeline-date">June 15, 2023 - 2:15 PM</div>
                        <div class="timeline-content">
                            <p class="mb-0">Order processed and shipped</p>
                            <small class="text-muted">Tracking #: SH123456789</small>
                        </div>
                    </div>
                    <div class="timeline-item">
                        <div class="timeline-dot"></div>
                        <div class="timeline-date">June 17, 2023 - 11:45 AM</div>
                        <div class="timeline-content">
                            <p class="mb-0">Out for delivery</p>
                        </div>
                    </div>
                    <div class="timeline-item">
                        <div class="timeline-dot"></div>
                        <div class="timeline-date">June 17, 2023 - 3:20 PM</div>
                        <div class="timeline-content">
                            <p class="mb-0">Delivered</p>
                        </div>
                    </div>
                </div>

                <!-- Notes -->
                <div class="alert alert-light mt-4">
                    <h6><i class="fas fa-info-circle me-2"></i> Notes</h6>
                    <p class="mb-0">Thank you for shopping with TechZone! This invoice serves as your receipt. If you have any questions about your order, please contact our support team at support@techzone.com or call (123) 456-7890.</p>
                </div>

                <!-- Action Buttons -->
                <div class="action-buttons no-print">
                    <button class="btn btn-primary" onclick="window.print()">
                        <i class="fas fa-print me-2"></i> Print Invoice
                    </button>
                    <button class="btn btn-outline-primary">
                        <i class="fas fa-download me-2"></i> Download PDF
                    </button>
                    <button class="btn btn-outline-secondary">
                        <i class="fas fa-envelope me-2"></i> Email Invoice
                    </button>
                    <a href="{{url('/shop')}}" class="btn btn-success">
                        <i class="fas fa-shopping-cart me-2"></i> Continue Shopping
                    </a>
                </div>
            </div>
        </div>
    </div>


    <script>
        // Generate PDF functionality (would be implemented with a PDF library in a real application)
        document.querySelector('.btn-outline-primary').addEventListener('click', function() {
            alert('PDF download would be generated here in a live implementation');
        });

        // Email invoice functionality
        document.querySelector('.btn-outline-secondary').addEventListener('click', function() {
            alert('Invoice would be emailed here in a live implementation');
        });
    </script>
@endsection
