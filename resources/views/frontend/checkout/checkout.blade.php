@extends('frontend.layout.master')
@section('title', 'Checkout')
@section('content')
    <!-- Main Content -->
    <main class="container my-5">
        <div class="row">
            <div class="col-md-8">
                <div class="card mb-4">
                    <div class="card-header bg-dark text-white">
                        <h4 class="mb-0">Checkout</h4>
                    </div>
                    <div class="card-body">
                        <!-- Checkout Steps -->
                        <ul class="nav nav-pills mb-4" id="checkoutSteps" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="shipping-tab" data-bs-toggle="pill" data-bs-target="#shipping" type="button">Shipping</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="payment-tab" data-bs-toggle="pill" data-bs-target="#payment" type="button">Payment</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="review-tab" data-bs-toggle="pill" data-bs-target="#review" type="button">Review</button>
                            </li>
                        </ul>

                        <div class="tab-content" id="checkoutStepsContent">
                            <!-- Shipping Information -->
                            <div class="tab-pane fade show active" id="shipping" role="tabpanel">
                                <h5 class="mb-3">Shipping Information</h5>
                                <form id="shippingForm">
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <label for="firstName" class="form-label">First Name</label>
                                            <input type="text" class="form-control" id="firstName" required>
                                        </div>
                                        <div class="col-md-6">
                                            <label for="lastName" class="form-label">Last Name</label>
                                            <input type="text" class="form-control" id="lastName" required>
                                        </div>
                                        <div class="col-12">
                                            <label for="email" class="form-label">Email</label>
                                            <input type="email" class="form-control" id="email" required>
                                        </div>
                                        <div class="col-12">
                                            <label for="address" class="form-label">Address</label>
                                            <input type="text" class="form-control" id="address" placeholder="1234 Main St" required>
                                        </div>
                                        <div class="col-12">
                                            <label for="address2" class="form-label">Address 2 <span class="text-muted">(Optional)</span></label>
                                            <input type="text" class="form-control" id="address2" placeholder="Apartment or suite">
                                        </div>
                                        <div class="col-md-5">
                                            <label for="country" class="form-label">Country</label>
                                            <select class="form-select" id="country" required>
                                                <option value="">Choose...</option>
                                                <option>United States</option>
                                                <option>Canada</option>
                                                <option>United Kingdom</option>
                                            </select>
                                        </div>
                                        <div class="col-md-4">
                                            <label for="state" class="form-label">State</label>
                                            <select class="form-select" id="state" required>
                                                <option value="">Choose...</option>
                                                <option>California</option>
                                                <option>New York</option>
                                                <option>Texas</option>
                                            </select>
                                        </div>
                                        <div class="col-md-3">
                                            <label for="zip" class="form-label">Zip</label>
                                            <input type="text" class="form-control" id="zip" required>
                                        </div>
                                    </div>

                                    <hr class="my-4">

                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input" id="same-address">
                                        <label class="form-check-label" for="same-address">Shipping address is the same as my billing address</label>
                                    </div>

                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input" id="save-info">
                                        <label class="form-check-label" for="save-info">Save this information for next time</label>
                                    </div>

                                    <hr class="my-4">

                                    <div class="d-flex justify-content-between">
                                        <a href="cart.html" class="btn btn-outline-secondary">Back to Cart</a>
                                        {{-- <button type="button" class="btn btn-primary" onclick="nextStep('payment')">Continue to Payment</button> --}}
                                        <a  class="btn btn-primary" href="{{'invoice'}}">Continue to Payment</a>
                                    </div>
                                </form>
                            </div>

                            <!-- Payment Information -->
                            <div class="tab-pane fade" id="payment" role="tabpanel">
                                <h5 class="mb-3">Payment Information</h5>
                                <form id="paymentForm">
                                    <div class="row g-3">
                                        <div class="col-12">
                                            <label for="cardName" class="form-label">Name on Card</label>
                                            <input type="text" class="form-control" id="cardName" required>
                                            <small class="text-muted">Full name as displayed on card</small>
                                        </div>
                                        <div class="col-12">
                                            <label for="cardNumber" class="form-label">Credit card number</label>
                                            <input type="text" class="form-control" id="cardNumber" required>
                                        </div>
                                        <div class="col-md-4">
                                            <label for="cardExpiration" class="form-label">Expiration</label>
                                            <input type="text" class="form-control" id="cardExpiration" placeholder="MM/YY" required>
                                        </div>
                                        <div class="col-md-4">
                                            <label for="cardCVV" class="form-label">CVV</label>
                                            <input type="text" class="form-control" id="cardCVV" required>
                                        </div>
                                    </div>

                                    <hr class="my-4">

                                    <div class="d-flex justify-content-between">
                                        <button type="button" class="btn btn-outline-secondary" onclick="prevStep('shipping')">Back to Shipping</button>
                                        <button type="button" class="btn btn-primary" onclick="nextStep('review')">Review Order</button>
                                    </div>
                                </form>
                            </div>

                            <!-- Review Order -->
                            <div class="tab-pane fade" id="review" role="tabpanel">
                                <h5 class="mb-3">Review Your Order</h5>

                                <div class="card mb-4">
                                    <div class="card-header bg-light">
                                        <h6 class="mb-0">Shipping Information</h6>
                                    </div>
                                    <div class="card-body" id="reviewShipping">
                                        <!-- Shipping info will be populated here -->
                                    </div>
                                </div>

                                <div class="card mb-4">
                                    <div class="card-header bg-light">
                                        <h6 class="mb-0">Payment Method</h6>
                                    </div>
                                    <div class="card-body" id="reviewPayment">
                                        <!-- Payment info will be populated here -->
                                    </div>
                                </div>

                                <div class="card mb-4">
                                    <div class="card-header bg-light">
                                        <h6 class="mb-0">Order Summary</h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="table-responsive">
                                            <table class="table">
                                                <thead>
                                                    <tr>
                                                        <th>Product</th>
                                                        <th>Quantity</th>
                                                        <th>Price</th>
                                                        <th>Total</th>
                                                    </tr>
                                                </thead>
                                                <tbody id="reviewItems">
                                                    <!-- Order items will be populated here -->
                                                </tbody>
                                            </table>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6 offset-md-6">
                                                <div class="d-flex justify-content-between mb-2">
                                                    <span>Subtotal:</span>
                                                    <span id="reviewSubtotal">$0.00</span>
                                                </div>
                                                <div class="d-flex justify-content-between mb-2">
                                                    <span>Shipping:</span>
                                                    <span id="reviewShippingCost">$0.00</span>
                                                </div>
                                                <div class="d-flex justify-content-between mb-2">
                                                    <span>Tax:</span>
                                                    <span id="reviewTax">$0.00</span>
                                                </div>
                                                <hr>
                                                <div class="d-flex justify-content-between fw-bold">
                                                    <span>Total:</span>
                                                    <span id="reviewTotal">$0.00</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="d-flex justify-content-between">
                                    <button type="button" class="btn btn-outline-secondary" onclick="prevStep('payment')">Back to Payment</button>
                                    <button type="button" class="btn btn-success" onclick="placeOrder()">Place Order</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card mb-4">
                    <div class="card-header bg-dark text-white">
                        <h5 class="mb-0">Order Summary</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <tbody id="orderSummaryItems">
                                    <!-- Order summary items will be populated here -->
                                </tbody>
                            </table>
                        </div>

                        <div class="d-flex justify-content-between mb-2">
                            <span>Subtotal:</span>
                            <span id="orderSubtotal">$0.00</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Shipping:</span>
                            <span id="orderShippingCost">$0.00</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Tax:</span>
                            <span id="orderTax">$0.00</span>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between fw-bold">
                            <span>Total:</span>
                            <span id="orderTotal">$0.00</span>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header bg-light">
                        <h5 class="mb-0">Need Help?</h5>
                    </div>
                    <div class="card-body">
                        <p>If you have any questions about your order, please contact our customer service team.</p>
                        <p><i class="fas fa-phone me-2"></i> (123) 456-7890</p>
                        <p><i class="fas fa-envelope me-2"></i> support@techzone.com</p>
                    </div>
                </div>
            </div>
        </div>
    </main>



    <!-- Bootstrap JS -->
    <!-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script> -->
    <!-- Custom JS -->
    <!-- <script>
        // Initialize checkout page
        document.addEventListener('DOMContentLoaded', function() {
            // Load cart from localStorage
            const cart = JSON.parse(localStorage.getItem('cart')) || [];

            // If cart is empty, redirect to cart page
            if (cart.length === 0) {
                window.location.href = 'cart.html';
            }

            // Render order summary
            renderOrderSummary(cart);

            // Update cart count
            updateCartCount();
        });

        // Function to render order summary
        function renderOrderSummary(cart) {
            const orderSummaryItems = document.getElementById('orderSummaryItems');
            orderSummaryItems.innerHTML = '';

            cart.forEach(item => {
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td>${item.name} x ${item.quantity}</td>
                    <td class="text-end">$${(item.price * item.quantity).toFixed(2)}</td>
                `;
                orderSummaryItems.appendChild(row);
            });

            // Calculate totals
            const subtotal = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
            const shippingCost = 0; // Default to free shipping
            const tax = subtotal * 0.08; // Assuming 8% tax
            const total = subtotal + shippingCost + tax;

            // Update totals
            document.getElementById('orderSubtotal').textContent = `$${subtotal.toFixed(2)}`;
            document.getElementById('orderShippingCost').textContent = shippingCost ? `$${shippingCost.toFixed(2)}` : 'FREE';
            document.getElementById('orderTax').textContent = `$${tax.toFixed(2)}`;
            document.getElementById('orderTotal').textContent = `$${total.toFixed(2)}`;

            // Also update review section totals
            document.getElementById('reviewSubtotal').textContent = `$${subtotal.toFixed(2)}`;
            document.getElementById('reviewShippingCost').textContent = shippingCost ? `$${shippingCost.toFixed(2)}` : 'FREE';
            document.getElementById('reviewTax').textContent = `$${tax.toFixed(2)}`;
            document.getElementById('reviewTotal').textContent = `$${total.toFixed(2)}`;

            // Render review items
            const reviewItems = document.getElementById('reviewItems');
            reviewItems.innerHTML = '';

            cart.forEach(item => {
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td>${item.name}</td>
                    <td>${item.quantity}</td>
                    <td>$${item.price.toFixed(2)}</td>
                    <td>$${(item.price * item.quantity).toFixed(2)}</td>
                `;
                reviewItems.appendChild(row);
            });
        }

        // Function to navigate between checkout steps
        function nextStep(step) {
            // Validate current step before proceeding
            if (step === 'payment') {
                const shippingForm = document.getElementById('shippingForm');
                if (!shippingForm.checkValidity()) {
                    shippingForm.reportValidity();
                    return;
                }
            } else if (step === 'review') {
                const paymentForm = document.getElementById('paymentForm');
                if (!paymentForm.checkValidity()) {
                    paymentForm.reportValidity();
                    return;
                }

                // Populate review sections
                document.getElementById('reviewShipping').innerHTML = `
                    <p><strong>${document.getElementById('firstName').value} ${document.getElementById('lastName').value}</strong></p>
                    <p>${document.getElementById('address').value}</p>
                    <p>${document.getElementById('address2').value ? document.getElementById('address2').value + '<br>' : ''}
                    ${document.getElementById('state').value}, ${document.getElementById('zip').value}</p>
                    <p>${document.getElementById('country').value}</p>
                    <p>${document.getElementById('email').value}</p>
                `;

                document.getElementById('reviewPayment').innerHTML = `
                    <p><strong>Payment Method:</strong> Credit Card</p>
                    <p>Card ending in ${document.getElementById('cardNumber').value.slice(-4)}</p>
                    <p>Expires ${document.getElementById('cardExpiration').value}</p>
                `;
            }

            // Show the next step
            const tab = new bootstrap.Tab(document.getElementById(`${step}-tab`));
            tab.show();
        }

        function prevStep(step) {
            const tab = new bootstrap.Tab(document.getElementById(`${step}-tab`));
            tab.show();
        }

        // Function to place order
        function placeOrder() {
            // In a real application, you would send this data to your backend
            const order = {
                shipping: {
                    firstName: document.getElementById('firstName').value,
                    lastName: document.getElementById('lastName').value,
                    email: document.getElementById('email').value,
                    address: document.getElementById('address').value,
                    address2: document.getElementById('address2').value,
                    country: document.getElementById('country').value,
                    state: document.getElementById('state').value,
                    zip: document.getElementById('zip').value
                },
                payment: {
                    cardName: document.getElementById('cardName').value,
                    cardNumber: document.getElementById('cardNumber').value,
                    cardExpiration: document.getElementById('cardExpiration').value,
                    cardCVV: document.getElementById('cardCVV').value
                },
                items: JSON.parse(localStorage.getItem('cart')) || [],
                date: new Date().toISOString(),
                orderId: Math.floor(Math.random() * 1000000)
            };

            // Save order to localStorage (simulating backend storage)
            localStorage.setItem('currentOrder', JSON.stringify(order));

            // Clear the cart
            localStorage.removeItem('cart');

            // Redirect to invoice page
            window.location.href = `invoice.html?orderId=${order.orderId}`;
        }

        // Function to update cart count in navbar
        function updateCartCount() {
            const cart = JSON.parse(localStorage.getItem('cart')) || [];
            const count = cart.reduce((total, item) => total + item.quantity, 0);
            document.querySelectorAll('.cart-count').forEach(el => {
                el.textContent = count;
            });
        }
    </script> -->
@endsection
