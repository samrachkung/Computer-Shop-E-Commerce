@extends('frontend.layout.master')
@section('title', 'User Profile')
@section('content')
    <style>
        .profile-header {
            background: linear-gradient(135deg, #6e8efb, #a777e3);
            color: white;
            border-radius: 10px;
        }

        .nav-pills .nav-link.active {
            background-color: #6e8efb;
        }

        .order-card {
            transition: transform 0.3s ease;
            border-left: 4px solid #6e8efb;
        }

        .order-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        }

        .profile-pic {
            width: 150px;
            height: 150px;
            object-fit: cover;
            border: 5px solid white;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .stats-card {
            border-radius: 10px;
            transition: all 0.3s ease;
        }

        .stats-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        }
    </style>

    <!-- Profile Header -->
    <section class="py-5">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="profile-header p-4 d-flex flex-column flex-md-row align-items-center">
                        <div class="text-center mb-3 mb-md-0 me-md-4">
                            <img src="https://images.unsplash.com/photo-1633332755192-727a05c4013d?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=500&q=80"
                                alt="Profile Picture" class="profile-pic rounded-circle mb-2">
                            <button class="btn btn-sm btn-light">Change Photo</button>
                        </div>
                        <div class="text-center text-md-start">
                            <h2 class="mb-1">Sam Rach</h2>
                            <p class="mb-2"><i class="fas fa-envelope me-2"></i> samrach@gmail.com</p>
                            <p class="mb-2"><i class="fas fa-phone me-2"></i> (123) 456-7890</p>
                            <p class="mb-0"><i class="fas fa-map-marker-alt me-2"></i> Phnom Penh</p>
                        </div>
                        <div class="ms-md-auto mt-3 mt-md-0">
                            <button class="btn btn-light me-2" id="editProfileBtn">
                                <i class="fas fa-edit me-1"></i> Edit Profile
                            </button>
                            <button class="btn btn-outline-light">
                                <i class="fas fa-sign-out-alt me-1"></i> Logout
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Main Content -->
    <main class="container mb-5">
        <div class="row">
            <!-- Sidebar Navigation -->
            <div class="col-md-3 mb-4">
                <div class="card">
                    <div class="card-body">
                        <ul class="nav nav-pills flex-column" id="profileTabs" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link active" id="overview-tab" data-bs-toggle="pill" href="#overview">
                                    <i class="fas fa-chart-line me-2"></i> Overview
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="orders-tab" data-bs-toggle="pill" href="#orders">
                                    <i class="fas fa-shopping-bag me-2"></i> My Orders
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="addresses-tab" data-bs-toggle="pill" href="#addresses">
                                    <i class="fas fa-map-marker-alt me-2"></i> Addresses
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="wishlist-tab" data-bs-toggle="pill" href="#wishlist">
                                    <i class="fas fa-heart me-2"></i> Wishlist
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="settings-tab" data-bs-toggle="pill" href="#settings">
                                    <i class="fas fa-cog me-2"></i> Account Settings
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Tab Content -->
            <div class="col-md-9">
                <div class="tab-content" id="profileTabsContent">
                    <!-- Overview Tab -->
                    <div class="tab-pane fade show active" id="overview" role="tabpanel">
                        <div class="card mb-4">
                            <div class="card-header bg-white">
                                <h5 class="mb-0">Account Overview</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-4 mb-3">
                                        <div class="stats-card bg-primary text-white p-3 text-center">
                                            <h3 class="mb-0">12</h3>
                                            <p class="mb-0">Total Orders</p>
                                        </div>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <div class="stats-card bg-success text-white p-3 text-center">
                                            <h3 class="mb-0">$2,450.75</h3>
                                            <p class="mb-0">Total Spent</p>
                                        </div>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <div class="stats-card bg-warning text-white p-3 text-center">
                                            <h3 class="mb-0">5</h3>
                                            <p class="mb-0">Wishlist Items</p>
                                        </div>
                                    </div>
                                </div>

                                <h5 class="mt-4">Recent Activity</h5>
                                <div class="list-group">
                                    <div class="list-group-item">
                                        <div class="d-flex justify-content-between">
                                            <span><i class="fas fa-shopping-bag me-2 text-primary"></i> Order #TECH1254
                                                shipped</span>
                                            <small class="text-muted">2 hours ago</small>
                                        </div>
                                    </div>
                                    <div class="list-group-item">
                                        <div class="d-flex justify-content-between">
                                            <span><i class="fas fa-heart me-2 text-danger"></i> Added MacBook Pro to
                                                wishlist</span>
                                            <small class="text-muted">1 day ago</small>
                                        </div>
                                    </div>
                                    <div class="list-group-item">
                                        <div class="d-flex justify-content-between">
                                            <span><i class="fas fa-star me-2 text-warning"></i> Left a review for RTX
                                                4090</span>
                                            <small class="text-muted">3 days ago</small>
                                        </div>
                                    </div>
                                    <div class="list-group-item">
                                        <div class="d-flex justify-content-between">
                                            <span><i class="fas fa-map-marker-alt me-2 text-info"></i> Updated shipping
                                                address</span>
                                            <small class="text-muted">1 week ago</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card">
                            <div class="card-header bg-white">
                                <h5 class="mb-0">Recently Viewed Laptops</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-6 col-md-3 mb-3">
                                        <div class="product-thumb">
                                            <img src="https://i5.walmartimages.com/seo/Apple-MacBook-Pro-14-inch-Apple-M1-Pro-chip-with-8-core-CPU-and-14-core-GPU-16GB-RAM-512GB-SSD-Space-Gray-New-Open-Box_0c58794a-1339-43fe-bb2d-998d6400d9a3.b31e77570774d20505e055d600da2dd6.jpeg" alt="MacBook Pro 14\" M1 Pro" class="img-fluid rounded">
                                            <p class="mt-2 mb-0 small">MacBook Pro 14" M1 Pro</p>
                                            <p class="text-primary small mb-0">$1,999.00</p>
                                        </div>
                                    </div>
                                    <div class="col-6 col-md-3 mb-3">
                                        <div class="product-thumb">
                                            <img src="https://www.beckie-khmer.com/storage/products/nYlqBXGS6IEkOmBuWzxPcCnPBS19e8GUqHIgQuGz.jpeg" alt="Dell XPS 13" class="img-fluid rounded">
                                            <p class="mt-2 mb-0 small">Dell XPS 13</p>
                                            <p class="text-primary small mb-0">$999.99</p>
                                        </div>
                                    </div>
                                    <div class="col-6 col-md-3 mb-3">
                                        <div class="product-thumb">
                                            <img src="https://www.dxomark.com/wp-content/uploads/medias/post-151134/HP-Spectre-x360_2023_featured-image-packshot-review.jpg" alt="HP Spectre x360" class="img-fluid rounded">
                                            <p class="mt-2 mb-0 small">HP Spectre x360</p>
                                            <p class="text-primary small mb-0">$1,299.99</p>
                                        </div>
                                    </div>
                                    <div class="col-6 col-md-3 mb-3">
                                        <div class="product-thumb">
                                            <img src="https://webobjects2.cdw.com/is/image/CDW/7885644?$product_search_result$" alt="Lenovo ThinkPad X1 Carbon"
                                                class="img-fluid rounded">
                                            <p class="mt-2 mb-0 small">Lenovo ThinkPad X1 Carbon</p>
                                            <p class="text-primary small mb-0">$1,499.99</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Orders Tab -->
                    <div class="tab-pane fade" id="orders" role="tabpanel">
                        <div class="card">
                            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                                <h5 class="mb-0">My Orders</h5>
                                <button class="btn btn-sm btn-primary">
                                    <i class="fas fa-file-invoice me-1"></i> Order History
                                </button>
                            </div>
                            <div class="card-body">
                                <div class="order-card mb-3 p-3 rounded">
                                    <div class="d-flex flex-column flex-md-row justify-content-between mb-2">
                                        <div>
                                            <h6 class="mb-1">Order #TECH1254</h6>
                                            <small class="text-muted">Placed on June 15, 2023</small>
                                        </div>
                                        <div class="mt-2 mt-md-0">
                                            <span class="badge bg-success">Delivered</span>
                                            <span class="ms-2 fw-bold">$1,599.00</span>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-8">
                                            <div class="d-flex mb-2">
                                                <img src="https://www.gamingstorekh.com/Content/Upload/Item/ec1a1c48-4a1a-4625-831e-5da2e6abc803.png"
                                                    alt="RTX 4090" class="img-thumbnail me-2"
                                                    style="width: 60px; height: 60px; object-fit: cover;">
                                                <div>
                                                    <p class="mb-0">NVIDIA GeForce RTX 4090</p>
                                                    <small class="text-muted">Qty: 1</small>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4 text-md-end mt-2 mt-md-0">
                                            <button class="btn btn-sm btn-outline-primary me-1" data-bs-toggle="modal"
                                                data-bs-target="#orderModalTECH1254">
                                                <i class="fas fa-eye"></i> View
                                            </button>
                                            <button class="btn btn-sm btn-outline-secondary">
                                                <i class="fas fa-redo"></i> Reorder
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <div class="order-card mb-3 p-3 rounded">
                                    <div class="d-flex flex-column flex-md-row justify-content-between mb-2">
                                        <div>
                                            <h6 class="mb-1">Order #TECH1198</h6>
                                            <small class="text-muted">Placed on May 28, 2023</small>
                                        </div>
                                        <div class="mt-2 mt-md-0">
                                            <span class="badge bg-success">Delivered</span>
                                            <span class="ms-2 fw-bold">$899.99</span>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-8">
                                            <div class="d-flex mb-2">
                                                <img src="https://i.dell.com/is/image/DellContent/content/dam/ss2/product-images/dell-client-products/notebooks/g-series/g15-5530/media-gallery/gray/non-touch/4-zone-rgb-kb/notebook-laptop-g15-5530-gray-gallery-1.psd?fmt=pjpg&pscan=auto&scl=1&wid=4280&hei=3108&qlt=100,1&resMode=sharp2&size=4280,3108&chrss=full&imwidth=5000"
                                                    alt="Gaming Laptop" class="img-thumbnail me-2"
                                                    style="width: 60px; height: 60px; object-fit: cover;">
                                                <div>
                                                    <p class="mb-0">Dell G15 Gaming Laptop</p>
                                                    <small class="text-muted">Qty: 1</small>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4 text-md-end mt-2 mt-md-0">
                                            <button class="btn btn-sm btn-outline-primary me-1" data-bs-toggle="modal"
                                                data-bs-target="#orderModalTECH1198">
                                                <i class="fas fa-eye"></i> View
                                            </button>
                                            <button class="btn btn-sm btn-outline-secondary">
                                                <i class="fas fa-redo"></i> Reorder
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <div class="order-card mb-3 p-3 rounded">
                                    <div class="d-flex flex-column flex-md-row justify-content-between mb-2">
                                        <div>
                                            <h6 class="mb-1">Order #TECH1123</h6>
                                            <small class="text-muted">Placed on April 10, 2023</small>
                                        </div>
                                        <div class="mt-2 mt-md-0">
                                            <span class="badge bg-warning text-dark">Processing</span>
                                            <span class="ms-2 fw-bold">$262.49</span>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-8">
                                            <div class="d-flex mb-2">
                                                <img src="https://i5.walmartimages.com/seo/Sony-WH-1000XM4-Wireless-Noise-Canceling-Over-the-Ear-Headphones-with-Google-Assistant-Black_0dfeda7b-df98-488a-a190-67b54d2fb40d.2bc50af0f21a464edd51076af3c85e92.jpeg"
                                                    alt="Headphones" class="img-thumbnail me-2"
                                                    style="width: 60px; height: 60px; object-fit: cover;">
                                                <div>
                                                    <p class="mb-0">Sony WH-1000XM4 Headphones</p>
                                                    <small class="text-muted">Qty: 1</small>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4 text-md-end mt-2 mt-md-0">
                                            <button class="btn btn-sm btn-outline-primary me-1" data-bs-toggle="modal"
                                                data-bs-target="#orderModalTECH1123">
                                                <i class="fas fa-eye"></i> View
                                            </button>
                                            <button class="btn btn-sm btn-outline-secondary">
                                                <i class="fas fa-redo"></i> Reorder
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <nav aria-label="Page navigation" class="mt-4">
                                    <ul class="pagination justify-content-center">
                                        <li class="page-item disabled">
                                            <a class="page-link" href="#" tabindex="-1">Previous</a>
                                        </li>
                                        <li class="page-item active"><a class="page-link" href="#">1</a></li>
                                        <li class="page-item"><a class="page-link" href="#">2</a></li>
                                        <li class="page-item"><a class="page-link" href="#">3</a></li>
                                        <li class="page-item">
                                            <a class="page-link" href="#">Next</a>
                                        </li>
                                    </ul>
                                </nav>
                            </div>
                        </div>
                    </div>

                    <!-- Order Details Modals -->
                    <!-- Order #TECH1254 Modal -->
                    <div class="modal fade" id="orderModalTECH1254" tabindex="-1"
                        aria-labelledby="orderModalTECH1254Label" aria-hidden="true">
                        <div class="modal-dialog modal-lg modal-dialog-centered">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="orderModalTECH1254Label">Order #TECH1254 Details</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                        aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <p><strong>Status:</strong> <span class="badge bg-success">Delivered</span></p>
                                    <p><strong>Placed on:</strong> June 15, 2023</p>
                                    <hr>
                                    <div class="d-flex align-items-center mb-3">
                                        <img src="https://images.unsplash.com/photo-1629131726692-1accd0c53ce0?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=100&q=80"
                                            alt="RTX 4090" class="img-thumbnail me-3"
                                            style="width: 80px; height: 80px; object-fit: cover;">
                                        <div>
                                            <p class="mb-0 fw-bold">NVIDIA GeForce RTX 4090</p>
                                            <small>Qty: 1</small>
                                        </div>
                                    </div>
                                    <p><strong>Shipping Address:</strong><br>
                                        John Doe<br>
                                        123 Tech Street<br>
                                        San Francisco, CA 94107<br>
                                        United States
                                    </p>
                                    <p><strong>Total:</strong> $1,599.00</p>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary"
                                        data-bs-dismiss="modal">Close</button>
                                    <button type="button" class="btn btn-outline-secondary">
                                        <i class="fas fa-file-invoice"></i> Download Invoice
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Order #TECH1198 Modal -->

                    <!-- Addresses Tab -->
                    <div class="tab-pane fade" id="addresses" role="tabpanel">
                        <div class="card">
                            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                                <h5 class="mb-0">My Addresses</h5>
                                <button class="btn btn-sm btn-primary" data-bs-toggle="modal"
                                    data-bs-target="#addAddressModal">
                                    <i class="fas fa-plus me-1"></i> Add New Address
                                </button>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <div class="card h-100">
                                            <div class="card-body">
                                                <div class="d-flex justify-content-between">
                                                    <h6>Primary Address</h6>
                                                    <div>
                                                        <button class="btn btn-sm btn-outline-primary me-1">
                                                            <i class="fas fa-edit"></i>
                                                        </button>
                                                        <button class="btn btn-sm btn-outline-danger">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                                <hr>
                                                <p class="mb-1"><strong>John Doe</strong></p>
                                                <p class="mb-1">123 Tech Street</p>
                                                <p class="mb-1">San Francisco, CA 94107</p>
                                                <p class="mb-1">United States</p>
                                                <p class="mb-0"><strong>Phone:</strong> (123) 456-7890</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <div class="card h-100">
                                            <div class="card-body">
                                                <div class="d-flex justify-content-between">
                                                    <h6>Work Address</h6>
                                                    <div>
                                                        <button class="btn btn-sm btn-outline-primary me-1">
                                                            <i class="fas fa-edit"></i>
                                                        </button>
                                                        <button class="btn btn-sm btn-outline-danger">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                                <hr>
                                                <p class="mb-1"><strong>John Doe</strong></p>
                                                <p class="mb-1">456 Business Ave</p>
                                                <p class="mb-1">Suite 200</p>
                                                <p class="mb-1">San Francisco, CA 94105</p>
                                                <p class="mb-1">United States</p>
                                                <p class="mb-0"><strong>Phone:</strong> (123) 456-7891</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Wishlist Tab -->
                    <div class="tab-pane fade" id="wishlist" role="tabpanel">
                        <div class="card">
                            <div class="card-header bg-white">
                                <h5 class="mb-0">My Wishlist</h5>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table">
                                        <thead>
                                            <tr>
                                                <th>Product</th>
                                                <th>Price</th>
                                                <th>Stock</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQepSteTlT5lsXJ2P2V7vrOGYGmIf7nbquFrg&s"
                                                            alt="MacBook Pro" class="img-thumbnail me-3"
                                                            style="width: 60px; height: 60px; object-fit: cover;">
                                                        <div>
                                                            <p class="mb-0">MacBook Pro 14" M2 Pro</p>
                                                            <small class="text-muted">Apple</small>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>$1,999.00</td>
                                                <td><span class="badge bg-success">In Stock</span></td>
                                                <td>
                                                    <button class="btn btn-sm btn-primary me-1">
                                                        <i class="fas fa-cart-plus"></i> Add to Cart
                                                    </button>
                                                    <button class="btn btn-sm btn-outline-danger">
                                                        <i class="fas fa-trash"></i> Remove
                                                    </button>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <img src="https://arystorephone.com/wp-content/uploads/2023/10/AirPods-Pro-2nd-generation-with-MagSafe-Charging-Case-USB%E2%80%91C.jpg?v=1743143209"
                                                            alt="AirPods Pro" class="img-thumbnail me-3"
                                                            style="width: 60px; height: 60px; object-fit: cover;">
                                                        <div>
                                                            <p class="mb-0">Apple AirPods Pro (2nd Gen)</p>
                                                            <small class="text-muted">Apple</small>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>$249.00</td>
                                                <td><span class="badge bg-success">In Stock</span></td>
                                                <td>
                                                    <button class="btn btn-sm btn-primary me-1">
                                                        <i class="fas fa-cart-plus"></i> Add to Cart
                                                    </button>
                                                    <button class="btn btn-sm btn-outline-danger">
                                                        <i class="fas fa-trash"></i> Remove
                                                    </button>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <img src="https://www.lg.com/content/dam/channel/wcms/ph/images/monitors/34wq500-b_aph_eacm_ph_c/gallery/large03.jpg"
                                                            alt="Monitor" class="img-thumbnail me-3"
                                                            style="width: 60px; height: 60px; object-fit: cover;">
                                                        <div>
                                                            <p class="mb-0">LG 34" UltraWide Monitor</p>
                                                            <small class="text-muted">LG</small>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>$499.99</td>
                                                <td><span class="badge bg-warning text-dark">Low Stock</span></td>
                                                <td>
                                                    <button class="btn btn-sm btn-primary me-1">
                                                        <i class="fas fa-cart-plus"></i> Add to Cart
                                                    </button>
                                                    <button class="btn btn-sm btn-outline-danger">
                                                        <i class="fas fa-trash"></i> Remove
                                                    </button>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Settings Tab -->
                    <div class="tab-pane fade" id="settings" role="tabpanel">
                        <div class="card">
                            <div class="card-header bg-white">
                                <h5 class="mb-0">Account Settings</h5>
                            </div>
                            <div class="card-body">
                                <form>
                                    <div class="mb-3">
                                        <label for="fullName" class="form-label">Full Name</label>
                                        <input type="text" class="form-control" id="fullName" value="John Doe">
                                    </div>
                                    <div class="mb-3">
                                        <label for="email" class="form-label">Email Address</label>
                                        <input type="email" class="form-control" id="email"
                                            value="john.doe@example.com">
                                    </div>
                                    <div class="mb-3">
                                        <label for="phone" class="form-label">Phone Number</label>
                                        <input type="tel" class="form-control" id="phone"
                                            value="(123) 456-7890">
                                    </div>
                                    <div class="mb-3">
                                        <label for="birthday" class="form-label">Date of Birth</label>
                                        <input type="date" class="form-control" id="birthday" value="1990-01-15">
                                    </div>
                                    <div class="mb-3">
                                        <label for="gender" class="form-label">Gender</label>
                                        <select class="form-select" id="gender">
                                            <option value="male" selected>Male</option>
                                            <option value="female">Female</option>
                                            <option value="other">Other</option>
                                            <option value="prefer-not-to-say">Prefer not to say</option>
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label for="bio" class="form-label">Bio</label>
                                        <textarea class="form-control" id="bio" rows="3">Tech enthusiast and computer hardware collector.</textarea>
                                    </div>
                                    <button type="submit" class="btn btn-primary">Save Changes</button>
                                </form>

                                <hr class="my-4">

                                <h5 class="mb-3">Change Password</h5>
                                <form>
                                    <div class="mb-3">
                                        <label for="currentPassword" class="form-label">Current Password</label>
                                        <input type="password" class="form-control" id="currentPassword">
                                    </div>
                                    <div class="mb-3">
                                        <label for="newPassword" class="form-label">New Password</label>
                                        <input type="password" class="form-control" id="newPassword">
                                    </div>
                                    <div class="mb-3">
                                        <label for="confirmPassword" class="form-label">Confirm New Password</label>
                                        <input type="password" class="form-control" id="confirmPassword">
                                    </div>
                                    <button type="submit" class="btn btn-primary">Update Password</button>
                                </form>

                                <hr class="my-4">

                                <h5 class="mb-3">Account Deletion</h5>
                                <div class="alert alert-danger">
                                    <h6><i class="fas fa-exclamation-triangle me-2"></i> Warning</h6>
                                    <p class="mb-2">Deleting your account will remove all your personal data, order
                                        history, and saved information. This action cannot be undone.</p>
                                    <button class="btn btn-outline-danger btn-sm">Delete My Account</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Add Address Modal -->
    <div class="modal fade" id="addAddressModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add New Address</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form>
                        <div class="mb-3">
                            <label for="addressType" class="form-label">Address Type</label>
                            <select class="form-select" id="addressType">
                                <option value="home">Home</option>
                                <option value="work">Work</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="fullName" class="form-label">Full Name</label>
                            <input type="text" class="form-control" id="fullName">
                        </div>
                        <div class="mb-3">
                            <label for="address1" class="form-label">Address Line 1</label>
                            <input type="text" class="form-control" id="address1">
                        </div>
                        <div class="mb-3">
                            <label for="address2" class="form-label">Address Line 2 (Optional)</label>
                            <input type="text" class="form-control" id="address2">
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="city" class="form-label">City</label>
                                <input type="text" class="form-control" id="city">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="state" class="form-label">State/Province</label>
                                <input type="text" class="form-control" id="state">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="zipCode" class="form-label">ZIP/Postal Code</label>
                                <input type="text" class="form-control" id="zipCode">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="country" class="form-label">Country</label>
                                <select class="form-select" id="country">
                                    <option value="US" selected>United States</option>
                                    <option value="CA">Canada</option>
                                    <option value="UK">United Kingdom</option>
                                    <option value="AU">Australia</option>
                                    <option value="other">Other</option>
                                </select>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="phone" class="form-label">Phone Number</label>
                            <input type="tel" class="form-control" id="phone">
                        </div>
                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" id="defaultAddress">
                            <label class="form-check-label" for="defaultAddress">Set as default shipping address</label>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary">Save Address</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Profile page specific JavaScript
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize tooltips
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
            var tooltipList = tooltipTriggerList.map(function(tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl)
            });

            // Edit profile button functionality
            document.getElementById('editProfileBtn').addEventListener('click', function() {
                var settingsTab = document.getElementById('settings-tab');
                var tab = new bootstrap.Tab(settingsTab);
                tab.show();

                // Scroll to the top of the tab content
                document.getElementById('settings').scrollIntoView({
                    behavior: 'smooth'
                });
            });

            // Update cart count (example - would be replaced with actual cart count from your system)
            updateCartCount();

            function updateCartCount() {
                // This would typically come from your shopping cart system
                var cartCount = 3; // Example count
                document.querySelectorAll('.cart-count').forEach(function(element) {
                    element.textContent = cartCount;
                });
            }
        });
    </script>
@endsection
