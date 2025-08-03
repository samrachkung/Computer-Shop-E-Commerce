@extends('frontend.layout.master')
@section('title', 'Shopping Cart')
@section('content')

    <!-- Main Content -->
    <main class="container my-5">
        <div class="row">
            <div class="col-md-8">
                <div class="card mb-4">
                    <div class="card-header bg-dark text-white">
                        <h4 class="mb-0">Your Shopping Cart</h4>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table" id="cartTable">
                                <thead>
                                    <tr>
                                        <th scope="col">Product</th>
                                        <th scope="col">Price</th>
                                        <th scope="col">Quantity</th>
                                        <th scope="col">Total</th>
                                        <th scope="col"></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <!-- Static Demo Cart Items -->
                                    <tr>
                                        <td class="align-middle">
                                            <div class="d-flex align-items-center">
                                                <img src="data:image/jpeg;base64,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L8TzrB1HMbOa4XaNDmm4PrU9zaBN7i+sd/6pmR/WO+C+hhlC4f4A+6b1r38o3cgPux1p3Nvnm0f1jvgvRmfWv9YX0Kco3cgPux1qk5ROP+APum9adzb59D2/XP8Agqt9b9c/4KduFO2e8UcoLyC6zG2JAAHwAXvCzuSTewE7m0E7+Prn+sL0VNv28nrCnQ4s7ks3sBecLHks3shRoQg3EHDVUS+tqvDGpQCOyprOBaRdti0ixB0KaDizuSzeyF5wu7k03shNCBt5h8N3wV6GZsfcTPb0EKcDijuTy+yrbq9x/YSeymk1vas7rOkO1OLyvjfE6qlcxw0sJbmutpA9YC+q8iB/d+H+RUvyWqMH1D3X/NPv0aVjStmP0ZQPSAURSI+E2va87tO/ynNFAT6eXX+cG3W9StkS4yNdKGyBm9QxAvBbnuZnFxaDrHbAX5k0xdOiIgIiINVNkzQPe6V9DRulebvkdTwukeeMuLble02TlDFIJoqKkjmb3MrIIWSN2aHBtwtoiAiIgIiICIiAiIgIiICIiAiIgIiICIiAiIg11fgFHUvEtRSUs0gGaJJYYpHhvEHOBNtKsHJTDrtd2BRXaQWnsaC7SNRBzdBW4RB4AvURAREQEREBERAREQEREBERAREQEREBERAREQEREBERAREQEREBERAREQEREBERAREQEREBERAREQEREBERAREQEREBERAREQEREBERAREQEREBERAREQEREBERAREQEREBERAREQEREBERAREQEREBERAREQf/2Q=="
                                                    alt="MacBook Pro" class="img-thumbnail me-3" style="width: 80px;">
                                                <div>
                                                    <h6 class="mb-0">MacBook Pro 14" M1 Pro</h6>
                                                    <small class="text-muted">SKU: 1001</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="align-middle">$1999.00</td>
                                        <td class="align-middle">
                                            <div class="input-group" style="width: 120px;">
                                                <button class="btn btn-outline-secondary" type="button">-</button>
                                                <input type="number" class="form-control text-center" value="1"
                                                    min="1">
                                                <button class="btn btn-outline-secondary" type="button">+</button>
                                            </div>
                                        </td>
                                        <td class="align-middle">$1999.00</td>
                                        <td class="align-middle">
                                            <button class="btn btn-sm btn-outline-danger">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="align-middle">
                                            <div class="d-flex align-items-center">
                                                <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRRr4OBm9SqnNQb0JvR6zgkIq8IWBKYSdSo4w&s" alt="Dell XPS 13" class="img-thumbnail me-3"
                                                    style="width: 80px;">
                                                <div>
                                                    <h6 class="mb-0">Dell XPS 13</h6>
                                                    <small class="text-muted">SKU: 1002</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="align-middle">$999.99</td>
                                        <td class="align-middle">
                                            <div class="input-group" style="width: 120px;">
                                                <button class="btn btn-outline-secondary" type="button">-</button>
                                                <input type="number" class="form-control text-center" value="2"
                                                    min="1">
                                                <button class="btn btn-outline-secondary" type="button">+</button>
                                            </div>
                                        </td>
                                        <td class="align-middle">$1999.98</td>
                                        <td class="align-middle">
                                            <button class="btn btn-sm btn-outline-danger">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="align-middle">
                                            <div class="d-flex align-items-center">
                                                <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcS9f8fAp6JDsU64s0qnzw7txmo_tGZfUn9KTg&s" alt="HP Spectre x360" class="img-thumbnail me-3"
                                                    style="width: 80px;">
                                                <div>
                                                    <h6 class="mb-0">HP Spectre x360</h6>
                                                    <small class="text-muted">SKU: 1003</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="align-middle">$1299.99</td>
                                        <td class="align-middle">
                                            <div class="input-group" style="width: 120px;">
                                                <button class="btn btn-outline-secondary" type="button">-</button>
                                                <input type="number" class="form-control text-center" value="1"
                                                    min="1">
                                                <button class="btn btn-outline-secondary" type="button">+</button>
                                            </div>
                                        </td>
                                        <td class="align-middle">$1299.99</td>
                                        <td class="align-middle">
                                            <button class="btn btn-sm btn-outline-danger">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="align-middle">
                                            <div class="d-flex align-items-center">
                                                <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRhwHNUD_ttLNqs-2tZnNkSF1q9W5zYDmyUyQ&s" alt="Lenovo ThinkPad X1" class="img-thumbnail me-3"
                                                    style="width: 80px;">
                                                <div>
                                                    <h6 class="mb-0">Lenovo ThinkPad X1 Carbon</h6>
                                                    <small class="text-muted">SKU: 1004</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="align-middle">$1499.99</td>
                                        <td class="align-middle">
                                            <div class="input-group" style="width: 120px;">
                                                <button class="btn btn-outline-secondary" type="button">-</button>
                                                <input type="number" class="form-control text-center" value="1"
                                                    min="1">
                                                <button class="btn btn-outline-secondary" type="button">+</button>
                                            </div>
                                        </td>
                                        <td class="align-middle">$1499.99</td>
                                        <td class="align-middle">
                                            <button class="btn btn-sm btn-outline-danger">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <div class="d-flex justify-content-between mt-4">
                            <a href="{{url('/shop')}}" class="btn btn-outline-primary">
                                <i class="fas fa-arrow-left"></i> Continue Shopping
                            </a>
                            <button class="btn btn-danger" id="clearCartBtn">
                                <i class="fas fa-trash-alt"></i> Clear Cart
                            </button>
                        </div>
                    </div>
                </div>

                <div class="card mb-4">
                    <div class="card-header bg-light">
                        <h5 class="mb-0">Shipping Options</h5>
                    </div>
                    <div class="card-body">
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="radio" name="shipping" id="freeShipping" checked>
                            <label class="form-check-label" for="freeShipping">
                                <strong>Standard Shipping</strong> - Free (3-5 business days)
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="shipping" id="expressShipping">
                            <label class="form-check-label" for="expressShipping">
                                <strong>Express Shipping</strong> - $9.99 (1-2 business days)
                            </label>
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
                        <div class="d-flex justify-content-between mb-2">
                            <span>Subtotal:</span>
                            <span id="subtotal">$6798.96</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Shipping:</span>
                            <span id="shippingCost">FREE</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Tax:</span>
                            <span id="tax">$543.92</span>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between fw-bold">
                            <span>Total:</span>
                            <span id="total">$7342.88</span>
                        </div>
                        <a href="{{ url('checkout') }}" class="btn btn-primary w-100 mt-3" id="checkoutBtn">
                            Proceed to Checkout
                        </a>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header bg-light">
                        <h5 class="mb-0">Promo Code</h5>
                    </div>
                    <div class="card-body">
                        <div class="input-group mb-3">
                            <input type="text" class="form-control" placeholder="Enter promo code" id="promoCode">
                            <button class="btn btn-outline-secondary" type="button" id="applyPromoBtn">Apply</button>
                        </div>
                        <div id="promoMessage" class="small text-success d-none"></div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Simplified JavaScript for Demo -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Demo functionality for promo code
            document.getElementById('applyPromoBtn').addEventListener('click', function() {
                const promoCode = document.getElementById('promoCode').value.trim();
                const promoMessage = document.getElementById('promoMessage');

                if (promoCode === 'DEMO10') {
                    promoMessage.textContent = '10% discount would be applied in a real implementation!';
                    promoMessage.classList.remove('d-none');
                    promoMessage.classList.remove('text-danger');
                    promoMessage.classList.add('text-success');
                } else if (promoCode) {
                    promoMessage.textContent = 'Invalid promo code (DEMO10 for demo)';
                    promoMessage.classList.remove('d-none');
                    promoMessage.classList.remove('text-success');
                    promoMessage.classList.add('text-danger');
                }
            });

            // Clear cart button - just shows alert for demo
            document.getElementById('clearCartBtn').addEventListener('click', function() {
                alert('This would clear the cart in a real implementation');
            });
        });
    </script>
@endsection
